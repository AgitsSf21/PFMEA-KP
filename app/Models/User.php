<?php

namespace App\Models;

use App\Models\Position;
use App\Models\Department;
use App\Models\DetailDepartement;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'dept_id',
        'detail_dept_id',
        'position_id',
        'npk',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * Always encrypt password when it is updated.
     *
     * @param $value
     * @return string
     */
    public function setPasswordAttribute($value)
    {
        if (empty($value)) {
            return;
        }

        $info = \Illuminate\Support\Facades\Hash::info((string) $value);
        $this->attributes['password'] = ($info['algoName'] ?? 'unknown') !== 'unknown'
            ? $value
            : bcrypt($value);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id', 'id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }

    public function detail_department()
    {
        return $this->belongsTo(DetailDepartement::class, 'detail_dept_id', 'id');
    }

    /**
     * Get live user profile data directly from main portal aji_db.users table
     */
    public function getAjiProfileAttribute()
    {
        if (!array_key_exists('_aji_profile', $this->attributes)) {
            try {
                $profile = \Illuminate\Support\Facades\DB::connection('main_db')
                    ->table('users')
                    ->where('username', $this->username)
                    ->first();
                $this->attributes['_aji_profile'] = $profile;
            } catch (\Throwable $e) {
                $this->attributes['_aji_profile'] = null;
            }
        }
        return $this->attributes['_aji_profile'];
    }

    /**
     * Get position name dynamically from main portal aji_db.
     */
    public function getPositionNameAttribute(): ?string
    {
        $ajiProfile = $this->aji_profile;
        if ($ajiProfile && !empty($ajiProfile->position_id)) {
            $pos = Position::find($ajiProfile->position_id);
            if ($pos) return $pos->position ?? $pos->name;
        }
        return $this->position?->position ?? $this->position?->name ?? null;
    }

    /**
     * Get department name dynamically from main portal aji_db.
     */
    public function getDepartmentNameAttribute(): ?string
    {
        $ajiProfile = $this->aji_profile;
        if ($ajiProfile && !empty($ajiProfile->dept_id)) {
            $dept = Department::find($ajiProfile->dept_id);
            if ($dept) return $dept->name;
        }
        return $this->department?->name ?? $this->detail_department?->name ?? null;
    }

    /**
     * Get formatted role and department string (e.g., "Supervisor R&D" or "Dept Head Product Engineering").
     */
    public function getFormattedRoleAttribute(): string
    {
        $pos = $this->position_name;

        // Cek jika user berada di Seksi R&D / Research And Development
        $detailDept = $this->detail_department;
        $secCode = strtoupper((string) ($detailDept?->code ?? ''));
        $secName = strtoupper((string) ($detailDept?->name ?? ''));
        
        if ($secCode === 'RND' || str_contains($secName, 'RESEARCH AND DEVELOPMENT') || str_contains($secName, 'R&D')) {
            $dept = 'R&D';
        } else {
            $dept = $this->department_name;
        }

        if ($pos && $dept) {
            return "{$pos} {$dept}";
        }
        return $pos ?: ($dept ?: '');
    }

     /**
     * Get user's workflow steps
     */
    public function getWorkflowSteps()
    {
        $departments = $this->getPicDepartments();
        $departmentSteps = config('pfmea_workflow.department_steps', []);

        return $departments->map(function($dept) use ($departmentSteps) {
            return $departmentSteps[$dept] ?? null;
        })->filter()->values();
    }

    /**
     * Cek apakah user memiliki peran Checker atau Approval (lintas modul).
     */
    public function isCheckerOrApprover(): bool
    {
        if ($this->hasAnyRole([
            'Supervisor',
            'Department Head',
            'APQP Approver',
            'Dept Head Approver',
            'User Approver',
        ])) {
            return true;
        }

        return (bool) preg_match('/^(penyetuju_|approver_)/i', (string) ($this->username ?? ''));
    }

    /**
     * Cek apakah user berhak mengunduh PDF sebelum dokumen full approved / saat revisi berjalan.
     * Pembuat Technical Document, Checker/Approval, dan Admin diizinkan; hanya Reviewer lini produksi yang diblokir.
     */
    public function canDownloadUnapprovedPdf(bool $isModuleCreatorOrAdmin = false, bool $isApproverOfDoc = false): bool
    {
        if ($isModuleCreatorOrAdmin || $isApproverOfDoc) {
            return true;
        }

        if (
            $this->hasAnyRole(['admin', 'Admin', 'request_dfmea', 'request_pfmea', 'request_qcpc'])
            || in_array($this->username, ['ajisatu', 'admin'], true)
        ) {
            return true;
        }

        return $this->isCheckerOrApprover();
    }

    /**
     * Check if user has any PIC role
     */
    public function isPic()
    {
        return $this->getPicDepartments()->isNotEmpty();
    }

    /**
     * Relationship: Documents created by this user
     */
    public function createdDocuments()
    {
        return $this->hasMany(PfmeaHeader::class, 'created_by');
    }

    /**
     * Relationship: Approvals made by this user
     */
    public function approvals()
    {
        return $this->hasMany(WorkflowApproval::class, 'approved_by');
    }
}

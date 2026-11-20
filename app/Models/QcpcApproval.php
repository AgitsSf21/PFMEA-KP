<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasDynamicApprovalLabel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QcpcApproval extends Model
{
    use HasFactory, HasDynamicApprovalLabel;

    protected $table = 'qcpc_approvals';

    protected $fillable = [
        'qcpc_header_id',
        'step',
        'user_id',
        'status',
        'notes',
        'acted_at',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function header(): BelongsTo
    {
        return $this->belongsTo(QcpcHeader::class, 'qcpc_header_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

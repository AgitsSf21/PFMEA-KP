<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\User;

trait HasDynamicApprovalLabel
{
    /**
     * In-memory cache for dynamic step title.
     */
    protected ?string $cachedDynamicTitle = null;

    /**
     * In-memory cache for dynamic role name.
     */
    protected ?string $cachedDynamicRole = null;

    /**
     * Get the resolved user for this approval (from direct relation or master relation).
     */
    public function getApprovalUser(): ?User
    {
        if (isset($this->user) && $this->user instanceof User) {
            return $this->user;
        }

        if (isset($this->master) && isset($this->master->user) && $this->master->user instanceof User) {
            return $this->master->user;
        }

        return null;
    }

    /**
     * Get the dynamic role and department name formatted (e.g. "Sect Head PE" or "Dept Head PEME").
     */
    public function getDynamicRoleAttribute(): string
    {
        if ($this->cachedDynamicRole !== null) {
            return $this->cachedDynamicRole;
        }

        $user = $this->getApprovalUser();
        if ($user) {
            $formattedRole = method_exists($user, 'getFormattedRoleAttribute')
                ? $user->formatted_role
                : trim(($user->position->position ?? $user->position->name ?? '') . ' ' . ($user->department->name ?? ''));

            if (!empty($formattedRole)) {
                return $this->cachedDynamicRole = $formattedRole;
            }
        }

        if (!empty($this->label)) {
            return $this->cachedDynamicRole = $this->label;
        }

        if (isset($this->master) && !empty($this->master->label)) {
            return $this->cachedDynamicRole = $this->master->label;
        }

        $stepNumber = $this->step ?? $this->order ?? 1;
        return $this->cachedDynamicRole = "Approver Step {$stepNumber}";
    }

    /**
     * Get full dynamic step title (e.g. "Step 5 - Ridwan Syarif (Section Head PE)" or "Check - Maulana Ahve Y").
     */
    public function getDynamicStepTitleAttribute(): string
    {
        if ($this->cachedDynamicTitle !== null) {
            return $this->cachedDynamicTitle;
        }

        $isPica = ($this instanceof \App\Models\PicaApproval || $this instanceof \App\Models\PicaApprovalMaster || isset($this->pica_id));
        $stepNumber = $this->step ?? $this->order ?? 1;
        $user = $this->getApprovalUser();

        $prefix = $isPica
            ? match((int)$stepNumber) {
                1 => 'Check',
                2 => 'Approval',
                3 => 'Final Approval',
                default => "Step {$stepNumber}"
            }
            : "Step {$stepNumber}";

        if ($user) {
            $role = $this->dynamic_role;
            $title = "{$prefix} - {$user->name}";
            if (!empty($role) && !str_starts_with($role, "Approver Step") && !str_starts_with($role, "Step ") && !str_starts_with($role, "Check") && !str_starts_with($role, "Approval") && !str_starts_with($role, "Final Approval")) {
                $title .= " ({$role})";
            }
            return $this->cachedDynamicTitle = $title;
        }

        if (!empty($this->label)) {
            return $this->cachedDynamicTitle = $this->label;
        }

        if (isset($this->master) && !empty($this->master->label)) {
            return $this->cachedDynamicTitle = $this->master->label;
        }

        return $this->cachedDynamicTitle = "{$prefix} - Approver";
    }

    /**
     * Alias for dynamic step title.
     */
    public function getDynamicLabelAttribute(): string
    {
        return $this->getDynamicStepTitleAttribute();
    }
}

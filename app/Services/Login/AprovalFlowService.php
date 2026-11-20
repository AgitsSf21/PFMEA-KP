<?php

namespace App\Services;

use App\Models\Pic;
use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaApprovalStep;

class ApprovalFlowService
{
    /**
     * Ambil PIC yang berhak di step tertentu
     */
    public static function getPicsByStep(string $step)
    {
        switch ($step) {

            case 'QUALITY':
                return Pic::where('dept', 'QUALITY', 'PRODENG', )->get();

            case 'PE':
                return Pic::whereIn('dept', ['PE', 'RnD'])->get();

            case 'APQP':
                return User::role('apqp_team')->get();

            case 'QE':
                return Pic::where('dept', 'Quality')
                    ->where('detail_dept', 'Engineering')
                    ->get();

            case 'HEAD_QE':
                return Pic::where('dept', 'Quality')
                    ->where('position', 'Dept Head')
                    ->get();

            default:
                return collect();
        }
    }

    /**
     * Cek apakah user ini boleh approve step ini
     */
    public static function userCanApprove(string $step, $user): bool
    {
        if ($step === 'APQP') {
            return $user->hasRole('APQP');
        }

        return Pic::where('user_id', $user->id)
            ->whereIn('id', self::getPicsByStep($step)->pluck('id'))
            ->exists();
    }

    /**
     * Ambil step berikutnya
     */
    // public static function getNextStep(string $currentStep)
    // {
    //     $current = PfmeaApprovalStep::where('step_code', $currentStep)->first();

    //     return PfmeaApprovalStep::where('sequence_order', '>', $current->sequence_order)
    //         ->orderBy('sequence_order')
    //         ->first();
    // }
}

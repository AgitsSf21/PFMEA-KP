<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dfmea;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dfmea\RejectDfmeaRequest;
use App\Models\User;
use App\Services\Dfmea\DfmeaApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DfmeaApprovalController extends Controller
{
    public function __construct(
        private DfmeaApprovalService $approvalService
    ) {}

    /**
     * Memproses persetujuan dokumen DFMEA oleh approver yang sedang login.
     *
     * @param Request $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function approveDoc(Request $request, $id): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->approvalService->approveDocument((int) $id, $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Memproses penolakan dokumen DFMEA beserta catatan revisi.
     *
     * @param RejectDfmeaRequest $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function rejectDoc(RejectDfmeaRequest $request, $id): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->approvalService->rejectDocument((int) $id, $request->toDto(), $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}

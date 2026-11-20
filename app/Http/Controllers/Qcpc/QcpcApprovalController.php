<?php

declare(strict_types=1);

namespace App\Http\Controllers\Qcpc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Qcpc\RejectQcpcRequest;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Services\Qcpc\QcpcApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QcpcApprovalController extends Controller
{
    public function __construct(
        private QcpcApprovalService $approvalService
    ) {}

    /**
     * Inisiasi approval QCPC (Forwarding ke QcpcController demi kompatibilitas).
     *
     * @param QcpcHeader $qcpc
     * @return void
     */
    public static function initApprovals(QcpcHeader $qcpc): void
    {
        QcpcController::initApprovals($qcpc);
    }

    /**
     * Memproses persetujuan dokumen QCPC oleh approver yang sedang login.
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
     * Memproses penolakan dokumen QCPC beserta catatan revisi.
     *
     * @param RejectQcpcRequest $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function rejectDoc(RejectQcpcRequest $request, $id): RedirectResponse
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

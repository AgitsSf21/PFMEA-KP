<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pfmea;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pfmea\MasterApprovePfmeaRequest;
use App\Http\Requests\Pfmea\MasterRejectPfmeaRequest;
use App\Models\PfmeaApproval;
use App\Models\PfmeaHeader;
use App\Models\User;
use App\Services\Pfmea\PfmeaApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PfmeaApprovalController extends Controller
{
    public function __construct(
        private PfmeaApprovalService $approvalService
    ) {}

    /**
     * Inisiasi record approval saat PFMEA dibuat / diulang.
     *
     * @param PfmeaHeader $pfmea
     * @return void
     */
    public static function initApprovals(PfmeaHeader $pfmea): void
    {
        app(PfmeaApprovalService::class)->initApprovals($pfmea);
    }

    /**
     * Kirim email notifikasi untuk step approval tertentu.
     *
     * @param PfmeaHeader $pfmea
     * @param int $step
     * @return void
     */
    public static function notifyApprovers(PfmeaHeader $pfmea, int $step): void
    {
        app(PfmeaApprovalService::class)->notifyApprovers($pfmea, $step);
    }

    /**
     * Cek record approval yang aktif untuk user saat ini.
     *
     * @param PfmeaHeader $pfmea
     * @param int|string $userId
     * @return PfmeaApproval|null
     */
    public function getActiveApprovalForUser(PfmeaHeader $pfmea, $userId): ?PfmeaApproval
    {
        return $this->approvalService->getActiveApprovalForUser($pfmea, (int) $userId);
    }

    /**
     * Ubah status menjadi Approved/Rejected (Legacy route).
     *
     * @param Request $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function approve(Request $request, $id): RedirectResponse
    {
        $action = (string) $request->input('action', 'approve');
        $message = $this->approvalService->legacyApprove((int) $id, $action);

        return redirect()->route('pfmea.show', $id)->with('success', $message);
    }

    /**
     * Proses approval bertingkat (Master Approve) oleh approver aktif.
     *
     * @param MasterApprovePfmeaRequest $request
     * @param int|string $pfmeaId
     * @return RedirectResponse
     */
    public function masterApprove(MasterApprovePfmeaRequest $request, $pfmeaId): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->approvalService->masterApprove((int) $pfmeaId, $request->toDto(), $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Proses penolakan bertingkat (Master Reject) oleh approver aktif.
     *
     * @param MasterRejectPfmeaRequest $request
     * @param int|string $pfmeaId
     * @return RedirectResponse
     */
    public function masterReject(MasterRejectPfmeaRequest $request, $pfmeaId): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->approvalService->masterReject((int) $pfmeaId, $request->toDto(), $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}

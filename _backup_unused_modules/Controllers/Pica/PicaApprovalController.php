<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pica;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pica\ApprovePicDetailRequest;
use App\Http\Requests\Pica\ApproveSupportTeamRequest;
use App\Http\Requests\Pica\PicaApprovalActionRequest;
use App\Models\Pica;
use App\Models\User;
use App\Services\Pica\PicaApprovalService;
use Illuminate\Http\RedirectResponse;

class PicaApprovalController extends Controller
{
    public function __construct(
        private PicaApprovalService $approvalService
    ) {}

    /**
     * Inisiasi rangkaian approval berjenjang saat PICA dibuat.
     *
     * @param Pica $pica
     * @return void
     */
    public static function initApprovals(Pica $pica): void
    {
        app(PicaApprovalService::class)->initApprovals($pica);
    }

    /**
     * Kirim email notifikasi ke approver langkah berikutnya.
     *
     * @param Pica $pica
     * @return void
     */
    public static function notifyNextApprover(Pica $pica): void
    {
        app(PicaApprovalService::class)->notifyNextApprover($pica);
    }

    /**
     * Memproses aksi approval berjenjang PICA (Approve, Reject, Revise).
     *
     * @param PicaApprovalActionRequest $request
     * @param int|string $picaId
     * @return RedirectResponse
     */
    public function approvalAction(PicaApprovalActionRequest $request, $picaId): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->approvalService->processApprovalAction((int) $picaId, $request->toDto(), $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Approve / Reject sebagai Dept Head atau SPV pada Need Support Team.
     *
     * @param ApproveSupportTeamRequest $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function approveSupportTeam(ApproveSupportTeamRequest $request, $id): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $evidenceFile = $request->file('evidence');
        $result = $this->approvalService->approveSupportTeam((int) $id, $request->validated(), $evidenceFile, $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Approve / Reject oleh PIC Countermeasure (Why Occurs / Why Flow Out).
     *
     * @param ApprovePicDetailRequest $request
     * @param int|string $picaId
     * @param int|string $detailId
     * @return RedirectResponse
     */
    public function approvePicDetail(ApprovePicDetailRequest $request, $picaId, $detailId): RedirectResponse
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $action = (string) $request->input('action');
        $reason = $request->filled('reason') ? (string) $request->input('reason') : null;

        $result = $this->approvalService->approvePicDetail((int) $detailId, $action, $reason, $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}

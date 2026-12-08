<?php

declare(strict_types=1);

namespace App\Http\Controllers\Qcpc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Revision\StoreRevisionRequest;
use App\Http\Requests\Revision\UpdateRevisionRequest;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use App\Models\User;
use App\Services\Revision\DocumentRevisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QcpcRevisionController extends Controller
{
    public function __construct(
        private DocumentRevisionService $revisionService
    ) {}

    public function canUserManageRevision(QcpcHeader $header): bool
    {
        /** @var User|null $user */
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        return ($header && $header->created_by == $user->id) ||
            $user->hasRole('request_qcpc') ||
            $user->hasRole('request_pfmea');
    }

    /**
     * Tambah histori revisi baru dari tabel.
     *
     * @param StoreRevisionRequest $request
     * @return RedirectResponse
     */
    public function storeRevision(StoreRevisionRequest $request): RedirectResponse
    {
        $headerId = (int) $request->input('qcpc_header_id');
        $header = QcpcHeader::findOrFail($headerId);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        /** @var User $user */
        $user = auth()->user();
        $result = $this->revisionService->storeQcpcRevision($headerId, $request->toDto(), $user);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Ubah data histori revisi dari modal action.
     *
     * @param UpdateRevisionRequest $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function updateRevision(UpdateRevisionRequest $request, $id): RedirectResponse
    {
        $revHistory = QcpcRevisionHistory::findOrFail($id);
        $header = QcpcHeader::findOrFail($revHistory->qcpc_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->updateQcpcRevision((int) $id, $request->toDto());

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Hapus entri histori revisi.
     *
     * @param int|string $id
     * @return RedirectResponse
     */
    public function destroyRevision($id): RedirectResponse
    {
        $revHistory = QcpcRevisionHistory::findOrFail($id);
        $header = QcpcHeader::findOrFail($revHistory->qcpc_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->destroyQcpcRevision((int) $id);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Ubah checklist status revisi.
     *
     * @param Request $request
     * @param int|string $id
     * @return RedirectResponse
     */
    public function toggleRevisionStatus(Request $request, $id): RedirectResponse
    {
        $revHistory = QcpcRevisionHistory::findOrFail($id);
        $header = QcpcHeader::findOrFail($revHistory->qcpc_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->toggleQcpcRevision((int) $id);

        if (empty($result['success'])) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}

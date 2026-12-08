<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pfmea;

use App\Http\Controllers\Controller;
use App\Http\Requests\Revision\StoreRevisionRequest;
use App\Http\Requests\Revision\UpdateRevisionRequest;
use App\Models\PfmeaHeader;
use App\Models\PfmeaRevisionHistory;
use App\Models\User;
use App\Services\Revision\DocumentRevisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PfmeaRevisionController extends Controller
{
    public function __construct(
        private DocumentRevisionService $revisionService
    ) {}

    public function canUserManageRevision(PfmeaHeader $header): bool
    {
        /** @var User|null $user */
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        return $header->created_by == $user->id ||
            $user->hasRole('request_pfmea') ||
            (empty($header->created_by) && (in_array($user->username, ['pembuat_pfmea', 'hadiid.p'], true) || str_contains(strtolower($user->name ?? ''), 'fajar') || str_contains(strtolower($user->name ?? ''), 'hadiid')));
    }

    /**
     * Tambah histori revisi baru dari tabel.
     *
     * @param StoreRevisionRequest $request
     * @return RedirectResponse
     */
    public function storeRevision(StoreRevisionRequest $request): RedirectResponse
    {
        $headerId = (int) $request->input('pfmea_header_id');
        $header = PfmeaHeader::findOrFail($headerId);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        /** @var User $user */
        $user = auth()->user();
        $result = $this->revisionService->storePfmeaRevision($headerId, $request->toDto(), $user);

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
        $revHistory = PfmeaRevisionHistory::findOrFail($id);
        $header = PfmeaHeader::findOrFail($revHistory->pfmea_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->updatePfmeaRevision((int) $id, $request->toDto());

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
        $revHistory = PfmeaRevisionHistory::findOrFail($id);
        $header = PfmeaHeader::findOrFail($revHistory->pfmea_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->destroyPfmeaRevision((int) $id);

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
        $revHistory = PfmeaRevisionHistory::findOrFail($id);
        $header = PfmeaHeader::findOrFail($revHistory->pfmea_header_id);

        if (!$this->canUserManageRevision($header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya approver atau pembuat dokumen yang diizinkan mengelola revisi.');
        }

        $result = $this->revisionService->togglePfmeaRevision((int) $id);

        if (empty($result['success'])) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}

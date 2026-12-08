<?php

declare(strict_types=1);

namespace App\Services\Revision;

use App\DTO\Revision\RevisionDto;
use App\Models\DfmeaHeader;
use App\Models\DfmeaRevisionHistory;
use App\Models\PfmeaHeader;
use App\Models\PfmeaRevisionHistory;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use App\Models\User;
use App\Services\DocumentChangeNotificationService;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Database\Eloquent\Model;

class DocumentRevisionService
{
    use ExceptionHandlerTrait;

    // =========================================================================
    // DFMEA REVISION
    // =========================================================================

    /**
     * Normalizes revision strings across variants ('01', '1', 'Rev. 01', 'Rev. 1' => 'Rev. 01'; 'No Rev', '-' => 'No Rev').
     */
    public static function normalizeRevisionString(?string $rev): string
    {
        $clean = strtolower(trim((string) $rev));
        if (in_array($clean, ['no rev', 'norev', '-', '0', '00', 'none', ''], true)) {
            return 'No Rev';
        }

        $digits = preg_replace('/[^0-9]/', '', $clean);
        if ($digits !== '') {
            return 'Rev. ' . str_pad((string)(int)$digits, 2, '0', STR_PAD_LEFT);
        }

        return trim((string) $rev);
    }

    public function storeDfmeaRevision(int $headerId, RevisionDto $dto, User $user): array
    {
        $header = DfmeaHeader::findOrFail($headerId);

        return $this->executeInTransaction(function () use ($header, $dto, $user): array {
            $engineer = $dto->engineer ?: ($user->name ?? 'Engineer');
            $date = $dto->date ?: date('Y-m-d');

            $normRevision = self::normalizeRevisionString($dto->revision);
            $hasHistories = $header->revisionHistories()->exists();
            $isNoRev = ($normRevision === 'No Rev');
            $categoryLower = strtolower(trim((string) $dto->category));

            if ($hasHistories && $isNoRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi 'No Rev' hanya berlaku untuk dokumen rilis awal. Silakan pilih nomor revisi bernomor (contoh: Rev. 02).",
                ];
            }

            if ($hasHistories && in_array($categoryLower, ['new', 'new release', 'rilis baru', 'rilis awal'], true)) {
                return [
                    'success' => false,
                    'message' => "Kategori 'New (Rilis Baru / Awal)' hanya berlaku untuk rilis perdana dokumen. Untuk penambahan revisi lanjutan, silakan pilih kategori Engineering Change Request (Internal) atau Engineering Change Instruction (Customer).",
                ];
            }

            // Check normalized match against all existing histories
            $existingHistories = $header->revisionHistories()->get();
            $existingRevs = $existingHistories->pluck('revision')
                ->map(fn($r) => self::normalizeRevisionString($r))
                ->toArray();

            foreach ($existingRevs as $ehNorm) {
                if ($ehNorm === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah terdaftar pada dokumen ini. Tidak dapat menimpa revisi yang sudah ada. Silakan gunakan nomor revisi berikutnya.",
                    ];
                }
            }

            // Validasi urutan penomoran revisi harus sekuensial (+1)
            $nextNum = 1;
            while (in_array('Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT), $existingRevs, true)) {
                $nextNum++;
            }
            $expectedNextRev = 'Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);

            if (!$isNoRev && $normRevision !== $expectedNextRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi harus berurutan. Revisi berikutnya yang harus digunakan adalah '{$expectedNextRev}'.",
                ];
            }

            $isProcessed = $hasHistories ? false : $isNoRev;

            // Lock and ensure the latest prior history has the current document snapshot before switching revision
            $latestPrior = $header->revisionHistories()->reorder('id', 'desc')->first();
            if ($latestPrior) {
                $latestPrior->update([
                    'header_snapshot'  => \App\Services\Dfmea\DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot' => \App\Services\Dfmea\DfmeaService::buildDetailsSnapshot($header),
                ]);
            }

            // Backfill any older existing histories if their snapshot is empty
            foreach ($existingHistories as $eh) {
                if ($latestPrior && $eh->id === $latestPrior->id) {
                    continue;
                }
                if (empty($eh->header_snapshot)) {
                    $snap = \App\Services\Dfmea\DfmeaService::buildHeaderSnapshot($header);
                    $snap['revision'] = $eh->revision;
                    $snap['revision_category'] = $eh->revision_category;
                    $snap['revision_description'] = $eh->description;
                    if ($eh->revision_date) {
                        $snap['publish_date'] = is_string($eh->revision_date) ? $eh->revision_date : $eh->revision_date->format('Y-m-d');
                    }
                    if ($eh->engineer) {
                        $snap['responsible_engineer'] = $eh->engineer;
                    }
                    $eh->update([
                        'header_snapshot'  => $snap,
                        'details_snapshot' => $eh->details_snapshot ?: \App\Services\Dfmea\DfmeaService::buildDetailsSnapshot($header),
                    ]);
                }
            }


            $header->update([
                'revision'             => $normRevision,
                'revision_category'    => $dto->category,
                'revision_description' => $dto->description ?: $header->revision_description,
            ]);

            $headerSnapshot = \App\Services\Dfmea\DfmeaService::buildHeaderSnapshot($header);
            if (!$isProcessed) {
                $headerSnapshot['awaiting_data_save'] = true;
            }

            DfmeaRevisionHistory::create([
                'dfmea_header_id'   => $header->id,
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $date,
                'description'       => $dto->description,
                'engineer'          => $engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $headerSnapshot,
                'details_snapshot'  => \App\Services\Dfmea\DfmeaService::buildDetailsSnapshot($header),
            ]);

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $dto): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'DFMEA',
                        'Penambahan Histori Revisi Baru (Rev ' . $dto->revision . ')',
                        $dto->description
                    );
                }, 'DFMEA Revision Change Notification');
            }

            return ['success' => true, 'message' => 'Histori revisi baru berhasil ditambahkan.'];
        }, 'DFMEA Store Revision');
    }

    public function updateDfmeaRevision(int $historyId, RevisionDto $dto): array
    {
        $revHistory = DfmeaRevisionHistory::findOrFail($historyId);
        $header = DfmeaHeader::findOrFail($revHistory->dfmea_header_id);

        return $this->executeInTransaction(function () use ($revHistory, $header, $dto, $historyId): array {
            $normRevision = self::normalizeRevisionString($dto->revision);
            $existingHistories = $header->revisionHistories()->where('id', '!=', $historyId)->get();
            foreach ($existingHistories as $eh) {
                if (self::normalizeRevisionString($eh->revision) === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah digunakan pada catatan revisi lain di dokumen ini.",
                    ];
                }
            }

            $oldIsNoRev = in_array(strtolower(trim((string) $revHistory->revision)), ['no rev', 'norev', '-', '0', '00', ''], true);
            $newIsNoRev = in_array(strtolower(trim((string) $dto->revision)), ['no rev', 'norev', '-', '0', '00', ''], true);

            $isProcessed = (bool) $revHistory->is_processed;
            if ($oldIsNoRev && !$newIsNoRev) {
                $isProcessed = false; // Berubah dari Rilis Awal menjadi revisi baru -> status harus Pending (false)
            } elseif (!$oldIsNoRev && $newIsNoRev) {
                $isProcessed = true; // Berubah menjadi Rilis Awal -> status otomatis Processed (true)
            }

            $snap = $revHistory->header_snapshot ?: \App\Services\Dfmea\DfmeaService::buildHeaderSnapshot($header);
            $snap['revision'] = $normRevision;
            $snap['revision_category'] = $dto->category;
            $snap['revision_description'] = $dto->description;
            $snap['publish_date'] = $dto->date;
            $snap['responsible_engineer'] = $dto->engineer;
            if ($oldIsNoRev && !$newIsNoRev) {
                $snap['awaiting_data_save'] = true;
            } elseif ($isProcessed) {
                unset($snap['awaiting_data_save']);
            }

            $revHistory->update([
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $dto->date,
                'description'       => $dto->description,
                'engineer'          => $dto->engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $snap,
            ]);

            if ($header->revision === $revHistory->revision || $header->revisionHistories()->count() === 1) {
                $header->update([
                    'revision'             => $dto->revision,
                    'revision_category'    => $dto->category,
                    'revision_description' => $dto->description,
                ]);
            }

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $revHistory, $dto): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'DFMEA',
                        'Pembaruan Catatan Revisi (Rev ' . $revHistory->revision . ')',
                        $dto->description
                    );
                }, 'DFMEA Revision Update Notification');
            }

            return ['success' => true, 'message' => 'Catatan revisi berhasil diperbarui.'];
        }, 'DFMEA Update Revision');
    }

    public function destroyDfmeaRevision(int $historyId): array
    {
        $revHistory = DfmeaRevisionHistory::findOrFail($historyId);
        $header = DfmeaHeader::findOrFail($revHistory->dfmea_header_id);

        if ($header->revisionHistories()->count() <= 1) {
            return [
                'success' => false,
                'message' => 'Tidak dapat menghapus catatan revisi. Minimal harus ada 1 catatan revisi dalam dokumen.',
            ];
        }

        return $this->executeInTransaction(function () use ($revHistory, $header): array {
            $revHistory->delete();

            $this->resequenceHistories($header->revisionHistories(), $header);

            return ['success' => true, 'message' => 'Catatan revisi berhasil dihapus dan urutan penomoran diperbarui secara otomatis.'];
        }, 'DFMEA Destroy Revision');
    }

    public function toggleDfmeaRevision(int $historyId): array
    {
        return $this->toggleRevisionWithSaveGuard(DfmeaRevisionHistory::findOrFail($historyId));
    }

    // =========================================================================
    // PFMEA REVISION
    // =========================================================================

    public function storePfmeaRevision(int $headerId, RevisionDto $dto, User $user): array
    {
        $header = PfmeaHeader::findOrFail($headerId);

        return $this->executeInTransaction(function () use ($header, $dto, $user): array {
            $engineer = $dto->engineer ?: ($user->name ?? 'Engineer');
            $date = $dto->date ?: date('Y-m-d');

            $normRevision = self::normalizeRevisionString($dto->revision);
            $hasHistories = $header->revisionHistories()->exists();
            $isNoRev = ($normRevision === 'No Rev');
            $categoryLower = strtolower(trim((string) $dto->category));

            if ($hasHistories && $isNoRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi 'No Rev' hanya berlaku untuk dokumen rilis awal. Silakan pilih nomor revisi bernomor (contoh: Rev. 02).",
                ];
            }

            if ($hasHistories && in_array($categoryLower, ['new', 'new release', 'rilis baru', 'rilis awal'], true)) {
                return [
                    'success' => false,
                    'message' => "Kategori 'New (Rilis Baru / Awal)' hanya berlaku untuk rilis perdana dokumen. Untuk penambahan revisi lanjutan, silakan pilih kategori Engineering Change Request (Internal) atau Engineering Change Instruction (Customer).",
                ];
            }

            // Check normalized match against all existing histories
            $existingHistories = $header->revisionHistories()->get();
            $existingRevs = $existingHistories->pluck('revision')
                ->map(fn($r) => self::normalizeRevisionString($r))
                ->toArray();

            foreach ($existingRevs as $ehNorm) {
                if ($ehNorm === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah terdaftar pada dokumen ini. Tidak dapat menimpa revisi yang sudah ada. Silakan gunakan nomor revisi berikutnya.",
                    ];
                }
            }

            // Validasi urutan penomoran revisi harus sekuensial (+1)
            $nextNum = 1;
            while (in_array('Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT), $existingRevs, true)) {
                $nextNum++;
            }
            $expectedNextRev = 'Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);

            if (!$isNoRev && $normRevision !== $expectedNextRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi harus berurutan. Revisi berikutnya yang harus digunakan adalah '{$expectedNextRev}'.",
                ];
            }

            $isProcessed = $hasHistories ? false : $isNoRev;

            // Lock and ensure the latest prior history has the current document snapshot before switching revision
            $latestPrior = $header->revisionHistories()->reorder('id', 'desc')->first();
            if ($latestPrior) {
                $latestPrior->update([
                    'header_snapshot'  => \App\Services\Pfmea\PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot' => \App\Services\Pfmea\PfmeaService::buildDetailsSnapshot($header),
                ]);
            }

            // Backfill any older existing histories if their snapshot is empty
            foreach ($existingHistories as $eh) {
                if ($latestPrior && $eh->id === $latestPrior->id) {
                    continue;
                }
                if (empty($eh->header_snapshot)) {
                    $snap = \App\Services\Pfmea\PfmeaService::buildHeaderSnapshot($header);
                    $snap['revision'] = $eh->revision;
                    $snap['revision_category'] = $eh->revision_category;
                    $snap['revision_description'] = $eh->description;
                    if ($eh->revision_date) {
                        $snap['pfmea_revision'] = is_string($eh->revision_date) ? $eh->revision_date : $eh->revision_date->format('Y-m-d');
                    }
                    if ($eh->engineer) {
                        $snap['process_responsibility'] = $eh->engineer;
                    }
                    $eh->update([
                        'header_snapshot'  => $snap,
                        'details_snapshot' => $eh->details_snapshot ?: \App\Services\Pfmea\PfmeaService::buildDetailsSnapshot($header),
                    ]);
                }
            }


            $header->update([
                'revision'             => $normRevision,
                'revision_category'    => $dto->category,
                'revision_description' => $dto->description ?: $header->revision_description,
                'pfmea_revision'       => $date,
            ]);

            $headerSnapshot = \App\Services\Pfmea\PfmeaService::buildHeaderSnapshot($header);
            if (!$isProcessed) {
                $headerSnapshot['awaiting_data_save'] = true;
            }

            PfmeaRevisionHistory::create([
                'pfmea_header_id'   => $header->id,
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $date,
                'description'       => $dto->description,
                'engineer'          => $engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $headerSnapshot,
                'details_snapshot'  => \App\Services\Pfmea\PfmeaService::buildDetailsSnapshot($header),
            ]);

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $dto, $normRevision): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'PFMEA',
                        'Penambahan Histori Revisi Baru (' . $normRevision . ')',
                        $dto->description
                    );
                }, 'PFMEA Revision Change Notification');
            }

            return ['success' => true, 'message' => 'Histori revisi baru berhasil ditambahkan.'];
        }, 'PFMEA Store Revision');
    }

    public function updatePfmeaRevision(int $historyId, RevisionDto $dto): array
    {
        $revHistory = PfmeaRevisionHistory::findOrFail($historyId);
        $header = PfmeaHeader::findOrFail($revHistory->pfmea_header_id);

        return $this->executeInTransaction(function () use ($revHistory, $header, $dto, $historyId): array {
            $normRevision = self::normalizeRevisionString($dto->revision);
            $existingHistories = $header->revisionHistories()->where('id', '!=', $historyId)->get();
            foreach ($existingHistories as $eh) {
                if (self::normalizeRevisionString($eh->revision) === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah digunakan pada catatan revisi lain di dokumen ini.",
                    ];
                }
            }

            $oldIsNoRev = (self::normalizeRevisionString($revHistory->revision) === 'No Rev');
            $newIsNoRev = ($normRevision === 'No Rev');

            $isProcessed = (bool) $revHistory->is_processed;
            if ($oldIsNoRev && !$newIsNoRev) {
                $isProcessed = false; // Berubah dari Rilis Awal menjadi revisi baru -> status harus Pending (false)
            } elseif (!$oldIsNoRev && $newIsNoRev) {
                $isProcessed = true; // Berubah menjadi Rilis Awal -> status otomatis Processed (true)
            }

            $snap = $revHistory->header_snapshot ?: \App\Services\Pfmea\PfmeaService::buildHeaderSnapshot($header);
            $snap['revision'] = $normRevision;
            $snap['revision_category'] = $dto->category;
            $snap['revision_description'] = $dto->description;
            $snap['pfmea_revision'] = $dto->date;
            $snap['process_responsibility'] = $dto->engineer;
            if ($oldIsNoRev && !$newIsNoRev) {
                $snap['awaiting_data_save'] = true;
            } elseif ($isProcessed) {
                unset($snap['awaiting_data_save']);
            }

            $revHistory->update([
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $dto->date,
                'description'       => $dto->description,
                'engineer'          => $dto->engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $snap,
            ]);

            if ($header->revision === $revHistory->revision || $header->revisionHistories()->count() === 1) {
                $header->update([
                    'revision'             => $normRevision,
                    'revision_category'    => $dto->category,
                    'revision_description' => $dto->description,
                ]);
            }

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $revHistory, $dto): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'PFMEA',
                        'Pembaruan Catatan Revisi (Rev ' . $revHistory->revision . ')',
                        $dto->description
                    );
                }, 'PFMEA Revision Update Notification');
            }

            return ['success' => true, 'message' => 'Catatan revisi berhasil diperbarui.'];
        }, 'PFMEA Update Revision');
    }

    public function destroyPfmeaRevision(int $historyId): array
    {
        $revHistory = PfmeaRevisionHistory::findOrFail($historyId);
        $header = PfmeaHeader::findOrFail($revHistory->pfmea_header_id);

        if ($header->revisionHistories()->count() <= 1) {
            return [
                'success' => false,
                'message' => 'Tidak dapat menghapus catatan revisi. Minimal harus ada 1 catatan revisi dalam dokumen.',
            ];
        }

        return $this->executeInTransaction(function () use ($revHistory, $header): array {
            $revHistory->delete();

            $this->resequenceHistories($header->revisionHistories(), $header, 'pfmea_revision');

            return ['success' => true, 'message' => 'Catatan revisi berhasil dihapus dan urutan penomoran diperbarui secara otomatis.'];
        }, 'PFMEA Destroy Revision');
    }

    public function togglePfmeaRevision(int $historyId): array
    {
        return $this->toggleRevisionWithSaveGuard(PfmeaRevisionHistory::findOrFail($historyId));
    }

    // =========================================================================
    // QCPC REVISION
    // =========================================================================

    public function storeQcpcRevision(int $headerId, RevisionDto $dto, User $user): array
    {
        $header = QcpcHeader::findOrFail($headerId);

        return $this->executeInTransaction(function () use ($header, $dto, $user): array {
            $engineer = $dto->engineer ?: ($user->name ?? 'Engineer');
            $date = $dto->date ?: date('Y-m-d');

            $normRevision = self::normalizeRevisionString($dto->revision);
            $hasHistories = $header->revisionHistories()->exists();
            $isNoRev = ($normRevision === 'No Rev');
            $categoryLower = strtolower(trim((string) $dto->category));

            if ($hasHistories && $isNoRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi 'No Rev' hanya berlaku untuk dokumen rilis awal. Silakan pilih nomor revisi bernomor (contoh: Rev. 02).",
                ];
            }

            if ($hasHistories && in_array($categoryLower, ['new', 'new release', 'rilis baru', 'rilis awal'], true)) {
                return [
                    'success' => false,
                    'message' => "Kategori 'New (Rilis Baru / Awal)' hanya berlaku untuk rilis perdana dokumen. Untuk penambahan revisi lanjutan, silakan pilih kategori Engineering Change Request (Internal) atau Engineering Change Instruction (Customer).",
                ];
            }

            // Check normalized match against all existing histories
            $existingHistories = $header->revisionHistories()->get();
            $existingRevs = $existingHistories->pluck('revision')
                ->map(fn($r) => self::normalizeRevisionString($r))
                ->toArray();

            foreach ($existingRevs as $ehNorm) {
                if ($ehNorm === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah terdaftar pada dokumen ini. Tidak dapat menimpa revisi yang sudah ada. Silakan gunakan nomor revisi berikutnya.",
                    ];
                }
            }

            // Validasi urutan penomoran revisi harus sekuensial (+1)
            $nextNum = 1;
            while (in_array('Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT), $existingRevs, true)) {
                $nextNum++;
            }
            $expectedNextRev = 'Rev. ' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);

            if (!$isNoRev && $normRevision !== $expectedNextRev) {
                return [
                    'success' => false,
                    'message' => "Nomor revisi harus berurutan. Revisi berikutnya yang harus digunakan adalah '{$expectedNextRev}'.",
                ];
            }

            $isProcessed = $hasHistories ? false : $isNoRev;

            // Lock and ensure the latest prior history has the current document snapshot before switching revision
            $latestPrior = $header->revisionHistories()->reorder('id', 'desc')->first();
            if ($latestPrior) {
                $latestPrior->update([
                    'header_snapshot'  => \App\Services\Qcpc\QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot' => \App\Services\Qcpc\QcpcService::buildDetailsSnapshot($header),
                ]);
            }

            // Backfill any older existing histories if their snapshot is empty
            foreach ($existingHistories as $eh) {
                if ($latestPrior && $eh->id === $latestPrior->id) {
                    continue;
                }
                if (empty($eh->header_snapshot)) {
                    $snap = \App\Services\Qcpc\QcpcService::buildHeaderSnapshot($header);
                    $snap['revision'] = $eh->revision;
                    $snap['revision_category'] = $eh->revision_category;
                    $snap['revision_description'] = $eh->description;
                    if ($eh->revision_date) {
                        $snap['publish_date'] = is_string($eh->revision_date) ? $eh->revision_date : $eh->revision_date->format('Y-m-d');
                    }
                    $eh->update([
                        'header_snapshot'  => $snap,
                        'details_snapshot' => $eh->details_snapshot ?: \App\Services\Qcpc\QcpcService::buildDetailsSnapshot($header),
                    ]);
                }
            }


            $header->update([
                'revision'             => $normRevision,
                'revision_category'    => $dto->category,
                'revision_description' => $dto->description ?: $header->revision_description,
            ]);

            $headerSnapshot = \App\Services\Qcpc\QcpcService::buildHeaderSnapshot($header);
            if (!$isProcessed) {
                $headerSnapshot['awaiting_data_save'] = true;
            }

            QcpcRevisionHistory::create([
                'qcpc_header_id'    => $header->id,
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $date,
                'description'       => $dto->description,
                'engineer'          => $engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $headerSnapshot,
                'details_snapshot'  => \App\Services\Qcpc\QcpcService::buildDetailsSnapshot($header),
            ]);

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $dto, $normRevision): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'QCPC',
                        'Penambahan Histori Revisi Baru (' . $normRevision . ')',
                        $dto->description
                    );
                }, 'QCPC Revision Change Notification');
            }

            return ['success' => true, 'message' => 'Histori revisi baru berhasil ditambahkan.'];
        }, 'QCPC Store Revision');
    }

    public function updateQcpcRevision(int $historyId, RevisionDto $dto): array
    {
        $revHistory = QcpcRevisionHistory::findOrFail($historyId);
        $header = QcpcHeader::findOrFail($revHistory->qcpc_header_id);

        return $this->executeInTransaction(function () use ($revHistory, $header, $dto, $historyId): array {
            $normRevision = self::normalizeRevisionString($dto->revision);
            $existingHistories = $header->revisionHistories()->where('id', '!=', $historyId)->get();
            foreach ($existingHistories as $eh) {
                if (self::normalizeRevisionString($eh->revision) === $normRevision) {
                    return [
                        'success' => false,
                        'message' => "Nomor revisi '{$normRevision}' sudah digunakan pada catatan revisi lain di dokumen ini.",
                    ];
                }
            }

            $oldIsNoRev = (self::normalizeRevisionString($revHistory->revision) === 'No Rev');
            $newIsNoRev = ($normRevision === 'No Rev');

            $isProcessed = (bool) $revHistory->is_processed;
            if ($oldIsNoRev && !$newIsNoRev) {
                $isProcessed = false; // Berubah dari Rilis Awal menjadi revisi baru -> status harus Pending (false)
            } elseif (!$oldIsNoRev && $newIsNoRev) {
                $isProcessed = true; // Berubah menjadi Rilis Awal -> status otomatis Processed (true)
            }

            $snap = $revHistory->header_snapshot ?: \App\Services\Qcpc\QcpcService::buildHeaderSnapshot($header);
            $snap['revision'] = $normRevision;
            $snap['revision_category'] = $dto->category;
            $snap['revision_description'] = $dto->description;
            $snap['publish_date'] = $dto->date;
            if ($oldIsNoRev && !$newIsNoRev) {
                $snap['awaiting_data_save'] = true;
            } elseif ($isProcessed) {
                unset($snap['awaiting_data_save']);
            }

            $revHistory->update([
                'revision'          => $normRevision,
                'revision_category' => $dto->category,
                'revision_date'     => $dto->date,
                'description'       => $dto->description,
                'engineer'          => $dto->engineer,
                'is_processed'      => $isProcessed,
                'header_snapshot'   => $snap,
            ]);

            if ($header->revision === $revHistory->revision || $header->revisionHistories()->count() === 1) {
                $header->update([
                    'revision'             => $normRevision,
                    'revision_category'    => $dto->category,
                    'revision_description' => $dto->description,
                ]);
            }

            if (strtolower((string) $header->approval_status) === 'approved') {
                $this->executeSafely(function () use ($header, $revHistory, $dto): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'QCPC',
                        'Pembaruan Catatan Revisi (Rev ' . $revHistory->revision . ')',
                        $dto->description
                    );
                }, 'QCPC Revision Update Notification');
            }

            return ['success' => true, 'message' => 'Catatan revisi berhasil diperbarui.'];
        }, 'QCPC Update Revision');
    }

    public function destroyQcpcRevision(int $historyId): array
    {
        $revHistory = QcpcRevisionHistory::findOrFail($historyId);
        $header = QcpcHeader::findOrFail($revHistory->qcpc_header_id);

        if ($header->revisionHistories()->count() <= 1) {
            return [
                'success' => false,
                'message' => 'Tidak dapat menghapus catatan revisi. Minimal harus ada 1 catatan revisi dalam dokumen.',
            ];
        }

        return $this->executeInTransaction(function () use ($revHistory, $header): array {
            $revHistory->delete();

            $this->resequenceHistories($header->revisionHistories(), $header);

            return ['success' => true, 'message' => 'Catatan revisi berhasil dihapus dan urutan penomoran diperbarui secara otomatis.'];
        }, 'QCPC Destroy Revision');
    }

    public function toggleQcpcRevision(int $historyId): array
    {
        return $this->toggleRevisionWithSaveGuard(QcpcRevisionHistory::findOrFail($historyId));
    }

    /**
     * Block checklist completion until table/document data has been edited and saved for this revision.
     */
    private function toggleRevisionWithSaveGuard(Model $revHistory): array
    {
        $isCurrentlyProcessed = (bool) $revHistory->is_processed;
        if (!$isCurrentlyProcessed && !empty($revHistory->header_snapshot['awaiting_data_save'])) {
            return [
                'success' => false,
                'message' => 'Revisi belum dapat diceklis: silakan edit/tambah data pada tabel lalu klik Save Data terlebih dahulu.',
            ];
        }

        $revHistory->update(['is_processed' => !$isCurrentlyProcessed]);

        return ['success' => true, 'message' => 'Status checklist revisi berhasil diperbarui.'];
    }

    // =========================================================================
    // HELPER: RESEQUENCE REVISIONS
    // =========================================================================

    /**
     * Re-sequence remaining numbered revisions (Rev. 01, Rev. 02, ...) sequentially,
     * keeping 'No Rev' intact at the start, and synchronize header document.
     *
     * @param \Illuminate\Database\Eloquent\Relations\HasMany $relation
     * @param \Illuminate\Database\Eloquent\Model $header
     * @param string $dateColumn
     * @return void
     */
    private function resequenceHistories(
        $relation,
        $header,
        string $dateColumn = 'revision_date'
    ): void {
        $histories = $relation->orderBy('id', 'asc')->get();
        $counter = 1;

        foreach ($histories as $history) {
            $revStr = strtolower(trim((string) $history->revision));
            $isNoRev = in_array($revStr, ['no rev', 'norev', '-', '0', '00', ''], true);

            if ($isNoRev) {
                continue;
            }

            $newRevName = 'Rev. ' . str_pad((string) $counter, 2, '0', STR_PAD_LEFT);
            if ($history->revision !== $newRevName) {
                $history->update(['revision' => $newRevName]);
            }
            $counter++;
        }

        $latest = (clone $relation)->reorder('id', 'desc')->first();
        if ($latest) {
            $updateData = [
                'revision'             => $latest->revision,
                'revision_category'    => $latest->revision_category,
                'revision_description' => $latest->description,
            ];

            if ($dateColumn === 'pfmea_revision') {
                $updateData['pfmea_revision'] = $latest->revision_date;
            }

            $header->update($updateData);
        }
    }
}

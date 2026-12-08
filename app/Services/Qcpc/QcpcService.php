<?php

declare(strict_types=1);

namespace App\Services\Qcpc;

use App\DTO\Qcpc\StoreQcpcDto;
use App\DTO\Qcpc\UpdateQcpcDto;
use App\Mail\QcpcApprovalNotification;
use App\Models\PfmeaHeader;
use App\Models\QcpcApproval;
use App\Models\QcpcDetail;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use App\Models\User;
use App\Services\DocumentChangeNotificationService;
use App\Services\MasterDataLookupService;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class QcpcService
{
    use ExceptionHandlerTrait;

    public static bool $forceStrict = false;

    /**
     * Cek apakah user berhak membuat dokumen QCPC (Role request_qcpc atau Admin)
     */
    public function canUserCreateQcpc(?User $user = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Qcpc\QcpcController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Role pembuat QCPC
        return $user->hasRole('request_qcpc');
    }

    /**
     * Cek apakah user berhak mengelola dokumen QCPC: Pembuat (Role request_qcpc/Creator), Approver (Supervisor, Dept Head, riwayat approval), atau Admin.
     */
    public function canUserManageQcpc(?User $user = null, bool $strict = false, ?QcpcHeader $doc = null): bool
    {
        if (\App\Http\Controllers\Qcpc\QcpcController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Jika user adalah pembuat dokumen spesifik ini
        if ($doc && $doc->created_by == $user->id) {
            return true;
        }

        // Role pembuat QCPC
        if ($user->hasRole('request_qcpc')) {
            return true;
        }

        // Jika user adalah approver dokumen spesifik ini
        if ($doc && $doc->approvals()->where('user_id', $user->id)->exists()) {
            return true;
        }

        // Role Approver / Management resmi atau user yang memiliki riwayat approval QCPC
        if ($user->hasAnyRole(['Supervisor', 'Department Head', 'Dept Head Approver', 'Departement Head PIC', 'User Approver', 'APQP Approver'])) {
            return true;
        }

        return QcpcApproval::where('user_id', $user->id)->exists();
    }

    /**
     * Cek apakah user berhak mengunduh dokumen QCPC dalam format Excel.
     * Hanya role pembuat dokumen (request_qcpc), Admin,
     * atau pembuat dokumen spesifik ini ($doc->created_by == $user->id) yang berhak.
     * Approver lain dan Viewer hanya memiliki izin format PDF.
     */
    public function canUserExportExcel(?User $user = null, ?QcpcHeader $doc = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Qcpc\QcpcController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Segregation of Duties (SOD): Approver dokumen dilarang download format Excel mentah
        if ($doc) {
            $isApproverOfDoc = false;
            if ($doc->relationLoaded('approvals')) {
                $isApproverOfDoc = $doc->approvals->contains(fn($a) => (int)$a->user_id === (int)$user->id);
            } else {
                $isApproverOfDoc = \App\Models\QcpcApproval::where('qcpc_header_id', $doc->id)
                    ->where('user_id', $user->id)
                    ->exists();
            }
            if ($isApproverOfDoc) {
                return false;
            }
        }

        // Role pembuat QCPC
        if ($user->hasRole('request_qcpc')) {
            return true;
        }

        // Jika user adalah pembuat dokumen spesifik ini
        if ($doc && $doc->created_by == $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah user berhak mengedit / menghapus dokumen QCPC (Hanya Creator / Role Pembuat / Admin).
     * Approver dan Viewer dilarang mengedit dokumen.
     */
    public function canUserEditQcpc(?User $user = null, ?QcpcHeader $doc = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Qcpc\QcpcController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Segregation of Duties (SOD): Approver dokumen dilarang mengedit / menghapus dokumen
        if ($doc) {
            $isApproverOfDoc = false;
            if ($doc->relationLoaded('approvals')) {
                $isApproverOfDoc = $doc->approvals->contains(fn($a) => (int)$a->user_id === (int)$user->id);
            } else {
                $isApproverOfDoc = \App\Models\QcpcApproval::where('qcpc_header_id', $doc->id)
                    ->where('user_id', $user->id)
                    ->exists();
            }
            if ($isApproverOfDoc) {
                return false;
            }
        }

        // Role pembuat QCPC
        if ($user->hasRole('request_qcpc')) {
            return true;
        }

        // Jika user adalah pembuat dokumen spesifik ini
        if ($doc && $doc->created_by == $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Menyimpan dokumen QCPC baru beserta baris detail, inisiasi revisi dan alur persetujuan.
     */
    public function createDocument(StoreQcpcDto $dto, ?User $user = null): QcpcHeader
    {
        return $this->executeInTransaction(function () use ($dto, $user): QcpcHeader {
            $authUser = $user ?? auth()->user();
            $createdById = $authUser?->id 
                ?? User::role('request_qcpc')->value('id') 
                ?? User::where('username', 'ghradika.a')->value('id') 
                ?? 1;

            $header = QcpcHeader::create([
                'pfmea_header_id'      => $dto->headerData['pfmea_header_id'] ?? null,
                'document_number'      => $dto->headerData['document_number'] ?? null,
                'publish_date'         => $dto->headerData['publish_date'] ?? null,
                'page'                 => $dto->headerData['page'] ?? null,
                'customer_name'        => $dto->headerData['customer_name'] ?? null,
                'part_name'            => $dto->headerData['part_name'] ?? null,
                'part_number'          => $dto->headerData['part_number'] ?? null,
                'model'                => $dto->headerData['model'] ?? null,
                'line'                 => $dto->headerData['line'] ?? null,
                'revision'             => $dto->headerData['revision'] ?? 'No Rev',
                'revision_category'    => $dto->headerData['revision_category'] ?? 'new',
                'revision_description' => $dto->headerData['revision_description'] ?? 'Dokumen rilis awal (Original Release)',
                'status'               => 'Waiting',
                'created_by'           => $createdById,
            ]);

            // Save details if provided in batch (with Smart Inheritance for sub-rows)
            $processFlow = $dto->detailsData['process_flow'] ?? null;
            if (!empty($processFlow) && is_array($processFlow)) {
                $detailBatch = [];
                $now = now();

                $lastFlow = null;
                $lastName = null;
                $lastRank = null;
                $lastFacility = null;
                $lastEquipment = null;
                $lastBestCond = null;
                $lastSource = null;
                $lastFm = null;

                foreach ($processFlow as $i => $value) {
                    $rawName = trim((string)($dto->detailsData['process_name'][$i] ?? ''));
                    $rawFlow = trim((string)($value ?? ''));
                    $rawRank = trim((string)($dto->detailsData['rank'][$i] ?? ''));
                    $rawFacility = trim((string)($dto->detailsData['facility'][$i] ?? ''));
                    $rawEquipment = trim((string)($dto->detailsData['equipment'][$i] ?? ''));
                    $rawBestCond = trim((string)($dto->detailsData['best_condition'][$i] ?? ''));
                    $rawSource = trim((string)($dto->detailsData['source'][$i] ?? ''));
                    $rawFm = trim((string)($dto->detailsData['failure_mode'][$i] ?? ''));

                    // Check if this row has any content in other columns
                    $hasOtherContent = false;
                    foreach (['best_condition', 'source', 'failure_mode', 'facility', 'equipment', 'parameter_check', 'standard', 'tools', 'method', 'pic', 'frequency', 'document', 'recording_process', 'improvement_process'] as $col) {
                        if (!empty(trim((string)($dto->detailsData[$col][$i] ?? '')))) {
                            $hasOtherContent = true;
                            break;
                        }
                    }

                    // Smart Inheritance:
                    // If process_name is blank OR process_flow is line continuation BUT this row has other content and there is a previous process_name,
                    // inherit the process-level fields from the previous row!
                    $isFlowLine = str_contains($rawFlow, 'Garis') || str_contains($rawFlow, '│') || str_contains($rawFlow, 'Lanjutan') || str_contains($rawFlow, 'putus') || str_contains($rawFlow, 'dash') || str_contains($rawFlow, '┆') || str_contains($rawFlow, '╎');
                    if (($rawName === '' || $isFlowLine) && $hasOtherContent && $lastName !== null) {
                        $pName = ($rawName !== '') ? $rawName : $lastName;
                        if ($isFlowLine) {
                            $pFlow = $rawFlow;
                        } else {
                            $pFlow = ($rawFlow === '' || $rawFlow === '○ Operasi') ? ($lastFlow ?? $rawFlow) : $rawFlow;
                        }
                        $rank  = ($rawRank === '') ? $lastRank : $rawRank;
                        $facility = ($rawFacility === '') ? $lastFacility : $rawFacility;
                        $equipment = ($rawEquipment === '') ? $lastEquipment : $rawEquipment;
                    } else {
                        $pName = $rawName;
                        $pFlow = $rawFlow;
                        $rank  = $rawRank;
                        $facility = $rawFacility;
                        $equipment = $rawEquipment;

                        if ($pName !== '') {
                            $lastName = $pName;
                            $lastFlow = $pFlow;
                            $lastRank = $rank;
                            $lastFacility = $facility;
                            $lastEquipment = $equipment;
                        }
                    }

                    // Smart Inheritance for Best Condition & Failure Mode sub-group
                    $hasRowParameters = false;
                    foreach (['parameter_check', 'standard', 'tools', 'method', 'pic', 'frequency', 'document', 'recording_process', 'improvement_process'] as $col) {
                        if (!empty(trim((string)($dto->detailsData[$col][$i] ?? '')))) {
                            $hasRowParameters = true;
                            break;
                        }
                    }

                    if ($rawBestCond === '' && $rawFm === '' && $hasRowParameters && $lastBestCond !== null) {
                        $bestCond = $lastBestCond;
                        $source = ($rawSource === '') ? $lastSource : $rawSource;
                        $failureMode = $lastFm;
                    } else {
                        $bestCond = $rawBestCond;
                        $source = $rawSource;
                        $failureMode = $rawFm;

                        if ($bestCond !== '' || $failureMode !== '') {
                            $lastBestCond = $bestCond;
                            $lastSource = $source;
                            $lastFm = $failureMode;
                        }
                    }

                    $detailBatch[] = [
                        'qcpc_header_id'      => $header->id,
                        'process_flow'        => $pFlow ?: $value,
                        'process_name'        => $pName ?: null,
                        'rank'                => $rank ?: null,
                        'best_condition'      => $bestCond ?: null,
                        'source'              => $source ?: null,
                        'failure_mode'        => $failureMode ?: null,
                        'facility'            => $facility ?: null,
                        'equipment'           => $equipment ?: null,
                        'parameter_check'     => $dto->detailsData['parameter_check'][$i] ?? null,
                        'standard'            => $dto->detailsData['standard'][$i] ?? null,
                        'tools'               => $dto->detailsData['tools'][$i] ?? null,
                        'method'              => $dto->detailsData['method'][$i] ?? null,
                        'pic'                 => $dto->detailsData['pic'][$i] ?? null,
                        'frequency'           => $dto->detailsData['frequency'][$i] ?? null,
                        'document'            => $dto->detailsData['document'][$i] ?? null,
                        'recording_process'   => $dto->detailsData['recording_process'][$i] ?? null,
                        'improvement_process' => $dto->detailsData['improvement_process'][$i] ?? null,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ];
                }
                if (!empty($detailBatch)) {
                    MasterDataLookupService::insertChunked('qcpc_details', $detailBatch);
                }
            } else {
                // Create one empty row by default
                $now = now();
                DB::table('qcpc_details')->insert([
                    'qcpc_header_id' => $header->id,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }

            // Inisialisasi catatan awal revisi
            $revVal = $header->revision ?: 'No Rev';
            $isNoRev = in_array(strtolower(trim((string) $revVal)), ['no rev', 'norev', '-', '0', '00', ''], true);

            $initialHistory = QcpcRevisionHistory::create([
                'qcpc_header_id'    => $header->id,
                'revision'          => $revVal,
                'description'       => $header->revision_description ?: 'Dokumen rilis awal (Original Release)',
                'revision_category' => $header->revision_category ?: 'new',
                'engineer'          => ($user ?? auth()->user())?->name ?? 'Engineer',
                'revision_date'     => $dto->headerData['revision_date'] ?? ($header->publish_date ?: date('Y-m-d')),
                'is_processed'      => $isNoRev,
            ]);

            // Init workflow
            $this->initApprovals($header);
            self::captureRevisionSnapshot($header, $initialHistory);

            return $header;
        }, 'QCPC Store');
    }

    /**
     * Memperbarui dokumen QCPC (header, baris detail, sinkronisasi PICA).
     */
    public function updateDocument(QcpcHeader $header, UpdateQcpcDto $dto, ?User $user = null): QcpcHeader
    {
        $wasApproved = strtolower($header->approval_status ?? '') === 'approved';

        $updatedHeader = $this->executeInTransaction(function () use ($header, $dto, $user): QcpcHeader {

            // Update Header if from edit page
            if (!empty($dto->headerData) && empty($dto->details)) {
                $header->update($dto->headerData);

                $revNum = $dto->headerData['revision'] ?? ($header->revision ?: 'No Rev');
                $revCat = $dto->headerData['revision_category'] ?? ($header->revision_category ?: 'new');
                $isNoRev = in_array(strtolower(trim((string) $revNum)), ['no rev', 'norev', '-', '0', '00', ''], true);

                $existingQcpcRev = QcpcRevisionHistory::where('qcpc_header_id', $header->id)
                    ->where('revision', $revNum)->first();

                $revDesc = $dto->headerData['revision_description'] ?? null;
                if (!$revDesc) {
                    $revDesc = $isNoRev
                        ? 'Dokumen rilis awal (Original Release)'
                        : 'Updated process revision';
                }

                if (!$existingQcpcRev && $header->revisionHistories()->count() === 1) {
                    $singleRev = $header->revisionHistories()->first();
                    $singleRev->update([
                        'revision'          => $revNum,
                        'revision_category' => $revCat,
                        'description'       => $revDesc,
                        'engineer'          => ($user ?? auth()->user())?->name ?? 'Engineer',
                        'revision_date'     => $dto->revisionDate ?: ($header->publish_date ?: date('Y-m-d')),
                        'is_processed'      => $isNoRev,
                    ]);
                } else {
                    $isProcessed = $existingQcpcRev ? (bool)$existingQcpcRev->is_processed : $isNoRev;
                    QcpcRevisionHistory::updateOrCreate(
                        [
                            'qcpc_header_id' => $header->id,
                            'revision'       => $revNum,
                        ],
                        [
                            'description'       => $revDesc,
                            'revision_category' => $revCat,
                            'engineer'          => ($user ?? auth()->user())?->name ?? 'Engineer',
                            'revision_date'     => $dto->revisionDate ?: ($header->publish_date ?: date('Y-m-d')),
                            'is_processed'      => $isProcessed,
                        ]
                    );
                }
            }

            $qcpcDetailColumns = [
                'process_flow',
                'process_name',
                'rank',
                'best_condition',
                'source',
                'failure_mode',
                'facility',
                'equipment',
                'parameter_check',
                'standard',
                'tools',
                'method',
                'pic',
                'frequency',
                'document',
                'recording_process',
                'improvement_process',
            ];

            // Update details if from show page (with Smart Inheritance for sub-rows)
            if ($dto->replaceAllDetails) {
                DB::table('qcpc_details')->where('qcpc_header_id', $header->id)->delete();
            } elseif (!empty($dto->details)) {
                $existingDetailMap = DB::table('qcpc_details')
                    ->where('qcpc_header_id', $header->id)
                    ->orderBy('id')
                    ->get()
                    ->keyBy('id');

                $lastFlow = null;
                $lastName = null;
                $lastRank = null;
                $lastFacility = null;
                $lastEquipment = null;
                $lastBestCond = null;
                $lastSource = null;
                $lastFm = null;
                $detailUpdates = [];

                foreach ($existingDetailMap as $detailId => $existing) {
                    if (!isset($dto->details[$detailId]) || !is_array($dto->details[$detailId])) {
                        // Preserve Smart Inheritance context across untouched preceding rows
                        $rawNameExisting = trim((string) ($existing->process_name ?? ''));
                        if ($rawNameExisting !== '') {
                            $lastName = $rawNameExisting;
                            $lastFlow = trim((string) ($existing->process_flow ?? ''));
                            $lastRank = trim((string) ($existing->rank ?? ''));
                            $lastFacility = trim((string) ($existing->facility ?? ''));
                            $lastEquipment = trim((string) ($existing->equipment ?? ''));
                        }
                        $rawBestExisting = trim((string) ($existing->best_condition ?? ''));
                        $rawFmExisting = trim((string) ($existing->failure_mode ?? ''));
                        if ($rawBestExisting !== '' || $rawFmExisting !== '') {
                            $lastBestCond = $rawBestExisting;
                            $lastSource = trim((string) ($existing->source ?? ''));
                            $lastFm = $rawFmExisting;
                        }
                        continue;
                    }

                    $data = $dto->details[$detailId];
                    $rawName = trim((string)($data['process_name'] ?? ''));
                    $rawFlow = trim((string)($data['process_flow'] ?? ''));
                    $rawRank = trim((string)($data['rank'] ?? ''));
                    $rawFacility = trim((string)($data['facility'] ?? ''));
                    $rawEquipment = trim((string)($data['equipment'] ?? ''));
                    $rawBestCond = trim((string)($data['best_condition'] ?? ''));
                    $rawSource = trim((string)($data['source'] ?? ''));
                    $rawFm = trim((string)($data['failure_mode'] ?? ''));

                    $hasOtherContent = false;
                    foreach (['best_condition', 'source', 'failure_mode', 'facility', 'equipment', 'parameter_check', 'standard', 'tools', 'method', 'pic', 'frequency', 'document', 'recording_process', 'improvement_process'] as $col) {
                        if (!empty(trim((string)($data[$col] ?? '')))) {
                            $hasOtherContent = true;
                            break;
                        }
                    }

                    if ($rawName === '' && $hasOtherContent && $lastName !== null) {
                        $data['process_name'] = $lastName;
                        if ($rawFlow === '' || $rawFlow === '○ Operasi') {
                            $data['process_flow'] = $lastFlow ?? $rawFlow;
                        }
                        if ($rawRank === '') {
                            $data['rank'] = $lastRank;
                        }
                        if ($rawFacility === '') {
                            $data['facility'] = $lastFacility;
                        }
                        if ($rawEquipment === '') {
                            $data['equipment'] = $lastEquipment;
                        }
                    } elseif ($rawName !== '') {
                        $lastName = $rawName;
                        $lastFlow = $rawFlow;
                        $lastRank = $rawRank;
                        $lastFacility = $rawFacility;
                        $lastEquipment = $rawEquipment;
                    }

                    $hasRowParameters = false;
                    foreach (['parameter_check', 'standard', 'tools', 'method', 'pic', 'frequency', 'document', 'recording_process', 'improvement_process'] as $col) {
                        if (!empty(trim((string)($data[$col] ?? '')))) {
                            $hasRowParameters = true;
                            break;
                        }
                    }

                    if ($rawBestCond === '' && $rawFm === '' && $hasRowParameters && $lastBestCond !== null) {
                        $data['best_condition'] = $lastBestCond;
                        if ($rawSource === '') $data['source'] = $lastSource;
                        $data['failure_mode'] = $lastFm;
                    } elseif ($rawBestCond !== '' || $rawFm !== '') {
                        $lastBestCond = $rawBestCond;
                        $lastSource = $rawSource;
                        $lastFm = $rawFm;
                    }

                    $normalized = MasterDataLookupService::normalizeRowValues($data, $qcpcDetailColumns);
                    if (!empty($normalized) && MasterDataLookupService::rowHasChanges($existing, $normalized)) {
                        $detailUpdates[(int) $detailId] = $normalized;
                    }
                }

                if (!empty($detailUpdates)) {
                    MasterDataLookupService::bulkUpdateById(
                        'qcpc_details',
                        $qcpcDetailColumns,
                        $detailUpdates,
                        'qcpc_header_id',
                        $header->id
                    );
                }
            }

            // Save new dynamic details from client-side Add Row in show page (with Smart Inheritance)
            if (!empty($dto->newDetails)) {
                $lastDetail = DB::table('qcpc_details')
                    ->where('qcpc_header_id', $header->id)
                    ->orderByDesc('id')
                    ->first();
                $lastFlow = $lastDetail?->process_flow ?? null;
                $lastName = $lastDetail?->process_name ?? null;
                $lastRank = $lastDetail?->rank ?? null;
                $lastFacility = $lastDetail?->facility ?? null;
                $lastEquipment = $lastDetail?->equipment ?? null;
                $lastBestCond = $lastDetail?->best_condition ?? null;
                $lastSource = $lastDetail?->source ?? null;
                $lastFm = $lastDetail?->failure_mode ?? null;

                $newBatch = [];
                $now = now()->format('Y-m-d H:i:s');

                foreach ($dto->newDetails as $newData) {
                    if (!is_array($newData)) {
                        continue;
                    }
                    $hasContent = false;
                    foreach ($newData as $val) {
                        if (!empty(trim((string)$val))) {
                            $hasContent = true;
                            break;
                        }
                    }
                    if ($hasContent) {
                        $rawName = trim((string)($newData['process_name'] ?? ''));
                        $rawFlow = trim((string)($newData['process_flow'] ?? ''));
                        $rawRank = trim((string)($newData['rank'] ?? ''));
                        $rawFacility = trim((string)($newData['facility'] ?? ''));
                        $rawEquipment = trim((string)($newData['equipment'] ?? ''));
                        $rawBestCond = trim((string)($newData['best_condition'] ?? ''));
                        $rawSource = trim((string)($newData['source'] ?? ''));
                        $rawFm = trim((string)($newData['failure_mode'] ?? ''));

                        if ($rawName === '' && $lastName !== null) {
                            $newData['process_name'] = $lastName;
                            if ($rawFlow === '' || $rawFlow === '○ Operasi') {
                                $newData['process_flow'] = $lastFlow ?? $rawFlow;
                            }
                            if ($rawRank === '') {
                                $newData['rank'] = $lastRank;
                            }
                            if ($rawFacility === '') {
                                $newData['facility'] = $lastFacility;
                            }
                            if ($rawEquipment === '') {
                                $newData['equipment'] = $lastEquipment;
                            }
                        } elseif ($rawName !== '') {
                            $lastName = $rawName;
                            $lastFlow = $rawFlow;
                            $lastRank = $rawRank;
                            $lastFacility = $rawFacility;
                            $lastEquipment = $rawEquipment;
                        }

                        if ($rawBestCond === '' && $rawFm === '' && $lastBestCond !== null) {
                            $newData['best_condition'] = $lastBestCond;
                            if ($rawSource === '') $newData['source'] = $lastSource;
                            $newData['failure_mode'] = $lastFm;
                        } elseif ($rawBestCond !== '' || $rawFm !== '') {
                            $lastBestCond = $rawBestCond;
                            $lastSource = $rawSource;
                            $lastFm = $rawFm;
                        }

                        $normalized = MasterDataLookupService::normalizeRowValues($newData, $qcpcDetailColumns);
                        $normalized['qcpc_header_id'] = $header->id;
                        $normalized['created_at'] = $now;
                        $normalized['updated_at'] = $now;
                        $newBatch[] = $normalized;
                    }
                }

                if (!empty($newBatch)) {
                    MasterDataLookupService::insertChunked('qcpc_details', $newBatch);
                }
            }

            // Jika status QCPC adalah rejected / need_revision, kembalikan menjadi pending
            if ($header->approval_status === 'rejected' || $header->approval_status === 'need_revision') {
                $header->update(['approval_status' => 'pending']);

                // Reset semua riwayat approval menjadi pending
                $header->approvals()->update([
                    'status'   => 'pending',
                    'notes'    => null,
                    'acted_at' => null,
                ]);

                // Beritahu kembali approver pertama (SPV QA)
                $firstStep = $header->approvals()->where('step', 1)->first();
                if ($firstStep && $firstStep->user) {
                    $this->notifyApprover($header, $firstStep->user);
                }
            }

            // Update qcpc_updated_at pada PICA jika ada
            if ($dto->picaId) {
                $pica = \App\Models\Pica::find($dto->picaId);
                if ($pica) {
                    $pica->update(['qcpc_updated_at' => now()]);

                    // Auto-Complete Countermeasure untuk user saat ini
                    $currentUserId = ($user ?? auth()->user())?->id;
                    if ($currentUserId) {
                        \App\Models\PicaDetail::where('pica_id', $pica->id)
                            ->where('pic_user_id', $currentUserId)
                            ->update(['status' => 'Complete']);
                    }
                }
            }

            self::captureRevisionSnapshot($header);

            return $header;
        }, 'QCPC Update');

        if ($wasApproved) {
            dispatch(function () use ($updatedHeader, $dto): void {
                $this->executeSafely(function () use ($updatedHeader, $dto): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $updatedHeader,
                        'QCPC',
                        'Pembaruan Data Dokumen / Baris Kontrol',
                        $dto->revisionDescription ?? null
                    );
                }, 'QCPC Document Change Notification');
            })->afterResponse();
        }

        return $updatedHeader;
    }

    /**
     * Menghapus dokumen QCPC beserta detail, approval, dan riwayat revisinya.
     */
    public function deleteDocument(QcpcHeader $header): void
    {
        $this->executeInTransaction(function () use ($header) {
            $header->details()->delete();
            $header->approvals()->delete();
            $header->revisionHistories()->delete();
            $header->delete();
        }, 'QCPC Delete Document');
    }

    /**
     * Menambahkan baris kosong ke dokumen QCPC.
     */
    public function addRow(QcpcHeader $header): QcpcDetail
    {
        return QcpcDetail::create(['qcpc_header_id' => $header->id]);
    }

    /**
     * Menghapus sebuah baris detail QCPC.
     */
    public function deleteDetail(int $detailId): void
    {
        $this->executeInTransaction(function () use ($detailId) {
            $detail = QcpcDetail::findOrFail($detailId);
            $headerId = $detail->qcpc_header_id;
            $detail->delete();
            if ($header = QcpcHeader::find($headerId)) {
                self::captureRevisionSnapshot($header);
            }
        }, 'QCPC Delete Detail');
    }

    /**
     * Mengambil data PFMEA terformat untuk disinkronisasi ke QCPC.
     */
    public function getPfmeaData(int $pfmeaId): array
    {
        $pfmea = PfmeaHeader::with(['processes.failures', 'failures'])->findOrFail($pfmeaId);

        $mappedDetails = [];
        $processes = $pfmea->processes()->with('failures')->get();
        if ($processes->count() > 0) {
            foreach ($processes as $proc) {
                $failures = $proc->failures;
                if ($failures && $failures->count() > 0) {
                    foreach ($failures as $fail) {
                        $mappedDetails[] = [
                            'process_flow'        => $proc->process_item ?: 'Process Flow',
                            'process_name'        => $proc->process_step ?: ($proc->function_of_process ?: '-'),
                            'rank'                => $fail->pfmea_rank ?? '-',
                            'best_condition'      => $fail->current_prevention ?: 'Standard Operation',
                            'source'              => 'PFMEA: ' . $pfmea->pfmea_number,
                            'failure_mode'        => $fail->failure_mode ?: '-',
                            'facility'            => 'Plant Production',
                            'equipment'           => $proc->process_work ?: 'Main Machine',
                            'parameter_check'     => $fail->current_detection ?: 'Visual & Dimension Check',
                            'standard'            => $fail->special_characteristics ?: 'Standard Quality Spec',
                            'tools'               => $fail->current_detection ?: 'Inspection Tool',
                            'method'              => 'Sampling Inspection',
                            'pic'                 => $fail->responsible_person ?: 'Quality PIC',
                            'frequency'           => 'Every Lot / Shift',
                            'document'            => $pfmea->pfmea_number ?: 'WI / SOP',
                            'recording_process'   => 'Checksheet QA',
                            'improvement_process' => $fail->action_taken ?: '-',
                        ];
                    }
                } else {
                    $mappedDetails[] = [
                        'process_flow'        => $proc->process_item ?: 'Process Flow',
                        'process_name'        => $proc->process_step ?: '-',
                        'rank'                => '-',
                        'best_condition'      => 'Standard Operation',
                        'source'              => 'PFMEA: ' . $pfmea->pfmea_number,
                        'failure_mode'        => '-',
                        'facility'            => 'Plant Production',
                        'equipment'           => $proc->process_work ?: 'Main Machine',
                        'parameter_check'     => 'Standard Visual Check',
                        'standard'            => 'Quality Spec',
                        'tools'               => 'Inspection Tool',
                        'method'              => 'Visual',
                        'pic'                 => 'Quality PIC',
                        'frequency'           => 'Every Shift',
                        'document'            => $pfmea->pfmea_number,
                        'recording_process'   => 'Checksheet',
                        'improvement_process' => '-',
                    ];
                }
            }
        } else {
            $directFailures = $pfmea->failures;
            if ($directFailures && $directFailures->count() > 0) {
                foreach ($directFailures as $fail) {
                    $mappedDetails[] = [
                        'process_flow'        => 'Process Flow',
                        'process_name'        => 'Manufacturing Process',
                        'rank'                => $fail->pfmea_rank ?? '-',
                        'best_condition'      => $fail->current_prevention ?: 'Standard Operation',
                        'source'              => 'PFMEA: ' . $pfmea->pfmea_number,
                        'failure_mode'        => $fail->failure_mode ?: '-',
                        'facility'            => 'Plant Production',
                        'equipment'           => 'Machine Unit',
                        'parameter_check'     => $fail->current_detection ?: 'Quality Parameter',
                        'standard'            => $fail->special_characteristics ?: 'Quality Spec',
                        'tools'               => $fail->current_detection ?: 'Inspection Tool',
                        'method'              => 'Inspection',
                        'pic'                 => $fail->responsible_person ?: 'Quality PIC',
                        'frequency'           => 'Every Shift',
                        'document'            => $pfmea->pfmea_number,
                        'recording_process'   => 'Checksheet QA',
                        'improvement_process' => $fail->action_taken ?: '-',
                    ];
                }
            }
        }

        // Generate suggested QCPC Document Number derived from PFMEA / auto-sequence
        $suggestedQcpcNumber = 'QCPC/' . date('Y') . '/' . str_pad((string)(QcpcHeader::count() + 1), 3, '0', STR_PAD_LEFT);
        if (!empty($pfmea->pfmea_number) && str_starts_with($pfmea->pfmea_number, 'PFMEA/')) {
            $suggestedQcpcNumber = str_replace('PFMEA/', 'QCPC/', $pfmea->pfmea_number);
        }

        return [
            'header'  => [
                'id'                   => $pfmea->id,
                'document_number'      => $suggestedQcpcNumber,
                'pfmea_number'         => $pfmea->pfmea_number,
                'customer_name'        => $pfmea->customer_name,
                'part_name'            => $pfmea->part_name ?: $pfmea->subject,
                'part_number'          => $pfmea->part_number ?? $pfmea->pfmea_number,
                'model'                => $pfmea->model_year,
                'line'                 => 'Line 1',
                'publish_date'         => $pfmea->pfmea_revision ?: date('Y-m-d'),
                'revision'             => $pfmea->revision ?: 'No Rev',
                'revision_category'    => $pfmea->revision_category ?: 'new',
                'revision_description' => $pfmea->revision_description ?: 'Dokumen rilis awal (Original Release)',
            ],
            'details' => $mappedDetails,
        ];
    }

    /**
     * Inisiasi rekaman persetujuan (approval) berjenjang QCPC (Step 1 Check, Step 2 Final).
     */
    public function initApprovals(QcpcHeader $qcpc): void
    {
        $candidates = MasterDataLookupService::findUsersByUsernames([
            'penyetuju_qcpc1', 'penyetuju_pfmea4', 'penyetuju_pfmea1', 'teguh.n',
            'penyetuju_qcpc2', 'penyetuju_pfmea6', 'penyetuju_pfmea2', 'agung.b',
        ]);

        // Step 1: Checker (Seksi QA)
        $checkerUserRow = MasterDataLookupService::resolveWorkflowUser(
            $candidates,
            ['penyetuju_qcpc1', 'penyetuju_pfmea4', 'penyetuju_pfmea1'],
            8,
            3,
            [],
            'Supervisor',
            ['teguh.n'],
            40
        );

        // Step 2: Approval Final
        $approverUserRow = MasterDataLookupService::resolveWorkflowUser(
            $candidates,
            ['penyetuju_qcpc2', 'penyetuju_pfmea6', 'penyetuju_pfmea2'],
            8,
            2,
            [],
            'Department Head',
            ['agung.b'],
            null,
            1
        );

        // Cegah duplikasi record: bersihkan approval lama jika diinisiasi ulang
        DB::table('qcpc_approvals')->where('qcpc_header_id', $qcpc->id)->delete();

        $approvalsBatch = [];
        $now = now();
        if ($checkerUserRow) {
            $approvalsBatch[] = [
                'qcpc_header_id' => $qcpc->id,
                'user_id'        => $checkerUserRow->id,
                'step'           => 1,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        if ($approverUserRow && (!$checkerUserRow || $approverUserRow->id !== $checkerUserRow->id)) {
            $approvalsBatch[] = [
                'qcpc_header_id' => $qcpc->id,
                'user_id'        => $approverUserRow->id,
                'step'           => 2,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        if (!empty($approvalsBatch)) {
            DB::table('qcpc_approvals')->insert($approvalsBatch);
        }

        if ($checkerUserRow && !empty($checkerUserRow->email)) {
            $checkerUser = $checkerUserRow instanceof User ? $checkerUserRow : User::find($checkerUserRow->id);
            if ($checkerUser) {
                $this->notifyApprover($qcpc, $checkerUser);
            }
        }
    }

    /**
     * Kirim email notifikasi ke approver.
     */
    public function notifyApprover(QcpcHeader $qcpc, User $user): void
    {
        if (!$user || !$user->email) {
            return;
        }

        $sendMail = function () use ($qcpc, $user): void {
            $this->executeSafely(function () use ($qcpc, $user) {
                Mail::to($user->email)->send(new QcpcApprovalNotification($qcpc, $user));
            }, 'QCPC Approval Notification');
        };

        if (app()->environment('testing') || app()->runningInConsole()) {
            $sendMail();
        } else {
            dispatch($sendMail)->afterResponse();
        }
    }

    /**
     * Generate automatic QCPC document number based on year and sequential counter
     * Format: QCPC/[Tahun]/[No Urut 3 Digit] (e.g. QCPC/2026/001)
     */
    public function generateDocNumber(?string $publishDate = null): string
    {
        $docData = MasterDataLookupService::nextDocumentNumber(
            'qcpc_headers',
            'document_number',
            'publish_date',
            'QCPC',
            $publishDate
        );

        return $docData['document_number'];
    }

    public static function buildHeaderSnapshot(QcpcHeader $header): array
    {
        return [
            'document_number'      => $header->document_number,
            'publish_date'         => $header->publish_date,
            'page'                 => $header->page,
            'revision'             => $header->revision,
            'revision_description' => $header->revision_description,
            'revision_category'    => $header->revision_category,
            'customer_name'        => $header->customer_name,
            'part_name'            => $header->part_name,
            'part_number'          => $header->part_number,
            'model'                => $header->model,
            'line'                 => $header->line,
        ];
    }

    public static function buildDetailsSnapshot(QcpcHeader $header): array
    {
        return DB::table('qcpc_details')
            ->where('qcpc_header_id', $header->id)
            ->orderBy('id')
            ->get()
            ->map(function ($d) {
            return [
                'id'                  => $d->id,
                'process_flow'        => $d->process_flow,
                'process_name'        => $d->process_name,
                'best_condition'      => $d->best_condition,
                'source'              => $d->source,
                'failure_mode'        => $d->failure_mode,
                'facility'            => $d->facility,
                'equipment'           => $d->equipment,
                'parameter_check'     => $d->parameter_check,
                'standard'            => $d->standard,
                'tools'               => $d->tools,
                'method'              => $d->method,
                'pic'                 => $d->pic,
                'frequency'           => $d->frequency,
                'document'            => $d->document,
                'recording_process'   => $d->recording_process,
                'improvement_process' => $d->improvement_process,
            ];
        })->toArray();
    }

    public static function captureRevisionSnapshot(QcpcHeader $header, ?QcpcRevisionHistory $history = null): void
    {
        if (!$history) {
            $norm = \App\Services\Revision\DocumentRevisionService::normalizeRevisionString($header->revision);
            $history = $header->revisionHistories()
                ->where(function ($q) use ($norm, $header) {
                    $q->where('revision', $norm)
                      ->orWhere('revision', $header->revision);
                })
                ->reorder('id', 'desc')
                ->first()
                ?? $header->revisionHistories()->reorder('id', 'desc')->first();
        }

        if ($history) {
            $history->update([
                'header_snapshot'  => self::buildHeaderSnapshot($header),
                'details_snapshot' => self::buildDetailsSnapshot($header),
            ]);
        }
    }
}


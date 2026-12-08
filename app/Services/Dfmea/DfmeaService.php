<?php

declare(strict_types=1);

namespace App\Services\Dfmea;

use App\DTO\Dfmea\StoreDfmeaDto;
use App\DTO\Dfmea\UpdateDfmeaDto;
use App\Mail\DfmeaApprovalNotification;
use App\Models\DfmeaApproval;
use App\Models\DfmeaDetail;
use App\Models\DfmeaHeader;
use App\Models\DfmeaRevisionHistory;
use App\Models\PfmeaFailures;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaRevisionHistory;
use App\Models\User;
use App\Services\MasterDataLookupService;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DfmeaService
{
    use ExceptionHandlerTrait;

    /**
     * Generate automatic DFMEA document number based on year and sequential counter
     * Format: DFMEA/[Tahun]/[No Urut 3 Digit] (e.g. DFMEA/2026/001)
     */
    public function generateDocNumber(?string $publishDate = null): array
    {
        return MasterDataLookupService::nextDocumentNumber(
            'dfmea_headers',
            'document_number',
            'publish_date',
            'DFMEA',
            $publishDate
        );
    }

    /**
     * Menyimpan dokumen DFMEA baru beserta detail dan menginisiasi persetujuan (approval).
     */
    public function createDocument(StoreDfmeaDto $dto, ?User $user = null): DfmeaHeader
    {
        return $this->executeInTransaction(function () use ($dto, $user): DfmeaHeader {
            $revision = $dto->revision ?: 'No Rev';
            $defaultDesc = ($revision === 'No Rev' || $revision === '00' || $revision === '-')
                ? 'Dokumen rilis awal (Original Release)'
                : 'Initial design release';

            $publishDate = $dto->publishDate ?: date('Y-m-d');
            $docNumber = $dto->documentNumber;

            if (empty($docNumber)) {
                $generated = $this->generateDocNumber($publishDate);
                $docNumber = $generated['document_number'];
            }

            $revCategory = $dto->revisionCategory ?: 'new';
            $userId = $user ? $user->id : (auth()->id() ?? 1);

            $header = DfmeaHeader::create([
                'document_number'      => $docNumber,
                'publish_date'         => $publishDate,
                'revision'             => $revision,
                'revision_description' => $dto->revisionDescription ?: $defaultDesc,
                'revision_category'    => $revCategory,
                'customer_name'        => $dto->customerName,
                'part_name'            => $dto->partName,
                'part_number'          => $dto->partNumber,
                'model'                => $dto->model,
                'responsible_engineer' => $dto->responsibleEngineer,
                'status'               => 'Waiting',
                'created_by'           => $userId,
            ]);

            $engineerName = $dto->responsibleEngineer ?: ($user?->name ?? (auth()->user()?->name ?? 'Engineer'));
            $isNoRev = in_array(strtolower(trim((string) $revision)), ['no rev', 'norev', '-', '0', '00', ''], true);

            $initialHistory = DfmeaRevisionHistory::create([
                'dfmea_header_id'   => $header->id,
                'revision'          => $revision,
                'revision_category' => $revCategory,
                'revision_date'     => $dto->revisionDate ?: $publishDate,
                'description'       => $dto->revisionDescription ?: $defaultDesc,
                'engineer'          => $engineerName,
                'is_processed'      => $isNoRev,
            ]);

            $itemFunctions = $dto->details['item_function'] ?? null;
            if (is_array($itemFunctions) && !empty($itemFunctions)) {
                $detailsData = $dto->details;
                $detailBatch = [];
                $now = now();
                foreach ($itemFunctions as $i => $value) {
                    $detailBatch[] = [
                        'dfmea_header_id'    => $header->id,
                        'revision'           => $detailsData['revision_row'][$i] ?? ($detailsData['detail_revision'][$i] ?? $revision),
                        'item_function'      => $value,
                        'requirement'        => $detailsData['requirement'][$i] ?? null,
                        'failure_mode'       => $detailsData['failure_mode'][$i] ?? null,
                        'potential_effect'   => $detailsData['potential_effect'][$i] ?? null,
                        'severity'           => $detailsData['severity'][$i] ?? null,
                        'classification'     => $detailsData['classification'][$i] ?? null,
                        'potential_cause'    => $detailsData['potential_cause'][$i] ?? null,
                        'occurrence'         => $detailsData['occurrence'][$i] ?? null,
                        'current_prevention' => $detailsData['current_prevention'][$i] ?? null,
                        'current_detection'  => $detailsData['current_detection'][$i] ?? null,
                        'detection'          => $detailsData['detection'][$i] ?? null,
                        'rpn'                => $detailsData['rpn'][$i] ?? null,
                        'recommended_action' => $detailsData['recommended_action'][$i] ?? null,
                        'responsibility'     => $detailsData['responsibility'][$i] ?? null,
                        'target_date'        => $detailsData['target_date'][$i] ?? null,
                        'action_taken'       => $detailsData['action_taken'][$i] ?? null,
                        'severity_after'     => $detailsData['severity_after'][$i] ?? null,
                        'occurrence_after'   => $detailsData['occurrence_after'][$i] ?? null,
                        'detection_after'    => $detailsData['detection_after'][$i] ?? null,
                        'rpn_after'          => $detailsData['rpn_after'][$i] ?? null,
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ];
                }
                if (!empty($detailBatch)) {
                    MasterDataLookupService::insertChunked('dfmea_details', $detailBatch);
                }
            } else {
                $now = now();
                DB::table('dfmea_details')->insert([
                    'dfmea_header_id' => $header->id,
                    'revision'        => $revision,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
            }

            $this->initApprovals($header);
            self::captureRevisionSnapshot($header, $initialHistory);

            return $header;
        }, 'Create DFMEA Document');
    }

    /**
     * Memperbarui dokumen DFMEA (Header atau Detail).
     */
    public function updateDocument(int $id, UpdateDfmeaDto $dto, ?User $user = null): DfmeaHeader
    {
        $header = DfmeaHeader::findOrFail($id);
        $wasApproved = strtolower((string) ($header->approval_status ?? '')) === 'approved';

        $updatedHeader = $this->executeInTransaction(function () use ($header, $dto, $user): DfmeaHeader {
            if (!empty($dto->headerData)) {
                $header->update($dto->headerData);

                $revNum = $dto->headerData['revision'] ?? ($header->revision ?: 'No Rev');
                $revCat = $dto->headerData['revision_category'] ?? ($header->revision_category ?: 'new');
                $isNoRev = in_array(strtolower(trim((string) $revNum)), ['no rev', 'norev', '-', '0', '00', ''], true);

                $existingRev = DfmeaRevisionHistory::where('dfmea_header_id', $header->id)
                    ->where('revision', $revNum)
                    ->first();

                $engineer = $dto->headerData['responsible_engineer'] ?? ($user?->name ?? (auth()->user()?->name ?? 'Engineer'));
                $publishDate = $dto->headerData['publish_date'] ?? date('Y-m-d');
                $desc = $dto->headerData['revision_description'] ?? ($isNoRev ? 'Dokumen rilis awal (Original Release)' : 'Updated design revision');

                if (!$existingRev && $header->revisionHistories()->count() === 1) {
                    $singleRev = $header->revisionHistories()->first();
                    $singleRev->update([
                        'revision'          => $revNum,
                        'revision_category' => $revCat,
                        'description'       => $desc,
                        'engineer'          => $engineer,
                        'revision_date'     => $publishDate,
                        'is_processed'      => $isNoRev,
                    ]);
                } else {
                    $isProcessed = $existingRev ? (bool)$existingRev->is_processed : $isNoRev;
                    DfmeaRevisionHistory::updateOrCreate(
                        [
                            'dfmea_header_id' => $header->id,
                            'revision'        => $revNum,
                        ],
                        [
                            'description'       => $desc,
                            'revision_category' => $revCat,
                            'engineer'          => $engineer,
                            'revision_date'     => $publishDate,
                            'is_processed'      => $isProcessed,
                        ]
                    );
                }
            }

            $dfmeaDetailColumns = [
                'revision',
                'item_function',
                'requirement',
                'failure_mode',
                'potential_effect',
                'severity',
                'classification',
                'potential_cause',
                'occurrence',
                'current_prevention',
                'current_detection',
                'detection',
                'rpn',
                'recommended_action',
                'responsibility',
                'target_date',
                'action_taken',
                'severity_after',
                'occurrence_after',
                'detection_after',
                'rpn_after',
            ];
            $dfmeaIntColumns = [
                'severity',
                'occurrence',
                'detection',
                'rpn',
                'severity_after',
                'occurrence_after',
                'detection_after',
                'rpn_after',
            ];

            if ($dto->replaceAllDetails) {
                DB::table('dfmea_details')->where('dfmea_header_id', $header->id)->delete();
            } elseif (!empty($dto->details)) {
                $targetDetailIds = array_values(array_filter(array_map(static function ($id) {
                    return is_numeric($id) ? (int) $id : 0;
                }, array_keys($dto->details))));

                $existingDetailMap = !empty($targetDetailIds)
                    ? DB::table('dfmea_details')
                        ->where('dfmea_header_id', $header->id)
                        ->whereIn('id', $targetDetailIds)
                        ->get()
                        ->keyBy('id')
                    : collect();

                $detailUpdates = [];
                foreach ($dto->details as $detailId => $data) {
                    $detailIdInt = is_numeric($detailId) ? (int) $detailId : 0;
                    $existing = $existingDetailMap->get($detailIdInt);
                    if (!$existing || !is_array($data)) {
                        continue;
                    }

                    $normalized = MasterDataLookupService::normalizeRowValues(
                        $data,
                        $dfmeaDetailColumns,
                        $dfmeaIntColumns
                    );
                    if (!empty($normalized) && MasterDataLookupService::rowHasChanges($existing, $normalized)) {
                        $detailUpdates[$detailIdInt] = $normalized;
                    }
                }

                if (!empty($detailUpdates)) {
                    MasterDataLookupService::bulkUpdateById(
                        'dfmea_details',
                        $dfmeaDetailColumns,
                        $detailUpdates,
                        'dfmea_header_id',
                        $header->id
                    );
                }
            }

            if (!empty($dto->newDetails)) {
                $newBatch = [];
                $now = now()->format('Y-m-d H:i:s');
                foreach ($dto->newDetails as $newData) {
                    if (!is_array($newData)) {
                        continue;
                    }
                    $hasContent = false;
                    foreach ($newData as $val) {
                        if (!empty(trim((string) $val))) {
                            $hasContent = true;
                            break;
                        }
                    }
                    if ($hasContent) {
                        $normalized = MasterDataLookupService::normalizeRowValues(
                            $newData,
                            $dfmeaDetailColumns,
                            $dfmeaIntColumns
                        );
                        $normalized['dfmea_header_id'] = $header->id;
                        $normalized['created_at'] = $now;
                        $normalized['updated_at'] = $now;
                        $newBatch[] = $normalized;
                    }
                }
                if (!empty($newBatch)) {
                    MasterDataLookupService::insertChunked('dfmea_details', $newBatch);
                }
            }

            if ($header->approval_status === 'rejected' || $header->approval_status === 'need_revision') {
                $header->update(['approval_status' => 'pending']);

                $header->approvals()->update([
                    'status'   => 'pending',
                    'notes'    => null,
                    'acted_at' => null,
                ]);

                $firstStep = $header->approvals()->where('step', 1)->first();
                if ($firstStep && $firstStep->user) {
                    $this->notifyApprover($header, $firstStep->user);
                }
            }

            if ($dto->picaId) {
                $pica = \App\Models\Pica::find($dto->picaId);
                if ($pica) {
                    $pica->update(['dfmea_updated_at' => now()]);

                    \App\Models\PicaDetail::where('pica_id', $pica->id)
                        ->where('pic_user_id', $user ? $user->id : auth()->id())
                        ->update(['status' => 'Complete']);
                }
            }

            self::captureRevisionSnapshot($header);

            return $header;
        }, 'Update DFMEA Document');

        if ($wasApproved) {
            dispatch(function () use ($updatedHeader, $dto): void {
                $this->executeSafely(function () use ($updatedHeader, $dto): void {
                    \App\Services\DocumentChangeNotificationService::notifyOnDocumentChange(
                        $updatedHeader,
                        'DFMEA',
                        'Pembaruan Data Header / Detail Analisis',
                        $dto->revisionDescription
                    );
                }, 'DFMEA Document Change Notification');
            })->afterResponse();
        }

        return $updatedHeader;
    }

    /**
     * Menghapus dokumen DFMEA.
     */
    public function deleteDocument(int $id): bool
    {
        $header = DfmeaHeader::findOrFail($id);
        return (bool) $header->delete();
    }

    /**
     * Menambahkan baris kosong baru pada dokumen DFMEA.
     */
    public function addRow(int $id): DfmeaDetail
    {
        $header = DfmeaHeader::find($id);
        $rev = $header ? ($header->revision ?: 'No Rev') : 'No Rev';
        return DfmeaDetail::create([
            'dfmea_header_id' => $id,
            'revision'        => $rev,
        ]);
    }

    /**
     * Menghapus baris detail DFMEA.
     */
    public function deleteDetail(int $detailId): bool
    {
        $detail = DfmeaDetail::findOrFail($detailId);
        $headerId = $detail->dfmea_header_id;
        $deleted = (bool) $detail->delete();
        if ($deleted && ($header = DfmeaHeader::find($headerId))) {
            self::captureRevisionSnapshot($header);
        }
        return $deleted;
    }

    /**
     * Inisiasi alur persetujuan (approval) dokumen DFMEA.
     * Step 1: Check (M. Ridwan)
     * Step 2: Approval Final (Antony)
     */
    public function initApprovals(DfmeaHeader $dfmea): void
    {
        DB::table('dfmea_approvals')->where('dfmea_header_id', $dfmea->id)->delete();

        $candidates = MasterDataLookupService::findUsersByUsernames([
            'penyetuju_dfmea1', 'approver_dfmea_spv', 'approver_dfmea1', 'penyetuju_pfmea1', 'ridwan.m',
            'penyetuju_dfmea2', 'approver_dfmea_dept', 'approver_dfmea2', 'penyetuju_pfmea6', 'penyetuju_pfmea2', 'antony',
        ]);

        // Step 1: Checker
        $checkUserRow = MasterDataLookupService::resolveWorkflowUser(
            $candidates,
            ['penyetuju_dfmea1', 'approver_dfmea_spv', 'approver_dfmea1'],
            3,
            3,
            ['penyetuju_pfmea1'],
            'Supervisor',
            ['ridwan.m']
        );

        // Step 2: Approval Final
        $approvalUserRow = MasterDataLookupService::resolveWorkflowUser(
            $candidates,
            ['penyetuju_dfmea2', 'approver_dfmea_dept', 'approver_dfmea2'],
            3,
            2,
            ['penyetuju_pfmea6', 'penyetuju_pfmea2'],
            'Department Head',
            ['antony'],
            null,
            1
        );

        $approvalsBatch = [];
        $now = now();
        if ($checkUserRow) {
            $approvalsBatch[] = [
                'dfmea_header_id' => $dfmea->id,
                'user_id'         => $checkUserRow->id,
                'step'            => 1,
                'status'          => 'pending',
                'notes'           => null,
                'acted_at'        => null,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        if ($approvalUserRow && (!$checkUserRow || $approvalUserRow->id !== $checkUserRow->id)) {
            $approvalsBatch[] = [
                'dfmea_header_id' => $dfmea->id,
                'user_id'         => $approvalUserRow->id,
                'step'            => 2,
                'status'          => 'pending',
                'notes'           => null,
                'acted_at'        => null,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        if (!empty($approvalsBatch)) {
            DB::table('dfmea_approvals')->insert($approvalsBatch);
        }

        if ($checkUserRow && !empty($checkUserRow->email)) {
            $checkUser = $checkUserRow instanceof User ? $checkUserRow : User::find($checkUserRow->id);
            if ($checkUser) {
                $this->notifyApprover($dfmea, $checkUser);
            }
        }
    }

    /**
     * Mengirim notifikasi email kepada approver.
     */
    public function notifyApprover(DfmeaHeader $dfmea, User $user): void
    {
        if (!$user || !$user->email) {
            return;
        }

        $sendMail = function () use ($dfmea, $user): void {
            $this->executeSafely(function () use ($dfmea, $user): void {
                Mail::to($user->email)->send(new DfmeaApprovalNotification($dfmea, $user));
            }, 'DFMEA Email Notification');
        };

        if (app()->environment('testing') || app()->runningInConsole()) {
            $sendMail();
        } else {
            dispatch($sendMail)->afterResponse();
        }
    }

    /**
     * Membuat dokumen PFMEA secara otomatis ketika dokumen DFMEA disetujui (Approved).
     */
    public function autoCreatePfmeaFromDfmea(DfmeaHeader $dfmea): void
    {
        $pfmeaNumber = 'PFMEA/' . date('Y') . '/' . str_pad((string) $dfmea->id, 3, '0', STR_PAD_LEFT);

        $existing = PfmeaHeader::where('pfmea_number', $pfmeaNumber)->first();
        if ($existing) {
            \App\Http\Controllers\PfmeaController::notifyApprovers($existing, 1);
            return;
        }

        $pfmeaCreator = User::where('username', 'pembuat_pfmea')->first()
            ?? User::role('request_pfmea')->latest('id')->first()
            ?? User::where('username', 'hadiid.p')->first();
        $creatorId   = $pfmeaCreator ? $pfmeaCreator->id : (auth()->id() ?? 1);
        $processResp = $pfmeaCreator ? $pfmeaCreator->name : ($dfmea->responsible_engineer ?: (auth()->user()?->name ?? 'Fajar Pratama'));

        $pfmeaHeader = PfmeaHeader::create([
            'dfmea_header_id'        => $dfmea->id,
            'company_name'           => 'PT X',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => $dfmea->customer_name ?: '-',
            'model_year'             => $dfmea->model ?: '-',
            'subject'                => $dfmea->part_name ?: '-',
            'pfmea_start'            => $dfmea->publish_date ?: date('Y-m-d'),
            'pfmea_revision'         => $dfmea->publish_date ?: date('Y-m-d'),
            'revision'               => $dfmea->revision ?: 'No Rev',
            'revision_description'   => $dfmea->revision_description ?: 'Auto-generated from approved DFMEA ' . $dfmea->document_number,
            'cross_functional'       => 'PCE, QA, NPD, Produksi, PPIC',
            'pfmea_number'           => $pfmeaNumber,
            'process_responsibility' => $processResp,
            'confidentiality_level'  => 'Public',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $creatorId,
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id' => $pfmeaHeader->id,
            'revision'        => $dfmea->revision ?: 'No Rev',
            'description'     => $dfmea->revision_description ?: 'Auto-generated from approved DFMEA ' . $dfmea->document_number,
            'engineer'        => $processResp,
            'revision_date'   => $dfmea->publish_date ?: date('Y-m-d'),
            'is_processed'    => true,
        ]);

        foreach ($dfmea->details as $det) {
            if ($det->item_function || $det->failure_mode) {
                PfmeaProcess::create([
                    'pfmea_header_id'     => $pfmeaHeader->id,
                    'history_change'      => $det->revision ?: ($dfmea->revision ?: 'No Rev'),
                    'process_item'        => $det->item_function ?: 'Process Item',
                    'function_of_process' => $det->item_function ?: 'Function',
                ]);

                PfmeaFailures::create([
                    'pfmea_header_id'    => $pfmeaHeader->id,
                    'failure_mode'       => $det->failure_mode,
                    'failure_effect'     => $det->potential_effect,
                    'severity'           => $det->severity,
                    'failure_cause'      => $det->potential_cause,
                    'current_prevention' => $det->current_prevention,
                    'occurrence'         => $det->occurrence,
                    'current_detection'  => $det->current_detection,
                    'detection'          => $det->detection,
                    'responsible_person' => $det->responsibility,
                ]);
            }
        }

        \App\Http\Controllers\PfmeaController::initApprovals($pfmeaHeader);
    }

    public static function buildHeaderSnapshot(DfmeaHeader $header): array
    {
        return [
            'document_number'      => $header->document_number,
            'publish_date'         => $header->publish_date,
            'revision'             => $header->revision,
            'revision_description' => $header->revision_description,
            'revision_category'    => $header->revision_category,
            'customer_name'        => $header->customer_name,
            'part_name'            => $header->part_name,
            'part_number'          => $header->part_number,
            'model'                => $header->model,
            'responsible_engineer' => $header->responsible_engineer,
        ];
    }

    public static function buildDetailsSnapshot(DfmeaHeader $header): array
    {
        return DB::table('dfmea_details')
            ->where('dfmea_header_id', $header->id)
            ->orderBy('id')
            ->get()
            ->map(function ($d) {
            return [
                'id'                 => $d->id,
                'revision'           => $d->revision,
                'item_function'      => $d->item_function,
                'requirement'        => $d->requirement,
                'failure_mode'       => $d->failure_mode,
                'potential_effect'   => $d->potential_effect,
                'severity'           => $d->severity,
                'classification'     => $d->classification,
                'potential_cause'    => $d->potential_cause,
                'occurrence'         => $d->occurrence,
                'current_prevention' => $d->current_prevention,
                'current_detection'  => $d->current_detection,
                'detection'          => $d->detection,
                'rpn'                => $d->rpn,
                'recommended_action' => $d->recommended_action,
                'responsibility'     => $d->responsibility,
                'target_date'        => $d->target_date,
                'action_taken'       => $d->action_taken,
                'severity_after'     => $d->severity_after,
                'occurrence_after'   => $d->occurrence_after,
                'detection_after'    => $d->detection_after,
                'rpn_after'          => $d->rpn_after,
            ];
        })->toArray();
    }

    public static function captureRevisionSnapshot(DfmeaHeader $header, ?DfmeaRevisionHistory $history = null): void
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


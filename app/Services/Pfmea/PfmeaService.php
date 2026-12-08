<?php

declare(strict_types=1);

namespace App\Services\Pfmea;

use App\DTO\Pfmea\StorePfmeaDto;
use App\DTO\Pfmea\UpdatePfmeaDto;
use App\Mail\PfmeaReadyForQcpcNotification;
use App\Mail\PfmeaUpdatedNotification;
use App\Models\DfmeaDetail;
use App\Models\PfmeaApproval;
use App\Models\PfmeaFailures;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaRevisionHistory;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\QcpcDetail;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Services\DocumentChangeNotificationService;
use App\Services\MasterDataLookupService;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class PfmeaService
{
    use ExceptionHandlerTrait;

    /**
     * Menyimpan dokumen PFMEA baru beserta proses, kegagalan, dan lampiran file.
     */
    public function createDocument(StorePfmeaDto $dto, ?User $user = null): PfmeaHeader
    {
        return $this->executeInTransaction(function () use ($dto, $user): PfmeaHeader {
            $revision = $dto->headerData['revision'] ?? 'No Rev';
            $defaultPfmeaDesc = ($revision === 'No Rev' || $revision === '00' || $revision === '-')
                ? 'Dokumen rilis awal (Original Release)'
                : 'Initial process release';

            $revCategory = $dto->headerData['revision_category'] ?? 'new';

            $creatorId = ($user && $user->id !== 1) ? $user->id : (function () use ($user) {
                $creator = User::where('username', 'pembuat_pfmea')
                    ->orWhere('username', 'hadiid.p')
                    ->first();
                return $creator ? $creator->id : ($user?->id ?? (auth()->id() ?? 1));
            })();

            $headerPayload = array_merge($dto->headerData, [
                'dfmea_header_id'        => $dto->headerData['dfmea_header_id'] ?? null,
                'revision'               => $revision,
                'revision_description'   => $dto->headerData['revision_description'] ?? $defaultPfmeaDesc,
                'revision_category'      => $revCategory,
                'cross_functional'       => $dto->headerData['cross_functional'] ?? 'PCE, QA, NPD, Produksi, PPIC',
                'process_responsibility' => $dto->headerData['process_responsibility'] ?? 'Fajar Pratama',
                'status'                 => 'Waiting',
                'created_by'             => $creatorId,
            ]);

            $header = PfmeaHeader::create($headerPayload);
            $isNoRev = in_array(strtolower(trim((string) $revision)), ['no rev', 'norev', '-', '0', '00', ''], true);

            // Record initial revision history
            $initialHistory = PfmeaRevisionHistory::create([
                'pfmea_header_id'   => $header->id,
                'revision'          => $revision,
                'description'       => $dto->headerData['revision_description'] ?? $defaultPfmeaDesc,
                'revision_category' => $revCategory,
                'engineer'          => $dto->headerData['process_responsibility'] ?? 'Fajar Pratama',
                'revision_date'     => $dto->headerData['pfmea_revision'] ?? ($dto->headerData['pfmea_start'] ?? date('Y-m-d')),
                'is_processed'      => $isNoRev,
            ]);

            // Save Process rows in batch
            if (!empty($dto->processes['process_item']) && is_array($dto->processes['process_item'])) {
                $processBatch = [];
                $now = now();
                foreach ($dto->processes['process_item'] as $i => $value) {
                    if (empty($value) && empty($dto->processes['process_step'][$i] ?? null)) {
                        continue;
                    }

                    $processBatch[] = [
                        'pfmea_header_id'     => $header->id,
                        'history_change'      => $dto->processes['history_change'][$i] ?? null,
                        'process_item'        => $value,
                        'process_step'        => $dto->processes['process_step'][$i] ?? null,
                        'process_work'        => $dto->processes['process_work'][$i] ?? null,
                        'function_of_process' => $dto->processes['function_of_process'][$i] ?? null,
                        'function_of_product' => $dto->processes['function_of_product'][$i] ?? null,
                        'function_of_work'    => $dto->processes['function_of_work'][$i] ?? null,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ];
                }
                if (!empty($processBatch)) {
                    MasterDataLookupService::insertChunked('pfmea_process_function', $processBatch);
                }
            }

            // Retrieve saved process IDs via Query Builder without hydrating full Eloquent models
            $savedProcessIds = DB::table('pfmea_process_function')
                ->where('pfmea_header_id', $header->id)
                ->orderBy('id')
                ->pluck('id')
                ->values();

            // Save Failure rows in batch
            if (!empty($dto->failures['failure_mode']) && is_array($dto->failures['failure_mode'])) {
                $failureBatch = [];
                $now = now();
                foreach ($dto->failures['failure_mode'] as $i => $value) {
                    if (empty($value) && empty($dto->failures['failure_effect'][$i] ?? null)) {
                        continue;
                    }

                    $failureBatch[] = [
                        'pfmea_header_id'         => $header->id,
                        'process_id'              => $savedProcessIds[$i] ?? null,
                        'failure_mode'            => $value,
                        'failure_effect'          => $dto->failures['failure_effect'][$i] ?? null,
                        'severity'                => $dto->failures['severity'][$i] ?? null,
                        'failure_cause'           => $dto->failures['failure_cause'][$i] ?? null,
                        'current_prevention'      => $dto->failures['current_prevention'][$i] ?? null,
                        'occurrence'              => $dto->failures['occurrence'][$i] ?? null,
                        'current_detection'       => $dto->failures['current_detection'][$i] ?? null,
                        'detection'               => $dto->failures['detection'][$i] ?? null,
                        'pfmea_ap'                => $dto->failures['pfmea_ap'][$i] ?? null,
                        'special_characteristics' => $dto->failures['special_characteristics'][$i] ?? null,
                        'pfmea_rank'              => $dto->failures['pfmea_rank'][$i] ?? null,
                        'prevention_action'       => $dto->failures['prevention_action'][$i] ?? null,
                        'detection_action'        => $dto->failures['detection_action'][$i] ?? null,
                        'responsible_person'      => $dto->failures['responsible_person'][$i] ?? null,
                        'target_completion'       => $dto->failures['target_completion'][$i] ?? null,
                        'status'                  => $dto->failures['status'][$i] ?? null,
                        'action_taken'            => $dto->failures['action_taken'][$i] ?? null,
                        'completion_date'         => $dto->failures['completion_date'][$i] ?? null,
                        'new_severity'            => $dto->failures['new_severity'][$i] ?? null,
                        'new_occurrence'          => $dto->failures['new_occurrence'][$i] ?? null,
                        'new_detection'           => $dto->failures['new_detection'][$i] ?? null,
                        'sp_product'              => $dto->failures['sp_product'][$i] ?? null,
                        'pfmea_ap_optimization'   => $dto->failures['pfmea_ap_optimization'][$i] ?? null,
                        'remark'                  => $dto->failures['remark'][$i] ?? null,
                        'created_at'              => $now,
                        'updated_at'              => $now,
                    ];
                }
                if (!empty($failureBatch)) {
                    MasterDataLookupService::insertChunked('pfmea_failures', $failureBatch);
                }
            }

            // Save Uploaded Documents
            if (!empty($dto->files)) {
                $uploadPath = public_path('pfmea_documents');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $uploadedFiles = [];
                foreach ($dto->files as $file) {
                    if (!$file || !$file->isValid()) {
                        continue;
                    }

                    try {
                        $originalName = $file->getClientOriginalName();
                        $filename     = time() . '_' . uniqid() . '_' . $originalName;
                        $fullPath     = $uploadPath . DIRECTORY_SEPARATOR . $filename;

                        $file->move($uploadPath, $filename);

                        $uploadedFiles[] = [
                            'original_name' => $originalName,
                            'filename'      => $filename,
                            'path'          => 'pfmea_documents/' . $filename,
                            'size'          => file_exists($fullPath) ? filesize($fullPath) : 0,
                            'mime_type'     => file_exists($fullPath) ? mime_content_type($fullPath) : 'application/octet-stream',
                            'uploaded_at'   => now()->format('Y-m-d H:i:s'),
                        ];
                    } catch (\Exception $e) {
                        Log::error("File upload error: " . $e->getMessage());
                    }
                }

                if (!empty($uploadedFiles)) {
                    $header->update(['documents' => json_encode($uploadedFiles)]);
                }
            }

            // Init approval flow
            app(\App\Services\Pfmea\PfmeaApprovalService::class)->initApprovals($header);
            self::captureRevisionSnapshot($header, $initialHistory);

            return $header;
        }, 'Create PFMEA Document');
    }

    /**
     * Memperbarui dokumen PFMEA beserta baris proses dan kegagalan.
     */
    public function updateDocument(int $id, UpdatePfmeaDto $dto, ?User $user = null): PfmeaHeader
    {
        $doc = PfmeaHeader::findOrFail($id);
        $wasApproved = strtolower((string) ($doc->approval_status ?? '')) === 'approved';

        $updatedDoc = $this->executeInTransaction(function () use ($doc, $dto, $user): PfmeaHeader {
            $doc->update($dto->headerData);

            $revNum = $dto->headerData['revision'] ?? ($doc->revision ?: 'No Rev');
            $revCat = $dto->headerData['revision_category'] ?? ($doc->revision_category ?: 'new');
            $isNoRev = in_array(strtolower(trim((string) $revNum)), ['no rev', 'norev', '-', '0', '00', ''], true);

            $existingPfmeaRev = PfmeaRevisionHistory::where('pfmea_header_id', $doc->id)
                ->where('revision', $revNum)
                ->first();

            $engineer = $dto->headerData['process_responsibility'] ?? ($user?->name ?? 'Engineer');
            $revDate = $dto->headerData['pfmea_revision'] ?? date('Y-m-d');
            $desc = $dto->headerData['revision_description'] ?? ($isNoRev ? 'Dokumen rilis awal (Original Release)' : 'Updated process revision');

            if (!$existingPfmeaRev && $doc->revisionHistories()->count() === 1) {
                $singleRev = $doc->revisionHistories()->first();
                $singleRev->update([
                    'revision'          => $revNum,
                    'revision_category' => $revCat,
                    'description'       => $desc,
                    'engineer'          => $engineer,
                    'revision_date'     => $revDate,
                    'is_processed'      => $isNoRev,
                ]);
            } else {
                $isProcessed = $existingPfmeaRev ? (bool)$existingPfmeaRev->is_processed : $isNoRev;
                PfmeaRevisionHistory::updateOrCreate(
                    [
                        'pfmea_header_id' => $doc->id,
                        'revision'        => $revNum,
                    ],
                    [
                        'description'       => $desc,
                        'revision_category' => $revCat,
                        'engineer'          => $engineer,
                        'revision_date'     => $revDate,
                        'is_processed'      => $isProcessed,
                    ]
                );
            }

            // Delete old rows
            PfmeaProcess::where('pfmea_header_id', $doc->id)->delete();
            PfmeaFailures::where('pfmea_header_id', $doc->id)->delete();

            // Reinsert PROCESS in batch
            if (!empty($dto->processes['process_item']) && is_array($dto->processes['process_item'])) {
                $processBatch = [];
                $now = now();
                foreach ($dto->processes['process_item'] as $i => $value) {
                    if (empty($value) && empty($dto->processes['process_step'][$i] ?? null)) {
                        continue;
                    }

                    $processBatch[] = [
                        'pfmea_header_id'     => $doc->id,
                        'history_change'      => $dto->processes['history_change'][$i] ?? null,
                        'process_item'        => $value,
                        'process_step'        => $dto->processes['process_step'][$i] ?? null,
                        'process_work'        => $dto->processes['process_work'][$i] ?? null,
                        'function_of_process' => $dto->processes['function_of_process'][$i] ?? null,
                        'function_of_product' => $dto->processes['function_of_product'][$i] ?? null,
                        'function_of_work'    => $dto->processes['function_of_work'][$i] ?? null,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ];
                }
                if (!empty($processBatch)) {
                    PfmeaProcess::insert($processBatch);
                }
            }

            // Reinsert FAILURE in batch
            if (!empty($dto->failures['failure_mode']) && is_array($dto->failures['failure_mode'])) {
                $failureBatch = [];
                $now = now();
                foreach ($dto->failures['failure_mode'] as $i => $value) {
                    if (empty($value) && empty($dto->failures['failure_effect'][$i] ?? null)) {
                        continue;
                    }

                    $failureBatch[] = [
                        'pfmea_header_id'         => $doc->id,
                        'failure_mode'            => $value,
                        'failure_effect'          => $dto->failures['failure_effect'][$i] ?? null,
                        'severity'                => $dto->failures['severity'][$i] ?? null,
                        'failure_cause'           => $dto->failures['failure_cause'][$i] ?? null,
                        'current_prevention'      => $dto->failures['current_prevention'][$i] ?? null,
                        'occurrence'              => $dto->failures['occurrence'][$i] ?? null,
                        'current_detection'       => $dto->failures['current_detection'][$i] ?? null,
                        'detection'               => $dto->failures['detection'][$i] ?? null,
                        'pfmea_ap'                => $dto->failures['pfmea_ap'][$i] ?? null,
                        'special_characteristics' => $dto->failures['special_characteristics'][$i] ?? null,
                        'pfmea_rank'              => $dto->failures['pfmea_rank'][$i] ?? null,
                        'prevention_action'       => $dto->failures['prevention_action'][$i] ?? null,
                        'detection_action'        => $dto->failures['detection_action'][$i] ?? null,
                        'responsible_person'      => $dto->failures['responsible_person'][$i] ?? null,
                        'target_completion'       => $dto->failures['target_completion'][$i] ?? null,
                        'status'                  => $dto->failures['status'][$i] ?? null,
                        'action_taken'            => $dto->failures['action_taken'][$i] ?? null,
                        'completion_date'         => $dto->failures['completion_date'][$i] ?? null,
                        'new_severity'            => $dto->failures['new_severity'][$i] ?? null,
                        'new_occurrence'          => $dto->failures['new_occurrence'][$i] ?? null,
                        'new_detection'           => $dto->failures['new_detection'][$i] ?? null,
                        'sp_product'              => $dto->failures['sp_product'][$i] ?? null,
                        'pfmea_ap_optimization'   => $dto->failures['pfmea_ap_optimization'][$i] ?? null,
                        'remark'                  => $dto->failures['remark'][$i] ?? null,
                        'created_at'              => $now,
                        'updated_at'              => $now,
                    ];
                }
                if (!empty($failureBatch)) {
                    MasterDataLookupService::insertChunked('pfmea_failures', $failureBatch);
                }
            }

            // Handle PICA integration
            if ($dto->picaId) {
                $pica = Pica::find($dto->picaId);
                if ($pica) {
                    $pica->update(['pfmea_updated_at' => now()]);

                    PicaDetail::where('pica_id', $pica->id)
                        ->whereIn('type', ['countermeasure_occurs', 'countermeasure_flow_out'])
                        ->where('pic_user_id', $user ? $user->id : auth()->id())
                        ->update(['status' => 'Complete']);

                    PfmeaApproval::where('pfmea_header_id', $doc->id)->delete();
                    app(\App\Services\Pfmea\PfmeaApprovalService::class)->initApprovals($doc);

                    if ($pica->need_support_team) {
                        $this->handlePicaSupportTeamNotification($pica, $doc);
                    }
                }
            }

            $this->resetApprovalIfRejected($doc);

            self::captureRevisionSnapshot($doc);

            return $doc;
        }, 'Update PFMEA Document');

        if ($wasApproved) {
            $this->executeSafely(function () use ($updatedDoc, $dto): void {
                DocumentChangeNotificationService::notifyOnDocumentChange(
                    $updatedDoc,
                    'PFMEA',
                    'Pembaruan Data Header / Proses & Analisis',
                    $dto->revisionDescription
                );
            }, 'PFMEA Document Change Notification');
        }

        return $updatedDoc;
    }

    /**
     * Menghapus dokumen PFMEA.
     */
    public function deleteDocument(int $id): bool
    {
        return $this->executeInTransaction(function () use ($id): bool {
            $doc = PfmeaHeader::findOrFail($id);

            // Bersihkan data di tabel child untuk menghindari error foreign key (Integrity constraint violation 1451)
            if (\Illuminate\Support\Facades\Schema::hasTable('pfmea_process_function')) {
                \Illuminate\Support\Facades\DB::table('pfmea_process_function')->where('pfmea_header_id', $id)->delete();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('pfmea_flow_logs')) {
                \Illuminate\Support\Facades\DB::table('pfmea_flow_logs')->where('pfmea_header_id', $id)->delete();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('pfmea_additional_documents')) {
                \Illuminate\Support\Facades\DB::table('pfmea_additional_documents')->where('pfmea_header_id', $id)->delete();
            }
            
            $doc->qcpcHeaders()->update(['pfmea_header_id' => null]);
            
            $doc->failures()->delete();
            $doc->processes()->delete();
            $doc->revisionHistories()->delete();
            $doc->pfmeaApprovals()->delete();

            return (bool) $doc->delete();
        }, 'Delete PFMEA Document');
    }

    /**
     * Menghapus 1 baris proses & failure terkait.
     */
    public function destroyRow(int $processId): bool
    {
        return $this->executeInTransaction(function () use ($processId): bool {
            $process = PfmeaProcess::find($processId);
            if ($process) {
                $headerId = $process->pfmea_header_id;
                PfmeaFailures::where('pfmea_header_id', $headerId)
                    ->where('process_id', $process->id)
                    ->delete();
                $process->delete();
                if ($header = PfmeaHeader::find($headerId)) {
                    self::captureRevisionSnapshot($header);
                }
            }
            return true;
        }, 'Destroy PFMEA Row');
    }

    /**
     * Menambahkan baris baru proses & failure.
     */
    public function addRows(int $id, array $rows): void
    {
        $header = PfmeaHeader::findOrFail($id);

        $this->executeInTransaction(function () use ($header, $rows): void {
            $filtered = [];
            foreach ($rows as $row) {
                if (empty($row['process_item']) && empty($row['failure_mode'])) {
                    continue;
                }
                $filtered[] = $row;
            }

            if (empty($filtered)) {
                return;
            }

            $now = now();
            $maxProcIdBefore = (int) (DB::table('pfmea_process_function')
                ->where('pfmea_header_id', $header->id)
                ->max('id') ?? 0);

            $processBatch = [];
            foreach ($filtered as $row) {
                $processBatch[] = [
                    'pfmea_header_id'     => $header->id,
                    'history_change'      => $row['history_change'] ?? null,
                    'process_item'        => $row['process_item'] ?? null,
                    'process_step'        => $row['process_step'] ?? null,
                    'process_work'        => $row['process_work'] ?? null,
                    'function_of_process' => $row['function_of_process'] ?? null,
                    'function_of_product' => $row['function_of_product'] ?? null,
                    'function_of_work'    => $row['function_of_work'] ?? null,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ];
            }
            MasterDataLookupService::insertChunked('pfmea_process_function', $processBatch);

            $newProcessIds = DB::table('pfmea_process_function')
                ->where('pfmea_header_id', $header->id)
                ->where('id', '>', $maxProcIdBefore)
                ->orderBy('id')
                ->pluck('id')
                ->values();

            $failureBatch = [];
            foreach ($filtered as $idx => $row) {
                $failureBatch[] = [
                    'pfmea_header_id'         => $header->id,
                    'process_id'              => $newProcessIds[$idx] ?? null,
                    'failure_mode'            => $row['failure_mode'] ?? null,
                    'failure_effect'          => $row['failure_effect'] ?? null,
                    'severity'                => $row['severity'] ?? null,
                    'failure_cause'           => $row['failure_cause'] ?? null,
                    'current_prevention'      => $row['current_prevention'] ?? null,
                    'occurrence'              => $row['occurrence'] ?? null,
                    'current_detection'       => $row['current_detection'] ?? null,
                    'detection'               => $row['detection'] ?? null,
                    'pfmea_ap'                => $row['pfmea_ap'] ?? null,
                    'special_characteristics' => $row['special_characteristics'] ?? null,
                    'pfmea_rank'              => $row['pfmea_rank'] ?? null,
                    'prevention_action'       => $row['prevention_action'] ?? null,
                    'detection_action'        => $row['detection_action'] ?? null,
                    'responsible_person'      => $row['responsible_person'] ?? null,
                    'target_completion'       => $row['target_completion'] ?? null,
                    'status'                  => $row['status'] ?? null,
                    'action_taken'            => $row['action_taken'] ?? null,
                    'completion_date'         => $row['completion_date'] ?? null,
                    'new_severity'            => $row['new_severity'] ?? null,
                    'new_occurrence'          => $row['new_occurrence'] ?? null,
                    'new_detection'           => $row['new_detection'] ?? null,
                    'sp_product'              => $row['sp_product'] ?? null,
                    'pfmea_ap_optimization'   => $row['pfmea_ap_optimization'] ?? null,
                    'remark'                  => $row['remark'] ?? null,
                    'created_at'              => $now,
                    'updated_at'              => $now,
                ];
            }
            MasterDataLookupService::insertChunked('pfmea_failures', $failureBatch);
            self::captureRevisionSnapshot($header);
        }, 'Add PFMEA Rows');
    }

    /**
     * Impor baris detail dari DFMEA ke PFMEA.
     */
    public function importDfmeaRows(int $id, array $detailIds, ?int $dfmeaHeaderId = null): int
    {
        $header = PfmeaHeader::findOrFail($id);
        $details = DB::table('dfmea_details')->whereIn('id', $detailIds)->orderBy('id')->get();

        if ($details->isEmpty()) {
            return 0;
        }

        return $this->executeInTransaction(function () use ($header, $details, $dfmeaHeaderId): int {
            if ($dfmeaHeaderId && empty($header->dfmea_header_id)) {
                $header->update(['dfmea_header_id' => $dfmeaHeaderId]);
            }

            $now = now();
            $maxProcIdBefore = (int) (DB::table('pfmea_process_function')
                ->where('pfmea_header_id', $header->id)
                ->max('id') ?? 0);

            $processBatch = [];
            foreach ($details as $detail) {
                $processBatch[] = [
                    'pfmea_header_id'     => $header->id,
                    'history_change'      => null,
                    'process_item'        => $detail->item_function,
                    'process_step'        => null,
                    'process_work'        => null,
                    'function_of_process' => $detail->item_function,
                    'function_of_product' => $detail->requirement,
                    'function_of_work'    => null,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ];
            }
            MasterDataLookupService::insertChunked('pfmea_process_function', $processBatch);

            $newProcessIds = DB::table('pfmea_process_function')
                ->where('pfmea_header_id', $header->id)
                ->where('id', '>', $maxProcIdBefore)
                ->orderBy('id')
                ->pluck('id')
                ->values();

            $failureBatch = [];
            foreach ($details as $idx => $detail) {
                $failureBatch[] = [
                    'pfmea_header_id'         => $header->id,
                    'process_id'              => $newProcessIds[$idx] ?? null,
                    'failure_mode'            => $detail->failure_mode,
                    'failure_effect'          => $detail->potential_effect,
                    'severity'                => $detail->severity,
                    'failure_cause'           => $detail->potential_cause,
                    'current_prevention'      => $detail->current_prevention,
                    'occurrence'              => $detail->occurrence,
                    'current_detection'       => $detail->current_detection,
                    'detection'               => $detail->detection,
                    'special_characteristics' => $detail->classification,
                    'prevention_action'       => $detail->recommended_action,
                    'responsible_person'      => $detail->responsibility,
                    'target_completion'       => $detail->target_date,
                    'action_taken'            => $detail->action_taken,
                    'new_severity'            => $detail->severity_after,
                    'new_occurrence'          => $detail->occurrence_after,
                    'new_detection'           => $detail->detection_after,
                    'created_at'              => $now,
                    'updated_at'              => $now,
                ];
            }
            MasterDataLookupService::insertChunked('pfmea_failures', $failureBatch);
            self::captureRevisionSnapshot($header);

            return $details->count();
        }, 'Import DFMEA Rows to PFMEA');
    }

    /**
     * Memperbarui tabel proses & failure (existing rows dan newly added rows).
     */
    public function updateTable(int $id, array $existingProcesses, array $existingFailures, array $newRows, bool $replaceAll = false): void
    {
        $header = PfmeaHeader::findOrFail($id);
        $wasApproved = strtolower((string) ($header->approval_status ?? '')) === 'approved';

        $processColumns = [
            'history_change',
            'process_item',
            'process_step',
            'process_work',
            'function_of_process',
            'function_of_product',
            'function_of_work',
        ];
        $failureIntColumns = [
            'process_id',
            'severity',
            'occurrence',
            'detection',
            'new_severity',
            'new_occurrence',
            'new_detection',
        ];
        $failureColumns = [
            'process_id',
            'failure_mode',
            'failure_effect',
            'severity',
            'failure_cause',
            'current_prevention',
            'occurrence',
            'current_detection',
            'detection',
            'pfmea_ap',
            'special_characteristics',
            'pfmea_rank',
            'prevention_action',
            'detection_action',
            'responsible_person',
            'target_completion',
            'status',
            'action_taken',
            'completion_date',
            'new_severity',
            'new_occurrence',
            'new_detection',
            'sp_product',
            'pfmea_ap_optimization',
            'remark',
        ];

        $this->executeInTransaction(function () use (
            $header,
            $existingProcesses,
            $existingFailures,
            $newRows,
            $replaceAll,
            $processColumns,
            $failureColumns,
            $failureIntColumns
        ): void {
            $now = now()->format('Y-m-d H:i:s');

            if ($replaceAll) {
                DB::table('pfmea_failures')->where('pfmea_header_id', $header->id)->delete();
                DB::table('pfmea_process_function')->where('pfmea_header_id', $header->id)->delete();
            } elseif (!empty($existingProcesses)) {
                $targetProcIds = array_values(array_filter(array_map(static function ($id) {
                    return is_numeric($id) ? (int) $id : 0;
                }, array_keys($existingProcesses))));

                $existingProcMap = !empty($targetProcIds)
                    ? DB::table('pfmea_process_function')
                        ->where('pfmea_header_id', $header->id)
                        ->whereIn('id', $targetProcIds)
                        ->get()
                        ->keyBy('id')
                    : collect();

                $targetFailureIds = [];
                foreach ($existingFailures as $fItem) {
                    if (is_array($fItem) && isset($fItem['failure_id']) && is_numeric($fItem['failure_id'])) {
                        $targetFailureIds[] = (int) $fItem['failure_id'];
                    }
                }

                $allFailures = !empty($targetProcIds)
                    ? DB::table('pfmea_failures')
                        ->where('pfmea_header_id', $header->id)
                        ->where(function ($q) use ($targetProcIds, $targetFailureIds) {
                            $q->whereIn('process_id', $targetProcIds)
                              ->orWhereNull('process_id');
                            if (!empty($targetFailureIds)) {
                                $q->orWhereIn('id', $targetFailureIds);
                            }
                        })
                        ->orderBy('id')
                        ->get()
                    : collect();

                $failuresByProcId = [];
                $failuresById = [];
                $unlinkedFailures = [];
                $consumedFailureIds = [];

                foreach ($allFailures as $fRow) {
                    $failuresById[$fRow->id] = $fRow;
                    if ($fRow->process_id !== null && !isset($failuresByProcId[$fRow->process_id])) {
                        $failuresByProcId[$fRow->process_id] = $fRow;
                    } elseif ($fRow->process_id === null) {
                        $unlinkedFailures[] = $fRow;
                    }
                }

                $processUpdates = [];
                $failureUpdates = [];
                $missingFailureInserts = [];

                foreach ($existingProcesses as $procId => $pData) {
                    $procIdInt = is_numeric($procId) ? (int) $procId : 0;
                    $existingProc = $existingProcMap->get($procIdInt);
                    if (!$existingProc || !is_array($pData)) {
                        continue;
                    }

                    $normalizedProc = MasterDataLookupService::normalizeRowValues($pData, $processColumns);
                    if (MasterDataLookupService::rowHasChanges($existingProc, $normalizedProc)) {
                        $processUpdates[$procIdInt] = $normalizedProc;
                    }

                    $fData = is_array($existingFailures[$procId] ?? null) ? $existingFailures[$procId] : [];
                    $failure = $failuresByProcId[$procIdInt] ?? null;

                    if (!$failure && isset($fData['failure_id']) && is_numeric($fData['failure_id'])) {
                        $candidate = $failuresById[(int) $fData['failure_id']] ?? null;
                        if ($candidate && !isset($consumedFailureIds[$candidate->id])) {
                            $failure = $candidate;
                        }
                    }

                    if (!$failure) {
                        while (!empty($unlinkedFailures)) {
                            $candidate = array_shift($unlinkedFailures);
                            if (!isset($consumedFailureIds[$candidate->id])) {
                                $failure = $candidate;
                                break;
                            }
                        }
                    }

                    $rawFailure = array_merge($fData, ['process_id' => $procIdInt]);
                    $normalizedFailure = MasterDataLookupService::normalizeRowValues(
                        $rawFailure,
                        $failureColumns,
                        $failureIntColumns
                    );

                    if ($failure) {
                        $consumedFailureIds[$failure->id] = true;
                        if (MasterDataLookupService::rowHasChanges($failure, $normalizedFailure)) {
                            $failureUpdates[$failure->id] = $normalizedFailure;
                        }
                    } elseif (!empty($fData['failure_mode']) || !empty($fData['severity'])) {
                        $missingFailureInserts[] = array_merge($normalizedFailure, [
                            'pfmea_header_id' => $header->id,
                            'created_at'      => $now,
                            'updated_at'      => $now,
                        ]);
                    }
                }

                if (!empty($processUpdates)) {
                    MasterDataLookupService::bulkUpdateById(
                        'pfmea_process_function',
                        $processColumns,
                        $processUpdates,
                        'pfmea_header_id',
                        $header->id
                    );
                }

                if (!empty($failureUpdates)) {
                    MasterDataLookupService::bulkUpdateById(
                        'pfmea_failures',
                        $failureColumns,
                        $failureUpdates,
                        'pfmea_header_id',
                        $header->id
                    );
                }

                if (!empty($missingFailureInserts)) {
                    MasterDataLookupService::insertChunked('pfmea_failures', $missingFailureInserts);
                }
            }

            // 2. Insert Newly Added Rows in batch via Query Builder
            if (!empty($newRows)) {
                $processBatch = [];
                $pendingFailures = [];

                foreach ($newRows as $row) {
                    if (!is_array($row) || (empty($row['process_item']) && empty($row['failure_mode']))) {
                        continue;
                    }

                    $processBatch[] = array_merge(
                        MasterDataLookupService::normalizeRowValues($row, $processColumns),
                        [
                            'pfmea_header_id' => $header->id,
                            'created_at'      => $now,
                            'updated_at'      => $now,
                        ]
                    );

                    $pendingFailures[] = MasterDataLookupService::normalizeRowValues(
                        $row,
                        array_values(array_diff($failureColumns, ['process_id'])),
                        array_values(array_diff($failureIntColumns, ['process_id']))
                    );
                }

                if (!empty($processBatch)) {
                    $maxProcIdBefore = (int) (DB::table('pfmea_process_function')
                        ->where('pfmea_header_id', $header->id)
                        ->max('id') ?? 0);

                    MasterDataLookupService::insertChunked('pfmea_process_function', $processBatch);

                    $insertedProcIds = DB::table('pfmea_process_function')
                        ->where('pfmea_header_id', $header->id)
                        ->where('id', '>', $maxProcIdBefore)
                        ->orderBy('id')
                        ->pluck('id')
                        ->all();

                    $failureBatch = [];
                    foreach ($pendingFailures as $idx => $failRow) {
                        if (!isset($insertedProcIds[$idx])) {
                            continue;
                        }
                        $failureBatch[] = array_merge($failRow, [
                            'pfmea_header_id' => $header->id,
                            'process_id'      => (int) $insertedProcIds[$idx],
                            'created_at'      => $now,
                            'updated_at'      => $now,
                        ]);
                    }

                    if (!empty($failureBatch)) {
                        MasterDataLookupService::insertChunked('pfmea_failures', $failureBatch);
                    }
                }
            }

            $this->resetApprovalIfRejected($header);

            self::captureRevisionSnapshot($header);
        }, 'Update PFMEA Table');

        if ($wasApproved) {
            dispatch(function () use ($header): void {
                $this->executeSafely(function () use ($header): void {
                    DocumentChangeNotificationService::notifyOnDocumentChange(
                        $header,
                        'PFMEA',
                        'Pembaruan Data Tabel / Analisis Baris'
                    );
                }, 'PFMEA Document Change Notification');
            })->afterResponse();
        }
    }

    /**
     * Jika dokumen PFMEA berstatus rejected / need_revision dan telah diperbaiki lalu disimpan,
     * reset approval kembali ke tahap awal (step 1) dan beri notifikasi ke approver pertama.
     */
    private function resetApprovalIfRejected(PfmeaHeader $header): void
    {
        $approvalStatus = strtolower((string) ($header->approval_status ?? ''));
        if ($approvalStatus === 'rejected' || $approvalStatus === 'need_revision') {
            $header->update(['approval_status' => 'pending']);

            $header->pfmeaApprovals()->update([
                'status'   => 'pending',
                'notes'    => null,
                'acted_at' => null,
            ]);

            app(PfmeaApprovalService::class)->notifyApprovers($header, 1);
        }
    }

    /**
     * Mengirim email notifikasi ke pembuat dokumen QCPC (Mas Ghradika Asmara Wrahat Sangka) bahwa dokumen PFMEA telah full approved dan siap untuk QCPC.
     */
    public function notifyQcpcPicReady(PfmeaHeader $pfmea): void
    {
        // Target utama pembuat dokumen QCPC: pembuat_qcpc (atau Mas Ghradika)
        if (app()->environment('testing')) {
            $qcpcRecipient = User::where('username', 'pembuat_qcpc')->first()
                ?? User::role('request_qcpc')->latest('id')->first()
                ?? User::where('username', 'ghradika.a')->first();
        } else {
            $qcpcRecipient = User::where('username', 'pembuat_qcpc')->first()
                ?? User::role('request_qcpc')->where('email', 'not like', '%@example.%')->first()
                ?? User::where('username', 'ghradika.a')
                    ->orWhere('email', 'ghradika.sangka@astra-juoku.com')
                    ->first();
        }

        if (!$qcpcRecipient) {
            $qcpcRecipient = User::where('username', 'herman.s')->first()
                ?? User::where('position_id', 5)->where('dept_id', 8)->first()
                ?? User::first();
        }

        if ($qcpcRecipient && $qcpcRecipient->email) {
            $this->executeSafely(function () use ($pfmea, $qcpcRecipient): void {
                Mail::to($qcpcRecipient->email)->send(new PfmeaReadyForQcpcNotification($pfmea, $qcpcRecipient));
            }, 'PFMEA Ready for QCPC Email');
        }
    }

    /**
     * Membuat dokumen QCPC secara otomatis dari PFMEA yang telah disetujui.
     */
    public function autoCreateQcpcFromPfmea(PfmeaHeader $pfmea): void
    {
        $year = date('Y');
        $count = QcpcHeader::where(function ($q) use ($year) {
            $q->whereYear('created_at', $year)
                ->orWhereYear('publish_date', $year);
        })->count();

        $nextSeq = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
        $qcpcNumber = "QCPC/{$year}/{$nextSeq}";

        $existing = QcpcHeader::where('document_number', $qcpcNumber)
            ->orWhere(function ($q) use ($pfmea) {
                $q->where('part_name', $pfmea->subject)
                    ->where('customer_name', $pfmea->customer_name)
                    ->where('model', $pfmea->model_year);
            })->first();

        if ($existing) {
            return;
        }

        $ghradika = User::where('username', 'pembuat_qcpc')->first()
            ?? User::where('username', 'ghradika.a')
                ->orWhere('email', 'ghradika.sangka@astra-juoku.com')
                ->orWhere('name', 'like', '%Ghradika%')
                ->first();
        $qcpcCreatorId = $ghradika ? $ghradika->id : ($pfmea->created_by ?: (auth()->id() ?? 1));

        $qcpc = QcpcHeader::create([
            'pfmea_header_id' => $pfmea->id,
            'document_number' => $qcpcNumber,
            'publish_date'    => $pfmea->pfmea_revision ?: date('Y-m-d'),
            'page'            => '1 of 1',
            'customer_name'   => $pfmea->customer_name ?: '-',
            'part_name'       => $pfmea->subject ?: 'Part Name',
            'part_number'     => $pfmea->part_number ?? $pfmea->pfmea_number ?? '-',
            'model'           => $pfmea->model_year ?: '-',
            'line'            => 'Line 1',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $qcpcCreatorId,
        ]);

        $processes = $pfmea->processes()->with('failures')->get();
        if ($processes->count() > 0) {
            foreach ($processes as $proc) {
                $failures = $proc->failures;
                if ($failures && $failures->count() > 0) {
                    foreach ($failures as $fail) {
                        QcpcDetail::create([
                            'qcpc_header_id'      => $qcpc->id,
                            'process_flow'        => $proc->process_item ?: 'Process Flow',
                            'process_name'        => $proc->process_step ?: ($proc->function_of_process ?: '-'),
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
                        ]);
                    }
                } else {
                    QcpcDetail::create([
                        'qcpc_header_id'    => $qcpc->id,
                        'process_flow'      => $proc->process_item ?: 'Process Flow',
                        'process_name'      => $proc->process_step ?: '-',
                        'best_condition'    => 'Standard Operation',
                        'source'            => 'PFMEA: ' . $pfmea->pfmea_number,
                        'facility'          => 'Plant Production',
                        'equipment'         => $proc->process_work ?: 'Main Machine',
                        'parameter_check'   => 'Standard Visual Check',
                        'standard'          => 'Quality Spec',
                        'tools'             => 'Inspection Tool',
                        'method'            => 'Visual',
                        'pic'               => 'Quality PIC',
                        'frequency'         => 'Every Shift',
                        'document'          => $pfmea->pfmea_number,
                        'recording_process' => 'Checksheet',
                    ]);
                }
            }
        } else {
            $directFailures = $pfmea->failures;
            if ($directFailures && $directFailures->count() > 0) {
                foreach ($directFailures as $fail) {
                    QcpcDetail::create([
                        'qcpc_header_id'      => $qcpc->id,
                        'process_flow'        => 'Process Flow',
                        'process_name'        => 'Manufacturing Process',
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
                    ]);
                }
            } else {
                QcpcDetail::create(['qcpc_header_id' => $qcpc->id]);
            }
        }

        \App\Http\Controllers\Qcpc\QcpcApprovalController::initApprovals($qcpc);
    }

    /**
     * Memproses email notifikasi berkas pembaruan PFMEA ke Support Team PICA jika dibutuhkan.
     */
    protected function handlePicaSupportTeamNotification(Pica $pica, PfmeaHeader $doc): void
    {
        $teamIds = json_decode((string) $pica->need_support_team, true);
        if (!is_array($teamIds) || count($teamIds) === 0) {
            return;
        }

        try {
            $templatePath = public_path('contoh/3. PFMEA Version AIAG 5H45 STSL.xlsx');
            if (!file_exists($templatePath)) {
                return;
            }

            $reader = new XlsxReader();
            $spreadsheet = $reader->load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('D4', $doc->company_name);
            $sheet->setCellValue('D5', $doc->plant_location);
            $sheet->setCellValue('D6', $doc->customer_name);
            $sheet->setCellValue('D7', $doc->model_year);
            $sheet->setCellValue('N4', $doc->subject);
            $sheet->setCellValue('N5', $doc->pfmea_start);
            $sheet->setCellValue('N6', $doc->pfmea_revision);
            $sheet->setCellValue('N7', $doc->cross_functional);
            $sheet->setCellValue('AA5', $doc->pfmea_number);
            $sheet->setCellValue('AA6', $doc->process_responsibility);
            $sheet->setCellValue('AA7', $doc->confidentiality_level);

            $startRow = 11;
            $processes = PfmeaProcess::where('pfmea_header_id', $doc->id)->get();
            $failures = PfmeaFailures::where('pfmea_header_id', $doc->id)->get();

            foreach ($processes as $index => $process) {
                $failure = $failures[$index] ?? null;
                $row = $startRow + $index;

                $sheet->setCellValue('B' . $row, $process->history_change);
                $sheet->setCellValue('C' . $row, $process->process_item);
                $sheet->setCellValue('D' . $row, $process->process_step);
                $sheet->setCellValue('E' . $row, $process->process_work);
                $sheet->setCellValue('F' . $row, $process->function_of_process);
                $sheet->setCellValue('G' . $row, $process->function_of_product);
                $sheet->setCellValue('H' . $row, $process->function_of_work);

                if ($failure) {
                    $sheet->setCellValue('I' . $row, $failure->failure_mode);
                    $sheet->setCellValue('J' . $row, $failure->failure_effect);
                    $sheet->setCellValue('K' . $row, $failure->severity);
                    $sheet->setCellValue('L' . $row, $failure->failure_cause);
                    $sheet->setCellValue('M' . $row, $failure->current_prevention);
                    $sheet->setCellValue('N' . $row, $failure->occurrence);
                    $sheet->setCellValue('O' . $row, $failure->current_detection);
                    $sheet->setCellValue('P' . $row, $failure->detection);
                    $sheet->setCellValue('Q' . $row, $failure->pfmea_ap);
                    $sheet->setCellValue('R' . $row, $failure->special_characteristics);
                    $sheet->setCellValue('S' . $row, $failure->pfmea_rank);
                    $sheet->setCellValue('T' . $row, $failure->prevention_action);
                    $sheet->setCellValue('U' . $row, $failure->detection_action);
                    $sheet->setCellValue('V' . $row, $failure->responsible_person);
                    $sheet->setCellValue('W' . $row, $failure->target_completed ?? $failure->target_completion);
                    $sheet->setCellValue('X' . $row, $failure->status);
                    $sheet->setCellValue('Y' . $row, $failure->action_taken);
                    $sheet->setCellValue('Z' . $row, $failure->completion_date);
                    $sheet->setCellValue('AA' . $row, $failure->new_severity);
                    $sheet->setCellValue('AB' . $row, $failure->new_occurrence);
                    $sheet->setCellValue('AC' . $row, $failure->new_detection);
                    $sheet->setCellValue('AD' . $row, $failure->sp_product);
                    $sheet->setCellValue('AE' . $row, $failure->pfmea_ap_optimization);
                    $sheet->setCellValue('AF' . $row, $failure->remark);
                }
            }

            $tempFileName = 'PFMEA_Update_' . time() . '.xlsx';
            $tempFilePath = storage_path('app/public/' . $tempFileName);

            $writer = new XlsxWriter($spreadsheet);
            $writer->save($tempFilePath);

            $userIds = [];
            foreach ($teamIds as $teamJson) {
                $teamData = json_decode((string) $teamJson, true);
                if (isset($teamData['spv_id'])) $userIds[] = $teamData['spv_id'];
                if (isset($teamData['dept_head_id'])) $userIds[] = $teamData['dept_head_id'];
            }
            $users = User::whereIn('id', array_unique($userIds))->get();

            if ($users->count() > 0) {
                $mailable = new PfmeaUpdatedNotification($pica, $doc, $tempFilePath, 'PFMEA_Update_' . $pica->nomor_pica . '.xlsx');
                $emails = $users->pluck('email')->filter()->toArray();

                if (!empty($emails)) {
                    Mail::to($emails)->send($mailable);
                }
            }

            if (file_exists($tempFilePath)) {
                unlink($tempFilePath);
            }
        } catch (\Exception $e) {
            Log::error("Failed to generate and email PFMEA Excel: " . $e->getMessage());
        }
    }

    public static function buildHeaderSnapshot(PfmeaHeader $header): array
    {
        return [
            'pfmea_number'           => $header->pfmea_number,
            'pfmea_start'            => $header->pfmea_start,
            'pfmea_revision'         => $header->pfmea_revision,
            'revision'               => $header->revision,
            'revision_description'   => $header->revision_description,
            'revision_category'      => $header->revision_category,
            'customer_name'          => $header->customer_name,
            'subject'                => $header->subject,
            'part_number'            => $header->part_number,
            'model_year'             => $header->model_year,
            'company_name'           => $header->company_name,
            'plant_location'         => $header->plant_location,
            'process_responsibility' => $header->process_responsibility,
            'confidentiality_level'  => $header->confidentiality_level,
            'cross_functional'       => $header->cross_functional,
        ];
    }

    public static function buildDetailsSnapshot(PfmeaHeader $header): array
    {
        $processes = DB::table('pfmea_process_function')
            ->where('pfmea_header_id', $header->id)
            ->orderBy('id')
            ->get()
            ->values();
        $allFailures = DB::table('pfmea_failures')
            ->where('pfmea_header_id', $header->id)
            ->orderBy('id')
            ->get()
            ->values();
        $failuresByProcess = $allFailures->groupBy('process_id');

        return $processes->map(function ($p, $idx) use ($failuresByProcess, $allFailures) {
            $fails = $failuresByProcess->get($p->id, collect());
            if ($fails->isEmpty() && isset($allFailures[$idx])) {
                $matchedFailure = $allFailures[$idx];
                if (empty($matchedFailure->process_id)) {
                    DB::table('pfmea_failures')
                        ->where('id', $matchedFailure->id)
                        ->update(['process_id' => $p->id]);
                }
                $fails = collect([$matchedFailure]);
            }

            return [
                'id'                  => $p->id,
                'history_change'      => $p->history_change,
                'process_item'        => $p->process_item,
                'process_step'        => $p->process_step,
                'process_work'        => $p->process_work,
                'function_of_process' => $p->function_of_process,
                'function_of_product' => $p->function_of_product,
                'function_of_work'    => $p->function_of_work,
                'failures'            => $fails->map(function ($f) {
                    return [
                        'id'                      => $f->id,
                        'process_id'              => $f->process_id,
                        'failure_mode'            => $f->failure_mode,
                        'failure_effect'          => $f->failure_effect,
                        'severity'                => $f->severity,
                        'special_characteristics' => $f->special_characteristics,
                        'failure_cause'           => $f->failure_cause,
                        'current_prevention'      => $f->current_prevention,
                        'occurrence'              => $f->occurrence,
                        'current_detection'       => $f->current_detection,
                        'detection'               => $f->detection,
                        'pfmea_ap'                => $f->pfmea_ap,
                        'pfmea_rank'              => $f->pfmea_rank,
                        'prevention_action'       => $f->prevention_action,
                        'detection_action'        => $f->detection_action,
                        'responsible_person'      => $f->responsible_person,
                        'target_completion'       => $f->target_completion,
                        'status'                  => $f->status,
                        'action_taken'            => $f->action_taken,
                        'completion_date'         => $f->completion_date,
                        'new_severity'            => $f->new_severity,
                        'new_occurrence'          => $f->new_occurrence,
                        'new_detection'           => $f->new_detection,
                        'sp_product'              => $f->sp_product,
                        'pfmea_ap_optimization'   => $f->pfmea_ap_optimization,
                        'remark'                  => $f->remark,
                    ];
                })->values()->toArray(),
            ];
        })->toArray();
    }

    public static function captureRevisionSnapshot(PfmeaHeader $header, ?PfmeaRevisionHistory $history = null): void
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


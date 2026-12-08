<?php

namespace App\Http\Controllers\Pfmea;

use App\Http\Controllers\Controller;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class PfmeaExportController extends Controller
{
    // =========================================================
    // CREATE EXCEL — tampilkan form upload excel
    // =========================================================
    public function createExcel()
    {
        if (!PfmeaController::canUserCreatePfmea()) {
            return redirect()->route('pfmea.index')->with('error', 'Akses Ditolak: Anda hanya memiliki izin untuk melihat dan mengunduh dokumen PFMEA.');
        }

        $hasPreview = Session::has('pfmea_header') && Session::has('pfmea_details');

        return view('pfmea.create_excel', [
            'hasPreview' => $hasPreview,
            'header'     => Session::get('pfmea_header'),
            'details'    => Session::get('pfmea_details'),
        ]);
    }

    // =========================================================
    // STORE EXCEL — upload & simpan dari excel
    // =========================================================
    public function storeExcel(Request $request)
    {
        if (!PfmeaController::canUserCreatePfmea()) {
            return redirect()->route('pfmea.index')->with('error', 'Akses Ditolak: Anda hanya memiliki izin untuk melihat dan mengunduh dokumen PFMEA.');
        }

        // --- UPLOAD & PREVIEW ---
        if ($request->hasFile('file')) {

            $request->validate([
                'file' => 'required|mimes:xlsx,xls'
            ]);

            try {
                $uploadedFile = $request->file('file');
                $extension    = strtolower($uploadedFile->getClientOriginalExtension());
                $realPath     = $uploadedFile->getRealPath();

                if ($extension === 'xlsx') {
                    if (!class_exists('ZipArchive')) {
                        return back()->with('error',
                            'PHP extension "zip" belum aktif di web server. ' .
                            'Silakan gunakan format .xls (Excel 97-2003) sebagai alternatif, ' .
                            'atau aktifkan extension=zip di php.ini lalu restart web server.'
                        );
                    }
                    $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                } else {
                    $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
                }

                // $reader->setReadDataOnly(true); // MATIKAN SEMENTARA untuk mencegah bug getHighestRow terpotong
                $spreadsheet = $reader->load($realPath);
                $sheet = $spreadsheet->getActiveSheet();

                $rawSheet = $sheet->toArray(null, true, false, false);
                $extracted = PfmeaController::extractHeaderMetadata($rawSheet);

                $header = [
                    'company_name'           => 'PT Astra Juoku Indonesia',
                    'plant_location'         => $extracted['plant_location'] ?? $sheet->getCell('D5')->getValue(),
                    'customer_name'          => $extracted['customer_name'] ?? $sheet->getCell('D6')->getValue(),
                    'model_year'             => $extracted['model_year'] ?? $sheet->getCell('D7')->getValue(),
                    'subject'                => $extracted['subject'] ?? $sheet->getCell('N4')->getValue(),
                    'pfmea_start'            => $extracted['pfmea_start'] ?? PfmeaController::parseFlexibleDate($sheet->getCell('N5')->getFormattedValue()) ?? $sheet->getCell('N5')->getFormattedValue(),
                    'pfmea_revision'         => $extracted['pfmea_revision'] ?? PfmeaController::parseFlexibleDate($sheet->getCell('N6')->getFormattedValue()) ?? $sheet->getCell('N6')->getFormattedValue(),
                    'cross_functional'       => $extracted['cross_functional'] ?? $sheet->getCell('N7')->getValue(),
                    'pfmea_number'           => $extracted['pfmea_number'] ?? $sheet->getCell('AA5')->getValue(),
                    'process_responsibility' => $extracted['process_responsibility'] ?? $sheet->getCell('AA6')->getValue(),
                    'confidentiality_level'  => $extracted['confidentiality_level'] ?? $sheet->getCell('AA7')->getValue(),
                ];

                $details  = [];
                $startRow = 11;
                $lastRow  = $sheet->getHighestRow();
                
                // Workaround: Kadang getHighestRow() di PhpSpreadsheet meleset (berhenti sebelum baris terakhir).
                // Kita paksa scan minimal sampai 1000 baris. Baris yang benar-benar kosong akan otomatis di-skip oleh pengecekan di bawah.
                if ($lastRow < 1000) {
                    $lastRow = 1000;
                }

                // Variables for Forward-Filling Merged Cells
                $currentProcessItem = '';
                $currentProcessStep = '';
                $currentProcessWork = '';
                $currentFunctionProcess = '';
                $currentFunctionProduct = '';
                $currentFunctionWork = '';

                for ($i = $startRow; $i <= $lastRow; $i++) {
                    // Check if row is hidden in Excel (e.g. user hid row in spreadsheet)
                    if ($sheet->getRowDimension($i)->getVisible() === false) {
                        continue;
                    }

                    // Check if the entire row is completely empty to safely skip it
                    $hasAnyData = false;
                    $colsToCheck = ['B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF'];
                    foreach ($colsToCheck as $col) {
                        if (!empty(trim((string)$sheet->getCell($col.$i)->getValue()))) {
                            $hasAnyData = true;
                            break;
                        }
                    }
                    
                    if (!$hasAnyData) {
                        continue;
                    }

                    $colI_header = strtolower(trim((string)$sheet->getCell('I10')->getValue()));
                    $isAiagColOrder = str_contains($colI_header, 'effect');

                    $processItemRaw = trim((string)$sheet->getCell('C'.$i)->getValue());
                    $processStepRaw = trim((string)$sheet->getCell('D'.$i)->getValue());

                    if (!empty($processItemRaw)) {
                        if ($processItemRaw !== $currentProcessItem) {
                            $currentProcessStep = '';
                        }
                        $currentProcessItem = $processItemRaw;
                    }
                    $pItem = !empty($processItemRaw) ? $processItemRaw : $currentProcessItem;

                    if (!empty($processStepRaw)) {
                        $currentProcessStep = $processStepRaw;
                    }
                    $pStep = !empty($processStepRaw) ? $processStepRaw : $currentProcessStep;

                    $pWork = $sheet->getCell('E'.$i)->getValue();
                    $fProcess = $sheet->getCell('F'.$i)->getValue();
                    $fProduct = $sheet->getCell('G'.$i)->getValue();
                    $fWork = $sheet->getCell('H'.$i)->getValue();

                    if ($isAiagColOrder) {
                        $failureEffect = $sheet->getCell('I'.$i)->getValue();
                        $severity      = $sheet->getCell('J'.$i)->getValue();
                        $failureMode   = $sheet->getCell('K'.$i)->getValue();
                        $failureCause  = $sheet->getCell('L'.$i)->getValue();
                    } else {
                        $failureMode   = $sheet->getCell('I'.$i)->getValue();
                        $failureEffect = $sheet->getCell('J'.$i)->getValue();
                        $severity      = $sheet->getCell('K'.$i)->getValue();
                        $failureCause  = $sheet->getCell('L'.$i)->getValue();
                    }

                    $rawTarget = $sheet->getCell('W'.$i)->getFormattedValue();
                    $rawComp   = $sheet->getCell('Z'.$i)->getFormattedValue();

                    $details[] = [
                        'history_change'          => $sheet->getCell('B'.$i)->getValue(),
                        'process_item'            => $pItem,
                        'process_step'            => $pStep,
                        'process_work'            => $pWork,
                        'function_of_process'     => $fProcess,
                        'function_of_product'     => $fProduct,
                        'function_of_work'        => $fWork,
                        'failure_mode'            => $failureMode,
                        'failure_effect'          => $failureEffect,
                        'severity'                => $severity,
                        'failure_cause'           => $failureCause,
                        'current_prevention'      => $sheet->getCell('M'.$i)->getValue(),
                        'occurrence'              => $sheet->getCell('N'.$i)->getValue(),
                        'current_detection'       => $sheet->getCell('O'.$i)->getValue(),
                        'detection'               => $sheet->getCell('P'.$i)->getValue(),
                        'pfmea_ap'                => $sheet->getCell('Q'.$i)->getValue(),
                        'special_characteristics' => $sheet->getCell('R'.$i)->getValue(),
                        'pfmea_rank'              => $sheet->getCell('S'.$i)->getValue(),
                        'prevention_action'       => $sheet->getCell('T'.$i)->getValue(),
                        'detection_action'        => $sheet->getCell('U'.$i)->getValue(),
                        'responsible_person'      => $sheet->getCell('V'.$i)->getValue(),
                        'target_completion'       => PfmeaController::parseFlexibleDate($rawTarget) ?? $rawTarget,
                        'status'                  => $sheet->getCell('X'.$i)->getValue(),
                        'action_taken'            => $sheet->getCell('Y'.$i)->getValue(),
                        'completion_date'         => PfmeaController::parseFlexibleDate($rawComp) ?? $rawComp,
                        'new_severity'            => $sheet->getCell('AA'.$i)->getValue(),
                        'new_occurrence'          => $sheet->getCell('AB'.$i)->getValue(),
                        'new_detection'           => $sheet->getCell('AC'.$i)->getValue(),
                        'sp_product'              => $sheet->getCell('AD'.$i)->getValue(),
                        'pfmea_ap_optimization'   => $sheet->getCell('AE'.$i)->getValue(),
                        'remark'                  => $sheet->getCell('AF'.$i)->getValue(),
                    ];
                }

                Session::put('pfmea_header', $header);
                Session::put('pfmea_details', $details);

                return redirect()
                    ->route('pfmea.create_excel')
                    ->with('success', 'Excel berhasil di-load, silakan review.');

            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        // --- CONFIRM & SAVE ---
        if ($request->confirm_save == 1) {

            $header  = Session::get('pfmea_header');
            $details = Session::get('pfmea_details');

            if (!$header || !$details) {
                return redirect()->route('pfmea.create_excel')->with('error', 'Session expired. Please re-upload the file.');
            }

            try {
                $document = DB::transaction(function () use ($header, $details) {
                    $now = now();
                    
                    // Simpan header
                    $headerDoc = PfmeaHeader::create([
                        'company_name'           => $header['company_name'] ?? null,
                        'plant_location'         => $header['plant_location'] ?? null,
                        'customer_name'          => $header['customer_name'] ?? null,
                        'model_year'             => $header['model_year'] ?? null,
                        'subject'                => $header['subject'] ?? null,
                        'pfmea_start'            => PfmeaController::parseFlexibleDate($header['pfmea_start'] ?? null) ?? $header['pfmea_start'] ?? null,
                        'pfmea_revision'         => PfmeaController::parseFlexibleDate($header['pfmea_revision'] ?? null) ?? $header['pfmea_revision'] ?? null,
                        'cross_functional'       => $header['cross_functional'] ?? null,
                        'pfmea_number'           => $header['pfmea_number'] ?? null,
                        'process_responsibility' => $header['process_responsibility'] ?? null,
                        'confidentiality_level'  => $header['confidentiality_level'] ?? null,
                        'status'                 => 'Waiting',
                        'created_by'             => auth()->id(),
                    ]);

                    // Simpan setiap baris detail menggunakan Query Builder untuk performa ekstrim
                    foreach ($details as $row) {
                        // 1. Simpan Process (Raw Insert Get ID)
                        $processId = DB::table('pfmea_process_function')->insertGetId([
                            'pfmea_header_id'     => $headerDoc->id,
                            'history_change'      => $row['history_change'] ?? null,
                            'process_item'        => $row['process_item'] ?? null,
                            'process_step'        => $row['process_step'] ?? null,
                            'process_work'        => $row['process_work'] ?? null,
                            'function_of_process' => $row['function_of_process'] ?? null,
                            'function_of_product' => $row['function_of_product'] ?? null,
                            'function_of_work'    => $row['function_of_work'] ?? null,
                            'created_at'          => $now,
                            'updated_at'          => $now,
                        ]);

                        // 2. Simpan Failure (Raw Insert)
                        DB::table('pfmea_failures')->insert([
                            'pfmea_header_id'        => $headerDoc->id,
                            'process_id'             => $processId,
                            'failure_mode'           => $row['failure_mode'] ?? null,
                            'failure_effect'         => $row['failure_effect'] ?? null,
                            'severity'               => $row['severity'] ?? null,
                            'failure_cause'          => $row['failure_cause'] ?? null,
                            'current_prevention'     => $row['current_prevention'] ?? null,
                            'occurrence'             => $row['occurrence'] ?? null,
                            'current_detection'      => $row['current_detection'] ?? null,
                            'detection'              => $row['detection'] ?? null,
                            'pfmea_ap'               => $row['pfmea_ap'] ?? null,
                            'special_characteristics'=> $row['special_characteristics'] ?? null,
                            'pfmea_rank'             => $row['pfmea_rank'] ?? null,
                            'prevention_action'      => $row['prevention_action'] ?? null,
                            'detection_action'       => $row['detection_action'] ?? null,
                            'responsible_person'     => $row['responsible_person'] ?? null,
                            'target_completion'      => $row['target_completion'] ?? null,
                            'status'                 => $row['status'] ?? null,
                            'action_taken'           => $row['action_taken'] ?? null,
                            'completion_date'        => $row['completion_date'] ?? null,
                            'new_severity'           => $row['new_severity'] ?? null,
                            'new_occurrence'         => $row['new_occurrence'] ?? null,
                            'new_detection'          => $row['new_detection'] ?? null,
                            'sp_product'             => $row['sp_product'] ?? null,
                            'pfmea_ap_optimization'  => $row['pfmea_ap_optimization'] ?? null,
                            'remark'                 => $row['remark'] ?? null,
                            'created_at'             => $now,
                            'updated_at'             => $now,
                        ]);
                    }

                    // Init initial revision history with snapshot immediately after save from Excel
                    $isNoRev = in_array(strtolower(trim((string) ($headerDoc->revision ?: 'No Rev'))), ['no rev', 'norev', '-', '0', '00', ''], true);
                    \App\Models\PfmeaRevisionHistory::create([
                        'pfmea_header_id'   => $headerDoc->id,
                        'revision'          => $headerDoc->revision ?: 'No Rev',
                        'revision_category' => $headerDoc->revision_category ?: 'new',
                        'revision_date'     => $headerDoc->pfmea_revision ?: ($headerDoc->pfmea_start ?: date('Y-m-d')),
                        'description'       => $headerDoc->revision_description ?: ($isNoRev ? 'Dokumen rilis awal (Original Release)' : 'Dokumen dari import Excel'),
                        'engineer'          => $headerDoc->process_responsibility ?: (auth()->user()->name ?? 'Engineer'),
                        'is_processed'      => $isNoRev,
                        'header_snapshot'   => \App\Services\Pfmea\PfmeaService::buildHeaderSnapshot($headerDoc),
                        'details_snapshot'  => \App\Services\Pfmea\PfmeaService::buildDetailsSnapshot($headerDoc),
                    ]);

                    // Init approval flow setelah save dari Excel
                    PfmeaController::initApprovals($headerDoc);

                    return $headerDoc;
                });

                Session::forget(['pfmea_header', 'pfmea_details']);

                return redirect()->route('pfmea.index')
                    ->with('success', 'PFMEA berhasil disimpan dari Excel. Total ' . count($details) . ' baris data.');

            } catch (\Exception $e) {
                // DB::transaction otomatis melakukan rollback, tidak perlu memanggil DB::rollBack() lagi
                Log::error('PFMEA storeExcel confirm error: ' . $e->getMessage());
                return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
            }
        }

        return redirect()->route('pfmea.create_excel');
    }

    // =========================================================
    // CLEAR PREVIEW SESSION
    // =========================================================
    public function clearPreview()
    {
        Session::forget(['pfmea_header', 'pfmea_details']);
        return redirect()->route('pfmea.create_excel')->with('info', 'Preview dibatalkan.');
    }

    // =========================================================
    // DOWNLOAD TEMPLATE EXCEL PFMEA
    // =========================================================
    public function downloadTemplate()
    {
        $xlsxPath = public_path('samples/contoh_pfmea_import_full.xlsx');
        if (!file_exists($xlsxPath)) {
            $xlsxPath = base_path('Template_PFMEA_Juoku_Standard.xlsx');
        }
        if (!file_exists($xlsxPath)) {
            $xlsxPath = base_path('contoh_pfmea_import_full.xlsx');
        }
        if (!file_exists($xlsxPath)) {
            $xlsxPath = public_path('samples/Template_PFMEA_Juoku_Standard.xlsx');
        }
        if (file_exists($xlsxPath)) {
            return response()->download($xlsxPath, 'Template_PFMEA_Juoku_Standard.xlsx', [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0',
                'Pragma'        => 'no-cache',
                'Expires'       => 'Thu, 01 Jan 1970 00:00:00 GMT',
            ]);
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_PFMEA_Import.csv"',
        ];

        $columns = [
            'No / Issue',
            'History of Change',
            'Process Item',
            'Process Step',
            'Process Work Element',
            'Function of Process Item',
            'Function of Process Step / Product',
            'Function of Process Work Element',
            'Failure Mode',
            'Failure Effect',
            'Sev',
            'Failure Cause',
            'Current Prevention',
            'Occ',
            'Current Detection',
            'Det',
            'PFMEA AP',
            'Special Characteristics',
            'PFMEA Rank',
            'Prevention Action',
            'Detection Action',
            'Responsible Person',
            'Target Completion',
            'Status',
            'Action Taken',
            'Completion Date',
            'Sev (After)',
            'Occ (After)',
            'Det (After)',
            'Sp Product',
            'PFMEA AP Optimization',
            'Remark',
        ];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================
    // IMPORT EXCEL DATA TO TABLE — Parse Excel Spreadsheet PFMEA
    // =========================================================
    public function importExcel(Request $request)
    {
        if (!PfmeaController::canUserManagePfmea()) {
            return response()->json(['success' => false, 'message' => 'Akses Ditolak: Anda hanya memiliki izin untuk melihat dan mengunduh dokumen PFMEA.'], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:153600',
        ]);

        try {
            $file = $request->file('file');
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getRealPath());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getRealPath());
            $worksheet = $spreadsheet->getSheetByName('P-FMEA')
                ?? $spreadsheet->getSheetByName('PFMEA')
                ?? $spreadsheet->getActiveSheet();
            $sheet = $worksheet->toArray();

            if (empty($sheet) || count($sheet) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'File Excel kosong atau tidak memiliki data yang cukup.'
                ], 422);
            }

            // Cari baris header kolom dengan multi-kriteria pintar (mengabaikan judul dokumen dan kop di baris atas)
            $headerRowIndex = -1;
            $colMap = [];

            foreach ($sheet as $idx => $row) {
                $nonEmptyCells = count(array_filter($row, fn($cell) => !empty(trim((string)$cell))));
                if ($nonEmptyCells < 4) {
                    continue; // Lewati judul dokumen atau kop
                }

                $rowStr = strtolower(implode(' ', array_filter($row)));

                $matches = 0;
                if (str_contains($rowStr, 'process') || str_contains($rowStr, '製程')) $matches++;
                if (str_contains($rowStr, 'item') || str_contains($rowStr, '項目')) $matches++;
                if (str_contains($rowStr, 'step') || str_contains($rowStr, '步驟')) $matches++;
                if (str_contains($rowStr, 'work') || str_contains($rowStr, '工作')) $matches++;
                if (str_contains($rowStr, 'function') || str_contains($rowStr, '功能')) $matches++;
                if (str_contains($rowStr, 'failure') || str_contains($rowStr, 'mode') || str_contains($rowStr, 'kegagalan') || str_contains($rowStr, '失效') || str_contains($rowStr, '不良')) $matches++;
                if (str_contains($rowStr, 'effect') || str_contains($rowStr, 'dampak') || str_contains($rowStr, '影響')) $matches++;
                if (str_contains($rowStr, 'cause') || str_contains($rowStr, 'sebab') || str_contains($rowStr, 'penyebab') || str_contains($rowStr, '原因')) $matches++;
                if (str_contains($rowStr, 'sev') || str_contains($rowStr, '嚴重')) $matches++;
                if (str_contains($rowStr, 'occ') || str_contains($rowStr, '發生')) $matches++;
                if (str_contains($rowStr, 'det') || str_contains($rowStr, '檢測') || str_contains($rowStr, '難檢')) $matches++;
                if (str_contains($rowStr, 'prevent') || str_contains($rowStr, '預防')) $matches++;
                if (str_contains($rowStr, 'action') || str_contains($rowStr, '措施')) $matches++;

                if ($matches >= 3) {
                    $headerRowIndex = $idx;
                    break;
                }
            }

            // Fallback jika tidak ditemukan dengan threshold >= 3
            if ($headerRowIndex === -1) {
                foreach ($sheet as $idx => $row) {
                    if ($idx < 2) continue;
                    $nonEmptyCells = count(array_filter($row, fn($cell) => !empty(trim((string)$cell))));
                    if ($nonEmptyCells < 3) continue;
                    $rowStr = strtolower(implode(' ', array_filter($row)));
                    if (str_contains($rowStr, 'process') && (str_contains($rowStr, 'item') || str_contains($rowStr, 'step') || str_contains($rowStr, 'failure') || str_contains($rowStr, 'mode'))) {
                        $headerRowIndex = $idx;
                        break;
                    }
                }
            }

            // Ekstraksi metadata kop sebelum baris header tabel
            $headerInfo = PfmeaController::extractHeaderMetadata($sheet, $headerRowIndex > 0 ? $headerRowIndex : 12);
            $headerInfo['company_name'] = 'PT X';
            $headerInfo['plant_location'] = 'Kawasan Industri Mitra Karawang';
            if (empty($headerInfo['customer_name']) && !empty($sheet[5][3])) {
                $headerInfo['customer_name'] = trim((string)$sheet[5][3]);
            }
            if (empty($headerInfo['pfmea_number']) && !empty($sheet[4][26])) {
                $headerInfo['pfmea_number'] = trim((string)$sheet[4][26]);
            }
            // Dokumen baru hasil impor Excel selalu berstatus New Release murni (No Rev)
            $headerInfo['revision'] = 'No Rev';
            $headerInfo['revision_category'] = 'new';
            $headerInfo['revision_description'] = 'Dokumen rilis awal (Original Release)';
            if (empty($headerInfo['pfmea_start']) && !empty($sheet[4][13])) {
                $headerInfo['pfmea_start'] = PfmeaController::parseFlexibleDate((string)$sheet[4][13]);
            }
            if (empty($headerInfo['pfmea_revision']) && !empty($sheet[5][13])) {
                $headerInfo['pfmea_revision'] = PfmeaController::parseFlexibleDate((string)$sheet[5][13]);
            }

            // Scan baris header kolom
            $dataStartRow = $headerRowIndex !== -1 ? $headerRowIndex + 1 : 1;
            if ($headerRowIndex !== -1) {
                $headerRowsToScan = [$sheet[$headerRowIndex]];

                // Cek apakah baris berikutnya adalah sub-header (2-tier header)
                if (isset($sheet[$headerRowIndex + 1])) {
                    $nextRow = $sheet[$headerRowIndex + 1];
                    $nextRowStr = strtolower(implode(' ', array_filter($nextRow)));
                    if (str_contains($nextRowStr, 'process item') || str_contains($nextRowStr, 'process step') || str_contains($nextRowStr, 'work element') || str_contains($nextRowStr, 'function of') || str_contains($nextRowStr, 'failure mode') || str_contains($nextRowStr, 'failure effect') || str_contains($nextRowStr, 'severity') || str_contains($nextRowStr, 'prevention') || str_contains($nextRowStr, 'occurrence') || str_contains($nextRowStr, 'detection')) {
                        // Scan tier 2 (detailed column names) FIRST, then tier 1 (section groups)
                        $headerRowsToScan = [$nextRow, $sheet[$headerRowIndex]];
                        $dataStartRow = $headerRowIndex + 2;
                    }
                }

                foreach ($headerRowsToScan as $hRow) {
                    foreach ($hRow as $colIdx => $colVal) {
                        $cVal = strtolower(trim((string)$colVal));
                        if (empty($cVal)) continue;

                        $isNew = (str_contains($cVal, 'new') || str_contains($cVal, 'after') || str_contains($cVal, "'") || str_contains($cVal, 'hasil') || str_contains($cVal, 'sesudah') || str_contains($cVal, '措施執行') || $colIdx >= 25);

                        if ((str_contains($cVal, 'history') || str_contains($cVal, 'rev') || str_contains($cVal, 'change')) && !isset($colMap['history_change']) && !str_contains($cVal, 'prevention')) {
                            $colMap['history_change'] = $colIdx;
                        } elseif (!str_contains($cVal, 'function') && (str_contains($cVal, 'process item') || str_contains($cVal, 'item') || str_contains($cVal, 'part')) && !isset($colMap['process_item'])) {
                            $colMap['process_item'] = $colIdx;
                        } elseif (!str_contains($cVal, 'function') && (str_contains($cVal, 'process step') || str_contains($cVal, 'step') || str_contains($cVal, 'station')) && !isset($colMap['process_step'])) {
                            $colMap['process_step'] = $colIdx;
                        } elseif (!str_contains($cVal, 'function') && (str_contains($cVal, 'process work') || str_contains($cVal, 'work element') || str_contains($cVal, 'machine') || str_contains($cVal, 'operator')) && !isset($colMap['process_work'])) {
                            $colMap['process_work'] = $colIdx;
                        } elseif (str_contains($cVal, 'function') && (str_contains($cVal, 'process item') || str_contains($cVal, 'function of process') || str_contains($cVal, 'function of the process') || (str_contains($cVal, 'process') && !str_contains($cVal, 'step') && !str_contains($cVal, 'work')) || str_contains($cVal, 'fungsi proses')) && !isset($colMap['function_of_process'])) {
                            $colMap['function_of_process'] = $colIdx;
                        } elseif (str_contains($cVal, 'function') && (str_contains($cVal, 'product') || str_contains($cVal, 'process step') || str_contains($cVal, 'step') || str_contains($cVal, 'fungsi produk')) && !isset($colMap['function_of_product'])) {
                            $colMap['function_of_product'] = $colIdx;
                        } elseif (str_contains($cVal, 'function') && (str_contains($cVal, 'work') || str_contains($cVal, 'element') || str_contains($cVal, 'fungsi kerja')) && !isset($colMap['function_of_work'])) {
                            $colMap['function_of_work'] = $colIdx;
                        } elseif ((str_contains($cVal, 'failure mode') || (str_contains($cVal, 'failure') && !str_contains($cVal, 'effect') && !str_contains($cVal, 'cause'))) && !isset($colMap['failure_mode'])) {
                            $colMap['failure_mode'] = $colIdx;
                        } elseif ((str_contains($cVal, 'failure effect') || str_contains($cVal, 'effect')) && !isset($colMap['failure_effect'])) {
                            $colMap['failure_effect'] = $colIdx;
                        } elseif ($cVal === 'severity' || $cVal === 's' || $cVal === 'new s' || $cVal === "s'" || str_contains($cVal, 'severity') || str_contains($cVal, 'sev')) {
                            if ($isNew && isset($colMap['severity'])) {
                                if (!isset($colMap['new_severity'])) $colMap['new_severity'] = $colIdx;
                            } else {
                                if (!isset($colMap['severity'])) $colMap['severity'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'failure cause') || str_contains($cVal, 'cause')) && !isset($colMap['failure_cause'])) {
                            $colMap['failure_cause'] = $colIdx;
                        } elseif ((str_contains($cVal, 'prevention control') || str_contains($cVal, 'current prevention') || str_contains($cVal, 'prevention')) && !str_contains($cVal, 'action') && !isset($colMap['current_prevention'])) {
                            $colMap['current_prevention'] = $colIdx;
                        } elseif ($cVal === 'occurrence' || $cVal === 'o' || $cVal === 'new o' || $cVal === "o'" || str_contains($cVal, 'occurrence') || str_contains($cVal, 'occ')) {
                            if ($isNew && isset($colMap['occurrence'])) {
                                if (!isset($colMap['new_occurrence'])) $colMap['new_occurrence'] = $colIdx;
                            } else {
                                if (!isset($colMap['occurrence'])) $colMap['occurrence'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'detection control') || str_contains($cVal, 'current detection') || (str_contains($cVal, 'detection') && str_contains($cVal, 'control'))) && !str_contains($cVal, 'action') && !isset($colMap['current_detection'])) {
                            $colMap['current_detection'] = $colIdx;
                        } elseif (($cVal === 'detection' || $cVal === 'd' || $cVal === 'new d' || $cVal === "d'" || str_contains($cVal, 'detection') || str_contains($cVal, 'det')) && !str_contains($cVal, 'control') && !str_contains($cVal, 'action')) {
                            if ($isNew && isset($colMap['detection'])) {
                                if (!isset($colMap['new_detection'])) $colMap['new_detection'] = $colIdx;
                            } else {
                                if (!isset($colMap['detection'])) $colMap['detection'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'special char') || str_contains($cVal, 'classification') || str_contains($cVal, 'special') || str_contains($cVal, 'sp prod')) && !isset($colMap['special_characteristics'])) {
                            $colMap['special_characteristics'] = $colIdx;
                        } elseif ((str_contains($cVal, 'pfmea ap') || str_contains($cVal, 'ap (action priority)') || str_contains($cVal, 'action priority') || str_contains($cVal, 'ap')) && !str_contains($cVal, 'opt')) {
                            if ($isNew && isset($colMap['pfmea_ap'])) {
                                if (!isset($colMap['pfmea_ap_optimization'])) $colMap['pfmea_ap_optimization'] = $colIdx;
                            } else {
                                if (!isset($colMap['pfmea_ap'])) $colMap['pfmea_ap'] = $colIdx;
                            }
                        } elseif (str_contains($cVal, 'rank') && !isset($colMap['pfmea_rank'])) {
                            $colMap['pfmea_rank'] = $colIdx;
                        } elseif (str_contains($cVal, 'prevention action') && !isset($colMap['prevention_action'])) {
                            $colMap['prevention_action'] = $colIdx;
                        } elseif (str_contains($cVal, 'detection action') && !isset($colMap['detection_action'])) {
                            $colMap['detection_action'] = $colIdx;
                        } elseif ((str_contains($cVal, 'responsible') || str_contains($cVal, 'person') || str_contains($cVal, 'pic')) && !isset($colMap['responsible_person'])) {
                            $colMap['responsible_person'] = $colIdx;
                        } elseif (str_contains($cVal, 'target') && !isset($colMap['target_completion'])) {
                            $colMap['target_completion'] = $colIdx;
                        } elseif (str_contains($cVal, 'status') && !isset($colMap['status'])) {
                            $colMap['status'] = $colIdx;
                        } elseif ((str_contains($cVal, 'action taken') || str_contains($cVal, 'taken')) && !isset($colMap['action_taken'])) {
                            $colMap['action_taken'] = $colIdx;
                        } elseif ((str_contains($cVal, 'completion date') || str_contains($cVal, 'completion')) && !str_contains($cVal, 'target') && !isset($colMap['completion_date'])) {
                            $colMap['completion_date'] = $colIdx;
                        } elseif (str_contains($cVal, 'sp prod') || str_contains($cVal, 'sp product')) {
                            $colMap['sp_product'] = $colIdx;
                        } elseif (((str_contains($cVal, 'ap') && str_contains($cVal, 'opt')) || str_contains($cVal, 'ap opt') || (str_contains($cVal, 'ap') && str_contains($cVal, 'optimization'))) && !isset($colMap['pfmea_ap_optimization'])) {
                            $colMap['pfmea_ap_optimization'] = $colIdx;
                        } elseif (str_contains($cVal, 'remark')) {
                            $colMap['remark'] = $colIdx;
                        }
                    }
                }
            }

            // Deteksi silang apakah file terindikasi sebagai dokumen lain
            $sheetTitle = strtolower($worksheet->getTitle());
            $sampleHeaderRows = array_slice($sheet, 0, min(15, count($sheet)));
            $sheetStr = strtolower($sheetTitle . ' ' . implode(' ', array_map(fn($r) => implode(' ', array_filter($r)), $sampleHeaderRows)));

            $isDfmea = str_contains($sheetStr, 'd-fmea') 
                || str_contains($sheetStr, 'dfmea') 
                || str_contains($sheetStr, 'design failure') 
                || str_contains($sheetStr, 'design control');

            $isQcpc = str_contains($sheetStr, 'qcpc') 
                || str_contains($sheetStr, 'control plan') 
                || str_contains($sheetStr, 'parameter check') 
                || str_contains($sheetStr, 'point check')
                || str_contains($sheetStr, 'recording process')
                || str_contains($sheetStr, 'improvement process');

            $isPfmea = str_contains($sheetStr, 'p-fmea') 
                || str_contains($sheetStr, 'pfmea') 
                || str_contains($sheetStr, 'process failure') 
                || str_contains($sheetStr, 'process item') 
                || str_contains($sheetStr, 'process step')
                || str_contains($sheetStr, 'structure analysis');

            // 1. Jika terdeteksi kuat sebagai DFMEA, tolak langsung!
            if ($isDfmea && !$isPfmea) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'PFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi PFMEA.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen DFMEA (Design FMEA), bukan PFMEA. Silakan gunakan template resmi PFMEA.',
                    'template_url'  => route('pfmea.template_excel')
                ], 422);
            }

            // 2. Jika terdeteksi kuat sebagai QCPC, tolak langsung!
            if ($isQcpc && !$isPfmea) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'PFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi PFMEA.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen QCPC / Control Plan, bukan PFMEA. Silakan gunakan template resmi PFMEA.',
                    'template_url'  => route('pfmea.template_excel')
                ], 422);
            }

            // 3. Validasi keberadaan kolom kunci PFMEA
            $requiredKeyCount = 0;
            $corePfmeaKeys = ['failure_mode', 'failure_effect', 'failure_cause', 'process_item', 'process_step', 'severity', 'current_prevention', 'occurrence'];
            foreach ($corePfmeaKeys as $ck) {
                if (isset($colMap[$ck])) {
                    $requiredKeyCount++;
                }
            }

            if ($headerRowIndex === -1 || $requiredKeyCount < 3 || (!isset($colMap['process_item']) && !isset($colMap['process_step']) && !$isPfmea)) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'PFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi PFMEA.',
                    'hint'          => 'File yang diunggah tidak memiliki struktur kolom tabel PFMEA (seperti Process Item/Step, Failure Mode, Effect, dan Cause). Silakan unduh template resmi PFMEA.',
                    'template_url'  => route('pfmea.template_excel')
                ], 422);
            }

            $parsedData = [];
            $currentProcessItem = '';
            $currentProcessStep = '';
            $currentProcessWork = '';
            $currentFunctionProcess = '';
            $currentFunctionProduct = '';
            $currentFunctionWork = '';
            for ($i = $dataStartRow; $i < count($sheet); $i++) {
                // Check if row is hidden in Excel (e.g. user hid row in spreadsheet)
                $excelRow = $i + 1;
                if ($worksheet->getRowDimension($excelRow)->getVisible() === false) {
                    continue;
                }

                $r = $sheet[$i];
                $hasVal = false;
                foreach ($r as $v) {
                    if (!empty(trim((string)$v))) {
                        $hasVal = true;
                        break;
                    }
                }
                if (!$hasVal) continue;

                $rowStr = strtolower(implode(' ', array_filter($r)));
                if (str_contains($rowStr, 'riwayat revisi') || str_contains($rowStr, 'revision history')) {
                    break; // Abaikan tabel riwayat revisi di footer
                }

                $getVal = function ($key) use ($colMap, $r) {
                    if (isset($colMap[$key]) && isset($r[$colMap[$key]])) {
                        return trim((string)$r[$colMap[$key]]);
                    }
                    return '';
                };

                $rawPItem = $getVal('process_item');
                $rawPStep = $getVal('process_step');
                $pWork = $getVal('process_work');
                $fProcess = $getVal('function_of_process');
                $fProduct = $getVal('function_of_product');
                $fWork = $getVal('function_of_work');

                $fMode = $getVal('failure_mode');
                $hChange = $getVal('history_change');

                if (!empty($rawPItem)) {
                    if ($rawPItem !== $currentProcessItem) {
                        $currentProcessStep = '';
                    }
                    $currentProcessItem = $rawPItem;
                }
                $pItem = !empty($rawPItem) ? $rawPItem : $currentProcessItem;

                if (!empty($rawPStep)) {
                    $currentProcessStep = $rawPStep;
                }
                $pStep = !empty($rawPStep) ? $rawPStep : $currentProcessStep;

                if (empty($pItem) && empty($pStep) && empty($fMode) && empty($hChange)) continue;

                $targetDate = $getVal('target_completion');
                if (!empty($targetDate)) {
                    if (is_numeric($targetDate) && $targetDate > 20000 && $targetDate < 70000) {
                        try {
                            $targetDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$targetDate)->format('Y-m-d');
                        } catch (\Throwable $e) {}
                    } else {
                        $parsedT = PfmeaController::parseFlexibleDate($targetDate);
                        if ($parsedT) {
                            $targetDate = $parsedT;
                        }
                    }
                }

                $compDate = $getVal('completion_date');
                if (!empty($compDate)) {
                    if (is_numeric($compDate) && $compDate > 20000 && $compDate < 70000) {
                        try {
                            $compDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$compDate)->format('Y-m-d');
                        } catch (\Throwable $e) {}
                    } else {
                        $parsedC = PfmeaController::parseFlexibleDate($compDate);
                        if ($parsedC) {
                            $compDate = $parsedC;
                        }
                    }
                }

                $parsedData[] = [
                    'history_change'         => $hChange,
                    'process_item'           => $pItem,
                    'process_step'           => $pStep,
                    'process_work'           => $pWork,
                    'function_of_process'    => $fProcess,
                    'function_of_product'    => $fProduct,
                    'function_of_work'       => $fWork,
                    'failure_mode'           => $fMode,
                    'failure_effect'         => $getVal('failure_effect'),
                    'severity'               => is_numeric($getVal('severity')) ? (int)$getVal('severity') : $getVal('severity'),
                    'failure_cause'          => $getVal('failure_cause'),
                    'current_prevention'     => $getVal('current_prevention'),
                    'occurrence'             => is_numeric($getVal('occurrence')) ? (int)$getVal('occurrence') : $getVal('occurrence'),
                    'current_detection'      => $getVal('current_detection'),
                    'detection'              => is_numeric($getVal('detection')) ? (int)$getVal('detection') : $getVal('detection'),
                    'pfmea_ap'               => $getVal('pfmea_ap'),
                    'special_characteristics'=> $getVal('special_characteristics'),
                    'pfmea_rank'             => $getVal('pfmea_rank'),
                    'prevention_action'      => $getVal('prevention_action'),
                    'detection_action'       => $getVal('detection_action'),
                    'responsible_person'     => $getVal('responsible_person'),
                    'target_completion'      => $targetDate,
                    'status'                 => $getVal('status'),
                    'action_taken'           => $getVal('action_taken'),
                    'completion_date'        => $compDate,
                    'new_severity'           => is_numeric($getVal('new_severity')) ? (int)$getVal('new_severity') : $getVal('new_severity'),
                    'new_occurrence'         => is_numeric($getVal('new_occurrence')) ? (int)$getVal('new_occurrence') : $getVal('new_occurrence'),
                    'new_detection'          => is_numeric($getVal('new_detection')) ? (int)$getVal('new_detection') : $getVal('new_detection'),
                    'sp_product'             => $getVal('sp_product'),
                    'pfmea_ap_optimization'  => $getVal('pfmea_ap_optimization'),
                    'remark'                 => $getVal('remark'),
                ];
            }

            if (empty($parsedData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada baris data PFMEA yang valid ditemukan dalam file Excel ini.'
                ], 422);
            }

            if (empty($parsedData)) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'PFMEA',
                    'message'       => 'Format file Excel tidak sesuai atau tidak ada baris data PFMEA yang dapat dibaca.',
                    'hint'          => 'Pastikan baris data terisi di bawah header tabel PFMEA dan sesuai dengan format template resmi.',
                    'template_url'  => route('pfmea.template_excel')
                ], 422);
            }

            // Pastikan Plant Location selalu Kawasan Industri Mitra Karawang
            $headerInfo['plant_location'] = 'Kawasan Industri Mitra Karawang';

            // Pastikan Subject terisi otomatis jika tidak ada di kop Excel
            if (empty($headerInfo['subject']) || trim((string)$headerInfo['subject']) === '') {
                if (!empty($parsedData[0]['process_item'])) {
                    $headerInfo['subject'] = trim((string)$parsedData[0]['process_item']) . ' Process';
                } else {
                    $headerInfo['subject'] = 'Process Analysis';
                }
            }

            return response()->json([
                'success'     => true,
                'message'     => 'Berhasil membaca ' . count($parsedData) . ' baris data PFMEA dari file Excel.',
                'header'      => $headerInfo,
                'header_info' => $headerInfo,
                'data'        => $parsedData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengimpor file Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    // =========================================================
    // EXPORT PFMEA DOCUMENT TO EXCEL (.XLSX)
    // =========================================================
    public function exportExcel($id)
    {
        $doc = PfmeaHeader::with([
            'processes',
            'failures',
            'revisionHistories',
            'pfmeaApprovals.user',
            'pfmeaApprovals.master',
            'creator',
        ])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = PfmeaController::canUserExportExcel($authUser, $doc) || $isCreator;

        if (!PfmeaController::canUserExportExcel($authUser, $doc, true)) {
            abort(403, 'Akses Ditolak: Dokumen Excel hanya dapat diunduh oleh pembuat dokumen. Anda dapat mengunduh format PDF.');
        }

        $isFullApproved = ($doc->approval_status === 'approved') || (bool)($doc->is_completed ?? false);
        $isUnderRevision = method_exists($doc, 'isUnderRevision') ? $doc->isUnderRevision() : false;
        if (($isUnderRevision || !$isFullApproved) && !$isPortalCreator) {
            abort(403, 'Akses Ditolak: Dokumen / Riwayat PDF tidak dapat diunduh oleh Approval atau Reviewer karena dokumen sedang dalam masa revisi atau belum full approved.');
        }

        $historyId = request('history_id') ?: request('revision_id');
        $targetHistory = null;
        if ($historyId) {
            $targetHistory = $doc->revisionHistories->firstWhere('id', (int)$historyId);
        }

        if ($targetHistory) {
            if (!$targetHistory->is_processed && !$isPortalCreator) {
                abort(403, 'Akses Ditolak: Revisi ini sedang dalam tahap revisi sehingga belum dapat diekspor.');
            }
            if (!empty($targetHistory->header_snapshot) && is_array($targetHistory->header_snapshot)) {
                $snap = $targetHistory->header_snapshot;
                if (isset($snap['company_name'])) $doc->company_name = $snap['company_name'];
                if (isset($snap['plant_location'])) $doc->plant_location = $snap['plant_location'];
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['model_year'])) $doc->model_year = $snap['model_year'];
                if (isset($snap['subject'])) $doc->subject = $snap['subject'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['pfmea_start'])) $doc->pfmea_start = $snap['pfmea_start'];
                if (isset($snap['pfmea_revision'])) $doc->pfmea_revision = $snap['pfmea_revision'];
                if (isset($snap['process_responsibility'])) $doc->process_responsibility = $snap['process_responsibility'];
                if (isset($snap['confidentiality_level'])) $doc->confidentiality_level = $snap['confidentiality_level'];
                if (isset($snap['cross_functional'])) $doc->cross_functional = $snap['cross_functional'];
                if (isset($snap['revision_description'])) $doc->revision_description = $snap['revision_description'];
                if (isset($snap['revision_category'])) $doc->revision_category = $snap['revision_category'];
            }
            $doc->revision = $targetHistory->revision;
            if ($targetHistory->description) {
                $doc->revision_description = $targetHistory->description;
            }
            if ($targetHistory->revision_category) {
                $doc->revision_category = $targetHistory->revision_category;
            }
            if ($targetHistory->revision_date) {
                $doc->publish_date = $targetHistory->revision_date;
            }
            if ($targetHistory->engineer) {
                $doc->process_responsibility = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotProcesses = collect($targetHistory->details_snapshot)->map(function ($p) {
                    $procObj = (object) $p;
                    $procObj->failures = collect($p['failures'] ?? [])->map(fn($f) => (object)$f);
                    return $procObj;
                });
                $allFailures = $snapshotProcesses->flatMap(fn($p) => $p->failures);
                if ($allFailures->isEmpty() && $doc->failures->isNotEmpty()) {
                    $allFailures = $doc->failures;
                }
                $doc->setRelation('processes', $snapshotProcesses);
                $doc->setRelation('failures', $allFailures);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('PFMEA Document');

        // Orientation Landscape A4
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet->setShowGridLines(true);

        $borderThin = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCBD5E1'],
                ],
            ],
        ];
        $borderHeader = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF94A3B8'],
                ],
            ],
        ];

        // 1. Title Banner
        $sheet->mergeCells('A1:AE1');
        $sheet->setCellValue('A1', 'PROCESS FAILURE MODE AND EFFECTS ANALYSIS (PFMEA)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0284C7'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // 2. Subtitle
        $sheet->mergeCells('A2:AE2');
        $sheet->setCellValue('A2', 'PT ASTRA JUOKU INDONESIA - KARAWANG PLANT (AIAG & VDA FMEA EDITION)');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // 3. Kop Metadata Table
        $metaFields = [
            ['lbl1' => 'Company Name:', 'val1' => $doc->company_name, 'lbl2' => 'Subject:', 'val2' => $doc->subject, 'lbl3' => 'PFMEA Number:', 'val3' => $doc->pfmea_number],
            ['lbl1' => 'Plant Location:', 'val1' => $doc->plant_location, 'lbl2' => 'PFMEA Start Date:', 'val2' => $doc->pfmea_start, 'lbl3' => 'Process Responsibility:', 'val3' => $doc->process_responsibility],
            ['lbl1' => 'Customer Name:', 'val1' => $doc->customer_name, 'lbl2' => 'PFMEA Revision Date:', 'val2' => $doc->pfmea_revision, 'lbl3' => 'Confidentiality Level:', 'val3' => $doc->confidentiality_level],
            ['lbl1' => 'Model Year(s):', 'val1' => $doc->model_year, 'lbl2' => 'Cross-Functional Team:', 'val2' => $doc->cross_functional, 'lbl3' => 'Revision / Status:', 'val3' => ($doc->revision ?: 'No Rev') . ' / ' . ucfirst($doc->approval_status ?? 'Pending')],
        ];

        $startKopRow = 3;
        foreach ($metaFields as $idx => $mf) {
            $rowNum = $startKopRow + $idx;

            $sheet->setCellValue("A{$rowNum}", $mf['lbl1']);
            $sheet->setCellValue("B{$rowNum}", $mf['val1'] ?? '-');
            $sheet->mergeCells("B{$rowNum}:H{$rowNum}");

            $sheet->setCellValue("I{$rowNum}", $mf['lbl2']);
            $sheet->setCellValue("J{$rowNum}", $mf['val2'] ?? '-');
            $sheet->mergeCells("J{$rowNum}:S{$rowNum}");

            $sheet->setCellValue("T{$rowNum}", $mf['lbl3']);
            $sheet->setCellValue("U{$rowNum}", $mf['val3'] ?? '-');
            $sheet->mergeCells("U{$rowNum}:AE{$rowNum}");

            $sheet->getStyle("A{$rowNum}:AE{$rowNum}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$rowNum}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("I{$rowNum}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("T{$rowNum}")->getFont()->setBold(true)->setSize(8.5);

            $sheet->getStyle("A{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
            $sheet->getStyle("I{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
            $sheet->getStyle("T{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');

            $sheet->getRowDimension($rowNum)->setRowHeight(19);
        }

        // 4. Group Header Tier 1
        $tier1Row = 9;
        $sheet->setCellValue("A{$tier1Row}", 'NO');
        $sheet->getStyle("A{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$tier1Row}")->getFont()->setBold(true)->setSize(8.5);

        $sheet->mergeCells("B{$tier1Row}:D{$tier1Row}");
        $sheet->setCellValue("B{$tier1Row}", 'STRUCTURE ANALYSIS (ITEM / STEP / WORK)');
        $sheet->getStyle("B{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0F2FE');
        $sheet->getStyle("B{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));

        $sheet->mergeCells("E{$tier1Row}:G{$tier1Row}");
        $sheet->setCellValue("E{$tier1Row}", 'FUNCTION ANALYSIS (STEP 3)');
        $sheet->getStyle("E{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFEFF6FF');
        $sheet->getStyle("E{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1D4ED8'));

        $sheet->mergeCells("H{$tier1Row}:J{$tier1Row}");
        $sheet->setCellValue("H{$tier1Row}", 'FAILURE ANALYSIS (STEP 4)');
        $sheet->getStyle("H{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF2F2');
        $sheet->getStyle("H{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFB91C1C'));

        $sheet->mergeCells("K{$tier1Row}:P{$tier1Row}");
        $sheet->setCellValue("K{$tier1Row}", 'CURRENT RISK EVALUATION (STEP 5)');
        $sheet->getStyle("K{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0FDF4');
        $sheet->getStyle("K{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF15803D'));

        $sheet->mergeCells("Q{$tier1Row}:R{$tier1Row}");
        $sheet->setCellValue("Q{$tier1Row}", 'SPECIAL CHAR & RANK');
        $sheet->getStyle("Q{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');

        $sheet->mergeCells("S{$tier1Row}:U{$tier1Row}");
        $sheet->setCellValue("S{$tier1Row}", 'RISK MITIGATION & ACTIONS');
        $sheet->getStyle("S{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFBEB');
        $sheet->getStyle("S{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFB45309'));

        $sheet->mergeCells("V{$tier1Row}:AE{$tier1Row}");
        $sheet->setCellValue("V{$tier1Row}", 'ACTION RESULTS & OPTIMIZATION (STEP 6)');
        $sheet->getStyle("V{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFDF2F8');
        $sheet->getStyle("V{$tier1Row}")->getFont()->setBold(true)->setSize(8.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFBE185D'));

        $sheet->getStyle("A{$tier1Row}:AE{$tier1Row}")->applyFromArray($borderHeader);
        $sheet->getStyle("A{$tier1Row}:AE{$tier1Row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($tier1Row)->setRowHeight(22);

        // 5. Column Headers Tier 2
        $tier2Row = 10;
        $headers = [
            'A'  => 'No',
            'B'  => 'Process Item',
            'C'  => 'Process Step',
            'D'  => 'Process Work Element',
            'E'  => 'Function of Process',
            'F'  => 'Function of Product',
            'G'  => 'Function of Work',
            'H'  => 'Failure Mode',
            'I'  => 'Failure Effect',
            'J'  => 'Sev (S)',
            'K'  => 'Failure Cause',
            'L'  => 'Current Prevention',
            'M'  => 'Occ (O)',
            'N'  => 'Current Detection',
            'O'  => 'Det (D)',
            'P'  => 'AP',
            'Q'  => 'Special Char',
            'R'  => 'Rank',
            'S'  => 'Prevention Action',
            'T'  => 'Detection Action',
            'U'  => 'Responsible Person',
            'V'  => 'Target Date',
            'W'  => 'Status',
            'X'  => 'Action Taken',
            'Y'  => 'Comp Date',
            'Z'  => "Sev (S')",
            'AA' => "Occ (O')",
            'AB' => "Det (D')",
            'AC' => 'Special Product',
            'AD' => 'AP Optimization',
            'AE' => 'Remark',
        ];

        foreach ($headers as $col => $title) {
            $sheet->setCellValue("{$col}{$tier2Row}", $title);
        }
        $sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->applyFromArray($borderHeader);
        $sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getFont()->setBold(true)->setSize(8);
        $sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getRowDimension($tier2Row)->setRowHeight(32);

        // 6. Data Rows
        $currentRow = 11;
        $processes = $doc->processes;
        $failures  = $doc->failures;

        if ($processes->isEmpty() && $failures->isEmpty()) {
            $sheet->mergeCells("A{$currentRow}:AE{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Tidak ada data baris proses/kegagalan.');
            $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $currentRow++;
        } else {
            $maxRows = max($processes->count(), $failures->count());
            for ($idx = 0; $idx < $maxRows; $idx++) {
                $proc = $processes->get($idx);
                $fail = $failures->get($idx);

                $sheet->setCellValue("A{$currentRow}", $idx + 1);
                $sheet->setCellValue("B{$currentRow}", $proc->process_item ?? '');
                $sheet->setCellValue("C{$currentRow}", $proc->process_step ?? '');
                $sheet->setCellValue("D{$currentRow}", $proc->process_work ?? '');
                $sheet->setCellValue("E{$currentRow}", $proc->function_of_process ?? '');
                $sheet->setCellValue("F{$currentRow}", $proc->function_of_product ?? '');
                $sheet->setCellValue("G{$currentRow}", $proc->function_of_work ?? '');

                $sheet->setCellValue("H{$currentRow}", $fail->failure_mode ?? '');
                $sheet->setCellValue("I{$currentRow}", $fail->failure_effect ?? '');
                $sheet->setCellValue("J{$currentRow}", $fail->severity ?? '');
                $sheet->setCellValue("K{$currentRow}", $fail->failure_cause ?? '');
                $sheet->setCellValue("L{$currentRow}", $fail->current_prevention ?? '');
                $sheet->setCellValue("M{$currentRow}", $fail->occurrence ?? '');
                $sheet->setCellValue("N{$currentRow}", $fail->current_detection ?? '');
                $sheet->setCellValue("O{$currentRow}", $fail->detection ?? '');
                $sheet->setCellValue("P{$currentRow}", $fail->pfmea_ap ?? '');
                $sheet->setCellValue("Q{$currentRow}", $fail->special_characteristics ?? '');
                $sheet->setCellValue("R{$currentRow}", $fail->pfmea_rank ?? '');
                $sheet->setCellValue("S{$currentRow}", $fail->prevention_action ?? '');
                $sheet->setCellValue("T{$currentRow}", $fail->detection_action ?? '');
                $sheet->setCellValue("U{$currentRow}", $fail->responsible_person ?? '');
                $sheet->setCellValue("V{$currentRow}", $fail->target_completion ?? '');
                $sheet->setCellValue("W{$currentRow}", $fail->status ?? '');
                $sheet->setCellValue("X{$currentRow}", $fail->action_taken ?? '');
                $sheet->setCellValue("Y{$currentRow}", $fail->completion_date ?? '');
                $sheet->setCellValue("Z{$currentRow}", $fail->new_severity ?? '');
                $sheet->setCellValue("AA{$currentRow}", $fail->new_occurrence ?? '');
                $sheet->setCellValue("AB{$currentRow}", $fail->new_detection ?? '');
                $sheet->setCellValue("AC{$currentRow}", $fail->sp_product ?? '');
                $sheet->setCellValue("AD{$currentRow}", $fail->pfmea_ap_optimization ?? '');
                $sheet->setCellValue("AE{$currentRow}", $fail->remark ?? '');

                $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle("I{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("N{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("O{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("V{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("X{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("Y{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("Z{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("AA{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("AC{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("AE{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $currentRow++;
            }
        }

        // 7. CFT Approval Box (4 Approver Columns)
        $currentRow += 2;
        $sheet->mergeCells("A{$currentRow}:AE{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'CROSS-FUNCTIONAL TEAM APPROVAL & SIGNATURES');
        $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));
        $currentRow++;

        $cols = [
            ['role' => 'PREPARED BY (PEME)', 'step' => 0, 'start' => 'A', 'end' => 'G', 'user' => $doc->creator ? $doc->creator->name : ($doc->process_responsibility ?: 'Mas Hadid')],
            ['role' => 'CHECKED BY (SPV CFT)', 'step' => 1, 'start' => 'H', 'end' => 'N', 'user' => 'Dedy Mulyadi'],
            ['role' => 'CFT APPROVAL (MULTI-DEPT)', 'step' => 2, 'start' => 'O', 'end' => 'V', 'user' => 'Jakaria / Riky / Teguh / Ridwan'],
            ['role' => 'FINAL APPROVAL (DEPT HEAD QA)', 'step' => 3, 'start' => 'W', 'end' => 'AE', 'user' => 'Irfina Rosita'],
        ];

        // Header Row
        $headerRow = $currentRow;
        foreach ($cols as $c) {
            $sheet->mergeCells("{$c['start']}{$headerRow}:{$c['end']}{$headerRow}");
            $sheet->setCellValue("{$c['start']}{$headerRow}", $c['role']);
            $sheet->getStyle("{$c['start']}{$headerRow}:{$c['end']}{$headerRow}")->applyFromArray($borderThin);
            $sheet->getStyle("{$c['start']}{$headerRow}:{$c['end']}{$headerRow}")->getFont()->setBold(true)->setSize(8);
            $sheet->getStyle("{$c['start']}{$headerRow}:{$c['end']}{$headerRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
            $sheet->getStyle("{$c['start']}{$headerRow}:{$c['end']}{$headerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }
        $sheet->getRowDimension($headerRow)->setRowHeight(20);
        $currentRow++;

        // Name Row
        $nameRow = $currentRow;
        foreach ($cols as $c) {
            $sheet->mergeCells("{$c['start']}{$nameRow}:{$c['end']}{$nameRow}");
            $sheet->setCellValue("{$c['start']}{$nameRow}", $c['user']);
            $sheet->getStyle("{$c['start']}{$nameRow}:{$c['end']}{$nameRow}")->applyFromArray($borderThin);
            $sheet->getStyle("{$c['start']}{$nameRow}:{$c['end']}{$nameRow}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("{$c['start']}{$nameRow}:{$c['end']}{$nameRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }
        $sheet->getRowDimension($nameRow)->setRowHeight(22);
        $currentRow++;

        // Status Row
        $statusRow = $currentRow;
        foreach ($cols as $c) {
            if ($c['step'] === 0) {
                $statusVal = 'SUBMITTED';
                $color = 'FF166534';
            } else {
                $st = $doc->pfmeaApprovals ? $doc->pfmeaApprovals->firstWhere('step', $c['step']) : null;
                if ($st && $st->status === 'approved') {
                    $statusVal = ($c['step'] === 1) ? 'CHECKED' : (($c['step'] === 2) ? 'REVIEWED' : 'APPROVED');
                } else {
                    $statusVal = $st && $st->status ? strtoupper($st->status) : 'PENDING';
                }
                $color = in_array($statusVal, ['APPROVED', 'CHECKED', 'REVIEWED']) ? 'FF166534' : ($statusVal === 'REJECTED' ? 'FFDC2626' : 'FFD97706');
            }
            $sheet->mergeCells("{$c['start']}{$statusRow}:{$c['end']}{$statusRow}");
            $sheet->setCellValue("{$c['start']}{$statusRow}", $statusVal);
            $sheet->getStyle("{$c['start']}{$statusRow}:{$c['end']}{$statusRow}")->applyFromArray($borderThin);
            $sheet->getStyle("{$c['start']}{$statusRow}:{$c['end']}{$statusRow}")->getFont()->setBold(true)->setSize(8)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($color));
            $sheet->getStyle("{$c['start']}{$statusRow}:{$c['end']}{$statusRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }
        $sheet->getRowDimension($statusRow)->setRowHeight(18);
        $currentRow++;

        // Date Row
        $dateRow = $currentRow;
        foreach ($cols as $c) {
            if ($c['step'] === 0) {
                $dateVal = $doc->created_at ? $doc->created_at->format('d M Y') : date('d M Y');
            } else {
                $st = $doc->pfmeaApprovals ? $doc->pfmeaApprovals->firstWhere('step', $c['step']) : null;
                $rawDate = $st ? ($st->acted_at ?: $st->updated_at) : null;
                $dateVal = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d M Y') : '-';
            }
            $sheet->mergeCells("{$c['start']}{$dateRow}:{$c['end']}{$dateRow}");
            $sheet->setCellValue("{$c['start']}{$dateRow}", $dateVal);
            $sheet->getStyle("{$c['start']}{$dateRow}:{$c['end']}{$dateRow}")->applyFromArray($borderThin);
            $sheet->getStyle("{$c['start']}{$dateRow}:{$c['end']}{$dateRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF94A3B8'));
            $sheet->getStyle("{$c['start']}{$dateRow}:{$c['end']}{$dateRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }
        $sheet->getRowDimension($dateRow)->setRowHeight(18);
        $currentRow++;

        foreach (range('A', 'Z') as $c) {
            $sheet->getColumnDimension($c)->setWidth(16);
        }
        foreach (['AA', 'AB', 'AC', 'AD', 'AE'] as $c) {
            $sheet->getColumnDimension($c)->setWidth(16);
        }
        $sheet->getColumnDimension('A')->setWidth(18);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(22);
        $sheet->getColumnDimension('H')->setWidth(22);
        $sheet->getColumnDimension('I')->setWidth(24);
        $sheet->getColumnDimension('K')->setWidth(22);

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->pfmea_number ?: ('PFMEA_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'PFMEA') ? '' : 'PFMEA_';
        $revSuffix = '';
        if ($targetHistory) {
            $cleanRev = preg_replace('/[^A-Za-z0-9]/', '_', $targetHistory->revision ?: 'No_Rev');
            $revSuffix = '_' . trim($cleanRev, '_');
        }
        $filename = $prefix . $cleanDocNo . $revSuffix . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    // =========================================================
    // EXPORT PFMEA DOCUMENT TO PDF (.PDF)
    // =========================================================
    public function exportPdf($id)
    {
        $doc = PfmeaHeader::with([
            'processes',
            'failures',
            'revisionHistories',
            'pfmeaApprovals.user',
            'pfmeaApprovals.master',
            'creator',
        ])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = PfmeaController::canUserExportExcel($authUser, $doc) || $isCreator;
        $isApproverOfDoc = $authUser && $doc->pfmeaApprovals->contains(fn($a) => (int) $a->user_id === (int) $authUser->id);
        $canDownloadUnapprovedPdf = $authUser ? $authUser->canDownloadUnapprovedPdf($isPortalCreator, $isApproverOfDoc) : false;

        $isFullApproved = ($doc->approval_status === 'approved') || (bool)($doc->is_completed ?? false);
        $isUnderRevision = method_exists($doc, 'isUnderRevision') ? $doc->isUnderRevision() : false;

        $historyId = request('history_id') ?: request('revision_id');
        $targetHistory = null;
        if ($historyId) {
            $targetHistory = $doc->revisionHistories->firstWhere('id', (int)$historyId);
        }

        if ($targetHistory) {
            if ((!$targetHistory->is_processed || !$isFullApproved) && !$canDownloadUnapprovedPdf) {
                abort(403, 'Akses Ditolak: Revisi ini sedang dalam tahap revisi sehingga belum dapat diekspor oleh Reviewer.');
            }
            if (!empty($targetHistory->header_snapshot) && is_array($targetHistory->header_snapshot)) {
                $snap = $targetHistory->header_snapshot;
                if (isset($snap['company_name'])) $doc->company_name = $snap['company_name'];
                if (isset($snap['plant_location'])) $doc->plant_location = $snap['plant_location'];
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['model_year'])) $doc->model_year = $snap['model_year'];
                if (isset($snap['subject'])) $doc->subject = $snap['subject'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['pfmea_start'])) $doc->pfmea_start = $snap['pfmea_start'];
                if (isset($snap['pfmea_revision'])) $doc->pfmea_revision = $snap['pfmea_revision'];
                if (isset($snap['process_responsibility'])) $doc->process_responsibility = $snap['process_responsibility'];
                if (isset($snap['confidentiality_level'])) $doc->confidentiality_level = $snap['confidentiality_level'];
                if (isset($snap['cross_functional'])) $doc->cross_functional = $snap['cross_functional'];
                if (isset($snap['revision_description'])) $doc->revision_description = $snap['revision_description'];
                if (isset($snap['revision_category'])) $doc->revision_category = $snap['revision_category'];
            }
            $doc->revision = $targetHistory->revision;
            if ($targetHistory->description) {
                $doc->revision_description = $targetHistory->description;
            }
            if ($targetHistory->revision_category) {
                $doc->revision_category = $targetHistory->revision_category;
            }
            if ($targetHistory->revision_date) {
                $doc->publish_date = $targetHistory->revision_date;
            }
            if ($targetHistory->engineer) {
                $doc->process_responsibility = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotProcesses = collect($targetHistory->details_snapshot)->map(function ($p) {
                    $procObj = (object) $p;
                    $procObj->failures = collect($p['failures'] ?? [])->map(fn($f) => (object)$f);
                    return $procObj;
                });
                $allFailures = $snapshotProcesses->flatMap(fn($p) => $p->failures);
                if ($allFailures->isEmpty() && $doc->failures->isNotEmpty()) {
                    $allFailures = $doc->failures;
                }
                $doc->setRelation('processes', $snapshotProcesses);
                $doc->setRelation('failures', $allFailures);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        } else {
            if (($isUnderRevision || !$isFullApproved) && !$canDownloadUnapprovedPdf) {
                abort(403, 'Akses Ditolak: Dokumen / Riwayat PDF tidak dapat diunduh oleh Reviewer karena dokumen sedang dalam masa revisi atau belum full approved.');
            }
        }

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->pfmea_number ?: ('PFMEA_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'PFMEA') ? '' : 'PFMEA_';
        $revSuffix = '';
        if ($targetHistory) {
            $cleanRev = preg_replace('/[^A-Za-z0-9]/', '_', $targetHistory->revision ?: 'No_Rev');
            $revSuffix = '_' . trim($cleanRev, '_');
        }
        $filename = $prefix . $cleanDocNo . $revSuffix . '.pdf';

        $pdf = Pdf::loadView('pfmea.pdf', compact('doc'))
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false);

        return $pdf->download($filename);
    }
}

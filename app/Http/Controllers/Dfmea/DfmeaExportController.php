<?php

namespace App\Http\Controllers\Dfmea;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaRevisionHistory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class DfmeaExportController extends Controller
{
    // =========================================================
    // IMPORT EXCEL DATA TO TABLE — Parse Excel Spreadsheet
    // =========================================================
    public function importExcel(Request $request)
    {
        if (!DfmeaController::canUserCreateDfmea()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak: Hanya PIC Project yang diizinkan mengimpor file Excel DFMEA.'
            ], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:153600',
        ]);

        try {
            $file = $request->file('file');
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getRealPath());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getRealPath());
            $worksheet = $spreadsheet->getSheetByName('D-FMEA')
                ?? $spreadsheet->getSheetByName('DFMEA')
                ?? $spreadsheet->getActiveSheet();
            $sheet = $worksheet->toArray();

            if (empty($sheet) || count($sheet) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'File Excel kosong atau tidak memiliki data yang cukup.'
                ], 422);
            }

            // Cari baris header kolom dengan multi-kriteria (agar mengabaikan judul dokumen dan kop dokumen di baris 0-6)
            $headerRowIndex = -1;
            $colMap = [];

            foreach ($sheet as $idx => $row) {
                // Header tabel kolom riil selalu memiliki banyak kolom yang terisi (minimal 4 kolom)
                $nonEmptyCells = count(array_filter($row, fn($cell) => !empty(trim((string)$cell))));
                if ($nonEmptyCells < 4) {
                    continue; // Lewati judul dokumen (e.g. Row 0) atau baris kop
                }

                $rowStr = strtolower(implode(' ', array_filter($row)));
                
                $matches = 0;
                if (str_contains($rowStr, 'failure') || str_contains($rowStr, 'mode') || str_contains($rowStr, '不良模式') || str_contains($rowStr, 'kegagalan')) $matches++;
                if (str_contains($rowStr, 'effect') || str_contains($rowStr, 'dampak') || str_contains($rowStr, 'efek') || str_contains($rowStr, '影響')) $matches++;
                if (str_contains($rowStr, 'cause') || str_contains($rowStr, 'sebab') || str_contains($rowStr, 'penyebab') || str_contains($rowStr, '原因')) $matches++;
                if (str_contains($rowStr, 'sev') || str_contains($rowStr, '嚴重度')) $matches++;
                if (str_contains($rowStr, 'occ') || str_contains($rowStr, '發生率')) $matches++;
                if (str_contains($rowStr, 'det') || str_contains($rowStr, '難檢度')) $matches++;
                if (str_contains($rowStr, 'rpn') || str_contains($rowStr, '風險')) $matches++;
                if (str_contains($rowStr, 'prevent') || str_contains($rowStr, '預防')) $matches++;
                if (str_contains($rowStr, 'require') || str_contains($rowStr, '要求')) $matches++;
                if (str_contains($rowStr, 'action') || str_contains($rowStr, '措施')) $matches++;

                if ($matches >= 2) {
                    $headerRowIndex = $idx;
                    break;
                }
            }

            // Fallback jika tidak ditemukan dengan threshold >= 2 dan non-empty >= 4, cari baris dengan multi-kriteria
            if ($headerRowIndex === -1) {
                foreach ($sheet as $idx => $row) {
                    if ($idx < 3) continue; // lewati baris kop atas
                    $nonEmptyCells = count(array_filter($row, fn($cell) => !empty(trim((string)$cell))));
                    if ($nonEmptyCells < 3) continue;
                    $rowStr = strtolower(implode(' ', array_filter($row)));
                    if ((str_contains($rowStr, 'failure') || str_contains($rowStr, 'mode')) && (str_contains($rowStr, 'effect') || str_contains($rowStr, 'cause') || str_contains($rowStr, 'sev'))) {
                        $headerRowIndex = $idx;
                        break;
                    }
                }
            }

            // Ekstraksi metadata kop sebelum baris header tabel
            $headerInfo = DfmeaController::extractHeaderMetadata($sheet, $headerRowIndex > 0 ? $headerRowIndex : 12);

            // Dokumen baru hasil impor Excel selalu berstatus New Release murni (tanpa riwayat revisi warisan)
            $headerInfo['revision'] = 'No Rev';
            $headerInfo['revision_category'] = 'new';
            $headerInfo['revision_description'] = 'Dokumen rilis awal (Original Release)';

            // Scan baris header untuk memetakan nama kolom ke index
            if ($headerRowIndex !== -1) {
                $headerRowsToScan = [$sheet[$headerRowIndex]];
                if (isset($sheet[$headerRowIndex + 1])) {
                    $nextRowStr = strtolower(implode(' ', array_filter($sheet[$headerRowIndex + 1])));
                    if (str_contains($nextRowStr, '不良') || str_contains($nextRowStr, '功能') || str_contains($nextRowStr, '要求') || str_contains($nextRowStr, '嚴重') || str_contains($nextRowStr, '原因') || str_contains($nextRowStr, '管制') || str_contains($nextRowStr, '措施') || str_contains($nextRowStr, 'action taken')) {
                        $headerRowsToScan[] = $sheet[$headerRowIndex + 1];
                    }
                }

                foreach ($headerRowsToScan as $hRow) {
                    foreach ($hRow as $colIdx => $colVal) {
                        $cVal = strtolower(trim((string)$colVal));
                        if (empty($cVal)) continue;

                        $isAfter = (str_contains($cVal, 'after') || str_contains($cVal, "'") || str_contains($cVal, 'hasil') || str_contains($cVal, 'sesudah') || str_contains($cVal, '措施執行') || str_contains($cVal, '20分以下'));

                        if (!str_contains($cVal, 'prevent') && ($cVal === 'rev' || str_starts_with($cVal, 'rev ') || str_starts_with($cVal, 'rev.') || str_starts_with($cVal, 'rev_') || str_contains($cVal, 'revision') || str_contains($cVal, 'revisi') || str_contains($cVal, 'history') || str_contains($cVal, 'perubahan') || str_contains($cVal, '版次') || str_contains($cVal, '修訂')) && !isset($colMap['revision'])) {
                            $colMap['revision'] = $colIdx;
                        } elseif ((str_contains($cVal, 'part') || str_contains($cVal, 'item') || str_contains($cVal, 'function') || str_contains($cVal, 'fungsi') || str_contains($cVal, '部品') || str_contains($cVal, '名稱') || str_contains($cVal, '功能')) && !isset($colMap['item_function'])) {
                            $colMap['item_function'] = $colIdx;
                        } elseif ((str_contains($cVal, 'require') || str_contains($cVal, 'syarat') || str_contains($cVal, '要求')) && !isset($colMap['requirement'])) {
                            $colMap['requirement'] = $colIdx;
                        } elseif ((str_contains($cVal, 'failure mode') || str_contains($cVal, 'mode') || str_contains($cVal, 'kegagalan') || str_contains($cVal, '不良模式')) && !isset($colMap['failure_mode'])) {
                            $colMap['failure_mode'] = $colIdx;
                        } elseif ((str_contains($cVal, 'effect') || str_contains($cVal, 'dampak') || str_contains($cVal, 'efek') || str_contains($cVal, '影響')) && !isset($colMap['potential_effect'])) {
                            $colMap['potential_effect'] = $colIdx;
                        } elseif ($cVal === 'sev' || str_contains($cVal, 'severity') || $cVal === 's' || $cVal === "s'" || str_contains($cVal, '嚴重度')) {
                            if ($isAfter) {
                                if (!isset($colMap['severity_after'])) $colMap['severity_after'] = $colIdx;
                            } else {
                                if (!isset($colMap['severity'])) $colMap['severity'] = $colIdx;
                            }
                        } elseif (str_contains($cVal, 'class') || str_contains($cVal, 'klasifikasi') || str_contains($cVal, '等級') || str_contains($cVal, '品質')) {
                            $colMap['classification'] = $colIdx;
                        } elseif ((str_contains($cVal, 'cause') || str_contains($cVal, 'sebab') || str_contains($cVal, 'penyebab') || str_contains($cVal, '原因')) && !isset($colMap['potential_cause'])) {
                            $colMap['potential_cause'] = $colIdx;
                        } elseif (str_contains($cVal, 'occ') || str_contains($cVal, 'occurrence') || $cVal === 'o' || $cVal === "o'" || str_contains($cVal, '發生率')) {
                            if ($isAfter) {
                                if (!isset($colMap['occurrence_after'])) $colMap['occurrence_after'] = $colIdx;
                            } else {
                                if (!isset($colMap['occurrence'])) $colMap['occurrence'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'prevent') || str_contains($cVal, 'pencegahan') || str_contains($cVal, '預防')) && !isset($colMap['current_prevention'])) {
                            $colMap['current_prevention'] = $colIdx;
                        } elseif (((str_contains($cVal, 'detect') && (str_contains($cVal, 'current') || str_contains($cVal, 'control') || str_contains($cVal, 'design') || str_contains($cVal, 'ive') || str_contains($cVal, 'method'))) || str_contains($cVal, 'deteksi') || str_contains($cVal, '偵測') || (str_contains($cVal, 'detection') && isset($colMap['current_prevention']) && !isset($colMap['current_detection']))) && !isset($colMap['current_detection']) && !str_contains($cVal, 'score') && !str_contains($cVal, 'rating')) {
                            $colMap['current_detection'] = $colIdx;
                        } elseif ($cVal === 'det' || str_starts_with($cVal, 'det') || str_contains($cVal, 'detection') || $cVal === 'd' || $cVal === "d'" || str_contains($cVal, '難檢度') || str_contains($cVal, 'score') || str_contains($cVal, 'rating')) {
                            if ($isAfter) {
                                if (!isset($colMap['detection_after'])) $colMap['detection_after'] = $colIdx;
                            } else {
                                if (!isset($colMap['detection'])) $colMap['detection'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'action') || str_contains($cVal, 'recommend') || str_contains($cVal, 'rekomendasi') || str_contains($cVal, '建議措施')) && !str_contains($cVal, 'taken') && !str_contains($cVal, '已採') && !isset($colMap['recommended_action'])) {
                            $colMap['recommended_action'] = $colIdx;
                        } elseif (str_contains($cVal, 'resp') || str_contains($cVal, 'tanggung') || str_contains($cVal, 'pic') || str_contains($cVal, '責任者')) {
                            $colMap['responsibility'] = $colIdx;
                            if (str_contains($cVal, 'target') || str_contains($cVal, 'date') || str_contains($cVal, 'tanggal') || str_contains($cVal, '目標完成日')) {
                                $colMap['target_date'] = $colIdx;
                            }
                        } elseif (str_contains($cVal, 'target') || str_contains($cVal, 'date') || str_contains($cVal, 'tanggal') || str_contains($cVal, '目標完成日')) {
                            $colMap['target_date'] = $colIdx;
                        } elseif (str_contains($cVal, 'taken') || str_contains($cVal, 'tindakan') || str_contains($cVal, '已採') || str_contains($cVal, '已採取措施')) {
                            $colMap['action_taken'] = $colIdx;
                        } elseif (str_contains($cVal, 'approval') || str_contains($cVal, 'signed') || str_contains($cVal, 'ttd') || str_contains($cVal, 'persetujuan') || str_contains($cVal, '核准') || str_contains($cVal, '審核')) {
                            $colMap['approval_status'] = $colIdx;
                        }
                    }
                }
            }

            // Deteksi silang apakah file terindikasi sebagai dokumen lain
            $sheetTitle = strtolower($worksheet->getTitle());
            $sampleHeaderRows = array_slice($sheet, 0, min(15, count($sheet)));
            $sheetStr = strtolower($sheetTitle . ' ' . implode(' ', array_map(fn($r) => implode(' ', array_filter($r)), $sampleHeaderRows)));

            $isPfmea = str_contains($sheetStr, 'p-fmea') 
                || str_contains($sheetStr, 'pfmea') 
                || str_contains($sheetStr, 'process failure') 
                || str_contains($sheetStr, 'process item') 
                || str_contains($sheetStr, 'process step')
                || str_contains($sheetStr, 'work element')
                || str_contains($sheetStr, 'structure analysis')
                || isset($colMap['process_item']) 
                || isset($colMap['process_step']);

            $isQcpc = str_contains($sheetStr, 'qcpc') 
                || str_contains($sheetStr, 'control plan') 
                || str_contains($sheetStr, 'parameter check') 
                || str_contains($sheetStr, 'point check')
                || str_contains($sheetStr, 'recording process')
                || str_contains($sheetStr, 'improvement process');

            $isDfmea = str_contains($sheetStr, 'd-fmea') 
                || str_contains($sheetStr, 'dfmea') 
                || str_contains($sheetStr, 'design failure') 
                || str_contains($sheetStr, 'design control');

            // 1. Jika terdeteksi kuat sebagai PFMEA, tolak langsung!
            if ($isPfmea && !$isDfmea) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'DFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi DFMEA.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen PFMEA (Process FMEA), bukan DFMEA. Silakan gunakan template resmi DFMEA.',
                    'template_url'  => route('dfmea.template_excel')
                ], 422);
            }

            // 2. Jika terdeteksi kuat sebagai QCPC, tolak langsung!
            if ($isQcpc && !$isDfmea) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'DFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi DFMEA.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen QCPC / Control Plan, bukan DFMEA. Silakan gunakan template resmi DFMEA.',
                    'template_url'  => route('dfmea.template_excel')
                ], 422);
            }

            // 3. Validasi keberadaan kolom kunci DFMEA
            $requiredKeyCount = 0;
            $coreDfmeaKeys = ['failure_mode', 'potential_effect', 'severity', 'potential_cause', 'item_function', 'requirement'];
            foreach ($coreDfmeaKeys as $ck) {
                if (isset($colMap[$ck])) {
                    $requiredKeyCount++;
                }
            }

            // Minimal harus ada 3 kolom kunci dan bukan acak
            if ($headerRowIndex === -1 || $requiredKeyCount < 3 || (!isset($colMap['item_function']) && !isset($colMap['requirement']) && !$isDfmea)) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'DFMEA',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi DFMEA.',
                    'hint'          => 'File yang diunggah tidak memiliki struktur kolom tabel DFMEA (seperti Part No/Function, Requirement, Potential Failure Mode, Effect, dan Cause). Silakan unduh template resmi DFMEA.',
                    'template_url'  => route('dfmea.template_excel')
                ], 422);
            }

            $startDataRow = $headerRowIndex + 1;
            if (isset($headerRowsToScan) && count($headerRowsToScan) > 1) {
                $startDataRow = $headerRowIndex + count($headerRowsToScan);
            }

            $parsedData = [];
            for ($i = $startDataRow; $i < count($sheet); $i++) {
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
                    break; // Selesai membaca baris data tabel FMEA, abaikan tabel riwayat revisi di footer
                }

                $getVal = function ($key) use ($colMap, $r) {
                    if (isset($colMap[$key]) && isset($r[$colMap[$key]])) {
                        return trim((string)$r[$colMap[$key]]);
                    }
                    return '';
                };

                $itemFunc = $getVal('item_function');
                $req      = $getVal('requirement');
                $fail     = $getVal('failure_mode');

                if (empty($itemFunc) && empty($req) && empty($fail)) continue;

                // Abaikan baris header berulang di dalam tabel multi-halaman Excel
                if (preg_match('/(?:potential\s*failure|不良模式|recommend\s*action|建議措施)/iu', $fail) ||
                    (preg_match('/(?:part\s*no|件號|function|功能)/iu', $itemFunc) && preg_match('/(?:requirement|要求|potential|不良)/iu', $req . $fail))) {
                    continue;
                }

                $cleanItemFunc = strtolower(trim($itemFunc));
                if (in_array($cleanItemFunc, ['revision', 'revisi', 'rev', 'rev.', 'history', 'catatan', 'note', 'notes'], true) || preg_match('/^rev\.?\s*\d+$/i', $cleanItemFunc)) {
                    if (empty($fail) && empty($req)) {
                        continue;
                    }
                }

                // Lewati baris kosong tanpa failure mode dan recommended action
                if (empty($fail) && empty($req) && empty($getVal('recommended_action'))) {
                    continue;
                }

                $s = (int)$getVal('severity');
                $o = (int)$getVal('occurrence');
                $d = (int)$getVal('detection');

                $so = ($s > 0 && $o > 0) ? ($s * $o) : '-';
                $rpn = ($s > 0 && $o > 0 && $d > 0) ? ($s * $o * $d) : '';

                $sAfter = (int)$getVal('severity_after');
                if ($sAfter <= 0) $sAfter = $s;

                $oAfter = (int)$getVal('occurrence_after');
                $dAfter = (int)$getVal('detection_after');

                $soAfter = ($sAfter > 0 && $oAfter > 0) ? ($sAfter * $oAfter) : '-';
                $rpnAfter = ($sAfter > 0 && $oAfter > 0 && $dAfter > 0) ? ($sAfter * $oAfter * $dAfter) : '';

                $parsedData[] = [
                    'revision'           => 'No Rev',
                    'item_function'      => $itemFunc,
                    'requirement'        => $req,
                    'failure_mode'       => $fail,
                    'potential_effect'   => $getVal('potential_effect'),
                    'severity'           => $s > 0 ? $s : '',
                    'classification'     => $getVal('classification'),
                    'potential_cause'    => $getVal('potential_cause'),
                    'occurrence'         => $o > 0 ? $o : '',
                    'current_prevention' => $getVal('current_prevention'),
                    'current_detection'  => $getVal('current_detection'),
                    'detection'          => $d > 0 ? $d : '',
                    'so_val'             => $so,
                    'rpn_val'            => $rpn,
                    'recommended_action' => $getVal('recommended_action'),
                    'responsibility'     => (function() use ($getVal) {
                        $rawResp = (string)$getVal('responsibility');
                        if (empty(trim($rawResp))) return '';
                        // Hapus seluruh format tanggal (YYYY.MM.DD, YYYY-MM-DD, DD/MM/YYYY, dsb.)
                        $clean = preg_replace('/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/', '', $rawResp);
                        $lines = preg_split('/[\r\n]+/', $clean);
                        $cleanLines = [];
                        foreach ($lines as $line) {
                            $l = trim($line, " \t\n\r\0\x0B/-|、:,;");
                            if (!empty($l)) {
                                $cleanLines[] = $l;
                            }
                        }
                        return implode(', ', $cleanLines);
                    })(),
                    'target_date'        => (function() use ($getVal) {
                        $rawDate = (string)$getVal('target_date');
                        $rawResp = (string)$getVal('responsibility');
                        $extractedDate = '';

                        // 1. Cek dari kolom target_date tersendiri
                        if (!empty($rawDate) && $rawDate !== $rawResp) {
                            if (is_numeric($rawDate) && $rawDate > 20000 && $rawDate < 70000) {
                                try {
                                    $extractedDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$rawDate)->format('Y-m-d');
                                } catch (\Throwable $e) {}
                            } else {
                                $t = strtotime(str_replace(['/', '.'], '-', $rawDate));
                                if ($t !== false) {
                                    $extractedDate = date('Y-m-d', $t);
                                }
                            }
                        }

                        // 2. Jika tanggal belum didapat atau tergabung di kolom responsibility
                        if (empty($extractedDate) && !empty($rawResp)) {
                            if (preg_match_all('/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/', $rawResp, $matches)) {
                                $dates = [];
                                foreach ($matches[1] as $dStr) {
                                    $t = strtotime(str_replace(['/', '.'], '-', $dStr));
                                    if ($t !== false) {
                                        $dates[] = date('Y-m-d', $t);
                                    }
                                }
                                if (!empty($dates)) {
                                    sort($dates);
                                    $extractedDate = end($dates); // Target date penyelesaian akhir
                                }
                            }
                        }
                        return $extractedDate;
                    })(),
                    'action_taken'       => $getVal('action_taken'),
                    'occurrence_after'   => $oAfter > 0 ? $oAfter : '',
                    'detection_after'    => $dAfter > 0 ? $dAfter : '',
                    'so_after_val'       => $soAfter,
                    'rpn_after_val'      => $rpnAfter,
                    'approval_status'    => $getVal('approval_status'),
                ];
            }

            if (empty($parsedData)) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'DFMEA',
                    'message'       => 'Format file Excel tidak sesuai atau tidak ada baris data DFMEA yang dapat dibaca.',
                    'hint'          => 'Pastikan baris data terisi di bawah header tabel DFMEA dan sesuai dengan format template resmi.',
                    'template_url'  => route('dfmea.template_excel')
                ], 422);
            }

            return response()->json([
                'success'     => true,
                'message'     => 'Berhasil membaca ' . count($parsedData) . ' baris data dari file Excel.',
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
    // DOWNLOAD TEMPLATE EXCEL DFMEA
    // =========================================================
    public function downloadTemplate()
    {
        $xlsxPath = public_path('samples/Template_DFMEA_Juoku_Standard.xlsx');
        if (!file_exists($xlsxPath)) {
            $xlsxPath = public_path('samples/contoh_dfmea_juoku_valid.xlsx');
        }
        if (!file_exists($xlsxPath)) {
            $xlsxPath = base_path('contoh_dfmea_juoku_valid.xlsx');
        }
        if (file_exists($xlsxPath)) {
            return response()->download($xlsxPath, 'Template_DFMEA_Juoku_Standard.xlsx', [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0',
                'Pragma'        => 'no-cache',
                'Expires'       => 'Thu, 01 Jan 1970 00:00:00 GMT',
            ]);
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_DFMEA_Import.csv"',
        ];

        $columns = [
            'Revision / History of Change',
            'Part No / Name / Function',
            'Requirement',
            'Potential Failure Mode',
            'Potential Effect of Failure',
            'Sev',
            'Class',
            'Potential Cause of Failure',
            'Occur',
            'Current Design Preventive Control',
            'Current Design Detective Control',
            'Det',
            'Recommend Action',
            'Responsibility',
            'Target Completion Date',
            'Action Taken',
            'Occ (After)',
            'Det (After)',
        ];

        $sampleRow = [
            'No Rev',
            'Headlamp Housing Assembly',
            'Tahan benturan 50G & kedap air',
            'Retak/Crack pada bracket dudukan',
            'Lampu longgar dan kemasukan air',
            '7',
            'Critical',
            'Material stress akibat injeksi molding',
            '3',
            'SOP Tekanan Injeksi Molding',
            'Visual Inspection & Leak Test',
            '2',
            'Penambahan ketebalan rib dudukan 2mm',
            'Agung Budiyanto',
            '2026-09-15',
            'Telah ditambahkan rib dudukan 2mm',
            '2',
            '2',
        ];

        $callback = function () use ($columns, $sampleRow) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);
            fputcsv($file, $sampleRow);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================
    // EXPORT DFMEA DOCUMENT TO EXCEL (.XLSX)
    // =========================================================
    public function exportExcel($id)
    {
        $doc = DfmeaHeader::with(['details', 'approvals.user', 'revisionHistories', 'creator'])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = DfmeaController::canUserExportExcel($authUser, $doc) || $isCreator;

        if (!DfmeaController::canUserExportExcel($authUser, $doc, true)) {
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
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['part_name'])) $doc->part_name = $snap['part_name'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['model'])) $doc->model = $snap['model'];
                if (isset($snap['responsible_engineer'])) $doc->responsible_engineer = $snap['responsible_engineer'];
                if (isset($snap['publish_date'])) $doc->publish_date = $snap['publish_date'];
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
                $doc->responsible_engineer = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotDetails = collect($targetHistory->details_snapshot)->map(function ($item) {
                    return new \App\Models\DfmeaDetail((array) $item);
                });
                $doc->setRelation('details', $snapshotDetails);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('DFMEA');

        // Page setup & gridlines
        $sheet->setShowGridLines(true);

        // Styling definitions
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

        // -------------------------------------------------------------
        // BARIS 1: Judul Dokumen & Info Nomor
        // -------------------------------------------------------------
        $sheet->setCellValue('A1', 'POTENTIAL FAILURE MODE AND EFFECTS ANALYSIS (DESIGN FMEA)');
        $sheet->mergeCells('A1:N1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $docRevLabel = empty($doc->revision) || in_array(strtolower(trim($doc->revision)), ['no rev', 'none', '-', '0', '00'])
            ? 'No Rev'
            : (str_starts_with(strtolower($doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad($doc->revision, 2, '0', STR_PAD_LEFT));

        $sheet->setCellValue('O1', 'Doc No: ' . ($doc->document_number ?? '-'));
        $sheet->mergeCells('O1:R1');
        $sheet->getStyle('O1')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('O1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('S1', 'Page: 1 / 1');
        $sheet->mergeCells('S1:U1');
        $sheet->getStyle('S1')->getFont()->setSize(10);
        $sheet->getStyle('S1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);

        // -------------------------------------------------------------
        // BARIS 2: Customer, Model, Part Name, Part No
        // -------------------------------------------------------------
        $sheet->setCellValue('A2', 'Customer 客戶： ' . ($doc->customer_name ?? '-'));
        $sheet->mergeCells('A2:D2');
        $sheet->setCellValue('E2', 'Model 車型： ' . ($doc->model ?? '-'));
        $sheet->mergeCells('E2:G2');
        $sheet->setCellValue('H2', 'Part Name 品名： ' . ($doc->part_name ?? '-'));
        $sheet->mergeCells('H2:L2');
        $sheet->setCellValue('M2', 'Part No. 品號： ' . ($doc->part_number ?? '-'));
        $sheet->mergeCells('M2:U2');

        // -------------------------------------------------------------
        // BARIS 3: Design Responsibility, Prepared By, Date, Revision
        // -------------------------------------------------------------
        $revStr = $docRevLabel;
        if ($doc->revision_description) {
            $revStr .= ' (' . $doc->revision_description . ')';
        }
        $sheet->setCellValue('A3', 'Design Responsibility 設計責任： ' . ($doc->responsible_engineer ?? '-'));
        $sheet->mergeCells('A3:D3');
        $sheet->setCellValue('E3', 'Prepared By 編制者： ' . ($doc->responsible_engineer ?? '-'));
        $sheet->mergeCells('E3:G3');
        $sheet->setCellValue('H3', 'FMEA Date 編制日期： ' . ($doc->publish_date ?? '-'));
        $sheet->mergeCells('H3:L3');
        $sheet->setCellValue('M3', 'Revision 版次： ' . $revStr);
        $sheet->mergeCells('M3:U3');

        // -------------------------------------------------------------
        // BARIS 4: Status & Approval Information
        // -------------------------------------------------------------
        $approvalTexts = [];
        foreach ($doc->approvals as $app) {
            $uName = $app->user->name ?? ('User #' . $app->user_id);
            $approvalTexts[] = "Step {$app->step} ({$uName}): " . ucfirst($app->status);
        }
        $appSummary = !empty($approvalTexts) ? implode(' | ', $approvalTexts) : 'No approvals assigned';
        $statusStr = 'Status 狀態： ' . ucfirst($doc->approval_status ?? 'Draft') . ' (' . $appSummary . ')';
        if ($doc->revision_description) {
            $statusStr .= ' | Catatan Revisi: ' . $doc->revision_description;
        }
        $sheet->setCellValue('A4', $statusStr);
        $sheet->mergeCells('A4:U4');

        // Style Baris 2 - 4 (Kop)
        $sheet->getStyle('A2:U4')->getFont()->setSize(9.5);
        $sheet->getStyle('A2:U4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:U4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
        $sheet->getStyle('A2:U4')->applyFromArray($borderThin);

        // Baris 5: Spasi kosong (Row height 8)
        $sheet->getRowDimension(5)->setRowHeight(8);

        // -------------------------------------------------------------
        // BARIS 6 & 7: Header Kolom Dwibahasa (English + Chinese) - 21 Kolom
        // -------------------------------------------------------------
        $headersEn = [
            'No',
            'Part No. / Name / Function',
            'Requirement',
            'Potential Failure Mode',
            'Potential Effect of Failure',
            'Sev',
            'Class',
            'Potential Cause of Failure',
            'Occur',
            'Current Design Preventive Control',
            'Current Design Detective Control',
            'Det',
            'S x O',
            'RPN',
            'Recommend Action',
            'Responsibility / Target Completion Date',
            'Action Taken',
            'Occ',
            'Det',
            'S x O',
            'RPN',
        ];

        $headersZh = [
            '項次',
            '部品 / 件號 / 名稱 / 功能',
            '要求',
            '潛在不良模式',
            '潛在不良模式的影響',
            '嚴重度',
            '品質等級',
            '潛在不良模式的原因',
            '發生率',
            '現行設計預防管制',
            '現行設計偵測管制',
            '難檢度',
            '嚴重度x發生率',
            '風險優先數',
            '建議措施',
            '責任者 / 目標完成日',
            '已採取措施',
            '措施發生率',
            '措施難檢度',
            '措施嚴重度x發生率',
            '措施風險優先數',
        ];

        foreach ($headersEn as $idx => $hText) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue($colLetter . '6', $hText);
        }

        foreach ($headersZh as $idx => $hText) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue($colLetter . '7', $hText);
        }

        // Style table headers (Rows 6 & 7)
        $sheet->getStyle('A6:U7')->getFont()->setBold(true)->setSize(9.5);
        $sheet->getStyle('A6:U7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A6:U7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2EFDA'); // Soft green matching Juoku
        $sheet->getStyle('A6:U7')->applyFromArray($borderHeader);

        // -------------------------------------------------------------
        // BARIS 8+: Data Details
        // -------------------------------------------------------------
        $currentRow = 8;

        foreach ($doc->details as $idx => $detail) {
            $respAndDate = trim(($detail->responsibility ?? '') . ' ' . ($detail->target_date ?? ''));
            $s = is_numeric($detail->severity) ? (float)$detail->severity : null;
            $o = is_numeric($detail->occurrence) ? (float)$detail->occurrence : null;
            $d = is_numeric($detail->detection) ? (float)$detail->detection : null;
            $so = ($s && $o) ? ($s * $o) : '-';
            $rpn = ($s && $o && $d) ? ($s * $o * $d) : ($detail->rpn ?: '');

            $oAfter = is_numeric($detail->occurrence_after) ? (float)$detail->occurrence_after : null;
            $dAfter = is_numeric($detail->detection_after) ? (float)$detail->detection_after : null;
            $soAfter = ($s && $oAfter) ? ($s * $oAfter) : '-';
            $rpnAfter = ($s && $oAfter && $dAfter) ? ($s * $oAfter * $dAfter) : ($detail->rpn_after ?: '');

            $sheet->setCellValue('A' . $currentRow, $idx + 1);
            $sheet->setCellValue('B' . $currentRow, $detail->item_function);
            $sheet->setCellValue('C' . $currentRow, $detail->requirement);
            $sheet->setCellValue('D' . $currentRow, $detail->failure_mode);
            $sheet->setCellValue('E' . $currentRow, $detail->potential_effect);
            $sheet->setCellValue('F' . $currentRow, $detail->severity !== null && $detail->severity !== '' ? (int)$detail->severity : '');
            $sheet->setCellValue('G' . $currentRow, $detail->classification);
            $sheet->setCellValue('H' . $currentRow, $detail->potential_cause);
            $sheet->setCellValue('I' . $currentRow, $detail->occurrence !== null && $detail->occurrence !== '' ? (int)$detail->occurrence : '');
            $sheet->setCellValue('J' . $currentRow, $detail->current_prevention);
            $sheet->setCellValue('K' . $currentRow, $detail->current_detection);
            $sheet->setCellValue('L' . $currentRow, $detail->detection !== null && $detail->detection !== '' ? (int)$detail->detection : '');
            $sheet->setCellValue('M' . $currentRow, $so);
            $sheet->setCellValue('N' . $currentRow, $rpn);
            $sheet->setCellValue('O' . $currentRow, $detail->recommended_action);
            $sheet->setCellValue('P' . $currentRow, $respAndDate);
            $sheet->setCellValue('Q' . $currentRow, $detail->action_taken);
            $sheet->setCellValue('R' . $currentRow, $detail->occurrence_after !== null && $detail->occurrence_after !== '' ? (int)$detail->occurrence_after : '');
            $sheet->setCellValue('S' . $currentRow, $detail->detection_after !== null && $detail->detection_after !== '' ? (int)$detail->detection_after : '');
            $sheet->setCellValue('T' . $currentRow, $soAfter);
            $sheet->setCellValue('U' . $currentRow, $rpnAfter);

            // Styling baris data
            $sheet->getStyle('A' . $currentRow . ':U' . $currentRow)->applyFromArray($borderThin);
            $sheet->getStyle('A' . $currentRow . ':U' . $currentRow)->getFont()->setSize(9.5);
            $sheet->getStyle('A' . $currentRow . ':U' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            
            // Alignment tengah untuk kolom ringkas
            $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('L' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('M' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('N' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('R' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('S' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('T' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('U' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Wrap text untuk kolom uraian teks
            $sheet->getStyle('B' . $currentRow . ':E' . $currentRow)->getAlignment()->setWrapText(true);
            $sheet->getStyle('H' . $currentRow)->getAlignment()->setWrapText(true);
            $sheet->getStyle('J' . $currentRow . ':K' . $currentRow)->getAlignment()->setWrapText(true);
            $sheet->getStyle('O' . $currentRow . ':Q' . $currentRow)->getAlignment()->setWrapText(true);

            $currentRow++;
        }

        // Jika dokumen belum memiliki detail, buat 1 baris kosong
        if ($doc->details->isEmpty()) {
            $sheet->setCellValue('A8', 1);
            $sheet->setCellValue('B8', $doc->part_name ?: '-');
            $sheet->getStyle('A8:U8')->applyFromArray($borderThin);
            $sheet->getStyle('A8:U8')->getFont()->setSize(9.5);
            $sheet->getStyle('A8:U8')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $currentRow = 9;
        }

        // -------------------------------------------------------------
        // RIWAYAT REVISI DOKUMEN (REVISION HISTORY TABLE)
        // -------------------------------------------------------------
        if ($doc->revisionHistories && $doc->revisionHistories->count() > 0) {
            $currentRow++;
            $sheet->mergeCells("A{$currentRow}:U{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'RIWAYAT REVISI DOKUMEN (REVISION HISTORY)');
            $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $currentRow++;

            // Header Tabel Revisi
            $sheet->setCellValue("A{$currentRow}", 'No');
            $sheet->setCellValue("B{$currentRow}", 'Revision');
            $sheet->mergeCells("B{$currentRow}:C{$currentRow}");
            $sheet->setCellValue("D{$currentRow}", 'Kategori Revisi');
            $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
            $sheet->setCellValue("G{$currentRow}", 'Tanggal Revisi');
            $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
            $sheet->setCellValue("J{$currentRow}", 'Uraian / Deskripsi Catatan Revisi');
            $sheet->mergeCells("J{$currentRow}:P{$currentRow}");
            $sheet->setCellValue("Q{$currentRow}", 'PIC / Engineer');
            $sheet->mergeCells("Q{$currentRow}:S{$currentRow}");
            $sheet->setCellValue("T{$currentRow}", 'Status');
            $sheet->mergeCells("T{$currentRow}:U{$currentRow}");

            $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
            $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $currentRow++;

            foreach ($doc->revisionHistories as $rIdx => $rItem) {
                $sheet->setCellValue("A{$currentRow}", $rIdx + 1);
                $sheet->setCellValue("B{$currentRow}", $rItem->revision ?: 'No Rev');
                $sheet->mergeCells("B{$currentRow}:C{$currentRow}");
                $sheet->setCellValue("D{$currentRow}", $rItem->revision_category ?: 'New Release');
                $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
                $sheet->setCellValue("G{$currentRow}", $rItem->revision_date ? \Carbon\Carbon::parse($rItem->revision_date)->format('d M Y') : '-');
                $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
                $sheet->setCellValue("J{$currentRow}", $rItem->description ?: '-');
                $sheet->mergeCells("J{$currentRow}:P{$currentRow}");
                $sheet->setCellValue("Q{$currentRow}", $rItem->engineer ?: '-');
                $sheet->mergeCells("Q{$currentRow}:S{$currentRow}");
                $sheet->setCellValue("T{$currentRow}", $rItem->is_processed ? 'Processed' : 'Pending');
                $sheet->mergeCells("T{$currentRow}:U{$currentRow}");

                $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setSize(8);
                $sheet->getStyle("A{$currentRow}:I{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle("J{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $sheet->getStyle("Q{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($currentRow)->setRowHeight(20);
                $currentRow++;
            }
        }

        // -------------------------------------------------------------
        // MATRIKS PERSETUJUAN (APPROVAL SIGNATURES - 3 COLUMNS)
        // -------------------------------------------------------------
        $currentRow++;
        $step1App = $doc->approvals ? $doc->approvals->firstWhere('step', 1) : null;
        $step2App = $doc->approvals ? $doc->approvals->firstWhere('step', 2) : null;

        $prepName = $doc->responsible_engineer ?: ($doc->creator->name ?? 'PIC Project');
        $step1Name = $step1App && $step1App->user ? $step1App->user->name : 'Muhammad Ridwan';
        $step2Name = $step2App && $step2App->user ? $step2App->user->name : 'Antony';

        $s1Status = ($step1App && $step1App->status === 'approved') ? 'CHECKED' : ($step1App && $step1App->status ? strtoupper($step1App->status) : 'PENDING');
        $s2Status = $step2App && $step2App->status ? strtoupper($step2App->status) : 'PENDING';

        $prepDate = $doc->publish_date 
            ? \Carbon\Carbon::parse($doc->publish_date)->format('d M Y') 
            : ($doc->created_at ? $doc->created_at->format('d M Y') : date('d M Y'));
        $s1RawDate = $step1App ? ($step1App->acted_at ?: $step1App->updated_at) : null;
        $s1Date = $s1RawDate ? \Carbon\Carbon::parse($s1RawDate)->format('d M Y') : '-';
        $s2RawDate = $step2App ? ($step2App->acted_at ?: $step2App->updated_at) : null;
        $s2Date = $s2RawDate ? \Carbon\Carbon::parse($s2RawDate)->format('d M Y') : '-';

        // Header Signatures
        $sheet->mergeCells("A{$currentRow}:G{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'PREPARED BY (PIC PROJECT)');
        $sheet->mergeCells("H{$currentRow}:N{$currentRow}");
        $sheet->setCellValue("H{$currentRow}", 'CHECKED BY (STEP 1)');
        $sheet->mergeCells("O{$currentRow}:U{$currentRow}");
        $sheet->setCellValue("O{$currentRow}", 'APPROVED BY (STEP 2)');

        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($currentRow)->setRowHeight(22);
        $currentRow++;

        // Names
        $sheet->mergeCells("A{$currentRow}:G{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $prepName);
        $sheet->mergeCells("H{$currentRow}:N{$currentRow}");
        $sheet->setCellValue("H{$currentRow}", $step1Name);
        $sheet->mergeCells("O{$currentRow}:U{$currentRow}");
        $sheet->setCellValue("O{$currentRow}", $step2Name);

        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($currentRow)->setRowHeight(20);
        $currentRow++;

        // Status (SUBMITTED / CHECKED / APPROVED / REJECTED / PENDING)
        $sheet->mergeCells("A{$currentRow}:G{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'SUBMITTED');
        $sheet->mergeCells("H{$currentRow}:N{$currentRow}");
        $sheet->setCellValue("H{$currentRow}", $s1Status);
        $sheet->mergeCells("O{$currentRow}:U{$currentRow}");
        $sheet->setCellValue("O{$currentRow}", $s2Status);

        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setBold(true)->setSize(8);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF166534'));
        $sheet->getStyle("H{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s1Status === 'CHECKED' ? 'FF166534' : ($s1Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $sheet->getStyle("O{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s2Status === 'APPROVED' ? 'FF166534' : ($s2Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $sheet->getRowDimension($currentRow)->setRowHeight(18);
        $currentRow++;

        // Roles
        $sheet->mergeCells("A{$currentRow}:G{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'Product Engineering Staff');
        $sheet->mergeCells("H{$currentRow}:N{$currentRow}");
        $sheet->setCellValue("H{$currentRow}", 'Supervisor Product Engineering');
        $sheet->mergeCells("O{$currentRow}:U{$currentRow}");
        $sheet->setCellValue("O{$currentRow}", 'Dept Head Product Engineering');

        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($currentRow)->setRowHeight(18);
        $currentRow++;

        // Timestamps
        $sheet->mergeCells("A{$currentRow}:G{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $prepDate);
        $sheet->mergeCells("H{$currentRow}:N{$currentRow}");
        $sheet->setCellValue("H{$currentRow}", $s1Date);
        $sheet->mergeCells("O{$currentRow}:U{$currentRow}");
        $sheet->setCellValue("O{$currentRow}", $s2Date);

        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF94A3B8'));
        $sheet->getStyle("A{$currentRow}:U{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($currentRow)->setRowHeight(18);

        // Lebar kolom preset yang proporsional (21 kolom)
        $columnWidths = [
            'A' => 6,  // No
            'B' => 28, // Part No. / Name / Function
            'C' => 22, // Requirement
            'D' => 25, // Potential Failure Mode
            'E' => 25, // Potential Effect of Failure
            'F' => 8,  // Sev
            'G' => 10, // Class
            'H' => 25, // Potential Cause of Failure
            'I' => 8,  // Occur
            'J' => 25, // Current Design Preventive Control
            'K' => 25, // Current Design Detective Control
            'L' => 8,  // Det
            'M' => 8,  // S x O
            'N' => 8,  // RPN
            'O' => 28, // Recommend Action
            'P' => 24, // Responsibility / Target Completion Date
            'Q' => 25, // Action Taken
            'R' => 8,  // Occ
            'S' => 8,  // Det
            'T' => 8,  // S x O
            'U' => 8,  // RPN
        ];

        foreach ($columnWidths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Atur tinggi baris header
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(3)->setRowHeight(20);
        $sheet->getRowDimension(4)->setRowHeight(20);
        $sheet->getRowDimension(6)->setRowHeight(22);
        $sheet->getRowDimension(7)->setRowHeight(22);

        // Sanitize nama file
        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->document_number ?: ('Doc_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'DFMEA') ? '' : 'DFMEA_';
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
    // EXPORT DFMEA DOCUMENT TO PDF (.PDF)
    // =========================================================
    public function exportPdf($id)
    {
        $doc = DfmeaHeader::with(['details', 'approvals.user', 'revisionHistories', 'creator'])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = DfmeaController::canUserExportExcel($authUser, $doc) || $isCreator;
        $isApproverOfDoc = $authUser && $doc->approvals->contains(fn($a) => (int) $a->user_id === (int) $authUser->id);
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
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['part_name'])) $doc->part_name = $snap['part_name'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['model'])) $doc->model = $snap['model'];
                if (isset($snap['responsible_engineer'])) $doc->responsible_engineer = $snap['responsible_engineer'];
                if (isset($snap['publish_date'])) $doc->publish_date = $snap['publish_date'];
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
                $doc->responsible_engineer = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotDetails = collect($targetHistory->details_snapshot)->map(function ($item) {
                    return new \App\Models\DfmeaDetail((array) $item);
                });
                $doc->setRelation('details', $snapshotDetails);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        } else {
            if (($isUnderRevision || !$isFullApproved) && !$canDownloadUnapprovedPdf) {
                abort(403, 'Akses Ditolak: Dokumen / Riwayat PDF tidak dapat diunduh oleh Reviewer karena dokumen sedang dalam masa revisi atau belum full approved.');
            }
        }

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->document_number ?: ('Doc_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'DFMEA') ? '' : 'DFMEA_';
        $revSuffix = '';
        if ($targetHistory) {
            $cleanRev = preg_replace('/[^A-Za-z0-9]/', '_', $targetHistory->revision ?: 'No_Rev');
            $revSuffix = '_' . trim($cleanRev, '_');
        }
        $filename = $prefix . $cleanDocNo . $revSuffix . '.pdf';

        $pdf = Pdf::loadView('dfmea.pdf', compact('doc'))
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false);

        return $pdf->download($filename);
    }
}

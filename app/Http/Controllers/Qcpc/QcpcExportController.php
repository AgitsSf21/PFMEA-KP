<?php

namespace App\Http\Controllers\Qcpc;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcRevisionHistory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Pfmea\PfmeaController;

class QcpcExportController extends Controller
{
    // =========================================================
    // IMPORT EXCEL — Parse file Excel untuk tabel QCPC & Header
    // =========================================================
    public function importExcel(Request $request)
    {
        if (!QcpcController::canUserManageQcpc()) {
            return response()->json(['success' => false, 'message' => 'Akses Ditolak: Anda tidak memiliki izin import data QCPC.'], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:153600',
        ]);

        try {
            $file = $request->file('file');
            $filePath = $file->getRealPath();

            // Ekstrak peta shape/geometri dari file XLSX untuk mendeteksi simbol Process Flow
            $shapesMap = self::extractQcpcShapesFromXlsx($filePath);

            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filePath);
            if ($reader instanceof \PhpOffice\PhpSpreadsheet\Reader\Csv) {
                $sampleContent = file_get_contents($filePath, false, null, 0, 4096) ?: '';
                $commaCount = substr_count($sampleContent, ',');
                $semicolonCount = substr_count($sampleContent, ';');
                $tabCount = substr_count($sampleContent, "\t");
                if ($semicolonCount > $commaCount && $semicolonCount > $tabCount) {
                    $reader->setDelimiter(';');
                } elseif ($tabCount > $commaCount && $tabCount > $semicolonCount) {
                    $reader->setDelimiter("\t");
                } else {
                    $reader->setDelimiter(',');
                }
                $reader->setEnclosure('"');
            }
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($filePath);
            
            $allSheets = $spreadsheet->getAllSheets();
            $parsedData = [];
            $headerInfo = null;
            $currentProcessName = '';
            $currentProcessFlow = '';

            // Deteksi silang apakah file terindikasi sebagai dokumen DFMEA atau PFMEA
            $spreadsheetText = '';
            foreach (array_slice($allSheets, 0, 3) as $sObj) {
                $spreadsheetText .= ' ' . strtolower($sObj->getTitle());
                $sArr = $sObj->toArray();
                $sampleRows = array_slice($sArr, 0, min(15, count($sArr)));
                $spreadsheetText .= ' ' . strtolower(implode(' ', array_map(fn($r) => implode(' ', array_filter($r)), $sampleRows)));
            }

            $isDfmea = str_contains($spreadsheetText, 'd-fmea') 
                || str_contains($spreadsheetText, 'dfmea') 
                || str_contains($spreadsheetText, 'design failure') 
                || str_contains($spreadsheetText, 'item/function');

            $isPfmea = str_contains($spreadsheetText, 'p-fmea') 
                || str_contains($spreadsheetText, 'pfmea') 
                || str_contains($spreadsheetText, 'process failure') 
                || str_contains($spreadsheetText, 'process item')
                || str_contains($spreadsheetText, 'process step')
                || str_contains($spreadsheetText, 'failure cause');

            $isQcpc = str_contains($spreadsheetText, 'qcpc') 
                || str_contains($spreadsheetText, 'control plan') 
                || str_contains($spreadsheetText, 'urutan proses')
                || str_contains($spreadsheetText, 'parameter check');

            if ($isDfmea && !$isQcpc) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'QCPC',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi QCPC.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen DFMEA (Design FMEA), bukan QCPC. Silakan gunakan template resmi QCPC.',
                    'template_url'  => route('qcpc.template_excel')
                ], 422);
            }

            if ($isPfmea && !$isQcpc) {
                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'QCPC',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi QCPC.',
                    'hint'          => 'File yang Anda unggah terdeteksi sebagai dokumen PFMEA (Process FMEA), bukan QCPC. Silakan gunakan template resmi QCPC.',
                    'template_url'  => route('qcpc.template_excel')
                ], 422);
            }

            foreach ($allSheets as $sheetIndex => $sheetObj) {
                $sheet = $sheetObj->toArray();
                if (empty($sheet) || count($sheet) < 2) {
                    continue;
                }

                $sheetShapes = $shapesMap[$sheetIndex] ?? [];

                // 1. Cari baris header kolom tabel pada sheet ini
                $headerRowIndex = -1;
                $maxHeaderScan = min(count($sheet), 30);
                for ($r = 0; $r < $maxHeaderScan; $r++) {
                    $rowStr = strtolower(implode(' ', array_filter($sheet[$r] ?? [])));
                    if (
                        str_contains($rowStr, 'urutan proses') ||
                        str_contains($rowStr, 'process name') ||
                        str_contains($rowStr, 'point check') ||
                        str_contains($rowStr, 'parameter check') ||
                        str_contains($rowStr, 'process flow') ||
                        str_contains($rowStr, 'identifikasi alat') ||
                        str_contains($rowStr, 'failure mode')
                    ) {
                        $headerRowIndex = $r;
                        break;
                    }
                }

                // 2. Ekstrak Metadata KOP Header (jika belum didapat dari sheet sebelumnya)
                if ($headerInfo === null || empty($headerInfo['document_number'])) {
                    $extractedMeta = self::extractQcpcHeaderMetadata($sheet, $headerRowIndex);
                    if ($headerInfo === null) {
                        $headerInfo = $extractedMeta;
                    } else {
                        foreach ($extractedMeta as $mk => $mv) {
                            if (!empty($mv) && empty($headerInfo[$mk])) {
                                $headerInfo[$mk] = $mv;
                            }
                        }
                    }
                }

                // Jika sheet tidak memiliki tabel QCPC (misal cover atau referensi kosong)
                if ($headerRowIndex === -1) {
                    continue;
                }

                $colMap = [];
                // Header scanning: prioritaskan baris header utama (headerRowIndex)
                $headerRowsToScan = [$sheet[$headerRowIndex]];
                if ($headerRowIndex > 0) {
                    $headerRowsToScan[] = $sheet[$headerRowIndex - 1];
                }
                if (isset($sheet[$headerRowIndex + 1])) {
                    $nextRow = $sheet[$headerRowIndex + 1];
                    $matchesNext = 0;
                    foreach ($nextRow as $cellV) {
                        $c = strtolower(trim((string)$cellV));
                        if (str_contains($c, 'rank') || str_contains($c, 'parameter') || str_contains($c, 'standard') || str_contains($c, 'tools') || str_contains($c, 'method') || str_contains($c, 'pic')) {
                            $matchesNext++;
                        }
                    }
                    if ($matchesNext >= 3) {
                        array_unshift($headerRowsToScan, $nextRow);
                    }
                }

                foreach ($headerRowsToScan as $hRow) {
                    foreach ($hRow as $colIdx => $colVal) {
                        $cVal = strtolower(trim((string)$colVal));
                        if (empty($cVal)) continue;

                        if ((str_contains($cVal, 'process flow') || (str_contains($cVal, 'flow') && !str_contains($cVal, 'diagram')) || str_contains($cVal, 'alur proses') || str_contains($cVal, 'simbol')) && !isset($colMap['process_flow'])) {
                            $colMap['process_flow'] = $colIdx;
                        } elseif ((str_contains($cVal, 'urutan proses') || str_contains($cVal, 'process name') || str_contains($cVal, 'nama proses') || (str_contains($cVal, 'proses') && !str_contains($cVal, 'input') && !str_contains($cVal, 'recording') && !str_contains($cVal, 'improvement'))) && !isset($colMap['process_name'])) {
                            $colMap['process_name'] = $colIdx;
                        } elseif ((str_contains($cVal, 'rank') || str_contains($cVal, 'peringkat') || str_contains($cVal, 'grade')) && !isset($colMap['rank'])) {
                            $colMap['rank'] = $colIdx;
                        } elseif ((str_contains($cVal, 'best condition') || str_contains($cVal, 'kondisi terbaik') || str_contains($cVal, 'kondisi standar') || str_contains($cVal, 'condition')) && !isset($colMap['best_condition'])) {
                            $colMap['best_condition'] = $colIdx;
                        } elseif ((str_contains($cVal, 'source') || str_contains($cVal, 'sumber') || str_contains($cVal, 'asal')) && !isset($colMap['source'])) {
                            $colMap['source'] = $colIdx;
                        } elseif ((str_contains($cVal, 'failure mode') || $cVal === 'f' || $cVal === 'f / f' || str_contains($cVal, 'kegagalan') || str_contains($cVal, 'failure') || str_contains($cVal, 'potensi')) && !isset($colMap['failure_mode'])) {
                            $colMap['failure_mode'] = $colIdx;
                        } elseif ((str_contains($cVal, 'facility') || str_contains($cVal, 'fasilitas') || str_contains($cVal, 'lokasi') || str_contains($cVal, 'area')) && !isset($colMap['facility'])) {
                            $colMap['facility'] = $colIdx;
                        } elseif ((str_contains($cVal, 'identifikasi alat') || str_contains($cVal, 'parameter mesin') || str_contains($cVal, 'equipment') || str_contains($cVal, 'peralatan') || str_contains($cVal, 'alat/mesin') || str_contains($cVal, 'mesin')) && !isset($colMap['equipment'])) {
                            $colMap['equipment'] = $colIdx;
                        } elseif ((str_contains($cVal, 'point check') || str_contains($cVal, 'parameter check') || str_contains($cVal, 'parameter') || str_contains($cVal, 'titik kontrol') || (str_contains($cVal, 'control point') && !str_contains($cVal, 'instrument')) || str_contains($cVal, 'item check') || str_contains($cVal, 'item periksa')) && !isset($colMap['parameter_check'])) {
                            // Jangan tetapkan jika kolom ini sama persis dengan equipment
                            if (!isset($colMap['equipment']) || $colMap['equipment'] !== $colIdx) {
                                $colMap['parameter_check'] = $colIdx;
                            }
                        } elseif ((str_contains($cVal, 'standard') || str_contains($cVal, 'standar') || str_contains($cVal, 'spesifikasi') || str_contains($cVal, 'spec') || str_contains($cVal, 'kriteria')) && !isset($colMap['standard'])) {
                            $colMap['standard'] = $colIdx;
                        } elseif ((str_contains($cVal, 'tools') || str_contains($cVal, 'tool') || str_contains($cVal, 'alat ukur') || str_contains($cVal, 'alat periksa') || str_contains($cVal, 'alat') || str_contains($cVal, 'instrumen')) && !isset($colMap['tools'])) {
                            $colMap['tools'] = $colIdx;
                        } elseif ((str_contains($cVal, 'methode') || str_contains($cVal, 'metode') || str_contains($cVal, 'method') || str_contains($cVal, 'cara periksa') || str_contains($cVal, 'cara cek')) && !isset($colMap['method'])) {
                            $colMap['method'] = $colIdx;
                        } elseif ((str_contains($cVal, 'penanggung jawab') || str_contains($cVal, 'pic') || str_contains($cVal, 'operator') || str_contains($cVal, 'pelaksana') || str_contains($cVal, 'petugas')) && !isset($colMap['pic'])) {
                            $colMap['pic'] = $colIdx;
                        } elseif ((str_contains($cVal, 'frekuensi') || str_contains($cVal, 'frequency') || str_contains($cVal, 'periode') || str_contains($cVal, 'waktu periksa') || str_contains($cVal, 'interval')) && !isset($colMap['frequency'])) {
                            $colMap['frequency'] = $colIdx;
                        } elseif ((str_contains($cVal, 'check sheet') || str_contains($cVal, 'checksheet') || str_contains($cVal, 'document') || str_contains($cVal, 'dokumen') || str_contains($cVal, 'wi') || str_contains($cVal, 'sop') || str_contains($cVal, 'standar kerja') || str_contains($cVal, 'lembar periksa')) && !isset($colMap['document'])) {
                            $colMap['document'] = $colIdx;
                        } elseif ((str_contains($cVal, 'evaluation data') || str_contains($cVal, 'recording process') || str_contains($cVal, 'recording') || str_contains($cVal, 'rekaman') || str_contains($cVal, 'pencatatan')) && !isset($colMap['recording_process'])) {
                            $colMap['recording_process'] = $colIdx;
                        } elseif ((str_contains($cVal, 'improvement process') || str_contains($cVal, 'improvement') || str_contains($cVal, 'perbaikan') || str_contains($cVal, 'tindakan perbaikan')) && !isset($colMap['improvement_process'])) {
                            $colMap['improvement_process'] = $colIdx;
                        }
                    }
                }

                // Jika parameter_check masih sama dengan equipment, cari kolom parameter check eksplisit
                if (isset($colMap['parameter_check']) && isset($colMap['equipment']) && $colMap['parameter_check'] === $colMap['equipment']) {
                    for ($hr = $scanStart; $hr <= $scanEnd; $hr++) {
                        $hRow = $sheet[$hr] ?? [];
                        foreach ($hRow as $colIdx => $colVal) {
                            $cVal = strtolower(trim((string)$colVal));
                            if (str_contains($cVal, 'parameter check') || str_contains($cVal, 'point check') || ($cVal === 'parameter')) {
                                $colMap['parameter_check'] = $colIdx;
                                break 2;
                            }
                        }
                    }
                }

                // Validasi kecocokan kolom tabel QCPC pada sheet ini
                $requiredKeyCount = 0;
                $coreQcpcKeys = ['process_name', 'parameter_check', 'standard', 'tools', 'method', 'pic', 'equipment', 'facility', 'rank', 'best_condition'];
                foreach ($coreQcpcKeys as $ck) {
                    if (isset($colMap[$ck])) {
                        $requiredKeyCount++;
                    }
                }

                // Jika header tidak ketemu atau kolom kunci kurang dari 2, lewati sheet ini
                if ($headerRowIndex === -1 || $requiredKeyCount < 2) {
                    continue;
                }

                // 3. Ekstraksi Data Baris
                $dataStartRow = $headerRowIndex + 1;
                while ($dataStartRow < count($sheet)) {
                    $checkRowStr = strtolower(implode(' ', array_filter($sheet[$dataStartRow] ?? [])));
                    if (
                        str_contains($checkRowStr, 'product') && str_contains($checkRowStr, 'machine') ||
                        str_contains($checkRowStr, 'item') && str_contains($checkRowStr, 'point') ||
                        str_contains($checkRowStr, 'standar') && str_contains($checkRowStr, 'mesin') ||
                        str_contains($checkRowStr, 'parameter check') ||
                        str_contains($checkRowStr, 'control instrument') ||
                        str_contains($checkRowStr, 'equipment') && str_contains($checkRowStr, 'standard')
                    ) {
                        $dataStartRow++;
                    } else {
                        break;
                    }
                }

                $currentProcessName = '';
                $currentProcessFlow = '';
                $currentProcessRank = '';
                $currentFacility = '';
                $currentEquip = '';
                $currentBestCondition = '';
                $currentSource = '';
                $currentFailureMode = '';
                $currentParamCheck = '';
                $currentStandard = '';
                $currentTools = '';
                $currentMethod = '';
                $currentPic = '';
                $currentFreq = '';
                $currentDoc = '';
                $currentRecording = '';
                $currentImprovement = '';

                // Pre-scan blok proses pada sheet ini untuk penentuan shape alur proses
                $procBlocks = [];
                $scanProcName = '';
                $scanProcStart = -1;
                $pNameCol = $colMap['process_name'] ?? 1;
                for ($rIdx = $dataStartRow; $rIdx < count($sheet); $rIdx++) {
                    $rCheck = $sheet[$rIdx] ?? [];
                    $checkStr = strtolower(implode(' ', array_filter($rCheck)));
                    if (str_contains($checkStr, 'riwayat revisi') || str_contains($checkStr, 'revision history')) {
                        break;
                    }
                    $pn = trim((string)($rCheck[$pNameCol] ?? ''));
                    if (!empty($pn) && $pn !== $scanProcName) {
                        if ($scanProcStart !== -1 && !empty($scanProcName)) {
                            $procBlocks[] = ['name' => $scanProcName, 'start' => $scanProcStart, 'end' => $rIdx - 1];
                        }
                        $scanProcName = $pn;
                        $scanProcStart = $rIdx;
                    }
                }
                if ($scanProcStart !== -1 && !empty($scanProcName)) {
                    $procBlocks[] = ['name' => $scanProcName, 'start' => $scanProcStart, 'end' => count($sheet) - 1];
                }

                for ($i = $dataStartRow; $i < count($sheet); $i++) {
                    $excelRow = $i + 1;
                    try {
                        if ($sheetObj->getRowDimension($excelRow)->getVisible() === false) {
                            continue;
                        }
                    } catch (\Throwable $e) {}

                    $r = $sheet[$i];
                    if (!is_array($r)) continue;

                    $hasVal = false;
                    foreach ($r as $v) {
                        if (!empty(trim((string)$v))) {
                            $hasVal = true;
                            break;
                        }
                    }
                    if (!$hasVal) continue;

                    $rowStr = strtolower(implode(' ', array_filter($r)));
                    if (
                        str_contains($rowStr, 'riwayat revisi') ||
                        str_contains($rowStr, 'revision history')
                    ) {
                        break; // Abaikan tabel riwayat revisi di footer
                    }

                    // Lewati baris penanda halaman ("Page 2 of 2") atau pengulangan header tabel di halaman berikutnya
                    if (
                        preg_match('/^page\s+\d+\s+of\s+\d+$/i', trim($rowStr)) ||
                        (str_contains($rowStr, 'process flow') && str_contains($rowStr, 'process name')) ||
                        (str_contains($rowStr, 'urutan proses') && (str_contains($rowStr, 'parameter') || str_contains($rowStr, 'point check'))) ||
                        (str_contains($rowStr, 'equipment') && str_contains($rowStr, 'parameter check') && str_contains($rowStr, 'standard'))
                    ) {
                        continue;
                    }

                    $getVal = function ($key) use ($colMap, $r) {
                        if (isset($colMap[$key]) && isset($r[$colMap[$key]])) {
                            return trim((string)$r[$colMap[$key]]);
                        }
                        return '';
                    };

                    $rawPFlow = $getVal('process_flow');
                    if (empty($rawPFlow) && isset($r[0]) && is_numeric(trim((string)$r[0]))) {
                        $rawPFlow = trim((string)$r[0]);
                    }

                    $rawPName = $getVal('process_name');
                    $isNewProcess = !empty($rawPName) && ($rawPName !== $currentProcessName);

                    if (!empty($rawPName)) {
                        $currentProcessName = $rawPName;
                    }
                    $pName = $currentProcessName;

                    if ($isNewProcess && !empty($pName)) {
                        // Cari shape yang berlokasi pada blok proses baris ini
                        $foundBlock = null;
                        foreach ($procBlocks as $b) {
                            if ($i >= $b['start'] && $i <= $b['end']) {
                                $foundBlock = $b;
                                break;
                            }
                        }
                        $foundShape = '';
                        if ($foundBlock) {
                            foreach ($sheetShapes as $shp) {
                                if ($shp['centerRow'] >= $foundBlock['start'] - 0.5 && $shp['centerRow'] <= $foundBlock['end'] + 0.5) {
                                    $foundShape = $shp['type'];
                                    break;
                                }
                            }
                        }
                        $currentProcessFlow = self::resolveFlowSymbol($foundShape, $pName, $rawPFlow);
                    } elseif (!empty($rawPFlow)) {
                        $currentProcessFlow = self::resolveFlowSymbol('', $pName, $rawPFlow);
                    } elseif (empty($currentProcessFlow) && !empty($pName)) {
                        $currentProcessFlow = self::resolveFlowSymbol('', $pName, '');
                    }
                    $pFlow = $currentProcessFlow ?: '○ Operasi';

                    // Helper to validate & clean Rank (QCPC Rank is strictly A, B, or C)
                    $cleanRankVal = function ($val) {
                        $v = strtoupper(trim((string)$val));
                        if (in_array($v, ['A', 'B', 'C'])) return $v;
                        if (preg_match('/^[A-C]$/i', $v)) return strtoupper($v);
                        if (strlen($v) <= 2 && !empty($v)) return $v;
                        return '';
                    };

                    // When a new process block begins, reset process-level fields; preserve vertically merged Control Instrument block if all empty
                    if ($isNewProcess) {
                        $rawRank = $getVal('rank');
                        $currentProcessRank = $cleanRankVal($rawRank) ?: 'A';
                        $currentFacility = $getVal('facility');
                        $currentEquip = $getVal('equipment');
                        $currentBestCondition = $getVal('best_condition');
                        $currentSource = $getVal('source');
                        $currentFailureMode = $getVal('failure_mode');
                        $currentParamCheck = $getVal('parameter_check');
                        $currentStandard = $getVal('standard');

                        $newTools = $getVal('tools');
                        $newMethod = $getVal('method');
                        $newPic = $getVal('pic');
                        $newFreq = $getVal('frequency');
                        $newDoc = $getVal('document');
                        $newRec = $getVal('recording_process');
                        $newImp = $getVal('improvement_process');

                        $hasAnyInstrument = ($newTools !== '' || $newMethod !== '' || $newPic !== '' || $newFreq !== '' || $newDoc !== '');
                        if ($hasAnyInstrument) {
                            $currentTools = $newTools;
                            $currentMethod = $newMethod;
                            $currentPic = $newPic;
                            $currentFreq = $newFreq;
                            $currentDoc = $newDoc;
                            $currentRecording = $newRec;
                            $currentImprovement = $newImp;
                        } else {
                            if ($newRec !== '') $currentRecording = $newRec;
                            if ($newImp !== '') $currentImprovement = $newImp;
                        }
                    } else {
                        // Forward-fill or update if new value exists
                        $rawRank = $getVal('rank');
                        $cleanedRank = $cleanRankVal($rawRank);
                        if (!empty($cleanedRank)) $currentProcessRank = $cleanedRank;

                        $rawFac = $getVal('facility');
                        if (!empty($rawFac)) $currentFacility = $rawFac;

                        $rawEq = $getVal('equipment');
                        if (!empty($rawEq)) $currentEquip = $rawEq;

                        $rawBc = $getVal('best_condition');
                        if (!empty($rawBc)) $currentBestCondition = $rawBc;

                        $rawSrc = $getVal('source');
                        if (!empty($rawSrc)) $currentSource = $rawSrc;

                        $rawFm = $getVal('failure_mode');
                        if (!empty($rawFm)) $currentFailureMode = $rawFm;

                        $rawParam = $getVal('parameter_check');
                        if (!empty($rawParam)) $currentParamCheck = $rawParam;

                        $rawStd = $getVal('standard');
                        if (!empty($rawStd)) $currentStandard = $rawStd;

                        $rawTl = $getVal('tools');
                        if (!empty($rawTl)) $currentTools = $rawTl;

                        $rawMet = $getVal('method');
                        if (!empty($rawMet)) $currentMethod = $rawMet;

                        $rawPic = $getVal('pic');
                        if (!empty($rawPic)) $currentPic = $rawPic;

                        $rawFrq = $getVal('frequency');
                        if (!empty($rawFrq)) $currentFreq = $rawFrq;

                        $rawDoc = $getVal('document');
                        if (!empty($rawDoc)) $currentDoc = $rawDoc;

                        $rawRec = $getVal('recording_process');
                        if (!empty($rawRec)) $currentRecording = $rawRec;

                        $rawImp = $getVal('improvement_process');
                        if (!empty($rawImp)) $currentImprovement = $rawImp;
                    }

                    $paramCheck = $currentParamCheck;
                    $standard = $currentStandard;
                    $rawBc = $getVal('best_condition');
                    $rawFm = $getVal('failure_mode');
                    $rawParamCell = $getVal('parameter_check');
                    $rawStdCell = $getVal('standard');

                    // Lewati jika baris data sebenarnya kosong (tidak ada item check/failure/kondisi baru)
                    if (
                        (empty($pName) && empty($rawParamCell) && empty($rawStdCell) && empty($rawFm) && empty($rawBc)) ||
                        (!$isNewProcess && empty($rawParamCell) && empty($rawStdCell) && empty($rawBc) && empty($rawFm)) ||
                        (str_contains(strtolower($pName), 'urutan proses') || str_contains(strtolower($paramCheck), 'point check') || str_contains(strtolower($paramCheck), 'parameter check')) ||
                        (empty($paramCheck) && empty($standard) && (str_contains(strtolower($currentMethod), 'kontrol operasional') || str_contains(strtolower($currentFailureMode), 'kontrol operasional') || str_contains(strtolower($pName), 'pengendalian')))
                    ) {
                        continue;
                    }

                    $parsedData[] = [
                        'process_flow'        => $pFlow,
                        'process_name'        => $pName,
                        'rank'                => $currentProcessRank,
                        'best_condition'      => $currentBestCondition,
                        'source'              => $currentSource,
                        'failure_mode'        => $currentFailureMode,
                        'facility'            => $currentFacility,
                        'equipment'           => $currentEquip,
                        'parameter_check'     => $paramCheck,
                        'standard'            => $standard,
                        'tools'               => $currentTools,
                        'method'              => $currentMethod,
                        'pic'                 => $currentPic,
                        'frequency'           => $currentFreq,
                        'document'            => $currentDoc,
                        'recording_process'   => $currentRecording,
                        'improvement_process' => $currentImprovement,
                    ];
                }
            }

            if (empty($parsedData)) {
                // Deteksi silang apakah file terindikasi sebagai dokumen lain
                $sampleText = '';
                foreach (array_slice($allSheets, 0, 3) as $sObj) {
                    $sArr = $sObj->toArray();
                    $sampleRows = array_slice($sArr, 0, min(15, count($sArr)));
                    $sampleText .= ' ' . strtolower(implode(' ', array_map(fn($r) => implode(' ', array_filter($r)), $sampleRows)));
                }

                $isProbablyDfmea = (str_contains($sampleText, 'd-fmea') || str_contains($sampleText, 'dfmea') || str_contains($sampleText, 'item/function') || str_contains($sampleText, 'potential effect'));
                $isProbablyPfmea = (str_contains($sampleText, 'p-fmea') || str_contains($sampleText, 'pfmea') || str_contains($sampleText, 'process step') || str_contains($sampleText, 'failure cause'));

                $hint = 'File yang diunggah tidak memiliki struktur kolom tabel QCPC (seperti Process Name/Urutan Proses, Parameter Check, Standard, Tools/Method, dan PIC).';
                if ($isProbablyDfmea) {
                    $hint = 'File yang Anda unggah terdeteksi sebagai dokumen DFMEA (Design FMEA), bukan QCPC. Silakan gunakan template resmi QCPC.';
                } elseif ($isProbablyPfmea) {
                    $hint = 'File yang Anda unggah terdeteksi sebagai dokumen PFMEA (Process FMEA), bukan QCPC. Silakan gunakan template resmi QCPC.';
                }

                return response()->json([
                    'success'       => false,
                    'error_type'    => 'INVALID_TEMPLATE',
                    'document_type' => 'QCPC',
                    'message'       => 'Format file Excel tidak sesuai dengan template resmi QCPC.',
                    'hint'          => $hint,
                    'template_url'  => route('qcpc.template_excel')
                ], 422);
            }

            $finalHeaderInfo = $headerInfo ?: self::extractQcpcHeaderMetadata([]);
            // Dokumen baru hasil impor Excel selalu berstatus New Release murni (No Rev)
            $finalHeaderInfo['revision'] = 'No Rev';
            $finalHeaderInfo['revision_category'] = 'new';
            $finalHeaderInfo['revision_description'] = 'Dokumen rilis awal (Original Release)';

            return response()->json([
                'success'     => true,
                'message'     => 'Berhasil membaca ' . count($parsedData) . ' baris data dari file Excel.',
                'data'        => $parsedData,
                'header_info' => $finalHeaderInfo
            ]);
        } catch (\Exception $e) {
            Log::error('QCPC Excel Import Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses file Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download Template Excel / CSV untuk import data QCPC
     */
    public function downloadTemplate()
    {
        $xlsxPath = public_path('samples/Template_QCPC_PQCS_Standard.xlsx');
        if (!file_exists($xlsxPath)) {
            $xlsxPath = public_path('samples/contoh_qcpc_import_full.xlsx');
        }
        if (file_exists($xlsxPath)) {
            return response()->download($xlsxPath, 'Template_QCPC_PQCS_Standard.xlsx', [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0',
                'Pragma'        => 'no-cache',
                'Expires'       => 'Thu, 01 Jan 1970 00:00:00 GMT',
            ]);
        }

        $csvPath = public_path('samples/contoh_qcpc_import_full.csv');
        if (file_exists($csvPath)) {
            return response()->download($csvPath, 'Template_QCPC_PQCS_Standard.csv');
        }

        abort(404, 'Template file not found.');
    }

    /**
     * Ekstrak peta shape/geometri dari file XLSX untuk mendeteksi simbol Process Flow
     */
    public static function extractQcpcShapesFromXlsx(string $filePath): array
    {
        $shapesMap = [];
        if (!class_exists(\ZipArchive::class) || !file_exists($filePath)) {
            return $shapesMap;
        }

        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return $shapesMap;
        }

        // Baca pemetaan urutan worksheet dari xl/workbook.xml dan xl/_rels/workbook.xml.rels
        $sheetFiles = [];
        $wbXml = $zip->getFromName('xl/workbook.xml');
        $wbRelsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        $relMap = [];
        if ($wbRelsXml) {
            preg_match_all('/<Relationship[^>]+Id="([^"]+)"[^>]+Target="([^"]+)"/i', $wbRelsXml, $relMatches, PREG_SET_ORDER);
            foreach ($relMatches as $rm) {
                $relMap[$rm[1]] = $rm[2];
            }
        }

        if ($wbXml && !empty($relMap)) {
            preg_match_all('/<sheet[^>]+r:id="([^"]+)"/i', $wbXml, $sheetMatches);
            if (!empty($sheetMatches[1])) {
                foreach ($sheetMatches[1] as $rId) {
                    if (isset($relMap[$rId])) {
                        $target = ltrim($relMap[$rId], '/');
                        if (!str_starts_with($target, 'xl/')) {
                            $target = 'xl/' . $target;
                        }
                        $sheetFiles[] = $target;
                    }
                }
            }
        }

        if (empty($sheetFiles)) {
            for ($i = 1; $i <= 30; $i++) {
                if ($zip->locateName("xl/worksheets/sheet{$i}.xml") !== false) {
                    $sheetFiles[] = "xl/worksheets/sheet{$i}.xml";
                }
            }
        }

        foreach ($sheetFiles as $sheetIdx => $sheetXmlPath) {
            $dir = dirname($sheetXmlPath);
            $base = basename($sheetXmlPath);
            $sheetRelsPath = "{$dir}/_rels/{$base}.rels";
            $sheetRels = $zip->getFromName($sheetRelsPath);
            if (!$sheetRels) continue;

            if (preg_match('/Target="\.\.\/drawings\/(drawing\d+\.xml)"/i', $sheetRels, $dm)) {
                $drawingFile = "xl/drawings/" . $dm[1];
                $xmlContent = $zip->getFromName($drawingFile);
                if (!$xmlContent) continue;

                preg_match_all('/<xdr:(?:twoCellAnchor|oneCellAnchor)>.*?<\/xdr:(?:twoCellAnchor|oneCellAnchor)>/s', $xmlContent, $anchors);
                foreach ($anchors[0] as $anchor) {
                    preg_match('/<xdr:from>.*?<xdr:col>(\d+)<\/xdr:col>.*?<xdr:row>(\d+)<\/xdr:row>.*?<\/xdr:from>/s', $anchor, $from);
                    preg_match('/<xdr:to>.*?<xdr:col>(\d+)<\/xdr:col>.*?<xdr:row>(\d+)<\/xdr:row>.*?<\/xdr:to>/s', $anchor, $to);
                    preg_match('/<a:prstGeom prst="([^"]+)"/', $anchor, $geom);
                    preg_match('/<a:t>([^<]+)<\/a:t>/', $anchor, $txt);
                    if (isset($from[1], $from[2])) {
                        $fc = (int)$from[1];
                        $fr = (int)$from[2];
                        $tc = isset($to[1]) ? (int)$to[1] : $fc;
                        $tr = isset($to[2]) ? (int)$to[2] : $fr;
                        $type = $geom[1] ?? '';
                        $shapeText = trim($txt[1] ?? '');
                        // Hanya deteksi shape alur proses di Kolom A (fromCol=0, toCol<=2), bukan garis konektor, dan tanpa teks angka rank/revisi
                        if ($fc === 0 && $tc <= 2 && $type !== '' && $type !== 'straightConnector1' && empty($shapeText)) {
                            $shapesMap[$sheetIdx][] = [
                                'centerRow' => ($fr + $tr) / 2,
                                'type'      => $type,
                            ];
                        }
                    }
                }
            }
        }
        $zip->close();
        return $shapesMap;
    }

    /**
     * Tentukan simbol standar alur proses (Operasi ○, Inspeksi ◇, Penyimpanan ▽, Transportasi ⇨)
     */
    public static function resolveFlowSymbol(string $shapeType = '', string $processName = '', string $rawText = ''): string
    {
        if (!empty($rawText)) {
            $t = strtolower(trim($rawText));
            if (str_contains($t, 'garis') || str_contains($t, '│') || str_contains($t, 'lanjutan') || str_contains($t, 'putus') || str_contains($t, 'dash') || str_contains($t, 'dotted') || str_contains($t, '┆') || str_contains($t, '╎')) {
                return '│ Garis Alur (Lanjutan)';
            }
            if (str_contains($t, 'inspeksi') || str_contains($t, 'inspection') || str_contains($t, '◇') || str_contains($t, 'diamond')) {
                return '◇ Inspeksi';
            }
            if (str_contains($t, 'operasi') || str_contains($t, 'operation') || str_contains($t, 'proses') || str_contains($t, '○') || str_contains($t, 'circle')) {
                return '○ Operasi';
            }
            if (str_contains($t, 'penyimpanan') || str_contains($t, 'storage') || str_contains($t, 'gudang') || str_contains($t, '▽') || str_contains($t, 'triangle')) {
                return '▽ Penyimpanan';
            }
            if (str_contains($t, 'transport') || str_contains($t, 'transfer') || str_contains($t, '⇨') || str_contains($t, 'arrow')) {
                return '⇨ Transportasi';
            }
            // Jika ada nilai teks eksplisit selain strip, pertahankan nilai tersebut
            if (trim($rawText) !== '-' && trim($rawText) !== '') {
                return trim($rawText);
            }
        }

        if (!empty($shapeType)) {
            $s = strtolower($shapeType);
            if (str_contains($s, 'line') || str_contains($s, 'connector') || str_contains($s, 'dash') || str_contains($s, 'dotted')) {
                return '│ Garis Alur (Lanjutan)';
            }
            if (str_contains($s, 'decision') || str_contains($s, 'diamond')) {
                return '◇ Inspeksi';
            }
            if (str_contains($s, 'merge') || str_contains($s, 'triangle')) {
                return '▽ Penyimpanan';
            }
            if (str_contains($s, 'ellipse') || str_contains($s, 'circle') || str_contains($s, 'process') || str_contains($s, 'roundrect')) {
                return '○ Operasi';
            }
            if (str_contains($s, 'arrow') || str_contains($s, 'manualoperation') || str_contains($s, 'extract')) {
                return '⇨ Transportasi';
            }
        }

        $p = strtolower($processName);
        if (
            str_contains($p, 'inspection') ||
            str_contains($p, 'check') ||
            str_contains($p, 'test') ||
            str_contains($p, 'uji') ||
            str_contains($p, 'gate') ||
            str_contains($p, 'visual') ||
            str_contains($p, 'inspeksi') ||
            str_contains($p, 'periksa') ||
            str_contains($p, 'cek') ||
            str_contains($p, 'qc') ||
            str_contains($p, 'qa') ||
            str_contains($p, 'audit') ||
            str_contains($p, 'ukur') ||
            str_contains($p, 'gauge') ||
            str_contains($p, 'gage') ||
            str_contains($p, 'verifikasi') ||
            str_contains($p, 'sortir')
        ) {
            return '◇ Inspeksi';
        }
        if (
            str_contains($p, 'oven') ||
            str_contains($p, 'weld') ||
            str_contains($p, 'molding') ||
            str_contains($p, 'coating') ||
            str_contains($p, 'curing') ||
            str_contains($p, 'assembling') ||
            str_contains($p, 'assembly')
        ) {
            return '○ Operasi';
        }
        if (
            str_contains($p, 'transfer') ||
            str_contains($p, 'transport') ||
            str_contains($p, 'moving') ||
            str_contains($p, 'angkut') ||
            str_contains($p, 'pindah') ||
            str_contains($p, 'delivery') ||
            str_contains($p, 'kirim') ||
            str_contains($p, 'antar') ||
            str_contains($p, 'conveyor') ||
            str_contains($p, 'troli') ||
            str_contains($p, 'trolley') ||
            str_contains($p, 'distribusi')
        ) {
            return '⇨ Transportasi';
        }
        if (
            str_contains($p, 'storage') ||
            str_contains($p, 'store') ||
            str_contains($p, 'whrm') ||
            str_contains($p, 'whfg') ||
            str_contains($p, 'warehouse') ||
            str_contains($p, 'gudang') ||
            str_contains($p, 'simpan') ||
            str_contains($p, 'inventory') ||
            str_contains($p, 'stock') ||
            str_contains($p, 'tampung') ||
            str_contains($p, 'rak')
        ) {
            return '▽ Penyimpanan';
        }

        return '○ Operasi';
    }

    /**
     * Render Flowchart Node dan Garis Penghubung Alur untuk PDF
     */
    public static function renderPdfFlowSvg(string $flowText, bool $isFirstInProc = true, bool $isFirstOverall = false, bool $isLastOverall = false, int $estHeight = 35): string
    {
        $t = strtolower(trim($flowText));
        $isLine = str_contains($t, 'garis') || str_contains($t, '│') || str_contains($t, 'lanjutan') || str_contains($t, 'putus') || str_contains($t, 'dash');
        $isInspeksi = str_contains($t, 'inspeksi') || str_contains($t, '◇');
        $isPenyimpanan = str_contains($t, 'penyimpanan') || str_contains($t, '▽') || str_contains($t, 'storage');
        $isTransportasi = str_contains($t, 'transport') || str_contains($t, '⇨');

        $lineColor = '#64748b'; // slate-500 standard connector

        if (!$isFirstInProc) {
            // Garis penghubung vertikal lurus yang menyambung antar sub-baris proses (garis biasa solid)
            // Menggunakan negative margin vertikal agar garis menyambung 100% tanpa celah antar baris di DomPDF
            $divH = max(60, $estHeight + 45);
            return '<div style="margin: 0 auto; text-align: center; line-height: 0; padding: 0;">
                <div style="width: 2px; height: ' . $divH . 'px; margin: -20px auto -25px auto; background-color: ' . $lineColor . ';"></div>
            </div>';
        }

        $topLineH = max(42, (int)($estHeight / 2) + 25);
        $botLineH = max(48, (int)($estHeight / 2) + 30);

        $topLine = $isFirstOverall 
            ? '<div style="width: 2px; height: 2px; background-color: transparent; margin: 0 auto;"></div>' 
            : '<div style="width: 2px; height: ' . $topLineH . 'px; margin: -25px auto 0 auto; background-color: ' . $lineColor . ';"></div>';

        $botLine = $isLastOverall 
            ? '<div style="width: 2px; height: 2px; background-color: transparent; margin: 0 auto;"></div>' 
            : '<div style="width: 2px; height: ' . $botLineH . 'px; margin: 0 auto -25px auto; background-color: ' . $lineColor . ';"></div>';

        if ($isInspeksi) {
            $nodeContent = '<div style="font-family: \'DejaVu Sans\', sans-serif !important; font-size: 11pt; line-height: 1; color: #1d4ed8; text-align: center; margin: 0 auto;">&#9671;</div>
                            <div style="font-size: 4.8pt; font-weight: bold; color: #1e40af; line-height: 1; margin-top: 1px; text-transform: uppercase;">INSPEKSI</div>';
        } elseif ($isPenyimpanan) {
            $nodeContent = '<div style="font-family: \'DejaVu Sans\', sans-serif !important; font-size: 10pt; line-height: 1; color: #b45309; text-align: center; margin: 0 auto;">&#9661;</div>
                            <div style="font-size: 4.8pt; font-weight: bold; color: #92400e; line-height: 1; margin-top: 1px; text-transform: uppercase;">STORAGE</div>';
        } elseif ($isTransportasi) {
            $nodeContent = '<div style="font-family: \'DejaVu Sans\', sans-serif !important; font-size: 10pt; line-height: 1; color: #0e7490; text-align: center; margin: 0 auto;">&#10132;</div>
                            <div style="font-size: 4.8pt; font-weight: bold; color: #155e75; line-height: 1; margin-top: 1px; text-transform: uppercase;">TRANSPORT</div>';
        } elseif ($isLine) {
            $nodeContent = '<div style="font-family: \'DejaVu Sans\', sans-serif !important; font-size: 11pt; line-height: 1; color: #475569; text-align: center; margin: 0 auto;">&#9474;</div>
                            <div style="font-size: 4.8pt; font-weight: bold; color: #475569; line-height: 1; margin-top: 1px; text-transform: uppercase;">GARIS ALUR</div>';
        } else {
            // Default: Operasi
            $nodeContent = '<div style="font-family: \'DejaVu Sans\', sans-serif !important; font-size: 11pt; line-height: 1; color: #047857; text-align: center; margin: 0 auto;">&#9675;</div>
                            <div style="font-size: 4.8pt; font-weight: bold; color: #065f46; line-height: 1; margin-top: 1px; text-transform: uppercase;">OPERASI</div>';
        }

        return '<div style="margin: 0 auto; text-align: center; line-height: 1; padding: 0;">' 
            . $topLine 
            . $nodeContent 
            . $botLine 
            . '</div>';
    }

    /**
     * Ekstrak metadata KOP Header dokumen dari sheet Excel
     */
    private static function extractQcpcHeaderMetadata(array $sheet, int $headerRowIndex = -1): array
    {
        $headerInfo = [
            'document_number'      => '',
            'part_number'          => '',
            'part_name'            => '',
            'model'                => '',
            'line'                 => '',
            'customer_name'        => '',
            'revision'             => 'No Rev',
            'publish_date'         => '',
            'company_name'         => 'PT X',
            'plant_location'       => 'Kawasan Industri Mitra Karawang',
            'revision_category'    => 'new',
            'revision_description' => 'Dokumen rilis awal (Original Release)',
            'revision_date'        => '',
        ];

        // Scan hanya baris sebelum tabel data jika terdeteksi (jika tabel mulai dari baris 0 misal CSV, tidak ada baris KOP)
        $maxScanRows = ($headerRowIndex > 0) ? min($headerRowIndex, count($sheet)) : (($headerRowIndex === 0) ? 0 : min(count($sheet), 20));
        for ($r = 0; $r < $maxScanRows; $r++) {
            $row = $sheet[$r] ?? [];
            if (!is_array($row)) continue;

            foreach ($row as $cIdx => $cell) {
                $text = trim((string)$cell);
                if (empty($text)) continue;

                $lower = strtolower($text);

                // Document Number
                if (
                    empty($headerInfo['document_number']) &&
                    (((str_contains($lower, 'no') || str_contains($lower, 'nomor') || str_contains($lower, 'number')) && (str_contains($lower, 'dokumen') || str_contains($lower, 'document') || str_contains($lower, 'doc'))) ||
                    $lower === 'doc no' || $lower === 'doc. no' || $lower === 'doc no.' || $lower === 'nomor' || $lower === 'no.')
                ) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 2) {
                            $headerInfo['document_number'] = $cleanVal;
                            break;
                        }
                    }
                    if (empty($headerInfo['document_number']) && isset($sheet[$r + 1][$cIdx])) {
                        $val = trim((string)$sheet[$r + 1][$cIdx]);
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) $headerInfo['document_number'] = $cleanVal;
                    }
                }

                // Part Number
                if (
                    empty($headerInfo['part_number']) &&
                    strlen($lower) < 30 &&
                    (str_starts_with($lower, 'nomor part') || str_starts_with($lower, 'part no') || str_starts_with($lower, 'part number') || str_starts_with($lower, 'no part') || $lower === 'nomor part' || $lower === 'part no' || $lower === 'part number') &&
                    !str_contains($lower, 'supporting') && !str_contains($lower, 'label') && !str_contains($lower, 'box')
                ) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 2) {
                            $headerInfo['part_number'] = $cleanVal;
                            break;
                        }
                    }
                    if (empty($headerInfo['part_number']) && isset($sheet[$r + 1][$cIdx])) {
                        $val = trim((string)$sheet[$r + 1][$cIdx]);
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) $headerInfo['part_number'] = $cleanVal;
                    }
                }

                // Part Name
                if (empty($headerInfo['part_name']) && (str_starts_with($lower, 'nama part') || str_starts_with($lower, 'part name') || $lower === 'nama part' || $lower === 'part name')) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 2) {
                            $headerInfo['part_name'] = $cleanVal;
                            break;
                        }
                    }
                    if (empty($headerInfo['part_name']) && isset($sheet[$r + 1][$cIdx])) {
                        $val = trim((string)$sheet[$r + 1][$cIdx]);
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) $headerInfo['part_name'] = $cleanVal;
                    }
                }

                // Model / Platform
                if (empty($headerInfo['model']) && ($lower === 'model' || str_starts_with($lower, 'model:') || str_starts_with($lower, 'model ') || str_starts_with($lower, 'model / platform') || str_starts_with($lower, 'model/platform') || $lower === 'platform' || str_starts_with($lower, 'platform:'))) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 1 && !str_contains(strtolower($cleanVal), 'doc') && !str_contains(strtolower($cleanVal), 'part') && !str_contains(strtolower($cleanVal), 'customer')) {
                            $headerInfo['model'] = $cleanVal;
                            break;
                        }
                    }
                    if (empty($headerInfo['model']) && isset($sheet[$r + 1][$cIdx])) {
                        $val = trim((string)$sheet[$r + 1][$cIdx]);
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) $headerInfo['model'] = $cleanVal;
                    }
                }

                // Line
                if (empty($headerInfo['line'])) {
                    if (preg_match('/(manual line\s*\d+|auto line\s*\d+|line\s*\d+)/i', $text, $lineMatches)) {
                        $headerInfo['line'] = strtoupper($lineMatches[1]);
                    } elseif ($lower === 'line' || str_starts_with($lower, 'line:') || str_contains($lower, 'line / area')) {
                        for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                            $val = trim((string)($row[$next] ?? ''));
                            $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                            if (!empty($cleanVal) && strlen($cleanVal) > 1) {
                                $headerInfo['line'] = $cleanVal;
                                break;
                            }
                        }
                    }
                }

                // Customer Name
                if (empty($headerInfo['customer_name']) && (str_starts_with($lower, 'customer') || str_starts_with($lower, 'pelanggan') || $lower === 'customer' || $lower === 'pelanggan')) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 1) {
                            $headerInfo['customer_name'] = $cleanVal;
                            break;
                        }
                    }
                }

                // Date / Tanggal
                if ((str_contains($lower, 'tanggal') || str_contains($lower, 'date') || str_contains($lower, 'issue date') || str_contains($lower, 'publish')) && empty($headerInfo['publish_date'])) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 8, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) {
                            $parsedDate = PfmeaController::parseFlexibleDate($cleanVal);
                            $headerInfo['publish_date'] = $parsedDate ?: $cleanVal;
                            break;
                        }
                    }
                    if (empty($headerInfo['publish_date']) && isset($sheet[$r + 1][$cIdx])) {
                        $val = trim((string)$sheet[$r + 1][$cIdx]);
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) {
                            $parsedDate = PfmeaController::parseFlexibleDate($cleanVal);
                            $headerInfo['publish_date'] = $parsedDate ?: $cleanVal;
                        }
                    }
                }

                // Revision
                if ((str_contains($lower, 'rev') || str_contains($lower, 'revisi')) && !str_contains($lower, 'category') && !str_contains($lower, 'kategori') && !str_contains($lower, 'description') && !str_contains($lower, 'uraian') && !str_contains($lower, 'catatan')) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 6, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) <= 15) {
                            $headerInfo['revision'] = $cleanVal;
                            break;
                        }
                    }
                }

                // Revision Category
                if ((str_contains($lower, 'kategori revisi') || str_contains($lower, 'revision category') || $lower === 'kategori' || $lower === 'category') && empty($headerInfo['revision_category'])) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 6, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 1) {
                            $headerInfo['revision_category'] = $cleanVal;
                            break;
                        }
                    }
                }

                // Revision Description
                if ((str_contains($lower, 'catatan revisi') || str_contains($lower, 'uraian revisi') || str_contains($lower, 'revision description') || str_contains($lower, 'deskripsi rilis')) && empty($headerInfo['revision_description'])) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 6, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal) && strlen($cleanVal) > 2) {
                            $headerInfo['revision_description'] = $cleanVal;
                            break;
                        }
                    }
                }

                // Revision Date
                if ((str_contains($lower, 'tanggal revisi') || str_contains($lower, 'revision date')) && empty($headerInfo['revision_date'])) {
                    for ($next = $cIdx + 1; $next <= min($cIdx + 6, count($row) - 1); $next++) {
                        $val = trim((string)($row[$next] ?? ''));
                        $cleanVal = ltrim($val, ": \t\n\r\0\x0B");
                        if (!empty($cleanVal)) {
                            $parsedDate = PfmeaController::parseFlexibleDate($cleanVal);
                            $headerInfo['revision_date'] = $parsedDate ?: $cleanVal;
                            break;
                        }
                    }
                }
            }
        }

        // Infer customer and model from Document Number if empty (misal AJI/PQCS/AHM/K2VM/01)
        if (!empty($headerInfo['document_number'])) {
            $parts = explode('/', $headerInfo['document_number']);
            if (empty($headerInfo['customer_name'])) {
                foreach ($parts as $p) {
                    $pClean = strtoupper(trim($p));
                    if (in_array($pClean, ['AHM', 'ADM', 'HPM', 'TAM', 'MMKI', 'SIM', 'KRM', 'YIMM', 'SUZUKI', 'TOYOTA', 'HONDA', 'DAIHATSU'])) {
                        $headerInfo['customer_name'] = $pClean;
                        break;
                    }
                }
            }
            if (empty($headerInfo['model']) && count($parts) >= 4) {
                $modelCand = trim($parts[3]);
                if (!empty($modelCand) && !is_numeric($modelCand)) {
                    $headerInfo['model'] = $modelCand;
                }
            }
        }

        return $headerInfo;
    }

    // =========================================================
    // EXPORT QCPC DOCUMENT TO EXCEL (.XLSX)
    // =========================================================
    public function exportExcel($id)
    {
        $doc = QcpcHeader::with([
            'details',
            'approvals.user',
            'revisionHistories',
            'creator',
        ])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = QcpcController::canUserExportExcel($authUser, $doc) || $isCreator;

        if (!QcpcController::canUserExportExcel($authUser, $doc, true)) {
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
                if (isset($snap['document_number'])) $doc->document_number = $snap['document_number'];
                if (isset($snap['publish_date'])) $doc->publish_date = $snap['publish_date'];
                if (isset($snap['page'])) $doc->page = $snap['page'];
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['part_name'])) $doc->part_name = $snap['part_name'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['model'])) $doc->model = $snap['model'];
                if (isset($snap['line'])) $doc->line = $snap['line'];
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
                $doc->engineer = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotDetails = collect($targetHistory->details_snapshot)->map(function ($item) {
                    return new \App\Models\QcpcDetail((array) $item);
                });
                $doc->setRelation('details', $snapshotDetails);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('QCPC Document');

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

        // 1. TITLE (Row 1)
        $sheet->mergeCells('A1:Q1');
        $sheet->setCellValue('A1', 'QUALITY CONTROL PROCESS CHART (QCPC)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0F766E'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // 2. SUBTITLE (Row 2)
        $sheet->mergeCells('A2:Q2');
        $sheet->setCellValue('A2', 'PT X - QUALITY CONTROL SHEET');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // 3. KOP METADATA (Rows 4-6)
        $appSummaryTexts = [];
        if ($doc->approvals) {
            foreach ($doc->approvals as $app) {
                $uName = $app->user->name ?? ('User #' . $app->user_id);
                $appSummaryTexts[] = "Step {$app->step} ({$uName}): " . strtoupper($app->status);
            }
        }
        $appSummary = !empty($appSummaryTexts) ? implode(' | ', $appSummaryTexts) : 'No approvals recorded';
        $statusStr = ucfirst($doc->approval_status ?? $doc->status ?? 'Draft') . ' [' . $appSummary . ']';
        if ($doc->revision_description) {
            $statusStr .= ' | Catatan Revisi: ' . $doc->revision_description;
        }

        // Row 4
        $sheet->setCellValue('A4', 'Document Number:');
        $sheet->setCellValue('B4', $doc->document_number ?? '-');
        $sheet->mergeCells('B4:D4');
        $sheet->setCellValue('E4', 'Customer:');
        $sheet->setCellValue('F4', $doc->customer_name ?? '-');
        $sheet->mergeCells('F4:H4');
        $sheet->setCellValue('I4', 'Part Name:');
        $sheet->setCellValue('J4', $doc->part_name ?? '-');
        $sheet->mergeCells('J4:L4');
        $sheet->setCellValue('M4', 'Part Number:');
        $sheet->setCellValue('N4', $doc->part_number ?? '-');
        $sheet->mergeCells('N4:Q4');

        // Row 5
        $sheet->setCellValue('A5', 'Publish Date:');
        $sheet->setCellValue('B5', $doc->publish_date ?? '-');
        $sheet->mergeCells('B5:D5');
        $sheet->setCellValue('E5', 'Model / Platform:');
        $sheet->setCellValue('F5', $doc->model ?? '-');
        $sheet->mergeCells('F5:H5');
        $sheet->setCellValue('I5', 'Line:');
        $sheet->setCellValue('J5', $doc->line ?? '-');
        $sheet->mergeCells('J5:L5');
        $sheet->setCellValue('M5', 'Revision:');
        $sheet->setCellValue('N5', $doc->revision ?: 'No Rev');
        $sheet->mergeCells('N5:Q5');

        // Row 6
        $sheet->setCellValue('A6', 'Status Dokumen:');
        $sheet->setCellValue('B6', $statusStr);
        $sheet->mergeCells('B6:Q6');

        // Styling KOP cells (Rows 4-6)
        foreach ([4, 5, 6] as $rNum) {
            $sheet->getRowDimension($rNum)->setRowHeight(20);
            $sheet->getStyle("A{$rNum}:Q{$rNum}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$rNum}:Q{$rNum}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        }
        foreach (['A4', 'E4', 'I4', 'M4', 'A5', 'E5', 'I5', 'M5', 'A6'] as $kCell) {
            $sheet->getStyle($kCell)->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF475569'));
            $sheet->getStyle($kCell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        }

        // 4. TABLE HEADER (Rows 8-9)
        // Row 8
        $sheet->mergeCells('A8:A9');
        $sheet->setCellValue('A8', "PROCESS\nFLOW");
        $sheet->mergeCells('B8:B9');
        $sheet->setCellValue('B8', "PROCESS\nNAME");
        $sheet->mergeCells('C8:C9');
        $sheet->setCellValue('C8', "RANK");
        $sheet->mergeCells('D8:D9');
        $sheet->setCellValue('D8', "BEST\nCONDITION");
        $sheet->mergeCells('E8:E9');
        $sheet->setCellValue('E8', "SOURCE");
        $sheet->mergeCells('F8:F9');
        $sheet->setCellValue('F8', "FAILURE\nMODE");
        $sheet->mergeCells('G8:G9');
        $sheet->setCellValue('G8', "FACILITY");

        $sheet->mergeCells('H8:J8');
        $sheet->setCellValue('H8', "CONTROL POINT");

        $sheet->mergeCells('K8:O8');
        $sheet->setCellValue('K8', "CONTROL INSTRUMENT");

        $sheet->mergeCells('P8:P9');
        $sheet->setCellValue('P8', "RECORDING\nPROCESS");
        $sheet->mergeCells('Q8:Q9');
        $sheet->setCellValue('Q8', "IMPROVEMENT\nPROCESS");

        // Row 9
        $sheet->setCellValue('H9', 'EQUIPMENT');
        $sheet->setCellValue('I9', 'PARAMETER CHECK');
        $sheet->setCellValue('J9', 'STANDARD');
        $sheet->setCellValue('K9', 'TOOLS');
        $sheet->setCellValue('L9', 'METHOD');
        $sheet->setCellValue('M9', 'PIC');
        $sheet->setCellValue('N9', 'FREQUENCY');
        $sheet->setCellValue('O9', 'DOCUMENT');

        $sheet->getRowDimension(8)->setRowHeight(24);
        $sheet->getRowDimension(9)->setRowHeight(22);

        // Header styles
        $sheet->getStyle('A8:Q9')->applyFromArray($borderHeader);
        $sheet->getStyle('A8:Q9')->getFont()->setBold(true)->setSize(9);
        $sheet->getStyle('A8:Q9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

        // Header Backgrounds: Main A-G & P-Q (#E2E8F0), Control Point H-J (#DBEAFE), Control Instrument K-O (#CCFBF1)
        foreach (['A8:G9', 'P8:Q9'] as $rng) {
            $sheet->getStyle($rng)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2E8F0');
            $sheet->getStyle($rng)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
        }
        $sheet->getStyle('H8:J9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFDBEAFE');
        $sheet->getStyle('H8:J9')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E40AF'));
        $sheet->getStyle('K8:O9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFCCFBF1');
        $sheet->getStyle('K8:O9')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0F766E'));

        // 5. DATA ROWS (Row 10+)
        $currentRow = 10;
        $startDataRow = 10;
        if ($doc->details && $doc->details->count() > 0) {
            $detailsList = $doc->details->values();
            $totalDetailRows = $detailsList->count();

            foreach ($detailsList as $idx => $detail) {
                $rawFlow = trim((string)($detail->process_flow ?? ''));
                $flowVal = ($rawFlow !== '' && $rawFlow !== '-')
                    ? self::resolveFlowSymbol('', $detail->process_name ?? '', $rawFlow)
                    : self::resolveFlowSymbol('', $detail->process_name ?? '', '');

                $sheet->setCellValue("A{$currentRow}", $flowVal);
                $sheet->setCellValue("B{$currentRow}", $detail->process_name ?? '-');
                $sheet->setCellValue("C{$currentRow}", $detail->rank ?? '-');
                $sheet->setCellValue("D{$currentRow}", $detail->best_condition ?? '-');
                $sheet->setCellValue("E{$currentRow}", $detail->source ?? '-');
                $sheet->setCellValue("F{$currentRow}", $detail->failure_mode ?? '-');
                $sheet->setCellValue("G{$currentRow}", $detail->facility ?? '-');
                $sheet->setCellValue("H{$currentRow}", $detail->equipment ?? '-');
                $sheet->setCellValue("I{$currentRow}", $detail->parameter_check ?? '-');
                $sheet->setCellValue("J{$currentRow}", $detail->standard ?? '-');
                $sheet->setCellValue("K{$currentRow}", $detail->tools ?? '-');
                $sheet->setCellValue("L{$currentRow}", $detail->method ?? '-');
                $sheet->setCellValue("M{$currentRow}", $detail->pic ?? '-');
                $sheet->setCellValue("N{$currentRow}", $detail->frequency ?? '-');
                $sheet->setCellValue("O{$currentRow}", $detail->document ?? '-');
                $sheet->setCellValue("P{$currentRow}", $detail->recording_process ?? '-');
                $sheet->setCellValue("Q{$currentRow}", $detail->improvement_process ?? '-');

                $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setSize(8.5);
                $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

                // Centered columns
                foreach (['A', 'C', 'E', 'L', 'M', 'N', 'O'] as $cCol) {
                    $sheet->getStyle("{$cCol}{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->getRowDimension($currentRow)->setRowHeight(22);
                $currentRow++;
            }

            // Hierarchical vertical cell merging for processes & sub-groups
            $procBlocks = [];
            $pIdx = 0;
            while ($pIdx < $totalDetailRows) {
                $pName = trim((string)($detailsList[$pIdx]->process_name ?? ''));
                $pFlow = trim((string)($detailsList[$pIdx]->process_flow ?? ''));
                $pStart = $pIdx;
                while ($pIdx < $totalDetailRows && trim((string)($detailsList[$pIdx]->process_name ?? '')) === $pName) {
                    $pIdx++;
                }
                $pSpan = $pIdx - $pStart;
                $rowStart = $startDataRow + $pStart;
                $rowEnd   = $startDataRow + $pIdx - 1;

                $procBlocks[] = [
                    'flow'     => $pFlow,
                    'rowStart' => $rowStart,
                    'rowEnd'   => $rowEnd,
                    'span'     => $pSpan,
                ];

                if ($pSpan > 1) {
                    // Merge process-level columns: Process Flow (A), Process Name (B), Rank (C), Facility (G), Equipment (H)
                    $sheet->mergeCells("A{$rowStart}:A{$rowEnd}");
                    $sheet->mergeCells("B{$rowStart}:B{$rowEnd}");
                    $sheet->mergeCells("C{$rowStart}:C{$rowEnd}");
                    $sheet->mergeCells("G{$rowStart}:G{$rowEnd}");
                    $sheet->mergeCells("H{$rowStart}:H{$rowEnd}");

                    // Set standard thin top border for internal sub-rows (garis biasa solid)
                    for ($subR = $rowStart + 1; $subR <= $rowEnd; $subR++) {
                        $sheet->getStyle("I{$subR}:Q{$subR}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
                    }
                }

                // Sub-groups for best_condition + failure_mode inside this process block
                $cIdx = $pStart;
                while ($cIdx < $pIdx) {
                    $cCond = trim((string)($detailsList[$cIdx]->best_condition ?? ''));
                    $cFm   = trim((string)($detailsList[$cIdx]->failure_mode ?? ''));
                    $cStart = $cIdx;
                    while (
                        $cIdx < $pIdx &&
                        trim((string)($detailsList[$cIdx]->best_condition ?? '')) === $cCond &&
                        trim((string)($detailsList[$cIdx]->failure_mode ?? '')) === $cFm
                    ) {
                        $cIdx++;
                    }
                    $cSpan = $cIdx - $cStart;
                    $cRowStart = $startDataRow + $cStart;
                    $cRowEnd   = $startDataRow + $cIdx - 1;

                    if ($cSpan > 1) {
                        // Merge sub-group columns: Best Condition (D), Failure Mode (F)
                        $sheet->mergeCells("D{$cRowStart}:D{$cRowEnd}");
                        $sheet->mergeCells("F{$cRowStart}:F{$cRowEnd}");
                    }
                }

                // Sub-groups for source inside this process block
                $sIdx = $pStart;
                while ($sIdx < $pIdx) {
                    $sVal = trim((string)($detailsList[$sIdx]->source ?? ''));
                    $sStart = $sIdx;
                    while ($sIdx < $pIdx && trim((string)($detailsList[$sIdx]->source ?? '')) === $sVal) {
                        $sIdx++;
                    }
                    $sSpan = $sIdx - $sStart;
                    $sRowStart = $startDataRow + $sStart;
                    $sRowEnd   = $startDataRow + $sIdx - 1;

                    if ($sSpan > 1) {
                        $sheet->mergeCells("E{$sRowStart}:E{$sRowEnd}");
                    }
                }
            }

            // Render visual flowchart (garis alur konektor & bentuk shape proses) menggunakan MemoryDrawing asli PhpSpreadsheet
            $totalBlocks = count($procBlocks);
            foreach ($procBlocks as $bIdx => $b) {
                $isFirst = ($bIdx === 0);
                $isLast  = ($bIdx === $totalBlocks - 1);
                $pixelHeight = (int)round($b['span'] * 22 * 1.333);

                $gd = self::createProcessNodeGd($b['flow'], $pixelHeight, $isFirst, $isLast);

                $drawing = new MemoryDrawing();
                $drawing->setName('Process Flow ' . $b['rowStart']);
                $drawing->setDescription('Flow diagram node ' . $b['flow']);
                $drawing->setImageResource($gd);
                $drawing->setRenderingFunction(MemoryDrawing::RENDERING_PNG);
                $drawing->setMimeType(MemoryDrawing::MIMETYPE_DEFAULT);
                $drawing->setCoordinates('A' . $b['rowStart']);
                $drawing->setOffsetX(4);
                $drawing->setOffsetY(0);
                $drawing->setWidth(95);
                $drawing->setHeight($pixelHeight);
                $drawing->setWorksheet($sheet);
            }
        } else {
            $sheet->mergeCells("A{$currentRow}:Q{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Tidak ada data analisis QCPC yang tersedia.');
            $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $currentRow++;
        }

        // 6. REVISION HISTORY (Optional if records exist)
        if ($doc->revisionHistories && $doc->revisionHistories->count() > 0) {
            $currentRow++;
            $sheet->mergeCells("A{$currentRow}:Q{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'RIWAYAT REVISI DOKUMEN (REVISION HISTORY)');
            $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
            $currentRow++;

            // Revision header
            $sheet->setCellValue("A{$currentRow}", 'No');
            $sheet->setCellValue("B{$currentRow}", 'Revision');
            $sheet->mergeCells("B{$currentRow}:D{$currentRow}");
            $sheet->setCellValue("E{$currentRow}", 'Kategori Revisi');
            $sheet->mergeCells("E{$currentRow}:F{$currentRow}");
            $sheet->setCellValue("G{$currentRow}", 'Tanggal Revisi');
            $sheet->mergeCells("G{$currentRow}:H{$currentRow}");
            $sheet->setCellValue("I{$currentRow}", 'Uraian / Deskripsi Catatan Revisi');
            $sheet->mergeCells("I{$currentRow}:M{$currentRow}");
            $sheet->setCellValue("N{$currentRow}", 'PIC / Engineer');
            $sheet->mergeCells("N{$currentRow}:O{$currentRow}");
            $sheet->setCellValue("P{$currentRow}", 'Status');
            $sheet->mergeCells("P{$currentRow}:Q{$currentRow}");

            $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
            $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $currentRow++;

            foreach ($doc->revisionHistories as $rIdx => $rItem) {
                $sheet->setCellValue("A{$currentRow}", $rIdx + 1);
                $sheet->setCellValue("B{$currentRow}", $rItem->revision ?: 'No Rev');
                $sheet->mergeCells("B{$currentRow}:D{$currentRow}");
                $sheet->setCellValue("E{$currentRow}", $rItem->revision_category ?: 'New Release');
                $sheet->mergeCells("E{$currentRow}:F{$currentRow}");
                $sheet->setCellValue("G{$currentRow}", $rItem->revision_date ? \Carbon\Carbon::parse($rItem->revision_date)->format('d M Y') : '-');
                $sheet->mergeCells("G{$currentRow}:H{$currentRow}");
                $sheet->setCellValue("I{$currentRow}", $rItem->description ?: '-');
                $sheet->mergeCells("I{$currentRow}:M{$currentRow}");
                $sheet->setCellValue("N{$currentRow}", $rItem->engineer ?: '-');
                $sheet->mergeCells("N{$currentRow}:O{$currentRow}");
                $sheet->setCellValue("P{$currentRow}", $rItem->is_processed ? 'Processed' : 'Pending');
                $sheet->mergeCells("P{$currentRow}:Q{$currentRow}");

                $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setSize(8);
                $sheet->getStyle("A{$currentRow}:H{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle("I{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle("N{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $currentRow++;
            }
        }

        // 7. APPROVAL SIGNATURES TABLE (3 Columns)
        $currentRow++;
        $step1 = $doc->approvals ? $doc->approvals->firstWhere('step', 1) : null;
        $step2 = $doc->approvals ? $doc->approvals->firstWhere('step', 2) : null;

        $creatorName = $doc->creator->name ?? 'Ghradika Asmara';
        $u1Name = $step1 && $step1->user ? $step1->user->name : 'Teguh Nur Tolib';
        $u2Name = $step2 && $step2->user ? $step2->user->name : 'Agung Budiyanto';

        $s1Status = ($step1 && $step1->status === 'approved') ? 'CHECKED' : ($step1 && $step1->status ? strtoupper($step1->status) : 'PENDING');
        $s2Status = $step2 && $step2->status ? strtoupper($step2->status) : 'PENDING';

        $s1Date = $step1 && $step1->acted_at ? $step1->acted_at->format('d M Y H:i') : ($step1 && $step1->updated_at ? $step1->updated_at->format('d M Y H:i') : '-');
        $s2Date = $step2 && $step2->acted_at ? $step2->acted_at->format('d M Y H:i') : ($step2 && $step2->updated_at ? $step2->updated_at->format('d M Y H:i') : '-');

        // Header Signatures
        $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'Prepared By (Creator)');
        $sheet->mergeCells("F{$currentRow}:K{$currentRow}");
        $sheet->setCellValue("F{$currentRow}", 'Checked By (Step 1)');
        $sheet->mergeCells("L{$currentRow}:Q{$currentRow}");
        $sheet->setCellValue("L{$currentRow}", 'Approved By (Step 2 - Final)');

        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Names
        $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $creatorName);
        $sheet->mergeCells("F{$currentRow}:K{$currentRow}");
        $sheet->setCellValue("F{$currentRow}", $u1Name);
        $sheet->mergeCells("L{$currentRow}:Q{$currentRow}");
        $sheet->setCellValue("L{$currentRow}", $u2Name);

        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Roles
        $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'Production Engineering');
        $sheet->mergeCells("F{$currentRow}:K{$currentRow}");
        $sheet->setCellValue("F{$currentRow}", 'Supervisor QA / QC');
        $sheet->mergeCells("L{$currentRow}:Q{$currentRow}");
        $sheet->setCellValue("L{$currentRow}", 'Dept Head Quality Assurance');

        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Status
        $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'SUBMITTED');
        $sheet->mergeCells("F{$currentRow}:K{$currentRow}");
        $sheet->setCellValue("F{$currentRow}", $s1Status);
        $sheet->mergeCells("L{$currentRow}:Q{$currentRow}");
        $sheet->setCellValue("L{$currentRow}", $s2Status);

        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setBold(true)->setSize(8);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF166534'));
        $sheet->getStyle("F{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s1Status === 'CHECKED' ? 'FF166534' : ($s1Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $sheet->getStyle("L{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s2Status === 'APPROVED' ? 'FF166534' : ($s2Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $currentRow++;

        // Timestamps
        $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $doc->created_at ? $doc->created_at->format('d M Y H:i') : '-');
        $sheet->mergeCells("F{$currentRow}:K{$currentRow}");
        $sheet->setCellValue("F{$currentRow}", $s1Date);
        $sheet->mergeCells("L{$currentRow}:Q{$currentRow}");
        $sheet->setCellValue("L{$currentRow}", $s2Date);

        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF94A3B8'));
        $sheet->getStyle("A{$currentRow}:Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        // Column Widths
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(10);
        $sheet->getColumnDimension('D')->setWidth(22);
        $sheet->getColumnDimension('E')->setWidth(16);
        $sheet->getColumnDimension('F')->setWidth(24);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(22);
        $sheet->getColumnDimension('J')->setWidth(22);
        $sheet->getColumnDimension('K')->setWidth(18);
        $sheet->getColumnDimension('L')->setWidth(16);
        $sheet->getColumnDimension('M')->setWidth(16);
        $sheet->getColumnDimension('N')->setWidth(16);
        $sheet->getColumnDimension('O')->setWidth(16);
        $sheet->getColumnDimension('P')->setWidth(20);
        $sheet->getColumnDimension('Q')->setWidth(22);

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->document_number ?: ('QCPC_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'QCPC') ? '' : 'QCPC_';
        $revSuffix = '';
        if ($targetHistory) {
            $cleanRev = preg_replace('/[^A-Za-z0-9]/', '_', $targetHistory->revision ?: 'No_Rev');
            $revSuffix = '_' . trim($cleanRev, '_');
        }
        $filename = $prefix . $cleanDocNo . $revSuffix . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Render node diagram alur proses (garis konektor vertikal + AutoShape geometri + label)
     * dalam bentuk GD Image Resource untuk disisipkan ke worksheet Excel via MemoryDrawing.
     */
    public static function createProcessNodeGd(string $flowText, int $pixelHeight, bool $isFirstOverall, bool $isLastOverall)
    {
        $w = 100;
        $h = max(28, $pixelHeight);

        $im = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($im, 255, 255, 255);
        imagefill($im, 0, 0, $bg);

        $cx = 26;
        $cy = (int)($h / 2);

        $lineColor = imagecolorallocate($im, 71, 85, 105); // slate-600 #475569
        imagesetthickness($im, 2);

        $t = strtolower(trim($flowText));
        $isLine = str_contains($t, 'garis') || str_contains($t, '│') || str_contains($t, 'lanjutan') || str_contains($t, 'putus') || str_contains($t, 'dash');
        if ($isLine) {
            // Render seamless continuous vertical line (garis biasa solid)
            imageline($im, $cx, 0, $cx, $h, $lineColor);
            return $im;
        }

        $isInspeksi = str_contains($t, 'inspeksi') || str_contains($t, 'inspection') || str_contains($t, '◇');
        $isPenyimpanan = str_contains($t, 'penyimpanan') || str_contains($t, 'storage') || str_contains($t, 'gudang') || str_contains($t, '▽');
        $isTransportasi = str_contains($t, 'transport') || str_contains($t, 'transfer') || str_contains($t, '⇨');

        $nodeRadius = 11;

        // Garis konektor vertikal atas (menyambung ke baris proses sebelumnya)
        if (!$isFirstOverall) {
            imageline($im, $cx, 0, $cx, $cy - $nodeRadius, $lineColor);
        }
        // Garis konektor vertikal bawah (menyambung ke baris proses berikutnya)
        if (!$isLastOverall) {
            imageline($im, $cx, $cy + $nodeRadius, $cx, $h, $lineColor);
        }

        $textColor = imagecolorallocate($im, 30, 41, 59); // slate-800

        if ($isInspeksi) {
            $points = [
                $cx, $cy - 11,
                $cx + 11, $cy,
                $cx, $cy + 11,
                $cx - 11, $cy,
            ];
            $fill = imagecolorallocate($im, 239, 246, 255); // #eff6ff
            $border = imagecolorallocate($im, 37, 99, 235); // #2563eb
            imagefilledpolygon($im, $points, 4, $fill);
            imagesetthickness($im, 2);
            imagepolygon($im, $points, 4, $border);
            imagefilledellipse($im, $cx, $cy, 4, 4, $border);
            $label = 'Inspeksi';
        } elseif ($isPenyimpanan) {
            $points = [
                $cx - 11, $cy - 9,
                $cx + 11, $cy - 9,
                $cx, $cy + 11,
            ];
            $fill = imagecolorallocate($im, 255, 251, 235); // #fffbeb
            $border = imagecolorallocate($im, 217, 119, 6); // #d97706
            imagefilledpolygon($im, $points, 3, $fill);
            imagesetthickness($im, 2);
            imagepolygon($im, $points, 3, $border);
            imagefilledellipse($im, $cx, $cy - 1, 3, 3, $border);
            $label = 'Penyimpanan';
        } elseif ($isTransportasi) {
            $fill = imagecolorallocate($im, 236, 254, 255); // #ecfeff
            $border = imagecolorallocate($im, 8, 145, 178); // #0891b2
            $points = [
                $cx - 8, $cy - 5,
                $cx + 1, $cy - 5,
                $cx + 1, $cy - 9,
                $cx + 10, $cy,
                $cx + 1, $cy + 9,
                $cx + 1, $cy + 5,
                $cx - 8, $cy + 5,
            ];
            imagefilledpolygon($im, $points, 7, $fill);
            imagesetthickness($im, 2);
            imagepolygon($im, $points, 7, $border);
            $label = 'Transport';
        } else {
            // Operasi (Lingkaran)
            $fill = imagecolorallocate($im, 236, 253, 245); // #ecfdf5
            $border = imagecolorallocate($im, 5, 150, 105); // #059669
            imagefilledellipse($im, $cx, $cy, 22, 22, $fill);
            imagesetthickness($im, 2);
            imageellipse($im, $cx, $cy, 22, 22, $border);
            imagefilledellipse($im, $cx, $cy, 4, 4, $border);

            if (preg_match('/^(OP\s*\d+|\d+)/i', $flowText, $opM)) {
                $label = strtoupper($opM[1]);
            } else {
                $label = 'Operasi';
            }
        }

        // Tulis teks label di samping kanan simbol proses
        imagestring($im, 2, $cx + 15, $cy - 6, $label, $textColor);

        return $im;
    }

    // =========================================================
    // EXPORT QCPC DOCUMENT TO PDF (.PDF)
    // =========================================================
    public function exportPdf($id)
    {
        $doc = QcpcHeader::with([
            'details',
            'approvals.user',
            'revisionHistories',
            'creator',
        ])->findOrFail($id);

        $authUser = auth()->user();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = QcpcController::canUserExportExcel($authUser, $doc) || $isCreator;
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
                if (isset($snap['document_number'])) $doc->document_number = $snap['document_number'];
                if (isset($snap['publish_date'])) $doc->publish_date = $snap['publish_date'];
                if (isset($snap['page'])) $doc->page = $snap['page'];
                if (isset($snap['customer_name'])) $doc->customer_name = $snap['customer_name'];
                if (isset($snap['part_name'])) $doc->part_name = $snap['part_name'];
                if (isset($snap['part_number'])) $doc->part_number = $snap['part_number'];
                if (isset($snap['model'])) $doc->model = $snap['model'];
                if (isset($snap['line'])) $doc->line = $snap['line'];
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
                $doc->engineer = $targetHistory->engineer;
            }

            if (!empty($targetHistory->details_snapshot) && is_array($targetHistory->details_snapshot)) {
                $snapshotDetails = collect($targetHistory->details_snapshot)->map(function ($item) {
                    return new \App\Models\QcpcDetail((array) $item);
                });
                $doc->setRelation('details', $snapshotDetails);
            }

            $doc->setRelation('revisionHistories', $doc->revisionHistories->filter(fn($h) => $h->id <= $targetHistory->id));
        } else {
            if (($isUnderRevision || !$isFullApproved) && !$canDownloadUnapprovedPdf) {
                abort(403, 'Akses Ditolak: Dokumen / Riwayat PDF tidak dapat diunduh oleh Reviewer karena dokumen sedang dalam masa revisi atau belum full approved.');
            }
        }

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->document_number ?: ('QCPC_' . $doc->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'QCPC') ? '' : 'QCPC_';
        $revSuffix = '';
        if ($targetHistory) {
            $cleanRev = preg_replace('/[^A-Za-z0-9]/', '_', $targetHistory->revision ?: 'No_Rev');
            $revSuffix = '_' . trim($cleanRev, '_');
        }
        $filename = $prefix . $cleanDocNo . $revSuffix . '.pdf';

        $pdf = Pdf::loadView('qcpc.pdf', compact('doc'))
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false);

        return $pdf->download($filename);
    }
}

<?php

require __DIR__ . '/../../vendor/autoload.php';

$dir = 'C:/PROJECT_MAGANG/PFMEA/TEMPLAET_SAMPLE/';
$files = [
    '1_Bahan_Testing_Import_DFMEA_Juoku_Standard.xlsx',
    '2_Bahan_Testing_Import_PFMEA_AIAG_VDA_Standard.xlsx',
    '3_Bahan_Testing_Import_QCPC_PQCS_Standard.xlsx'
];

foreach ($files as $f) {
    echo "========================================\n";
    echo "File: $f\n";
    echo "========================================\n";
    $path = $dir . $f;
    if (!file_exists($path)) {
        echo "File NOT FOUND: $path\n";
        continue;
    }
    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
    $reader->setReadDataOnly(true);
    $ss = $reader->load($path);
    $sheet = $ss->getActiveSheet();
    echo "Sheet Title: " . $sheet->getTitle() . "\n";
    echo "Highest Row: " . $sheet->getHighestRow() . "\n";
    echo "Highest Col: " . $sheet->getHighestColumn() . "\n";
    echo "Preview Rows:\n";
    for ($r = 1; $r <= min(8, $sheet->getHighestRow()); $r++) {
        $rowVals = [];
        foreach (range('A', 'G') as $c) {
            $val = $sheet->getCell($c . $r)->getValue();
            if ($val !== null && trim((string)$val) !== '') {
                $rowVals[] = "$c$r: " . mb_substr(str_replace(["\r", "\n"], ' ', (string)$val), 0, 30);
            }
        }
        if (!empty($rowVals)) {
            echo "  Row $r: " . implode(' | ', $rowVals) . "\n";
        }
    }
    echo "\n";
}

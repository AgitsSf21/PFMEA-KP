<?php
require __DIR__ . '/../../vendor/autoload.php';

$dirs = ['C:/PROJECT_MAGANG/PFMEA/TEMPLAET_SAMPLE/', __DIR__ . '/../../public/samples/'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    foreach (scandir($dir) as $f) {
        if (!str_ends_with($f, '.xlsx') && !str_ends_with($f, '.csv')) continue;
        try {
            $path = $dir . $f;
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $ss = $reader->load($path);
            $sheet = $ss->getActiveSheet();
            for ($r = 1; $r <= min(30, $sheet->getHighestRow()); $r++) {
                foreach (range('A', $sheet->getHighestColumn()) as $c) {
                    $val = (string)$sheet->getCell($c . $r)->getValue();
                    if (stripos($val, 'Miqdad') !== false || stripos($val, 'Budi') !== false || stripos($val, 'Rian') !== false) {
                        echo "$f -> Row $r Col $c: $val\n";
                    }
                }
            }
        } catch (\Throwable $e) {}
    }
}

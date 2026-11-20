<?php

$baseDir = dirname(__DIR__, 2);
require_once $baseDir . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('DFMEA');

// Show gridlines
$sheet->setShowGridLines(true);

// Borders definitions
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

// =============================================================
// ROW 1: Judul Dokumen & Doc Info
// =============================================================
$sheet->setCellValue('A1', 'POTENTIAL FAILURE MODE AND EFFECTS ANALYSIS (DESIGN FMEA)');
$sheet->mergeCells('A1:L1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E3A8A'));
$sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

$sheet->setCellValue('M1', 'Doc No: DFMEA/TAM/2026/09/001');
$sheet->mergeCells('M1:P1');
$sheet->getStyle('M1')->getFont()->setBold(true)->setSize(11);
$sheet->getStyle('M1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

$sheet->setCellValue('Q1', 'Page: 1 / 1');
$sheet->mergeCells('Q1:R1');
$sheet->getStyle('Q1')->getFont()->setSize(10);
$sheet->getStyle('Q1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);

// =============================================================
// ROW 2: Customer, Model, Part Name, Part No
// =============================================================
$sheet->setCellValue('A2', 'Customer 客戶： PT Toyota Astra Motor (TAM)');
$sheet->mergeCells('A2:C2');
$sheet->setCellValue('D2', 'Model 車型： Innova Zenix 2026');
$sheet->mergeCells('D2:F2');
$sheet->setCellValue('G2', 'Part Name 品名： Headlamp LED Projector Assy RH');
$sheet->mergeCells('G2:K2');
$sheet->setCellValue('L2', 'Part No. 品號： 81110-BZ120-AM');
$sheet->mergeCells('L2:R2');

// =============================================================
// ROW 3: Design Responsibility, Prepared By, Date, Revision
// =============================================================
$sheet->setCellValue('A3', 'Design Responsibility 設計責任： Product Engineering Dept');
$sheet->mergeCells('A3:C3');
$sheet->setCellValue('D3', 'Prepared By 編制者： Muhammad Ridwan');
$sheet->mergeCells('D3:F3');
$sheet->setCellValue('G3', 'FMEA Date 編制日期： 2026-09-26');
$sheet->mergeCells('G3:K3');
$sheet->setCellValue('L3', 'Revision 版次： Rev 00 (Initial Release)');
$sheet->mergeCells('L3:R3');

// =============================================================
// ROW 4: Status / Subject Info
// =============================================================
$sheet->setCellValue('A4', 'Subject 主題： Desain Struktur Housing & Bracket Tahan Getaran | Status 狀態： Approved');
$sheet->mergeCells('A4:R4');

// Styling Header KOP (A2:R4)
$sheet->getStyle('A2:R4')->getFont()->setSize(9.5);
$sheet->getStyle('A2:R4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('A2:R4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
$sheet->getStyle('A2:R4')->applyFromArray($borderThin);

// ROW 5: Spasi kosong
$sheet->getRowDimension(5)->setRowHeight(8);

// =============================================================
// ROW 6 & 7: Table Column Headers (English + Traditional Chinese)
// =============================================================
$headersEn = [
    'Rev',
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
    'Recommend Action',
    'Responsibility / Target Completion Date',
    'Action Taken',
    "O'",
    "D'",
    'Approval Status'
];

$headersZh = [
    '版次',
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
    '建議措施',
    '責任者 / 目標完成日',
    '已採取措施',
    '措施發生率',
    '措施難檢度',
    '審核'
];

foreach ($headersEn as $idx => $hText) {
    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
    $sheet->setCellValue($colLetter . '6', $hText);
}

foreach ($headersZh as $idx => $hText) {
    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
    $sheet->setCellValue($colLetter . '7', $hText);
}

// Styling Table Headers (Rows 6 & 7)
$sheet->getStyle('A6:R7')->getFont()->setBold(true)->setSize(9.5);
$sheet->getStyle('A6:R7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
$sheet->getStyle('A6:R7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2EFDA'); // Soft green Juoku
$sheet->getStyle('A6:R7')->applyFromArray($borderHeader);

// =============================================================
// ROW 8+: Sample Data Rows
// =============================================================
$dataRows = [
    [
        'rev' => '00',
        'item_function' => "Main Housing Body\n- Menopang komponen optik LED\n- Menjaga kekedapan udara & air",
        'requirement' => 'Kekuatan impak min 50G & kedap IP67',
        'failure_mode' => 'Retak pada area bracket mounting akibat getaran',
        'potential_effect' => 'Lampu bergetar saat jalan bergelombang & potensi air masuk',
        'sev' => 7,
        'class' => 'Critical',
        'cause' => 'Konsentrasi tegangan (stress concentration) pada sudut bracket tanpa radius fillet',
        'occ' => 4,
        'prevention' => 'Design guideline ketebalan dinding min 2.8mm',
        'detection' => 'CAE Vibration & Modal Analysis Simulation',
        'det' => 3,
        'recommend_action' => 'Tambahkan rib penguat 2.0mm & radius fillet R3.5mm pada dudukan bracket',
        'resp_date' => "Ridwan M\n2026-10-15",
        'action_taken' => 'Desain 3D CAD telah diperbarui dengan rib + fillet R3.5mm, CAE lulus uji 60G',
        'occ_after' => 2,
        'det_after' => 2,
        'status' => 'Approved'
    ],
    [
        'rev' => '00',
        'item_function' => "Outer Lens Cover (PC Material)\n- Meneruskan pencahayaan lampu\n- Melindungi komponen internal dari cuaca",
        'requirement' => 'Transparansi >90% & tahan sinar UV 5 tahun',
        'failure_mode' => 'Lensa menguning (yellowing) & micro-crack di bawah terik matahari',
        'potential_effect' => 'Intensitas cahaya menurun drastis & estetika buruk',
        'sev' => 8,
        'class' => 'Critical',
        'cause' => 'Lapisan hard-coating anti-UV tidak merata pada kontur lengkung ekstrim',
        'occ' => 3,
        'prevention' => 'Spesifikasi material Polycarbonate UV-stabilized grade automotive',
        'detection' => 'Accelerated Weathering Chamber Test (JIS D0205)',
        'det' => 3,
        'recommend_action' => 'Terapkan proses robotized dip-coating dengan ketebalan lapisan 6-8 µm',
        'resp_date' => "Yohanes D\n2026-10-20",
        'action_taken' => 'Protokol coating robotik disetujui supplier & lolos uji 1500 jam UV chamber',
        'occ_after' => 1,
        'det_after' => 2,
        'status' => 'Approved'
    ],
    [
        'rev' => '00',
        'item_function' => "Silicone Rubber Gasket / Seal\n- Mencegah masuknya debu dan kelembaban",
        'requirement' => 'Waterproof sealing IP67 & tahan suhu -40°C s/d 120°C',
        'failure_mode' => 'Gasket terjepit / deformasi saat perakitan penutup belakang',
        'potential_effect' => 'Kondensasi uap air di dalam ruang lampu (fogging)',
        'sev' => 6,
        'class' => 'Major',
        'cause' => 'Jalur parit gasket (gasket groove) terlalu dangkal tanpa fitur anti-slip',
        'occ' => 4,
        'prevention' => 'Desain parit penahan gasket dengan rasio kompresi 30%',
        'detection' => 'Helium Leakage & Vacuum Testing',
        'det' => 2,
        'recommend_action' => 'Tambahkan rib penahan (locating pins) pada parit housing untuk mengunci posisi gasket',
        'resp_date' => "Agung B\n2026-10-25",
        'action_taken' => 'Fitur locating pin telah ditambahkan pada cetakan molding housing',
        'occ_after' => 1,
        'det_after' => 2,
        'status' => 'Approved'
    ],
    [
        'rev' => '00',
        'item_function' => "LED Heatsink Module (Aluminium Diecast)\n- Membuang panas dari modul chip LED",
        'requirement' => 'Suhu persimpangan (Junction Temp) Tj < 105°C pada suhu ruang 45°C',
        'failure_mode' => 'Thermal throttling / LED mati dini akibat overheat',
        'potential_effect' => 'Lampu depan padam mendadak saat berkendara di malam hari',
        'sev' => 9,
        'class' => 'Critical',
        'cause' => 'Ketebalan sirip pendingin (cooling fins) tidak cukup untuk aliran konveksi udara alami',
        'occ' => 3,
        'prevention' => 'Simulasi CFD Thermal Flow analysis',
        'detection' => 'Thermal Chamber test dengan thermocouple 24 jam nonstop',
        'det' => 2,
        'recommend_action' => 'Perlebar jarak antar sirip pendingin menjadi 4.5mm dan optimasi jalur aliran udara ventilasi',
        'resp_date' => "Muhammad Ridwan\n2026-10-28",
        'action_taken' => 'Desain heatsink fin diecast direvisi, suhu Tj turun menjadi 88°C (aman < 105°C)',
        'occ_after' => 1,
        'det_after' => 2,
        'status' => 'Approved'
    ]
];

$currentRow = 8;
foreach ($dataRows as $d) {
    $sheet->setCellValue("A{$currentRow}", $d['rev']);
    $sheet->setCellValue("B{$currentRow}", $d['item_function']);
    $sheet->setCellValue("C{$currentRow}", $d['requirement']);
    $sheet->setCellValue("D{$currentRow}", $d['failure_mode']);
    $sheet->setCellValue("E{$currentRow}", $d['potential_effect']);
    $sheet->setCellValue("F{$currentRow}", $d['sev']);
    $sheet->setCellValue("G{$currentRow}", $d['class']);
    $sheet->setCellValue("H{$currentRow}", $d['cause']);
    $sheet->setCellValue("I{$currentRow}", $d['occ']);
    $sheet->setCellValue("J{$currentRow}", $d['prevention']);
    $sheet->setCellValue("K{$currentRow}", $d['detection']);
    $sheet->setCellValue("L{$currentRow}", $d['det']);
    $sheet->setCellValue("M{$currentRow}", $d['recommend_action']);
    $sheet->setCellValue("N{$currentRow}", $d['resp_date']);
    $sheet->setCellValue("O{$currentRow}", $d['action_taken']);
    $sheet->setCellValue("P{$currentRow}", $d['occ_after']);
    $sheet->setCellValue("Q{$currentRow}", $d['det_after']);
    $sheet->setCellValue("R{$currentRow}", $d['status']);

    // Styling baris data
    $sheet->getStyle("A{$currentRow}:R{$currentRow}")->applyFromArray($borderThin);
    $sheet->getStyle("A{$currentRow}:R{$currentRow}")->getFont()->setSize(9);
    $sheet->getStyle("A{$currentRow}:R{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    
    // Alignment tengah untuk kolom ringkas
    $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("F{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("G{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("I{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("P{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("Q{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("R{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Text Wrap
    $sheet->getStyle("B{$currentRow}:E{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("H{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("J{$currentRow}:K{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("M{$currentRow}:O{$currentRow}")->getAlignment()->setWrapText(true);

    $currentRow++;
}

// Column dimensions
$columnWidths = [
    'A' => 8,   // Rev
    'B' => 28,  // Part / Item Function
    'C' => 24,  // Requirement
    'D' => 26,  // Failure Mode
    'E' => 26,  // Potential Effect
    'F' => 7,   // Sev
    'G' => 10,  // Class
    'H' => 28,  // Cause
    'I' => 7,   // Occur
    'J' => 26,  // Prevention
    'K' => 26,  // Detection
    'L' => 7,   // Det
    'M' => 28,  // Recommend Action
    'N' => 22,  // Resp / Date
    'O' => 28,  // Action Taken
    'P' => 7,   // O'
    'Q' => 7,   // D'
    'R' => 12,  // Approval Status
];

foreach ($columnWidths as $col => $width) {
    $sheet->getColumnDimension($col)->setWidth($width);
}

// Row dimensions
$sheet->getRowDimension(1)->setRowHeight(28);
$sheet->getRowDimension(2)->setRowHeight(20);
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);
$sheet->getRowDimension(6)->setRowHeight(22);
$sheet->getRowDimension(7)->setRowHeight(22);

// Save file (.xlsx)
$writer = new Xlsx($spreadsheet);

$destDir = $baseDir . '/public/samples';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}

$destPath1 = $destDir . '/contoh_dfmea_import_full.xlsx';
$destPath2 = $baseDir . '/contoh_dfmea_import_full.xlsx';
$destPath3 = $destDir . '/contoh_dfmea_juoku_valid.xlsx';
$destPath4 = $baseDir . '/contoh_dfmea_juoku_valid.xlsx';

$writer->save($destPath1);
$writer->save($destPath2);
$writer->save($destPath3);
$writer->save($destPath4);

// Save file (.csv)
$csvWriter = new \PhpOffice\PhpSpreadsheet\Writer\Csv($spreadsheet);
$csvWriter->setUseBOM(true);
$csvPath1 = $destDir . '/contoh_dfmea_import_full.csv';
$csvPath2 = $baseDir . '/contoh_dfmea_import_full.csv';
$csvWriter->save($csvPath1);
$csvWriter->save($csvPath2);

echo "Successfully generated:\n- $destPath1\n- $destPath2\n- $destPath3\n- $destPath4\n- $csvPath1\n- $csvPath2\n";

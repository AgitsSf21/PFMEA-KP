<?php

$baseDir = dirname(__DIR__, 2);
require_once $baseDir . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('PFMEA Document');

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

// 2. Kop Metadata Table
$metaFields = [
    ['lbl1' => 'Company Name: PT Astra Juoku Indonesia', 'lbl2' => 'Subject: Assembly & Sealing Process Headlamp LED', 'lbl3' => 'PFMEA ID Number: PFMEA/TAM/2026/09/001'],
    ['lbl1' => 'Plant Location: Plant 1 Karawang', 'lbl2' => 'PFMEA Start Date: 2026-09-26', 'lbl3' => 'Process Responsibility: Manufacturing Engineering'],
    ['lbl1' => 'Customer Name: PT Toyota Astra Motor (TAM)', 'lbl2' => 'PFMEA Revision Date: 2026-09-26', 'lbl3' => 'Confidentiality Level: Confidential'],
    ['lbl1' => 'Model Year: Innova Zenix 2026', 'lbl2' => 'Cross-Functional Team: PE, ME, QA, Production', 'lbl3' => 'Revision: Rev. 00'],
];

$startKopRow = 2;
foreach ($metaFields as $idx => $mf) {
    $rowNum = $startKopRow + $idx;

    $sheet->setCellValue("A{$rowNum}", $mf['lbl1']);
    $sheet->mergeCells("A{$rowNum}:H{$rowNum}");

    $sheet->setCellValue("I{$rowNum}", $mf['lbl2']);
    $sheet->mergeCells("I{$rowNum}:S{$rowNum}");

    $sheet->setCellValue("T{$rowNum}", $mf['lbl3']);
    $sheet->mergeCells("T{$rowNum}:AE{$rowNum}");

    $sheet->getStyle("A{$rowNum}:AE{$rowNum}")->applyFromArray($borderThin);
    $sheet->getStyle("A{$rowNum}:AE{$rowNum}")->getFont()->setSize(8.5);
    $sheet->getStyle("A{$rowNum}:AE{$rowNum}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    $sheet->getStyle("A{$rowNum}:AE{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');

    $sheet->getRowDimension($rowNum)->setRowHeight(20);
}

// Row 6: Empty spacer row
$sheet->getRowDimension(6)->setRowHeight(8);

// 4. Group Header Tier 1 (Step 1 to 6)
$tier1Row = 7;
$sheet->setCellValue("A{$tier1Row}", 'CONTINUOUS IMPROVEMENT');
$sheet->getStyle("A{$tier1Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
$sheet->getStyle("A{$tier1Row}")->getFont()->setBold(true)->setSize(8.5);

$sheet->mergeCells("B{$tier1Row}:D{$tier1Row}");
$sheet->setCellValue("B{$tier1Row}", 'STRUCTURE ANALYSIS (STEP 2)');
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

// 5. Column Headers Tier 2 (Row 8)
$tier2Row = 8;
$headers = [
    'A'  => 'History / Change',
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
    'P'  => 'PFMEA AP',
    'Q'  => 'Special Char',
    'R'  => 'Rank',
    'S'  => 'Prevention Action',
    'T'  => 'Detection Action',
    'U'  => 'Responsible Person',
    'V'  => 'Target Date',
    'W'  => 'Status',
    'X'  => 'Action Taken',
    'Y'  => 'Completion Date',
    'Z'  => 'New S',
    'AA' => 'New O',
    'AB' => 'New D',
    'AC' => 'Special Char Product',
    'AD' => 'PFMEA AP Opt',
    'AE' => 'Remarks'
];

foreach ($headers as $col => $title) {
    $sheet->setCellValue("{$col}{$tier2Row}", $title);
}

$sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->applyFromArray($borderHeader);
$sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getFont()->setBold(true)->setSize(8);
$sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
$sheet->getStyle("A{$tier2Row}:AE{$tier2Row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
$sheet->getRowDimension($tier2Row)->setRowHeight(26);

// 6. Data Rows
$data = [
    [
        'A'  => 'ECO-2026-001',
        'B'  => 'Headlamp Final Assembly',
        'C'  => 'Ultrasonic Welding Process',
        'D'  => 'Robot sets lens & applies 35kHz sonotrode pressure',
        'E'  => 'Menyatukan housing dan lens secara permanen',
        'F'  => 'Kekedapan air IP67 & kekuatan sambungan > 1200 N',
        'G'  => 'Menjaga kestabilan tekanan sonotrode 4.2 bar',
        'H'  => 'Sambungan las tidak sempurna (incomplete weld seam)',
        'I'  => 'Kebocoran air ke dalam headlamp saat hujan deras (fogging)',
        'J'  => 8,
        'K'  => 'Tekanan horn las turun mendadak karena fluktuasi kompresor',
        'L'  => 'Daily pressure gauge calibration & maintenance bulanan',
        'M'  => 3,
        'N'  => 'Visual inspection 100% & submerged water leak test 1:50 pcs',
        'O'  => 3,
        'P'  => 'M',
        'Q'  => 'S',
        'R'  => 'A',
        'S'  => 'Pasang digital flow sensor dengan auto-interlock shutoff pada mesin las',
        'T'  => 'Terapkan 100% inline air leakage decay testing',
        'U'  => 'Muhammad Ridwan (ME)',
        'V'  => '2026-10-15',
        'W'  => 'Completed',
        'X'  => 'Digital sensor & inline air leak tester sudah terpasang dan tervalidasi',
        'Y'  => '2026-10-10',
        'Z'  => 8,
        'AA' => 1,
        'AB' => 2,
        'AC' => 'S',
        'AD' => 'L',
        'AE' => 'Monitoring stabil selama 500 siklus produksi'
    ],
    [
        'A'  => 'ECO-2026-002',
        'B'  => 'Optical LED Module Assembly',
        'C'  => 'Screw Tightening Process',
        'D'  => 'Operator mengencangkan 4 baut modul LED dengan torque gun',
        'E'  => 'Mengunci modul LED ke heatsink dengan torsi presisi',
        'F'  => 'Disipasi termal optimal dan sumbu optik tidak bergeser',
        'G'  => 'Mengaplikasikan torsi standar 1.8 ± 0.2 Nm',
        'H'  => 'Baut kendur / torsi di bawah standar (under-torque)',
        'I'  => 'Modul LED overheat atau arah sinar lampu bergetar/meleset',
        'J'  => 7,
        'K'  => 'Bit obeng aus atau operator menekan torque gun terlalu cepat',
        'L'  => 'Pengecekan torsi manual tiap awal shift dengan torque wrench',
        'M'  => 4,
        'N'  => 'Sampling torsi 5 pcs per lot',
        'O'  => 3,
        'P'  => 'M',
        'Q'  => '',
        'R'  => 'B',
        'S'  => 'Gunakan Smart Electric Screwdriver dengan poka-yoke batch counter & angle tracking',
        'T'  => 'Sistem interlock alarm jika torsi dan jumlah baut tidak sesuai',
        'U'  => 'Agung Budiyanto (Production)',
        'V'  => '2026-10-20',
        'W'  => 'Completed',
        'X'  => 'Smart torque driver terpasang di Line 2, data tersimpan di MES',
        'Y'  => '2026-10-18',
        'Z'  => 7,
        'AA' => 1,
        'AB' => 2,
        'AC' => '',
        'AD' => 'L',
        'AE' => 'Zero defect baut lolos sejak implementasi'
    ],
    [
        'A'  => 'ECO-2026-003',
        'B'  => 'Butyl Rubber Hotmelt Sealing',
        'C'  => 'Dispensing Sealer Robot',
        'D'  => 'Robot mengeluarkan sealer panas 180°C pada parit housing',
        'E'  => 'Membentuk lapisan kedap udara antara housing dan lens',
        'F'  => 'Ketahanan cuaca -30°C s/d 110°C & bebas kebocoran',
        'G'  => 'Menjaga debit dispensing 12 g/menit secara merata',
        'H'  => 'Sealer putus (void / gap sealer) pada sudut tajam',
        'I'  => 'Kondensasi air dan debu masuk ke reflektor lampu',
        'J'  => 8,
        'K'  => 'Temperatur nozzle turun sehingga viskositas sealer meningkat',
        'L'  => 'Pemanasan nozzle 30 menit sebelum shift dan sensor suhu thermostat',
        'M'  => 3,
        'N'  => 'Visual check operator dan leak test sampling',
        'O'  => 3,
        'P'  => 'M',
        'Q'  => 'S',
        'R'  => 'A',
        'S'  => 'Pasang 2D Laser Profile Scanner untuk verifikasi kontinuitas jalur sealer otomatis',
        'T'  => 'Laser inspection langsung membunyikan alarm jika ada celah > 0.3mm',
        'U'  => 'Yohanes D (QA)',
        'V'  => '2026-10-25',
        'W'  => 'In Progress',
        'X'  => 'Laser scanner sedang dalam tahap commissioning dan kalibrasi',
        'Y'  => '',
        'Z'  => 8,
        'AA' => 1,
        'AB' => 2,
        'AC' => 'S',
        'AD' => 'L',
        'AE' => 'Target Go-Live akhir bulan'
    ],
    [
        'A'  => 'ECO-2026-004',
        'B'  => 'Aiming & Photometric Inspection',
        'C'  => 'Headlamp Aiming Tester',
        'D'  => 'Pemeriksaan titik fokus cut-off line dan intensitas Lux',
        'E'  => 'Mengkalibrasi sudut kemiringan lampu sesuai regulasi ECE R112',
        'F'  => 'Pencahayaan jalan optimal tanpa menyilaukan pengendara lawan',
        'G'  => 'Menyetel sekrup aiming horizontal dan vertikal',
        'H'  => 'Sudut cut-off line melenceng > 0.5 derajat',
        'I'  => 'Cahaya menyilaukan (glare) atau jarak pandang pengendara pendek',
        'J'  => 8,
        'K'  => 'Jig clamping positioning pada aiming tester tidak terkalibrasi presisi',
        'L'  => 'Master sample verification harian sebelum tes',
        'M'  => 3,
        'N'  => 'Automatic camera aiming tester 100%',
        'O'  => 2,
        'P'  => 'L',
        'Q'  => 'S',
        'R'  => 'A',
        'S'  => 'Pasang pneumatik auto-centering clamp pada jig aiming',
        'T'  => 'Integrasikan software aiming dengan barcode scanner part number',
        'U'  => 'Bambang S (PE)',
        'V'  => '2026-10-30',
        'W'  => 'Completed',
        'X'  => 'Pneumatic centering clamp dipasang, akurasi repeatability < 0.05°',
        'Y'  => '2026-10-22',
        'Z'  => 8,
        'AA' => 1,
        'AB' => 1,
        'AC' => 'S',
        'AD' => 'L',
        'AE' => 'Hasil Cpk Aiming mencapai 1.88'
    ]
];

$currentRow = 9;
foreach ($data as $r) {
    foreach ($r as $col => $val) {
        $sheet->setCellValue("{$col}{$currentRow}", $val);
    }

    $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->applyFromArray($borderThin);
    $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->getFont()->setSize(8);
    $sheet->getStyle("A{$currentRow}:AE{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Center alignment for short numeric/status columns
    $centerCols = ['A', 'J', 'M', 'O', 'P', 'Q', 'R', 'V', 'W', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD'];
    foreach ($centerCols as $cc) {
        $sheet->getStyle("{$cc}{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    // Text wrap
    $sheet->getStyle("B{$currentRow}:I{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("K{$currentRow}:L{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("N{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("S{$currentRow}:U{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("X{$currentRow}")->getAlignment()->setWrapText(true);
    $sheet->getStyle("AE{$currentRow}")->getAlignment()->setWrapText(true);

    $sheet->getRowDimension($currentRow)->setRowHeight(36);
    $currentRow++;
}

// Column widths
$columnWidths = [
    'A'  => 14, // History / Change
    'B'  => 22, // Process Item
    'C'  => 22, // Process Step
    'D'  => 26, // Process Work Element
    'E'  => 24, // Function of Process
    'F'  => 24, // Function of Product
    'G'  => 24, // Function of Work
    'H'  => 26, // Failure Mode
    'I'  => 26, // Failure Effect
    'J'  => 8,  // Sev
    'K'  => 26, // Cause
    'L'  => 24, // Prevention
    'M'  => 8,  // Occ
    'N'  => 24, // Detection
    'O'  => 8,  // Det
    'P'  => 9,  // PFMEA AP
    'Q'  => 11, // Special Char
    'R'  => 8,  // Rank
    'S'  => 26, // Prevention Action
    'T'  => 26, // Detection Action
    'U'  => 20, // Resp Person
    'V'  => 12, // Target Date
    'W'  => 12, // Status
    'X'  => 26, // Action Taken
    'Y'  => 12, // Completion Date
    'Z'  => 8,  // New S
    'AA' => 8,  // New O
    'AB' => 8,  // New D
    'AC' => 14, // Special Char Product
    'AD' => 12, // PFMEA AP Opt
    'AE' => 24, // Remarks
];

foreach ($columnWidths as $col => $w) {
    $sheet->getColumnDimension($col)->setWidth($w);
}

// Save files
$destDir = $baseDir . '/public/samples';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}

$writer = new Xlsx($spreadsheet);
$destPath1 = $destDir . '/contoh_pfmea_import_full.xlsx';
$destPath2 = $baseDir . '/contoh_pfmea_import_full.xlsx';
$destPath3 = $destDir . '/Template_PFMEA_Juoku_Standard.xlsx';
$destPath4 = $baseDir . '/Template_PFMEA_Juoku_Standard.xlsx';

$writer->save($destPath1);
$writer->save($destPath2);
$writer->save($destPath3);
$writer->save($destPath4);

// Save CSV
$csvWriter = new Csv($spreadsheet);
$csvWriter->setUseBOM(true);
$csvPath1 = $destDir . '/contoh_pfmea_import_full.csv';
$csvPath2 = $baseDir . '/contoh_pfmea_import_full.csv';
$csvWriter->save($csvPath1);
$csvWriter->save($csvPath2);

echo "Successfully generated PFMEA sample files:\n- $destPath1\n- $destPath2\n- $destPath3\n- $csvPath1\n- $csvPath2\n";

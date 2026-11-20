
<?php

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// =========================================================================
// 1. GENERATE CLEAN DFMEA STANDARD TEMPLATE (Soft Juoku Green, No Dark Blue, No Approved Column)
// =========================================================================
echo "Generating DFMEA Template...\n";

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template DFMEA');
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

// Title Row 1 (Clean white, bold black text)
$sheet->mergeCells('A1:V1');
$sheet->setCellValue('A1', 'DESIGN FAILURE MODE AND EFFECTS ANALYSIS (DFMEA) - PT ASTRA JUOKU INDONESIA');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Calibri')->getColor()->setARGB('FF000000');
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getRowDimension(1)->setRowHeight(28);

// Row 2: Spacer
$sheet->getRowDimension(2)->setRowHeight(6);

// Rows 3 & 4: KOP Metadata (Clean white background, soft borders)
$sheet->setCellValue('B3', 'Customer:');
$sheet->setCellValue('C3', 'PT Astra Honda Motor');
$sheet->mergeCells('C3:E3');

$sheet->setCellValue('G3', 'Model:');
$sheet->setCellValue('H3', 'K1AA');
$sheet->mergeCells('H3:I3');

$sheet->setCellValue('L3', 'Document Number:');
$sheet->setCellValue('M3', 'DFMEA/2026/001');
$sheet->mergeCells('M3:O3');

$sheet->setCellValue('R3', 'FMEA Date:');
$sheet->setCellValue('S3', '2026-11-04');
$sheet->mergeCells('S3:V3');

$sheet->setCellValue('B4', 'Part Name:');
$sheet->setCellValue('C4', 'Headlamp Housing & Reflector');
$sheet->mergeCells('C4:E4');

$sheet->setCellValue('G4', 'Part No.:');
$sheet->setCellValue('H4', '33100-K1AA-N000');
$sheet->mergeCells('H4:I4');

$sheet->setCellValue('L4', 'Design Responsibility:');
$sheet->setCellValue('M4', 'Product Engineering (PE)');
$sheet->mergeCells('M4:O4');

$sheet->setCellValue('R4', 'Revision:');
$sheet->setCellValue('S4', 'No Rev');
$sheet->mergeCells('S4:V4');

$sheet->getStyle('B3:V4')->getFont()->setSize(9.5)->setName('Calibri')->getColor()->setARGB('FF000000');
$sheet->getStyle('B3:B4')->getFont()->setBold(true);
$sheet->getStyle('G3:G4')->getFont()->setBold(true);
$sheet->getStyle('L3:L4')->getFont()->setBold(true);
$sheet->getStyle('R3:R4')->getFont()->setBold(true);
$sheet->getStyle('B3:V4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('B3:V4')->applyFromArray($borderThin);
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);

// Row 5: Spacer
$sheet->getRowDimension(5)->setRowHeight(8);

// Table Headers (Rows 6 & 7) - Soft Juoku Green FFE2EFDA, Black Bold Text
// EXACTLY 22 COLUMNS (A to V) MATCHING WEB FORM
$headers = [
    // [Col, HeaderRow6, HeaderRow7, Width]
    ['A', 'No', '', 6],
    ['B', 'Part No. / Name / Function', '', 28],
    ['C', 'Requirement', '', 26],
    ['D', 'Potential Failure Mode', '', 26],
    ['E', 'Potential Effect of Failure', '', 26],
    ['F', 'Sev', '', 7],
    ['G', 'Class', '', 12],
    ['H', 'Potential Cause of Failure', '', 26],
    ['I', 'Occur', '', 8],
    ['J', 'Current Design Control', 'Preventive Control', 26],
    ['K', '', 'Detective Control', 26],
    ['L', 'Det', '', 7],
    ['M', 'S x O', '', 8],
    ['N', 'RPN', '', 8],
    ['O', 'Recommend Action', '', 28],
    ['P', 'Responsibility', '', 18],
    ['Q', 'Target Completion Date', '', 16],
    ['R', 'Action Result', 'Action Taken', 28],
    ['S', '', 'Occ', 7],
    ['T', '', 'Det', 7],
    ['U', '', 'S x O', 8],
    ['V', '', 'RPN', 8],
];

// Set values and merge vertically if no row 7 sub-header
foreach ($headers as $h) {
    $col = $h[0];
    $sheet->getColumnDimension($col)->setWidth($h[3]);
    if (!empty($h[1]) && empty($h[2])) {
        $sheet->mergeCells($col . '6:' . $col . '7');
        $sheet->setCellValue($col . '6', $h[1]);
    } elseif (!empty($h[2])) {
        $sheet->setCellValue($col . '7', $h[2]);
    }
}

// Group merges for Row 6
$sheet->mergeCells('J6:K6');
$sheet->setCellValue('J6', 'Current Design Control');

$sheet->mergeCells('R6:V6');
$sheet->setCellValue('R6', 'Action Result');

// Style table headers (Rows 6 & 7) - Soft pastel green matching classic Juoku
$sheet->getStyle('A6:V7')->getFont()->setBold(true)->setSize(9.5)->setName('Calibri')->getColor()->setARGB('FF000000');
$sheet->getStyle('A6:V7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
$sheet->getStyle('A6:V7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2EFDA');
$sheet->getStyle('A6:V7')->applyFromArray($borderHeader);
$sheet->getRowDimension(6)->setRowHeight(22);
$sheet->getRowDimension(7)->setRowHeight(24);

// Sample Data Rows 8 & 9
$sampleData = [
    [
        '1',
        "Housing Headlamp\n(Menahan reflector & modul lampu pada bodi motor)",
        "Tahan getaran 3-axis & tidak retak (Impact strength > 5.5 kJ/m²)",
        "Bracket dudukan housing retak saat uji vibrasi ketahanan",
        "Lampu bergetar saat motor jalan bergelombang & sorot lampu tidak fokus",
        7,
        'Significant',
        "Ketebalan rib penguat bracket kurang (rib thickness 1.8mm < spec 2.5mm)",
        4,
        "Standar pedoman desain rib injeksi moldflow CAE simulation",
        "Uji vibrasi 3-axis endurance test 100 jam di lab uji Juoku",
        3,
        '=IF(AND(ISNUMBER(F8),ISNUMBER(I8)),F8*I8,"-")',
        '=IF(AND(ISNUMBER(F8),ISNUMBER(I8),ISNUMBER(L8)),F8*I8*L8,"")',
        "Penebalan rib bracket dari 1.8mm menjadi 2.5mm dan optimasi radius fillet R3",
        'Agung Budiyanto',
        '2026-12-15',
        "Mold dies telah dimodifikasi (rib 2.5mm & R3), hasil CAE re-simulasi lolos safety factor 2.2",
        2,
        2,
        '=IF(AND(ISNUMBER(F8),ISNUMBER(S8)),F8*S8,"-")',
        '=IF(AND(ISNUMBER(F8),ISNUMBER(S8),ISNUMBER(T8)),F8*S8*T8,"")',
    ],
    [
        '2',
        "Reflector Housing\n(Memantulkan cahaya lampu utama ke jalan)",
        "Reflektivitas cahaya > 90% & tahan panas lampu > 120°C",
        "Lapisan metalizing aluminium mengelupas (peeling off) akibat panas",
        "Intensitas cahaya redup di bawah standar regulasi ECE R112",
        8,
        'Critical',
        "Permukaan base coat kurang bersih dari kontaminasi uap oli saat vakum metalizing",
        3,
        "Pembersihan plasma ion treatment sebelum proses evaporasi aluminium",
        "Cross-cut tape adhesion test (ASTM D3359) & heat cycle test",
        3,
        '=IF(AND(ISNUMBER(F9),ISNUMBER(I9)),F9*I9,"-")',
        '=IF(AND(ISNUMBER(F9),ISNUMBER(I9),ISNUMBER(L9)),F9*I9*L9,"")',
        "Penambahan sensor kebersihan vakum chamber & optimasi waktu ion bombardment",
        'Muhammad Ridwan',
        '2026-12-20',
        "Instalasi vacuum filter trap & SOP pembersihan ruang chamber setiap shift",
        1,
        2,
        '=IF(AND(ISNUMBER(F9),ISNUMBER(S9)),F9*S9,"-")',
        '=IF(AND(ISNUMBER(F9),ISNUMBER(S9),ISNUMBER(T9)),F9*S9*T9,"")',
    ],
];

$rowIdx = 8;
foreach ($sampleData as $row) {
    foreach ($row as $cIdx => $val) {
        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx + 1);
        $sheet->setCellValue($colLetter . $rowIdx, $val);
    }
    $sheet->getRowDimension($rowIdx)->setRowHeight(40);
    $rowIdx++;
}

// Blank rows 10 to 15 ready for user input
for ($r = $rowIdx; $r <= 15; $r++) {
    $sheet->setCellValue('A' . $r, $r - 7);
    $sheet->setCellValue('M' . $r, "=IF(AND(ISNUMBER(F$r),ISNUMBER(I$r)),F$r*I$r,\"-\")");
    $sheet->setCellValue('N' . $r, "=IF(AND(ISNUMBER(F$r),ISNUMBER(I$r),ISNUMBER(L$r)),F$r*I$r*L$r,\"\")");
    $sheet->setCellValue('U' . $r, "=IF(AND(ISNUMBER(F$r),ISNUMBER(S$r)),F$r*S$r,\"-\")");
    $sheet->setCellValue('V' . $r, "=IF(AND(ISNUMBER(F$r),ISNUMBER(S$r),ISNUMBER(T$r)),F$r*S$r*T$r,\"\")");
    $sheet->getRowDimension($r)->setRowHeight(28);
}

// Style data rows
$sheet->getStyle('A8:V15')->getFont()->setSize(9)->setName('Calibri')->getColor()->setARGB('FF000000');
$sheet->getStyle('A8:V15')->applyFromArray($borderThin);
$sheet->getStyle('A8:V15')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

// Text columns: Left wrap
$sheet->getStyle('B8:E15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);
$sheet->getStyle('H8:H15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);
$sheet->getStyle('J8:K15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);
$sheet->getStyle('O8:O15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);
$sheet->getStyle('R8:R15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);

// Scores & Dates: Center
$sheet->getStyle('A8:A15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('F8:G15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('I8:I15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('L8:N15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('P8:Q15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('S8:V15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$writer = new Xlsx($spreadsheet);
$dfmeaTarget1 = __DIR__ . '/public/samples/Template_DFMEA_Juoku_Standard.xlsx';
$dfmeaTarget2 = __DIR__ . '/public/samples/contoh_dfmea_juoku_valid.xlsx';
$writer->save($dfmeaTarget1);
$writer->save($dfmeaTarget2);
echo "DFMEA saved: $dfmeaTarget1 (" . filesize($dfmeaTarget1) . " bytes)\n";


// =========================================================================
// 2. SOFTEN PFMEA TEMPLATE (Remove dark navy blue banner, use clean Juoku header)
// =========================================================================
echo "Softening PFMEA Template...\n";
$pfmeaFile = __DIR__ . '/public/samples/Template_PFMEA_Juoku_Standard.xlsx';
if (file_exists($pfmeaFile)) {
    $pfmeaSpread = \PhpOffice\PhpSpreadsheet\IOFactory::load($pfmeaFile);
    $pSheet = $pfmeaSpread->getActiveSheet();
    
    // Title A1: Remove dark navy fill, set black bold text on clean white
    $pSheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_NONE);
    $pSheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Calibri')->getColor()->setARGB('FF000000');
    
    $pWriter = new Xlsx($pfmeaSpread);
    $pWriter->save($pfmeaFile);
    $pCopy = __DIR__ . '/public/samples/contoh_pfmea_import_full.xlsx';
    $pWriter->save($pCopy);
    echo "PFMEA saved: $pfmeaFile (" . filesize($pfmeaFile) . " bytes)\n";
}

// =========================================================================
// 3. SOFTEN QCPC TEMPLATE (Remove dark navy blue banner, use soft Juoku green header)
// =========================================================================
echo "Softening QCPC Template...\n";
$qcpcFile = __DIR__ . '/public/samples/Template_QCPC_PQCS_Standard.xlsx';
if (file_exists($qcpcFile)) {
    $qcpcSpread = \PhpOffice\PhpSpreadsheet\IOFactory::load($qcpcFile);
    $qSheet = $qcpcSpread->getActiveSheet();
    
    // Title A1: Remove dark navy fill, set black bold text on clean white
    $qSheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_NONE);
    $qSheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Calibri')->getColor()->setARGB('FF000000');
    
    // Table Headers (Rows 6 & 7): Soft Juoku Green FFE2EFDA with Black Bold Text
    $qSheet->getStyle('A6:Q7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2EFDA');
    $qSheet->getStyle('A6:Q7')->getFont()->setBold(true)->setSize(9.5)->setName('Calibri')->getColor()->setARGB('FF000000');
    
    $qWriter = new Xlsx($qcpcSpread);
    $qWriter->save($qcpcFile);
    $qCopy = __DIR__ . '/public/samples/contoh_qcpc_import_full.xlsx';
    $qWriter->save($qCopy);
    echo "QCPC saved: $qcpcFile (" . filesize($qcpcFile) . " bytes)\n";
}

echo "All templates successfully updated!\n";

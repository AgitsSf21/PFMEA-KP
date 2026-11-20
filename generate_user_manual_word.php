<?php
/**
 * GENERATOR BUKU PANDUAN PENGGUNA (USER MANUAL) SISTEM MUTU TERINTEGRASI
 * PT ASTRA JUOKU INDONESIA (KARAWANG PLANT)
 * Format: Microsoft Word (.docx)
 * Modul: DFMEA - PFMEA - QCPC - CLAIM PICA
 */

require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Style\ListItem;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\VerticalJc;

// Aktifkan escaping XML otomatis agar karakter &, <, > valid 100% pada Word
Settings::setOutputEscapingEnabled(true);

// Inisialisasi PhpWord
$phpWord = new PhpWord();

// Set metadata dokumen
$properties = $phpWord->getDocInfo();
$properties->setCreator('Agits Syuhada Firdaus - Tim Pengembang Sistem Informasi Mutu');
$properties->setCompany('PT Astra Juoku Indonesia');
$properties->setTitle('Buku Panduan Pengguna Sistem Dokumen Mutu Terintegrasi');
$properties->setDescription('Panduan Operasional Lengkap Modul DFMEA, PFMEA, QCPC, dan Claim PICA Terintegrasi SSO Portal');
$properties->setCategory('User Manual / Standar Operasional');
$properties->setSubject('Sistem Manajemen Mutu Manufaktur Berbasis AIAG-VDA');

// Setup Palet Warna Korporat
define('COLOR_PRIMARY', '1B365D');     // Astra Dark Navy
define('COLOR_SECONDARY', '0284C7');   // Sky Blue Accent
define('COLOR_DARK', '1E293B');        // Slate Dark Text
define('COLOR_MUTED', '64748B');       // Gray Text
define('COLOR_SUCCESS', '15803D');     // Forest Green
define('COLOR_WARNING', 'B45309');     // Amber Brown
define('COLOR_DANGER', 'B91C1C');      // Deep Red
define('COLOR_LIGHT_BG', 'F8FAFC');    // Very Light Slate Fill
define('COLOR_BORDER', 'CBD5E1');      // Light Slate Border

// Setup Tipografi & Gaya Judul
$phpWord->setDefaultFontName('Calibri');
$phpWord->setDefaultFontSize(11);

$phpWord->addTitleStyle(1, [
    'name' => 'Calibri',
    'size' => 18,
    'bold' => true,
    'color' => COLOR_PRIMARY,
], [
    'spaceBefore' => 280,
    'spaceAfter' => 140,
    'keepNext' => true,
]);

$phpWord->addTitleStyle(2, [
    'name' => 'Calibri',
    'size' => 14,
    'bold' => true,
    'color' => COLOR_SECONDARY,
], [
    'spaceBefore' => 200,
    'spaceAfter' => 100,
    'keepNext' => true,
]);

$phpWord->addTitleStyle(3, [
    'name' => 'Calibri',
    'size' => 12,
    'bold' => true,
    'color' => COLOR_PRIMARY,
], [
    'spaceBefore' => 140,
    'spaceAfter' => 60,
    'keepNext' => true,
]);

// Helper Styling
function addHeading1($section, $text) {
    $section->addTitle($text, 1);
}

function addHeading2($section, $text) {
    $section->addTitle($text, 2);
}

function addHeading3($section, $text) {
    $section->addTitle($text, 3);
}

function addParagraph($section, $text, $options = []) {
    $defaultFont = ['name' => 'Calibri', 'size' => 11, 'color' => COLOR_DARK];
    $font = array_merge($defaultFont, $options['font'] ?? []);
    $para = array_merge(['spaceAfter' => 120, 'lineHeight' => 1.15], $options['para'] ?? []);
    return $section->addText($text, $font, $para);
}

function addBullet($section, $text, $boldPrefix = '') {
    $textRun = $section->addListItemRun(0, ListItem::TYPE_BULLET_FILLED, ['spaceAfter' => 60, 'lineHeight' => 1.15]);
    if (!empty($boldPrefix)) {
        $textRun->addText($boldPrefix . ' ', ['name' => 'Calibri', 'size' => 11, 'bold' => true, 'color' => COLOR_DARK]);
    }
    $textRun->addText($text, ['name' => 'Calibri', 'size' => 11, 'color' => COLOR_DARK]);
}

function addCallout($section, $type, $title, $text) {
    $bgColor = 'EFF6FF';
    $borderColor = '3B82F6';
    $textColor = '1E40AF';
    $icon = 'ℹ️ INFORMASI PENTING:';

    if ($type === 'warning') {
        $bgColor = 'FFFBEB';
        $borderColor = 'F59E0B';
        $textColor = '92400E';
        $icon = '⚠️ PERINGATAN:';
    } elseif ($type === 'danger') {
        $bgColor = 'FEF2F2';
        $borderColor = 'EF4444';
        $textColor = '991B1B';
        $icon = '🛑 PERHATIAN KHUSUS:';
    } elseif ($type === 'tip') {
        $bgColor = 'F0FDF4';
        $borderColor = '22C55E';
        $textColor = '166534';
        $icon = '💡 TIPS PRAKTIS:';
    }

    $table = $section->addTable([
        'alignment' => JcTable::CENTER,
        'cellMarginTop' => 120,
        'cellMarginBottom' => 120,
        'cellMarginLeft' => 160,
        'cellMarginRight' => 160,
    ]);
    $row = $table->addRow();
    $cell = $row->addCell(9500, [
        'bgColor' => $bgColor,
        'borderLeftSize' => 30,
        'borderLeftColor' => $borderColor,
        'borderTopSize' => 6,
        'borderTopColor' => $borderColor,
        'borderRightSize' => 6,
        'borderRightColor' => $borderColor,
        'borderBottomSize' => 6,
        'borderBottomColor' => $borderColor,
    ]);
    
    $cell->addText($icon . ' ' . $title, ['name' => 'Calibri', 'size' => 10.5, 'bold' => true, 'color' => $textColor], ['spaceAfter' => 60]);
    $cell->addText($text, ['name' => 'Calibri', 'size' => 10, 'italic' => false, 'color' => COLOR_DARK], ['spaceAfter' => 0, 'lineHeight' => 1.15]);
    
    $section->addTextBreak(1);
}

function createStyledTable($section, $headers, $data, $colWidths, $tableStyleName = null) {
    $table = $section->addTable([
        'borderColor' => COLOR_BORDER,
        'borderSize' => 6,
        'cellMarginTop' => 80,
        'cellMarginBottom' => 80,
        'cellMarginLeft' => 120,
        'cellMarginRight' => 120,
        'alignment' => JcTable::CENTER,
    ]);

    // Header Row
    $row = $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
    foreach ($headers as $index => $header) {
        $width = $colWidths[$index] ?? 2000;
        $cell = $row->addCell($width, [
            'bgColor' => COLOR_PRIMARY,
            'valign' => VerticalJc::CENTER,
            'borderBottomSize' => 12,
            'borderBottomColor' => COLOR_SECONDARY,
        ]);
        $cell->addText($header, ['name' => 'Calibri', 'size' => 10, 'bold' => true, 'color' => 'FFFFFF'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
    }

    // Data Rows
    foreach ($data as $rowIndex => $rowData) {
        $bg = ($rowIndex % 2 === 0) ? 'FFFFFF' : COLOR_LIGHT_BG;
        $row = $table->addRow(null, ['cantSplit' => true]);
        foreach ($rowData as $colIndex => $cellContent) {
            $width = $colWidths[$colIndex] ?? 2000;
            $cell = $row->addCell($width, [
                'bgColor' => $bg,
                'valign' => VerticalJc::CENTER,
            ]);
            
            // Format teks cell
            $align = Jc::LEFT;
            $bold = false;
            if (is_array($cellContent)) {
                $text = $cellContent['text'] ?? '';
                $bold = $cellContent['bold'] ?? false;
                $align = $cellContent['align'] ?? Jc::LEFT;
            } else {
                $text = (string)$cellContent;
            }

            $cell->addText($text, ['name' => 'Calibri', 'size' => 9.5, 'bold' => $bold, 'color' => COLOR_DARK], ['alignment' => $align, 'spaceAfter' => 0, 'lineHeight' => 1.1]);
        }
    }

    $section->addTextBreak(1);
}

echo "Memulai penyusunan buku panduan...\n";

// ==========================================
// 1. COVER PAGE (HALAMAN JUDUL)
// ==========================================
$coverSection = $phpWord->addSection([
    'paperSize' => 'A4',
    'marginTop' => 1200,
    'marginBottom' => 1200,
    'marginLeft' => 1440,
    'marginRight' => 1440,
]);

// Header Cover (Logo)
$logoPath = __DIR__ . '/public/image/ajilogo.png';
if (file_exists($logoPath)) {
    $coverSection->addImage($logoPath, [
        'width' => 130,
        'height' => 50,
        'alignment' => Jc::CENTER,
    ]);
}

$coverSection->addTextBreak(2);

$coverSection->addText('PT ASTRA JUOKU INDONESIA', [
    'name' => 'Calibri',
    'size' => 16,
    'bold' => true,
    'color' => COLOR_PRIMARY,
    'letterSpacing' => 40,
], ['alignment' => Jc::CENTER, 'spaceAfter' => 40]);

$coverSection->addText('MANUFACTURING INTEGRATED QUALITY SYSTEM (AJI-MIS)', [
    'name' => 'Calibri',
    'size' => 11,
    'bold' => true,
    'color' => COLOR_MUTED,
], ['alignment' => Jc::CENTER, 'spaceAfter' => 300]);

// Garis Aksen
$lineTable = $coverSection->addTable(['alignment' => JcTable::CENTER]);
$lineRow = $lineTable->addRow();
$lineRow->addCell(9000, [
    'bgColor' => COLOR_SECONDARY,
    'borderTopSize' => 16,
    'borderTopColor' => COLOR_SECONDARY,
    'borderBottomSize' => 0,
    'borderLeftSize' => 0,
    'borderRightSize' => 0,
])->addText('', [], ['spaceAfter' => 0]);

$coverSection->addTextBreak(2);

$coverSection->addText('BUKU PANDUAN PENGGUNA', [
    'name' => 'Calibri',
    'size' => 26,
    'bold' => true,
    'color' => COLOR_PRIMARY,
], ['alignment' => Jc::CENTER, 'spaceAfter' => 80]);

$coverSection->addText('USER MANUAL SISTEM DOKUMEN MUTU TERINTEGRASI', [
    'name' => 'Calibri',
    'size' => 16,
    'bold' => true,
    'color' => COLOR_SECONDARY,
], ['alignment' => Jc::CENTER, 'spaceAfter' => 140]);

$coverSection->addText('PANDUAN OPERASIONAL STANDAR TEKNIS MANUFAKTUR OTOMOTIF', [
    'name' => 'Calibri',
    'size' => 12,
    'bold' => false,
    'italic' => true,
    'color' => COLOR_MUTED,
], ['alignment' => Jc::CENTER, 'spaceAfter' => 200]);

// Badge 4 Modul
$badgeTable = $coverSection->addTable(['alignment' => JcTable::CENTER]);
$badgeRow = $badgeTable->addRow();
$badgeModules = [
    ['DFMEA', 'Design Failure Mode & Effects Analysis'],
    ['PFMEA', 'Process Failure Mode & Effects Analysis'],
    ['QCPC', 'Quality Control Process Chart'],
    ['PICA', 'Problem Identification & Corrective Action'],
];
foreach ($badgeModules as $mod) {
    $cell = $badgeRow->addCell(2250, [
        'bgColor' => 'EFF6FF',
        'borderSize' => 6,
        'borderColor' => 'BFDBFE',
        'valign' => VerticalJc::CENTER,
    ]);
    $cell->addText($mod[0], ['name' => 'Calibri', 'size' => 12, 'bold' => true, 'color' => COLOR_PRIMARY], ['alignment' => Jc::CENTER, 'spaceAfter' => 20]);
    $cell->addText($mod[1], ['name' => 'Calibri', 'size' => 8.5, 'color' => COLOR_MUTED], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
}

$coverSection->addTextBreak(4);

// Metadata Box Cover
$metaTable = $coverSection->addTable([
    'alignment' => JcTable::CENTER,
    'borderColor' => COLOR_BORDER,
    'borderSize' => 6,
    'cellMargin' => 80,
]);
$metaRows = [
    ['Nomor Dokumen', 'WI-IT-QA-001/Rev.01 (Controlled Copy)'],
    ['Standardisasi', 'AIAG-VDA 7-Step Harmonized FMEA & Single Sign-On (SSO) Portal AJI'],
    ['Departemen Terkait', 'Product Engineering (PE), Process Engineering (PEME), QA, PPIC, Produksi, IT'],
    ['Lokasi Penerapan', 'PT Astra Juoku Indonesia – Karawang Plant (Automotive Lighting Division)'],
    ['Versi Dokumen', 'Edisi 1.0 – Oktober 2026'],
];
foreach ($metaRows as $rowItem) {
    $mRow = $metaTable->addRow();
    $mRow->addCell(2800, ['bgColor' => COLOR_LIGHT_BG])->addText($rowItem[0], ['name' => 'Calibri', 'size' => 9.5, 'bold' => true, 'color' => COLOR_DARK], ['spaceAfter' => 0]);
    $mRow->addCell(6200, ['bgColor' => 'FFFFFF'])->addText($rowItem[1], ['name' => 'Calibri', 'size' => 9.5, 'color' => COLOR_DARK], ['spaceAfter' => 0]);
}

$coverSection->addPageBreak();

// ==========================================
// 2. LEMBAR PENGESAHAN & KONTROL DOKUMEN
// ==========================================
$mainSection = $phpWord->addSection([
    'paperSize' => 'A4',
    'marginTop' => 1440,
    'marginBottom' => 1440,
    'marginLeft' => 1440,
    'marginRight' => 1440,
]);

// Header & Footer untuk Halaman Isi
$header = $mainSection->addHeader();
$headerTable = $header->addTable(['alignment' => JcTable::CENTER]);
$hRow = $headerTable->addRow();
$hRow->addCell(5500)->addText('PT ASTRA JUOKU INDONESIA | USER MANUAL SISTEM MUTU', ['name' => 'Calibri', 'size' => 8.5, 'bold' => true, 'color' => COLOR_MUTED], ['spaceAfter' => 0]);
$hRow->addCell(3500)->addText('DOC NO: WI-IT-QA-001/REV.01', ['name' => 'Calibri', 'size' => 8.5, 'color' => COLOR_MUTED], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0]);

$footer = $mainSection->addFooter();
$footerTable = $footer->addTable(['alignment' => JcTable::CENTER]);
$fRow = $footerTable->addRow();
$fRow->addCell(6000)->addText('Dokumen Resmi Terkendali - Dilarang Menggandakan Tanpa Izin Manajemen Mutu', ['name' => 'Calibri', 'size' => 8, 'italic' => true, 'color' => COLOR_MUTED], ['spaceAfter' => 0]);
$fRow->addCell(3000)->addPreserveText('Halaman {PAGE} dari {NUMPAGES}', ['name' => 'Calibri', 'size' => 8.5, 'bold' => true, 'color' => COLOR_PRIMARY], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0]);

addHeading1($mainSection, 'LEMBAR PENGESAHAN & KONTROL DOKUMEN');

addParagraph($mainSection, 'Buku Panduan Pengguna (User Manual) ini merupakan pedoman operasional resmi untuk seluruh karyawan, teknisi, engineer, dan jajaran manajemen di lingkungan PT Astra Juoku Indonesia yang bertugas mengelola serta mengeksekusi dokumen mutu teknis manufaktur komponen sistem pencahayaan otomotif.');

addHeading2($mainSection, 'A. Pengesahan Dokumen Resmi');
$signHeaders = ['Peran Otorisasi', 'Nama Pejabat / Pengembang', 'Jabatan / Departemen', 'Status / Tanda Tangan'];
$signData = [
    [['text' => 'Disusun Oleh', 'bold' => true], 'Agits Syuhada Firdaus', 'Pengembang Sistem / System Analyst (IT)', 'TERVERIFIKASI SISTEM'],
    [['text' => 'Diperiksa Oleh (PEME)', 'bold' => true], 'Dedy Sukma Saputra', 'Section Head Process Engineering (PEME)', 'APPROVED'],
    [['text' => 'Diperiksa Oleh (QA)', 'bold' => true], 'Teguh Nur Tolib', 'Section Head Quality Assurance (QA/APQP)', 'APPROVED'],
    [['text' => 'Disetujui Oleh (PEME)', 'bold' => true], 'Irfina Febianti', 'Department Head Process Engineering', 'FINAL APPROVED'],
    [['text' => 'Disetujui Oleh (QA)', 'bold' => true], 'Agung Budiyanto', 'Department Head Quality Assurance', 'FINAL APPROVED'],
    [['text' => 'Disetujui Oleh (PE)', 'bold' => true], 'Antony', 'Department Head Product Engineering', 'FINAL APPROVED'],
];
createStyledTable($mainSection, $signHeaders, $signData, [2200, 2600, 2700, 1800]);

addHeading2($mainSection, 'B. Riwayat Revisi & Pembaruan Panduan');
$revHeaders = ['Versi', 'Tanggal Rilis', 'Bagian yang Diubah', 'Keterangan Pembaruan', 'Diverifikasi Oleh'];
$revData = [
    ['v1.0', '15/10/2026', 'Seluruh Dokumen', 'Rilis Perdana Buku Panduan Pengguna Sistem Terintegrasi DFMEA-PFMEA-QCPC-PICA', 'Tim Pengembang'],
    ['v1.1', '19/10/2026', 'Bab II & Bab IV', 'Pembaruan Alur Persetujuan Bertingkat 6-Step CFT dan Signed Route Auto-Login', 'QA & PEME'],
];
createStyledTable($mainSection, $revHeaders, $revData, [800, 1400, 1800, 3600, 1700]);

addCallout($mainSection, 'info', 'KEBIJAKAN PENGGUNAAN DOKUMEN', 'Seluruh personil yang terlibat dalam proses desain, manufaktur, inspeksi kualitas, dan penanganan klaim diwajibkan memahami prosedur yang diuraikan dalam buku panduan ini. Segala bentuk ketidaksesuaian prosedur operasional sistem dapat dilaporkan ke Departemen IT dan Quality Assurance.');

$mainSection->addPageBreak();

// ==========================================
// 3. DAFTAR ISI & GLOSARIUM
// ==========================================
addHeading1($mainSection, 'DAFTAR ISI & STRUKTUR PANDUAN');

$tocHeaders = ['Bagian / Bab', 'Topik Pembahasan Utama', 'Cakupan Modul'];
$tocData = [
    [['text' => 'BAB I', 'bold' => true], 'PENDAHULUAN & ARSITEKTUR SISTEM', 'Latar Belakang, Manfaat, Alur Pipeline & Spesifikasi Sistem'],
    [['text' => 'BAB II', 'bold' => true], 'AKSES, AUTENTIKASI SSO & HAK AKSES (RBAC)', 'Login Portal AJI, Direct Login, Spatie Role Matrix & Antarmuka'],
    [['text' => 'BAB III', 'bold' => true], 'PANDUAN MODUL DFMEA (DESIGN FMEA)', 'Input Parameter Desain, Import Excel Juoku, 2-Step Approval & Ekspor'],
    [['text' => 'BAB IV', 'bold' => true], 'PANDUAN MODUL PFMEA (PROCESS FMEA)', 'Auto-Sync DFMEA, AIAG-VDA 23 Kolom, 6-Step CFT Approval & Proteksi'],
    [['text' => 'BAB V', 'bold' => true], 'PANDUAN MODUL QCPC (CONTROL PLAN)', 'Auto-Pipeline PFMEA, Lembar Kendali Mutu, 2-Step Approval & PDF Shopfloor'],
    [['text' => 'BAB VI', 'bold' => true], 'PANDUAN MODUL CLAIM PICA', 'Registrasi Klaim, 5-Why, Fishbone 4M1E, ICA/PCA, Bukti & Closed-Loop'],
    [['text' => 'BAB VII', 'bold' => true], 'MANAJEMEN DATA MASTER & ADMINISTRASI', 'Master Customer, Master Part, Kategori Klaim & Log Audit'],
    [['text' => 'BAB VIII', 'bold' => true], 'SISTEM NOTIFIKASI EMAIL & DEEP LINKING', 'Approval Berantai, Signed Route Auto-Login & Peringatan Darurat'],
    [['text' => 'BAB IX', 'bold' => true], 'PANDUAN PEMECAHAN MASALAH & FAQ', 'Solusi Gagal Login, Format Excel, Error PDF, dan Kontak Bantuan'],
    [['text' => 'LAMPIRAN', 'bold' => true], 'STANDAR MATRIKS & DATA PENGUJIAN', 'Tabel AP AIAG-VDA, Format Nomor Dokumen, dan Akun Kredensial'],
];
createStyledTable($mainSection, $tocHeaders, $tocData, [1500, 5200, 2600]);

addHeading2($mainSection, 'Glosarium Istilah & Singkatan Kunci');
$glossaryHeaders = ['Istilah / Singkatan', 'Kepanjangan Resmi', 'Definisi & Peran dalam Sistem'];
$glossaryData = [
    [['text' => 'DFMEA', 'bold' => true], 'Design Failure Mode and Effects Analysis', 'Metodologi analisis potensi kegagalan pada tahap desain komponen produk otomotif sebelum masuk produksi massal.'],
    [['text' => 'PFMEA', 'bold' => true], 'Process Failure Mode and Effects Analysis', 'Analisis risiko kegagalan pada setiap langkah proses perakitan manufaktur di lini pabrik (Man, Machine, Method, Material).'],
    [['text' => 'QCPC', 'bold' => true], 'Quality Control Process Chart (Control Plan)', 'Dokumen instruksi kendali kualitas yang merinci titik inspeksi, alat ukur, toleransi, frekuensi, dan rencana penanganan cacat.'],
    [['text' => 'PICA', 'bold' => true], 'Problem Identification & Corrective Action', 'Formulir investigasi sistematis atas komplain kualitas customer menggunakan metode 5-Why dan Diagram Fishbone.'],
    [['text' => 'CFT', 'bold' => true], 'Cross-Functional Team', 'Tim lintas fungsi (PEME, Produksi, PPIC, QA, PE) yang bertanggung jawab memvalidasi risiko dalam 6 tahapan persetujuan.'],
    [['text' => 'AP', 'bold' => true], 'Action Priority (High, Medium, Low)', 'Indeks prioritas tindakan pencegahan berstandar AIAG-VDA menggantikan formula RPN (Risk Priority Number) konvensional.'],
    [['text' => 'ICA', 'bold' => true], 'Interim Corrective Action', 'Tindakan penahanan darurat sementara untuk mengisolasi part cacat agar tidak terkirim ke customer.'],
    [['text' => 'PCA', 'bold' => true], 'Permanent Corrective Action', 'Tindakan perbaikan jangka panjang yang mengatasi akar masalah (root cause) agar cacat tidak berulang.'],
    [['text' => 'SSO', 'bold' => true], 'Single Sign-On', 'Mekanisme autentikasi satu pintu yang menghubungkan Portal Intranet Utama AJI dengan Sub-Portal Dokumen Mutu.'],
    [['text' => 'Closed-Loop', 'bold' => true], 'Closed-Loop Quality Feedback', 'Mekanisme otomatis di mana hasil temuan klaim PICA memicu revisi kembali dokumen PFMEA dan DFMEA.'],
];
createStyledTable($mainSection, $glossaryHeaders, $glossaryData, [1800, 2800, 4700]);

$mainSection->addPageBreak();

// ==========================================
// 4. BAB I: PENDAHULUAN & ARSITEKTUR SISTEM
// ==========================================
addHeading1($mainSection, 'BAB I: PENDAHULUAN & ARSITEKTUR SISTEM');

addHeading2($mainSection, '1.1 Latar Belakang Transformasi Digital');
addParagraph($mainSection, 'PT Astra Juoku Indonesia (Karawang Plant) merupakan manufaktur terkemuka yang memproduksi sistem pencahayaan otomotif (automotive lighting equipment) berpresisi tinggi untuk kendaraan roda empat dan roda dua. Dalam memenuhi standar mutu internasional IATF 16949 dan regulasi industri otomotif global, seluruh proses perancangan, validasi proses, hingga penanganan komplain pelanggan wajib didokumentasikan dalam format failure mode and effect analysis yang terstruktur.');
addParagraph($mainSection, 'Sebelum sistem ini diimplementasikan, perusahaan menghadapi sejumlah kendala signifikan akibat pengelolaan dokumen mutu yang masih menggunakan spreadsheet (Microsoft Excel) terpisah di tiap departemen:');
addBullet($mainSection, 'Setiap departemen (Product Engineering, Process Engineering, Quality Assurance) memiliki file spreadsheet mandiri. Ketika terjadi perubahan rancangan desain (Engineering Change Request), revisi tersebut kerap terlambat diadaptasi ke parameter proses manufaktur dan lembar kontrol kualitas lantai pabrik.', '1. Fenomena Data Silo:');
addBullet($mainSection, 'Proses penandatanganan dokumen antar divisi lintas fungsi (CFT) dilakukan secara sirkuler fisik atau bertukar lampiran email, memakan waktu 7 hingga 14 hari kerja dan rawan tercecer.', '2. Bottleneck Persetujuan Fisik:');
addBullet($mainSection, 'Sulit memastikan versi dokumen mana yang merupakan versi aktif (latest release). Riwayat perbaikan dan status pemrosesan revisi (processed/pending) tidak terekam dalam log audit terpusat.', '3. Hilangnya Jejak Audit Revisi:');
addBullet($mainSection, 'Pengguna harus mengingat kredensial berbeda untuk portal kerja internal perusahaan dan file lembar mutu.', '4. Keamanan & Autentikasi Parsial:');

addHeading2($mainSection, '1.2 Tujuan & Manfaat Implementasi Sistem');
addParagraph($mainSection, 'Pembangunan Sistem Informasi Manajemen Dokumen Mutu Terintegrasi (AJI-MIS) dirancang untuk menyelesaikan seluruh permasalahan di atas dengan manfaat utama:');
addBullet($mainSection, 'Menghilangkan redudansi data dengan mengintegrasikan alur data hulu ke hilir: DFMEA (Desain) mendelegasikan karakteristik khusus ke PFMEA (Proses), dan PFMEA secara otomatis mengalirkan titik kontrol kritis ke QCPC (Lembar Kendali Kualitas).', 'Integrasi Hulu ke Hilir:');
addBullet($mainSection, 'Menerapkan metodologi 7-Step Approach dan matriks Action Priority (High, Medium, Low) sesuai buku panduan gabungan AIAG (Automotive Industry Action Group) & VDA (Verband der Automobilindustrie).', 'Standardisasi Internasional AIAG-VDA:');
addBullet($mainSection, 'Memangkas siklus persetujuan dari hitungan minggu menjadi 1-2 hari melalui notifikasi email otomatis real-time berantai dilengkapi tautan langsung (Signed Route Deep-Link).', 'Akselerasi Alur Persetujuan Lintas Divisi:');
addBullet($mainSection, 'Temuan klaim pelanggan pada modul PICA langsung memberi umpan balik (closed-loop trigger) untuk memperbarui nilai evaluasi risiko pada dokumen PFMEA dan DFMEA.', 'Investigasi Mutu Tertutup (Closed-Loop):');

addHeading2($mainSection, '1.3 Ruang Lingkup 4 Pilar Dokumen Mutu');
addParagraph($mainSection, 'Sistem ini mengelola 4 modul dokumen teknis manufaktur yang saling bertaut:');
addBullet($mainSection, 'Dikelola oleh tim Product Engineering (PE) untuk menganalisis risiko pada tahapan perancangan komponen optik, housing, lens, dan kelistrikan lampu.', '1. Modul DFMEA (Design FMEA):');
addBullet($mainSection, 'Dikelola oleh Process Engineering (PEME) berkolaborasi dengan Tim CFT untuk menganalisis risiko kegagalan tahapan perakitan lini produksi.', '2. Modul PFMEA (Process FMEA):');
addBullet($mainSection, 'Dikelola oleh tim QA APQP untuk menetapkan parameter inspeksi mutu harian, alat ukur, frekuensi, dan rencana reaksi bagi operator lantai produksi.', '3. Modul QCPC (Quality Control Process Chart):');
addBullet($mainSection, 'Dikelola oleh tim QA Claim untuk menginvestigasi komplain customer menggunakan metode 5-Why dan Fishbone 4M1E hingga tindakan perbaikan ICA dan PCA tuntas.', '4. Modul Claim PICA:');

addHeading2($mainSection, '1.4 Diagram Alur Pipeline Data Terintegrasi');
addParagraph($mainSection, 'Alur kerja terintegrasi antar departemen berjalan secara otomatis dan berurutan sebagai berikut:');

$pipeHeaders = ['Tahap Pipeline', 'Departemen / Inisiator', 'Dokumen Dihasilkan', 'Mekanisme Integrasi Otomatis'];
$pipeData = [
    ['Tahap 1 (Hulu Desain)', 'Product Engineering (PE)', 'Dokumen DFMEA Approved', 'Mengekspor Karakteristik Khusus & Batasan Desain Komponen.'],
    ['Tahap 2 (Hilir Proses)', 'Process Engineering (PEME)', 'Dokumen PFMEA Approved', 'Auto-Sync dari DFMEA: Menarik parameter failure mode desain ke proses.'],
    ['Tahap 3 (Kendali Mutu)', 'Quality Assurance (QA APQP)', 'Dokumen QCPC Approved', 'Auto-Pipeline dari PFMEA: Menarik titik kendali & metode inspeksi lini.'],
    ['Tahap 4 (Lantai Pabrik)', 'Produksi (Assembling Line)', 'Laporan Inspeksi Harian', 'Operator menggunakan QCPC resmi ber-KOP sebagai acuan zero defect.'],
    ['Tahap 5 (Insiden Klaim)', 'QA Customer Claim', 'Dokumen Claim PICA Approved', 'Investigasi 5-Why & Fishbone jika ditemukan ketidaksesuaian mutu.'],
    ['Tahap 6 (Closed Loop)', 'PEME & PE Cross Review', 'Dokumen Revisi (Rev. 01, dst)', 'Umpan balik dari PICA memicu pembaruan Severity/Occurrence di PFMEA.'],
];
createStyledTable($mainSection, $pipeHeaders, $pipeData, [1800, 2400, 2400, 2800]);

addHeading2($mainSection, '1.5 Kebutuhan Perangkat Keras, Browser & Jaringan');
addBullet($mainSection, 'Komputer / Laptop dengan prosesor minimal Intel Core i3 / AMD Ryzen 3, RAM minimal 4 GB (disarankan 8 GB), dan resolusi layar minimum 1366 x 768 piksel (disarankan 1920 x 1080 Full HD).', 'Perangkat Keras Pengguna:');
addBullet($mainSection, 'Google Chrome (versi 100+ disarankan), Microsoft Edge (Chromium engine), atau Mozilla Firefox terbaru dengan JavaScript aktif.', 'Peramban Web (Browser):');
addBullet($mainSection, 'Terhubung dengan jaringan Intranet LAN / Wi-Fi PT Astra Juoku Indonesia pada subnet IP pabrik. Alamat Portal Utama: http://10.14.179.50:8000 dan Sub-Portal Dokumen Mutu: http://10.14.179.50:8001.', 'Jaringan Intranet:');
addBullet($mainSection, 'Aplikasi Microsoft Excel 2016+ / Office 365 (untuk melihat file ekspor .xlsx) dan Adobe Acrobat Reader / PDF Viewer (untuk melihat salinan resmi ber-KOP).', 'Aplikasi Pendukung:');

$mainSection->addPageBreak();

// ==========================================
// 5. BAB II: AKSES SISTEM, AUTENTIKASI SSO & RBAC
// ==========================================
addHeading1($mainSection, 'BAB II: AKSES SISTEM, AUTENTIKASI SSO & HAK AKSES');

addHeading2($mainSection, '2.1 Mekanisme Akses via SSO Portal Utama AJI');
addParagraph($mainSection, 'Sistem Manajemen Dokumen Mutu telah terintegrasi secara penuh dengan Portal Utama Intranet PT Astra Juoku Indonesia menggunakan mekanisme Single Sign-On (SSO). Pengguna tidak perlu menghafal banyak username dan password. Prosedur akses satu pintu adalah sebagai berikut:');
addBullet($mainSection, 'Buka browser web dan akses alamat Portal Utama: http://10.14.179.50:8000 (atau alamat intranet portal perusahaan yang aktif).', 'Langkah 1:');
addBullet($mainSection, 'Masukkan NPK (Nomor Pokok Karyawan) atau Username dan Kata Sandi resmi perusahaan, lalu klik Masuk.', 'Langkah 2:');
addBullet($mainSection, 'Pada halaman beranda Portal Utama, klik menu "Document Management" atau "PFMEA System".', 'Langkah 3:');
addBullet($mainSection, 'Portal Utama secara aman menerbitkan token otentikasi Sanctum dan mengarahkan browser pengguna ke Sub-Portal (port 8001) melalui LoginAJIController.', 'Langkah 4:');
addBullet($mainSection, 'Sub-Portal secara otomatis memvalidasi token ke API Portal Utama (/api/user), menyinkronkan profil (nama, NPK, departemen, jabatan), memetakan role Spatie, dan membuka halaman Dashboard sistem.', 'Langkah 5:');

addCallout($mainSection, 'tip', 'AKSES CEPAT DARI EMAIL (SIGNED ROUTE)', 'Ketika menerima email permintaan persetujuan atau notifikasi dokumen, pengguna dapat langsung mengklik tombol "Tinjau Dokumen Sekarang". Tautan tersebut telah dilengkapi tanda tangan kriptografis aman (Signed Route URL) yang akan langsung melakukan login otomatis dan membuka dokumen terkait tanpa harus login ulang.');

addHeading2($mainSection, '2.2 Form Login Langsung (Direct Login)');
addParagraph($mainSection, 'Apabila Portal Utama sedang dalam masa pemeliharaan (maintenance), pengguna tetap dapat mengakses sistem secara mandiri melalui URL langsung: http://10.14.179.50:8001/login.');
addBullet($mainSection, 'Ketik Username resmi (contoh: hadiid.p, teguh.n, ridwan.m) atau NPK karyawan.', 'Field Username / NPK:');
addBullet($mainSection, 'Ketik Password akun (default pengujian awal: "password"). Pengguna disarankan segera mengganti password berkala.', 'Field Password:');
addBullet($mainSection, 'Centang "Remember Me" bila menggunakan komputer pribadi, lalu klik tombol "Sign In".', 'Tombol Masuk:');

addHeading2($mainSection, '2.3 Matriks Peran (Role Spatie) & Hak Akses');
addParagraph($mainSection, 'Sistem menerapkan kontrol akses berbasis peran (Role-Based Access Control / RBAC) yang ketat untuk menjamin keamanan dan integritas dokumen kualitas:');

$roleHeaders = ['Role Spatie', 'Modul Berwenang', 'Tingkat Wewenang (Permissions)', 'Contoh Pemegang Role'];
$roleData = [
    [['text' => 'Admin / admin', 'bold' => true], 'Semua Modul', 'Full CRUD, Override Approval, Bypass Status, Kelola Master Data, Download Excel & PDF.', 'Administrator IT (ajisatu)'],
    [['text' => 'request_dfmea', 'bold' => true], 'DFMEA', 'Membuat draft DFMEA, Edit baris parameter, Upload/Download Excel master, Submit persetujuan.', 'Andreas A., Yohanes, Andaru'],
    [['text' => 'request_pfmea', 'bold' => true], 'PFMEA & QCPC', 'Membuat draft PFMEA, Sinkronisasi DFMEA, Upload/Download Excel PFMEA, Auto-pipeline QCPC.', 'Hadiid Putra Lokananta'],
    [['text' => 'request_qcpc', 'bold' => true], 'QCPC', 'Membuat draft QCPC, Tarik data failure mode PFMEA approved, Kelola titik inspeksi, Export PDF.', 'Ghradika Asmara, M. Andika'],
    [['text' => 'request_claim', 'bold' => true], 'Claim PICA', 'Registrasi klaim komplain, Input 5-Why & Fishbone, Upload bukti temuan, Action ICA & PCA.', 'Kurniawan Sandi, Juju Juhana'],
    [['text' => 'Staff / Viewer', 'bold' => true], 'Semua Modul', 'Read-Only: Melihat daftar dan detail dokumen Full Approved, Mengunduh salinan resmi PDF.', 'Operator Lini, Leader, Staff Umum'],
];
createStyledTable($mainSection, $roleHeaders, $roleData, [1800, 1600, 4200, 1800]);

addHeading2($mainSection, '2.4 Matriks Personil & Tanggung Jawab Alur Approval');
addParagraph($mainSection, 'Berikut adalah daftar personil resmi yang ditunjuk sebagai inisiator dan approver pada masing-masing modul:');

$userHeaders = ['Nama Personil', 'Username', 'NPK', 'Departemen & Jabatan', 'Peran Otoritas Sistem'];
$userData = [
    ['Andreas Adhi Purnawan', 'andreas.a', '0178', 'Product Engineering (PE) - Staff', 'Inisiator / Creator DFMEA'],
    ['M. Ridwan', 'ridwan.m', '0137', 'Product Engineering (PE) - SPV', 'Creator & Step 1 Checker DFMEA'],
    ['Antony', 'antony', '0002', 'Product Engineering - Dept Head', 'Final Approver DFMEA (Step 2)'],
    ['Hadiid Putra Lokananta', 'hadiid.p', '0833', 'Process Engineering (PEME) - Staff', 'Inisiator / Creator Utama PFMEA'],
    ['Dedy Sukma Saputra', 'dedy.s', '0139', 'Process Engineering - Section Head', 'CFT Step 1 Checker (PEME)'],
    ['Jakaria', 'jakaria', '0807', 'Produksi (Assembling) - Section Head', 'CFT Step 2 Reviewer (Produksi)'],
    ['Riky Sutriadi Putra', 'riky.s', '0347', 'PPIC - Section Head', 'CFT Step 3 Reviewer (PPIC)'],
    ['Teguh Nur Tolib', 'teguh.n', '0299', 'QA / APQP - Section Head', 'CFT Step 4 QA / Checker QCPC / Step 2 PICA'],
    ['Ridwan Syarif', 'ridwan.s', '0320', 'Product Engineering - Section Head', 'CFT Step 5 Reviewer (PE)'],
    ['Irfina Febianti', 'irfina.f', '0060', 'Process Engineering - Dept Head', 'CFT Step 6 Final Approver PFMEA'],
    ['Ghradika Asmara', 'ghradika.a', '0478', 'Quality Assurance (QA) - Staff', 'Inisiator / Creator Dokumen QCPC'],
    ['Agung Budiyanto', 'agung.b', '0012', 'Quality Assurance - Dept Head', 'Final Approver QCPC & Claim PICA'],
    ['Kurniawan Sandi', 'kurniawan.s', '0389', 'QA Customer Claim - Staff', 'Inisiator / Creator Claim PICA'],
    ['Maulana Ahve Yunas', 'maulana.a', '0501', 'QA Customer Claim - SPV', 'Reviewer Step 1 Checker PICA'],
];
createStyledTable($mainSection, $userHeaders, $userData, [2200, 1200, 900, 2700, 2400]);

addHeading2($mainSection, '2.5 Antarmuka Utama & Struktur Menu Navigasi');
addParagraph($mainSection, 'Antarmuka sistem dirancang dengan tata letak modern dan bersih (Inspinia Corporate Theme) yang terdiri dari 3 area kerja utama:');
addBullet($mainSection, 'Memuat tombol toggle sembunyikan sidebar (hamburger icon), identitas nama pengguna aktif, tombol lonceng notifikasi (memuat pengingat jadwal proyek dan approval), serta tombol "Log out / Kembali ke Portal".', '1. Header Navigasi Atas (Top Navbar):');
addBullet($mainSection, 'Menu hierarkis di sisi kiri layar dengan submenu: (a) Dashboard: Ringkasan statistik, (b) Technical Document: DFMEA, PFMEA, QCPC, (c) Claim: PICA, (d) Manage Data: Master Customer dan Master Part.', '2. Bilah Sisi (Sidebar Menu):');
addBullet($mainSection, 'Area tengah layar tempat menampilkan formulir pengisian, tabel spreadsheet interaktif, visualisasi diagram fishbone, matriks approval CFT, dan tombol aksi ekspor.', '3. Lembar Kerja Konten (Main Workspace):');

$mainSection->addPageBreak();

// ==========================================
// 6. BAB III: PANDUAN MODUL DFMEA
// ==========================================
addHeading1($mainSection, 'BAB III: PANDUAN MODUL DFMEA (DESIGN FMEA)');

addHeading2($mainSection, '3.1 Gambaran Umum Modul DFMEA');
addParagraph($mainSection, 'Modul DFMEA diperuntukkan bagi tim Product Engineering (PE) untuk menganalisis dan mendokumentasikan potensi kegagalan fungsi komponen sistem pencahayaan sebelum proses produksi massal dirancang. Modul ini menjadi fondasi awal (hulu) bagi seluruh rangkaian penjaminan mutu di PT Astra Juoku Indonesia.');

addHeading2($mainSection, '3.2 Menavigasi Daftar Dokumen DFMEA');
addParagraph($mainSection, 'Untuk mengakses daftar dokumen DFMEA, klik menu Technical Document ➔ DFMEA pada bilah sisi. Pada halaman ini pengguna dapat:');
addBullet($mainSection, 'Melihat tabel daftar seluruh dokumen dengan kolom: No Dokumen, Part Name, Part Number, Customer, Model, Nomor Revisi, Status Dokumen (Draft, Submitted, Approved), dan Tanggal Dibuat.', 'Melihat Daftar Dokumen:');
addBullet($mainSection, 'Menggunakan kotak pencarian (search box) di kanan atas tabel untuk menyaring berdasarkan nama komponen atau customer (misal: "Daihatsu", "Honda", "Lens DRL").', 'Pencarian Cepat:');
addBullet($mainSection, 'Klik tombol ikon mata (View) untuk membuka rincian dokumen, ikon pensil (Edit) untuk mengubah draft, atau ikon printer (PDF) untuk mencetak dokumen resmi.', 'Aksi Dokumen:');

addHeading2($mainSection, '3.3 Pembuatan Dokumen Baru DFMEA');
addParagraph($mainSection, 'Pembuatan dokumen DFMEA dapat dilakukan dengan 2 cara yang fleksibel:');

addHeading3($mainSection, 'Metode A: Input Manual Melalui Formulir Web');
addBullet($mainSection, 'Klik tombol hijau "+ Buat DFMEA Baru" pada halaman daftar DFMEA.', 'Langkah 1:');
addBullet($mainSection, 'Isi informasi Header Dokumen: Pilih Part dari Master Data atau ketik Nama Part, Nomor Part, Customer, Model Kendaraan, Tanggal Desain, dan PIC Inisiator.', 'Langkah 2:');
addBullet($mainSection, 'Sistem secara otomatis mengusulkan Nomor Dokumen terstandarisasi (contoh: DFMEA-2026-X01) dan Nomor Revisi awal: "No Rev (Original Release)".', 'Langkah 3:');
addBullet($mainSection, 'Klik "Simpan Draft" untuk mengunci informasi header dan melanjutkan ke pengisian baris parameter AIAG-VDA.', 'Langkah 4:');

addHeading3($mainSection, 'Metode B: Smart Import Spreadsheet Excel Standar Juoku');
addParagraph($mainSection, 'Bila engineer telah menyusun tabel analisis pada lembar kerja Excel, sistem menyediakan fitur Smart Import yang sangat cepat:');
addBullet($mainSection, 'Unduh terlebih dahulu template resmi melalui tautan "Download Template Excel DFMEA" di halaman aplikasi agar susunan kolom sesuai.', 'Langkah 1 (Unduh Template):');
addBullet($mainSection, 'Buka menu "+ Import Excel DFMEA", pilih file spreadsheet master (.xlsx). Pastikan ukuran berkas tidak melebihi batas maksimal 15 Megabytes (15MB).', 'Langkah 2 (Pilih File):');
addBullet($mainSection, 'Pilih Mode Impor: "Replace Mode" (menimpa seluruh baris lama) atau "Append Mode" (menambahkan baris baru ke bawah).', 'Langkah 3 (Mode Impor):');
addBullet($mainSection, 'Klik tombol "Upload & Import". Sistem akan memvalidasi kecocokan kolom AIAG-VDA dan menyimpan puluhan baris kegagalan desain dalam hitungan detik.', 'Langkah 4 (Proses):');

addHeading2($mainSection, '3.4 Pengelolaan Baris Matriks AIAG-VDA');
addParagraph($mainSection, 'Pada halaman detail DFMEA, engineer dapat menambah, mengedit, atau menghapus baris analisis fungsi komponen:');
addBullet($mainSection, 'Menjelaskan komponen/bagian optik lampu yang dianalisis beserta fungsi utamanya.', 'Kolom Item & Function:');
addBullet($mainSection, 'Potensi mode ketidaksesuaian desain (contoh: "Lensa buram akibat panas", "Patah klip pengait").', 'Kolom Potential Failure Mode:');
addBullet($mainSection, 'Dampak kegagalan terhadap fungsi lampu kendaraan dan pelanggan akhir.', 'Kolom Potential Failure Effect:');
addBullet($mainSection, 'Tingkat keparahan dampak (skala 1 sampai 10). Nilai 9-10 menunjukkan dampak keselamatan fatal.', 'Nilai Severity (S):');
addBullet($mainSection, 'Penyebab kegagalan desain (contoh: "Toleransi ketebalan material kurang presisi").', 'Kolom Failure Cause:');
addBullet($mainSection, 'Tingkat kemungkinan terjadinya kegagalan desain (skala 1 sampai 10).', 'Nilai Occurrence (O):');
addBullet($mainSection, 'Metode pengujian atau simulasi desain untuk mendeteksi kelemahan sebelum dirilis.', 'Kolom Prevention & Detection:');
addBullet($mainSection, 'Tingkat kemampuan metode deteksi saat ini (skala 1 sampai 10).', 'Nilai Detection (D):');
addBullet($mainSection, 'Sistem menghitung matriks Action Priority secara otomatis: High (H), Medium (M), atau Low (L). Baris berprioritas High wajib mencantumkan tindakan rekomendasi perbaikan desain.', 'Action Priority (AP):');

addHeading2($mainSection, '3.5 Alur Persetujuan 2-Step DFMEA');
addParagraph($mainSection, 'Setelah engineer menyelesaikan draf dokumen, klik tombol "Submit for Approval". Dokumen memasuki alur persetujuan bertingkat:');
addBullet($mainSection, 'SPV PE melakukan verifikasi teknis kelayakan analisis risiko desain. Bila sesuai, SPV mengklik tombol "Approve Step 1". Dokumen berlanjut ke Dept Head.', 'Step 1 (Check / SPV PE - M. Ridwan):');
addBullet($mainSection, 'Dept Head Product Engineering melakukan peninjauan akhir. Mengklik tombol "Final Approve". Status dokumen berubah menjadi "Approved" dan sistem merilis Karakteristik Khusus ke modul PFMEA.', 'Step 2 (Final Approval - Antony):');

addCallout($mainSection, 'tip', 'FITUR REJECT DENGAN CATATAN', 'Jika approver menemukan kesalahan atau kekurangan data, approver dapat mengklik tombol "Reject" dan memasukkan alasan revisi pada dialog pop-up. Sistem otomatis mengembalikan status dokumen menjadi draft dan mengirimkan email pemberitahuan ke pembuat dokumen.');

addHeading2($mainSection, '3.6 Ekspor Dokumen Resmi & Otomasi ke PFMEA');
addParagraph($mainSection, 'Setelah DFMEA berstatus Full Approved:');
addBullet($mainSection, 'Dapat diakses oleh seluruh pengguna untuk dicetak sebagai dokumen salinan resmi terkendali dengan KOP PT Astra Juoku Indonesia lengkap dengan tanggal persetujuan dan identitas approver.', 'Ekspor PDF:');
addBullet($mainSection, 'Dibatasi ketat hanya dapat diunduh oleh Inisiator Resmi dokumen tersebut dan Administrator IT untuk melindungi kerahasiaan rancangan dan integritas spreadsheet.', 'Ekspor Excel:');
addBullet($mainSection, 'Sistem secara otomatis mengirimkan email notifikasi ke Process Engineer (Mas Hadiid) bahwa DFMEA telah disahkan dan siap ditarik ke dalam analisis proses manufaktur (PFMEA).', 'Auto-Pipeline ke PFMEA:');

$mainSection->addPageBreak();

// ==========================================
// 7. BAB IV: PANDUAN MODUL PFMEA
// ==========================================
addHeading1($mainSection, 'BAB IV: PANDUAN MODUL PFMEA (PROCESS FMEA)');

addHeading2($mainSection, '4.1 Gambaran Umum Modul PFMEA');
addParagraph($mainSection, 'Modul PFMEA merupakan inti dari sistem penjaminan mutu manufaktur di PT Astra Juoku Indonesia. Dikelola oleh Process Engineering (PEME) berkolaborasi dengan Tim Lintas Fungsi (CFT), modul ini memetakan seluruh tahapan proses pembuatan lampu kendaraan—mulai dari penerimaan raw material, molding injeksi, surface treatment/coating, perakitan kabel & LED, hingga sealing dan pengujian akhir kebocoran.');

addHeading2($mainSection, '4.2 Pembuatan Dokumen Baru PFMEA');
addParagraph($mainSection, 'Sistem menyediakan 3 metode pembuatan dokumen PFMEA yang terstandarisasi:');

addHeading3($mainSection, 'Metode 1: Auto-Sync dari Dokumen DFMEA Approved (Sangat Disarankan)');
addParagraph($mainSection, 'Untuk menjamin benang merah kualitas antara desain dan proses manufaktur, inisiator disarankan memanfaatkan fitur sinkronisasi otomatis:');
addBullet($mainSection, 'Masuk ke menu Technical Document ➔ PFMEA, lalu klik tombol "+ Buat PFMEA Baru".', 'Langkah 1:');
addBullet($mainSection, 'Pada kolom dropdown "Pilih Sumber DFMEA", sistem menampilkan seluruh dokumen DFMEA yang telah Full Approved.', 'Langkah 2:');
addBullet($mainSection, 'Pilih dokumen DFMEA terkait. Seluruh informasi Header (Part Name, Part Number, Customer, Model) dan baris karakteristik khusus desain akan otomatis tersalin ke dalam form PFMEA.', 'Langkah 3:');
addBullet($mainSection, 'Klik "Simpan & Buat PFMEA". Dokumen siap dilengkapi dengan detail proses stasiun kerja manufaktur.', 'Langkah 4:');

addHeading3($mainSection, 'Metode 2: Smart Import Spreadsheet Excel AIAG-VDA (23 Kolom)');
addParagraph($mainSection, 'Bila tim CFT telah menyusun spreadsheet komprehensif:');
addBullet($mainSection, 'Klik tombol "Import Excel PFMEA" pada halaman indeks atau submenu "Create from Excel".', 'Langkah 1:');
addBullet($mainSection, 'Unduh template resmi: "Template_PFMEA_Juoku_Standard.xlsx". Template ini memuat 23 kolom standar manufaktur (Process Step, 4M Classification: Man, Machine, Method, Material, Failure Chain, Prevention, Detection, S, O, D, AP, Optimization Actions, dan Post-Action ratings).', 'Langkah 2:');
addBullet($mainSection, 'Pilih berkas Excel master (maksimal 15MB), lalu tentukan mode "Replace" atau "Append".', 'Langkah 3:');
addBullet($mainSection, 'Klik "Upload Excel". Sistem secara otomatis melakukan parsing, validasi tipe data angka pada kolom S/O/D, menghitung matriks AP, dan menyimpan ke database.', 'Langkah 4:');

addHeading2($mainSection, '4.3 Evaluasi Risiko & Formula Action Priority (AP)');
addParagraph($mainSection, 'Sistem menerapkan standardisasi AIAG-VDA Harmonized FMEA yang menggantikan perhitungan RPN (Risk Priority Number = S x O x D) dengan tabel logika matriks Action Priority:');

$apHeaders = ['Tingkat Prioritas (AP)', 'Kombinasi Logika Matriks (S, O, D)', 'Tindakan yang Wajib Dilakukan', 'Warna Label'];
$apData = [
    [['text' => 'HIGH (H)', 'bold' => true], 'Severity 9-10 dengan Occ/Det sedang-tinggi ATAU Severity 7-8 dengan Occ/Det tinggi.', 'Wajib menetapkan tindakan optimasi pencegahan (Prevention) atau deteksi (Detection) untuk menurunkan nilai risiko.', 'Merah (#EF4444)'],
    [['text' => 'MEDIUM (M)', 'bold' => true], 'Severity sedang dengan tingkat kejadian atau deteksi moderat.', 'Sangat disarankan melakukan perbaikan proses atau penambahan poka-yoke (mistake proofing).', 'Kuning (#F59E0B)'],
    [['text' => 'LOW (L)', 'bold' => true], 'Severity rendah atau kontrol pencegahan & deteksi saat ini sudah sangat efektif.', 'Proses dinyatakan terkendali. Cukup pertahankan standar kerja yang ada saat ini.', 'Hijau (#22C55E)'],
];
createStyledTable($mainSection, $apHeaders, $apData, [1800, 3200, 3200, 1400]);

addHeading2($mainSection, '4.4 Alur Persetujuan Bertingkat 6-Step CFT (Cross-Functional Team)');
addParagraph($mainSection, 'Validasi PFMEA wajib melibatkan perwakilan 5 departemen inti perusahaan untuk memastikan seluruh sudut pandang operasional terlindungi. Alur berjalan secara sekuensial (estafet berantai):');

$cftHeaders = ['Tahap CFT', 'Pejabat Penyetuju', 'Departemen', 'Aspek Kritis yang Ditinjau & Divalidasi'];
$cftData = [
    [['text' => 'Step 1 (Check PEME)', 'bold' => true], 'Dedy Sukma Saputra (dedy.s)', 'Process Engineering', 'Kesesuaian urutan stasiun kerja lini, kebenaran analisa 4M, dan kelayakan tindakan poka-yoke.'],
    [['text' => 'Step 2 (Review Produksi)', 'bold' => true], 'Jakaria (jakaria)', 'Produksi (Assembling)', 'Kemudahan kerja operator lini, kepraktisan SOP, dan tidak membebani cycle time perakitan.'],
    [['text' => 'Step 3 (Review PPIC)', 'bold' => true], 'Riky Sutriadi Putra (riky.s)', 'PPIC (Material Control)', 'Kesiapan pasokan material, packaging komponen, dan pengendalian part rawan cacat saat handling.'],
    [['text' => 'Step 4 (Review QA)', 'bold' => true], 'Teguh Nur Tolib (teguh.n)', 'Quality Assurance (APQP)', 'Standar mutu pengujian, batas deteksi alat ukur, kepatuhan kriteria cacat kritis customer.'],
    [['text' => 'Step 5 (Review PE)', 'bold' => true], 'Ridwan Syarif (ridwan.s)', 'Product Engineering', 'Konfirmasi batasan toleransi desain, tidak melanggar karakteristik fungsi lampu otomotif.'],
    [['text' => 'Step 6 (Final Approval)', 'bold' => true], 'Irfina Febianti (irfina.f)', 'Dept Head PEME', 'Pengesahan final dokumen resmi. Merilis dokumen ke status Approved dan membuka pipeline QCPC.'],
];
createStyledTable($mainSection, $cftHeaders, $cftData, [1800, 2400, 2200, 3200]);

addHeading2($mainSection, '4.5 Prosedur Penolakan (Reject) & Catatan Perbaikan');
addParagraph($mainSection, 'Jika salah satu approver pada Step 1 hingga Step 6 menilai data belum memadai:');
addBullet($mainSection, 'Approver mengklik tombol merah "Master Reject" pada panel persetujuan di halaman detail PFMEA.', 'Langkah 1:');
addBullet($mainSection, 'Muncul modal pop-up yang mewajibkan pengisian "Alasan Penolakan / Catatan Perbaikan" secara mendetail.', 'Langkah 2:');
addBullet($mainSection, 'Klik "Kirim Penolakan". Status dokumen seketika kembali ke tahap Draft/Revising, urutan persetujuan di-reset, dan sistem mengirimkan email pemberitahuan ke inisiator (Mas Hadiid).', 'Langkah 3:');
addBullet($mainSection, 'Inisiator memperbaiki data yang diminta, lalu mengklik "Submit Ulang Persetujuan". Alur CFT akan mengulang verifikasi dari Step 1.', 'Langkah 4:');

addCallout($mainSection, 'danger', 'PERINGATAN DARURAT (EMERGENCY WARNING ALERT)', 'Apabila dokumen PFMEA yang telah berstatus Full Approved diedit atau diubah barisnya, sistem secara otomatis mengaktifkan protokol keamanan darurat: Status dokumen diturunkan ke "Revising Stage", tombol cetak PDF dinonaktifkan sementara, dan sistem secara instan mengirimkan email Emergency Alert ke seluruh 6 anggota tim CFT terkait!');

addHeading2($mainSection, '4.6 Manajemen Riwayat Revisi Dokumen');
addParagraph($mainSection, 'Perubahan pada dokumen PFMEA dicatat secara ketat pada tabel "Riwayat Revisi (Revision History)":');
addBullet($mainSection, 'Rilis awal selalu berkode "No Rev (Original Release)" dengan kategori "New".', 'Nomor Revisi:');
addBullet($mainSection, 'Perubahan berikutnya wajib menggunakan penomoran berurutan: Rev. 01, Rev. 02, Rev. 03, dst.', 'Revisi Lanjutan:');
addBullet($mainSection, 'Inisiator wajib memilih kategori perubahan: "Engineering Change Request (ECR Internal)" atau "Engineering Change Instruction (ECI Customer)".', 'Kategori Perubahan:');
addBullet($mainSection, 'Tiap item revisi memiliki checkbox status pemrosesan (is_processed). Dokumen tidak dapat diajukan persetujuan final sebelum seluruh catatan revisi berstatus "Processed".', 'Status Pemrosesan:');

addHeading2($mainSection, '4.7 Ekspor Dokumen Resmi & Integrasi ke QCPC');
addParagraph($mainSection, 'Setelah mencapai Final Approved:');
addBullet($mainSection, 'Dapat diunduh oleh seluruh karyawan dalam format PDF landscape ber-KOP resmi PT Astra Juoku Indonesia lengkap dengan tanda tangan digital 6 approver CFT.', 'Ekspor PDF:');
addBullet($mainSection, 'Dibatasi hanya untuk pembuat dokumen dan superadmin untuk menjaga keamanan data master.', 'Ekspor Excel:');
addBullet($mainSection, 'Sistem mengirimkan email otomatis ke QA APQP Engineer (Ghradika Asmara) bahwa PFMEA telah disahkan dan siap dibuatkan Lembar Kendali Mutu (QCPC).', 'Auto-Pipeline ke QCPC:');

$mainSection->addPageBreak();

// ==========================================
// 8. BAB V: PANDUAN MODUL QCPC
// ==========================================
addHeading1($mainSection, 'BAB V: PANDUAN MODUL QCPC (QUALITY CONTROL PROCESS CHART)');

addHeading2($mainSection, '5.1 Gambaran Umum Modul QCPC / Control Plan');
addParagraph($mainSection, 'Dokumen QCPC (Quality Control Process Chart) atau Control Plan adalah lembar panduan operasional mutu harian yang menjadi rujukan langsung bagi Quality Control (QC) Inspector dan Operator Lini Perakitan. Dokumen ini mendefinisikan secara presisi karakteristik produk, parameter mesin, metode inspeksi, frekuensi pemeriksaan sampel, dan tindakan reaksi jika terjadi penyimpangan.');

addHeading2($mainSection, '5.2 Pembuatan Dokumen QCPC');
addParagraph($mainSection, 'Sistem mengeliminasi pengetikan ulang data dengan menghubungkan QCPC secara langsung ke modul PFMEA:');
addBullet($mainSection, 'Buka menu Technical Document ➔ QCPC, lalu klik "+ Buat QCPC Baru".', 'Langkah 1:');
addBullet($mainSection, 'Pilih "Sumber Dokumen PFMEA" dari dropdown yang memuat daftar PFMEA Full Approved.', 'Langkah 2:');
addBullet($mainSection, 'Sistem menarik nomor part, nama komponen, customer, model, serta seluruh tahapan proses manufaktur dan failure mode yang memiliki tingkat risiko kritis.', 'Langkah 3:');
addBullet($mainSection, 'Engineer QA cukup melengkapi parameter inspeksi spesifik: nama alat ukur, toleransi angka (spesifikasi), ukuran sampel, frekuensi cek, dan reaction plan.', 'Langkah 4:');
addBullet($mainSection, 'Tersedia pula fitur Import Excel QCPC untuk pembaruan data secara massal menggunakan template standar.', 'Alternatif Import:');

addHeading2($mainSection, '5.3 Struktur Parameter Lembar Kendali Mutu');
addParagraph($mainSection, 'Tiap baris pemeriksaan pada dokumen QCPC memuat elemen-elemen kendali mutu:');

$qcpcHeaders = ['Parameter Kendali', 'Deskripsi & Fungsi Kolom', 'Contoh Nilai Pengisian'];
$qcpcData = [
    [['text' => 'Process Step / Machine', 'bold' => true], 'Nomor dan nama tahapan operasi beserta mesin atau jig yang digunakan.', 'OP 40 - Sealing Robot Hotmelt / Jig Seal #02'],
    [['text' => 'Product Characteristic', 'bold' => true], 'Fitur fisik atau optik dari part yang harus diperiksa.', 'Kerapatan lem sealer keliling housing & lens'],
    [['text' => 'Process Characteristic', 'bold' => true], 'Parameter setelan mesin yang wajib dijaga konstan.', 'Temperatur nozzle 185°C ± 5°C, Tekanan 4.5 Bar'],
    [['text' => 'Special Class (SC/CC)', 'bold' => true], 'Simbol klasifikasi karakteristik khusus keselamatan atau regulasi.', 'Simbol Segitiga (Safety) atau Lingkaran (Fit/Function)'],
    [['text' => 'Specification / Tolerance', 'bold' => true], 'Batas toleransi dimensi atau kriteria visual yang diizinkan.', 'Lebar sealer 3.0 mm ± 0.5 mm, Tidak ada bubble'],
    [['text' => 'Measurement Device', 'bold' => true], 'Peralatan ukur atau metode visual yang digunakan penguji.', 'Pin Gauge / Caliper Digital / Uji Tekan Kebocoran'],
    [['text' => 'Sample Size & Frequency', 'bold' => true], 'Jumlah sampel yang diambil dan interval waktu pemeriksaan.', '5 pcs setiap awal shift & setiap 2 jam sekali'],
    [['text' => 'Control Method', 'bold' => true], 'Mekanisme pengendalian di lini.', 'X-R Control Chart / Checksheet Harian QC'],
    [['text' => 'Reaction Plan', 'bold' => true], 'Tindakan darurat operator jika menemukan hasil di luar spesifikasi.', 'Stop line, karantina lot terakhir, lapor Leader QC'],
];
createStyledTable($mainSection, $qcpcHeaders, $qcpcData, [2400, 4200, 3000]);

addHeading2($mainSection, '5.4 Alur Persetujuan 2-Step QCPC');
addParagraph($mainSection, 'Setelah draf lembar kendali QCPC selesai disusun:');
addBullet($mainSection, 'Section Head QA (Teguh Nur Tolib) memverifikasi kelayakan alat ukur, keterandalan metode inspeksi, dan kepatuhan terhadap standar mutu pelanggan. Mengklik tombol "Approve Step 1".', 'Step 1 (Check / SPV QA):');
addBullet($mainSection, 'Dept Head QA (Agung Budiyanto) memberikan pengesahan final manajemen mutu. Mengklik tombol "Final Approve". Dokumen berstatus Approved.', 'Step 2 (Final Approval Dept Head QA):');

addHeading2($mainSection, '5.5 Pencetakan Lembar Kendali Lantai Pabrik (Shopfloor PDF)');
addParagraph($mainSection, 'Dokumen QCPC yang telah Full Approved dapat diunduh dalam format PDF landscape ber-KOP resmi. Dokumen ini dicetak dan ditempatkan pada stasiun kerja lini produksi sebagai lembar instruksi kerja resmi (Controlled Shopfloor Quality Sheet).');

$mainSection->addPageBreak();

// ==========================================
// 9. BAB VI: PANDUAN MODUL CLAIM PICA
// ==========================================
addHeading1($mainSection, 'BAB VI: PANDUAN MODUL CLAIM PICA');

addHeading2($mainSection, '6.1 Gambaran Umum Modul Claim PICA');
addParagraph($mainSection, 'Modul PICA (Problem Identification & Corrective Action) digunakan oleh Departemen Quality Assurance (QA Claim Division) untuk menangani keluhan, komplain, atau temuan ketidaksesuaian mutu dari pelanggan (OEM Customer). Sistem mengadopsi standar penyelesaian masalah otomotif global dengan metode 5-Why Analysis dan Diagram Tulang Ikan (Fishbone 4M1E).');

addHeading2($mainSection, '6.2 Registrasi Kasus Klaim Baru');
addParagraph($mainSection, 'Saat menerima notifikasi klaim mutu dari customer:');
addBullet($mainSection, 'Klik menu Claim ➔ PICA pada bilah sisi, lalu klik tombol "+ Input Kasus Klaim Baru".', 'Langkah 1:');
addBullet($mainSection, 'Isi formulir Registrasi Klaim: Pilih Customer (misal: PT Astra Daihatsu Motor), Part Name, Part Number, Tanggal Ditemukan Klaim, Nomor Lot Produksi, Jumlah Part Cacat (Defect Qty), dan Kategori Masalah.', 'Langkah 2:');
addBullet($mainSection, 'Uraikan "Problem Description": Jelaskan secara objektif fenomena cacat yang ditemukan (contoh: "Ditemukan embun air di dalam housing lampu belakang pada saat uji semprot air bertekanan").', 'Langkah 3:');
addBullet($mainSection, 'Unggah Foto Bukti Awal (Initial Defect Photo) pada kolom upload bukti.', 'Langkah 4:');
addBullet($mainSection, 'Klik "Simpan Kasus Klaim". Sistem akan menerbitkan Nomor Registrasi PICA unik (contoh: PICA-QA-2026-089).', 'Langkah 5:');

addHeading2($mainSection, '6.3 Investigasi Akar Masalah Terstruktur');
addParagraph($mainSection, 'Sistem mewajibkan analisis mendalam dua arah untuk mencegah analisis permukaan:');

addHeading3($mainSection, 'A. Analisis 5-Why (Lima Tingkat Mengapa)');
addParagraph($mainSection, 'Engineer menggali secara berantai dari gejala hingga menemukan akar masalah utama:');
addBullet($mainSection, 'Mengapa lampu kemasukan air? Karena terdapat celah mikro pada garis perekatan lem.', 'Why 1 (Gejala Langsung):');
addBullet($mainSection, 'Mengapa ada celah mikro pada lem? Karena distribusi lem hotmelt tidak merata pada radius sudut lampu.', 'Why 2:');
addBullet($mainSection, 'Mengapa distribusi lem tidak merata? Karena nozzle dispenser robot mengalami penurunan tekanan fluida sesaat.', 'Why 3:');
addBullet($mainSection, 'Mengapa tekanan dispenser turun? Karena filter pemanas lem tersumbat kerak partikel residu.', 'Why 4:');
addBullet($mainSection, 'Mengapa filter tersumbat kerak? (ROOT CAUSE) Karena belum ada jadwal pembersihan preventif berkala untuk filter unit pemanas.', 'Why 5 (Akar Masalah / Root Cause):');

addHeading3($mainSection, 'B. Diagram Fishbone / Ishikawa (4M1E)');
addParagraph($mainSection, 'Sistem menyediakan formulir input klasifikasi faktor penyebab pada 5 kategori:');
addBullet($mainSection, 'Keterampilan operator, kepatuhan SOP perakitan, kelelahan kerja.', 'Faktor Man (Manusia):');
addBullet($mainSection, 'Kondisi mesin robotik, keausan jig, kalibrasi sensor, tekanan udara kompresor.', 'Faktor Machine (Mesin):');
addBullet($mainSection, 'Kualitas bahan baku lem, kontaminasi resin bijih plastik dari supplier.', 'Faktor Material (Bahan Baku):');
addBullet($mainSection, 'Instruksi kerja pengeleman, kecepatan pergerakan arm robot, parameter suhu.', 'Faktor Method (Metode):');
addBullet($mainSection, 'Suhu kelembaban area perakitan, debu udara di ruang assembling.', 'Faktor Environment (Lingkungan):');

addHeading2($mainSection, '6.4 Perumusan Tindakan Penanganan Mutu (ICA & PCA)');
addParagraph($mainSection, 'Sistem memisahkan tindakan penanganan menjadi dua fase mutlak:');

$actionHeaders = ['Fase Tindakan', 'Tujuan Tindakan Mutu', 'Contoh Aksi Konkret', 'Batas Waktu Target'];
$actionData = [
    [['text' => 'ICA (Interim Corrective Action)', 'bold' => true], 'Tindakan penahanan darurat dalam 24 jam pertama untuk menghentikan pengiriman part cacat ke customer.', 'Sortir 100% stok di gudang dan customer plant. Terapkan double checking visual manual.', '1 x 24 Jam sejak klaim diterima'],
    [['text' => 'PCA (Permanent Corrective Action)', 'bold' => true], 'Tindakan perbaikan permanen untuk mengeliminasi akar masalah (root cause) agar cacat tidak berulang.', 'Pasang sensor otomatis pendeteksi tekanan lem (Poka-Yoke). Tetapkan jadwal PM filter tiap 50 jam.', 'Maksimal 14 hari kerja'],
];
createStyledTable($mainSection, $actionHeaders, $actionData, [2200, 2800, 3200, 1400]);

addHeading2($mainSection, '6.5 Penugasan Action PIC & Unggah Bukti Implementasi');
addParagraph($mainSection, 'Tiap butir tindakan perbaikan wajib ditugaskan kepada personil penanggung jawab (Action PIC) lengkap dengan batas target tanggal penyelesaian (Target Date). Setelah tindakan dilaksanakan, PIC wajib mengunggah berkas bukti implementasi (foto Before vs After, laporan uji laboratorium, atau lembar kalibrasi) ke sistem melalui tombol "Upload Bukti Tindakan".');

addHeading2($mainSection, '6.6 Alur Persetujuan 3-Step PICA');
addParagraph($mainSection, 'Setelah analisis dan tindakan perbaikan lengkap, dokumen diajukan ke alur pengesahan 3 tingkat:');
addBullet($mainSection, 'SPV QA Claim (Maulana Ahve Yunas) memeriksa kelogisan analisis 5-Why, kelengkapan pemilahan 4M1E, dan bukti tindakan penahanan darurat (ICA). Mengklik "Approve Step 1".', 'Step 1 (Check / SPV QA Claim):');
addBullet($mainSection, 'Section Head QA (Teguh Nur Tolib) mengevaluasi efektivitas tindakan permanen (PCA) dan hasil uji verifikasi kebocoran. Mengklik "Approve Step 2".', 'Step 2 (Review / Sec Head QA):');
addBullet($mainSection, 'Dept Head QA (Agung Budiyanto) memberikan persetujuan final penutupan kasus klaim mutu (Close Case). Mengklik "Final Approve". Dokumen PICA berstatus Approved.', 'Step 3 (Final Approval / Dept Head QA):');

addHeading2($mainSection, '6.7 Mekanisme Closed-Loop Feedback ke PFMEA & DFMEA');
addParagraph($mainSection, 'Keunggulan utama sistem ini adalah integrasi umpan balik tertutup (Closed-Loop Quality Feedback):');
addBullet($mainSection, 'Sistem secara otomatis menandai stasiun kerja dan failure mode terkait pada database PFMEA.', 'Pemicu Revisi Otomatis:');
addBullet($mainSection, 'Sistem mengirimkan notifikasi kepada Process Engineer (Hadiid P.) dan Design Engineer (Andreas A.) bahwa kasus klaim telah ditutup dan mewajibkan peninjauan ulang angka evaluasi risiko.', 'Notifikasi Review:');
addBullet($mainSection, 'Engineer membuka dokumen PFMEA, menaikkan nilai Occurrence atau Detection pada proses terkait, menambahkan tindakan pencegahan baru hasil PCA, dan menghitung ulang Action Priority. Hal ini menjamin pengalaman kegagalan menjadi pembelajaran institusional (lessons learned) yang mencegah cacat berulang selamanya.', 'Pembaruan Dokumen:');

$mainSection->addPageBreak();

// ==========================================
// 10. BAB VII: MANAJEMEN DATA MASTER
// ==========================================
addHeading1($mainSection, 'BAB VII: MANAJEMEN DATA MASTER & ADMINISTRASI');

addHeading2($mainSection, '7.1 Kelola Master Customer');
addParagraph($mainSection, 'Menu Manage Data ➔ Master Customer digunakan untuk mengelola data pabrikan otomotif rekanan PT Astra Juoku Indonesia. Pengguna berwenang (Admin dan QA Claim) dapat:');
addBullet($mainSection, 'Melihat daftar seluruh customer aktif dengan kolom: Kode Customer, Nama Perusahaan, Alamat Plant, PIC Customer, Nomor Telepon, dan Email.', 'Daftar Customer:');
addBullet($mainSection, 'Menambah data customer baru melalui tombol "+ Tambah Customer".', 'Tambah Customer:');
addBullet($mainSection, 'Mengubah data kontak atau menonaktifkan data customer yang sudah tidak bermitra.', 'Edit / Hapus:');

addHeading2($mainSection, '7.2 Kelola Master Part & Komponen');
addParagraph($mainSection, 'Menu Manage Data ➔ Master Part memuat katalog seluruh part dan perakitan lampu yang diproduksi pabrik:');
addBullet($mainSection, 'Berisi Part Number resmi (contoh: 81550-BZ120), Part Name (contoh: Lamp Assy, Rear Combination, RH), Model Kendaraan (contoh: D26A, D03B, Avanza, Xenia), Kategori Part, dan Customer pemilik proyek.', 'Informasi Part:');
addBullet($mainSection, 'Data part ini menjadi referensi tunggal (single source of truth) saat pengguna membuat dokumen DFMEA, PFMEA, QCPC, maupun registrasi klaim PICA, sehingga mencegah inkonsistensi penamaan.', 'Relasi Master:');

addHeading2($mainSection, '7.3 Kelola Kategori Klaim');
addParagraph($mainSection, 'Digunakan untuk mengelompokkan jenis ketidaksesuaian mutu (contoh: Cacat Visual, Cacat Dimensi, Cacat Fungsi Kelistrikan, Cacat Kebocoran Air, Cacat Kemasan/Handling). Kategori ini memudahkan visualisasi diagram pareto pada dashboard monitoring mutu.');

$mainSection->addPageBreak();

// ==========================================
// 11. BAB VIII: SISTEM NOTIFIKASI EMAIL & DEEP LINKING
// ==========================================
addHeading1($mainSection, 'BAB VIII: SISTEM NOTIFIKASI EMAIL & DEEP LINKING');

addHeading2($mainSection, '8.1 Alur Notifikasi Persetujuan Berantai');
addParagraph($mainSection, 'Sistem dilengkapi mesin notifikasi email otomatis berbasis event-driven architecture yang bekerja secara real-time tanpa penundaan:');
addBullet($mainSection, 'Sistem mengirimkan email otomatis ke Approver Step 1 lengkap dengan ringkasan nama part, nomor dokumen, dan inisiator.', 'Saat Inisiator Submit:');
addBullet($mainSection, 'Saat Approver Step 1 mengklik Approve, sistem secara instan mengirimkan email ke Approver Step 2, demikian seterusnya hingga Step 6 pada PFMEA.', 'Estafet Berantai:');
addBullet($mainSection, 'Ketika Dept Head melakukan persetujuan akhir, sistem mengirimkan email konfirmasi ke inisiator pembuat dokumen bahwa dokumen telah resmi disahkan dan berstatus "Full Approved".', 'Notifikasi Final Approved:');
addBullet($mainSection, 'Bila salah satu approver mengklik Reject, email penolakan beserta alasan perbaikan dikirimkan langsung ke inisiator.', 'Notifikasi Penolakan:');

addHeading2($mainSection, '8.2 Fitur Keamanan Signed Route Auto-Login (Deep Linking)');
addParagraph($mainSection, 'Untuk mempercepat waktu respon pimpinan dan approver yang sedang bertugas di luar meja kerja:');
addBullet($mainSection, 'Setiap email notifikasi dilengkapi tombol "Tinjau Dokumen Sekarang" yang menggunakan tautan Signed Route.', 'URL Kriptografis:');
addBullet($mainSection, 'Tautan tersebut memuat tanda tangan HMAC-SHA256 berbatas waktu (time-limited expiry token) yang divalidasi oleh framework Laravel.', 'Keamanan Tinggi:');
addBullet($mainSection, 'Ketika approver mengklik tombol pada email di perangkat HP atau laptop, sistem secara otomatis mengotentikasi identitas approver dan langsung membuka halaman detail dokumen yang membutuhkan persetujuan tanpa perlu login ulang.', 'Pengalaman Satu Klik:');

addHeading2($mainSection, '8.3 Notifikasi Lintas Departemen (Hulu ke Hilir)');
addParagraph($mainSection, 'Sistem menghubungkan komunikasi antar departemen secara otomatis:');
addBullet($mainSection, 'Saat DFMEA Full Approved ➔ Sistem mengirimkan email notifikasi ke Process Engineer (Mas Hadiid) bahwa data karakteristik khusus desain siap digunakan untuk PFMEA.', 'DFMEA ke PFMEA:');
addBullet($mainSection, 'Saat PFMEA Full Approved ➔ Sistem mengirimkan email notifikasi ke QA APQP Engineer (Mas Ghradika) bahwa parameter proses siap ditarik ke dalam QCPC.', 'PFMEA ke QCPC:');

addHeading2($mainSection, '8.4 Filter Anti-Spam Pengguna Administratif');
addParagraph($mainSection, 'Sistem memiliki logika penyaringan khusus untuk akun superadmin (ajisatu) saat melakukan pemeliharaan data berkala agar tidak memicu pengiriman email redundant ke diri sendiri (self-loop notification prevention).');

$mainSection->addPageBreak();

// ==========================================
// 12. BAB IX: PANDUAN PEMECAHAN MASALAH (FAQ)
// ==========================================
addHeading1($mainSection, 'BAB IX: PANDUAN PEMECAHAN MASALAH & FAQ');

addHeading2($mainSection, '9.1 Kendala Login & Autentikasi');
$faq1Headers = ['Permasalahan / Error', 'Kemungkinan Penyebab', 'Solusi Pemecahan Praktis'];
$faq1Data = [
    [['text' => 'Gagal SSO dari Portal Utama', 'bold' => true], 'Token sesi pada Portal Utama kedaluwarsa atau koneksi API port 8000 ke 8001 terputus.', 'Muat ulang (refresh) Portal Utama, lakukan logout lalu login ulang di Portal Utama, kemudian klik kembali menu Document Management.'],
    [['text' => 'Pesan "User not found"', 'bold' => true], 'NPK atau Username belum terdaftar pada database sinkronisasi sub-portal.', 'Hubungi Tim IT Internal (Admin Portal) untuk melakukan pemetaan akun dan role Spatie pada database sub_websites.'],
    [['text' => 'Lupa Kata Sandi Akun Mandiri', 'bold' => true], 'Pengguna lupa password form login lokal.', 'Gunakan fitur "Forgot Password" pada halaman login atau hubungi Administrator IT untuk mereset password ke standar.'],
];
createStyledTable($mainSection, $faq1Headers, $faq1Data, [2400, 3200, 4000]);

addHeading2($mainSection, '9.2 Kendala Unggah & Impor File Excel');
$faq2Headers = ['Permasalahan / Error', 'Kemungkinan Penyebab', 'Solusi Pemecahan Praktis'];
$faq2Data = [
    [['text' => 'Pesan "Ukuran file melebihi 15MB"', 'bold' => true], 'File spreadsheet memuat gambar resolusi tinggi atau data berlebih.', 'Hapus gambar yang tidak perlu dari file Excel atau simpan ulang dengan format .xlsx terkompresi. Batas maksimal sistem adalah 15 Megabytes.'],
    [['text' => 'Error "Format kolom tidak sesuai"', 'bold' => true], 'Susunan header kolom pada file yang diunggah diubah atau tidak sesuai template.', 'Gunakan selalu template resmi yang diunduh dari menu "Download Template Excel". Jangan mengubah nama atau urutan kolom baris judul.'],
    [['text' => 'Nilai S/O/D tidak terhitung', 'bold' => true], 'Kolom Severity, Occurrence, atau Detection diisi huruf atau teks non-angka.', 'Pastikan kolom penilaian risiko hanya diisi angka bulat antara 1 sampai 10. Jangan mencantumkan spasi atau tanda baca.'],
];
createStyledTable($mainSection, $faq2Headers, $faq2Data, [2400, 3200, 4000]);

addHeading2($mainSection, '9.3 Kendala Pencetakan & Unduh Dokumen');
$faq3Headers = ['Permasalahan / Error', 'Kemungkinan Penyebab', 'Solusi Pemecahan Praktis'];
$faq3Data = [
    [['text' => 'Tombol Cetak PDF Tidak Muncul / Nonaktif', 'bold' => true], 'Dokumen masih berstatus Draft, Sedang Ditinjau, atau sedang dalam tahap revisi aktif.', 'Sesuai regulasi sistem mutu, salinan resmi PDF hanya dapat diterbitkan untuk dokumen yang telah berstatus "Full Approved". Selesaikan siklus approval terlebih dahulu.'],
    [['text' => 'Gagal Mengunduh File Excel Master', 'bold' => true], 'Pengguna tidak memiliki wewenang sebagai Pembuat Dokumen (Creator) atau Admin.', 'Sistem menerapkan kebijakan keamanan ketat di mana file formula Excel hanya boleh diunduh oleh Creator resmi dan Superadmin guna mencegah kebocoran formula.'],
    [['text' => 'Tanda Tangan Approver Belum Lengkap', 'bold' => true], 'Salah satu approver pada alur bertingkat belum melakukan klik approve.', 'Buka panel "Approval History" pada halaman dokumen untuk melihat pejabat mana yang belum memberikan persetujuan, lalu kirimkan pesan pengingat.'],
];
createStyledTable($mainSection, $faq3Headers, $faq3Data, [2400, 3200, 4000]);

addHeading2($mainSection, '9.4 Kontak Dukungan Teknis & Layanan Bantuan');
addParagraph($mainSection, 'Jika Anda menemukan kendala teknis sistem atau membutuhkan penyesuaian hak akses departemen, silakan hubungi kontak dukungan berikut:');
addBullet($mainSection, 'Email: it.support@astra-juoku.co.id | Ext: 140 / 142 (Gedung IT Kantor Pusat Lantai 2).', 'Helpdesk IT & System Developer:');
addBullet($mainSection, 'Email: qa.system@astra-juoku.co.id | Ext: 210 (Ruang QA Plant Karawang).', 'Koordinator Manajemen Mutu (QA APQP):');
addBullet($mainSection, 'Email: peme.fmea@astra-juoku.co.id | Ext: 305 (Ruang Engineering Plant Karawang).', 'Koordinator Standarisasi Proses (PEME):');

$mainSection->addPageBreak();

// ==========================================
// 13. LAMPIRAN (APPENDIX)
// ==========================================
addHeading1($mainSection, 'LAMPIRAN I: MATRIKS PENILAIAN RISIKO AIAG-VDA');

addHeading2($mainSection, 'A. Kriteria Bobot Nilai Severity (Keparahan Dampak)');
$sevHeaders = ['Rating (S)', 'Dampak pada Produk / Fungsi Komponen', 'Dampak pada Pengguna / Keselamatan'];
$sevData = [
    ['10', 'Kegagalan memicu bahaya keselamatan fatal tanpa ada peringatan awal.', 'Melanggar peraturan keselamatan berkendara pemerintah tanpa peringatan.'],
    ['9', 'Kegagalan memicu bahaya keselamatan fatal dengan adanya tanda peringatan.', 'Melanggar peraturan keselamatan berkendara pemerintah dengan peringatan.'],
    ['8', 'Kehilangan fungsi utama lampu (contoh: Lampu utama / Headlamp mati total).', 'Pelanggan sangat tidak puas, kendaraan tidak dapat beroperasi di malam hari.'],
    ['7', 'Penurunan kinerja fungsi utama (contoh: Intensitas cahaya redup di bawah standar).', 'Pelanggan merasa terganggu secara signifikan.'],
    ['6', 'Kehilangan fungsi sekunder (contoh: Lampu DRL atau lampu plat nomor mati).', 'Pelanggan merasa tidak nyaman.'],
    ['5', 'Penurunan kinerja fungsi sekunder (contoh: Cahaya DRL berkedip sesekali).', 'Pelanggan menyadari adanya cacat pada sistem.'],
    ['4', 'Cacat estetika tingkat sedang (contoh: Goresan halus pada permukaan luar mika lens).', 'Sebagian besar pelanggan menyadari cacat visual.'],
    ['3', 'Cacat estetika tingkat ringan (contoh: Warna housing sedikit tidak rata di area tertutup).', 'Pelanggan yang teliti menyadari cacat visual.'],
    ['2', 'Cacat sangat kecil yang tidak disadari pelanggan umum.', 'Hanya teknisi ahli yang menyadari ketidaksempurnaan.'],
    ['1', 'Tidak ada dampak yang terdeteksi pada fungsi maupun estetika.', 'Tidak ada dampak sama sekali.'],
];
createStyledTable($mainSection, $sevHeaders, $sevData, [1200, 4400, 4000]);

addHeading2($mainSection, 'B. Kriteria Bobot Nilai Occurrence (Kemungkinan Kejadian)');
$occHeaders = ['Rating (O)', 'Tingkat Kejadian (PPM / Frekuensi)', 'Prediksi Pencegahan Proses'];
$occData = [
    ['10', 'Sangat Tinggi (≥ 100.000 PPM / ≥ 1 dari 10)', 'Belum ada kontrol pencegahan sama sekali.'],
    ['8 - 9', 'Tinggi (20.000 s/d 50.000 PPM)', 'Kontrol pencegahan saat ini kurang efektif.'],
    ['6 - 7', 'Sedang (2.000 s/d 10.000 PPM)', 'Kontrol proses menggunakan parameter manual.'],
    ['4 - 5', 'Rendah (200 s/d 1.000 PPM)', 'Proses dilengkapi kontrol statistik & alarm parameter.'],
    ['2 - 3', 'Sangat Rendah (10 s/d 100 PPM)', 'Proses terotomatisasi dengan desain mistake-proofing.'],
    ['1', 'Hampir Mustahil (< 1 PPM / Zero Defect)', 'Pencegahan berbasis desain fisik absolut (Poka-Yoke).'],
];
createStyledTable($mainSection, $occHeaders, $occData, [1400, 4200, 4000]);

addHeading2($mainSection, 'C. Kriteria Bobot Nilai Detection (Kemampuan Deteksi)');
$detHeaders = ['Rating (D)', 'Kemampuan Alat / Metode Deteksi', 'Metode Deteksi yang Digunakan'];
$detData = [
    ['10', 'Mutlak Tidak Terdeteksi', 'Tidak ada pemeriksaan / alat tidak mampu mendeteksi cacat.'],
    ['8 - 9', 'Sangat Buruk / Acak', 'Hanya pemeriksaan visual sampel acak oleh operator.'],
    ['6 - 7', 'Sedang', 'Pemeriksaan atribut ganda atau uji fungsi di akhir lini.'],
    ['4 - 5', 'Baik', 'Deteksi otomatis in-line pada stasiun kerja terkait.'],
    ['2 - 3', 'Sangat Baik', 'Sensor pintar / kamera vision otomatis dengan auto-eject.'],
    ['1', 'Deteksi Sempurna', 'Pencegahan otomatis part cacat tidak dapat keluar dari jig.'],
];
createStyledTable($mainSection, $detHeaders, $detData, [1400, 4200, 4000]);

addHeading1($mainSection, 'LAMPIRAN II: STANDAR PENOMORAN DOKUMEN & REVISI');
addParagraph($mainSection, 'Seluruh dokumen teknis di PT Astra Juoku Indonesia mengikuti konvensi penomoran baku:');
addBullet($mainSection, 'DFMEA-[Tahun]-[Kode Proyek/Customer]-[Nomor Urut] (Contoh: DFMEA-2026-ADM-001).', 'Format Dokumen DFMEA:');
addBullet($mainSection, 'PFMEA-[Tahun]-[Kode Part/Lini]-[Nomor Urut] (Contoh: PFMEA-2026-ASSY-042).', 'Format Dokumen PFMEA:');
addBullet($mainSection, 'QCPC-[Tahun]-[Kode Part]-[Nomor Urut] (Contoh: QCPC-2026-HL-018).', 'Format Dokumen QCPC:');
addBullet($mainSection, 'PICA-[Tahun]-[Bulan]-[Nomor Urut Kasus] (Contoh: PICA-2026-10-093).', 'Format Dokumen PICA:');
addBullet($mainSection, 'Rilis Baru = "No Rev (Original Release)" | Revisi Berikutnya = "Rev. 01", "Rev. 02", "Rev. 03", dst. Sistem telah meniadakan opsi "Rev. 00" agar penomoran konsisten dan tidak ambigu.', 'Konvensi Revisi:');

addHeading1($mainSection, 'LAMPIRAN III: DAFTAR AKUN PENGUJIAN & KREDENSIAL RESMI');
addParagraph($mainSection, 'Untuk keperluan simulasi, pelatihan internal, dan pengujian alur persetujuan, seluruh akun di bawah ini telah dikonfigurasi dengan kata sandi bawaan: password');

$accHeaders = ['Nama Lengkap Pengguna', 'Username Login', 'NPK', 'Peran Otorisasi Utama', 'Akses Modul'];
$accData = [
    ['Andreas Adhi Purnawan', 'andreas.a', '0178', 'DFMEA Creator', 'DFMEA'],
    ['M. Ridwan', 'ridwan.m', '0137', 'DFMEA Creator & Step 1 Approver', 'DFMEA'],
    ['Antony', 'antony', '0002', 'Dept Head PE (Final Approver)', 'DFMEA'],
    ['Hadiid Putra Lokananta', 'hadiid.p', '0833', 'PFMEA Creator Utama', 'PFMEA'],
    ['Dedy Sukma Saputra', 'dedy.s', '0139', 'CFT Step 1 Checker (PEME)', 'PFMEA'],
    ['Jakaria', 'jakaria', '0807', 'CFT Step 2 Reviewer (Produksi)', 'PFMEA'],
    ['Riky Sutriadi Putra', 'riky.s', '0347', 'CFT Step 3 Reviewer (PPIC)', 'PFMEA'],
    ['Teguh Nur Tolib', 'teguh.n', '0299', 'CFT Step 4 QA / Step 1 QCPC / Step 2 PICA', 'PFMEA, QCPC, PICA'],
    ['Ridwan Syarif', 'ridwan.s', '0320', 'CFT Step 5 Reviewer (PE)', 'PFMEA'],
    ['Irfina Febianti', 'irfina.f', '0060', 'Dept Head PEME (Final Approver CFT)', 'PFMEA'],
    ['Ghradika Asmara', 'ghradika.a', '0478', 'QCPC Creator', 'QCPC'],
    ['M. Andika', 'm.andika', '0512', 'QCPC Creator', 'QCPC'],
    ['Agung Budiyanto', 'agung.b', '0012', 'Dept Head QA (Final Approver)', 'QCPC & Claim PICA'],
    ['Kurniawan Sandi', 'kurniawan.s', '0389', 'Claim PICA Creator', 'Claim PICA'],
    ['Juju Juhana', 'juju.j', '0411', 'Claim PICA Creator', 'Claim PICA'],
    ['Maulana Ahve Yunas', 'maulana.a', '0501', 'SPV QA Claim (Step 1 Approver)', 'Claim PICA'],
    ['Admin Portal AJI', 'ajisatu', '0001', 'Superadministrator (Full Access)', 'Seluruh Sistem'],
];
createStyledTable($mainSection, $accHeaders, $accData, [2400, 1400, 1000, 2800, 2000]);

// Simpan Dokumen ke beberapa lokasi agar pengguna dapat mengaksesnya di dalam maupun di luar folder
$targetPaths = [
    __DIR__ . '/BUKU_PANDUAN_PENGGUNA_SISTEM_MUTU_PFMEA_AJI.docx',
    __DIR__ . '/BUKU_PANDUAN_PFMEA.docx',
    dirname(__DIR__) . '/BUKU_PANDUAN_PENGGUNA_SISTEM_MUTU_PFMEA_AJI.docx',
    dirname(__DIR__) . '/BUKU_PANDUAN_PFMEA.docx',
];

$objWriter = IOFactory::createWriter($phpWord, 'Word2007');

foreach ($targetPaths as $path) {
    echo "Menyimpan ke: $path ...\n";
    $objWriter->save($path);
    if (file_exists($path)) {
        echo " - OK (" . round(filesize($path) / 1024, 2) . " KB)\n";
    } else {
        echo " - GAGAL menyimpan ke $path\n";
    }
}
echo "SELESAI! Seluruh berkas telah disinkronkan.\n";

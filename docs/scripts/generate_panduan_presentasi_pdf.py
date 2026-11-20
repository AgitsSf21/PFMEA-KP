import os
import shutil
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import cm, mm
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, HRFlowable
)
from reportlab.pdfgen import canvas

def create_one_page_guide_pdf(output_filename):
    # Setup document with optimized 0.8 cm top/bottom margins to fit everything strictly in 1 page
    doc = SimpleDocTemplate(
        output_filename,
        pagesize=A4,
        leftMargin=1.0 * cm,
        rightMargin=1.0 * cm,
        topMargin=0.8 * cm,
        bottomMargin=0.8 * cm
    )

    styles = getSampleStyleSheet()

    # Color Palette - Professional Corporate Navy & Teal
    c_primary = colors.HexColor("#1E3A8A")     # Navy Deep
    c_secondary = colors.HexColor("#0D9488")   # Teal
    c_dark = colors.HexColor("#0F172A")        # Slate 900
    c_gray_bg = colors.HexColor("#F8FAFC")     # Slate 50
    c_border = colors.HexColor("#CBD5E1")      # Slate 300
    c_box_blue = colors.HexColor("#EFF6FF")    # Blue 50
    c_box_green = colors.HexColor("#F0FDF4")   # Green 50
    c_box_amber = colors.HexColor("#FEF3C7")   # Amber 50
    c_box_red = colors.HexColor("#FEF2F2")     # Red 50

    # Typography Styles
    title_style = ParagraphStyle(
        'DocTitle',
        parent=styles['Heading1'],
        fontName='Helvetica-Bold',
        fontSize=12.5,
        leading=15,
        textColor=c_primary,
        alignment=1,
        spaceAfter=1
    )

    subtitle_style = ParagraphStyle(
        'DocSubtitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=8.2,
        leading=10.5,
        textColor=c_secondary,
        alignment=1,
        spaceAfter=4
    )

    sec_title = ParagraphStyle(
        'SecTitle',
        parent=styles['Heading2'],
        fontName='Helvetica-Bold',
        fontSize=8.8,
        leading=11.5,
        textColor=c_primary,
        spaceBefore=3,
        spaceAfter=2
    )

    body_style = ParagraphStyle(
        'BodyStyle',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=7.2,
        leading=9.5,
        textColor=c_dark
    )

    table_header = ParagraphStyle(
        'TableHeader',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.5,
        leading=9.5,
        textColor=colors.white,
        alignment=1
    )

    table_cell = ParagraphStyle(
        'TableCell',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=6.8,
        leading=8.8,
        textColor=c_dark
    )

    table_cell_bold = ParagraphStyle(
        'TableCellBold',
        parent=table_cell,
        fontName='Helvetica-Bold'
    )

    elements = []

    # =========================================================================
    # HEADER
    # =========================================================================
    elements.append(Paragraph("RINGKASAN ALUR PRESENTASI: TECHNICAL DOCUMENT", title_style))
    elements.append(Paragraph("PT Astra Juoku Indonesia &bull; Modul: DFMEA &rarr; PFMEA &rarr; QCPC (Standar AIAG-VDA)", subtitle_style))
    elements.append(HRFlowable(width="100%", thickness=1.0, color=c_primary, spaceBefore=0, spaceAfter=4))

    # =========================================================================
    # 1. LATAR BELAKANG (SANGAT SIMPLE - 3 POIN UTAMA)
    # =========================================================================
    elements.append(Paragraph("1. Latar Belakang Masalah (To The Point)", sec_title))
    
    lb_data = [
        [
            Paragraph("<b>1. File Excel Tersebar (Silo):</b> Dokumen FMEA disimpan di Excel terpisah tiap departemen. Sulit melacak versi acuan desain terakhir saat membuat proses perakitan.", table_cell),
            Paragraph("<b>2. Format & Acuan Belum Standar:</b> Belum ada sistem yang mengaitkan dokumen desain sebagai acuan resmi bagi proses dan checksheet QC di lini produksi.", table_cell),
            Paragraph("<b>3. Approval Manual & Matriks Baru:</b> Tanda tangan kertas memakan waktu, serta standar baru AIAG-VDA menuntut matriks Action Priority (AP) yang rumit dihitung manual.", table_cell)
        ]
    ]
    lb_table = Table(lb_data, colWidths=[6.3 * cm, 6.4 * cm, 6.3 * cm])
    lb_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), c_box_blue),
        ('BOX', (0,0), (-1,-1), 0.5, colors.HexColor("#93C5FD")),
        ('INNERGRID', (0,0), (-1,-1), 0.5, colors.HexColor("#BFDBFE")),
        ('PADDING', (0,0), (-1,-1), 3.5),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
    ]))
    elements.append(lb_table)
    elements.append(Spacer(1, 3))

    # =========================================================================
    # 2. PRINSIP KERJA SISTEM (DOKUMEN ACUAN)
    # =========================================================================
    rule_box_data = [
        [
            Paragraph("<b>KUNCI UTAMA SISTEM:</b> Bukan auto-sync latar belakang otomatis, melainkan <b>Alur Berbasis Dokumen Acuan (Reference-Driven)</b>. Masing-masing menu memiliki fleksibilitas input via <b>Add Data Manual</b> atau <b>Smart Import Excel</b>, dengan kewajiban merujuk dokumen sebelumnya sebagai acuan mutu resmi.", table_cell)
        ]
    ]
    rule_box = Table(rule_box_data, colWidths=[19.0 * cm])
    rule_box.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), c_box_amber),
        ('BOX', (0,0), (-1,-1), 0.8, colors.HexColor("#F59E0B")),
        ('PADDING', (0,0), (-1,-1), 3),
    ]))
    elements.append(rule_box)
    elements.append(Spacer(1, 3))

    # =========================================================================
    # 3. ALUR SUB-WEB & POINT-POINT SAAT LIVE DEMO
    # =========================================================================
    elements.append(Paragraph("2. Alur Sub-Web Menu Technical Document (Poin-Poin Demo)", sec_title))

    demo_data = [
        [Paragraph("Submenu & Layar", table_header), Paragraph("Fungsi & Peran di Sistem", table_header), Paragraph("Metode Pengisian di Web", table_header), Paragraph("Poin yang Kamu Jelaskan / Tunjukkan", table_header)],
        
        # DFMEA
        [
            Paragraph("<b>1. DFMEA</b><br/>(Design FMEA)", table_cell_bold),
            Paragraph("Analisis potensi kegagalan produk dari sisi rancangan desain komponen.<br/><b>Dept:</b> Product Engineering (PE)", table_cell),
            Paragraph("&bull; <b>Add Manual:</b> Input form/baris di web.<br/>&bull; <b>Import Excel:</b> Unggah spreadsheet template Juoku.", table_cell),
            Paragraph("&bull; Tunjukkan parameter Severity, Cause, & Deteksi Desain.<br/>"
                      "&bull; Tunjukkan tabel <b>Revision History (ECN)</b>.<br/>"
                      "&bull; <i>Tegaskan: DFMEA menjadi dokumen acuan desain resmi bagi PFMEA.</i>", table_cell)
        ],

        # PFMEA
        [
            Paragraph("<b>2. PFMEA</b><br/>(Process FMEA)", table_cell_bold),
            Paragraph("Analisis potensi kegagalan pada tahapan proses manufaktur / perakitan.<br/><b>Dept:</b> Process Engineering (PEME)", table_cell),
            Paragraph("&bull; <b>Rujuk Acuan DFMEA:</b> Pilih dokumen DFMEA terkait.<br/>"
                      "&bull; <b>Add Manual:</b> Input per langkah proses.<br/>"
                      "&bull; <b>Import Excel:</b> Unggah file Excel PFMEA.", table_cell),
            Paragraph("&bull; <i>Tegaskan: Tim proses merujuk DFMEA agar tidak menyimpang dari desain.</i><br/>"
                      "&bull; Tunjukkan auto-kalkulasi <b>Action Priority (AP)</b> (High, Medium, Low).<br/>"
                      "&bull; Tunjukkan matriks <b>Approval CFT</b> (Section, Dept, Div Head).", table_cell)
        ],

        # QCPC
        [
            Paragraph("<b>3. QCPC</b><br/>(QC Process Chart)", table_cell_bold),
            Paragraph("Titik kendali mutu operasional langsung di lantai produksi.<br/><b>Dept:</b> Quality Assurance (QA) & Produksi", table_cell),
            Paragraph("&bull; <b>Rujuk Acuan PFMEA:</b> Menurunkan risiko kritis PFMEA.<br/>"
                      "&bull; <b>Add Manual:</b> Input parameter cek.<br/>"
                      "&bull; <b>Import Excel:</b> Unggah spreadsheet QCPC.", table_cell),
            Paragraph("&bull; <i>Tegaskan: QCPC menerjemahkan risiko PFMEA ke lantai pabrik.</i><br/>"
                      "&bull; Tunjukkan parameter mesin, standar toleransi, alat ukur QC, dan frekuensi pengecekan (per shift/lot).", table_cell)
        ],
    ]

    demo_table = Table(demo_data, colWidths=[2.6 * cm, 4.5 * cm, 4.9 * cm, 7.0 * cm])
    demo_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), c_primary),
        ('BOX', (0,0), (-1,-1), 0.5, c_border),
        ('INNERGRID', (0,0), (-1,-1), 0.5, c_border),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
        ('PADDING', (0,0), (-1,-1), 3),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, c_gray_bg]),
    ]))
    elements.append(demo_table)
    elements.append(Spacer(1, 3))

    # =========================================================================
    # 4. PENJELASAN SOD & PERBEDAAN EVALUASI RISIKO: DFMEA (RPN) vs PFMEA (AP AIAG-VDA)
    # =========================================================================
    elements.append(Paragraph("3. Penjelasan Nilai SOD & Perbedaan Evaluasi Risiko: DFMEA vs PFMEA", sec_title))

    sod_data = [
        [
            # KOLOM KIRI: DEFINISI SOD
            Paragraph("<b>POIN PENILAIAN SOD (Skala 1 - 10):</b><br/>"
                      "&bull; <b>S (Severity / Keparahan):</b> Seberapa fatal dampak kegagalan terhadap fungsi produk atau keselamatan pemakai.<br/>"
                      "  <i>(1 = Tidak berpengaruh &rarr; 10 = Fatal membahayakan keselamatan tanpa peringatan)</i>.<br/>"
                      "&bull; <b>O (Occurrence / Kejadian):</b> Seberapa sering atau seberapa besar kemungkinan penyebab kegagalan tersebut muncul.<br/>"
                      "  <i>(1 = Sangat jarang / proses terbukti stabil &rarr; 10 = Sangat sering / hampir pasti terjadi)</i>.<br/>"
                      "&bull; <b>D (Detection / Deteksi):</b> Kemampuan metode kontrol/alat dalam mendeteksi cacat sebelum sampai ke pelanggan.<br/>"
                      "  <i>(1 = 100% pasti terdeteksi oleh sistem otomatis &rarr; 10 = Mustahil terdeteksi / lolos)</i>.", table_cell),

            # KOLOM KANAN: PERBEDAAN DFMEA (RPN) vs PFMEA (ACTION PRIORITY)
            Paragraph("<b>MENGAPA DFMEA & PFMEA BERBEDA? (RPN vs AP):</b><br/>"
                      "&bull; <b>DFMEA (Desain):</b> Masih mengadopsi kalkulasi <b>RPN (Risk Priority Number = S &times; O &times; D)</b> untuk memprioritaskan penyempurnaan desain komponen (bahan, ketebalan, geometri toleransi).<br/>"
                      "&bull; <b>PFMEA (Proses Manufaktur):</b> Menerapkan standar terbaru <b>AIAG-VDA Action Priority (AP)</b>, BUKAN perkalian RPN.<br/>"
                      "  <b>Kenapa PFMEA Pakai AP?</b> Karena perkalian RPN lama sering kali bias (misal: S=10, O=2, D=2 nilainya 40 dianggap rendah, padahal S=10 menyangkut keselamatan jiwa!). Matriks AP mengutamakan Severity secara objektif.<br/>"
                      "&bull; <b>3 Tingkatan Action Priority (AP) di PFMEA:</b><br/>"
                      "  - <font color='#DC2626'><b>High (H):</b></font> <b>Wajib tindakan korektif mutlak</b> untuk menurunkan risiko.<br/>"
                      "  - <font color='#D97706'><b>Medium (M):</b></font> <b>Disarankan tindakan perbaikan</b> untuk optimasi proses.<br/>"
                      "  - <font color='#16A34A'><b>Low (L):</b></font> Kontrol pencegahan dan deteksi saat ini sudah memadai.", table_cell)
        ]
    ]

    sod_table = Table(sod_data, colWidths=[9.3 * cm, 9.7 * cm])
    sod_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), c_box_green),
        ('BOX', (0,0), (-1,-1), 0.6, colors.HexColor("#86EFAC")),
        ('INNERGRID', (0,0), (-1,-1), 0.5, colors.HexColor("#BBF7D0")),
        ('PADDING', (0,0), (-1,-1), 3.5),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
    ]))
    elements.append(sod_table)

    # Footer note
    elements.append(Spacer(1, 2))
    elements.append(Paragraph("<font size=6 color='#64748B'><i>Dokumen 1 Lembar Praktis (One-Pager Cheat Sheet) &bull; Modul Technical Document PT Astra Juoku Indonesia &bull; Standar AIAG-VDA</i></font>", ParagraphStyle('Foot', parent=body_style, alignment=1)))

    # Build Document
    doc.build(elements)
    print(f"PDF berhasil dibuat: {output_filename}")

if __name__ == '__main__':
    target_path = r"c:\PROJECT_MAGANG\PFMEA\pfmea\PANDUAN_PRESENTASI_TECHNICAL_DOCUMENT_PFMEA.pdf"
    create_one_page_guide_pdf(target_path)

    # Copy juga ke docs/reports dan folder TEMPLAET_SAMPLE
    reports_path = r"c:\PROJECT_MAGANG\PFMEA\pfmea\docs\reports\PANDUAN_PRESENTASI_TECHNICAL_DOCUMENT_PFMEA.pdf"
    shutil.copyfile(target_path, reports_path)

    sample_dir = r"C:\PROJECT_MAGANG\PFMEA\TEMPLAET_SAMPLE"
    shutil.copyfile(target_path, os.path.join(sample_dir, "PANDUAN_PRESENTASI_1_LEMBAR.pdf"))
    shutil.copyfile(target_path, os.path.join(sample_dir, "PANDUAN_PRESENTASI_TECHNICAL_DOCUMENT_PFMEA.pdf"))

    # Workspace copy
    ws_sample_dir = r"c:\PROJECT_MAGANG\PFMEA\pfmea\TEMPLAET_SAMPLE"
    shutil.copyfile(target_path, os.path.join(ws_sample_dir, "PANDUAN_PRESENTASI_1_LEMBAR.pdf"))
    shutil.copyfile(target_path, os.path.join(ws_sample_dir, "PANDUAN_PRESENTASI_TECHNICAL_DOCUMENT_PFMEA.pdf"))

    print("Salinan disinkronkan ke seluruh folder target!")

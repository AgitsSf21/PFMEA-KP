import os
import shutil
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import cm
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak, KeepTogether, HRFlowable
)
from reportlab.pdfgen import canvas

class NumberedCanvas(canvas.Canvas):
    def __init__(self, *args, **kwargs):
        super(NumberedCanvas, self).__init__(*args, **kwargs)
        self._saved_page_states = []

    def showPage(self):
        self._saved_page_states.append(dict(self.__dict__))
        self._startPage()

    def save(self):
        num_pages = len(self._saved_page_states)
        for state in self._saved_page_states:
            self.__dict__.update(state)
            self.draw_page_decorations(num_pages)
            super(NumberedCanvas, self).showPage()
        super(NumberedCanvas, self).save()

    def draw_page_decorations(self, page_count):
        self.saveState()
        self.setFont("Helvetica", 8)
        self.setFillColor(colors.HexColor("#64748B"))
        
        # Header (pages > 1)
        if self._pageNumber > 1:
            self.drawString(2 * cm, 28.4 * cm, "Buku Panduan Glosarium & Istilah Singkatan Sistem Mutu Terintegrasi")
            self.drawRightString(19 * cm, 28.4 * cm, "PT Astra Juoku Indonesia — Standar IATF 16949 / AIAG-VDA")
            self.setStrokeColor(colors.HexColor("#CBD5E1"))
            self.setLineWidth(0.5)
            self.line(2 * cm, 28.2 * cm, 19 * cm, 28.2 * cm)

        # Footer (all pages)
        self.setStrokeColor(colors.HexColor("#CBD5E1"))
        self.setLineWidth(0.5)
        self.line(2 * cm, 1.5 * cm, 19 * cm, 1.5 * cm)
        self.drawString(2 * cm, 1.1 * cm, "Panduan Singkatan Resmi — Dokumentasi Skripsi R&D & Implementasi Sistem Industri")
        self.drawRightString(19 * cm, 1.1 * cm, f"Halaman {self._pageNumber} dari {page_count}")
        self.restoreState()

def create_section_header(title, subtitle=None):
    primary_color = colors.HexColor("#1E3A8A")
    sec_style = ParagraphStyle(
        'SecHeader',
        fontName='Helvetica-Bold',
        fontSize=10,
        leading=13,
        textColor=primary_color,
        spaceBefore=5,
        spaceAfter=2
    )
    elements = [Paragraph(f"<b>{title}</b>", sec_style)]
    if subtitle:
        sub_style = ParagraphStyle(
            'SecSub',
            fontName='Helvetica',
            fontSize=7.6,
            leading=10,
            textColor=colors.HexColor("#475569"),
            spaceAfter=4
        )
        elements.append(Paragraph(subtitle, sub_style))
    return elements

def generate_pdf(output_filename):
    doc = SimpleDocTemplate(
        output_filename,
        pagesize=A4,
        leftMargin=2 * cm,
        rightMargin=2 * cm,
        topMargin=1.8 * cm,
        bottomMargin=1.8 * cm
    )

    styles = getSampleStyleSheet()
    
    # Color palette
    primary_color = colors.HexColor("#1E3A8A")   # Deep Blue
    secondary_color = colors.HexColor("#0D9488") # Teal
    dark_neutral = colors.HexColor("#1E293B")    # Slate 800
    light_bg = colors.HexColor("#F8FAFC")        # Slate 50
    border_color = colors.HexColor("#CBD5E1")    # Slate 300

    title_style = ParagraphStyle(
        'DocTitle',
        parent=styles['Heading1'],
        fontName='Helvetica-Bold',
        fontSize=13,
        leading=16.5,
        textColor=primary_color,
        spaceAfter=3,
        alignment=0
    )
    
    subtitle_style = ParagraphStyle(
        'DocSubtitle',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor("#475569"),
        spaceAfter=0
    )

    table_header = ParagraphStyle(
        'TableHeader',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.8,
        leading=10.5,
        textColor=colors.white
    )

    col_abbr = ParagraphStyle(
        'ColAbbr',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.6,
        leading=9.8,
        textColor=primary_color
    )

    col_full = ParagraphStyle(
        'ColFull',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.3,
        leading=9.5,
        textColor=colors.HexColor("#0F172A")
    )

    col_desc = ParagraphStyle(
        'ColDesc',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=7.2,
        leading=9.5,
        textColor=dark_neutral
    )

    body_style = ParagraphStyle(
        'Body_Custom',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8,
        leading=11.5,
        textColor=dark_neutral
    )

    body_bold = ParagraphStyle(
        'Body_Bold',
        parent=body_style,
        fontName='Helvetica-Bold'
    )

    flow_card_title = ParagraphStyle(
        'FlowCardTitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.2,
        leading=9.2,
        textColor=primary_color,
        alignment=1
    )

    flow_arrow = ParagraphStyle(
        'FlowArrow',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10,
        leading=12,
        textColor=secondary_color,
        alignment=1
    )

    flow_loop_text = ParagraphStyle(
        'FlowLoopText',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=6.8,
        leading=9,
        textColor=primary_color,
        alignment=1
    )

    story = []

    # =========================================================================
    # HALAMAN 1: BANNER, KATEGORI 1 (MODUL MUTU) & DIAGRAM ALUR SIKLUS MUTU
    # =========================================================================
    header_data = [
        [
            Paragraph("BUKU PANDUAN LENGKAP SINGKATAN & ISTILAH SISTEM MUTU OTOMOTIF", title_style),
        ],
        [
            Paragraph("<b>Kamus Glosarium Terpadu:</b> DFMEA - PFMEA - QCPC - PICA & Standar IATF 16949 / AIAG-VDA pada PT Astra Juoku Indonesia", subtitle_style)
        ]
    ]
    header_table = Table(header_data, colWidths=[17 * cm])
    header_table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), light_bg),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#CBD5E1")),
        ('PADDING', (0, 0), (-1, -1), 6),
        ('BOTTOMPADDING', (0, 1), (-1, 1), 5),
    ]))
    story.append(header_table)
    story.append(Spacer(1, 5))

    # Info Overview Box
    overview_data = [
        [
            Paragraph("<b>PANDUAN PEMBACA / DOSEN PENGUJI:</b> Dokumen ini merangkum seluruh singkatan teknis, standar industri manufaktur otomotif, singkatan departemen, formula matriks risiko, dan istilah komputasi yang diimplementasikan pada sistem berbasis R&D ini.", body_style)
        ]
    ]
    t_over = Table(overview_data, colWidths=[17 * cm])
    t_over.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor("#EFF6FF")),
        ('BOX', (0, 0), (-1, -1), 0.8, colors.HexColor("#93C5FD")),
        ('PADDING', (0, 0), (-1, -1), 4.5),
    ]))
    story.append(t_over)
    story.append(Spacer(1, 5))

    # KATEGORI 1: 4 PILAR MODUL SISTEM MUTU TERINTEGRASI
    story.extend(create_section_header("1. Empat Pilar Modul Utama Sistem Mutu (Core Quality Modules)", "Siklus terintegrasi manajemen mutu hulu-ke-hilir dari perancangan desain hingga mitigasi insiden klaim."))
    
    cat1_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Definisi & Peran Praktis dalam Sistem Manufaktur", table_header)
        ],
        [
            Paragraph("<b>FMEA</b>", col_abbr),
            Paragraph("Failure Mode and Effects Analysis<br/><i>(Analisis Moda Kegagalan dan Efek)</i>", col_full),
            Paragraph("Metodologi sistematis untuk mengidentifikasi potensi kegagalan fungsi, menganalisis akar penyebab, mengevaluasi dampak keparahan, dan menentukan prioritas tindakan pencegahan.", col_desc)
        ],
        [
            Paragraph("<b>DFMEA</b>", col_abbr),
            Paragraph("Design Failure Mode and Effects Analysis<br/><i>(FMEA Desain Komponen Produk)</i>", col_full),
            Paragraph("Pilar ke-1: Analisis risiko kegagalan fungsi pada tahap perancangan desain produk sebelum perkakas (<i>tooling/mold</i>) dibuat. Dikelola oleh departemen <b>Product Engineering (PE)</b>.", col_desc)
        ],
        [
            Paragraph("<b>PFMEA</b>", col_abbr),
            Paragraph("Process Failure Mode and Effects Analysis<br/><i>(FMEA Proses Manufaktur & Perakitan)</i>", col_full),
            Paragraph("Pilar ke-2: Analisis risiko kegagalan pada lini manufaktur perakitan (Machine, Man, Method, Material). Dikelola oleh <b>PEME</b> bersama tim lintas fungsi (<b>CFT</b>).", col_desc)
        ],
        [
            Paragraph("<b>QCPC</b>", col_abbr),
            Paragraph("Quality Control Process Chart<br/><i>(Lembar Rencana Kendali Proses / Control Plan)</i>", col_full),
            Paragraph("Pilar ke-3: Transformasi parameter kritis dari PFMEA ke lembar instruksi kendali mutu harian operator di lantai produksi (metode inspeksi, mesin, alat ukur, frekuensi sampling).", col_desc)
        ],
        [
            Paragraph("<b>PICA</b>", col_abbr),
            Paragraph("Problem Identification and Corrective Action<br/><i>(Identifikasi Masalah & Tindakan Perbaikan)</i>", col_full),
            Paragraph("Pilar ke-4: Lembar kerja penanganan klaim kegagalan mutu dari pelanggan/internal menggunakan investigasi 5-Why & Fishbone, dengan umpan balik revisi ke DFMEA & PFMEA.", col_desc)
        ],
        [
            Paragraph("<b>ICA</b>", col_abbr),
            Paragraph("Interim Corrective Action<br/><i>(Tindakan Korektif Sementara / Penahanan)</i>", col_full),
            Paragraph("Tindakan cepat dan darurat untuk mengisolasi atau menghentikan produk cacat agar tidak terkirim ke customer (misal: sortir 100%, hold part, penambahan inspeksi manual).", col_desc)
        ],
        [
            Paragraph("<b>PCA</b>", col_abbr),
            Paragraph("Permanent Corrective Action<br/><i>(Tindakan Perbaikan Permanen)</i>", col_full),
            Paragraph("Solusi permanen yang menyasar langsung akar masalah (<i>root cause</i>) agar problem serupa tidak terulang. Implementasi PCA <b>mewajibkan revisi dokumen PFMEA & DFMEA</b>.", col_desc)
        ],
        [
            Paragraph("<b>CP</b>", col_abbr),
            Paragraph("Control Plan<br/><i>(Rencana Pengendalian Mutu)</i>", col_full),
            Paragraph("Istilah standar industri otomotif untuk dokumen operasional lantai produksi yang di perusahaan ini diimplementasikan dalam bentuk format <b>QCPC</b>.", col_desc)
        ],
        [
            Paragraph("<b>SOP / WI</b>", col_abbr),
            Paragraph("Standard Operating Procedure / Work Instruction<br/><i>(Prosedur Operasi Standar & Instruksi Kerja)</i>", col_full),
            Paragraph("Dokumen pedoman kerja detail per stasiun kerja yang wajib diselaraskan dengan parameter titik kendali yang tercantum pada lembar QCPC.", col_desc)
        ]
    ]
    t_cat1 = Table(cat1_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat1.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.8),
    ]))
    story.append(t_cat1)
    story.append(Spacer(1, 8))

    # Visual Flow Diagram Card (Closed-Loop)
    flow_diagram_data = [
        [
            Paragraph("<b>1. DFMEA (Desain)</b><br/><font size=6.5 color='#475569'>Product Eng. (PE)<br/>Analisis Desain Part</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>2. PFMEA (Proses)</b><br/><font size=6.5 color='#475569'>PEME + 5 Dept CFT<br/>6-Step Approval</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>3. QCPC (Kendali Harian)</b><br/><font size=6.5 color='#475569'>QA / QC APQP<br/>Lantai Produksi (Shopfloor)</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>4. PICA (Klaim)</b><br/><font size=6.5 color='#475569'>QA Claim Section<br/>5-Why & PCA Action</font>", flow_card_title)
        ],
        [
            Paragraph("🔄 <b>Closed-Loop Feedback:</b> Solusi permanen (PCA) pada modul PICA otomatis memicu pembaruan dan revisi risiko di dokumen <b>PFMEA</b> dan <b>DFMEA</b>.", flow_loop_text),
            "", "", "", "", "", ""
        ]
    ]
    t_flow_diagram = Table(flow_diagram_data, colWidths=[3.8 * cm, 0.6 * cm, 3.8 * cm, 0.6 * cm, 3.8 * cm, 0.6 * cm, 3.8 * cm])
    t_flow_diagram.setStyle(TableStyle([
        ('SPAN', (0, 1), (6, 1)),
        ('BACKGROUND', (0, 0), (0, 0), colors.HexColor("#EFF6FF")),
        ('BACKGROUND', (2, 0), (2, 0), colors.HexColor("#F0FDF4")),
        ('BACKGROUND', (4, 0), (4, 0), colors.HexColor("#FEF3C7")),
        ('BACKGROUND', (6, 0), (6, 0), colors.HexColor("#FEE2E2")),
        ('BACKGROUND', (0, 1), (6, 1), colors.HexColor("#F8FAFC")),
        ('BOX', (0, 0), (0, 0), 0.8, colors.HexColor("#93C5FD")),
        ('BOX', (2, 0), (2, 0), 0.8, colors.HexColor("#86EFAC")),
        ('BOX', (4, 0), (4, 0), 0.8, colors.HexColor("#FDE68A")),
        ('BOX', (6, 0), (6, 0), 0.8, colors.HexColor("#FCA5A5")),
        ('BOX', (0, 1), (6, 1), 0.8, colors.HexColor("#CBD5E1")),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
        ('PADDING', (0, 0), (-1, 0), 3.5),
        ('PADDING', (0, 1), (-1, 1), 3),
    ]))
    story.append(t_flow_diagram)

    # PAGEBREAK KE HALAMAN 2
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 2: KATEGORI 2 (STANDAR OTOMOTIF) & KATEGORI 3 (PARAMETER RISIKO)
    # =========================================================================
    story.extend(create_section_header("2. Standar Internasional Otomotif & Metodologi Mutu (Global Standards)", "Landasan sertifikasi global wajib bagi rantai pasok industri komponen otomotif Tier-1."))
    
    cat2_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Definisi & Peran Praktis dalam Sistem Manufaktur", table_header)
        ],
        [
            Paragraph("<b>IATF 16949</b>", col_abbr),
            Paragraph("International Automotive Task Force 16949<br/><i>(Standar Sertifikasi Mutu Otomotif Global)</i>", col_full),
            Paragraph("Standar mutu global tertinggi yang mewajibkan produsen komponen otomotif memiliki sistem pencegahan cacat, pengendalian variasi proses lini, serta audit trail riwayat revisi.", col_desc)
        ],
        [
            Paragraph("<b>AIAG</b>", col_abbr),
            Paragraph("Automotive Industry Action Group<br/><i>(Asosiasi Industri Otomotif Amerika Serikat)</i>", col_full),
            Paragraph("Organisasi perumus standar otomotif Amerika Utara (Ford, GM, Chrysler) penyusun pedoman FMEA, APQP, PPAP, MSA, dan SPC.", col_desc)
        ],
        [
            Paragraph("<b>VDA</b>", col_abbr),
            Paragraph("Verband der Automobilindustrie<br/><i>(Asosiasi Industri Otomotif Jerman)</i>", col_full),
            Paragraph("Asosiasi industri otomotif Jerman (BMW, Mercedes-Benz, Volkswagen) perumus standar audit proses dan metodologi mutu manufaktur Eropa.", col_desc)
        ],
        [
            Paragraph("<b>AIAG-VDA</b>", col_abbr),
            Paragraph("AIAG-VDA Harmonized FMEA Manual<br/><i>(Standar FMEA Terpadu Edisi ke-1, 2019)</i>", col_full),
            Paragraph("Penyatuan standar FMEA global Amerika & Jerman menjadi metode 7-Langkah terpadu dengan eliminasi RPN digantikan oleh matriks <b>Action Priority (AP)</b>.", col_desc)
        ],
        [
            Paragraph("<b>APQP</b>", col_abbr),
            Paragraph("Advanced Product Quality Planning<br/><i>(Perencanaan Mutu Produk Lanjutan)</i>", col_full),
            Paragraph("Kerangka kerja manajemen proyek peluncuran produk baru dari tahap konsep hingga produksi massal, di mana DFMEA dan PFMEA merupakan pilar utamanya.", col_desc)
        ],
        [
            Paragraph("<b>PPAP</b>", col_abbr),
            Paragraph("Production Part Approval Process<br/><i>(Proses Persetujuan Part Produksi)</i>", col_full),
            Paragraph("Proses pengajuan bukti kelayakan teknis ke pelanggan otomotif sebelum produksi massal, yang mewajibkan dokumen PFMEA dan Control Plan (QCPC) disetujui.", col_desc)
        ],
        [
            Paragraph("<b>MSA / SPC</b>", col_abbr),
            Paragraph("Measurement System Analysis / Statistical Process Control<br/><i>(Analisis Alat Ukur & Pengendalian Statistik)</i>", col_full),
            Paragraph("Metodologi penunjang IATF untuk memastikan akurasi alat ukur inspeksi (Gage R&R) dan stabilitas kapabilitas proses manufaktur (Cpk / Ppk).", col_desc)
        ]
    ]
    t_cat2 = Table(cat2_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat2.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), secondary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.8),
    ]))
    story.append(t_cat2)
    story.append(Spacer(1, 7))

    # KATEGORI 3: PARAMETER ANALISIS RISIKO & EVALUASI KUANTITATIF
    story.extend(create_section_header("3. Parameter Analisis Risiko & Evaluasi Kuantitatif (FMEA Evaluation Metrics)", "Variabel pembobotan angka (skala 1-10) dan logika evaluasi risiko kegagalan."))

    cat3_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Definisi & Formula Perhitungan dalam Sistem", table_header)
        ],
        [
            Paragraph("<b>S</b>", col_abbr),
            Paragraph("Severity<br/><i>(Tingkat Keparahan Dampak Kegagalan)</i>", col_full),
            Paragraph("Skor skala 1 s.d. 10 yang menilai seberapa parah dampak moda kegagalan terhadap keselamatan pengguna, regulasi pemerintah, atau operasional kendaraan (10 = Sangat Kritis).", col_desc)
        ],
        [
            Paragraph("<b>O</b>", col_abbr),
            Paragraph("Occurrence<br/><i>(Tingkat Peluang Munculnya Akar Masalah)</i>", col_full),
            Paragraph("Skor skala 1 s.d. 10 yang menilai seberapa sering akar penyebab kegagalan diperkirakan akan terjadi berdasarkan riwayat lini dan kapabilitas pencegahan (10 = Selalu Terjadi).", col_desc)
        ],
        [
            Paragraph("<b>D</b>", col_abbr),
            Paragraph("Detection<br/><i>(Tingkat Kemampuan Deteksi Kontrol)</i>", col_full),
            Paragraph("Skor skala 1 s.d. 10 yang menilai kemampuan metode kontrol/sensor dalam mendeteksi kegagalan sebelum part keluar dari lini (1 = Pasti Terdeteksi, 10 = Mustahil Terdeteksi).", col_desc)
        ],
        [
            Paragraph("<b>AP</b>", col_abbr),
            Paragraph("Action Priority<br/><i>(Tingkat Prioritas Tindakan Risiko)</i>", col_full),
            Paragraph("Evaluasi risiko modern AIAG-VDA 2019 yang menggantikan RPN. Menggunakan tabel matriks kombinasi [S x O x D] dengan hasil kategorisasi: <b>High (H)</b>, <b>Medium (M)</b>, atau <b>Low (L)</b>.", col_desc)
        ],
        [
            Paragraph("<b>RPN</b>", col_abbr),
            Paragraph("Risk Priority Number<br/><i>(Nomor Prioritas Risiko Tradisional)</i>", col_full),
            Paragraph("Metode evaluasi legacy FMEA edisi ke-4 dengan perkalian matematis: <b>RPN = S x O x D</b> (rentang 1 - 1000). Sistem tetap mempertahankan RPN sebagai opsi komparasi data lama.", col_desc)
        ],
        [
            Paragraph("<b>SC</b>", col_abbr),
            Paragraph("Special Characteristic<br/><i>(Karakteristik Khusus)</i>", col_full),
            Paragraph("Simbol penanda bahwa parameter produk atau proses memiliki pengaruh signifikan terhadap mutu, kesesuaian perakitan, atau performa yang memerlukan kontrol khusus.", col_desc)
        ],
        [
            Paragraph("<b>CC</b>", col_abbr),
            Paragraph("Critical Characteristic<br/><i>(Karakteristik Kritis Keselamatan)</i>", col_full),
            Paragraph("Karakteristik khusus tingkat tertinggi yang berhubungan langsung dengan kepatuhan regulasi keselamatan jalan raya dan emisi (wajib kendali zero defect).", col_desc)
        ],
        [
            Paragraph("<b>KPC / KCC</b>", col_abbr),
            Paragraph("Key Product / Control Characteristic<br/><i>(Karakteristik Kunci Produk & Kontrol)</i>", col_full),
            Paragraph("KPC: Karakteristik geometris/optik lampu (dimensi, sudut sinar). KCC: Parameter mesin (suhu, torsi baut, tekanan sealant) yang wajib dipantau pada QCPC.", col_desc)
        ]
    ]
    t_cat3 = Table(cat3_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat3.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.8),
    ]))
    story.append(t_cat3)

    # PAGEBREAK KE HALAMAN 3
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 3: KATEGORI 4 (INVESTIGASI MASALAH) & KATEGORI 5 (DEPARTEMEN & JABATAN)
    # =========================================================================
    story.extend(create_section_header("4. Metode & Alat Investigasi Masalah Mutu (Problem Solving Tools)", "Teknik analisis akar penyebab kegagalan yang diterapkan pada modul investigasi PICA."))

    cat4_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Definisi & Peran Praktis dalam Sistem Manufaktur", table_header)
        ],
        [
            Paragraph("<b>5-Why</b>", col_abbr),
            Paragraph("Five Whys Analysis<br/><i>(Teknik Tanya 5 Kali 'Mengapa')</i>", col_full),
            Paragraph("Metode analisis berantai dengan menanyakan 'Mengapa?' secara bertingkat minimal 5 kali hingga menemukan akar penyebab masalah hakiki (bukan hanya gejala).", col_desc)
        ],
        [
            Paragraph("<b>4M1E / 5M</b>", col_abbr),
            Paragraph("Man, Machine, Material, Method, Environment<br/><i>(5 Faktor Penyebab Kegagalan Proses)</i>", col_full),
            Paragraph("Kategori pengelompokan analisis penyebab: <b>Man</b> (manusia/operator), <b>Machine</b> (mesin/alat), <b>Material</b> (bahan baku), <b>Method</b> (metode/SOP), dan <b>Environment</b> (lingkungan).", col_desc)
        ],
        [
            Paragraph("<b>Ishikawa</b>", col_abbr),
            Paragraph("Ishikawa / Fishbone Diagram<br/><i>(Diagram Tulang Ikan Sebab-Akibat)</i>", col_full),
            Paragraph("Diagram visual terstruktur untuk memetakan seluruh kemungkinan penyebab kegagalan berdasarkan kategori 4M1E pada modul investigasi mutu PICA.", col_desc)
        ],
        [
            Paragraph("<b>8D</b>", col_abbr),
            Paragraph("Eight Disciplines Problem Solving<br/><i>(Metode 8 Disiplin Penyelesaian Masalah)</i>", col_full),
            Paragraph("Pendekatan terstruktur standar industri global untuk menyelesaikan masalah kritis kualitas (D1 Tim s.d. D8 Penghargaan/Pencegahan Berulang).", col_desc)
        ],
        [
            Paragraph("<b>PDCA</b>", col_abbr),
            Paragraph("Plan - Do - Check - Act<br/><i>(Siklus Perbaikan Mutu Berkelanjutan Deming)</i>", col_full),
            Paragraph("Filosofi dasar sistem di mana DFMEA/PFMEA adalah <b>Plan</b>, QCPC adalah <b>Do</b>, Inspeksi/Audit adalah <b>Check</b>, dan PICA Closed-Loop adalah <b>Act</b>.", col_desc)
        ]
    ]
    t_cat4 = Table(cat4_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat4.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), secondary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.8),
    ]))
    story.append(t_cat4)
    story.append(Spacer(1, 7))

    # KATEGORI 5: DEPARTEMEN & JABATAN
    story.extend(create_section_header("5. Struktur Departemen, Organisasi & Jabatan Industri (Organizational Hierarchy)", "Struktur jajaran divisi, departemen, dan wewenang pengguna pada PT Astra Juoku Indonesia."))

    cat5_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Tugas & Wewenang dalam Pengelolaan Dokumen Mutu", table_header)
        ],
        [
            Paragraph("<b>AJI</b>", col_abbr),
            Paragraph("PT Astra Juoku Indonesia<br/><i>(Karawang Plant)</i>", col_full),
            Paragraph("Perusahaan manufaktur komponen otomotif terkemuka penyedia sistem penerangan kendaraan (<i>automotive lighting</i>: Headlamp & Rearlamp) tempat penelitian magang.", col_desc)
        ],
        [
            Paragraph("<b>CFT</b>", col_abbr),
            Paragraph("Cross-Functional Team<br/><i>(Tim Lintas Fungsi Kolaboratif)</i>", col_full),
            Paragraph("Tim gabungan 5 departemen (PEME, Produksi, PPIC, QA, PE) yang wajib meninjau dan menyetujui dokumen PFMEA secara sekuensial sebelum disahkan Dept Head.", col_desc)
        ],
        [
            Paragraph("<b>PE</b>", col_abbr),
            Paragraph("Product Engineering Department<br/><i>(Departemen Rekayasa Produk / R&D)</i>", col_full),
            Paragraph("Departemen pembuat dokumen DFMEA, bertugas merancang bentuk lampu, lensa, reflektor, dan menentukan batasan toleransi desain produk baru.", col_desc)
        ],
        [
            Paragraph("<b>PEME</b>", col_abbr),
            Paragraph("Process Engineering & Maintenance Engineering<br/><i>(Departemen Rekayasa Proses & Pemeliharaan Mesin)</i>", col_full),
            Paragraph("Departemen pemilik modul PFMEA, bertugas merancang lini perakitan, mesin cetak injeksi, jig perakitan, maintenance mesin/fasilitas, dan memimpin kolaborasi review tim CFT.", col_desc)
        ],
        [
            Paragraph("<b>QA</b>", col_abbr),
            Paragraph("Quality Assurance Department<br/><i>(Departemen Penjaminan Mutu)</i>", col_full),
            Paragraph("Departemen penanggung jawab sistem manajemen mutu IATF, audit internal, penanganan klaim customer (PICA), dan verifikasi tindakan pencegahan permanen (PCA).", col_desc)
        ],
        [
            Paragraph("<b>QC</b>", col_abbr),
            Paragraph("Quality Control Section<br/><i>(Seksi Pengendalian Mutu & APQP)</i>", col_full),
            Paragraph("Seksi teknis di bawah QA yang menyusun lembar kontrol harian QCPC, melaksanakan pengujian laboratorium, dan menginspeksi part di lantai pabrik.", col_desc)
        ],
        [
            Paragraph("<b>PPIC</b>", col_abbr),
            Paragraph("Production Planning and Inventory Control<br/><i>(Perencanaan Produksi & Kontrol Stok)</i>", col_full),
            Paragraph("Departemen yang memastikan ketersediaan part, bahan baku, wadah/packaging, dan buffer stock lini yang menjadi approver Step 3 pada PFMEA CFT.", col_desc)
        ],
        [
            Paragraph("<b>BOD / MR</b>", col_abbr),
            Paragraph("Board of Directors / Management Representative<br/><i>(Dewan Direksi / Perwakilan Manajemen)</i>", col_full),
            Paragraph("Pimpinan tertinggi manajemen perusahaan yang menetapkan kebijakan mutu dan bertanggung jawab atas implementasi kepatuhan audit IATF 16949.", col_desc)
        ],
        [
            Paragraph("<b>SPV / Sec Head</b>", col_abbr),
            Paragraph("Supervisor / Section Head<br/><i>(Penyelia / Kepala Seksi)</i>", col_full),
            Paragraph("Level jabatan verifikator teknis lini yang bertanggung jawab me-review draf dokumen FMEA, memeriksa bukti PICA, dan memeriksa lembar QCPC.", col_desc)
        ],
        [
            Paragraph("<b>Dept Head</b>", col_abbr),
            Paragraph("Department Head<br/><i>(Kepala Departemen)</i>", col_full),
            Paragraph("Level manajemen pemegang otoritas pengesahan akhir (<i>final approval</i>) dokumen mutu resmi yang dapat dirilis dan diunduh oleh departemen lain.", col_desc)
        ],
        [
            Paragraph("<b>PIC / NPK</b>", col_abbr),
            Paragraph("Person in Charge / Nomor Pokok Karyawan<br/><i>(Penanggung Jawab & ID Pegawai Unik)</i>", col_full),
            Paragraph("PIC: Penanggung jawab draf dokumen. NPK: Identitas unik karyawan yang digunakan sebagai basis login Single Sign-On (SSO) dari Portal Utama AJI.", col_desc)
        ]
    ]
    t_cat5 = Table(cat5_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat5.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.5),
    ]))
    story.append(t_cat5)

    # PAGEBREAK KE HALAMAN 4
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 4: KATEGORI 6 (TEKNOLOGI & RISET) & TIPS UJIAN SIDANG SEMPRO
    # =========================================================================
    story.extend(create_section_header("6. Rekayasa Perangkat Lunak & Riset Akademis (Software Engineering & R&D)", "Istilah teknologi komputasi, framework arsitektur sistem, dan metode pengujian ilmiah."))

    cat6_data = [
        [
            Paragraph("Singkatan", table_header),
            Paragraph("Kepanjangan Resmi (EN / ID)", table_header),
            Paragraph("Penerapan dalam Konstruksi Aplikasi Web", table_header)
        ],
        [
            Paragraph("<b>R&D</b>", col_abbr),
            Paragraph("Research and Development<br/><i>(Metode Penelitian dan Pengembangan)</i>", col_full),
            Paragraph("Metode penelitian ilmiah yang digunakan untuk menghasilkan produk sistem informasi teruji melalui studi kebutuhan industri, validasi ahli, dan uji lapangan.", col_desc)
        ],
        [
            Paragraph("<b>Borg & Gall</b>", col_abbr),
            Paragraph("Borg & Gall Educational R&D Model<br/><i>(Model Pengembangan Borg & Gall 5 Tahap)</i>", col_full),
            Paragraph("Model metodologi acuan yang disimplifikasi: (1) Studi Lapangan, (2) Desain UML/ERD, (3) Konstruksi Web, (4) Validasi Ahli, dan (5) Uji Coba SUS/Blackbox.", col_desc)
        ],
        [
            Paragraph("<b>SSO</b>", col_abbr),
            Paragraph("Single Sign-On<br/><i>(Akses Masuk Otentikasi Satu Pintu)</i>", col_full),
            Paragraph("Mekanisme keamanan di mana pengguna hanya login sekali di Portal Utama AJI dan otomatis terotentikasi ke sub-portal Document Management via token API.", col_desc)
        ],
        [
            Paragraph("<b>MVC</b>", col_abbr),
            Paragraph("Model - View - Controller<br/><i>(Pola Arsitektur Perangkat Lunak)</i>", col_full),
            Paragraph("Arsitektur framework Laravel yang memisahkan logika database (Model Eloquent), tampilan UI (Blade Template), dan logika alur kerja (Controller).", col_desc)
        ],
        [
            Paragraph("<b>API</b>", col_abbr),
            Paragraph("Application Programming Interface<br/><i>(Antarmuka Pemrograman Aplikasi)</i>", col_full),
            Paragraph("Jembatan komunikasi HTTP JSON yang digunakan untuk memvalidasi token sesi SSO ke Portal Utama dan sinkronisasi data NPK/role pengguna.", col_desc)
        ],
        [
            Paragraph("<b>UAT</b>", col_abbr),
            Paragraph("User Acceptance Testing<br/><i>(Uji Penerimaan Pengguna Akhir)</i>", col_full),
            Paragraph("Pengujian fungsionalitas langsung oleh para engineer dan section head industri menggunakan skenario operasional pembuatan dokumen dan siklus approval.", col_desc)
        ],
        [
            Paragraph("<b>SUS</b>", col_abbr),
            Paragraph("System Usability Scale<br/><i>(Skala Kuantitatif Kegunaan Sistem)</i>", col_full),
            Paragraph("Kuesioner standar internasional (10 pertanyaan skala Likert 1-5) untuk mengukur tingkat kepuasan dan kemudahan pakai dengan skor target > 75 (Kategori Good/Excellent).", col_desc)
        ],
        [
            Paragraph("<b>Audit Trail</b>", col_abbr),
            Paragraph("Audit Trail Logging<br/><i>(Perekaman Jejak Riwayat Revisi Otomatis)</i>", col_full),
            Paragraph("Pencatatan riwayat digital tanpa manipulasi (siapa, kapan, perubahan apa) pada setiap proses pembuatan, pengesahan, dan revisi dokumen untuk kepatuhan IATF.", col_desc)
        ]
    ]
    t_cat6 = Table(cat6_data, colWidths=[2.2 * cm, 5.0 * cm, 9.8 * cm])
    t_cat6.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), secondary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 2.5),
    ]))
    story.append(t_cat6)

    story.append(Spacer(1, 8))

    # Box Tips Menjawab Dosen Penguji Sempro
    tips_box = [
        [
            Paragraph("<b>TIPS PENTING SAAT MENJAWAB DOSEN PENGUJI / PEMBIMBING:</b>", body_bold)
        ],
        [
            Paragraph(
                "• <b>Jika ditanya: 'Apa beda DFMEA dan PFMEA?':</b> Jawablah bahwa DFMEA fokus pada kegagalan <i>desain fungsi komponen</i> (ditangani oleh Product Engineering), sedangkan PFMEA fokus pada kegagalan <i>proses manufaktur lini perakitan</i> (ditangani oleh PEME bersama Cross-Functional Team / CFT).<br/>"
                "• <b>Jika ditanya: 'Kenapa RPN diganti Action Priority (AP)?':</b> Jawablah bahwa standar terbaru <b>AIAG-VDA 2019</b> mengeliminasi RPN karena perkalian S x O x D sering menimbulkan kerancuan nilai yang sama untuk tingkat risiko keparahan yang sangat berbeda. AP menggunakan matriks prioritas High/Medium/Low yang lebih objektif.<br/>"
                "• <b>Jika ditanya: 'Mengapa PICA disebut Closed-Loop?':</b> Karena tindakan pencegahan permanen (PCA) pada kasus klaim mutu secara sistematis <b>mewajibkan revisi kembali</b> dokumen PFMEA dan DFMEA untuk memperbarui nilai risiko (Severity/Occurrence/Detection).",
                body_style
            )
        ]
    ]
    t_tips = Table(tips_box, colWidths=[17 * cm])
    t_tips.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor("#EFF6FF")),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#93C5FD")),
        ('PADDING', (0, 0), (-1, -1), 5.5),
    ]))
    story.append(t_tips)

    # Build Document
    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"PDF Panduan Singkatan successfully generated at: {output_filename}")

if __name__ == "__main__":
    out_pdf = os.path.abspath("Panduan_Singkatan_Sistem_Mutu_PFMEA.pdf")
    generate_pdf(out_pdf)

    # Sync to docs/reports directory
    reports_dir = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "reports")
    os.makedirs(reports_dir, exist_ok=True)
    report_copy = os.path.join(reports_dir, "Panduan_Singkatan_Sistem_Mutu_PFMEA.pdf")
    shutil.copyfile(out_pdf, report_copy)
    print(f"PDF successfully synced to: {report_copy}")

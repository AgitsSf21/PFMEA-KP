import os
import shutil
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import cm, mm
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
            self.drawString(2 * cm, 28.4 * cm, "Analisis Kelayakan Topik Seminar Proposal & Skripsi (Metode R&D)")
            self.drawRightString(19 * cm, 28.4 * cm, "Sistem Mutu Manufaktur: DFMEA - PFMEA - QCPC - PICA")
            self.setStrokeColor(colors.HexColor("#CBD5E1"))
            self.setLineWidth(0.5)
            self.line(2 * cm, 28.2 * cm, 19 * cm, 28.2 * cm)

        # Footer (all pages)
        self.setStrokeColor(colors.HexColor("#CBD5E1"))
        self.setLineWidth(0.5)
        self.line(2 * cm, 1.5 * cm, 19 * cm, 1.5 * cm)
        self.drawString(2 * cm, 1.1 * cm, "Dokumen Konsultasi Dosen Pembimbing — Analisis Kelayakan R&D")
        self.drawRightString(19 * cm, 1.1 * cm, f"Halaman {self._pageNumber} dari {page_count}")
        self.restoreState()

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
    
    # Custom color palette
    primary_color = colors.HexColor("#1E3A8A")   # Deep Blue
    secondary_color = colors.HexColor("#0D9488") # Teal
    dark_neutral = colors.HexColor("#1E293B")    # Slate 800
    light_bg = colors.HexColor("#F8FAFC")        # Slate 50
    border_color = colors.HexColor("#E2E8F0")    # Slate 200

    title_style = ParagraphStyle(
        'DocTitle',
        parent=styles['Heading1'],
        fontName='Helvetica-Bold',
        fontSize=14,
        leading=18,
        textColor=primary_color,
        spaceAfter=4,
        alignment=0
    )
    
    subtitle_style = ParagraphStyle(
        'DocSubtitle',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=9,
        leading=13,
        textColor=colors.HexColor("#475569"),
        spaceAfter=0
    )

    h1_style = ParagraphStyle(
        'Heading1_Custom',
        parent=styles['Heading2'],
        fontName='Helvetica-Bold',
        fontSize=11,
        leading=14.5,
        textColor=primary_color,
        spaceBefore=8,
        spaceAfter=5
    )

    h2_style = ParagraphStyle(
        'Heading2_Custom',
        parent=styles['Heading3'],
        fontName='Helvetica-Bold',
        fontSize=9.5,
        leading=12.5,
        textColor=secondary_color,
        spaceBefore=6,
        spaceAfter=4
    )

    body_style = ParagraphStyle(
        'Body_Custom',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=12,
        textColor=dark_neutral,
        spaceAfter=4
    )

    body_bold = ParagraphStyle(
        'Body_Bold',
        parent=body_style,
        fontName='Helvetica-Bold'
    )

    bullet_style = ParagraphStyle(
        'Bullet_Custom',
        parent=body_style,
        leftIndent=10,
        firstLineIndent=-7,
        spaceAfter=2.5
    )

    table_cell = ParagraphStyle(
        'TableCell',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8,
        leading=11,
        textColor=dark_neutral
    )

    table_header = ParagraphStyle(
        'TableHeader',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=8.2,
        leading=11,
        textColor=colors.white
    )

    table_cell_small = ParagraphStyle(
        'TableCellSmall',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=7.2,
        leading=9.6,
        textColor=dark_neutral
    )

    table_header_small = ParagraphStyle(
        'TableHeaderSmall',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.5,
        leading=10,
        textColor=colors.white
    )

    flow_card_title = ParagraphStyle(
        'FlowCardTitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.5,
        leading=9.5,
        textColor=primary_color,
        alignment=1
    )

    flow_arrow = ParagraphStyle(
        'FlowArrow',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=11,
        leading=13,
        textColor=secondary_color,
        alignment=1
    )

    flow_loop_text = ParagraphStyle(
        'FlowLoopText',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7,
        leading=9.5,
        textColor=primary_color,
        alignment=1
    )

    badge_style = ParagraphStyle(
        'BadgeStyle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=8.5,
        leading=11,
        textColor=colors.HexColor("#166534")
    )

    story = []

    # =========================================================================
    # HALAMAN 1: Title Banner, Status, Latar Belakang, Standar & Visual Flow
    # =========================================================================
    header_data = [
        [
            Paragraph("LEMBAR ANALISIS KELAYAKAN TOPIK SEMINAR PROPOSAL", title_style),
        ],
        [
            Paragraph("<b>Topik:</b> Rancang Bangun Sistem Mutu Terintegrasi (DFMEA - PFMEA - QCPC - PICA) Berbasis Web Menggunakan Metode <i>Research and Development (R&D)</i>", subtitle_style)
        ]
    ]
    header_table = Table(header_data, colWidths=[17 * cm])
    header_table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), light_bg),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#CBD5E1")),
        ('PADDING', (0, 0), (-1, -1), 7),
        ('BOTTOMPADDING', (0, 1), (-1, 1), 5),
    ]))
    story.append(header_table)
    story.append(Spacer(1, 6))

    # Ringkasan Status Kelayakan
    summary_box = [
        [
            Paragraph("<b>STATUS KELAYAKAN TOPIK:</b>", body_bold),
            Paragraph("<font color='#16A34A'><b>SANGAT LAYAK (REKOMENDASI KUAT)</b></font>", badge_style)
        ],
        [
            Paragraph("<b>Target Luaran:</b>", body_bold),
            Paragraph("Proposal Skripsi / Tugas Akhir & Laporan Akhir Berbasis R&D", body_style)
        ],
        [
            Paragraph("<b>Metodologi Utama:</b>", body_bold),
            Paragraph("Research and Development (R&D) — Model Borg & Gall / DSRM", body_style)
        ],
        [
            Paragraph("<b>Kesesuaian Bidang:</b>", body_bold),
            Paragraph("Teknik Informatika / Sistem Informasi / Rekayasa Perangkat Lunak", body_style)
        ]
    ]
    t_summary = Table(summary_box, colWidths=[4.2 * cm, 12.8 * cm])
    t_summary.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor("#F0FDF4")),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#BBF7D0")),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, colors.HexColor("#DCFCE7")),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('PADDING', (0, 0), (-1, -1), 4.5),
    ]))
    story.append(t_summary)
    story.append(Spacer(1, 6))

    # Bagian 1: Latar Belakang & Masalah Riil
    story.append(Paragraph("1. Latar Belakang & Urgensi Masalah (Problem Context)", h1_style))
    story.append(Paragraph(
        "Di industri manufaktur modern (standar otomotif IATF 16949 / AIAG-VDA), pengelolaan dokumen pencegahan risiko mutu yang terintegrasi secara berkesinambungan dari hulu ke hilir—yaitu <b>DFMEA</b> (<i>Design Failure Mode and Effects Analysis</i>) pada tahap rancang bangun desain produk, <b>PFMEA</b> (<i>Process Failure Mode and Effects Analysis</i>) pada lini proses manufaktur perakitan, <b>QCPC</b> (<i>Quality Control Process Chart</i>) pada lembar kendali mutu harian produksi, hingga penanganan insiden <b>PICA</b> (<i>Problem Identification and Corrective Action</i>)—memiliki peran yang sangat krusial. Namun pada praktiknya, sering ditemukan kendala operasional:",
        body_style
    ))
    story.append(Paragraph("• <b>Inkonsistensi & Redundansi Data:</b> Penyusunan dokumen mutu berbasis spreadsheet (Excel) terpisah-pisah antar departemen.", bullet_style))
    story.append(Paragraph("• <b>Terputusnya Alur Mutu:</b> Tidak adanya keterhubungan otomatis dari temuan desain produk (DFMEA) ke proses lini produksi (PFMEA), kontrol harian (QCPC), hingga penanganan klaim kegagalan mutu (PICA).", bullet_style))
    story.append(Paragraph("• <b>Alur Persetujuan & Audit Lambat:</b> Review bertingkat dan riwayat revisi (<i>audit trail</i>) sulit dilacak secara real-time.", bullet_style))

    story.append(Spacer(1, 5))

    # Box Penjelasan Standar Internasional Otomotif (IATF 16949 & AIAG-VDA)
    standards_data = [
        [
            Paragraph("Standar Acuan Otomotif", table_header),
            Paragraph("Kepanjangan & Peran Fondasi dalam Sistem Mutu", table_header)
        ],
        [
            Paragraph("<b>IATF 16949</b><br/><i>(Sertifikasi Mutu Global)</i>", table_cell),
            Paragraph(
                "<b>International Automotive Task Force 16949:</b> Standar sertifikasi sistem manajemen mutu global wajib bagi industri manufaktur komponen otomotif. Menuntut kepatuhan ketat terhadap pencegahan cacat produk (<i>defect prevention</i>), reduksi variasi proses produksi, serta tata kelola riwayat revisi dokumen (<i>audit trail</i>) yang terintegrasi dan akuntabel.",
                table_cell
            )
        ],
        [
            Paragraph("<b>AIAG-VDA</b><br/><i>(Pedoman Metodologi FMEA)</i>", table_cell),
            Paragraph(
                "<b>Automotive Industry Action Group (USA) & Verband der Automobilindustrie (Jerman):</b> Pedoman standar internasional terpadu (Edisi ke-1, 2019) untuk metodologi analisis risiko FMEA. Mengatur format tabel 7-langkah, pembobotan kuantitatif (<i>Severity, Occurrence, Detection</i>), dan matriks penentuan prioritas tindakan risiko (<b>Action Priority / AP: High, Medium, Low</b>) yang diterapkan dalam sistem ini.",
                table_cell
            )
        ]
    ]
    t_standards = Table(standards_data, colWidths=[4.2 * cm, 12.8 * cm])
    t_standards.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), secondary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 4),
    ]))
    story.append(t_standards)

    story.append(Spacer(1, 5))

    # Userflow Lintas Departemen & Otoritas Jabatan
    story.append(Paragraph("Alur Kerja Lintas Departemen & Otoritas Jabatan (Cross-Functional Userflow)", h2_style))
    story.append(Paragraph(
        "Pengendalian mutu manufaktur tidak beroperasi secara terisolasi pada satu divisi, melainkan menuntut kolaborasi tim lintas fungsi (<i>Cross-Functional Team / CFT</i>) dengan batas kewenangan jabatan yang terstruktur berjenjang dari level <i>Staff/Engineer</i>, <i>Supervisor / Section Head</i>, hingga <i>Department Head</i>. Sistem terintegrasi ini mendigitalisasi alur kerja pengguna (<i>userflow</i>) antar departemen sebagai berikut:",
        body_style
    ))

    # Visual Flow Diagram Card (4 Tahap + Closed-Loop Feedback)
    flow_diagram_data = [
        [
            Paragraph("<b>1. DFMEA</b><br/><font size=6.5 color='#475569'>Product Eng. (PE)<br/>Staff ➔ SPV ➔ Dept Head</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>2. PFMEA (CFT)</b><br/><font size=6.5 color='#475569'>PEME + 5 Dept CFT<br/>6-Step Sequential Approval</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>3. QCPC</b><br/><font size=6.5 color='#475569'>QA / QC APQP<br/>QC ➔ Sec Head ➔ Dept Head</font>", flow_card_title),
            Paragraph("➔", flow_arrow),
            Paragraph("<b>4. PICA</b><br/><font size=6.5 color='#475569'>QA Claim Section<br/>PIC ➔ SPV ➔ Sec ➔ Dept Head</font>", flow_card_title)
        ],
        [
            Paragraph("🔄 <b>Closed-Loop Feedback:</b> Tindakan korektif permanen (PCA) pada modul PICA secara sistematis mewajibkan tinjauan ulang & pemutakhiran revisi risiko (<i>audit trail</i>) pada <b>PFMEA</b> dan <b>DFMEA</b>.", flow_loop_text),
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
    
    # PageBreak so that Userflow Matrix starts cleanly at the top of Page 2
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 2: Matriks Otoritas Jabatan Lintas Dept & Novelty / Fitur Sistem
    # =========================================================================
    story.append(Paragraph("Matriks Otoritas Jabatan & Tanggung Jawab Lintas Departemen", h1_style))
    story.append(Paragraph(
        "Berikut adalah rincian peran, inisiator (creator), dan jenjang hierarki persetujuan (approval flow) pada 4 pilar sistem mutu:",
        body_style
    ))

    userflow_table_data = [
        [
            Paragraph("Fase & Modul", table_header_small),
            Paragraph("Departemen PIC", table_header_small),
            Paragraph("Inisiator (Creator)", table_header_small),
            Paragraph("Alur Otoritas Approval & Verifikasi Jabatan", table_header_small),
            Paragraph("Luaran & Keterhubungan Data", table_header_small)
        ],
        [
            Paragraph("<b>Fase 1: DFMEA</b><br/><i>(Design Risk)</i>", table_cell_small),
            Paragraph("<b>Product Engineering</b><br/>(PE / R&D)", table_cell_small),
            Paragraph("Design Engineer<br/><i>(Role: request_dfmea)</i>", table_cell_small),
            Paragraph("<b>1. Staff PE:</b> Identifikasi potensi risiko desain komponen.<br/><b>2. SPV / Section Head PE:</b> Review & verifikasi teknis.<br/><b>3. Dept Head PE:</b> Pengesahan akhir dokumen desain.", table_cell_small),
            Paragraph("Daftar parameter karakteristik khusus (<i>Special Characteristics</i>) ditransfer ke proses manufaktur.", table_cell_small)
        ],
        [
            Paragraph("<b>Fase 2: PFMEA</b><br/><i>(Process CFT)</i>", table_cell_small),
            Paragraph("<b>Production Engineering</b><br/>(PEME) & Tim CFT<br/><i>(Lintas 5 Dept)</i>", table_cell_small),
            Paragraph("Process Engineer<br/><i>(Role: request_pfmea)</i>", table_cell_small),
            Paragraph("<b>Approval Sekuensial 6-Step CFT:</b><br/>"
                      "• <b>Step 1 (PEME):</b> Verifikasi rancangan proses perakitan.<br/>"
                      "• <b>Step 2 (Produksi):</b> Validasi kemudahan eksekusi kerja lini.<br/>"
                      "• <b>Step 3 (PPIC):</b> Validasi ketersediaan part & flow material.<br/>"
                      "• <b>Step 4 (QA):</b> Validasi standar mutu & deteksi cacat.<br/>"
                      "• <b>Step 5 (PE):</b> Konfirmasi kesesuaian batasan desain awal.<br/>"
                      "• <b>Step 6 (Dept Head PEME):</b> Otorisasi rilis resmi dokumen.", table_cell_small),
            Paragraph("Kalkulasi kuantitatif risiko (Action Priority / AP) dan <b>otomatisasi pipeline</b> data pembentuk form QCPC.", table_cell_small)
        ],
        [
            Paragraph("<b>Fase 3: QCPC</b><br/><i>(Control Plan)</i>", table_cell_small),
            Paragraph("<b>Quality Assurance / QC</b><br/>(Seksi APQP)", table_cell_small),
            Paragraph("QC / APQP Engineer<br/><i>(Auto-sync dari PFMEA)</i>", table_cell_small),
            Paragraph("<b>1. QC/APQP Engineer:</b> Penyesuaian instruksi kerja harian.<br/><b>2. Section Head QA:</b> Verifikasi metode inspeksi & sampling.<br/><b>3. Dept Head QA/PEME:</b> Pengesahan lembar kendali lantai pabrik.", table_cell_small),
            Paragraph("Lembar kendali mutu harian operator di shopfloor (<i>Inspection Point, Machine, Tooling, Method, Reaction Plan</i>).", table_cell_small)
        ],
        [
            Paragraph("<b>Fase 4: PICA</b><br/><i>(Claim Handling)</i>", table_cell_small),
            Paragraph("<b>Quality Assurance</b><br/>(Customer Claim Section)", table_cell_small),
            Paragraph("Quality Claim PIC<br/><i>(Role: request_claim)</i>", table_cell_small),
            Paragraph("<b>1. Claim PIC:</b> Input problem claim, investigasi 5-Why & ICA.<br/><b>2. SPV Claim:</b> Review penugasan PIC & bukti tindakan (evidence).<br/><b>3. Section Head QA:</b> Verifikasi efektivitas pencegahan permanen.<br/><b>4. Dept Head QA:</b> Approval penutupan insiden (<i>close case</i>).", table_cell_small),
            Paragraph("<b>Umpan Balik Tertutup (Closed-Loop):</b> Tindakan permanen (PCA) mewajibkan update/revisi risiko di PFMEA & DFMEA.", table_cell_small)
        ]
    ]

    t_userflow = Table(userflow_table_data, colWidths=[2.3 * cm, 2.9 * cm, 2.7 * cm, 5.7 * cm, 3.4 * cm])
    t_userflow.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 3),
    ]))
    story.append(t_userflow)

    story.append(Spacer(1, 8))

    # Bagian 2: Nilai Tambah & Kompleksitas Sistem
    story.append(Paragraph("2. Kompleksitas & Nilai Akademis Sistem (Novelty & Features)", h1_style))
    story.append(Paragraph(
        "Project ini bukan aplikasi CRUD standar, melainkan sebuah <b>Closed-Loop Quality Management System</b> yang menghubungkan 4 pilar kontrol mutu:",
        body_style
    ))

    features_data = [
        [
            Paragraph("Modul / Komponen", table_header),
            Paragraph("Peran & Logika Bisnis Sistem", table_header),
            Paragraph("Nilai Bobot Akademis", table_header)
        ],
        [
            Paragraph("<b>DFMEA</b><br/>(Design FMEA)", table_cell),
            Paragraph("Identifikasi potensi kegagalan fungsi komponen/desain, efek ke sistem, akar penyebab desain, kontrol pencegahan & deteksi, serta kalkulasi kuantitatif risiko (Severity, Occurrence, Detection, dan Action Priority).", table_cell),
            Paragraph("Risk Assessment Engine & Algoritma Kalkulasi Risiko Desain Produk.", table_cell)
        ],
        [
            Paragraph("<b>PFMEA</b><br/>(Process FMEA)", table_cell),
            Paragraph("Transformasi temuan desain ke mitigasi kegagalan pada lini proses manufaktur/perakitan (Machine, Man, Method, Material), kalkulasi AP/RPN otomatis, dan integrasi pipeline ke lembar kontrol QCPC.", table_cell),
            Paragraph("Risk Assessment Engine Proses Produksi & Pipeline Integrasi Mutu.", table_cell)
        ],
        [
            Paragraph("<b>QCPC</b><br/>(Control Plan)", table_cell),
            Paragraph("Transformasi parameter kritis dari PFMEA ke lembar kontrol proses aktual di lantai produksi (Machine, Tooling, Method, Sampling, Inspection Point).", table_cell),
            Paragraph("Integrasi data berantai (Data Pipeline & Traceability).", table_cell)
        ],
        [
            Paragraph("<b>PICA & Claim Handling</b>", table_cell),
            Paragraph("Sistem investigasi problem akar masalah (5 Why / Fishbone), rencana tindakan perbaikan (ICA/PCA), unggah bukti implementasi (evidence), dan verifikasi.", table_cell),
            Paragraph("Incident Resolution Lifecycle & Action Tracking.", table_cell)
        ],
        [
            Paragraph("<b>Workflow & Revision Control</b>", table_cell),
            Paragraph("Matriks persetujuan multi-level (Section Head, Dept Head, QA Head) dengan pencatatan log riwayat revisi otomatis (Audit Trail).", table_cell),
            Paragraph("Multi-tier Workflow Engine & Security Audit.", table_cell)
        ]
    ]
    t_features = Table(features_data, colWidths=[3.0 * cm, 8.8 * cm, 5.2 * cm])
    t_features.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 3.2),
    ]))
    story.append(t_features)

    # PageBreak so that Methodology R&D starts cleanly at Page 3
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 3: Penerapan Metodologi R&D Borg & Gall, Judul & Justifikasi
    # =========================================================================
    story.append(Paragraph("3. Penerapan Metodologi Research and Development (R&D)", h1_style))
    story.append(Paragraph(
        "Metode R&D sangat tepat karena berfokus pada <b>penelitian berbasis kebutuhan industri, perancangan produk terstandar, dan pengujian kelayakan ilmiah</b>. Model yang direkomendasikan adalah <b>Borg & Gall (Disimplifikasi 5 Tahapan)</b>:",
        body_style
    ))

    rnd_data = [
        [
            Paragraph("Tahapan R&D (Borg & Gall)", table_header),
            Paragraph("Aktivitas Penelitian & Pengembangan Riil", table_header),
            Paragraph("Luaran (Output)", table_header)
        ],
        [
            Paragraph("<b>1. Analisis Kebutuhan & Studi Lapangan</b>", table_cell),
            Paragraph("Observasi alur pembuatan PFMEA/QCPC manual di industri, identifikasi titik lambat persetujuan, dan wawancara dengan Quality/Process Engineer.", table_cell),
            Paragraph("Dokumen SRS (Software Requirements Specification) & Problem Statement.", table_cell)
        ],
        [
            Paragraph("<b>2. Perancangan Sistem (Design)</b>", table_cell),
            Paragraph("Pemodelan sistem berorientasi objek (UML: Use Case, Activity, Sequence Diagram), ERD Database Relasional, dan perancangan UI/UX.", table_cell),
            Paragraph("Desain Arsitektur Sistem & Mockup Antarmuka.", table_cell)
        ],
        [
            Paragraph("<b>3. Pengembangan Produk (Development)</b>", table_cell),
            Paragraph("Konstruksi perangkat lunak berbasis web (Laravel, MySQL, Blade) mengimplementasikan fitur FMEA, QCPC, PICA, kalkulasi RPN, dan workflow approval.", table_cell),
            Paragraph("Prototipe Aplikasi Web Terintegrasi.", table_cell)
        ],
        [
            Paragraph("<b>4. Validasi Ahli (Expert Judgment)</b>", table_cell),
            Paragraph("• <b>Ahli Media/Sistem:</b> Validasi kelayakan software & arsitektur kode.<br/>• <b>Ahli Materi/Kualitas:</b> Validasi kesesuaian form dengan standar AIAG-VDA oleh QA Engineer / Dosen.", table_cell),
            Paragraph("Lembar Validasi & Skor Kelayakan Produk (Persentase Validitas).", table_cell)
        ],
        [
            Paragraph("<b>5. Uji Coba Lapangan & Evaluasi</b>", table_cell),
            Paragraph("• <b>Black-Box Testing:</b> Uji fungsionalitas seluruh fitur.<br/>• <b>User Acceptance Test (UAT) & SUS:</b> Uji tingkat kepuasan pengguna (System Usability Scale) kepada staf manufaktur.", table_cell),
            Paragraph("Skor SUS (>75 = Kategori Good/Excellent) & Laporan Efektivitas.", table_cell)
        ]
    ]
    t_rnd = Table(rnd_data, colWidths=[4.2 * cm, 8.8 * cm, 4.0 * cm])
    t_rnd.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), secondary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 3.5),
    ]))
    story.append(t_rnd)

    story.append(Spacer(1, 8))

    # Bagian 4: Rekomendasi Judul Proposal
    story.append(Paragraph("4. Opsi Rekomendasi Judul Seminar Proposal / Skripsi", h1_style))
    
    titles = [
        ("Opsi 1 (Fokus Sistem Informasi & Integrasi Mutu Hulu-Hilir)", 
         "Pengembangan Sistem Informasi Manajemen Mutu Terintegrasi (DFMEA, PFMEA, QCPC, dan PICA) Berbasis Web Menggunakan Metode Research and Development (R&D)"),
        ("Opsi 2 (Fokus Rekayasa Perangkat Lunak & Model Borg & Gall)", 
         "Rancang Bangun Sistem Terintegrasi Failure Mode and Effects Analysis (DFMEA/PFMEA) dan Quality Control Process Chart (QCPC) Berbasis Web Menggunakan Model Borg & Gall"),
        ("Opsi 3 (Fokus Digitalisasi & Mitigasi Risiko Manufaktur)", 
         "Pengembangan Sistem Digitalisasi Dokumen Mutu Manufaktur Berbasis Web untuk Pengendalian Risiko Desain dan Proses Produksi Menggunakan Metode R&D")
    ]
    
    title_rows = []
    for opt_title, opt_desc in titles:
        title_rows.append([
            Paragraph(f"<b>{opt_title}</b><br/><i>\"{opt_desc}\"</i>", table_cell)
        ])
    t_titles = Table(title_rows, colWidths=[17 * cm])
    t_titles.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), light_bg),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('PADDING', (0, 0), (-1, -1), 4),
    ]))
    story.append(t_titles)

    story.append(Spacer(1, 8))

    # Box Justifikasi Ilmiah Pemilihan Model Borg & Gall
    justif_box = [
        [
            Paragraph("<b>JUSTIFIKASI AKADEMIS PEMILIHAN METODE R&D (BORG & GALL):</b>", body_bold)
        ],
        [
            Paragraph(
                "1. <b>Bukan Sekadar Pemrograman Web Biasa:</b> Sistem ini mengonstruksi logika bisnis teknik otomotif berstandar AIAG-VDA (kalkulasi Severity, Occurrence, Detection, dan Action Priority / AP) serta kepatuhan audit trail IATF 16949.<br/>"
                "2. <b>Siklus Validasi Ilmiah Lengkap:</b> Terdapat uji validitas materi dari praktisi penjamin mutu (*expert judgment*) dan pengukuran empiris kepuasan pengguna (*System Usability Scale* / SUS) dengan skor target > 75 (Kategori Good/Excellent).<br/>"
                "3. <b>Dukungan Data Riil Lapangan:</b> Peneliti memiliki akses observasi langsung terhadap alur manual, template master spreadsheet, dan kendala nyata di tempat magang industri manufaktur.",
                body_style
            )
        ]
    ]
    t_justif = Table(justif_box, colWidths=[17 * cm])
    t_justif.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor("#F0FDF4")),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#BBF7D0")),
        ('PADDING', (0, 0), (-1, -1), 5),
    ]))
    story.append(t_justif)

    # PageBreak so that Proposal Structure & Signatures start on Page 4
    story.append(PageBreak())

    # =========================================================================
    # HALAMAN 4: Struktur Proposal Bab 1-3, Kesimpulan & Verifikasi Dosen
    # =========================================================================
    story.append(Paragraph("5. Rencana Struktur Dokumen Proposal (Bab 1 s.d. Bab 3)", h1_style))
    
    structure_data = [
        [Paragraph("Struktur Bab", table_header), Paragraph("Uraian Rencana Isi Proposal", table_header)],
        [
            Paragraph("<b>BAB I: PENDAHULUAN</b>", table_cell),
            Paragraph("• <b>Latar Belakang:</b> Dinamika standar mutu industri otomotif, kendala sistem manual Excel.<br/>• <b>Rumusan Masalah:</b> Bagaimana merancang, membangun, dan menguji kelayakan sistem terintegrasi DFMEA-PFMEA-QCPC-PICA.<br/>• <b>Batasan Masalah:</b> Ruang lingkup modul dan pengguna di lingkungan perusahaan.<br/>• <b>Tujuan & Manfaat:</b> Menghasilkan software terstandar dan mengukur efisiensi kerja tim mutu.", table_cell)
        ],
        [
            Paragraph("<b>BAB II: TINJAUAN PUSTAKA</b>", table_cell),
            Paragraph("• Teori FMEA (DFMEA & PFMEA standar AIAG-VDA), RPN/AP, QCPC, dan Siklus PICA.<br/>• Framework Laravel, Arsitektur MVC, dan Basis Data MySQL.<br/>• Metodologi Penelitian Research and Development (R&D) & Model Borg & Gall.<br/>• Metode Pengujian Perangkat Lunak: Black-box Testing & System Usability Scale (SUS).", table_cell)
        ],
        [
            Paragraph("<b>BAB III: METODOLOGI PENELITIAN</b>", table_cell),
            Paragraph("• <b>Model Pengembangan:</b> Diagram alur tahapan R&D (Borg & Gall 5 Langkah).<br/>• <b>Teknik Pengumpulan Data:</b> Observasi langsung, wawancara engineer, dan studi dokumentasi.<br/>• <b>Instrumen Penelitian:</b> Lembar angket validasi ahli materi & ahli media, kuesioner SUS.<br/>• <b>Teknik Analisis Data:</b> Analisis persentase kelayakan ahli dan perhitungan skor SUS.", table_cell)
        ]
    ]
    t_structure = Table(structure_data, colWidths=[4.8 * cm, 12.2 * cm])
    t_structure.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), primary_color),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, light_bg]),
        ('PADDING', (0, 0), (-1, -1), 3.5),
    ]))
    story.append(t_structure)

    story.append(Spacer(1, 7))

    # Kesimpulan & Catatan Dosen Pembimbing
    conclusion_box = [
        [
            Paragraph("<b>6. KESIMPULAN & POIN UNGGULAN UNTUK DISKUSI DOSEN:</b>", body_bold)
        ],
        [
            Paragraph(
                "1. <b>Bukan Sistem Fiktif:</b> Memiliki studi kasus dan data riil dari tempat magang industri manufaktur komponen otomotif.<br/>"
                "2. <b>Sangat Selaras dengan R&D:</b> Ada proses identifikasi masalah riil, pembuatan produk sistem terintegrasi, validasi oleh praktisi ahli (*expert judgment*), dan pengujian empiris (SUS/UAT).<br/>"
                "3. <b>Kontribusi Nyata:</b> Memberikan efisiensi terukur dalam mitigasi risiko desain produk maupun proses lini produksi dan percepatan approval mutu.",
                body_style
            )
        ]
    ]
    t_concl = Table(conclusion_box, colWidths=[17 * cm])
    t_concl.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor("#EFF6FF")),
        ('BOX', (0, 0), (-1, -1), 1, colors.HexColor("#93C5FD")),
        ('PADDING', (0, 0), (-1, -1), 5),
    ]))
    story.append(t_concl)

    story.append(Spacer(1, 6))

    # Box Kesiapan Artefak Lapangan
    data_dukung_box = [
        [
            Paragraph("<b>KESIAPAN ARTEFAK & DATA DUKUNG PENELITIAN LAPANGAN:</b>", body_bold)
        ],
        [
            Paragraph(
                "• <b>Dokumen Master Eksisting:</b> Tersedia file template master Excel DFMEA, PFMEA AIAG-VDA 7-Step, dan form QCPC aktual perakitan.<br/>"
                "• <b>Data Historis & Bukti Tindakan:</b> Rekam jejak kasus klaim mutu (PICA) dan bukti foto/PDF corrective action sebagai data uji sistem.<br/>"
                "• <b>Responden UAT & Ahli Materi:</b> Akses langsung ke Section Head & Engineer lintas divisi (PE, PEME, QC, QA, Produksi, PPIC).",
                body_style
            )
        ]
    ]
    t_data_dukung = Table(data_dukung_box, colWidths=[17 * cm])
    t_data_dukung.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), light_bg),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('PADDING', (0, 0), (-1, -1), 4.5),
    ]))
    story.append(t_data_dukung)

    story.append(Spacer(1, 6))

    # Lembar Pengesahan / Catatan Konsultasi Dosen
    sig_data = [
        [
            Paragraph("<b>Mahasiswa Pengusul:</b>", table_cell),
            Paragraph("<b>Mengetahui / Menyetujui:</b><br/>Calon Dosen Pembimbing Skripsi", table_cell),
            Paragraph("<b>Catatan / Rekomendasi Dosen:</b>", table_cell)
        ],
        [
            Paragraph("<br/><br/><br/>( ________________________ )<br/>NIM:", table_cell),
            Paragraph("<br/><br/><br/>( ________________________ )<br/>NIP / NIDN:", table_cell),
            Paragraph("Tanggal Konsultasi: ____ / ____ / 2026<br/>Status Topik: [ &nbsp; ] Disetujui &nbsp; [ &nbsp; ] Revisi<br/>Catatan: _________________________________", table_cell)
        ]
    ]
    t_sig = Table(sig_data, colWidths=[5.3 * cm, 5.7 * cm, 6.0 * cm])
    t_sig.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.white),
        ('BOX', (0, 0), (-1, -1), 0.8, border_color),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, border_color),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('PADDING', (0, 0), (-1, -1), 4.5),
    ]))
    story.append(t_sig)

    # Build Document
    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"PDF successfully generated at: {output_filename}")

if __name__ == "__main__":
    out_pdf = os.path.abspath("Analisis_Kelayakan_Sempro_RND_PFMEA.pdf")
    generate_pdf(out_pdf)

    # Sync to docs/reports directory
    reports_dir = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "reports")
    os.makedirs(reports_dir, exist_ok=True)
    report_copy = os.path.join(reports_dir, "Analisis_Kelayakan_Sempro_RND_PFMEA.pdf")
    shutil.copyfile(out_pdf, report_copy)
    print(f"PDF successfully synced to: {report_copy}")

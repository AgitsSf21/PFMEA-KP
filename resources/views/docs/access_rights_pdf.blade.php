<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Matriks Hak Akses & Role Pengguna - PT Astra Juoku Indonesia</title>
    <style>
        @page {
            margin: 28px 32px 35px 32px;
            size: a4 portrait;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5pt;
            line-height: 1.35;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-title {
            font-size: 13pt;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .system-subtitle {
            font-size: 9pt;
            font-weight: 600;
            color: #0284c7;
        }

        .doc-badge-table {
            text-align: right;
            font-size: 7.5pt;
            color: #475569;
        }

        .doc-badge-table strong {
            color: #0f172a;
        }

        .page-title-box {
            background-color: #f1f5f9;
            border-left: 4px solid #2563eb;
            padding: 8px 12px;
            margin-bottom: 14px;
        }

        .page-title {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
        }

        .page-desc {
            font-size: 8pt;
            color: #475569;
            margin: 2px 0 0 0;
        }

        h2.section-header {
            font-size: 9.5pt;
            color: #1e3a8a;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 7px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8pt;
        }

        .grid-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #0f172a;
            text-transform: uppercase;
            font-size: 7.5pt;
        }

        .grid-table td {
            padding: 4.5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        .grid-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            font-size: 7pt;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }

        .badge-admin { background-color: #fee2e2; color: #991b1b; border: 0.5px solid #f87171; }
        .badge-creator { background-color: #dbeafe; color: #1e40af; border: 0.5px solid #60a5fa; }
        .badge-approver { background-color: #fef3c7; color: #92400e; border: 0.5px solid #fbbf24; }
        .badge-viewer { background-color: #f1f5f9; color: #475569; border: 0.5px solid #cbd5e1; }
        .badge-success { background-color: #dcfce7; color: #166534; border: 0.5px solid #86efac; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; border: 0.5px solid #fca5a5; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-semibold { font-weight: bold; }

        .note-box {
            background-color: #eff6ff;
            border-left: 3px solid #3b82f6;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 7.8pt;
            color: #1e40af;
        }

        .warning-box {
            background-color: #fffbeb;
            border-left: 3px solid #f59e0b;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 7.8pt;
            color: #92400e;
        }

        .page-break {
            page-break-after: always;
        }

        .footer-table {
            width: 100%;
            margin-top: 15px;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
            font-size: 7pt;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- HEADER RESMI -->
    <table class="header-table">
        <tr>
            <td style="width: 65%;">
                <div class="company-title">PT Astra Juoku Indonesia</div>
                <div class="system-subtitle">Quality & Engineering Assurance Management Portal</div>
            </td>
            <td style="width: 35%;">
                <table class="doc-badge-table" style="width: 100%;">
                    <tr><td><strong>Dokumen:</strong> SPEC-ACC-01/AJI</td></tr>
                    <tr><td><strong>Tanggal:</strong> {{ date('d F Y') }}</td></tr>
                    <tr><td><strong>Klasifikasi:</strong> Internal Confidential</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="page-title-box">
        <div class="page-title">MATRIKS HAK AKSES PENGGUNA & HIERARKI APPROVAL</div>
        <div class="page-desc">Spesifikasi Pembagian Peran (Role), Batasan Wewenang (Permissions), dan Alur Persetujuan (Workflow) Modul PFMEA, DFMEA, QCPC, & PICA</div>
    </div>

    <!-- 1. RINGKASAN STRUKTUR PENGGUNA -->
    <h2 class="section-header">1. Tingkatan & Klasifikasi Peran (Role Hierarchy)</h2>
    <table class="grid-table">
        <thead>
            <tr>
                <th style="width: 18%;">Tingkat Peran</th>
                <th style="width: 25%;">Role Sistem / Guard</th>
                <th style="width: 57%;">Cakupan Wewenang Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge badge-admin">Super Admin</span></td>
                <td><strong>Admin / admin</strong> (User: <em>ajisatu, admin</em>)</td>
                <td>Akses penuh (Full Privilege) bypass ke seluruh modul: Buat, Edit, Hapus, Setujui, Ubah Master Approver, Backup, dan Unduh (Excel & PDF).</td>
            </tr>
            <tr>
                <td><span class="badge badge-creator">Creator (Pembuat)</span></td>
                <td>
                    <strong>request_pfmea</strong> (PFMEA)<br>
                    <strong>request_dfmea</strong> (DFMEA)<br>
                    <strong>request_qcpc</strong> (QCPC)<br>
                    <strong>request_claim</strong> (PICA)
                </td>
                <td>Membuat dokumen baru, mengisi data teknis (proses, fungsi, analisis kegagalan, tindakan perbaikan), membuat revisi, mengajukan review/approval, dan berhak mengunduh format <strong>Excel & PDF</strong>.</td>
            </tr>
            <tr>
                <td><span class="badge badge-approver">Approver CFT</span></td>
                <td>
                    <strong>Supervisor, Dept Head,</strong><br>
                    atau User yang terdaftar pada tabel Master Approval
                </td>
                <td>Memeriksa (Review), Memberi Catatan, Menyetujui (Approve), Menolak (Reject), atau Mengembalikan (Need Revision). Hanya berhak mengunduh format <strong>PDF</strong> demi integritas data.</td>
            </tr>
            <tr>
                <td><span class="badge badge-viewer">Viewer / Staff</span></td>
                <td><strong>User / Staff / Member / Guest</strong></td>
                <td>Akses baca (Read-only) untuk seluruh dokumen yang telah dipublikasikan dan mengunduh arsip dalam format <strong>PDF</strong>.</td>
            </tr>
        </tbody>
    </table>

    <!-- 2. MATRIKS FITUR UTAMA PER ROLE -->
    <h2 class="section-header">2. Matriks Fitur & Aksi Utama (Action Matrix)</h2>
    <table class="grid-table">
        <thead>
            <tr>
                <th style="width: 28%;">Fitur / Tindakan</th>
                <th style="width: 14%; text-align: center;">Super Admin</th>
                <th style="width: 18%; text-align: center;">Creator Modul</th>
                <th style="width: 20%; text-align: center;">Tim Approver CFT</th>
                <th style="width: 20%; text-align: center;">Viewer / Pegawai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lihat Daftar & Detail Dokumen</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
            </tr>
            <tr>
                <td>Buat Dokumen Baru (Draft)</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya (Sesuai Modul)</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Edit Data Teknis & Analisis</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya (Milik Sendiri)</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Submit / Ajukan Approval</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Approve / Reject / Return Revision</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya (Sesuai Urutan)</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Buat Nomor Revisi Baru (Rev.01, dst)</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Unduh Laporan Format PDF</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
            </tr>
            <tr>
                <td>Unduh Spreadsheet Format Excel</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya (Role Pembuat)</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak Diizinkan</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak Diizinkan</span></td>
            </tr>
            <tr>
                <td>Hapus Dokumen (Delete)</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Khusus Status Draft</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
            <tr>
                <td>Konfigurasi Master & Setting Approval</td>
                <td class="text-center"><span class="badge badge-success">&#10004; Ya</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
                <td class="text-center"><span class="badge badge-danger">&#10008; Tidak</span></td>
            </tr>
        </tbody>
    </table>

    <div class="note-box">
        <strong>Ketentuan Khusus Ekspor File:</strong> Sesuai kebijakan tata kelola sistem, file mentah <strong>Excel (.xlsx)</strong> hanya diperuntukkan bagi <strong>Pembuat Dokumen</strong> dan <strong>Admin</strong> guna memelihara master sheet. Pihak Approver dan Viewer hanya diberikan hak akses unduh <strong>PDF Resmi</strong> yang telah dilengkapi watermark dan cap persetujuan digital.
    </div>

    <!-- PAGE BREAK UNTUK DETAIL MODUL -->
    <div class="page-break"></div>

    <!-- 3. RINCIAN PER MODUL -->
    <h2 class="section-header">3. Rincian Hak Akses & Approver Per Modul</h2>

    <!-- MODUL PFMEA -->
    <div style="margin-bottom: 10px;">
        <div style="font-weight: bold; font-size: 8.8pt; color: #1e3a8a; margin-bottom: 4px;">
            A. Modul PFMEA (Process Failure Mode and Effects Analysis)
        </div>
        <table class="grid-table">
            <thead>
                <tr>
                    <th style="width: 22%;">Tahapan / Peran</th>
                    <th style="width: 28%;">Pejabat / Penanggung Jawab</th>
                    <th style="width: 25%;">Departemen / Jabatan</th>
                    <th style="width: 25%;">Hak Akses Spesifik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Creator (Pembuat)</strong></td>
                    <td><strong>Hadiid Putra Lokananta</strong> (<code>hadiid.p</code>)<br>atau role: <code>request_pfmea</code></td>
                    <td>PEME / Process Engineer</td>
                    <td>Entri proses, analisis 4M/5M, evaluasi severity, RPN/AP, submit approval, ekspor Excel & PDF.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 1</strong></td>
                    <td><strong>Dedy Sukma Saputra</strong> (<code>dedy.s</code>)</td>
                    <td>Section Head PEME</td>
                    <td>Verifikasi kesesuaian parameter proses dan keselarasan layout proses.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 2</strong></td>
                    <td><strong>Jakaria</strong> (<code>jakaria</code>)</td>
                    <td>Section Head Produksi</td>
                    <td>Verifikasi kesiapan line produksi dan kapabilitas operator kerja.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 3</strong></td>
                    <td><strong>Riky Sutriadi Putra</strong> (<code>riky.s</code>)</td>
                    <td>Section Head PPIC</td>
                    <td>Verifikasi alur material, kapasitas, dan pengendalian inventori.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 4</strong></td>
                    <td><strong>Teguh Nur Tolib</strong> (<code>teguh.n</code>)</td>
                    <td>Section Head Quality Assurance</td>
                    <td>Verifikasi metode inspeksi dan pencegahan defect lolos ke customer.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 5</strong></td>
                    <td><strong>Ridwan Syarif</strong> (<code>ridwan.s</code>)</td>
                    <td>Department Head PE</td>
                    <td>Evaluasi komprehensif engineering process reliability.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 6</strong></td>
                    <td><strong>Irfina Febianti</strong> (<code>irfina.f</code>)</td>
                    <td>Department Head PEME (Final)</td>
                    <td>Persetujuan akhir penerbitan dokumen resmi PFMEA standar pabrik.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- MODUL DFMEA -->
    <div style="margin-bottom: 10px;">
        <div style="font-weight: bold; font-size: 8.8pt; color: #1e3a8a; margin-bottom: 4px;">
            B. Modul DFMEA (Design Failure Mode and Effects Analysis)
        </div>
        <table class="grid-table">
            <thead>
                <tr>
                    <th style="width: 22%;">Tahapan / Peran</th>
                    <th style="width: 28%;">Pejabat / Penanggung Jawab</th>
                    <th style="width: 25%;">Departemen / Jabatan</th>
                    <th style="width: 25%;">Hak Akses Spesifik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Design PIC (Pembuat)</strong></td>
                    <td>
                        <strong>M. Ridwan</strong> (<code>ridwan.m</code>)<br>
                        <strong>Andreas Adhi P.</strong> (<code>andreas.a</code>)<br>
                        <strong>M. Andaru Dwi Diva</strong> (<code>andaru.d</code>)<br>
                        <strong>Yohanes Yerusalem</strong> (<code>yohanes.y</code>)<br>
                        atau role: <code>request_dfmea</code>
                    </td>
                    <td>Product Engineering / R&D Design Engineer</td>
                    <td>Input function requirements, failure effects, prevention/detection controls, buat revisi baru (Rev 01, 02), ekspor Excel & PDF.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 1 (Checker)</strong></td>
                    <td><strong>M. Ridwan / Rizky Ayu P.</strong> (<code>rizky.ayu</code>)</td>
                    <td>SPV R&D Product Engineering</td>
                    <td>Pemeriksaan teknis desain, kalkulasi dimensi, dan kriteria material.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 2 (Final)</strong></td>
                    <td><strong>Antony</strong> (<code>antony</code>)</td>
                    <td>Department Head Product Engineering</td>
                    <td>Pengesahan final desain produk sebelum rilis ke tahap tooling/molding.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- MODUL QCPC & PICA -->
    <div style="margin-bottom: 10px;">
        <div style="font-weight: bold; font-size: 8.8pt; color: #1e3a8a; margin-bottom: 4px;">
            C. Modul QCPC (Quality Control Process Chart)
        </div>
        <table class="grid-table">
            <thead>
                <tr>
                    <th style="width: 22%;">Tahapan / Peran</th>
                    <th style="width: 28%;">Pejabat / Penanggung Jawab</th>
                    <th style="width: 25%;">Departemen / Jabatan</th>
                    <th style="width: 25%;">Hak Akses Spesifik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Creator (Pembuat)</strong></td>
                    <td>
                        <strong>Ghradika Asmara</strong> (<code>ghradika.a</code>)<br>
                        <strong>M. Andika</strong> (<code>m.andika</code>)<br>
                        atau role: <code>request_qcpc</code> / <code>request_pfmea</code>
                    </td>
                    <td>Quality Assurance / Quality Control</td>
                    <td>Menyusun diagram alir inspeksi, parameter kontrol kualitas, alat ukur, sampling plan, dan frekuensi pengecekan.</td>
                </tr>
                <tr>
                    <td><strong>Hierarki Approver</strong></td>
                    <td>
                        User dengan role:<br>
                        &bull; <code>Supervisor</code> (Check)<br>
                        &bull; <code>Department Head</code> (Approve)
                    </td>
                    <td>QA / Production / Engineering Terkait</td>
                    <td>Validasi standar acceptance criteria, batas toleransi, dan tanda tangan digital dokumen kontrol.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <div style="font-weight: bold; font-size: 8.8pt; color: #1e3a8a; margin-bottom: 4px;">
            D. Modul PICA (Problem Identification and Corrective Action)
        </div>
        <table class="grid-table">
            <thead>
                <tr>
                    <th style="width: 22%;">Tahapan / Peran</th>
                    <th style="width: 28%;">Pejabat / Penanggung Jawab</th>
                    <th style="width: 25%;">Departemen / Jabatan</th>
                    <th style="width: 25%;">Hak Akses Spesifik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Creator (Pembuat)</strong></td>
                    <td>
                        <strong>Kurniawan Sandy</strong> (<code>kurniawan.s</code>)<br>
                        <strong>Juju Juhana</strong> (<code>juju.j</code>)<br>
                        atau role: <code>request_claim</code>
                    </td>
                    <td>Quality Assurance (Customer Claim PIC)</td>
                    <td>Registrasi temuan claim, analisis 5-Why (occurs & flow-out), perumusan temporary & permanent countermeasure, unggah evidence.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 1 (Check)</strong></td>
                    <td><strong>Maulana Ahve Y</strong> (<code>maulana.a</code>)</td>
                    <td>Quality Assurance Section</td>
                    <td>Pengecekan kelengkapan investigasi akar masalah & bukti tindakan sementara.</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 2 (Approval)</strong></td>
                    <td><strong>Teguh Nur Tolib</strong> (<code>teguh.n</code>)</td>
                    <td>Section Head QA</td>
                    <td>Verifikasi efektivitas tindakan permanen & update standar kerja (SOP/IK/CP).</td>
                </tr>
                <tr>
                    <td><strong>Approval Step 3 (Final)</strong></td>
                    <td><strong>Agung Budiyanto</strong> (<code>agung.b</code>)</td>
                    <td>Department Head Quality Assurance</td>
                    <td>Pengesahan penutupan klaim (Closed Status) dan persetujuan respons resmi customer.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- PAGE BREAK UNTUK DAFTAR AKUN & PRINSIP KEAMANAN -->
    <div class="page-break"></div>

    <!-- 4. DAFTAR PENGGUNA TERDAFTAR (REAL USER MAPPING) -->
    <h2 class="section-header">4. Daftar Akun Pengguna Terdaftar dalam Sistem</h2>
    <table class="grid-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 25%;">Nama Lengkap</th>
                <th style="width: 17%;">Username</th>
                <th style="width: 22%;">Departemen</th>
                <th style="width: 30%;">Penetapan Peran (Role Assignment)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $u)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $u['name'] }}</strong></td>
                <td><code>{{ $u['username'] }}</code></td>
                <td>{{ $u['dept'] ?? '-' }}</td>
                <td>
                    @if(in_array('Admin', $u['roles']) || in_array('admin', $u['roles']))
                        <span class="badge badge-admin">Super Admin</span>
                    @endif
                    @if(!empty($u['special_designation']))
                        <span class="badge badge-creator">{{ $u['special_designation'] }}</span>
                    @endif
                    @foreach(array_slice($u['roles'], 0, 3) as $r)
                        @if($r !== 'Admin' && $r !== 'admin')
                            <span class="badge badge-viewer">{{ $r }}</span>
                        @endif
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 5. TATA KELOLA KEAMANAN & INTEGRITAS DATA -->
    <h2 class="section-header">5. Prinsip Keamanan & Integritas Dokumen (Security Governance)</h2>
    <div class="warning-box">
        <strong>Ketentuan Integritas Dokumen:</strong>
        <ol style="margin: 4px 0 0 16px; padding: 0;">
            <li><strong>Sequential Approval Enforced:</strong> Persetujuan dokumen harus mengikuti urutan sekuensial (Step 1 &rarr; Step 2 &rarr; Step n). Sistem menolak tindakan approval jika tahap sebelumnya belum disetujui.</li>
            <li><strong>Locking / Immutability:</strong> Dokumen yang berstatus <em>Waiting Approval</em> atau <em>Approved</em> terkunci otomatis dari segala bentuk pengeditan. Perubahan hanya dapat dilakukan melalui alur <strong>Need Revision</strong> atau penerbitan <strong>Nomor Revisi Baru</strong>.</li>
            <li><strong>Audit Trail & Snapshot Histori:</strong> Setiap kali revisi baru diterbitkan, sistem menyimpan snapshot data JSON lengkap dari revisi sebelumnya untuk menjamin traceability riwayat rekayasa (engineering change history).</li>
            <li><strong>Proteksi Spreadsheet:</strong> File Microsoft Excel (.xlsx) dibatasi ketat hanya untuk akun pembuat resmi (Creator) dan Super Admin guna mencegah kebocoran formula dan manipulasi tabel master di luar sistem.</li>
        </ol>
    </div>

    <!-- TANDA TANGAN / PENGESAHAN DOKUMEN -->
    <table style="width: 100%; margin-top: 25px; border-collapse: collapse; page-break-inside: avoid;">
        <tr>
            <td style="width: 33%; text-align: center; border: 1px solid #cbd5e1; padding: 10px;">
                <div style="font-size: 7.5pt; color: #64748b;">Disiapkan Oleh:</div>
                <div style="margin-top: 35px; font-weight: bold; font-size: 8pt; color: #0f172a;">Engineering & IT Team</div>
                <div style="font-size: 7pt; color: #64748b;">PT Astra Juoku Indonesia</div>
            </td>
            <td style="width: 33%; text-align: center; border: 1px solid #cbd5e1; padding: 10px;">
                <div style="font-size: 7.5pt; color: #64748b;">Diperiksa Oleh:</div>
                <div style="margin-top: 35px; font-weight: bold; font-size: 8pt; color: #0f172a;">Section Head QA / PEME</div>
                <div style="font-size: 7pt; color: #64748b;">Teguh N. / Dedy S.</div>
            </td>
            <td style="width: 34%; text-align: center; border: 1px solid #cbd5e1; padding: 10px;">
                <div style="font-size: 7.5pt; color: #64748b;">Disetujui Oleh:</div>
                <div style="margin-top: 35px; font-weight: bold; font-size: 8pt; color: #0f172a;">Department Head Quality / PE</div>
                <div style="font-size: 7pt; color: #64748b;">Agung B. / Antony / Irfina F.</div>
            </td>
        </tr>
    </table>

    <table class="footer-table">
        <tr>
            <td style="width: 50%;">Generated by Sistem Portal Terpadu PFMEA-DFMEA-QCPC-PICA &bull; PT Astra Juoku Indonesia</td>
            <td style="width: 50%; text-align: right;">Halaman Terarsip Resmi &bull; {{ date('Y-m-d H:i:s') }}</td>
        </tr>
    </table>

</body>
</html>

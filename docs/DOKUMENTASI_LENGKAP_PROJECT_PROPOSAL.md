# DOKUMENTASI LENGKAP PROYEK & PROPOSAL SKRIPSI
## Sistem Informasi Document Management (DFMEA, PFMEA, QCPC & Claim PICA)
**PT Astra Juoku Indonesia - Karawang Plant**

---

## 1. 📌 Identitas Akademik & Pengembang
* **Nama Peneliti/Pengembang:** Agits Syuhada Firdaus
* **Institusi Kampus:** Sekolah Tinggi Teknologi (STT) Wastukancana Purwakarta
* **Program Studi:** Teknik Informatika
* **Tempat Magang / Penelitian:** PT Astra Juoku Indonesia
* **Usulan Judul Proposal Skripsi:**  
  > **"Rancang Bangun Sistem Informasi Document Management Terintegrasi Single Sign-On (SSO) Berbasis AIAG-VDA pada PT Astra Juoku Indonesia"**

---

## 2. 📝 Kata Pengantar Resmi

```text
KATA PENGANTAR

Puji dan syukur penulis panjatkan ke hadirat Allah SWT atas segala rahmat, taufik, dan hidayah-Nya, sehingga penulis dapat menyelesaikan proposal skripsi/tugas akhir yang berjudul "Rancang Bangun Sistem Informasi Document Management Terintegrasi Single Sign-On (SSO) Berbasis AIAG-VDA pada PT Astra Juoku Indonesia" dengan baik dan lancar.

Penyusunan proposal ini merupakan salah satu tahapan akademik yang diajukan untuk memenuhi syarat kelayakan pelaksanaan penelitian Tugas Akhir/Skripsi pada Program Studi Teknik Informatika, Sekolah Tinggi Teknologi (STT) Wastukancana Purwakarta.

Dalam penyusunan proposal ini, penulis menyadari sepenuhnya bahwa keberhasilan penulisan tidak terlepas dari bantuan, arahan, dorongan, serta bimbingan dari berbagai pihak. Oleh karena itu, melalui kesempatan ini penulis menyampaikan rasa terima kasih dan apresiasi yang setinggi-tingginya kepada:

1. Bapak/Ibu Ketua STT Wastukancana Purwakarta, beserta jajaran pimpinan institusi.
2. Bapak/Ibu Ketua Program Studi Teknik Informatika STT Wastukancana Purwakarta.
3. Bapak/Ibu Dosen Pembimbing, yang telah banyak meluangkan waktu, tenaga, dan pikiran untuk memberikan bimbingan, arahan, serta masukan yang sangat berharga dalam penyusunan proposal ini.
4. Bapak/Ibu Dosen dan Staf Pengajar STT Wastukancana Purwakarta, yang telah memberikan bekal ilmu pengetahuan selama masa perkuliahan.
5. Pimpinan dan Manajemen PT Astra Juoku Indonesia, yang telah memberikan izin, kesempatan, dan lingkungan yang kondusif kepada penulis untuk melaksanakan penelitian dan magang industri.
6. Bapak/Ibu Pembimbing Lapangan serta Rekan-rekan Kerja di PT Astra Juoku Indonesia, khususnya tim Product Engineering, Process Engineering, dan IT, atas bimbingan teknis, transfer ilmu, dan kerja samanya selama proses perancangan sistem ini.
7. Kedua Orang Tua dan Keluarga Tercinta, yang tiada henti memberikan doa yang tulus, dukungan moril, materiil, dan kasih sayang yang menjadi motivasi terbesar bagi penulis.
8. Rekan-rekan Mahasiswa Teknik Informatika STT Wastukancana Purwakarta, serta seluruh pihak yang telah membantu secara langsung maupun tidak langsung yang tidak dapat penulis sebutkan satu per satu.

Penulis menyadari bahwa proposal ini masih jauh dari kesempurnaan akibat keterbatasan pengalaman dan pengetahuan. Oleh sebab itu, penulis sangat terbuka menerima kritik dan saran yang membangun demi penyempurnaan laporan ini di masa yang akan datang.

Akhir kata, semoga proposal ini dapat memberikan manfaat nyata, wawasan baru, serta kontribusi positif bagi dunia akademis, institusi kampus, maupun industri manufaktur.

Purwakarta, September 2026

Agits Syuhada Firdaus
```

---

## 3. 🎯 Latar Belakang, Rumusan Masalah & Tujuan

### A. Latar Belakang Masalah
PT Astra Juoku Indonesia merupakan perusahaan manufaktur komponen otomotif yang memproduksi sistem pencahayaan kendaraan (*automotive lighting*). Dalam menjamin mutu produk berstandar global, perusahaan menerapkan serangkaian dokumen teknis dan analisa risiko kegagalan, antara lain **DFMEA**, **PFMEA**, **QCPC**, dan **Claim PICA**.

Sebelum adanya sistem ini, pengelolaan dokumen tersebut memiliki beberapa kendala:
1. **Penyimpanan Tersebar & Rawan Redudansi:** Dokumen disimpan dalam berkas spreadsheet (Excel) terpisah di masing-masing departemen (*silo*), menyebabkan kesulitan sinkronisasi ketika terjadi perubahan desain.
2. **Keterlambatan Proses Persetujuan (*Approval Bottleneck*):** Pengesahan dokumen antar tim *Cross-Functional Team* (CFT) membutuhkan waktu lama karena dilakukan manual secara berantai.
3. **Risiko Kehilangan Jejak Riwayat Revisi:** Catatan perubahan teknik (*Engineering Change Request/Instruction*) sulit dilacak status pemrosesannya (*Processed/Pending*).
4. **Aksesibilitas & Keamanan Data:** Belum adanya autentikasi terpusat yang terintegrasi dengan Portal Utama perusahaan.

### B. Rumusan Masalah
1. Bagaimana merancang dan membangun sistem informasi *Document Management* yang terintegrasi dengan Portal Utama PT Astra Juoku Indonesia menggunakan mekanisme *Single Sign-On (SSO)*?
2. Bagaimana mengimplementasikan standar internasional **AIAG-VDA 7-Step Approach** pada modul DFMEA dan PFMEA berbasis web?
3. Bagaimana membangun alur sinkronisasi data berantai hulu ke hilir (DFMEA $\to$ PFMEA $\to$ QCPC) beserta alur persetujuan multi-level CFT dan notifikasi email otomatis?

### C. Tujuan Penelitian
1. Mengembangkan aplikasi *Document Management* berbasis web menggunakan framework Laravel yang terhubung satu pintu (*SSO*) dengan Portal Utama.
2. Menerapkan standardisasi formulir, matriks *Action Priority (AP)* AIAG-VDA, ekspor PDF/Excel resmi, serta smart import spreadsheet.
3. Mempercepat siklus persetujuan dokumen melalui alur *multi-stage approval* dan notifikasi email *real-time*.

---

## 4. 🌐 Arsitektur Sistem & Integrasi Single Sign-On (SSO)

```mermaid
flowchart TD
    User([Pengguna / Karyawan]) -->|1. Akses & Login| PortalUtama[Portal Utama AJI\nPort 8000: aji_db]
    PortalUtama -->|2. Klik Menu Document Management| IFrameRedirect[Buka Sub-Portal SSO Token]
    IFrameRedirect -->|3. Kirim Token SSO| SubPortal[Sub-Portal PFMEA / Doc Management\nPort 8001: pfmea DB]
    SubPortal -->|4. Validasi Token via API /api/user| PortalUtama
    PortalUtama -->>|5. Respon Data User & Role| SubPortal
    SubPortal -->|6. Login Sesi Terverifikasi| Dashboard[Dashboard & Modul Sistem]
```

* **Portal Utama:** `http://10.14.189.49:8000` (Database `aji_db`)
* **Sub-Portal Document Management:** `http://10.14.189.49:8001` (Database `pfmea`)
* **Mekanisme SSO:**
  * Sub-portal menerima parameter `token` saat dialihkan dari portal utama.
  * Controller `LoginAJIController` memvalidasi keaslian token ke endpoint API `/api/user` portal utama secara aman.
  * Akun pengguna disinkronkan berdasarkan `username`, `npk`, atau `email`, lalu sesi lokal diaktifkan otomatis.

---

## 5. 🧩 4 Modul Utama Sistem

```mermaid
graph LR
    DFMEA["1. DFMEA\n(Design FMEA)"] -->|Sinkronisasi Otomatis| PFMEA["2. PFMEA\n(Process FMEA)"]
    PFMEA -->|Sinkronisasi Titik Kendali| QCPC["3. QCPC\n(QC Process Chart)"]
    ClaimPICA["4. Claim PICA\n(5-Why & Fishbone)"] -.->|Feed Analisa Kualitas| PFMEA
```

### 1. Modul DFMEA (Design Failure Mode and Effects Analysis)
* **Tujuan:** Menganalisa potensi kegagalan pada tahap desain produk dan komponen sebelum proses manufaktur dibuat.
* **Standar:** AIAG-VDA (Item, Function, Failure Mode, Severity, Cause, Occurrence, Detection, Action Priority).
* **Pembuat Dokumen:** Engineer *Product Engineering* (M. Ridwan, Andreas A., Yohanes Y., Andaru D.).
* **Approval (2 Step):** Step 1 (M. Ridwan / User Approver) $\to$ Step 2 (Antony / Dept Head Approver).

### 2. Modul PFMEA (Process Failure Mode and Effects Analysis)
* **Tujuan:** Menganalisa potensi risiko kegagalan pada setiap stasiun kerja / tahapan proses produksi (Man, Machine, Method, Material).
* **Fitur Utama:**
  * Tarik baris otomatis dari dokumen DFMEA yang telah di-approve.
  * Smart Importer Excel (AIAG-VDA 23+ parameter).
  * Perhitungan evaluasi risiko sebelum dan sesudah optimasi (*Action Priority* L/M/H).
* **Pembuat Dokumen:** Mas Hadiid (`hadiid.p` / PEME).
* **Approval Berjenjang CFT (6 Step):**
  1. Step 1: Dedy Sukma Saputra (`dedy.s` / PEME)
  2. Step 2: Jakaria (`jakaria` / Produksi)
  3. Step 3: Riky Sutriadi Putra (`riky.s` / PPIC)
  4. Step 4: Teguh Nur Tolib (`teguh.n` / QA)
  5. Step 5: Ridwan Syarif (`ridwan.s` / PE)
  6. Step 6 (Final): Irfina Febianti (`irfina.f` / Dept Head PEME)

### 3. Modul QCPC (Quality Control Process Chart)
* **Tujuan:** Menetapkan titik kendali parameter proses produksi dan standar inspeksi kualitas harian.
* **Fitur Utama:** Sinkronisasi langsung dari proses dan failure mode pada PFMEA yang telah disetujui.
* **Pembuat Dokumen:** Ghradika Asmara & M. Andika.
* **Approval (2 Step):** Step 1 (Teguh Nur Tolib / QA SPV) $\to$ Step 2 (Agung Budiyanto / Dept Head QA).

### 4. Modul Claim PICA (Problem Identification & Corrective Action)
* **Tujuan:** Menangani insiden klaim mutu kualitas dari customer dengan investigasi terstruktur.
* **Metode Analisis:**
  * **5-Why Analysis:** Investigasi akar masalah berjenjang hingga menemukan *root cause*.
  * **Fishbone Diagram (4M1E):** Man, Machine, Material, Method, Environment.
  * **Tindakan Penanganan:** Tindakan Sementara (*ICA*) & Tindakan Pencegahan Permanen (*PCA*).
  * Upload bukti foto/dokumen investigasi *evidence*.
* **Pembuat Dokumen:** Kurniawan Sandi & Juju Juhana.
* **Approval (3 Step):** Step 1 (Maulana Ahve) $\to$ Step 2 (Teguh Nur Tolib) $\to$ Step 3 (Agung Budiyanto).

---

## 6. 🔒 Matriks Hak Akses & Akun Pengujian

Semua akun pengujian disetel dengan password: **`password`**

| Nama Pengguna | Username | NPK | Peran / Posisi | Modul Utama |
| :--- | :--- | :-: | :--- | :--- |
| **Andreas Adhi Purnawan** | `andreas.a` | 0178 | DFMEA Creator | DFMEA |
| **M. Ridwan** | `ridwan.m` | 0137 | DFMEA Creator & Step 1 Approver | DFMEA |
| **Antony** | `antony` | 0002 | Dept Head Approver (Final) | DFMEA |
| **Hadiid Putra Lokananta** | `hadiid.p` | 0833 | PFMEA Creator | PFMEA |
| **Dedy Sukma Saputra** | `dedy.s` | 0139 | PFMEA Step 1 (PEME) | PFMEA |
| **Jakaria** | `jakaria` | 0807 | PFMEA Step 2 (Produksi) | PFMEA |
| **Riky Sutriadi Putra** | `riky.s` | 0347 | PFMEA Step 3 (PPIC) | PFMEA |
| **Teguh Nur Tolib** | `teguh.n` | 0299 | PFMEA Step 4 / QCPC Step 1 / PICA Step 2 | PFMEA, QCPC, PICA |
| **Ridwan Syarif** | `ridwan.s` | 0320 | PFMEA Step 5 (PE) | PFMEA |
| **Irfina Febianti** | `irfina.f` | 0060 | Dept Head PEME (Final Approval) | PFMEA |
| **Ghradika Asmara** | `ghradika.a` | 0478 | QCPC Creator | QCPC |
| **M. Andika** | `m.andika` | 0512 | QCPC Creator | QCPC |
| **Agung Budiyanto** | `agung.b` | 0012 | Dept/Div Head QA (Final Approval) | QCPC & PICA |
| **Kurniawan Sandi** | `kurniawan.s` | 0389 | Claim PICA Creator | Claim PICA |
| **Juju Juhana** | `juju.j` | 0411 | Claim PICA Creator | Claim PICA |
| **Maulana Ahve** | `maulana.a` | 0501 | Claim PICA Step 1 (QA SPV) | Claim PICA |
| **Admin Portal AJI** | `ajisatu` | 0001 | Superadmin (Full Access) | Seluruh Sistem |
| **Operator / General Member** | *(User lain)* | - | Viewer (Hanya baca dokumen approved & PDF) | Read-Only Mode |

---

## 7. 📧 Kebijakan Notifikasi & Keamanan Otomatis

1. **Notifikasi Persetujuan Akhir (*Final Approved*):** Dikirim ke pembuat dokumen saat dokumen disetujui penuh oleh Dept Head.
2. **Notifikasi Penolakan (*Rejection*):** Dikirim ke pembuat dokumen lengkap dengan alasan dan catatan perbaikan.
3. **Peringatan Darurat Hulu ke Hilir (*Emergency Warning*):** Jika dokumen DFMEA/PFMEA yang **sudah berstatus Full Approved diedit kembali**, sistem otomatis mengirimkan email peringatan ke seluruh anggota tim CFT terkait.
4. **Tautan Keamanan Otomatis (*Signed Route URL*):** Tombol aksi pada email dilengkapi URL bertanda tangan kriptografis untuk verifikasi cepat tanpa risiko pemalsuan request.
5. **Penyaringan Anti-Spam Superadmin:** Menghindarkan admin dari email *self-notification* yang berulang saat melakukan pemeliharaan data.

---

## 8. 💻 Spesifikasi Teknologi (Tech Stack)

* **Backend:** PHP 8.x, Framework Laravel
* **Frontend:** Blade Templating, Vanilla CSS, Bootstrap 5 / MetisMenu, JavaScript / AJAX
* **Database:** MySQL (Relasional dengan Foreign Keys, Indexing, dan Soft Deletes)
* **Komponen & Library Utama:**
  * `PhpOffice/PhpSpreadsheet`: Pengolahan data import/export Excel AIAG-VDA
  * `barryvdh/laravel-dompdf`: Generator dokumen PDF resmi dengan format KOP surat dan lembar tanda tangan
  * `spatie/laravel-permission`: Manajemen Role-Based Access Control (RBAC)
  * `GuzzleHttp`: Klien HTTP untuk validasi token SSO ke Portal Utama
  * `SMTP / Mailpit`: Layanan pengiriman notifikasi email otomatis

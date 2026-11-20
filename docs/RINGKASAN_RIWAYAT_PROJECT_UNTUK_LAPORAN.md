# DOKUMEN RIWAYAT & DETAIL PROYEK PENGEMBANGAN SISTEM
## Untuk Sumber Penyusunan Laporan Magang / Skripsi / Proyek Akhir

---

## 1. 📋 Identitas & Profil Proyek
* **Nama Pengembang / Peneliti:** Agits Syuhada Firdaus
* **Institusi Pendidikan:** Sekolah Tinggi Teknologi (STT) Wastukancana Purwakarta
* **Program Studi:** Teknik Informatika
* **Perusahaan Tempat Magang/Studi Kasus:** PT Astra Juoku Indonesia (Karawang Plant) – Produsen Sistem Pencahayaan Otomotif (*Automotive Lighting Component*)
* **Departemen Terkait:** Product Engineering (PE), Process Engineering (PEME), Quality Assurance (QA), PPIC, Produksi, & IT
* **Usulan Judul Laporan/Skripsi:**  
  > *"Rancang Bangun Sistem Informasi Document Management Terintegrasi Single Sign-On (SSO) Berbasis AIAG-VDA pada PT Astra Juoku Indonesia"*

---

## 2. 🎯 Latar Belakang, Masalah & Tujuan

### Masalah Sebelum Sistem Dibangun:
1. **Silo Spreadsheet (Redudansi & Inkonsistensi Data):** Dokumen analisis risiko kualitas (DFMEA, PFMEA, QCPC) dikelola secara manual menggunakan file Microsoft Excel terpisah di tiap departemen. Perubahan desain sering tidak terupdate ke proses manufaktur.
2. **Approval Bottleneck:** Persetujuan dokumen antar tim lintas divisi (*Cross-Functional Team* / CFT) memakan waktu lama karena tanda tangan manual secara fisik/estafet email tak terpantau.
3. **Pencatatan Riwayat Revisi Lemah:** Nomor revisi dan riwayat perubahan teknik (*Engineering Change*) tidak terpantau status implementasinya (*Pending/Processed*).
4. **Autentikasi Terpisah:** Belum ada integrasi dengan Portal Intranet Utama perusahaan.

### Solusi & Tujuan Sistem:
1. Membangun sistem *Document Management System* berbasis web (Laravel) yang terintegrasi secara *Single Sign-On (SSO)* dengan Portal Utama PT Astra Juoku Indonesia.
2. Menerapkan standardisasi internasional **AIAG-VDA (7-Step Approach)** untuk analisis risiko kegagalan produk dan proses dengan matriks *Action Priority* (High, Medium, Low).
3. Mengotomatisasi alur data berantai: **DFMEA (Desain) $\to$ PFMEA (Proses) $\to$ QCPC (Kontrol Kualitas)**, serta integrasi investigasi mutu **Claim PICA (5-Why & Fishbone)**.
4. Mempercepat validasi dengan alur persetujuan multi-level CFT, notifikasi email otomatis real-time, dan ekspor dokumen PDF resmi bertanda tangan digital.

---

## 3. 🌐 Arsitektur Sistem & Integrasi Single Sign-On (SSO)

```mermaid
flowchart TD
    User([Pengguna / Karyawan]) -->|1. Login Portal| PortalUtama[Portal Utama AJI\nPort 8000: aji_db]
    PortalUtama -->|2. Akses Menu Doc Management| SSOHandshake[Kirim Token Sanctum / Token SSO]
    SSOHandshake -->|3. Validasi Token ke API /api/user| SubPortal[Sub-Portal PFMEA\nPort 8001: pfmea DB]
    SubPortal -->|4. Resolve NPK / Username & Role| LocalSession[Sesi Login Terverifikasi]
    LocalSession -->|5. Akses Modul Sesuai Hak Akses| ModulSystem[DFMEA | PFMEA | QCPC | Claim PICA]
```

* **Portal Utama:** `http://10.14.179.50:8000` (Database: `aji_db`)
* **Sub-Portal Document Management:** `http://10.14.179.50:8001` (Database: `pfmea`)
* **Mekanisme Integrasi:**
  * LoginAJIController menerima parameter token saat dialihkan dari portal utama.
  * Menggunakan endpoint API `/api/user` portal utama untuk verifikasi identitas (NPK, username, department, position).
  * Auto-mapping role pengguna berbasis Spatie Permission dan data jabatan dinamis.

---

## 4. 🧩 Modul & Fitur Teknis Utama

### A. Modul DFMEA (Design Failure Mode and Effects Analysis)
* **Fungsi:** Analisis potensi kegagalan pada tahap desain komponen produk otomotif.
* **Fitur:**
  * Input parameter AIAG-VDA (Item, Function, Failure Mode, Effect, Severity, Cause, Occurrence, Detection, Action Priority).
  * Smart Import Excel Standar Juoku (validasi struktur kolom otomatis, replace mode, max 15MB).
  * Tabel Riwayat Revisi dengan checklist pemrosesan (`is_processed`).
  * Ekspor PDF resmi (KOP PT Astra Juoku Indonesia & lembar tanda tangan checker/approver) dan Ekspor Excel.
* **Alur Approval (2 Step):**
  1. *Step 1 (Check / SPV):* M. Ridwan (`ridwan.m` / User Approver)
  2. *Step 2 (Final Approval):* Antony (`antony` / Dept Head Approver)

### B. Modul PFMEA (Process Failure Mode and Effects Analysis)
* **Fungsi:** Analisis potensi risiko kegagalan pada tahapan proses manufaktur di lini produksi.
* **Fitur:**
  * **Sinkronisasi Otomatis:** Tarik data langsung dari dokumen DFMEA yang telah Full Approved.
  * Formula otomatis evaluasi risiko sebelum dan sesudah tindakan penanganan (*Action Priority* L/M/H).
  * Smart Import Excel AIAG-VDA (23+ parameter kolom).
  * Tabel histori revisi terproteksi.
* **Alur Persetujuan Lintas Divisi (CFT 6 Step Approval):**
  1. *Step 1:* Dedy Sukma Saputra (`dedy.s` / PEME)
  2. *Step 2:* Jakaria (`jakaria` / Produksi)
  3. *Step 3:* Riky Sutriadi Putra (`riky.s` / PPIC)
  4. *Step 4:* Teguh Nur Tolib (`teguh.n` / QA)
  5. *Step 5:* Ridwan Syarif (`ridwan.s` / PE)
  6. *Step 6 (Final Approval):* Irfina Febianti (`irfina.f` / Dept Head PEME)

### C. Modul QCPC (Quality Control Process Chart)
* **Fungsi:** Menetapkan parameter kendali kualitas, frekuensi inspeksi, dan metode pengukuran harian.
* **Fitur:**
  * Sinkronisasi titik kontrol langsung dari Failure Mode PFMEA yang telah disetujui.
  * Import CSV/Excel & histori revisi terproteksi.
  * Ekspor PDF lembar kendali mutu dan Excel.
* **Alur Approval (2 Step):**
  1. *Step 1 (Check):* Teguh Nur Tolib (`teguh.n` / QA SPV)
  2. *Step 2 (Final Approval):* Agung Budiyanto (`agung.b` / Dept Head QA)

### D. Modul Claim PICA (Problem Identification & Corrective Action)
* **Fungsi:** Penanganan klaim mutu kualitas dari customer dengan investigasi terstruktur.
* **Fitur:**
  * **Analisis 5-Why:** Investigasi berjenjang hingga menemukan akar masalah (*Root Cause*).
  * **Fishbone Diagram (4M1E):** Pengelompokan faktor Man, Machine, Material, Method, Environment.
  * **Tindakan Penanganan:** Tindakan Sementara (*Interim Corrective Action - ICA*) dan Tindakan Pencegahan Permanen (*Permanent Corrective Action - PCA*).
  * Upload bukti investigasi (*Evidence upload*).
  * Ekspor PDF lembar klaim resmi dengan 3 otorisasi tanda tangan.
* **Alur Approval (3 Step):**
  1. *Step 1 (Check):* Maulana Ahve (`maulana.a` / QA SPV)
  2. *Step 2 (Approval):* Teguh Nur Tolib (`teguh.n` / QA Head)
  3. *Step 3 (Final Approval):* Agung Budiyanto (`agung.b` / Div Head QA)

### E. Viewer Mode (Read-Only)
* Karyawan lini produksi atau pengguna tanpa peran pembuat/penyetujui otomatis masuk ke mode baca (*read-only*), hanya bisa melihat dokumen *Full Approved* dan mengunduh PDF lembar kerja.

---

## 5. 📧 Sistem Notifikasi & Keamanan Email Otomatis

1. **Notifikasi Approval Berantai:** Email otomatis dikirim ke approver step berikutnya saat step sebelumnya selesai disetujui.
2. **Deep-Link & Auto-Login Segera:** Email dilengkapi *Signed Route URL* dan direct deep linking sehingga approver dapat langsung mengakses dokumen dari email.
3. **Notifikasi Persetujuan Akhir (*Final Approved*):** Dikirim ke pembuat dokumen saat dokumen selesai disetujui penuh.
4. **Notifikasi Lintas Portal (Hulu ke Hilir):**
   * Saat DFMEA Full Approved $\to$ Mengirim notifikasi ke Mas Hadiid (Pembuat PFMEA).
   * Saat PFMEA Full Approved $\to$ Mengirim notifikasi ke Mas Ghradika (Pembuat QCPC).
5. **Emergency Warning:** Jika dokumen yang berstatus Full Approved diedit kembali, sistem otomatis mengirimkan peringatan darurat ke seluruh anggota CFT terkait.
6. **Anti-Spam Filter:** Filter pengecualian bagi superadmin (`ajisatu`) agar tidak terkena *self-loop notification*.

---

## 6. ⚡ Optimasi Performa & Kualitas Kode (Engineering Best Practices)

1. **Service Layer Architecture & DTO:** Memisahkan logika bisnis kompleks dari Controller ke Service class (`DfmeaService`, `PfmeaService`, dll.) untuk meningkatkan *maintainability* dan *clean code*.
2. **Database B-Tree Indexing:** Menambahkan index pada kolom relasi, tanggal, nomor revisi, dan status approval di tabel `dfmea_headers`, `pfmea_headers`, `qcpc_headers`, dan `pica`.
3. **Bulk Batch Inserts:** Mengoptimalkan proses simpan dan approval beruntun menggunakan batch insert, mengurangi puluhan query redundant menjadi 1 query tunggal.
4. **Eager Loading & Permission Caching:** Mencegah masalah *N+1 Query Problem* pada index dokumen dan caching hak akses per sesi.
5. **Frontend UX & Safety:**
   * Debounce dan locking spinner pada tombol submit untuk mencegah duplikasi data.
   * Pemblokiran tombol download PDF pada detail dokumen saat sedang dalam tahap revisi aktif (*Revision Stage*).
   * Peningkatan batas maksimal upload Excel dari 10MB menjadi 15MB.

---

## 7. 👥 Matriks Hak Akses & Akun Pengujian

| Nama Lengkap | Username | NPK | Peran / Jabatan | Modul Utama |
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
| **Ghradika Asmara** | `ghradika.a` | 0478 | QCPC Creator / APQP | QCPC |
| **M. Andika** | `m.andika` | 0512 | QCPC Creator | QCPC |
| **Agung Budiyanto** | `agung.b` | 0012 | Dept/Div Head QA (Final Approval) | QCPC & PICA |
| **Kurniawan Sandi** | `kurniawan.s` | 0389 | Claim PICA Creator | Claim PICA |
| **Juju Juhana** | `juju.j` | 0411 | Claim PICA Creator | Claim PICA |
| **Maulana Ahve** | `maulana.a` | 0501 | Claim PICA Step 1 (QA SPV) | Claim PICA |
| **Admin Portal AJI** | `ajisatu` | 0001 | Superadmin (Full Access) | Seluruh Sistem |

---

## 8. 🛠️ Spesifikasi Teknologi (Tech Stack)

* **Backend Framework:** PHP 8.x, Laravel 8/9/10
* **Frontend:** Blade Templating, HTML5, Vanilla CSS, Bootstrap 5, jQuery, Select2, FontAwesome 6
* **Database:** MySQL (Relasional dengan Foreign Keys, B-Tree Indexes, Soft Deletes)
* **Library & Packages:**
  * `PhpOffice/PhpSpreadsheet`: Pengolahan data import/export Excel AIAG-VDA
  * `barryvdh/laravel-dompdf`: Generator laporan PDF ber-KOP resmi dan tanda tangan digital
  * `spatie/laravel-permission`: Manajemen *Role-Based Access Control* (RBAC)
  * `GuzzleHttp`: Integrasi API RESTful SSO ke Portal Utama
  * `Laravel Mail & SMTP`: Dispatching notifikasi email otomatis
* **Testing:** PHPUnit / Feature & Unit Tests

---

## 9. 📜 Riwayat Milestone & Log Perkembangan (Changelog)

* **Tahap 1: Inisiasi & Integrasi SSO Portal Utama**
  * Konfigurasi tabel `sub_websites` di database portal `aji_db`.
  * Implementasi handshake token login via Sanctum API pada `LoginAJIController`.
* **Tahap 2: Standardisasi AIAG-VDA & Alur Bisnis DFMEA, PFMEA, QCPC**
  * Implementasi formulir 7-langkah AIAG-VDA dan perhitungan matriks *Action Priority*.
  * Integrasi sinkronisasi otomatis hulu ke hilir (DFMEA $\to$ PFMEA $\to$ QCPC).
* **Tahap 3: Modul Investigasi Mutu Claim PICA**
  * Implementasi analisis 5-Why, Fishbone (4M1E), formulir tindakan ICA/PCA, dan upload berkas bukti (*evidence*).
* **Tahap 4: Alur Persetujuan Bertingkat (Sequential Multi-Stage CFT Approval)**
  * Penerapan approval 2-step (DFMEA & QCPC), 6-step CFT (PFMEA), dan 3-step (PICA).
  * Pengesahan dinamis berdasarkan jabatan riil dari database SSO.
* **Tahap 5: Otomasi Notifikasi Email & Deep Linking**
  * Pengiriman email persetujuan, penolakan, dan peringatan darurat hulu ke hilir.
  * Direct deep linking login otomatis menggunakan *Signed Route*.
* **Tahap 6: Ekspor/Impor & Keamanan Dokumen**
  * Generator PDF resmi dengan KOP dan kolom tanda tangan status *CHECKED* / *APPROVED*.
  * Smart Importer Excel (limit 15MB, replace mode).
  * Proteksi unduh PDF selama masa revisi aktif.
* **Tahap 7: Refactoring, Optimasi Query & Pengujian Unit**
  * Pemisahan Service Layer, batch inserts, indeks database, pencegahan *N+1 query*, serta pembuatan unit/feature test suite.

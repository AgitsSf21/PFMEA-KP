# Panduan Integrasi Hak Akses, Role & Otorisasi Sub-Portal Document Management
**Dokumentasi Resmi untuk Integrasi dengan Portal Utama AJI (Core Portal Main)**

---

## 1. 📌 Ringkasan Arsitektur Integrasi
Sub-portal **Document Management** mengelola 4 modul dokumen teknis & kualitas manufaktur:
1. **DFMEA** (*Design Failure Mode and Effects Analysis*)
2. **PFMEA** (*Process Failure Mode and Effects Analysis*)
3. **QCPC** (*Quality Control Process Chart*)
4. **PICA** (*Problem Identification and Corrective Action*)

Autentikasi menggunakan **SSO Portal AJI** via `LoginAJIController`. Role dan identitas user disinkronisasi dari Portal Utama ke database Sub-Portal ini.

---

## 2. 🛡️ Matriks Role Spatie & Hak Akses Global

| Role Spatie | Modul Terkait | Hak Akses Utama |
| :--- | :--- | :--- |
| **`Admin` / `admin`** | Semua Modul | Full CRUD, Override Approval, Bypass Restriction, Kelola Master Data & User. |
| **`request_dfmea`** | DFMEA | Membuat dokumen DFMEA, Edit Draft/Revisi, Import & Export Excel DFMEA. |
| **`request_pfmea`** | PFMEA & QCPC | Membuat dokumen PFMEA, Edit Draft/Revisi, Import & Export Excel PFMEA & QCPC. |
| **`request_qcpc`** | QCPC | Membuat dokumen QCPC, Tarik/Mapping data dari PFMEA, Import & Export Excel QCPC. |
| **`request_claim`** | PICA | Membuat dokumen PICA Claim, Input Temuan & Analisa, Export Excel PICA. |
| **`Staff` / `Member` / `Viewer`** | Semua Modul | **Read-Only**: Melihat daftar & detail dokumen, Mengunduh dokumen resmi dalam format **PDF**. |

---

## 3. 👥 Matriks Hak Akses, Alur Approval & User Otoritas per Modul

### A. DFMEA (Design FMEA)
* **Creator / PIC Project**:
  * Role: `request_dfmea` atau `Admin`
  * Username Resmi: `ridwan.m` (M. Ridwan), `yohanes.y` (Yohanes), `andreas.a` (Andreas), `andaru.d` (Andaru)
  * Izin: Create, Update, Delete Draft, Upload/Download Excel, Sync ke PFMEA.
* **Checker (Step 1)**: Assigned Checker / Engineer (Review & Catatan Revisi).
* **Approver (Step 2)**: Section Head Terkait.
* **Final Approver (Step 3)**: `antony` (Antony - Dept Head).
* **Viewer**: Seluruh user lain (Hanya Read & Download PDF).

---

### B. PFMEA (Process FMEA)
* **Creator (PEME)**:
  * Role: `request_pfmea` atau `Admin`
  * Username Resmi: `hadiid.p` (Hadiid Putra Lokananta)
  * Izin: Create, Update, Delete Draft, Upload/Download Excel, Auto-Pipeline ke QCPC.
* **CFT (Cross Functional Team) 6-Step Approval Sequence**:
  1. **Step 1 (Check PEME)**: `dedy.s` (Dedy Sukma Saputra)
  2. **Step 2 (Produksi)**: `jakaria` (Jakaria)
  3. **Step 3 (PPIC)**: `riky.s` (Riky Sutriadi Putra)
  4. **Step 4 (QA)**: `teguh.n` (Teguh Nur Tolib)
  5. **Step 5 (PE)**: `ridwan.s` (Ridwan Syarif)
  6. **Step 6 (Dept Head PEME / Final)**: `irfina.f` (Irfina Febianti)
* **Viewer**: Seluruh user lain (Hanya Read & Download PDF).

---

### C. QCPC (Quality Control Process Chart)
* **Creator**:
  * Role: `request_qcpc`, `request_pfmea`, atau `Admin`
  * Username Resmi: `ghradika.a` (Ghradika Anggoro), `m.andika` (M. Andika)
  * Izin: Create, Sinkronisasi data dari PFMEA yang approved, Tambah baris dinamis, Upload/Download Excel.
* **Approver**:
  * **Step 1 (Check)**: Section Head QA / Terkait (`teguh.n`)
  * **Step 2 (Final Approval)**: Dept Head Terkait (`irfina.f` / Dept Head)
* **Viewer**: Seluruh user lain (Hanya Read & Download PDF).

---

### D. PICA (Problem Identification & Corrective Action)
* **Creator (Claim PIC)**:
  * Role: `request_claim` atau `Admin`
  * Username Resmi: `kurniawan.s` (Kurniawan Sandy), `juju.j` (Juju Juhana)
  * Izin: Create Dokumen PICA, Input Claim & Root Cause, Edit Detail, Export Excel PICA.
* **3-Step Approval Workflow**:
  * **Step 1 (Check)**: `maulana.a` (Maulana Ahve Yunas)
  * **Step 2 (Approval)**: `teguh.n` (Teguh Nur Tolib - Section Head QA)
  * **Step 3 (Final Approval)**: `agung.b` (Agung Budiyanto - Dept Head QA)
* **Support Team & PIC Detail**: Sesuai penugasan personil per action item perbaikan.
* **Viewer**: Seluruh user lain (Hanya Read & Download PDF).

---

## 4. 📄 Kebijakan Keamanan Export Dokumen

1. **Format Excel (`.xlsx`)**:
   * **DIBATASI KETAT**: Hanya dapat diunduh oleh **Creator Resmi** dokumen tersebut dan **Admin**.
   * Tujuan: Menjaga integritas formula dan template master spreadsheet.
2. **Format PDF (`.pdf`)**:
   * **DAPAT DIAKSES SEMUA USER** (*Creator, Approver, Viewer*).
   * Tujuan: Sebagai salinan resmi (*controlled copy*) yang siap cetak / dibaca.

---

## 5. 🔄 Parameter Data User yang Dibutuhkan dari Portal Utama (SSO Payload)

Saat user melakukan login SSO dari Portal Utama ke Sub-Portal Document Management, data user disinkronkan dengan field berikut:
* `npk` *(string)*: Nomor Pokok Karyawan
* `username` *(string)*: Identifier unik login
* `name` *(string)*: Nama lengkap user
* `email` *(string)*: Email resmi user
* `dept_id` *(foreign key)*: ID Departemen
* `detail_dept_id` *(foreign key)*: ID Sub-Departemen / Section
* `position_id` *(foreign key)*: ID Jabatan / Posisi
* `roles` *(array of string)*: Role Spatie yang dimiliki user di Portal Utama (misal: `['request_claim']`, `['request_pfmea']`, dll).

---

## 6. 📝 Standar Nomor Revisi Dokumen

* **Rilis Perdana**: `No Rev (Original Release)` dengan Kategori `New (Rilis Baru / Awal)`.
* **Revisi Berikutnya**: Berurutan mulai dari `Rev. 01`, `Rev. 02`, `Rev. 03`, dst dengan Kategori `Engineering Change Request (Internal)` atau `Engineering Change Instruction (Customer)`.
* Opsi `Rev. 00` sudah ditiadakan agar penomoran konsisten dan tidak ambigu.

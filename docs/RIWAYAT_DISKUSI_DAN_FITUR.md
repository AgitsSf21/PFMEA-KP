# Rangkuman Lengkap Riwayat Diskusi, Keputusan Sistem & Matriks Hak Akses PFMEA

**PT Astra Juoku Indonesia**  
*Dokumen ini berisi rangkuman seluruh arsitektur, integrasi SSO, matriks hak akses per modul, daftar akun pengguna, dan alur notifikasi email untuk referensi saat berpindah perangkat.*

---

## 1. 🌐 Integrasi Single Sign-On (SSO) Portal Utama & Sub-Portal
* **Portal Utama:** `http://10.14.179.50:8000` (`portal-AJI`)
* **Sub-Portal Document Management:** `http://10.14.179.50:8001` (`pfmea`)
* **Konfigurasi Tabel `sub_websites` (Database `aji_db`):**
  * `name`: Document Management
  * `link`: `http://10.14.179.50:8001`
  * `departments`: `["semua"]`
  * `positions`: `["semua"]`
  * `users`: `["semua"]`
  * `role`: `NULL` *(Wajib `NULL` agar tidak mengunci kartu portal menjadi "No Access")*
  * `status`: `0` *(Sesuai standar portal aktif lain seperti Work Order)*
* **Penanganan Token di Sub-Portal (`LoginAJIController`):**
  * Sub-portal membaca token login via Sanctum API, Base64 decoded, atau direct token.
  * Pencocokan user dilakukan fleksibel via `username`, `npk`, atau `email`.
  * **Catatan Penting:** Login via bypass route di portal utama tidak membuat session token Sanctum. Untuk menguji SSO, wajib login menggunakan form login normal.

---

## 2. 🏛️ Matriks Hak Akses & Alur Persetujuan (Approval)

### Superadmin
* **Akun:** `ajisatu` (`admin@gmail.com`)
* **Akses:** Full Control seluruh modul (DFMEA, PFMEA, QCPC, Claim PICA), master data, dan audit log.

### A. DFMEA (Design FMEA)
* **Pembuat (Creator / Role `request_dfmea`):**
  * M. Ridwan (`ridwan.m`)
  * Yohanes Yerusalem (`yohanes.y`)
  * Andreas Adhi Purnawan (`andreas.a`)
  * M. Andaru Dwi Diva (`andaru.d`)
* **Alur Approval (2 Step):**
  * **Step 1 (Check / SPV):** M. Ridwan (`ridwan.m`) — Role `User Approver`
  * **Step 2 (Final Approval):** Antony (`antony`) — Role `Dept Head Approver`
* **Fitur:** Input Form Manual, Import Excel Standar Juoku, Tabel Riwayat Revisi (dengan checklist `is_processed`), Ekspor PDF (Kop TTD) & Excel.
* **Aturan Revisi:** Setiap engineer hanya bisa mengelola dan menceklis riwayat revisi pada dokumen buatannya sendiri.

### B. PFMEA (Process FMEA)
* **Pembuat (Creator / Role `request_pfmea`):**
  * Mas Hadiid (`hadiid.p` / Hadiid Putra Lokananta)
* **Alur Approval CFT (6 Step):**
  * **Step 1:** Dedy Sukma Saputra (`dedy.s` / PEME)
  * **Step 2:** Jakaria (`jakaria` / Produksi)
  * **Step 3:** Riky Sutriadi Putra (`riky.s` / PPIC)
  * **Step 4:** Teguh Nur Tolib (`teguh.n` / QA)
  * **Step 5:** Ridwan Syarif (`ridwan.s` / PE)
  * **Step 6 (Final Approval):** Irfina Febianti (`irfina.f` / Dept Head PEME)
* **Fitur:** Input Manual, Import Excel, Sinkronisasi Manual dari DFMEA Approved, Tabel Riwayat Revisi, Ekspor PDF (6 TTD) & Excel.

### C. QCPC (QC Process Chart)
* **Pembuat (Creator):**
  * Ghradika Asmara (`ghradika.a`) & M. Andika (`m.andika`)
  * Metode: Manual Form, Sinkronisasi Manual dari PFMEA, atau Import CSV.
* **Alur Approval (2 Step):**
  * **Step 1 (Check):** Teguh Nur Tolib (`teguh.n` / QA SPV)
  * **Step 2 (Final Approval):** Agung Budiyanto (`agung.b` / Dept Head QA)
* **Fitur:** Tabel Titik Kendali Kualitas, Histori Revisi, Ekspor PDF & Excel.

### D. Claim PICA (Quality Claim Report)
* **Pembuat (Creator / Role `request_claim`):**
  * Kurniawan Sandi (`kurniawan.s`) & Juju Juhana (`juju.j`)
* **Alur Approval (3 Step):**
  * **Step 1 (Check):** Maulana Ahve (`maulana.a` / QA SPV)
  * **Step 2 (Approval):** Teguh Nur Tolib (`teguh.n` / QA Head)
  * **Step 3 (Final Approval):** Agung Budiyanto (`agung.b` / Div Head QA)
* **Fitur:** Analisa 5-Why, Fishbone (4M1E), Tindakan Penanganan (ICA & PCA), Upload Foto Bukti Evidence, Ekspor PDF Laporan Resmi 3 TTD & Excel. *(Tanpa tabel sub-revisi karena merupakan laporan insiden kualitas).*

### E. Operator / General Member (Viewer Mode)
* Karyawan produksi / user lain tanpa role di atas otomatis masuk ke **Viewer Mode (Read-Only)**.
* Hanya dapat melihat dokumen yang berstatus **Full Approved** dan mengunduh berkas PDF lembar kerja. Tombol Add/Edit/Delete/Approve otomatis disembunyikan.

---

## 3. 📧 Kebijakan Notifikasi Email
1. **Email Final Approved:** Hanya dikirim ke **Pembuat Dokumen (Creator)** saat dokumen disetujui penuh oleh Final Approver.
2. **Email Rejection:** Dikirim ke **Pembuat Dokumen (Creator)** jika ada penolakan beserta catatan perbaikan.
3. **Email Emergency Warning (Hulu ke Hilir):** HANYA dikirim jika dokumen yang **sudah Full Approved diedit kembali**. Email peringatan dikirim ke seluruh tim CFT terkait (DFMEA, PFMEA, QCPC).
4. **Anti-Spam Superadmin:** Superadmin `ajisatu` disaring agar tidak menerima email self-notification saat melakukan edit/approval.
5. **Auto-Login:** Email dilengkapi tombol bertanda tangan keamanan (*Signed Route URL*) untuk membuka dokumen tanpa login manual.

---

## 4. 🔑 Data Akun & Password Default untuk Pengujian
Seluruh akun pengujian di bawah ini telah disetel password-nya menjadi: **`password`**

| Nama | Username | NPK | Peran / Jabatan |
| :--- | :--- | :-: | :--- |
| Andreas Adhi Purnawan | `andreas.a` | 0178 | DFMEA Creator |
| M. Ridwan | `ridwan.m` | 0137 | DFMEA Creator & Checker Step 1 |
| Antony | `antony` | 0002 | DFMEA Final Approver (Dept Head) |
| Hadiid Putra Lokananta | `hadiid.p` | 0833 | PFMEA Creator |
| Dedy Sukma Saputra | `dedy.s` | 0139 | PFMEA Step 1 (PEME) |
| Jakaria | `jakaria` | 0807 | PFMEA Step 2 (Produksi) |
| Riky Sutriadi Putra | `riky.s` | 0347 | PFMEA Step 3 (PPIC) |
| Teguh Nur Tolib | `teguh.n` | 0299 | PFMEA Step 4 / QCPC Check / PICA Approve |
| Ridwan Syarif | `ridwan.s` | 0320 | PFMEA Step 5 (PE) |
| Irfina Febianti | `irfina.f` | 0060 | PFMEA Final Approver (Dept Head) |
| Ghradika Asmara | `ghradika.a` | 0478 | QCPC Creator / APQP |
| M. Andika | `m.andika` | 0512 | QCPC Creator |
| Agung Budiyanto | `agung.b` | 0012 | QCPC & PICA Final Approver |
| Kurniawan Sandi | `kurniawan.s` | 0389 | Claim PICA Creator |
| Juju Juhana | `juju.j` | 0411 | Claim PICA Creator |
| Maulana Ahve | `maulana.a` | 0501 | Claim PICA Step 1 (Check) |
| Admin Portal AJI | `ajisatu` | 0001 | Superadmin |

---

## 5. 🛠️ Perintah Git & Perpindahan Perangkat
* **Push ke GitHub:**
  ```bash
  git add .
  git commit -m "feat: integrasi SSO portal utama, perbaikan token login, dan diagram hak akses"
  git push origin update-feature-v2
  ```
* **Tarik Update di Laptop Baru:**
  ```bash
  git checkout update-feature-v2
  git pull origin update-feature-v2
  php artisan config:clear
  ```

# 📋 Dokumentasi Refactoring & Panduan Sinkronisasi GitHub

Dokumen ini berisi rangkuman lengkap perubahan arsitektur kode (Refactoring ke *Thin Controller*, *Form Request*, *DTO*, dan *Domain Service*) untuk disalin ke laptop perusahaan, beserta panduan perintah Git untuk melakukan update proyek di laptop kantor.

---

## 🌟 1. Rangkuman Refactoring yang Dilakukan

### A. Standar Lingkungan
- **Runtime Target**: PHP 8.0.30 (Eksklusif kompatibel dengan server staging/production).
- **Aturan Ketat**: Tanpa fitur PHP 8.1+ (`readonly` properti, native `enum`, return type `never` tidak digunakan; diganti dengan konstanta kelas `public const`).
- **Integritas Kode**: Seluruh **82 automated tests** (`php artisan test`) lulus 100% tanpa ada fitur yang rusak (*Zero Regression*).

---

### B. Folder Baru yang Dibuat

1. **`app/Constants/`**
   - `DocumentStatus.php` $\rightarrow$ Menampung konstanta status dokumen (`Draft`, `On Progress`, `Approved`, `Rejected`).
   - `ApprovalStatus.php` $\rightarrow$ Menampung konstanta status tahapan approval (`pending`, `approved`, `rejected`).

2. **`app/Traits/`**
   - `ExceptionHandlerTrait.php` $\rightarrow$ Mengelola transaksi database otomatis (`executeInTransaction`) dan penanganan email aman (`executeSafely`) agar kegagalan jaringan email tidak menggagalkan penyimpanan dokumen.

3. **`app/DTO/` (Data Transfer Objects)**
   - `app/DTO/Dfmea/`: `StoreDfmeaDto.php`, `UpdateDfmeaDto.php`, `RejectDocumentDto.php`
   - `app/DTO/Pfmea/`: `StorePfmeaDto.php`, `UpdatePfmeaDto.php`, `MasterApprovePfmeaDto.php`, `MasterRejectPfmeaDto.php`
   - `app/DTO/Qcpc/`: `StoreQcpcDto.php`, `UpdateQcpcDto.php`, `RejectQcpcDto.php`
   - `app/DTO/Pica/`: `StorePicaDto.php`, `UpdatePicaDto.php`, `PicaApprovalActionDto.php`
   - `app/DTO/Revision/`: `RevisionDto.php`

4. **`app/Http/Requests/` (Form Requests)**
   - `app/Http/Requests/Dfmea/`: `StoreDfmeaRequest.php`, `UpdateDfmeaRequest.php`, `RejectDfmeaRequest.php`
   - `app/Http/Requests/Pfmea/`: `StorePfmeaRequest.php`, `UpdatePfmeaRequest.php`, `MasterApprovePfmeaRequest.php`, `MasterRejectPfmeaRequest.php`
   - `app/Http/Requests/Qcpc/`: `StoreQcpcRequest.php`, `UpdateQcpcRequest.php`, `RejectQcpcRequest.php`
   - `app/Http/Requests/Pica/`: `StorePicaRequest.php`, `UpdatePicaRequest.php`, `PicaApprovalActionRequest.php`, `ApproveSupportTeamRequest.php`, `ApprovePicDetailRequest.php`
   - `app/Http/Requests/Revision/`: `StoreRevisionRequest.php`, `UpdateRevisionRequest.php`

5. **`app/Services/` (Domain Business Logic)**
   - `app/Services/Dfmea/`: `DfmeaService.php`, `DfmeaApprovalService.php`
   - `app/Services/Pfmea/`: `PfmeaService.php`, `PfmeaApprovalService.php`
   - `app/Services/Qcpc/`: `QcpcService.php`, `QcpcApprovalService.php`
   - `app/Services/Pica/`: `PicaService.php`, `PicaApprovalService.php`
   - `app/Services/Revision/`: `DocumentRevisionService.php`

---

### C. File & Kodingan yang Dipindahkan (Before vs After)

| Modul | Sebelum (Fat Controller) | Sesudah (Thin Controller + Service) |
|---|---|---|
| **DFMEA** | Kueri SQL, penomoran otomatis, transaksi, dan pembuatan PFMEA menumpuk di `DfmeaController` (834 baris). | Controller tipis mendelegasikan ke `DfmeaService` dan `DfmeaApprovalService`. Validasi di `StoreDfmeaRequest`. |
| **PFMEA** | Controller raksasa **1.473 baris**. Menyimpan proses, kegagalan, file attachment, inline update tabel, PICA sync, dan auto QCPC di controller. | Dipangkas menjadi controller bersih. Seluruh kueri & transaksi multi-tabel dipindah ke `PfmeaService` & `PfmeaApprovalService`. Alur approval diatur berurutan 1 per 1 (Step 1 s/d 6). |
| **QCPC** | 624 baris di `QcpcController`. Inisiasi approval Teguh & Agung, dynamic add row, dan PFMEA mapping ada di controller. | Logika dipindah ke `QcpcService` & `QcpcApprovalService`. Validasi di `StoreQcpcRequest` & `UpdateQcpcRequest`. |
| **PICA** | Controller raksasa **1.219 baris** di `PicaController`. Penomoran, 5-Why, countermeasure, evidence, dan notifikasi support team menumpuk di controller. | Logika dipindah ke `PicaService` & `PicaApprovalService`. Validasi di `StorePicaRequest` & `UpdatePicaRequest`. |
| **Revisi** | Kode duplikat riwayat revisi ditulis berulang di masing-masing controller revisi. | Seluruh logika revisi disatukan ke `DocumentRevisionService` (DRY - *Don't Repeat Yourself*). |

---

### D. Alur Approval PFMEA (Kini Sequential / Berurutan 1 Per 1)
Email notifikasi approval PFMEA kini terstruktur dikirim **hanya ke 1 orang per langkah secara berurutan**:
1. **Step 1:** Dedy Sukma Saputra (Section Head PEME) $\rightarrow$ *Setelah Dedy approve, email dikirim HANYA ke Jakaria*.
2. **Step 2:** Jakaria (Section Head Produksi) $\rightarrow$ *Setelah Jakaria approve, email dikirim HANYA ke Riky*.
3. **Step 3:** Riky Sutriadi Putra (Section Head PPIC) $\rightarrow$ *Setelah Riky approve, email dikirim HANYA ke Teguh*.
4. **Step 4:** Teguh Nur Tolib (Section Head QA) $\rightarrow$ *Setelah Teguh approve, email dikirim HANYA ke Ridwan*.
5. **Step 5:** Ridwan Syarif (Dept. Head PE) $\rightarrow$ *Setelah Ridwan approve, email dikirim HANYA ke Irfina*.
6. **Step 6:** Irfina Febianti (Dept. Head PEME - Final) $\rightarrow$ *Setelah Irfina approve, dokumen full approved & email selesai ke pembuat dokumen*.


---

## 🚀 2. Panduan Perintah Git (Sinkronisasi Laptop Sekarang $\rightarrow$ Laptop Kantor)

### LANGKAH A: Di Laptop Saat Ini (Upload / Push ke GitHub)

Buka terminal PowerShell di folder proyek (`d:\CODING\AJI\Document-Management`), lalu jalankan langkah berikut:

#### 1. Cek apakah Git sudah aktif:
```bash
git status
```

#### 2. Jika Git belum diinisialisasi (`fatal: not a git repository`):
```bash
# Inisialisasi git repository lokal
git init

# Tambahkan remote repository GitHub perusahaan Anda:
# (Ganti URL di bawah dengan URL repository GitHub Anda)
git remote add origin https://github.com/USERNAME/NAMA-REPO.git

# Pastikan branch utama bernama main
git branch -M main
```

#### 3. Tambahkan seluruh file baru dan simpan commit:
```bash
# Tambahkan semua file baru dan perubahan
git add .

# Buat commit dengan pesan yang deskriptif
git commit -m "refactor: implement thin controllers, form requests, dtos, and domain services for dfmea, pfmea, qcpc, and pica"
```

#### 4. Kirim (Push) ke GitHub:
```bash
# Push ke branch main (atau branch yang Anda gunakan)
git push -u origin main
```
*(Jika diminta login GitHub, masukkan Personal Access Token atau login via browser).*

---

### LANGKAH B: Di Laptop Perusahaan (Download / Update Project)

Buka terminal di laptop perusahaan Anda, lalu pilih skenario berikut:

#### Skenario 1: Jika Proyek SUDAH ADA di Laptop Perusahaan (Hanya Update Kode Baru)
Masuk ke folder proyek di laptop perusahaan:
```bash
# 1. Pastikan tidak ada perubahan lokal yang bentrok
git status

# 2. Ambil dan gabungkan perubahan terbaru dari GitHub
git pull origin main

# 3. Bersihkan cache Laravel agar konfigurasi terbaru terbaca
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 4. Jalankan pengujian untuk memastikan semuanya aman
php artisan test
```

---

#### Skenario 2: Jika Proyek BELUM ADA di Laptop Perusahaan (Download Pertama Kali)
```bash
# 1. Clone repository dari GitHub
git clone https://github.com/USERNAME/NAMA-REPO.git

# 2. Masuk ke folder proyek
cd NAMA-REPO

# 3. Pasang dependency PHP
composer install

# 4. Buat file konfigurasi .env (jika belum ada)
cp .env.example .env
php artisan key:generate

# 5. Sesuaikan database di .env, lalu migrasi
php artisan migrate

# 6. Jalankan automated test
php artisan test
```

---

### ✅ 3. Verifikasi Akhir
Setelah kode di-*pull* di laptop perusahaan, jalankan perintah:
```bash
php artisan test
```
**Ekspektasi Output:**
`Tests: 82 passed (100% green)`
Semua alur dokumen DFMEA, PFMEA, QCPC, dan PICA langsung siap digunakan.

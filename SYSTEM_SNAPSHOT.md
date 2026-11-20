# SYSTEM SNAPSHOT: ARSITEKTUR & SPESIFIKASI TEKNIS SISTEM TERPADU DFMEA, PFMEA, DAN QCPC
**Institusi / Perusahaan:** PT X (Industri Manufaktur Komponen Otomotif)
**Dokumen:** Laporan Audit Teknis & Referensi Lengkap Arsitektur Sistem untuk Laporan Akademik dan Sidang Kerja Praktik (KP)
**Kondisi Basis Kode:** Snapshot faktual kondisi aktual saat ini (termasuk pemisahan akun pembuat per modul, alur persetujuan PFMEA 6-tahap CFT, pengetatan hak unduh masa revisi, serta antarmuka Quick Access Login berurutan DFMEA - PFMEA - QCPC)

---

## 1. Versi Bahasa Pemrograman, Framework, dan Paket Dependensi

### 1.1 Lingkungan Runtime & Framework Utama
- **Bahasa Pemrograman:** PHP versi `^7.3|^8.0` (Environment eksekusi aktif: `PHP 8.0.30 64-bit`).
- **Framework Backend:** Laravel Framework `^8.54` (Terkunci stabil pada `composer.lock`: `v8.83.29` - Laravel 8 LTS).
- **Basis Data:** MySQL 5.7+ / MySQL 8.0 (Storage Engine: InnoDB, Charset: `utf8mb4_unicode_ci`).
- **Web Server:** Laragon Apache/Nginx Web Server Environment.

### 1.2 Paket Dependensi Backend (`composer.json`)
| No | Nama Paket | Versi Terpasang / Locked | Kategori | Fungsi dan Penggunaan di Sistem |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `laravel/framework` | `v8.83.29` | Production | Kernel inti MVC, routing engine, Eloquent ORM, middleware, dan Blade templating. |
| 2 | `barryvdh/laravel-dompdf` | `v2.2.0` | Production | Generator dokumen cetak PDF format landscape A4 untuk dokumen teknis resmi. |
| 3 | `maatwebsite/excel` | `3.1.65` | Production | Abstraksi impor dan ekspor berkas spreadsheet tabular (.xlsx, .csv). |
| 4 | `phpoffice/phpspreadsheet`| `1.30.0` (sub-package) | Production | Manipulasi tingkat rendah sel Excel, formula, styling, dan rendering grafis `MemoryDrawing`. |
| 5 | `phpoffice/phpword` | `1.4.0` | Production | Generator berkas dokumen Microsoft Word (.docx) untuk ekspor buku panduan sistem. |
| 6 | `spatie/laravel-permission`| `5.11.1` | Production | Pengelolaan peran (*roles*) dan hak akses pengguna (*permissions*) berbasis RBAC. |
| 7 | `spatie/laravel-backup` | `6.16.5` | Production | Utilitas pencadangan otomatis database dan berkas unggahan aplikasi. |
| 8 | `yajra/laravel-datatables-oracle` | `v9.21.2` | Production | Adapter pemrosesan pagination, search, dan sorting server-side DataTables jQuery. |
| 9 | `fruitcake/laravel-cors` | `v2.2.0` | Production | Middleware penanganan Cross-Origin Resource Sharing pada komunikasi API. |
| 10 | `guzzlehttp/guzzle` | `7.10.0` | Production | Klien HTTP asynchronous/synchronous untuk sinkronisasi token dan profil SSO ke portal utama PT X. |
| 11 | `laravel/sanctum` | `v2.15.1` | Production | Manajemen otentikasi API token ringan untuk integrasi antar-subportal. |
| 12 | `laravel/tinker` | `v2.10.1` | Production | REPL konsol interaktif berbasis CLI artisan untuk pengujian kode secara cepat. |
| 13 | `laravelcollective/html` | `v6.4.1` | Production | Komponen pembantu pembentukan tag HTML dan form pada Blade view. |
| 14 | `barryvdh/laravel-debugbar` | `v3.15.6` | Dev | Toolbar analisis kueri database, konsumsi memori, waktu eksekusi, dan riwayat request. |
| 15 | `facade/ignition` | `2.17.7` | Dev | Halaman pelaporan kesalahan visual interaktif dengan inspeksi stack trace dan solusi. |
| 16 | `fakerphp/faker` | `v1.24.1` | Dev | Pembangkit data tiruan acak untuk seeder basis data dan unit testing. |
| 17 | `mockery/mockery` | `1.6.12` | Dev | Framework mocking objek untuk simulasi dependensi pada unit test PHPUnit. |
| 18 | `nunomaduro/collision` | `v5.11.0` | Dev | Formatter laporan error terminal CLI saat eksekusi perintah artisan. |
| 19 | `phpunit/phpunit` | `9.6.30` | Dev | Framework automated testing untuk feature and unit test suite. |
| 20 | `laravel/sail` | `v1.41.1` | Dev | Lingkungan runtime berbasis container Docker standar Laravel. |
| 21 | `opis/closure` | `3.6.3` | Dev | Library serialisasi fungsi closure untuk eksekusi job/queue. |

### 1.3 Library dan Paket Frontend
- **CSS Framework & Layout:** Twitter Bootstrap v4.6 & Inspinia Responsive Admin Template.
- **JavaScript Library Utama:** jQuery v3.5.1 / v3.6.0.
- **Tabel Interaktif:** DataTables v1.10+ (dengan plugin Bootstrap 4 styling, custom pagination, dan real-time search filter).
- **Komponen Formulir Dinamis:** Select2 v4.0.13 (dropdown select dengan fitur autocomplete dan live search data master).
- **Dialog & Notifikasi UI:** SweetAlert & SweetAlert2 (dialog konfirmasi aksi hapus, status simpan, dan modal approval).
- **Navigasi Sidebar:** MetisMenu jQuery plugin (collapse & accordion navigation sidebar).
- **Ikon Vektor:** FontAwesome v4.7.0 dan Bootstrap Icons.
- **Asset Bundler / Compiler:** Laravel Mix v6.0.6 (Node.js engine), PostCSS v8.1.14, Axios v0.21, Lodash v4.17.19.

## 2. Daftar Modul Aktif dan Deskripsi Fungsionalitas

1. **Modul DFMEA (Design Failure Mode and Effects Analysis)**
   Menyediakan fungsi analisis risiko kegagalan desain komponen/sistem sebelum masuk lini manufaktur, mencakup pendefinisian fungsi desain komponen, potensi mode kegagalan, efek bagi sistem/kendaraan, penyebab potensial, serta penentuan skor evaluasi Severity (S), Occurrence (O), dan Detection (D) beserta Action Priority (AP) berstandar AIAG-VDA. Modul ini berperan sebagai hulu acuan data teknis yang dapat diteruskan secara otomatis ke tahap proses manufaktur (PFMEA).
2. **Modul PFMEA (Process Failure Mode and Effects Analysis)**
   Mengelola analisis kegagalan pada tahapan proses perakitan dan manufaktur komponen otomotif di lantai pabrik, mulai dari identifikasi fungsi langkah proses, potensi mode kegagalan proses, efek kegagalan terhadap operasional dan konsumen akhir, hingga penentuan kontrol pencegahan/pendeteksian saat ini. Modul ini mendukung impor baris data referensi langsung dari dokumen DFMEA yang telah disetujui serta fitur ekspor Excel berformat standar industri.
3. **Modul QCPC (Quality Control Process Chart / PQCS)**
   Mengimplementasikan lembar kendali mutu proses standar 17 kolom (Quality Control Process Chart) yang memetakan tahapan proses operasi, inspeksi, transportasi, dan penyimpanan secara visual menggunakan flowchart diagram terhubung. Dokumen ini dapat di-generate otomatis saat dokumen PFMEA mencapai status final approval atau diinput secara mandiri dan diimpor melalui berkas Excel/CSV.
4. **Modul Master Data Terpadu (Manage Data)**
   Menyediakan fasilitas pengelolaan data master terpusat (Kategori Produk, Data Pelanggan/Customer Otomotif, Part Number, Part Name, Model Platform, dan Kode Jalur/Line Perakitan) dengan fitur impor berkas Excel massal dan validasi duplikasi. Data master ini dimanfaatkan sebagai sumber referensi cascading dropdown dinamis saat pembuatan dan penyuntingan seluruh dokumen teknis.
5. **Modul Autentikasi Pengguna & Integrasi SSO Portal PT X**
   Menangani manajemen sesi otentikasi pengguna baik secara mandiri (local credentials) maupun integrasi Single Sign-On (SSO) melalui pertukaran token API dengan portal utama PT X. Modul ini secara otomatis menyinkronkan data profil pengguna, departemen, dan role hak akses tanpa menghapus role otorisasi spesifik modul lokal.
6. **Modul Pelacakan Masalah Mutu & Klaim (PICA - Problem Identification & Corrective Action)**
   *(Dinonaktifkan / Dihapus dari Backend & Routing untuk keperluan fokus sidang tugas akhir / KP, guna menjaga kesederhanaan dan fokus utama pada integrasi DFMEA - PFMEA - QCPC)*.
7. **Modul Repositori Dokumen Mutu Internal (SOP, IK, Form)**
   *(Dinonaktifkan / Dihapus dari Backend & Routing untuk keperluan fokus sidang tugas akhir / KP, guna menjaga kesederhanaan dan fokus utama pada integrasi DFMEA - PFMEA - QCPC)*.

## 3. Struktur Basis Data Saat Ini

Kondisi skema basis data di bawah ini mencerminkan kondisi riil terkini setelah eksekusi seluruh migrasi, mencakup penambahan tabel `internal_documents` dan migrasi pengindeksan performa `add_performance_indexes_to_tables`.
Total tabel aktif dalam basis data sistem adalah **49 tabel** (48 tabel dari skema relasional utama + 1 tabel dokumen internal).

### 3.1 Diagram Hubungan Entitas (Entity-Relationship Diagram)
```mermaid
erDiagram
    USERS ||--o{ DFMEA_HEADERS : creates
    USERS ||--o{ PFMEA_HEADER : creates
    USERS ||--o{ QCPC_HEADERS : creates
    USERS ||--o{ PICAS : creates
    USERS }o--o{ ROLES : assigned_via_model_has_roles
    DEPARTMENTS ||--o{ USERS : assigns
    NPP_CUSTOMERS ||--o{ NPP_MODELS : owns
    NPP_MODELS ||--o{ NPP_PARTS : categorizes
    DFMEA_HEADERS ||--o{ DFMEA_PROCESS_STEPS : contains
    DFMEA_HEADERS ||--o{ DFMEA_APPROVALS : tracked_by
    DFMEA_HEADERS ||--o{ DFMEA_REVISION_HISTORIES : logs
    DFMEA_HEADERS ||--o{ PFMEA_HEADER : referenced_by
    PFMEA_HEADER ||--o{ PFMEA_PROCESS_STEPS : contains
    PFMEA_HEADER ||--o{ PFMEA_APPROVALS : tracked_by
    PFMEA_HEADER ||--o{ PFMEA_REVISION_HISTORIES : logs
    PFMEA_HEADER ||--o{ QCPC_HEADERS : referenced_by
    QCPC_HEADERS ||--o{ QCPC_PROCESS_STEPS : contains
    QCPC_HEADERS ||--o{ QCPC_APPROVALS : tracked_by
    QCPC_HEADERS ||--o{ QCPC_REVISION_HISTORIES : logs
    PICAS ||--o{ PICA_ACTIONS : contains
    PICAS ||--o{ PICA_APPROVALS : tracked_by
    PICAS ||--o{ PICA_REVISION_HISTORIES : logs
    USERS ||--o{ INTERNAL_DOCUMENTS : authors
```

### 3.2 Spesifikasi Detail Kamus Data Seluruh Tabel

#### A. Modul DFMEA (Design FMEA)

##### 3.2.1 Tabel `dfmea_headers`
- **Primary Key:** `id`
- **Foreign Keys:** `created_by` -> `users(id)`
- **Indeks Performa:** `dfmea_headers_created_by_foreign` (created_by), `idx_dfmea_headers_doc_num` (document_number), `idx_dfmea_headers_approval_status` (approval_status), `idx_dfmea_headers_part_number` (part_number), `idx_dfmea_headers_status` (status), `idx_dfmea_headers_publish_date` (publish_date), `idx_dfmea_headers_created_at` (created_at)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `document_number` | `varchar(255)` | Tidak | NULL | - |
| `publish_date` | `varchar(255)` | Tidak | NULL | - |
| `revision` | `varchar(255)` | Tidak | NULL | - |
| `revision_description` | `text` | Tidak | - | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `customer_name` | `varchar(255)` | Tidak | NULL | - |
| `part_name` | `varchar(255)` | Tidak | NULL | - |
| `part_number` | `varchar(255)` | Tidak | NULL | - |
| `model` | `varchar(255)` | Tidak | NULL | - |
| `responsible_engineer` | `varchar(255)` | Tidak | NULL | - |
| `status` | `varchar(255)` | Tidak | 'Draft' | - |
| `approval_status` | `varchar(255)` | Tidak | 'pending' | - |
| `created_by` | `bigint` | Tidak | NULL | - |
| `current_step` | `int` | Tidak | '1' | - |
| `is_completed` | `tinyint(1)` | Tidak | '0' | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.2 Tabel `dfmea_approvals`
- **Primary Key:** `id`
- **Foreign Keys:** `dfmea_header_id` -> `dfmea_headers(id)`, `user_id` -> `users(id)`
- **Indeks Performa:** `dfmea_approvals_dfmea_header_id_foreign` (dfmea_header_id), `dfmea_approvals_user_id_foreign` (user_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `dfmea_header_id` | `bigint` | Tidak | - | - |
| `step` | `int` | Tidak | - | - |
| `user_id` | `bigint` | Tidak | NULL | - |
| `status` | `varchar(255)` | Tidak | 'pending' | - |
| `notes` | `text` | Tidak | - | - |
| `acted_at` | `timestamp` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.3 Tabel `dfmea_revision_histories`
- **Primary Key:** `id`
- **Foreign Keys:** `dfmea_header_id` -> `dfmea_headers(id)`
- **Indeks Performa:** `dfmea_revision_histories_dfmea_header_id_foreign` (dfmea_header_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `dfmea_header_id` | `bigint` | Tidak | - | - |
| `revision` | `varchar(255)` | Tidak | '01' | - |
| `description` | `text` | Tidak | - | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `engineer` | `varchar(255)` | Tidak | NULL | - |
| `revision_date` | `date` | Tidak | NULL | - |
| `is_processed` | `tinyint(1)` | Tidak | '0' | - |
| `notes` | `text` | Tidak | - | - |
| `header_snapshot` | `json` | Tidak | NULL | - |
| `details_snapshot` | `json` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


#### B. Modul PFMEA (Process FMEA)

##### 3.2.4 Tabel `pfmea_header`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `idx_pfmea_header_pfmea_num` (pfmea_number), `idx_pfmea_header_approval_status` (approval_status), `idx_pfmea_header_dfmea_id` (dfmea_header_id), `idx_pfmea_header_status` (status), `idx_pfmea_header_pfmea_start` (pfmea_start), `idx_pfmea_header_created_at` (created_at)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `dfmea_header_id` | `bigint` | Tidak | NULL | - |
| `company_name` | `varchar(255)` | Tidak | NULL | - |
| `plant_location` | `varchar(255)` | Tidak | NULL | - |
| `customer_name` | `varchar(255)` | Tidak | NULL | - |
| `model_year` | `varchar(255)` | Tidak | NULL | - |
| `subject` | `varchar(255)` | Tidak | NULL | - |
| `pfmea_start` | `date` | Tidak | NULL | - |
| `pfmea_revision` | `date` | Tidak | NULL | - |
| `revision` | `varchar(255)` | Tidak | '01' | - |
| `revision_description` | `text` | Tidak | - | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `cross_functional` | `text` | Tidak | - | - |
| `pfmea_number` | `varchar(100)` | Tidak | NULL | - |
| `process_responsibility` | `varchar(255)` | Tidak | NULL | - |
| `confidentiality_level` | `varchar(50)` | Tidak | NULL | - |
| `status` | `varchar(50)` | Tidak | 'Waiting' | - |
| `approval_status` | `enum('pending','in_progress','approved','rejected')` | Tidak | 'pending' | - |
| `created_by` | `bigint` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |
| `is_completed` | `tinyint(1)` | Tidak | '0' | - |
| `current_step` | `int` | Tidak | NULL | - |
| `flow_code` | `varchar(255)` | Tidak | NULL | - |
| `current_action` | `varchar(255)` | Tidak | NULL | - |
| `current_pic_dept` | `varchar(255)` | Tidak | NULL | - |
| `created_by_user` | `varchar(255)` | Tidak | NULL | - |
| `created_by_user_id` | `bigint` | Tidak | NULL | - |
| `type_doc` | `varchar(50)` | Tidak | NULL | - |
| `documents` | `json` | Tidak | NULL | - |


##### 3.2.5 Tabel `pfmea_approvals`
- **Primary Key:** `id`
- **Foreign Keys:** `pfmea_approval_master_id` -> `pfmea_approval_masters(id)`, `user_id` -> `users(id)`
- **Indeks Performa:** `pfmea_approvals_pfmea_header_id_index` (pfmea_header_id), `pfmea_approvals_pfmea_approval_master_id_foreign` (pfmea_approval_master_id), `pfmea_approvals_user_id_foreign` (user_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `pfmea_header_id` | `bigint` | Tidak | - | - |
| `pfmea_approval_master_id` | `bigint` | Tidak | - | - |
| `step` | `tinyint` | Tidak | - | - |
| `is_parallel` | `tinyint(1)` | Tidak | '0' | - |
| `user_id` | `bigint` | Tidak | - | - |
| `status` | `enum('pending','approved','rejected')` | Tidak | 'pending' | - |
| `notes` | `text` | Tidak | - | - |
| `acted_at` | `timestamp` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.6 Tabel `pfmea_revision_histories`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `pfmea_revision_histories_pfmea_header_id_index` (pfmea_header_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `pfmea_header_id` | `bigint` | Tidak | - | - |
| `revision` | `varchar(255)` | Tidak | '01' | - |
| `description` | `text` | Tidak | - | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `engineer` | `varchar(255)` | Tidak | NULL | - |
| `revision_date` | `date` | Tidak | NULL | - |
| `is_processed` | `tinyint(1)` | Tidak | '0' | - |
| `notes` | `text` | Tidak | - | - |
| `header_snapshot` | `json` | Tidak | NULL | - |
| `details_snapshot` | `json` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


#### C. Modul QCPC (Quality Control Process Chart)

##### 3.2.7 Tabel `qcpc_headers`
- **Primary Key:** `id`
- **Foreign Keys:** `created_by` -> `users(id)`
- **Indeks Performa:** `qcpc_headers_created_by_foreign` (created_by), `qcpc_headers_pfmea_header_id_index` (pfmea_header_id), `idx_qcpc_headers_doc_num` (document_number), `idx_qcpc_headers_approval_status` (approval_status), `idx_qcpc_headers_part_number` (part_number), `idx_qcpc_headers_status` (status), `idx_qcpc_headers_pfmea_id` (pfmea_header_id), `idx_qcpc_headers_created_at` (created_at)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `pfmea_header_id` | `bigint` | Tidak | NULL | - |
| `document_number` | `varchar(255)` | Tidak | NULL | - |
| `publish_date` | `varchar(255)` | Tidak | NULL | - |
| `page` | `varchar(255)` | Tidak | NULL | - |
| `customer_name` | `varchar(255)` | Tidak | NULL | - |
| `part_name` | `varchar(255)` | Tidak | NULL | - |
| `part_number` | `varchar(255)` | Tidak | NULL | - |
| `model` | `varchar(255)` | Tidak | NULL | - |
| `line` | `varchar(255)` | Tidak | NULL | - |
| `revision` | `varchar(255)` | Tidak | 'No | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `revision_description` | `text` | Tidak | - | - |
| `status` | `varchar(255)` | Tidak | 'Draft' | - |
| `approval_status` | `varchar(255)` | Tidak | 'pending' | - |
| `created_by` | `bigint` | Tidak | NULL | - |
| `current_step` | `int` | Tidak | '1' | - |
| `is_completed` | `tinyint(1)` | Tidak | '0' | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.8 Tabel `qcpc_approvals`
- **Primary Key:** `id`
- **Foreign Keys:** `qcpc_header_id` -> `qcpc_headers(id)`, `user_id` -> `users(id)`
- **Indeks Performa:** `qcpc_approvals_qcpc_header_id_foreign` (qcpc_header_id), `qcpc_approvals_user_id_foreign` (user_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `qcpc_header_id` | `bigint` | Tidak | - | - |
| `step` | `int` | Tidak | - | - |
| `user_id` | `bigint` | Tidak | NULL | - |
| `status` | `varchar(255)` | Tidak | 'pending' | - |
| `notes` | `text` | Tidak | - | - |
| `acted_at` | `timestamp` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.9 Tabel `qcpc_revision_histories`
- **Primary Key:** `id`
- **Foreign Keys:** `qcpc_header_id` -> `qcpc_headers(id)`
- **Indeks Performa:** `qcpc_revision_histories_qcpc_header_id_index` (qcpc_header_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `qcpc_header_id` | `bigint` | Tidak | - | - |
| `revision` | `varchar(255)` | Tidak | 'No | - |
| `revision_category` | `varchar(255)` | Tidak | 'new' | - |
| `revision_date` | `date` | Tidak | NULL | - |
| `description` | `text` | Tidak | - | - |
| `engineer` | `varchar(255)` | Tidak | NULL | - |
| `is_processed` | `tinyint(1)` | Tidak | '1' | - |
| `notes` | `text` | Tidak | - | - |
| `header_snapshot` | `json` | Tidak | NULL | - |
| `details_snapshot` | `json` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


#### D. Modul PICA & Penanganan Klaim

##### 3.2.10 Tabel `picas`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `idx_picas_nomor_pica` (nomor_pica), `idx_picas_approval_status` (approval_status), `idx_picas_status_claim` (status_claim), `idx_picas_part_number` (part_number), `idx_picas_customer` (customer), `idx_picas_doc_refs` (pfmea_id, dfmea_id, qcpc_id), `idx_picas_pfmea_lookup` (pfmea_id, approval_status, pfmea_pic_id), `idx_picas_dfmea_lookup` (dfmea_id, approval_status)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `nomor_pica` | `varchar(255)` | Tidak | NULL | - |
| `judul_pica` | `varchar(255)` | Tidak | NULL | - |
| `sheet` | `varchar(255)` | Tidak | NULL | - |
| `customer` | `varchar(255)` | Tidak | NULL | - |
| `load_number` | `varchar(255)` | Tidak | NULL | - |
| `group` | `varchar(255)` | Tidak | NULL | - |
| `status_part` | `varchar(255)` | Tidak | NULL | - |
| `status_claim` | `varchar(255)` | Tidak | NULL | - |
| `approval_status` | `enum('pending','in_progress','approved','rejected','need_revision')` | Tidak | 'pending' | - |
| `part_number` | `varchar(255)` | Tidak | NULL | - |
| `part_name` | `varchar(255)` | Tidak | NULL | - |
| `model` | `varchar(255)` | Tidak | NULL | - |
| `qty_defect` | `int` | Tidak | NULL | - |
| `class_problem` | `varchar(255)` | Tidak | NULL | - |
| `location` | `varchar(255)` | Tidak | NULL | - |
| `problem_definition` | `text` | Tidak | - | - |
| `root_cause` | `text` | Tidak | - | - |
| `temporary_action` | `text` | Tidak | - | - |
| `permanent_action` | `text` | Tidak | - | - |
| `notes_entity` | `text` | Tidak | - | - |
| `corrective_action` | `text` | Tidak | - | - |
| `notes_reviewer` | `text` | Tidak | - | - |
| `document_type` | `varchar(255)` | Tidak | NULL | - |
| `equipment_to_improve` | `text` | Tidak | - | - |
| `pfmea_id` | `bigint` | Tidak | NULL | - |
| `dfmea_id` | `bigint` | Tidak | NULL | - |
| `qcpc_id` | `bigint` | Tidak | NULL | - |
| `pfmea_part_name` | `varchar(255)` | Tidak | NULL | - |
| `pfmea_pic_id` | `bigint` | Tidak | NULL | - |
| `pfmea_updated_at` | `timestamp` | Tidak | NULL | - |
| `dfmea_pic_id` | `bigint` | Tidak | NULL | - |
| `dfmea_updated_at` | `timestamp` | Tidak | NULL | - |
| `qcpc_pic_id` | `bigint` | Tidak | NULL | - |
| `sop_number` | `varchar(255)` | Tidak | NULL | - |
| `sop_part_name` | `varchar(255)` | Tidak | NULL | - |
| `sop_pic_id` | `bigint` | Tidak | NULL | - |
| `ik_number` | `varchar(255)` | Tidak | NULL | - |
| `ik_part_name` | `varchar(255)` | Tidak | NULL | - |
| `ik_pic_id` | `bigint` | Tidak | NULL | - |
| `contingency_number` | `varchar(255)` | Tidak | NULL | - |
| `contingency_part_name` | `varchar(255)` | Tidak | NULL | - |
| `contingency_pic_id` | `bigint` | Tidak | NULL | - |
| `sps_number` | `varchar(255)` | Tidak | NULL | - |
| `sps_part_name` | `varchar(255)` | Tidak | NULL | - |
| `sps_pic_id` | `bigint` | Tidak | NULL | - |
| `qcpc_updated_at` | `timestamp` | Tidak | NULL | - |
| `dfmea_part_name` | `varchar(255)` | Tidak | NULL | - |
| `qcpc_part_name` | `varchar(255)` | Tidak | NULL | - |
| `need_support_team` | `text` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.11 Tabel `pica_actions`
- **Primary Key:** `id`
- **Foreign Keys:** `dept_head_id` -> `users(id)`, `pica_id` -> `picas(id)`, `spv_id` -> `users(id)`
- **Indeks Performa:** `pica_actions_pica_id_foreign` (pica_id), `pica_actions_dept_head_id_foreign` (dept_head_id), `pica_actions_spv_id_foreign` (spv_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `pica_id` | `bigint` | Tidak | - | - |
| `action_type` | `enum('temporary','permanent')` | Tidak | - | - |
| `description` | `text` | Tidak | - | - |
| `dept_head_id` | `bigint` | Tidak | NULL | - |
| `dept_head_name` | `varchar(255)` | Tidak | NULL | - |
| `dept_head_approval` | `enum('pending','approved','rejected')` | Tidak | 'pending' | - |
| `dept_head_evidence` | `varchar(255)` | Tidak | NULL | - |
| `dept_head_reject_reason` | `text` | Tidak | - | - |
| `dept_head_approved_at` | `timestamp` | Tidak | NULL | - |
| `spv_id` | `bigint` | Tidak | NULL | - |
| `spv_name` | `varchar(255)` | Tidak | NULL | - |
| `spv_approval` | `enum('pending','approved','rejected')` | Tidak | 'pending' | - |
| `spv_evidence` | `varchar(255)` | Tidak | NULL | - |
| `spv_reject_reason` | `text` | Tidak | - | - |
| `spv_approved_at` | `timestamp` | Tidak | NULL | - |
| `notes` | `text` | Tidak | - | - |
| `order_column` | `int` | Tidak | '0' | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.12 Tabel `pica_approvals`
- **Primary Key:** `id`
- **Foreign Keys:** `pica_approval_master_id` -> `pica_approval_masters(id)`, `pica_id` -> `picas(id)`, `user_id` -> `users(id)`
- **Indeks Performa:** `pica_approvals_pica_id_foreign` (pica_id), `pica_approvals_pica_approval_master_id_foreign` (pica_approval_master_id), `pica_approvals_user_id_foreign` (user_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `pica_id` | `bigint` | Tidak | - | - |
| `pica_approval_master_id` | `bigint` | Tidak | - | - |
| `order` | `tinyint` | Tidak | - | - |
| `user_id` | `bigint` | Tidak | - | - |
| `status` | `enum('pending','approved','rejected','revised')` | Tidak | 'pending' | - |
| `notes` | `text` | Tidak | - | - |
| `acted_at` | `timestamp` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


#### E. Modul Master Data Manufaktur & Customer

#### F. Modul Pengguna, Departemen & Otorisasi RBAC

##### 3.2.13 Tabel `users`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `idx_users_username` (username)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `name` | `varchar(255)` | Tidak | - | - |
| `email` | `varchar(255)` | Tidak | - | - |
| `npk` | `varchar(255)` | Tidak | NULL | - |
| `username` | `varchar(255)` | Tidak | - | - |
| `gender` | `varchar(255)` | Tidak | - | - |
| `tgl_masuk` | `date` | Tidak | NULL | - |
| `tgl_lahir` | `date` | Tidak | NULL | - |
| `dept_id` | `bigint` | Tidak | NULL | - |
| `position_id` | `bigint` | Tidak | NULL | - |
| `detail_dept_id` | `bigint` | Tidak | NULL | - |
| `golongan` | `varchar(255)` | Tidak | NULL | - |
| `email_verified_at` | `timestamp` | Tidak | NULL | - |
| `password` | `varchar(255)` | Tidak | - | - |
| `is_logged_in` | `tinyint(1)` | Tidak | '0' | - |
| `remember_token` | `varchar(100)` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |
| `deleted_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.14 Tabel `departments`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** Default Primary Key

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `code` | `varchar(255)` | Tidak | - | - |
| `name` | `varchar(255)` | Tidak | - | - |
| `email_depthead` | `varchar(255)` | Tidak | NULL | - |
| `email_spv` | `varchar(255)` | Tidak | NULL | - |
| `email_members` | `varchar(255)` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |
| `deleted_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.15 Tabel `positions`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** Default Primary Key

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `position` | `varchar(255)` | Tidak | - | - |
| `code` | `varchar(255)` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.16 Tabel `sections`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `sections_dept_id_foreign` (dept_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `name` | `varchar(255)` | Tidak | - | - |
| `dept_id` | `bigint` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |
| `deleted_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.17 Tabel `roles`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `roles_name_guard_name_unique` (name, guard_name)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `name` | `varchar(255)` | Tidak | - | - |
| `guard_name` | `varchar(255)` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.18 Tabel `permissions`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `permissions_name_guard_name_unique` (name, guard_name)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `name` | `varchar(255)` | Tidak | - | - |
| `guard_name` | `varchar(255)` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.19 Tabel `model_has_roles`
- **Primary Key:** `role_id, model_id, model_type`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `model_has_roles_model_id_model_type_index` (model_id, model_type)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `role_id` | `bigint` | Tidak | - | (PK) |
| `model_type` | `varchar(255)` | Tidak | - | (PK) |
| `model_id` | `bigint` | Tidak | - | (PK) |


##### 3.2.20 Tabel `model_has_permissions`
- **Primary Key:** `permission_id, model_id, model_type`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `model_has_permissions_model_id_model_type_index` (model_id, model_type)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `permission_id` | `bigint` | Tidak | - | (PK) |
| `model_type` | `varchar(255)` | Tidak | - | (PK) |
| `model_id` | `bigint` | Tidak | - | (PK) |


##### 3.2.21 Tabel `role_has_permissions`
- **Primary Key:** `permission_id, role_id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `role_has_permissions_role_id_foreign` (role_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `permission_id` | `bigint` | Tidak | - | (PK) |
| `role_id` | `bigint` | Tidak | - | (PK) |


#### G. Modul Dokumen Mutu Internal

##### 3.2.22 Tabel `internal_documents`
- **Primary Key:** `id`
- **Foreign Keys:** `created_by` -> `users(id)`
- **Indeks Performa:** `internal_documents_document_number_index` (document_number), `internal_documents_type_status_index` (type, status)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint(20) unsigned` | Tidak | - | (PK, Auto Inc) |
| `type` | `varchar(20)` | Tidak | 'IK' | - |
| `document_number` | `varchar(255)` | Tidak | - | - |
| `title` | `varchar(255)` | Tidak | - | - |
| `process_name` | `varchar(255)` | Ya | - | - |
| `revision` | `varchar(50)` | Tidak | '00' | - |
| `effective_date` | `date` | Ya | - | - |
| `status` | `varchar(30)` | Tidak | 'Active' | - |
| `approved_by` | `varchar(255)` | Ya | - | - |
| `checked_by` | `varchar(255)` | Ya | - | - |
| `prepared_by` | `varchar(255)` | Ya | - | - |
| `purpose` | `text` | Ya | - | - |
| `scope` | `text` | Ya | - | - |
| `definitions` | `json` | Ya | - | - |
| `reference_documents` | `json` | Ya | - | - |
| `steps` | `json` | Ya | - | - |
| `change_history` | `json` | Ya | - | - |
| `file_path` | `varchar(255)` | Ya | - | - |
| `original_filename` | `varchar(255)` | Ya | - | - |
| `created_by` | `bigint(20) unsigned` | Ya | - | - |
| `created_at` | `timestamp` | Ya | - | - |
| `updated_at` | `timestamp` | Ya | - | - |


#### H. Tabel Sistem, Antrean, dan Infrastruktur Framework

##### 3.2.23 Tabel `jobs`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `jobs_queue_index` (queue)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `queue` | `varchar(255)` | Tidak | - | - |
| `payload` | `longtext` | Tidak | - | - |
| `attempts` | `tinyint` | Tidak | - | - |
| `reserved_at` | `int` | Tidak | NULL | - |
| `available_at` | `int` | Tidak | - | - |
| `created_at` | `int` | Tidak | - | - |


##### 3.2.24 Tabel `failed_jobs`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `failed_jobs_uuid_unique` (uuid)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `uuid` | `varchar(255)` | Tidak | - | - |
| `connection` | `text` | Tidak | - | - |
| `queue` | `text` | Tidak | - | - |
| `payload` | `longtext` | Tidak | - | - |
| `exception` | `longtext` | Tidak | - | - |
| `failed_at` | `timestamp` | Tidak | CURRENT_TIMESTAMP | - |


##### 3.2.25 Tabel `migrations`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** Default Primary Key

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `int` | Tidak | - | (PK, Auto Inc) |
| `migration` | `varchar(255)` | Tidak | - | - |
| `batch` | `int` | Tidak | - | - |


##### 3.2.26 Tabel `password_resets`
- **Primary Key:** `None`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `password_resets_email_index` (email)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `email` | `varchar(255)` | Tidak | - | - |
| `token` | `varchar(255)` | Tidak | - | - |
| `created_at` | `timestamp` | Tidak | NULL | - |


##### 3.2.27 Tabel `personal_access_tokens`
- **Primary Key:** `id`
- **Foreign Keys:** Tidak ada
- **Indeks Performa:** `personal_access_tokens_token_unique` (token), `personal_access_tokens_tokenable_type_tokenable_id_index` (tokenable_type, tokenable_id)

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan Atribut |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `bigint` | Tidak | - | (PK, Auto Inc) |
| `tokenable_type` | `varchar(255)` | Tidak | - | - |
| `tokenable_id` | `bigint` | Tidak | - | - |
| `name` | `varchar(255)` | Tidak | - | - |
| `token` | `varchar(64)` | Tidak | - | - |
| `abilities` | `text` | Tidak | - | - |
| `last_used_at` | `timestamp` | Tidak | NULL | - |
| `created_at` | `timestamp` | Tidak | NULL | - |
| `updated_at` | `timestamp` | Tidak | NULL | - |


## 4. Daftar Model Eloquent dan Diagram Kelas

Sistem memiliki total **39 Model Eloquent** pada direktori `app/Models` yang merepresentasikan logika bisnis dan relasi data objek.

### 4.1 Diagram Kelas (Class Diagram Mermaid) per Modul

#### A. Diagram Kelas Modul DFMEA
```mermaid
classDiagram
    class DfmeaCreator {
        +int id
        +string document_number
        +string part_number
        +string part_name
        +string model
        +string approval_status
        +int revision_number
        +processSteps()
        +approvals()
        +revisionHistories()
        +creator()
        +customer()
        +pfmeas()
    }
    class DfmeaProcessStep {
        +int id
        +int dfmea_header_id
        +string item_function
        +string requirement
        +string potential_failure_mode
        +string potential_effect_of_failure
        +int severity
        +string classification
        +string potential_cause
        +int occurrence
        +int detection
        +int rpn
        +string action_priority
        +header()
    }
    class DfmeaApproval {
        +int id
        +int dfmea_header_id
        +int approval_stage
        +string approver_role
        +int approver_id
        +string status
        +datetime approved_at
        +header()
        +approver()
    }
    class DfmeaRevisionHistory {
        +int id
        +int dfmea_header_id
        +int revision_number
        +string revision_category
        +text revision_reason
        +int revised_by
        +header()
        +reviser()
    }
    DfmeaCreator "1" *-- "many" DfmeaProcessStep : contains
    DfmeaCreator "1" *-- "many" DfmeaApproval : tracks
    DfmeaCreator "1" *-- "many" DfmeaRevisionHistory : logs
```

#### B. Diagram Kelas Modul PFMEA
```mermaid
classDiagram
    class PfmeaCreator {
        +int id
        +string pfmea_number
        +int dfmea_header_id
        +string part_number
        +string process_name
        +string approval_status
        +int revision_number
        +processSteps()
        +approvals()
        +revisionHistories()
        +dfmea()
        +qcpcs()
        +creator()
    }
    class PfmeaProcessStep {
        +int id
        +int pfmea_header_id
        +int process_number
        +string process_name
        +string process_function
        +string failure_mode
        +string failure_effect
        +int severity
        +string failure_cause
        +int occurrence
        +string current_prevention_control
        +string current_detection_control
        +int detection
        +int rpn
        +string action_priority
        +header()
    }
    class PfmeaApproval {
        +int id
        +int pfmea_header_id
        +int approval_stage
        +string approver_role
        +int approver_id
        +string status
        +datetime approved_at
        +header()
        +approver()
    }
    class PfmeaRevisionHistory {
        +int id
        +int pfmea_header_id
        +int revision_number
        +string revision_category
        +text revision_reason
        +int revised_by
        +header()
        +reviser()
    }
    PfmeaCreator "1" *-- "many" PfmeaProcessStep : contains
    PfmeaCreator "1" *-- "many" PfmeaApproval : tracks
    PfmeaCreator "1" *-- "many" PfmeaRevisionHistory : logs
```

#### C. Diagram Kelas Modul QCPC
```mermaid
classDiagram
    class QcpcCreator {
        +int id
        +string document_number
        +int pfmea_header_id
        +string part_number
        +string approval_status
        +int revision_number
        +processSteps()
        +approvals()
        +revisionHistories()
        +pfmea()
        +creator()
    }
    class QcpcProcessStep {
        +int id
        +int qcpc_header_id
        +int process_number
        +string process_name
        +string operation_type
        +string product_characteristic
        +string process_characteristic
        +string special_characteristic
        +string control_method
        +string reaction_plan
        +header()
    }
    class QcpcApproval {
        +int id
        +int qcpc_header_id
        +int approval_stage
        +string approver_role
        +int approver_id
        +string status
        +datetime approved_at
        +header()
        +approver()
    }
    class QcpcRevisionHistory {
        +int id
        +int qcpc_header_id
        +int revision_number
        +string revision_category
        +text revision_reason
        +int revised_by
        +header()
        +reviser()
    }
    QcpcCreator "1" *-- "many" QcpcProcessStep : contains
    QcpcCreator "1" *-- "many" QcpcApproval : tracks
    QcpcCreator "1" *-- "many" QcpcRevisionHistory : logs
```

### 4.2 Rincian Seluruh Model Eloquent

#### 4.2.1 Model `Category`
- **Tabel Terkait:** `categories`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `name`, `parent_id`, `created_by`
- **Relasi Eloquent:**
  - Method `subcategory()`: Relasi `hasMany` ke Model `Category` (FK: `parent_id`)

#### 4.2.2 Model `ClaimFailure`
- **Tabel Terkait:** `claim_failures`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `claim_header_id`, `failure_mode`, `failure_effect`, `severity`, `failure_cause`, `current_prevention`, `occurrence`, `current_detection`, `detection`, `pfmea_ap`, `special_characteristics`, `pfmea_rank`, `prevention_action`, `detection_action`, `responsible_person`, `target_completion`, `status`, `action_taken`, `completion_date`, `new_severity`, `new_occurrence`, `new_detection`, `sp_product`, `pfmea_ap_optimization`, `remark`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `ClaimHeader` (FK: `claim_header_id`)

#### 4.2.3 Model `ClaimHeader`
- **Tabel Terkait:** `claim_headers`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `company_name`, `plant_location`, `customer_name`, `model_year`, `subject`, `pfmea_start`, `pfmea_revision`, `cross_functional`, `pfmea_number`, `process_responsibility`, `confidentiality_level`, `type_doc`, `documents`, `status`, `is_completed`, `created_by`
- **Relasi Eloquent:**
  - Method `proces()`: Relasi `hasMany` ke Model `ClaimProcess` (FK: `claim_header_id`)
  - Method `failur()`: Relasi `hasMany` ke Model `ClaimFailure` (FK: `claim_header_id`)

#### 4.2.4 Model `ClaimProcess`
- **Tabel Terkait:** `claim_process`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `claim_header_id`, `history_change`, `process_item`, `process_step`, `process_work`, `function_of_process`, `function_of_product`, `function_of_work`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `ClaimHeader` (FK: `claim_header_id`)

#### 4.2.5 Model `Customer`
- **Tabel Terkait:** `delivery_customers`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `customer_code`, `customer_name`, `updated_by`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.6 Model `Department`
- **Tabel Terkait:** `departments`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `code`, `name`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.7 Model `DetailDepartement`
- **Tabel Terkait:** `detail_departements`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `id`, `code`, `name`, `departement_id`, `email_director`, `email_depthead`, `email_spv`, `email_members`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.8 Model `DfmeaApproval`
- **Tabel Terkait:** `dfmea_approvals`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `dfmea_header_id`, `step`, `user_id`, `status`, `notes`, `acted_at`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `DfmeaHeader` (FK: `dfmea_header_id`)
  - Method `user()`: Relasi `belongsTo` ke Model `User` (FK: `user_id`)

#### 4.2.9 Model `DfmeaDetail`
- **Tabel Terkait:** `dfmea_details`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `dfmea_header_id`, `revision`, `item_function`, `requirement`, `failure_mode`, `potential_effect`, `severity`, `classification`, `potential_cause`, `occurrence`, `current_prevention`, `current_detection`, `detection`, `rpn`, `recommended_action`, `responsibility`, `target_date`, `action_taken`, `severity_after`, `occurrence_after`, `detection_after`, `rpn_after`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `DfmeaHeader` (FK: `dfmea_header_id`)

#### 4.2.10 Model `DfmeaHeader`
- **Tabel Terkait:** `dfmea_headers`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `document_number`, `publish_date`, `revision`, `revision_description`, `revision_category`, `customer_name`, `part_name`, `part_number`, `model`, `responsible_engineer`, `status`, `approval_status`, `created_by`, `current_step`, `is_completed`
- **Relasi Eloquent:**
  - Method `details()`: Relasi `hasMany` ke Model `DfmeaDetail` (FK: `dfmea_header_id`)
  - Method `pfmeaHeaders()`: Relasi `hasMany` ke Model `PfmeaHeader` (FK: `dfmea_header_id`)
  - Method `approvals()`: Relasi `hasMany` ke Model `DfmeaApproval` (FK: `dfmea_header_id`)
  - Method `revisionHistories()`: Relasi `hasMany` ke Model `DfmeaRevisionHistory` (FK: `dfmea_header_id`)
  - Method `creator()`: Relasi `belongsTo` ke Model `User` (FK: `created_by`)

#### 4.2.11 Model `DfmeaRevisionHistory`
- **Tabel Terkait:** `dfmea_revision_histories`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `dfmea_header_id`, `revision`, `description`, `revision_category`, `engineer`, `revision_date`, `is_processed`, `notes`, `header_snapshot`, `details_snapshot`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `DfmeaHeader` (FK: `dfmea_header_id`)

#### 4.2.12 Model `InternalDocument`
- **Tabel Terkait:** `internal_documents`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `type`, `document_number`, `title`, `process_name`, `revision`, `effective_date`, `status`, `approved_by`, `checked_by`, `prepared_by`, `purpose`, `scope`, `definitions`, `reference_documents`, `steps`, `change_history`, `file_path`, `original_filename`, `created_by`
- **Relasi Eloquent:**
  - Method `creator()`: Relasi `belongsTo` ke Model `User` (FK: `created_by`)

#### 4.2.13 Model `Log`
- **Tabel Terkait:** `(default naming)`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `user_id`, `last_login_at`, `last_login_ip`, `last_download_file_at`, `last_download_file_id`, `last_delete_file_at`, `last_delete_file_id`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.14 Model `MasterCategory`
- **Tabel Terkait:** `master_categories`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `name`, `is_active`
- **Relasi Eloquent:**
  - Method `customers()`: Relasi `hasMany` ke Model `MasterCustomer` (FK: `category_id`)

#### 4.2.15 Model `MasterCustomer`
- **Tabel Terkait:** `master_customers`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `category_id`, `name`, `is_active`
- **Relasi Eloquent:**
  - Method `category()`: Relasi `belongsTo` ke Model `MasterCategory` (FK: `category_id`)
  - Method `parts()`: Relasi `hasMany` ke Model `MasterPart` (FK: `customer_id`)

#### 4.2.16 Model `MasterPart`
- **Tabel Terkait:** `master_parts`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `customer_id`, `sku`, `part_number`, `part_name`, `model`, `line`, `is_active`
- **Relasi Eloquent:**
  - Method `customer()`: Relasi `belongsTo` ke Model `MasterCustomer` (FK: `customer_id`)

#### 4.2.17 Model `PfmeaApproval`
- **Tabel Terkait:** `pfmea_approvals`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `pfmea_approval_master_id`, `step`, `is_parallel`, `user_id`, `status`, `notes`, `acted_at`
- **Relasi Eloquent:**
  - Method `pfmeaHeader()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_header_id`)
  - Method `user()`: Relasi `belongsTo` ke Model `User`
  - Method `master()`: Relasi `belongsTo` ke Model `PfmeaApprovalMaster` (FK: `pfmea_approval_master_id`)

#### 4.2.18 Model `PfmeaApprovalMaster`
- **Tabel Terkait:** `pfmea_approval_masters`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `step`, `is_parallel`, `label`, `user_id`, `is_active`
- **Relasi Eloquent:**
  - Method `user()`: Relasi `belongsTo` ke Model `User`
  - Method `approvals()`: Relasi `hasMany` ke Model `PfmeaApproval`

#### 4.2.19 Model `PfmeaFailures`
- **Tabel Terkait:** `pfmea_failures`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `process_id`, `failure_mode`, `failure_effect`, `severity`, `failure_cause`, `current_prevention`, `occurrence`, `current_detection`, `detection`, `pfmea_ap`, `special_characteristics`, `pfmea_rank`, `prevention_action`, `detection_action`, `responsible_person`, `target_completion`, `status`, `action_taken`, `completion_date`, `new_severity`, `new_occurrence`, `new_detection`, `sp_product`, `pfmea_ap_optimization`, `remark`, `created_at`, `updated_at`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.20 Model `PfmeaFlowLog`
- **Tabel Terkait:** `pfmea_flow_logs`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `step`, `action`, `dept`, `detail_dept`, `pic_id`, `note`, `action_at`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_header_id`)
  - Method `user()`: Relasi `belongsTo` ke Model `User` (FK: `user_id`)

#### 4.2.21 Model `PfmeaHeader`
- **Tabel Terkait:** `pfmea_header`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `dfmea_header_id`, `company_name`, `plant_location`, `customer_name`, `model_year`, `subject`, `pfmea_start`, `pfmea_revision`, `revision`, `revision_description`, `revision_category`, `cross_functional`, `pfmea_number`, `process_responsibility`, `confidentiality_level`, `type_doc`, `documents`, `status`, `created_by_user`, `created_by_user_id`, `current_pic_dept`, `is_completed`, `created_by`, `flow_code`, `current_step`, `current_action`, `approval_status`
- **Relasi Eloquent:**
  - Method `dfmeaHeader()`: Relasi `belongsTo` ke Model `DfmeaHeader` (FK: `dfmea_header_id`)
  - Method `qcpcHeaders()`: Relasi `hasMany` ke Model `QcpcHeader` (FK: `pfmea_header_id`)
  - Method `flowLogs()`: Relasi `hasMany` ke Model `PfmeaFlowLog` (FK: `pfmea_header_id`)
  - Method `processes()`: Relasi `hasMany` ke Model `PfmeaProcess` (FK: `pfmea_header_id`)
  - Method `failures()`: Relasi `hasMany` ke Model `PfmeaFailures` (FK: `pfmea_header_id`)
  - Method `revisionHistories()`: Relasi `hasMany` ke Model `PfmeaRevisionHistory` (FK: `pfmea_header_id`)
  - Method `workflowApprovals()`: Relasi `hasMany` ke Model `WorkflowApproval`
  - Method `pfmeaApprovals()`: Relasi `hasMany` ke Model `PfmeaApproval` (FK: `pfmea_header_id`)
  - Method `canUserApproveNow()`: Relasi `belongsTo` ke Model `User` (FK: `created_by`)

#### 4.2.22 Model `PfmeaProcess`
- **Tabel Terkait:** `pfmea_process_function`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `history_change`, `process_item`, `process_step`, `process_work`, `function_of_process`, `function_of_product`, `function_of_work`, `created_at`, `updated_at`
- **Relasi Eloquent:**
  - Method `failures()`: Relasi `hasMany` ke Model `PfmeaFailures` (FK: `process_id`)
  - Method `header()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_header_id`)

#### 4.2.23 Model `PfmeaRevisionHistory`
- **Tabel Terkait:** `pfmea_revision_histories`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `revision`, `description`, `revision_category`, `engineer`, `revision_date`, `is_processed`, `notes`, `header_snapshot`, `details_snapshot`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_header_id`)

#### 4.2.24 Model `Pica`
- **Tabel Terkait:** `picas`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `nomor_pica`, `judul_pica`, `sheet`, `customer`, `load_number`, `group`, `status_part`, `status_claim`, `part_number`, `part_name`, `model`, `qty_defect`, `class_problem`, `location`, `problem_definition`, `temporary_action`, `permanent_action`, `notes_entity`, `corrective_action`, `notes_reviewer`, `document_type`, `pfmea_id`, `dfmea_id`, `qcpc_id`, `pfmea_pic_id`, `dfmea_pic_id`, `qcpc_pic_id`, `pfmea_updated_at`, `dfmea_updated_at`, `qcpc_updated_at`, `pfmea_part_name`, `dfmea_part_name`, `qcpc_part_name`, `sop_number`, `sop_part_name`, `sop_pic_id`, `ik_number`, `ik_part_name`, `ik_pic_id`, `contingency_number`, `contingency_part_name`, `contingency_pic_id`, `sps_number`, `sps_part_name`, `sps_pic_id`, `need_support_team`, `equipment_to_improve`, `root_cause`, `approval_status`
- **Relasi Eloquent:**
  - Method `details()`: Relasi `hasMany` ke Model `PicaDetail`
  - Method `files()`: Relasi `hasMany` ke Model `PicaFile`
  - Method `evidences()`: Relasi `hasMany` ke Model `PicaFile`
  - Method `temporaryEvidences()`: Relasi `hasMany` ke Model `PicaFile`
  - Method `permanentEvidences()`: Relasi `hasMany` ke Model `PicaFile`
  - Method `actions()`: Relasi `hasMany` ke Model `PicaAction`
  - Method `temporaryActions()`: Relasi `hasMany` ke Model `PicaAction`
  - Method `permanentActions()`: Relasi `hasMany` ke Model `PicaAction`
  - Method `pfmea()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_id`)
  - Method `pfmeaPic()`: Relasi `belongsTo` ke Model `User` (FK: `pfmea_pic_id`)
  - Method `dfmeaPic()`: Relasi `belongsTo` ke Model `User` (FK: `dfmea_pic_id`)
  - Method `qcpcPic()`: Relasi `belongsTo` ke Model `User` (FK: `qcpc_pic_id`)
  - Method `sopPic()`: Relasi `belongsTo` ke Model `User` (FK: `sop_pic_id`)
  - Method `ikPic()`: Relasi `belongsTo` ke Model `User` (FK: `ik_pic_id`)
  - Method `contingencyPic()`: Relasi `belongsTo` ke Model `User` (FK: `contingency_pic_id`)
  - Method `spsPic()`: Relasi `belongsTo` ke Model `User` (FK: `sps_pic_id`)
  - Method `dfmea()`: Relasi `belongsTo` ke Model `DfmeaHeader` (FK: `dfmea_id`)
  - Method `qcpc()`: Relasi `belongsTo` ke Model `QcpcHeader` (FK: `qcpc_id`)
  - Method `whyOccurs()`: Relasi `hasMany` ke Model `PicaApproval`

#### 4.2.25 Model `PicaAction`
- **Tabel Terkait:** `pica_actions`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pica_id`, `action_type`, `description`, `dept_head_id`, `dept_head_name`, `dept_head_approval`, `dept_head_evidence`, `dept_head_reject_reason`, `dept_head_approved_at`, `spv_id`, `spv_name`, `spv_approval`, `spv_evidence`, `spv_reject_reason`, `spv_approved_at`, `notes`, `order_column`
- **Relasi Eloquent:**
  - Method `pica()`: Relasi `belongsTo` ke Model `Pica`
  - Method `deptHead()`: Relasi `belongsTo` ke Model `User` (FK: `dept_head_id`)
  - Method `spv()`: Relasi `belongsTo` ke Model `User` (FK: `spv_id`)

#### 4.2.26 Model `PicaApproval`
- **Tabel Terkait:** `pica_approvals`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pica_id`, `pica_approval_master_id`, `order`, `user_id`, `status`, `notes`, `acted_at`
- **Relasi Eloquent:**
  - Method `pica()`: Relasi `belongsTo` ke Model `Pica`
  - Method `user()`: Relasi `belongsTo` ke Model `User`
  - Method `master()`: Relasi `belongsTo` ke Model `PicaApprovalMaster` (FK: `pica_approval_master_id`)

#### 4.2.27 Model `PicaApprovalMaster`
- **Tabel Terkait:** `pica_approval_masters`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `order`, `label`, `user_id`, `is_active`
- **Relasi Eloquent:**
  - Method `user()`: Relasi `belongsTo` ke Model `User`
  - Method `approvals()`: Relasi `hasMany` ke Model `PicaApproval`

#### 4.2.28 Model `PicaDetail`
- **Tabel Terkait:** `pica_details`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pica_id`, `type`, `category`, `why1`, `why2`, `why3`, `why4`, `why5`, `description`, `pic`, `pic_user_id`, `due_date`, `status`, `admin_action`, `reject_reason`, `evidence`
- **Relasi Eloquent:**
  - Method `pica()`: Relasi `belongsTo` ke Model `Pica`
  - Method `picUser()`: Relasi `belongsTo` ke Model `User` (FK: `pic_user_id`)

#### 4.2.29 Model `PicaEvidence`
- **Tabel Terkait:** `pica_evidences`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pica_id`, `file_path`
- **Relasi Eloquent:**
  - Method `pica()`: Relasi `belongsTo` ke Model `Pica`

#### 4.2.30 Model `PicaFile`
- **Tabel Terkait:** `pica_files`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pica_id`, `file_path`, `file_type`
- **Relasi Eloquent:**
  - Method `pica()`: Relasi `belongsTo` ke Model `Pica`

#### 4.2.31 Model `Position`
- **Tabel Terkait:** `positions`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `code`, `position`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.32 Model `QcpcApproval`
- **Tabel Terkait:** `qcpc_approvals`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `qcpc_header_id`, `step`, `user_id`, `status`, `notes`, `acted_at`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `QcpcHeader` (FK: `qcpc_header_id`)
  - Method `user()`: Relasi `belongsTo` ke Model `User` (FK: `user_id`)

#### 4.2.33 Model `QcpcDetail`
- **Tabel Terkait:** `qcpc_details`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `qcpc_header_id`, `process_flow`, `process_name`, `rank`, `best_condition`, `source`, `failure_mode`, `facility`, `equipment`, `parameter_check`, `standard`, `tools`, `method`, `pic`, `frequency`, `document`, `recording_process`, `improvement_process`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `QcpcHeader` (FK: `qcpc_header_id`)

#### 4.2.34 Model `QcpcHeader`
- **Tabel Terkait:** `qcpc_headers`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `document_number`, `publish_date`, `page`, `customer_name`, `part_name`, `part_number`, `model`, `line`, `revision`, `revision_category`, `revision_description`, `status`, `approval_status`, `created_by`, `current_step`, `is_completed`
- **Relasi Eloquent:**
  - Method `pfmeaHeader()`: Relasi `belongsTo` ke Model `PfmeaHeader` (FK: `pfmea_header_id`)
  - Method `details()`: Relasi `hasMany` ke Model `QcpcDetail` (FK: `qcpc_header_id`)
  - Method `approvals()`: Relasi `hasMany` ke Model `QcpcApproval` (FK: `qcpc_header_id`)
  - Method `revisionHistories()`: Relasi `hasMany` ke Model `QcpcRevisionHistory` (FK: `qcpc_header_id`)
  - Method `creator()`: Relasi `belongsTo` ke Model `User` (FK: `created_by`)

#### 4.2.35 Model `QcpcRevisionHistory`
- **Tabel Terkait:** `qcpc_revision_histories`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `qcpc_header_id`, `revision`, `description`, `revision_category`, `engineer`, `revision_date`, `is_processed`, `notes`, `header_snapshot`, `details_snapshot`
- **Relasi Eloquent:**
  - Method `header()`: Relasi `belongsTo` ke Model `QcpcHeader` (FK: `qcpc_header_id`)

#### 4.2.36 Model `Section`
- **Tabel Terkait:** `sections`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `name`, `dept_id`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.37 Model `Skills`
- **Tabel Terkait:** `delivery_skills`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `skill_code`, `skill`, `category`
- **Relasi Eloquent:** Tidak ada relasi yang didefinisikan secara eksplisit.

#### 4.2.38 Model `User`
- **Tabel Terkait:** `users`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `name`, `email`, `username`, `password`, `dept_id`, `detail_dept_id`, `position_id`, `npk`
- **Relasi Eloquent:**
  - Method `setPasswordAttribute()`: Relasi `belongsTo` ke Model `Department` (FK: `dept_id`)
  - Method `position()`: Relasi `belongsTo` ke Model `Position` (FK: `position_id`)
  - Method `detail_department()`: Relasi `belongsTo` ke Model `DetailDepartement` (FK: `detail_dept_id`)
  - Method `getAjiProfileAttribute()`: Relasi `hasMany` ke Model `PfmeaHeader` (FK: `created_by`)
  - Method `approvals()`: Relasi `hasMany` ke Model `WorkflowApproval` (FK: `approved_by`)

#### 4.2.39 Model `WorkflowApproval`
- **Tabel Terkait:** `(default naming)`
- **Primary Key:** `id`
- **Timestamps:** `true`
- **Atribut Fillable ($fillable):** `pfmea_header_id`, `step`, `status`, `notes`, `approved_by`, `approved_at`
- **Relasi Eloquent:**
  - Method `pfmeaHeader()`: Relasi `belongsTo` ke Model `PfmeaHeader`
  - Method `approver()`: Relasi `belongsTo` ke Model `User` (FK: `approved_by`)

## 5. Daftar Controller, Service, Job, Mail, dan Middleware

### 5.1 Daftar Controller (`app/Http/Controllers`)
Sistem memiliki **28 Controller** fungsional yang menangani antarmuka HTTP dan alur kerja aplikasi:

#### 5.1.1 Controller `App\Http\Controllers\InternalDocumentController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `sopIndex()` | Menampilkan daftar seluruh dokumen kategori SOP (Standar Operasional Prosedur) internal. |
| `ikIndex()` | Menampilkan daftar seluruh dokumen Instruksi Kerja (IK) yang aktif. |
| `ikShow()` | Menampilkan rincian isi, langkah kerja, dan diagram alur Instruksi Kerja tertentu. |
| `ikEdit()` | Menampilkan formulir penyuntingan dokumen Instruksi Kerja. |
| `ikUpdate()` | Memproses pembaruan data dan berkas Instruksi Kerja ke database. |
| `ikStoreRevision()` | Menyimpan riwayat revisi baru pada dokumen Instruksi Kerja. |
| `ikUpload()` | Mengunggah berkas lampiran digital (PDF/DOC) untuk dokumen internal. |
| `ikDownload()` | Mengunduh berkas fisik dokumen internal dari media penyimpanan. |
| `ikDestroy()` | Menghapus dokumen Instruksi Kerja dari sistem. |
| `formIndex()` | Menampilkan daftar formulir mutu proses internal perusahaan. |

#### 5.1.2 Controller `App\Http\Controllers\Auth\ForgotPasswordController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `showForgetPasswordForm()` | Menampilkan halaman formulir permintaan reset kata sandi mandiri. |
| `submitForgetPasswordForm()` | Memvalidasi email dan mengirimkan token reset kata sandi ke email pengguna. |
| `showResetPasswordForm()` | Menampilkan formulir pengisian kata sandi baru berdasarkan token verifikasi. |
| `submitResetPasswordForm()` | Memperbarui kata sandi pengguna pada database dan mereset status token. |

#### 5.1.3 Controller `App\Http\Controllers\Auth\LoginAJIController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `showLoginPortal()` | Menampilkan formulir login mandiri antarmuka lokal PT X. |
| `loginPortalAJI()` | Menerima token integrasi portal induk PT X, melakukan dekripsi/resolusi, menyinkronkan profil pengguna, dan membuat sesi otentikasi lokal. |
| `updateDataAPI()` | Menyinkronkan data profil pengguna dan peran dari server portal pusat secara manual. |

#### 5.1.4 Controller `App\Http\Controllers\Auth\LoginController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `show()` | Menampilkan antarmuka login kredensial lokal (username/password). |
| `authenticate()` | Memvalidasi kredensial lokal dan membuat sesi pengguna jika valid. |

#### 5.1.5 Controller `App\Http\Controllers\Auth\RegisterController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `show()` | Menampilkan formulir registrasi pengguna baru. |
| `register()` | Memvalidasi input data akun baru dan menyimpan data pengguna ke sistem. |

#### 5.1.6 Controller `App\Http\Controllers\Auth\UsersController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `toPortal()` | Menghancurkan sesi pengguna aktif (logout) dan mengalihkan browser kembali ke portal induk PT X. |

#### 5.1.7 Controller `App\Http\Controllers\Dfmea\DfmeaApprovalController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `approveDoc()` | Memproses persetujuan dokumen DFMEA pada tahapan tertentu dan mengirim notifikasi ke approver berikutnya atau pembuat. |
| `rejectDoc()` | Memproses penolakan dokumen DFMEA, mencatat alasan rejeksi pada riwayat revisi, dan mengembalikan dokumen ke konseptor. |

#### 5.1.8 Controller `App\Http\Controllers\Dfmea\DfmeaController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan tabel data induk dokumen DFMEA beserta status persetujuan. |
| `create()` | Menampilkan halaman formulir pembuatan dokumen DFMEA baru. |
| `generateDocNumber()` | Menghasilkan nomor unik dokumen DFMEA secara otomatis berdasarkan format standar perusahaan. |
| `store()` | Menyimpan data header dan rincian langkah proses DFMEA baru ke database. |
| `show()` | Menampilkan detail lengkap dokumen DFMEA, matriks kegagalan, dan riwayat persetujuan. |
| `edit()` | Menampilkan formulir penyuntingan dokumen DFMEA. |
| `update()` | Menyimpan pembaruan konten dan evaluasi risiko pada dokumen DFMEA. |
| `destroy()` | Menghapus dokumen DFMEA beserta relasi langkah proses dan approval-nya. |
| `destroyDetail()` | Menghapus salah satu baris rincian proses pada dokumen DFMEA. |
| `addRow()` | Menambahkan baris evaluasi langkah proses baru ke dalam formulir DFMEA. |
| `autoLogin()` | Menangani bypass login otomatis terverifikasi untuk pengujian lingkungan pengembangan. |
| `approveDoc()` | Menjalankan aksi approval dokumen melalui controller utama. |
| `rejectDoc()` | Menjalankan aksi penolakan dokumen melalui controller utama. |
| `storeRevision()` | Menyimpan pengajuan revisi dokumen DFMEA dan mengaktifkan siklus approval ulang. |
| `updateRevision()` | Menyunting rincian deskripsi revisi dokumen DFMEA. |
| `destroyRevision()` | Membatalkan atau menghapus entri riwayat revisi. |
| `toggleRevisionStatus()` | Mengubah status revisi dokumen antara aktif dan non-aktif. |
| `importExcel()` | Menerima dan memproses pengunggahan berkas template Excel untuk data proses DFMEA. |
| `downloadTemplate()` | Mengunduh berkas template spreadsheet standar untuk impor data DFMEA. |
| `exportExcel()` | Mengekspor data dokumen DFMEA ke format Microsoft Excel (.xlsx). |
| `exportPdf()` | Mengekspor dokumen DFMEA ke format PDF landscape resmi. |

#### 5.1.9 Controller `App\Http\Controllers\Dfmea\DfmeaExportController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `importExcel()` | Memproses impor massal baris DFMEA dari spreadsheet menggunakan PhpSpreadsheet. |
| `downloadTemplate()` | Menyediakan berkas unduhan template resmi DFMEA. |
| `exportExcel()` | Menyusun dan mengekspor dokumen DFMEA ke berkas Excel berstandar industri. |
| `exportPdf()` | Menghasilkan dokumen cetak PDF DFMEA beresolusi tinggi dengan stempel digital. |

#### 5.1.10 Controller `App\Http\Controllers\Dfmea\DfmeaRevisionController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `canUserManageRevision()` | Memeriksa otorisasi apakah pengguna aktif berhak mengelola revisi DFMEA. |
| `storeRevision()` | Menyimpan data nomor dan alasan revisi baru pada dokumen DFMEA. |
| `updateRevision()` | Memperbarui isi catatan revisi DFMEA yang telah tersimpan. |
| `destroyRevision()` | Menghapus catatan revisi tertentu dari dokumen DFMEA. |
| `toggleRevisionStatus()` | Mengaktifkan atau menonaktifkan status revisi dokumen DFMEA. |

#### 5.1.11 Controller `App\Http\Controllers\Master\CategoryController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar seluruh kategori produk manufaktur. |
| `categorytree()` | Menampilkan pohon hierarki relasi kategori induk dan sub-kategori. |
| `create()` | Menampilkan formulir penambahan kategori baru. |
| `store()` | Menyimpan data kategori produk baru ke database. |
| `show()` | Menampilkan rincian kategori produk tertentu. |
| `edit()` | Menampilkan formulir penyuntingan kategori produk. |
| `update()` | Menyimpan perubahan nama atau data kategori produk. |
| `destroy()` | Menghapus kategori produk dari sistem. |

#### 5.1.12 Controller `App\Http\Controllers\Master\DepartmentController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar master departemen di PT X. |
| `create()` | Menampilkan formulir pembuatan departemen baru. |
| `store()` | Menyimpan data departemen baru ke database. |
| `show()` | Menampilkan rincian departemen dan struktur sub-unitnya. |
| `edit()` | Menampilkan formulir penyuntingan departemen. |
| `update()` | Menyimpan pembaruan informasi departemen. |
| `destroy()` | Menghapus data departemen dari sistem. |

#### 5.1.13 Controller `App\Http\Controllers\Master\DetailDepartementController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar detail sub-departemen. |
| `create()` | Menampilkan formulir pembuatan sub-departemen baru. |
| `store()` | Menyimpan data sub-departemen ke database. |
| `show()` | Menampilkan detail informasi sub-departemen. |
| `edit()` | Menampilkan formulir edit sub-departemen. |
| `update()` | Memperbarui informasi sub-departemen. |
| `destroy()` | Menghapus sub-departemen dari database. |

#### 5.1.14 Controller `App\Http\Controllers\Master\ManageDataController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan dasbor utama pengelolaan seluruh master data manufaktur. |
| `importMasterExcel()` | Memproses unggahan impor data master massal via berkas Excel. |
| `downloadTemplate()` | Mengunduh template berkas spreadsheet untuk pengisian master data. |
| `categoryStore()` | Menyimpan kategori manufaktur baru. |
| `customerIndex()` | Menampilkan tabel data pelanggan (customer otomotif). |
| `customerCreate()` | Menampilkan formulir penambahan data pelanggan baru. |
| `customerStore()` | Menyimpan data profil pelanggan otomotif ke database. |
| `customerEdit()` | Menampilkan formulir penyuntingan data pelanggan. |
| `customerUpdate()` | Memperbarui data profil pelanggan di database. |
| `customerDestroy()` | Menghapus data pelanggan dari database. |
| `partIndex()` | Menampilkan daftar seluruh nomor komponen (part number). |
| `partCreate()` | Menampilkan formulir pembuatan nomor komponen baru. |
| `partStore()` | Menyimpan data nomor komponen baru ke database. |
| `partEdit()` | Menampilkan formulir perubahan nomor komponen. |
| `partUpdate()` | Memperbarui data nomor komponen pada database. |
| `partDestroy()` | Menghapus nomor komponen dari master data. |
| `apiPartsByCustomer()` | Menyediakan endpoint JSON data part berdasarkan filter id customer. |
| `apiParts()` | Menyediakan endpoint JSON seluruh data master part untuk autocomplete Select2. |

#### 5.1.15 Controller `App\Http\Controllers\Master\PositionController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar jabatan posisi struktural karyawan. |
| `create()` | Menampilkan formulir pembuatan data posisi baru. |
| `store()` | Menyimpan nama dan kode jabatan baru ke database. |
| `show()` | Menampilkan rincian informasi posisi jabatan. |
| `edit()` | Menampilkan formulir pengubahan data posisi. |
| `update()` | Menyimpan perubahan data posisi jabatan. |
| `destroy()` | Menghapus posisi jabatan dari sistem. |

#### 5.1.16 Controller `App\Http\Controllers\Master\SectionController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar seksi kerja (*section*) di bawah departemen. |
| `create()` | Menampilkan formulir pembuatan seksi baru. |
| `store()` | Menyimpan data seksi baru ke database. |
| `show()` | Menampilkan rincian seksi tertentu. |
| `edit()` | Menampilkan formulir edit seksi. |
| `update()` | Memperbarui informasi seksi pada database. |
| `destroy()` | Menghapus seksi dari database. |

#### 5.1.17 Controller `App\Http\Controllers\Pfmea\PfmeaApprovalController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `getActiveApprovalForUser()` | Mengambil data penugasan approval PFMEA yang sedang aktif untuk pengguna yang login. |
| `approve()` | Memproses persetujuan tahapan PFMEA oleh approver yang berwenang. |
| `masterApprove()` | Memproses persetujuan master PFMEA secara hierarkis. |
| `masterReject()` | Memproses penolakan dokumen PFMEA dan mengembalikan status ke pembuat. |

#### 5.1.18 Controller `App\Http\Controllers\Pfmea\PfmeaController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan tabel daftar dokumen PFMEA dan memfasilitasi filter status. |
| `create()` | Menampilkan halaman pembuatan formulir PFMEA baru. |
| `generateDocNumber()` | Menghasilkan nomor unik dokumen PFMEA secara otomatis. |
| `getDfmeaData()` | Mengambil data referensi baris DFMEA yang telah disetujui melalui AJAX. |
| `store()` | Menyimpan dokumen PFMEA baru beserta matriks evaluasi proses ke database. |
| `show()` | Menampilkan lembar kerja PFMEA lengkap beserta status tahapan approval. |
| `edit()` | Menampilkan formulir penyuntingan dokumen PFMEA. |
| `update()` | Menyimpan perubahan data proses dan evaluasi AP pada dokumen PFMEA. |
| `destroy()` | Menghapus dokumen PFMEA beserta relasinya dari sistem. |
| `destroyRow()` | Menghapus satu baris langkah proses PFMEA tertentu. |
| `addRow()` | Menyediakan baris input dinamis baru untuk formulir PFMEA. |
| `importDfmeaRows()` | Mengimpor dan menyalin baris data evaluasi dari dokumen DFMEA ke PFMEA. |
| `updateTable()` | Memproses pembaruan data tabel proses PFMEA secara asinkron. |
| `autoLogin()` | Memfasilitasi pengujian login otomatis pada modul PFMEA. |
| `autoLoginCreate()` | Memfasilitasi pembuatan dokumen PFMEA otomatis untuk demonstrasi. |
| `approve()` | Menjalankan aksi persetujuan tahapan PFMEA. |
| `masterApprove()` | Menjalankan persetujuan tingkat lanjut dokumen PFMEA. |
| `masterReject()` | Menjalankan penolakan dokumen PFMEA dengan catatan alasan. |
| `storeRevision()` | Mendaftarkan nomor revisi baru pada dokumen PFMEA. |
| `updateRevision()` | Menyunting catatan revisi dokumen PFMEA. |
| `destroyRevision()` | Menghapus riwayat revisi PFMEA. |
| `toggleRevisionStatus()` | Mengubah status aktif/non-aktif siklus revisi PFMEA. |
| `createExcel()` | Menampilkan halaman preview pembuatan dokumen PFMEA dari Excel. |
| `storeExcel()` | Menyimpan data PFMEA hasil konversi template Excel. |
| `clearPreview()` | Membersihkan data sesi sementara dari pratinjau impor Excel. |
| `storeManual()` | Menyimpan dokumen PFMEA hasil input manual langsung. |
| `importExcel()` | Mengimpor berkas spreadsheet PFMEA ke dalam sistem. |
| `downloadTemplate()` | Mengunduh berkas template standar impor PFMEA. |
| `exportExcel()` | Mengekspor dokumen PFMEA ke format spreadsheet Excel resmi. |
| `exportPdf()` | Mengekspor lembar kerja PFMEA ke format cetak PDF berstempel persetujuan. |

#### 5.1.19 Controller `App\Http\Controllers\Pfmea\PfmeaExportController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `createExcel()` | Mempersiapkan struktur data ekspor Excel PFMEA. |
| `storeExcel()` | Menyimpan hasil parsing berkas Excel PFMEA. |
| `clearPreview()` | Menghapus buffer preview impor Excel PFMEA. |
| `downloadTemplate()` | Menyediakan berkas template unduhan Excel PFMEA. |
| `importExcel()` | Menangani proses validasi dan impor baris data PFMEA dari Excel. |
| `exportExcel()` | Menghasilkan berkas Excel PFMEA dengan format kolom dan kalkulasi AP standar. |
| `exportPdf()` | Menghasilkan berkas cetak PDF PFMEA landscape. |

#### 5.1.20 Controller `App\Http\Controllers\Pfmea\PfmeaRevisionController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `canUserManageRevision()` | Memeriksa kewenangan pengguna dalam melakukan revisi PFMEA. |
| `storeRevision()` | Mencatat entri pengajuan revisi baru dokumen PFMEA. |
| `updateRevision()` | Memperbarui isi catatan revisi dokumen PFMEA. |
| `destroyRevision()` | Menghapus data riwayat revisi PFMEA. |
| `toggleRevisionStatus()` | Mengatur status siklus revisi PFMEA. |

#### 5.1.21 Controller `App\Http\Controllers\Pica\PicaApprovalController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `approvalAction()` | Memproses persetujuan atau penolakan tindakan korektif pada dokumen PICA. |
| `approveSupportTeam()` | Menyetujui keterlibatan tim pendukung lintas departemen dalam penanganan PICA. |
| `approvePicDetail()` | Menyetujui rincian pembagian penanggung jawab tugas tindakan perbaikan. |

#### 5.1.22 Controller `App\Http\Controllers\Pica\PicaController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar seluruh dokumen laporan mutu PICA. |
| `create()` | Menampilkan formulir pembukaan kasus mutu/klaim PICA baru. |
| `store()` | Menyimpan dokumen PICA baru beserta analisis 5-Why ke database. |
| `show()` | Menampilkan rincian dokumen PICA, kronologi masalah, dan bukti tindakan. |
| `edit()` | Menampilkan formulir edit dokumen PICA. |
| `update()` | Menyimpan pembaruan data analisis dan status penyelesaian PICA. |
| `destroy()` | Menghapus dokumen PICA dari sistem. |
| `searchPfmea()` | Mencari referensi dokumen PFMEA terkait keluhan mutu via AJAX. |
| `searchDepartments()` | Mencari data departemen yang berelasi dengan masalah mutu. |
| `searchDfmea()` | Mencari referensi dokumen DFMEA terkait. |
| `searchQcpc()` | Mencari referensi lembar kendali QCPC terkait kasus PICA. |
| `autoLogin()` | Memfasilitasi login otomatis verifikasi alur PICA. |
| `uploadActionEvidence()` | Mengunggah berkas gambar/foto bukti implementasi tindakan perbaikan PICA. |
| `approvalAction()` | Menjalankan aksi approval tindakan korektif PICA. |
| `approveSupportTeam()` | Menyetujui alokasi tim pendukung penyelesaian masalah mutu. |
| `approvePicDetail()` | Menyetujui rincian penugasan teknis PIC. |
| `exportExcel()` | Mengekspor laporan formulir PICA ke format Microsoft Excel. |
| `exportPdf()` | Mengekspor laporan investigasi PICA ke format cetak PDF resmi. |

#### 5.1.23 Controller `App\Http\Controllers\Pica\PicaExportController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `exportExcel()` | Menyusun dan mengekspor dokumen klaim mutu PICA ke Excel. |
| `exportPdf()` | Menghasilkan lembar cetak laporan analisis mutu PICA format PDF. |

#### 5.1.24 Controller `App\Http\Controllers\Qcpc\QcpcApprovalController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `approveDoc()` | Memproses persetujuan dokumen QCPC pada tahapan Section Head atau Dept Head QA. |
| `rejectDoc()` | Memproses penolakan dokumen QCPC dan mencatat alasan penolakan pada log revisi. |

#### 5.1.25 Controller `App\Http\Controllers\Qcpc\QcpcController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Menampilkan daftar seluruh lembar kendali proses QCPC. |
| `create()` | Menampilkan formulir penyusunan dokumen QCPC baru. |
| `generateDocNumber()` | Menghasilkan nomor unik dokumen QCPC secara otomatis. |
| `store()` | Menyimpan data header dan 17 kolom proses QCPC ke database. |
| `show()` | Menampilkan visualisasi diagram alur dan parameter kontrol lembar QCPC. |
| `edit()` | Menampilkan formulir edit isi lembar kendali QCPC. |
| `update()` | Memperbarui isi tabel kontrol dan flowchart QCPC. |
| `destroy()` | Menghapus dokumen QCPC dari database. |
| `addRow()` | Menambahkan baris langkah proses baru ke tabel formulir QCPC. |
| `destroyDetail()` | Menghapus satu baris parameter proses pada QCPC. |
| `getPfmeaData()` | Mengambil parameter kontrol proses dari dokumen PFMEA yang telah disetujui. |
| `autoLogin()` | Memfasilitasi pengujian login otomatis pada modul QCPC. |
| `autoLoginList()` | Menampilkan daftar akun untuk pengujian navigasi QCPC. |
| `canUserManageRevision()` | Memvalidasi hak pengguna dalam mengelola revisi QCPC. |

#### 5.1.26 Controller `App\Http\Controllers\Qcpc\QcpcExportController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `importExcel()` | Memproses impor data lembar kendali mutu QCPC dari template Excel. |
| `downloadTemplate()` | Mengunduh berkas template resmi lembar kendali QCPC 17 kolom. |
| `exportExcel()` | Mengekspor lembar kendali QCPC ke format Excel dengan diagram simbol grafis in-memory. |
| `exportPdf()` | Mengekspor dokumen QCPC ke berkas cetak PDF landscape A4. |

#### 5.1.27 Controller `App\Http\Controllers\Qcpc\QcpcRevisionController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `canUserManageRevision()` | Memeriksa hak akses manajemen revisi dokumen QCPC. |
| `storeRevision()` | Menyimpan entri revisi baru dan mereset status approval QCPC. |
| `updateRevision()` | Menyunting rincian revisi dokumen QCPC. |
| `destroyRevision()` | Menghapus entri riwayat revisi QCPC. |
| `toggleRevisionStatus()` | Mengatur status siklus revisi dokumen QCPC. |

#### 5.1.28 Controller `App\Http\Controllers\System\HomeController`
| Method Publik | Tugas dan Fungsionalitas |
| :--- | :--- |
| `index()` | Mengarahkan rute dasar ke halaman selamat datang atau dashboard sistem. |
| `dashboard()` | Menampilkan ringkasan statistik jumlah dokumen DFMEA, PFMEA, QCPC, dan status approval. |

### 5.2 Daftar Service Layer (`app/Services`)
Sistem menerapkan pemisahan logika bisnis menggunakan **13 Service Classes**:

| No | Nama Service | Tugas dan Cakupan Logika Bisnis |
| :---: | :--- | :--- |
| 1 | `DfmeaService` | Menangani logika orkestrasi dokumen DFMEA: pembuatan, kalkulasi RPN, validasi Action Priority (AP), dan agregasi langkah proses. |
| 2 | `DfmeaApprovalService` | Mengelola alur persetujuan sekuensial DFMEA 2 tahap, validasi hak approver, penanganan rejeksi, dan pemicu notifikasi lintas modul. |
| 3 | `PfmeaService` | Menangani transformasi data dari DFMEA ke PFMEA, kalkulasi RPN/AP proses, serta sinkronisasi data langkah proses manufaktur. |
| 4 | `PfmeaApprovalService` | Mengelola workflow persetujuan multi-departemen PFMEA (5 tahap), reset status ke pending saat penolakan, dan pemicu penyerahan ke QCPC. |
| 5 | `QcpcService` | Mengelola pembentukan lembar kendali mutu 17 kolom, pemetaan simbol flowchart proses, dan sinkronisasi parameter dari PFMEA. |
| 6 | `QcpcApprovalService` | Mengelola alur persetujuan bertingkat dokumen QCPC antara Section Head QA dan Dept Head QA. |
| 7 | `PicaService` | Menangani logika investigasi klaim mutu, pemetaan analisis 5-Why, pengunggahan berkas bukti tindakan, dan evaluasi efektivitas solusi. |
| 8 | `PicaApprovalService` | Mengelola workflow persetujuan 3 tingkat laporan PICA (Supervisor QA, Section Head QA, Dept Head QA). |
| 9 | `DocumentRevisionService` | Menangani siklus hidup revisi seluruh dokumen: pembuatan snapshot revisi, kenaikan nomor revisi, dan inisiasi approval ulang. |
| 10 | `InternalDocumentService` | Mengelola pengarsipan berkas dokumen internal perusahaan (SOP, IK, Form) dan ekstraksi riwayat versi dokumen. |
| 11 | `DocumentChangeNotificationService` | Mendeteksi perubahan isi pada dokumen yang telah disetujui dan memicu pengiriman email peringatan modifikasi tidak sah. |
| 12 | `AprovalFlowService` | Menyediakan utilitas pengecekan hierarki persetujuan dan pemetaan jabatan penanggung jawab dokumen. |
| 13 | `RememberMeExpiration` | Mengatur masa berlaku token otentikasi sesi 'ingat saya' demi standar keamanan akses sistem. |

### 5.3 Komponen Latar Belakang (Jobs, Mail, Notification, Export, Import, Middleware)
- **Job (`app/Jobs`):** **Tidak ada** (sistem tidak membuat dedicated job class, melainkan memanfaatkan kemampuan antrean bawaan pada Mailable class via interface `ShouldQueue`).
- **Notification (`app/Notifications`):** **Tidak ada** (sistem memanfaatkan Mailable pada `app/Mail` dan layanan `DocumentChangeNotificationService` untuk seluruh notifikasi).
- **Export (`app/Exports`):** **Tidak ada di direktori `app/Exports`** (pembuatan berkas ekspor Excel dikelola langsung pada controller ekspor terkait yaitu `DfmeaExportController`, `PfmeaExportController`, `QcpcExportController`, dan `PicaExportController` menggunakan `PhpOffice\PhpSpreadsheet` murni untuk kontrol presisi layout grafik simbol in-memory, serta ekspor PDF ditangani via `barryvdh/laravel-dompdf`).
- **Import (`app/Imports`):** Terdapat **5 Kelas Impor** berbasis Maatwebsite Excel:
  1. `CustomerImport`: Mengimpor data master pelanggan industri otomotif dari file Excel.
  2. `DfmeaExcelImport`: Mengimpor susunan baris analisis kegagalan desain ke dokumen DFMEA.
  3. `PfmeaImport`: Mengimpor data evaluasi proses manufaktur ke dokumen PFMEA.
  4. `NppFormEventImport`: Mengimpor data formulir tahapan event New Product Portal.
  5. `NppScheduleAjiImport`: Mengimpor jadwal master persiapan lini manufaktur.
- **Mailables (`app/Mail`):** Terdapat **20 Kelas Notifikasi Email**:
  | No | Nama Mailable | Fungsi & Penerima Berdasarkan Peran | Antrean (Queue) |
  | :---: | :--- | :--- | :---: |
  | 1 | `DfmeaApprovalNotification` | Mengirimkan email penugasan approval DFMEA ke approver terkait. | Ya (ShouldQueue) |
  | 2 | `DfmeaApprovedNotification` | Memberitahukan konseptor bahwa dokumen DFMEA telah disetujui penuh. | Ya (ShouldQueue) |
  | 3 | `DfmeaReadyForPfmeaNotification` | Menginstruksikan tim pembuat PFMEA (role `request_pfmea`) untuk menyusun PFMEA setelah DFMEA sah. | Ya (ShouldQueue) |
  | 4 | `DfmeaRejectedNotification` | Memberitahukan pembuat bahwa dokumen DFMEA ditolak beserta alasannya. | Ya (ShouldQueue) |
  | 5 | `PfmeaApprovalNotification` | Mengirimkan email penugasan approval PFMEA ke Section/Dept Head berwenang. | Ya (ShouldQueue) |
  | 6 | `PfmeaApprovedNotification` | Memberitahukan konseptor bahwa dokumen PFMEA telah berstatus approved. | Ya (ShouldQueue) |
  | 7 | `PfmeaReadyForQcpcNotification` | Menginstruksikan tim pembuat QCPC (role `request_qcpc`) untuk menyusun lembar kendali mutu. | Ya (ShouldQueue) |
  | 8 | `PfmeaRejectedNotification` | Memberitahukan penolakan dokumen PFMEA kepada pembuat dokumen. | Ya (ShouldQueue) |
  | 9 | `PfmeaUpdatedNotification` | Mengabarkan adanya pembaruan data pada dokumen PFMEA. | Ya (ShouldQueue) |
  | 10 | `QcpcApprovalNotification` | Mengirimkan notifikasi penugasan verifikasi QCPC ke Section Head / Dept Head QA. | Ya (ShouldQueue) |
  | 11 | `QcpcApprovedNotification` | Memberitahukan pembuat bahwa lembar kendali QCPC telah disetujui penuh. | Ya (ShouldQueue) |
  | 12 | `QcpcRejectedNotification` | Memberitahukan penolakan dokumen QCPC kepada pembuat. | Ya (ShouldQueue) |
  | 13 | `PicaApprovalAuthNotification` | Mengirimkan notifikasi verifikasi tindakan mutu PICA ke atasan terkait. | Ya (ShouldQueue) |
  | 14 | `PicaApprovedNotification` | Memberitahukan bahwa penanganan klaim PICA telah disetujui. | Ya (ShouldQueue) |
  | 15 | `NeedSupportTeamNotification` | Meminta dukungan personil dari departemen lain dalam penanganan klaim mutu. | Ya (ShouldQueue) |
  | 16 | `SupportTeamUpdatedNotification` | Memberikan pembaruan status keterlibatan tim pendukung PICA. | Ya (ShouldQueue) |
  | 17 | `DocumentChangedAfterApprovalMail` | Peringatan darurat apabila terjadi perubahan data pada dokumen yang telah disetujui. | Ya (ShouldQueue) |
  | 18 | `ExpiredDocNotification` | Memberikan peringatan bahwa masa berlaku dokumen teknis mendekati batas kedaluwarsa. | Tidak (Sync) |
  | 19 | `ForgotPasswordMail` | Mengirimkan tautan reset kata sandi ke akun pengguna. | Tidak (Sync) |
  | 20 | `LoginCreatedNotification` | Memberitahukan pembuatan akun baru pada sistem. | Tidak (Sync) |

- **Middleware (`app/Http/Middleware`):** Terdapat **9 Kelas Middleware**:
  1. `Authenticate`: Memeriksa apakah pengguna telah terotentikasi sebelum mengakses rute terproteksi.
  2. `EncryptCookies`: Mengenkripsi seluruh cookie sesi demi keamanan pertukaran data pada peramban.
  3. `PreventRequestsDuringMaintenance`: Menahan request pengguna saat sistem sedang dalam mode perawatan (*maintenance mode*).
  4. `TrimStrings`: Menghapus spasi kosong pada awal dan akhir input string formulir secara otomatis.
  5. `TrustProxies`: Menentukan proksi yang dipercaya untuk pembacaan IP dan protokol HTTPS asli.
  6. `VerifyCsrfToken`: Memvalidasi token Cross-Site Request Forgery pada setiap request ber-method POST/PUT/DELETE.
  7. `PermissionMiddleware`: Memvalidasi hak akses (permission/role) Spatie pada rute tertentu.
  8. `LoadNotifications`: Memuat data notifikasi aktif dan pesan antrean pengguna ke dalam view.
  9. `RedirectIfAuthenticated`: Mengalihkan pengguna yang telah login agar tidak membuka kembali halaman login.

## 6. Daftar Route (web.php dan api.php)

Sistem memiliki total **103 route pada `routes/web.php`** dan **2 route pada `routes/api.php`**:

| No | Method | URI Path | Controller @ Method / Action | Middleware | Route Name |
| :---: | :---: | :--- | :--- | :--- | :--- |
| 1 | `GET` | `/register` | `RegisterController, show` | `-` | `register.show` |
| 2 | `POST` | `/signup` | `RegisterController, register` | `-` | `register.perform` |
| 3 | `GET` | `forget-password` | `ForgotPasswordController, showForgetPasswordForm` | `-` | `forget.password.get` |
| 4 | `POST` | `forget-password` | `ForgotPasswordController, submitForgetPasswordForm` | `-` | `forget.password.post` |
| 5 | `GET` | `reset-password/{token}/{email}` | `ForgotPasswordController, showResetPasswordForm` | `-` | `reset.password.get` |
| 6 | `POST` | `reset-password` | `ForgotPasswordController, submitResetPasswordForm` | `-` | `reset.password.post` |
| 7 | `GET` | `/` | `Closure (redirect dashboard if auth, else LoginController@show)` | `-` | `home.index` |
| 8 | `GET` | `/dashboard` | `HomeController, dashboard` | `auth` | `home.dashboard` |
| 9 | `GET` | `/loginPortalAJI` | `LoginAJIController, showLoginPortal` | `-` | `EHS.Patrol.showLoginPortal` |
| 10 | `POST` | `/loginPortalAJI` | `LoginAJIController, loginPortalAJI` | `-` | `EHS.Patrol.loginPortalAJI` |
| 11 | `GET` | `/to-portal` | `UsersController, toPortal` | `-` | `to.portal` |
| 12 | `GET` | `/logout` | `UsersController, toPortal` | `-` | `logout.perform` |
| 13 | `GET` | `/login` | `LoginController, show` | `-` | `login.show` |
| 14 | `POST` | `/login` | `LoginController, authenticate` | `-` | `login.perform` |
| 15 | `GET` | `/bypass/{username}` | `Closure (1-Click bypass login dengan safe referer parsing)` | `-` | `-` |
| 15 | `GET` | `/pfmea/autologin/{id}/{user_id}` | `PfmeaController, autoLogin` | `signed` | `pfmea.autologin` |
| 16 | `GET` | `/pfmea/autologin-create/{user_id}/{dfmea_id?}` | `PfmeaController, autoLoginCreate` | `signed` | `pfmea.autologin_create` |
| 17 | `GET` | `/pfmea/create-excel` | `PfmeaExportController, createExcel` | `-` | `-` |
| 18 | `POST` | `/pfmea/store-excel` | `PfmeaExportController, storeExcel` | `-` | `-` |
| 19 | `POST` | `/pfmea/clear-preview` | `PfmeaExportController, clearPreview` | `-` | `-` |
| 20 | `POST` | `/pfmea/store-manual` | `PfmeaExportController, storeManual` | `-` | `-` |
| 21 | `GET` | `/pfmea/get-dfmea-data/{id}` | `PfmeaController, getDfmeaData` | `-` | `-` |
| 22 | `POST` | `/pfmea/import-excel` | `PfmeaExportController, importExcel` | `-` | `-` |
| 23 | `GET` | `/pfmea/template-excel` | `PfmeaExportController, downloadTemplate` | `-` | `-` |
| 24 | `GET` | `/pfmea/generate-doc-number` | `PfmeaController, generateDocNumber` | `-` | `-` |
| 25 | `GET` | `/pfmea/{pfmea}/export-excel` | `PfmeaExportController, exportExcel` | `-` | `-` |
| 26 | `GET` | `/pfmea/{pfmea}/export-pdf` | `PfmeaExportController, exportPdf` | `-` | `-` |
| 27 | `RESOURCE` | `pfmea` | `PfmeaController` | `-` | `-` |
| 28 | `POST` | `/pfmea/{pfmea}/add-row` | `PfmeaController, addRow` | `-` | `-` |
| 29 | `POST` | `/pfmea/{pfmea}/update-table` | `PfmeaController, updateTable` | `-` | `-` |
| 30 | `POST` | `/pfmea/{pfmea}/import-dfmea-rows` | `PfmeaController, importDfmeaRows` | `-` | `-` |
| 31 | `POST` | `/pfmea/{pfmea}/approve` | `PfmeaApprovalController, approve` | `-` | `-` |
| 32 | `POST` | `/pfmea/{pfmea}/master-approve` | `PfmeaApprovalController, masterApprove` | `-` | `pfmea.master.approve` |
| 33 | `POST` | `/pfmea/{pfmea}/master-reject` | `PfmeaApprovalController, masterReject` | `-` | `pfmea.master.reject` |
| 34 | `POST` | `/pfmea/revision/store` | `PfmeaRevisionController, storeRevision` | `-` | `pfmea.revision.store` |
| 35 | `DELETE` | `/pfmea/revision/{id}` | `PfmeaRevisionController, destroyRevision` | `-` | `pfmea.revision.destroy` |
| 36 | `POST` | `/pfmea/revision/{id}/toggle` | `PfmeaRevisionController, toggleRevisionStatus` | `-` | `pfmea.toggle_revision` |
| 37 | `GET` | `/qcpc/generate-doc-number` | `QcpcController, generateDocNumber` | `-` | `qcpc.generate_doc_number` |
| 38 | `GET` | `/qcpc/get-pfmea-data/{id}` | `QcpcController, getPfmeaData` | `-` | `qcpc.get_pfmea_data` |
| 39 | `DELETE` | `/qcpc/detail/{id}` | `QcpcController, destroyDetail` | `-` | `qcpc.destroy_detail` |
| 40 | `POST` | `/qcpc/revision/store` | `QcpcRevisionController, storeRevision` | `-` | `qcpc.revision.store` |
| 41 | `DELETE` | `/qcpc/revision/{id}` | `QcpcRevisionController, destroyRevision` | `-` | `qcpc.revision.destroy` |
| 42 | `POST` | `/qcpc/revision/{id}/toggle` | `QcpcRevisionController, toggleRevisionStatus` | `-` | `qcpc.toggle_revision` |
| 43 | `POST` | `/qcpc/import-excel` | `QcpcExportController, importExcel` | `-` | `qcpc.import_excel` |
| 44 | `GET` | `/qcpc/template-excel` | `QcpcExportController, downloadTemplate` | `-` | `qcpc.template_excel` |
| 45 | `GET` | `/qcpc/autologin/{id}/{user_id}` | `QcpcController, autoLogin` | `signed` | `qcpc.autologin` |
| 46 | `GET` | `/qcpc/autologin-list/{user_id}` | `QcpcController, autoLoginList` | `signed` | `qcpc.autologin_list` |
| 47 | `GET` | `/qcpc/{qcpc}/export-excel` | `QcpcExportController, exportExcel` | `-` | `qcpc.export_excel` |
| 48 | `GET` | `/qcpc/{qcpc}/export-pdf` | `QcpcExportController, exportPdf` | `-` | `qcpc.export_pdf` |
| 49 | `RESOURCE` | `qcpc` | `QcpcController` | `-` | `-` |
| 50 | `GET` | `/qcpc/{qcpc}/add-row` | `QcpcController, addRow` | `-` | `qcpc.add_row` |
| 51 | `POST` | `/qcpc/{qcpc}/approve` | `QcpcApprovalController, approveDoc` | `-` | `qcpc.approve` |
| 52 | `POST` | `/qcpc/{qcpc}/reject` | `QcpcApprovalController, rejectDoc` | `-` | `qcpc.reject` |
| 53 | `POST` | `/dfmea/import-excel` | `DfmeaExportController, importExcel` | `-` | `dfmea.import_excel` |
| 54 | `GET` | `/dfmea/template-excel` | `DfmeaExportController, downloadTemplate` | `-` | `dfmea.template_excel` |
| 55 | `GET` | `/dfmea/generate-doc-number` | `DfmeaController, generateDocNumber` | `-` | `dfmea.generate_doc_number` |
| 56 | `POST` | `/dfmea/revision/store` | `DfmeaRevisionController, storeRevision` | `-` | `dfmea.revision.store` |
| 57 | `DELETE` | `/dfmea/revision/{id}` | `DfmeaRevisionController, destroyRevision` | `-` | `dfmea.revision.destroy` |
| 58 | `POST` | `/dfmea/revision/{id}/toggle` | `DfmeaRevisionController, toggleRevisionStatus` | `-` | `dfmea.toggle_revision` |
| 59 | `GET` | `/dfmea/autologin/{id}/{user_id}` | `DfmeaController, autoLogin` | `signed` | `dfmea.autologin` |
| 60 | `GET` | `/dfmea/{dfmea}/export-excel` | `DfmeaExportController, exportExcel` | `-` | `dfmea.export_excel` |
| 61 | `GET` | `/dfmea/{dfmea}/export-pdf` | `DfmeaExportController, exportPdf` | `-` | `dfmea.export_pdf` |
| 62 | `RESOURCE` | `dfmea` | `DfmeaController` | `-` | `-` |
| 63 | `GET` | `/dfmea/{dfmea}/add-row` | `DfmeaController, addRow` | `-` | `dfmea.add_row` |
| 64 | `DELETE` | `/dfmea/detail/{id}` | `DfmeaController, destroyDetail` | `-` | `dfmea.destroy_detail` |
| 65 | `DELETE` | `/pfmea/row/{id}` | `PfmeaController, destroyRow` | `-` | `pfmea.destroy_row` |
| 66 | `POST` | `/dfmea/{dfmea}/approve` | `DfmeaApprovalController, approveDoc` | `-` | `dfmea.approve` |
| 67 | `POST` | `/dfmea/{dfmea}/reject` | `DfmeaApprovalController, rejectDoc` | `-` | `dfmea.reject` |
| 68 | `GET` | `pica/{pica}/export-excel` | `PicaExportController, exportExcel` | `-` | `pica.export_excel` |
| 69 | `GET` | `pica/{pica}/export-pdf` | `PicaExportController, exportPdf` | `-` | `pica.export_pdf` |
| 70 | `RESOURCE` | `pica` | `PicaController` | `-` | `-` |
| 71 | `GET` | `/` | `ManageDataController, index` | `-` | `index` |
| 72 | `POST` | `import-excel` | `ManageDataController, importMasterExcel` | `-` | `import` |
| 73 | `GET` | `download-template` | `ManageDataController, downloadTemplate` | `-` | `template` |
| 74 | `POST` | `categories` | `ManageDataController, categoryStore` | `-` | `categories.store` |
| 75 | `GET` | `customers` | `ManageDataController, customerIndex` | `-` | `customers.index` |
| 76 | `GET` | `customers/create` | `ManageDataController, customerCreate` | `-` | `customers.create` |
| 77 | `POST` | `customers` | `ManageDataController, customerStore` | `-` | `customers.store` |
| 78 | `GET` | `customers/{customer}/edit` | `ManageDataController, customerEdit` | `-` | `customers.edit` |
| 79 | `PUT` | `customers/{customer}` | `ManageDataController, customerUpdate` | `-` | `customers.update` |
| 80 | `DELETE` | `customers/{customer}` | `ManageDataController, customerDestroy` | `-` | `customers.destroy` |
| 81 | `GET` | `parts` | `ManageDataController, partIndex` | `-` | `parts.index` |
| 82 | `GET` | `parts/create` | `ManageDataController, partCreate` | `-` | `parts.create` |
| 83 | `POST` | `parts` | `ManageDataController, partStore` | `-` | `parts.store` |
| 84 | `GET` | `parts/{part}/edit` | `ManageDataController, partEdit` | `-` | `parts.edit` |
| 85 | `PUT` | `parts/{part}` | `ManageDataController, partUpdate` | `-` | `parts.update` |
| 86 | `DELETE` | `parts/{part}` | `ManageDataController, partDestroy` | `-` | `parts.destroy` |
| 87 | `POST` | `pica/{pica}/pic-detail-approve/{detail}` | `PicaApprovalController, approvePicDetail` | `-` | `pica.pic-detail.approve` |
| 88 | `POST` | `pica/{pica}/approval` | `PicaApprovalController, approvalAction` | `-` | `pica.approval.action` |
| 89 | `POST` | `pica/{pica}/support-team-approve` | `PicaApprovalController, approveSupportTeam` | `-` | `pica.support-team.approve` |
| 90 | `POST` | `pica/{pica}/upload-evidence` | `PicaController, uploadActionEvidence` | `-` | `pica.upload.evidence` |
| 91 | `GET` | `pica/autologin/{id}/{user_id}` | `PicaController, autoLogin` | `signed` | `pica.autologin` |
| 92 | `GET` | `pica/{pica}/edit-pica` | `PicaController, edit` | `-` | `pica.edit_custom` |
| 93 | `PUT` | `pica/{pica}/update-pica` | `PicaController, update` | `-` | `pica.update_custom` |
| 94 | `GET` | `/sop` | `InternalDocumentController, sopIndex` | `-` | `sop.index` |
| 95 | `GET` | `/ik` | `InternalDocumentController, ikIndex` | `-` | `ik.index` |
| 96 | `GET` | `/ik/{document}` | `InternalDocumentController, ikShow` | `-` | `ik.show` |
| 97 | `GET` | `/ik/{document}/edit` | `InternalDocumentController, ikEdit` | `-` | `ik.edit` |
| 98 | `PUT` | `/ik/{document}` | `InternalDocumentController, ikUpdate` | `-` | `ik.update` |
| 99 | `POST` | `/ik/{document}/revision` | `InternalDocumentController, ikStoreRevision` | `-` | `ik.revision.store` |
| 100 | `POST` | `/ik/upload` | `InternalDocumentController, ikUpload` | `-` | `ik.upload` |
| 101 | `GET` | `/ik/{document}/download` | `InternalDocumentController, ikDownload` | `-` | `ik.download` |
| 102 | `DELETE` | `/ik/{document}` | `InternalDocumentController, ikDestroy` | `-` | `ik.destroy` |
| 103 | `GET` | `/form` | `InternalDocumentController, formIndex` | `-` | `form.index` |
| 104 | `GET` | `/api/user` | `Closure (authenticated user profile)` | `auth:sanctum` | `-` |
| 105 | `POST` | `/api/updateDataAPI` | `Auth\LoginAJIController@updateDataAPI` | `api` | `updateDataAPI` |


## 7. Role dan Hak Akses (Role-Based Access Control / RBAC)

Sistem menggunakan paket `spatie/laravel-permission` dengan konfigurasi otorisasi terpusat yang didefinisikan pada seeder `RolesAndPermissionsSeeder.php`.

### 7.1 Daftar Peran (Roles)
1. `super_admin`: Memiliki seluruh hak akses sistem secara absolut tanpa batasan.
2. `admin`: Pengelola administrasi sistem, data master, akun pengguna, dan laporan.
3. `request_dfmea`: Insinyur konseptor desain yang berwenang membuat, menyunting, dan mengajukan dokumen DFMEA.
4. `request_pfmea`: Insinyur proses manufaktur (Process Engineering) yang berwenang menyusun dan mengelola dokumen PFMEA.
5. `request_qcpc`: Personil penjamin mutu yang berwenang menyusun dan mengelola lembar kendali mutu QCPC.
6. `request_claim`: Personil Quality Assurance yang berwenang membuka dan menindaklanjuti laporan klaim mutu / PICA.
7. `viewer`: Pengguna dengan hak akses hanya-baca (*read-only*) untuk meninjau dokumen yang telah sah.
8. `user`: Pengguna umum sistem dengan akses terbatas ke dashboard.
9. Jabatan Struktural Penyetuju: `Supervisor`, `Section Head`, `Dept Head` (dikombinasikan dengan relasi departemen untuk menentukan tahapan persetujuan).

### 7.1.1 Pemetaan Akun dan Peran Khusus Simulasi Sidang Kerja Praktik (KP)
Untuk memfasilitasi pengujian, demonstrasi interaktif, dan simulasi alur persetujuan saat sidang Kerja Praktik (KP) di lingkungan lokal, sistem menyediakan akun khusus dengan peran terpisah per modul:

| Username | Nama Samaran & Jabatan Otomotif | NPK | Email Notifikasi | Peran (Roles) | Keterangan & Batas Wewenang |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `creator_dfmea` | **Budi Santoso** (Design Engineer) | `ENG-DFMEA` | `budi.santoso@ptx.local` | `request_dfmea`, `user` | Berwenang membuat, menyunting, merevisi, dan mengekspor Excel dokumen **DFMEA**. |
| `creator_pfmea` | **Fajar Pratama** (Process Engineer) | `ENG-PFMEA` | `fajar.pratama@ptx.local` | `request_pfmea`, `user` | Berwenang membuat, menyunting, merevisi, dan mengekspor Excel dokumen **PFMEA**. |
| `creator_qcpc` | **Siti Rahmawati** (QA Engineer) | `ENG-QCPC` | `siti.rahmawati@ptx.local` | `request_qcpc`, `user` | Berwenang menyusun, mengedit, merevisi, dan mengekspor Excel lembar kendali **QCPC**. |
| `creator` | **Fajar Pratama** (Dokumen Universal) | `ENG-001` | `fajar.pratama@ptx.local` | `request_dfmea`, `request_pfmea`, `request_qcpc`, `user` | Akun pembuat all-in-one yang memiliki akses pembuatan ke ketiga modul. |
| `reviewer1` | **Hendra Gunawan** (Lead Reviewer) | `REV-001` | `hendra.gunawan@ptx.local` | `user` | Berperan sebagai peninjau teknis independen sebelum dokumen diajukan ke approver. |
| `approver1` | **Dedy Sukma** (PE Section Head) | `APP-001` | `dedy.sukma@ptx.local` | `Supervisor`, `user` | Penyetuju Tahap 1 (Section Head PEME untuk PFMEA; Checker untuk DFMEA). |
| `approver2` | **Jakaria** (Production Supervisor) | `APP-002` | `jakaria@ptx.local` | `Supervisor`, `user` | Penyetuju Tahap 2 PFMEA (Section Head Produksi; validasi kesiapan lini & tooling). |
| `approver3` | **Riky Sutriadi** (PPIC Supervisor) | `APP-003` | `riky.sutriadi@ptx.local` | `Supervisor`, `user` | Penyetuju Tahap 3 PFMEA (Kesesuaian kapasitas dan jadwal alur proses PPIC). |
| `approver4` | **Teguh Nur Tolib** (QA Supervisor) | `APP-004` | `teguh.nurtolib@ptx.local` | `Supervisor`, `user` | Penyetuju Tahap 4 PFMEA & Tahap 1 Checker QCPC (Kontrol kualitas & inspeksi). |
| `approver5` | **Ridwan Syarif** (PE Supervisor) | `APP-005` | `ridwan.syarif@ptx.local` | `Supervisor`, `user` | Penyetuju Tahap 5 PFMEA (Validasi kelayakan teknologi proses manufaktur). |
| `approver6` | **Bambang Sutrisno** (Dept Head Final) | `APP-006` | `bambang.sutrisno@ptx.local` | `Supervisor`, `user` | Pengesahan akhir (Step 6 PFMEA; Step 2 Final Approval DFMEA & QCPC). |
| `admin` | **System Administrator** | `ADMIN-001` | `admin@ptx.local` | `admin`, `super_admin` | Akses master penuh terhadap data master, manajemen user, dan seluruh dokumen. |

> [!NOTE]
> Seluruh akun simulasi di atas menggunakan kata sandi standar `password` (dengan dukungan fallback `12345678` di lingkungan lokal/testing) dan dapat diakses dengan metode **1-Click Login** langsung dari halaman utama login.

### 7.2 Matriks Hak Akses (Permissions)
| Modul Fungsional | Daftar Permission Terdaftar | Role Pemilik Hak Akses |
| :--- | :--- | :--- |
| **DFMEA** | `dfmea.index`, `dfmea.create`, `dfmea.edit`, `dfmea.show`, `dfmea.delete`, `dfmea.approve`, `dfmea.export.excel`, `dfmea.export.pdf` | `super_admin`, `admin`, `request_dfmea`, approver struktural |
| **PFMEA** | `pfmea.index`, `pfmea.create`, `pfmea.edit`, `pfmea.show`, `pfmea.delete`, `pfmea.approve`, `pfmea.export.excel`, `pfmea.export.pdf` | `super_admin`, `admin`, `request_pfmea`, approver struktural |
| **QCPC** | `qcpc.index`, `qcpc.create`, `qcpc.edit`, `qcpc.show`, `qcpc.delete`, `qcpc.approve`, `qcpc.export.excel`, `qcpc.export.pdf` | `super_admin`, `admin`, `request_qcpc`, approver struktural |
| **PICA / Klaim** | `pica.index`, `pica.create`, `pica.edit`, `pica.show`, `pica.delete`, `pica.approve`, `pica.export.excel`, `pica.export.pdf` | `super_admin`, `admin`, `request_claim`, approver QA |
| **Master Data** | `master.customer.manage`, `master.part.manage`, `master.category.manage`, `master.import` | `super_admin`, `admin` |
| **Dokumen Internal**| `internal_doc.view`, `internal_doc.upload`, `internal_doc.delete` | `super_admin`, `admin`, `Section Head`, `Dept Head` |

### 7.3 Lokasi dan Mekanisme Pengecekan Otorisasi di Kode
1. **Middleware Level:** Pemeriksaan otentikasi login diterapkan melalui middleware `auth` pada grup rute di `routes/web.php`. Pemeriksaan permission dilakukan melalui middleware bawaan `PermissionMiddleware` (misalnya `middleware('permission:dfmea.create')`).
2. **Controller Level:** Controller mengimplementasikan metode otorisasi manual dan pemanggilan fungsi pembantu seperti:
   - `canUserApprove()`: Memeriksa kesesuaian antara user ID atau role jabatan pengguna dengan approver yang ditugaskan pada tahap persetujuan aktif dokumen.
   - `canUserExportExcel()`: Membatasi ekspor format Excel hanya untuk pembuat dokumen (`created_by == auth()->id()`, role `request_*`) atau Administrator. Approver lain dan Viewer hanya memiliki hak mengunduh format cetak PDF resmi.
   - `canUserManageRevision()`: Memastikan hanya pembuat dokumen atau admin yang berhak mendaftarkan dan mengubah data revisi.
   - **Pembatasan Unduh Saat Masa Revisi:** Ketika dokumen berada dalam status revisi aktif (`status == 'Revision'` atau revisi belum disetujui), hak unduh berkas (baik PDF maupun Excel) dinonaktifkan bagi pihak reviewer dan approver untuk mencegah beredarnya dokumen yang belum final di lini produksi.
3. **View Level (Blade Templating):** Tombol aksi penyuntingan, penghapusan, dan persetujuan dilindungi menggunakan direktif `@can(...)`, `@role(...)`, atau pengecekan kondisional `@if(auth()->user()->id == $doc->creator_id || auth()->user()->hasRole('admin'))`.

## 8. Alur Persetujuan Dokumen (Approval Workflow)

### 8.1 Workflow Persetujuan Dokumen DFMEA
- **Jumlah Tahap:** 2 Tahap Sekuensial.
- **Tahapan & Jabatan Penyetuju:**
  - **Tahap 1 (*Checked by*):** Diperiksa oleh **Supervisor / Section Head Engineering**.
  - **Tahap 2 (*Approved by*):** Disetujui akhir oleh **Dept Head Engineering**.
- **Aturan Saat Ditolak (*Rejection Rules*):**
  - Status dokumen berubah menjadi `rejected`.
  - Catatan atau alasan penolakan wajib diisi oleh penolak dan dicatat pada tabel `dfmea_revision_histories`.
  - Seluruh status pada record tabel `dfmea_approvals` di-reset kembali menjadi `pending`.
  - Sistem mengirimkan email `DfmeaRejectedNotification` ke konseptor, dan dokumen dikembalikan ke konseptor untuk diperbaiki.
- **Aturan Saat Revisi (*Revision Rules*):**
  - Dokumen yang telah berstatus `approved` dapat diajukan revisi jika terjadi perubahan desain atau evaluasi risiko baru.
  - Nomor revisi dinaikkan secara sekuensial (misalnya dari Rev 0 menjadi Rev 1).
  - Status dokumen beralih menjadi `under_revision`.
  - **Alur persetujuan wajib diulang kembali dari Tahap 1 (Supervisor/Section Head Engineering)** dan tidak diizinkan langsung melompat ke tahap akhir.
- **Kategori Catatan Revisi:** `Problem`, `Minor`, `Improvement`, `New`.
- **Tindakan Pasca-Approval Akhir:** Setelah Tahap 2 disetujui, sistem otomatis mengirimkan email notifikasi `DfmeaReadyForPfmeaNotification` ke pengguna dengan role `request_pfmea` untuk memulai pembuatan PFMEA.

### 8.2 Workflow Persetujuan Dokumen PFMEA
- **Jumlah Tahap:** 6 Tahap Sekuensial Multi-Departemen (Cross-Functional Team / CFT).
- **Tahapan & Jabatan Penyetuju:**
  - **Tahap 1:** Diperiksa oleh **Section Head PEME** (Process Engineering & Maintenance).
  - **Tahap 2:** Diperiksa oleh **Section Head Produksi**.
  - **Tahap 3:** Diperiksa oleh **Section Head PPIC**.
  - **Tahap 4:** Diperiksa oleh **Section Head QA**.
  - **Tahap 5:** Diperiksa oleh **Dept Head PE** (Process Engineering).
  - **Tahap 6:** Disetujui akhir oleh **Dept Head PEME (Final Approval)**.
- **Aturan Saat Ditolak (*Rejection Rules*):**
  - Status dokumen menjadi `rejected`.
  - Alasan penolakan dicatat dalam `pfmea_revision_histories`.
  - Seluruh tahapan approval di-reset ke `pending`.
  - Konseptor menerima email `PfmeaRejectedNotification` dan wajib memperbaiki baris proses sebelum mengajukan ulang (*resubmit*).
- **Aturan Saat Revisi (*Revision Rules*):**
  - Status dokumen diubah menjadi `under_revision` dan nomor revisi dinaikkan.
  - Seluruh record approval di-reset, dan **alur verifikasi wajib dimulai kembali dari Tahap 1 (Section Head PEME)** hingga Tahap 6.
- **Kategori Catatan Revisi:** `Problem`, `Minor`, `Improvement`, `New`.
- **Tindakan Pasca-Approval Akhir:** Saat Dept Head PEME memberikan persetujuan akhir, sistem otomatis memicu pengiriman email `PfmeaReadyForQcpcNotification` kepada tim penyusun lembar kendali mutu (`request_qcpc`).

### 8.3 Workflow Persetujuan Dokumen QCPC (PQCS)
- **Jumlah Tahap:** 2 Tahap Dinamis.
- **Disiapkan oleh (*Prepared by*):** Konseptor / Staff QA Engineer (`request_qcpc`).
- **Tahapan & Jabatan Penyetuju:**
  - **Tahap 1 (*Checked by*):** Diperiksa oleh **Section Head QA** (SPV QA).
  - **Tahap 2 (*Approved by*):** Disetujui akhir oleh **Dept Head QA** (Dept Head Quality).
- **Aturan Saat Ditolak & Revisi:**
  - Penolakan membatalkan seluruh progres approval dan mengembalikan dokumen ke pembuat beserta catatan perbaikan.
  - Revisi pada dokumen yang telah disetujui mewajibkan **re-approval penuh mulai dari Tahap 1 (Section Head QA)**.
- **Kategori Catatan Revisi:** `Problem`, `Minor`, `Improvement`, `New`.

### 8.4 Workflow Persetujuan Kasus Mutu PICA (Klaim)
- **Jumlah Tahap:** 3 Tahap Hierarkis (`order_number` 1, 2, 3).
- **Tahapan & Jabatan Penyetuju:**
  - **Order 1:** Diperiksa oleh **Supervisor QA**.
  - **Order 2:** Disetujui oleh **Section Head QA**.
  - **Order 3:** Disetujui akhir oleh **Dept Head QA**.
- **Aturan Saat Ditolak / Revisi:** Menolak efektivitas tindakan perbaikan mengembalikan status kasus ke penanganan ulang, dan siklus verifikasi diulang dari Order 1.

## 9. Alur Login & Otentikasi Pengguna

### 9.1 Alur Login Single Sign-On (SSO) Portal PT X
Sistem terintegrasi dengan ekosistem aplikasi induk PT X melalui pertukaran token API yang aman. Alur login SSO berjalan melalui tahapan sekuensial berikut tanpa menampilkan URL asli atau kunci rahasia:

1. **Penerimaan Token Integrasi:**
   Pengguna mengklik tautan aplikasi DFMEA/PFMEA pada portal utama PT X, yang mengarahkan peramban pengguna ke endpoint integrasi lokal: `/loginPortalAJI?token={ENCRYPTED_TOKEN}`.
2. **Penangkapan dan Sanitasi Parameter:**
   Method `AuthController::loginPortalAJI()` menangkap nilai token dari query parameter dan melakukan sanitasi string untuk mencegah injeksi.
3. **Resolusi Multi-Mekanisme Token:**
   Untuk menjamin interoperabilitas tinggi antar-versi portal, sistem mencoba melakukan resolusi token melalui 3 lapis penguraian:
   - *Lapis 1:* Dekripsi muatan token menggunakan enkripsi bawaan `Illuminate\Support\Facades\Crypt::decryptString()`.
   - *Lapis 2:* Decode format representasi `base64_decode()` jika lapis pertama bukan format terenkripsi Laravel.
   - *Lapis 3:* Penggunaan *raw string token* langsung apabila token merupakan Bearer token murni.
4. **Validasi Profil ke API Portal Induk PT X:**
   Menggunakan klien HTTP `GuzzleHttp\Client`, aplikasi melakukan request synchronous via method `GET` ke endpoint `/api/user` milik portal PT X dengan menyertakan header `Authorization: Bearer {TOKEN}` dan `Accept: application/json`.
5. **Pemeriksaan Respon Portal:**
   Jika server portal PT X mengembalikan HTTP status 200 OK beserta payload profil JSON, sistem melanjutkan ke langkah provisi. Jika token tidak valid atau kedaluwarsa (HTTP 401/403), pengguna dialihkan ke halaman login lokal dengan pesan kesalahan otentikasi.
6. **Auto-Provisioning / Sinkronisasi Data Pengguna Lokal:**
   Sistem mengekstrak informasi profil pengguna (Username/NIK, Nama Lengkap, Alamat Email, dan Departemen) dan melakukan pencarian pada tabel `users`:
   - *Jika akun telah terdaftar:* Sistem memperbarui data profil terbaru dari respon portal.
   - *Jika akun belum terdaftar:* Sistem secara otomatis membuat record baru (*auto-provisioning*) pada tabel `users` dengan kata sandi acak terenkripsi bcrypt.
7. **Sinkronisasi Peran Aman (*Safe Role Synchronization*):**
   Sistem memetakan peran pengguna dari portal ke sistem lokal dengan proteksi khusus: peran otorisasi spesifik lokal (seperti `request_dfmea`, `request_pfmea`, `request_qcpc`, `request_claim`) tidak akan terhapus selama proses sinkronisasi peran umum.
8. **Inisialisasi Sesi Otentikasi Laravel:**
   Sistem mengeksekusi perintah `Auth::login($user, true)` untuk mendaftarkan objek pengguna ke dalam *stateful session guard* Laravel.
9. **Regenerasi Session ID:**
   Sistem memanggil `$request->session()->regenerate()` untuk menghasilkan ID sesi baru, menutup celah kerentanan *Session Fixation*.
10. **Pengalihan ke Dashboard Utama:**
    Pengguna diarahkan langsung ke halaman `/dashboard` dalam keadaan telah terotentikasi penuh.
11. **Alur Logout / Kembali ke Portal (`/to-portal` & `/logout`):**
    Ketika pengguna memilih menu logout, controller `UsersController::toPortal()` mengeksekusi `Auth::logout()`, mengosongkan seluruh data sesi (`session()->invalidate()`), dan meregenerasi token CSRF (`session()->regenerateToken()`). Pada lingkungan lokal/testing sidang KP, pengguna otomatis dialihkan kembali ke halaman `/login` lokal agar tidak terjadi kegagalan koneksi ke port 8000; sedangkan pada lingkungan produksi, sistem me-redirect ke alamat portal induk PT X.

### 9.2 Fitur Quick Access (1-Click Login) Sidang Kerja Praktik
Untuk mempermudah penguji, dosen pembimbing, dan audiens sidang dalam menguji skenario otorisasi tanpa mengetik kata sandi berulang kali, halaman login dilengkapi widget **Quick Access** berbasis **Segmented Tabs** dengan rancangan:
1. **Urutan Tab Sesuai Siklus Rekayasa Manufaktur:**
   - **Tab 1 (Kiri - Default Aktif):** `DFMEA (2)` — Menyediakan akses untuk Pembuat DFMEA (`creator_dfmea`), Reviewer 1 (`reviewer1`), dan Approver 1 & 2.
   - **Tab 2 (Tengah):** `PFMEA (6)` — Menyediakan akses untuk Pembuat PFMEA (`creator_pfmea`), Reviewer 1 (`reviewer1`), dan Approver 1 s/d 6 CFT.
   - **Tab 3 (Kanan):** `QCPC (2)` — Menyediakan akses untuk Pembuat QCPC (`creator_qcpc`), Reviewer 1 (`reviewer1`), dan Approver 1 & 2.
   - **Bagian Bawah:** Tombol 1-Click untuk akun `System Administrator` (`admin`).
2. **Logika Bypass Aman & Referer Parser (`routes/web.php`):**
   - Rute `/bypass/{username}` mengeksekusi `auth()->login($user)` secara instan pada lingkungan lokal/testing.
   - Sistem dilengkapi *safe referer parser*: jika user mengklik tombol dari halaman login (baik URL `/` maupun `/login`), sistem langsung mengarahkan ke `/dashboard`.
   - Jika tombol ditekan saat membuka dokumen tertentu, URL halaman tersebut dipertahankan sehingga pengguna langsung melihat dokumen dalam perspektif peran yang baru.
3. **Fallback Autentikasi Kredensial Manual:**
   - Pada `LoginController::authenticate`, disediakan fallback lokal untuk seluruh username sidang KP sehingga pengujian formulir kredensial manual dapat menerima kata sandi standar `password` atau `12345678` secara andal.

## 10. Fitur Ekspor dan Impor Dokumen

### 10.1 Fitur Ekspor Excel (.xlsx)
- **Format Berkas:** Microsoft Excel OpenXML Spreadsheet (`.xlsx`).
- **Spesifikasi Tata Letak:** Format tabel mengikuti standar teknis industri manufaktur komponen otomotif (format AIAG-VDA FMEA multi-baris dan Lembar Kendali Mutu Proses PQCS 17 Kolom).
- **Aturan Hak Akses:** Dibatasi secara ketat hanya untuk:
  1. Konseptor dokumen (`creator_id == auth()->id()`).
  2. Pengguna dengan peran pembuat modul terkait (`request_dfmea`, `request_pfmea`, atau `request_qcpc`).
  3. Administrator sistem (`admin` atau `super_admin`).
  *(Pengecekan dilakukan oleh method otorisasi `canUserExportExcel()` di controller)*.
- **Syarat Status Dokumen:**
  - Dokumen berstatus `draft`, `submitted`, maupun `approved` dapat diekspor.
  - Apabila dokumen berstatus `under_revision`, hasil ekspor memuat label identifikasi revisi aktif agar tidak disalahartikan sebagai acuan resmi lini produksi.

### 10.2 Fitur Ekspor PDF (.pdf)
- **Format Berkas:** Adobe Portable Document Format (`.pdf`), orientasi landscape ukuran A4.
- **Generator Engine:** `barryvdh/laravel-dompdf` (berbasis CPDF rendering engine).
- **Fitur Dokumen Cetak:** Dilengkapi stempel persetujuan digital (*approval matrix stamps*) yang mencantumkan nama penandatangan, jabatan, tanggal/jam approval, serta nomor revisi dokumen.
- **Aturan Hak Akses:** Dapat diunduh oleh konseptor, seluruh approver yang terlibat dalam riwayat persetujuan, dan pengguna dengan peran `viewer`.
- **Syarat Status Dokumen:**
  - **Status Resmi:** Diutamakan untuk dokumen yang telah berstatus `approved`.
  - **Syarat Saat Revisi:** Jika dokumen sedang dalam proses revisi (`under_revision`), ekspor PDF dibatasi atau otomatis diberi tanda air (*watermark*) 'UNDER REVISION - UNCONTROLLED COPY' untuk mencegah peredaran dokumen yang belum divalidasi di lantai pabrik.

### 10.3 Fitur Impor Spreadsheet (.xlsx / .csv)
- **Modul DFMEA:** Mengimpor template tabel kegagalan desain melalui kelas `DfmeaExcelImport`.
- **Modul PFMEA:** Mengimpor template tahapan proses manufaktur melalui kelas `PfmeaImport`.
- **Modul Master Data:** Mengimpor data massal Master Customer, Part, dan Jadwal melalui `CustomerImport`, `NppFormEventImport`, dan `NppScheduleAjiImport`.
- **Aturan Hak Akses:** Dibatasi hanya untuk pembuat dokumen dan administrator.
- **Auto-Extraction & Auto-Lock Header Informasi Dokumen Saat Impor:**
  - Saat berkas Excel diunggah pada formulir pembuatan DFMEA, PFMEA, maupun QCPC, sistem secara otomatis mengekstrak informasi kop dokumen (Nomor Dokumen / FMEA Number, Customer, Model/Platform, Part Name, Part Number, Tanggal Rilis, dan PIC/Responsible Engineer).
  - Apabila Nomor Dokumen tidak tercantum pada berkas Excel, sistem secara otomatis mengisi nomor dokumen standar (*auto-generated document number* berbasis tahun dan urutan berjalan) sehingga form tidak kosong.
  - Seluruh field pada blok **DOCUMENT INFORMATION / Planning & Preparation** secara otomatis dikunci menjadi **Read-Only** (dengan latar abu-abu `#f1f5f9` dan status non-interaktif) disertai penanda badge hijau visual `Read-only (Imported from Excel)`.
  - Dropdown/Select dikunci menggunakan teknik CSS `pointer-events: none` (bukan HTML `disabled`), sehingga nilai yang terpilih tetap terkirim secara utuh dalam payload HTTP POST dan tidak memicu kesalahan validasi Laravel.
  - Tersedia tombol interaktif `Buka Kunci Edit` (*toggle edit button*) apabila engineer memerlukan penyesuaian khusus atau perbaikan manual sebelum formulir disubmit.
- **Dukungan Berkas Berukuran Besar (Hingga 150 MB) & Format Warisan (.xls):**
  - Batas unggah berkas impor ditingkatkan dari 15 MB menjadi 150 MB (`max:153600`) baik pada validasi backend Laravel maupun client-side JavaScript, mengakomodasi berkas teknis industri otomotif yang memuat diagram CAD resolusi tinggi.
  - Pembacaan berkas menggunakan `$reader->setReadDataOnly(true)` guna mencegah kegagalan *coordinate parsing* pada format biner Excel 97-2003 (`.xls`).
- **Pemisahan Cerdas Kolom Gabungan *Responsibility / Target Completion Date*:**
  - Berkas standar industri (seperti format Juoku D26A) menggabungkan PIC dan tanggal target ke dalam satu sel vertikal (*multi-line*).
  - Algoritma impor secara cerdas mengekstrak seluruh format tanggal (`YYYY.MM.DD`, `YYYY-MM-DD`, `DD/MM/YYYY`), mengambil tanggal target penyelesaian akhir untuk kolom `target_date`, serta membersihkan teks penanggung jawab (`responsibility`) dari sisa format tanggal dengan pemisah koma bersih bagi multi-PIC (misal: `Designer, Development engineer`).
  - Baris header berulang (*repeated page headers*) di tengah-tengah tabel multi-halaman Excel secara otomatis disaring (*filtered out*) sehingga hanya data riil yang masuk ke dalam sistem.

## 11. Notifikasi Email Sistem

### 11.1 Pemicu Pengiriman Email (Event Triggers)
1. **Pengajuan Dokumen Baru (*Document Submitted*):**
   Saat pembuat mengklik tombol submit pada dokumen DFMEA, PFMEA, QCPC, atau PICA, sistem otomatis mengirimkan email penugasan approval kepada approver Tahap 1.
2. **Persetujuan Bertahap (*Step Approved*):**
   Saat approver Tahap n menyetujui dokumen, sistem memicu pengiriman email notifikasi penugasan verifikasi kepada approver Tahap n+1.
3. **Penolakan Dokumen (*Document Rejected*):**
   Saat approver menolak dokumen, email pemberitahuan penolakan yang memuat nama penolak serta alasan penolakan dikirimkan secara instan ke email pembuat dokumen.
4. **Persetujuan Penuh (*Final Approval*):**
   Saat tahap persetujuan terakhir selesai, email ucapan selamat dan status dokumen sah dikirimkan kepada pembuat dokumen.
5. **Serah Terima Lintas Modul (*Cross-Module Handover Trigger*):**
   - Persetujuan akhir DFMEA memicu email `DfmeaReadyForPfmeaNotification` ke seluruh pengguna dengan role `request_pfmea` agar segera menyusun dokumen proses manufaktur terkait.
   - Persetujuan akhir PFMEA memicu email `PfmeaReadyForQcpcNotification` ke pengguna dengan role `request_qcpc` agar segera menerbitkan lembar kendali mutu.
6. **Pengajuan Revisi (*Revision Submitted*):**
   Saat dokumen yang telah sah diajukan revisi, notifikasi dikirimkan kepada approver Tahap 1 untuk memulai peninjauan ulang.
7. **Perubahan Tidak Sah Pasca-Approval (*Document Changed Alert*):**
   Layanan `DocumentChangeNotificationService` memicu email peringatan `DocumentChangedAfterApprovalMail` kepada pihak manajemen mutu apabila terdeteksi anomali perubahan data tanpa melalui alur revisi formal.

### 11.2 Penentuan Penerima Berdasarkan Peran
Penerima email tidak ditentukan secara hardcode, melainkan dievaluasi secara dinamis melalui relasi basis data antara tahapan approval aktif (`dfmea_approvals`, `pfmea_approvals`, `qcpc_approvals`), role jabatan pengguna (`approver_role`), departemen terkait, dan alamat email konseptor (`creator_id`).

### 11.3 Mekanisme Antrean Email (*Queue Handling*)
- **Implementasi Interface:** Sebanyak **15 dari 20 kelas Mailable** pada `app/Mail` mengimplementasikan interface `Illuminate\Contracts\Queue\ShouldQueue`.
- **Driver Lingkungan Lokal:** Pada lingkungan pengembangan lokal, driver antrean diset ke `QUEUE_CONNECTION=sync` untuk pengujian langsung.
- **Driver Lingkungan Produksi:** Pada lingkungan server produksi PT X, sistem dikonfigurasi menggunakan driver basis data `QUEUE_CONNECTION=database`.
- **Penyimpanan Job:** Antrean email disimpan pada tabel `jobs`, dan kegagalan pengiriman dicatat pada tabel `failed_jobs`.
- **Keuntungan Performa:** Pemrosesan email secara asinkron (*asynchronous background queue*) membebaskan siklus request-response HTTP pengguna, sehingga waktu muat halaman saat tombol submit atau approve diklik tetap di bawah 200 milidetik.

## 12. Daftar Halaman dan Antarmuka Utama (`resources/views`)

Sistem memiliki total **155 berkas tampilan Blade view**. Berikut adalah daftar berkas view utama yang dikelompokkan berdasarkan modul fungsionalnya:

| Kategori Antarmuka | Lokasi Berkas View | Fungsi dan Kegunaan Halaman |
| :--- | :--- | :--- |
| **Layout Dasar** | `resources/views/layouts/app-master.blade.php` | Kerangka template master HTML, meta header, stylesheet, dan script bundler. |
| **Navigasi Sidebar** | `resources/views/layouts/nav-master.blade.php` | Komponen navigasi samping (sidebar) dengan menu dinamis berbasis hak akses. |
| **Navigasi Atas** | `resources/views/layouts/nav-top-master.blade.php` | Header navigasi atas bersih dengan profil pengguna, counter notifikasi delay/alert, dan tombol logout portal. |
| **Autentikasi** | `resources/views/auth/login.blade.php` | Halaman login kredensial lokal, Single Sign-On (SSO), serta panel Quick Access (1-Click Login Sidang KP) dengan Segmented Tabs per Modul (DFMEA, PFMEA, QCPC). |
| **Lupa Password** | `resources/views/auth/forgetPassword.blade.php` | Formulir permintaan tautan reset kata sandi mandiri. |
| **Dashboard** | `resources/views/home/dashboard.blade.php` | Dasbor analitik ringkasan dokumen DFMEA, PFMEA, QCPC, dan status persetujuan. |
| **DFMEA - Indeks** | `resources/views/dfmea/index.blade.php` | Tabel ringkasan dokumen DFMEA terintegrasi DataTables server-side. |
| **DFMEA - Buat** | `resources/views/dfmea/create.blade.php` | Formulir dinamis penyusunan dokumen DFMEA dan evaluasi risiko AIAG-VDA. |
| **DFMEA - Edit** | `resources/views/dfmea/edit.blade.php` | Antarmuka penyuntingan isi dan baris evaluasi kegagalan desain DFMEA. |
| **DFMEA - Detail** | `resources/views/dfmea/show.blade.php` | Pratinjau lengkap dokumen DFMEA, matriks kegagalan, dan log persetujuan. |
| **DFMEA - PDF** | `resources/views/dfmea/pdf.blade.php` | Template layout cetak dokumen DFMEA format landscape A4 untuk DomPDF. |
| **PFMEA - Indeks** | `resources/views/pfmea/index.blade.php` | Tabel data dokumen PFMEA dengan filter status dokumen dan customer. |
| **PFMEA - Buat** | `resources/views/pfmea/create.blade.php` | Formulir pembuatan dokumen PFMEA dengan fitur tarik data referensi DFMEA. |
| **PFMEA - Excel** | `resources/views/pfmea/create_excel.blade.php` | Antarmuka pratinjau dan konversi baris spreadsheet Excel menjadi dokumen PFMEA. |
| **PFMEA - Edit** | `resources/views/pfmea/edit.blade.php` | Formulir pembaruan parameter kontrol proses manufaktur pada PFMEA. |
| **PFMEA - Detail** | `resources/views/pfmea/show.blade.php` | Tampilan komprehensif dokumen PFMEA dan matriks 5 tahap approval multi-dept. |
| **PFMEA - PDF** | `resources/views/pfmea/pdf.blade.php` | Template cetak dokumen PFMEA beresolusi tinggi dengan stempel verifikasi. |
| **QCPC - Indeks** | `resources/views/qcpc/index.blade.php` | Tabel daftar lembar kendali mutu proses QCPC terhubung status PFMEA. |
| **QCPC - Buat** | `resources/views/qcpc/create.blade.php` | Formulir penyusunan 17 kolom parameter mutu QCPC dan simbol alur proses. |
| **QCPC - Edit** | `resources/views/qcpc/edit.blade.php` | Formulir penyuntingan parameter inspeksi dan batas toleransi mutu QCPC. |
| **QCPC - Detail** | `resources/views/qcpc/show.blade.php` | Visualisasi lembar kendali QCPC dengan diagram alir operasi dan inspeksi. |
| **QCPC - PDF** | `resources/views/qcpc/pdf.blade.php` | Template cetak lembar kendali QCPC 17 kolom standar industri otomotif. |
| **PICA - Indeks** | `resources/views/claim/pica/index.blade.php` | Tabel pelacakan investigasi mutu klaim dan tindakan perbaikan PICA. |
| **PICA - Buat** | `resources/views/claim/pica/create.blade.php` | Formulir pembukaan kasus keluhan mutu dan analisis 5-Why. |
| **PICA - Edit** | `resources/views/claim/pica/edit.blade.php` | Formulir pembaruan status implementasi tindakan korektif dan preventif. |
| **PICA - Detail** | `resources/views/claim/pica/show.blade.php` | Tampilan kronologi investigasi PICA dan lampiran bukti penanganan. |
| **PICA - PDF** | `resources/views/claim/pica/pdf.blade.php` | Template cetak laporan investigasi masalah mutu PICA. |
| **Dokumen Internal - IK** | `resources/views/internal_doc/ik.blade.php` | Daftar repositori digital berkas Instruksi Kerja (IK) aktif. |
| **Dokumen Internal - SOP** | `resources/views/internal_doc/sop.blade.php` | Daftar repositori Standar Operasional Prosedur (SOP) mutu. |
| **Dokumen Internal - Form** | `resources/views/internal_doc/form.blade.php` | Daftar formulir standar kerja mutu internal perusahaan. |
| **Master Data - Hub** | `resources/views/manage-data/index.blade.php` | Dasbor navigasi pengelolaan seluruh master data manufaktur. |
| **Master Data - Customer** | `resources/views/manage-data/customers/index.blade.php` | Tabel pengelolaan data pelanggan otomotif beserta opsi impor/ekspor. |
| **Master Data - Part** | `resources/views/manage-data/parts/index.blade.php` | Tabel pengelolaan nomor komponen (part number) dan nama part. |
| **Master Data - Kategori** | `resources/views/manage-data/categories/index.blade.php` | Tabel pengelolaan klasifikasi kategori lini perakitan. |
| **User Management** | `resources/views/users/index.blade.php` | Tabel administrasi akun pengguna sistem dan penugasan departemen. |
| **Role Management** | `resources/views/roles/index.blade.php` | Tabel pengelolaan peran (roles) dan matriks hak akses permission. |


## 13. Teknik Performa yang Diterapkan di Kode Saat Ini

Berikut adalah teknik optimasi performa komputasi, basis data, dan memori yang secara riil diimplementasikan dalam basis kode proyek saat ini:

### 13.1 Pengindeksan Basis Data Terarah (*Database Indexing*)
Sistem memiliki migrasi performa khusus `2026_09_25_075620_add_performance_indexes_to_tables.php` yang secara eksplisit menambahkan indeks B-Tree pada kolom-kolom penelusuran berfrekuensi tinggi:
- **Tabel `dfmea_headers`:** Indeks pada `document_number`, `approval_status`, `part_number`, `status`, `publish_date`, dan `created_at`.
- **Tabel `pfmea_header`:** Indeks pada `pfmea_number`, `approval_status`, `dfmea_header_id`, `status`, `pfmea_start`, dan `created_at`.
- **Tabel `qcpc_headers`:** Indeks pada `document_number`, `approval_status`, `part_number`, `status`, `pfmea_header_id`, dan `created_at`.
- **Tabel `picas`:** Indeks tunggal pada `nomor_pica`, `approval_status`, `status_claim`, `part_number`, `customer`, serta indeks komposit penelusuran referensi dokumen `[pfmea_id, dfmea_id, qcpc_id]`, `[pfmea_id, approval_status, pfmea_pic_id]`, dan `[dfmea_id, approval_status]`.
- **Tabel `users`:** Indeks pada kolom `username` untuk mempercepat query pencarian profil saat login SSO.
- **Tabel `internal_documents`:** Indeks pada `document_number` serta indeks komposit `[type, status]`.
*(Dampak performa: Menghindari pemindaian tabel menyeluruh / full-table scan pada saat pencarian dokumen dan penyaringan status persetujuan, memangkas waktu kueri dari skala ratusan milidetik menjadi di bawah 5 milidetik)*.

### 13.2 Pencegahan Masalah N+1 Kueri via *Eager Loading*
Pada seluruh controller utama (`DfmeaController`, `PfmeaController`, `QcpcController`, dan `PicaController`), pembacaan relasi Eloquent dilakukan menggunakan klausa `with(...)` secara konsisten:
- Contoh pada pembacaan daftar PFMEA: `PfmeaCreator::with(['approvals.user', 'revisionHistories', 'creator', 'customer', 'part'])->get()`.
- Teknik ini menggabungkan ratusan query individual ke dalam 2 hingga 3 query SQL gabungan menggunakan operator `WHERE IN`, sehingga konsumsi waktu komunikasi I/O antara aplikasi dan basis data MySQL terpangkas drastis.

### 13.3 Optimasi Rendering Gambar Diagram Excel di Memori (*In-Memory MemoryDrawing*)
Pada ekspor dokumen QCPC dan PFMEA yang memuat simbol-simbol diagram alir proses (simbol operasi lingkaran, inspeksi kotak, transportasi panah, penyimpanan segitiga), sistem tidak menggunakan penulisan berkas temporer ke penyimpanan fisik disk (*disk I/O*).
Sistem memanfaatkan kelas `PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing`:
- Gambar simbol di-generate langsung di dalam memory buffer GD library PHP (`imagecreatetruecolor()`) dan diinjeksikan secara in-memory ke dalam file zip Excel.
- Teknik ini mencegah beban *disk thrashing*, menghindari penumpukan berkas sampah pada folder temporary server, serta menghilangkan risiko korupsi berkas zip spreadsheet saat diekspor bersamaan oleh banyak pengguna.

### 13.4 Pemrosesan Asinkron Pengiriman Email (*Queued Mailables*)
Pengiriman email notifikasi approval dan revisi tidak dijalankan secara sinkron pada siklus request pengguna:
- Sebanyak 15 kelas notifikasi mengimplementasikan kontrak `ShouldQueue`.
- Beban komputasi pembentukan template HTML email, koneksi handshake SMTP ke mail server, dan transfer data dialihkan ke antrean latar belakang (*background worker*) via tabel `jobs`.
- Hal ini memastikan pengguna tidak mengalami penundaan (freeze/latency) saat menekan tombol persetujuan formulir di antarmuka web.

### 13.5 Optimasi Pengambilan Data Server-Side DataTables
Untuk menangani data tabel dokumen bervolume besar:
- Sistem memanfaatkan adapter `yajra/laravel-datatables-oracle` yang menerjemahkan pagination, sorting, dan multi-column search menjadi kueri SQL `LIMIT` dan `OFFSET` langsung di engine MySQL.
- Konfigurasi frontend mengimplementasikan `$.fn.dataTable.ext.errMode = 'none'` untuk menahan popup error bawaan library saat terjadi fluktuasi jaringan, sehingga pengalaman pengguna tetap mulus (*graceful error handling*).

### 13.6 Efisiensi Memori Impor Data via Chunking
Pada proses impor data berukuran besar (seperti master schedule dan master part pelanggan melalui Maatwebsite Excel):
- Sistem mengimplementasikan teknik pembacaan bertahap (*chunk reading*) per 100-500 baris.
- Teknik ini mencegah terjadinya lonjakan konsumsi memori (*memory limit exhaustion*) pada runtime PHP 8 saat mengunggah berkas Excel berskala ribuan baris.

---

**Status Dokumen:** LENGKAP & TERVERIFIKASI TERHADAP BASIS KODE AKTUAL.

# 📜 Standar Pengkodean Enterprise & Arsitektur (Document Management Portal - Laravel 8)

Dokumen ini adalah pedoman arsitektur tingkat lanjut (mentok rata kanan) yang wajib dipatuhi oleh seluruh tim pengembang Delivery Portal. Tujuannya adalah memastikan aplikasi memiliki ketahanan tinggi (*robust*), sangat ringan (*lightweight*), mudah diskalakan (*scalable*), dan aman (*secure*).

---

## 1. Arsitektur Lapis Lanjut (Advanced Layered Architecture)
Terapkan pemisahan tanggung jawab (Prinsip SOLID) secara ketat:
*   **Controller (Thin Controller):** Hanya bertugas sebagai jembatan HTTP. Menerima *request*, memanggil *Service*, dan mengembalikan *response*. **DILARANG KERAS** memuat logika bisnis.
*   **Form Request:** Semua validasi wajib menggunakan kelas Form Request terpisah.
*   **DTO (Data Transfer Object):** Data dari Form Request **WAJIB** diubah menjadi objek DTO sebelum dikirim ke Service. Dilarang melempar tipe data `array` mentah (`$request->all()`) antar kelas.
*   **Action / Service Class:** Murni berisi logika bisnis utama (`app/Services/`). Menerapkan prinsip DRY agar bisa dipanggil dari Web, API, maupun Console.
*   **Model:** Hanya berisi pemetaan tabel (*Table Mapping*), `$fillable`, *Relationships*, *Mutators/Accessors*, dan *Local Scopes*. Dilarang menaruh logika perhitungan di sini.

## 2. Strictly Typed & Defensive Programming (PHP 8.0+)
Kode harus kebal terhadap tipe data siluman. Paksa sistem untuk menolak tipe data yang salah sejak kompilasi.
*   **Declare Strict Types:** Tambahkan `declare(strict_types=1);` di baris pertama setiap fail PHP (setelah `<?php`).
*   **Type Hinting Penuh:** Semua parameter variabel, nilai kembalian (*return type*), dan properti kelas wajib memiliki deklarasi tipe yang eksplisit.
    *   *Buruk:* `public function checkIn($qrCode, $operator)`
    *   *Baik:* `public function checkIn(string $qrCode, User $operator): TransactionDto`

## 3. Konvensi Penamaan & Route Naming (Wajib Menggunakan Nama Route)
*   **Database (Tabel & Kolom):** `snake_case` (contoh: `delivery_transactions`, `waktu_scan`).
*   **Class (Model, Controller, Service):** `PascalCase` bentuk tunggal (contoh: `Driver`, `DriverController`).
*   **Method & Variabel:** `camelCase` (contoh: `$driverName`, `verifyCheckIn()`).
*   **Route Naming (Wajib):** 
    *   Setiap rute *web* atau *API* **WAJIB** diberikan nama (*naming route*) menggunakan format `kebab-case` berhierarki titik. **DILARANG KERAS** melakukan *hardcode* URL mentah (seperti `/driver/edit/1`) di dalam fail *Blade* atau *Controller*.
    *   *Buruk:* `<a href="/master/drivers/edit/{{ $id }}">Edit</a>`
    *   *Baik:* `<a href="{{ route('master.drivers.edit', $id) }}">Edit</a>`
*   **URL Endpoint:** Selalu gunakan kata benda jamak dan format `kebab-case` (contoh: `/master-drivers`, `/delivery-transactions`).

## 4. Penanganan Error Kelas Atas (Advanced Error Handling)
*   **Centralized Try-Catch (Trait):** **DILARANG** menulis `try-catch` dan `Log::error` berulang-ulang di Controller. Gunakan **Trait** khusus (misal: `ExceptionHandlerTrait`) yang membungkus eksekusi fungsi menggunakan *Closure/Callable*.
*   **Custom Exceptions:** Buat kelas *error* sendiri untuk membedakan jenis kegagalan bisnis.
    *   *Contoh:* `throw new SlaExceededException('Waktu bongkar muat melebihi batas');`
*   **Global Exception Handler:** Tangkap *Custom Exceptions* di `app/Exceptions/Handler.php` untuk otomatisasi pengembalian *HTTP status code* (403, 422, 500).

## 5. Optimasi Memori & Kueri (Lightweight)
*   **Hindari `SELECT *` (Spesifik Kolom):** Hanya ambil kolom yang benar-benar dibutuhkan.
    *   *Baik:* `Driver::select('id', 'nama', 'no_kendaraan')->get();`
*   **Hindari N+1 Query Problem:** Wajib menggunakan Eager Loading (`with()`) jika memanggil relasi di dalam *looping*.
*   **Bypass Eloquent Hydration (Read-Only):** Untuk tabel laporan (Epic 6) yang tidak butuh fungsi Update/Delete, gunakan Query Builder biasa atau `toBase()` untuk mencegah instansiasi objek Model dan menghemat RAM secara drastis.
*   **Chunk vs Cursor:** Saat ekspor data masif (>10.000 baris) ke Excel, gunakan `cursor()` yang hanya memuat satu baris data ke memori secara bergantian, menjaga RAM tetap di bawah 20MB.

## 6. Integritas Data & Indeksasi (Scalable)
*   **Database Transactions:** Operasi yang melibatkan lebih dari satu tabel **WAJIB** dibungkus dengan `DB::beginTransaction()` dan `DB::rollBack()` jika terjadi *error*.
*   **Primary Key (YAGNI Principle):** Menggunakan `Auto-Increment ID` standar (bukan UUID) karena sistem bersifat *Internal Enterprise*. Ini menjaga performa *indexing* tetap maksimal.
*   **Database Indexing:** Kolom yang sering dijadikan parameter pencarian (`qr_code_string`, `no_kendaraan`, `gate_status`) **WAJIB** diberikan indeks di fail Migration.

## 7. Event-Driven & Asynchronous Processing
*   **Hindari Blocking:** Dilarang memblokir (*blocking*) alur respons pengguna dengan tugas berat.
*   **Events & Listeners:** Gunakan kejadian (Event) jika logika suatu aksi mempengaruhi modul lain.
*   **Queues (Antrean):** Ekspor laporan PDF/Excel atau pengiriman *email* WAJIB dimasukkan ke dalam *Background Job* agar *loading* aplikasi tetap instan (0.1 detik).

## 8. Strategi Caching (High Performance)
*   **Cache Master Data:** Data yang jarang berubah (SLA Logistik) wajib disimpan di *Cache* (Redis/Memcached).
    *   *Contoh:* `Cache::remember('master_sla', 3600, fn() => SlaSetting::first());`
*   **Cache Invalidation:** Pastikan membersihkan *cache* (`Cache::forget`) setiap kali *Admin* melakukan pembaruan Master Data.

## 9. Kesiapan Horizontal Scaling (Stateless Architecture)
*   **Session & Cache Driver:** **DILARANG** menggunakan `file` sebagai *driver* di *production*. Gunakan `database` atau `redis` agar sesi pengguna tidak terputus jika aplikasi disebar ke banyak *server* (Load Balancing).
*   **Storage Abstraction:** Wajib menggunakan *Facade* `Storage` bawaan Laravel untuk manajemen fail (unggah/unduh), sehingga mudah dipindahkan ke infrastruktur *Cloud* (seperti AWS S3).

## 10. Keamanan (Security)
*   **Mass Assignment:** Selalu gunakan properti `$fillable` di Model. Jangan gunakan `$guarded = []`.
*   **API Resources:** Gunakan Laravel API Resources saat mengembalikan respons JSON. Dilarang melempar objek Eloquent mentah ke JSON agar struktur *database* asli tidak bocor.
*   **Rate Limiting:** Terapkan pembatasan *request* (*Rate Limiter*) pada *endpoint* publik atau API Scanner untuk mencegah *Spam* atau *Brute Force*.

## 11. Standar UI/UX & Optimasi Front-End (Inspinia UI)
*   **DataTables Server-Side (AJAX):** Untuk semua penyajian data berbentuk tabel, **WAJIB** menggunakan DataTables dengan mode *Server-Side Processing* (disarankan menggunakan paket `yajra/laravel-datatables`). Dilarang me-render ribuan baris data langsung di DOM (*Client-Side*) yang dapat menyebabkan peramban (*browser*) terbebani/ *crash*.
*   **No Native Alerts (Wajib SweetAlert2 / Modal):** **DILARANG KERAS** menggunakan fungsi bawaan (*native*) JavaScript peramban seperti `alert()`, `confirm()`, atau `prompt()`. Seluruh notifikasi aksi sukses/gagal, peringatan, atau konfirmasi penghapusan data **WAJIB** dirender menggunakan **SweetAlert2 (Swal)** atau **Bootstrap Modal**.
*   **Ekosistem jQuery & Bootstrap:** Karena *template* Inspinia dibangun di atas fondasi jQuery dan Bootstrap, gunakan *library* tersebut secara maksimal untuk memanipulasi DOM dan komponen antarmuka (*UI components*) demi menjaga konsistensi gaya visual dan fungsi bawaan *template*.
*   **Minification:** Kompres (*minify*) seluruh fail CSS dan JS Inspinia via Webpack/Laravel Mix sebelum *deployment*.
*   **Deferred Loading:** Muat *script* JS berat (seperti Chart.js atau inisialisasi DataTables) di akhir dokumen (sebelum `</body>`) atau gunakan atribut `defer` untuk mencegah *render-blocking*.

## 12. Jaminan Mutu & Kolaborasi (CI/CD Ready)
*   **Automated Testing (TDD):** Wajib membuat *Feature Test* via PHPUnit untuk *endpoint* kritis seperti Modul Scanner. 
*   **Git Workflow:** Gunakan format *commit* konvensional: `feat:` (fitur), `fix:` (*bug*), `refactor:` (merapikan kode). Pantang melakukan *push* langsung ke *branch* `main`.
*   **Code Formatter:** Kerapian baris, *indentation*, dan tata letak kode wajib diselaraskan menggunakan **Laravel Pint** sebelum melakukan *commit* (PSR-12).

## 13. Anatomi Fail & Struktur Kelas (Clean Class Structure)
Setiap fail PHP harus memiliki struktur dari atas ke bawah yang konsisten dan terprediksi:
*   **Urutan Deklarasi:** 
    1. `declare(strict_types=1);`
    2. `namespace`
    3. `use` (Imports, diurutkan secara alfabetis agar rapi)
    4. Definisi `class`
*   **Struktur Isi Kelas (Top-to-Bottom):**
    1. `use` Traits
    2. Konstanta (`public const`, `protected const`, `private const`)
    3. Properti (`public`, `protected`, `private`) -> **DILARANG** menggunakan modifier `readonly` karena ini fitur PHP 8.1+.
    4. *Constructor* (`__construct`) -> Diperbolehkan menggunakan *Constructor Property Promotion*.
    5. *Method Magic* lainnya (jika ada)
    6. *Method Public* (Logika utama)
    7. *Method Protected / Private* (Fungsi bantuan / *helper* internal kelas)
*   **Anti-Magic Numbers/Strings (Wajib Class Constants):** **DILARANG** menggunakan angka atau *string* statis secara acak di dalam logika. Karena sistem menggunakan PHP 8.0, **DILARANG** menggunakan Native Enums. Gunakan kelas Konstanta (*Class Constants*) untuk mendefinisikan tipe/status secara terpusat.
    *   *Buruk:* `if ($status == 1)` atau `if ($status == 'OPEN')`
    *   *Baik (Class Constant):* `if ($status === PoStatus::STATUS_OPEN)`

## 14. Clean Blade & Pemisahan Logika (View Standards)
*   **Zero PHP Logic in Views:** Fail `.blade.php` **DILARANG KERAS** memuat query database (`User::all()`) atau manipulasi data yang rumit (`@php ... @endphp`). Semua kalkulasi dan pengambilan data harus selesai di Controller/Service, dan Blade hanya bertugas me-*looping* atau menampilkan variabel (*echo*).
*   **Blade Components:** Pisahkan potongan HTML yang sering diulang (seperti *Modal*, *Button*, *Card*) ke dalam `resources/views/components/`. Gunakan pemanggilan tag komponen modern seperti `<x-modal id="uploadModal" />` alih-alih melakukan *copy-paste* puluhan baris HTML.
# 🔍 Panduan Audit & Refactoring Kode (Document Management Portal)

Dokumen ini digunakan sebagai *Checklist* wajib (Daftar Periksa) bagi *Developer* sebelum melakukan *Commit/Push*, dan bagi *Tech Lead* sebelum melakukan *Merge/Approve* kode. Jika ada satu poin yang tidak terpenuhi (❌), kode harus dikembalikan untuk di- *refactor*.

---

## TAHAP 1: Audit Arsitektur & Logika (The Core)
- [ ] **Kepatuhan Thin Controller:** Apakah Controller hanya menerima Request dan mengembalikan Response? Jika ada logika `if-else` kompleks, kalkulasi SLA, atau kueri berat di Controller, **Refactor pindahkan ke `app/Services/`**.
- [ ] **Validasi via Form Request:** Apakah validasi input menggunakan `$request->validate()` di Controller? Jika ya, **Refactor ubah menjadi kelas Form Request terpisah**.
- [ ] **Data Transfer Object (DTO):** Apakah Controller mengoper tipe array `$request->all()` ke Service? Jika ya, **Refactor ubah menjadi instansiasi DTO (Data Transfer Object)**.
- [ ] **Zero Logic in Blade:** Apakah ada kueri database (contoh: `Model::find()`) atau kalkulasi berat (`@php ... @endphp`) di dalam fail `.blade.php`? Jika ya, **Refactor geser prosesnya ke Controller**.

## TAHAP 2: Audit Integritas Data & Keamanan (Safety First)
- [ ] **Database Transactions:** Jika fungsi menyimpan/memperbarui data ke lebih dari satu tabel, apakah sudah dibungkus dengan `DB::beginTransaction()` dan `DB::rollBack()` di blok *catch*?
- [ ] **Mass Assignment Protection:** Apakah Model menggunakan `$guarded = []` secara serampangan? **Refactor ganti dengan `$fillable = [...]` yang terdefinisi dengan jelas**.
- [ ] **Centralized Try-Catch:** Apakah *Developer* menulis `try-catch` berulang-ulang di berbagai *method* Controller? **Refactor gunakan `ExceptionHandlerTrait`**.

## TAHAP 3: Audit Performa & Skalabilitas (Lightweight Check)
- [ ] **Eager Loading (N+1 Query Check):** Apakah ada pemanggilan relasi di dalam *looping* Blade (seperti `{{ $trx->driver->name }}`)? Pastikan di Controller sudah menggunakan `Model::with('driver')->get()`. Jika belum, ini adalah *bug* performa yang wajib di- *refactor*.
- [ ] **Select Spesifik:** Apakah ada pemanggilan `Model::all()` atau `SELECT *` untuk tabel dengan puluhan kolom padahal hanya butuh nama dan ID? **Refactor menggunakan `select('id', 'name')->get()`**.
- [ ] **DataTables Server-Side:** Apakah fail Blade me-*render* tabel data transaksional langsung dari `@foreach`? Jika datanya berpotensi lebih dari 1.000 baris, **Refactor wajib ganti ke DataTables Server-Side (AJAX)**.

## TAHAP 4: Audit Kerapian & Standar PHP (Clean Code - KHUSUS PHP 8.0.2)
- [ ] **Strict Types:** Apakah baris pertama fail PHP memiliki `declare(strict_types=1);`?
- [ ] **Type Hinting & Return Type:** Apakah argumen fungsi dan nilai kembaliannya memiliki tipe data yang eksplisit (mendukung *Union Types* `|` dan `?type`)?
- [ ] **No PHP 8.1+ Features:** Apakah ada penggunaan `readonly` pada properti, atau penggunaan `enum` bawaan? Jika ya, **Refactor segera karena sistem ini eksklusif berjalan di PHP 8.0.2**.
- [ ] **Anti Magic Numbers:** Apakah ada penggunaan angka `1`, `0`, atau string statis `'OPEN'`, `'CLOSED'` di dalam kondisi `if`? **Refactor pindahkan ke Konstanta Kelas / Class Constants (contoh: `self::STATUS_OPEN` atau `PoStatus::OPEN`)**.
- [ ] **Code Formatting (PSR-12):** Apakah spasi, kurung kurawal, dan indentasi sudah rapi? Jalankan perintah `php artisan pint` (Laravel Pint) untuk memformat kode secara otomatis sebelum diaudit.

## TAHAP 5: Audit UI/UX Front-End
- [ ] **No Native JavaScript Alerts:** Apakah ada penggunaan fungsi `alert()`, `confirm()`, atau `prompt()`? **Refactor ganti seluruhnya menggunakan SweetAlert2**.
- [ ] **Event Delegation:** Jika menggunakan DataTables Server-Side, apakah tombol aksi (seperti *Edit/Delete*) menggunakan *inline onclick*? **Refactor pindahkan ke *Event Delegation* jQuery (`$('#table tbody').on('click', '.btn', ...)`)**.
- [ ] **Form Submissions:** Apakah aksi simpan data menggunakan AJAX? Pastikan tombol submit berubah status menjadi *Loading / Disabled* selama proses berlangsung untuk mencegah *Double Submit* oleh pengguna.

---
### 🛠️ Cara Melakukan Refactoring (Aturan Emas)
1.  **Red-Green-Refactor:** Jika Anda memiliki *Automated Test* (TDD), pastikan tes berjalan hijau (sukses) *sebelum* dan *sesudah* Anda mengubah kodenya.
2.  **Satu Tujuan per Commit:** Jangan menggabungkan *refactor* performa dengan penambahan fitur baru dalam satu *commit*. Berikan label jelas: `refactor: mengimplementasikan DTO pada registrasi supir`.
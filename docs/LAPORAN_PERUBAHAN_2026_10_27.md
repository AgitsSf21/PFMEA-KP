# Laporan Pembaruan Sistem: Sinkronisasi Master Data, Filter Cascading, & Dropdown Customer

**Tanggal:** 27 Oktober 2026  
**Aplikasi:** Sistem Manajemen Dokumen Mutu Manufaktur (DFMEA, PFMEA, QCPC)  
**Tujuan:** Memastikan seluruh data di sistem murni tersinkronisasi dengan master data resmi (**`Datapart FG.xlsx`**), membersihkan data dummy, mengaktifkan filter berantai (*cascading*), dan menerapkan dropdown Customer *searchable & scrollable* pada form **Add Data**.

---

## 1. Ringkasan Eksekutif

Hari ini telah dilakukan pembaruan menyeluruh pada modul **DFMEA**, **PFMEA**, dan **QCPC**, meliputi:
1. **Pembersihan Data Dummy & Master Data**: Menghapus seluruh part dan customer palsu/dummy, sehingga database kini memuat tepat **19 Master Customer** dan **184 Master Part** murni sesuai berkas acuan `Datapart FG.xlsx`.
2. **Normalisasi Dokumen Asli**: Menormalkan penamaan customer pada seluruh dokumen asli buatan pengguna ke nama resmi perusahaan.
3. **Filter Berantai (*Cascading 2 Arah*)**: Menyinkronkan dropdown filter `Customer` $\rightarrow$ `Model` $\rightarrow$ `Part` pada tabel daftar dokumen DFMEA, PFMEA, dan QCPC.
4. **Pembersihan Antarmuka Filter**: Menghilangkan icon silang (`×`) bawaan Select2 yang sebelumnya menempel kotor pada teks dropdown.
5. **Dropdown Customer pada Form Add Data**: Mengubah input Customer pada form pembuatan dokumen baru (+ Add Data) dari teks bebas menjadi dropdown Select2 yang bisa di-scroll dan dicari secara instan.
6. **Validasi & Pengujian**: Seluruh render view dan automated test suite lulus **100% (19/19 passed)**.

---

## 2. Rincian Pembaruan

### 2.1. Audit & Pembersihan Master Data (`Datapart FG.xlsx`)
* **19 Master Customer Resmi**: Seluruh singkatan customer lama diperbarui menjadi nama resmi dan lengkap:
  * `Toyota Motor Manufacturing Indonesia`
  * `Astra Daihatsu Motor`
  * `Isuzu Astra Motor Indonesia`
  * `Astra Honda Motor`
  * `Takagi Sari Multi Utama`
  * `Sugity Creatives`, `Astra Komponen Indonesia`, `PENSTONE`, dll.
* **184 Master Part Murni**: Seluruh part resmi terhubung langsung dengan `customer_id` dan `model` (66 Model unik) yang tepat.
* **Penghapusan Data Palsu/Dummy**:
  * Menghapus **18 part dummy** lama (termasuk part berbahasa Mandarin `後燈 (RCL)`).
  * Menghapus **2 customer non-excel** (`KUBOTA` dan `YANMAR`).
  * Menghapus dokumen sampel seeder (`DfmeaSampleSeeder`, `PfmeaSampleSeeder`, `QcpcSampleSeeder`, dan dokumen tes `QCPC/TEST/402`).
  * Memperbarui `database/seeders/DatapartFgSeeder.php` dan `database/seeders/DatabaseSeeder.php` agar data dummy tidak akan masuk kembali saat re-seeding.

### 2.2. Normalisasi Dokumen Asli Pengguna
Semua dokumen asli buatan pengguna (`ajisatu` & `hadiid.p`) tetap aman dan dinormalkan penamaannya:
* **DFMEA** (3 Dokumen: `DFMEA/2026/016`, `012`, `013`): Part `33100-K1Z-N210-M1` (*DRL LENS & INNER HOUSING ASSY*), Model `K1ZL`, Customer `Astra Honda Motor`.
* **PFMEA** (8 Dokumen): Seri `D26A` dinormalkan ke Customer `Astra Daihatsu Motor`, seri `5H45` dinormalkan ke Customer `PENSTONE`.
* **QCPC** (1 Dokumen: `QCPC/2026/007`): Part `BM B140 192A / BM B140 292A`, Model `5H45`, Customer `PENSTONE`.

### 2.3. Filter Dokumen Berantai (*Cascading* 2 Arah)
Pada tabel **DFMEA**, **PFMEA**, dan **QCPC**:
* Keterhubungan dinamis:
  * Pilih **Customer** $\rightarrow$ pilihan **Model** dan **Part** otomatis menyusut sesuai Customer tersebut.
  * Pilih **Model** $\rightarrow$ pilihan **Part** menyusut dan **Customer** otomatis terkunci.
  * Pilih **Part** $\rightarrow$ **Customer** dan **Model** otomatis terisi.
* Logika pencocokan cerdas (*Smart Normalized Matching*) pada DataTables agar dokumen dengan awalan "PT" atau singkatan tetap cocok tersaring.
* Tombol **"Batal" (Reset Filter)** otomatis di sebelah kanan atas card filter.

### 2.4. Perapihan Dropdown Filter (Pembersihan Icon `×`)
* Mengonfigurasi `allowClear: false` dan menyembunyikan `.select2-selection__clear` pada CSS.
* Menghilangkan icon `×` yang sempat menempel pada teks *"Semua Customer×"*, *"Semua Model×"*, *"Semua Part×"*, dll., sehingga tampilan dropdown bersih dan rapi dengan icon panah standar $\blacktriangledown$.

### 2.5. Dropdown Customer pada Form `+ Add Data`
* Mengubah kolom isian Customer di form tambah data baru:
  * `resources/views/dfmea/create.blade.php`
  * `resources/views/pfmea/create.blade.php`
  * `resources/views/qcpc/create.blade.php`
* **Karakteristik Fitur**:
  * Menggunakan library **Select2** yang memuat ke-19 Master Customer resmi.
  * **Scrollable**: Menampilkan daftar customer yang bisa di-scroll ke atas dan ke bawah dengan rapi.
  * **Searchable**: Pengguna cukup mengetik nama customer (contoh: *"honda"*, *"daihatsu"*, *"toyota"*), opsi langsung tersaring.
  * Tetap kompatibel dengan fitur autofill metadata hasil import Excel (jika dokumen dibuat via upload file).

---

## 3. Daftar Berkas yang Diubah / Diperbarui

| No | File Path | Modul | Deskripsi Perubahan |
| :---: | :--- | :---: | :--- |
| 1 | `database/seeders/DatapartFgSeeder.php` | Seeder | Logika import Datapart FG resmi, update singkatan customer, & auto-purge part/customer non-excel. |
| 2 | `database/seeders/DatabaseSeeder.php` | Seeder | Menonaktifkan pemanggilan sample seeder yang membuat dokumen dummy. |
| 3 | `app/Http/Controllers/Dfmea/DfmeaController.php` | DFMEA | Mengirim `$masterCustomers`, `$masterParts`, dan `$masterPartsList` pada `index()` & `create()`. |
| 4 | `app/Http/Controllers/Pfmea/PfmeaController.php` | PFMEA | Mengirim `$masterCustomers`, `$masterParts`, dan `$masterPartsList` pada `index()` & `create()`. |
| 5 | `app/Http/Controllers/Qcpc/QcpcController.php` | QCPC | Mengirim `$masterCustomers`, `$masterParts`, dan `$masterPartsList` pada `index()` & `create()`. |
| 6 | `resources/views/dfmea/index.blade.php` | DFMEA View | Filter cascading Customer $\rightarrow$ Model $\rightarrow$ Part, Smart Matching, & hilangkan icon `×`. |
| 7 | `resources/views/pfmea/index.blade.php` | PFMEA View | Filter cascading Customer $\rightarrow$ Model $\rightarrow$ Part, Smart Matching, & hilangkan icon `×`. |
| 8 | `resources/views/qcpc/index.blade.php` | QCPC View | Filter cascading Customer $\rightarrow$ Model $\rightarrow$ Part, Smart Matching, & hilangkan icon `×`. |
| 9 | `resources/views/dfmea/create.blade.php` | DFMEA Form | Ganti input teks Customer menjadi Select2 dropdown searchable & scrollable. |
| 10 | `resources/views/pfmea/create.blade.php` | PFMEA Form | Ganti input teks Customer menjadi Select2 dropdown searchable & scrollable. |
| 11 | `resources/views/qcpc/create.blade.php` | QCPC Form | Ganti input teks Customer menjadi Select2 dropdown searchable & scrollable. |

---

## 4. Hasil Pengujian & Verifikasi

### 4.1. Uji Render Antarmuka (View Rendering)
* `dfmea.index` & `dfmea.create`: **Render OK** (Status: Lulus).
* `pfmea.index` & `pfmea.create`: **Render OK** (Status: Lulus).
* `qcpc.index` & `qcpc.create`: **Render OK** (Status: Lulus).
* `manage-data.customers.index` & `manage-data.parts.index`: **Render OK** (Status: Lulus).

### 4.2. Uji Otomatis (*Automated Feature Tests*)
```bash
php artisan test tests/Feature/ComprehensiveFlowTest.php tests/Feature/RevisionDuplicateAndDynamicRenumberTest.php tests/Feature/PicaAndManageDataFlowTest.php
```
**Hasil:**
* `ComprehensiveFlowTest`: **8 passed** (guest routes, auth, dashboard, pfmea, dfmea, qcpc, pica, manage data).
* `RevisionDuplicateAndDynamicRenumberTest`: **9 passed** (revision duplication guard, dynamic resequencing, category validation).
* `PicaAndManageDataFlowTest`: **2 passed** (manage data lifecycle & pica flow).
* **Total: 19 Tests Passed (0 Failed, 100% Success).**

---

## 5. Kesimpulan & Manfaat

Dengan pembaruan ini:
1. **Integritas Data Sempurna**: Database bersih dari data sampah/dummy dan 100% konsisten dengan data manufaktur aktual di Excel.
2. **Pencarian Cepat & Akurat**: Filter tabel memudahkan pencarian dokumen berdasarkan Customer dan Model tanpa kebingungan.
3. **Mencegah Typo Input**: Pembuatan dokumen baru kini menggunakan dropdown resmi, sehingga tidak ada lagi dokumen dengan nama customer yang salah ketik atau berbeda singkatan.
4. **Tampilan Bersih & Profesional**: Antarmuka sistem terlihat rapi, seragam, dan modern.

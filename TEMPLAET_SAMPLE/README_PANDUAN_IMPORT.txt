================================================================================
PANDUAN BAHAN TESTING IMPORT EXCEL: DFMEA, PFMEA, & QCPC
PT ASTRA JUOKU INDONESIA - SISTEM MUTU TECHNICAL DOCUMENT
================================================================================

Folder ini berisi file template & sample resmi siap uji coba (testing) untuk 
fitur 'Smart Import Excel' pada modul Technical Document.

--------------------------------------------------------------------------------
1. BAHAN TESTING IMPORT DFMEA (Design FMEA)
--------------------------------------------------------------------------------
File Utama      : 1_Bahan_Testing_Import_DFMEA_Juoku_Standard.xlsx
File Alternatif : DFMEA_Sample_DRL_Lens_Housing.xlsx

Informasi Sampel:
- Customer      : PT Astra Daihatsu Motor (ADM) / Toyota
- Model         : D26A / Innova
- Part Name     : Rear Combination Lamp (RCL) / DRL Lens
- Karakteristik : Memiliki KOP standar Juoku (bilingual English/Mandarin),
  34 baris analisis kegagalan desain (Appearance, Fogging, Water Leak, dsb).

Cara Testing di Web:
1. Buka menu sidebar: Technical Document -> DFMEA.
2. Klik tombol 'Import Excel' (di kanan atas / header tabel).
3. Pilih file: 1_Bahan_Testing_Import_DFMEA_Juoku_Standard.xlsx
4. Klik tombol 'Upload / Proses'.
5. Hasil: Header dan seluruh detail baris potensi kegagalan desain akan 
   terekstrak otomatis ke form / tabel DFMEA.

--------------------------------------------------------------------------------
2. BAHAN TESTING IMPORT PFMEA (Process FMEA)
--------------------------------------------------------------------------------
File Utama      : 2_Bahan_Testing_Import_PFMEA_AIAG_VDA_Standard.xlsx
File Alternatif : PFMEA_Sample_Siap_Import.xlsx

Informasi Sampel:
- Format        : AIAG-VDA 7-Step Approach (Kolom A s/d AF).
- Tahapan Proses: Injection Molding, Hard Coating, Vibration Welding, Assembling.
- Parameter     : Dilengkapi evaluasi Severity (S), Occurrence (O), Detection (D),
  dan kalkulasi Action Priority (AP High/Med/Low).

Cara Testing di Web:
1. Buka menu sidebar: Technical Document -> PFMEA.
2. Klik tombol 'Create PFMEA' -> Pilih opsi 'Import via Excel'.
3. Unggah file: 2_Bahan_Testing_Import_PFMEA_AIAG_VDA_Standard.xlsx
4. Pratinjau (Preview) data proses akan muncul di layar.
5. Klik 'Simpan Dokumen' untuk menyimpan ke database.

--------------------------------------------------------------------------------
3. BAHAN TESTING IMPORT QCPC (Quality Control Process Chart / PQCS)
--------------------------------------------------------------------------------
File Utama      : 3_Bahan_Testing_Import_QCPC_PQCS_Standard.xlsx
File Alternatif : QCPC_Sample_Juoku_Process.xlsx

Informasi Sampel:
- Format        : Process Quality Control Sheet (PQCS) Standar Industri Manufaktur.
- Konten        : 18 baris titik kendali mutu (Process Flow, Equipment, Parameter 
  Inspection, Method, Sampling Frequency per Shift/Lot, Tools, PIC QA).

Cara Testing di Web:
1. Buka menu sidebar: Technical Document -> QCPC.
2. Klik tombol 'Import Excel'.
3. Pilih file: 3_Bahan_Testing_Import_QCPC_PQCS_Standard.xlsx
4. Klik tombol 'Upload'.
5. Hasil: Seluruh titik kendali inspeksi harian lantai pabrik akan masuk 
   ke tabel checksheet QCPC.

================================================================================
Semua file di atas telah divalidasi dan 100% kompatibel dengan parser sistem!
================================================================================

--------------------------------------------------------------------------------
4. PENJELASAN NILAI SOD & PERBEDAAN EVALUASI: DFMEA (RPN) vs PFMEA (AP AIAG-VDA)
--------------------------------------------------------------------------------
A. Nilai SOD (Skala 1 - 10):
- S (Severity / Keparahan): Seberapa fatal dampak kegagalan terhadap fungsi produk 
  atau keselamatan pengguna (1 = Tidak berasa s/d 10 = Fatal membahayakan nyawa).
- O (Occurrence / Kejadian): Seberapa sering penyebab kegagalan tersebut terjadi 
  (1 = Sangat jarang/proses stabil s/d 10 = Sangat sering/hampir pasti terjadi).
- D (Detection / Deteksi): Seberapa andal metode kontrol/alat kita mendeteksi cacat 
  sebelum sampai ke tangan customer (1 = 100% terdeteksi otomatis s/d 10 = Lolos/mustahil terdeteksi).

B. Perbedaan DFMEA vs PFMEA (Mengapa PFMEA Menggunakan Action Priority / AP):
- DFMEA (Desain): Masih menggunakan RPN (Risk Priority Number = S x O x D) 
  untuk memprioritaskan perbaikan desain komponen (material, ketebalan, geometri).
- PFMEA (Proses Manufaktur): Menerapkan standar terbaru AIAG-VDA Action Priority (AP), 
  BUKAN lagi perkalian RPN.
- Alasan Pakai AP: Perkalian RPN lama sering kali bias (misal: S=10, O=2, D=2 bernilai 40 
  dianggap rendah, padahal S=10 sangat fatal menyangkut keselamatan!). Matriks AP 
  menempatkan Severity sebagai prioritas utama secara objektif.
- 3 Tingkatan Action Priority (AP) di PFMEA:
  * High (H)   : WAJIB tindakan perbaikan (action plan mutlak) untuk menurunkan risiko.
  * Medium (M) : DISARANKAN tindakan perbaikan untuk optimasi proses.
  * Low (L)    : Kontrol pencegahan dan deteksi saat ini SUDAH MEMADAI.
================================================================================

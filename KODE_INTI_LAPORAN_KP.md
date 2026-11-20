# Potongan Kode Inti dan Ringkasan Teknis Sistem (Laporan Kerja Praktik)

Dokumen ini memuat potongan kode inti aktual (berbasis modul DFMEA sebagai contoh) dan ringkasan arsitektur alur kerja sistem untuk kebutuhan penyusunan laporan kerja praktik (KP). Seluruh identitas entitas perusahaan, nama individu, serta kredensial telah disanitasi sesuai aturan privasi teknis.

---

## 1. Login Single Sign-On (SSO)
- **Path File:** `app/Http/Controllers/Auth/LoginSsoController.php`
- **Method:** `loginPortalSso(Request $request)`

```php
public function loginPortalSso(Request $request)
{
    $token = $request->input('token');
    $portalUrl = rtrim(config('services.portal_sso.base_url'), '/');
    $client = new \GuzzleHttp\Client(['timeout' => 10.0]);

    // ... (penyiapan kandidat token plain, base64, decrypt) ...
    $response = $client->get($portalUrl . '/api/user', [
        'headers' => ['Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json']
    ]);
    $authenticatedUser = json_decode($response->getBody()->getContents(), true)['user'] ?? null;

    if ($authenticatedUser) {
        $user = User::where('username', $authenticatedUser['username'])
            ->orWhere('email', $authenticatedUser['email'])->first();
        if ($user) {
            $user->syncRoles(array_unique(array_merge((array)$authenticatedUser['role'], $user->roles()->pluck('name')->toArray())));
            $user->update(['dept_id' => $authenticatedUser['dept_id'] ?? $user->dept_id]);
            Auth::loginUsingId($user->id);
            $request->session()->regenerate();
            return redirect()->route('home.dashboard');
        }
    }
    return redirect()->away($portalUrl . '?error=Autentikasi Gagal');
}
```

---

## 2. Impor Spreadsheet Excel DFMEA
- **Path File:** `app/Http/Controllers/Dfmea/DfmeaExportController.php`
- **Method:** `importExcel(Request $request)`

```php
public function importExcel(Request $request)
{
    // ... (validasi permission creator DFMEA) ...
    $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv,txt|max:153600']);

    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($request->file('file')->getRealPath());
    $reader->setReadDataOnly(true);
    $sheet = ($reader->load($request->file('file')->getRealPath())->getSheetByName('D-FMEA') 
        ?? $reader->load($request->file('file')->getRealPath())->getActiveSheet())->toArray();

    $headerRowIndex = -1;
    $colMap = [];
    foreach ($sheet as $idx => $row) {
        $rowStr = strtolower(implode(' ', array_filter($row)));
        if (str_contains($rowStr, 'failure') && (str_contains($rowStr, 'effect') || str_contains($rowStr, 'cause'))) {
            $headerRowIndex = $idx;
            break;
        }
    }
    // ... (ekstraksi metadata kop dokumen & pemetaan index kolom ke $colMap) ...
    return response()->json(['success' => true, 'header_info' => $headerInfo, 'data' => $parsedData]);
}
```

---

## 3. Alur Persetujuan Dokumen (Approval Service)
- **Path File:** `app/Services/Dfmea/DfmeaApprovalService.php`
- **Method:** `approveDocument(int $headerId, User $user): array`

```php
public function approveDocument(int $headerId, User $user): array
{
    $dfmea = DfmeaHeader::findOrFail($headerId);
    return $this->executeInTransaction(function () use ($dfmea, $user): array {
        $approval = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
            ->where('user_id', $user->id)->where('status', ApprovalStatus::PENDING)->firstOrFail();
        $approval->update(['status' => ApprovalStatus::APPROVED, 'acted_at' => now()]);

        $nextApprover = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
            ->where('step', '>', $approval->step)->where('status', ApprovalStatus::PENDING)->orderBy('step')->first();

        if ($nextApprover) {
            $dfmea->update(['current_step' => $nextApprover->step, 'status' => DocumentStatus::STATUS_ON_PROGRESS]);
            DfmeaController::notifyApprover($dfmea, $nextApprover->user);
        } else {
            $dfmea->update(['status' => DocumentStatus::STATUS_APPROVED, 'approval_status' => DocumentStatus::APPROVAL_APPROVED, 'is_completed' => true]);
            Mail::to($dfmea->creator->email)->send(new DfmeaApprovedNotification($dfmea, $dfmea->creator, $user));
            $pfmeaPIC = User::role('request_pfmea')->first();
            if ($pfmeaPIC) Mail::to($pfmeaPIC->email)->send(new DfmeaReadyForPfmeaNotification($dfmea, $pfmeaPIC));
        }
        return ['success' => true, 'message' => 'Dokumen berhasil disetujui.'];
    });
}
```

---

## 4. Notifikasi Email Persetujuan Penuh (Mailable)
- **Path File:** `app/Mail/DfmeaApprovedNotification.php`
- **Class:** `DfmeaApprovedNotification`

```php
namespace App\Mail;

use App\Models\DfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DfmeaApprovedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $dfmea;
    public $recipient;
    public $approvedBy;
    public $directLink;

    public function __construct(DfmeaHeader $dfmea, User $recipient, User $approvedBy)
    {
        $this->dfmea = $dfmea;
        $this->recipient = $recipient;
        $this->approvedBy = $approvedBy;
        $this->directLink = route('dfmea.show', $dfmea->id);
    }

    public function build()
    {
        return $this->subject('Dokumen DFMEA Telah Disetujui: ' . $this->dfmea->document_number . ' (Final Approved)')
                    ->view('emails.dfmea_approved');
    }
}
```
*Catatan Implementasi: Kelas Mailable di atas menggunakan trait `Queueable, SerializesModels`. Pengiriman dilakukan melalui antrean asynchronous (`Mail::to(...)->queue(...)`) sesuai konfigurasi driver sistem.*

---

## 5. Penyimpanan Revisi Dokumen & Pembekuan Snapshot
- **Path File:** `app/Services/Revision/DocumentRevisionService.php`
- **Method:** `storeDfmeaRevision(int $headerId, RevisionDto $dto, User $user): array`

```php
public function storeDfmeaRevision(int $headerId, RevisionDto $dto, User $user): array
{
    $header = DfmeaHeader::findOrFail($headerId);
    return $this->executeInTransaction(function () use ($header, $dto, $user): array {
        $normRevision = self::normalizeRevisionString($dto->revision);
        // Aturan kategori: 'new' hanya untuk rilis awal, revisi berikutnya wajib ECR / ECI
        if ($header->revisionHistories()->exists() && in_array(strtolower($dto->category), ['new', 'rilis awal'])) {
            return ['success' => false, 'message' => 'Kategori New hanya untuk rilis perdana.'];
        }
        // Simpan snapshot dokumen aktif ke histori revisi sebelumnya
        $latestPrior = $header->revisionHistories()->reorder('id', 'desc')->first();
        if ($latestPrior) {
            $latestPrior->update([
                'header_snapshot'  => \App\Services\Dfmea\DfmeaService::buildHeaderSnapshot($header),
                'details_snapshot' => \App\Services\Dfmea\DfmeaService::buildDetailsSnapshot($header),
            ]);
        }
        $header->update(['revision' => $normRevision, 'revision_category' => $dto->category]);
        $header->revisionHistories()->create([/* atribut revisi baru, is_processed = false */]);
        return ['success' => true, 'message' => 'Revisi baru berhasil ditambahkan.'];
    });
}
```

---

## 6. Ekspor PDF dan Aturan Akses Unduh Excel
- **Path File:** `app/Http/Controllers/Dfmea/DfmeaExportController.php`
- **Method:** `exportPdf($id)` dan `exportExcel($id)`

```php
public function exportPdf($id)
{
    $doc = DfmeaHeader::with(['details', 'approvals.user', 'revisionHistories'])->findOrFail($id);
    $authUser = auth()->user();
    $isCreator = $authUser && ($doc->created_by == $authUser->id);
    $isFullApproved = ($doc->approval_status === 'approved') || (bool)$doc->is_completed;
    
    // Selain pembuat dilarang mengunduh jika dokumen masih masa revisi atau belum full approved
    if (($doc->isUnderRevision() || !$isFullApproved) && !$isCreator) {
        abort(403, 'Akses Ditolak: Dokumen sedang dalam masa revisi atau belum full approved.');
    }
    // Memilih data revisi tertentu berdasarkan riwayat snapshot jika parameter dikirim
    $historyId = request('history_id') ?: request('revision_id');
    if ($historyId && $targetHistory = $doc->revisionHistories->firstWhere('id', (int)$historyId)) {
        if (!empty($targetHistory->header_snapshot)) $doc->forceFill($targetHistory->header_snapshot);
    }
    return \Barryvdh\DomPDF\Facade\Pdf::loadView('dfmea.pdf', compact('doc'))->setPaper('a4', 'landscape')->download();
}

public function exportExcel($id)
{
    // Aturan akses unduh Excel: Hanya Creator / Role request_dfmea / Admin
    if (!DfmeaController::canUserExportExcel(auth()->user(), $doc, true)) {
        abort(403, 'Akses Ditolak: Dokumen Excel hanya dapat diunduh oleh pembuat dokumen.');
    }
    // ... (proses render spreadsheet Excel) ...
}
```

---

## Ringkasan Teknis dan Parameter Operasional Sistem

### a. Matriks Tahapan dan Penyetuju Dokumen
- **DFMEA (2 Tahap Sekuensial):**
  1. **Tahap 1:** Section Head / Checker (Engineering / R&D).
  2. **Tahap 2:** Department Head (Engineering / R&D) — *Final Approval*.
- **PFMEA (6 Tahap - Cross-Functional Team / CFT):**
  1. **Tahap 1:** Section Head PEME / Checker.
  2. **Tahap 2:** Production Section Head / Supervisor (Validasi lini perakitan & kesiapan *tooling*).
  3. **Tahap 3:** PPIC Section Head / Supervisor (Validasi kapasitas produksi & alur material).
  4. **Tahap 4:** QA Section Head / Supervisor (Parameter kontrol mutu & inspeksi).
  5. **Tahap 5:** PE Section Head / Supervisor (Kelayakan teknologi proses manufaktur).
  6. **Tahap 6:** Production / PE Department Head — *Final Approval*.
- **QCPC (2 Tahap Sekuensial):**
  1. **Tahap 1:** QA Section Head / Checker.
  2. **Tahap 2:** QA Department Head — *Final Approval*.

### b. Kategori Revisi Dokumen
1. **New (Rilis Baru / Awal):** Digunakan secara eksklusif hanya untuk rilis perdana dokumen (`No Rev` / `Rev. 01`).
2. **Engineering Change Request (ECR - Internal):** Perubahan parameter proses/desain yang diinisiasi secara internal oleh tim engineering atau pabrik.
3. **Engineering Change Instruction (ECI - Customer):** Perubahan spesifikasi teknis berdasarkan instruksi atau persetujuan resmi dari pihak pelanggan (*Customer*).

### c. Mekanisme Antrean Email & Driver Produksi
- **Implementasi Antrean:** Seluruh kelas Mailable memanfaatkan trait `Queueable, SerializesModels` untuk mendukung eksekusi antrean asinkron (*background job*).
- **Driver Lingkungan Lokal:** `QUEUE_CONNECTION=sync` (pengiriman email langsung/sinkron saat pengujian lokal).
- **Driver Lingkungan Produksi:** `QUEUE_CONNECTION=database` (antrean disimpan pada tabel `jobs`, dengan pencatatan kegagalan otomatis pada tabel `failed_jobs`).

### d. Matriks Hak Akses Unduh Dokumen (Excel & PDF)
- **Format Spreadsheet Excel (.xlsx):**
  - **Hak Akses:** Dibatasi secara ketat hanya untuk **Pembuat Dokumen (*Creator*)**, pemegang role modul terkait (`request_dfmea`, `request_pfmea`, `request_qcpc`), dan **Administrator**.
  - Pihak approver lain maupun viewer tidak memiliki akses unduh Excel untuk menjaga integritas template dokumen asli.
- **Format Cetak PDF Resmi (.pdf):**
  - **Hak Akses:** Pembuat dokumen, seluruh Approver terkait dalam riwayat persetujuan, Reviewer, dan Viewer.
  - **Aturan Berdasarkan Status Dokumen:**
    - **Status Full Approved:** Dapat diunduh oleh semua pihak yang berwenang, lengkap dengan stempel matriks persetujuan digital (*digital signature/approval stamps*).
    - **Status In-Progress / Under Revision:** Hanya **Pembuat Dokumen (*Creator*)** dan **Administrator** yang dapat mengunduh PDF untuk keperluan evaluasi kerja; pengunduhan oleh approver/reviewer diblokir (*HTTP 403*) guna mencegah peredaran dokumen yang belum sah di lantai produksi pabrik.

### e. Perbedaan Utama Fitur Baru Dibandingkan Versi Lama
1. **Autentikasi SSO:** Versi baru menggunakan GuzzleHttp client dengan konfigurasi batas waktu (*timeout*), decoding multitahap (plain/base64/decrypt), validasi Bearer token API portal, serta sinkronisasi otomatis role (`syncRoles`), departemen, dan jabatan struktural pengguna.
2. **Impor Excel:** Mendukung berkas berukuran besar hingga 150 MB (mengakomodasi berkas dengan gambar CAD teknis), mendukung pembacaan berkas warisan Excel 97-2003 (`.xls`) via `$reader->setReadDataOnly(true)` tanpa kegagalan parsing koordinat sel, pemisahan cerdas sel gabungan *Responsibility / Target Date*, serta penyaringan otomatis baris header berulang di tengah halaman.
3. **Alur Persetujuan Lintas Modul (*Cross-Module Automation*):** Saat dokumen DFMEA berstatus *final approved*, sistem secara otomatis memicu pengiriman email `DfmeaReadyForPfmeaNotification` kepada penanggung jawab PFMEA (`request_pfmea`) agar segera menyusun dokumen analisis proses manufaktur terkait.
4. **Manajemen Revisi & Snapshot:** Versi baru membekukan dan menyimpan snapshot data dokumen utuh (`header_snapshot` & `details_snapshot`) berbasis JSON pada tabel riwayat revisi, memvalidasi urutan nomor revisi sekuensial (+1), serta menegakkan aturan kategori perubahan dokumen.
5. **Keamanan Ekspor Dokumen:** Penerapan kontrol akses berbasis status, membatasi format Excel hanya untuk pembuat dokumen, dan memblokir unduhan PDF dokumen yang sedang dalam status revisi aktif bagi pihak reviewer/approver.

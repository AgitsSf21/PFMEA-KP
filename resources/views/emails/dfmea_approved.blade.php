<!DOCTYPE html>
<html>
<head>
    <title>DFMEA Document Approved Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #198754; margin-bottom: 5px;">Dokumen DFMEA Telah Disetujui Sepenuhnya</h2>
        <p style="color: #6c757d; font-size: 14px; margin-top: 0;">Design Failure Mode and Effects Analysis - PT Astra Juoku Indonesia</p>
    </div>

    <div style="background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; margin-bottom: 20px;">
        <p style="margin-top: 0;">Halo, <strong>{{ $recipient->name }}</strong>,</p>
        
        <p>Kabar baik! Dokumen DFMEA yang Anda buat telah berhasil <strong>disetujui secara final</strong> oleh <strong>{{ $approvedBy->name }}</strong> dan seluruh tahapan approval telah selesai.</p>
        
        <div style="background-color: #d1e7dd; border-left: 4px solid #198754; padding: 12px 15px; margin: 15px 0; border-radius: 3px;">
            <p style="margin: 0; font-weight: bold; color: #0f5132; font-size: 13px;">Status Rilis Dokumen:</p>
            <p style="margin: 6px 0 0 0; color: #0f5132; font-size: 14px;">Dokumen DFMEA ini telah berstatus <strong>RESMI / FINAL APPROVED</strong> dan siap digunakan sebagai acuan desain pada proses manufaktur (PFMEA).</p>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; width: 40%; color: #6c757d;"><strong>Nomor DFMEA</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; font-weight: bold; color: #0284c7;">{{ $dfmea->document_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Part Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->part_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Part Number</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->part_number ?: '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Customer Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Model</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->model }}</td>
            </tr>
            @php
                $latestRev = $dfmea->relationLoaded('revisionHistories') && $dfmea->revisionHistories->isNotEmpty()
                    ? ($dfmea->revisionHistories->firstWhere('revision', $dfmea->revision) ?? $dfmea->revisionHistories->sortByDesc('id')->first())
                    : ($dfmea->revisionHistories()->latest('id')->first() ?? null);

                $isNoRev = empty($dfmea->revision) || in_array(strtolower(trim((string)$dfmea->revision)), ['no rev', 'none', '-', '0', '00', '']);
                $revDisplay = $isNoRev ? 'No Rev' : (str_starts_with(strtolower((string)$dfmea->revision), 'rev') ? $dfmea->revision : 'Rev. ' . str_pad((string)$dfmea->revision, 2, '0', STR_PAD_LEFT));
                if ($latestRev && !empty($latestRev->revision_category) && strtolower($latestRev->revision_category) !== 'new') {
                    $revDisplay .= ' (' . $latestRev->revision_category . ')';
                }
                $revDesc = $latestRev?->description ?: ($isNoRev ? 'Dokumen rilis awal (Original Release)' : '-');
            @endphp
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Revisi</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $revDisplay }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Uraian Revisi</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $revDesc }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6c757d;"><strong>Status Dokumen</strong></td>
                <td style="padding: 8px 0;">
                    <span style="background-color: #198754; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                        Approved (Selesai)
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <p style="margin-bottom: 15px; font-size: 15px;">Klik tombol di bawah ini untuk melihat dokumen resmi DFMEA:</p>
        <a href="{{ $directLink }}" style="background-color: #198754; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
            Buka Dokumen DFMEA Resmi
        </a>
    </div>

    <hr style="border: 0; border-top: 1px solid #dee2e6; margin: 30px 0;">
    
    <div style="text-align: center; color: #6c757d; font-size: 12px;">
        <p>Pesan otomatis dari Sistem Portal DFMEA/PFMEA/QCPC.</p>
        <p>&copy; {{ date('Y') }} PT Astra Juoku Indonesia. All rights reserved.</p>
    </div>
</body>
</html>

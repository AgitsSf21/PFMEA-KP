<!DOCTYPE html>
<html>
<head>
    <title>Pemberitahuan Dokumen PFMEA Full Approved</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #0284c7; margin-bottom: 5px;">Pemberitahuan Dokumen PFMEA Telah Disetujui</h2>
        <p style="color: #64748b; font-size: 14px; margin-top: 0;">Process Failure Mode and Effects Analysis - PT Astra Juoku Indonesia</p>
    </div>

    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; margin-bottom: 20px;">
        <p style="margin-top: 0;">Halo, <strong>{{ $recipient->name }}</strong>,</p>
        
        <p>Menginformasikan bahwa dokumen <strong>PFMEA</strong> berikut telah selesai disahkan secara penuh (<strong>Full Approved</strong>) oleh seluruh jajaran approver:</p>
        
        <div style="background-color: #f0f9ff; border-left: 4px solid #0284c7; padding: 12px 15px; margin: 15px 0; border-radius: 3px;">
            <p style="margin: 0; font-weight: bold; color: #0369a1; font-size: 13px;">Status Dokumen:</p>
            <p style="margin: 6px 0 0 0; color: #0c4a6e; font-size: 14px;">
                Dokumen PFMEA ini telah berstatus <strong>Full Approved</strong>. Dokumen siap untuk ditindaklanjuti ke penyusunan dokumen <strong>QCPC</strong> (baik secara manual, import Excel, maupun sinkronisasi otomatis dari PFMEA).
            </p>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; width: 40%; color: #64748b;"><strong>Nomor PFMEA</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600;">{{ $pfmea->pfmea_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;"><strong>Subject / Part Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">{{ $pfmea->subject }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;"><strong>Customer Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">{{ $pfmea->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;"><strong>Model Year / Platform</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">{{ $pfmea->model_year }}</td>
            </tr>
            @php
                $latestRev = $pfmea->relationLoaded('revisionHistories') && $pfmea->revisionHistories->isNotEmpty()
                    ? ($pfmea->revisionHistories->firstWhere('revision', $pfmea->revision) ?? $pfmea->revisionHistories->sortByDesc('id')->first())
                    : ($pfmea->revisionHistories()->latest('id')->first() ?? null);

                $isNoRev = empty($pfmea->revision) || in_array(strtolower(trim((string)$pfmea->revision)), ['no rev', 'none', '-', '0', '00', '']);
                $revDisplay = $isNoRev ? 'No Rev' : (str_starts_with(strtolower((string)$pfmea->revision), 'rev') ? $pfmea->revision : 'Rev. ' . str_pad((string)$pfmea->revision, 2, '0', STR_PAD_LEFT));
                if ($latestRev && !empty($latestRev->revision_category) && strtolower($latestRev->revision_category) !== 'new') {
                    $revDisplay .= ' (' . $latestRev->revision_category . ')';
                }
                $revDesc = $latestRev?->description ?: ($isNoRev ? 'Dokumen rilis awal (Original Release)' : '-');
            @endphp
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;"><strong>Revisi</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">{{ $revDisplay }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;"><strong>Uraian Revisi</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">{{ $revDesc }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;"><strong>Status</strong></td>
                <td style="padding: 8px 0;">
                    <span style="background-color: #16a34a; color: white; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                        Approved
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <p style="margin-bottom: 15px; font-size: 14px; color: #475569;">
            Klik tombol di bawah ini untuk membuka dokumen PFMEA yang telah disetujui:
        </p>
        <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
            <a href="{{ $directLink }}" style="background-color: #0284c7; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; margin: 4px;">
                Buka Dokumen PFMEA
            </a>
            @if(!empty($createQcpcLink))
            <a href="{{ $createQcpcLink }}" style="background-color: #0d9488; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; margin: 4px;">
                Buat Dokumen QCPC Baru
            </a>
            @endif
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 30px 0;">
    
    <div style="text-align: center; color: #64748b; font-size: 12px;">
        <p>Pesan otomatis dari Sistem Portal PFMEA &amp; QCPC.</p>
        <p>&copy; {{ date('Y') }} PT Astra Juoku Indonesia. All rights reserved.</p>
    </div>
</body>
</html>

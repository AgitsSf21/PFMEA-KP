<!DOCTYPE html>
<html>
<head>
    <title>Approval Diperlukan: PFMEA {{ $pfmea->pfmea_number }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2 style="color: #0056b3;">Approval Dokumen PFMEA Diperlukan</h2>
        
        <p>Yth. Bapak/Ibu {{ $approval->user->name ?? 'Approver' }},</p>
        
        <p>Terdapat dokumen PFMEA baru atau yang diperbarui yang membutuhkan persetujuan Anda sebagai <strong>{{ $approval->dynamic_role ?? $approval->master->label ?? 'Approver' }}</strong>.</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9; width: 150px;"><strong>PFMEA Number</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pfmea->pfmea_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Customer</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pfmea->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Subject</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pfmea->subject }}</td>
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
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Revisi</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $revDisplay }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Uraian Revisi</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $revDesc }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Dibuat Pada</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ optional($pfmea->created_at)->format('d F Y H:i:s') ?? '-' }}</td>
            </tr>
        </table>
        
        <p>Silakan klik tombol di bawah ini untuk meninjau dan melakukan aksi (Approve/Reject) terhadap dokumen tersebut:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $directLink }}" style="background-color: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;">Lihat &amp; Approve Dokumen</a>
        </div>
        
        <p><em>Jika tombol di atas tidak berfungsi, Anda dapat menggunakan URL berikut di browser Anda:</em><br>
        <span style="font-size: 12px; color: #0056b3;">{{ $directLink }}</span></p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 12px; color: #777; text-align: center;">
            Email ini dikirim secara otomatis oleh Sistem Portal PT Astra Juoku Indonesia.<br>
            Harap tidak membalas email ini.
        </p>
    </div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Approval Diperlukan: Claim PICA {{ $pica->pfmea_number ?? '-' }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2 style="color: #0056b3;">Approval Dokumen Claim PICA Diperlukan</h2>
        
        <p>Yth. Bapak/Ibu {{ $approval->user->name ?? 'Approver' }},</p>
        
        <p>Terdapat dokumen Claim PICA baru atau yang diperbarui yang membutuhkan persetujuan Anda sebagai <strong>{{ $approval->dynamic_role ?? $approval->master->label ?? 'Approver' }}</strong>.</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9; width: 150px;"><strong>PICA Number</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->pica_number ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9; width: 150px;"><strong>PFMEA Number</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->pfmea_number ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Customer</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->customer ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Title</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->title ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Dibuat Pada</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ optional($pica->created_at)->format('d F Y H:i:s') ?? '-' }}</td>
            </tr>
        </table>
        
        <p>Silakan klik tombol di bawah ini untuk meninjau dan melakukan aksi (Approve/Reject/Revise) terhadap dokumen tersebut:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $directLink }}" style="background-color: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;">Lihat &amp; Approve Claim PICA</a>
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

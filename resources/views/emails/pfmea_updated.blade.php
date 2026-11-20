<!DOCTYPE html>
<html>
<head>
    <title>Pemberitahuan Update PFMEA - Claim {{ $pica->nomor_pica }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2 style="color: #0056b3;">Pemberitahuan Update Dokumen PFMEA</h2>
        
        <p>Yth. Bapak/Ibu Need Support Team,</p>
        
        <p>Bersama email ini, kami informasikan bahwa dokumen PFMEA terkait Claim <strong>{{ $pica->nomor_pica }}</strong> telah diperbarui.</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9; width: 150px;"><strong>Nomer Claim (PICA)</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->nomor_pica }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Customer</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->customer }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Judul PICA</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->judul_pica }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>PFMEA Number</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pfmea->pfmea_number ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc; background-color: #f9f9f9;"><strong>Diupdate Pada</strong></td>
                <td style="padding: 8px; border: 1px solid #ccc;">{{ $pica->pfmea_updated_at ? \Carbon\Carbon::parse($pica->pfmea_updated_at)->format('d F Y H:i:s') : '-' }}</td>
            </tr>
        </table>
        
        <p>Sebagai lampiran, kami menyertakan dokumen Excel PFMEA lengkap (Full Data) terbaru untuk dapat ditinjau dan ditindaklanjuti.</p>
        
        <p>Terima kasih atas perhatian dan kerjasamanya.<br><br>Salam,<br><strong>Portal System</strong></p>
    </div>

</body>
</html>

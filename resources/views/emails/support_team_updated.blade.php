<!DOCTYPE html>
<html>
<head>
    <title>Pemberitahuan Support Team Updated</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Pemberitahuan Update Support Team PICA</h2>

    <p>Halo,</p>
    <p>Ini adalah notifikasi otomatis bahwa Support Team telah memberikan update (Approval/Refisi) beserta bukti (evidence) perbaikan pada dokumen PICA.</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; width: 30%;">Nomor PICA</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $pica->nomor_pica }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Judul PICA</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $pica->judul_pica }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Departemen Support</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $departmentName }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Peran PIC</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $roleName == 'dept_head' ? 'Department Head' : 'Supervisor' }}</td>
        </tr>
    </table>

    <p>Jika ada bukti perbaikan/evidence yang dilampirkan oleh Support Team, file tersebut dapat ditemukan pada lampiran email ini.</p>

    <div style="margin-top: 30px; text-align: center;">
        <a href="{{ \Illuminate\Support\Facades\Route::has('claim.pica.show') ? route('claim.pica.show', $pica->id) : '#' }}" style="background-color: #0d6efd; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Cek Detail PICA</a>
    </div>

    <p style="margin-top: 40px; font-size: 0.9em; color: #777;">
        Terima kasih,<br>
        Sistem PFMEA & Technical Document PT X
    </p>

</body>
</html>

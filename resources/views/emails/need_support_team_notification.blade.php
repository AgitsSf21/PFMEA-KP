<!DOCTYPE html>
<html>
<head>
    <title>Upload Evidence Required - PICA</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Upload Evidence Diperlukan - PICA {{ $pica->nomor_pica }}</h2>

    <p>Halo <strong>{{ $userName }}</strong>,</p>
    <p>Ini adalah notifikasi otomatis bahwa PICA baru telah disubmit dan membutuhkan dukungan dari departemen Anda. Mohon untuk mengupload evidence (bukti perbaikan/revisi) untuk tindakan yang terkait.</p>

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
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Tipe Tindakan</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $actionType === 'temporary' ? 'Temporary' : 'Permanent' }} Action</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Peran Anda</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $userRole === 'dept_head' ? 'Department Head' : 'Supervisor' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Deskripsi Masalah</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $pica->problem_definition ?? '-' }}</td>
        </tr>
    </table>

    <p><strong>Dokumen yang perlu diupdate:</strong> {{ $pica->document_type ?? '-' }}</p>

    <p style="background-color: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; border-radius: 4px;">
        <strong>ACTION REQUIRED:</strong> Mohon login dan upload evidence (bukti perbaikan/revisi) untuk {{ $actionType === 'temporary' ? 'Temporary' : 'Permanent' }} Action pada halaman PICA ini. Evidence harus berupa file PDF, PNG, atau JPG dengan ukuran maksimal 2MB.
    </p>

    <div style="margin-top: 30px; text-align: center;">
        <a href="{{ $magicLink }}" style="background-color: #0d6efd; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Login & Upload Evidence</a>
    </div>

    <p style="margin-top: 40px; font-size: 0.9em; color: #777;">
        Terima kasih,<br>
        Sistem Internal Portal AJI
    </p>

</body>
</html>

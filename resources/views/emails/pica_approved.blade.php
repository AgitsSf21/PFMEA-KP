<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; border: 1px solid #ddd; border-radius: 5px; max-width: 600px; margin: auto; }
        .header { background-color: #f4f4f4; padding: 15px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Permintaan Update {{ $documentType }}</h2>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>PICA Claim dengan nomor <strong>{{ $pica->nomor_pica }}</strong> telah disetujui sepenuhnya (Fully Approved).</p>
            <p>Sesuai dengan kesepakatan pada claim tersebut, Anda ditugaskan sebagai PIC untuk memperbarui dokumen <strong>{{ $documentType }}</strong>.</p>
            <ul>
                <li><strong>Nomor PICA:</strong> {{ $pica->nomor_pica }}</li>
                <li><strong>Judul PICA:</strong> {{ $pica->judul_pica }}</li>
                <li><strong>Part Name:</strong> {{ $pica->part_name }}</li>
                <li><strong>Problem Definition:</strong> {{ $pica->problem_definition }}</li>
            </ul>
            <p>Fitur Edit (Update) untuk dokumen {{ $documentType }} terkait kini telah diaktifkan di sistem untuk Anda.</p>
            <p>Sebagai referensi tambahan, kami melampirkan file PDF dari detail PICA tersebut pada email ini.</p>
            <br>
            <p>Terima kasih,</p>
            <p><strong>Admin Sistem AJIMIS</strong></p>
        </div>
        <div class="footer">
            Email ini dibuat secara otomatis oleh sistem. Mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>

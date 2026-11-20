<!DOCTYPE html>
<html>
<head>
    <title>PFMEA Document Rejected Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #dc3545; margin-bottom: 5px;">Pemberitahuan Revisi Dokumen PFMEA</h2>
        <p style="color: #6c757d; font-size: 14px; margin-top: 0;">Process Failure Mode and Effects Analysis - PT Astra Juoku Indonesia</p>
    </div>

    <div style="background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; margin-bottom: 20px;">
        <p style="margin-top: 0;">Halo, <strong>{{ $recipient->name }}</strong>,</p>
        
        <p>Dokumen PFMEA yang Anda buat telah <strong>ditolak (memerlukan revisi)</strong> oleh <strong>{{ $rejectedBy->name }}</strong>{{ $stepLabel ? ' (' . $stepLabel . ')' : '' }}. Silakan periksa catatan penolakan berikut untuk melakukan perbaikan:</p>
        
        <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 15px; margin: 15px 0; border-radius: 3px;">
            <p style="margin: 0; font-weight: bold; color: #856404; font-size: 13px;">Catatan / Alasan Penolakan:</p>
            <p style="margin: 6px 0 0 0; color: #333; font-size: 14px; white-space: pre-line;">{{ $notes }}</p>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; width: 40%; color: #6c757d;"><strong>Nomor Dokumen</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $pfmea->pfmea_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Subject / Part Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $pfmea->subject }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Customer Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $pfmea->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Model / Year</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $pfmea->model_year }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Revisi</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $pfmea->revision ?: 'No Rev' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6c757d;"><strong>Status Dokumen</strong></td>
                <td style="padding: 8px 0;">
                    <span style="background-color: #dc3545; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                        Rejected / Need Revision
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <p style="margin-bottom: 15px; font-size: 15px;">Klik tombol di bawah ini untuk langsung membuka dan memperbaiki dokumen PFMEA:</p>
        <a href="{{ $directLink }}" style="background-color: #dc3545; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
            Buka &amp; Perbaiki Dokumen PFMEA
        </a>
    </div>

    <hr style="border: 0; border-top: 1px solid #dee2e6; margin: 30px 0;">
    
    <div style="text-align: center; color: #6c757d; font-size: 12px;">
        <p>Pesan otomatis dari Sistem Portal PFMEA/QCPC.</p>
        <p>&copy; {{ date('Y') }} PT Astra Juoku Indonesia. All rights reserved.</p>
    </div>
</body>
</html>

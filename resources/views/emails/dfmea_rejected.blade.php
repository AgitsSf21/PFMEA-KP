<!DOCTYPE html>
<html>
<head>
    <title>DFMEA Document Rejected Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #dc3545; margin-bottom: 5px;">Dokumen DFMEA Memerlukan Revisi</h2>
        <p style="color: #6c757d; font-size: 14px; margin-top: 0;">Design Failure Mode and Effects Analysis - PT Astra Juoku Indonesia</p>
    </div>

    <div style="background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; margin-bottom: 20px;">
        <p style="margin-top: 0;">Halo, <strong>{{ $recipient->name }}</strong>,</p>
        
        <p>Dokumen DFMEA yang Anda ajukan telah <strong>ditolak / memerlukan perbaikan</strong> oleh <strong>{{ $rejectedBy->name }}</strong>.</p>
        
        <div style="background-color: #f8d7da; border-left: 4px solid #dc3545; padding: 12px 15px; margin: 15px 0; border-radius: 3px;">
            <p style="margin: 0; font-weight: bold; color: #842029; font-size: 13px;">Catatan / Alasan Penolakan:</p>
            <p style="margin: 6px 0 0 0; color: #842029; font-size: 14px; font-style: italic;">"{{ $notes }}"</p>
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
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Customer Name</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; color: #6c757d;"><strong>Model</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $dfmea->model }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6c757d;"><strong>Status Dokumen</strong></td>
                <td style="padding: 8px 0;">
                    <span style="background-color: #dc3545; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                        Rejected (Perlu Revisi)
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <p style="margin-bottom: 15px; font-size: 15px;">Silakan klik tombol di bawah ini untuk melihat dan merevisi dokumen:</p>
        <a href="{{ $directLink }}" style="background-color: #dc3545; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
            Buka &amp; Perbaiki Dokumen DFMEA
        </a>
    </div>

    <hr style="border: 0; border-top: 1px solid #dee2e6; margin: 30px 0;">
    
    <div style="text-align: center; color: #6c757d; font-size: 12px;">
        <p>Pesan otomatis dari Sistem Portal DFMEA/PFMEA/QCPC.</p>
        <p>&copy; {{ date('Y') }} PT Astra Juoku Indonesia. All rights reserved.</p>
    </div>
</body>
</html>

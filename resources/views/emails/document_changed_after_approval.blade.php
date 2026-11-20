<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Perubahan Dokumen {{ $portalType }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; line-height: 1.6; color: #1e293b; max-width: 620px; margin: 0 auto; padding: 20px; background-color: #f1f5f9;">

    <div style="background-color: #ffffff; border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        
        {{-- Header Title Bar --}}
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 22px 24px; text-align: center; border-bottom: 4px solid #f59e0b;">
            <h2 style="color: #ffffff; margin: 0 0 6px 0; font-size: 18px; letter-spacing: 0.5px; text-transform: uppercase;">
                PEMBERITAHUAN PERUBAHAN DOKUMEN
            </h2>
            <div style="color: #94a3b8; font-size: 13px; font-weight: 500;">
                PT Astra Juoku Indonesia &bull; Portal Quality &amp; Engineering
            </div>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0; font-size: 15px;">
                Halo, <strong>{{ $recipient->name }}</strong>,
            </p>
            
            <p style="font-size: 14px; color: #334155;">
                Menginformasikan bahwa dokumen <strong>{{ $portalType }}</strong> berikut yang sebelumnya telah <strong>Full Approved</strong>, baru saja mengalami <strong>perubahan / pengeditan data</strong> di dalam sistem:
            </p>

            {{-- Warning / Alert Box --}}
            <div style="background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 12px 16px; margin: 16px 0; border-radius: 4px;">
                <div style="color: #b45309; font-weight: bold; font-size: 13px; margin-bottom: 4px;">
                    &#9888; Status Perubahan Dokumen Full Approved:
                </div>
                <div style="color: #78350f; font-size: 13px;">
                    Dokumen ini telah diedit pada tahap <strong>{{ $changeType }}</strong> oleh <strong>{{ $editor->name }}</strong> pada <strong>{{ now()->format('d M Y H:i:s') }}</strong>.
                    @if($notes)
                        <br><em>Catatan: "{{ $notes }}"</em>
                    @endif
                </div>
            </div>

            {{-- Document Details Table --}}
            <table style="width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 13px;">
                <tr style="background-color: #f8fafc;">
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; width: 38%; color: #64748b; font-weight: 600;">Modul Dokumen</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #0f172a;">{{ $portalType }}</td>
                </tr>
                <tr>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Nomor Dokumen</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #0284c7;">{{ $docNumber }}</td>
                </tr>
                <tr style="background-color: #f8fafc;">
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Part Name / Subject</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $doc->part_name ?? ($doc->subject ?? '-') }}</td>
                </tr>
                <tr>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Part Number</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $doc->part_number ?? '-' }}</td>
                </tr>
                <tr style="background-color: #f8fafc;">
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Model / Platform</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $doc->model ?? ($doc->model_year ?? '-') }}</td>
                </tr>
                <tr>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Customer</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $doc->customer_name ?? '-' }}</td>
                </tr>
                <tr style="background-color: #f8fafc;">
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Revisi Terkini</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 600;">
                        {{ $doc->revision ?: 'No Rev' }}
                        @if(!empty($doc->revision_description))
                            <span style="font-weight: normal; color: #64748b;">({{ $doc->revision_description }})</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Diubah Oleh</td>
                    <td style="padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $editor->name }} ({{ $editor->username }})</td>
                </tr>
            </table>

            {{-- Downstream Alignment Advice --}}
            <div style="background-color: #f0f9ff; border: 1px solid #bae6fd; border-radius: 6px; padding: 14px 16px; margin: 18px 0; font-size: 13px; color: #0369a1;">
                <strong>Himbauan Penyelarasan Dokumen:</strong><br>
                @if($portalType === 'DFMEA')
                    Dokumen DFMEA ini merupakan acuan desain hulu. Mohon tim <strong>PFMEA (PEME / Produksi)</strong> dan <strong>QCPC (Quality Assurance)</strong> segera memeriksa keselarasan analisis proses dan lembar kendali mutu Anda terhadap perubahan terbaru ini.
                @elseif($portalType === 'PFMEA')
                    Dokumen PFMEA ini merupakan acuan proses manufaktur. Mohon tim <strong>QCPC (Quality Assurance)</strong> segera memeriksa keselarasan lembar kendali mutu (QCPC) terhadap perubahan proses terbaru ini.
                @else
                    Lembar kendali mutu QCPC ini telah diperbarui. Mohon tim <strong>PFMEA</strong> dan <strong>DFMEA</strong> meninjau pembaruan parameter kontrol kualitas ini.
                @endif
            </div>

            {{-- Call To Action Button --}}
            <div style="text-align: center; margin: 28px 0 16px 0;">
                <a href="{{ $directLink }}" style="background-color: #0284c7; color: #ffffff; padding: 12px 28px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; display: inline-block; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.3);">
                    Buka Dokumen {{ $portalType }}
                </a>
            </div>

            <p style="font-size: 12px; color: #94a3b8; text-align: center; margin-top: 14px;">
                Jika tombol di atas tidak dapat diklik, salin dan tempel tautan berikut di peramban Anda:<br>
                <a href="{{ $directLink }}" style="color: #0284c7; word-break: break-all;">{{ $directLink }}</a>
            </p>

        </div>

        {{-- Footer --}}
        <div style="background-color: #f8fafc; padding: 14px 20px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 11px; color: #64748b;">
            <p style="margin: 0 0 4px 0;">Email ini dikirim otomatis oleh Sistem Portal DFMEA, PFMEA &amp; QCPC PT Astra Juoku Indonesia.</p>
            <p style="margin: 0;">&copy; {{ date('Y') }} PT Astra Juoku Indonesia. All rights reserved.</p>
        </div>

    </div>

</body>
</html>

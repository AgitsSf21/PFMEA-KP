<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DFMEA Document - {{ $doc->document_number }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 10mm 10mm 12mm 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 7.5pt;
            color: #1e293b;
            line-height: 1.25;
            margin: 0;
            padding: 0;
        }
        .header-title-box {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .header-title-box h1 {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 2px 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .header-title-box .subtitle {
            font-size: 7pt;
            color: #64748b;
            font-weight: bold;
        }

        /* METADATA KOP TABLE */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 7pt;
        }
        .kop-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 6px;
            vertical-align: top;
            background-color: #f8fafc;
        }
        .kop-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            margin-right: 4px;
        }
        .kop-val {
            color: #0f172a;
            font-weight: 600;
        }

        /* DFMEA DATA TABLE */
        .dfmea-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 6.8pt;
            margin-bottom: 8px;
        }
        .dfmea-table th {
            background-color: #e2efda; /* Juoku soft green */
            color: #1e3a1e;
            border: 1px solid #94a3b8;
            padding: 4px 2px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
        }
        .dfmea-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 2px;
            vertical-align: top;
            word-wrap: break-word;
        }
        .dfmea-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-bold {
            font-weight: bold;
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 2px 4px;
            border-radius: 2px;
            font-size: 6pt;
            font-weight: bold;
        }
        .badge-approved {
            background-color: #ecfdf5;
            color: #065f46;
            border: 0.5px solid #a7f3d0;
        }
        .badge-pending {
            background-color: #fffbeb;
            color: #92400e;
            border: 0.5px solid #fde68a;
        }
        .badge-rejected {
            background-color: #fef2f2;
            color: #991b1b;
            border: 0.5px solid #fecaca;
        }

        /* REVISION TABLE */
        .rev-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.4pt;
            margin-bottom: 6px;
        }
        .rev-table th {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 2px 3px;
            text-align: center;
            font-weight: bold;
        }
        .rev-table td {
            border: 1px solid #cbd5e1;
            padding: 2px 3px;
            vertical-align: middle;
        }

        /* SIGNATURES TABLE */
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 7pt;
        }
        .sign-table td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
            vertical-align: top;
            background-color: #f8fafc;
            text-align: center;
        }
        .sign-title {
            font-weight: bold;
            color: #475569;
            margin-bottom: 8px;
            text-align: center;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
            font-size: 6.8pt;
        }
        .sign-name {
            font-weight: bold;
            color: #0f172a;
            text-align: center;
            margin-bottom: 3px;
            font-size: 7.5pt;
        }
        .sign-status {
            text-align: center;
            font-weight: bold;
            font-size: 6pt;
            margin-bottom: 2px;
            letter-spacing: 0.3px;
        }
        .sign-status--approved {
            color: #166534;
        }
        .sign-status--submitted {
            color: #166534;
        }
        .sign-status--rejected {
            color: #dc2626;
        }
        .sign-status--pending {
            color: #d97706;
            font-weight: 600;
        }
        .sign-icon {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 6.5pt;
        }
        .sign-role {
            color: #64748b;
            text-align: center;
            font-size: 6pt;
        }
        .sign-date {
            color: #94a3b8;
            text-align: center;
            font-size: 5.5pt;
            margin-top: 1px;
        }

        /* FOOTER */
        .footer {
            position: fixed;
            bottom: -6mm;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            font-size: 6.5pt;
            color: #94a3b8;
            border-top: 0.5px solid #e2e8f0;
            padding-top: 2px;
        }
    </style>
</head>
<body>

    {{-- HEADER TITLE --}}
    <div class="header-title-box">
        <h1>Potential Failure Mode and Effects Analysis (Design FMEA)</h1>
        <div class="subtitle">AUTOMOTIVE INDUSTRY ACTION GROUP (AIAG) STANDARD FORMAT &bull; PT ASTRA JUOKU INDONESIA</div>
    </div>

    @php
        $docRevLabel = empty($doc->revision) || in_array(strtolower(trim($doc->revision)), ['no rev', 'none', '-', '0', '00'])
            ? 'No Rev'
            : (str_starts_with(strtolower($doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad($doc->revision, 2, '0', STR_PAD_LEFT));
    @endphp

    {{-- METADATA KOP TABLE --}}
    <table class="kop-table">
        <tr>
            <td style="width: 25%;">
                <span class="kop-label">Doc Number:</span>
                <span class="kop-val">{{ $doc->document_number }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Customer:</span>
                <span class="kop-val">{{ $doc->customer_name ?: '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Model / Platform:</span>
                <span class="kop-val">{{ $doc->model ?: '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Revision:</span>
                <span class="kop-val">{{ $docRevLabel }}</span>
                @if($doc->revision_description)
                    <span style="color: #64748b; font-size: 5.5pt;">({{ $doc->revision_description }})</span>
                @endif
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Part Name:</span>
                <span class="kop-val">{{ $doc->part_name ?: '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Part Number:</span>
                <span class="kop-val">{{ $doc->part_number ?: '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Responsible Engineer:</span>
                <span class="kop-val">{{ $doc->responsible_engineer ?: '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Publish Date:</span>
                <span class="kop-val">{{ $doc->publish_date ?: '-' }}</span>
            </td>
        </tr>
    </table>

    {{-- DFMEA DATA TABLE (21 COLUMNS) --}}
    <table class="dfmea-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 2.5%;">No</th>
                <th rowspan="2" style="width: 7.5%;">Part No. / Name / Function</th>
                <th rowspan="2" style="width: 6.5%;">Requirement</th>
                <th rowspan="2" style="width: 6.5%;">Potential Failure Mode</th>
                <th rowspan="2" style="width: 6.5%;">Potential Effect of Failure</th>
                <th rowspan="2" style="width: 2.5%;">Sev</th>
                <th rowspan="2" style="width: 2.8%;">Class</th>
                <th rowspan="2" style="width: 6.5%;">Potential Cause of Failure</th>
                <th rowspan="2" style="width: 2.5%;">Occur</th>
                <th colspan="2" style="width: 13%;">Current Design Control</th>
                <th rowspan="2" style="width: 2.5%;">Det</th>
                <th rowspan="2" style="width: 2.7%;">S x O</th>
                <th rowspan="2" style="width: 2.8%;">RPN</th>
                <th rowspan="2" style="width: 7%;">Recommend Action</th>
                <th rowspan="2" style="width: 6%;">Resp. / Date</th>
                <th colspan="5" style="width: 21.2%;">Action Result</th>
            </tr>
            <tr>
                <th style="width: 6.5%;">Preventive Control</th>
                <th style="width: 6.5%;">Detective Control</th>
                <th style="width: 7%;">Action Taken</th>
                <th style="width: 2.5%;">Occ</th>
                <th style="width: 2.5%;">Det</th>
                <th style="width: 2.7%;">S x O</th>
                <th style="width: 2.8%;">RPN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doc->details as $idx => $detail)
                @php
                    $respDate = trim(($detail->responsibility ?? '') . ' ' . ($detail->target_date ?? ''));
                    $s = is_numeric($detail->severity) ? (float)$detail->severity : null;
                    $o = is_numeric($detail->occurrence) ? (float)$detail->occurrence : null;
                    $d = is_numeric($detail->detection) ? (float)$detail->detection : null;
                    $so = ($s && $o) ? ($s * $o) : '-';
                    $rpn = ($s && $o && $d) ? ($s * $o * $d) : ($detail->rpn ?: '-');

                    $oAfter = is_numeric($detail->occurrence_after) ? (float)$detail->occurrence_after : null;
                    $dAfter = is_numeric($detail->detection_after) ? (float)$detail->detection_after : null;
                    $soAfter = ($s && $oAfter) ? ($s * $oAfter) : '-';
                    $rpnAfter = ($s && $oAfter && $dAfter) ? ($s * $oAfter * $dAfter) : ($detail->rpn_after ?: '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $detail->item_function }}</td>
                    <td>{{ $detail->requirement }}</td>
                    <td>{{ $detail->failure_mode }}</td>
                    <td>{{ $detail->potential_effect }}</td>
                    <td class="text-center text-bold">{{ $detail->severity ?: '-' }}</td>
                    <td class="text-center">{{ $detail->classification ?: '-' }}</td>
                    <td>{{ $detail->potential_cause }}</td>
                    <td class="text-center text-bold">{{ $detail->occurrence ?: '-' }}</td>
                    <td>{{ $detail->current_prevention ?: '-' }}</td>
                    <td>{{ $detail->current_detection ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $detail->detection ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $so }}</td>
                    <td class="text-center text-bold">{{ $rpn }}</td>
                    <td>{{ $detail->recommended_action ?: '-' }}</td>
                    <td>{{ $respDate ?: '-' }}</td>
                    <td>{{ $detail->action_taken ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $detail->occurrence_after ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $detail->detection_after ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $soAfter }}</td>
                    <td class="text-center text-bold">{{ $rpnAfter }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="21" class="text-center" style="padding: 10px; color: #64748b;">
                        <em>Tidak ada rincian data detail DFMEA pada dokumen ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- REVISION HISTORY SECTION --}}
    @if($doc->revisionHistories && $doc->revisionHistories->count() > 0)
        <table class="rev-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 10%;">Revision</th>
                    <th style="width: 18%;">Kategori Revisi</th>
                    <th style="width: 12%;">Tanggal Revisi</th>
                    <th>Uraian / Deskripsi Catatan Revisi</th>
                    <th style="width: 16%;">PIC / Engineer</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doc->revisionHistories as $rIdx => $rItem)
                    <tr>
                        <td class="text-center">{{ $rIdx + 1 }}</td>
                        <td class="text-center text-bold">{{ $rItem->revision ?: 'No Rev' }}</td>
                        <td class="text-center">{{ $rItem->revision_category ?: 'New Release' }}</td>
                        <td class="text-center">{{ $rItem->revision_date ? \Carbon\Carbon::parse($rItem->revision_date)->format('d M Y') : '-' }}</td>
                        <td class="text-center">{{ $rItem->description ?: '-' }}</td>
                        <td class="text-center">{{ $rItem->engineer ?: '-' }}</td>
                        <td class="text-center">{{ $rItem->is_processed ? 'Processed' : 'Pending' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- APPROVAL & SIGNATURE MATRIX --}}
    @php
        $step1App = $doc->approvals->firstWhere('step', 1);
        $step2App = $doc->approvals->firstWhere('step', 2);

        $step1Name = $step1App?->user?->name ?? 'Muhammad Ridwan';
        $step1Status = strtolower($step1App?->status ?? 'pending');
        $step1RawDate = $step1App?->acted_at ?: ($step1App?->updated_at ?: null);
        $step1Date = $step1RawDate ? \Carbon\Carbon::parse($step1RawDate)->format('d M Y') : '-';

        $step2Name = $step2App?->user?->name ?? 'Antony';
        $step2Status = strtolower($step2App?->status ?? 'pending');
        $step2RawDate = $step2App?->acted_at ?: ($step2App?->updated_at ?: null);
        $step2Date = $step2RawDate ? \Carbon\Carbon::parse($step2RawDate)->format('d M Y') : '-';

        $prepName = $doc->responsible_engineer ?: ($doc->creator->name ?? 'PIC Project');
        $prepDate = $doc->publish_date 
            ? \Carbon\Carbon::parse($doc->publish_date)->format('d M Y') 
            : ($doc->created_at ? $doc->created_at->format('d M Y') : date('d M Y'));
    @endphp

    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-title">PREPARED BY (PIC PROJECT)</div>
                <div class="sign-name">{{ $prepName }}</div>
                <div class="sign-status sign-status--submitted"><span class="sign-icon">&#10003;</span> SUBMITTED</div>
                <div class="sign-role">Product Engineering Staff</div>
                <div class="sign-date">{{ $prepDate }}</div>
            </td>
            <td>
                <div class="sign-title">CHECKED BY (STEP 1)</div>
                <div class="sign-name">{{ $step1Name }}</div>
                @if($step1Status === 'approved')
                    <div class="sign-status sign-status--approved"><span class="sign-icon">&#10003;</span> CHECKED</div>
                    <div class="sign-role">Supervisor Product Engineering</div>
                    <div class="sign-date">{{ $step1Date }}</div>
                @elseif($step1Status === 'rejected')
                    <div class="sign-status sign-status--rejected"><span class="sign-icon">&#10007;</span> REJECTED</div>
                    <div class="sign-role">Supervisor Product Engineering</div>
                    <div class="sign-date">{{ $step1Date }}</div>
                @else
                    <div class="sign-status sign-status--pending">PENDING</div>
                    <div class="sign-role">Supervisor Product Engineering</div>
                    <div class="sign-date">-</div>
                @endif
            </td>
            <td>
                <div class="sign-title">APPROVED BY (STEP 2)</div>
                <div class="sign-name">{{ $step2Name }}</div>
                @if($step2Status === 'approved')
                    <div class="sign-status sign-status--approved"><span class="sign-icon">&#10003;</span> APPROVED</div>
                    <div class="sign-role">Dept Head Product Engineering</div>
                    <div class="sign-date">{{ $step2Date }}</div>
                @elseif($step2Status === 'rejected')
                    <div class="sign-status sign-status--rejected"><span class="sign-icon">&#10007;</span> REJECTED</div>
                    <div class="sign-role">Dept Head Product Engineering</div>
                    <div class="sign-date">{{ $step2Date }}</div>
                @else
                    <div class="sign-status sign-status--pending">PENDING</div>
                    <div class="sign-role">Dept Head Product Engineering</div>
                    <div class="sign-date">-</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- FOOTER INFO --}}
    <div class="footer">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; padding: 0; color: #94a3b8;">
                    Doc: {{ $doc->document_number }} &bull; Printed: {{ date('d M Y H:i') }}
                </td>
                <td style="border: none; padding: 0; text-align: right; color: #94a3b8;">
                    PT ASTRA JUOKU INDONESIA &bull; Quality & Engineering Portal
                </td>
            </tr>
        </table>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PICA Document - {{ $pica->nomor_pica }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 7mm 7mm 9mm 7mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 6.5pt;
            color: #1e293b;
            line-height: 1.25;
            margin: 0;
            padding: 0;
        }
        .header-title-box {
            text-align: center;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        .header-title-box h1 {
            font-size: 11pt;
            font-weight: bold;
            color: #0284c7;
            margin: 0 0 2px 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .header-title-box .subtitle {
            font-size: 6.8pt;
            color: #64748b;
            font-weight: bold;
        }

        /* METADATA KOP TABLE */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            font-size: 6.5pt;
        }
        .kop-table td {
            border: 1px solid #cbd5e1;
            padding: 2.5px 5px;
            vertical-align: middle;
            background-color: #f8fafc;
        }
        .kop-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            margin-right: 3px;
        }
        .kop-val {
            color: #0f172a;
            font-weight: 600;
        }

        /* SECTION TITLES */
        .sec-title {
            font-size: 7pt;
            font-weight: bold;
            color: #0369a1;
            background-color: #e0f2fe;
            border: 1px solid #bae6fd;
            padding: 2.5px 6px;
            margin-top: 4px;
            margin-bottom: 3px;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* CONTENT TABLES */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 6pt;
            margin-bottom: 5px;
            table-layout: fixed;
        }
        .data-table th {
            border: 1px solid #94a3b8;
            padding: 2.5px 3px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            background-color: #f1f5f9;
            color: #334155;
            word-wrap: break-word;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 2.5px 3px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }

        /* APPROVAL SIGNATURES TABLE */
        .approval-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.8pt;
            margin-top: 4px;
        }
        .approval-table th {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 2.5px 2px;
            text-align: center;
            font-weight: bold;
        }
        .approval-table td {
            border: 1px solid #cbd5e1;
            padding: 3.5px 3px;
            text-align: center;
            vertical-align: middle;
        }
        .sign-icon {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 6pt;
        }

        .footer-note {
            font-size: 5.5pt;
            color: #94a3b8;
            margin-top: 4px;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- TITLE -->
    <div class="header-title-box">
        <h1>PRODUCT IDENTIFICATION &amp; CORRECTIVE ACTION (PICA)</h1>
        <div class="subtitle">Quality Claim &amp; Corrective Action Report &bull; PT Astra Juoku Indonesia</div>
    </div>

    <!-- METADATA KOP TABLE -->
    <table class="kop-table">
        <tr>
            <td style="width: 25%;">
                <span class="kop-label">Nomor PICA:</span>
                <span class="kop-val">{{ $pica->nomor_pica }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Customer:</span>
                <span class="kop-val">{{ $pica->customer ?? '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Part Name:</span>
                <span class="kop-val">{{ $pica->part_name ?? '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Part Number:</span>
                <span class="kop-val">{{ $pica->part_number ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Judul Masalah:</span>
                <span class="kop-val">{{ $pica->judul_pica }}</span>
            </td>
            <td>
                <span class="kop-label">Model / Platform:</span>
                <span class="kop-val">{{ $pica->model ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Category / Sheet:</span>
                <span class="kop-val">{{ $pica->sheet ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Qty Defect:</span>
                <span class="kop-val">{{ $pica->qty_defect ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Vehicle Class:</span>
                <span class="kop-val">{{ $pica->location ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Class Problem:</span>
                <span class="kop-val">{{ $pica->class_problem ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Status Claim:</span>
                <span class="kop-val">{{ ucfirst($pica->status_claim ?? 'Open') }}</span>
            </td>
            <td>
                <span class="kop-label">Status Approval:</span>
                <span class="kop-val" style="color: #0284c7; text-transform: uppercase;">{{ $pica->approval_status ?? 'Pending' }}</span>
            </td>
        </tr>
    </table>

    <!-- PROBLEM DEFINITION & ROOT CAUSE -->
    <div class="sec-title">1. Problem Definition &amp; Root Cause</div>
    <table class="data-table">
        <tr>
            <th style="width: 20%; text-align: left;">Problem Definition</th>
            <td style="width: 80%;">{{ $pica->problem_definition ?: '-' }}</td>
        </tr>
        <tr>
            <th style="text-align: left;">Root Cause Analysis</th>
            <td>{{ $pica->root_cause ?: '-' }}</td>
        </tr>
    </table>

    <!-- 5 WHY ANALYSIS -->
    <div class="sec-title">2. Problem Analysis (5 Why)</div>
    @php
        $whyOccursList = $pica->details ? $pica->details->where('type', 'why_occurs') : ($pica->whyOccurs ?? collect());
        $whyFlowOutList = $pica->details ? $pica->details->where('type', 'why_flow_out') : ($pica->whyFlowOut ?? collect());
    @endphp

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 14%;">Type / Scope</th>
                <th style="width: 14%;">Category</th>
                <th style="width: 14.4%;">Why 1</th>
                <th style="width: 14.4%;">Why 2</th>
                <th style="width: 14.4%;">Why 3</th>
                <th style="width: 14.4%;">Why 4</th>
                <th style="width: 14.4%;">Why 5</th>
            </tr>
        </thead>
        <tbody>
            @if($whyOccursList && $whyOccursList->count() > 0)
                @foreach($whyOccursList as $wo)
                    <tr>
                        <td class="text-bold text-center" style="color: #b45309;">Why Occurs</td>
                        <td class="text-center">{{ $wo->category ?: '-' }}</td>
                        <td>{{ $wo->why1 ?: '-' }}</td>
                        <td>{{ $wo->why2 ?: '-' }}</td>
                        <td>{{ $wo->why3 ?: '-' }}</td>
                        <td>{{ $wo->why4 ?: '-' }}</td>
                        <td>{{ $wo->why5 ?: '-' }}</td>
                    </tr>
                @endforeach
            @endif

            @if($whyFlowOutList && $whyFlowOutList->count() > 0)
                @foreach($whyFlowOutList as $wf)
                    <tr>
                        <td class="text-bold text-center" style="color: #0369a1;">Why Flow Out</td>
                        <td class="text-center">{{ $wf->category ?: '-' }}</td>
                        <td>{{ $wf->why1 ?: '-' }}</td>
                        <td>{{ $wf->why2 ?: '-' }}</td>
                        <td>{{ $wf->why3 ?: '-' }}</td>
                        <td>{{ $wf->why4 ?: '-' }}</td>
                        <td>{{ $wf->why5 ?: '-' }}</td>
                    </tr>
                @endforeach
            @endif

            @if((!$whyOccursList || $whyOccursList->count() == 0) && (!$whyFlowOutList || $whyFlowOutList->count() == 0))
                <tr>
                    <td colspan="7" class="text-center" style="color: #64748b;">Tidak ada data 5 Why Analysis yang tercatat.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- COUNTERMEASURES TABLE -->
    <div class="sec-title">3. Countermeasure Plan &amp; Progress</div>
    @php
        $cmOccurs = $pica->details ? $pica->details->where('type', 'countermeasure_occurs') : ($pica->countermeasureOccurs ?? collect());
        $cmFlow   = $pica->details ? $pica->details->where('type', 'countermeasure_flow_out') : ($pica->countermeasureFlowOut ?? collect());
        $allCm    = $cmOccurs->concat($cmFlow);
    @endphp

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">Type</th>
                <th>Countermeasure Description</th>
                <th style="width: 14%;">PIC</th>
                <th style="width: 11%;">Due Date</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 11%;">PIC Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allCm as $cIdx => $cm)
                <tr>
                    <td class="text-center">{{ $cIdx + 1 }}</td>
                    <td class="text-center text-bold">{{ $cm->type === 'countermeasure_occurs' ? 'Why Occurs' : 'Why Flow Out' }}</td>
                    <td>{{ $cm->description ?: '-' }}</td>
                    <td class="text-center">{{ $cm->pic ?: '-' }}</td>
                    <td class="text-center">{{ $cm->due_date ?: '-' }}</td>
                    <td class="text-center">{{ $cm->status ?: 'Open' }}</td>
                    <td class="text-center">{{ $cm->admin_action ?: 'Pending' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: #64748b;">Tidak ada data countermeasure yang tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TEMPORARY & PERMANENT ACTIONS -->
    <div class="sec-title">4. Action &amp; Notes</div>
    <table class="data-table">
        <tr>
            <th style="width: 20%; text-align: left;">Countermeasure</th>
            <td style="width: 80%;">{{ $pica->permanent_action ?: '-' }}</td>
        </tr>
        <tr>
            <th style="text-align: left;">Corrective Action</th>
            <td>{{ $pica->corrective_action ?: '-' }}</td>
        </tr>
        <tr>
            <th style="text-align: left;">Documents to Update</th>
            <td>
                @php
                    $docs = $pica->document_type;
                    if (is_string($docs) && str_starts_with(trim($docs), '[')) {
                        $parsed = json_decode($docs, true);
                        if (is_array($parsed)) $docs = $parsed;
                    }
                    if (is_string($docs)) {
                        $docs = explode(',', str_replace(['"', '[', ']', '\\'], '', $docs));
                    }
                    $docsList = is_array($docs) ? implode(', ', array_filter(array_map('trim', $docs))) : ($docs ?: '-');
                @endphp
                {{ $docsList ?: '-' }}
            </td>
        </tr>
        <tr>
            <th style="text-align: left;">Equipment to Improve</th>
            <td>
                @php
                    $equips = $pica->equipment_to_improve;
                    if (is_string($equips) && str_starts_with(trim($equips), '[')) {
                        $parsedEquip = json_decode($equips, true);
                        if (is_array($parsedEquip)) $equips = $parsedEquip;
                    }
                    if (is_string($equips)) {
                        $equips = explode(',', str_replace(['"', '[', ']', '\\'], '', $equips));
                    }
                    $equipsList = is_array($equips) ? implode(', ', array_filter(array_map('trim', $equips))) : ($equips ?: '-');
                @endphp
                {{ $equipsList ?: '-' }}
            </td>
        </tr>
        <tr>
            <th style="text-align: left;">Notes Entity / Reviewer</th>
            <td>{{ $pica->notes_entity ?: ($pica->notes_reviewer ?: '-') }}</td>
        </tr>
    </table>

    <!-- APPROVAL SIGNATURES TABLE (4 COLUMNS) -->
    @php
        $step1 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 1) ?: $pica->claimApprovals->firstWhere('step', 1)) : null;
        $step2 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 2) ?: $pica->claimApprovals->firstWhere('step', 2)) : null;
        $step3 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 3) ?: $pica->claimApprovals->firstWhere('step', 3)) : null;

        $creatorName = 'Kurniawan Sandi';
        $u1Name = $step1 && $step1->user ? $step1->user->name : 'Maulana Ahve Yunas';
        $u2Name = $step2 && $step2->user ? $step2->user->name : 'Teguh Nur Tolib';
        $u3Name = $step3 && $step3->user ? $step3->user->name : 'Agung Budiyanto';

        $s1Status = $step1 && $step1->status ? strtoupper($step1->status) : 'PENDING';
        $s2Status = $step2 && $step2->status ? strtoupper($step2->status) : 'PENDING';
        $s3Status = $step3 && $step3->status ? strtoupper($step3->status) : 'PENDING';

        $s1Date = $step1 && $step1->acted_at ? $step1->acted_at->format('d M Y H:i') : '-';
        $s2Date = $step2 && $step2->acted_at ? $step2->acted_at->format('d M Y H:i') : '-';
        $s3Date = $step3 && $step3->acted_at ? $step3->acted_at->format('d M Y H:i') : '-';
    @endphp

    <table class="approval-table">
        <thead>
            <tr>
                <th style="width: 25%;">Prepared By (Creator)</th>
                <th style="width: 25%;">Checked By (Step 1)</th>
                <th style="width: 25%;">Approved By (Step 2)</th>
                <th style="width: 25%;">Final Approved By (Step 3)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <!-- PREPARED BY -->
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt;">{{ $creatorName }}</div>
                    <div style="color: #64748b; font-size: 5pt;">QA Claim Section</div>
                    <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10003;</span> SUBMITTED</div>
                    <div style="font-size: 4.8pt; color: #94a3b8;">{{ $pica->created_at ? $pica->created_at->format('d M Y H:i') : '-' }}</div>
                </td>

                <!-- CHECKED BY (MAULANA AHVE Y) -->
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt;">{{ $u1Name }}</div>
                    <div style="color: #64748b; font-size: 5pt;">Section Head QA</div>
                    @if($step1 && $step1->status === 'approved')
                        <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10003;</span> CHECKED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s1Date }}</div>
                    @elseif($step1 && $step1->status === 'rejected')
                        <div style="margin-top: 2px; color: #dc2626; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s1Date }}</div>
                    @else
                        <div style="margin-top: 2px; color: #d97706; font-size: 5.5pt; font-weight: 600;">PENDING</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">-</div>
                    @endif
                </td>

                <!-- APPROVED BY (TEGUH NUR TOLIB) -->
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt;">{{ $u2Name }}</div>
                    <div style="color: #64748b; font-size: 5pt;">Supervisor QA / QC</div>
                    @if($step2 && $step2->status === 'approved')
                        <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10003;</span> APPROVED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s2Date }}</div>
                    @elseif($step2 && $step2->status === 'rejected')
                        <div style="margin-top: 2px; color: #dc2626; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s2Date }}</div>
                    @else
                        <div style="margin-top: 2px; color: #d97706; font-size: 5.5pt; font-weight: 600;">PENDING</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">-</div>
                    @endif
                </td>

                <!-- FINAL APPROVED BY (AGUNG BUDIYANTO) -->
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt;">{{ $u3Name }}</div>
                    <div style="color: #64748b; font-size: 5pt;">Dept Head Quality Assurance</div>
                    @if($step3 && $step3->status === 'approved')
                        <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10003;</span> APPROVED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s3Date }}</div>
                    @elseif($step3 && $step3->status === 'rejected')
                        <div style="margin-top: 2px; color: #dc2626; font-weight: bold; font-size: 5.5pt;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">{{ $s3Date }}</div>
                    @else
                        <div style="margin-top: 2px; color: #d97706; font-size: 5.5pt; font-weight: 600;">PENDING</div>
                        <div style="font-size: 4.8pt; color: #94a3b8;">-</div>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen dicetak otomatis dari PT Astra Juoku Indonesia Portal &bull; {{ date('d F Y H:i:s') }}
    </div>

</body>
</html>

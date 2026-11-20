<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PFMEA Document - {{ $doc->pfmea_number }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 8mm 8mm 10mm 8mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 6.5pt;
            color: #1e293b;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }
        .header-title-box {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        .header-title-box h1 {
            font-size: 11pt;
            font-weight: bold;
            color: #1e3a8a;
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
            margin-bottom: 6px;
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

        /* PFMEA DATA TABLE */
        .pfmea-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.8pt;
            margin-bottom: 6px;
            table-layout: fixed;
        }
        .pfmea-table th {
            border: 1px solid #94a3b8;
            padding: 3px 1px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            word-wrap: break-word;
        }
        .pfmea-table td {
            border: 1px solid #cbd5e1;
            padding: 2.5px 1.5px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .pfmea-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* TIER 1 HEADER COLORS */
        .th-ci { background-color: #e2e8f0; color: #334155; }
        .th-struct { background-color: #dbeafe; color: #1e40af; }
        .th-func { background-color: #ede9fe; color: #5b21b6; }
        .th-fail { background-color: #fee2e2; color: #991b1b; }
        .th-risk { background-color: #fef3c7; color: #92400e; }
        .th-opt { background-color: #d1fae5; color: #065f46; }
        .th-sub { background-color: #f1f5f9; color: #334155; font-size: 5.2pt; }

        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 1px 4px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 5.5pt;
        }
        .badge-h { background-color: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        .badge-m { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-l { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }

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

        /* APPROVAL SIGNATURES TABLE */
        .approval-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.2pt;
            margin-top: 4px;
        }
        .approval-table th {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 2px 1px;
            text-align: center;
            font-weight: bold;
            font-size: 5.2pt;
        }
        .approval-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 2px;
            text-align: center;
            vertical-align: middle;
        }
        .approval-table td div {
            text-align: center;
        }
        .sign-icon {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 5.5pt;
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
        <h1>PROCESS FAILURE MODE AND EFFECTS ANALYSIS (PFMEA)</h1>
        <div class="subtitle">AIAG &amp; VDA 1st Edition Standard — PT Astra Juoku Indonesia</div>
    </div>

    <!-- KOP METADATA TABLE -->
    <table class="kop-table">
        <tr>
            <td style="width: 33%;">
                <span class="kop-label">Company Name:</span>
                <span class="kop-val">{{ $doc->company_name ?? '-' }}</span>
            </td>
            <td style="width: 34%;">
                <span class="kop-label">Subject:</span>
                <span class="kop-val">{{ $doc->subject ?? '-' }}</span>
            </td>
            <td style="width: 33%;">
                <span class="kop-label">PFMEA No:</span>
                <span class="kop-val">{{ $doc->pfmea_number ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Plant Location:</span>
                <span class="kop-val">{{ $doc->plant_location ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">PFMEA Start Date:</span>
                <span class="kop-val">{{ $doc->pfmea_start ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Process Responsibility:</span>
                <span class="kop-val">{{ $doc->process_responsibility ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Customer Name:</span>
                <span class="kop-val">{{ $doc->customer_name ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">PFMEA Rev Date:</span>
                <span class="kop-val">{{ $doc->pfmea_revision ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Confidentiality Level:</span>
                <span class="kop-val">{{ $doc->confidentiality_level ?? 'Public' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Model Year / Platform:</span>
                <span class="kop-val">{{ $doc->model_year ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Cross Functional Team:</span>
                <span class="kop-val">{{ $doc->cross_functional ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Revision No:</span>
                <span class="kop-val">{{ $doc->revision ?: 'No Rev' }}</span>
                @if($doc->revision_description)
                    <span style="color: #64748b; font-size: 5.8pt;">({{ $doc->revision_description }})</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- PFMEA 31-COLUMN DATA TABLE -->
    <table class="pfmea-table">
        <thead>
            <!-- TIER 1: SECTION HEADERS -->
            <tr>
                <th class="th-ci" style="width: 3.2%;">No</th>
                <th class="th-struct" colspan="3" style="width: 11.5%;">Structure Analysis (Step 2)</th>
                <th class="th-func" colspan="3" style="width: 13.5%;">Function Analysis (Step 3)</th>
                <th class="th-fail" colspan="3" style="width: 13.5%;">Failure Analysis (Step 4)</th>
                <th class="th-risk" colspan="8" style="width: 26.5%;">Risk Analysis (Step 5)</th>
                <th class="th-opt" colspan="13" style="width: 31.8%;">Optimization (Step 6)</th>
            </tr>
            <!-- TIER 2: COLUMN DETAILS -->
            <tr class="th-sub">
                <!-- Row Number -->
                <th style="width: 3.2%;">No</th>
                
                <!-- Structure Analysis -->
                <th style="width: 4.0%;">1. Process Item</th>
                <th style="width: 4.0%;">2. Process Step</th>
                <th style="width: 3.5%;">3. Work Element</th>
                
                <!-- Function Analysis -->
                <th style="width: 4.5%;">1. Function Process</th>
                <th style="width: 4.5%;">2. Function Product</th>
                <th style="width: 4.5%;">3. Function Work</th>
                
                <!-- Failure Analysis -->
                <th style="width: 4.5%;">1. Failure Mode</th>
                <th style="width: 4.5%;">2. Failure Effect</th>
                <th style="width: 1.7%;">S</th>
                
                <!-- Risk Analysis -->
                <th style="width: 4.5%;">3. Failure Cause</th>
                <th style="width: 4.5%;">Current Prevention</th>
                <th style="width: 1.7%;">O</th>
                <th style="width: 4.5%;">Current Detection</th>
                <th style="width: 1.7%;">D</th>
                <th style="width: 1.8%;">AP</th>
                <th style="width: 1.8%;">Special</th>
                <th style="width: 1.7%;">Rank</th>
                
                <!-- Optimization -->
                <th style="width: 4.2%;">Prevention Action</th>
                <th style="width: 4.2%;">Detection Action</th>
                <th style="width: 3.5%;">Responsible</th>
                <th style="width: 2.8%;">Target</th>
                <th style="width: 2.3%;">Status</th>
                <th style="width: 3.5%;">Action Taken</th>
                <th style="width: 2.8%;">Date</th>
                <th style="width: 1.6%;">S'</th>
                <th style="width: 1.6%;">O'</th>
                <th style="width: 1.6%;">D'</th>
                <th style="width: 1.7%;">Sp</th>
                <th style="width: 1.8%;">Opt AP</th>
                <th style="width: 3.2%;">Remark</th>
            </tr>
        </thead>
        <tbody>
            @php
                $rowCount = max($doc->processes->count(), $doc->failures->count());
            @endphp

            @if($rowCount > 0)
                @for($i = 0; $i < $rowCount; $i++)
                    @php
                        $p = $doc->processes[$i] ?? null;
                        $f = $doc->failures[$i] ?? null;
                    @endphp
                    <tr>
                        <!-- Row Number -->
                        <td class="text-center">{{ $i + 1 }}</td>

                        <!-- Structure Analysis -->
                        <td>{{ $p?->process_item ?? '-' }}</td>
                        <td>{{ $p?->process_step ?? '-' }}</td>
                        <td>{{ $p?->process_work ?? '-' }}</td>

                        <!-- Function Analysis -->
                        <td>{{ $p?->function_of_process ?? '-' }}</td>
                        <td>{{ $p?->function_of_product ?? '-' }}</td>
                        <td>{{ $p?->function_of_work ?? '-' }}</td>

                        <!-- Failure Analysis -->
                        <td>{{ $f?->failure_mode ?? '-' }}</td>
                        <td>{{ $f?->failure_effect ?? '-' }}</td>
                        <td class="text-center text-bold">{{ $f?->severity ?? '-' }}</td>

                        <!-- Risk Analysis -->
                        <td>{{ $f?->failure_cause ?? '-' }}</td>
                        <td>{{ $f?->current_prevention ?? '-' }}</td>
                        <td class="text-center">{{ $f?->occurrence ?? '-' }}</td>
                        <td>{{ $f?->current_detection ?? '-' }}</td>
                        <td class="text-center">{{ $f?->detection ?? '-' }}</td>
                        <td class="text-center">
                            @if(!empty($f?->pfmea_ap))
                                <span class="badge badge-{{ strtolower($f->pfmea_ap) }}">{{ strtoupper($f->pfmea_ap) }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">{{ $f?->special_characteristics ?? '-' }}</td>
                        <td class="text-center">{{ $f?->pfmea_rank ?? '-' }}</td>

                        <!-- Optimization -->
                        <td>{{ $f?->prevention_action ?? '-' }}</td>
                        <td>{{ $f?->detection_action ?? '-' }}</td>
                        <td>{{ $f?->responsible_person ?? '-' }}</td>
                        <td class="text-center">{{ (!empty($f?->target_completion)) ? date('d/m/y', strtotime($f->target_completion)) : '-' }}</td>
                        <td class="text-center">{{ $f?->status ?? '-' }}</td>
                        <td>{{ $f?->action_taken ?? '-' }}</td>
                        <td class="text-center">{{ (!empty($f?->completion_date)) ? date('d/m/y', strtotime($f->completion_date)) : '-' }}</td>
                        <td class="text-center text-bold">{{ $f?->new_severity ?? '-' }}</td>
                        <td class="text-center">{{ $f?->new_occurrence ?? '-' }}</td>
                        <td class="text-center">{{ $f?->new_detection ?? '-' }}</td>
                        <td class="text-center">{{ $f?->sp_product ?? '-' }}</td>
                        <td class="text-center">
                            @if(!empty($f?->pfmea_ap_optimization))
                                <span class="badge badge-{{ strtolower($f->pfmea_ap_optimization) }}">{{ strtoupper($f->pfmea_ap_optimization) }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $f?->remark ?? '-' }}</td>
                    </tr>
                @endfor
            @else
                <tr>
                    <td colspan="31" class="text-center" style="padding: 12px; color: #94a3b8;">
                        Tidak ada data analisis PFMEA yang tersimpan.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- REVISION HISTORY SECTION -->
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

    <!-- APPROVAL WORKFLOW SIGNATURES (7-COLUMN CFT) -->
    @php
        $approvals = $doc->pfmeaApprovals;
        $step1 = $approvals->where('step', 1)->first();
        $step2 = $approvals->where('step', 2)->first();
        $step3 = $approvals->where('step', 3)->first();
        $step4 = $approvals->where('step', 4)->first();
        $step5 = $approvals->where('step', 5)->first();
        $step6 = $approvals->where('step', 6)->first();

        $stepsData = [
            1 => ['title' => 'Check (Step 1)', 'dept' => 'PEME', 'default' => 'Dedy Sukma Saputra', 'stepObj' => $step1, 'action' => 'CHECKED'],
            2 => ['title' => 'Review (Step 2)', 'dept' => 'Produksi', 'default' => 'Jakaria', 'stepObj' => $step2, 'action' => 'REVIEWED'],
            3 => ['title' => 'Review (Step 3)', 'dept' => 'PPIC', 'default' => 'Riky Sutriadi Putra', 'stepObj' => $step3, 'action' => 'REVIEWED'],
            4 => ['title' => 'Review (Step 4)', 'dept' => 'Quality Assurance', 'default' => 'Teguh Nur Tolib', 'stepObj' => $step4, 'action' => 'REVIEWED'],
            5 => ['title' => 'Review (Step 5)', 'dept' => 'Product Eng.', 'default' => 'Ridwan Syarif', 'stepObj' => $step5, 'action' => 'REVIEWED'],
            6 => ['title' => 'Approval (Step 6)', 'dept' => 'Dept Head PEME', 'default' => 'Irfina Febianti', 'stepObj' => $step6, 'action' => 'APPROVED'],
        ];
    @endphp
    <table class="approval-table">
        <thead>
            <tr>
                <th style="width: 14.3%; text-align: center;">Prepared By (Creator)</th>
                @foreach($stepsData as $sNum => $sInfo)
                    <th style="width: 14.28%; text-align: center;">{{ $sInfo['title'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">
                    <div style="font-weight: bold; color: #0f172a; font-size: 5.5pt; text-align: center;">{{ $doc->process_responsibility ?? ($doc->creator->name ?? 'Hadiid Putra Lokananta') }}</div>
                    <div style="color: #64748b; font-size: 4.8pt; text-align: center;">Production Engineering</div>
                    <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5pt; text-align: center;"><span class="sign-icon">&#10003;</span> SUBMITTED</div>
                    <div style="font-size: 4.5pt; color: #94a3b8; text-align: center;">{{ $doc->created_at ? $doc->created_at->format('d M Y H:i') : '-' }}</div>
                </td>
                @foreach($stepsData as $sNum => $sInfo)
                    @php
                        $st = $sInfo['stepObj'];
                        $uName = $st?->user?->name ?? $sInfo['default'];
                    @endphp
                    <td>
                        <div style="font-weight: bold; color: #0f172a; font-size: 5.5pt;">{{ $uName }}</div>
                        <div style="color: #64748b; font-size: 4.8pt;">{{ $sInfo['dept'] }}</div>
                        @if($st && $st->status === 'approved')
                            <div style="margin-top: 2px; color: #166534; font-weight: bold; font-size: 5pt;"><span class="sign-icon">&#10003;</span> {{ $sInfo['action'] ?? 'APPROVED' }}</div>
                            <div style="font-size: 4.5pt; color: #94a3b8;">{{ $st->updated_at ? $st->updated_at->format('d M Y H:i') : '' }}</div>
                        @elseif($st && $st->status === 'rejected')
                            <div style="margin-top: 2px; color: #dc2626; font-weight: bold; font-size: 5pt;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                            <div style="font-size: 4.5pt; color: #94a3b8;">{{ $st->updated_at ? $st->updated_at->format('d M Y H:i') : '' }}</div>
                        @else
                            <div style="margin-top: 2px; color: #d97706; font-size: 5pt; font-weight: 600;">PENDING</div>
                            <div style="font-size: 4.5pt; color: #94a3b8;">-</div>
                        @endif
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen dicetak otomatis dari PT Astra Juoku Indonesia Portal &bull; {{ date('d F Y H:i:s') }}
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta charset="UTF-8">
    <title>QCPC Document - {{ $doc->document_number }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 7mm 7mm 9mm 7mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, "DejaVu Sans", Arial, sans-serif;
            font-size: 6.5pt;
            color: #1e293b;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }
        .header-title-box {
            text-align: center;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        .header-title-box h1 {
            font-size: 11pt;
            font-weight: bold;
            color: #0f766e;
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

        /* QCPC DATA TABLE */
        .qcpc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.3pt;
            line-height: 1.1;
            margin-bottom: 4px;
            table-layout: fixed;
        }
        .qcpc-table th {
            border: 1px solid #94a3b8;
            padding: 2px 1px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            word-wrap: break-word;
        }
        .qcpc-table td {
            border: 1px solid #cbd5e1;
            padding: 1.5px 2px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .qcpc-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .qcpc-table tr.qcpc-proc-start td {
            border-top: 1.5px solid #475569 !important;
        }
        .qcpc-table td.no-b-bottom {
            border-bottom: 1px solid transparent !important;
        }
        .qcpc-table td.qcpc-sub-empty {
            border-top: 1px solid transparent !important;
            border-bottom: 1px solid transparent !important;
            background-color: #ffffff !important;
        }
        .qcpc-table td.qcpc-sub-last {
            border-top: 1px solid transparent !important;
            background-color: #ffffff !important;
        }
        /* Continuous Flow Column: remove horizontal row borders that cut through the flow line */
        .qcpc-table td.qcpc-flow-cell,
        .qcpc-table tr.qcpc-proc-start td.qcpc-flow-cell,
        .qcpc-table tr.qcpc-proc-sub td.qcpc-flow-cell {
            border-top: 1px solid transparent !important;
            border-bottom: 1px solid transparent !important;
            background-color: #ffffff !important;
        }
        .qcpc-table tr.qcpc-row-first td.qcpc-flow-cell {
            border-top: 1px solid #94a3b8 !important;
        }
        .qcpc-table tr.qcpc-row-last td.qcpc-flow-cell {
            border-bottom: 1px solid #94a3b8 !important;
        }

        /* HEADER COLORS */
        .th-main { background-color: #e2e8f0; color: #1e293b; }
        .th-cp { background-color: #dbeafe; color: #1e40af; }
        .th-ci { background-color: #ccfbf1; color: #0f766e; }

        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }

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
            font-size: 5.5pt;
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
            padding: 4px 3px;
            text-align: center;
            vertical-align: middle;
        }
        .approval-table td div {
            text-align: center;
        }
        .sign-icon {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 6pt;
        }
        .qcpc-flow-symbol {
            font-family: "DejaVu Sans", sans-serif !important;
            font-size: 6.5pt;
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
        <h1>QUALITY CONTROL PROCESS CHART (QCPC)</h1>
        <div class="subtitle">Standard Quality Control Sheet &bull; PT Astra Juoku Indonesia</div>
    </div>

    <!-- METADATA KOP TABLE -->
    <table class="kop-table">
        <tr>
            <td style="width: 25%;">
                <span class="kop-label">Doc No:</span>
                <span class="kop-val">{{ $doc->document_number ?? '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Customer:</span>
                <span class="kop-val">{{ $doc->customer_name ?? '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Part Name:</span>
                <span class="kop-val">{{ $doc->part_name ?? '-' }}</span>
            </td>
            <td style="width: 25%;">
                <span class="kop-label">Part No:</span>
                <span class="kop-val">{{ $doc->part_number ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="kop-label">Publish Date:</span>
                <span class="kop-val">{{ $doc->publish_date ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Model / Platform:</span>
                <span class="kop-val">{{ $doc->model ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Line:</span>
                <span class="kop-val">{{ $doc->line ?? '-' }}</span>
            </td>
            <td>
                <span class="kop-label">Revision:</span>
                <span class="kop-val">{{ $doc->revision ?: 'No Rev' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <span class="kop-label">Status Dokumen:</span>
                <span class="kop-val" style="color: #0f766e; text-transform: uppercase;">{{ $doc->approval_status ?? $doc->status ?? 'Draft' }}</span>
                @if($doc->revision_description)
                    &nbsp;|&nbsp;<span class="kop-label">Catatan Revisi:</span>
                    <span class="kop-val">{{ $doc->revision_description }}</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- QCPC ANALYSIS 17-COLUMNS DATA TABLE -->
    <table class="qcpc-table">
        <thead>
            <tr>
                <th colspan="7" class="th-main" style="width: 42%;">PROCESS &amp; CONDITION ANALYSIS</th>
                <th colspan="3" class="th-cp" style="width: 22.5%;">CONTROL POINT</th>
                <th colspan="5" class="th-ci" style="width: 23.5%;">CONTROL INSTRUMENT</th>
                <th colspan="2" class="th-main" style="width: 12%;">RECORD &amp; IMPROVEMENT</th>
            </tr>
            <tr>
                <th class="th-main" style="width: 5%;">PROCESS FLOW</th>
                <th class="th-main" style="width: 7.5%;">PROCESS NAME</th>
                <th class="th-main" style="width: 3.5%;">RANK</th>
                <th class="th-main" style="width: 7.5%;">BEST CONDITION</th>
                <th class="th-main" style="width: 5%;">SOURCE</th>
                <th class="th-main" style="width: 7.5%;">FAILURE MODE</th>
                <th class="th-main" style="width: 6%;">FACILITY</th>
                <th class="th-cp" style="width: 7.5%;">EQUIPMENT</th>
                <th class="th-cp" style="width: 7.5%;">PARAMETER CHECK</th>
                <th class="th-cp" style="width: 7.5%;">STANDARD</th>
                <th class="th-ci" style="width: 5.5%;">TOOLS</th>
                <th class="th-ci" style="width: 4.5%;">METHOD</th>
                <th class="th-ci" style="width: 4.5%;">PIC</th>
                <th class="th-ci" style="width: 4.5%;">FREQUENCY</th>
                <th class="th-ci" style="width: 4.5%;">DOCUMENT</th>
                <th class="th-main" style="width: 6%;">RECORDING PROCESS</th>
                <th class="th-main" style="width: 6%;">IMPROVEMENT PROCESS</th>
            </tr>
        </thead>
        <tbody>
            @php
                $detailsCol = $doc->details ?? collect();
                $procSpans = [];
                $condSpans = [];
                $sourceSpans = [];
                $totalRows = count($detailsCol);

                if ($totalRows > 0) {
                    $pIdx = 0;
                    while ($pIdx < $totalRows) {
                        $pName = trim((string)($detailsCol[$pIdx]->process_name ?? ''));
                        $pStart = $pIdx;
                        
                        // Collect process-level attributes for forward-filling
                        $pFlow = trim((string)($detailsCol[$pIdx]->process_flow ?? ''));
                        $pRank = trim((string)($detailsCol[$pIdx]->rank ?? ''));
                        $pFacility = trim((string)($detailsCol[$pIdx]->facility ?? ''));
                        $pEquipment = trim((string)($detailsCol[$pIdx]->equipment ?? ''));

                        while ($pIdx < $totalRows && trim((string)($detailsCol[$pIdx]->process_name ?? '')) === $pName) {
                            if ($pFlow === '' && trim((string)($detailsCol[$pIdx]->process_flow ?? '')) !== '') {
                                $pFlow = trim((string)($detailsCol[$pIdx]->process_flow ?? ''));
                            }
                            if ($pRank === '' && trim((string)($detailsCol[$pIdx]->rank ?? '')) !== '') {
                                $pRank = trim((string)($detailsCol[$pIdx]->rank ?? ''));
                            }
                            if ($pFacility === '' && trim((string)($detailsCol[$pIdx]->facility ?? '')) !== '') {
                                $pFacility = trim((string)($detailsCol[$pIdx]->facility ?? ''));
                            }
                            if ($pEquipment === '' && trim((string)($detailsCol[$pIdx]->equipment ?? '')) !== '') {
                                $pEquipment = trim((string)($detailsCol[$pIdx]->equipment ?? ''));
                            }
                            $pIdx++;
                        }
                        $pSpan = $pIdx - $pStart;
                        for ($k = $pStart; $k < $pIdx; $k++) {
                            $procSpans[$k] = [
                                'is_first'  => ($k === $pStart),
                                'is_last'   => ($k === $pIdx - 1),
                                'span'      => $pSpan,
                                'flow'      => $pFlow,
                                'rank'      => $pRank,
                                'facility'  => $pFacility,
                                'equipment' => $pEquipment,
                            ];
                        }

                        // Sub-group for best_condition + failure_mode inside this process block
                        $cIdx = $pStart;
                        while ($cIdx < $pIdx) {
                            $cCond = trim((string)($detailsCol[$cIdx]->best_condition ?? ''));
                            $cSource = trim((string)($detailsCol[$cIdx]->source ?? ''));
                            $cFm = trim((string)($detailsCol[$cIdx]->failure_mode ?? ''));
                            $cStart = $cIdx;
                            while (
                                $cIdx < $pIdx &&
                                trim((string)($detailsCol[$cIdx]->best_condition ?? '')) === $cCond &&
                                trim((string)($detailsCol[$cIdx]->failure_mode ?? '')) === $cFm
                            ) {
                                if ($cSource === '' && trim((string)($detailsCol[$cIdx]->source ?? '')) !== '') {
                                    $cSource = trim((string)($detailsCol[$cIdx]->source ?? ''));
                                }
                                $cIdx++;
                            }
                            $cSpan = $cIdx - $cStart;
                            for ($k = $cStart; $k < $cIdx; $k++) {
                                $condSpans[$k] = [
                                    'is_first' => ($k === $cStart),
                                    'is_last'  => ($k === $cIdx - 1),
                                    'span'     => $cSpan,
                                    'cond'     => $cCond,
                                    'source'   => $cSource,
                                    'fm'       => $cFm,
                                ];
                            }
                        }

                        // Sub-group for source inside this process block
                        $sIdx = $pStart;
                        while ($sIdx < $pIdx) {
                            $sVal = trim((string)($detailsCol[$sIdx]->source ?? ''));
                            $sStart = $sIdx;
                            while ($sIdx < $pIdx && trim((string)($detailsCol[$sIdx]->source ?? '')) === $sVal) {
                                $sIdx++;
                            }
                            $sSpan = $sIdx - $sStart;
                            for ($k = $sStart; $k < $sIdx; $k++) {
                                $sourceSpans[$k] = [
                                    'is_first' => ($k === $sStart),
                                    'is_last'  => ($k === $sIdx - 1),
                                    'span'     => $sSpan,
                                    'source'   => $sVal,
                                ];
                            }
                        }
                    }
                }
            @endphp

            @forelse($detailsCol as $idx => $detail)
                @php
                    $pInfo = $procSpans[$idx] ?? ['is_first' => true, 'is_last' => true, 'span' => 1, 'flow' => '', 'rank' => '', 'facility' => '', 'equipment' => ''];
                    $cInfo = $condSpans[$idx] ?? ['is_first' => true, 'is_last' => true, 'span' => 1, 'cond' => '', 'source' => '', 'fm' => ''];
                    
                    $displayFlow = ($detail->process_flow ?? null) ?: ($pInfo['flow'] ?: '-');
                    $displayRank = ($detail->rank ?? null) ?: ($pInfo['rank'] ?: '-');
                    $displayCond = ($detail->best_condition ?? null) ?: ($cInfo['cond'] ?: '-');
                    $displaySource = ($detail->source ?? null) ?: ($cInfo['source'] ?: '-');
                    $displayFm = ($detail->failure_mode ?? null) ?: ($cInfo['fm'] ?: '-');
                    $displayFacility = ($detail->facility ?? null) ?: ($pInfo['facility'] ?: '-');
                    $displayEquipment = ($detail->equipment ?? null) ?: ($pInfo['equipment'] ?: '-');

                    $pCellClass = $pInfo['is_first'] ? ($pInfo['is_last'] ? '' : 'no-b-bottom') : ($pInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');
                    $cCellClass = $cInfo['is_first'] ? ($cInfo['is_last'] ? '' : 'no-b-bottom') : ($cInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');

                    $isFirstOverall = ($idx === 0);
                    $isLastOverall = ($idx === $totalRows - 1);
                    $maxChars = max(
                        strlen($detail->parameter_check ?? ''),
                        strlen($detail->standard ?? ''),
                        strlen($detail->failure_mode ?? ''),
                        strlen($detail->best_condition ?? ''),
                        strlen($detail->tools ?? ''),
                        strlen($detail->recording_process ?? ''),
                        strlen($detail->improvement_process ?? '')
                    );
                    $linesCount = max(1, (int)ceil($maxChars / 25));
                    $estRowH = max(28, $linesCount * 14 + 8);
                @endphp
                <tr class="{{ $pInfo['is_first'] ? 'qcpc-proc-start' : 'qcpc-proc-sub' }} {{ $isFirstOverall ? 'qcpc-row-first' : '' }} {{ $isLastOverall ? 'qcpc-row-last' : '' }}">
                    <!-- Process Flow -->
                    <td class="text-center qcpc-flow-cell {{ $pCellClass }}" style="padding: 0 !important; vertical-align: middle; width: 45px;">
                        {!! App\Http\Controllers\Qcpc\QcpcExportController::renderPdfFlowSvg($displayFlow, $pInfo['is_first'], $isFirstOverall, $isLastOverall, $estRowH) !!}
                    </td>
                    <!-- Process Name -->
                    <td class="{{ $pCellClass }}">
                        @if($pInfo['is_first'])
                            <span class="text-bold" style="color: #0f172a;">{{ $detail->process_name ?? '-' }}</span>
                        @endif
                    </td>
                    <!-- Rank -->
                    <td class="text-center {{ $pCellClass }}">
                        @if($pInfo['is_first'])
                            <span class="text-bold">{{ $displayRank }}</span>
                        @endif
                    </td>

                    <!-- Best Condition -->
                    <td class="{{ $cCellClass }}">
                        @if($cInfo['is_first'])
                            <span style="font-weight: 600; color: #1e293b;">{{ $displayCond }}</span>
                        @endif
                    </td>
                    <!-- Source -->
                    @php
                        $sInfo = $sourceSpans[$idx] ?? ['is_first' => true, 'is_last' => true, 'span' => 1, 'source' => ''];
                        $sCellClass = $sInfo['is_first'] ? ($sInfo['is_last'] ? '' : 'no-b-bottom') : ($sInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');
                    @endphp
                    <td class="text-center {{ $sCellClass }}">
                        @if($sInfo['is_first'])
                            <span>{{ $displaySource }}</span>
                        @endif
                    </td>
                    <!-- Failure Mode -->
                    <td class="{{ $cCellClass }}">
                        @if($cInfo['is_first'])
                            <span style="color: #334155;">{{ $displayFm }}</span>
                        @endif
                    </td>

                    <!-- Facility -->
                    <td class="{{ $pCellClass }}">
                        @if($pInfo['is_first'])
                            <span>{{ $displayFacility }}</span>
                        @endif
                    </td>
                    <!-- Equipment -->
                    <td class="{{ $pCellClass }}">
                        @if($pInfo['is_first'])
                            <span>{{ $displayEquipment }}</span>
                        @endif
                    </td>

                    <!-- Parameter Check & Standard (Per Row) -->
                    <td style="font-weight: 500;">{{ $detail->parameter_check ?? '-' }}</td>
                    <td>{{ $detail->standard ?? '-' }}</td>

                    <!-- Control Instrument (Per Row) -->
                    <td>{{ $detail->tools ?? '-' }}</td>
                    <td class="text-center">{{ $detail->method ?? '-' }}</td>
                    <td class="text-center">{{ $detail->pic ?? '-' }}</td>
                    <td class="text-center">{{ $detail->frequency ?? '-' }}</td>
                    <td class="text-center">{{ $detail->document ?? '-' }}</td>

                    <!-- Recording & Improvement (Per Row) -->
                    <td>{{ $detail->recording_process ?? '-' }}</td>
                    <td>{{ $detail->improvement_process ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="17" class="text-center" style="padding: 10px; color: #64748b;">
                        Tidak ada data analisis QCPC yang tersedia.
                    </td>
                </tr>
            @endforelse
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

    <!-- APPROVAL SIGNATURES TABLE (3 COLUMNS) -->
    @php
        $step1 = $doc->approvals ? $doc->approvals->firstWhere('step', 1) : null;
        $step2 = $doc->approvals ? $doc->approvals->firstWhere('step', 2) : null;
        $creatorName = $doc->creator->name ?? 'Ghradika Asmara';
    @endphp
    <table class="approval-table">
        <thead>
            <tr>
                <th style="width: 33.33%; text-align: center;">Prepared By (Creator)</th>
                <th style="width: 33.33%; text-align: center;">Checked By (Step 1)</th>
                <th style="width: 33.34%; text-align: center;">Approved By (Step 2 - Final)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <!-- PREPARED BY -->
                <td style="text-align: center;">
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt; text-align: center;">{{ $creatorName }}</div>
                    <div style="color: #64748b; font-size: 5pt; text-align: center;">Production Engineering</div>
                    <div style="margin-top: 3px; color: #166534; font-weight: bold; font-size: 5.5pt; text-align: center;"><span class="sign-icon">&#10003;</span> SUBMITTED</div>
                    <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">{{ $doc->created_at ? $doc->created_at->format('d M Y H:i') : '-' }}</div>
                </td>

                <!-- CHECKED BY (TEGUH NUR TOLIB) -->
                @php
                    $u1Name = $step1 && $step1->user ? $step1->user->name : 'Teguh Nur Tolib';
                @endphp
                <td style="text-align: center;">
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt; text-align: center;">{{ $u1Name }}</div>
                    <div style="color: #64748b; font-size: 5pt; text-align: center;">Supervisor QA / QC</div>
                    @if($step1 && $step1->status === 'approved')
                        <div style="margin-top: 3px; color: #166534; font-weight: bold; font-size: 5.5pt; text-align: center;"><span class="sign-icon">&#10003;</span> CHECKED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">{{ $step1->acted_at ? $step1->acted_at->format('d M Y H:i') : ($step1->updated_at ? $step1->updated_at->format('d M Y H:i') : '') }}</div>
                    @elseif($step1 && $step1->status === 'rejected')
                        <div style="margin-top: 3px; color: #dc2626; font-weight: bold; font-size: 5.5pt; text-align: center;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">{{ $step1->acted_at ? $step1->acted_at->format('d M Y H:i') : ($step1->updated_at ? $step1->updated_at->format('d M Y H:i') : '') }}</div>
                    @else
                        <div style="margin-top: 3px; color: #d97706; font-size: 5.5pt; font-weight: 600; text-align: center;">PENDING</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">-</div>
                    @endif
                </td>

                <!-- APPROVED BY (AGUNG BUDIYANTO) -->
                @php
                    $u2Name = $step2 && $step2->user ? $step2->user->name : 'Agung Budiyanto';
                @endphp
                <td style="text-align: center;">
                    <div style="font-weight: bold; color: #0f172a; font-size: 6pt; text-align: center;">{{ $u2Name }}</div>
                    <div style="color: #64748b; font-size: 5pt; text-align: center;">Dept Head Quality Assurance</div>
                    @if($step2 && $step2->status === 'approved')
                        <div style="margin-top: 3px; color: #166534; font-weight: bold; font-size: 5.5pt; text-align: center;"><span class="sign-icon">&#10003;</span> APPROVED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">{{ $step2->acted_at ? $step2->acted_at->format('d M Y H:i') : ($step2->updated_at ? $step2->updated_at->format('d M Y H:i') : '') }}</div>
                    @elseif($step2 && $step2->status === 'rejected')
                        <div style="margin-top: 3px; color: #dc2626; font-weight: bold; font-size: 5.5pt; text-align: center;"><span class="sign-icon">&#10007;</span> REJECTED</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">{{ $step2->acted_at ? $step2->acted_at->format('d M Y H:i') : ($step2->updated_at ? $step2->updated_at->format('d M Y H:i') : '') }}</div>
                    @else
                        <div style="margin-top: 3px; color: #d97706; font-size: 5.5pt; font-weight: 600; text-align: center;">PENDING</div>
                        <div style="font-size: 4.8pt; color: #94a3b8; text-align: center;">-</div>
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

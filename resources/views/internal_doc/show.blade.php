@extends('layouts.app-master')

@section('title', 'Detail IK - ' . $doc->document_number)

@section('content')

<style>
    /* Styling Format Dokumen Asli Resmi PT Astra Juoku Indonesia */
    .ik-page-sheet {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 30px 36px;
        margin-bottom: 24px;
        font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif;
        color: #0f172a;
    }
    .ik-header-table {
        width: 100%;
        border-collapse: collapse;
        border: 2px solid #000000;
        margin-bottom: 18px;
    }
    .ik-header-table td, .ik-header-table th {
        border: 1px solid #000000;
        padding: 5px 8px;
        vertical-align: middle;
        font-size: 12px;
    }
    .ik-section-title {
        font-size: 13.5px;
        font-weight: bold;
        color: #000000;
        margin-top: 18px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .ik-bordered-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000000;
        margin-bottom: 16px;
        font-size: 12px;
    }
    .ik-bordered-table th {
        border: 1px solid #000000;
        background-color: #f1f5f9;
        padding: 6px 8px;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    .ik-bordered-table td {
        border: 1px solid #000000;
        padding: 6px 8px;
        vertical-align: top;
    }
    .btn-back-sidebar {
        background-color: #2f4050 !important;
        border: 1px solid #2f4050 !important;
        color: #ffffff !important;
        transition: all 0.2s ease;
    }
    .btn-back-sidebar:hover {
        background-color: #24303c !important;
        border-color: #24303c !important;
        color: #ffffff !important;
    }

    /* QMS Industrial Flowchart Styles (Monochrome / Formal Company Standard) */
    /* QMS Industrial Flowchart Styles (Exact Monochrome Replica - PT Astra Juoku Indonesia) */
    .qms-flow-terminator {
        display: inline-block;
        border: 1.5px solid #000000;
        background-color: #ffffff;
        color: #000000;
        font-weight: bold;
        font-size: 11px;
        padding: 4px 22px;
        border-radius: 14px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        position: relative;
        z-index: 3;
    }
    .qms-flow-box {
        background-color: #ffffff;
        border: 1.5px solid #000000;
        border-radius: 1px;
        padding: 8px 10px;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
        color: #000000;
        line-height: 1.35;
        width: 180px;
        max-width: 180px;
        margin: 6px auto;
        position: relative;
        z-index: 3;
    }
    .qms-flow-diamond-box {
        position: relative;
        z-index: 3;
        width: 180px;
        height: 60px;
        margin: 6px auto;
    }
    .flow-mode-diagram td.ik-flow-col {
        border-top: none !important;
        border-bottom: none !important;
        border-left: 1px solid #000000 !important;
        border-right: 1px solid #000000 !important;
        vertical-align: middle !important;
        padding: 10px 14px !important;
        background-color: #ffffff !important;
        text-align: center !important;
        position: relative;
    }
    .flow-mode-diagram tbody tr:first-child td.ik-flow-col {
        border-top: 1px solid #000000 !important;
    }
    .flow-mode-diagram tbody tr:last-child td.ik-flow-col {
        border-bottom: 1px solid #000000 !important;
    }
    .flow-mode-text td.ik-flow-col {
        border-top: 1px solid #000000 !important;
        border-bottom: 1px solid #000000 !important;
        border-left: 1px solid #000000 !important;
        border-right: 1px solid #000000 !important;
        vertical-align: middle !important;
        padding: 10px 14px !important;
    }
    .flow-mode-text .flow-diagram-view {
        display: none !important;
    }
    .flow-mode-text .flow-text-view {
        display: block !important;
    }
    .flow-mode-diagram .flow-diagram-view {
        display: block !important;
    }
    .flow-mode-diagram .flow-text-view {
        display: none !important;
    }
    .flow-toggle-btn.active {
        background-color: #1e293b !important;
        color: #ffffff !important;
        border-color: #1e293b !important;
    }
</style>

<div class="container-fluid py-2">

    <!-- Top Action Toolbar -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <a href="{{ route('internal-doc.ik.index') }}" class="btn btn-back-sidebar btn-sm fw-semibold" style="border-radius: 6px; padding: 6px 14px; font-size: 12.5px;">
                <i class="fa fa-arrow-left mr-1 me-1"></i> Back
            </a>
            <h5 class="fw-bold mb-0 text-primary ms-2 me-2" style="font-size: 16px;">
                <i class="fa fa-file-text-o mr-1 me-1"></i> Instruksi Kerja (IK) Detail
            </h5>
            <span class="badge font-monospace" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 7px 12px; border-radius: 6px; font-size: 13px;">
                {{ $doc->document_number }}
            </span>
        </div>

        <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('internal-doc.ik.edit', $doc) }}" class="btn btn-warning btn-sm fw-semibold shadow-sm text-dark" style="border-radius: 6px; padding: 6px 14px; font-size: 12.5px;">
                <i class="fa fa-pencil mr-1 me-1"></i> Edit Dokumen
            </a>
            <a href="{{ route('internal-doc.ik.download', $doc) }}" class="btn btn-success btn-sm fw-semibold shadow-sm" style="background-color: #10b981; border-color: #10b981; border-radius: 6px; padding: 6px 14px; font-size: 12.5px;">
                <i class="fa fa-file-excel-o mr-1 me-1"></i> Download Excel
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert" style="border-radius: 8px;">
            <span>{{ session('success') }}</span>
            <button type="button" class="close btn-close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- LEMBAR DOKUMEN: HALAMAN 1 (PAGE 1) - IDENTITAS & KEBIJAKAN POKOK          -->
    <!-- ========================================================================= -->
    <div id="sectionPage1" class="ik-page-sheet">

        <!-- KOP DOKUMEN RESMI PT ASTRA JUOKU INDONESIA (PAGE 1) -->
        <table class="ik-header-table">
            <tr>
                <td rowspan="4" style="width: 22%; text-align: center; padding: 8px;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #1e293b; line-height: 1.3;">
                        PT. Astra Juoku Indonesia
                    </div>
                    <small class="text-muted" style="font-size: 9.5px; display: block; margin-top: 3px;">Automotive Lighting System</small>
                </td>
                <td rowspan="2" style="width: 36%; text-align: center; font-weight: bold; font-size: 15px; letter-spacing: 0.5px; background-color: #ffffff;">
                    INSTRUKSI KERJA
                </td>
                <td style="width: 13%; font-weight: 600;">Doc No.</td>
                <td style="width: 17%; font-family: monospace; font-weight: bold;">{{ $doc->document_number }}</td>
                <td style="width: 12%; text-align: center; font-weight: bold; background-color: #f8fafc;">Disetujui</td>
                <td style="width: 12%; text-align: center; font-weight: bold; background-color: #f8fafc;">Diperiksa</td>
                <td style="width: 12%; text-align: center; font-weight: bold; background-color: #f8fafc;">Disiapkan</td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Date</td>
                <td>{{ $doc->effective_date ? $doc->effective_date->format('d-M-y') : '30-Apr-26' }}</td>
                <td rowspan="2" style="text-align: center; vertical-align: middle; height: 38px;">
                    <span class="text-success fw-bold" style="font-size: 11px;"><i class="fa fa-check-circle"></i> Approved</span>
                </td>
                <td rowspan="2" style="text-align: center; vertical-align: middle;">
                    <span class="text-success fw-bold" style="font-size: 11px;"><i class="fa fa-check-circle"></i> Checked</span>
                </td>
                <td rowspan="2" style="text-align: center; vertical-align: middle;">
                    <span class="text-primary fw-bold" style="font-size: 11px;"><i class="fa fa-pencil"></i> Prepared</span>
                </td>
            </tr>
            <tr>
                <td rowspan="2" style="text-align: center; font-weight: bold; font-size: 14px; text-transform: uppercase;">
                    {{ $doc->title }}
                </td>
                <td style="font-weight: 600;">Revision No.</td>
                <td style="font-weight: bold;">{{ $doc->revision ?: '01' }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Process Name</td>
                <td>{{ $doc->process_name ?: 'Support Process' }}</td>
                <td style="text-align: center; font-weight: 600; font-size: 11px;">{{ $doc->approved_by ?: 'Dept Head' }}</td>
                <td style="text-align: center; font-weight: 600; font-size: 11px;">{{ $doc->checked_by ?: 'QMS' }}</td>
                <td style="text-align: center; font-weight: 600; font-size: 11px;">{{ $doc->prepared_by ?: 'Process Owner' }}</td>
            </tr>
        </table>

        <!-- A. TUJUAN (PURPOSE) -->
        <div class="ik-section-title">A. TUJUAN (PURPOSE)</div>
        <div style="padding-left: 12px; font-size: 12px; line-height: 1.7; margin-bottom: 16px;">
            1. {{ $doc->purpose ?: '-' }}
        </div>

        <!-- B. RUANG LINGKUP (SCOPE) -->
        <div class="ik-section-title">B. RUANG LINGKUP (SCOPE)</div>
        <div style="padding-left: 12px; font-size: 12px; line-height: 1.7; margin-bottom: 16px;">
            @php
                $scopes = explode("\n", $doc->scope ?? '');
            @endphp
            @foreach($scopes as $sLine)
                @if(trim($sLine))
                    <div>{{ trim($sLine) }}</div>
                @endif
            @endforeach
        </div>

        <!-- C. ISTILAH DAN DEFINISI -->
        <div class="ik-section-title">C. ISTILAH DAN DEFINISI</div>
        <div style="padding-left: 12px; font-size: 12px; line-height: 1.7; margin-bottom: 16px;">
            @forelse($doc->definitions ?? [] as $dIdx => $def)
                <div style="display: flex; margin-bottom: 6px; align-items: baseline;">
                    <div style="width: 25px; flex-shrink: 0;">{{ $dIdx + 1 }}.</div>
                    <div style="width: 190px; font-weight: bold; flex-shrink: 0; color: #1e293b;">{{ $def['term'] }}</div>
                    <div style="width: 15px; text-align: center; flex-shrink: 0;">:</div>
                    <div style="flex-grow: 1;">{{ $def['definition'] }}</div>
                </div>
            @empty
                <div class="text-muted">-</div>
            @endforelse
        </div>

        <!-- D. DOKUMEN REFERENSI -->
        <div class="ik-section-title">D. DOKUMEN REFERENSI</div>
        <table class="ik-bordered-table">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Nama Dokumen</th>
                    <th style="width: 200px;">Nomor Dokumen</th>
                    <th style="width: 240px;">Persyaratan IATF 16949: 2016</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doc->reference_documents ?? [] as $rIdx => $ref)
                    <tr>
                        <td style="text-align: center;">{{ $rIdx + 1 }}</td>
                        <td>{{ $ref['name'] ?? '-' }}</td>
                        <td style="text-align: center; font-family: monospace;">{{ $ref['number'] ?? '-' }}</td>
                        <td style="text-align: center;">{{ $ref['standard'] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-2 text-muted">Tidak ada dokumen referensi.</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- E. CATATAN RIWAYAT PERUBAHAN -->
        <div class="ik-section-title d-flex justify-content-between align-items-center">
            <span><i class="fa fa-history mr-1 me-1 text-muted"></i> E. CATATAN RIWAYAT PERUBAHAN</span>
            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 fw-semibold" style="font-size: 11px;" data-toggle="modal" data-target="#addIkRevModal" data-bs-toggle="modal" data-bs-target="#addIkRevModal">
                <i class="fa fa-plus mr-1"></i> Tambah Catatan Revisi
            </button>
        </div>
        <table class="ik-bordered-table">
            <thead>
                <tr style="background-color: #f8fafc; font-size: 12px;">
                    <th style="width: 50px; text-align: center;">NO</th>
                    <th style="width: 140px; text-align: center;">TANGGAL</th>
                    <th style="width: 110px; text-align: center;">REVISI</th>
                    <th style="text-align: left; padding-left: 12px;">DETAIL PERUBAHAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doc->change_history ?? [] as $hIdx => $hist)
                    @php
                        $rRaw = trim((string)($hist['revision'] ?? '00'));
                        $rFormatted = str_starts_with(strtolower($rRaw), 'rev') ? $rRaw : 'Rev ' . str_pad($rRaw, 2, '0', STR_PAD_LEFT);
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 500; color: #64748b;">{{ $hIdx + 1 }}</td>
                        <td style="text-align: center; color: #334155;">{{ $hist['date'] ?? '-' }}</td>
                        <td style="text-align: center;">
                            <span class="badge" style="background-color: #475569; color: #ffffff; font-weight: 600; font-size: 11px; padding: 4px 10px; border-radius: 4px; letter-spacing: 0.3px;">
                                {{ $rFormatted }}
                            </span>
                        </td>
                        <td style="padding-left: 12px; color: #1e293b;">{{ $hist['details'] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-2 text-muted">Belum ada catatan riwayat perubahan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-end text-muted mt-2" style="font-size: 11px;">
            Halaman 1 dari 2
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- LEMBAR DOKUMEN: HALAMAN 2 (PAGE 2) - ALUR PROSES OPERASIONAL (3 KOLOM)    -->
    <!-- ========================================================================= -->
    <div id="sectionPage2" class="ik-page-sheet">

        <!-- KOP DOKUMEN RESMI PT ASTRA JUOKU INDONESIA (PAGE 2) -->
        <table class="ik-header-table">
            <tr>
                <td rowspan="4" style="width: 22%; text-align: center; padding: 8px;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #1e293b; line-height: 1.3;">
                        PT. Astra Juoku Indonesia
                    </div>
                    <small class="text-muted" style="font-size: 9.5px; display: block; margin-top: 3px;">Automotive Lighting System</small>
                </td>
                <td rowspan="2" style="width: 48%; text-align: center; font-weight: bold; font-size: 15px; letter-spacing: 0.5px;">
                    INSTRUKSI KERJA
                </td>
                <td style="width: 13%; font-weight: 600;">Doc No.</td>
                <td style="width: 17%; font-family: monospace; font-weight: bold;">{{ $doc->document_number }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Date</td>
                <td>{{ $doc->effective_date ? $doc->effective_date->format('d-M-y') : '30-Apr-26' }}</td>
            </tr>
            <tr>
                <td rowspan="2" style="text-align: center; font-weight: bold; font-size: 14px; text-transform: uppercase;">
                    {{ $doc->title }}
                </td>
                <td style="font-weight: 600;">Revision No.</td>
                <td style="font-weight: bold;">{{ $doc->revision ?: '01' }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Process Name</td>
                <td>{{ $doc->process_name ?: 'Support Process' }}</td>
            </tr>
        </table>

        <!-- ALUR PROSES & RINCIAN LANGKAH KERJA + TOGGLE MODE -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="margin-top: 14px; gap: 10px;">
            <div class="ik-section-title mb-0" style="margin-top: 0;">ALUR PROSES &amp; RINCIAN LANGKAH KERJA</div>
            <div class="btn-group btn-group-sm shadow-sm" role="group" aria-label="Mode Tampilan Alur">
                <button type="button" class="btn btn-outline-secondary btn-sm py-1 px-3 fw-semibold flow-toggle-btn active" id="btnModeDiagram" onclick="switchFlowMode('diagram')">
                    <i class="fa fa-sitemap mr-1 me-1"></i> Diagram Visual (Resmi)
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm py-1 px-3 fw-semibold flow-toggle-btn" id="btnModeText" onclick="switchFlowMode('text')">
                    <i class="fa fa-align-left mr-1 me-1"></i> Teks Sederhana
                </button>
            </div>
        </div>

        <!-- WRAPPER DIAGRAM ALUR DENGAN SVG OVERLAY PERSIS FOTO KEDUA -->
        <div style="position: relative;" id="flowchartWrapper">
            <!-- Dynamic SVG Overlay Layer for Flowchart Connectors -->
            <svg id="qmsFlowSvgOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 2;">
                <defs>
                    <marker id="qms-arrow" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="6" markerHeight="6" orient="auto">
                        <path d="M 0 1.5 L 8 5 L 0 8.5 z" fill="#000000" />
                    </marker>
                </defs>
                <g id="qmsFlowSvgPaths"></g>
            </svg>

            <!-- TABEL 3 KOLOM ASLI: KEGIATAN (ALUR PROSES) | DOKUMEN TERKAIT | URAIAN -->
            <table class="ik-bordered-table flow-mode-diagram" id="ikFlowTable">
                <thead>
                    <tr style="background-color: #f1f5f9; font-size: 12.5px;">
                        <th style="width: 32%; text-align: center; padding: 10px;">Kegiatan (Alur Proses)</th>
                        <th style="width: 25%; text-align: center; padding: 10px;">Dokumen Terkait</th>
                        <th style="width: 43%; text-align: center; padding: 10px;">Uraian</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $steps = $doc->steps ?? [];
                    @endphp

                    @forelse($steps as $idx => $step)
                        @php
                            $sNum = $step['step_number'] ?? ($idx + 1);
                            $isDec = !empty($step['is_decision']);
                        @endphp
                        <tr>
                            <!-- KOLOM 1: KEGIATAN (ALUR PROSES) -->
                            <td class="ik-flow-col">
                                
                                <!-- MODE 1: DIAGRAM VISUAL (PERSIS FOTO KEDUA RESMI QMS ASTRA JUOKU) -->
                                <div class="flow-diagram-view text-center">
                                    
                                    {{-- Simbol Mulai di atas Step 1 --}}
                                    @if($idx === 0)
                                        <div style="margin-bottom: 22px;">
                                            <span class="qms-flow-terminator" id="flow-node-start">MULAI</span>
                                        </div>
                                    @endif

                                    @php
                                        $displayTitle = !preg_match('/^\d+\./', trim($step['title'] ?? '')) ? ($sNum . '. ' . ($step['title'] ?? '')) : ($step['title'] ?? '');
                                    @endphp

                                    {{-- Bentuk Diamond Belah Ketupat jika Keputusan, Kotak Persegi jika Proses Biasa --}}
                                    @if($isDec)
                                        <div id="flow-node-step-{{ $sNum }}" class="qms-flow-diamond-box">
                                            <svg viewBox="0 0 180 60" style="width: 180px; height: 60px; display: block; overflow: visible;">
                                                <polygon points="90,2 178,30 90,58 2,30" fill="#ffffff" stroke="#000000" stroke-width="1.5" />
                                                <foreignObject x="22" y="8" width="136" height="44">
                                                    <div xmlns="http://www.w3.org/1999/xhtml" style="display: flex; align-items: center; justify-content: center; height: 100%; text-align: center; font-size: 10.5px; font-weight: bold; line-height: 1.2; color: #000000; font-family: Arial, sans-serif;">
                                                        {{ $displayTitle }}
                                                    </div>
                                                </foreignObject>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="qms-flow-box" id="flow-node-step-{{ $sNum }}">
                                            {{ $displayTitle }}
                                        </div>
                                    @endif

                                    {{-- Simbol Selesai di bawah langkah terakhir --}}
                                    @if($idx === count($steps) - 1)
                                        <div style="margin-top: 22px;">
                                            <span class="qms-flow-terminator" id="flow-node-end">Selesai</span>
                                        </div>
                                    @endif

                                </div>

                                <!-- MODE 2: TEKS SEDERHANA -->
                                <div class="flow-text-view" style="font-size: 12.5px; line-height: 1.6; color: #1e293b; padding: 2px 4px; text-align: left;">
                                    <div style="font-weight: 600;">
                                        @if(!preg_match('/^\d+\./', trim($step['title'] ?? '')))
                                            {{ $sNum }}. {{ $step['title'] ?? '-' }}
                                        @else
                                            {{ $step['title'] ?? '-' }}
                                        @endif
                                    </div>
                                </div>

                            </td>

                        <!-- KOLOM 2: DOKUMEN TERKAIT -->
                        <td style="vertical-align: middle; padding: 10px 12px; font-size: 11.5px; line-height: 1.6;">
                            @if(!empty($step['related_documents']) && $step['related_documents'] !== '-')
                                @php
                                    $docItems = explode(',', $step['related_documents']);
                                @endphp
                                @foreach($docItems as $dItem)
                                    <div style="margin-bottom: 4px; display: flex; align-items: baseline;">
                                        <span class="text-primary me-2 mr-2" style="font-size: 10px;">▪</span>
                                        <span style="font-weight: 600; color: #1e293b;">{{ trim($dItem) }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-muted">-</div>
                            @endif
                        </td>

                        <!-- KOLOM 3: URAIAN PROSEDUR & PIC -->
                        <td style="vertical-align: middle; padding: 10px 12px; font-size: 12px; line-height: 1.6;">
                            <div style="color: #334155; margin-bottom: 8px;">
                                <strong>{{ $sNum }}.</strong> {{ $step['description'] ?: '-' }}
                            </div>
                            @if(!empty($step['pic']))
                                <div style="font-size: 11.5px; font-weight: bold; color: #1d4ed8; background-color: #eff6ff; display: inline-block; padding: 2px 8px; border-radius: 4px; border: 1px solid #bfdbfe;">
                                    <i class="fa fa-user mr-1 me-1"></i> PIC: {{ $step['pic'] }}
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">Belum ada data langkah alur kerja.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>
        </div> <!-- end flowchartWrapper -->

        <div class="text-end text-muted mt-2" style="font-size: 11px;">
            Halaman 2 dari 2
        </div>

    </div>

    <!-- Bottom Action Toolbar -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mt-2 mb-4" style="gap: 12px;">
        <div>
            <a href="{{ route('internal-doc.ik.index') }}" class="btn btn-back-sidebar px-4 py-2 fw-semibold" style="border-radius: 6px;">
                <i class="fa fa-arrow-left mr-1 me-1"></i> Kembali ke Daftar IK
            </a>
        </div>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('internal-doc.ik.edit', $doc) }}" class="btn btn-warning px-4 py-2 fw-semibold text-dark shadow-sm" style="border-radius: 6px;">
                <i class="fa fa-pencil mr-1 me-1"></i> Edit Dokumen
            </a>
            <a href="{{ route('internal-doc.ik.download', $doc) }}" class="btn btn-success px-4 py-2 fw-semibold shadow-sm" style="background-color: #10b981; border-color: #10b981; border-radius: 6px;">
                <i class="fa fa-file-excel-o mr-1 me-1"></i> Download File Excel Asli
            </a>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH CATATAN REVISI IK (STANDAR TECHNICAL DOCUMENT) -->
@php
    $curDigits = (int) preg_replace('/[^0-9]/', '', (string)$doc->revision);
    $nextRev = 'Rev ' . str_pad((string)($curDigits + 1), 2, '0', STR_PAD_LEFT);
@endphp
<div class="modal fade text-start" id="addIkRevModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('internal-doc.ik.revision.store', $doc) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white py-2 px-3">
                    <h6 class="modal-title fw-bold" style="font-size: 14px;">
                        <i class="fa fa-plus-circle me-1 mr-1"></i> Tambah Catatan Riwayat Revisi
                    </h6>
                    <button type="button" class="close btn-close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3 px-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 12px;">Nomor Revisi Baru <span class="text-danger">*</span></label>
                        <input type="text" name="revision" class="form-control form-control-sm font-monospace fw-bold" value="{{ $nextRev }}" placeholder="Contoh: Rev 02 atau 02" required>
                        <small class="text-muted" style="font-size: 10.5px;">Revisi saat ini: Rev {{ $doc->revision ?: '01' }}</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 12px;">Tanggal Revisi Berlaku <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold" style="font-size: 12px;">Uraian / Detail Perubahan <span class="text-danger">*</span></label>
                        <textarea name="details" class="form-control form-control-sm" rows="3" placeholder="Contoh: Pembaruan alur proses penarikan dokumen obsolete dan penyesuaian approval Dept Head..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold"><i class="fa fa-save mr-1 me-1"></i> Simpan Catatan Revisi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchFlowMode(mode) {
        const table = document.getElementById('ikFlowTable');
        const btnDiag = document.getElementById('btnModeDiagram');
        const btnText = document.getElementById('btnModeText');

        if (!table) return;

        $('.flow-toggle-btn').removeClass('active');

        if (mode === 'diagram') {
            table.classList.remove('flow-mode-text');
            table.classList.add('flow-mode-diagram');
            if (btnDiag) btnDiag.classList.add('active');
            localStorage.setItem('ik_flow_mode', 'diagram');
            setTimeout(drawFlowchartConnections, 50);
        } else {
            table.classList.remove('flow-mode-diagram');
            table.classList.add('flow-mode-text');
            if (btnText) btnText.classList.add('active');
            localStorage.setItem('ik_flow_mode', 'text');
            const svgPaths = document.getElementById('qmsFlowSvgPaths');
            if (svgPaths) svgPaths.innerHTML = '';
        }
    }

    function drawFlowchartConnections() {
        const table = document.getElementById('ikFlowTable');
        const svgPaths = document.getElementById('qmsFlowSvgPaths');
        const svgOverlay = document.getElementById('qmsFlowSvgOverlay');
        const wrapper = document.getElementById('flowchartWrapper');

        if (!table || !svgPaths || !svgOverlay || !wrapper) return;

        if (!table.classList.contains('flow-mode-diagram')) {
            svgPaths.innerHTML = '';
            return;
        }

        const wrapperRect = wrapper.getBoundingClientRect();
        if (wrapperRect.width === 0 || wrapperRect.height === 0) return;

        svgOverlay.setAttribute('width', wrapperRect.width);
        svgOverlay.setAttribute('height', wrapperRect.height);

        let html = '';

        function getAnchor(elId) {
            const el = document.getElementById(elId);
            if (!el) return null;
            const r = el.getBoundingClientRect();
            if (r.width === 0 && r.height === 0) return null;
            return {
                left: r.left - wrapperRect.left,
                right: r.right - wrapperRect.left,
                top: r.top - wrapperRect.top,
                bottom: r.bottom - wrapperRect.top,
                centerX: (r.left + r.right) / 2 - wrapperRect.left,
                centerY: (r.top + r.bottom) / 2 - wrapperRect.top,
                width: r.width,
                height: r.height
            };
        }

        const nodeStart = getAnchor('flow-node-start');
        const node1 = getAnchor('flow-node-step-1');
        const node2 = getAnchor('flow-node-step-2');
        const node3 = getAnchor('flow-node-step-3');
        const node4 = getAnchor('flow-node-step-4');
        const node5 = getAnchor('flow-node-step-5');
        const node6 = getAnchor('flow-node-step-6');
        const node7 = getAnchor('flow-node-step-7');
        const node8 = getAnchor('flow-node-step-8');
        const node9 = getAnchor('flow-node-step-9');
        const nodeEnd = getAnchor('flow-node-end');

        function drawStraight(fromNode, toNode, label = '', labelSide = 'right') {
            if (!fromNode || !toNode) return;
            const x = Math.round(fromNode.centerX);
            const y1 = Math.round(fromNode.bottom);
            const y2 = Math.round(toNode.top);
            if (y2 <= y1) return;
            html += `<path d="M ${x} ${y1} V ${y2}" stroke="#000000" stroke-width="1.5" fill="none" marker-end="url(#qms-arrow)" />`;
            if (label) {
                const midY = Math.round((y1 + y2) / 2 + 4);
                const textX = (labelSide === 'right') ? (x + 8) : (x - 38);
                html += `<text x="${textX}" y="${midY}" font-size="11" font-weight="bold" fill="#000000" font-family="Arial, sans-serif">${label}</text>`;
            }
        }

        // 1. Mulai -> Step 1
        if (nodeStart && node1) drawStraight(nodeStart, node1);

        // 2. Step 1 -> Step 2
        if (node1 && node2) drawStraight(node1, node2);

        // 3. Step 2 -> Diamond 3
        if (node2 && node3) drawStraight(node2, node3);

        // 4. Diamond 3 -> [Ya] Step 4
        if (node3 && node4) drawStraight(node3, node4, 'Ya', 'right');

        // 5. Diamond 3 -> [Tidak] loop back to Step 2 (PERSIS FOTO KEDUA)
        if (node3 && node2) {
            const xStart = Math.round(node3.left);
            const yStart = Math.round(node3.centerY);
            const turnX = Math.round(Math.max(12, Math.min(node3.left, node2.left) - 30));
            const yEnd = Math.round(node2.centerY);
            const xEnd = Math.round(node2.left);

            html += `<path d="M ${xStart} ${yStart} H ${turnX} V ${yEnd} H ${xEnd}" stroke="#000000" stroke-width="1.5" fill="none" marker-end="url(#qms-arrow)" />`;
            html += `<text x="${turnX + 4}" y="${yStart - 5}" font-size="10.5" font-weight="bold" fill="#000000" font-family="Arial, sans-serif">Tidak</text>`;
        }

        // 6. Step 4 -> Step 5
        if (node4 && node5) drawStraight(node4, node5);

        // 7. Step 5 -> Step 6
        if (node5 && node6) drawStraight(node5, node6);

        // 8. Step 6 -> Diamond 7
        if (node6 && node7) drawStraight(node6, node7);

        // 9. Diamond 7 -> [Belum] Step 8
        if (node7 && node8) drawStraight(node7, node8, 'Belum', 'left');

        // 10. Diamond 7 -> [Sudah] bypass down to Step 9 (PERSIS FOTO KEDUA)
        if (node7 && node9) {
            const xStart = Math.round(node7.right);
            const yStart = Math.round(node7.centerY);
            const colCell = document.querySelector('.ik-flow-col');
            const colRight = colCell ? (colCell.getBoundingClientRect().right - wrapperRect.left - 12) : (node7.right + 35);
            const turnX = Math.round(Math.max(node7.right + 25, colRight));
            const yEnd = Math.round(node9.centerY);
            const xEnd = Math.round(node9.right);

            html += `<path d="M ${xStart} ${yStart} H ${turnX} V ${yEnd} H ${xEnd}" stroke="#000000" stroke-width="1.5" fill="none" marker-end="url(#qms-arrow)" />`;
            html += `<text x="${xStart + 6}" y="${yStart - 5}" font-size="10.5" font-weight="bold" fill="#000000" font-family="Arial, sans-serif">Sudah</text>`;
        }

        // 11. Step 8 -> Step 9
        if (node8 && node9) drawStraight(node8, node9);

        // 12. Step 9 -> Selesai
        if (node9 && nodeEnd) drawStraight(node9, nodeEnd);

        svgPaths.innerHTML = html;
    }

    $(document).ready(function() {
        const savedFlowMode = localStorage.getItem('ik_flow_mode') || 'diagram';
        switchFlowMode(savedFlowMode);
        window.addEventListener('resize', drawFlowchartConnections);
        setTimeout(drawFlowchartConnections, 100);
        setTimeout(drawFlowchartConnections, 500);
        setTimeout(drawFlowchartConnections, 1200);
    });
</script>
@endpush

@endsection
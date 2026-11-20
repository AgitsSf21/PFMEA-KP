@extends('layouts.app-master')

@section('content')

<style>
    #selectTable thead th,
    #historyTable thead th {
        text-align: center !important;
        vertical-align: middle !important;
        background-color: #f1f5f9;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    th.col-action, td.col-action {
        width: 1% !important;
        white-space: nowrap !important;
        text-align: center !important;
    }
    .custom-nav-tabs .nav-link {
        font-weight: 600;
        font-size: 13px;
        color: #64748b;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 8px 16px;
        transition: all 0.2s ease-in-out;
    }
    .custom-nav-tabs .nav-link:hover {
        color: #1e293b;
        border-color: #cbd5e1;
    }
    .custom-nav-tabs .nav-link.active {
        color: #2563eb !important;
        border-bottom: 2px solid #2563eb !important;
        background-color: transparent !important;
    }

    /* Styling Dropdown Select & Icon Panah Bawah Rapi */
    .filter-select {
        width: 100%;
        height: 33px !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        padding: 4px 30px 4px 10px !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2364748b'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 10px center !important;
        background-size: 15px 15px !important;
        cursor: pointer;
        box-shadow: none !important;
    }
    .filter-select:focus {
        border-color: #2563eb !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
    }
</style>

<div class="container-fluid">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">Instruksi Kerja (IK) List</h5>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-bs-toggle="modal" data-target="#uploadIkModal" data-bs-target="#uploadIkModal">
            <i class="fa fa-upload mr-1 me-1"></i> Upload IK (Excel)
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
        <i class="fa fa-check-circle mr-1 me-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: transparent; border: none; font-size: 18px; line-height: 1; opacity: 0.7;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
        <i class="fa fa-exclamation-triangle mr-1 me-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: transparent; border: none; font-size: 18px; line-height: 1; opacity: 0.7;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: transparent; border: none; font-size: 18px; line-height: 1; opacity: 0.7;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @php
        $historyDocuments = $documents->filter(function($d) {
            $r = strtolower(trim((string)$d->revision));
            return !in_array($r, ['no rev', 'none', '-', '0', '00', '']);
        });
        $historyDocsCount = $historyDocuments->count();
    @endphp

    <div class="card shadow-sm border-0">
        <div class="card-body p-3">

            <!-- Nav Tabs -->
            <ul class="nav nav-tabs custom-nav-tabs mb-3" id="docTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active fw-bold" id="doc-list-tab" data-toggle="tab" data-bs-toggle="tab" href="#tab-doc-list" data-bs-target="#tab-doc-list" role="tab" aria-controls="tab-doc-list" aria-selected="true">
                        <i class="fa fa-folder-open-o me-1 mr-1" style="margin-right: 5px;"></i> Document List
                        <span class="badge" style="background-color: #3b82f6; color: #ffffff; font-size: 11px; margin-left: 6px; padding: 3px 7px; border-radius: 10px;">{{ $documents->count() }}</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link fw-bold" id="doc-history-tab" data-toggle="tab" data-bs-toggle="tab" href="#tab-doc-history" data-bs-target="#tab-doc-history" role="tab" aria-controls="tab-doc-history" aria-selected="false">
                        <i class="fa fa-history me-1 mr-1" style="margin-right: 5px;"></i> Document History
                        @if($historyDocsCount > 0)
                            <span class="badge" style="background-color: #f59e0b; color: #ffffff; font-size: 11px; margin-left: 6px; padding: 3px 7px; border-radius: 10px;">{{ $historyDocsCount }}</span>
                        @else
                            <span class="badge" style="background-color: #e2e8f0; color: #64748b; font-size: 11px; margin-left: 6px; padding: 3px 7px; border-radius: 10px;">0</span>
                        @endif
                    </a>
                </li>
            </ul>

            <!-- Filter Card -->
            <div class="card mb-3 border-0 shadow-none" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important; border-radius: 8px;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center text-secondary font-weight-bold" style="font-size: 13px;">
                            <i class="fa fa-filter me-1 mr-1 text-primary"></i> <strong>Filter Dokumen IK</strong>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilterIk" style="display: none; font-size: 12px; border-radius: 6px; padding: 2px 10px; font-weight: 600;">
                            <i class="fa fa-undo me-1 mr-1"></i> Batal
                        </button>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">KATEGORI / PROCESS NAME</label>
                            <select class="form-control form-control-sm filter-select" id="ikFilterProcess">
                                <option value="">Semua Proses</option>
                                @foreach($processList as $proc)
                                    <option value="{{ $proc }}">{{ $proc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">STATUS REVISI</label>
                            <select class="form-control form-control-sm filter-select" id="ikFilterRevision">
                                <option value="">Semua Revisi</option>
                                <option value="No Rev">Original Release (No Rev)</option>
                                <option value="Revised">Sudah Revisi (Rev. 01+)</option>
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">STATUS DOKUMEN</label>
                            <select class="form-control form-control-sm filter-select" id="ikFilterStatus">
                                <option value="">Semua Status</option>
                                <option value="Active">Active</option>
                                <option value="Obsolete">Obsolete</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="docTabsContent">
                <!-- Tab 1: Document List (Daftar Dokumen Utama) -->
                <div class="tab-pane fade show active" id="tab-doc-list" role="tabpanel" aria-labelledby="doc-list-tab">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle" id="selectTable">
                            <thead>
                                <tr class="text-secondary">
                                    <th class="text-center" style="width: 40px;">No</th>
                                    <th class="text-center" style="white-space: nowrap;">Document Number</th>
                                    <th class="text-center">Title / Instruksi Kerja</th>
                                    <th class="text-center">Process Name</th>
                                    <th class="text-center" style="width: 100px;">Revision</th>
                                    <th class="text-center" style="width: 110px;">Effective Date</th>
                                    <th class="text-center" style="width: 140px;">Process Owner</th>
                                    <th class="text-center" style="width: 100px;">Status</th>
                                    <th class="text-center col-action" style="width: 110px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $index => $doc)
                                    @php
                                        $isNoRev = empty($doc->revision) || in_array(strtolower(trim((string)$doc->revision)), ['no rev', 'none', '-', '0', '00']);
                                        if ($isNoRev) {
                                            $revBadge = '<span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px;">No Rev</span>';
                                        } else {
                                            $revFormatted = str_starts_with(strtolower((string)$doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad((string)$doc->revision, 2, '0', STR_PAD_LEFT);
                                            $revBadge = '<span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700; font-size: 11px;"><i class="fa fa-check mr-1 me-1" style="margin-right: 4px;"></i>' . $revFormatted . '</span>';
                                        }

                                        $statusStyle = match($doc->status) {
                                            'Active'   => ['bg' => '#ecfdf5', 'text' => '#065f46', 'border' => '#a7f3d0', 'label' => 'Active', 'icon' => 'fa-check-circle'],
                                            'Obsolete' => ['bg' => '#fef2f2', 'text' => '#991b1b', 'border' => '#fecaca', 'label' => 'Obsolete', 'icon' => 'fa-times-circle'],
                                            default    => ['bg' => '#fffbeb', 'text' => '#92400e', 'border' => '#fde68a', 'label' => 'Draft', 'icon' => 'fa-clock-o']
                                        };
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-dark text-center" style="white-space: nowrap;">
                                            <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 12px;">
                                                {{ $doc->document_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $doc->title }}</div>
                                            <small class="text-muted">
                                                <i class="fa fa-sitemap mr-1 me-1"></i> {{ count($doc->steps ?? []) }} Langkah Alur Kerja
                                            </small>
                                        </td>
                                        <td class="text-center">{{ $doc->process_name ?: '-' }}</td>
                                        <td class="text-center" style="font-size: 12px;">
                                            {!! $revBadge !!}
                                        </td>
                                        <td class="text-center text-muted" style="font-size: 12px;">
                                            {{ $doc->effective_date ? $doc->effective_date->format('Y-m-d') : '-' }}
                                        </td>
                                        <td class="text-center">{{ $doc->prepared_by ?: '-' }}</td>
                                        <td class="text-center">
                                            <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['text'] }}; border: 1px solid {{ $statusStyle['border'] }};">
                                                <i class="fa {{ $statusStyle['icon'] }} mr-1 me-1"></i>{{ $statusStyle['label'] }}
                                            </span>
                                        </td>
                                        <td class="text-center col-action">
                                            <div class="btn-group" role="group" style="gap: 4px;">
                                                <a href="{{ route('internal-doc.ik.show', $doc->id) }}" class="btn btn-sm" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Lihat Detail Dokumen">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('internal-doc.ik.edit', $doc->id) }}" class="btn btn-sm" style="background-color: #f59e0b; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Edit Dokumen & Alur Kerja">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ route('internal-doc.ik.download', $doc) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Unduh File Excel Asli">
                                                    <i class="fa fa-file-excel-o"></i>
                                                </a>
                                                <form action="{{ route('internal-doc.ik.destroy', $doc) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen IK ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm" style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Hapus Dokumen">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Document History -->
                <div class="tab-pane fade" id="tab-doc-history" role="tabpanel" aria-labelledby="doc-history-tab">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle" id="historyTable">
                            <thead>
                                <tr class="text-secondary">
                                    <th class="text-center" style="width: 40px;">No</th>
                                    <th class="text-center" style="white-space: nowrap;">Document Number</th>
                                    <th class="text-center">Title / Instruksi Kerja</th>
                                    <th class="text-center">Process Name</th>
                                    <th class="text-center" style="width: 100px;">Revision</th>
                                    <th class="text-center" style="width: 110px;">Effective Date</th>
                                    <th class="text-center" style="width: 100px;">Status</th>
                                    <th class="text-center col-action" style="width: 110px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($historyDocuments as $hIndex => $hDoc)
                                    @php
                                        $hRevFormatted = str_starts_with(strtolower((string)$hDoc->revision), 'rev') ? $hDoc->revision : 'Rev. ' . str_pad((string)$hDoc->revision, 2, '0', STR_PAD_LEFT);
                                        $hRevBadge = '<span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700; font-size: 11px;"><i class="fa fa-check mr-1 me-1"></i>' . $hRevFormatted . '</span>';
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $hIndex + 1 }}</td>
                                        <td class="fw-semibold text-dark text-center" style="white-space: nowrap;">
                                            <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 12px;">
                                                {{ $hDoc->document_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $hDoc->title }}</div>
                                        </td>
                                        <td class="text-center">{{ $hDoc->process_name ?: '-' }}</td>
                                        <td class="text-center" style="font-size: 12px;">{!! $hRevBadge !!}</td>
                                        <td class="text-center text-muted" style="font-size: 12px;">{{ $hDoc->effective_date ? $hDoc->effective_date->format('Y-m-d') : '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 11px;">Active</span>
                                        </td>
                                        <td class="text-center col-action">
                                            <div class="btn-group" role="group" style="gap: 4px;">
                                                <a href="{{ route('internal-doc.ik.show', $hDoc->id) }}" class="btn btn-sm" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Lihat Detail Dokumen">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('internal-doc.ik.download', $hDoc) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Unduh Excel">
                                                    <i class="fa fa-file-excel-o"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: UPLOAD EXCEL IK                                       -->
<!-- ============================================================ -->
<div class="modal fade" id="uploadIkModal" tabindex="-1" aria-labelledby="uploadIkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('internal-doc.ik.upload') }}" method="POST" enctype="multipart/form-data" id="formUploadIk">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark" id="uploadIkModalLabel" style="font-size: 16px;">
                        <i class="fa fa-upload text-primary mr-2 me-2"></i> Upload Dokumen Instruksi Kerja (IK)
                    </h5>
                    <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; line-height: 1; color: #64748b; opacity: 0.8; background: transparent; border: none; padding: 0 4px; cursor: pointer;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 shadow-sm p-3 mb-3" style="border-radius: 8px; font-size: 12px; line-height: 1.5;">
                        <i class="fa fa-info-circle mr-1 me-1"></i> <strong>Sistem Otomatisasi:</strong>
                        Unggah file Excel IK (format standar PT Astra Juoku Indonesia). Sistem akan membaca kop dokumen, tujuan, ruang lingkup, definisi, serta alur proses langkah secara otomatis.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Pilih File Excel (.xlsx / .xls) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".xlsx, .xls" required style="border-radius: 6px;">
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">Ukuran file maksimal: 20MB. Contoh: <code>06. IK Penarikan Document Technical (2).xlsx</code></small>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 bg-light" style="border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" id="btnSubmitUpload" style="border-radius: 6px; font-weight: 600;">
                        <i class="fa fa-cloud-upload mr-1 me-1"></i> Proses & Simpan IK
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: DETAIL & ALUR LANGKAH PROSES (INTERACTIVE VIEWER)     -->
<!-- ============================================================ -->
<div class="modal fade" id="ikDetailModal" tabindex="-1" aria-labelledby="ikDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-dark text-white py-3" style="border-radius: 14px 14px 0 0;">
                <div>
                    <span class="badge bg-primary text-white font-monospace px-2 py-1 mb-1" id="mDocNumber" style="font-size: 12px;"></span>
                    <h5 class="modal-title fw-bold text-white mb-0" id="mDocTitle" style="font-size: 18px;"></h5>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="font-size: 24px; font-weight: 300; line-height: 1; color: #ffffff; opacity: 0.9; background: transparent; border: none; padding: 0 4px; cursor: pointer;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 bg-light" id="mModalBody">
                <div class="text-center py-5">
                    <i class="fa fa-spinner fa-spin fa-3x text-primary mb-3"></i>
                    <p class="text-muted">Memuat rincian alur dokumen...</p>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 d-flex justify-content-between align-items-center">
                <div class="text-muted" style="font-size: 12px;">
                    <i class="fa fa-check-circle text-success mr-1 me-1"></i> Standar Operasional Terintegrasi QMS PT Astra Juoku Indonesia
                </div>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">Tutup</button>
                    <a href="#" id="mBtnDownloadExcel" class="btn btn-success btn-sm px-3 fw-bold" style="border-radius: 6px;">
                        <i class="fa fa-download mr-1 me-1"></i> Unduh Excel Master
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Custom DataTables filtering logic for IK
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'selectTable' && settings.nTable.id !== 'historyTable') {
            return true;
        }

        var processVal = ($('#ikFilterProcess').val() || '').toLowerCase().trim();
        var revVal = ($('#ikFilterRevision').val() || '').toLowerCase().trim();
        var statusVal = ($('#ikFilterStatus').val() || '').toLowerCase().trim();

        var isHist = settings.nTable.id === 'historyTable';
        var rowProcess = (data[3] || '').toLowerCase().trim();
        var rowRev = (isHist ? (data[4] || '') : (data[4] || '')).toLowerCase().trim();
        var rowStatus = (isHist ? (data[6] || '') : (data[7] || '')).toLowerCase().trim();

        // 1. Process Filter
        if (processVal && rowProcess.indexOf(processVal) === -1) {
            return false;
        }

        // 2. Revision Filter
        if (revVal) {
            if (revVal === 'no rev') {
                if (rowRev.indexOf('no rev') === -1) return false;
            } else if (revVal === 'revised') {
                if (rowRev.indexOf('no rev') !== -1 || rowRev.indexOf('rev') === -1) return false;
            }
        }

        // 3. Status Filter
        if (statusVal && rowStatus.indexOf(statusVal) === -1) {
            return false;
        }

        return true;
    });

    $(document).ready(function () {
        var table1 = null;
        var table2 = null;

        if ($.fn.DataTable.isDataTable('#selectTable')) {
            $('#selectTable').DataTable().destroy();
        }

        var rowCount = $('#selectTable tbody tr').length;
        var firstColspan = $('#selectTable tbody tr:first td').attr('colspan');

        if (rowCount > 0 && !firstColspan) {
            table1 = $('#selectTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true,
                language: {
                    search: "Search:",
                    zeroRecords: "No data found",
                    info: "Showing _START_ - _END_ of _TOTAL_ records",
                    infoEmpty: "No records available",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                }
            });
        }

        if ($.fn.DataTable.isDataTable('#historyTable')) {
            $('#historyTable').DataTable().destroy();
        }

        var histRowCount = $('#historyTable tbody tr').length;
        var histFirstColspan = $('#historyTable tbody tr:first td').attr('colspan');

        if (histRowCount > 0 && !histFirstColspan) {
            table2 = $('#historyTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true,
                language: {
                    search: "Search:",
                    zeroRecords: "No data found",
                    info: "Showing _START_ - _END_ of _TOTAL_ records",
                    infoEmpty: "No records available",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                }
            });
        }

        function triggerFilter() {
            if (table1) table1.draw();
            if (table2) table2.draw();
            updateResetButtonVisibility();
        }

        function updateResetButtonVisibility() {
            var hasFilter = $('#ikFilterProcess').val() ||
                            $('#ikFilterRevision').val() ||
                            $('#ikFilterStatus').val();
            if (hasFilter) {
                $('#btnResetFilterIk').fadeIn(150);
            } else {
                $('#btnResetFilterIk').fadeOut(150);
            }
        }

        $('#ikFilterProcess, #ikFilterRevision, #ikFilterStatus').on('change', function () {
            triggerFilter();
        });

        $('#btnResetFilterIk').on('click', function () {
            $('#ikFilterProcess').val('');
            $('#ikFilterRevision').val('');
            $('#ikFilterStatus').val('');
            triggerFilter();
        });

        $('a[data-toggle="tab"], a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
            if ($.fn.DataTable) {
                $($.fn.dataTable.tables(true)).DataTable().columns.adjust().responsive.recalc();
            }
        });
    });

    function showIkDetail(docId) {
        const modalEl = document.getElementById('ikDetailModal');
        const modal = new bootstrap.Modal(modalEl);
        const body = document.getElementById('mModalBody');

        body.innerHTML = `
            <div class="text-center py-5">
                <i class="fa fa-spinner fa-spin fa-3x text-primary mb-3"></i>
                <p class="text-muted">Memuat rincian alur dokumen...</p>
            </div>
        `;
        modal.show();

        fetch(`/internal-document/ik/${docId}`)
            .then(res => res.json())
            .then(doc => {
                document.getElementById('mDocNumber').textContent = doc.document_number;
                document.getElementById('mDocTitle').textContent = doc.title;
                document.getElementById('mBtnDownloadExcel').href = `/internal-document/ik/${doc.id}/download`;

                let stepsHtml = '';
                if (doc.steps && doc.steps.length > 0) {
                    stepsHtml = doc.steps.map((s, idx) => {
                        const isDecision = s.is_decision;
                        const borderClass = isDecision ? 'border-warning border-2' : 'border-0';
                        const bgHeader = isDecision ? '#fffbeb' : '#ffffff';
                        const picBadge = s.pic ? `<span class="badge bg-primary text-white px-2 py-1" style="font-size: 11px;"><i class="fa fa-user me-1 mr-1"></i> PIC: ${s.pic}</span>` : '';
                        const relatedDocs = (s.related_documents && s.related_documents !== '-') ? `<div class="mt-2 text-muted" style="font-size: 12px;"><i class="fa fa-file-text-o text-info me-1 mr-1"></i> <strong>Dokumen Terkait:</strong> <span class="text-dark">${s.related_documents}</span></div>` : '';
                        const decisionBadge = isDecision ? `<div class="mt-2"><span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-code-fork me-1 mr-1"></i> Titik Keputusan: ${s.decision_label || 'Persetujuan Diperlukan'}</span></div>` : '';

                        return `
                            <div class="card ${borderClass} shadow-sm mb-3" style="border-radius: 10px; overflow: hidden;">
                                <div class="card-header d-flex justify-content-between align-items-center py-2" style="background: ${bgHeader};">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 28px; height: 28px; background-color: ${isDecision ? '#f59e0b' : '#3b82f6'}; font-size: 12px;">
                                            ${s.step_number || (idx + 1)}
                                        </span>
                                        <span class="fw-bold text-dark" style="font-size: 14px;">${s.title || ('Langkah ' + (idx + 1))}</span>
                                    </div>
                                    <div>${picBadge}</div>
                                </div>
                                <div class="card-body p-3 bg-white">
                                    <p class="mb-0 text-secondary" style="font-size: 13px; line-height: 1.6;">${s.description || '-'}</p>
                                    ${decisionBadge}
                                    ${relatedDocs}
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    stepsHtml = '<div class="alert alert-secondary text-center py-4">Belum ada rincian alur proses yang tersimpan.</div>';
                }

                let defsHtml = '';
                if (doc.definitions && doc.definitions.length > 0) {
                    defsHtml = `
                        <div class="table-responsive mt-3">
                            <table class="table table-sm table-bordered mb-0" style="font-size: 12px;">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 30%;">Istilah</th>
                                        <th>Definisi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${doc.definitions.map(d => `<tr><td class="fw-bold text-primary">${d.term}</td><td>${d.definition}</td></tr>`).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                }

                let refsHtml = '';
                if (doc.reference_documents && doc.reference_documents.length > 0) {
                    refsHtml = `
                        <div class="table-responsive mt-2">
                            <table class="table table-sm table-bordered mb-0" style="font-size: 12px;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Dokumen Referensi</th>
                                        <th>Nomor Dokumen</th>
                                        <th>Klausul IATF 16949</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${doc.reference_documents.map(r => `<tr><td class="fw-bold">${r.name || '-'}</td><td><code>${r.number || '-'}</code></td><td><span class="badge bg-light text-dark border">${r.standard || '-'}</span></td></tr>`).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                }

                body.innerHTML = `
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <small class="text-muted d-block" style="font-size: 11px; font-weight: 600;">PROCESS / CATEGORY</small>
                                    <span class="fw-bold text-dark">${doc.process_name || '-'}</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block" style="font-size: 11px; font-weight: 600;">REVISI & TANGGAL</small>
                                    <span class="fw-bold text-dark">Rev ${doc.revision || '00'} (${doc.effective_date || '-'})</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block" style="font-size: 11px; font-weight: 600;">PEMERIKSA & PENGESAHAN</small>
                                    <span class="text-dark" style="font-size: 12px;">Disetujui: <strong>${doc.approved_by || '-'}</strong> | Diperiksa: <strong>${doc.checked_by || '-'}</strong></span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block" style="font-size: 11px; font-weight: 600;">PROCESS OWNER</small>
                                    <span class="fw-bold text-dark">${doc.prepared_by || '-'}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-pills mb-3" id="ikTab" role="tablist" style="gap: 6px;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active px-3 py-2 fw-semibold" id="tab-steps" data-bs-toggle="pill" data-bs-target="#content-steps" type="button" role="tab" style="font-size: 13px; border-radius: 6px;">
                                <i class="fa fa-sitemap mr-1 me-1"></i> Alur Proses (${doc.steps ? doc.steps.length : 0} Langkah)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link px-3 py-2 fw-semibold" id="tab-scope" data-bs-toggle="pill" data-bs-target="#content-scope" type="button" role="tab" style="font-size: 13px; border-radius: 6px;">
                                <i class="fa fa-info-circle mr-1 me-1"></i> Tujuan & Ruang Lingkup
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link px-3 py-2 fw-semibold" id="tab-ref" data-bs-toggle="pill" data-bs-target="#content-ref" type="button" role="tab" style="font-size: 13px; border-radius: 6px;">
                                <i class="fa fa-bookmark mr-1 me-1"></i> Referensi & Definisi
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="ikTabContent">
                        <div class="tab-pane fade show active" id="content-steps" role="tabpanel">
                            ${stepsHtml}
                        </div>

                        <div class="tab-pane fade" id="content-scope" role="tabpanel">
                            <div class="card border-0 shadow-sm mb-3" style="border-radius: 10px;">
                                <div class="card-header bg-white fw-bold py-2"><i class="fa fa-bullseye text-primary mr-2 me-2"></i> A. Tujuan</div>
                                <div class="card-body p-3" style="font-size: 13px; line-height: 1.6;">
                                    ${doc.purpose || '-'}
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                                <div class="card-header bg-white fw-bold py-2"><i class="fa fa-arrows-alt text-primary mr-2 me-2"></i> B. Ruang Lingkup</div>
                                <div class="card-body p-3" style="font-size: 13px; line-height: 1.6; white-space: pre-line;">
                                    ${doc.scope || '-'}
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="content-ref" role="tabpanel">
                            <div class="card border-0 shadow-sm mb-3" style="border-radius: 10px;">
                                <div class="card-header bg-white fw-bold py-2"><i class="fa fa-book text-primary mr-2 me-2"></i> Dokumen Referensi</div>
                                <div class="card-body p-3">
                                    ${refsHtml || '<p class="text-muted mb-0">Tidak ada referensi khusus.</p>'}
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                                <div class="card-header bg-white fw-bold py-2"><i class="fa fa-font text-primary mr-2 me-2"></i> Istilah dan Definisi</div>
                                <div class="card-body p-3">
                                    ${defsHtml || '<p class="text-muted mb-0">Tidak ada definisi khusus.</p>'}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            })
            .catch(err => {
                body.innerHTML = `
                    <div class="alert alert-danger py-4 text-center">
                        <i class="fa fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                        Gagal memuat rincian dokumen. Silakan coba kembali.
                    </div>
                `;
            });
    }

    document.getElementById('formUploadIk')?.addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmitUpload');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1 me-1"></i> Sedang Memproses Excel...';
        }
    });
</script>
@endpush

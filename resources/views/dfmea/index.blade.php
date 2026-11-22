@extends('layouts.app-master')

@section('content')

<style>
    #dfmeaTable thead th,
    #dfmeaHistoryTable thead th {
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

    /* Select2 Small Form Control Alignment */
    .select2-container .select2-selection--single {
        height: 31px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 2px 6px !important;
        font-size: 12px !important;
        background-color: #fff !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 27px !important;
        color: #1e293b !important;
        font-size: 12px !important;
        padding-left: 2px !important;
        padding-right: 20px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #64748b !important;
        font-size: 12px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px !important;
        right: 6px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        display: none !important;
    }
    .select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        font-size: 12px !important;
        z-index: 9999 !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        padding: 5px 8px !important;
        font-size: 12px !important;
        outline: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #2563eb !important;
    }
    .select2-results__option {
        padding: 6px 10px !important;
        font-size: 12px !important;
    }
    .select2-container--default .select2-results__group {
        padding: 6px 10px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #64748b !important;
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
</style>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">DFMEA Document List</h5>
        @if(!empty($canCreate))
            <a href="{{ route('dfmea.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus mr-1"></i> Add Data
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    @php
        $historyDocuments = $documents->filter(function($d) {
            if (!$d->revisionHistories || $d->revisionHistories->isEmpty()) {
                return false;
            }
            return $d->revisionHistories->contains(function($rh) {
                $r = strtolower(trim((string)$rh->revision));
                $cat = strtolower(trim((string)($rh->revision_category ?? '')));
                return !in_array($r, ['no rev', 'none', '-', '0', '00', '']) && $cat !== 'new';
            });
        });
        $historyDocsCount = $historyDocuments->count();
    @endphp

    <div class="card shadow-sm border-0">
        <div class="card-body p-3">

            <!-- Nav Tabs -->
            <ul class="nav nav-tabs custom-nav-tabs mb-3" id="dfmeaTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active fw-bold" id="dfmea-list-tab" data-toggle="tab" data-bs-toggle="tab" href="#tab-dfmea-list" data-bs-target="#tab-dfmea-list" role="tab" aria-controls="tab-dfmea-list" aria-selected="true">
                        <i class="fa fa-folder-open-o me-1" style="margin-right: 5px;"></i> Document List
                        <span class="badge" style="background-color: #3b82f6; color: #ffffff; font-size: 11px; margin-left: 6px; padding: 3px 7px; border-radius: 10px;">{{ $documents->count() }}</span>
                    </a>
                </li>
            </ul>

            <!-- Filter Card -->
            <div class="card mb-3 border-0 shadow-none" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important; border-radius: 8px;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center text-secondary font-weight-bold" style="font-size: 13px;">
                            <i class="fa fa-filter me-1 mr-1 text-primary"></i> <strong>Filter Dokumen DFMEA</strong>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilterDfmea" style="display: none; font-size: 12px; border-radius: 6px; padding: 2px 10px; font-weight: 600;">
                            <i class="fa fa-undo me-1 mr-1"></i> Batal
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">CUSTOMER</label>
                            <select class="form-select form-control form-control-sm" id="dfmeaFilterCustomer" style="font-size: 12px; border-radius: 6px;">
                                <option value="">Semua Customer</option>
                                @foreach($masterCustomers as $c)
                                    <option value="{{ $c->name }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">MODEL / PLATFORM</label>
                            <select class="form-select form-control form-control-sm" id="dfmeaFilterModel" style="font-size: 12px; border-radius: 6px;">
                                <option value="">Semua Model</option>
                                @php
                                    $dfmeaDistinctModels = $masterParts->pluck('model')->filter()->unique()->sort();
                                @endphp
                                @foreach($dfmeaDistinctModels as $m)
                                    <option value="{{ $m }}">{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">PART</label>
                            <select class="form-select form-control form-control-sm" id="dfmeaFilterPart" style="font-size: 12px; border-radius: 6px;">
                                <option value="">Semua Part</option>
                                @foreach($masterParts as $p)
                                    <option value="{{ $p->id }}" data-part-no="{{ $p->part_number }}" data-part-name="{{ $p->part_name }}" data-customer-name="{{ $p->customer ? $p->customer->name : '' }}" data-model="{{ $p->model }}">
                                        {{ $p->part_name }} ({{ $p->part_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">STATUS APPROVAL</label>
                            <select class="form-select form-control form-control-sm" id="dfmeaFilterStatus" style="font-size: 12px; border-radius: 6px;">
                                <option value="">Semua Status</option>
                                <option value="Approved">Approved</option>
                                <option value="Waiting">Waiting Approval</option>
                                <option value="Progress">On Progress</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">STATUS REVISI</label>
                            <select class="form-select form-control form-control-sm" id="dfmeaFilterRevision" style="font-size: 12px; border-radius: 6px;">
                                <option value="">Semua Revisi</option>
                                <option value="No Rev">Original Release (No Rev)</option>
                                <option value="Under Revision">Sedang Direvisi</option>
                                <option value="Revised">Sudah Revisi (Numbered)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="dfmeaTabsContent">
                <!-- Tab 1: Document List (Daftar Dokumen Utama) -->
                <div class="tab-pane fade show active" id="tab-dfmea-list" role="tabpanel" aria-labelledby="dfmea-list-tab">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle" id="dfmeaTable">
                            <thead>
                                <tr class="text-secondary">
                                    <th class="text-center" style="width: 40px;">No</th>
                                    <th class="text-center">Document Number</th>
                                    <th class="text-center">Customer</th>
                                    <th class="text-center">Part Name</th>
                                    <th class="text-center">Part Number</th>
                                    <th class="text-center">Model / Platform</th>
                                    <th class="text-center">Responsible Engineer</th>
                                    <th class="text-center" style="width: 110px;">Revision</th>
                                    <th class="text-center" style="width: 140px;">Status</th>
                                    <th class="text-center col-action">Action</th>
                                </tr>
                            </thead>

                            <tbody style="font-size: 13px;">
                                @forelse($documents as $index => $doc)
                                    @php
                                        $authUser = auth()->user();
                                        $isAdmin = !empty($authUser) && ($authUser->hasRole('admin') || $authUser->hasRole('Admin') || in_array($authUser->username, ['ajisatu', 'admin'], true));
                                        $isApproverOfDoc = false;
                                        if (!empty($currentUserId) && !empty($doc->approvals)) {
                                            $isApproverOfDoc = $doc->approvals->contains(fn($a) => (int)$a->user_id === (int)$currentUserId);
                                        }

                                        $isCreator = (bool)(!empty($currentUserId) && $doc->created_by == $currentUserId);
                                        $isPortalCreator = ((!empty($canCreate)) || (!empty($canExportExcelGeneral)) || $isCreator) && (!$isApproverOfDoc || $isAdmin);
                                        $canEditRow = (!empty($canEditGeneral) || $isCreator) && (!$isApproverOfDoc || $isAdmin);
                                        $canExportExcelRow = (!empty($canExportExcelGeneral) || $isCreator) && (!$isApproverOfDoc || $isAdmin);
                                        $isFullApproved = (($doc->approval_status ?? '') === 'approved') || (bool)($doc->is_completed ?? false);

                                        $appStatus = $doc->approval_status ?? 'pending';
                                        $statusStyle = match($appStatus) {
                                            'approved'    => ['bg' => '#ecfdf5', 'text' => '#065f46', 'border' => '#a7f3d0', 'label' => 'Approved', 'icon' => 'fa-check-circle'],
                                            'rejected'    => ['bg' => '#fef2f2', 'text' => '#991b1b', 'border' => '#fecaca', 'label' => 'Rejected', 'icon' => 'fa-times-circle'],
                                            'in_progress' => ['bg' => '#f0f9ff', 'text' => '#0369a1', 'border' => '#bae6fd', 'label' => 'On Progress', 'icon' => 'fa-clock-o'],
                                            default       => ['bg' => '#fffbeb', 'text' => '#92400e', 'border' => '#fde68a', 'label' => 'Waiting Approval', 'icon' => 'fa-hourglass-half']
                                        };
                                        $isNoRev = empty($doc->revision) || in_array(strtolower(trim((string)$doc->revision)), ['no rev', 'none', '-', '0', '00']);
                                        $latestRevHistory = $doc->revisionHistories->firstWhere('revision', $doc->revision) 
                                            ?? $doc->revisionHistories->sortByDesc('id')->first();
                                        $isRevProcessed = $latestRevHistory ? (bool)$latestRevHistory->is_processed : true;
                                        $isUnderRevision = !$isNoRev && (!$isRevProcessed || $doc->revisionHistories->contains(fn($rh) => !$rh->is_processed));

                                        if ($isNoRev) {
                                            $revBadge = '<span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px;">No Rev</span>';
                                        } else {
                                            $revFormatted = str_starts_with(strtolower((string)$doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad((string)$doc->revision, 2, '0', STR_PAD_LEFT);
                                            if ($isRevProcessed) {
                                                $revBadge = '<span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700; font-size: 11px;"><i class="fa fa-check mr-1" style="margin-right: 6px;"></i>' . $revFormatted . '</span>';
                                            } else {
                                                $revBadge = '<span class="badge" style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-weight: 700; font-size: 11px;"><i class="fa fa-clock-o mr-1" style="margin-right: 6px;"></i>' . $revFormatted . '</span>';
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $doc->document_number }}</td>
                                        <td>{{ $doc->customer_name }}</td>
                                        <td>{{ $doc->part_name }}</td>
                                        <td><span class="font-monospace text-secondary">{{ $doc->part_number }}</span></td>
                                        <td>{{ $doc->model }}</td>
                                        <td>{{ $doc->responsible_engineer }}</td>
                                        <td class="text-center" style="font-size: 12px;">
                                            {!! $revBadge !!}
                                        </td>
                                        <td class="text-center">
                                            <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['text'] }}; border: 1px solid {{ $statusStyle['border'] }};">
                                                <i class="fa {{ $statusStyle['icon'] }} mr-1"></i>{{ $statusStyle['label'] }}
                                            </span>
                                        </td>
                                        <td class="text-center col-action">
                                            <div class="btn-group" role="group" style="gap: 4px;">
                                                <a href="{{ route('dfmea.show', $doc->id) }}" class="btn btn-sm" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Lihat Detail Dokumen">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @if($canExportExcelRow)
                                                <a href="{{ route('dfmea.export_excel', $doc->id) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Download Dokumen Excel">
                                                    <i class="fa fa-file-excel-o"></i>
                                                </a>
                                                @endif
                                                @if((!$isFullApproved || $isUnderRevision) && !$isPortalCreator)
                                                    <button type="button" class="btn btn-sm" disabled style="background-color: #cbd5e1; color: #64748b; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px; cursor: not-allowed; border: 1px solid #94a3b8; opacity: 0.7;" title="{{ !$isFullApproved ? 'PDF belum dapat diunduh reviewer karena dokumen belum full approved' : 'Dokumen sedang dalam tahap revisi' }}">
                                                        <i class="fa fa-file-pdf-o"></i>
                                                    </button>
                                                @else
                                                    <a href="{{ route('dfmea.export_pdf', $doc->id) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Download Dokumen PDF">
                                                        <i class="fa fa-file-pdf-o"></i>
                                                    </a>
                                                @endif
                                                @if($canEditRow)
                                                    <form action="{{ route('dfmea.destroy', $doc->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm" style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Hapus Dokumen">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            <i class="fa fa-database mb-2 d-block" style="font-size: 24px; color: #94a3b8;"></i>
                                            <strong style="color: #64748b;">No data available</strong>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $.fn.dataTable.ext.errMode = 'none';

    // Master parts mapping for instant cascading
    var dfmeaMasterPartsList = @json($masterPartsList ?? []);

    // Custom filtering function for DFMEA
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'dfmeaTable' && settings.nTable.id !== 'dfmeaHistoryTable') {
            return true;
        }

        var selectedPartOpt = $('#dfmeaFilterPart option:selected');
        var partVal = ($('#dfmeaFilterPart').val() || '').toLowerCase().trim();
        var partNoVal = (selectedPartOpt.data('part-no') || '').toString().toLowerCase().trim();
        var partNameVal = (selectedPartOpt.data('part-name') || partVal).toString().toLowerCase().trim();

        var custVal = ($('#dfmeaFilterCustomer').val() || '').toLowerCase().trim();
        var modelVal = ($('#dfmeaFilterModel').val() || '').toLowerCase().trim();
        var statusVal = ($('#dfmeaFilterStatus').val() || '').toLowerCase().trim();
        var revVal = ($('#dfmeaFilterRevision').val() || '').toLowerCase().trim();

        var rowCust = (data[2] || '').toLowerCase().trim();
        var rowPartName = (data[3] || '').toLowerCase().trim();
        var rowPartNo = (data[4] || '').toLowerCase().trim();
        var rowModel = (data[5] || '').toLowerCase().trim();
        var rowRev = (data[7] || '').toLowerCase().trim();
        var rowStatus = (data[8] || '').toLowerCase().trim();

        // 1. Customer Filter (Smart Normalized Matching)
        if (custVal) {
            var cNorm = custVal.replace(/^pt\.?\s+/i, '').trim();
            var rNorm = rowCust.replace(/^pt\.?\s+/i, '').trim();
            if (rowCust.indexOf(custVal) === -1 && rNorm.indexOf(cNorm) === -1 && cNorm.indexOf(rNorm) === -1) {
                return false;
            }
        }

        // 2. Model Filter
        if (modelVal && rowModel.indexOf(modelVal) === -1) {
            return false;
        }

        // 3. Part Filter
        if (partVal) {
            var matchName = partNameVal && (rowPartName.indexOf(partNameVal) !== -1 || rowPartNo.indexOf(partNameVal) !== -1);
            var matchNo = partNoVal && (rowPartNo.indexOf(partNoVal) !== -1 || rowPartName.indexOf(partNoVal) !== -1);
            var matchVal = rowPartName.indexOf(partVal) !== -1 || rowPartNo.indexOf(partVal) !== -1;
            if (!matchName && !matchNo && !matchVal) {
                return false;
            }
        }

        // 4. Status Filter
        if (statusVal) {
            if (rowStatus.indexOf(statusVal) === -1) {
                return false;
            }
        }

        // 5. Revision Filter
        if (revVal) {
            if (revVal === 'no rev') {
                if (rowRev.indexOf('no rev') === -1) return false;
            } else if (revVal === 'under revision') {
                if (rowRev.indexOf('sedang direvisi') === -1 && rowRev.indexOf('draft') === -1) return false;
            } else if (revVal === 'revised') {
                if (rowRev.indexOf('no rev') !== -1 || rowRev.indexOf('rev') === -1) return false;
            }
        }

        return true;
    });

    $(document).ready(function () {
        var table1 = null;
        var table2 = null;

        if ($.fn.DataTable.isDataTable('#dfmeaTable')) {
            $('#dfmeaTable').DataTable().destroy();
        }

        var rowCount = $('#dfmeaTable tbody tr').length;
        var firstColspan = $('#dfmeaTable tbody tr:first td').attr('colspan');

        if (rowCount > 0 && !firstColspan) {
            table1 = $('#dfmeaTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true
            });
        }

        if ($.fn.DataTable.isDataTable('#dfmeaHistoryTable')) {
            $('#dfmeaHistoryTable').DataTable().destroy();
        }

        var histRowCount = $('#dfmeaHistoryTable tbody tr').length;
        var histFirstColspan = $('#dfmeaHistoryTable tbody tr:first td').attr('colspan');

        if (histRowCount > 0 && !histFirstColspan) {
            table2 = $('#dfmeaHistoryTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true
            });
        }

        function updateResetButtonVisibility() {
            var hasFilter = $('#dfmeaFilterPart').val() ||
                            $('#dfmeaFilterCustomer').val() ||
                            $('#dfmeaFilterModel').val() ||
                            $('#dfmeaFilterStatus').val() ||
                            $('#dfmeaFilterRevision').val();
            if (hasFilter) {
                $('#btnResetFilterDfmea').fadeIn(150);
            } else {
                $('#btnResetFilterDfmea').fadeOut(150);
            }
        }

        function triggerFilter() {
            updateResetButtonVisibility();
            if (table1) table1.draw();
            if (table2) table2.draw();
        }

        // Inisialisasi Select2 untuk Semua Filter Dokumen
        if (typeof $.fn.select2 !== 'undefined') {
            $('#dfmeaFilterCustomer, #dfmeaFilterModel, #dfmeaFilterPart, #dfmeaFilterStatus, #dfmeaFilterRevision').select2({
                allowClear: false,
                width: '100%'
            });
        }

        // ==========================================
        // CASCADING SINKRONISASI CUSTOMER / MODEL / PART
        // ==========================================
        var isCascading = false;

        function rebuildModels(selectedCust, keepModel) {
            var $modelSelect = $('#dfmeaFilterModel');
            var currModel = keepModel || $modelSelect.val();
            var availableModels = [];

            dfmeaMasterPartsList.forEach(function (item) {
                if (!selectedCust || item.customer_name === selectedCust) {
                    if (item.model && availableModels.indexOf(item.model) === -1) {
                        availableModels.push(item.model);
                    }
                }
            });
            availableModels.sort();

            $modelSelect.empty().append('<option value="">Semua Model</option>');
            availableModels.forEach(function (m) {
                var isSelected = (m === currModel) ? ' selected' : '';
                $modelSelect.append('<option value="' + m + '"' + isSelected + '>' + m + '</option>');
            });
            $modelSelect.trigger('change.select2');
        }

        function rebuildParts(selectedCust, selectedModel, keepPartId) {
            var $partSelect = $('#dfmeaFilterPart');
            var currPart = keepPartId || $partSelect.val();

            $partSelect.empty().append('<option value="">Semua Part</option>');
            dfmeaMasterPartsList.forEach(function (p) {
                var matchCust = !selectedCust || p.customer_name === selectedCust;
                var matchModel = !selectedModel || p.model === selectedModel;
                if (matchCust && matchModel) {
                    var isSelected = (p.id === currPart) ? ' selected' : '';
                    $partSelect.append(
                        '<option value="' + p.id + '" data-part-no="' + p.part_number + '" data-part-name="' + p.part_name + '" data-customer-name="' + p.customer_name + '" data-model="' + p.model + '"' + isSelected + '>' +
                        p.part_name + ' (' + p.part_number + ')' +
                        '</option>'
                    );
                }
            });
            $partSelect.trigger('change.select2');
        }

        // Event saat Customer berubah
        $('#dfmeaFilterCustomer').on('change', function () {
            if (isCascading) return;
            isCascading = true;

            var cust = $(this).val();
            rebuildModels(cust);
            rebuildParts(cust, $('#dfmeaFilterModel').val());

            isCascading = false;
            triggerFilter();
        });

        // Event saat Model berubah
        $('#dfmeaFilterModel').on('change', function () {
            if (isCascading) return;
            isCascading = true;

            var model = $(this).val();
            var cust = $('#dfmeaFilterCustomer').val();

            if (!cust && model) {
                var matchedCusts = [];
                dfmeaMasterPartsList.forEach(function (item) {
                    if (item.model === model && item.customer_name && matchedCusts.indexOf(item.customer_name) === -1) {
                        matchedCusts.push(item.customer_name);
                    }
                });
                if (matchedCusts.length === 1) {
                    $('#dfmeaFilterCustomer').val(matchedCusts[0]).trigger('change.select2');
                    cust = matchedCusts[0];
                    rebuildModels(cust, model);
                }
            }

            rebuildParts(cust, model);

            isCascading = false;
            triggerFilter();
        });

        // Event saat Part berubah
        $('#dfmeaFilterPart').on('change', function () {
            if (isCascading) return;
            isCascading = true;

            var partId = $(this).val();
            if (partId) {
                var foundPart = null;
                for (var i = 0; i < dfmeaMasterPartsList.length; i++) {
                    if (dfmeaMasterPartsList[i].id === partId) {
                        foundPart = dfmeaMasterPartsList[i];
                        break;
                    }
                }
                if (foundPart) {
                    if (foundPart.customer_name) {
                        $('#dfmeaFilterCustomer').val(foundPart.customer_name).trigger('change.select2');
                        rebuildModels(foundPart.customer_name, foundPart.model);
                    }
                    if (foundPart.model) {
                        $('#dfmeaFilterModel').val(foundPart.model).trigger('change.select2');
                    }
                }
            }

            isCascading = false;
            triggerFilter();
        });

        $('#dfmeaFilterStatus, #dfmeaFilterRevision').on('change', function () {
            triggerFilter();
        });

        // Tombol Batal / Reset Filter
        $('#btnResetFilterDfmea').on('click', function () {
            isCascading = true;
            $('#dfmeaFilterCustomer').val('').trigger('change.select2');
            rebuildModels('');
            $('#dfmeaFilterModel').val('').trigger('change.select2');
            rebuildParts('', '');
            $('#dfmeaFilterPart').val('').trigger('change.select2');
            $('#dfmeaFilterStatus').val('').trigger('change.select2');
            $('#dfmeaFilterRevision').val('').trigger('change.select2');
            isCascading = false;
            triggerFilter();
        });

        // Inisialisasi status tombol saat pertama load
        updateResetButtonVisibility();

        // Sesuaikan lebar kolom DataTables saat tab berubah
        $('a[data-toggle="tab"], a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
            if ($.fn.DataTable) {
                $($.fn.dataTable.tables(true)).DataTable().columns.adjust().responsive.recalc();
            }
        });
    });
</script>
@endpush

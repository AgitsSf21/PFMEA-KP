@extends('layouts.app-master')

@section('content')
    <form action="{{ route('dfmea.store') }}" method="POST" id="dfmeaForm">
        @csrf

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Create DFMEA Document</h5>
        </div>

        <!-- Header Input -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>DOCUMENT INFORMATION</h6>
                    <span id="importLockBadge" class="badge bg-success text-white border ms-2 py-1 px-2 shadow-sm" style="font-size: 11px; display: none; align-items: center; border-radius: 4px;">
                        <i class="fa fa-lock me-1"></i> Read-only (Imported from Excel)
                    </span>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert"
                        style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"
                            onclick="this.closest('.alert').remove();"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert"
                        style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"
                            onclick="this.closest('.alert').remove();"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row g-3">
                    {{-- Baris 1 --}}
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Document Number <span class="text-danger">*</span></label>
                            <input type="text" name="document_number" id="document_number" class="form-control" required value="{{ old('document_number', $defaultDocNumber ?? '') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                            <input type="date" name="publish_date" id="publish_date" class="form-control" required
                                value="{{ old('publish_date', date('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Customer <span class="text-danger">*</span></label>
                            <select name="customer_name" id="customer_name"
                                class="form-select form-control select2-customer" required>
                                <option value="">-- Pilih Customer --</option>
                                @if(isset($masterCustomers))
                                    @foreach($masterCustomers as $c)
                                        <option value="{{ $c->name }}" {{ old('customer_name') == $c->name ? 'selected' : '' }}>
                                            {{ $c->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Responsible Engineer (PIC Project) <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="responsible_engineer" class="form-control bg-light"
                                required readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                value="{{ old('responsible_engineer', auth()->user()->name ?? '') }}"
                                placeholder="Responsible Engineer">
                        </div>
                    </div>

                    {{-- Baris 2: Urutan Cascading Customer -> Model -> Part Name -> Part Number (Auto-fill) --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Model / Platform <span class="text-danger">*</span></label>
                            <select name="model" id="model_select" class="form-select form-control select2-model" required>
                                <option value="">-- Pilih Model --</option>
                                @if(old('model'))
                                    <option value="{{ old('model') }}" selected>{{ old('model') }}</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Part Name <span class="text-danger">*</span></label>
                            <select name="part_name" id="part_name_select"
                                class="form-select form-control select2-part-name" required>
                                <option value="">-- Pilih Part Name --</option>
                                @if(old('part_name'))
                                    <option value="{{ old('part_name') }}" selected>{{ old('part_name') }}</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Part Number <span class="text-danger">*</span> <small
                                    class="text-muted">(Auto-fill)</small></label>
                            <input type="text" name="part_number" id="part_number_input" class="form-control bg-light"
                                required readonly tabindex="-1"
                                style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                onfocus="this.blur()"
                                value="{{ old('part_number') }}"
                                placeholder="Otomatis terisi dari Part Name..." autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- REVISION SECTION -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-bottom pt-3 pb-2">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>CATATAN REVISI
                    DOKUMEN (RILIS AWAL)</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    {{-- Baris 1: Pilihan Input Utama --}}
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                            <input type="text" name="revision" id="select_revision_dfmea" class="form-control bg-light"
                                required readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                value="No Rev">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Kategori Perubahan Revisi <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-light" readonly tabindex="-1"
                                style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                value="New (Rilis Baru / Awal)">
                            <input type="hidden" name="revision_category" value="new">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Tanggal Revisi <span class="text-danger">*</span></label>
                            <input type="date" name="revision_date" class="form-control bg-light" required readonly tabindex="-1"
                                style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                value="{{ old('revision_date', date('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                {{-- Baris 2: Textarea Deskripsi Full Width --}}
                <div class="row g-3 mt-1">
                    <div class="col-md-12">
                        <div>
                            <label class="form-label fw-semibold">Isi / Uraian Catatan Revisi <small
                                    class="text-muted">(Deskripsi Rilis Awal)</small></label>
                            <textarea name="revision_description" class="form-control bg-light" rows="2"
                                readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                placeholder="Contoh: Dokumen rilis awal (Original Release)">{{ old('revision_description', 'Dokumen rilis awal (Original Release)') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class="card mb-3 shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>DFMEA DATA</h6>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="button" id="btnBatchDeleteDfmea" class="btn btn-sm btn-danger d-none align-items-center"
                        onclick="batchDeleteDfmeaRows()" title="Hapus baris yang dipilih">
                        <i class="fa fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCountDfmea">0</span>)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success d-flex align-items-center"
                        data-toggle="modal" data-target="#importDfmeaExcelModal" data-bs-toggle="modal"
                        data-bs-target="#importDfmeaExcelModal">
                        <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                    </button>
                    <button type="button" id="btnAddRowDfmea" class="btn btn-sm btn-primary" onclick="addRow()" style="display: inline-flex; align-items: center;"><i
                            class="bi bi-plus-circle me-1"></i> Add Row</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center dfmea-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="align-middle text-center" style="width: 75px; min-width: 75px;">
                                    <div class="d-flex flex-column align-items-center justify-content-center flex-nowrap"
                                        style="gap: 2px;">
                                        <input type="checkbox" id="checkAllDfmea"
                                            class="form-check-input select-all-checkbox m-0"
                                            onchange="toggleSelectAllDfmea(this)" title="Pilih Semua Baris"
                                            style="cursor: pointer; width: 16px; height: 16px; position: static !important;">
                                        <span style="font-size: 10px; font-weight: 600; color: #64748b;">No</span>
                                    </div>
                                </th>
                                <th rowspan="2">Part No. / Name / Function</th>
                                <th rowspan="2">Requirement</th>
                                <th rowspan="2">Potential Failure Mode</th>
                                <th rowspan="2">Potential Effect of Failure</th>
                                <th rowspan="2" class="bg-danger-subtle">Sev</th>
                                <th rowspan="2">Class</th>
                                <th rowspan="2">Potential Cause of Failure</th>
                                <th rowspan="2" class="bg-warning-subtle">Occur</th>
                                <th colspan="2" class="bg-primary-subtle">Current Design Control</th>
                                <th rowspan="2" class="bg-warning-subtle">Det</th>
                                <th rowspan="2" class="bg-danger-subtle">S x O</th>
                                <th rowspan="2" class="bg-danger-subtle">RPN</th>
                                <th rowspan="2" class="bg-success-subtle">Recommend Action</th>
                                <th rowspan="2" colspan="2" class="bg-success-subtle">Responsibility / Target Completion
                                    Date</th>
                                <th colspan="5" class="bg-info-subtle">Action Result</th>
                            </tr>
                            <tr>
                                <!-- Current Control -->
                                <th class="bg-primary-subtle">Preventive Control</th>
                                <th class="bg-primary-subtle">Detective Control</th>
                                <!-- Action Result -->
                                <th class="bg-info-subtle">Action Taken</th>
                                <th class="bg-info-subtle">Occ</th>
                                <th class="bg-info-subtle">Det</th>
                                <th class="bg-info-subtle">S x O</th>
                                <th class="bg-info-subtle">RPN</th>
                            </tr>
                        </thead>
                        <tbody id="dfmeaBody">
                            <tr class="dfmea-row">
                                <td class="text-center align-middle"
                                    style="width: 75px; min-width: 75px; position: relative;">
                                    <div class="d-flex align-items-center justify-content-center flex-nowrap"
                                        style="gap: 6px;">
                                        <input type="checkbox" class="form-check-input dfmea-row-checkbox m-0"
                                            onchange="updateBatchDeleteBtnDfmea()"
                                            style="cursor: pointer; width: 16px; height: 16px; position: static !important; margin: 0 !important; float: none !important;">
                                        <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge"
                                            style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">1</span>
                                    </div>
                                </td>
                                <td><textarea name="item_function[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><textarea name="requirement[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><textarea name="failure_mode[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><textarea name="potential_effect[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><input type="number" name="severity[]"
                                        class="form-control form-control-sm rpn-input severity-input col-score" min="1"
                                        max="10"></td>
                                <td><input type="text" name="classification[]"
                                        class="form-control form-control-sm col-score"></td>
                                <td><textarea name="potential_cause[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><input type="number" name="occurrence[]"
                                        class="form-control form-control-sm rpn-input occurrence-input col-score" min="1"
                                        max="10"></td>
                                <td><textarea name="current_prevention[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><textarea name="current_detection[]" class="form-control form-control-sm col-text-long"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><input type="number" name="detection[]"
                                        class="form-control form-control-sm rpn-input detection-input col-score" min="1"
                                        max="10"></td>
                                <td><input type="text"
                                        class="form-control form-control-sm so-result text-center fw-bold col-so" value="-"
                                        readonly></td>
                                <td><input type="number" name="rpn[]" class="form-control form-control-sm rpn-result col-so"
                                        readonly></td>
                                <td><textarea name="recommended_action[]" class="form-control form-control-sm col-text-xl"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><input type="text" name="responsibility[]"
                                        class="form-control form-control-sm col-text-md"></td>
                                <td><input type="date" name="target_date[]" class="form-control form-control-sm col-date">
                                </td>
                                <td><textarea name="action_taken[]" class="form-control form-control-sm col-text-xl"
                                        rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
                                <td><input type="number" name="occurrence_after[]"
                                        class="form-control form-control-sm rpn-after-input occurrence-after-input col-score"
                                        min="1" max="10"></td>
                                <td><input type="number" name="detection_after[]"
                                        class="form-control form-control-sm rpn-after-input detection-after-input col-score"
                                        min="1" max="10"></td>
                                <td><input type="text"
                                        class="form-control form-control-sm so-after-result text-center fw-bold col-so"
                                        value="-" readonly></td>
                                <td><input type="number" name="rpn_after[]"
                                        class="form-control form-control-sm rpn-after-result col-so" readonly></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                    <a href="{{ route('dfmea.index') }}" 
                       class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                       style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                        Back
                    </a>
                    <button type="submit" 
                            class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center" 
                            id="btnSaveDfmea" 
                            style="background-color: #0284c7; border-color: #0284c7; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box;">
                        Save
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- MODAL IMPORT EXCEL DFMEA DATA -->
    <div class="modal fade text-start" id="importDfmeaExcelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
                <form id="dfmeaImportExcelForm" enctype="multipart/form-data"
                    onsubmit="submitDfmeaExcelImportCreate(event)">
                    @csrf
                    <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                        <h6 class="modal-title fw-bold d-flex align-items-center mb-0 text-white">
                            <i class="fa fa-file-excel-o m-r-xs" style="font-size: 16px;"></i>
                            <span>Import Data DFMEA dari Excel</span>
                        </h6>
                        <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal"
                            aria-label="Close"
                            style="opacity: 0.9; font-size: 24px; font-weight: 300; margin: 0; line-height: 1; text-shadow: none; background: transparent; border: none; padding: 0;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info d-flex align-items-start py-2 px-3 mb-3 border-0 shadow-sm"
                            style="font-size: 12.5px; border-radius: 8px;">
                            <i class="fa fa-info-circle text-primary m-r-sm"
                                style="font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                            <div>
                                <strong class="d-block mb-1 text-dark">Panduan Import File:</strong>
                                <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan
                                    datanya langsung dimasukkan ke formulir & tabel DFMEA secara otomatis.</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border"
                            style="border-color: #e2e8f0 !important;">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-file-excel-o text-success m-r-xs" style="font-size: 15px;"></i>
                                <span class="text-dark small fw-semibold">Format Resmi PT X:</span>
                            </div>
                            <a href="{{ route('dfmea.template_excel') }}?v={{ time() }}"
                                class="btn btn-sm btn-outline-success d-inline-flex align-items-center font-bold px-3 py-1"
                                style="border-radius: 6px; font-size: 12px;">
                                <i class="fa fa-download m-r-xs"></i> Download Template (.xlsx)
                            </a>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold d-flex align-items-center mb-1">
                                <i class="fa fa-paperclip text-primary m-r-xs"></i>
                                <span>Pilih File Excel <span class="text-danger">*</span></span>
                            </label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required
                                style="border-radius: 6px;">
                            <div class="form-text text-muted mt-1 d-flex align-items-center" style="font-size: 11.5px;">
                                <i class="fa fa-check-circle text-success m-r-xs"></i>
                                <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>15
                                        MB</strong>)</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 py-3 px-4">
                        <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center px-3"
                            data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                            <i class="fa fa-times-circle m-r-xs"></i> Batal
                        </button>
                        <button type="submit" id="btnSubmitImportExcelCreate"
                            class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm"
                            style="border-radius: 6px;">
                            <i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('stylesheets')
    <style>
        .form-control[readonly],
        input[readonly],
        textarea[readonly],
        #part_number_input[readonly],
        .dfmea-table input[readonly],
        .dfmea-table textarea[readonly] {
            background-color: #f8fafc !important;
            cursor: default !important;
            user-select: all;
            caret-color: transparent !important;
            border-color: #cbd5e1 !important;
        }
        .form-control[readonly]:focus,
        input[readonly]:focus,
        textarea[readonly]:focus,
        #part_number_input[readonly]:focus,
        .dfmea-table input[readonly]:focus,
        .dfmea-table textarea[readonly]:focus {
            outline: none !important;
            box-shadow: none !important;
            border-color: #cbd5e1 !important;
            background-color: #f8fafc !important;
            caret-color: transparent !important;
        }

        .cell-text {
            display: block;
            font-size: 12px;
            line-height: 1.45;
            color: #1e293b;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .dfmea-table td {
            vertical-align: middle;
            padding: 8px 10px !important;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .dfmea-table th {
            font-size: 11px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .dfmea-table .form-check-input,
        .select-all-checkbox,
        .dfmea-row-checkbox {
            position: static !important;
            margin: 0 !important;
            vertical-align: middle !important;
            float: none !important;
            display: inline-block !important;
        }

        .dfmea-table input:not([type="checkbox"]) {
            font-size: 12px;
        }

        .col-text-long {
            min-width: 200px !important;
        }

        .col-text-xl {
            min-width: 220px !important;
        }

        .col-text-md {
            min-width: 150px !important;
        }

        .col-score {
            min-width: 60px !important;
            width: 65px !important;
        }

        .col-so {
            min-width: 65px !important;
            width: 70px !important;
        }

        .col-date {
            min-width: 135px !important;
        }

        .dfmea-table td {
            padding: 4px;
        }

        .table-responsive {
            max-height: 70vh;
            overflow: auto;
        }
    </style>
@endpush

@push('scripts')
    <script>
        var dfmeaMasterParts = @json($masterPartsList ?? []);

        $(document).ready(function () {
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.select2-customer').select2({
                    placeholder: '-- Pilih Customer --',
                    allowClear: false,
                    width: '100%',
                    dropdownAutoWidth: true
                });

                $('.select2-revision').select2({
                    tags: true,
                    placeholder: 'Pilih atau ketik nomor revisi...',
                    allowClear: false,
                    width: '100%',
                    dropdownAutoWidth: true
                });

                $('.select2-model').select2({
                    tags: true,
                    placeholder: '-- Pilih Model --',
                    allowClear: false,
                    width: '100%',
                    dropdownAutoWidth: true
                });

                $('.select2-part-name').select2({
                    tags: true,
                    placeholder: '-- Pilih Part Name --',
                    allowClear: false,
                    width: '100%',
                    dropdownAutoWidth: true
                });
            }

            // Filter parts helper
            function getFilteredParts(custName, modelVal) {
                return dfmeaMasterParts.filter(function (item) {
                    var matchCust = !custName || (item.customer_name && item.customer_name.trim().toLowerCase() === custName.trim().toLowerCase());
                    var matchModel = !modelVal || (item.model && item.model.trim().toLowerCase() === modelVal.trim().toLowerCase());
                    return matchCust && matchModel;
                });
            }

            // Rebuild Model dropdown options based on selected customer
            function rebuildModels(selectedCustomer, preserveModel) {
                var $modelSelect = $('#model_select');
                var currentModel = (preserveModel !== undefined && preserveModel !== null) ? preserveModel : '';

                var parts = dfmeaMasterParts;
                if (selectedCustomer) {
                    parts = parts.filter(function (item) {
                        return item.customer_name && item.customer_name.trim().toLowerCase() === selectedCustomer.trim().toLowerCase();
                    });
                }

                var models = [];
                parts.forEach(function (item) {
                    if (item.model && item.model.trim() !== '') {
                        var m = item.model.trim();
                        if (models.indexOf(m) === -1) {
                            models.push(m);
                        }
                    }
                });
                models.sort();

                $modelSelect.empty();
                $modelSelect.append(new Option('-- Pilih Model --', ''));
                models.forEach(function (m) {
                    $modelSelect.append(new Option(m, m));
                });

                if (currentModel && models.indexOf(currentModel) !== -1) {
                    $modelSelect.val(currentModel);
                } else {
                    $modelSelect.val('');
                }
                $modelSelect.trigger('change.select2');
            }

            // Rebuild Part Name dropdown options based on selected customer & model
            function rebuildPartNames(selectedCustomer, selectedModel, preservePartName) {
                var $partNameSelect = $('#part_name_select');
                var currentPartName = (preservePartName !== undefined && preservePartName !== null) ? preservePartName : '';

                var filtered = getFilteredParts(selectedCustomer, selectedModel);

                // Group counts by part_name to identify parts requiring number disambiguation
                var nameCounts = {};
                filtered.forEach(function (item) {
                    var key = (item.part_name || '').trim();
                    nameCounts[key] = (nameCounts[key] || 0) + 1;
                });

                $partNameSelect.empty();
                $partNameSelect.append(new Option('-- Pilih Part Name --', ''));

                var addedOptions = {};
                filtered.forEach(function (item) {
                    var pName = (item.part_name || '').trim();
                    var pNum = (item.part_number || '').trim();
                    if (!pName) return;

                    var displayLabel = pName;
                    if (nameCounts[pName] > 1 && pNum) {
                        displayLabel = pName + ' (' + pNum + ')';
                    }

                    var optKey = pName + '|' + pNum;
                    if (!addedOptions[optKey]) {
                        addedOptions[optKey] = true;
                        var opt = new Option(displayLabel, pName);
                        $(opt).attr('data-part-number', pNum);
                        $(opt).attr('data-model', item.model || '');
                        $partNameSelect.append(opt);
                    }
                });

                if (currentPartName && $partNameSelect.find("option[value='" + currentPartName + "']").length) {
                    $partNameSelect.val(currentPartName);
                } else {
                    $partNameSelect.val('');
                }
                $partNameSelect.trigger('change.select2');
            }

            // Customer change event -> Strict Cascading Reset
            $('#customer_name').on('change', function () {
                var cust = $(this).val();

                // Clear & Reset Model, Part Name, and Part Number
                $('#model_select').val('').trigger('change.select2');
                $('#part_name_select').val('').trigger('change.select2');
                $('#part_number_input').val('');

                // Rebuild Model options for this Customer (no preserved value)
                rebuildModels(cust, '');
                // Rebuild Part Name options for this Customer with empty Model (no preserved value)
                rebuildPartNames(cust, '', '');
            });

            // Model change event -> Strict Cascading Reset
            $('#model_select').on('change', function () {
                var cust = $('#customer_name').val();
                var modelVal = $(this).val();

                // Clear & Reset Part Name and Part Number
                $('#part_name_select').val('').trigger('change.select2');
                $('#part_number_input').val('');

                // Rebuild Part Name options for this Customer & Model
                rebuildPartNames(cust, modelVal, '');
            });

            // Part Name change event -> Auto-fill / Clear Part Number
            $('#part_name_select').on('change', function () {
                var selectedOpt = $(this).find('option:selected');
                var autoNum = selectedOpt.attr('data-part-number');
                var currentPName = $(this).val();

                if (!currentPName) {
                    $('#part_number_input').val('');
                    return;
                }

                if (autoNum) {
                    $('#part_number_input').val(autoNum);
                } else {
                    var cust = $('#customer_name').val();
                    var modelVal = $('#model_select').val();
                    var matched = dfmeaMasterParts.find(function (p) {
                        var matchCust = !cust || (p.customer_name && p.customer_name.trim().toLowerCase() === cust.trim().toLowerCase());
                        var matchModel = !modelVal || (p.model && p.model.trim().toLowerCase() === modelVal.trim().toLowerCase());
                        var matchName = p.part_name && p.part_name.trim().toLowerCase() === currentPName.trim().toLowerCase();
                        return matchCust && matchModel && matchName;
                    });
                    if (matched && matched.part_number) {
                        $('#part_number_input').val(matched.part_number);
                    } else {
                        $('#part_number_input').val('');
                    }
                }
            });

            // Initialize with initial/old values if available (Form Load)
            var initCustomer = @json(old('customer_name', ''));
            var initModel = @json(old('model', ''));
            var initPartName = @json(old('part_name', ''));
            var initPartNumber = @json(old('part_number', ''));

            if (initCustomer) {
                rebuildModels(initCustomer, initModel);
                rebuildPartNames(initCustomer, initModel, initPartName);
                if (initPartNumber) {
                    $('#part_number_input').val(initPartNumber);
                }
            } else {
                rebuildModels('', '');
                rebuildPartNames('', '', '');
            }
        });

        function calcRPN(row) {
            const s = parseFloat(row.querySelector('[name="severity[]"]')?.value) || 0;
            const o = parseFloat(row.querySelector('[name="occurrence[]"]')?.value) || 0;
            const d = parseFloat(row.querySelector('[name="detection[]"]')?.value) || 0;
            const so = row.querySelector('.so-result');
            const rpn = row.querySelector('[name="rpn[]"]');
            if (so) so.value = (s && o) ? s * o : '-';
            if (rpn) rpn.value = (s && o && d) ? s * o * d : '';
        }

        function calcRPNAfter(row) {
            const s = parseFloat(row.querySelector('[name="severity[]"]')?.value) || 0;
            const o = parseFloat(row.querySelector('[name="occurrence_after[]"]')?.value) || 0;
            const d = parseFloat(row.querySelector('[name="detection_after[]"]')?.value) || 0;
            const so = row.querySelector('.so-after-result');
            const rpn = row.querySelector('[name="rpn_after[]"]');
            if (so) so.value = (s && o) ? s * o : '-';
            if (rpn) rpn.value = (s && o && d) ? s * o * d : '';
        }

        document.getElementById('dfmeaBody').addEventListener('input', function (e) {
            const row = e.target.closest('tr');
            if (!row) return;
            if (e.target.name?.startsWith('severity') || e.target.name?.startsWith('occurrence') || e.target.name?.startsWith('detection')) {
                const name = e.target.name;
                if (name.endsWith('_after[]')) {
                    calcRPNAfter(row);
                } else {
                    calcRPN(row);
                }
            }
        });

        function focusRowInput(btn) {
            const row = btn.closest('tr');
            if (!row) return;
            const firstInput = row.querySelector('input:not([readonly])');
            if (firstInput) {
                firstInput.focus();
                firstInput.select();
                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        // Toggle select all DFMEA checkboxes
        function toggleSelectAllDfmea(masterCheckbox) {
            const tbody = document.getElementById('dfmeaBody');
            if (!tbody) return;
            const checkboxes = tbody.querySelectorAll('.dfmea-row-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = masterCheckbox.checked;
            });
            updateBatchDeleteBtnDfmea();
        }

        // Update batch delete button visibility and count
        function updateBatchDeleteBtnDfmea() {
            const btn = document.getElementById('btnBatchDeleteDfmea');
            if (isDocInfoLocked) {
                if (btn) {
                    btn.classList.remove('d-inline-flex', 'd-flex');
                    btn.classList.add('d-none');
                    btn.style.setProperty('display', 'none', 'important');
                }
                return;
            }
            const tbody = document.getElementById('dfmeaBody');
            if (!tbody) return;
            const checked = tbody.querySelectorAll('.dfmea-row-checkbox:checked');
            const total = tbody.querySelectorAll('.dfmea-row-checkbox');
            const countSpan = document.getElementById('selectedCountDfmea');
            const masterCb = document.getElementById('checkAllDfmea');

            if (countSpan) countSpan.textContent = checked.length;

            if (btn) {
                if (checked.length > 0) {
                    btn.classList.remove('d-none');
                    btn.classList.add('d-inline-flex');
                } else {
                    btn.classList.add('d-none');
                    btn.classList.remove('d-inline-flex');
                }
            }

            if (masterCb) {
                masterCb.checked = (total.length > 0 && checked.length === total.length);
                masterCb.indeterminate = (checked.length > 0 && checked.length < total.length);
            }
        }

        // Batch delete selected DFMEA rows
        function batchDeleteDfmeaRows() {
            const tbody = document.getElementById('dfmeaBody');
            if (!tbody) return;
            const checkedBoxes = Array.from(tbody.querySelectorAll('.dfmea-row-checkbox:checked'));
            const totalRows = tbody.querySelectorAll('tr.dfmea-row').length;

            if (checkedBoxes.length === 0) return;

            const performDelete = () => {
                if (checkedBoxes.length >= totalRows) {
                    // If deleting all rows, keep 1 blank row
                    checkedBoxes.slice(0, -1).forEach(cb => cb.closest('tr').remove());
                    const lastRow = checkedBoxes[checkedBoxes.length - 1].closest('tr');
                    lastRow.querySelectorAll('input').forEach(el => el.value = '');
                    const cb = lastRow.querySelector('.dfmea-row-checkbox');
                    if (cb) cb.checked = false;
                } else {
                    checkedBoxes.forEach(cb => cb.closest('tr').remove());
                }
                reindexDfmeaRows();
                updateBatchDeleteBtnDfmea();
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus ' + checkedBoxes.length + ' Baris Terpilih?',
                    text: 'Baris yang dipilih akan dihapus dari tabel formulir.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(res => {
                    if (res.isConfirmed) {
                        performDelete();
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus ' + checkedBoxes.length + ' baris terpilih?')) {
                    performDelete();
                }
            }
        }

        // Reindex all DFMEA table row numbers (1, 2, 3...)
        function reindexDfmeaRows() {
            const tbody = document.getElementById('dfmeaBody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr.dfmea-row');
            rows.forEach((tr, index) => {
                const badge = tr.querySelector('.row-index-badge');
                if (badge) {
                    badge.textContent = index + 1;
                }
            });
        }

        function addRow() {
            if (isDocInfoLocked) {
                if (typeof showNotification === 'function') {
                    showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
                }
                return;
            }
            const tbody = document.getElementById('dfmeaBody');
            if (!tbody || tbody.rows.length === 0) return;
            const firstRow = tbody.rows[0];
            if (firstRow && (firstRow.querySelector('.cell-text') || firstRow.querySelector('textarea.d-none'))) {
                if (typeof showNotification === 'function') {
                    showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
                }
                return;
            }
            const row = tbody.rows[0].cloneNode(true);
            row.querySelectorAll('input').forEach(el => {
                if (el.type === 'checkbox') {
                    el.checked = false;
                } else if (el.classList.contains('so-result') || el.classList.contains('so-after-result')) {
                    el.value = '-';
                } else {
                    el.value = '';
                }
            });
            row.querySelectorAll('textarea').forEach(el => {
                el.value = '';
            });
            tbody.appendChild(row);
            reindexDfmeaRows();
            updateBatchDeleteBtnDfmea();
        }

        function removeRow(btn) {
            if (isDocInfoLocked) {
                if (typeof showNotification === 'function') {
                    showNotification('Tabel hasil import Excel bersifat read-only. Penghapusan baris dinonaktifkan.', 'warning');
                }
                return;
            }
            const tbody = document.getElementById('dfmeaBody');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
                reindexDfmeaRows();
                updateBatchDeleteBtnDfmea();
            } else {
                alert('At least one row is required.');
            }
        }

        function packDfmeaCreateDetailsJson(form) {
            const formData = new FormData(form);
            let detailData = {};

            // Gather all array inputs into detailData
            for (let [key, value] of formData.entries()) {
                if (key.endsWith('[]')) {
                    let realKey = key.replace('[]', '');
                    if (!detailData[realKey]) detailData[realKey] = [];
                    detailData[realKey].push(value);
                }
            }

            // Insert the JSON payload
            let hiddenInput = form.querySelector('input[name="details_json_payload"]');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'details_json_payload';
                form.appendChild(hiddenInput);
            }
            hiddenInput.value = JSON.stringify(detailData);

            // Disable original array inputs to bypass max_input_vars
            const arrayInputs = form.querySelectorAll('input[name$="[]"], select[name$="[]"], textarea[name$="[]"]');
            arrayInputs.forEach(input => input.disabled = true);
        }

        const dfmeaFormEl = document.getElementById('dfmeaForm');
        if (dfmeaFormEl) {
            dfmeaFormEl.addEventListener('submit', function (e) {
                if (dfmeaFormEl.dataset.swalConfirmed === 'true') {
                    return true;
                }

                e.preventDefault();

                // Check HTML5 validity and report if any required field is missing
                if (typeof dfmeaFormEl.checkValidity === 'function' && !dfmeaFormEl.checkValidity()) {
                    dfmeaFormEl.reportValidity();
                    return false;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Simpan Dokumen DFMEA?',
                        text: 'Pastikan seluruh input & baris analisis DFMEA sudah terisi dengan benar.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#1ab394',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fa fa-check"></i> Ya, Simpan Sekarang',
                        cancelButtonText: '<i class="fa fa-times"></i> Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            dfmeaFormEl.dataset.swalConfirmed = 'true';
                            const saveBtn = document.getElementById('btnSaveDfmea') || dfmeaFormEl.querySelector('button[type="submit"]');
                            if (saveBtn) {
                                saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                            }

                            Swal.fire({
                                title: 'Menyimpan Dokumen DFMEA...',
                                text: 'Mohon tunggu beberapa saat.',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            packDfmeaCreateDetailsJson(dfmeaFormEl);
                            setTimeout(() => {
                                dfmeaFormEl.submit();
                            }, 50);
                        }
                    });
                } else {
                    if (confirm('Are you sure you want to save this DFMEA data?')) {
                        const saveBtn = document.getElementById('btnSaveDfmea') || dfmeaFormEl.querySelector('button[type="submit"]');
                        if (saveBtn) {
                            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                        }
                        packDfmeaCreateDetailsJson(dfmeaFormEl);
                        setTimeout(() => {
                            dfmeaFormEl.submit();
                        }, 50);
                    }
                }
            });
        }

        // Auto-generate Document Number based on publish date
        function fetchAutoDocNumber() {
            const docNumInput = document.getElementById('document_number');
            const pubDateInput = document.getElementById('publish_date');
            if (!docNumInput) return;

            const pubDate = pubDateInput ? pubDateInput.value : '';
            const url = `{{ route('dfmea.generate_doc_number') }}?publish_date=${encodeURIComponent(pubDate)}`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data && data.document_number) {
                        docNumInput.value = data.document_number;
                    }
                })
                .catch(err => console.error('Error auto-generating document number:', err));
        }

        // document.getElementById('publish_date')?.addEventListener('change', fetchAutoDocNumber);

        function submitDfmeaExcelImportCreate(e) {
            e.preventDefault();
            const form = e.target;
            const fileInput = form.querySelector('input[name="file"]');

            if (fileInput && fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                const maxSize = 150 * 1024 * 1024; // 150 MB in bytes
                if (file.size > maxSize) {
                    alert('Ukuran file Excel melebihi batas maksimal 150 MB (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB). Silakan gunakan file dengan ukuran maksimal 150 MB.');
                    return;
                }
            }

            const btn = document.getElementById('btnSubmitImportExcelCreate');
            const formData = new FormData(form);

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Membaca Excel...';

            fetch('{{ route("dfmea.import_excel") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(res => res.json())
                .then(res => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-cloud-arrow-up me-1"></i> Upload & Sync Tabel';

                    if (!res.success) {
                        // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
                        const modalEl = document.getElementById('importDfmeaExcelModal');
                        if (modalEl) {
                            try {
                                if (window.$ && typeof $(modalEl).modal === 'function') {
                                    $(modalEl).modal('hide');
                                } else if (window.bootstrap && window.bootstrap.Modal) {
                                    const modalObj = (typeof window.bootstrap.Modal.getInstance === 'function' && window.bootstrap.Modal.getInstance(modalEl))
                                        || new window.bootstrap.Modal(modalEl);
                                    modalObj.hide();
                                }
                            } catch (e) {}
                            try {
                                const closeBtn = modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]');
                                if (closeBtn && modalEl.classList.contains('show')) {
                                    closeBtn.click();
                                }
                            } catch (e) {}
                            setTimeout(() => {
                                document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                                document.body.classList.remove('modal-open');
                                document.body.style.removeProperty('padding-right');
                                document.body.style.removeProperty('overflow');
                            }, 200);
                        }

                        const title = res.error_type === 'INVALID_TEMPLATE' ? 'Format Template Excel Tidak Sesuai!' : 'Gagal Mengimpor Excel';
                        const message = res.message || 'File Excel yang Anda unggah tidak sesuai dengan format template resmi DFMEA.';
                        const hintHtml = res.hint ? `<div class="alert alert-warning text-start mt-3 mb-0 py-2 px-3 shadow-sm border-0" style="font-size: 12.5px; border-radius: 8px;"><i class="fa fa-info-circle me-1"></i> ${res.hint}</div>` : '';
                        const downloadUrl = res.template_url || '{{ route("dfmea.template_excel") }}';

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: `<span style="font-size: 18px; font-weight: 700; color: #dc2626;">${title}</span>`,
                                html: `
                                    <div style="font-size: 13.5px; color: #475569; line-height: 1.5;" class="text-center">
                                        <p class="mb-2 text-dark font-medium">${message}</p>
                                        ${hintHtml}
                                        <div class="mt-3 p-2 bg-light rounded border text-muted" style="font-size: 12px;">
                                            Silakan unduh template resmi di bawah ini, salin data Anda sesuai struktur kolom yang benar, lalu unggah kembali.
                                        </div>
                                    </div>
                                `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="fa fa-download me-1"></i> Download Template Resmi (.xlsx)',
                                confirmButtonColor: '#16a34a',
                                cancelButtonText: '<i class="fa fa-times me-1"></i> Tutup & Coba Lagi',
                                cancelButtonColor: '#64748b',
                                reverseButtons: true,
                                customClass: {
                                    popup: 'rounded-4 shadow-lg border-0'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = downloadUrl;
                                }
                            });
                        } else {
                            alert(message + (res.hint ? '\n\n' + res.hint : ''));
                        }

                        if (fileInput) fileInput.value = '';
                        return;
                    }

                    // Auto-fill Header Form dari metadata kop Excel jika tersedia
                    if (res.header_info) {
                        const h = res.header_info;
                        if (h.document_number) {
                            const el = document.getElementById('document_number');
                            if (el) el.value = h.document_number;
                        }
                        if (h.customer_name) {
                            const el = document.getElementById('customer_name') || document.querySelector('[name="customer_name"]');
                            if (el) {
                                if (typeof $ !== 'undefined' && $(el).hasClass('select2-hidden-accessible')) {
                                    if (!$(el).find("option[value='" + h.customer_name + "']").length) {
                                        $(el).append(new Option(h.customer_name, h.customer_name, true, true));
                                    }
                                    $(el).val(h.customer_name).trigger('change');
                                } else {
                                    el.value = h.customer_name;
                                }
                            }
                        }
                        if (h.model) {
                            const el = document.getElementById('model_select') || document.querySelector('[name="model"]');
                            if (el) {
                                if (typeof $ !== 'undefined' && $(el).hasClass('select2-hidden-accessible')) {
                                    if (!$(el).find("option[value='" + h.model + "']").length) {
                                        $(el).append(new Option(h.model, h.model, true, true));
                                    }
                                    $(el).val(h.model).trigger('change');
                                } else {
                                    el.value = h.model;
                                }
                            }
                        }
                        if (h.part_name) {
                            const el = document.getElementById('part_name_select') || document.querySelector('[name="part_name"]');
                            if (el) {
                                if (typeof $ !== 'undefined' && $(el).hasClass('select2-hidden-accessible')) {
                                    if (!$(el).find("option[value='" + h.part_name + "']").length) {
                                        $(el).append(new Option(h.part_name, h.part_name, true, true));
                                    }
                                    $(el).val(h.part_name).trigger('change');
                                } else {
                                    el.value = h.part_name;
                                }
                            }
                        }
                        if (h.part_number) {
                            const el = document.getElementById('part_number_input') || document.querySelector('input[name="part_number"]');
                            if (el) el.value = h.part_number;
                        }
                        // Selalu pastikan hasil import berstatus New Release murni (No Rev)
                        const revSelect = document.querySelector('[name="revision"]');
                        if (revSelect) {
                            $(revSelect).val('No Rev').trigger('change');
                        }
                        const revCatSelect = document.querySelector('[name="revision_category"]');
                        if (revCatSelect) {
                            $(revCatSelect).val('new').trigger('change');
                        }
                        const revDescText = document.querySelector('[name="revision_description"]');
                        if (revDescText) {
                            revDescText.value = 'Dokumen rilis awal (Original Release)';
                        }
                        if (h.publish_date) {
                            const el = document.querySelector('input[name="publish_date"]');
                            if (el) el.value = h.publish_date;
                            const revDateEl = document.querySelector('input[name="revision_date"]');
                            if (revDateEl) revDateEl.value = h.publish_date;
                        }
                        if (h.responsible_engineer) {
                            const el = document.querySelector('input[name="responsible_engineer"]');
                            if (el && (!el.value || el.value.trim() === '')) {
                                el.value = h.responsible_engineer;
                            }
                        }
                    }

                    // Pastikan Document Number terisi (jika tidak ada di Excel, auto-generate via API)
                    const docNumInput = document.getElementById('document_number');
                    if (docNumInput && !docNumInput.value.trim()) {
                        fetchAutoDfmeaDocNumber();
                    }

                    function escapeHtml(str) {
                        if (!str) return '';
                        return String(str)
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#039;');
                    }

                    const tbody = document.getElementById('dfmeaBody');
                    tbody.innerHTML = '';

                    res.data.forEach((item, idx) => {
                        const tr = document.createElement('tr');
                        tr.className = 'dfmea-row';

                        // Smart separation for responsibility & target_date
                        let resp = item.responsibility || '';
                        let tDate = item.target_date || '';
                        if (!tDate && resp) {
                            const dateMatches = resp.match(/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/g);
                            if (dateMatches && dateMatches.length > 0) {
                                const validDates = [];
                                dateMatches.forEach(dm => {
                                    const rawD = dm.replace(/[\/\.]/g, '-');
                                    const parsedT = Date.parse(rawD);
                                    if (!isNaN(parsedT)) {
                                        const dObj = new Date(parsedT);
                                        const yyyy = dObj.getFullYear();
                                        const mm = String(dObj.getMonth() + 1).padStart(2, '0');
                                        const dd = String(dObj.getDate()).padStart(2, '0');
                                        validDates.push(`${yyyy}-${mm}-${dd}`);
                                    }
                                });
                                if (validDates.length > 0) {
                                    validDates.sort();
                                    tDate = validDates[validDates.length - 1];
                                }
                                resp = resp.replace(/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/g, '');
                            }
                        }
                        resp = resp.split(/[\r\n]+/).map(s => s.replace(/^[ \t\n\r\/\-|、:,;]+|[ \t\n\r\/\-|、:,;]+$/g, '')).filter(Boolean).join(', ');

                        tr.innerHTML = `
                    <td class="text-center align-middle" style="width: 55px; min-width: 55px;">
                        <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">${idx + 1}</span>
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.item_function || '-')}</span>
                        <textarea name="item_function[]" class="d-none">${escapeHtml(item.item_function || '')}</textarea>
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.requirement || '-')}</span>
                        <textarea name="requirement[]" class="d-none">${escapeHtml(item.requirement || '')}</textarea>
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.failure_mode || '-')}</span>
                        <textarea name="failure_mode[]" class="d-none">${escapeHtml(item.failure_mode || '')}</textarea>
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.potential_effect || '-')}</span>
                        <textarea name="potential_effect[]" class="d-none">${escapeHtml(item.potential_effect || '')}</textarea>
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold">${item.severity || '-'}</span>
                        <input type="number" name="severity[]" value="${item.severity || ''}" class="d-none">
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold text-primary">${escapeHtml(item.classification || '-')}</span>
                        <input type="text" name="classification[]" value="${escapeHtml(item.classification || '')}" class="d-none">
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.potential_cause || '-')}</span>
                        <textarea name="potential_cause[]" class="d-none">${escapeHtml(item.potential_cause || '')}</textarea>
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold">${item.occurrence || '-'}</span>
                        <input type="number" name="occurrence[]" value="${item.occurrence || ''}" class="d-none">
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.current_prevention || '-')}</span>
                        <textarea name="current_prevention[]" class="d-none">${escapeHtml(item.current_prevention || '')}</textarea>
                    </td>
                    <td class="text-start align-middle col-text-long">
                        <span class="cell-text">${escapeHtml(item.current_detection || '-')}</span>
                        <textarea name="current_detection[]" class="d-none">${escapeHtml(item.current_detection || '')}</textarea>
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold">${item.detection || '-'}</span>
                        <input type="number" name="detection[]" value="${item.detection || ''}" class="d-none">
                    </td>
                    <td class="text-center align-middle col-so">
                        <span class="cell-text text-center fw-bold text-dark">${item.so_val || '-'}</span>
                        <input type="hidden" class="so-result" value="${item.so_val || '-'}">
                    </td>
                    <td class="text-center align-middle col-so">
                        <span class="cell-text text-center fw-bold text-danger">${item.rpn_val || '-'}</span>
                        <input type="number" name="rpn[]" value="${item.rpn_val || ''}" class="d-none">
                    </td>
                    <td class="text-start align-middle col-text-xl">
                        <span class="cell-text">${escapeHtml(item.recommended_action || '-')}</span>
                        <textarea name="recommended_action[]" class="d-none">${escapeHtml(item.recommended_action || '')}</textarea>
                    </td>
                    <td class="text-start align-middle col-text-md">
                        <span class="cell-text">${escapeHtml(resp || '-')}</span>
                        <input type="text" name="responsibility[]" value="${escapeHtml(resp)}" class="d-none">
                    </td>
                    <td class="text-center align-middle col-date">
                        <span class="cell-text text-center">${tDate || '-'}</span>
                        <input type="date" name="target_date[]" value="${tDate}" class="d-none">
                    </td>
                    <td class="text-start align-middle col-text-xl">
                        <span class="cell-text">${escapeHtml(item.action_taken || '-')}</span>
                        <textarea name="action_taken[]" class="d-none">${escapeHtml(item.action_taken || '')}</textarea>
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold">${item.occurrence_after || '-'}</span>
                        <input type="number" name="occurrence_after[]" value="${item.occurrence_after || ''}" class="d-none">
                    </td>
                    <td class="text-center align-middle col-score">
                        <span class="cell-text text-center fw-bold">${item.detection_after || '-'}</span>
                        <input type="number" name="detection_after[]" value="${item.detection_after || ''}" class="d-none">
                    </td>
                    <td class="text-center align-middle col-so">
                        <span class="cell-text text-center fw-bold text-dark">${item.so_after_val || '-'}</span>
                        <input type="hidden" class="so-after-result" value="${item.so_after_val || '-'}">
                    </td>
                    <td class="text-center align-middle col-so">
                        <span class="cell-text text-center fw-bold text-success">${item.rpn_after_val || '-'}</span>
                        <input type="number" name="rpn_after[]" value="${item.rpn_after_val || ''}" class="d-none">
                    </td>
                `;

                        if (!tbody.contains(tr)) {
                            tbody.appendChild(tr);
                        }
                    });

                    reindexDfmeaRows();
                    updateBatchDeleteBtnDfmea();

                    // Kunci seluruh informasi dokumen dan sembunyikan kontrol baris saat import
                    lockDocumentInformation();
                    const btnAddRow = document.getElementById('btnAddRowDfmea');
                    if (btnAddRow) {
                        btnAddRow.classList.remove('d-inline-flex', 'd-flex');
                        btnAddRow.classList.add('d-none');
                        btnAddRow.style.setProperty('display', 'none', 'important');
                    }
                    const btnBatchDel = document.getElementById('btnBatchDeleteDfmea');
                    if (btnBatchDel) {
                        btnBatchDel.classList.remove('d-inline-flex', 'd-flex');
                        btnBatchDel.classList.add('d-none');
                        btnBatchDel.style.setProperty('display', 'none', 'important');
                    }
                    const checkAll = document.getElementById('checkAllDfmea');
                    if (checkAll) {
                        const parentTh = checkAll.closest('th');
                        if (parentTh) {
                            parentTh.innerHTML = '<span class="fw-bold text-muted" style="font-size: 11px;">No</span>';
                            parentTh.style.width = '55px';
                            parentTh.style.minWidth = '55px';
                        } else {
                            checkAll.remove();
                        }
                    }

                    // Close modal safely across jQuery and Bootstrap
                    const modalEl = document.getElementById('importDfmeaExcelModal');
                    try {
                        if (window.$ && typeof $(modalEl).modal === 'function') {
                            $(modalEl).modal('hide');
                        } else if (window.bootstrap && window.bootstrap.Modal) {
                            if (typeof window.bootstrap.Modal.getInstance === 'function') {
                                const modalObj = window.bootstrap.Modal.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
                                modalObj.hide();
                            } else if (typeof window.bootstrap.Modal === 'function') {
                                new window.bootstrap.Modal(modalEl).hide();
                            }
                        }
                    } catch (err) { }
                    try {
                        const closeBtn = modalEl ? modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]') : null;
                        if (closeBtn && modalEl && modalEl.classList.contains('show')) {
                            closeBtn.click();
                        }
                    } catch (e) { }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message || 'Data Excel berhasil disinkronkan ke tabel!',
                            confirmButtonColor: '#1ab394',
                            timer: 2500,
                            timerProgressBar: true
                        });
                    } else {
                        alert(res.message);
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-cloud-arrow-up me-1"></i> Upload & Sync Tabel';
                    console.error(err);

                    // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
                    const modalEl = document.getElementById('importDfmeaExcelModal');
                    if (modalEl) {
                        try {
                            if (window.$ && typeof $(modalEl).modal === 'function') {
                                $(modalEl).modal('hide');
                            } else if (window.bootstrap && window.bootstrap.Modal) {
                                const modalObj = (typeof window.bootstrap.Modal.getInstance === 'function' && window.bootstrap.Modal.getInstance(modalEl))
                                    || new window.bootstrap.Modal(modalEl);
                                modalObj.hide();
                            }
                        } catch (e) {}
                        try {
                            const closeBtn = modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]');
                            if (closeBtn && modalEl.classList.contains('show')) {
                                closeBtn.click();
                            }
                        } catch (e) {}
                        setTimeout(() => {
                            document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                            document.body.classList.remove('modal-open');
                            document.body.style.removeProperty('padding-right');
                            document.body.style.removeProperty('overflow');
                        }, 200);
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Membaca File',
                            text: 'Terjadi kesalahan server saat membaca file Excel.',
                            confirmButtonColor: '#1ab394'
                        });
                    } else {
                        alert('Terjadi kesalahan server saat membaca file Excel.');
                    }
                });
        }

        // Auto-generate DFMEA Document Number based on publish date
        function fetchAutoDfmeaDocNumber() {
            const docNumInput = document.getElementById('document_number');
            const publishDateInput = document.getElementById('publish_date');
            if (!docNumInput) return;

            const btnRefresh = document.getElementById('btn_refresh_dfmea_num');
            if (btnRefresh) {
                btnRefresh.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            }

            const publishDate = publishDateInput ? publishDateInput.value : '';
            const url = `{{ route('dfmea.generate_doc_number') }}?publish_date=${encodeURIComponent(publishDate)}`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data && data.document_number) {
                        docNumInput.value = data.document_number;
                    }
                })
                .catch(err => console.error('Error auto-generating DFMEA document number:', err))
                .finally(() => {
                    if (btnRefresh) {
                        btnRefresh.innerHTML = '<i class="fa fa-refresh"></i>';
                    }
                });
        }

        // Lock & Unlock Document Information after Import
        let isDocInfoLocked = false;

        function lockDocumentInformation() {
            isDocInfoLocked = true;

            // Inputs to make readonly
            const inputs = [
                document.getElementById('document_number'),
                document.getElementById('publish_date'),
                document.querySelector('input[name="responsible_engineer"]'),
                document.getElementById('part_number_input'),
                document.querySelector('input[name="revision_date"]'),
                document.querySelector('textarea[name="revision_description"]')
            ];
            inputs.forEach(el => {
                if (el) {
                    el.setAttribute('readonly', 'readonly');
                    el.setAttribute('tabindex', '-1');
                    el.classList.add('bg-light');
                    el.style.backgroundColor = '#f8fafc';
                    el.style.cursor = 'default';
                    el.style.caretColor = 'transparent';
                    el.style.pointerEvents = 'none';
                }
            });

            // Selects to lock (pointer-events none agar nilai tetap terkirim saat form submit)
            const selects = [
                document.getElementById('customer_name'),
                document.getElementById('model_select'),
                document.getElementById('part_name_select'),
                document.getElementById('select_revision_dfmea'),
                document.querySelector('select[name="revision_category"]')
            ];
            selects.forEach(el => {
                if (el) {
                    el.style.pointerEvents = 'none';
                    el.style.backgroundColor = '#f1f5f9';
                    el.style.cursor = 'not-allowed';
                    el.setAttribute('tabindex', '-1');

                    // Handle Select2 container if present
                    const s2 = el.nextElementSibling;
                    if (s2 && s2.classList.contains('select2-container')) {
                        s2.style.pointerEvents = 'none';
                        s2.style.cursor = 'not-allowed';
                        const s2Selection = s2.querySelector('.select2-selection');
                        if (s2Selection) {
                            s2Selection.style.backgroundColor = '#f1f5f9';
                            s2Selection.style.borderColor = '#cbd5e1';
                        }
                    }
                }
            });

            // Kunci seluruh input dan textarea di tabel baris detail DFMEA
            const tableInputs = document.querySelectorAll('#dfmeaBody input:not([type="checkbox"]), #dfmeaBody textarea, #dfmeaBody select');
            tableInputs.forEach(el => {
                el.setAttribute('readonly', 'readonly');
                el.classList.add('bg-light');
                el.style.backgroundColor = '#f8fafc';
            });

            // Tampilkan badge locked
            const badge = document.getElementById('importLockBadge');
            if (badge) badge.style.display = 'inline-flex';
        }

        // document.getElementById('publish_date')?.addEventListener('change', fetchAutoDfmeaDocNumber);
    </script>
@endpush
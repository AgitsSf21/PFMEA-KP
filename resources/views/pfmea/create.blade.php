@extends('layouts.app-master')

@section('content')
<form action="{{ route('pfmea.store') }}" method="POST" enctype="multipart/form-data" id="pfmeaForm">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Create PFMEA Document</h4>
        <a href="{{ route('pfmea.create_excel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Create by Excel
        </a>
    </div>

    <!-- Header Input -->
    <div class="card mb-3">
        <div class="card-header fw-bold d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span><i class="bi bi-clipboard-check me-2"></i>Planning & Preparation (Step 1)</span>
                <span id="pfmeaImportLockBadge" class="badge bg-success text-white border ms-2 py-1 px-2 shadow-sm" style="font-size: 11px; display: none; align-items: center; border-radius: 4px;">
                    <i class="fa fa-lock me-1"></i> Read-only (Imported from Excel)
                </span>
            </div>
        </div>

        <div class="card-body">
            <!-- Error Messages -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Validation Error!</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" onclick="this.closest('.alert').remove();">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row g-3">
                <!-- LEFT COLUMN -->
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control form-control-sm bg-light @error('company_name') is-invalid @enderror"
                               value="{{ old('company_name', 'PT X') }}" readonly required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Plant Location <span class="text-danger">*</span></label>
                        <input type="text" name="plant_location" id="plant_location" class="form-control form-control-sm bg-light @error('plant_location') is-invalid @enderror"
                               value="{{ old('plant_location', 'Kawasan Industri Mitra Karawang') }}" readonly required>
                        @error('plant_location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <select name="customer_name" id="customer_name" class="form-select form-control form-control-sm select2-customer @error('customer_name') is-invalid @enderror" required>
                            <option value="">-- Pilih Customer --</option>
                            @if(isset($masterCustomers))
                                @foreach($masterCustomers as $c)
                                    <option value="{{ $c->name }}" {{ old('customer_name') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Model Year / Platform <span class="text-danger">*</span></label>
                        <input type="text" name="model_year" class="form-control form-control-sm @error('model_year') is-invalid @enderror"
                               value="{{ old('model_year') }}" placeholder="Enter model year" required>
                        @error('model_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- MIDDLE COLUMN -->
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control form-control-sm @error('subject') is-invalid @enderror"
                               value="{{ old('subject') }}" placeholder="Enter subject" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">PFMEA Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="pfmea_start" id="pfmea_start" class="form-control form-control-sm @error('pfmea_start') is-invalid @enderror"
                               value="{{ old('pfmea_start', date('Y-m-d')) }}" required>
                        @error('pfmea_start')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Cross Functional Team (Dept / Team)</label>
                        <input type="text" name="cross_functional" id="cross_functional" class="form-control form-control-sm bg-light" value="{{ old('cross_functional', 'PCE, QA, NPD, Produksi, PPIC') }}" readonly>
                        @error('cross_functional')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">PFMEA ID Number <span class="text-danger">*</span></label>
                        <input type="text" name="pfmea_number" id="pfmea_number" class="form-control form-control-sm @error('pfmea_number') is-invalid @enderror"
                               value="{{ old('pfmea_number', $defaultDocNumber ?? '') }}" required>
                        @error('pfmea_number')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Process Responsibility <span class="text-danger">*</span></label>
                        <input type="text" name="process_responsibility" class="form-control form-control-sm bg-light @error('process_responsibility') is-invalid @enderror"
                               value="{{ old('process_responsibility', auth()->user()->name ?? 'Fajar Pratama') }}" readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;" required>
                        @error('process_responsibility')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Confidentiality Level <span class="text-danger">*</span></label>
                        <input type="text" name="confidentiality_level" id="confidentiality_level" class="form-control form-control-sm bg-light @error('confidentiality_level') is-invalid @enderror"
                               value="{{ old('confidentiality_level', 'Public') }}" readonly required>
                        @error('confidentiality_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- REVISION SECTION -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white border-bottom pt-3 pb-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>CATATAN REVISI DOKUMEN (RILIS AWAL)</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                {{-- Baris 1: Pilihan Input Utama --}}
                <div class="col-md-3">
                    <div class="mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                        <input type="text" name="revision" id="select_revision_pfmea" class="form-control form-control-sm bg-light"
                            required readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                            value="No Rev">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Kategori Perubahan Revisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm bg-light" readonly tabindex="-1"
                            style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                            value="New (Rilis Baru / Awal)">
                        <input type="hidden" name="revision_category" value="new">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Tanggal Revisi <span class="text-danger">*</span></label>
                        <input type="date" name="pfmea_revision" class="form-control form-control-sm bg-light" required readonly tabindex="-1"
                            style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                            value="{{ old('pfmea_revision', date('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            {{-- Baris 2: Textarea Deskripsi Full Width --}}
            <div class="row g-3 mt-1">
                <div class="col-md-12">
                    <div>
                        <label class="form-label fw-semibold">Isi / Uraian Catatan Revisi <small class="text-muted">(Deskripsi Rilis Awal)</small></label>
                        <textarea name="revision_description" class="form-control form-control-sm bg-light" rows="2"
                            readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                            placeholder="Contoh: Dokumen rilis awal (Original Release)">{{ old('revision_description', 'Dokumen rilis awal (Original Release)') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FMEA TABLE SECTION -->
    <div class="card mb-3">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-2 d-flex justify-content-between align-items-center fw-bold">
            <div><i class="bi bi-table me-2"></i>PFMEA Analysis Data (Steps 2-6)</div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" id="btnBatchDeletePfmea" class="btn btn-sm btn-danger d-none align-items-center" onclick="batchDeletePfmeaRows()" title="Hapus baris yang dipilih">
                    <i class="fa fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCountPfmea">0</span>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" data-toggle="modal" data-target="#importPfmeaExcelModal" data-bs-toggle="modal" data-bs-target="#importPfmeaExcelModal" style="border-radius: 6px;">
                    <i class="fa fa-file-excel-o m-r-xs"></i> Import Excel
                </button>
                <button type="button" id="btnAddRowPfmea" class="btn btn-primary btn-sm" onclick="addRow()" style="display: inline-flex; align-items: center; border-radius: 6px;">
                    <i class="fa fa-plus m-r-xs"></i> Add Row
                </button>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center fmea-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle bg-light text-muted" style="width: 75px; min-width: 75px;">
                                <div class="d-flex flex-column align-items-center justify-content-center flex-nowrap" style="gap: 2px;">
                                    <input type="checkbox" id="checkAllPfmea" class="form-check-input select-all-checkbox m-0" onchange="toggleSelectAllPfmea(this)" title="Pilih Semua Baris" style="cursor: pointer; width: 16px; height: 16px; position: static !important;">
                                    <span style="font-size: 10px; font-weight: 600; color: #64748b;">No</span>
                                </div>
                            </th>

                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">
                                Structure Analysis (Step 2)
                            </th>

                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">
                                Function Analysis (Step 3)
                            </th>

                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">
                                Failure Analysis (Step 4)
                            </th>

                            <th colspan="8" class="bg-light border-bottom text-muted text-uppercase tracking-wide">
                                Risk Analysis (Step 5)
                            </th>

                            <th colspan="13" class="bg-light border-bottom text-muted text-uppercase tracking-wide">Optimization (Step 6)</th>
                        </tr>

                        <tr class="bg-light text-secondary small fw-semibold">
                            <!-- Structure Analysis -->
                            <th style="min-width: 160px;">1. Process Item</th>
                            <th style="min-width: 160px;">2. Process Step</th>
                            <th style="min-width: 180px;">3. Process Work Element</th>

                            <!-- Function Analysis -->
                            <th style="min-width: 200px;">1. Function of Process</th>
                            <th style="min-width: 200px;">2. Function of Product</th>
                            <th style="min-width: 200px;">3. Function of Work</th>

                            <!-- Failure Analysis -->
                            <th style="min-width: 200px;">1. Failure Mode</th>
                            <th style="min-width: 180px;">2. Failure Effects (FE)</th>
                            <th class="vertical-text" style="min-width: 45px;">Severity (S)</th>

                            <!-- Risk Analysis -->
                            <th style="min-width: 200px;">3. Failure Cause (FC)</th>
                            <th style="min-width: 180px;">Current Prevention</th>
                            <th class="vertical-text" style="min-width: 45px;">Occurrence (O)</th>
                            <th style="min-width: 180px;">Current Detection</th>
                            <th class="vertical-text" style="min-width: 45px;">Detection (D)</th>
                            <th class="vertical-text" style="min-width: 65px;">PFMEA AP</th>
                            <th class="vertical-text" style="min-width: 65px;">Special Char</th>
                            <th class="vertical-text" style="min-width: 50px;">Rank</th>

                            <!-- Optimization -->
                            <th style="min-width: 180px;">Prevention Action</th>
                            <th style="min-width: 180px;">Detection Action</th>
                            <th style="min-width: 150px;">Responsible Person</th>
                            <th style="min-width: 130px;">Target Date</th>
                            <th style="min-width: 110px;">Status</th>
                            <th style="min-width: 180px;">Action Taken</th>
                            <th style="min-width: 130px;">Completion Date</th>
                            <th class="vertical-text" style="min-width: 45px;">New S</th>
                            <th class="vertical-text" style="min-width: 45px;">New O</th>
                            <th class="vertical-text" style="min-width: 45px;">New D</th>
                            <th class="vertical-text" style="min-width: 55px;">Sp Prod</th>
                            <th class="vertical-text" style="min-width: 75px;">PFMEA AP Opt</th>
                            <th style="min-width: 160px;">Remarks</th>
                        </tr>
                    </thead>

                    <tbody id="fmeaBody">
                        <tr class="fmea-row">
                            <td class="text-center align-middle" style="width: 75px; min-width: 75px; position: relative;">
                                <div class="d-flex align-items-center justify-content-center flex-nowrap" style="gap: 6px;">
                                    <input type="checkbox" class="form-check-input pfmea-row-checkbox m-0" onchange="updateBatchDeleteBtnPfmea()" style="cursor: pointer; width: 16px; height: 16px; position: static !important; margin: 0 !important; float: none !important;">
                                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">1</span>
                                </div>
                            </td>
                            <td class="text-wrap"><textarea name="process_item[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="process_step[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="process_work[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="function_of_process[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="function_of_product[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="function_of_work[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="failure_mode[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="failure_effect[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><input type="number" name="severity[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><textarea name="failure_cause[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="current_prevention[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><input type="number" name="occurrence[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><input type="text" name="current_detection[]" class="form-control form-control-sm"></td>
                            <td><input type="number" name="detection[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><input type="text" name="pfmea_ap[]" class="form-control form-control-sm" maxlength="1"></td>
                            <td><input type="text" name="special_characteristics[]" class="form-control form-control-sm" maxlength="1"></td>
                            <td><input type="text" name="pfmea_rank[]" class="form-control form-control-sm" maxlength="1"></td>
                            <td><textarea name="prevention_action[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><textarea name="detection_action[]" class="form-control form-control-sm auto-wrap" rows="1"></textarea></td>
                            <td><input type="text" name="responsible_person[]" class="form-control form-control-sm"></td>
                            <td><input type="date" name="target_completion[]" class="form-control form-control-sm"></td>
                            <td><input type="text" name="status[]" class="form-control form-control-sm"></td>
                            <td><input type="text" name="action_taken[]" class="form-control form-control-sm"></td>
                            <td><input type="date" name="completion_date[]" class="form-control form-control-sm"></td>
                            <td><input type="number" name="new_severity[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><input type="number" name="new_occurrence[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><input type="number" name="new_detection[]" class="form-control form-control-sm" min="0" max="10"></td>
                            <td><input type="text" name="sp_product[]" class="form-control form-control-sm" maxlength="1"></td>
                            <td><input type="text" name="pfmea_ap_optimization[]" class="form-control form-control-sm" maxlength="1"></td>
                            <td><input type="text" name="remark[]" class="form-control form-control-sm"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                <a href="{{ route('pfmea.index') }}" 
                   class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                   style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                    Back
                </a>
                <button type="submit" 
                        class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center" 
                        id="btnSavePfmea" 
                        style="background-color: #0284c7; border-color: #0284c7; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box;">
                    Save
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('stylesheets')
<style>
.form-control[readonly],
input[readonly],
textarea[readonly],
.fmea-table input[readonly],
.fmea-table textarea[readonly] {
    background-color: #f8fafc !important;
    cursor: default !important;
    user-select: all;
    caret-color: transparent !important;
    border-color: #cbd5e1 !important;
}
.form-control[readonly]:focus,
input[readonly]:focus,
textarea[readonly]:focus,
.fmea-table input[readonly]:focus,
.fmea-table textarea[readonly]:focus {
    outline: none !important;
    box-shadow: none !important;
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    caret-color: transparent !important;
}
.auto-wrap {
    resize: vertical;
    white-space: normal;
    word-wrap: break-word;
}

.cell-text {
    display: block;
    font-size: 12px;
    line-height: 1.45;
    color: #1e293b;
    white-space: pre-wrap;
    word-break: break-word;
}

.fmea-table td {
    vertical-align: middle;
    padding: 8px 10px !important;
}

.form-label {
    font-weight: 500;
    margin-bottom: 0.25rem;
    font-size: 12px;
    color: #495057;
}

.card-header {
    font-size: 13px;
    padding: 0.5rem 1rem;
    background-color: #f8f9fa;
}

.document-item {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
    margin-bottom: 0.75rem;
    border: 1px solid #dee2e6;
}

.btn-icon {
    width: 38px;
    height: 38px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.fmea-table th {
    font-size: 11px;
    padding: 6px 4px !important;
    vertical-align: middle;
    white-space: nowrap;
}

.fmea-table .form-check-input,
.select-all-checkbox,
.pfmea-row-checkbox {
    position: static !important;
    margin: 0 !important;
    vertical-align: middle !important;
    float: none !important;
    display: inline-block !important;
}

.fmea-table input:not([type="checkbox"]),
.fmea-table select,
.fmea-table textarea {
    min-width: 100px;
    font-size: 11px;
    padding: 3px 6px;
}

.fmea-table td {
    padding: 3px !important;
}

.table-responsive {
    max-height: 70vh;
    overflow: auto;
}
</style>
@endpush

@push('scripts')
<script>
// Add document functionality
let documentActionLocked = false;

document.addEventListener('click', function (e) {

    const addBtn = e.target.closest('.add');
    const removeBtn = e.target.closest('.remove');

    // ===============================
    // ADD DOCUMENT
    // ===============================
    if (addBtn) {

        if (documentActionLocked) return;
        documentActionLocked = true;

        const wrapper = document.getElementById('document-wrapper');
        const currentItem = addBtn.closest('.document-item');
        const newItem = currentItem.cloneNode(true);

        newItem.querySelector('input[type="file"]').value = '';

        wrapper.appendChild(newItem);
        showNotification('Document field added', 'success');

        setTimeout(() => {
            documentActionLocked = false;
        }, 50);
    }

    // ===============================
    // REMOVE DOCUMENT
    // ===============================
    if (removeBtn) {
        const wrapper = document.getElementById('document-wrapper');
        const items = wrapper.querySelectorAll('.document-item');

        if (items.length > 1) {
            removeBtn.closest('.document-item').remove();
            showNotification('Document field removed', 'info');
        } else {
            showNotification('At least one document is required', 'warning');
        }
    }
});

// ===============================
// ===============================
// NOTIFICATION (SWEETALERT2 TOAST)
// ===============================
function showNotification(message, type = 'info') {
    if (typeof window.showToast === 'function') {
        window.showToast(type, message);
    } else if (typeof Swal !== 'undefined') {
        const icon = (type === 'danger') ? 'error' : type;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: message,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
}

// ===============================
// DFMEA SYNC JAVASCRIPT
// ===============================
function escapeHtml(text) {
    if (!text) return '';
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

$(document).ready(function() {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#select_dfmea_sync').select2({
            placeholder: '-- Pilih Dokumen DFMEA (Approved) --',
            allowClear: true,
            width: '100%',
            dropdownAutoWidth: true
        });

        $('.select2-customer').select2({
            placeholder: '-- Pilih Customer --',
            allowClear: false,
            width: '100%',
            dropdownAutoWidth: true
        });

        // When Customer changes, reset Model Year to prevent data mismatch
        $('#customer_name').on('change', function () {
            const modelInput = document.querySelector('input[name="model_year"]');
            if (modelInput) {
                modelInput.value = '';
            }
        });

        $('.select2-revision').select2({
            tags: true,
            placeholder: 'Pilih atau ketik nomor revisi...',
            allowClear: false,
            width: '100%',
            dropdownAutoWidth: true
        });

        window.setCftPreset = function(arr) {
            if (!arr) return;
            if (Array.isArray(arr)) {
                arr = arr.join(', ');
            }
            $('#cross_functional').val(arr);
        };
    }

    const pfmeaForm = document.getElementById('pfmeaForm');
    if (pfmeaForm) {
        pfmeaForm.addEventListener('submit', function (e) {
            const formData = new FormData(pfmeaForm);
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
            let hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'details_json_payload';
            hiddenInput.value = JSON.stringify(detailData);
            pfmeaForm.appendChild(hiddenInput);

            // Disable original array inputs to bypass max_input_vars
            const arrayInputs = pfmeaForm.querySelectorAll('input[name$="[]"], select[name$="[]"], textarea[name$="[]"]');
            arrayInputs.forEach(input => input.disabled = true);

            const btn = document.getElementById('btnSavePfmea');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
            }
        });
    }
});

// ===============================
// IMPORT EXCEL PFMEA SCRIPT
// ===============================
function submitPfmeaExcelImportCreate(e) {
    e.preventDefault();
    const form = document.getElementById('pfmeaImportExcelForm');
    const fileInput = form.querySelector('input[type="file"]');
    const submitBtn = document.getElementById('btnSubmitImportExcelCreate');

    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file Excel terlebih dahulu!');
        return;
    }

    const file = fileInput.files[0];
    const maxSize = 150 * 1024 * 1024; // 150 MB in bytes
    if (file.size > maxSize) {
        alert('Ukuran file Excel melebihi batas maksimal 150 MB (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB). Silakan gunakan file dengan ukuran maksimal 150 MB.');
        return;
    }

    const formData = new FormData(form);

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm m-r-xs"></span> Mengimpor...';

    fetch('{{ route("pfmea.import_excel") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel';

        if (!data.success) {
            // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
            const modalEl = document.getElementById('importPfmeaExcelModal');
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

            const title = data.error_type === 'INVALID_TEMPLATE' ? 'Format Template Excel Tidak Sesuai!' : 'Gagal Mengimpor Excel';
            const message = data.message || 'File Excel yang Anda unggah tidak sesuai dengan format template resmi PFMEA.';
            const hintHtml = data.hint ? `<div class="alert alert-warning text-start mt-3 mb-0 py-2 px-3 shadow-sm border-0" style="font-size: 12.5px; border-radius: 8px;"><i class="fa fa-info-circle me-1"></i> ${data.hint}</div>` : '';
            const downloadUrl = data.template_url || '{{ route("pfmea.template_excel") }}';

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
                alert(message + (data.hint ? '\n\n' + data.hint : ''));
            }

            if (fileInput) fileInput.value = '';
            return;
        }

        // Auto-fill Header Form dari metadata kop Excel jika tersedia
        const h = data.header || data.header_info;
        if (h) {
            if (h.company_name) {
                const el = document.querySelector('input[name="company_name"]');
                if (el) el.value = 'PT X';
            }
            const plantEl = document.querySelector('input[name="plant_location"]');
            if (plantEl) {
                plantEl.value = 'Kawasan Industri Mitra Karawang';
                plantEl.readOnly = true;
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
            if (h.model_year) {
                const el = document.querySelector('input[name="model_year"]');
                if (el) el.value = h.model_year;
            }
            const subjectEl = document.querySelector('input[name="subject"]');
            if (subjectEl) {
                if (h.subject && h.subject.trim()) {
                    subjectEl.value = h.subject.trim();
                } else if (data.data && data.data.length > 0 && data.data[0].process_item && data.data[0].process_item.trim()) {
                    subjectEl.value = data.data[0].process_item.trim() + ' Process';
                } else if (!subjectEl.value.trim()) {
                    subjectEl.value = 'Process Analysis';
                }
            }
            if (h.pfmea_start) {
                const el = document.querySelector('input[name="pfmea_start"]');
                if (el) el.value = h.pfmea_start;
                if (!h.pfmea_revision) {
                    const revEl = document.querySelector('input[name="pfmea_revision"]');
                    if (revEl) revEl.value = h.pfmea_start;
                }
            }
            if (h.cross_functional) {
                const el = document.querySelector('input[name="cross_functional"]');
                if (el && !el.readOnly) {
                    if (typeof setCftPreset === 'function') {
                        setCftPreset(h.cross_functional);
                    } else {
                        el.value = h.cross_functional;
                    }
                }
            }
            if (h.pfmea_number) {
                const el = document.querySelector('input[name="pfmea_number"]');
                if (el) el.value = h.pfmea_number;
            }
            if (h.process_responsibility) {
                const el = document.querySelector('input[name="process_responsibility"]');
                if (el && (!el.value || el.value.trim() === '')) el.value = h.process_responsibility;
            }
            if (h.confidentiality_level) {
                const el = document.querySelector('input[name="confidentiality_level"]');
                if (el && !el.readOnly) el.value = h.confidentiality_level;
            }
            if (h.pfmea_revision) {
                const el = document.querySelector('input[name="pfmea_revision"]');
                if (el) el.value = h.pfmea_revision;
            }
            // Selalu pastikan hasil import berstatus New Release murni (No Rev)
            const el = document.querySelector('[name="revision"]');
            if (el) {
                $(el).val('No Rev').trigger('change');
            }
            const revCatEl = document.querySelector('[name="revision_category"]');
            if (revCatEl) {
                $(revCatEl).val('new').trigger('change');
            }
            const revDescEl = document.querySelector('[name="revision_description"]');
            if (revDescEl) {
                revDescEl.value = 'Dokumen rilis awal (Original Release)';
            }
        }

        // Pastikan PFMEA ID Number terisi (jika tidak ada di Excel, auto-generate via API atau default)
        const pfmeaDocNumInput = document.getElementById('pfmea_number');
        if (pfmeaDocNumInput && !pfmeaDocNumInput.value.trim()) {
            if (typeof fetchAutoPfmeaDocNumber === 'function') {
                fetchAutoPfmeaDocNumber();
            } else {
                pfmeaDocNumInput.value = '{{ $defaultDocNumber ?? "" }}';
            }
        }

        const tbody = document.getElementById('fmeaBody');
        tbody.innerHTML = '';

        data.data.forEach((row, idx) => {
            const tr = document.createElement('tr');
            tr.className = 'fmea-row';
            tr.innerHTML = `
                <td class="text-center align-middle" style="width: 55px; min-width: 55px;">
                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">${idx + 1}</span>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.process_item || '-')}</span>
                    <textarea name="process_item[]" class="d-none">${escapeHtml(row.process_item || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.process_step || '-')}</span>
                    <textarea name="process_step[]" class="d-none">${escapeHtml(row.process_step || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.process_work || '-')}</span>
                    <textarea name="process_work[]" class="d-none">${escapeHtml(row.process_work || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.function_of_process || '-')}</span>
                    <textarea name="function_of_process[]" class="d-none">${escapeHtml(row.function_of_process || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.function_of_product || '-')}</span>
                    <textarea name="function_of_product[]" class="d-none">${escapeHtml(row.function_of_product || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.function_of_work || '-')}</span>
                    <textarea name="function_of_work[]" class="d-none">${escapeHtml(row.function_of_work || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.failure_mode || '-')}</span>
                    <textarea name="failure_mode[]" class="d-none">${escapeHtml(row.failure_mode || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.failure_effect || '-')}</span>
                    <textarea name="failure_effect[]" class="d-none">${escapeHtml(row.failure_effect || '')}</textarea>
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.severity || '-'}</span>
                    <input type="number" name="severity[]" value="${row.severity || ''}" class="d-none">
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.failure_cause || '-')}</span>
                    <textarea name="failure_cause[]" class="d-none">${escapeHtml(row.failure_cause || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.current_prevention || '-')}</span>
                    <textarea name="current_prevention[]" class="d-none">${escapeHtml(row.current_prevention || '')}</textarea>
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.occurrence || '-'}</span>
                    <input type="number" name="occurrence[]" value="${row.occurrence || ''}" class="d-none">
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.current_detection || '-')}</span>
                    <input type="text" name="current_detection[]" value="${escapeHtml(row.current_detection || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.detection || '-'}</span>
                    <input type="number" name="detection[]" value="${row.detection || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold text-primary">${escapeHtml(row.pfmea_ap || '-')}</span>
                    <input type="text" name="pfmea_ap[]" value="${escapeHtml(row.pfmea_ap || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center">${escapeHtml(row.special_characteristics || '-')}</span>
                    <input type="text" name="special_characteristics[]" value="${escapeHtml(row.special_characteristics || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${escapeHtml(row.pfmea_rank || '-')}</span>
                    <input type="text" name="pfmea_rank[]" value="${escapeHtml(row.pfmea_rank || '')}" class="d-none">
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.prevention_action || '-')}</span>
                    <textarea name="prevention_action[]" class="d-none">${escapeHtml(row.prevention_action || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.detection_action || '-')}</span>
                    <textarea name="detection_action[]" class="d-none">${escapeHtml(row.detection_action || '')}</textarea>
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.responsible_person || '-')}</span>
                    <input type="text" name="responsible_person[]" value="${escapeHtml(row.responsible_person || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center">${row.target_completion || '-'}</span>
                    <input type="date" name="target_completion[]" value="${row.target_completion || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center">${escapeHtml(row.status || '-')}</span>
                    <input type="text" name="status[]" value="${escapeHtml(row.status || '')}" class="d-none">
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.action_taken || '-')}</span>
                    <input type="text" name="action_taken[]" value="${escapeHtml(row.action_taken || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center">${row.completion_date || '-'}</span>
                    <input type="date" name="completion_date[]" value="${row.completion_date || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.new_severity || '-'}</span>
                    <input type="number" name="new_severity[]" value="${row.new_severity || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.new_occurrence || '-'}</span>
                    <input type="number" name="new_occurrence[]" value="${row.new_occurrence || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold">${row.new_detection || '-'}</span>
                    <input type="number" name="new_detection[]" value="${row.new_detection || ''}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center">${escapeHtml(row.sp_product || '-')}</span>
                    <input type="text" name="sp_product[]" value="${escapeHtml(row.sp_product || '')}" class="d-none">
                </td>
                <td class="text-center align-middle">
                    <span class="cell-text text-center fw-bold text-success">${escapeHtml(row.pfmea_ap_optimization || '-')}</span>
                    <input type="text" name="pfmea_ap_optimization[]" value="${escapeHtml(row.pfmea_ap_optimization || '')}" class="d-none">
                </td>
                <td class="text-start align-middle">
                    <span class="cell-text">${escapeHtml(row.remark || '-')}</span>
                    <input type="text" name="remark[]" value="${escapeHtml(row.remark || '')}" class="d-none">
                </td>
            `;
            tbody.appendChild(tr);
        });

        reindexPfmeaRows();
        updateBatchDeleteBtnPfmea();

        // Kunci seluruh informasi dokumen dan sembunyikan kontrol manipulasi baris saat import
        lockPfmeaDocumentInformation();
        const btnAddRow = document.getElementById('btnAddRowPfmea');
        if (btnAddRow) {
            btnAddRow.classList.remove('d-inline-flex', 'd-flex');
            btnAddRow.classList.add('d-none');
            btnAddRow.style.setProperty('display', 'none', 'important');
        }
        const btnBatchDel = document.getElementById('btnBatchDeletePfmea');
        if (btnBatchDel) {
            btnBatchDel.classList.remove('d-inline-flex', 'd-flex');
            btnBatchDel.classList.add('d-none');
            btnBatchDel.style.setProperty('display', 'none', 'important');
        }
        const checkAll = document.getElementById('checkAllPfmea');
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

        // Close modal safely across jQuery and Bootstrap versions
        const modalEl = document.getElementById('importPfmeaExcelModal');
        try {
            if (typeof $ !== 'undefined' && typeof $('#importPfmeaExcelModal').modal === 'function') {
                $('#importPfmeaExcelModal').modal('hide');
            } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                if (typeof bootstrap.Modal.getInstance === 'function') {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                    else new bootstrap.Modal(modalEl).hide();
                } else if (typeof bootstrap.Modal === 'function') {
                    new bootstrap.Modal(modalEl).hide();
                }
            }
        } catch (e) {
            console.warn('Modal hide error:', e);
        }

        // Fallback dismissal if still visible
        try {
            const closeBtn = modalEl ? modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]') : null;
            if (closeBtn && modalEl && modalEl.classList.contains('show')) {
                closeBtn.click();
            }
        } catch (e) {}

        form.reset();
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message || 'Data Excel berhasil disinkronkan ke formulir & tabel PFMEA!',
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(data.message || 'Berhasil mengimpor data Excel ke tabel!');
        }
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel';

        // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
        const modalEl = document.getElementById('importPfmeaExcelModal');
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
                text: 'Terjadi kesalahan saat memproses file Excel: ' + err.message,
                confirmButtonColor: '#1ab394'
            });
        } else {
            alert('Terjadi kesalahan saat memproses file Excel: ' + err.message);
        }
    });
}

function focusRowInput(btn) {
    const tr = btn.closest('tr');
    if (tr) {
        const firstInput = tr.querySelector('input:not([type="hidden"]), textarea, select');
        if (firstInput) {
            firstInput.focus();
            if (firstInput.select) firstInput.select();
        }
    }
}

// Toggle select all PFMEA checkboxes
function toggleSelectAllPfmea(masterCheckbox) {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.pfmea-row-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = masterCheckbox.checked;
    });
    updateBatchDeleteBtnPfmea();
}

// Update batch delete button visibility and count
function updateBatchDeleteBtnPfmea() {
    const btn = document.getElementById('btnBatchDeletePfmea');
    if (isPfmeaDocInfoLocked) {
        if (btn) {
            btn.classList.remove('d-inline-flex', 'd-flex');
            btn.classList.add('d-none');
            btn.style.setProperty('display', 'none', 'important');
        }
        return;
    }
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checked = tbody.querySelectorAll('.pfmea-row-checkbox:checked');
    const total = tbody.querySelectorAll('.pfmea-row-checkbox');
    const countSpan = document.getElementById('selectedCountPfmea');
    const masterCb = document.getElementById('checkAllPfmea');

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

// Batch delete selected PFMEA rows
function batchDeletePfmeaRows() {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.pfmea-row-checkbox:checked'));
    const totalRows = tbody.querySelectorAll('tr.fmea-row').length;

    if (checkedBoxes.length === 0) return;

    const performDelete = () => {
        if (checkedBoxes.length >= totalRows) {
            // If deleting all rows, keep 1 blank row
            checkedBoxes.slice(0, -1).forEach(cb => cb.closest('tr').remove());
            const lastRow = checkedBoxes[checkedBoxes.length - 1].closest('tr');
            lastRow.querySelectorAll('input, textarea, select').forEach(el => el.value = '');
            const cb = lastRow.querySelector('.pfmea-row-checkbox');
            if (cb) cb.checked = false;
        } else {
            checkedBoxes.forEach(cb => cb.closest('tr').remove());
        }
        reindexPfmeaRows();
        updateBatchDeleteBtnPfmea();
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

// Reindex all PFMEA table row numbers (1, 2, 3...)
function reindexPfmeaRows() {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.fmea-row');
    rows.forEach((tr, index) => {
        const badge = tr.querySelector('.row-index-badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
}

// ADD & REMOVE ROW TABLE FMEA
function addRow() {
    if (isPfmeaDocInfoLocked) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
        }
        return;
    }
    const tbody = document.getElementById('fmeaBody');
    if (!tbody || tbody.rows.length === 0) return;

    // Proteksi: jangan klon baris import read-only
    const firstRow = tbody.rows[0];
    if (firstRow && (firstRow.querySelector('.cell-text') || firstRow.querySelector('textarea.d-none'))) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
        }
        return;
    }

    const row = tbody.rows[0].cloneNode(true);

    // Clear all inputs
    row.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type === 'checkbox') {
            el.checked = false;
        } else {
            el.value = '';
        }
    });

    tbody.appendChild(row);
    reindexPfmeaRows();
    updateBatchDeleteBtnPfmea();
    showNotification('Row added successfully', 'success');
}

// Remove row function
function removeRow(btn) {
    if (isPfmeaDocInfoLocked) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penghapusan baris dinonaktifkan.', 'warning');
        }
        return;
    }
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;

    if (tbody.rows.length > 1 && btn) {
        btn.closest('tr').remove();
        reindexPfmeaRows();
        updateBatchDeleteBtnPfmea();
        showNotification('Row removed', 'info');
    } else if (tbody.rows.length > 1) {
        tbody.deleteRow(tbody.rows.length - 1);
        reindexPfmeaRows();
        updateBatchDeleteBtnPfmea();
        showNotification('Row removed', 'info');
    } else {
        showNotification('At least one row is required', 'warning');
    }
}

// Form submission confirmation & loading indicator
const formEl = document.getElementById('pfmeaForm');
if (formEl) {
    formEl.addEventListener('submit', function(e) {
        if (formEl.dataset.swalConfirmed === 'true') {
            return true;
        }

        e.preventDefault();

        // Check HTML5 validity and report if any required field is missing
        if (typeof formEl.checkValidity === 'function' && !formEl.checkValidity()) {
            formEl.reportValidity();
            return false;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Simpan Dokumen PFMEA?',
                text: 'Pastikan seluruh input data & baris analisis FMEA sudah sesuai.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1ab394',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-check"></i> Ya, Simpan Sekarang',
                cancelButtonText: '<i class="fa fa-times"></i> Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    formEl.dataset.swalConfirmed = 'true';
                    const saveBtn = document.getElementById('btnSavePfmea') || formEl.querySelector('button[type="submit"]');
                    if (saveBtn) {
                        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                    }

                    Swal.fire({
                        title: 'Menyimpan Dokumen PFMEA...',
                        text: 'Mohon tunggu beberapa saat.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    setTimeout(() => {
                        formEl.submit();
                    }, 50);
                }
            });
        } else {
            if (confirm('Are you sure you want to save this PFMEA data?')) {
                const saveBtn = document.getElementById('btnSavePfmea') || formEl.querySelector('button[type="submit"]');
                if (saveBtn) {
                    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                }
                setTimeout(() => {
                    formEl.submit();
                }, 50);
            }
        }
    });
}

// Auto-generate PFMEA Document Number based on start date
function fetchAutoPfmeaDocNumber() {
    const docNumInput = document.getElementById('pfmea_number');
    const startDateInput = document.getElementById('pfmea_start');
    if (!docNumInput) return;

    const btnRefresh = document.getElementById('btn_refresh_pfmea_num');
    if (btnRefresh) {
        btnRefresh.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    }

    const startDate = startDateInput ? startDateInput.value : '';
    const url = `{{ route('pfmea.generate_doc_number') }}?pfmea_start=${encodeURIComponent(startDate)}`;
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data && data.document_number) {
                docNumInput.value = data.document_number;
            }
        })
        .catch(err => console.error('Error auto-generating PFMEA document number:', err))
        .finally(() => {
            if (btnRefresh) {
                btnRefresh.innerHTML = '<i class="fa fa-refresh"></i>';
            }
        });
}

// Lock & Unlock Document Information after Import
let isPfmeaDocInfoLocked = false;

function lockPfmeaDocumentInformation() {
    isPfmeaDocInfoLocked = true;

    // Inputs to make readonly
    const inputs = [
        document.getElementById('pfmea_number'),
        document.getElementById('pfmea_start'),
        document.querySelector('input[name="plant_location"]'),
        document.querySelector('input[name="model_year"]'),
        document.querySelector('input[name="subject"]'),
        document.querySelector('input[name="process_responsibility"]'),
        document.querySelector('input[name="pfmea_revision"]'),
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
        document.getElementById('select_revision_pfmea'),
        document.querySelector('select[name="revision_category"]')
    ];
    selects.forEach(el => {
        if (el) {
            el.style.pointerEvents = 'none';
            el.style.backgroundColor = '#f1f5f9';
            el.style.cursor = 'not-allowed';
            el.setAttribute('tabindex', '-1');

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

    // Kunci seluruh input dan textarea di tabel baris proses PFMEA
    const tableInputs = document.querySelectorAll('#fmeaBody input:not([type="checkbox"]), #fmeaBody textarea, #fmeaBody select');
    tableInputs.forEach(el => {
        el.setAttribute('readonly', 'readonly');
        el.classList.add('bg-light');
        el.style.backgroundColor = '#f8fafc';
    });

    const badge = document.getElementById('pfmeaImportLockBadge');
    if (badge) badge.style.display = 'inline-flex';
}

// document.getElementById('pfmea_start')?.addEventListener('change', fetchAutoPfmeaDocNumber);
</script>

<!-- MODAL IMPORT EXCEL PFMEA DATA -->
<div class="modal fade text-start" id="importPfmeaExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="pfmeaImportExcelForm" enctype="multipart/form-data" onsubmit="submitPfmeaExcelImportCreate(event)">
                @csrf
                <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="modal-title fw-bold d-flex align-items-center mb-0 text-white">
                        <i class="fa fa-file-excel-o m-r-xs" style="font-size: 16px;"></i>
                        <span>Import Data PFMEA dari Excel</span>
                    </h6>
                    <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.9; font-size: 24px; font-weight: 300; margin: 0; line-height: 1; text-shadow: none; background: transparent; border: none; padding: 0;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info d-flex align-items-start py-2 px-3 mb-3 border-0 shadow-sm" style="font-size: 12.5px; border-radius: 8px;">
                        <i class="fa fa-info-circle text-primary m-r-sm" style="font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                        <div>
                            <strong class="d-block mb-1 text-dark">Panduan Import File:</strong>
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan datanya langsung dimasukkan ke formulir & tabel PFMEA secara otomatis.</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-excel-o text-success m-r-xs" style="font-size: 15px;"></i>
                            <span class="text-dark small fw-semibold">Format Resmi PT X:</span>
                        </div>
                        <a href="{{ route('pfmea.template_excel') }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center font-bold px-3 py-1" style="border-radius: 6px; font-size: 12px;">
                            <i class="fa fa-download m-r-xs"></i> Download Template (.xlsx)
                        </a>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-flex align-items-center mb-1">
                            <i class="fa fa-paperclip text-primary m-r-xs"></i>
                            <span>Pilih File Excel <span class="text-danger">*</span></span>
                        </label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="border-radius: 6px;">
                        <div class="form-text text-muted mt-1 d-flex align-items-center" style="font-size: 11.5px;">
                            <i class="fa fa-check-circle text-success m-r-xs"></i>
                            <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>150 MB</strong>)</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                        <i class="fa fa-times-circle m-r-xs"></i> Batal
                    </button>
                    <button type="submit" id="btnSubmitImportExcelCreate" class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm" style="border-radius: 6px;">
                        <i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

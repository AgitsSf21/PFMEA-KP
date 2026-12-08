@extends('layouts.app-master')

@section('content')
<form action="{{ route('qcpc.store') }}" method="POST" id="qcpcForm">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Create QCPC Document</h5>
    </div>

    <!-- Header Input -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>DOCUMENT INFORMATION</h6>
                <span id="qcpcImportLockBadge" class="badge bg-success text-white border ms-2 py-1 px-2 shadow-sm" style="font-size: 11px; display: none; align-items: center; border-radius: 4px;">
                    <i class="fa fa-lock me-1"></i> Read-only (Imported from Excel)
                </span>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert" style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" onclick="this.closest('.alert').remove();" style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert" style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" onclick="this.closest('.alert').remove();" style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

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
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Document Number <span class="text-danger">*</span></label>
                        <input type="text" name="document_number" id="document_number" class="form-control" required value="{{ old('document_number', $defaultDocNumber ?? '') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                        <input type="date" name="publish_date" id="publish_date" class="form-control" required value="{{ old('publish_date', date('Y-m-d')) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        <select name="customer_name" id="customer_name" class="form-select form-control select2-customer" required>
                            <option value="">-- Pilih Customer --</option>
                            @if(isset($masterCustomers))
                                @foreach($masterCustomers as $c)
                                    <option value="{{ $c->name }}" {{ old('customer_name') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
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
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Part Name <span class="text-danger">*</span></label>
                        <select name="part_name" id="part_name_select" class="form-select form-control select2-part-name" required>
                            <option value="">-- Pilih Part Name --</option>
                            @if(old('part_name'))
                                <option value="{{ old('part_name') }}" selected>{{ old('part_name') }}</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Part Number <span class="text-danger">*</span> <small class="text-muted">(Auto-fill)</small></label>
                        <input type="text" name="part_number" id="part_number_input" class="form-control bg-light" required readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;" onfocus="this.blur()" value="{{ old('part_number') }}" placeholder="Otomatis terisi dari Part Name..." autocomplete="off">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Line <span class="text-danger">*</span></label>
                        <input type="text" name="line" class="form-control" required value="{{ old('line', 'Assy Line 1') }}" placeholder="e.g. Assy Line 1">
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
                <div class="col-md-4">
                    <div class="mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                        <input type="text" name="revision" id="select_revision_qcpc" class="form-control bg-light"
                            required readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                            value="No Rev">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Kategori Perubahan Revisi <span class="text-danger">*</span></label>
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

            <div class="row g-3 mt-1">
                <div class="col-md-12">
                    <div>
                        <label class="form-label fw-semibold">Isi / Uraian Catatan Revisi <small class="text-muted">(Deskripsi Rilis Awal)</small></label>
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
        <div class="card-header bg-white border-bottom-0 pt-3 pb-2 d-flex justify-content-between align-items-center fw-bold">
            <div><i class="bi bi-table me-2"></i>QCPC Analysis Data</div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" class="btn btn-outline-danger btn-sm d-none" id="btnBatchDeleteQcpc" onclick="batchDeleteQcpcRows()">
                    <i class="bi bi-trash me-1"></i> Hapus Terpilih (<span id="countSelectedQcpc">0</span>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" data-toggle="modal" data-target="#importQcpcExcelModal" data-bs-toggle="modal" data-bs-target="#importQcpcExcelModal">
                    <i class="fa fa-file-excel-o me-1"></i> Import Excel
                </button>
                <button type="button" id="btnAddRowQcpc" class="btn btn-primary btn-sm" onclick="addRow()"><i class="fa fa-plus me-1"></i> Add Row</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center qcpc-table">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle bg-light text-muted" style="min-width: 75px; width: 75px;">
                                <div class="d-flex align-items-center justify-content-center flex-nowrap" style="gap: 4px;">
                                    <input type="checkbox" class="form-check-input mt-0 select-all-checkbox" id="checkAllQcpc" onchange="toggleSelectAllQcpc(this)" title="Pilih Semua Baris" style="cursor: pointer; position: static !important; margin: 0 !important; float: none !important;">
                                    <span class="small fw-bold text-muted">No</span>
                                </div>
                            </th>
                            <th rowspan="2" style="width: 100px; min-width: 100px;">PROCESS FLOW</th>
                            <th rowspan="2" style="width: 170px; min-width: 170px;">PROCESS NAME</th>
                            <th rowspan="2" style="width: 65px; min-width: 65px;">RANK</th>
                            <th rowspan="2" style="width: 170px; min-width: 170px;">BEST CONDITION</th>
                            <th rowspan="2" style="width: 120px; min-width: 120px;">SOURCE</th>
                            <th rowspan="2" style="width: 160px; min-width: 160px;">FAILURE MODE</th>
                            <th rowspan="2" style="width: 130px; min-width: 130px;">FACILITY</th>
                            <th colspan="3" class="bg-primary-subtle">CONTROL POINT</th>
                            <th colspan="5" class="bg-info-subtle">CONTROL INSTRUMENT</th>
                            <th rowspan="2" style="width: 130px; min-width: 130px;">RECORDING PROCESS</th>
                            <th rowspan="2" style="width: 130px; min-width: 130px;">IMPROVEMENT PROCESS</th>
                        </tr>
                        <tr>
                            <!-- Control Point -->
                            <th class="bg-primary-subtle" style="width: 130px; min-width: 130px;">EQUIPMENT</th>
                            <th class="bg-primary-subtle" style="width: 160px; min-width: 160px;">PARAMETER CHECK</th>
                            <th class="bg-primary-subtle" style="width: 160px; min-width: 160px;">STANDARD</th>
                            
                            <!-- Control Instrument -->
                            <th class="bg-info-subtle" style="width: 110px; min-width: 110px;">TOOLS</th>
                            <th class="bg-info-subtle" style="width: 100px; min-width: 100px;">METHOD</th>
                            <th class="bg-info-subtle" style="width: 90px; min-width: 90px;">PIC</th>
                            <th class="bg-info-subtle" style="width: 100px; min-width: 100px;">FREQUENCY</th>
                            <th class="bg-info-subtle" style="width: 110px; min-width: 110px;">DOCUMENT</th>
                        </tr>
                    </thead>
                    <tbody id="qcpcBody">
                        <tr class="qcpc-row">
                            <td class="text-center align-middle" style="min-width: 75px; width: 75px;">
                                <div class="d-flex justify-content-center align-items-center flex-nowrap" style="gap: 6px;">
                                    <input type="checkbox" class="form-check-input mt-0 qcpc-row-checkbox" onchange="updateBatchDeleteBtnQcpc()" style="cursor: pointer; position: static !important; margin: 0 !important; float: none !important;">
                                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">1</span>
                                </div>
                            </td>
                            <td>
                                <select name="process_flow[]" class="form-select form-select-sm text-center fw-bold" style="min-width: 125px; height: 100%;">
                                    <option value="○ Operasi" selected>○ Operasi</option>
                                    <option value="◇ Inspeksi">◇ Inspeksi</option>
                                    <option value="▽ Penyimpanan">▽ Penyimpanan</option>
                                    <option value="⇨ Transportasi">⇨ Transportasi</option>
                                    <option value="│ Garis Alur (Lanjutan)">│ Garis Alur (Lanjutan)</option>
                                </select>
                            </td>
                            <td><textarea name="process_name[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="rank[]" class="form-control form-control-sm cell-textarea text-center fw-bold" rows="2" style="max-width: 65px; resize: both;" placeholder="Rank"></textarea></td>
                            <td><textarea name="best_condition[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="source[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="failure_mode[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="facility[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            
                            <!-- Control Point -->
                            <td><textarea name="equipment[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="parameter_check[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="standard[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            
                            <!-- Control Instrument -->
                            <td><textarea name="tools[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="method[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="pic[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="frequency[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="document[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            
                            <td><textarea name="recording_process[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                            <td><textarea name="improvement_process[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                <a href="{{ route('qcpc.index') }}" 
                   class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                   style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                    Back
                </a>
                <button type="submit" 
                        id="btnSaveQcpc" 
                        class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center" 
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
#part_number_input[readonly],
.qcpc-table input[readonly],
.qcpc-table textarea[readonly] {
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
.qcpc-table input[readonly]:focus,
.qcpc-table textarea[readonly]:focus {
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
    overflow-wrap: break-word;
    word-break: normal;
}

.qcpc-table td {
    vertical-align: middle;
    padding: 8px 10px;
}

.qcpc-proc-start td {
    border-top: 2px solid #64748b !important;
}

.qcpc-proc-sub td {
    border-top: 1px dotted #e2e8f0 !important;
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

.form-label {
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #495057;
}

.qcpc-table th {
    font-size: 11px;
    vertical-align: middle;
    white-space: nowrap;
}

.qcpc-table input {
    min-width: 100px;
    font-size: 12px;
}

.qcpc-table textarea.cell-textarea {
    resize: both !important;
    min-height: 42px;
    min-width: 100px;
    font-size: 12px;
    line-height: 1.35;
    padding: 4px 6px;
    border-radius: 4px;
    border-color: #cbd5e1;
}

.qcpc-table textarea.cell-textarea:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 0.15rem rgba(2, 132, 199, 0.2);
}

.qcpc-table .form-check-input,
.qcpc-table input[type="checkbox"],
.select-all-checkbox,
.qcpc-row-checkbox {
    position: static !important;
    margin: 0 !important;
    float: none !important;
    vertical-align: middle !important;
}

.qcpc-row {
    transition: background-color 0.2s ease;
}

.qcpc-row:hover {
    background-color: #f8fafc;
}

.qcpc-sub-row-inherited textarea[name="process_name[]"]::placeholder,
.qcpc-sub-row-inherited textarea[name="rank[]"]::placeholder {
    color: #0284c7 !important;
    font-style: italic;
    font-weight: 500;
    opacity: 0.85;
}

.table-responsive {
    max-height: 70vh;
    overflow: auto;
}
</style>
@endpush

@push('scripts')
<script>
// Reindex all QCPC table row numbers (1, 2, 3...)
function reindexQcpcRows() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.qcpc-row');
    rows.forEach((tr, index) => {
        const badge = tr.querySelector('.row-index-badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
    updateBatchDeleteBtnQcpc();
    updateSmartInheritancePlaceholders();
}

function updateSmartInheritancePlaceholders() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.qcpc-row');
    let lastProcess = '';
    let lastRank = '';

    rows.forEach((tr, index) => {
        const procInput = tr.querySelector('textarea[name="process_name[]"]');
        const rankInput = tr.querySelector('textarea[name="rank[]"]');

        const flowSelect = tr.querySelector('select[name="process_flow[]"]');
        if (procInput) {
            const val = procInput.value.trim();
            if (val !== '') {
                lastProcess = val;
                procInput.placeholder = 'Process Name';
                tr.classList.remove('qcpc-sub-row-inherited');
                if (flowSelect && (flowSelect.value === '│ Garis Alur (Lanjutan)' || flowSelect.value === '┆ Garis Putus-putus (Lanjutan)') && !flowSelect.dataset.userExplicit) {
                    flowSelect.value = '○ Operasi';
                }
            } else if (lastProcess !== '') {
                procInput.placeholder = '↳ (' + lastProcess + ')';
                tr.classList.add('qcpc-sub-row-inherited');
                if (flowSelect && (flowSelect.value === '○ Operasi' || !flowSelect.value) && !flowSelect.dataset.userExplicit) {
                    flowSelect.value = '│ Garis Alur (Lanjutan)';
                }
            } else {
                procInput.placeholder = 'Process Name';
                tr.classList.remove('qcpc-sub-row-inherited');
            }
        }

        if (rankInput) {
            const val = rankInput.value.trim();
            if (val !== '') {
                lastRank = val;
                rankInput.placeholder = 'Rank';
            } else if (lastRank !== '') {
                rankInput.placeholder = '↳ ' + lastRank;
            } else {
                rankInput.placeholder = 'Rank';
            }
        }
    });
}

function toggleSelectAllQcpc(masterCb) {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.qcpc-row-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateBatchDeleteBtnQcpc();
}

function updateBatchDeleteBtnQcpc() {
    const batchBtn = document.getElementById('btnBatchDeleteQcpc');
    if (isQcpcDocInfoLocked) {
        if (batchBtn) {
            batchBtn.classList.remove('d-inline-flex', 'd-flex');
            batchBtn.classList.add('d-none');
            batchBtn.style.setProperty('display', 'none', 'important');
        }
        return;
    }
    const tbody = document.getElementById('qcpcBody');
    const masterCb = document.getElementById('checkAllQcpc');
    const countSpan = document.getElementById('countSelectedQcpc');
    if (!tbody || !batchBtn) return;

    const checkboxes = tbody.querySelectorAll('.qcpc-row-checkbox');
    const checkedCount = tbody.querySelectorAll('.qcpc-row-checkbox:checked').length;

    if (countSpan) countSpan.textContent = checkedCount;

    if (checkedCount > 0) {
        batchBtn.classList.remove('d-none');
    } else {
        batchBtn.classList.add('d-none');
    }

    if (masterCb) {
        masterCb.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
        masterCb.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
    }
}

function batchDeleteQcpcRows() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.qcpc-row-checkbox:checked'));
    if (checkedBoxes.length === 0) return;

    const totalRows = tbody.querySelectorAll('tr.qcpc-row').length;
    const deleteCount = checkedBoxes.length;

    const proceedDelete = () => {
        if (deleteCount >= totalRows) {
            tbody.innerHTML = '';
            createDefaultEmptyRow();
        } else {
            checkedBoxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (tr) tr.remove();
            });
        }
        reindexQcpcRows();
        updateBatchDeleteBtnQcpc();
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus ' + deleteCount + ' Baris Terpilih?',
            text: 'Baris yang dipilih akan dihapus dari tabel QCPC.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                proceedDelete();
            }
        });
    } else {
        if (confirm('Apakah Anda yakin ingin menghapus ' + deleteCount + ' baris yang dipilih?')) {
            proceedDelete();
        }
    }
}

function addRow() {
    if (isQcpcDocInfoLocked) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
        }
        return;
    }
    const tbody = document.getElementById('qcpcBody');
    if (tbody.rows.length === 0) {
        createDefaultEmptyRow();
        return;
    }
    const firstRow = tbody.rows[0];
    if (firstRow && (firstRow.querySelector('.cell-text') || firstRow.querySelector('textarea.d-none'))) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penambahan baris manual dinonaktifkan.', 'warning');
        }
        return;
    }
    const row = tbody.rows[0].cloneNode(true);
    row.querySelectorAll('input, textarea, select').forEach(el => {
        if (el.type === 'checkbox') {
            el.checked = false;
        } else if (el.tagName === 'SELECT') {
            el.value = '│ Garis Alur (Lanjutan)';
        } else {
            el.value = '';
        }
    });
    row.classList.remove('table-warning');
    tbody.appendChild(row);
    reindexQcpcRows();
    updateBatchDeleteBtnQcpc();
    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function removeRow(btn) {
    if (isQcpcDocInfoLocked) {
        if (typeof showNotification === 'function') {
            showNotification('Tabel hasil import Excel bersifat read-only. Penghapusan baris dinonaktifkan.', 'warning');
        }
        return;
    }
    const tbody = document.getElementById('qcpcBody');
    if (tbody.rows.length <= 1) {
        alert('Setidaknya harus ada 1 baris dalam tabel QCPC.');
        return;
    }
    if (btn && btn.closest) {
        const tr = btn.closest('tr');
        if (tr) tr.remove();
    } else {
        tbody.deleteRow(tbody.rows.length - 1);
    }
    reindexQcpcRows();
    updateBatchDeleteBtnQcpc();
}

function removeLastRow() {
    const tbody = document.getElementById('qcpcBody');
    if (tbody.rows.length > 1) {
        tbody.deleteRow(tbody.rows.length - 1);
        reindexQcpcRows();
        updateBatchDeleteBtnQcpc();
    } else {
        alert('Setidaknya harus ada 1 baris dalam tabel QCPC.');
    }
}

function focusRowInput(btn) {
    if (btn) {
        const tr = btn.closest('tr');
        if (tr) {
            const firstInput = tr.querySelector('input:not([type=hidden]):not([type=checkbox]), textarea, select');
            if (firstInput) {
                firstInput.focus();
                if (firstInput.select) firstInput.select();
                tr.classList.add('table-warning');
                setTimeout(() => tr.classList.remove('table-warning'), 1200);
            }
        }
    }
}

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
    // Master parts mapping for instant cascading
    var qcpcMasterParts = @json($masterPartsList ?? []);

    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#select_pfmea_sync').select2({
            placeholder: '-- Pilih Dokumen PFMEA (Approved) --',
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

        $('.select2-revision').select2({
            tags: true,
            placeholder: 'Pilih atau ketik nomor revisi...',
            allowClear: false,
            width: '100%',
            dropdownAutoWidth: true
        });
    }

    // Filter parts helper
    function getFilteredParts(custName, modelVal) {
        return qcpcMasterParts.filter(function(item) {
            var matchCust = !custName || (item.customer_name && item.customer_name.trim().toLowerCase() === custName.trim().toLowerCase());
            var matchModel = !modelVal || (item.model && item.model.trim().toLowerCase() === modelVal.trim().toLowerCase());
            return matchCust && matchModel;
        });
    }

    // Rebuild Model dropdown options based on selected customer
    function rebuildModels(selectedCustomer, preserveModel) {
        var $modelSelect = $('#model_select');
        var currentModel = (preserveModel !== undefined && preserveModel !== null) ? preserveModel : '';

        var parts = qcpcMasterParts;
        if (selectedCustomer) {
            parts = parts.filter(function(item) {
                return item.customer_name && item.customer_name.trim().toLowerCase() === selectedCustomer.trim().toLowerCase();
            });
        }

        var models = [];
        parts.forEach(function(item) {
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
        models.forEach(function(m) {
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

        var nameCounts = {};
        filtered.forEach(function(item) {
            var key = (item.part_name || '').trim();
            nameCounts[key] = (nameCounts[key] || 0) + 1;
        });

        $partNameSelect.empty();
        $partNameSelect.append(new Option('-- Pilih Part Name --', ''));

        var addedOptions = {};
        filtered.forEach(function(item) {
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
    $('#customer_name').on('change', function() {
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
    $('#model_select').on('change', function() {
        var cust = $('#customer_name').val();
        var modelVal = $(this).val();

        // Clear & Reset Part Name and Part Number
        $('#part_name_select').val('').trigger('change.select2');
        $('#part_number_input').val('');

        // Rebuild Part Name options for this Customer & Model
        rebuildPartNames(cust, modelVal, '');
    });

    // Part Name change event -> Auto-fill / Clear Part Number
    $('#part_name_select').on('change', function() {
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
            var matched = qcpcMasterParts.find(function(p) {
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

function renderQcpcFlowSelect(nameAttr, currentValue, isLocked = false) {
    const val = (currentValue || '').trim();
    const isLine = val.includes('Garis') || val.includes('│') || val.includes('Lanjutan') || val.includes('putus') || val.includes('dash');
    const isInspeksi = val.includes('Inspeksi') || val.includes('◇');
    const isPenyimpanan = val.includes('Penyimpanan') || val.includes('▽');
    const isTransportasi = val.includes('Transportasi') || val.includes('⇨');
    const isOperasi = !isLine && (val.includes('Operasi') || val.includes('○') || (!isInspeksi && !isPenyimpanan && !isTransportasi));

    const lockedAttrs = isLocked ? 'tabindex="-1" onfocus="this.blur()" style="min-width: 125px; height: 100%; pointer-events: none; background-color: #f8fafc;"' : 'style="min-width: 125px; height: 100%;"';

    return `
        <select name="${nameAttr}" class="form-select form-select-sm text-center fw-bold ${isLocked ? 'bg-light' : ''}" ${lockedAttrs}>
            <option value="○ Operasi" ${isOperasi ? 'selected' : ''}>○ Operasi</option>
            <option value="◇ Inspeksi" ${isInspeksi ? 'selected' : ''}>◇ Inspeksi</option>
            <option value="▽ Penyimpanan" ${isPenyimpanan ? 'selected' : ''}>▽ Penyimpanan</option>
            <option value="⇨ Transportasi" ${isTransportasi ? 'selected' : ''}>⇨ Transportasi</option>
            <option value="│ Garis Alur (Lanjutan)" ${isLine ? 'selected' : ''}>│ Garis Alur (Lanjutan)</option>
        </select>
    `;
}

function renderQcpcFlowBadge(val) {
    const v = (val || '').trim();
    if (v.includes('Inspeksi') || v.includes('◇')) {
        return `<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold" style="font-size: 11px;">◇ Inspeksi</span>`;
    }
    if (v.includes('Penyimpanan') || v.includes('▽')) {
        return `<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fw-bold" style="font-size: 11px;">▽ Penyimpanan</span>`;
    }
    if (v.includes('Transportasi') || v.includes('⇨')) {
        return `<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fw-bold" style="font-size: 11px;">⇨ Transportasi</span>`;
    }
    if (v.includes('Garis') || v.includes('│') || v.includes('Lanjutan') || v.includes('putus') || v.includes('dash')) {
        return `<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 fw-bold" style="font-size: 11px;">│ Garis Alur</span>`;
    }
    return `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold" style="font-size: 11px;">○ Operasi</span>`;
}

function renderQcpcFlowDiagram(flowVal, isVeryFirst, isVeryLast, showNode) {
    const flow = (flowVal || '').trim();
    const flowLower = flow.toLowerCase();
    const isLine = flow.includes('Garis') || flow.includes('│') || flow.includes('Lanjutan') || flowLower.includes('putus') || flowLower.includes('dash');

    const lineDiv = `<div style="position: absolute; top: ${isVeryFirst ? '50%' : '0'}; bottom: ${isVeryLast ? '50%' : '0'}; left: 50%; width: 2.5px; transform: translateX(-50%); background-color: #64748b; z-index: 1;" title="Alur Berlanjut (Garis Biasa)"></div>`;

    if (!showNode) {
        return `${lineDiv}<div style="min-height: 48px; width: 100%; visibility: hidden;"></div>`;
    }

    let nodeHtml = '';
    if (flow.includes('Inspeksi') || flow.includes('◇')) {
        nodeHtml = `
            <div class="d-flex flex-column align-items-center my-1">
                <div style="width: 24px; height: 24px; background: #eff6ff; border: 2.5px solid #2563eb; transform: rotate(45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Inspeksi">
                    <div style="width: 5px; height: 5px; background: #2563eb; border-radius: 50%;"></div>
                </div>
                <span class="mt-2 fw-bold bg-white px-1" style="font-size: 8.5px; color: #1e40af; letter-spacing: 0.4px;">INSPEKSI</span>
            </div>`;
    } else if (flow.includes('Penyimpanan') || flow.includes('▽') || flowLower.includes('storage')) {
        nodeHtml = `
            <div class="d-flex flex-column align-items-center my-1">
                <div style="width: 0; height: 0; border-left: 12px solid transparent; border-right: 12px solid transparent; border-top: 20px solid #d97706; position: relative;" title="Penyimpanan">
                    <div style="width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 14px solid #fffbeb; position: absolute; top: -19px; left: -8px;"></div>
                </div>
                <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #92400e; letter-spacing: 0.4px;">STORAGE</span>
            </div>`;
    } else if (flow.includes('Transportasi') || flow.includes('⇨')) {
        nodeHtml = `
            <div class="d-flex flex-column align-items-center my-1">
                <div style="width: 28px; height: 20px; background: #ecfeff; border: 2px solid #0891b2; border-radius: 4px; display: flex; align-items: center; justify-content: center;" title="Transportasi">
                    <i class="fa fa-arrow-right text-info" style="font-size: 10px;"></i>
                </div>
                <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #0e7490; letter-spacing: 0.4px;">TRANSPORT</span>
            </div>`;
    } else if (isLine) {
        nodeHtml = `
            <div class="d-flex flex-column align-items-center my-1">
                <div style="width: 24px; height: 24px; background: #f8fafc; border: 2px solid #64748b; border-radius: 4px; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Garis Alur (Lanjutan)">
                    <span style="font-size: 13px; font-weight: 900; color: #475569; line-height: 1;">│</span>
                </div>
                <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #475569; letter-spacing: 0.4px;">GARIS ALUR</span>
            </div>`;
    } else {
        nodeHtml = `
            <div class="d-flex flex-column align-items-center my-1">
                <div style="width: 26px; height: 26px; background: #ecfdf5; border: 2.5px solid #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Operasi">
                    <div style="width: 6px; height: 6px; background: #059669; border-radius: 50%;"></div>
                </div>
                <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #065f46; letter-spacing: 0.4px;">OPERASI</span>
            </div>`;
    }

    return `${lineDiv}<div class="d-flex flex-column align-items-center justify-content-center h-100 py-1" style="min-height: 48px; width: 100%; position: relative; z-index: 2;">${nodeHtml}</div>`;
}

function computeQcpcImportSpans(rows) {
    const totalRows = rows.length;
    const procSpans = [];
    const condSpans = [];
    const sourceSpans = [];

    let pIdx = 0;
    while (pIdx < totalRows) {
        const pName = String(rows[pIdx].process_name || '').trim();
        const pStart = pIdx;
        let pFlow = String(rows[pIdx].process_flow || '').trim();
        let pRank = String(rows[pIdx].rank || '').trim();
        let pFacility = String(rows[pIdx].facility || '').trim();
        let pEquipment = String(rows[pIdx].equipment || '').trim();

        while (pIdx < totalRows && String(rows[pIdx].process_name || '').trim() === pName) {
            if (!pFlow && String(rows[pIdx].process_flow || '').trim()) pFlow = String(rows[pIdx].process_flow || '').trim();
            if (!pRank && String(rows[pIdx].rank || '').trim()) pRank = String(rows[pIdx].rank || '').trim();
            if (!pFacility && String(rows[pIdx].facility || '').trim()) pFacility = String(rows[pIdx].facility || '').trim();
            if (!pEquipment && String(rows[pIdx].equipment || '').trim()) pEquipment = String(rows[pIdx].equipment || '').trim();
            pIdx++;
        }

        const pSpan = pIdx - pStart;
        for (let k = pStart; k < pIdx; k++) {
            procSpans[k] = {
                is_first: k === pStart,
                is_last: k === pIdx - 1,
                span: pSpan,
                process: pName,
                flow: pFlow,
                rank: pRank,
                facility: pFacility,
                equipment: pEquipment,
            };
        }

        let cIdx = pStart;
        while (cIdx < pIdx) {
            const cCond = String(rows[cIdx].best_condition || '').trim();
            let cSource = String(rows[cIdx].source || '').trim();
            const cFm = String(rows[cIdx].failure_mode || '').trim();
            const cStart = cIdx;

            while (
                cIdx < pIdx &&
                String(rows[cIdx].best_condition || '').trim() === cCond &&
                String(rows[cIdx].failure_mode || '').trim() === cFm
            ) {
                if (!cSource && String(rows[cIdx].source || '').trim()) cSource = String(rows[cIdx].source || '').trim();
                cIdx++;
            }

            const cSpan = cIdx - cStart;
            for (let k = cStart; k < cIdx; k++) {
                condSpans[k] = {
                    is_first: k === cStart,
                    is_last: k === cIdx - 1,
                    span: cSpan,
                    cond: cCond,
                    source: cSource,
                    fm: cFm,
                };
            }
        }

        let sIdx = pStart;
        while (sIdx < pIdx) {
            const sVal = String(rows[sIdx].source || '').trim();
            const sStart = sIdx;
            while (sIdx < pIdx && String(rows[sIdx].source || '').trim() === sVal) {
                sIdx++;
            }
            const sSpan = sIdx - sStart;
            for (let k = sStart; k < sIdx; k++) {
                sourceSpans[k] = {
                    is_first: k === sStart,
                    is_last: k === sIdx - 1,
                    span: sSpan,
                    source: sVal,
                };
            }
        }
    }

    return { procSpans, condSpans, sourceSpans };
}

function renderQcpcRankBadge(val) {
    const r = (val || '').trim().toUpperCase();
    if (r === 'A') return `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold" style="font-size: 11px;">A</span>`;
    if (r === 'B') return `<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold" style="font-size: 11px;">B</span>`;
    if (r === 'C') return `<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 fw-bold" style="font-size: 11px;">C</span>`;
    return `<span class="cell-text text-center fw-bold">${escapeHtml(val || '-')}</span>`;
}

function createDefaultEmptyRow() {
    const tbody = document.getElementById('qcpcBody');
    const tr = document.createElement('tr');
    tr.className = 'qcpc-row';
    tr.innerHTML = `
        <td class="text-center align-middle" style="min-width: 75px; width: 75px;">
            <div class="d-flex justify-content-center align-items-center flex-nowrap" style="gap: 6px;">
                <input type="checkbox" class="form-check-input mt-0 qcpc-row-checkbox" onchange="updateBatchDeleteBtnQcpc()" style="cursor: pointer; position: static !important; margin: 0 !important; float: none !important;">
                <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">1</span>
            </div>
        </td>
        <td>
            <select name="process_flow[]" class="form-select form-select-sm text-center fw-bold" style="min-width: 125px; height: 100%;">
                <option value="○ Operasi" selected>○ Operasi</option>
                <option value="◇ Inspeksi">◇ Inspeksi</option>
                <option value="▽ Penyimpanan">▽ Penyimpanan</option>
                <option value="⇨ Transportasi">⇨ Transportasi</option>
                <option value="│ Garis Alur (Lanjutan)">│ Garis Alur (Lanjutan)</option>
            </select>
        </td>
        <td><textarea name="process_name[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="rank[]" class="form-control form-control-sm cell-textarea text-center fw-bold" rows="2" style="max-width: 65px; resize: both;" placeholder="Rank"></textarea></td>
        <td><textarea name="best_condition[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="source[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="failure_mode[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="facility[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="equipment[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="parameter_check[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="standard[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="tools[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="method[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="pic[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="frequency[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="document[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="recording_process[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="improvement_process[]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
    `;
    tbody.appendChild(tr);
}

function packQcpcCreateDetailsJson(form) {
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

const qcpcFormEl = document.getElementById('qcpcForm');
if (qcpcFormEl) {
    qcpcFormEl.addEventListener('submit', function(e) {
        if (qcpcFormEl.dataset.swalConfirmed === 'true') {
            return true;
        }

        e.preventDefault();

        // Validate HTML5 required fields first
        if (typeof qcpcFormEl.checkValidity === 'function' && !qcpcFormEl.checkValidity()) {
            if (typeof qcpcFormEl.reportValidity === 'function') {
                qcpcFormEl.reportValidity();
            } else {
                alert('Mohon lengkapi seluruh field wajib bertanda bintang (*) sebelum menyimpan.');
            }
            return false;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Simpan Dokumen QCPC?',
                text: 'Pastikan seluruh input & parameter proses QCPC sudah terisi dengan benar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1ab394',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-check"></i> Ya, Simpan Sekarang',
                cancelButtonText: '<i class="fa fa-times"></i> Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    qcpcFormEl.dataset.swalConfirmed = 'true';
                    const saveBtn = document.getElementById('btnSaveQcpc') || qcpcFormEl.querySelector('button[type="submit"]');
                    if (saveBtn) {
                        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                    }

                    Swal.fire({
                        title: 'Menyimpan Dokumen QCPC...',
                        text: 'Mohon tunggu beberapa saat.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    packQcpcCreateDetailsJson(qcpcFormEl);
                    setTimeout(() => {
                        qcpcFormEl.submit();
                    }, 50);
                }
            });
        } else {
            if (confirm('Are you sure you want to save this QCPC data?')) {
                const saveBtn = document.getElementById('btnSaveQcpc') || qcpcFormEl.querySelector('button[type="submit"]');
                if (saveBtn) {
                    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                }
                qcpcFormEl.dataset.swalConfirmed = 'true';
                packQcpcCreateDetailsJson(qcpcFormEl);
                setTimeout(() => {
                    qcpcFormEl.submit();
                }, 50);
            }
        }
    });
}

// ===============================
// IMPORT EXCEL QCPC SCRIPT
// ===============================
function submitQcpcExcelImportCreate(e) {
    e.preventDefault();
    const form = document.getElementById('qcpcImportExcelForm');
    const fileInput = form.querySelector('input[type="file"]');
    const submitBtn = document.getElementById('btnSubmitImportExcelCreate');

    if (!fileInput.files || fileInput.files.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih File Excel',
                text: 'Silakan pilih file Excel (.xlsx, .xls, .csv) terlebih dahulu.',
                confirmButtonColor: '#0284c7'
            });
        } else {
            alert('Pilih file Excel terlebih dahulu!');
        }
        return;
    }

    const formData = new FormData(form);

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...';

    fetch('{{ route("qcpc.import_excel") }}', {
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
        submitBtn.innerHTML = '<i class="fa fa-upload me-1"></i> Upload & Sync Tabel';

        if (!data.success) {
            // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
            const modalEl = document.getElementById('importQcpcExcelModal');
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
            const message = data.message || 'File Excel yang Anda unggah tidak sesuai dengan format template resmi QCPC.';
            const downloadUrl = data.template_url || '{{ route("qcpc.template_excel") }}';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: `<span style="font-size: 18px; font-weight: 700; color: #dc2626;">${title}</span>`,
                    html: `
                        <div style="font-size: 13.5px; color: #475569; line-height: 1.5;" class="text-center">
                            <p class="mb-2 text-dark font-medium">${message}</p>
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
                alert(message);
            }

            if (fileInput) fileInput.value = '';
            return;
        }

        const tbody = document.getElementById('qcpcBody');
        tbody.innerHTML = '';

        // Auto-fill Header Form dari metadata KOP Excel jika tersedia
        const h = data.header_info || data.header;
        if (h) {
            if (h.document_number) {
                const el = document.querySelector('input[name="document_number"]');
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
                const el = document.getElementById('part_number_input') || document.querySelector('[name="part_number"]');
                if (el) el.value = h.part_number;
            }
            if (h.line) {
                const el = document.querySelector('input[name="line"]');
                if (el) el.value = h.line;
            }
            if (h.publish_date) {
                const el = document.querySelector('input[name="publish_date"]');
                if (el) el.value = h.publish_date;
                const revDateEl = document.querySelector('input[name="revision_date"]');
                if (revDateEl) revDateEl.value = h.revision_date || h.publish_date;
            }
            // Selalu pastikan hasil import berstatus New Release murni (No Rev)
            const revSelect = document.querySelector('select[name="revision"]');
            if (revSelect) {
                $(revSelect).val(h.revision || 'No Rev').trigger('change');
            }
            const revCatSelect = document.querySelector('select[name="revision_category"]');
            if (revCatSelect) {
                $(revCatSelect).val(h.revision_category || 'new').trigger('change');
            }
            const revDescText = document.querySelector('textarea[name="revision_description"]');
            if (revDescText) {
                revDescText.value = h.revision_description || 'Dokumen rilis awal (Original Release)';
            }
        }

        // Pastikan Document Number terisi (jika tidak ada di Excel, auto-generate via API)
        const qcpcDocNumInput = document.getElementById('document_number');
        if (qcpcDocNumInput && !qcpcDocNumInput.value.trim()) {
            fetchAutoQcpcDocNumber();
        }

        const importedRows = data.data || [];
        const { procSpans, condSpans, sourceSpans } = computeQcpcImportSpans(importedRows);

        importedRows.forEach((row, idx) => {
            const pInfo = procSpans[idx] || { is_first: true, is_last: true, span: 1, process: '', flow: '', rank: '', facility: '', equipment: '' };
            const cInfo = condSpans[idx] || { is_first: true, is_last: true, span: 1, cond: '', source: '', fm: '' };
            const sInfo = sourceSpans[idx] || { is_first: true, is_last: true, span: 1, source: '' };

            const pCellClass = pInfo.is_first ? (pInfo.is_last ? '' : 'no-b-bottom') : (pInfo.is_last ? 'qcpc-sub-last' : 'qcpc-sub-empty');
            const cCellClass = cInfo.is_first ? (cInfo.is_last ? '' : 'no-b-bottom') : (cInfo.is_last ? 'qcpc-sub-last' : 'qcpc-sub-empty');
            const sCellClass = sInfo.is_first ? (sInfo.is_last ? '' : 'no-b-bottom') : (sInfo.is_last ? 'qcpc-sub-last' : 'qcpc-sub-empty');
            const topBorderStyle = pInfo.is_first ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;';

            const flow = String(row.process_flow || pInfo.flow || '').trim();
            const prevRawFlow = idx > 0 ? String(importedRows[idx - 1].process_flow || '').trim() : '';
            const explicitlyNewFlow = prevRawFlow !== '' && Boolean(row.process_flow) && String(row.process_flow).trim() !== prevRawFlow;
            const showNode = pInfo.is_first || explicitlyNewFlow;
            const isVeryFirst = idx === 0;
            const isVeryLast = idx === importedRows.length - 1;

            const procDisp = row.process_name || pInfo.process || '-';
            const rankDisp = row.rank || pInfo.rank || '-';
            const condDisp = row.best_condition || cInfo.cond || '-';
            const srcDisp = row.source || sInfo.source || '-';
            const fmDisp = row.failure_mode || cInfo.fm || '-';
            const facDisp = row.facility || pInfo.facility || '-';
            const eqDisp = row.equipment || pInfo.equipment || '-';

            const tr = document.createElement('tr');
            tr.className = `qcpc-row ${pInfo.is_first ? 'qcpc-proc-start' : 'qcpc-proc-sub'}`;
            tr.innerHTML = `
                <td class="text-center align-middle" style="${topBorderStyle} width: 55px; min-width: 55px;">
                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">${idx + 1}</span>
                </td>
                <td class="text-center align-middle bg-white" style="${topBorderStyle} min-width: 100px; width: 100px; padding: 0 !important; height: 100%; position: relative;">
                    ${renderQcpcFlowDiagram(flow, isVeryFirst, isVeryLast, showNode)}
                    <input type="hidden" name="process_flow[]" value="${escapeHtml(row.process_flow || '○ Operasi')}">
                </td>
                <td class="text-start align-middle bg-white ${pCellClass}" style="min-width: 170px;">
                    ${pInfo.is_first ? `<span class="cell-text fw-bold text-dark" style="font-size: 13px;">${escapeHtml(procDisp)}</span>` : ''}
                    <textarea name="process_name[]" class="d-none">${escapeHtml(row.process_name || '')}</textarea>
                </td>
                <td class="text-center align-middle bg-white fw-bold ${pCellClass}" style="min-width: 65px;">
                    ${pInfo.is_first ? renderQcpcRankBadge(rankDisp) : ''}
                    <textarea name="rank[]" class="d-none">${escapeHtml(row.rank || '')}</textarea>
                </td>
                <td class="text-start align-middle bg-white ${cCellClass}" style="min-width: 170px;">
                    ${cInfo.is_first ? `<span class="cell-text" style="font-weight: 500; color: #1e293b;">${escapeHtml(condDisp)}</span>` : ''}
                    <textarea name="best_condition[]" class="d-none">${escapeHtml(row.best_condition || '')}</textarea>
                </td>
                <td class="text-center align-middle bg-white ${sCellClass}" style="min-width: 120px;">
                    ${sInfo.is_first ? `<span class="cell-text text-muted">${escapeHtml(srcDisp)}</span>` : ''}
                    <textarea name="source[]" class="d-none">${escapeHtml(row.source || '')}</textarea>
                </td>
                <td class="text-start align-middle bg-white ${cCellClass}" style="min-width: 160px;">
                    ${cInfo.is_first ? `<span class="cell-text" style="color: #334155;">${escapeHtml(fmDisp)}</span>` : ''}
                    <textarea name="failure_mode[]" class="d-none">${escapeHtml(row.failure_mode || '')}</textarea>
                </td>
                <td class="text-start align-middle bg-white ${pCellClass}" style="min-width: 130px;">
                    ${pInfo.is_first ? `<span class="cell-text">${escapeHtml(facDisp)}</span>` : ''}
                    <textarea name="facility[]" class="d-none">${escapeHtml(row.facility || '')}</textarea>
                </td>
                <td class="text-start align-middle bg-white ${pCellClass}" style="min-width: 130px;">
                    ${pInfo.is_first ? `<span class="cell-text">${escapeHtml(eqDisp)}</span>` : ''}
                    <textarea name="equipment[]" class="d-none">${escapeHtml(row.equipment || '')}</textarea>
                </td>
                <td class="text-start align-middle" style="${topBorderStyle} min-width: 160px;">
                    <span class="cell-text fw-semibold">${escapeHtml(row.parameter_check || '-')}</span>
                    <textarea name="parameter_check[]" class="d-none">${escapeHtml(row.parameter_check || '')}</textarea>
                </td>
                <td class="text-start align-middle" style="${topBorderStyle} min-width: 160px;">
                    <span class="cell-text">${escapeHtml(row.standard || '-')}</span>
                    <textarea name="standard[]" class="d-none">${escapeHtml(row.standard || '')}</textarea>
                </td>
                <td class="text-center align-middle" style="${topBorderStyle} min-width: 110px;">
                    <span class="cell-text">${escapeHtml(row.tools || '-')}</span>
                    <textarea name="tools[]" class="d-none">${escapeHtml(row.tools || '')}</textarea>
                </td>
                <td class="text-center align-middle" style="${topBorderStyle} min-width: 100px;">
                    <span class="cell-text">${escapeHtml(row.method || '-')}</span>
                    <textarea name="method[]" class="d-none">${escapeHtml(row.method || '')}</textarea>
                </td>
                <td class="text-center align-middle" style="${topBorderStyle} min-width: 90px;">
                    <span class="cell-text">${escapeHtml(row.pic || '-')}</span>
                    <textarea name="pic[]" class="d-none">${escapeHtml(row.pic || '')}</textarea>
                </td>
                <td class="text-center align-middle" style="${topBorderStyle} min-width: 100px;">
                    <span class="cell-text">${escapeHtml(row.frequency || '-')}</span>
                    <textarea name="frequency[]" class="d-none">${escapeHtml(row.frequency || '')}</textarea>
                </td>
                <td class="text-center align-middle" style="${topBorderStyle} min-width: 110px;">
                    <span class="cell-text">${escapeHtml(row.document || '-')}</span>
                    <textarea name="document[]" class="d-none">${escapeHtml(row.document || '')}</textarea>
                </td>
                <td class="text-start align-middle" style="${topBorderStyle} min-width: 130px;">
                    <span class="cell-text">${escapeHtml(row.recording_process || '-')}</span>
                    <textarea name="recording_process[]" class="d-none">${escapeHtml(row.recording_process || '')}</textarea>
                </td>
                <td class="text-start align-middle" style="${topBorderStyle} min-width: 130px;">
                    <span class="cell-text">${escapeHtml(row.improvement_process || '-')}</span>
                    <textarea name="improvement_process[]" class="d-none">${escapeHtml(row.improvement_process || '')}</textarea>
                </td>
            `;
            tbody.appendChild(tr);
        });

        reindexQcpcRows();
        updateBatchDeleteBtnQcpc();

        // Kunci seluruh informasi dokumen dan sembunyikan kontrol manipulasi baris saat import
        lockQcpcDocumentInformation();
        const btnAddRow = document.getElementById('btnAddRowQcpc');
        if (btnAddRow) {
            btnAddRow.classList.remove('d-inline-flex', 'd-flex');
            btnAddRow.classList.add('d-none');
            btnAddRow.style.setProperty('display', 'none', 'important');
        }
        const btnBatchDel = document.getElementById('btnBatchDeleteQcpc');
        if (btnBatchDel) {
            btnBatchDel.classList.remove('d-inline-flex', 'd-flex');
            btnBatchDel.classList.add('d-none');
            btnBatchDel.style.setProperty('display', 'none', 'important');
        }
        const checkAll = document.getElementById('checkAllQcpc');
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
        const modalEl = document.getElementById('importQcpcExcelModal');
        try {
            if (typeof $ !== 'undefined' && typeof $('#importQcpcExcelModal').modal === 'function') {
                $('#importQcpcExcelModal').modal('hide');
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
                text: data.message || 'Berhasil mengimpor data Excel ke tabel QCPC!',
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(data.message || 'Berhasil mengimpor data Excel ke tabel QCPC!');
        }
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-upload me-1"></i> Upload & Sync Tabel';

        // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
        const modalEl = document.getElementById('importQcpcExcelModal');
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
                title: 'Terjadi Kesalahan',
                text: 'Terjadi kesalahan saat memproses file Excel: ' + err.message,
                confirmButtonColor: '#d33'
            });
        } else {
            alert('Terjadi kesalahan saat memproses file Excel: ' + err.message);
        }
    });
}

// Auto-generate QCPC Document Number based on publish date
function fetchAutoQcpcDocNumber() {
    const docNumInput = document.getElementById('document_number');
    const publishDateInput = document.getElementById('publish_date');
    if (!docNumInput) return;

    const btnRefresh = document.getElementById('btn_refresh_qcpc_num');
    if (btnRefresh) {
        btnRefresh.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    }

    const publishDate = publishDateInput ? publishDateInput.value : '';
    const url = `{{ route('qcpc.generate_doc_number') }}?publish_date=${encodeURIComponent(publishDate)}`;
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data && data.document_number) {
                docNumInput.value = data.document_number;
            }
        })
        .catch(err => console.error('Error auto-generating QCPC document number:', err))
        .finally(() => {
            if (btnRefresh) {
                btnRefresh.innerHTML = '<i class="fa fa-refresh"></i>';
            }
        });
}

// Lock & Unlock Document Information after Import
let isQcpcDocInfoLocked = false;

function lockQcpcDocumentInformation() {
    isQcpcDocInfoLocked = true;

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
        document.getElementById('select_revision_qcpc'),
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

    // Kunci seluruh input dan textarea di tabel baris parameter QCPC
    const tableInputs = document.querySelectorAll('#qcpcBody input:not([type="checkbox"]), #qcpcBody textarea, #qcpcBody select');
    tableInputs.forEach(el => {
        el.setAttribute('readonly', 'readonly');
        el.classList.add('bg-light');
        el.style.backgroundColor = '#f8fafc';
        el.setAttribute('tabindex', '-1');
        if (el.tagName === 'SELECT') {
            el.style.pointerEvents = 'none';
        }
    });

    const badge = document.getElementById('qcpcImportLockBadge');
    if (badge) badge.style.display = 'inline-flex';
}

// document.getElementById('publish_date')?.addEventListener('change', function() {
//     const pfmeaHeaderId = document.getElementById('pfmea_header_id')?.value;
//     if (!pfmeaHeaderId) {
//         fetchAutoQcpcDocNumber();
//     }
// });
document.addEventListener('DOMContentLoaded', function() {
    updateSmartInheritancePlaceholders();
    const tbody = document.getElementById('qcpcBody');
    if (tbody) {
        tbody.addEventListener('input', function(e) {
            if (e.target.matches('textarea[name="process_name[]"], textarea[name="rank[]"]')) {
                updateSmartInheritancePlaceholders();
            }
        });
    }
});
</script>

<!-- MODAL IMPORT EXCEL QCPC DATA -->
<div class="modal fade text-start" id="importQcpcExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="qcpcImportExcelForm" enctype="multipart/form-data" onsubmit="submitQcpcExcelImportCreate(event)">
                @csrf
                <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="modal-title fw-bold d-flex align-items-center mb-0 text-white">
                        <i class="fa fa-file-excel-o m-r-xs" style="font-size: 16px;"></i>
                        <span>Import Data QCPC dari Excel</span>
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
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan datanya langsung dimasukkan ke form KOP & tabel QCPC secara otomatis.</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-excel-o text-success m-r-xs" style="font-size: 15px;"></i>
                            <span class="text-dark small fw-semibold">Format Resmi PT X:</span>
                        </div>
                        <a href="{{ route('qcpc.template_excel') }}?v={{ time() }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center font-bold px-3 py-1" style="border-radius: 6px; font-size: 12px;">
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
                            <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>15 MB</strong>)</span>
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

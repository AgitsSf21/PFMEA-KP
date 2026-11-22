@extends('layouts.app-master')

@section('content')
<style>
    .form-control, .form-select { border-radius: 8px; border: 1px solid #dee2e6; padding: 0.6rem 1rem; transition: all 0.2s; height: auto; min-height: 42px; line-height: 1.5; }
    .form-control:focus, .form-select:focus { border-color: #0f172a; box-shadow: 0 0 0 0.2rem rgba(15, 23, 42, 0.1); }
    .form-label { font-weight: 500; color: #475569; margin-bottom: 0.5rem; }
    .card { border-radius: 16px; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .card:hover { box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important; }
    .card-header { border-top-left-radius: 16px !important; border-top-right-radius: 16px !important; }
    .table th { font-weight: 600; color: #475569; background-color: #f8fafc !important; }
    .support-team-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.4rem 1rem;
        border: 1px solid #cbd5e1;
        border-radius: 50rem;
        background-color: #fff;
        cursor: pointer;
        transition: all 0.2s;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
        color: #475569;
    }
    .support-team-chip:hover { background-color: #f1f5f9; border-color: #94a3b8; }
    .support-team-chip input[type="checkbox"] {
        margin-right: 0.5rem;
        cursor: pointer;
    }
    /* Modern Select2 Styling */
    .select2-container .select2-selection--single {
        position: relative !important;
        height: 42px !important;
        border-radius: 8px !important;
        border: 1px solid #dee2e6 !important;
        padding: 0.4rem 0.75rem !important;
        display: flex;
        align-items: center;
        background-color: #fff;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .select2-container--open .select2-selection--single {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 0.2rem rgba(15, 23, 42, 0.1) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #334155 !important;
        line-height: normal !important;
        padding-left: 2px !important;
        padding-right: 48px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
        font-size: 0.9rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 28px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 16px !important;
        font-weight: bold !important;
        color: #94a3b8 !important;
        margin-right: 0 !important;
        padding: 0 4px !important;
        cursor: pointer !important;
        line-height: 1 !important;
        transition: color 0.15s;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #ef4444 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        top: 1px !important;
        right: 8px !important;
    }
    .select2-dropdown {
        margin-top: 4px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
        z-index: 1055 !important;
        overflow: hidden !important;
        background-color: #fff !important;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 8px 10px !important;
        background-color: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 0.45rem 0.75rem !important;
        font-size: 0.875rem !important;
        outline: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15) !important;
    }
    .select2-results__options {
        max-height: 250px !important;
        overflow-y: auto !important;
        padding: 4px 0 !important;
    }
    .select2-results__options::-webkit-scrollbar {
        width: 6px;
    }
    .select2-results__options::-webkit-scrollbar-track {
        background: #f8fafc;
    }
    .select2-results__options::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    .select2-results__options::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .select2-container--default .select2-results__group {
        padding: 6px 12px !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.06em !important;
        color: #475569 !important;
        background-color: #f1f5f9 !important;
        border-top: 1px solid #e2e8f0 !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .select2-container--default .select2-results__option {
        padding: 8px 14px !important;
        font-size: 0.875rem !important;
        color: #334155 !important;
        transition: background-color 0.12s ease, color 0.12s ease;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #1e293b !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
        font-weight: 600 !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox shadow-sm">

                <div class="ibox-title">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Create PICA</h5>
                            <small class="text-muted">Product Issue & Corrective Action</small>
                        </div>
                        <a href="{{ route('claim.pica.index') }}" class="btn btn-light border fw-semibold rounded-3 shadow-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="ibox-content">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-triangle"></i> Error:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('claim.pica.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- ========================= --}}
                        {{-- INFORMASI UMUM --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Umum</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Number Claim <span class="text-danger">*</span></label>
                                        <input type="text"
                                               name="nomor_pica"
                                               id="nomor_pica"
                                               class="form-control @error('nomor_pica') is-invalid @enderror"
                                               value="{{ old('nomor_pica') }}"
                                               onblur="this.value = this.value.trim().toUpperCase()"
                                               required>
                                        @error('nomor_pica')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Title PICA <span class="text-danger">*</span></label>
                                        <input type="text" name="judul_pica"
                                            class="form-control @error('judul_pica') is-invalid @enderror"
                                            value="{{ old('judul_pica') }}">
                                        @error('judul_pica')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <select name="sheet" class="form-control @error('sheet') is-invalid @enderror">
                                            <option value="">-- Select Category --</option>
                                            <option value="Function" {{ old('sheet') == 'Function' ? 'selected' : '' }}>Function</option>
                                            <option value="Appearance" {{ old('sheet') == 'Appearance' ? 'selected' : '' }}>Appearance</option>
                                            <option value="Dimension" {{ old('sheet') == 'Dimension' ? 'selected' : '' }}>Dimension</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">List Customer <span class="text-danger">*</span></label>
                                        <select name="customer" id="customer_select" class="form-control @error('customer') is-invalid @enderror">
                                            <option value="">-- Select Customer --</option>
                                            @foreach($masterCustomers as $catName => $customers)
                                                <optgroup label="{{ $catName }}">
                                                    @foreach($customers as $mc)
                                                        <option value="{{ $mc->name }}"
                                                            data-vehicle="{{ $catName }}"
                                                            {{ old('customer') == $mc->name ? 'selected' : '' }}>
                                                            {{ $mc->name }}
                                                        </option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                        @error('customer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        @if($masterCustomers->isEmpty())
                                            <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Belum ada data customer. <a href="{{ route('claim.manage-data.customers.create') }}">Tambah di Manage Data</a>.</small>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Lot Number</label>
                                        <input type="text" name="load_number"
                                            class="form-control @error('load_number') is-invalid @enderror"
                                            value="{{ old('load_number') }}"
                                            placeholder="Nomor lot">
                                        @error('load_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Group</label>
                                        <input type="text" name="group"
                                            class="form-control @error('group') is-invalid @enderror"
                                            value="{{ old('group') }}"
                                            placeholder="Nama group / tim">
                                        @error('group')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Status Part</label>
                                        <select name="status_part" class="form-control @error('status_part') is-invalid @enderror">
                                            <option value="">-- Select Status Part --</option>
                                            <option value="pending"     {{ old('status_part') == 'pending'     ? 'selected' : '' }}>Pending</option>
                                            <option value="repair"      {{ old('status_part') == 'repair'      ? 'selected' : '' }}>Repair</option>
                                            <option value="replacement" {{ old('status_part') == 'replacement' ? 'selected' : '' }}>Replacement</option>
                                        </select>
                                        @error('status_part')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Status Claim</label>
                                        <select name="status_claim" class="form-control @error('status_claim') is-invalid @enderror">
                                            <option value="">-- Select Status Claim --</option>
                                            <option value="official"   {{ old('status_claim') == 'official'   ? 'selected' : '' }}>Official</option>
                                            <option value="unofficial" {{ old('status_claim') == 'unofficial' ? 'selected' : '' }}>Unofficial</option>
                                        </select>
                                        @error('status_claim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Vehicle Class</label>
                                        <input type="text" name="location" id="vehicle_class_input"
                                            class="form-control @error('location') is-invalid @enderror"
                                            value="{{ old('location') }}"
                                            placeholder="Auto-filled dari Customer (4W / 2W / Heavy Duty)">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- INFORMASI PART --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i>Problem Identification</h5>
                            </div>

                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Part Name <span class="text-danger">*</span></label>
                                        <select name="part_name" id="part_name_select" class="form-control" required style="width: 100%;">
                                            <option value="">-- Pilih atau ketik Part Name --</option>
                                            @foreach($masterParts as $mp)
                                                <option value="{{ $mp->part_name }}"
                                                    data-customer="{{ $mp->customer->name ?? '' }}"
                                                    data-part-number="{{ $mp->part_number }}">
                                                    {{ $mp->part_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Part Number * <small class="text-muted">(Auto-fill)</small></label>
                                        <input type="text" name="part_number" id="part_number_input"
                                               class="form-control bg-light"
                                               placeholder="Auto-filled from Part Name"
                                               value="{{ old('part_number') }}"
                                               required readonly tabindex="-1"
                                               style="background-color: #f1f5f9 !important; cursor: not-allowed;"
                                               onfocus="this.blur()">
                                        <small class="text-muted">Automatically filled after selecting Part Name</small>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label">Quantity Defects *</label>
                                        <input type="number" name="qty_defect" class="form-control" value="{{ old('qty_defect') }}" placeholder="0">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Problem Definition *</label>
                                        <textarea name="problem_definition" rows="3" class="form-control">{{ old('problem_definition') }}</textarea>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Root Cause <span class="text-danger">*</span></label>
                                        <div id="root-cause-wrapper">
                                            @php
                                                $oldRootCauses = old('root_causes');
                                                if (!is_array($oldRootCauses)) {
                                                    $oldSingle = old('root_cause', '');
                                                    $oldRootCauses = !empty($oldSingle) ? preg_split('/\r\n|\r|\n/', (string)$oldSingle) : [''];
                                                }
                                                if (empty($oldRootCauses)) { $oldRootCauses = ['']; }
                                            @endphp
                                            @foreach($oldRootCauses as $index => $rcValue)
                                                <div class="d-flex align-items-center gap-2 mb-2 root-cause-row">
                                                    <span class="badge bg-light text-dark border px-2 py-2 root-cause-index" style="min-width:32px; font-size: 0.85rem;">{{ $index + 1 }}</span>
                                                    <input type="text" name="root_causes[]" class="form-control" value="{{ $rcValue }}" placeholder="Akar masalah (Root Cause)..." required>
                                                    <button type="button" class="btn btn-sm btn-danger remove-root-cause-row" title="Hapus Baris" style="min-width:34px;"><i class="fa fa-trash"></i></button>
                                                    <button type="button" class="btn btn-sm btn-success add-root-cause-row" title="Tambah Baris" style="min-width:34px;"><i class="fa fa-plus"></i></button>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('root_causes')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        @error('root_cause')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold"><i class="bi bi-paperclip me-1"></i>Evidence of Finding <span class="text-muted fw-normal">(PNG / PDF, Max 2MB each)</span></label>
                                        <div id="evidence-finding-wrapper">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <input type="file" name="bukti_temuan[]" class="form-control form-control-sm flex-grow-1"
                                                    accept="application/pdf,image/png,image/jpeg" @error('bukti_temuan.*') is-invalid @enderror>
                                                <button type="button" class="btn btn-sm btn-danger remove-finding-file" title="Hapus / Reset File" style="min-width:34px;"><i class="fa fa-trash"></i></button>
                                                <button type="button" class="btn btn-sm btn-success add-finding-file" title="Tambah File" style="min-width:34px;"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                        @error('bukti_temuan.*')
                                        <span class="text-danger small d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- 5 WHY ANALYSIS - OCCURS --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Occurs</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle text-center" id="whyOccursTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Category</th>
                                                <th>Why 1</th>
                                                <th>Why 2</th>
                                                <th>Why 3</th>
                                                <th>Why 4</th>
                                                <th>Why 5</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select name="why_occurs[0][category]" class="form-control">
                                                        <option value="">Select </option>
                                                        <option value="Man">Man</option>
                                                        <option value="Machine">Machine</option>
                                                        <option value="Method">Method</option>
                                                        <option value="Material">Material</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="why_occurs[0][why1]" class="form-control"></td>
                                                <td><input type="text" name="why_occurs[0][why2]" class="form-control"></td>
                                                <td><input type="text" name="why_occurs[0][why3]" class="form-control"></td>
                                                <td><input type="text" name="why_occurs[0][why4]" class="form-control"></td>
                                                <td><input type="text" name="why_occurs[0][why5]" class="form-control"></td>
                                                <td>
                                                    <button type="button" onclick="addWhyOccurs()" class="btn btn-sm btn-success">+</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- 5 WHY ANALYSIS - FLOW OUT --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Flow Out</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle text-center" id="whyFlowOutTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Category</th>
                                                <th>Why 1</th>
                                                <th>Why 2</th>
                                                <th>Why 3</th>
                                                <th>Why 4</th>
                                                <th>Why 5</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select name="why_flow_out[0][category]" class="form-control">
                                                        <option value="">Select</option>
                                                        <option value="Man">Man</option>
                                                        <option value="Machine">Machine</option>
                                                        <option value="Method">Method</option>
                                                        <option value="Material">Material</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="why_flow_out[0][why1]" class="form-control"></td>
                                                <td><input type="text" name="why_flow_out[0][why2]" class="form-control"></td>
                                                <td><input type="text" name="why_flow_out[0][why3]" class="form-control"></td>
                                                <td><input type="text" name="why_flow_out[0][why4]" class="form-control"></td>
                                                <td><input type="text" name="why_flow_out[0][why5]" class="form-control"></td>
                                                <td>
                                                    <button type="button" onclick="addWhyFlowOut()" class="btn btn-sm btn-success">+</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- COUNTERMESURE: WHY OCCURS? --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i>Countermesure: Why Occurs</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="countermeasureTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50">No</th>
                                                <th>Description</th>
                                                <th width="150">PIC</th>
                                                <th width="120">Due Date</th>
                                                <th width="100">Status</th>
                                                <th width="100">Evidence</th>
                                                <th width="150">Admin Action</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td><input type="text" name="countermeasure_occurs[0][description]" class="form-control"></td>
                                                <td><input type="text" name="countermeasure_occurs[0][pic]" class="form-control" ></td>
                                                <td><input type="date" name="countermeasure_occurs[0][due_date]" class="form-control"></td>
                                                <td>
                                                    <input type="text" name="countermeasure_occurs[0][status]" class="form-control text-center fw-bold text-primary" value="Open" readonly style="background-color:#eff6ff; border:1px solid #bfdbfe; cursor:not-allowed;">
                                                </td>
                                                <td>
                                                    <input type="file" name="countermeasure_occurs[0][evidence]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" style="font-size:0.75rem;padding:2px 4px;">
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" name="countermeasure_occurs[0][admin_action]" class="form-control text-center fw-semibold text-secondary" value="-" readonly style="background-color:#f8fafc; border:1px dashed #cbd5e1; cursor:not-allowed;">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureRow()">+</button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- COUNTERMESURE: WHY FLOW OUT? --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i>Countermesure: Why Flow Out</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="countermeasureFlowOutTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50">No</th>
                                                <th>Description</th>
                                                <th width="150">PIC</th>
                                                <th width="120">Due Date</th>
                                                <th width="100">Status</th>
                                                <th width="100">Evidence</th>
                                                <th width="150">Admin Action</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td><input type="text" name="countermeasure_flow_out[0][description]" class="form-control"></td>
                                                <td><input type="text" name="countermeasure_flow_out[0][pic]" class="form-control" ></td>
                                                <td><input type="date" name="countermeasure_flow_out[0][due_date]" class="form-control"></td>
                                                <td>
                                                    <input type="text" name="countermeasure_flow_out[0][status]" class="form-control text-center fw-bold text-primary" value="Open" readonly style="background-color:#eff6ff; border:1px solid #bfdbfe; cursor:not-allowed;">
                                                </td>
                                                <td>
                                                    <input type="file" name="countermeasure_flow_out[0][evidence]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" style="font-size:0.75rem;padding:2px 4px;">
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" name="countermeasure_flow_out[0][admin_action]" class="form-control text-center fw-semibold text-secondary" value="-" readonly style="background-color:#f8fafc; border:1px dashed #cbd5e1; cursor:not-allowed;">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureFlowOutRow()">+</button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- EVIDENCE REPORT --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-image me-2"></i>Evidence Report <span class="text-muted fw-normal" style="font-size:0.85rem;">(PNG / PDF)</span></h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Upload Evidence Report</label>
                                        <div id="evidence-report-wrapper">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <input type="file" name="evidence_report[]" class="form-control form-control-sm flex-grow-1"
                                                    accept="application/pdf,image/png,image/jpeg">
                                                <button type="button" class="btn btn-sm btn-danger remove-report-file" title="Hapus / Reset File" style="min-width:34px;"><i class="fa fa-trash"></i></button>
                                                <button type="button" class="btn btn-sm btn-success add-report-file" title="Tambah File" style="min-width:34px;"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- COUNTERMEASURE --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-check2-circle me-2"></i>Countermeasure</h5>
                            </div>

                            <div class="card-body row g-3">

                                {{-- NEED SUPPORT TEAM --}}
                                <div class="col-12">
                                    <label class="form-label">Need Support Team</label>
                                    <div class="d-flex flex-wrap">
                                        @foreach($groupedDepartments as $dept)
                                            @php $slugId = \Illuminate\Support\Str::slug($dept['name']); @endphp
                                            <label class="support-team-chip" for="perm_dept_{{ $slugId }}">
                                                <input type="checkbox"
                                                    name="permanent[need_support_team][]"
                                                    value="{{ $dept['id'] }}"
                                                    id="perm_dept_{{ $slugId }}">
                                                {{ $dept['name'] }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Action Description</label>
                                    <textarea name="permanent[action]" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Upload Evidence</label>
                                    <input type="file" name="permanent[evidence][]" class="form-control" disabled
                                        accept=".jpg,.jpeg,.png,.pdf" multiple>
                                </div>

                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- DOCUMENTS TO UPDATE --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-folder-check me-2"></i>Documents to Update</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-12">
                                        <label class="form-label">Pilih Dokumen yang Perlu Diupdate <span class="text-danger">*</span></label>
                                        <div class="border p-3 rounded bg-light">
                                            <div class="row g-2">
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="PFMEA" id="doc_pfmea" name="documents_to_update[]" {{ in_array('PFMEA', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_pfmea">
                                                            <i class="bi bi-diagram-3 me-1 text-primary"></i> PFMEA
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="DFMEA" id="doc_dfmea" name="documents_to_update[]" {{ in_array('DFMEA', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_dfmea">
                                                            <i class="bi bi-diagram-3 me-1 text-info"></i> DFMEA
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="QCPC" id="doc_qcpc" name="documents_to_update[]" {{ in_array('QCPC', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_qcpc">
                                                            <i class="bi bi-file-earmark-spreadsheet me-1 text-success"></i> QCPC
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="SOP" id="doc_sop" name="documents_to_update[]" {{ in_array('SOP', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_sop">
                                                            <i class="bi bi-file-earmark-text me-1 text-warning"></i> SOP
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="IK" id="doc_ik" name="documents_to_update[]" {{ in_array('IK', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_ik">
                                                            <i class="bi bi-journal-text me-1 text-secondary"></i> IK (Instruksi Kerja)
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="Contingency Plan" id="doc_contingency" name="documents_to_update[]" {{ in_array('Contingency Plan', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_contingency">
                                                            <i class="bi bi-shield-check me-1 text-danger"></i> Contingency Plan
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input doc-checkbox" type="checkbox" value="SPS" id="doc_sps" name="documents_to_update[]" {{ in_array('SPS', old('documents_to_update', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="doc_sps">
                                                            <i class="bi bi-sliders me-1 text-dark"></i> SPS
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @error('documents_to_update')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- EQUIPMENT TO IMPROVE --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-tools me-2"></i>Equipment to improve</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Pilih Equipment yang Perlu Di-improve</label>
                                        <div class="border p-3 rounded bg-light">
                                            <div class="d-flex flex-wrap align-items-center" style="gap: 20px;">
                                                <div class="form-check d-flex align-items-center mb-0">
                                                    <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="JIG" id="equip_jig" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('JIG', old('equipment_to_improve', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="equip_jig" style="cursor: pointer; user-select: none;">
                                                        JIG
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center mb-0">
                                                    <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Machine" id="equip_machine" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Machine', old('equipment_to_improve', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="equip_machine" style="cursor: pointer; user-select: none;">
                                                        Machine
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center mb-0">
                                                    <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Mold" id="equip_mold" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Mold', old('equipment_to_improve', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="equip_mold" style="cursor: pointer; user-select: none;">
                                                        Mold
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center mb-0">
                                                    <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Equipment" id="equip_equipment" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Equipment', old('equipment_to_improve', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="equip_equipment" style="cursor: pointer; user-select: none;">
                                                        Equipment
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @error('equipment_to_improve')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- PFMEA REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="pfmea-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-diagram-3 me-2"></i>PFMEA Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">PFMEA ID Number <span class="text-danger">*</span></label>
                                        <select name="pfmea_id" id="pfmea_id" class="form-control">
                                            <option value="">-- Select PFMEA --</option>
                                            @foreach($pfmeas as $pfmea)
                                                <option value="{{ $pfmea->id }}"
                                                    data-subject="{{ $pfmea->subject }}"
                                                    data-pic-id="{{ $pfmea->created_by }}">
                                                    {{ $pfmea->pfmea_number }} - {{ $pfmea->subject }} ({{ $pfmea->customer_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Type to search PFMEA Number or Subject</small>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Part Name</label>
                                        <input type="text" name="pfmea_part_name" id="pfmea_part_name" class="form-control" placeholder="Auto-filled from PFMEA" readonly>
                                        <small class="text-muted">Automatically filled when PFMEA is selected</small>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">PIC Update PFMEA <span class="text-danger">*</span></label>
                                        <select name="pfmea_pic_id" id="pfmea_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update PFMEA --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ old('pfmea_pic_id') == $pic->id ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen PFMEA</small>
                                        @error('pfmea_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- DFMEA REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="dfmea-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-diagram-3 me-2"></i>DFMEA Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">DFMEA ID Number <span class="text-danger">*</span></label>
                                        <select name="dfmea_id" id="dfmea_id" class="form-control">
                                            <option value="">-- Select DFMEA --</option>
                                            @foreach($dfmeas as $dfmea)
                                                <option value="{{ $dfmea->id }}"
                                                    data-part-name="{{ $dfmea->part_name }}"
                                                    data-pic-id="{{ $dfmea->created_by }}">
                                                    {{ $dfmea->document_number }} - {{ $dfmea->part_name }} ({{ $dfmea->customer_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Type to search DFMEA Number or Subject</small>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Part Name</label>
                                        <input type="text" name="dfmea_part_name" id="dfmea_part_name" class="form-control" placeholder="Auto-filled from DFMEA" readonly>
                                        <small class="text-muted">Automatically filled when DFMEA is selected</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update DFMEA <span class="text-danger">*</span></label>
                                        <select name="dfmea_pic_id" id="dfmea_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update DFMEA --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ old('dfmea_pic_id') == $pic->id ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen DFMEA</small>
                                        @error('dfmea_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- QCPC REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="qcpc-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-file-earmark-spreadsheet me-2"></i>QCPC Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">QCPC ID Number <span class="text-danger">*</span></label>
                                        <select name="qcpc_id" id="qcpc_id" class="form-control">
                                            <option value="">-- Select QCPC --</option>
                                            @foreach($qcpcs as $qcpc)
                                                <option value="{{ $qcpc->id }}"
                                                    data-part-name="{{ $qcpc->part_name }}"
                                                    data-pic-id="{{ $qcpc->created_by }}">
                                                    {{ $qcpc->part_number }} - {{ $qcpc->part_name }} ({{ $qcpc->customer_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Type to search QCPC Number or Subject</small>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Part Name</label>
                                        <input type="text" name="qcpc_part_name" id="qcpc_part_name" class="form-control" placeholder="Auto-filled from QCPC" readonly>
                                        <small class="text-muted">Automatically filled when QCPC is selected</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update QCPC <span class="text-danger">*</span></label>
                                        <select name="qcpc_pic_id" id="qcpc_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update QCPC --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ old('qcpc_pic_id') == $pic->id ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen QCPC</small>
                                        @error('qcpc_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- SOP REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="sop-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-file-earmark-text me-2"></i>SOP Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Dokumen SOP <span class="text-danger">*</span></label>
                                        <input type="text" name="sop_number" id="sop_number" class="form-control" placeholder="Contoh: SOP-PRD-001" value="{{ old('sop_number') }}">
                                        <small class="text-muted">Nomor atau kode dokumen SOP yang perlu diupdate</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Dokumen / Keterangan SOP</label>
                                        <input type="text" name="sop_part_name" id="sop_part_name" class="form-control" placeholder="Contoh: Prosedur Pengelasan & Perakitan..." value="{{ old('sop_part_name') }}">
                                        <small class="text-muted">Uraian judul / cakupan proses dokumen SOP</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update SOP <span class="text-danger">*</span></label>
                                        <select name="sop_pic_id" id="sop_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update SOP --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ (old('sop_pic_id') == $pic->id || (!old('sop_pic_id') && auth()->id() == $pic->id)) ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen SOP</small>
                                        @error('sop_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- IK REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="ik-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-journal-text me-2"></i>IK (Instruksi Kerja) Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Dokumen IK <span class="text-danger">*</span></label>
                                        <input type="text" name="ik_number" id="ik_number" class="form-control" placeholder="Contoh: IK-ASSY-002" value="{{ old('ik_number') }}">
                                        <small class="text-muted">Nomor atau kode dokumen Instruksi Kerja yang perlu diupdate</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Dokumen / Keterangan IK</label>
                                        <input type="text" name="ik_part_name" id="ik_part_name" class="form-control" placeholder="Contoh: Instruksi Pengencangan Baut M8..." value="{{ old('ik_part_name') }}">
                                        <small class="text-muted">Uraian judul / cakupan instruksi kerja</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update IK <span class="text-danger">*</span></label>
                                        <select name="ik_pic_id" id="ik_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update IK --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ (old('ik_pic_id') == $pic->id || (!old('ik_pic_id') && auth()->id() == $pic->id)) ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen IK</small>
                                        @error('ik_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- CONTINGENCY PLAN REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="contingency-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-shield-check me-2"></i>Contingency Plan Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Dokumen Contingency Plan <span class="text-danger">*</span></label>
                                        <input type="text" name="contingency_number" id="contingency_number" class="form-control" placeholder="Contoh: CP-PLANT-003" value="{{ old('contingency_number') }}">
                                        <small class="text-muted">Nomor / kode dokumen Contingency Plan yang perlu diupdate</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Dokumen / Keterangan Contingency Plan</label>
                                        <input type="text" name="contingency_part_name" id="contingency_part_name" class="form-control" placeholder="Contoh: Rencana Kontingensi Mesin Injection 2..." value="{{ old('contingency_part_name') }}">
                                        <small class="text-muted">Uraian judul / cakupan contingency plan</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update Contingency Plan <span class="text-danger">*</span></label>
                                        <select name="contingency_pic_id" id="contingency_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update Contingency Plan --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ (old('contingency_pic_id') == $pic->id || (!old('contingency_pic_id') && auth()->id() == $pic->id)) ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen Contingency Plan</small>
                                        @error('contingency_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- SPS REFERENCE (Conditional) --}}
                        {{-- ========================= --}}
                        <div class="card mb-4 border-0 shadow-sm" id="sps-reference-card" style="display: none;">
                            <div class="card-header border-bottom-0 pt-3 pb-2 text-white" style="background-color: #2f4050;">
                                <h5 class="fw-bold text-white mb-0"><i class="bi bi-sliders me-2"></i>SPS (Standard Parameter Setting) Reference</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Dokumen SPS <span class="text-danger">*</span></label>
                                        <input type="text" name="sps_number" id="sps_number" class="form-control" placeholder="Contoh: SPS-INJ-004" value="{{ old('sps_number') }}">
                                        <small class="text-muted">Nomor atau kode dokumen SPS yang perlu diupdate</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Dokumen / Keterangan SPS</label>
                                        <input type="text" name="sps_part_name" id="sps_part_name" class="form-control" placeholder="Contoh: Parameter Suhu & Tekanan Injeksi..." value="{{ old('sps_part_name') }}">
                                        <small class="text-muted">Uraian judul / spesifikasi parameter setting</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">PIC Update SPS <span class="text-danger">*</span></label>
                                        <select name="sps_pic_id" id="sps_pic_id" class="form-control">
                                            <option value="">-- Pilih PIC yang akan update SPS --</option>
                                            @foreach($pfmeaPics as $pic)
                                                <option value="{{ $pic->id }}" {{ (old('sps_pic_id') == $pic->id || (!old('sps_pic_id') && auth()->id() == $pic->id)) ? 'selected' : '' }}>
                                                    {{ $pic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">User yang bertanggung jawab melakukan update dokumen SPS</small>
                                        @error('sps_pic_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ========================= --}}
                        {{-- BUTTON --}}
                        {{-- ========================= --}}
                        <div class="text-end mb-5">
                            <a href="{{ route('claim.pica.index') }}" class="btn btn-outline-secondary px-4">
                                Back
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i> Submit
                            </button>
                        </div>

                    </form>
                </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const docCheckboxes = document.querySelectorAll('.doc-checkbox');

    const pfmeaCard       = document.getElementById('pfmea-reference-card');
    const dfmeaCard       = document.getElementById('dfmea-reference-card');
    const qcpcCard        = document.getElementById('qcpc-reference-card');
    const sopCard         = document.getElementById('sop-reference-card');
    const ikCard          = document.getElementById('ik-reference-card');
    const contingencyCard = document.getElementById('contingency-reference-card');
    const spsCard         = document.getElementById('sps-reference-card');

    function toggleDocumentCards() {
        const isPfmeaChecked       = document.getElementById('doc_pfmea')?.checked;
        const isDfmeaChecked       = document.getElementById('doc_dfmea')?.checked;
        const isQcpcChecked        = document.getElementById('doc_qcpc')?.checked;
        const isSopChecked         = document.getElementById('doc_sop')?.checked;
        const isIkChecked          = document.getElementById('doc_ik')?.checked;
        const isContingencyChecked = document.getElementById('doc_contingency')?.checked;
        const isSpsChecked         = document.getElementById('doc_sps')?.checked;

        if (pfmeaCard) pfmeaCard.style.display = isPfmeaChecked ? 'block' : 'none';
        if (dfmeaCard) dfmeaCard.style.display = isDfmeaChecked ? 'block' : 'none';
        if (qcpcCard)  qcpcCard.style.display  = isQcpcChecked  ? 'block' : 'none';
        if (sopCard)   sopCard.style.display   = isSopChecked   ? 'block' : 'none';
        if (ikCard)    ikCard.style.display    = isIkChecked    ? 'block' : 'none';
        if (contingencyCard) contingencyCard.style.display = isContingencyChecked ? 'block' : 'none';
        if (spsCard)   spsCard.style.display   = isSpsChecked   ? 'block' : 'none';

        if (!isPfmeaChecked) {
            if (typeof $ !== 'undefined' && $('#pfmea_id').length) {
                $('#pfmea_id').val('').trigger('change.select2');
            } else if (document.getElementById('pfmea_id')) {
                document.getElementById('pfmea_id').value = '';
            }
            if (document.getElementById('pfmea_part_name')) document.getElementById('pfmea_part_name').value = '';
            if (document.getElementById('pfmea_pic_id')) document.getElementById('pfmea_pic_id').value = '';
        }
        if (!isDfmeaChecked) {
            if (typeof $ !== 'undefined' && $('#dfmea_id').length) {
                $('#dfmea_id').val('').trigger('change.select2');
            } else if (document.getElementById('dfmea_id')) {
                document.getElementById('dfmea_id').value = '';
            }
            if (document.getElementById('dfmea_part_name')) document.getElementById('dfmea_part_name').value = '';
            if (document.getElementById('dfmea_pic_id')) document.getElementById('dfmea_pic_id').value = '';
        }
        if (!isQcpcChecked) {
            if (typeof $ !== 'undefined' && $('#qcpc_id').length) {
                $('#qcpc_id').val('').trigger('change.select2');
            } else if (document.getElementById('qcpc_id')) {
                document.getElementById('qcpc_id').value = '';
            }
            if (document.getElementById('qcpc_part_name')) document.getElementById('qcpc_part_name').value = '';
            if (document.getElementById('qcpc_pic_id')) document.getElementById('qcpc_pic_id').value = '';
        }
        if (!isSopChecked) {
            if (document.getElementById('sop_number')) document.getElementById('sop_number').value = '';
            if (document.getElementById('sop_part_name')) document.getElementById('sop_part_name').value = '';
            if (document.getElementById('sop_pic_id')) document.getElementById('sop_pic_id').value = '';
        }
        if (!isIkChecked) {
            if (document.getElementById('ik_number')) document.getElementById('ik_number').value = '';
            if (document.getElementById('ik_part_name')) document.getElementById('ik_part_name').value = '';
            if (document.getElementById('ik_pic_id')) document.getElementById('ik_pic_id').value = '';
        }
        if (!isContingencyChecked) {
            if (document.getElementById('contingency_number')) document.getElementById('contingency_number').value = '';
            if (document.getElementById('contingency_part_name')) document.getElementById('contingency_part_name').value = '';
            if (document.getElementById('contingency_pic_id')) document.getElementById('contingency_pic_id').value = '';
        }
        if (!isSpsChecked) {
            if (document.getElementById('sps_number')) document.getElementById('sps_number').value = '';
            if (document.getElementById('sps_part_name')) document.getElementById('sps_part_name').value = '';
            if (document.getElementById('sps_pic_id')) document.getElementById('sps_pic_id').value = '';
        }
    }

    docCheckboxes.forEach(cb => cb.addEventListener('change', toggleDocumentCards));
    toggleDocumentCards();
});
</script>

<script>
function toggleDeptCard(checkbox, cardId) {
    const card = document.getElementById(cardId);
    if (!card) return;
    if (checkbox.checked) {
        card.classList.add('bg-primary', 'bg-opacity-10', 'border-primary');
        card.classList.remove('bg-light');
    } else {
        card.classList.remove('bg-primary', 'bg-opacity-10', 'border-primary');
        card.classList.add('bg-light');
    }
}

document.addEventListener('click', function(e) {
    const addFinding       = e.target.closest('.add-finding-file');
    const removeFinding    = e.target.closest('.remove-finding-file');
    const addReport        = e.target.closest('.add-report-file');
    const removeReport     = e.target.closest('.remove-report-file');
    const addRootCause     = e.target.closest('.add-root-cause-row');
    const removeRootCause  = e.target.closest('.remove-root-cause-row');

    if (addRootCause) {
        const wrapper = document.getElementById('root-cause-wrapper');
        const count = wrapper.querySelectorAll('.root-cause-row').length + 1;
        const newRow = document.createElement('div');
        newRow.className = 'd-flex align-items-center gap-2 mb-2 root-cause-row';
        newRow.innerHTML = `
            <span class="badge bg-light text-dark border px-2 py-2 root-cause-index" style="min-width:32px; font-size: 0.85rem;">${count}</span>
            <input type="text" name="root_causes[]" class="form-control" placeholder="Akar masalah (Root Cause)..." required>
            <button type="button" class="btn btn-sm btn-danger remove-root-cause-row" title="Hapus Baris" style="min-width:34px;"><i class="fa fa-trash"></i></button>
            <button type="button" class="btn btn-sm btn-success add-root-cause-row" title="Tambah Baris" style="min-width:34px;"><i class="fa fa-plus"></i></button>
        `;
        wrapper.appendChild(newRow);
        updateRootCauseIndices();
    }

    if (removeRootCause) {
        const wrapper = document.getElementById('root-cause-wrapper');
        const rows = wrapper.querySelectorAll('.root-cause-row');
        if (rows.length > 1) {
            removeRootCause.closest('.root-cause-row').remove();
            updateRootCauseIndices();
        } else {
            const input = removeRootCause.closest('.root-cause-row').querySelector('input[type="text"]');
            if (input) input.value = '';
        }
    }

    if (addFinding) {
        const wrapper = document.getElementById('evidence-finding-wrapper');
        const newRow = document.createElement('div');
        newRow.className = 'd-flex align-items-center gap-2 mb-2';
        newRow.innerHTML = `
            <input type="file" name="bukti_temuan[]" class="form-control form-control-sm flex-grow-1" accept="application/pdf,image/png,image/jpeg">
            <button type="button" class="btn btn-sm btn-danger remove-finding-file" title="Hapus Baris" style="min-width:34px;"><i class="fa fa-trash"></i></button>
            <button type="button" class="btn btn-sm btn-success add-finding-file" title="Tambah File" style="min-width:34px;"><i class="fa fa-plus"></i></button>
        `;
        wrapper.appendChild(newRow);
    }

    if (removeFinding) {
        const wrapper = document.getElementById('evidence-finding-wrapper');
        const rows = wrapper.querySelectorAll('.d-flex');
        if (rows.length > 1) {
            removeFinding.closest('.d-flex').remove();
        } else {
            const input = removeFinding.closest('.d-flex').querySelector('input[type="file"]');
            if (input) input.value = '';
        }
    }

    if (addReport) {
        const wrapper = document.getElementById('evidence-report-wrapper');
        const newRow = document.createElement('div');
        newRow.className = 'd-flex align-items-center gap-2 mb-2';
        newRow.innerHTML = `
            <input type="file" name="evidence_report[]" class="form-control form-control-sm flex-grow-1" accept="application/pdf,image/png,image/jpeg">
            <button type="button" class="btn btn-sm btn-danger remove-report-file" title="Hapus Baris" style="min-width:34px;"><i class="fa fa-trash"></i></button>
            <button type="button" class="btn btn-sm btn-success add-report-file" title="Tambah File" style="min-width:34px;"><i class="fa fa-plus"></i></button>
        `;
        wrapper.appendChild(newRow);
    }

    if (removeReport) {
        const wrapper = document.getElementById('evidence-report-wrapper');
        const rows = wrapper.querySelectorAll('.d-flex');
        if (rows.length > 1) {
            removeReport.closest('.d-flex').remove();
        } else {
            const input = removeReport.closest('.d-flex').querySelector('input[type="file"]');
            if (input) input.value = '';
        }
    }
});

function updateRootCauseIndices() {
    const wrapper = document.getElementById('root-cause-wrapper');
    if (!wrapper) return;
    const rows = wrapper.querySelectorAll('.root-cause-row');
    rows.forEach((row, idx) => {
        const badge = row.querySelector('.root-cause-index');
        if (badge) badge.textContent = idx + 1;
    });
}

// Data users untuk dropdown PIC countermeasure
const allPicUsers = @json($allUsers);

function addCountermeasureRow() {
    let table = document.getElementById('countermeasureTable').getElementsByTagName('tbody')[0];
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>${rowCount + 1}</td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][description]" class="form-control"></td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][pic]" class="form-control"></td>
        <td><input type="date" name="countermeasure_occurs[${rowCount}][due_date]" class="form-control"></td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][status]" class="form-control text-center fw-bold text-primary" value="Open" readonly style="background-color:#eff6ff; border:1px solid #bfdbfe; cursor:not-allowed;"></td>
        <td><input type="file" name="countermeasure_occurs[${rowCount}][evidence]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" style="font-size:0.75rem;padding:2px 4px;"></td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][admin_action]" class="form-control text-center fw-semibold text-secondary" value="-" readonly style="background-color:#f8fafc; border:1px dashed #cbd5e1; cursor:not-allowed;"></td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureRow()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
        </td>
    `;
}

function addCountermeasureFlowOutRow() {
    let table = document.getElementById('countermeasureFlowOutTable').getElementsByTagName('tbody')[0];
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>${rowCount + 1}</td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][description]" class="form-control"></td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][pic]" class="form-control"></td>
        <td><input type="date" name="countermeasure_flow_out[${rowCount}][due_date]" class="form-control"></td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][status]" class="form-control text-center fw-bold text-primary" value="Open" readonly style="background-color:#eff6ff; border:1px solid #bfdbfe; cursor:not-allowed;"></td>
        <td><input type="file" name="countermeasure_flow_out[${rowCount}][evidence]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" style="font-size:0.75rem;padding:2px 4px;"></td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][admin_action]" class="form-control text-center fw-semibold text-secondary" value="-" readonly style="background-color:#f8fafc; border:1px dashed #cbd5e1; cursor:not-allowed;"></td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureFlowOutRow()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
        </td>
    `;
}

function addWhyOccurs() {
    let table = document.getElementById('whyOccursTable').getElementsByTagName('tbody')[0];
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>
            <select name="why_occurs[${rowCount}][category]" class="form-control">
                <option value="">Select</option>
                <option value="Man">Man</option>
                <option value="Machine">Machine</option>
                <option value="Method">Method</option>
                <option value="Material">Material</option>
            </select>
        </td>
        <td><input type="text" name="why_occurs[${rowCount}][why1]" class="form-control"></td>
        <td><input type="text" name="why_occurs[${rowCount}][why2]" class="form-control"></td>
        <td><input type="text" name="why_occurs[${rowCount}][why3]" class="form-control"></td>
        <td><input type="text" name="why_occurs[${rowCount}][why4]" class="form-control"></td>
        <td><input type="text" name="why_occurs[${rowCount}][why5]" class="form-control"></td>
        <td><button type="button" onclick="this.closest('tr').remove()" class="btn btn-sm btn-danger">-</button></td>
    `;
}

function addWhyFlowOut() {
    let table = document.getElementById('whyFlowOutTable').getElementsByTagName('tbody')[0];
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>
            <select name="why_flow_out[${rowCount}][category]" class="form-control">
                <option value="">Select</option>
                <option value="Man">Man</option>
                <option value="Machine">Machine</option>
                <option value="Method">Method</option>
                <option value="Material">Material</option>
            </select>
        </td>
        <td><input type="text" name="why_flow_out[${rowCount}][why1]" class="form-control"></td>
        <td><input type="text" name="why_flow_out[${rowCount}][why2]" class="form-control"></td>
        <td><input type="text" name="why_flow_out[${rowCount}][why3]" class="form-control"></td>
        <td><input type="text" name="why_flow_out[${rowCount}][why4]" class="form-control"></td>
        <td><input type="text" name="why_flow_out[${rowCount}][why5]" class="form-control"></td>
        <td><button type="button" onclick="this.closest('tr').remove()" class="btn btn-sm btn-danger">-</button></td>
    `;
}

function removeRow(btn) {
    const row = btn.closest('tr');
    const tbody = row.closest('tbody');
    if (tbody.rows.length > 1) row.remove();
}

$(document).ready(function () {
    const $customerSelect  = $('#customer_select');
    const $partNameSelect  = $('#part_name_select');
    const $partNumberInput = $('#part_number_input');

    if (typeof $ !== 'undefined' && $.fn.select2) {
        if ($.fn.select2.amd) {
            try {
                $.fn.select2.amd.require(['select2/dropdown/attachBody'], function (AttachBody) {
                    AttachBody.prototype._positionDropdown = function () {
                        var offset = this.$container.offset();
                        var height = this.$container.outerHeight(false);
                        var width = this.$container.outerWidth(false);

                        this.$dropdown.removeClass('select2-dropdown--above').addClass('select2-dropdown--below');
                        this.$dropdownContainer.removeClass('select2-container--above').addClass('select2-container--below');

                        this.$dropdownContainer.css({
                            top: (offset.top + height) + 'px',
                            left: offset.left + 'px',
                            width: width + 'px',
                            position: 'absolute'
                        });
                    };
                });
            } catch (e) {
                console.warn('Select2 AMD attachBody override skipped', e);
            }
        }

        $customerSelect.select2({ placeholder: '-- Select Customer --', allowClear: true, width: '100%' });
        $('#pfmea_id').select2({ placeholder: '-- Select PFMEA --', allowClear: true, width: '100%' });
        $('#dfmea_id').select2({ placeholder: '-- Select DFMEA --', allowClear: true, width: '100%' });
        $('#qcpc_id').select2({ placeholder: '-- Select QCPC --', allowClear: true, width: '100%' });

        $partNameSelect.select2({
            placeholder: '-- Pilih atau ketik Part Name --',
            allowClear: true,
            width: '100%',
            tags: true,
            createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') return null;

                // Check if term already exists in available options
                var exists = false;
                $partNameSelect.find('option').each(function () {
                    if ($(this).text().trim().toUpperCase() === term.toUpperCase()) {
                        exists = true;
                        return false;
                    }
                });

                if (exists) {
                    return null; // Don't create duplicate tag if part exists
                }

                return { id: term, text: term + ' (Baru)', newTag: true };
            }
        });
    }

    // Simpan semua opsi part awal
    const allPartOptions = $partNameSelect.find('option').clone();

    function isCustomerMatch(selectedCust, partCust) {
        if (!selectedCust) return true;
        if (!partCust) return true;
        if (selectedCust === partCust) return true;

        // Prefix match (e.g. AHM 3 & AHM 4 -> AHM; ADM KAP 1 & ADM SAP -> ADM)
        const selPrefix = selectedCust.split(' ')[0];
        const partPrefix = partCust.split(' ')[0];
        if (selPrefix && partPrefix && selPrefix === partPrefix && selPrefix.length >= 3) {
            return true;
        }
        return false;
    }

    function filterParts() {
        const selectedCustomer = ($customerSelect.val() || '').trim().toUpperCase();
        $partNameSelect.empty();
        $partNameSelect.append('<option value="">-- Pilih atau ketik Part Name --</option>');

        let matchedCount = 0;
        allPartOptions.each(function() {
            if (!this.value) return;
            const partCust = ($(this).data('customer') || $(this).data('customer-name') || '').toString().trim().toUpperCase();
            if (isCustomerMatch(selectedCustomer, partCust)) {
                $partNameSelect.append($(this).clone());
                matchedCount++;
            }
        });

        // Fallback: If no matched parts for selected customer, append all parts so user is never stuck
        if (matchedCount === 0 && selectedCustomer) {
            allPartOptions.each(function() {
                if (!this.value) return;
                $partNameSelect.append($(this).clone());
            });
        }

        $partNameSelect.trigger('change');
    }

    $customerSelect.on('change select2:select', function () {
        const selected = $(this).find(':selected');
        const vehicle = selected.data('vehicle') || '';
        if (vehicle) {
            $('#vehicle_class_input').val(vehicle);
        }
        filterParts();
    });

    $customerSelect.on('select2:clear', function () {
        $('#vehicle_class_input').val('');
        filterParts();
    });

    $partNameSelect.on('select2:select change', function () {
        const selected = $(this).find(':selected');
        const partNumber = selected.data('part-number') || '';
        const partCust = selected.data('customer') || '';

        if (partNumber) {
            $partNumberInput.val(partNumber);
        }

        // Jika customer belum dipilih dan part memiliki relasi customer, bantu pilihkan customer
        if (partCust && !$customerSelect.val()) {
            $customerSelect.val(partCust).trigger('change');
        }
    });

    $partNameSelect.on('select2:clear', function () {
        $partNumberInput.val('');
    });

    $('#pfmea_id').on('select2:select change', function() {
        const $opt = $(this).find(':selected');
        const val = $(this).val();
        if (val && $opt.length) {
            const subject = $opt.attr('data-subject') || $opt.data('subject') || '';
            const picId = $opt.attr('data-pic-id') || $opt.data('pic-id') || '';
            $('#pfmea_part_name').val(subject);
            if (picId) {
                $('#pfmea_pic_id').val(picId).trigger('change');
            }
        }
    }).on('select2:clear', function() {
        $('#pfmea_part_name').val('');
        $('#pfmea_pic_id').val('').trigger('change');
    });

    $('#dfmea_id').on('select2:select change', function() {
        const $opt = $(this).find(':selected');
        const val = $(this).val();
        if (val && $opt.length) {
            const partName = $opt.attr('data-part-name') || $opt.data('part-name') || '';
            const picId = $opt.attr('data-pic-id') || $opt.data('pic-id') || '';
            $('#dfmea_part_name').val(partName);
            if (picId) {
                $('#dfmea_pic_id').val(picId).trigger('change');
            }
        }
    }).on('select2:clear', function() {
        $('#dfmea_part_name').val('');
        $('#dfmea_pic_id').val('').trigger('change');
    });

    $('#qcpc_id').on('select2:select change', function() {
        const $opt = $(this).find(':selected');
        const val = $(this).val();
        if (val && $opt.length) {
            const partName = $opt.attr('data-part-name') || $opt.data('part-name') || '';
            const picId = $opt.attr('data-pic-id') || $opt.data('pic-id') || '';
            $('#qcpc_part_name').val(partName);
            if (picId) {
                $('#qcpc_pic_id').val(picId).trigger('change');
            }
        }
    }).on('select2:clear', function() {
        $('#qcpc_part_name').val('');
        $('#qcpc_pic_id').val('').trigger('change');
    });
});
</script>
@endpush


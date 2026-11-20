@extends('layouts.app-master')

@section('content')
<style>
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
                        <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edit PICA — {{ $pica->nomor_pica }}</h5>
                        <small class="text-muted">Perbaiki data PICA sesuai catatan revisi dari approver</small>
                    </div>
                    <a href="{{ route('claim.pica.show', $pica->id) }}" class="btn btn-default btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="ibox-content">
                {{-- Tampilkan catatan revisi dari approver --}}
                @php
                    $lastRevised = $pica->claimApprovals()->where('status','revised')->orderBy('acted_at','desc')->first();
                @endphp
                @if($lastRevised)
                <div class="alert alert-warning">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                    <strong>Catatan Revisi dari Approver:</strong><br>
                    <em>"{{ $lastRevised->notes }}"</em>
                    <small class="d-block text-muted mt-1">— {{ $lastRevised->user->name ?? '' }}, {{ $lastRevised->acted_at?->format('d M Y H:i') }}</small>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('claim.pica.update', $pica->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- ========================= --}}
                    {{-- INFORMASI UMUM --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-info-circle me-2"></i>Informasi Umum</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Number Claim <span class="text-danger">*</span></label>
                                    <input type="text" name="nomor_pica" class="form-control @error('nomor_pica') is-invalid @enderror"
                                        value="{{ old('nomor_pica', $pica->nomor_pica) }}" required>
                                    @error('nomor_pica')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Title PICA</label>
                                    <input type="text" name="judul_pica" class="form-control"
                                        value="{{ old('judul_pica', $pica->judul_pica) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="sheet" class="form-control">
                                        <option value="">-- Select Category --</option>
                                        @foreach(['Function','Appearance','Dimension'] as $opt)
                                            <option value="{{ $opt }}" {{ old('sheet', $pica->sheet) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">List Customer</label>
                                    <select name="customer" class="form-control">
                                        <option value="">-- Select Customer --</option>
                                        @foreach(['TMMIN','ADM SAP','ADM KAP#1','ADM KAP#2','IAMI','AHM#3','AHM#4','SUGITY','TSC','ASKI','KBI','MDI','PENSTONE','KUBOTA','YANMAR','TORICA','TMV','AHM Eksport','PAMA','ANDIN'] as $cust)
                                            <option value="{{ $cust }}" {{ old('customer', $pica->customer) == $cust ? 'selected' : '' }}>{{ $cust }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Load Number</label>
                                    <input type="text" name="load_number" class="form-control"
                                        value="{{ old('load_number', $pica->load_number) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Group</label>
                                    <input type="text" name="group" class="form-control"
                                        value="{{ old('group', $pica->group) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Part</label>
                                    <select name="status_part" class="form-control">
                                        <option value="">-- Select Status Part --</option>
                                        @foreach(['pending'=>'Pending','repair'=>'Repair','replacement'=>'Replacement'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_part', $pica->status_part) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Claim</label>
                                    <select name="status_claim" class="form-control">
                                        <option value="">-- Select Status Claim --</option>
                                        @foreach(['official'=>'Official','unofficial'=>'Unofficial'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_claim', $pica->status_claim) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- PROBLEM IDENTIFICATION --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-box-seam me-2"></i>Problem Identification</strong>
                        </div>
                        <div class="card-body">
                {{-- Tampilkan catatan revisi dari approver --}}
                @php
                    $lastRevised = $pica->claimApprovals()->where('status','revised')->orderBy('acted_at','desc')->first();
                @endphp
                @if($lastRevised)
                <div class="alert alert-warning">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                    <strong>Catatan Revisi dari Approver:</strong><br>
                    <em>"{{ $lastRevised->notes }}"</em>
                    <small class="d-block text-muted mt-1">— {{ $lastRevised->user->name ?? '' }}, {{ $lastRevised->acted_at?->format('d M Y H:i') }}</small>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('claim.pica.update', $pica->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- ========================= --}}
                    {{-- INFORMASI UMUM --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-info-circle me-2"></i>Informasi Umum</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Number Claim <span class="text-danger">*</span></label>
                                    <input type="text" name="nomor_pica" class="form-control @error('nomor_pica') is-invalid @enderror"
                                        value="{{ old('nomor_pica', $pica->nomor_pica) }}" required>
                                    @error('nomor_pica')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Title PICA</label>
                                    <input type="text" name="judul_pica" class="form-control"
                                        value="{{ old('judul_pica', $pica->judul_pica) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="sheet" class="form-control">
                                        <option value="">-- Select Category --</option>
                                        @foreach(['Function','Appearance','Dimension'] as $opt)
                                            <option value="{{ $opt }}" {{ old('sheet', $pica->sheet) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">List Customer <span class="text-danger">*</span></label>
                                    <select name="customer" class="form-control">
                                        <option value="">-- Select Customer --</option>
                                        @foreach($masterCustomers as $catName => $customers)
                                            <optgroup label="{{ $catName }}">
                                                @foreach($customers as $mc)
                                                    <option value="{{ $mc->name }}"
                                                        data-vehicle="{{ $catName }}"
                                                        {{ old('customer', $pica->customer) == $mc->name ? 'selected' : '' }}>
                                                        {{ $mc->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Load Number</label>
                                    <input type="text" name="load_number" class="form-control"
                                        value="{{ old('load_number', $pica->load_number) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Group</label>
                                    <input type="text" name="group" class="form-control"
                                        value="{{ old('group', $pica->group) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Part</label>
                                    <select name="status_part" class="form-control">
                                        <option value="">-- Select Status Part --</option>
                                        @foreach(['pending'=>'Pending','repair'=>'Repair','replacement'=>'Replacement'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_part', $pica->status_part) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Claim</label>
                                    <select name="status_claim" class="form-control">
                                        <option value="">-- Select Status Claim --</option>
                                        @foreach(['official'=>'Official','unofficial'=>'Unofficial'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_claim', $pica->status_claim) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Vehicle Class</label>
                                    <input type="text" name="location" id="vehicle_class_input" class="form-control"
                                        value="{{ old('location', $pica->location) }}"
                                        placeholder="Auto-filled dari Customer (4W / 2W / Heavy Duty)">
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- PROBLEM IDENTIFICATION --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-box-seam me-2"></i>Problem Identification</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">

                                {{-- Part Name — Select2 dengan data dari master --}}
                                <div class="col-md-6">
                                    <label class="form-label">Part Name *</label>
                                    <select name="part_name" id="part_name_select" class="form-control" style="width:100%;">
                                        <option value="">-- Pilih atau ketik Part Name --</option>
                                        @foreach($masterParts as $mp)
                                            <option value="{{ $mp->part_name }}"
                                                data-part-number="{{ $mp->part_number }}"
                                                data-customer-name="{{ $mp->customer->name ?? '' }}"
                                                {{ old('part_name', $pica->part_name) == $mp->part_name ? 'selected' : '' }}>
                                                {{ $mp->part_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if(isset($masterParts) && $masterParts->isEmpty())
                                        <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Belum ada data part.</small>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Part Number *</label>
                                    <input type="text" name="part_number" id="part_number_input"
                                           class="form-control" placeholder="Auto-filled dari Part Name"
                                           value="{{ old('part_number', $pica->part_number) }}">
                                    <small class="text-muted">Terisi otomatis setelah pilih Part Name</small>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Quantity Defects</label>
                                    <input type="number" name="qty_defect" class="form-control"
                                        value="{{ old('qty_defect', $pica->qty_defect) }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Problem Definition</label>
                                    <textarea name="problem_definition" rows="3" class="form-control">{{ old('problem_definition', $pica->problem_definition) }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Root Cause</label>
                                    <div id="root-cause-wrapper">
                                        @php
                                            $rawRootCause = old('root_cause', $pica->root_cause ?? '');
                                            $rootCauseList = old('root_causes');
                                            if (!is_array($rootCauseList)) {
                                                $rootCauseList = !empty($rawRootCause) ? preg_split('/\r\n|\r|\n/', (string)$rawRootCause) : [''];
                                            }
                                            if (empty($rootCauseList)) { $rootCauseList = ['']; }
                                        @endphp
                                        @foreach($rootCauseList as $index => $rcValue)
                                            <div class="d-flex align-items-center gap-2 mb-2 root-cause-row">
                                                <span class="badge bg-light text-dark border px-2 py-2 root-cause-index" style="min-width:32px; font-size: 0.85rem;">{{ $index + 1 }}</span>
                                                <input type="text" name="root_causes[]" class="form-control" value="{{ $rcValue }}" placeholder="Akar masalah (Root Cause)...">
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

                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- WHY OCCURS ANALYSIS --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Occurs</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle text-center" id="whyOccursTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Category</th>
                                            <th>Why 1</th><th>Why 2</th><th>Why 3</th><th>Why 4</th><th>Why 5</th>
                                            <th width="80">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pica->whyOccurs as $k => $wo)
                                        <tr>
                                            <td>
                                                <select name="why_occurs[{{ $k }}][category]" class="form-control">
                                                    @foreach(['','Man','Machine','Method','Material'] as $cat)
                                                        <option value="{{ $cat }}" {{ $wo->category == $cat ? 'selected' : '' }}>{{ $cat ?: 'Select' }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" name="why_occurs[{{ $k }}][why1]" class="form-control" value="{{ $wo->why1 }}"></td>
                                            <td><input type="text" name="why_occurs[{{ $k }}][why2]" class="form-control" value="{{ $wo->why2 }}"></td>
                                            <td><input type="text" name="why_occurs[{{ $k }}][why3]" class="form-control" value="{{ $wo->why3 }}"></td>
                                            <td><input type="text" name="why_occurs[{{ $k }}][why4]" class="form-control" value="{{ $wo->why4 }}"></td>
                                            <td><input type="text" name="why_occurs[{{ $k }}][why5]" class="form-control" value="{{ $wo->why5 }}"></td>
                                            <td><button type="button" onclick="addWhyOccurs()" class="btn btn-sm btn-success">+</button></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td><select name="why_occurs[0][category]" class="form-control"><option value="">Select</option><option>Man</option><option>Machine</option><option>Method</option><option>Material</option></select></td>
                                            <td><input type="text" name="why_occurs[0][why1]" class="form-control"></td>
                                            <td><input type="text" name="why_occurs[0][why2]" class="form-control"></td>
                                            <td><input type="text" name="why_occurs[0][why3]" class="form-control"></td>
                                            <td><input type="text" name="why_occurs[0][why4]" class="form-control"></td>
                                            <td><input type="text" name="why_occurs[0][why5]" class="form-control"></td>
                                            <td><button type="button" onclick="addWhyOccurs()" class="btn btn-sm btn-success">+</button></td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- WHY FLOW OUT ANALYSIS --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Flow Out</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle text-center" id="whyFlowOutTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Category</th>
                                            <th>Why 1</th><th>Why 2</th><th>Why 3</th><th>Why 4</th><th>Why 5</th>
                                            <th width="80">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pica->whyFlowOut as $l => $wf)
                                        <tr>
                                            <td>
                                                <select name="why_flow_out[{{ $l }}][category]" class="form-control">
                                                    @foreach(['','Man','Machine','Method','Material'] as $cat)
                                                        <option value="{{ $cat }}" {{ $wf->category == $cat ? 'selected' : '' }}>{{ $cat ?: 'Select' }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" name="why_flow_out[{{ $l }}][why1]" class="form-control" value="{{ $wf->why1 }}"></td>
                                            <td><input type="text" name="why_flow_out[{{ $l }}][why2]" class="form-control" value="{{ $wf->why2 }}"></td>
                                            <td><input type="text" name="why_flow_out[{{ $l }}][why3]" class="form-control" value="{{ $wf->why3 }}"></td>
                                            <td><input type="text" name="why_flow_out[{{ $l }}][why4]" class="form-control" value="{{ $wf->why4 }}"></td>
                                            <td><input type="text" name="why_flow_out[{{ $l }}][why5]" class="form-control" value="{{ $wf->why5 }}"></td>
                                            <td><button type="button" onclick="addWhyFlowOut()" class="btn btn-sm btn-success">+</button></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td><select name="why_flow_out[0][category]" class="form-control"><option value="">Select</option><option>Man</option><option>Machine</option><option>Method</option><option>Material</option></select></td>
                                            <td><input type="text" name="why_flow_out[0][why1]" class="form-control"></td>
                                            <td><input type="text" name="why_flow_out[0][why2]" class="form-control"></td>
                                            <td><input type="text" name="why_flow_out[0][why3]" class="form-control"></td>
                                            <td><input type="text" name="why_flow_out[0][why4]" class="form-control"></td>
                                            <td><input type="text" name="why_flow_out[0][why5]" class="form-control"></td>
                                            <td><button type="button" onclick="addWhyFlowOut()" class="btn btn-sm btn-success">+</button></td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- COUNTERMEASURE WHY OCCURS --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-box-seam me-2"></i>Countermeasure: Why Occurs</strong>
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
                                            <th width="80">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pica->countermeasureOccurs as $i => $cm)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td><input type="text" name="countermeasure_occurs[{{ $i }}][description]" class="form-control" value="{{ $cm->description }}"></td>
                                            <td><input type="text" name="countermeasure_occurs[{{ $i }}][pic]" class="form-control" value="{{ $cm->pic }}"></td>
                                            <td><input type="date" name="countermeasure_occurs[{{ $i }}][due_date]" class="form-control" value="{{ $cm->due_date }}"></td>
                                            <td><input type="text" name="countermeasure_occurs[{{ $i }}][status]" class="form-control" value="{{ $cm->status }}" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureRow()">+</button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td>1</td>
                                            <td><input type="text" name="countermeasure_occurs[0][description]" class="form-control" placeholder="Description"></td>
                                            <td><input type="text" name="countermeasure_occurs[0][pic]" class="form-control" placeholder="PIC"></td>
                                            <td><input type="date" name="countermeasure_occurs[0][due_date]" class="form-control"></td>
                                            <td><input type="text" name="countermeasure_occurs[0][status]" class="form-control" value="Open" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureRow()">+</button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- COUNTERMEASURE WHY FLOW OUT --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-box-seam me-2"></i>Countermeasure: Why Flow Out</strong>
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
                                            <th width="80">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pica->countermeasureFlowOut as $j => $cf)
                                        <tr>
                                            <td>{{ $j + 1 }}</td>
                                            <td><input type="text" name="countermeasure_flow_out[{{ $j }}][description]" class="form-control" value="{{ $cf->description }}"></td>
                                            <td><input type="text" name="countermeasure_flow_out[{{ $j }}][pic]" class="form-control" value="{{ $cf->pic }}"></td>
                                            <td><input type="date" name="countermeasure_flow_out[{{ $j }}][due_date]" class="form-control" value="{{ $cf->due_date }}"></td>
                                            <td><input type="text" name="countermeasure_flow_out[{{ $j }}][status]" class="form-control" value="{{ $cf->status }}" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureFlowOutRow()">+</button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td>1</td>
                                            <td><input type="text" name="countermeasure_flow_out[0][description]" class="form-control" placeholder="Description"></td>
                                            <td><input type="text" name="countermeasure_flow_out[0][pic]" class="form-control" placeholder="PIC"></td>
                                            <td><input type="date" name="countermeasure_flow_out[0][due_date]" class="form-control"></td>
                                            <td><input type="text" name="countermeasure_flow_out[0][status]" class="form-control" value="Open" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureFlowOutRow()">+</button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>



                    {{-- ========================= --}}
                    {{-- NEED SUPPORT TEAM & TARGET SCOPE --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-people me-2"></i>Need Support Team & Target Scope</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Need Support Team <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-sm" style="width: 250px;">
                                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                                            <input type="text" id="search-dept-checkbox" class="form-control border-start-0" placeholder="Search department...">
                                        </div>
                                    </div>

                                    @php
                                        // Decode saved need_support_team — new format: array of JSON strings {dept, detail_items}
                                        $savedNst = json_decode($pica->need_support_team, true) ?? [];
                                        // Build a list of selected dept names for comparison
                                        $selectedDeptNames = [];
                                        foreach ($savedNst as $nstItem) {
                                            $d = is_string($nstItem) ? json_decode($nstItem, true) : $nstItem;
                                            if (isset($d['dept'])) $selectedDeptNames[] = $d['dept'];
                                        }
                                    @endphp

                                    <div class="border rounded p-3 bg-white" style="max-height: 350px; overflow-y: auto;" id="dept-checkbox-container">
                                        <div class="row g-2">
                                            @foreach($groupedDepartments as $dept)
                                                @php
                                                    $oldSelected = old('need_support_team', []);
                                                    // Check via old() first, then fallback to saved JSON dept names (including legacy combined names)
                                                    $isChecked = (is_array($oldSelected) && in_array($dept['id'], $oldSelected))
                                                        || (!count($oldSelected) && (
                                                            in_array($dept['name'], $selectedDeptNames)
                                                            || (in_array('HRGA EHS IT', $selectedDeptNames) && in_array($dept['name'], ['HRGA', 'EHS', 'IT']))
                                                            || (in_array('PEME', $selectedDeptNames) && in_array($dept['name'], ['Process Engineering', 'Maintenance Engineering', 'PE', 'ME']))
                                                        ));
                                                    $slugId = Str::slug($dept['name']);
                                                @endphp
                                                <div class="col-md-4 dept-item" data-name="{{ strtolower($dept['name']) }}">
                                                    <div class="form-check p-2 border rounded {{ $isChecked ? 'bg-primary bg-opacity-10 border-primary' : 'bg-light' }}"
                                                         id="dept-card-{{ $slugId }}">
                                                        <input class="form-check-input dept-checkbox"
                                                               type="checkbox"
                                                               name="need_support_team[]"
                                                               value="{{ $dept['id'] }}"
                                                               id="chk-dept-{{ $slugId }}"
                                                               {{ $isChecked ? 'checked' : '' }}
                                                               onchange="toggleDeptCard(this, 'dept-card-{{ $slugId }}')">
                                                        <label class="form-check-label fw-semibold" for="chk-dept-{{ $slugId }}">
                                                            {{ $dept['name'] }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <small class="text-muted mt-1 d-block">Pilih satu atau lebih departemen. SPV &amp; Dept Head ditentukan otomatis.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- EQUIPMENT TO IMPROVE --}}
                    {{-- ========================= --}}
                    @php
                        $savedEquip = $pica->equipment_to_improve;
                        if (is_string($savedEquip) && str_starts_with(trim($savedEquip), '[')) {
                            $savedEquip = json_decode($savedEquip, true) ?? [];
                        } elseif (is_string($savedEquip) && !empty($savedEquip)) {
                            $savedEquip = explode(',', str_replace(['"', '[', ']', '\\'], '', $savedEquip));
                        }
                        $savedEquip = is_array($savedEquip) ? array_map('trim', $savedEquip) : [];
                    @endphp
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-warning-subtle">
                            <strong><i class="bi bi-tools me-2"></i>Equipment to improve</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Pilih Equipment yang Perlu Di-improve</label>
                                    <div class="border p-3 rounded bg-light">
                                        <div class="d-flex flex-wrap align-items-center" style="gap: 20px;">
                                            <div class="form-check d-flex align-items-center mb-0">
                                                <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="JIG" id="edit_equip_jig" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('JIG', old('equipment_to_improve', $savedEquip)) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="edit_equip_jig" style="cursor: pointer; user-select: none;">
                                                    JIG
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center mb-0">
                                                <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Machine" id="edit_equip_machine" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Machine', old('equipment_to_improve', $savedEquip)) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="edit_equip_machine" style="cursor: pointer; user-select: none;">
                                                    Machine
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center mb-0">
                                                <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Mold" id="edit_equip_mold" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Mold', old('equipment_to_improve', $savedEquip)) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="edit_equip_mold" style="cursor: pointer; user-select: none;">
                                                    Mold
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center mb-0">
                                                <input class="form-check-input shadow-none mt-0 me-2" type="checkbox" value="Equipment" id="edit_equip_equipment" name="equipment_to_improve[]" style="cursor: pointer; width: 1.25em; height: 1.25em;" {{ in_array('Equipment', old('equipment_to_improve', $savedEquip)) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="edit_equip_equipment" style="cursor: pointer; user-select: none;">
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
                    {{-- BUTTON SUBMIT --}}
                    {{-- ========================= --}}
                    <div class="text-end mb-5">
                        <a href="{{ route('claim.pica.show', $pica->id) }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-warning px-4 shadow-sm text-dark">
                            <i class="bi bi-send me-1"></i> Submit Revisi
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
// =============================
// Auto-fill Part Number & Model
// berdasarkan pilihan Part Name
// =============================
const partSelect = document.getElementById('part_name_select');
const partHidden = document.getElementById('part_name_hidden');
const partNumberInput = document.getElementById('part_number_input');
// const modelInput    = document.getElementById('model_input'); // Removed

if (partSelect) {
    // inisialisasi Select2
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $(partSelect).select2({ placeholder: '-- Pilih atau ketik Part Name --', allowClear: true });
        $(partSelect).on('change', function() {
            syncPartFields(this);
        });
    } else {
        partSelect.addEventListener('change', function() {
            syncPartFields(this);
        });
    }

    // Hanya update old mapping on change, unless the input is completely empty.
    // Pada saat load, jangan timpa jika pica->part_number dsb sudah ada dan dropdown tidak berubah programmatically.
}

function syncPartFields(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    if (opt && opt.value) {
        if (partHidden) partHidden.value = opt.value;
        if (partNumberInput) partNumberInput.value = opt.dataset.partNumber || '';
        // if (modelInput) modelInput.value = opt.dataset.model || ''; // Removed
    } else {
        if (partHidden) partHidden.value = '';
    }
}

function removeRow(btn) {
    const row = btn.closest('tr');
    const tbody = row.closest('tbody');
    if (tbody.rows.length > 1) { row.remove(); }
}

document.addEventListener('click', function(e) {
    const addRootCause    = e.target.closest('.add-root-cause-row');
    const removeRootCause = e.target.closest('.remove-root-cause-row');

    if (addRootCause) {
        const wrapper = document.getElementById('root-cause-wrapper');
        const count = wrapper.querySelectorAll('.root-cause-row').length + 1;
        const newRow = document.createElement('div');
        newRow.className = 'd-flex align-items-center gap-2 mb-2 root-cause-row';
        newRow.innerHTML = `
            <span class="badge bg-light text-dark border px-2 py-2 root-cause-index" style="min-width:32px; font-size: 0.85rem;">${count}</span>
            <input type="text" name="root_causes[]" class="form-control" placeholder="Akar masalah (Root Cause)...">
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

function addCountermeasureRow() {
    let table = document.getElementById('countermeasureTable').querySelector('tbody');
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>${rowCount + 1}</td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][description]" class="form-control" placeholder="Description"></td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][pic]" class="form-control" placeholder="PIC"></td>
        <td><input type="date" name="countermeasure_occurs[${rowCount}][due_date]" class="form-control"></td>
        <td><input type="text" name="countermeasure_occurs[${rowCount}][status]" class="form-control" value="Open" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureRow()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
        </td>
    `;
}

function addCountermeasureFlowOutRow() {
    let table = document.getElementById('countermeasureFlowOutTable').querySelector('tbody');
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>${rowCount + 1}</td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][description]" class="form-control" placeholder="Description"></td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][pic]" class="form-control" placeholder="PIC"></td>
        <td><input type="date" name="countermeasure_flow_out[${rowCount}][due_date]" class="form-control"></td>
        <td><input type="text" name="countermeasure_flow_out[${rowCount}][status]" class="form-control" value="Open" readonly style="background:#e9ecef;cursor:not-allowed;"></td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-success me-1" onclick="addCountermeasureFlowOutRow()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">-</button>
        </td>
    `;
}

function addWhyOccurs() {
    let table = document.getElementById('whyOccursTable').querySelector('tbody');
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>
            <select name="why_occurs[${rowCount}][category]" class="form-control">
                <option value="">Select</option>
                <option>Man</option><option>Machine</option><option>Method</option><option>Material</option>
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
    let table = document.getElementById('whyFlowOutTable').querySelector('tbody');
    let rowCount = table.rows.length;
    let row = table.insertRow();
    row.innerHTML = `
        <td>
            <select name="why_flow_out[${rowCount}][category]" class="form-control">
                <option value="">Select</option>
                <option>Man</option><option>Machine</option><option>Method</option><option>Material</option>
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

// Search filter for department checkboxes (edit page)
$(document).ready(function() {
    // Toggle visual highlight for dept card
    window.toggleDeptCard = function(checkbox, cardId) {
        const card = document.getElementById(cardId);
        if (!card) return;
        if (checkbox.checked) {
            card.classList.add('bg-primary', 'bg-opacity-10', 'border-primary');
            card.classList.remove('bg-light');
        } else {
            card.classList.remove('bg-primary', 'bg-opacity-10', 'border-primary');
            card.classList.add('bg-light');
        }
    };

    $('#search-dept-checkbox').on('keyup', function() {
        const val = $(this).val().toLowerCase();
        $('.dept-item').each(function() {
            const name = $(this).data('name') || '';
            $(this).toggle(name.includes(val) || val === '');
        });
    });

    // Initial: highlight already-checked dept cards
    $('.dept-checkbox:checked').each(function() {
        const cardId = $(this).attr('id').replace('chk-dept-', 'dept-card-');
        const card = document.getElementById('dept-card-' + $(this).attr('id').replace('chk-dept-',''));
        if (card) {
            card.classList.add('bg-primary', 'bg-opacity-10', 'border-primary');
            card.classList.remove('bg-light');
        }
    });
});

// Logic for filtering parts by customer and auto-filling part number
$(document).ready(function() {
    const $customerSelect = $('select[name="customer"]');
    const $partNameSelect = $('#part_name_select');
    const $partNumberInput = $('#part_number_input');

    // Initialize Select2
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

        $customerSelect.select2({
            placeholder: '-- Select Customer --',
            allowClear: true,
            width: '100%'
        });

        $partNameSelect.select2({
            placeholder: '-- Pilih atau ketik Part Name --',
            allowClear: true,
            width: '100%',
            tags: true,
            createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') {
                    return null;
                }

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

                return {
                    id: term,
                    text: term + ' (Baru)',
                    newTag: true
                }
            }
        });
    }

    // Store all options initially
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
            const partCustomer = ($(this).data('customer-name') || $(this).data('customer') || '').toString().trim().toUpperCase();
            if (isCustomerMatch(selectedCustomer, partCustomer)) {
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

        // Re-initialize Select2 if needed or trigger change
        $partNameSelect.trigger('change');
    }

    $customerSelect.on('change select2:select', function() {
        const selected = $(this).find(':selected');
        const vehicle = selected.data('vehicle') || '';
        if (vehicle) {
            $('#vehicle_class_input').val(vehicle);
        }
        filterParts();
        $partNumberInput.val('');
    });

    $customerSelect.on('select2:clear', function() {
        $('#vehicle_class_input').val('');
        filterParts();
        $partNumberInput.val('');
    });

    $partNameSelect.on('change select2:select', function() {
        const selectedOption = $(this).find('option:selected');
        const partNumber = selectedOption.data('part-number');
        if (partNumber) {
            $partNumberInput.val(partNumber);
        }
    });

    $partNameSelect.on('select2:clear', function() {
        $partNumberInput.val('');
    });

    // Initial filter for pre-selected customer
    if ($customerSelect.val()) {
        filterParts();
        // Restore selected part name
        const initialPartName = "{{ old('part_name', $pica->part_name) }}";
        if (initialPartName) {
            $partNameSelect.val(initialPartName).trigger('change');
        }
    }
});
</script>
@endpush

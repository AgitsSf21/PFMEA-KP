@extends('layouts.app-master')

@section('content')
<form action="{{ route('qcpc.update', $doc->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Edit QCPC Document Header</h5>
        <span class="badge fs-6" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 6px 12px; border-radius: 6px;">
            <i class="fa fa-file-text-o mr-1 text-primary"></i> {{ $doc->document_number }}
        </span>
    </div>

    <!-- Header Input -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>DOCUMENT INFORMATION</h6>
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
                        <input type="text" name="document_number" class="form-control" value="{{ $doc->document_number }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                        <input type="date" name="publish_date" class="form-control" value="{{ $doc->publish_date }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Page</label>
                        <input type="text" name="page" class="form-control" value="{{ $doc->page }}">
                    </div>
                </div>
            </div>

            <!-- REVISION FIELDS -->
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Revision</label>
                        <select name="revision" class="form-control form-select">
                            @php
                                $selected = old('revision', $doc->revision ?? 'No Rev');
                                $isNoRev = empty($doc->revision) || in_array(strtolower(trim($doc->revision)), ['no rev', 'none', '-', '0', '00', '']);
                                
                                $currentNum = $isNoRev ? 0 : (int) preg_replace('/[^0-9]/', '', $doc->revision);
                                if ($currentNum < 0) $currentNum = 0;
                                $nextNum = $currentNum + 1;
                            @endphp

                            <option value="No Rev" {{ ($selected == 'No Rev' || $isNoRev) ? 'selected' : '' }}>
                                No Rev {{ $isNoRev ? '(Saat Ini)' : '' }}
                            </option>

                            @for ($i = 1; $i <= $currentNum; $i++)
                                @php 
                                    $val = 'Rev. ' . str_pad($i, 2, '0', STR_PAD_LEFT); 
                                    $valNum = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $isSelected = (!$isNoRev && ($selected == $val || $selected == $valNum || (int)preg_replace('/[^0-9]/', '', $selected) == $i));
                                @endphp
                                <option value="{{ $val }}" {{ $isSelected ? 'selected' : '' }}>
                                    {{ $val }} {{ ($i == $currentNum && !$isNoRev) ? '(Saat Ini)' : '' }}
                                </option>
                            @endfor

                            @php 
                                $nextVal = 'Rev. ' . str_pad($nextNum, 2, '0', STR_PAD_LEFT); 
                                $isNextSelected = ($selected == $nextVal);
                            @endphp
                            <option value="{{ $nextVal }}" {{ $isNextSelected ? 'selected' : '' }} style="color: #0369a1; font-weight: 600;">
                                {{ $nextVal }} (+ Naik Revisi Baru)
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Revision Category</label>
                        <select name="revision_category" class="form-control form-select">
                            @php $curCat = old('revision_category', $doc->revision_category ?? 'new'); @endphp
                            <option value="new" {{ $curCat == 'new' ? 'selected' : '' }}>New (Rilis Baru / Awal)</option>
                            <option value="Problem Internal" {{ str_contains(strtolower($curCat), 'problem') ? 'selected' : '' }}>Problem Internal</option>
                            <option value="Engineering change request (internal)" {{ !str_contains(strtolower($curCat), 'problem') && (str_contains(strtolower($curCat), 'request') || str_contains(strtolower($curCat), 'internal')) ? 'selected' : '' }}>Engineering Change Request (Internal)</option>
                            <option value="Engineering Change Instruction (costumer)" {{ str_contains(strtolower($curCat), 'instruction') || str_contains(strtolower($curCat), 'costumer') || str_contains(strtolower($curCat), 'customer') ? 'selected' : '' }}>Engineering Change Instruction (Customer)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Revision Date</label>
                        <input type="date" name="revision_date" class="form-control" value="{{ old('revision_date', date('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Revision Description / Notes</label>
                        <textarea name="revision_description" class="form-control" rows="2" placeholder="Catatan perubahan revisi...">{{ old('revision_description', $doc->revision_description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" value="{{ $doc->customer_name }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Part Name <span class="text-danger">*</span></label>
                        <input type="text" name="part_name" class="form-control" value="{{ $doc->part_name }}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">Part Number <span class="text-danger">*</span></label>
                        <input type="text" name="part_number" class="form-control" value="{{ $doc->part_number }}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">Model / Platform <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control" value="{{ $doc->model }}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">Line <span class="text-danger">*</span></label>
                        <input type="text" name="line" class="form-control" value="{{ $doc->line }}" required>
                    </div>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                <a href="{{ route('qcpc.index') }}" 
                   class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                   style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                    Back
                </a>
                <button type="submit" 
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
.form-label {
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #495057;
}
</style>
@endpush

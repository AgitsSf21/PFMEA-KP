@extends('layouts.app-master')

@section('content')
<form action="{{ route('dfmea.update', $doc->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="from" value="{{ request('from', '') }}">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Edit DFMEA Document Header</h5>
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
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" value="{{ $doc->customer_name }}" required>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Part Name <span class="text-danger">*</span></label>
                        <input type="text" name="part_name" class="form-control" value="{{ $doc->part_name }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Part Number <span class="text-danger">*</span></label>
                        <input type="text" name="part_number" class="form-control" value="{{ $doc->part_number }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Model / Platform <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control" value="{{ $doc->model }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Responsible Engineer (PIC Project)</label>
                        <input type="text" name="responsible_engineer" list="picProjectsListEdit" class="form-control" value="{{ $doc->responsible_engineer }}" placeholder="Pilih atau ketik PIC Project...">
                        <datalist id="picProjectsListEdit">
                            @if(isset($picProjects) && count($picProjects) > 0)
                                @foreach($picProjects as $pic)
                                    <option value="{{ $pic->name }}">{{ $pic->username }} - {{ $pic->name }}</option>
                                @endforeach
                            @else
                                <option value="Muhammad Ridwan">ridwan.m</option>
                                <option value="Yohanes Yerusalem Iskandar">yohanes.y</option>
                                <option value="Andreas Adhi Purnawan">andreas.a</option>
                                <option value="Muhammad Andaru Dwi Diva">andaru.d</option>
                            @endif
                        </datalist>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body bg-light rounded d-flex justify-content-between align-items-center">
            @php
                if (request('from') === 'detail') {
                    $cancelUrl = route('dfmea.show', $doc->id);
                } elseif (request('from') === 'index') {
                    $cancelUrl = route('dfmea.index');
                } else {
                    $prev = url()->previous();
                    $cancelUrl = ($prev && str_contains($prev, route('dfmea.show', $doc->id)) && !str_contains($prev, '/edit'))
                        ? route('dfmea.show', $doc->id)
                        : route('dfmea.index');
                }
            @endphp
            <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                <a href="{{ $cancelUrl }}" 
                   class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                   style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                    Cancel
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

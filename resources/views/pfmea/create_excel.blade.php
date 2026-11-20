@extends('layouts.app-master')

@section('content')
{{-- <style>
    html {
        font-size: 10px;
    }

    html * {
        font-size: inherit !important;
    }
</style> --}}

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Create PFMEA Document</h5>
        <a href="{{ route('pfmea.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>



    <!-- ========== UPLOAD FORM ========== -->
    @if(!$hasPreview)
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; background-color: #ffffff;">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-5">
                
                <!-- LEFT: Download Template -->
                <div class="col-md-5 border-end border-light-subtle pe-md-5">
                    <div class="mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary mb-3" style="width: 56px; height: 56px; border-radius: 14px;">
                            <i class="bi bi-file-earmark-spreadsheet fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-3" style="letter-spacing: -0.5px;">Download Template</h4>
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            Gunakan template standar kami untuk memastikan data PFMEA Anda sesuai dengan format sistem dan terhindar dari error saat proses upload.
                        </p>
                        <ul class="text-muted small ps-3 mb-4" style="line-height: 1.8;">
                            <li><strong>KOP Header:</strong> Berisi informasi dokumen utama (Company, Subject, Rev, dll).</li>
                            <li><strong>31 Kolom Analisis:</strong> Berisi baris data detail analisa FMEA (Langkah 2 s/d 6).</li>
                            <li><span class="text-danger fw-semibold">Penting:</span> Dilarang mengubah urutan maupun nama kolom pada template.</li>
                        </ul>
                    </div>
                    <a href="{{ route('pfmea.template_excel') }}?v={{ time() }}" class="btn btn-outline-success w-100 py-2 d-flex justify-content-center align-items-center rounded-3 fw-medium">
                        <i class="bi bi-file-earmark-arrow-down me-2"></i> Unduh Template Excel (.xlsx)
                    </a>
                </div>

                <!-- RIGHT: Upload Data -->
                <div class="col-md-7 ps-md-5">
                    <div class="mb-4">
                        <h4 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Upload Data PFMEA</h4>
                        <p class="text-muted small mb-0">Pilih dan unggah file Excel yang sudah Anda lengkapi dengan benar.</p>
                    </div>
                    
                    <form action="{{ route('pfmea.storeExcel') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-box mb-4">
                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                            <h6 class="fw-bold text-dark mb-1">Pilih File Excel Anda Kesini</h6>
                            <p class="text-muted small mb-4">Format yang didukung: .xls, .xlsx</p>
                            
                            <input type="file" name="file" class="form-control mx-auto shadow-none" style="max-width: 320px; border-radius: 8px;" accept=".xls,.xlsx" required>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm transition-all btn-upload-pfmea">
                                <i class="bi bi-eye me-2"></i> Proses & Tampilkan Preview
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- ========== PREVIEW SECTION ========== -->
    @if($hasPreview)

    <!-- Header Preview -->
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-file-text me-2"></i>Document Information</h5>
            <div class="d-flex gap-3">
                {{-- Cancel --}}
                <form action="{{ route('pfmea.clearPreview') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-light border fw-semibold text-danger rounded-3 px-4 transition-all">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </button>
                </form>
                {{-- Confirm & Save --}}
                <form id="form-confirm-save" action="{{ route('pfmea.storeExcel') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="confirm_save" value="1">
                    <button id="btn-confirm-save" type="submit" class="btn btn-primary fw-semibold rounded-3 px-4 shadow-sm transition-all btn-upload-pfmea">
                        <span id="btn-icon"><i class="bi bi-save me-1"></i></span>
                        <span id="btn-text">Confirm & Save</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">

                <!-- Kolom 1 -->
                <div class="col-md-4">
                    <p><strong>Company Name:</strong> {{ $header['company_name'] ?? '-' }}</p>
                    <p><strong>Plant Location:</strong> {{ $header['plant_location'] ?? '-' }}</p>
                    <p><strong>Customer Name:</strong> {{ $header['customer_name'] ?? '-' }}</p>
                    <p><strong>Model Year/Platform:</strong> {{ $header['model_year'] ?? '-' }}</p>
                </div>

                <!-- Kolom 2 -->
                <div class="col-md-4">
                    <p><strong>Subject:</strong> {{ $header['subject'] ?? '-' }}</p>
                    <p><strong>PFMEA Start Date:</strong> {{ $header['pfmea_start'] ?? '-' }}</p>
                    <p><strong>Revision Date:</strong> {{ $header['pfmea_revision'] ?? '-' }}</p>
                    <p><strong>Team:</strong> {{ $header['cross_functional'] ?? '-' }}</p>
                </div>

                <!-- Kolom 3 -->
                <div class="col-md-4">
                    <p><strong>PFMEA ID Number:</strong> {{ $header['pfmea_number'] ?? '-' }}</p>
                    <p><strong>Process Responsibility:</strong> {{ $header['process_responsibility'] ?? '-' }}</p>
                    <p><strong>Confidentiality Level:</strong> {{ $header['confidentiality_level'] ?? '-' }}</p>
                </div>

            </div>
        </div>
    </div>

    <!-- Detail Preview -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table me-2"></i>Process Details ({{ count($details) }} rows)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center fmea-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle bg-light text-muted">Issue#</th>
                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">Structure Analysis (Step 2)</th>
                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">Function Analysis (Step 3)</th>
                            <th colspan="3" class="bg-light border-bottom text-muted text-uppercase tracking-wide">Failure Analysis (Step 4)</th>
                            <th colspan="8" class="bg-light border-bottom text-muted text-uppercase tracking-wide">Risk Analysis (Step 5)</th>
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
                    <tbody>
                        @forelse($details as $index => $row)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $row['process_item'] ?? '-' }}</td>
                            <td>{{ $row['process_step'] ?? '-' }}</td>
                            <td>{{ $row['process_work'] ?? '-' }}</td>
                            <td>{{ $row['function_of_process'] ?? '-' }}</td>
                            <td>{{ $row['function_of_product'] ?? '-' }}</td>
                            <td>{{ $row['function_of_work'] ?? '-' }}</td>
                            <td>{{ $row['failure_mode'] ?? '-' }}</td>
                            <td>{{ $row['failure_effect'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['severity'] ?? '-' }}</td>
                            <td>{{ $row['failure_cause'] ?? '-' }}</td>
                            <td>{{ $row['current_prevention'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['occurrence'] ?? '-' }}</td>
                            <td>{{ $row['current_detection'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['detection'] ?? '-' }}</td>
                            <td class="text-center"><strong>{{ $row['pfmea_ap'] ?? '-' }}</strong></td>
                            <td>{{ $row['special_characteristics'] ?? '-' }}</td>
                            <td>{{ $row['pfmea_rank'] ?? '-' }}</td>
                            <td>{{ $row['prevention_action'] ?? '-' }}</td>
                            <td>{{ $row['detection_action'] ?? '-' }}</td>
                            <td>{{ $row['responsible_person'] ?? '-' }}</td>
                            <td>{{ $row['target_completion'] ?? '-' }}</td>
                            <td>{{ $row['status'] ?? '-' }}</td>
                            <td>{{ $row['action_taken'] ?? '-' }}</td>
                            <td>{{ $row['completion_date'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['new_severity'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['new_occurrence'] ?? '-' }}</td>
                            <td class="text-center">{{ $row['new_detection'] ?? '-' }}</td>
                            <td class="text-center"><strong>{{ $row['sp_product'] ?? '-' }}</strong></td>
                            <td>{{ $row['pfmea_ap_optimization'] ?? '-' }}</td>
                            <td>{{ $row['remark'] ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="24" class="text-center text-muted">No data found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    @endif

</div>

<style>
    /* PFMEA Custom Upload UI */
    .upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        background-color: #f8fafc;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .upload-box:hover {
        border-color: #94a3b8;
        background-color: #f1f5f9;
    }
    .upload-icon {
        font-size: 3rem;
        color: #64748b;
        margin-bottom: 15px;
        display: inline-block;
    }
    .btn-upload-pfmea {
        background-color: #0f172a;
        border-color: #0f172a;
        color: #fff;
    }
    .btn-upload-pfmea:hover {
        background-color: #1e293b;
        border-color: #1e293b;
        color: #fff;
        transform: translateY(-1px);
    }
    .transition-all {
        transition: all 0.2s ease-in-out;
    }
    
    .fmea-table th {
        font-size: 11px;
        padding: 6px 4px !important;
        vertical-align: middle;
        white-space: nowrap;
    }

    .fmea-table td {
        font-size: 11px;
        padding: 4px !important;
        white-space: normal;
        word-wrap: break-word;
    }

    .vertical-text {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }
    
    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
    }

    .table th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formSave = document.getElementById('form-confirm-save');
        if (formSave) {
            formSave.addEventListener('submit', function(e) {
                const btn = document.getElementById('btn-confirm-save');
                const btnIcon = document.getElementById('btn-icon');
                const btnText = document.getElementById('btn-text');
                
                // Disable button and show spinner
                btn.disabled = true;
                btnIcon.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>';
                btnText.innerHTML = 'Saving...';
            });
        }
    });
</script>
@endpush

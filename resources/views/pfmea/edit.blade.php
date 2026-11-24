@extends('layouts.app-master')

@section('content')
<form action="{{ route('pfmea.update', $doc->id) }}" method="POST" enctype="multipart/form-data" id="pfmeaForm">
    @csrf
    @method('PUT')
    
    <!-- IF PICA IS UNLOCKING THIS EDIT, PASS PICA_ID -->
    @if(request()->has('pica_id'))
        <input type="hidden" name="pica_id" value="{{ request()->pica_id }}">
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Edit PFMEA Document</h5>
    </div>

    <!-- Header Input -->
    <div class="card mb-4">
        <div class="card-header">
            <strong><i class="bi bi-clipboard-check me-2"></i>PLANNING & PREPARATION (STEP 1)</strong>
        </div>

        <div class="card-body">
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
                    <div class="mb-3">
                        <label class="form-label">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control bg-light" value="{{ old('company_name', $doc->company_name ?: 'PT Astra Juoku Indonesia') }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plant Location <span class="text-danger">*</span></label>
                        <input type="text" name="plant_location" class="form-control bg-light" value="{{ old('plant_location', $doc->plant_location ?: 'Kawasan Industri Mitra Karawang') }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $doc->customer_name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Model Year / Platform <span class="text-danger">*</span></label>
                        <input type="text" name="model_year" class="form-control" value="{{ old('model_year', $doc->model_year) }}" required>
                    </div>
                </div>

                <!-- MIDDLE COLUMN -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject', $doc->subject) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">PFMEA Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="pfmea_start" class="form-control" value="{{ old('pfmea_start', $doc->pfmea_start) }}" required>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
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
                                        $val = str_pad($i, 2, '0', STR_PAD_LEFT); 
                                        $isSelected = (!$isNoRev && ($selected == $val || $selected == 'Rev. ' . $val || (int)preg_replace('/[^0-9]/', '', $selected) == $i));
                                    @endphp
                                    <option value="{{ $val }}" {{ $isSelected ? 'selected' : '' }}>
                                        Rev. {{ $val }} {{ ($i == $currentNum && !$isNoRev) ? '(Saat Ini)' : '' }}
                                    </option>
                                @endfor

                                @php 
                                    $nextVal = str_pad($nextNum, 2, '0', STR_PAD_LEFT); 
                                    $isNextSelected = ($selected == $nextVal || $selected == 'Rev. ' . $nextVal);
                                @endphp
                                <option value="{{ $nextVal }}" {{ $isNextSelected ? 'selected' : '' }} style="color: #0369a1; font-weight: 600;">
                                    Rev. {{ $nextVal }} (+ Naik Revisi Baru)
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Revision Date</label>
                            <input type="date" name="pfmea_revision" class="form-control" value="{{ old('pfmea_revision', $doc->pfmea_revision) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cross Functional Team (Dept / Team)</label>
                        <input type="text" name="cross_functional" id="cross_functional" class="form-control bg-light" value="{{ old('cross_functional', $doc->cross_functional ?: 'PCE, QA, NPD, Produksi, PPIC') }}" readonly>
                        @error('cross_functional')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">PFMEA ID Number <span class="text-danger">*</span></label>
                        <input type="text" name="pfmea_number" class="form-control" value="{{ old('pfmea_number', $doc->pfmea_number) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Process Responsibility <span class="text-danger">*</span></label>
                        <input type="text" name="process_responsibility" class="form-control bg-light"
                               value="{{ old('process_responsibility', $doc->process_responsibility ?: ($doc->creator->name ?? (auth()->user()->name ?? ''))) }}" readonly tabindex="-1" style="background-color: #f1f5f9 !important; cursor: not-allowed;" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confidentiality Level <span class="text-danger">*</span></label>
                        <input type="text" name="confidentiality_level" id="confidentiality_level" class="form-control bg-light @error('confidentiality_level') is-invalid @enderror" value="{{ old('confidentiality_level', $doc->confidentiality_level ?: 'Public') }}" readonly required>
                        @error('confidentiality_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FMEA TABLE SECTION -->
    <div class="card mb-4 border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-primary">
                <i class="bi bi-table me-2"></i>PFMEA Analysis Data (Steps 2-6)
            </h5>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" id="btnBatchDeletePfmeaEdit" class="btn btn-sm btn-danger d-none align-items-center" onclick="batchDeletePfmeaEditRows()" title="Hapus baris yang dipilih">
                    <i class="fa fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCountPfmeaEdit">0</span>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" data-toggle="modal" data-target="#importPfmeaExcelModal" data-bs-toggle="modal" data-bs-target="#importPfmeaExcelModal" style="border-radius: 6px;">
                    <i class="fa fa-file-excel-o m-r-xs"></i> Import Excel
                </button>
                <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center" onclick="addRow()" style="border-radius: 6px;">
                    <i class="bi bi-plus-circle m-r-xs"></i> Add Row
                </button>
            </div>
        </div>
        <div class="card-body p-0 pb-3">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center fmea-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle bg-light text-muted" style="width: 105px;">
                                <div class="d-flex flex-column align-items-center justify-content-center" style="gap: 2px;">
                                    <div class="d-flex align-items-center" style="gap: 4px;">
                                        <input type="checkbox" id="checkAllPfmeaEdit" class="form-check-input select-all-checkbox m-0" onchange="toggleSelectAllPfmeaEdit(this)" title="Pilih Semua Baris" style="cursor: pointer; width: 15px; height: 15px;">
                                        <span style="font-size: 10px; font-weight: 600; color: #64748b;">No</span>
                                    </div>
                                    <span style="font-size: 9.5px; color: #94a3b8; font-weight: 500;">Action</span>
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
                        @if($doc->processes->count() > 0)
                            @foreach($doc->processes as $index => $process)
                                @php
                                    $failure = $doc->failures[$index] ?? null;
                                @endphp
                                <tr class="fmea-row">
                                    <td class="text-center align-middle" style="width: 105px;">
                                        <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                                            <input type="checkbox" class="form-check-input pfmea-edit-row-cb m-0" onchange="updateBatchDeleteBtnPfmeaEdit()" style="cursor: pointer; width: 15px; height: 15px;">
                                            <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">{{ $index + 1 }}</span>
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-wrap"><input type="text" name="process_item[]" class="form-control form-control-sm" value="{{ $process->process_item }}"></td>
                                    <td><input type="text" name="process_step[]" class="form-control form-control-sm" value="{{ $process->process_step }}"></td>
                                    <td><input type="text" name="process_work[]" class="form-control form-control-sm" value="{{ $process->process_work }}"></td>
                                    <td><input type="text" name="function_of_process[]" class="form-control form-control-sm" value="{{ $process->function_of_process }}"></td>
                                    <td><input type="text" name="function_of_product[]" class="form-control form-control-sm" value="{{ $process->function_of_product }}"></td>
                                    <td><input type="text" name="function_of_work[]" class="form-control form-control-sm" value="{{ $process->function_of_work }}"></td>
                                    
                                    <td><input type="text" name="failure_mode[]" class="form-control form-control-sm" value="{{ $failure->failure_mode ?? '' }}"></td>
                                    <td><input type="text" name="failure_effect[]" class="form-control form-control-sm" value="{{ $failure->failure_effect ?? '' }}"></td>
                                    <td><input type="number" name="severity[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->severity ?? '' }}"></td>
                                    <td><input type="text" name="failure_cause[]" class="form-control form-control-sm" value="{{ $failure->failure_cause ?? '' }}"></td>
                                    <td><input type="text" name="current_prevention[]" class="form-control form-control-sm" value="{{ $failure->current_prevention ?? '' }}"></td>
                                    <td><input type="number" name="occurrence[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->occurrence ?? '' }}"></td>
                                    <td><input type="text" name="current_detection[]" class="form-control form-control-sm" value="{{ $failure->current_detection ?? '' }}"></td>
                                    <td><input type="number" name="detection[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->detection ?? '' }}"></td>
                                    <td><input type="text" name="pfmea_ap[]" class="form-control form-control-sm" maxlength="1" value="{{ $failure->pfmea_ap ?? '' }}"></td>
                                    <td><input type="text" name="special_characteristics[]" class="form-control form-control-sm" maxlength="1" value="{{ $failure->special_characteristics ?? '' }}"></td>
                                    <td><input type="text" name="pfmea_rank[]" class="form-control form-control-sm" maxlength="1" value="{{ $failure->pfmea_rank ?? '' }}"></td>
                                    
                                    <td><input type="text" name="prevention_action[]" class="form-control form-control-sm" value="{{ $failure->prevention_action ?? '' }}"></td>
                                    <td><input type="text" name="detection_action[]" class="form-control form-control-sm" value="{{ $failure->detection_action ?? '' }}"></td>
                                    <td><input type="text" name="responsible_person[]" class="form-control form-control-sm" value="{{ $failure->responsible_person ?? '' }}"></td>
                                    <td><input type="date" name="target_completion[]" class="form-control form-control-sm" value="{{ $failure->target_completed ?? $failure->target_completion ?? '' }}"></td>
                                    <td><input type="text" name="status[]" class="form-control form-control-sm" value="{{ $failure->status ?? '' }}"></td>
                                    <td><input type="text" name="action_taken[]" class="form-control form-control-sm" value="{{ $failure->action_taken ?? '' }}"></td>
                                    <td><input type="date" name="completion_date[]" class="form-control form-control-sm" value="{{ $failure->completion_date ?? '' }}"></td>
                                    <td><input type="number" name="new_severity[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->new_severity ?? '' }}"></td>
                                    <td><input type="number" name="new_occurrence[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->new_occurrence ?? '' }}"></td>
                                    <td><input type="number" name="new_detection[]" class="form-control form-control-sm" min="0" max="10" value="{{ $failure->new_detection ?? '' }}"></td>
                                    <td><input type="text" name="sp_product[]" class="form-control form-control-sm" maxlength="1" value="{{ $failure->sp_product ?? '' }}"></td>
                                    <td><input type="text" name="pfmea_ap_optimization[]" class="form-control form-control-sm" maxlength="1" value="{{ $failure->pfmea_ap_optimization ?? '' }}"></td>
                                    <td><input type="text" name="remark[]" class="form-control form-control-sm" value="{{ $failure->remark ?? '' }}"></td>
                                </tr>
                            @endforeach
                        @else
                            <tr class="fmea-row">
                                <td class="text-center align-middle" style="min-width: 140px;">
                                    <div class="d-flex justify-content-center align-items-center" style="gap: 4px;">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 d-flex align-items-center" style="font-size: 11px; white-space: nowrap;" onclick="focusRowInput(this)" title="Fokus Edit Baris Ini">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 d-flex align-items-center" style="font-size: 11px; white-space: nowrap;" onclick="removeThisRow(this)" title="Hapus Baris Ini">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                                <td><input type="text" name="process_item[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="process_step[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="process_work[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="function_of_process[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="function_of_product[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="function_of_work[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="failure_mode[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="failure_effect[]" class="form-control form-control-sm"></td>
                                <td><input type="number" name="severity[]" class="form-control form-control-sm" min="0" max="10"></td>
                                <td><input type="text" name="failure_cause[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="current_prevention[]" class="form-control form-control-sm"></td>
                                <td><input type="number" name="occurrence[]" class="form-control form-control-sm" min="0" max="10"></td>
                                <td><input type="text" name="current_detection[]" class="form-control form-control-sm"></td>
                                <td><input type="number" name="detection[]" class="form-control form-control-sm" min="0" max="10"></td>
                                <td><input type="text" name="pfmea_ap[]" class="form-control form-control-sm" maxlength="1"></td>
                                <td><input type="text" name="special_characteristics[]" class="form-control form-control-sm" maxlength="1"></td>
                                <td><input type="text" name="pfmea_rank[]" class="form-control form-control-sm" maxlength="1"></td>
                                <td><input type="text" name="prevention_action[]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="detection_action[]" class="form-control form-control-sm"></td>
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
                        @endif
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
                        id="btnUpdatePfmea" 
                        style="background-color: #0284c7; border-color: #0284c7; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box;">
                    Save
                </button>
            </div>
        </div>
    </div>
</form>

<!-- MODAL IMPORT EXCEL PFMEA DATA -->
<div class="modal fade text-start" id="importPfmeaExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="pfmeaImportExcelForm" enctype="multipart/form-data" onsubmit="submitPfmeaExcelImportEdit(event)">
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
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan disinkronkan ke dalam tabel form edit PFMEA.</span>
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
                            <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>15 MB</strong>)</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                        <i class="fa fa-times-circle m-r-xs"></i> Batal
                    </button>
                    <button type="submit" id="btnSubmitImportExcelEdit" class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm" style="border-radius: 6px;">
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
.fmea-table th { font-size: 11px; vertical-align: middle; white-space: nowrap; }
.fmea-table input, .fmea-table select { min-width: 100px; font-size: 12px; }
.fmea-table td { padding: 4px; }
.table-responsive { max-height: 70vh; overflow: auto; }
</style>
@endpush

@push('scripts')
<script>
// Toggle select all PFMEA Edit checkboxes
function toggleSelectAllPfmeaEdit(masterCheckbox) {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.pfmea-edit-row-cb');
    checkboxes.forEach(cb => {
        cb.checked = masterCheckbox.checked;
    });
    updateBatchDeleteBtnPfmeaEdit();
}

// Update batch delete button visibility and count in PFMEA Edit
function updateBatchDeleteBtnPfmeaEdit() {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checked = tbody.querySelectorAll('.pfmea-edit-row-cb:checked');
    const total = tbody.querySelectorAll('.pfmea-edit-row-cb');
    const btn = document.getElementById('btnBatchDeletePfmeaEdit');
    const countSpan = document.getElementById('selectedCountPfmeaEdit');
    const masterCb = document.getElementById('checkAllPfmeaEdit');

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

// Batch delete selected PFMEA Edit rows
function batchDeletePfmeaEditRows() {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.pfmea-edit-row-cb:checked'));
    const totalRows = tbody.querySelectorAll('tr.fmea-row').length;

    if (checkedBoxes.length === 0) return;

    const performDelete = () => {
        if (checkedBoxes.length >= totalRows) {
            // If deleting all rows, keep 1 blank row
            checkedBoxes.slice(0, -1).forEach(cb => cb.closest('tr').remove());
            const lastRow = checkedBoxes[checkedBoxes.length - 1].closest('tr');
            lastRow.querySelectorAll('input, select, textarea').forEach(el => el.value = '');
            const cb = lastRow.querySelector('.pfmea-edit-row-cb');
            if (cb) cb.checked = false;
        } else {
            checkedBoxes.forEach(cb => cb.closest('tr').remove());
        }
        reindexPfmeaRows();
        updateBatchDeleteBtnPfmeaEdit();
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

function focusRowInput(btn) {
    if (!btn) return;
    const tr = btn.closest('tr');
    if (tr) {
        const firstInput = tr.querySelector('input:not([type="hidden"]), select, textarea');
        if (firstInput) {
            firstInput.focus();
            if (firstInput.select) firstInput.select();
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

function removeThisRow(btn) {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody) return;
    if (tbody.rows.length <= 1) {
        alert('Minimal harus ada 1 baris pada tabel.');
        return;
    }
    if (confirm('Apakah Anda yakin ingin menghapus baris ini dari tabel form?')) {
        const tr = btn.closest('tr');
        if (tr) {
            tr.remove();
            reindexPfmeaRows();
            updateBatchDeleteBtnPfmeaEdit();
        }
    }
}

function addRow() {
    const tbody = document.getElementById('fmeaBody');
    if (!tbody || tbody.rows.length === 0) return;
    const row = tbody.rows[0].cloneNode(true);
    row.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type === 'checkbox') {
            el.checked = false;
        } else {
            el.value = '';
        }
    });
    tbody.appendChild(row);
    reindexPfmeaRows();
    updateBatchDeleteBtnPfmeaEdit();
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

function submitPfmeaExcelImportEdit(e) {
    e.preventDefault();
    const form = document.getElementById('pfmeaImportExcelForm');
    const fileInput = form.querySelector('input[type="file"]');
    const submitBtn = document.getElementById('btnSubmitImportExcelEdit');

    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file Excel terlebih dahulu!');
        return;
    }

    const formData = new FormData(form);
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...';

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
        submitBtn.innerHTML = '<i class="fa fa-upload me-1"></i> Upload & Sync Tabel';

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

            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput) fileInput.value = '';
            return;
        }

        const tbody = document.getElementById('fmeaBody');
        tbody.innerHTML = '';

        data.data.forEach((row, idx) => {
            const tr = document.createElement('tr');
            tr.className = 'fmea-row';
            tr.innerHTML = `
                <td class="text-center align-middle" style="width: 105px;">
                    <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                        <input type="checkbox" class="form-check-input pfmea-edit-row-cb m-0" onchange="updateBatchDeleteBtnPfmeaEdit()" style="cursor: pointer; width: 15px; height: 15px;">
                        <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">${idx + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </div>
                </td>
                <td><input type="text" name="process_item[]" value="${escapeHtml(row.process_item || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="process_step[]" value="${escapeHtml(row.process_step || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="process_work[]" value="${escapeHtml(row.process_work || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="function_of_process[]" value="${escapeHtml(row.function_of_process || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="function_of_product[]" value="${escapeHtml(row.function_of_product || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="function_of_work[]" value="${escapeHtml(row.function_of_work || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="failure_mode[]" value="${escapeHtml(row.failure_mode || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="failure_effect[]" value="${escapeHtml(row.failure_effect || '')}" class="form-control form-control-sm"></td>
                <td><input type="number" name="severity[]" value="${row.severity || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="text" name="failure_cause[]" value="${escapeHtml(row.failure_cause || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="current_prevention[]" value="${escapeHtml(row.current_prevention || '')}" class="form-control form-control-sm"></td>
                <td><input type="number" name="occurrence[]" value="${row.occurrence || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="text" name="current_detection[]" value="${escapeHtml(row.current_detection || '')}" class="form-control form-control-sm"></td>
                <td><input type="number" name="detection[]" value="${row.detection || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="text" name="pfmea_ap[]" value="${escapeHtml(row.pfmea_ap || '')}" class="form-control form-control-sm" maxlength="1"></td>
                <td><input type="text" name="special_characteristics[]" value="${escapeHtml(row.special_characteristics || '')}" class="form-control form-control-sm" maxlength="1"></td>
                <td><input type="text" name="pfmea_rank[]" value="${escapeHtml(row.pfmea_rank || '')}" class="form-control form-control-sm" maxlength="1"></td>
                <td><input type="text" name="prevention_action[]" value="${escapeHtml(row.prevention_action || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="detection_action[]" value="${escapeHtml(row.detection_action || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="responsible_person[]" value="${escapeHtml(row.responsible_person || '')}" class="form-control form-control-sm"></td>
                <td><input type="date" name="target_completion[]" value="${row.target_completion || ''}" class="form-control form-control-sm"></td>
                <td><input type="text" name="status[]" value="${escapeHtml(row.status || '')}" class="form-control form-control-sm"></td>
                <td><input type="text" name="action_taken[]" value="${escapeHtml(row.action_taken || '')}" class="form-control form-control-sm"></td>
                <td><input type="date" name="completion_date[]" value="${row.completion_date || ''}" class="form-control form-control-sm"></td>
                <td><input type="number" name="new_severity[]" value="${row.new_severity || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="number" name="new_occurrence[]" value="${row.new_occurrence || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="number" name="new_detection[]" value="${row.new_detection || ''}" class="form-control form-control-sm" min="0" max="10"></td>
                <td><input type="text" name="sp_product[]" value="${escapeHtml(row.sp_product || '')}" class="form-control form-control-sm" maxlength="1"></td>
                <td><input type="text" name="pfmea_ap_optimization[]" value="${escapeHtml(row.pfmea_ap_optimization || '')}" class="form-control form-control-sm" maxlength="1"></td>
                <td><input type="text" name="remark[]" value="${escapeHtml(row.remark || '')}" class="form-control form-control-sm"></td>
            `;
            tbody.appendChild(tr);
        });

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
                text: data.message || 'Data Excel berhasil disinkronkan ke tabel form!',
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(data.message || 'Data Excel berhasil disinkronkan ke tabel form!');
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
                text: 'Terjadi kesalahan saat mengimpor file Excel: ' + err.message,
                confirmButtonColor: '#1ab394'
            });
        } else {
            alert('Terjadi kesalahan saat mengimpor file Excel: ' + err.message);
        }
    });
}

// Form submission confirmation & loading indicator
const editFormEl = document.getElementById('pfmeaForm');
if (editFormEl) {
    editFormEl.addEventListener('submit', function(e) {
        if (!confirm('Apakah Anda yakin ingin memperbarui seluruh data PFMEA ini?')) {
            e.preventDefault();
            return false;
        }

        const formData = new FormData(editFormEl);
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
        editFormEl.appendChild(hiddenInput);

        // Disable original array inputs to bypass max_input_vars
        const arrayInputs = editFormEl.querySelectorAll('input[name$="[]"], select[name$="[]"], textarea[name$="[]"]');
        arrayInputs.forEach(input => input.disabled = true);

        const updateBtn = document.getElementById('btnUpdatePfmea') || editFormEl.querySelector('button[type="submit"]');
        if (updateBtn) {
            updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan Perubahan...';
            setTimeout(() => {
                updateBtn.disabled = true;
            }, 10);
        }
    });
}

$(document).ready(function() {
    window.setCftPreset = function(arr) {
        if (!arr) return;
        if (Array.isArray(arr)) {
            arr = arr.join(', ');
        }
        $('#cross_functional').val(arr);
    };
});
</script>
@endpush

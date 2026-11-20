@extends('layouts.app-master')

@section('content')

<style>
    /* Styling Table selaras Technical Document (PFMEA / DFMEA / QCPC / IK) */
    #datapartTable thead th {
        text-align: center !important;
        vertical-align: middle !important;
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #cbd5e1;
    }
    #datapartTable tbody td {
        vertical-align: middle !important;
        font-size: 13px;
    }
    th.col-action, td.col-action {
        width: 1% !important;
        white-space: nowrap !important;
        text-align: center !important;
    }
    .mode-select-card {
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff;
    }
    .mode-select-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Styling Dropdown Select & Icon Panah Bawah Rapi */
    .filter-select {
        width: 100%;
        height: 33px !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        padding: 4px 30px 4px 10px !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 10px center !important;
        background-size: 14px 14px !important;
        cursor: pointer;
        box-shadow: none !important;
    }
    .filter-select:focus {
        border-color: #2563eb !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
    }

    /* Styling DataTables Controls (Tampil [ 25 v ] baris & Search) */
    div.dataTables_wrapper div.dataTables_length {
        margin-bottom: 12px;
    }
    div.dataTables_wrapper div.dataTables_length label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        font-size: 12.5px !important;
        color: #475569 !important;
        font-weight: 500 !important;
        margin-bottom: 0 !important;
    }
    div.dataTables_wrapper div.dataTables_length select {
        display: inline-block !important;
        width: auto !important;
        min-width: 62px !important;
        height: 31px !important;
        line-height: 1.4 !important;
        padding: 3px 26px 3px 10px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 8px center !important;
        background-size: 13px 13px !important;
        cursor: pointer !important;
        margin: 0 4px !important;
        box-shadow: none !important;
        vertical-align: middle !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
    }
    div.dataTables_wrapper div.dataTables_length select:focus {
        border-color: #2563eb !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
    }
    div.dataTables_wrapper div.dataTables_filter {
        margin-bottom: 12px;
    }
    div.dataTables_wrapper div.dataTables_filter label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        font-size: 12.5px !important;
        color: #475569 !important;
        font-weight: 500 !important;
        margin-bottom: 0 !important;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        display: inline-block !important;
        height: 31px !important;
        padding: 3px 10px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: none !important;
        outline: none !important;
        margin-left: 6px !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
    }
    div.dataTables_wrapper div.dataTables_filter input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
    }

    /* Top Page Action Buttons Group (Template, Import, Add Data) */
    .header-action-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .header-action-group > *:not(:last-child) {
        margin-right: 8px;
    }
    .header-action-group .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 33px;
        padding: 0 13px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 6px !important;
        transition: all 0.2s ease;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        white-space: nowrap;
        text-decoration: none !important;
    }
    .header-action-group .btn i {
        font-size: 12.5px;
        margin-right: 7px;
    }
    .btn-template-excel {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #475569 !important;
    }
    .btn-template-excel:hover {
        background-color: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #1e293b !important;
    }
    .btn-import-excel {
        background-color: #ffffff !important;
        border: 1px solid #10b981 !important;
        color: #10b981 !important;
    }
    .btn-import-excel:hover {
        background-color: #10b981 !important;
        border-color: #10b981 !important;
        color: #ffffff !important;
    }
</style>

<div class="container-fluid">

    <!-- Top Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0 fw-bold">Master Data (Datapart FG)</h5>
            <small class="text-muted">Format terpadu sesuai standar <strong>Datapart FG</strong> (SKU, Part No, Part Name, Model, Line, Customer)</small>
        </div>
        <div class="header-action-group">
            {{-- Download Template Excel --}}
            <a href="{{ route('claim.manage-data.template') }}"
               class="btn btn-template-excel btn-sm"
               title="Download format Excel Datapart FG (SKU, Part No, Part Name, Model, Line, Customer)">
                <i class="fa fa-download mr-1 me-1 text-secondary"></i> Template Excel
            </a>

            {{-- Import Excel Button (Latar Putih, Kolom & Text Hijau) --}}
            <button type="button"
                    class="btn btn-import-excel btn-sm"
                    data-toggle="modal"
                    data-bs-toggle="modal"
                    data-target="#modalImportExcel"
                    data-bs-target="#modalImportExcel">
                <i class="fa fa-file-excel-o mr-1 me-1"></i> Import Excel
            </button>

            {{-- Tambah Data Button (Selaras Technical Document PFMEA / DFMEA / QCPC) --}}
            <button type="button"
                    class="btn btn-primary btn-sm"
                    data-toggle="modal"
                    data-bs-toggle="modal"
                    data-target="#modalAddPart"
                    data-bs-target="#modalAddPart">
                <i class="fa fa-plus mr-1 me-1"></i> Add Data
            </button>
        </div>
    </div>

    {{-- Global Alert Container --}}
    <div id="alertContainer"></div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
        <i class="fa fa-check-circle mr-1 me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
        <i class="fa fa-exclamation-triangle mr-1 me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Summary KPI Cards Row --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; border: 1px solid #e2e8f0 !important; background: #ffffff;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Total Part & SKU</span>
                        <h3 class="mb-0 fw-bold" style="font-size: 26px; color: #059669;">{{ $parts->count() }}</h3>
                        <small class="text-muted" style="font-size: 11.5px;">Item nomor part FG terdaftar</small>
                    </div>
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; background-color: #dcfce7; color: #059669;">
                        <i class="fa fa-cogs"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; border: 1px solid #e2e8f0 !important; background: #ffffff;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Total Customer</span>
                        <h3 class="mb-0 fw-bold" style="font-size: 26px; color: #0284c7;">{{ $customers->count() }}</h3>
                        <small class="text-muted" style="font-size: 11.5px;">Perusahaan customer aktif</small>
                    </div>
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; background-color: #e0f2fe; color: #0284c7;">
                        <i class="fa fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; border: 1px solid #e2e8f0 !important; background: #ffffff;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Total Line Produksi</span>
                        <h3 class="mb-0 fw-bold" style="font-size: 26px; color: #1e293b;">{{ $lines->count() }}</h3>
                        <small class="text-muted" style="font-size: 11.5px;">Line aktif (POS1, ULM3, dll.)</small>
                    </div>
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; background-color: #f1f5f9; color: #1e293b;">
                        <i class="fa fa-industry"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Single Table Card --}}
    <div class="card shadow-sm border-0" style="border-radius: 10px;">
        <div class="card-body p-3">

            <!-- Filter Card -->
            <div class="card mb-3 border-0 shadow-none" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important; border-radius: 8px;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center text-secondary font-weight-bold" style="font-size: 13px;">
                            <i class="fa fa-filter me-1 mr-1 text-primary"></i> <strong>Filter Datapart FG</strong>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilterMaster" style="display: none; font-size: 12px; border-radius: 6px; padding: 2px 10px; font-weight: 600;">
                            <i class="fa fa-undo me-1 mr-1"></i> Batal
                        </button>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">CUSTOMER</label>
                            <select class="form-control form-control-sm filter-select" id="filter_customer">
                                <option value="">Semua Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">LINE PRODUKSI</label>
                            <select class="form-control form-control-sm filter-select" id="filter_line">
                                <option value="">Semua Line</option>
                                @foreach($lines as $l)
                                    <option value="{{ $l }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="form-label mb-1 text-muted" style="font-size: 11px; font-weight: 600;">STATUS PART</label>
                            <select class="form-control form-control-sm filter-select" id="filter_status">
                                <option value="">Semua Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Unified Table: Datapart FG (Format Asli Datapart FG (2).xlsx) -->
            <div class="table-responsive">
                <table id="datapartTable" class="table table-hover table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th style="width: 90px;">SKU</th>
                            <th width="18%">Part No Customer</th>
                            <th>Part Name</th>
                            <th width="11%">Model</th>
                            <th style="width: 85px;">Line</th>
                            <th width="22%">Customer</th>
                            <th style="width: 90px;">Status</th>
                            <th class="col-action" style="width: 90px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parts as $part)
                        <tr data-customer-id="{{ $part->customer_id }}" data-line="{{ $part->line }}">
                            <td class="text-center fw-bold text-muted"></td>
                            <td class="text-center">
                                @if($part->sku)
                                    <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 12px;">
                                        {{ $part->sku }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark" style="font-family: monospace; font-size: 13.5px;">
                                {{ $part->part_number }}
                            </td>
                            <td class="fw-semibold text-dark">
                                {{ $part->part_name }}
                            </td>
                            <td class="text-center">
                                @if($part->model)
                                    <span class="badge" style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                        {{ $part->model }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($part->line)
                                    <span class="badge" style="background-color: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                        {{ $part->line }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($part->customer)
                                    <span class="fw-bold text-dark" style="font-size: 12.5px;">
                                        {{ $part->customer->name }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($part->is_active)
                                    <span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                        <i class="fa fa-check-circle mr-1 me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                        <i class="fa fa-times-circle mr-1 me-1"></i>Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="text-center col-action">
                                <div class="btn-group" role="group" style="gap: 4px;">
                                    <button type="button"
                                            class="btn btn-sm btn-edit-part"
                                            style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;"
                                            data-part-id="{{ $part->id }}"
                                            data-customer-id="{{ $part->customer_id }}"
                                            data-sku="{{ $part->sku }}"
                                            data-part-number="{{ $part->part_number }}"
                                            data-part-name="{{ $part->part_name }}"
                                            data-part-model="{{ $part->model }}"
                                            data-part-line="{{ $part->line }}"
                                            data-part-active="{{ $part->is_active }}"
                                            title="Edit Data Part">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-delete-part"
                                            style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;"
                                            data-part-id="{{ $part->id }}"
                                            data-part-number="{{ $part->part_number }}"
                                            title="Hapus Data Part">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- MODAL IMPORT EXCEL (MODERN & CLEAN)                                       --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalImportExcel" tabindex="-1" aria-labelledby="modalImportExcelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            {{-- Header --}}
            <div class="modal-header py-3 px-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center text-dark" style="font-size: 16px;">
                    <i class="fa fa-file-excel-o text-success mr-2 me-2" style="font-size: 18px;"></i>
                    <span>Import Master Data (Datapart FG)</span>
                </h5>
                <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.7; font-size: 20px; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formImportExcel" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">

                    {{-- Format Notice & Template Download --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border" style="border-color: #e2e8f0 !important; font-size: 12.5px;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-excel-o text-success mr-2 me-2" style="font-size: 16px;"></i>
                            <span class="text-dark fw-semibold">Format: <code>SKU</code> | <code>Part No</code> | <code>Part Name</code> | <code>Model</code> | <code>Line</code> | <code>Customer</code></span>
                        </div>
                        <a href="{{ route('claim.manage-data.template') }}" class="btn btn-sm btn-outline-success fw-bold px-2 py-1" style="border-radius: 4px; font-size: 11px;">
                            <i class="fa fa-download mr-1 me-1"></i> Template
                        </a>
                    </div>

                    {{-- Simple File Picker --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold text-dark d-flex align-items-center mb-1" style="font-size: 12.5px;">
                            <i class="fa fa-paperclip text-primary mr-2 me-2"></i>
                            <span>Pilih File Excel Datapart FG <span class="text-danger">*</span></span>
                        </label>
                        <input type="file"
                               id="excel_file_input"
                               name="file"
                               class="form-control"
                               accept=".xlsx,.xls"
                               required
                               style="border-radius: 6px; padding: 6px 12px; height: 38px; font-size: 13px; border: 1px solid #cbd5e1;">
                        <div class="text-muted mt-1 d-flex align-items-center" style="font-size: 11.5px;">
                            <i class="fa fa-info-circle text-info mr-1 me-1"></i>
                            <span>Mendukung file Excel <strong>.xlsx / .xls</strong> (Maks. 20MB)</span>
                        </div>
                        <div id="import_file_error" class="text-danger small mt-1"></div>
                    </div>

                    {{-- Dynamic Execution Mode Cards --}}
                    <div class="form-group mb-2">
                        <label class="form-label fw-bold text-dark d-flex align-items-center mb-2" style="font-size: 12.5px;">
                            <i class="fa fa-sliders text-primary mr-2 me-2"></i>
                            <span>Pilih Mode Eksekusi: <span class="text-danger">*</span></span>
                        </label>

                        <div class="row" style="gap: 0;">
                            {{-- Option 1: Replace All --}}
                            <div class="col-12 mb-2">
                                <div class="mode-select-card p-3 rounded border"
                                     id="card_mode_replace"
                                     style="border: 2px solid #ef4444 !important; background-color: #fef2f2;">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="mode_replace" name="mode" value="replace" class="custom-control-input" checked>
                                        <label class="custom-control-label fw-bold text-danger mb-0" for="mode_replace" style="cursor: pointer; font-size: 13px;">
                                            <i class="fa fa-refresh mr-1 me-1"></i> Ganti Semua Data (Replace All / Fresh Overwrite)
                                        </label>
                                    </div>
                                    <p class="text-muted small mb-0 mt-1" style="font-size: 11.5px; line-height: 1.35; padding-left: 24px;">
                                        Mengosongkan data part lama lalu mengisi ulang secara bersih dari file Excel yang dipilih.
                                    </p>
                                </div>
                            </div>

                            {{-- Option 2: Append / Update --}}
                            <div class="col-12">
                                <div class="mode-select-card p-3 rounded border"
                                     id="card_mode_append"
                                     style="border: 1px solid #cbd5e1; background-color: #ffffff;">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="mode_append" name="mode" value="append" class="custom-control-input">
                                        <label class="custom-control-label fw-bold text-success mb-0" for="mode_append" style="cursor: pointer; font-size: 13px;">
                                            <i class="fa fa-plus-circle mr-1 me-1"></i> Tambah / Perbarui Saja (Append & Update)
                                        </label>
                                    </div>
                                    <p class="text-muted small mb-0 mt-1" style="font-size: 11.5px; line-height: 1.35; padding-left: 24px;">
                                        Menambah part baru dan memperbarui data yang cocok tanpa menghapus data part lain yang sudah ada.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Status Loading / Error Banner --}}
                    <div id="import_status_box" class="mt-3" style="display: none;"></div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer bg-light py-2 px-4 border-top d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary fw-semibold px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                        <i class="fa fa-times mr-1 me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-sm btn-success fw-semibold px-3 shadow-sm" id="btnSubmitImport" style="border-radius: 6px; background-color: #10b981; border-color: #10b981;">
                        <i class="fa fa-cloud-upload mr-1 me-1"></i> Mulai Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- MODAL TAMBAH DATA (DATAPART FG)                                           --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalAddPart" tabindex="-1" aria-labelledby="modalAddPartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="modal-title fw-bold mb-0 text-dark" id="modalAddPartLabel" style="font-size: 16px;">
                    <i class="fa fa-plus-circle mr-1 me-1 text-primary"></i> Tambah Data Datapart FG
                </h5>
                <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.7; font-size: 20px; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">SKU</label>
                        <input type="text" id="part_sku" class="form-control form-control-sm" placeholder="Contoh: 000099" autocomplete="off" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Line</label>
                        <input type="text" id="part_line" class="form-control form-control-sm" placeholder="Contoh: POS1, ULM3" autocomplete="off" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold text-dark small mb-1">Part No Customer <span class="text-danger">*</span></label>
                    <input type="text" id="part_number" class="form-control form-control-sm" placeholder="Contoh: 81670-BZ030-00" autocomplete="off" required style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    <div id="part_number_error" class="text-danger small mt-1"></div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold text-dark small mb-1">Part Name <span class="text-danger">*</span></label>
                    <input type="text" id="part_name" class="form-control form-control-sm" placeholder="Contoh: LAMP ASSY, BACK UP" autocomplete="off" required style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    <div id="part_name_error" class="text-danger small mt-1"></div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Model</label>
                        <input type="text" id="part_model" class="form-control form-control-sm" placeholder="Contoh: D40D, 560B" autocomplete="off" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Customer <span class="text-danger">*</span></label>
                        <select id="part_customer_id" class="form-control form-control-sm filter-select" required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <div id="part_customer_error" class="text-danger small mt-1"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                <button type="button" class="btn btn-sm fw-semibold text-white px-3 shadow-sm" style="background-color: #10b981; border-color: #10b981; border-radius: 6px;" id="btnSavePart">
                    <i class="fa fa-save mr-1 me-1"></i> Simpan Data
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- MODAL EDIT DATA (DATAPART FG)                                             --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalEditPart" tabindex="-1" aria-labelledby="modalEditPartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="modal-title fw-bold mb-0 text-dark" id="modalEditPartLabel" style="font-size: 16px;">
                    <i class="fa fa-pencil mr-1 me-1 text-primary"></i> Edit Data Datapart FG
                </h5>
                <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.7; font-size: 20px; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="edit_part_id">

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">SKU</label>
                        <input type="text" id="edit_part_sku" class="form-control form-control-sm" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Line</label>
                        <input type="text" id="edit_part_line" class="form-control form-control-sm" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold text-dark small mb-1">Part No Customer <span class="text-danger">*</span></label>
                    <input type="text" id="edit_part_number" class="form-control form-control-sm" required style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    <div id="edit_part_number_error" class="text-danger small mt-1"></div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold text-dark small mb-1">Part Name <span class="text-danger">*</span></label>
                    <input type="text" id="edit_part_name" class="form-control form-control-sm" required style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    <div id="edit_part_name_error" class="text-danger small mt-1"></div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Model</label>
                        <input type="text" id="edit_part_model" class="form-control form-control-sm" style="border-radius: 6px; border: 1px solid #cbd5e1;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="fw-bold text-dark small mb-1">Customer <span class="text-danger">*</span></label>
                        <select id="edit_part_customer_id" class="form-control form-control-sm filter-select" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <div id="edit_part_customer_error" class="text-danger small mt-1"></div>
                    </div>
                </div>

                <div class="custom-control custom-checkbox mt-2">
                    <input type="checkbox" class="custom-control-input" id="edit_part_active" value="1">
                    <label class="custom-control-label fw-bold small text-dark" for="edit_part_active">Status Aktif</label>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 shadow-sm" id="btnUpdatePart" style="border-radius: 6px;">
                    <i class="fa fa-save mr-1 me-1"></i> Update Data
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- MODAL DELETE CONFIRMATION                                                 --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modalDeleteConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg text-center p-3" style="border-radius: 12px;">
            <div class="modal-body">
                <i class="fa fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h5 class="fw-bold mb-2 text-dark">Hapus Data Part</h5>
                <p class="text-muted small mb-0">Apakah Anda yakin ingin menghapus data part <strong id="deletePartNumber"></strong>?</p>
                <input type="hidden" id="delete_part_id">
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                <button type="button" class="btn btn-sm btn-danger fw-semibold px-3 shadow-sm" id="btnExecuteDelete" style="border-radius: 6px;">
                    <i class="fa fa-trash mr-1 me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {

    // Helper: Tampilkan Alert Banner
    function showAlert(type, message) {
        let alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show shadow-sm border-0 mb-3" role="alert" style="border-radius: 8px;">
                ${message}
                <button type="button" class="btn-close close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        $('#alertContainer').html(alertHtml);
        $('html, body').animate({ scrollTop: $('#alertContainer').offset().top - 80 }, 300);
    }

    // 1. DataTables Init: Datapart FG Single Master Table
    var datapartTable = $('#datapartTable').DataTable({
        pageLength: 25,
        responsive: true,
        order: [[2, 'asc']], // Part number
        language: {
            search: "Cari Data (SKU/Part/Cust/Line):",
            lengthMenu: "Tampil _MENU_ baris",
            info: "Menampilkan _START_ s/d _END_ dari total _TOTAL_ part",
            paginate: { previous: "Prev", next: "Next" }
        },
        columnDefs: [
            { orderable: false, targets: [0, 8] },
            { searchable: false, targets: [0, 8] }
        ]
    });

    // Auto Numbering Datapart FG
    datapartTable.on('order.dt search.dt', function() {
        datapartTable.column(0, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    // Custom Filters
    $('#filter_customer, #filter_line, #filter_status').on('change', function() {
        applyCustomFilters();
    });

    $('#btnResetFilterMaster').on('click', function() {
        $('#filter_customer').val('');
        $('#filter_line').val('');
        $('#filter_status').val('');
        applyCustomFilters();
    });

    function applyCustomFilters() {
        let selectedCust = $('#filter_customer').val();
        let selectedLine = $('#filter_line').val();
        let selectedStatus = ($('#filter_status').val() || '').toLowerCase().trim();

        let hasFilter = selectedCust || selectedLine || selectedStatus;
        if (hasFilter) {
            $('#btnResetFilterMaster').fadeIn(150);
        } else {
            $('#btnResetFilterMaster').fadeOut(150);
        }

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (settings.sTableId !== 'datapartTable') return true;

            let row = $(datapartTable.row(dataIndex).node());
            let rowCust = row.data('customer-id');
            let rowLine = row.data('line');
            let rowStatusText = (data[7] || '').toLowerCase().trim();

            if (selectedCust && String(rowCust) !== String(selectedCust)) {
                return false;
            }
            if (selectedLine && String(rowLine) !== String(selectedLine)) {
                return false;
            }
            if (selectedStatus && rowStatusText.indexOf(selectedStatus) === -1) {
                return false;
            }
            return true;
        });

        datapartTable.draw();
        $.fn.dataTable.ext.search.pop();
    }

    // =========================================================================
    // DYNAMIC MODE CARD SELECTION (INTERACTIVE RADIO CARDS)
    // =========================================================================
    $('#card_mode_replace').on('click', function() {
        $('#mode_replace').prop('checked', true).trigger('change');
    });

    $('#card_mode_append').on('click', function() {
        $('#mode_append').prop('checked', true).trigger('change');
    });

    $('input[name="mode"]').on('change', function() {
        if ($('#mode_replace').is(':checked')) {
            $('#card_mode_replace').css({
                'border': '2px solid #ef4444',
                'background-color': '#fef2f2'
            });
            $('#card_mode_append').css({
                'border': '1px solid #cbd5e1',
                'background-color': '#ffffff'
            });
        } else {
            $('#card_mode_append').css({
                'border': '2px solid #10b981',
                'background-color': '#f0fdf4'
            });
            $('#card_mode_replace').css({
                'border': '1px solid #cbd5e1',
                'background-color': '#ffffff'
            });
        }
    });

    // =========================================================================
    // IMPORT EXCEL AJAX (DENGAN REPLACE / APPEND MODE)
    // =========================================================================
    $('#excel_file_input').on('change', function() {
        $('#import_file_error').text('');
    });

    $('#formImportExcel').on('submit', function(e) {
        e.preventDefault();

        let fileInput = $('#excel_file_input')[0];
        if (!fileInput.files.length) {
            $('#import_file_error').text('Silakan pilih file Excel terlebih dahulu.');
            return;
        }

        let formData = new FormData(this);
        let btn = $('#btnSubmitImport');
        let statusBox = $('#import_status_box');

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1 me-1"></i> Mengimpor...');
        statusBox.show().html('<div class="alert alert-info py-2 mb-0 border-0 shadow-sm" style="font-size: 12.5px;"><i class="fa fa-spinner fa-spin mr-2 me-2"></i> Sedang membaca workbook dan memvalidasi sel... Harap tunggu sebentar.</div>');

        $.ajax({
            url: "{{ route('claim.manage-data.import') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                $('#modalImportExcel').modal('hide');
                btn.prop('disabled', false).html('<i class="fa fa-cloud-upload mr-1 me-1"></i> Mulai Proses Import');
                showAlert('success', '<i class="fa fa-check-circle mr-1 me-1"></i> ' + (res.message || 'Import data berhasil diselesaikan!'));
                setTimeout(function() { location.reload(); }, 1200);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fa fa-cloud-upload mr-1 me-1"></i> Mulai Proses Import');
                let errMsg = xhr.responseJSON?.message || 'Terjadi kesalahan saat mengimpor file Excel.';
                statusBox.show().html('<div class="alert alert-danger py-2 mb-0 border-0 shadow-sm" style="font-size: 12.5px;"><i class="fa fa-exclamation-circle mr-2 me-2"></i> ' + errMsg + '</div>');
            }
        });
    });

    // =========================================================================
    // PART CRUD (TAMBAH, EDIT, HAPUS)
    // =========================================================================
    $('#btnSavePart').on('click', function() {
        let customerId = $('#part_customer_id').val();
        let sku        = $('#part_sku').val().trim();
        let partNumber = $('#part_number').val().trim();
        let partName   = $('#part_name').val().trim();
        let partModel  = $('#part_model').val().trim();
        let line       = $('#part_line').val().trim();

        $('#part_customer_error, #part_number_error, #part_name_error').text('');

        let valid = true;
        if (!customerId) { $('#part_customer_error').text('Customer wajib dipilih.'); valid = false; }
        if (!partNumber) { $('#part_number_error').text('Part Number wajib diisi.'); valid = false; }
        if (!partName)   { $('#part_name_error').text('Part Name wajib diisi.'); valid = false; }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1 me-1"></i> Menyimpan...');

        $.post("{{ route('claim.manage-data.parts.store') }}", {
            _token: "{{ csrf_token() }}",
            customer_id: customerId,
            sku: sku,
            part_number: partNumber,
            part_name: partName,
            model: partModel,
            line: line
        })
        .done(function() {
            $('#modalAddPart').modal('hide');
            showAlert('success', '<i class="fa fa-check-circle mr-1 me-1"></i> Data berhasil ditambahkan.');
            setTimeout(function() { location.reload(); }, 800);
        })
        .fail(function(xhr) {
            btn.prop('disabled', false).html('<i class="fa fa-save mr-1 me-1"></i> Simpan Data');
            if (xhr.status === 422) {
                let errors = xhr.responseJSON?.errors || {};
                if (errors.customer_id) $('#part_customer_error').text(errors.customer_id[0]);
                if (errors.part_number) $('#part_number_error').text(errors.part_number[0]);
                if (errors.part_name)   $('#part_name_error').text(errors.part_name[0]);
            } else {
                showAlert('danger', xhr.responseJSON?.message || 'Gagal menambahkan data.');
            }
        });
    });

    $(document).on('click', '.btn-edit-part', function() {
        $('#edit_part_id').val($(this).data('part-id'));
        $('#edit_part_customer_id').val($(this).data('customer-id'));
        $('#edit_part_sku').val($(this).data('sku') || '');
        $('#edit_part_part_number').val($(this).data('part-number'));
        $('#edit_part_name').val($(this).data('part-name'));
        $('#edit_part_model').val($(this).data('part-model') || '');
        $('#edit_part_line').val($(this).data('part-line') || '');
        $('#edit_part_active').prop('checked', Boolean($(this).data('part-active')));
        $('#edit_part_customer_error, #edit_part_number_error, #edit_part_name_error').text('');
        $('#modalEditPart').modal('show');
    });

    $('#btnUpdatePart').on('click', function() {
        let id         = $('#edit_part_id').val();
        let customerId = $('#edit_part_customer_id').val();
        let sku        = $('#edit_part_sku').val().trim();
        let partNumber = $('#edit_part_number').val().trim();
        let partName   = $('#edit_part_name').val().trim();
        let partModel  = $('#edit_part_model').val().trim();
        let line       = $('#edit_part_line').val().trim();

        $('#edit_part_customer_error, #edit_part_number_error, #edit_part_name_error').text('');

        let valid = true;
        if (!customerId) { $('#edit_part_customer_error').text('Customer wajib dipilih.'); valid = false; }
        if (!partNumber) { $('#edit_part_number_error').text('Part Number wajib diisi.'); valid = false; }
        if (!partName)   { $('#edit_part_name_error').text('Part Name wajib diisi.'); valid = false; }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1 me-1"></i> Updating...');

        $.ajax({
            url: "{{ route('claim.manage-data.parts.update', ':id') }}".replace(':id', id),
            type: 'PUT',
            data: {
                _token: "{{ csrf_token() }}",
                customer_id: customerId,
                sku: sku,
                part_number: partNumber,
                part_name: partName,
                model: partModel,
                line: line,
                is_active: $('#edit_part_active').prop('checked') ? 1 : 0
            },
            success: function() {
                $('#modalEditPart').modal('hide');
                showAlert('success', '<i class="fa fa-check-circle mr-1 me-1"></i> Data berhasil diupdate.');
                setTimeout(function() { location.reload(); }, 800);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fa fa-save mr-1 me-1"></i> Update Data');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors || {};
                    if (errors.part_number) $('#edit_part_number_error').text(errors.part_number[0]);
                    if (errors.part_name)   $('#edit_part_name_error').text(errors.part_name[0]);
                } else {
                    showAlert('danger', xhr.responseJSON?.message || 'Gagal update data.');
                }
            }
        });
    });

    $(document).on('click', '.btn-delete-part', function() {
        let id = $(this).data('part-id');
        let partNo = $(this).data('part-number');
        $('#delete_part_id').val(id);
        $('#deletePartNumber').text(partNo);
        $('#modalDeleteConfirm').modal('show');
    });

    $('#btnExecuteDelete').on('click', function() {
        let id  = $('#delete_part_id').val();
        let btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1 me-1"></i> Menghapus...');

        $.ajax({
            url: "{{ route('claim.manage-data.parts.destroy', ':id') }}".replace(':id', id),
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function() {
                $('#modalDeleteConfirm').modal('hide');
                showAlert('success', `<i class="fa fa-check-circle mr-1 me-1"></i> Data part berhasil dihapus.`);
                setTimeout(function() { location.reload(); }, 800);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fa fa-trash mr-1 me-1"></i> Ya, Hapus');
                let msg = xhr.responseJSON?.message || 'Gagal menghapus data.';
                showAlert('danger', msg);
            }
        });
    });

});
</script>
@endpush

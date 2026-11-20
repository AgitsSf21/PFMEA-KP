@extends('layouts.app-master')

@section('content')
<style>
    #partTable thead th {
        text-align: center !important;
        vertical-align: middle !important;
        background-color: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    #partTable tbody td {
        vertical-align: middle !important;
    }
    th.col-action, td.col-action {
        width: 1% !important;
        white-space: nowrap !important;
        text-align: center !important;
        vertical-align: middle !important;
    }
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
    }
</style>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox shadow-sm">

                {{-- Header --}}
                <div class="ibox-title">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        {{-- LEFT: TITLE --}}
                        <div>
                            <h5 class="fw-bold mb-1">
                                Master Part
                            </h5>
                            <small class="text-muted">Kelola daftar Part Number, Part Name, dan Customer untuk form PICA</small>
                        </div>

                        {{-- RIGHT: FILTER + ACTION --}}
                        <div class="d-flex align-items-center flex-wrap" style="gap: 16px;">

                            {{-- FILTER CUSTOMER --}}
                            <div class="d-flex align-items-center">
                                <label class="small text-muted mb-0 mr-2" style="font-weight: 500; font-size: 13px;">Customer:</label>
                                <select id="filter_customer" class="form-control form-control-sm" style="width: 200px; height: 32px; border: 1px solid #cbd5e1; border-radius: 4px; box-shadow: none; font-size: 13px; padding: 4px 8px;">
                                    <option value="">All</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            @if($customer->category){{ $customer->category->name }} - @endif{{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- BUTTON --}}
                            <button type="button"
                                    class="btn btn-sm"
                                    style="background-color: #10b981; color: #fff; font-weight: 600; border-radius: 4px;"
                                    data-toggle="modal"
                                    data-target="#modalAddPart">
                                <i class="fa fa-plus mr-1"></i> Tambah Part
                            </button>

                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="ibox-content">

                    {{-- Alerts --}}
                    <div id="alertContainer"></div>

                    {{-- Part Table --}}
                    <div class="table-responsive">
                        <table id="partTable" class="table table-hover table-bordered align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 45px;">No</th>
                                    <th width="20%">Customer</th>
                                    <th width="18%">Part Number</th>
                                    <th>Part Name</th>
                                    <th width="12%">Model</th>
                                    <th style="width: 100px;">Status</th>
                                    <th class="col-action">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parts as $part)
                                <tr data-customer-id="{{ $part->customer_id }}">
                                    <td class="text-center font-weight-bold text-muted"></td>
                                    <td>
                                        @if($part->customer)
                                            @if($part->customer->category)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 mb-1 d-inline-block rounded-pill">
                                                    <i class="fa fa-tag me-1"></i>{{ $part->customer->category->name }}
                                                </span><br>
                                            @endif
                                            <span class="font-weight-semibold">{{ $part->customer->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold text-dark">
                                        {{ $part->part_number }}
                                    </td>
                                    <td>{{ $part->part_name }}</td>
                                    <td>
                                        @if($part->model)
                                            <span class="badge border text-dark font-weight-bold" style="background-color: #f8fafc; font-size: 11px; padding: 4px 8px; border-radius: 4px; border-color: #cbd5e1 !important;">
                                                <i class="fa fa-car text-primary mr-1"></i>{{ $part->model }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($part->is_active)
                                            <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                                                <i class="fa fa-check-circle mr-1"></i>Active
                                            </span>
                                        @else
                                            <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">
                                                <i class="fa fa-times-circle mr-1"></i>Non Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center col-action">
                                        <div class="action-btn-group" role="group">
                                            <button class="btn btn-sm btn-edit-part"
                                                data-part-id="{{ $part->id }}"
                                                data-part-number="{{ $part->part_number }}"
                                                data-part-name="{{ $part->part_name }}"
                                                data-part-model="{{ $part->model }}"
                                                data-customer-id="{{ $part->customer_id }}"
                                                data-part-active="{{ $part->is_active }}" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Edit Part">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-delete-part"
                                                data-part-id="{{ $part->id }}"
                                                data-part-number="{{ $part->part_number }}" style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Hapus Part">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fa fa-database mb-2 d-block" style="font-size: 24px;"></i>
                                        <strong>No data available</strong>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL TAMBAH PART         --}}
{{-- ========================= --}}
<div class="modal fade" id="modalAddPart" tabindex="-1" aria-labelledby="modalAddPartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalAddPartLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Part Baru
                    </h5>
                    <small class="text-white-50">Isi data part di bawah ini</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                {{-- Customer --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-people me-1"></i>Customer <span class="text-danger">*</span>
                    </label>
                    <select id="part_customer_id" class="form-select" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">
                                @if($customer->category){{ $customer->category->name }} - @endif{{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="part_customer_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Part Number --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-hash me-1"></i>Part Number <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-123 text-primary"></i>
                        </span>
                        <input type="text"
                               id="part_number"
                               class="form-control text-uppercase"
                               placeholder="Contoh: 87110-0K010"
                               autocomplete="off">
                    </div>
                    <div id="part_number_error" class="text-danger small mt-1"></div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Part Number akan otomatis diubah ke UPPERCASE
                    </small>
                </div>

                {{-- Part Name --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-card-text me-1"></i>Part Name <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-file-text text-primary"></i>
                        </span>
                        <input type="text"
                               id="part_name"
                               class="form-control"
                               placeholder="Contoh: Assy Bumper Front"
                               autocomplete="off">
                    </div>
                    <div id="part_name_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Model / Platform --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="fa fa-car me-1"></i>Model / Platform
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fa fa-car text-primary"></i>
                        </span>
                        <input type="text"
                               id="part_model"
                               class="form-control"
                               placeholder="Contoh: D26A, K2SA, dll."
                               autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="btnSavePart">
                    <i class="bi bi-save me-1"></i>Simpan Part
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL EDIT PART           --}}
{{-- ========================= --}}
<div class="modal fade" id="modalEditPart" tabindex="-1" aria-labelledby="modalEditPartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalEditPartLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Part
                    </h5>
                    <small class="text-white-50">Update data part</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="edit_part_id">

                {{-- Customer --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-people me-1 text-warning"></i>Customer <span class="text-danger">*</span>
                    </label>
                    <select id="edit_part_customer_id" class="form-select" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">
                                @if($customer->category){{ $customer->category->name }} - @endif{{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="edit_part_customer_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Part Number --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-hash me-1 text-warning"></i>Part Number <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-123 text-primary"></i>
                        </span>
                        <input type="text"
                               id="edit_part_number"
                               class="form-control text-uppercase"
                               autocomplete="off">
                    </div>
                    <div id="edit_part_number_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Part Name --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-card-text me-1 text-warning"></i>Part Name <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-file-text text-primary"></i>
                        </span>
                        <input type="text"
                               id="edit_part_name"
                               class="form-control"
                               autocomplete="off">
                    </div>
                    <div id="edit_part_name_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Model / Platform --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="fa fa-car me-1 text-warning"></i>Model / Platform
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fa fa-car text-primary"></i>
                        </span>
                        <input type="text"
                               id="edit_part_model"
                               class="form-control"
                               placeholder="Contoh: D26A, K2SA, dll."
                               autocomplete="off">
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-toggle-on me-1 text-warning"></i>Status
                    </label>
                    <div class="form-check form-switch">
                        <input type="checkbox"
                               class="form-check-input"
                               id="edit_part_active"
                               style="width: 3rem; height: 1.5rem;">
                        <label class="form-check-label" for="edit_part_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-warning" id="btnUpdatePart">
                    <i class="bi bi-save me-1"></i>Update Part
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL HAPUS PART          --}}
{{-- ========================= --}}
<div class="modal fade" id="modalDeletePart" tabindex="-1" aria-labelledby="modalDeletePartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalDeletePartLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                    </h5>
                    <small class="text-white-50">Anda yakin ingin menghapus part ini?</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-trash3 text-danger" style="font-size: 4rem;"></i>
                </div>
                <h6 class="fw-bold mb-2">Hapus Part</h6>
                <p class="text-muted mb-0">
                    Apakah Anda yakin ingin menghapus part<br>
                    <strong id="deletePartNumber" class="text-danger"></strong>?
                </p>
                <input type="hidden" id="delete_part_id">
                <div class="alert alert-warning mt-3 small">
                    <i class="bi bi-info-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="btnConfirmDeletePart">
                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {

    // ===============================
    // VARIABEL GLOBAL CUSTOMER FILTER
    // ===============================
    let selectedCustomerId = '';

    // ===============================
    // CUSTOM SEARCH FILTER
    // Daftarkan SEBELUM init DataTable
    // ===============================
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (settings.nTable.id !== 'partTable') return true;
        if (!selectedCustomerId) return true;

        let row = $(settings.nTable).find('tbody tr').eq(dataIndex);
        let custId = row.data('customer-id');

        return String(custId) === String(selectedCustomerId);
    });

    // ===============================
    // INIT DATATABLE
    // ===============================
    let table = $('#partTable').DataTable({
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        language: {
            url: "{{ asset('js/plugins/dataTables/i18n/id.json') }}",
            search: "_INPUT_",
            searchPlaceholder: "Cari part..."
        },
        columnDefs: [
            { targets: 0, orderable: false, searchable: false, className: 'text-center' },
            { targets: 6, orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[1, 'asc']]
    });

    // ===============================
    // AUTO NUMBERING
    // ===============================
    table.on('draw.dt', function() {
        let pageInfo = table.page.info();
        table.column(0, { page: 'current' }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1 + pageInfo.start;
        });
    });

    table.draw();

    // ===============================
    // FILTER CUSTOMER
    // ===============================
    $('#filter_customer').on('change', function() {
        selectedCustomerId = $(this).val();
        table.draw();
    });


    // ===============================
    // ALERT HELPER
    // ===============================
    function showAlert(type, message) {
        $('#alertContainer').html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-1"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        $('html, body').animate({ scrollTop: 0 }, 300);
    }


    // ===============================
    // ADD PART
    // ===============================
    $('#modalAddPart').on('show.bs.modal', function() {
        $('#part_customer_id').val('');
        $('#part_number').val('');
        $('#part_name').val('');
        $('#part_model').val('');
        $('#part_customer_error, #part_number_error, #part_name_error').text('');
    });

    $('#btnSavePart').on('click', function() {
        let customerId = $('#part_customer_id').val();
        let partNumber = $('#part_number').val().trim();
        let partName   = $('#part_name').val().trim();
        let partModel  = $('#part_model').val().trim();

        $('#part_customer_error, #part_number_error, #part_name_error').text('');

        let valid = true;
        if (!customerId) { $('#part_customer_error').text('Customer wajib dipilih.'); valid = false; }
        if (!partNumber) { $('#part_number_error').text('Part Number wajib diisi.'); valid = false; }
        if (!partName)   { $('#part_name_error').text('Part Name wajib diisi.'); valid = false; }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');

        $.ajax({
            url: "{{ route('claim.manage-data.parts.store') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                customer_id: customerId,
                part_number: partNumber,
                part_name: partName,
                model: partModel
            },
            success: function() {
                showAlert('success', 'Part berhasil ditambahkan.');
                $('#modalAddPart').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Simpan Part');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors ?? {};
                    if (errors.customer_id) $('#part_customer_error').text(errors.customer_id[0]);
                    if (errors.part_number) $('#part_number_error').text(errors.part_number[0]);
                    if (errors.part_name)   $('#part_name_error').text(errors.part_name[0]);
                } else {
                    showAlert('danger', xhr.responseJSON?.message ?? 'Gagal menambahkan part.');
                }
            }
        });
    });

    // Enter key support
    $('#part_number, #part_name').on('keypress', function(e) {
        if (e.which === 13) { e.preventDefault(); $('#btnSavePart').trigger('click'); }
    });


    // ===============================
    // EDIT PART – BUKA MODAL
    // ===============================
    $(document).on('click', '.btn-edit-part', function() {
        $('#edit_part_id').val($(this).data('part-id'));
        $('#edit_part_number').val($(this).data('part-number'));
        $('#edit_part_name').val($(this).data('part-name'));
        $('#edit_part_model').val($(this).data('part-model') || '');
        $('#edit_part_customer_id').val($(this).data('customer-id'));
        $('#edit_part_active').prop('checked', Boolean($(this).data('part-active')));
        $('#edit_part_customer_error, #edit_part_number_error, #edit_part_name_error').text('');

        $('#modalEditPart').modal('show');
    });

    // ===============================
    // EDIT PART – SIMPAN
    // ===============================
    $('#btnUpdatePart').on('click', function() {
        let id         = $('#edit_part_id').val();
        let customerId = $('#edit_part_customer_id').val();
        let partNumber = $('#edit_part_number').val().trim();
        let partName   = $('#edit_part_name').val().trim();
        let partModel  = $('#edit_part_model').val().trim();

        $('#edit_part_customer_error, #edit_part_number_error, #edit_part_name_error').text('');

        let valid = true;
        if (!customerId) { $('#edit_part_customer_error').text('Customer wajib dipilih.'); valid = false; }
        if (!partNumber) { $('#edit_part_number_error').text('Part Number wajib diisi.'); valid = false; }
        if (!partName)   { $('#edit_part_name_error').text('Part Name wajib diisi.'); valid = false; }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');

        $.ajax({
            url: "{{ route('claim.manage-data.parts.update', ':id') }}".replace(':id', id),
            method: 'PUT',
            data: {
                _token: "{{ csrf_token() }}",
                customer_id: customerId,
                part_number: partNumber,
                part_name: partName,
                model: partModel,
                is_active: $('#edit_part_active').prop('checked') ? 1 : 0
            },
            success: function() {
                showAlert('success', 'Part berhasil diupdate.');
                $('#modalEditPart').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update Part');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors ?? {};
                    if (errors.customer_id) $('#edit_part_customer_error').text(errors.customer_id[0]);
                    if (errors.part_number) $('#edit_part_number_error').text(errors.part_number[0]);
                    if (errors.part_name)   $('#edit_part_name_error').text(errors.part_name[0]);
                } else {
                    showAlert('danger', xhr.responseJSON?.message ?? 'Gagal update part.');
                }
            }
        });
    });

    // Enter key support edit
    $('#edit_part_number, #edit_part_name').on('keypress', function(e) {
        if (e.which === 13) { e.preventDefault(); $('#btnUpdatePart').trigger('click'); }
    });


    // ===============================
    // DELETE PART – BUKA MODAL
    // ===============================
    $(document).on('click', '.btn-delete-part', function() {
        $('#delete_part_id').val($(this).data('part-id'));
        $('#deletePartNumber').text($(this).data('part-number'));
        $('#modalDeletePart').modal('show');
    });

    // ===============================
    // DELETE PART – KONFIRMASI
    // ===============================
    $('#btnConfirmDeletePart').on('click', function() {
        let id  = $('#delete_part_id').val();
        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Menghapus...');

        $.ajax({
            url: "{{ route('claim.manage-data.parts.destroy', ':id') }}".replace(':id', id),
            method: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function() {
                showAlert('success', 'Part berhasil dihapus.');
                $('#modalDeletePart').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-trash me-1"></i>Ya, Hapus');
                showAlert('danger', xhr.responseJSON?.message ?? 'Gagal menghapus part.');
            }
        });
    });

    $('#modalDeletePart').on('hidden.bs.modal', function() {
        $('#btnConfirmDeletePart').prop('disabled', false).html('<i class="bi bi-trash me-1"></i>Ya, Hapus');
    });

});
</script>
@endpush
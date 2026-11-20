@extends('layouts.app-master')

@section('content')
<style>
    #customerTable thead th {
        text-align: center !important;
        vertical-align: middle !important;
        background-color: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    #customerTable tbody td {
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
                                Master Customer
                            </h5>
                            <small class="text-muted">Kelola daftar customer yang tampil di form PICA</small>
                        </div>

                        {{-- RIGHT: FILTER + ACTION --}}
                        <div class="d-flex align-items-center flex-wrap" style="gap: 16px;">

                            {{-- FILTER CATEGORY --}}
                            <div class="d-flex align-items-center">
                                <label class="small text-muted mb-0 mr-2" style="font-weight: 500; font-size: 13px;">Category:</label>
                                <select id="filter_category" class="form-control form-control-sm" style="width: 180px; height: 32px; border: 1px solid #cbd5e1; border-radius: 4px; box-shadow: none; font-size: 13px; padding: 4px 8px;">
                                    <option value="">All</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- BUTTON GROUP --}}
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <button type="button"
                                        class="btn btn-sm shadow-sm"
                                        style="background-color: #10b981; color: #fff; font-weight: 600; border-radius: 4px;"
                                        data-toggle="modal"
                                        data-target="#modalAddCategory">
                                    <i class="fa fa-plus mr-1"></i> Category
                                </button>

                                <button type="button"
                                        class="btn btn-sm shadow-sm"
                                        style="background-color: #0ea5e9; color: #fff; font-weight: 600; border-radius: 4px;"
                                        data-toggle="modal"
                                        data-target="#modalAddCustomer">
                                    <i class="fa fa-plus mr-1"></i> Customer
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="ibox-content">

                    {{-- Alerts --}}
                    <div id="alertContainer"></div>

                    {{-- Customer Table --}}
                    <div class="table-responsive">
                        <table id="customerTable" class="table table-hover table-bordered align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 45px;">No</th>
                                    <th width="20%">Category</th>
                                    <th>Nama Customer</th>
                                    <th style="width: 110px;">Status</th>
                                    <th class="col-action">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $group)
                                    @foreach($group as $customer)
                                    <tr data-category-id="{{ $customer->category_id }}">
                                        <td class="text-center font-weight-bold text-muted"></td>
                                        <td>{{ $customer->category->name ?? '-' }}</td>
                                        <td class="font-weight-semibold">{{ $customer->name }}</td>
                                        <td class="text-center">
                                            @if($customer->is_active)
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
                                                <button class="btn btn-sm btn-edit-customer"
                                                    data-customer-id="{{ $customer->id }}"
                                                    data-customer-name="{{ $customer->name }}"
                                                    data-customer-category="{{ $customer->category_id }}"
                                                    data-customer-active="{{ $customer->is_active }}" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Edit Customer">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-delete-customer"
                                                    data-customer-id="{{ $customer->id }}"
                                                    data-customer-name="{{ $customer->name }}" style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Hapus Customer">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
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
{{-- MODAL TAMBAH CATEGORY     --}}
{{-- ========================= --}}
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-labelledby="modalAddCategoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalAddCategoryLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Category Baru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                {{-- Existing Categories --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-list-check me-1"></i>Kategori yang sudah ada
                    </label>
                    <div id="existingCategoriesList" class="d-flex flex-wrap gap-2 p-3 bg-light rounded">
                        @forelse($categories as $cat)
                            <span class="badge bg-white text-dark border border-primary-subtle px-3 py-2 shadow-sm" style="font-size:0.85rem;">
                                <i class="bi bi-check-circle text-success me-1"></i>{{ $cat->name }}
                            </span>
                        @empty
                            <span class="text-muted fst-italic">Belum ada kategori.</span>
                        @endforelse
                    </div>
                </div>

                <div class="border-top pt-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag me-1 text-primary"></i>Nama Category Baru
                        <span class="text-danger">*</span>
                    </label>
                    <div class="input-group input-group-lg mb-2">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-tag text-primary"></i>
                        </span>
                        <input type="text"
                               id="new_category_name"
                               class="form-control"
                               placeholder="Contoh: OEM, TIER 1, LOCAL"
                               autocomplete="off">
                    </div>
                    <div id="category_error" class="text-danger small mb-2"></div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Nama akan otomatis diubah ke UPPERCASE
                    </small>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-primary btn-lg" id="btnSaveCategory">
                    <i class="bi bi-save me-1"></i>Simpan Category
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL TAMBAH CUSTOMER     --}}
{{-- ========================= --}}
<div class="modal fade" id="modalAddCustomer" tabindex="-1" aria-labelledby="modalAddCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalAddCustomerLabel">
                        <i class="bi bi-person-plus-fill me-2"></i>Tambah Customer Baru
                    </h5>
                    <small class="text-white-50">Isi data customer di bawah ini</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-tag me-1"></i>Category <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select id="customer_category_id" class="form-select" required>
                            <option value="">-- Pilih Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-success" id="btnOpenCategoryFromCustomer" title="Tambah Category Baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <div id="customer_category_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Nama Customer --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-primary">
                        <i class="bi bi-person me-1"></i>Nama Customer <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-building text-primary"></i>
                        </span>
                        <input type="text"
                               id="customer_name"
                               class="form-control text-uppercase"
                               placeholder="Contoh: TMMIN, AHM, YIMM"
                               autocomplete="off">
                    </div>
                    <div id="customer_name_error" class="text-danger small mt-1"></div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Nama akan otomatis diubah ke UPPERCASE
                    </small>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="btnSaveCustomer">
                    <i class="bi bi-save me-1"></i>Simpan Customer
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL EDIT CUSTOMER       --}}
{{-- ========================= --}}
<div class="modal fade" id="modalEditCustomer" tabindex="-1" aria-labelledby="modalEditCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalEditCustomerLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Customer
                    </h5>
                    <small class="text-white-50">Update data customer</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="edit_customer_id">

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag me-1 text-warning"></i>Category <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select id="edit_customer_category_id" class="form-select" required>
                            <option value="">-- Pilih Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-success" id="btnOpenCategoryFromEdit" title="Tambah Category Baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <div id="edit_customer_category_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Nama Customer --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-person me-1 text-warning"></i>Nama Customer <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-building text-primary"></i>
                        </span>
                        <input type="text"
                               id="edit_customer_name"
                               class="form-control text-uppercase"
                               autocomplete="off">
                    </div>
                    <div id="edit_customer_name_error" class="text-danger small mt-1"></div>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-toggle-on me-1 text-warning"></i>Status
                    </label>
                    <div class="form-check form-switch">
                        <input type="checkbox"
                               class="form-check-input"
                               id="edit_customer_active"
                               style="width: 3rem; height: 1.5rem;">
                        <label class="form-check-label" for="edit_customer_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-warning" id="btnUpdateCustomer">
                    <i class="bi bi-save me-1"></i>Update Customer
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ========================= --}}
{{-- MODAL HAPUS CUSTOMER      --}}
{{-- ========================= --}}
<div class="modal fade" id="modalDeleteCustomer" tabindex="-1" aria-labelledby="modalDeleteCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalDeleteCustomerLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                    </h5>
                    <small class="text-white-50">Anda yakin ingin menghapus customer ini?</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-trash3 text-danger" style="font-size: 4rem;"></i>
                </div>
                <h6 class="fw-bold mb-2">Hapus Customer</h6>
                <p class="text-muted mb-0">
                    Apakah Anda yakin ingin menghapus customer<br>
                    <strong id="deleteCustomerName" class="text-danger"></strong>?
                </p>
                <input type="hidden" id="delete_customer_id">
                <div class="alert alert-warning mt-3 small">
                    <i class="bi bi-info-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">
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
    // VARIABEL GLOBAL CATEGORY ID
    // Disimpan di data-attribute <tr>,
    // diakses via $.fn.dataTable.ext.search
    // ===============================
    let selectedCategoryId = '';

    // ===============================
    // CUSTOM SEARCH FILTER
    // Harus didaftarkan SEBELUM init DataTable
    // ===============================
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex, rowData, counter) {
        if (settings.nTable.id !== 'customerTable') return true;
        if (!selectedCategoryId) return true;

        let row = $(settings.nTable).find('tbody tr').eq(dataIndex);
        let catId = row.data('category-id');

        return String(catId) === String(selectedCategoryId);
    });

    // ===============================
    // INIT DATATABLE
    // ===============================
    let table = $('#customerTable').DataTable({
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        language: {
            url: "{{ asset('js/plugins/dataTables/i18n/id.json') }}",
            search: "_INPUT_",
            searchPlaceholder: "Cari customer..."
        },
        columnDefs: [
            { targets: 0, orderable: false, searchable: false, className: 'text-center' },
            { targets: 4, orderable: false, searchable: false, className: 'text-center' }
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

    // trigger awal numbering
    table.draw();

    // ===============================
    // FILTER CATEGORY
    // ===============================
    $('#filter_category').on('change', function() {
        selectedCategoryId = $(this).val();
        table.draw();
    });


    // ===============================
    // ALERT HELPER
    // ===============================
    function showAlert(type, message) {
        $('#alertContainer').html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        $('html, body').animate({ scrollTop: 0 }, 300);
    }


    // ===============================
    // ADD CUSTOMER
    // ===============================
    $('#btnSaveCustomer').on('click', function() {
        let category = $('#customer_category_id').val();
        let name     = $('#customer_name').val().trim();

        $('#customer_category_error').text('');
        $('#customer_name_error').text('');

        let valid = true;
        if (!category) {
            $('#customer_category_error').text('Category wajib dipilih.');
            valid = false;
        }
        if (!name) {
            $('#customer_name_error').text('Nama customer wajib diisi.');
            valid = false;
        }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');

        $.post("{{ route('claim.manage-data.customers.store') }}", {
            _token: "{{ csrf_token() }}",
            category_id: category,
            name: name
        })
        .done(function() {
            showAlert('success', '<i class="bi bi-check-circle me-1"></i>Customer berhasil ditambahkan.');
            $('#modalAddCustomer').modal('hide');
            location.reload();
        })
        .fail(function(xhr) {
            let msg = xhr.responseJSON?.message ?? 'Gagal menambahkan customer.';
            showAlert('danger', msg);
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Simpan Customer');
        });
    });


    // ===============================
    // EDIT CUSTOMER – BUKA MODAL
    // ===============================
    $(document).on('click', '.btn-edit-customer', function() {
        $('#edit_customer_id').val($(this).data('customer-id'));
        $('#edit_customer_name').val($(this).data('customer-name'));
        $('#edit_customer_category_id').val($(this).data('customer-category'));
        $('#edit_customer_active').prop('checked', Boolean($(this).data('customer-active')));

        $('#edit_customer_category_error').text('');
        $('#edit_customer_name_error').text('');

        $('#modalEditCustomer').modal('show');
    });

    // ===============================
    // EDIT CUSTOMER – SIMPAN
    // ===============================
    $('#btnUpdateCustomer').on('click', function() {
        let id       = $('#edit_customer_id').val();
        let category = $('#edit_customer_category_id').val();
        let name     = $('#edit_customer_name').val().trim();

        $('#edit_customer_category_error').text('');
        $('#edit_customer_name_error').text('');

        let valid = true;
        if (!category) {
            $('#edit_customer_category_error').text('Category wajib dipilih.');
            valid = false;
        }
        if (!name) {
            $('#edit_customer_name_error').text('Nama customer wajib diisi.');
            valid = false;
        }
        if (!valid) return;

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');

        $.ajax({
            url: `/claim/manage-data/customers/${id}`,
            type: 'PUT',
            data: {
                _token: "{{ csrf_token() }}",
                category_id: category,
                name: name,
                is_active: $('#edit_customer_active').prop('checked') ? 1 : 0
            },
            success: function() {
                showAlert('success', '<i class="bi bi-check-circle me-1"></i>Customer berhasil diupdate.');
                $('#modalEditCustomer').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                let msg = xhr.responseJSON?.message ?? 'Gagal update customer.';
                showAlert('danger', msg);
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update Customer');
            }
        });
    });


    // ===============================
    // DELETE CUSTOMER – BUKA MODAL
    // ===============================
    $(document).on('click', '.btn-delete-customer', function() {
        $('#delete_customer_id').val($(this).data('customer-id'));
        $('#deleteCustomerName').text($(this).data('customer-name'));
        $('#modalDeleteCustomer').modal('show');
    });

    // ===============================
    // DELETE CUSTOMER – KONFIRMASI
    // ===============================
    $('#btnConfirmDelete').on('click', function() {
        let id  = $('#delete_customer_id').val();
        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Menghapus...');

        $.ajax({
            url: `/claim/manage-data/customers/${id}`,
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function() {
                showAlert('success', '<i class="bi bi-check-circle me-1"></i>Customer berhasil dihapus.');
                $('#modalDeleteCustomer').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                let msg = xhr.responseJSON?.message ?? 'Gagal menghapus customer.';
                showAlert('danger', msg);
                btn.prop('disabled', false).html('<i class="bi bi-trash me-1"></i>Ya, Hapus');
            }
        });
    });


    // ===============================
    // SHORTCUT: BUKA CATEGORY MODAL
    // DARI DALAM MODAL CUSTOMER
    // ===============================
    $('#btnOpenCategoryFromCustomer, #btnOpenCategoryFromEdit').on('click', function() {
        $('#new_category_name').val('');
        $('#category_error').text('');
        $('#modalAddCategory').modal('show');
    });


    // ===============================
    // SAVE CATEGORY
    // ===============================
    $('#btnSaveCategory').on('click', function() {
        let name = $('#new_category_name').val().trim().toUpperCase();
        $('#category_error').text('');

        if (!name) {
            $('#category_error').text('Nama category wajib diisi.');
            return;
        }

        let btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');

        $.post("{{ route('claim.manage-data.categories.store') }}", {
            _token: "{{ csrf_token() }}",
            name: name
        })
        .done(function() {
            showAlert('success', '<i class="bi bi-check-circle me-1"></i>Category berhasil ditambahkan.');
            $('#modalAddCategory').modal('hide');
            location.reload();
        })
        .fail(function(xhr) {
            let msg = xhr.responseJSON?.message ?? 'Gagal menambahkan category.';
            $('#category_error').text(msg);
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Simpan Category');
        });
    });

});
</script>
@endpush
@extends('layouts.app-master')

@push('stylesheets')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">

            <!-- Card -->
            <div class="card shadow-lg border-0 rounded-4">

                <!-- Header -->
                <div class="card-header bg-gradient-primary py-3 border-0 rounded-top-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0 text-white">
                                <i class="bi bi-person-plus-fill me-2"></i>Tambah Customer Baru
                            </h5>
                            <small class="text-white-50">Isi data customer di bawah ini</small>
                        </div>
                        <a href="{{ route('claim.manage-data.customers.index') }}"
                           class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2 small">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('claim.manage-data.customers.store') }}" method="POST" id="formCustomer">
                        @csrf

                        <!-- Category -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-primary">
                                <i class="bi bi-tag me-1"></i>Category
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group input-group-lg">
                                <select name="category_id"
                                        id="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="button"
                                        class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAddCategory"
                                        title="Tambah Category Baru">
                                    <i class="bi bi-plus-lg me-1"></i>Category Baru
                                </button>
                            </div>

                            @error('category_id')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror

                            @if($categories->isEmpty())
                                <div class="alert alert-info mt-2 small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Belum ada kategori. Silakan tambah kategori baru.
                                </div>
                            @endif
                        </div>

                        <!-- Nama Customer -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-primary">
                                <i class="bi bi-person me-1"></i>Nama Customer
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group input-group-lg mb-2">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-building text-primary"></i>
                                </span>
                                <input type="text"
                                       name="name"
                                       class="form-control text-uppercase @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="Contoh: TMMIN, AHM, YIMM"
                                       required
                                       autocomplete="off">
                            </div>

                            @error('name')
                                <div class="text-danger small mb-2">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @endif

                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Nama akan otomatis diubah ke UPPERCASE
                            </div>
                        </div>

                        <!-- Divider -->
                        <hr class="my-4">

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('claim.manage-data.customers.index') }}"
                               class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-x-lg me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-check-lg me-1"></i>Simpan Customer
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ========================= -->
<!-- MODAL TAMBAH CATEGORY     -->
<!-- ========================= -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-labelledby="modalAddCategoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalAddCategoryLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Category Baru
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <!-- Existing Categories -->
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

            <!-- Footer -->
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-primary btn-lg" id="btnSaveCategory">
                    <i class="bi bi-save me-1"></i>Simpan Category
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {

    // ─── Reset modal on hide ───────────────────────────────────────
    $('#modalAddCategory').on('hidden.bs.modal', function () {
        $('#new_category_name').val('').removeClass('is-invalid');
        $('#category_error').text('');
        $('#btnSaveCategory').prop('disabled', false)
            .html('<i class="bi bi-save me-1"></i>Simpan Category');
    });

    // ─── Submit category via AJAX ──────────────────────────────────
    $('#btnSaveCategory').click(function() {
        const btn = $(this);
        const name = $('#new_category_name').val().trim();

        // Validation
        if (!name) {
            $('#new_category_name').addClass('is-invalid');
            $('#category_error').text('Nama category harus diisi.');
            $('#new_category_name').focus();
            return;
        }

        $('#new_category_name').removeClass('is-invalid');
        $('#category_error').text('');

        btn.prop('disabled', true)
           .html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

        $.ajax({
            url: "{{ route('claim.manage-data.categories.store') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                name: name
            },
            success: function(response) {
                if (response.success) {
                    const newCat = response.data;

                    // Add to existing categories list
                    $('#existingCategoriesList .fst-italic').remove();
                    $('#existingCategoriesList').append(
                        `<span class="badge bg-white text-dark border border-primary-subtle px-3 py-2 shadow-sm" style="font-size:0.85rem;">
                            <i class="bi bi-check-circle text-success me-1"></i>${newCat.name}
                        </span>`
                    );

                    // Add and select in dropdown
                    $('#category_id option[value=""]').prop('selected', false);
                    $('#category_id').append(
                        `<option value="${newCat.id}" selected>${newCat.name}</option>`
                    );

                    // Show success notification
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Category "' + newCat.name + '" berhasil ditambahkan!');
                    } else {
                        alert('Category "' + newCat.name + '" berhasil ditambahkan!');
                    }

                    // Hide modal
                    setTimeout(() => {
                        $('#modalAddCategory').modal('hide');
                    }, 500);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    const msg = errors.name?.[0] ?? 'Validasi gagal.';
                    $('#new_category_name').addClass('is-invalid');
                    $('#category_error').text(msg);
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Terjadi kesalahan. Silakan coba lagi.');
                    } else {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            },
            complete: function() {
                btn.prop('disabled', false)
                   .html('<i class="bi bi-save me-1"></i>Simpan Category');
            }
        });

    });

    // ─── Enter key to submit ───────────────────────────────────────
    $('#new_category_name').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#btnSaveCategory').trigger('click');
        }
    });

    // ─── Clear error on input ───────────────────────────────────────
    $('#new_category_name').on('input', function() {
        $(this).removeClass('is-invalid');
        $('#category_error').text('');
    });

});
</script>
@endpush
@endsection

@extends('layouts.app-master')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="ibox shadow-sm">
            <div class="ibox-title">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Customer</h5>
                    <a href="{{ route('claim.manage-data.customers.index') }}" class="btn btn-default btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="ibox-content">
                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('claim.manage-data.customers.update', $customer) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $customer->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                        @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Customer <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $customer->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $customer->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktif</label>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('claim.manage-data.customers.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-dark"><i class="bi bi-save me-1"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Category -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Category Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Category</label>
                    <input type="text" id="new_category_name" class="form-control" placeholder="Contoh: OEM">
                    <div class="invalid-feedback" id="category_error"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSaveCategory">Simpan Category</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#btnSaveCategory').click(function() {
        const name = $('#new_category_name').val();
        if (!name) {
            $('#new_category_name').addClass('is-invalid');
            $('#category_error').text('Nama category harus diisi.');
            return;
        }

        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengolah...');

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
                    $('#category_id').append(`<option value="${newCat.id}" selected>${newCat.name}</option>`);
                    $('#modalAddCategory').modal('hide');
                    $('#new_category_name').val('').removeClass('is-invalid');
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                $('#btnSaveCategory').prop('disabled', false).text('Simpan Category');
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('#new_category_name').addClass('is-invalid');
                    $('#category_error').text(errors.name[0]);
                } else {
                    toastr.error('Terjadi kesalahan saat menambah category.');
                }
            },
            complete: function() {
                $('#btnSaveCategory').prop('disabled', false).text('Simpan Category');
            }
        });
    });
});
</script>
@endpush
@endsection

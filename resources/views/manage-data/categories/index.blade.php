@extends('layouts.app-master')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="ibox shadow-sm">
            <div class="ibox-title">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bi bi-tag me-2"></i>Master Category</h5>
                        <small class="text-muted">Kelola kategori customer (OEM, EXPORT, dll)</small>
                    </div>
                    <a href="{{ route('claim.manage-data.categories.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Category
                    </a>
                </div>
            </div>
            <div class="ibox-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show py-2">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show py-2">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Nama Category</th>
                                <th width="100">Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $i => $category)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('claim.manage-data.categories.edit', $category) }}" class="btn btn-xs btn-warning">
                                        <i class="bi bi-pencil">Update</i>
                                    </a>
                                    <form action="{{ route('claim.manage-data.categories.destroy', $category) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus category {{ $category->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-xs btn-danger"><i class="bi bi-trash">Delete</i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada data category.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

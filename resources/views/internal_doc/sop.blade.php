@extends('layouts.app-master')

@section('content')
<div class="row wrapper border-bottom white-bg page-heading mb-3" style="padding: 15px 20px; border-radius: 6px;">
    <div class="col-lg-10">
        <h3 class="fw-bold mb-1" style="color: #1e293b; display: flex; align-items: center;">
            <i class="fa fa-book text-primary" style="margin-right: 14px; font-size: 22px;"></i> SOP
        </h3>
        <ol class="breadcrumb" style="background: none; padding: 0; margin-bottom: 0; font-size: 12px;">
            <li class="breadcrumb-item"><a href="{{ route('home.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Internal Document</li>
            <li class="breadcrumb-item active"><strong>SOP</strong></li>
        </ol>
    </div>
</div>

<div class="card shadow-sm" style="border: 1px solid #e2e8f0; border-radius: 8px;">
    <div class="card-body text-center py-5">
        <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 72px; height: 72px; background-color: #eff6ff; color: #2563eb; font-size: 32px;">
                <i class="fa fa-file-text-o"></i>
            </span>
        </div>
        <h4 class="fw-bold text-dark mb-2">SOP</h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 500px; font-size: 13px;">
            Halaman SOP
        </p>
        <div class="d-inline-flex gap-2">
            <a href="{{ route('home.dashboard') }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">
                <i class="fa fa-arrow-left" style="margin-right: 8px;"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app-master')

@section('title', 'PFMEA KP | DASHBOARD')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>{{ __('Welcome back, :name!', ['name' => Auth::user()->name]) }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-md-4">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-primary pull-right">DFMEA</span>
                <h5>Design FMEA</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{ \App\Models\DfmeaHeader::count() }}</h1>
                <small class="text-muted">Total Dokumen DFMEA</small>
                <div class="stat-percent font-bold text-success">
                    <a href="{{ route('dfmea.index') }}" class="btn btn-primary btn-sm btn-block mt-2">
                        <i class="fa fa-list"></i> Lihat Semua DFMEA
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-info pull-right">PFMEA</span>
                <h5>Process FMEA</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{ \App\Models\PfmeaHeader::count() }}</h1>
                <small class="text-muted">Total Dokumen PFMEA</small>
                <div class="stat-percent font-bold text-success">
                    <a href="{{ route('pfmea.index') }}" class="btn btn-primary btn-sm btn-block mt-2">
                        <i class="fa fa-list"></i> Lihat Semua PFMEA
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">QCPC</span>
                <h5>Control Plan</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{ \App\Models\QcpcHeader::count() }}</h1>
                <small class="text-muted">Total Dokumen QCPC</small>
                <div class="stat-percent font-bold text-success">
                    <a href="{{ route('qcpc.index') }}" class="btn btn-primary btn-sm btn-block mt-2">
                        <i class="fa fa-list"></i> Lihat Semua QCPC
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Dashboard JS
});
</script>
@endpush

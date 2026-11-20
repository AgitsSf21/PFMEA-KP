@extends('layouts.app-master')

@section('content')

<style>
    #selectTable thead th {
        text-align: center !important;
        vertical-align: middle !important;
        background-color: #f1f5f9;
        color: #334155;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    #selectTable tbody td {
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

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">PICA Document List</h5>
        @if($canCreate ?? false)
        <a href="{{ route('claim.pica.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus mr-1"></i> Add PICA
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-3">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" id="selectTable">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th style="width: 45px;">No</th>
                            <th>Number</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Part Number</th>
                            <th>Part Name</th>
                            <th style="width: 110px;">Status Claim</th>
                            <th style="width: 140px;">Status Approval</th>
                            <th class="col-action">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($picas as $index => $pica)
                            @php
                                $appStatus = $pica->approval_status ?? 'pending';
                                    $statusStyle = match($appStatus) {
                                        'approved'      => ['bg' => '#ecfdf5', 'text' => '#065f46', 'border' => '#a7f3d0', 'label' => 'Approved', 'icon' => 'fa-check-circle'],
                                        'rejected'      => ['bg' => '#fef2f2', 'text' => '#991b1b', 'border' => '#fecaca', 'label' => 'Rejected', 'icon' => 'fa-times-circle'],
                                        'need_revision' => ['bg' => '#fff7ed', 'text' => '#c2410c', 'border' => '#ffedd5', 'label' => 'Need Revision', 'icon' => 'fa-refresh'],
                                        'in_progress'   => ['bg' => '#f0f9ff', 'text' => '#0369a1', 'border' => '#bae6fd', 'label' => 'On Progress', 'icon' => 'fa-clock-o'],
                                        default         => ['bg' => '#fffbeb', 'text' => '#92400e', 'border' => '#fde68a', 'label' => 'Waiting Approval', 'icon' => 'fa-hourglass-half']
                                    };

                                    $claimStatus = strtolower(trim($pica->status_claim ?? ''));
                                    $claimBadgeClass = match($claimStatus) {
                                        'close', 'closed' => 'background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;',
                                        'open' => 'background-color: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;',
                                        'pending' => 'background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a;',
                                        default => 'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;'
                                    };
                                @endphp
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-weight-bold text-dark">{{ $pica->nomor_pica }}</span>
                                    </td>
                                    <td class="font-weight-semibold">{{ $pica->judul_pica }}</td>
                                    <td>{{ $pica->sheet ?? '-' }}</td>
                                    <td>{{ $pica->part_number ?? '-' }}</td>
                                    <td>{{ $pica->part_name ?? '-' }}</td>
                                    <td class="text-center">
                                        @if($pica->status_claim)
                                            <span class="badge" style="{{ $claimBadgeClass }} font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                                {{ ucfirst($pica->status_claim) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 600; border-radius: 4px; background-color: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['text'] }}; border: 1px solid {{ $statusStyle['border'] }};">
                                            <i class="fa {{ $statusStyle['icon'] }} mr-1"></i>{{ $statusStyle['label'] }}
                                        </span>
                                    </td>
                                    @php
                                        $canEditDoc = ($canEditGeneral ?? false);
                                        $canExportExcelDoc = ($canExportExcelGeneral ?? false);
                                    @endphp
                                <td class="text-center col-action">
                                    <div class="action-btn-group" role="group">
                                        <a href="{{ route('claim.pica.show', $pica->id) }}" class="btn btn-sm" style="background-color: #0ea5e9; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Lihat Detail Dokumen">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        @if($canExportExcelDoc)
                                        <a href="{{ route('claim.pica.export_excel', $pica->id) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Download Dokumen Excel">
                                            <i class="fa fa-file-excel-o"></i>
                                        </a>
                                        @endif
                                        <a href="{{ route('claim.pica.export_pdf', $pica->id) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Download Dokumen PDF">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                        @if($canEditDoc)
                                        <form action="{{ route('claim.pica.destroy', $pica->id) }}" method="POST" class="d-inline"
                                               onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen PICA ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background-color: #ef4444; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;" title="Hapus Dokumen">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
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
@endsection

@push('scripts')
<script>
    $.fn.dataTable.ext.errMode = 'none';

    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#selectTable')) {
            $('#selectTable').DataTable().destroy();
        }

        var rowCount = $('#selectTable tbody tr').length;
        var firstColspan = $('#selectTable tbody tr:first td').attr('colspan');

        if (rowCount > 0 && !firstColspan) {
            $('#selectTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true
            });
        }
    });
</script>
@endpush

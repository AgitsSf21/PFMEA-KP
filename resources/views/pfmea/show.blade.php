@extends('layouts.app-master')

@section('content')
@php
    $safeFormatDate = function ($dateStr, $format = 'd M Y') {
        if (empty($dateStr)) return null;
        $cleanStr = trim((string)$dateStr);
        if (in_array(strtolower($cleanStr), ['0000-00-00', '0000-00-00 00:00:00', '-', 'n/a', 'null', '0'])) {
            return null;
        }
        try {
            if ($dateStr instanceof \DateTimeInterface) {
                return $dateStr->format($format);
            }
            return \Carbon\Carbon::parse($cleanStr)->format($format);
        } catch (\Throwable $e) {
            return $cleanStr;
        }
    };
@endphp


<!-- ================= HEADER ================= -->
<div class="card mb-4 border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
        <h5 class="fw-bold mb-0 text-primary">
            <i class="bi bi-file-earmark-text me-2"></i>PFMEA Detail
        </h5>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert" style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                <span>{{ session('success') }}</span>
                <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" onclick="this.closest('.alert').remove();" style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 px-3 shadow-sm" role="alert" style="width: fit-content; max-width: 100%; padding-right: 3rem !important; position: relative;">
                <span>{{ session('error') }}</span>
                <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" onclick="this.closest('.alert').remove();" style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); padding: 0; margin: 0; font-size: 1.25rem; opacity: 0.65; cursor: pointer; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="row g-4">

            <!-- LEFT -->
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Company Name</span>
                    <div class="detail-value">{{ $doc->company_name ?: '-' }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Plant Location</span>
                    <div class="detail-value">{{ $doc->plant_location ?: '-' }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Customer Name</span>
                    <div class="detail-value">{{ $doc->customer_name ?: '-' }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Model Year / Platform</span>
                    <div class="detail-value">{{ $doc->model_year ?: '-' }}</div>
                </div>
            </div>

            <!-- MIDDLE -->
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Subject</span>
                    <div class="detail-value">{{ $doc->subject ?: '-' }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">PFMEA Start Date</span>
                    <div class="detail-value">{{ $safeFormatDate($doc->pfmea_start) ?: ($doc->pfmea_start ?: '-') }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Cross Functional Team</span>
                    <div class="detail-value">
                        @php
                            $cftDepts = $doc->cft_depts;
                        @endphp
                        @if(!empty($cftDepts))
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($cftDepts as $dept)
                                    <span class="badge" style="background-color: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                        {{ $dept }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            {{ $doc->cross_functional ?: '-' }}
                        @endif
                    </div>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">PFMEA ID Number</span>
                    <div class="detail-value">{{ $doc->pfmea_number ?: '-' }}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Process Responsibility</span>
                    <div class="detail-value">{{ $doc->process_responsibility ?: '-'}}</div>
                </div>

                <div class="detail-item mt-3">
                    <span class="detail-label">Confidentiality Level</span>
                    <div class="detail-value border-0 bg-transparent p-0 mt-1">
                        @if($doc->confidentiality_level)
                            <span class="badge bg-secondary text-white rounded-pill px-3 py-2">{{ $doc->confidentiality_level }}</span>
                        @else
                            -
                        @endif
                    </div>
                </div>

                @if($doc->dfmeaHeader)
                    <div class="detail-item mt-3">
                        <span class="detail-label">Terkait Dokumen DFMEA</span>
                        <div class="detail-value mt-1">
                            <a href="{{ route('dfmea.show', $doc->dfmeaHeader->id) }}" class="badge bg-primary text-white text-decoration-none px-3 py-2" target="_blank">
                                <i class="bi bi-file-earmark-text me-1"></i> {{ $doc->dfmeaHeader->document_number }} ({{ $doc->dfmeaHeader->customer_name }})
                            </a>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

@php
    $authUser = auth()->user();
    $isAdmin = !empty($authUser) && ($authUser->hasRole('admin') || $authUser->hasRole('Admin') || in_array($authUser->username, ['ajisatu', 'admin'], true));
    $isApproverOfDoc = false;
    if (!empty($authUser) && !empty($doc->pfmeaApprovals)) {
        $isApproverOfDoc = $doc->pfmeaApprovals->contains(fn($a) => (int)$a->user_id === (int)$authUser->id);
    }

    $canManage = $canManage ?? \App\Http\Controllers\Pfmea\PfmeaController::canUserManagePfmea($authUser, false, $doc);
    $canManageRevision = (!$isApproverOfDoc || $isAdmin) && $authUser && (
        $isAdmin ||
        $doc->created_by == $authUser->id ||
        $authUser->hasRole('request_pfmea') ||
        (empty($doc->created_by) && (in_array($authUser->username, ['pembuat_pfmea', 'hadiid.p'], true) || str_contains(strtolower($authUser->name ?? ''), 'fajar') || str_contains(strtolower($authUser->name ?? ''), 'hadiid')))
    );
    $isUnderRevision = $doc->isUnderRevision();
    $isCreator = $authUser && ($doc->created_by == $authUser->id);
    $isPortalCreator = (!$isApproverOfDoc || $isAdmin) && ($canManageRevision || \App\Http\Controllers\Pfmea\PfmeaController::canUserExportExcel($authUser, $doc) || $isCreator);
    $isFullApproved = ($doc->approval_status === 'approved') || (bool)($doc->is_completed ?? false);
    $canDownloadUnapprovedPdf = !empty($authUser) && $authUser->canDownloadUnapprovedPdf($isPortalCreator, $isApproverOfDoc);
@endphp

<!-- REVISION HISTORY & CHECKLIST SECTION -->
<div class="card mb-4 border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom pt-3 pb-2 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark">Riwayat & Status Catatan Revisi Dokumen</h6>
        <div class="d-flex align-items-center">
            <span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 11px;">
                Total Revisi: {{ $doc->revisionHistories && $doc->revisionHistories->count() > 0 ? $doc->revisionHistories->count() : 1 }}
            </span>
            @if($canManageRevision)
                <button type="button" class="btn btn-sm btn-outline-primary ml-3 py-1 px-2" style="font-size: 11px; font-weight: 600; margin-left: 14px !important;" data-toggle="modal" data-target="#addPfmeaRevModal" data-bs-toggle="modal" data-bs-target="#addPfmeaRevModal">
                    <i class="fa fa-plus mr-1 me-1"></i> Tambah Revisi
                </button>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0" style="font-size: 13px;">
                <thead style="background-color: #f8fafc;">
                    <tr class="text-secondary align-middle" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th class="text-center" style="width: 45px;">No</th>
                        <th class="text-center" style="width: 100px;">Revision</th>
                        <th class="text-center" style="width: 150px;">Kategori Revisi</th>
                        <th class="text-center" style="width: 120px;">Tanggal</th>
                        <th>Uraian</th>
                        <th style="width: 180px;">PIC / Engineer</th>
                        <th class="text-center" style="width: 130px;">Status Proses</th>
                        <th class="text-center" style="width: 130px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doc->revisionHistories as $revIdx => $revItem)
                        @php
                            $itemIsNoRev = empty($revItem->revision) || in_array(strtolower(trim($revItem->revision)), ['no rev', 'none', '-', '0', '00']);
                            $rLabel = $itemIsNoRev ? 'No Rev' : (str_starts_with(strtolower($revItem->revision), 'rev') ? $revItem->revision : 'Rev. ' . str_pad($revItem->revision, 2, '0', STR_PAD_LEFT));
                            if ($itemIsNoRev) {
                                $rBadgeStyle = 'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 600;';
                            } elseif ($revItem->is_processed) {
                                $rBadgeStyle = 'background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700;';
                            } else {
                                $rBadgeStyle = 'background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-weight: 700;';
                            }

                            $catStr = strtolower($revItem->revision_category ?? 'new');
                            if (str_contains($catStr, 'problem')) {
                                $catBadge = 'background-color: #fff1f2; color: #e11d48; border: 1px solid #ffe4e6;';
                                $catLabel = 'Problem Internal';
                            } elseif (str_contains($catStr, 'request') || str_contains($catStr, 'internal') || str_contains($catStr, 'ecr')) {
                                $catBadge = 'background-color: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;';
                                $catLabel = 'ECR (Internal)';
                            } elseif (str_contains($catStr, 'instruction') || str_contains($catStr, 'costumer') || str_contains($catStr, 'customer') || str_contains($catStr, 'eci')) {
                                $catBadge = 'background-color: #f0fdf4; color: #15803d; border: 1px solid #dcfce7;';
                                $catLabel = 'ECI (Customer)';
                            } else {
                                $catBadge = 'background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe;';
                                $catLabel = 'New Release';
                            }
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-bold">{{ $revIdx + 1 }}</td>
                            <td class="text-center">
                                <span class="badge" style="{{ $rBadgeStyle }} font-size: 12px; padding: 4px 8px; border-radius: 4px;">
                                    {{ $rLabel }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="{{ $catBadge }} font-size: 11px; padding: 4px 8px; border-radius: 4px;" title="{{ $revItem->revision_category }}">
                                    {{ $catLabel }}
                                </span>
                            </td>
                            <td class="text-center text-muted">
                                {{ $safeFormatDate($revItem->revision_date) ?: '-' }}
                            </td>
                            <td>
                                <span class="text-dark">{{ $revItem->description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial process release') }}</span>
                            </td>
                            <td>
                                <span class="text-dark">{{ $revItem->engineer ?: ($doc->process_responsibility ?: '-') }}</span>
                            </td>
                            <td class="text-center">
                                @if($revItem->is_processed)
                                    <span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 5px 9px; font-size: 11px; border-radius: 5px;">
                                        <i class="fa fa-check-square me-1"></i> Processed
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 5px 9px; font-size: 11px; border-radius: 5px;">
                                        <i class="fa fa-clock-o me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center flex-wrap justify-content-center" style="gap: 4px;">
                                    {{-- Download Buttons per Revision --}}
                                    @if(\App\Http\Controllers\Pfmea\PfmeaController::canUserExportExcel($authUser, $doc))
                                        <a href="{{ route('pfmea.export_excel', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download Excel untuk revisi {{ $rLabel }}">
                                            <i class="fa fa-file-excel-o"></i>
                                        </a>
                                    @endif

                                    @if(($revItem->is_processed && $isFullApproved) || $canDownloadUnapprovedPdf)
                                        <a href="{{ route('pfmea.export_pdf', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download PDF untuk revisi {{ $rLabel }}">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm" disabled style="background-color: #cbd5e1; color: #64748b; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: not-allowed; opacity: 0.7;" title="{{ !$isFullApproved ? 'PDF belum dapat diunduh reviewer karena dokumen belum full approved' : 'Revisi ini sedang dalam pengerjaan' }}">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </button>
                                    @endif

                                    {{-- Action Buttons --}}
                                    @if($canManageRevision && !$revItem->is_processed)
                                        @if(!empty($revItem->header_snapshot['awaiting_data_save']))
                                            <button type="button"
                                                    class="btn btn-sm btn-secondary"
                                                    style="font-size: 11px; padding: 3px 7px !important; border-radius: 4px; opacity: 0.65; cursor: not-allowed;"
                                                    onclick="alertPendingRevisionSave('{{ $rLabel }}')"
                                                    title="Harus edit dan klik Save Data terlebih dahulu sebelum ceklis revisi">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('pfmea.toggle_revision', $revItem->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  data-confirm-title="Konfirmasi Finalisasi Revisi"
                                                  data-confirm="Tandai revisi {{ $rLabel }} sudah selesai diproses (Processed)? Status revisi akan dikunci setelah dikonfirmasi."
                                                  data-confirm-ok='<i class="fa fa-check"></i> Ya, Tandai Selesai'>
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" style="font-size: 11px; padding: 3px 7px !important; border-radius: 4px;" title="Klik untuk menandai sudah selesai diproses (Ceklis)">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        @php
                            $itemIsNoRev = empty($doc->revision) || in_array(strtolower(trim($doc->revision)), ['no rev', 'none', '-', '0', '00']);
                            $rLabel = $itemIsNoRev ? 'No Rev' : (str_starts_with(strtolower($doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad($doc->revision, 2, '0', STR_PAD_LEFT));
                            $rBadgeStyle = $itemIsNoRev
                                ? 'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 600;'
                                : 'background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700;';

                            $catStr = strtolower($doc->revision_category ?? 'new');
                            if (str_contains($catStr, 'problem')) {
                                $catBadge = 'background-color: #fff1f2; color: #e11d48; border: 1px solid #ffe4e6;';
                                $catLabel = 'Problem Internal';
                            } elseif (str_contains($catStr, 'request') || str_contains($catStr, 'internal') || str_contains($catStr, 'ecr')) {
                                $catBadge = 'background-color: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;';
                                $catLabel = 'ECR (Internal)';
                            } elseif (str_contains($catStr, 'instruction') || str_contains($catStr, 'costumer') || str_contains($catStr, 'customer') || str_contains($catStr, 'eci')) {
                                $catBadge = 'background-color: #f0fdf4; color: #15803d; border: 1px solid #dcfce7;';
                                $catLabel = 'ECI (Customer)';
                            } else {
                                $catBadge = 'background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe;';
                                $catLabel = 'New Release';
                            }
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-bold">1</td>
                            <td class="text-center">
                                <span class="badge" style="{{ $rBadgeStyle }} font-size: 12px; padding: 4px 8px; border-radius: 4px;">
                                    {{ $rLabel }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="{{ $catBadge }} font-size: 11px; padding: 4px 8px; border-radius: 4px;" title="{{ $doc->revision_category }}">
                                    {{ $catLabel }}
                                </span>
                            </td>
                            <td class="text-center text-muted">
                                {{ $safeFormatDate($doc->pfmea_revision) ?: ($safeFormatDate($doc->pfmea_start) ?: date('d M Y')) }}
                            </td>
                            <td>
                                <span class="text-dark">{{ $doc->revision_description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial process release') }}</span>
                            </td>
                            <td>
                                <span class="text-dark">{{ $doc->process_responsibility ?: '-' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 5px 9px; font-size: 11px; border-radius: 5px;">
                                    <i class="fa fa-check-circle me-1"></i> {{ $itemIsNoRev ? 'Original (Active)' : 'Processed' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center flex-wrap justify-content-center" style="gap: 4px;">
                                    @if(\App\Http\Controllers\Pfmea\PfmeaController::canUserExportExcel($authUser, $doc))
                                        <a href="{{ route('pfmea.export_excel', $doc->id) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen Excel">
                                            <i class="fa fa-file-excel-o me-1"></i> Excel
                                        </a>
                                    @endif
                                    @if(!$isFullApproved && !$canDownloadUnapprovedPdf)
                                        <button type="button" class="btn btn-sm" disabled style="background-color: #cbd5e1; color: #64748b; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px; cursor: not-allowed; opacity: 0.7;" title="PDF belum dapat diunduh reviewer karena dokumen belum full approved">
                                            <i class="fa fa-file-pdf-o me-1"></i> PDF
                                        </button>
                                    @else
                                        <a href="{{ route('pfmea.export_pdf', $doc->id) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen PDF">
                                            <i class="fa fa-file-pdf-o me-1"></i> PDF
                                        </a>
                                    @endif
                                    @if($canManageRevision)
                                        <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size: 10.5px; padding: 2px 6px !important; font-weight: 600; border-radius: 4px;" data-toggle="modal" data-target="#addPfmeaRevModal" data-bs-toggle="modal" data-bs-target="#addPfmeaRevModal" title="Edit rincian catatan revisi">
                                            <i class="fa fa-pencil mr-1 me-1"></i> Edit
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH REVISI PFMEA BARU -->
<div class="modal fade text-start" id="addPfmeaRevModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('pfmea.revision.store') }}" method="POST" id="formAddPfmeaRev">
                @csrf
                <input type="hidden" name="pfmea_header_id" value="{{ $doc->id }}">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="fa fa-plus-circle me-2"></i>Tambah Catatan Revisi PFMEA Baru</h6>
                    <button type="button" class="close btn-close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                                <select name="revision" id="selectPfmeaRevision" class="form-control form-select" required>
                                    @php
                                        $existingRevsPf = ($doc->revisionHistories && $doc->revisionHistories->count() > 0) 
                                            ? $doc->revisionHistories->pluck('revision')->map(fn($r) => \App\Services\Revision\DocumentRevisionService::normalizeRevisionString($r))->toArray() 
                                            : [];
                                        $hasExistingHistoriesPf = !empty($existingRevsPf);
                                        $hasNoRevPf = in_array('No Rev', $existingRevsPf, true);
                                        
                                        $nextNumPf = 1;
                                        while (in_array('Rev. ' . str_pad((string)$nextNumPf, 2, '0', STR_PAD_LEFT), $existingRevsPf, true)) {
                                            $nextNumPf++;
                                        }
                                        $nextRevPfSuggested = 'Rev. ' . str_pad((string)$nextNumPf, 2, '0', STR_PAD_LEFT);
                                    @endphp
                                    @if(!$hasExistingHistoriesPf && !$hasNoRevPf)
                                        <option value="No Rev" selected>No Rev (Original Release)</option>
                                        <option value="{{ $nextRevPfSuggested }}">{{ $nextRevPfSuggested }}</option>
                                    @else
                                        <option value="{{ $nextRevPfSuggested }}" selected>{{ $nextRevPfSuggested }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kategori Perubahan Revisi <span class="text-danger">*</span></label>
                                <select name="revision_category" id="selectPfmeaCategory" class="form-control form-select" required>
                                    @if(!$hasExistingHistoriesPf)
                                        <option value="new" selected>New (Rilis Baru / Awal)</option>
                                    @endif
                                    <option value="Engineering change request (internal)" {{ $hasExistingHistoriesPf ? 'selected' : '' }}>Engineering Change Request (Internal)</option>
                                    <option value="Engineering Change Instruction (costumer)">Engineering Change Instruction (Customer)</option>
                                    <option value="Problem Internal">Problem Internal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal Revisi <span class="text-danger">*</span></label>
                                <input type="date" name="revision_date" class="form-control" required value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">PIC / Engineer</label>
                                @php $pfmeaRevEngineer = $doc->process_responsibility ?: (auth()->user()->name ?? ''); @endphp
                                <input type="hidden" name="engineer" value="{{ $pfmeaRevEngineer }}">
                                <input type="text" class="form-control" value="{{ $pfmeaRevEngineer }}" disabled aria-readonly="true" style="background-color: #f1f5f9; color: #475569; opacity: 1; pointer-events: none; user-select: none; caret-color: transparent;">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-semibold">Uraian / Catatan Perubahan Revisi</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Penambahan kontrol stempel tanggal..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold" id="btnSubmitPfmeaRev"><i class="fa fa-save me-1"></i> Simpan Revisi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TARIK BARIS DFMEA -->
<div class="modal fade text-start" id="importDfmeaRowsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('pfmea.import_dfmea_rows', $doc->id) }}" method="POST" id="formImportDfmeaRows">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="fa fa-refresh me-2"></i>Tarik / Sinkronkan Baris dari Dokumen DFMEA</h6>
                    <button type="button" class="close btn-close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3 align-items-center">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Pilih Dokumen DFMEA Asal <span class="text-danger">*</span></label>
                            <select name="dfmea_header_id" id="modal_select_dfmea" class="form-select form-control" onchange="loadDfmeaModalRows(this.value)">
                                <option value="">-- Pilih Dokumen DFMEA --</option>
                                @if(isset($dfmeaDocuments) && count($dfmeaDocuments) > 0)
                                    @foreach($dfmeaDocuments as $df)
                                        <option value="{{ $df->id }}" {{ (isset($doc->dfmea_header_id) && $doc->dfmea_header_id == $df->id) ? 'selected' : '' }}>
                                            {{ $df->document_number }} - {{ $df->customer_name }} ({{ $df->part_name ?: $df->model }}) [{{ $df->details->count() }} Baris]
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-5 d-flex align-items-end pt-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAllDfmeaRows" onchange="toggleSelectAllDfmea(this)" checked disabled>
                                <label class="form-check-label fw-semibold" for="checkAllDfmeaRows">
                                    Pilih Semua Baris
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Container Tabel Preview DFMEA Details -->
                    <div id="dfmea_modal_loading" class="text-center py-4 d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Memuat data...</span>
                        </div>
                        <p class="text-muted mt-2 mb-0 small">Memuat baris DFMEA...</p>
                    </div>

                    <div id="dfmea_modal_table_wrapper" class="table-responsive border rounded" style="max-height: 400px; display: none;">
                        <table class="table table-bordered table-hover table-sm align-middle text-center mb-0" style="font-size: 12px;">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="width: 40px;">Pilih</th>
                                    <th>#</th>
                                    <th>Item / Function</th>
                                    <th>Requirement</th>
                                    <th>Failure Mode</th>
                                    <th>Potential Effect</th>
                                    <th style="width: 45px;">S</th>
                                    <th>Failure Cause</th>
                                    <th style="width: 45px;">O</th>
                                    <th style="width: 45px;">D</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="dfmea_modal_tbody">
                            </tbody>
                        </table>
                    </div>
                    <div id="dfmea_modal_empty_msg" class="text-center py-4 text-muted small">
                        <i class="bi bi-arrow-up-circle fs-4 d-block mb-1"></i>
                        Silakan pilih dokumen DFMEA di atas untuk melihat dan memilih baris yang ingin disinkronkan.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold" id="btn_submit_dfmea_import" disabled>
                        <i class="fa fa-download me-1"></i> Sinkronkan Baris Terpilih ke PFMEA
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($isPortalCreator && !$canEditRow)
    <div class="alert alert-light border shadow-sm d-flex align-items-center mb-3 py-2 px-3" style="border-left: 4px solid #0284c7 !important; border-radius: 8px;">
        <div class="d-flex align-items-center">
            <i class="fa fa-lock text-primary me-2 fs-5" style="margin-right: 10px;"></i>
            <div>
                <strong class="text-dark d-block" style="font-size: 13px;">Tabel Terkunci (Read-Only)</strong>
                <span class="text-muted" style="font-size: 12px;">Untuk mengubah isi data tabel, menambah baris, atau mengimpor Excel, silakan tambahkan revisi pada riwayat revisi terlebih dahulu.</span>
            </div>
        </div>
    </div>
@elseif($canEditRow)
    <div class="alert alert-light border shadow-sm d-flex align-items-center justify-content-between mb-3 py-2 px-3" style="border-left: 4px solid #10b981 !important; border-radius: 8px;">
        <div class="d-flex align-items-center">
            <i class="fa fa-pencil text-success me-2 fs-5" style="margin-right: 10px;"></i>
            <div>
                <strong class="text-dark d-block" style="font-size: 13px;">Mode Revisi Aktif ({{ $doc->revision ?: 'Revisi' }})</strong>
                <span class="text-muted" style="font-size: 12px;">Tabel terbuka untuk diedit / diimpor. Klik <strong>Save Data</strong> di pojok kanan bawah tabel setelah selesai, lalu klik tombol <strong>Ceklis</strong> pada tabel riwayat revisi jika proses revisi telah final.</span>
            </div>
        </div>
    </div>
@endif

<form id="fmea-form" action="{{ route('pfmea.update_table', $doc->id) }}" method="POST">
    @csrf
    <input type="hidden" name="replace_all_details" id="replace_all_details" value="0">
    <input type="hidden" name="table_data_json" id="table_data_json">

    <div class="card mb-4 border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-primary">
                <i class="bi bi-table me-2"></i>PFMEA Analysis Data
            </h5>
            <div class="d-flex align-items-center" style="gap: 8px;">
                @if(\App\Http\Controllers\Pfmea\PfmeaController::canUserExportExcel(auth()->user(), $doc))
                <a href="{{ route('pfmea.export_excel', $doc->id) }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" title="Export Dokumen ke Excel" style="border-radius: 6px;">
                    <i class="fa fa-file-excel-o m-r-xs"></i> Export Excel
                </a>
                @endif
                @if((!$isFullApproved || $isUnderRevision) && !$canDownloadUnapprovedPdf)
                <button type="button" class="btn btn-sm d-inline-flex align-items-center" disabled style="background-color: #cbd5e1; color: #64748b; border: 1px solid #94a3b8; border-radius: 6px; cursor: not-allowed; opacity: 0.7;" title="{{ !$isFullApproved ? 'PDF belum dapat diunduh reviewer karena dokumen belum full approved' : 'Dokumen sedang dalam tahap revisi' }}">
                    <i class="fa fa-file-pdf-o m-r-xs"></i> Export PDF
                </button>
                @else
                <a href="{{ route('pfmea.export_pdf', $doc->id) }}" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" title="Export Dokumen ke PDF" style="border-radius: 6px;">
                    <i class="fa fa-file-pdf-o m-r-xs"></i> Export PDF
                </a>
                @endif
                @if($canEditRow)
                    <button type="button" id="btnBatchDeletePfmeaShow" class="btn btn-sm btn-danger d-none align-items-center" onclick="batchDeletePfmeaShowRows()" title="Hapus baris yang dipilih">
                        <i class="fa fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCountPfmeaShow">0</span>)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" data-toggle="modal" data-target="#importPfmeaExcelModal" data-bs-toggle="modal" data-bs-target="#importPfmeaExcelModal" style="border-radius: 6px;">
                        <i class="fa fa-file-excel-o m-r-xs"></i> Import Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center" onclick="addFmeaRow()" style="border-radius: 6px;"><i class="bi bi-plus-circle m-r-xs"></i> Add Row</button>
                @endif
            </div>
        </div>

        <div class="card-body p-0 pb-3">
            <div class="table-scroll px-3">
                <table class="table table-bordered table-hover table-sm align-middle text-center fmea-table m-0">
                    <thead class="table-light">
                        <tr>
                            @if($canEditRow)
                                <th rowspan="2" class="align-middle bg-light text-muted" style="width: 105px;">
                                    <div class="d-flex flex-column align-items-center justify-content-center" style="gap: 2px;">
                                        <div class="d-flex align-items-center" style="gap: 4px;">
                                            <input type="checkbox" id="checkAllPfmeaShow" class="form-check-input select-all-checkbox m-0" onchange="toggleSelectAllPfmeaShow(this)" title="Pilih Semua Baris" style="cursor: pointer; width: 15px; height: 15px;">
                                            <span style="font-size: 10px; font-weight: 600; color: #64748b;">No</span>
                                        </div>
                                        <span style="font-size: 9.5px; color: #94a3b8; font-weight: 500;">Action</span>
                                    </div>
                                </th>
                            @else
                                <th rowspan="2" class="align-middle bg-light text-muted" style="width: 45px;">No</th>
                            @endif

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
                            <th class="vertical-text" style="min-width: 45px;">Severity (S)</th>
                            <th class="vertical-text" style="min-width: 45px;">Occurrence (O)</th>
                            <th class="vertical-text" style="min-width: 45px;">Detection (D)</th>
                            <th class="vertical-text" style="min-width: 55px;">Sp Prod</th>
                            <th class="vertical-text" style="min-width: 75px;">PFMEA AP Opt</th>
                            <th style="min-width: 160px;">Remarks</th>
                        </tr>
                    </thead>

                    <tbody id="fmea-tbody">
                        {{-- DATA EXISTING --}}
                        @forelse($doc->processes as $i => $process)
                            @php
                                $failure = $doc->failures[$i] ?? null;
                            @endphp
                            <tr class="existing-row" id="pfmea-row-{{ $process->id }}">
                                @if($canEditRow)
                                    <td class="text-center align-middle" style="width: 105px;">
                                        <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                                            <input type="checkbox" class="form-check-input pfmea-show-row-cb m-0" data-process-id="{{ $process->id }}" data-is-existing="true" onchange="updateBatchDeleteBtnPfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                                            <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">{{ $i + 1 }}</span>
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center btn-edit-cell" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                        </div>
                                    </td>
                                @else
                                    <td class="text-center align-middle">
                                        <span class="badge bg-secondary-subtle text-dark border px-2 py-1" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">{{ $i + 1 }}</span>
                                    </td>
                                @endif

                                <!-- Structure Analysis -->
                                <td>
                                    <span class="cell-text">{{ $process->process_item ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][process_item]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->process_item }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $process->process_step ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][process_step]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->process_step }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $process->process_work ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][process_work]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->process_work }}</textarea>
                                </td>

                                <!-- Function Analysis -->
                                <td>
                                    <span class="cell-text">{{ $process->function_of_process ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][function_of_process]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->function_of_process }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $process->function_of_product ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][function_of_product]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->function_of_product }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $process->function_of_work ?? '-' }}</span>
                                    <textarea name="existing_processes[{{ $process->id }}][function_of_work]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $process->function_of_work }}</textarea>
                                </td>

                                <!-- Failure Analysis -->
                                <td>
                                    <span class="cell-text">{{ $failure?->failure_mode ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][failure_mode]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->failure_mode }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->failure_effect ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][failure_effect]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->failure_effect }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge {{ ($failure?->severity ?? 0) >= 8 ? 'bg-danger' : (($failure?->severity ?? 0) >= 5 ? 'bg-warning' : 'bg-success') }} bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->severity ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][severity]" value="{{ $failure?->severity }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>

                                <!-- Risk Analysis -->
                                <td>
                                    <span class="cell-text">{{ $failure?->failure_cause ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][failure_cause]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->failure_cause }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->current_prevention ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][current_prevention]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->current_prevention }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge {{ ($failure?->occurrence ?? 0) >= 8 ? 'bg-danger' : (($failure?->occurrence ?? 0) >= 5 ? 'bg-warning' : 'bg-success') }} bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->occurrence ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][occurrence]" value="{{ $failure?->occurrence }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->current_detection ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][current_detection]" value="{{ $failure?->current_detection }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge {{ ($failure?->detection ?? 0) >= 8 ? 'bg-danger' : (($failure?->detection ?? 0) >= 5 ? 'bg-warning' : 'bg-success') }} bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->detection ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][detection]" value="{{ $failure?->detection }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>
                                <td>
                                    <span class="cell-text fw-bold text-primary">{{ $failure?->pfmea_ap ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][pfmea_ap]" value="{{ $failure?->pfmea_ap }}" class="form-control form-control-sm cell-input d-none" maxlength="1">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->special_characteristics ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][special_characteristics]" value="{{ $failure?->special_characteristics }}" class="form-control form-control-sm cell-input d-none" maxlength="1">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->pfmea_rank ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][pfmea_rank]" value="{{ $failure?->pfmea_rank }}" class="form-control form-control-sm cell-input d-none" maxlength="1">
                                </td>

                                <!-- Optimization -->
                                <td>
                                    <span class="cell-text">{{ $failure?->prevention_action ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][prevention_action]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->prevention_action }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->detection_action ?? '-' }}</span>
                                    <textarea name="existing_failures[{{ $process->id }}][detection_action]" class="form-control form-control-sm cell-input d-none auto-wrap" rows="1">{{ $failure?->detection_action }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge bg-light text-dark border">{{ $failure?->responsible_person ?? '-' }}</span></span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][responsible_person]" value="{{ $failure?->responsible_person }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->target_completion ?? '-' }}</span>
                                    <input type="date" name="existing_failures[{{ $process->id }}][target_completion]" value="{{ $failure?->target_completion }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">
                                        @if(!empty($failure?->status))
                                            <span class="badge {{ strtolower($failure->status) == 'closed' ? 'bg-success' : (strtolower($failure->status) == 'in progress' ? 'bg-warning text-dark' : 'bg-secondary') }} rounded-pill px-2">
                                                {{ $failure->status }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][status]" value="{{ $failure?->status }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->action_taken ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][action_taken]" value="{{ $failure?->action_taken }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->completion_date ?? '-' }}</span>
                                    <input type="date" name="existing_failures[{{ $process->id }}][completion_date]" value="{{ $failure?->completion_date }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge bg-secondary bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->new_severity ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][new_severity]" value="{{ $failure?->new_severity }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge bg-secondary bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->new_occurrence ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][new_occurrence]" value="{{ $failure?->new_occurrence }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>
                                <td>
                                    <span class="cell-text"><span class="badge bg-secondary bg-opacity-10 text-dark rounded-circle p-2 border">{{ $failure?->new_detection ?? '-' }}</span></span>
                                    <input type="number" name="existing_failures[{{ $process->id }}][new_detection]" value="{{ $failure?->new_detection }}" class="form-control form-control-sm cell-input d-none" min="0" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->sp_product ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][sp_product]" value="{{ $failure?->sp_product }}" class="form-control form-control-sm cell-input d-none" maxlength="1">
                                </td>
                                <td>
                                    <span class="cell-text fw-bold text-primary">{{ $failure?->pfmea_ap_optimization ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][pfmea_ap_optimization]" value="{{ $failure?->pfmea_ap_optimization }}" class="form-control form-control-sm cell-input d-none" maxlength="1">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $failure?->remark ?? '-' }}</span>
                                    <input type="text" name="existing_failures[{{ $process->id }}][remark]" value="{{ $failure?->remark }}" class="form-control form-control-sm cell-input d-none">
                                </td>
                            </tr>
                        @empty
                            <tr id="no-data-row">
                                <td colspan="33" class="text-muted py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <i class="bi bi-inbox text-secondary opacity-50 mb-3" style="font-size: 3rem;"></i>
                                        <span class="fs-6">No FMEA data available.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($canEditRow)
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap" id="tableActionFooter" style="gap: 10px;">
                <div class="small text-muted">
                    <i class="fa fa-info-circle me-1 text-primary"></i>
                    Klik tombol <strong>Edit</strong> pada baris untuk mengubah data tabel, atau tombol <strong>Add Row</strong> / <strong>Import Excel</strong> untuk menambah data baru.
                </div>
                <div class="d-flex align-items-center flex-wrap ms-auto" style="gap: 10px;">
                    <button type="button" id="btnCancelEditBottom" onclick="cancelTableEdit()" class="btn btn-outline-secondary px-4 py-2 fw-semibold d-none">
                        <i class="bi bi-x-circle me-1"></i> Batal Edit
                    </button>
                    <button type="button" id="btnSaveDataBottom" onclick="submitPfmeaShowTable()" class="btn btn-success px-4 py-2 fw-semibold shadow-sm d-none">
                        <i class="bi bi-save me-1"></i> Save Data
                    </button>
                </div>
            </div>
        @endif
    </div>
</form>

    {{-- ========================= --}}
    {{-- SECTION MASTER APPROVAL PFMEA --}}
    {{-- ========================= --}}
            @php
                use Illuminate\Support\Facades\Auth;
                $pfmeaApprovals = $doc->pfmeaApprovals()->with(['user', 'master'])->get();
                $approvalStatus = $doc->approval_status ?? 'pending';
                $canApproveNow  = $doc->canUserApproveNow(Auth::user());

                $statusColors = [
                    'pending'     => 'secondary',
                    'in_progress' => 'warning',
                    'approved'    => 'success',
                    'rejected'    => 'danger',
                ];
                $statusLabels = [
                    'pending'     => 'Pending',
                    'in_progress' => 'On Progress',
                    'approved'    => 'Fully Approved',
                    'rejected'    => 'Rejected',
                ];

                // Kelompokkan berdasarkan step
                $step1   = $pfmeaApprovals->where('step', 1)->first();
                $step2   = $pfmeaApprovals->where('step', 2)->values();
                $step3   = $pfmeaApprovals->where('step', 3)->first();
                $allStep2Approved = $step2->count() > 0 && $step2->every(fn($a) => ($a?->status ?? '') === 'approved');

                // Cari pending record user saat ini untuk menampilkan tombol
                $myPendingApproval = $pfmeaApprovals->where('user_id', Auth::id())->where('status', 'pending')->first();
            @endphp

            <div class="card mb-4 shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-dark fs-6">Approval Progress</h6>
                </div>
                <div class="card-body p-4">

                    {{-- HORIZONTAL STEPPER PROGRESS BAR (Change Request Style) --}}
                    <div class="cr-stepper-wrapper mb-4">
                        <div class="cr-stepper-bar">
                            @foreach($pfmeaApprovals->filter()->sortBy('step') as $apv)
                                @if(!$apv) @continue @endif
                                @php
                                    $apvStatus     = $apv->status ?? 'pending';
                                    $isApvApproved = $apvStatus === 'approved';
                                    $isApvRejected = $apvStatus === 'rejected';
                                    $isApvPending  = $apvStatus === 'pending';
                                    
                                    $roleName = $apv->dynamic_step_title;
                                @endphp
                                
                                <div class="cr-step-item">
                                    {{-- Header Indicator Bar --}}
                                    @if($isApvApproved)
                                        <div class="cr-step-header cr-step-header--approved">
                                            <i class="fa fa-check"></i>
                                        </div>
                                    @elseif($isApvRejected)
                                        <div class="cr-step-header cr-step-header--rejected">
                                            <i class="fa fa-times"></i>
                                        </div>
                                    @else
                                        <div class="cr-step-header cr-step-header--waiting">
                                            <i class="fa fa-hourglass-half text-muted"></i>
                                        </div>
                                    @endif

                                    {{-- Step Meta Details --}}
                                    <div class="cr-step-body">
                                        <div class="cr-step-role">{{ $roleName }}</div>
                                        <div class="cr-step-time">
                                            {{ $safeFormatDate($apv->acted_at, 'd M Y H:i') ?: '-' }}
                                        </div>
                                        <div class="cr-step-by">
                                            By: {{ $apv->user->name ?? '-' }}
                                        </div>
                                        <div class="cr-step-status cr-step-status--{{ $apvStatus }}">
                                            @if($isApvApproved)
                                                Approved
                                            @elseif($isApvRejected)
                                                Rejected
                                            @else
                                                Waiting
                                            @endif
                                        </div>
                                        @if(!empty($apv->notes))
                                            <div class="cr-step-notes">"{{ $apv->notes }}"</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ACTION BUTTONS BAR (Change Request Style) --}}
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top flex-wrap" style="gap: 10px;">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                            @if($canApproveNow && $myPendingApproval)
                                <button type="button" class="btn btn-success px-4 py-2 fw-semibold" onclick="openPfmeaApprove({{ $doc->id }})">
                                    <i class="fa fa-check me-1"></i> Approve
                                </button>
                                <button type="button" class="btn btn-danger px-4 py-2 fw-semibold" onclick="openPfmeaReject({{ $doc->id }})">
                                    <i class="fa fa-times me-1"></i> Reject
                                </button>
                            @else
                                @if($approvalStatus === 'approved')
                                    <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" disabled style="background-color: #94a3b8; border: none;">
                                        Approved
                                    </button>
                                @elseif($approvalStatus === 'rejected')
                                    <button type="button" class="btn btn-danger px-4 py-2 fw-semibold" disabled>
                                        Rejected
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" disabled style="background-color: #cbd5e1; border: none; color: #64748b;">
                                        Waiting Approval
                                    </button>
                                @endif
                            @endif

                            <a href="{{ route('pfmea.index') }}" class="btn btn-back-sidebar px-4 py-2 fw-semibold">
                                Back
                            </a>
                        </div>
                    </div>

                </div>
            </div>

{{-- ── MODAL APPROVE PFMEA ── --}}
<div class="modal fade" id="pfmeaApproveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-success text-white rounded-top-4 border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-check-circle me-2"></i>Konfirmasi Approve</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="pfmeaApproveForm" method="POST" action="#" onsubmit="let b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerHTML='<i class=\'fa fa-spinner fa-spin me-1\'></i> Processing...'; }">
                @csrf
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-question-circle text-success" style="font-size: 3rem;"></i>
                    </div>
                    <p class="fs-5 text-dark">Apakah Anda yakin ingin <strong>Approve</strong> PFMEA ini?</p>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-medium" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 rounded-pill fw-bold shadow-sm"><i class="bi bi-check-circle me-2"></i>Ya, Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── MODAL REJECT PFMEA ── --}}
<div class="modal fade" id="pfmeaRejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4 border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-x-circle me-2"></i>Reject dengan Alasan</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="pfmeaRejectForm" method="POST" action="#">
                @csrf
                <div class="modal-body p-4">
                    <label class="form-label fw-semibold text-dark">Alasan Reject <span class="text-danger">*</span></label>
                    <textarea id="pfmeaRejectNotes" name="notes" class="form-control rounded-3" rows="4" placeholder="Tuliskan alasan reject secara detail..." required></textarea>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-medium" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold shadow-sm"><i class="bi bi-x-circle me-2"></i>Submit Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('stylesheets')
<style>
    /* Detail Items */
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }
    .detail-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .detail-value {
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
        background-color: #f8fafc;
        padding: 0.4rem 0.8rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        min-height: 2.2rem;
        display: flex;
        align-items: center;
        word-break: break-word;
    }
    .tracking-wide {
        letter-spacing: 0.025em;
    }
    .fmea-table th {
        vertical-align: middle;
        font-size: 0.7rem;
    }
    .fmea-table td {
        font-size: 0.75rem;
        color: #334155;
    }

    /* ── Approval Timeline ── */
    .apv-tl-head { font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: .6px; text-transform: uppercase; margin-bottom: 14px; }
    .apv-tl { border-left: 2px dashed #cbd5e1; padding-left: 20px; margin-left: 5px; }
    .apv-tl-item { position: relative; padding-bottom: 20px; }
    .apv-tl-item:last-child { padding-bottom: 0; }
    .apv-tl-dot {
        width: 14px; height: 14px; border-radius: 50%;
        position: absolute; left: -28px; top: 2px;
        border: 2px solid #adb5bd; background: #fff;
        transition: background .2s, border-color .2s;
        box-shadow: 0 0 0 4px #fff;
    }
    .dot-approved .apv-tl-dot { background: #10b981; border-color: #10b981; }
    .dot-rejected .apv-tl-dot { background: #ef4444; border-color: #ef4444; }
    .dot-active   .apv-tl-dot { background: #3b82f6; border-color: #3b82f6; box-shadow: 0 0 0 4px #dbeafe; }
    .dot-revised  .apv-tl-dot { background: #f59e0b; border-color: #f59e0b; }
    .dot-pending  .apv-tl-dot { background: #f8fafc; border-color: #cbd5e1; }
    .apv-tl-name  { font-weight: 600; font-size: 14px; color: #1e293b; line-height: 1.4; }
    .apv-tl-row   { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 6px; }
    .apv-badge    { display: inline-block; padding: 3px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.02em; }
    .apv-badge-approved { background: #d1fae5; color: #065f46; border: 1px solid #34d399; }
    .apv-badge-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
    .apv-badge-active   { background: #dbeafe; color: #1e40af; border: 1px solid #60a5fa; }
    .apv-badge-revised  { background: #fef3c7; color: #92400e; border: 1px solid #fbbf24; }
    .apv-badge-waiting  { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
    .apv-ts      { font-size: 12px; color: #64748b; font-weight: 500; }
    .apv-remarks { font-size: 13px; margin-top: 8px; border-left: 3px solid #cbd5e1; }

    .vertical-text {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        padding: 8px 4px;
        min-width: 60px !important;
    }

    .existing-row {
        background-color: #ffffff;
        text-align: left;
    }
    .existing-row:hover {
        background-color: #f8fafc;
    }

    .fmea-table textarea.cell-input,
    .fmea-table .new-row textarea {
        resize: none;
        min-height: 38px;
        line-height: 1.35;
        overflow-y: auto;
    }

    .new-row {
        background-color: #f0fdf4;
    }

    .new-row input,
    .new-row textarea,
    .new-row select {
        font-size: 0.75rem !important;
        padding: 4px 6px;
        border: 1px solid #cbd5e1;
        border-radius: 0.375rem;
    }
    .new-row input:focus,
    .new-row textarea:focus,
    .new-row select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
    }

    .table-scroll {
        max-height: 85vh; /* Very tall table to maximize view, while keeping header sticky */
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
        border-radius: 0 0 1rem 1rem;
        contain: layout style;
        will-change: scroll-position;
    }

    .fmea-table {
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    .fmea-table thead th {
        position: sticky;
        background-color: #f8fafc !important;
        border-top: 1px solid #cbd5e1 !important;
        border-bottom: 1px solid #cbd5e1 !important;
    }

    .fmea-table thead tr:first-child th {
        top: 0;
        z-index: 6;
        padding: 6px 4px;
    }

    .fmea-table thead tr:first-child th[rowspan="2"] {
        top: 0;
        z-index: 8;
    }

    .fmea-table thead tr:nth-child(2) th {
        top: 29px; /* Baseline fallback matching first row height */
        z-index: 5;
        padding: 6px 4px;
    }

    /* Scrollbar styling for table-scroll */

    /* Horizontal Stepper Progress Bar (Compact & Left-Aligned) */
    .cr-stepper-wrapper {
        width: 100%;
        display: flex;
        justify-content: flex-start;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 6px;
    }
    .cr-stepper-wrapper::-webkit-scrollbar {
        height: 5px;
    }
    .cr-stepper-wrapper::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 4px;
    }
    .cr-stepper-wrapper::-webkit-scrollbar-track {
        background-color: #f1f5f9;
    }
    .cr-stepper-bar {
        display: inline-flex;
        width: auto;
        max-width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        overflow: hidden;
        background-color: #ffffff;
    }
    .cr-step-item {
        flex: 0 0 145px;
        width: 145px;
        min-width: 135px;
        max-width: 155px;
        border-right: 1px solid #cbd5e1;
        display: flex;
        flex-direction: column;
    }
    .cr-step-item:last-child {
        border-right: none;
    }
    .cr-step-header {
        padding: 5px 0;
        text-align: center;
        font-size: 13px;
        min-height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cr-step-header--approved {
        background-color: #0284c7;
        color: #ffffff;
    }
    .cr-step-header--rejected {
        background-color: #ef4444;
        color: #ffffff;
    }
    .cr-step-header--waiting {
        background-color: #f8fafc;
        color: #64748b;
        border-bottom: 1px solid #cbd5e1;
    }
    .cr-step-body {
        padding: 6px 6px;
        text-align: center;
        font-size: 10.5px;
        line-height: 1.35;
        background-color: #ffffff;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .cr-step-role {
        font-weight: 700;
        color: #475569;
        margin-bottom: 2px;
        font-size: 11px;
        min-height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1.25;
    }
    .cr-step-time {
        color: #94a3b8;
        font-size: 10px;
        margin-bottom: 2px;
        min-height: 14px;
    }
    .cr-step-by {
        color: #64748b;
        font-size: 10.5px;
        margin-bottom: 2px;
        word-break: break-word;
        min-height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1.2;
    }
    .cr-step-status {
        font-weight: 600;
        font-size: 10.5px;
        margin-top: auto;
        padding-top: 2px;
    }
    .cr-step-status--approved {
        color: #0284c7;
    }
    .cr-step-status--rejected {
        color: #ef4444;
    }
    .cr-step-status--pending {
        color: #64748b;
    }
    .cr-step-notes {
        font-size: 9.5px;
        color: #94a3b8;
        font-style: italic;
        margin-top: 2px;
    }
    .table-scroll::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }
    .table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

</style>
@endpush

@push('scripts')
<script>
let rowCounter = {{ $doc->processes->count() ?? 0 }};

// Dynamically sync sticky header row 2 offset with row 1 height
function syncPfmeaStickyHeader() {
    const table = document.querySelector('.fmea-table');
    if (!table) return;
    const firstRowTh = table.querySelector('thead tr:first-child th:not([rowspan="2"])');
    const secondRowThs = table.querySelectorAll('thead tr:nth-child(2) th');
    if (firstRowTh && secondRowThs.length > 0) {
        const height = firstRowTh.offsetHeight;
        secondRowThs.forEach(th => {
            th.style.top = height + 'px';
        });
    }
}

document.addEventListener('DOMContentLoaded', syncPfmeaStickyHeader);
window.addEventListener('load', syncPfmeaStickyHeader);
window.addEventListener('resize', syncPfmeaStickyHeader);

// Toggle Select All for PFMEA Show
function toggleSelectAllPfmeaShow(masterCb) {
    const tbody = document.getElementById('fmea-tbody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.pfmea-show-row-cb');
    checkboxes.forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateBatchDeleteBtnPfmeaShow();
}

// Update batch delete button in PFMEA Show
function updateBatchDeleteBtnPfmeaShow() {
    const tbody = document.getElementById('fmea-tbody');
    if (!tbody) return;
    const checked = tbody.querySelectorAll('.pfmea-show-row-cb:checked');
    const total = tbody.querySelectorAll('.pfmea-show-row-cb');
    const btn = document.getElementById('btnBatchDeletePfmeaShow');
    const countSpan = document.getElementById('selectedCountPfmeaShow');
    const masterCb = document.getElementById('checkAllPfmeaShow');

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

// Batch delete selected rows in PFMEA Show
function batchDeletePfmeaShowRows() {
    const tbody = document.getElementById('fmea-tbody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.pfmea-show-row-cb:checked'));
    if (checkedBoxes.length === 0) return;

    const performDelete = async () => {
        const existingIds = [];
        const dynamicRows = [];

        checkedBoxes.forEach(cb => {
            const processId = cb.dataset.processId;
            const isExisting = cb.dataset.isExisting === 'true';
            if (isExisting && processId) {
                existingIds.push(processId);
            } else {
                dynamicRows.push(cb.closest('tr'));
            }
        });

        // Remove dynamic client-side rows immediately
        dynamicRows.forEach(tr => tr.remove());

        // Delete existing DB rows if any
        if (existingIds.length > 0) {
            try {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Menghapus Baris Data...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                }
                for (const id of existingIds) {
                    await fetch(`/pfmea/row/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });
                    const tr = document.getElementById(`pfmea-row-${id}`);
                    if (tr) tr.remove();
                }
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat menghapus sebagian baris dari database.');
            }
        }

        reindexPfmeaShowRows();
        updateBatchDeleteBtnPfmeaShow();
        checkNewRows();
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus ' + checkedBoxes.length + ' Baris Terpilih?',
            text: 'Baris yang dipilih akan dihapus secara permanen.',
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

function addFmeaRow() {
    rowCounter++;

    // Hapus "no data" row jika ada
    const noDataRow = document.getElementById('no-data-row');
    if (noDataRow) {
        noDataRow.remove();
    }

    const tbody = document.getElementById('fmea-tbody');
    const newRow = document.createElement('tr');
    newRow.className = 'new-row';
    newRow.id = `row-${rowCounter}`;

    newRow.innerHTML = `
        <td class="text-center align-middle" style="width: 105px;">
            <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                <input type="checkbox" class="form-check-input pfmea-show-row-cb m-0" data-process-id="${rowCounter}" data-is-existing="false" onchange="updateBatchDeleteBtnPfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">${rowCounter}</span>
                <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center btn-edit-cell" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                    <i class="fa fa-pencil"></i>
                </button>
            </div>
        </td>
        <!-- Structure Analysis -->
        <td><input type="text" name="rows[${rowCounter}][process_item]" class="form-control form-control-sm" placeholder="Process Item"></td>
        <td><input type="text" name="rows[${rowCounter}][process_step]" class="form-control form-control-sm" placeholder="Process Step"></td>
        <td><input type="text" name="rows[${rowCounter}][process_work]" class="form-control form-control-sm" placeholder="Work Element"></td>

        <!-- Function Analysis -->
        <td>
            <textarea name="rows[${rowCounter}][function_of_process]"
                class="form-control form-control-sm textarea-sm"
                placeholder="Function Process" rows="2"></textarea>
        </td>
        <td><input type="text" name="rows[${rowCounter}][function_of_product]" class="form-control form-control-sm" placeholder="Function Product"></td>
        <td><input type="text" name="rows[${rowCounter}][function_of_work]" class="form-control form-control-sm" placeholder="Function Work"></td>

        <!-- Failure Analysis -->
        <td>
            <textarea name="rows[${rowCounter}][failure_mode]"
                class="form-control form-control-sm textarea-sm"
                placeholder="Failure Mode" rows="2"></textarea>
        </td>
        <td><input type="text" name="rows[${rowCounter}][failure_effect]" class="form-control form-control-sm" placeholder="Failure Effect"></td>
        <td><input type="number" name="rows[${rowCounter}][severity]" class="form-control form-control-sm" placeholder="S" min="1" max="10"></td>

        <!-- Risk Analysis -->
        <td><input type="text" name="rows[${rowCounter}][failure_cause]" class="form-control form-control-sm" placeholder="Failure Cause"></td>
        <td><input type="text" name="rows[${rowCounter}][current_prevention]" class="form-control form-control-sm" placeholder="Prevention"></td>
        <td><input type="number" name="rows[${rowCounter}][occurrence]" class="form-control form-control-sm" placeholder="O" min="1" max="10"></td>
        <td><input type="text" name="rows[${rowCounter}][current_detection]" class="form-control form-control-sm" placeholder="Detection"></td>
        <td><input type="number" name="rows[${rowCounter}][detection]" class="form-control form-control-sm" placeholder="D" min="1" max="10"></td>
        <td><input type="text" name="rows[${rowCounter}][pfmea_ap]" class="form-control form-control-sm" placeholder="AP"></td>
        <td><input type="text" name="rows[${rowCounter}][special_characteristics]" class="form-control form-control-sm" placeholder="Char"></td>
        <td><input type="text" name="rows[${rowCounter}][pfmea_rank]" class="form-control form-control-sm" placeholder="Rank"></td>

        <!-- Optimization -->
        <td><input type="text" name="rows[${rowCounter}][prevention_action]" class="form-control form-control-sm" placeholder="Prevention Action"></td>
        <td><input type="text" name="rows[${rowCounter}][detection_action]" class="form-control form-control-sm" placeholder="Detection Action"></td>
        <td><input type="text" name="rows[${rowCounter}][responsible_person]" class="form-control form-control-sm" placeholder="Person"></td>
        <td><input type="date" name="rows[${rowCounter}][target_completion]" class="form-control form-control-sm"></td>
        <td>
            <select name="rows[${rowCounter}][status]" class="form-select form-select-sm">
                <option value="">-</option>
                <option value="Open">Open</option>
                <option value="In Progress">In Progress</option>
                <option value="Closed">Closed</option>
            </select>
        </td>
        <td><input type="text" name="rows[${rowCounter}][action_taken]" class="form-control form-control-sm" placeholder="Action"></td>
        <td><input type="date" name="rows[${rowCounter}][completion_date]" class="form-control form-control-sm"></td>
        <td><input type="number" name="rows[${rowCounter}][new_severity]" class="form-control form-control-sm" placeholder="S" min="1" max="10"></td>
        <td><input type="number" name="rows[${rowCounter}][new_occurrence]" class="form-control form-control-sm" placeholder="O" min="1" max="10"></td>
        <td><input type="number" name="rows[${rowCounter}][new_detection]" class="form-control form-control-sm" placeholder="D" min="1" max="10"></td>
        <td><input type="text" name="rows[${rowCounter}][sp_product]" class="form-control form-control-sm" placeholder="Sp"></td>
        <td><input type="text" name="rows[${rowCounter}][pfmea_ap_optimization]" class="form-control form-control-sm" placeholder="AP Opt"></td>
        <td><input type="text" name="rows[${rowCounter}][remark]" class="form-control form-control-sm" placeholder="Remarks"></td>
    `;

    tbody.appendChild(newRow);

    reindexPfmeaShowRows();
    updateBatchDeleteBtnPfmeaShow();

    // Auto scroll ke row baru
    newRow.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });

    // Show bottom action buttons
    const btnSaveBottom = document.getElementById('btnSaveDataBottom');
    const btnCancelBottom = document.getElementById('btnCancelEditBottom');
    if (btnSaveBottom) btnSaveBottom.classList.remove('d-none');
    if (btnCancelBottom) btnCancelBottom.classList.remove('d-none');
}

function deleteExistingPfmeaRow(processId) {
    if (!confirm('Apakah Anda yakin ingin menghapus baris data ini dari database?')) return;
    
    fetch(`/pfmea/row/${processId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`pfmea-row-${processId}`);
            if (row) {
                row.remove();
                reindexPfmeaShowRows();
                updateBatchDeleteBtnPfmeaShow();
            }
        } else {
            alert(data.message || 'Gagal menghapus baris.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan server saat menghapus baris.');
    });
}

function removeRow(rowId) {
    const row = document.getElementById(`row-${rowId}`);
    if (row) {
        row.remove();
        reindexPfmeaShowRows();
        updateBatchDeleteBtnPfmeaShow();
        checkNewRows();
    }
}

function removeLastRow() {
    const newRows = document.querySelectorAll('.new-row');
    if (newRows.length > 0) {
        newRows[newRows.length - 1].remove();
        console.log('🗑️ Last new row removed');

        checkNewRows();
    } else {
        alert('No new rows to remove!');
    }
}

function checkNewRows() {
    const newRows = document.querySelectorAll('.new-row');
    const btnSaveBottom = document.getElementById('btnSaveDataBottom');
    const btnCancelBottom = document.getElementById('btnCancelEditBottom');

    if (newRows.length > 0) {
        if (btnSaveBottom) btnSaveBottom.classList.remove('d-none');
        if (btnCancelBottom) btnCancelBottom.classList.remove('d-none');
    } else {
        const hasVisibleInputs = document.querySelectorAll('.existing-row .cell-input:not(.d-none)').length > 0;
        if (!hasVisibleInputs) {
            if (btnSaveBottom) btnSaveBottom.classList.add('d-none');
            if (btnCancelBottom) btnCancelBottom.classList.add('d-none');
        }
    }
}

function hideSaveButtonsIfIdle() {
    const tbody = document.getElementById('fmea-tbody');
    const replaceInput = document.getElementById('replace_all_details');
    const hasReplace = replaceInput && replaceInput.value === '1';
    const hasPending = tbody && tbody.querySelector('tr.existing-row.is-editing, tr.new-row');
    if (!hasReplace && !hasPending) {
        const btnCancelBottom = document.getElementById('btnCancelEditBottom');
        const btnSaveBottom = document.getElementById('btnSaveDataBottom');
        if (btnCancelBottom) btnCancelBottom.classList.add('d-none');
        if (btnSaveBottom) btnSaveBottom.classList.add('d-none');
    }
}

function focusRowInput(btn) {
    const tr = btn ? (btn.matches('tr') ? btn : btn.closest('tr')) : null;
    if (tr) {
        const editBtn = tr.querySelector('.btn-edit-cell');
        const isCurrentlyEditing = tr.classList.contains('is-editing');

        if (isCurrentlyEditing) {
            tr.classList.remove('is-editing');
            tr.querySelectorAll('.cell-text').forEach(el => el.classList.remove('d-none'));
            tr.querySelectorAll('.cell-input').forEach(el => el.classList.add('d-none'));
            if (editBtn) {
                editBtn.classList.remove('btn-primary');
                editBtn.classList.add('btn-outline-primary');
                editBtn.setAttribute('title', 'Edit baris ini');
            }
            hideSaveButtonsIfIdle();
            return;
        }

        tr.classList.add('is-editing');
        tr.querySelectorAll('.cell-text').forEach(el => el.classList.add('d-none'));
        tr.querySelectorAll('.cell-input').forEach(el => el.classList.remove('d-none'));
        if (editBtn) {
            editBtn.classList.remove('btn-outline-primary');
            editBtn.classList.add('btn-primary');
            editBtn.setAttribute('title', 'Kunci baris');
        }
    }

    const btnCancelBottom = document.getElementById('btnCancelEditBottom');
    const btnSaveBottom = document.getElementById('btnSaveDataBottom');

    if (btnCancelBottom) btnCancelBottom.classList.remove('d-none');
    if (btnSaveBottom) btnSaveBottom.classList.remove('d-none');

    // Focus input in clicked row if any
    if (tr) {
        const firstInput = tr.querySelector('.cell-input:not(button)');
        if (firstInput) {
            firstInput.focus();
            if (firstInput.select) firstInput.select();
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const pfmeaTbody = document.getElementById('fmea-tbody');
    if (pfmeaTbody) {
        pfmeaTbody.addEventListener('input', function(e) {
            const tr = e.target.closest('tr.existing-row');
            if (tr && !e.target.classList.contains('pfmea-show-row-cb')) {
                tr.classList.add('is-editing');
            }
        });
    }
});

function cancelTableEdit() {
    window.handleCancelTableEdit({
        replaceAllInputId: 'replace_all_details',
        tbodyId: 'fmea-tbody',
        existingRowSelector: 'tr.existing-row.is-editing',
        newRowSelector: 'tr.new-row',
        btnCancelId: 'btnCancelEditBottom',
        btnSaveId: 'btnSaveDataBottom',
        afterRevert: () => {
            document.querySelectorAll('#fmea-tbody tr.existing-row .btn-edit-cell').forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
                btn.setAttribute('title', 'Edit baris ini');
            });
            if (typeof reindexPfmeaShowRows === 'function') reindexPfmeaShowRows();
            if (typeof updateBatchDeleteBtnPfmeaShow === 'function') updateBatchDeleteBtnPfmeaShow();
            const tbody = document.getElementById('fmea-tbody');
            if (tbody && tbody.querySelectorAll('tr').length === 0) {
                tbody.innerHTML = `<tr id="no-data-row"><td colspan="33" class="text-muted py-5"><div class="d-flex flex-column align-items-center justify-content-center"><i class="bi bi-inbox text-secondary opacity-50 mb-3" style="font-size: 3rem;"></i><span class="fs-6">No FMEA data available.</span></div></td></tr>`;
            }
        }
    });
}

function packPfmeaShowDetailsJson() {
    const editingRows = document.querySelectorAll('#fmea-tbody tr.existing-row.is-editing');
    const payload = {
        existing_processes: {},
        existing_failures: {},
        rows: []
    };

    // 1. Pack edited existing rows
    editingRows.forEach(tr => {
        const procId = tr.id.replace('pfmea-row-', '');
        if (!procId) return;

        payload.existing_processes[procId] = {};
        tr.querySelectorAll(`[name^="existing_processes[${procId}]"]`).forEach(input => {
            const keyMatch = input.name.match(/\[([^\]]+)\]$/);
            if (keyMatch) {
                payload.existing_processes[procId][keyMatch[1]] = input.value;
            }
        });

        payload.existing_failures[procId] = {};
        tr.querySelectorAll(`[name^="existing_failures[${procId}]"]`).forEach(input => {
            const keyMatch = input.name.match(/\[([^\]]+)\]$/);
            if (keyMatch) {
                payload.existing_failures[procId][keyMatch[1]] = input.value;
            }
        });
    });

    // 2. Pack new rows
    document.querySelectorAll('#fmea-tbody tr.new-row').forEach(tr => {
        const rowData = {};
        tr.querySelectorAll('[name*="rows["]').forEach(input => {
            const keyMatch = input.name.match(/\[([^\]]+)\]$/);
            if (keyMatch) {
                rowData[keyMatch[1]] = input.value;
            }
        });
        if (Object.keys(rowData).length > 0) {
            payload.rows.push(rowData);
        }
    });

    const hiddenJson = document.getElementById('table_data_json');
    if (hiddenJson) {
        hiddenJson.value = JSON.stringify(payload);
    }

    // Disable individual inputs to prevent max_input_vars limit from dropping fields
    document.querySelectorAll('#fmea-tbody textarea, #fmea-tbody input:not(#table_data_json):not([name="_token"]):not([name="replace_all_details"]), #fmea-tbody select').forEach(el => {
        el.disabled = true;
    });
}

function submitPfmeaShowTable() {
    const form = document.getElementById('fmea-form');
    if (!form) return;

    const newRows = document.querySelectorAll('#fmea-tbody tr.new-row');
    const editingRows = document.querySelectorAll('#fmea-tbody tr.existing-row.is-editing');
    const replaceInput = document.getElementById('replace_all_details');
    const isReplaceAll = replaceInput && replaceInput.value === '1';

    if (!isReplaceAll && newRows.length === 0 && editingRows.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Belum Ada Perubahan',
                text: 'Tidak ada perubahan atau data baru untuk disimpan.',
                confirmButtonColor: '#1ab394'
            });
        } else {
            alert('Tidak ada perubahan atau data baru untuk disimpan.');
        }
        return;
    }

    const confirmText = isReplaceAll
        ? 'Apakah Anda yakin ingin menyimpan dan mengganti seluruh data PFMEA dengan hasil import?'
        : (newRows.length > 0
            ? `Apakah Anda yakin ingin menyimpan ${newRows.length} baris baru dan perubahan tabel PFMEA?`
            : 'Apakah Anda yakin ingin menyimpan perubahan data pada tabel PFMEA?');

    const executeSubmit = () => {
        const btnBottom = document.getElementById('btnSaveDataBottom');
        if (btnBottom) {
            btnBottom.disabled = true;
            btnBottom.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
        }
        packPfmeaShowDetailsJson();
        form.submit();
    };

    if (typeof window.confirmDialog === 'function') {
        window.confirmDialog({
            title: 'Konfirmasi Simpan Data',
            text: confirmText,
            icon: 'question',
            confirmButtonText: '<i class="fa fa-save"></i> Ya, Simpan',
            cancelButtonText: '<i class="fa fa-times"></i> Batal',
            confirmButtonColor: '#1ab394',
            onConfirm: executeSubmit
        });
    } else if (confirm(confirmText)) {
        executeSubmit();
    }
}

// Form submit handler
document.getElementById('fmea-form').addEventListener('submit', function(e) {
    e.preventDefault();
    submitPfmeaShowTable();
});

// PFMEA Master Approval — Approve Modal
function openPfmeaApprove(pfmeaId) {
    const form = document.getElementById('pfmeaApproveForm');
    form.action = '{{ url("pfmea") }}/' + pfmeaId + '/master-approve';
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        new bootstrap.Modal(document.getElementById('pfmeaApproveModal')).show();
    } else {
        $('#pfmeaApproveModal').modal('show');
    }
}

// PFMEA Master Approval — Reject Modal
function openPfmeaReject(pfmeaId) {
    const form = document.getElementById('pfmeaRejectForm');
    form.action = '{{ url("pfmea") }}/' + pfmeaId + '/master-reject';
    document.getElementById('pfmeaRejectNotes').value = '';
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        new bootstrap.Modal(document.getElementById('pfmeaRejectModal')).show();
    } else {
        $('#pfmeaRejectModal').modal('show');
    }
}

function reindexPfmeaShowRows() {
    const tbody = document.getElementById('fmea-tbody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.existing-row, tr.new-row');
    rows.forEach((tr, index) => {
        const badge = tr.querySelector('.row-index-badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
}

function deleteExistingPfmeaRow(processId) {
    if (!confirm('Apakah Anda yakin ingin menghapus baris data ini dari database?')) return;
    
    fetch(`/pfmea/row/${processId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`pfmea-row-${processId}`);
            if (row) {
                row.remove();
                reindexPfmeaShowRows();
            }
        } else {
            alert(data.message || 'Gagal menghapus baris.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan server saat menghapus baris.');
    });
}

// ===============================
// IMPORT DFMEA ROWS JAVASCRIPT
// ===============================
function loadDfmeaModalRows(dfmeaId) {
    const loading = document.getElementById('dfmea_modal_loading');
    const tableWrapper = document.getElementById('dfmea_modal_table_wrapper');
    const tbody = document.getElementById('dfmea_modal_tbody');
    const emptyMsg = document.getElementById('dfmea_modal_empty_msg');
    const checkAll = document.getElementById('checkAllDfmeaRows');
    const submitBtn = document.getElementById('btn_submit_dfmea_import');

    if (!dfmeaId) {
        tableWrapper.style.display = 'none';
        emptyMsg.style.display = 'block';
        if (checkAll) {
            checkAll.disabled = true;
            checkAll.checked = false;
        }
        if (submitBtn) submitBtn.disabled = true;
        if (tbody) tbody.innerHTML = '';
        return;
    }

    loading.classList.remove('d-none');
    tableWrapper.style.display = 'none';
    emptyMsg.style.display = 'none';

    fetch(`/pfmea/get-dfmea-data/${dfmeaId}`)
        .then(res => res.json())
        .then(data => {
            loading.classList.add('d-none');
            if (!data.success || !data.details || data.details.length === 0) {
                emptyMsg.innerHTML = '<i class="fa fa-exclamation-triangle fs-4 d-block mb-1 text-warning"></i> Dokumen DFMEA ini tidak memiliki data baris detail.';
                emptyMsg.style.display = 'block';
                if (checkAll) checkAll.disabled = true;
                if (submitBtn) submitBtn.disabled = true;
                if (tbody) tbody.innerHTML = '';
                return;
            }

            tbody.innerHTML = '';
            data.details.forEach((d, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="text-center">
                        <input type="checkbox" name="detail_ids[]" value="${d.id}" class="form-check-input dfmea-row-check" checked onchange="checkDfmeaRowSelections()">
                    </td>
                    <td>#${idx + 1}</td>
                    <td class="text-start">${d.item_function || '-'}</td>
                    <td class="text-start">${d.requirement || '-'}</td>
                    <td class="text-start fw-semibold text-danger">${d.failure_mode || '-'}</td>
                    <td class="text-start">${d.potential_effect || '-'}</td>
                    <td><span class="badge bg-secondary">${d.severity || '-'}</span></td>
                    <td class="text-start">${d.potential_cause || '-'}</td>
                    <td><span class="badge bg-light text-dark border">${d.occurrence || '-'}</span></td>
                    <td><span class="badge bg-light text-dark border">${d.detection || '-'}</span></td>
                    <td class="text-start">${d.recommended_action || '-'}</td>
                `;
                tbody.appendChild(tr);
            });

            tableWrapper.style.display = 'block';
            if (checkAll) {
                checkAll.disabled = false;
                checkAll.checked = true;
            }
            if (submitBtn) submitBtn.disabled = false;
        })
        .catch(err => {
            loading.classList.add('d-none');
            emptyMsg.innerHTML = '<i class="fa fa-times-circle fs-4 d-block mb-1 text-danger"></i> Gagal memuat data DFMEA: ' + err.message;
            emptyMsg.style.display = 'block';
        });
}

function toggleSelectAllDfmea(master) {
    const checkboxes = document.querySelectorAll('.dfmea-row-check');
    checkboxes.forEach(cb => cb.checked = master.checked);
    checkDfmeaRowSelections();
}

function checkDfmeaRowSelections() {
    const checkboxes = document.querySelectorAll('.dfmea-row-check');
    const checkedCount = document.querySelectorAll('.dfmea-row-check:checked').length;
    const checkAll = document.getElementById('checkAllDfmeaRows');
    const submitBtn = document.getElementById('btn_submit_dfmea_import');

    if (checkAll && checkboxes.length > 0) {
        checkAll.checked = (checkedCount === checkboxes.length);
    }
    if (submitBtn) {
        submitBtn.disabled = (checkedCount === 0);
    }
}

// ===============================
// IMPORT EXCEL PFMEA SHOW SCRIPT
// ===============================
@if($canEditRow)
function submitPfmeaExcelImportShow(e) {
    e.preventDefault();
    const form = document.getElementById('pfmeaImportExcelForm');
    const fileInput = form.querySelector('input[type="file"]');
    const submitBtn = document.getElementById('btnSubmitImportExcelShow');

    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file Excel terlebih dahulu!');
        return;
    }

    const formData = new FormData(form);
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...';

    fetch('{{ route("pfmea.import_excel") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json();
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Masukkan ke Tabel';

        if (!res.ok || !data.success) {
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
            const downloadUrl = data.template_url || '{{ route("pfmea.template_excel") }}';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: `<span style="font-size: 18px; font-weight: 700; color: #dc2626;">${title}</span>`,
                    html: `
                        <div style="font-size: 13.5px; color: #475569; line-height: 1.5;" class="text-center">
                            <p class="mb-2 text-dark font-medium">${message}</p>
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
                alert(message);
            }

            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput) fileInput.value = '';
            return null;
        }
        return data;
    })
    .then(data => {
        if (!data) return;
        if (!Array.isArray(data.data) || data.data.length === 0) {
            alert(data.message || 'Tidak ada baris data yang berhasil diimpor.');
            return;
        }

        const tbody = document.getElementById('fmea-tbody');
        if (tbody) {
            tbody.innerHTML = ''; // Ganti total (replace mode)
        }
        rowCounter = 0;

        const replaceInput = document.getElementById('replace_all_details');
        if (replaceInput) {
            replaceInput.value = '1';
        }

        // Append parsed rows to the table
        data.data.forEach(row => {
            rowCounter++;
            const newRow = document.createElement('tr');
            newRow.className = 'new-row bg-light-warning';
            newRow.id = 'row_' + rowCounter;

            const safeStatus = escapeHtml(row.status || '');
            let statusOptions = '<option value="">-</option>';
            ['Open', 'In Progress', 'Closed'].forEach(st => {
                statusOptions += `<option value="${st}" ${safeStatus === st ? 'selected' : ''}>${st}</option>`;
            });

            newRow.innerHTML = `
                <td class="text-center align-middle" style="width: 105px;">
                    <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                        <input type="checkbox" class="form-check-input pfmea-show-row-cb m-0" data-process-id="${rowCounter}" data-is-existing="false" onchange="updateBatchDeleteBtnPfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                        <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">${rowCounter}</span>
                        <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center btn-edit-cell" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </div>
                </td>
                <!-- Structure Analysis -->
                <td><input type="text" name="rows[${rowCounter}][process_item]" value="${escapeHtml(row.process_item || '')}" class="form-control form-control-sm" placeholder="Process Item"></td>
                <td><input type="text" name="rows[${rowCounter}][process_step]" value="${escapeHtml(row.process_step || '')}" class="form-control form-control-sm" placeholder="Process Step"></td>
                <td><input type="text" name="rows[${rowCounter}][process_work]" value="${escapeHtml(row.process_work || '')}" class="form-control form-control-sm" placeholder="Work Element"></td>

                <!-- Function Analysis -->
                <td>
                    <textarea name="rows[${rowCounter}][function_of_process]"
                        class="form-control form-control-sm textarea-sm"
                        placeholder="Function Process" rows="2">${escapeHtml(row.function_of_process || '')}</textarea>
                </td>
                <td><input type="text" name="rows[${rowCounter}][function_of_product]" value="${escapeHtml(row.function_of_product || '')}" class="form-control form-control-sm" placeholder="Function Product"></td>
                <td><input type="text" name="rows[${rowCounter}][function_of_work]" value="${escapeHtml(row.function_of_work || '')}" class="form-control form-control-sm" placeholder="Function Work"></td>

                <!-- Failure Analysis -->
                <td>
                    <textarea name="rows[${rowCounter}][failure_mode]"
                        class="form-control form-control-sm textarea-sm"
                        placeholder="Failure Mode" rows="2">${escapeHtml(row.failure_mode || '')}</textarea>
                </td>
                <td><input type="text" name="rows[${rowCounter}][failure_effect]" value="${escapeHtml(row.failure_effect || '')}" class="form-control form-control-sm" placeholder="Failure Effect"></td>
                <td><input type="number" name="rows[${rowCounter}][severity]" value="${row.severity || ''}" class="form-control form-control-sm" placeholder="S" min="1" max="10"></td>

                <!-- Risk Analysis -->
                <td><input type="text" name="rows[${rowCounter}][failure_cause]" value="${escapeHtml(row.failure_cause || '')}" class="form-control form-control-sm" placeholder="Failure Cause"></td>
                <td><input type="text" name="rows[${rowCounter}][current_prevention]" value="${escapeHtml(row.current_prevention || '')}" class="form-control form-control-sm" placeholder="Prevention"></td>
                <td><input type="number" name="rows[${rowCounter}][occurrence]" value="${row.occurrence || ''}" class="form-control form-control-sm" placeholder="O" min="1" max="10"></td>
                <td><input type="text" name="rows[${rowCounter}][current_detection]" value="${escapeHtml(row.current_detection || '')}" class="form-control form-control-sm" placeholder="Detection"></td>
                <td><input type="number" name="rows[${rowCounter}][detection]" value="${row.detection || ''}" class="form-control form-control-sm" placeholder="D" min="1" max="10"></td>
                <td><input type="text" name="rows[${rowCounter}][pfmea_ap]" value="${escapeHtml(row.pfmea_ap || '')}" class="form-control form-control-sm" placeholder="AP"></td>
                <td><input type="text" name="rows[${rowCounter}][special_characteristics]" value="${escapeHtml(row.special_characteristics || '')}" class="form-control form-control-sm" placeholder="Char"></td>
                <td><input type="text" name="rows[${rowCounter}][pfmea_rank]" value="${escapeHtml(row.pfmea_rank || '')}" class="form-control form-control-sm" placeholder="Rank"></td>

                <!-- Optimization -->
                <td><input type="text" name="rows[${rowCounter}][prevention_action]" value="${escapeHtml(row.prevention_action || '')}" class="form-control form-control-sm" placeholder="Prevention Action"></td>
                <td><input type="text" name="rows[${rowCounter}][detection_action]" value="${escapeHtml(row.detection_action || '')}" class="form-control form-control-sm" placeholder="Detection Action"></td>
                <td><input type="text" name="rows[${rowCounter}][responsible_person]" value="${escapeHtml(row.responsible_person || '')}" class="form-control form-control-sm" placeholder="Person"></td>
                <td><input type="date" name="rows[${rowCounter}][target_completion]" value="${row.target_completion || ''}" class="form-control form-control-sm"></td>
                <td>
                    <select name="rows[${rowCounter}][status]" class="form-select form-select-sm">
                        ${statusOptions}
                    </select>
                </td>
                <td><input type="text" name="rows[${rowCounter}][action_taken]" value="${escapeHtml(row.action_taken || '')}" class="form-control form-control-sm" placeholder="Action"></td>
                <td><input type="date" name="rows[${rowCounter}][completion_date]" value="${row.completion_date || ''}" class="form-control form-control-sm"></td>
                <td><input type="number" name="rows[${rowCounter}][new_severity]" value="${row.new_severity || ''}" class="form-control form-control-sm" placeholder="S" min="1" max="10"></td>
                <td><input type="number" name="rows[${rowCounter}][new_occurrence]" value="${row.new_occurrence || ''}" class="form-control form-control-sm" placeholder="O" min="1" max="10"></td>
                <td><input type="number" name="rows[${rowCounter}][new_detection]" value="${row.new_detection || ''}" class="form-control form-control-sm" placeholder="D" min="1" max="10"></td>
                <td><input type="text" name="rows[${rowCounter}][sp_product]" value="${escapeHtml(row.sp_product || '')}" class="form-control form-control-sm" placeholder="Sp"></td>
                <td><input type="text" name="rows[${rowCounter}][pfmea_ap_optimization]" value="${escapeHtml(row.pfmea_ap_optimization || '')}" class="form-control form-control-sm" placeholder="AP Opt"></td>
                <td><input type="text" name="rows[${rowCounter}][remark]" value="${escapeHtml(row.remark || '')}" class="form-control form-control-sm" placeholder="Remarks"></td>
            `;
            if (tbody) tbody.appendChild(newRow);
        });

        reindexPfmeaShowRows();
        checkNewRows();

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
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Masukkan ke Tabel';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message || 'Baris data Excel berhasil ditambahkan ke tabel! Silakan klik Save Data untuk menyimpan.',
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(data.message || 'Baris data Excel berhasil ditambahkan ke tabel! Silakan klik Save Data untuk menyimpan.');
        }
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-cloud-upload m-r-xs"></i> Upload & Masukkan ke Tabel';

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
                text: 'Terjadi kesalahan saat memproses file Excel: ' + err.message,
                confirmButtonColor: '#1ab394'
            });
        } else {
            alert('Terjadi kesalahan saat memproses file Excel: ' + err.message);
        }
    });
}
@endif

// Form submit handler for PFMEA Revision Modal (Validation + SweetAlert Confirm + Loading Indicator)
const formAddPfmeaRev = document.getElementById('formAddPfmeaRev');
if (formAddPfmeaRev) {
    // Auto-select valid option when modal is shown
    const addModalEl = document.getElementById('addPfmeaRevModal');
    if (addModalEl) {
        addModalEl.addEventListener('show.bs.modal', function() {
            const select = document.getElementById('selectPfmeaRevision');
            if (select && select.selectedOptions.length && select.selectedOptions[0].disabled) {
                for (let i = 0; i < select.options.length; i++) {
                    if (!select.options[i].disabled) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }
            const catSelect = document.getElementById('selectPfmeaCategory');
            if (catSelect && catSelect.selectedOptions.length && catSelect.selectedOptions[0].disabled) {
                for (let i = 0; i < catSelect.options.length; i++) {
                    if (!catSelect.options[i].disabled) {
                        catSelect.selectedIndex = i;
                        break;
                    }
                }
            }
        });
    }

    if (typeof window.bindRevisionSaveConfirm === 'function') {
        window.bindRevisionSaveConfirm({
            formId: 'formAddPfmeaRev',
            revSelectId: 'selectPfmeaRevision',
            catSelectId: 'selectPfmeaCategory',
            submitBtnId: 'btnSubmitPfmeaRev'
        });
    }
}
</script>

@if($canEditRow)
<!-- MODAL IMPORT EXCEL PFMEA DATA -->
<div class="modal fade text-start" id="importPfmeaExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="pfmeaImportExcelForm" enctype="multipart/form-data" onsubmit="submitPfmeaExcelImportShow(event)">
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
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan baris datanya langsung disisipkan ke dalam tabel.</span>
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
                    <button type="submit" id="btnSubmitImportExcelShow" class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm" style="border-radius: 6px;">
                        <i class="fa fa-cloud-upload m-r-xs"></i> Upload & Masukkan ke Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endpush

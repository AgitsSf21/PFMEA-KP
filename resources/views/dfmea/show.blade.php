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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Detail DFMEA Document</h5>
        <span class="badge fs-6" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 6px 12px; border-radius: 6px;">
            <i class="fa fa-file-text-o mr-1 text-primary"></i> {{ $doc->document_number }}
        </span>
    </div>

    <!-- Header Info (Readonly — edit via edit page) -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>DOCUMENT INFORMATION</h6>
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

            @php
                $isNoRev = empty($doc->revision) || in_array(strtolower(trim($doc->revision)), ['no rev', 'none', '-', '0', '00']);
                $latestRevHistory = $doc->revisionHistories->firstWhere('revision', $doc->revision) 
                    ?? $doc->revisionHistories->sortByDesc('id')->first();
                $isRevProcessed = $latestRevHistory ? (bool)$latestRevHistory->is_processed : true;

                if ($isNoRev) {
                    $showRevBadge = '<span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px;">No Rev</span>';
                } else {
                    $revFormatted = str_starts_with(strtolower($doc->revision), 'rev') ? $doc->revision : 'Rev. ' . str_pad($doc->revision, 2, '0', STR_PAD_LEFT);
                    if ($isRevProcessed) {
                        $showRevBadge = '<span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700; font-size: 11px;"><i class="fa fa-check mr-1" style="margin-right: 6px;"></i>' . $revFormatted . '</span>';
                    } else {
                        $showRevBadge = '<span class="badge" style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-weight: 700; font-size: 11px;"><i class="fa fa-clock-o mr-1" style="margin-right: 6px;"></i>' . $revFormatted . '</span>';
                    }
                }
            @endphp

            <div class="row g-3">
                {{-- Baris 1 --}}
                <div class="col-md-3">
                    <div class="detail-item">
                        <span class="detail-label">Document Number</span>
                        <div class="detail-value fw-semibold text-dark">{{ $doc->document_number }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-item">
                        <span class="detail-label">Publish Date</span>
                        <div class="detail-value">{{ $safeFormatDate($doc->publish_date) ?: ($doc->publish_date ?: '-') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-item">
                        <span class="detail-label">Customer</span>
                        <div class="detail-value text-dark" title="{{ $doc->customer_name }}">{{ $doc->customer_name }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-item">
                        <span class="detail-label">Responsible Engineer</span>
                        <div class="detail-value text-dark">{{ $doc->responsible_engineer ?? '-' }}</div>
                    </div>
                </div>

                {{-- Baris 2 --}}
                <div class="col-md-4">
                    <div class="detail-item">
                        <span class="detail-label">Part Name</span>
                        <div class="detail-value" title="{{ $doc->part_name }}">{{ $doc->part_name }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <span class="detail-label">Part Number</span>
                        <div class="detail-value font-monospace text-secondary">{{ $doc->part_number }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <span class="detail-label">Model / Platform</span>
                        <div class="detail-value">{{ $doc->model }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $authUser = auth()->user();
        $isAdmin = !empty($authUser) && ($authUser->hasRole('admin') || $authUser->hasRole('Admin') || in_array($authUser->username, ['ajisatu', 'admin'], true));
        $isApproverOfDoc = false;
        if (!empty($authUser) && !empty($doc->approvals)) {
            $isApproverOfDoc = $doc->approvals->contains(fn($a) => (int)$a->user_id === (int)$authUser->id);
        }

        $isDfmeaAuthorized = $authUser && \App\Http\Controllers\Dfmea\DfmeaController::canUserManageDfmea($authUser);
        $canManageRevision = (!$isApproverOfDoc || $isAdmin) && $authUser && (
            $isAdmin ||
            $doc->created_by == $authUser->id ||
            $authUser->hasRole('request_dfmea') ||
            (empty($doc->created_by) && in_array($authUser->username, ['ridwan.m', 'yohanes.y', 'andreas.a', 'andaru.d', 'hafizh.s'], true))
        );
        $isUnderRevision = $doc->isUnderRevision();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = (!$isApproverOfDoc || $isAdmin) && ($canManageRevision || \App\Http\Controllers\Dfmea\DfmeaController::canUserExportExcel($authUser, $doc) || $isCreator);
        $isFullApproved = ($doc->approval_status === 'approved') || (bool)($doc->is_completed ?? false);
        $canDownloadUnapprovedPdf = !empty($authUser) && $authUser->canDownloadUnapprovedPdf($isPortalCreator, $isApproverOfDoc);
    @endphp

    <!-- REVISION HISTORY & CHECKLIST SECTION -->
    <div class="card mb-3 shadow-sm border-0">
        <div class="card-header bg-white border-bottom pt-3 pb-2 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">Riwayat & Status Catatan Revisi Dokumen</h6>
            <div class="d-flex align-items-center">
                <span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 11px;">
                    Total Revisi: {{ $doc->revisionHistories && $doc->revisionHistories->count() > 0 ? $doc->revisionHistories->count() : 1 }}
                </span>
                @if($canManageRevision)
                    <button type="button" class="btn btn-sm btn-outline-primary ml-3 py-1 px-2" style="font-size: 11px; font-weight: 600; margin-left: 14px !important;" data-toggle="modal" data-target="#addDfmeaRevModal" data-bs-toggle="modal" data-bs-target="#addDfmeaRevModal">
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
                                if (str_contains($catStr, 'request') || str_contains($catStr, 'internal')) {
                                    $catBadge = 'background-color: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;';
                                    $catLabel = 'ECR (Internal)';
                                } elseif (str_contains($catStr, 'instruction') || str_contains($catStr, 'costumer') || str_contains($catStr, 'customer')) {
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
                                    <span class="text-dark">{{ $revItem->description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial design release') }}</span>
                                </td>
                                <td>
                                    <span class="text-dark">{{ $revItem->engineer ?: ($doc->responsible_engineer ?: '-') }}</span>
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
                                        @if(\App\Http\Controllers\Dfmea\DfmeaController::canUserExportExcel($authUser, $doc))
                                            <a href="{{ route('dfmea.export_excel', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download Excel untuk revisi {{ $rLabel }}">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>
                                        @endif

                                        @if(($revItem->is_processed && $isFullApproved) || $canDownloadUnapprovedPdf)
                                            <a href="{{ route('dfmea.export_pdf', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download PDF untuk revisi {{ $rLabel }}">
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
                                                <form action="{{ route('dfmea.toggle_revision', $revItem->id) }}"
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
                                if (str_contains($catStr, 'request') || str_contains($catStr, 'internal')) {
                                    $catBadge = 'background-color: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;';
                                    $catLabel = 'ECR (Internal)';
                                } elseif (str_contains($catStr, 'instruction') || str_contains($catStr, 'costumer') || str_contains($catStr, 'customer')) {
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
                                    {{ $safeFormatDate($doc->publish_date) ?: ($doc->publish_date ?: date('d M Y')) }}
                                </td>
                                <td>
                                    <span class="text-dark">{{ $doc->revision_description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial design release') }}</span>
                                </td>
                                <td>
                                    <span class="text-dark">{{ $doc->responsible_engineer ?: '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 5px 9px; font-size: 11px; border-radius: 5px;">
                                        <i class="fa fa-check-circle me-1"></i> {{ $itemIsNoRev ? 'Original (Active)' : 'Processed' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center flex-wrap justify-content-center" style="gap: 4px;">
                                        @if(\App\Http\Controllers\Dfmea\DfmeaController::canUserExportExcel($authUser, $doc))
                                            <a href="{{ route('dfmea.export_excel', $doc->id) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen Excel">
                                                <i class="fa fa-file-excel-o me-1"></i> Excel
                                            </a>
                                        @endif
                                        @if(!$isFullApproved && !$canDownloadUnapprovedPdf)
                                            <button type="button" class="btn btn-sm" disabled style="background-color: #cbd5e1; color: #64748b; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px; cursor: not-allowed; opacity: 0.7;" title="PDF belum dapat diunduh reviewer karena dokumen belum full approved">
                                                <i class="fa fa-file-pdf-o me-1"></i> PDF
                                            </button>
                                        @else
                                            <a href="{{ route('dfmea.export_pdf', $doc->id) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen PDF">
                                                <i class="fa fa-file-pdf-o me-1"></i> PDF
                                            </a>
                                        @endif
                                        @if($canManageRevision)
                                            <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size: 10.5px; padding: 2px 6px !important; font-weight: 600; border-radius: 4px;" data-toggle="modal" data-target="#addDfmeaRevModal" data-bs-toggle="modal" data-bs-target="#addDfmeaRevModal" title="Edit rincian catatan revisi">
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

    <!-- MODAL TAMBAH REVISI BARU -->
    <div class="modal fade text-start" id="addDfmeaRevModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('dfmea.revision.store') }}" method="POST" id="formAddDfmeaRev">
                    @csrf
                    <input type="hidden" name="dfmea_header_id" value="{{ $doc->id }}">
                    <div class="modal-header bg-primary text-white">
                        <h6 class="modal-title fw-bold"><i class="fa fa-plus-circle me-2"></i>Tambah Catatan Revisi Baru</h6>
                        <button type="button" class="close btn-close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                                    <select name="revision" id="selectDfmeaRevision" class="form-control form-select" required>
                                        @php
                                        $existingRevs = ($doc->revisionHistories && $doc->revisionHistories->count() > 0) 
                                            ? $doc->revisionHistories->pluck('revision')->map(fn($r) => \App\Services\Revision\DocumentRevisionService::normalizeRevisionString($r))->toArray() 
                                            : [];
                                        $hasExistingHistories = !empty($existingRevs);
                                        $hasNoRev = in_array('No Rev', $existingRevs, true);
                                        
                                        $nextNum = 1;
                                        while (in_array('Rev. ' . str_pad((string)$nextNum, 2, '0', STR_PAD_LEFT), $existingRevs, true)) {
                                            $nextNum++;
                                        }
                                        $nextRevSuggested = 'Rev. ' . str_pad((string)$nextNum, 2, '0', STR_PAD_LEFT);
                                    @endphp
                                    @if(!$hasExistingHistories && !$hasNoRev)
                                        <option value="No Rev" selected>No Rev (Original Release)</option>
                                        <option value="{{ $nextRevSuggested }}">{{ $nextRevSuggested }}</option>
                                    @else
                                        <option value="{{ $nextRevSuggested }}" selected>{{ $nextRevSuggested }}</option>
                                    @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kategori Perubahan Revisi <span class="text-danger">*</span></label>
                                    <select name="revision_category" id="selectDfmeaCategory" class="form-control form-select" required>
                                        @if(!$hasExistingHistories)
                                            <option value="new" selected>New (Rilis Baru / Awal)</option>
                                        @endif
                                        <option value="Engineering change request (internal)" {{ $hasExistingHistories ? 'selected' : '' }}>Engineering Change Request (Internal)</option>
                                        <option value="Engineering Change Instruction (costumer)">Engineering Change Instruction (Customer)</option>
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
                                    @php $dfmeaRevEngineer = $doc->responsible_engineer ?: (auth()->user()->name ?? ''); @endphp
                                    <input type="hidden" name="engineer" value="{{ $dfmeaRevEngineer }}">
                                    <input type="text" class="form-control" value="{{ $dfmeaRevEngineer }}" disabled aria-readonly="true" style="background-color: #f1f5f9; color: #475569; opacity: 1; pointer-events: none; user-select: none; caret-color: transparent;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <label class="form-label fw-semibold">Uraian / Catatan Perubahan Revisi</label>
                                    <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Penambahan pengujian kekedapan air pada mold baru..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary fw-semibold" id="btnSubmitDfmeaRev"><i class="fa fa-save me-1"></i> Simpan Revisi</button>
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

    <!-- TABLE SECTION -->
    <form action="{{ route('dfmea.update', $doc->id) }}" method="POST" id="dfmeaForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="replace_all_details" id="replace_all_details" value="0">
        <div class="card mb-3 shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>DFMEA DATA</h6>
            <div class="d-flex align-items-center" style="gap: 8px;">
                @if(\App\Http\Controllers\Dfmea\DfmeaController::canUserExportExcel(auth()->user(), $doc))
                    <a href="{{ route('dfmea.export_excel', $doc->id) }}" class="btn btn-sm btn-outline-success d-flex align-items-center" title="Export Dokumen ke Excel">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                    </a>
                @endif
                @if((!$isFullApproved || $isUnderRevision) && !$canDownloadUnapprovedPdf)
                    <button type="button" class="btn btn-sm d-flex align-items-center" disabled style="background-color: #cbd5e1; color: #64748b; border: 1px solid #94a3b8; border-radius: 6px; cursor: not-allowed; opacity: 0.7;" title="{{ !$isFullApproved ? 'PDF belum dapat diunduh reviewer karena dokumen belum full approved' : 'Dokumen sedang dalam tahap revisi' }}">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </button>
                @else
                    <a href="{{ route('dfmea.export_pdf', $doc->id) }}" class="btn btn-sm btn-outline-danger d-flex align-items-center" title="Export Dokumen ke PDF">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                @endif
                @if($canEditRow)
                    <button type="button" id="btnBatchDeleteDfmeaShow" class="btn btn-sm btn-danger d-none align-items-center" onclick="batchDeleteDfmeaShowRows()" title="Hapus baris yang dipilih">
                        <i class="fa fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCountDfmeaShow">0</span>)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success d-flex align-items-center" data-toggle="modal" data-target="#importDfmeaExcelModal" data-bs-toggle="modal" data-bs-target="#importDfmeaExcelModal" title="Import Data DFMEA dari File Excel">
                        <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addDynamicDfmeaRow()">
                        <i class="bi bi-plus-circle me-1"></i> Add Row
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center dfmea-table">
                    <thead class="table-light">
                        <tr>
                            @if($canEditRow)
                                <th rowspan="2" class="align-middle text-center" style="width: 105px;">
                                    <div class="d-flex flex-column align-items-center justify-content-center" style="gap: 2px;">
                                        <div class="d-flex align-items-center" style="gap: 4px;">
                                            <input type="checkbox" id="checkAllDfmeaShow" class="form-check-input select-all-checkbox m-0" onchange="toggleSelectAllDfmeaShow(this)" title="Pilih Semua Baris" style="cursor: pointer; width: 15px; height: 15px;">
                                            <span style="font-size: 10px; font-weight: 600; color: #64748b;">No</span>
                                        </div>
                                        <span style="font-size: 9.5px; color: #94a3b8; font-weight: 500;">Action</span>
                                    </div>
                                </th>
                            @else
                                <th rowspan="2" class="align-middle text-center" style="width: 45px;">No</th>
                            @endif
                            <th rowspan="2">Part No. / Name / Function</th>
                            <th rowspan="2">Requirement</th>
                            <th rowspan="2">Potential Failure Mode</th>
                            <th rowspan="2">Potential Effect of Failure</th>
                            <th rowspan="2" class="bg-danger-subtle">Sev</th>
                            <th rowspan="2">Class</th>
                            <th rowspan="2">Potential Cause of Failure</th>
                            <th rowspan="2" class="bg-warning-subtle">Occur</th>
                            <th colspan="2" class="bg-primary-subtle">Current Design Control</th>
                            <th rowspan="2" class="bg-warning-subtle">Det</th>
                            <th rowspan="2" class="bg-danger-subtle">S x O</th>
                            <th rowspan="2" class="bg-danger-subtle">RPN</th>
                            <th rowspan="2" class="bg-success-subtle">Recommend Action</th>
                            <th rowspan="2" colspan="2" class="bg-success-subtle">Responsibility / Target Completion Date</th>
                            <th colspan="5" class="bg-info-subtle">Action Result</th>
                        </tr>
                        <tr>
                            <th class="bg-primary-subtle">Preventive Control</th>
                            <th class="bg-primary-subtle">Detective Control</th>
                            <th class="bg-info-subtle">Action Taken</th>
                            <th class="bg-info-subtle">Occ</th>
                            <th class="bg-info-subtle">Det</th>
                            <th class="bg-info-subtle">S x O</th>
                            <th class="bg-info-subtle">RPN</th>
                        </tr>
                    </thead>
                    <tbody id="dfmeaBody">
                        @forelse($doc->details as $detail)
                        @php
                            $sev = (int)($detail->severity ?? 0);
                            $occ = (int)($detail->occurrence ?? 0);
                            $det = (int)($detail->detection ?? 0);
                            $soVal = ($sev > 0 && $occ > 0) ? ($sev * $occ) : '-';

                            $sevAfter = (int)($detail->severity_after ?? $sev);
                            $occAfter = (int)($detail->occurrence_after ?? 0);
                            $detAfter = (int)($detail->detection_after ?? 0);
                            $soAfterVal = ($sevAfter > 0 && $occAfter > 0) ? ($sevAfter * $occAfter) : '-';
                        @endphp
                        <tr class="dfmea-row" id="dfmea-row-{{ $detail->id }}">
                            @if($canEditRow)
                                <td class="text-center align-middle" style="width: 105px;">
                                    <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                                        <input type="checkbox" class="form-check-input dfmea-show-row-cb m-0" data-row-id="{{ $detail->id }}" data-is-existing="true" onchange="updateBatchDeleteBtnDfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                                        <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">{{ $loop->iteration }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                    </div>
                                </td>
                            @else
                                <td class="text-center align-middle">
                                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">{{ $loop->iteration }}</span>
                                </td>
                            @endif
                            <td>
                                <span class="cell-text">{{ $detail->item_function ?? '-' }}</span>
                                <textarea name="details[{{ $detail->id }}][item_function]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->item_function }}</textarea>
                            </td>
                            <td>
                                <span class="cell-text">{{ $detail->requirement ?? '-' }}</span>
                                <textarea name="details[{{ $detail->id }}][requirement]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->requirement }}</textarea>
                            </td>
                            <td>
                                <span class="cell-text">{{ $detail->failure_mode ?? '-' }}</span>
                                <textarea name="details[{{ $detail->id }}][failure_mode]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->failure_mode }}</textarea>
                            </td>
                                <td>
                                    <span class="cell-text">{{ $detail->potential_effect ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][potential_effect]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->potential_effect }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->severity ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][severity]" value="{{ $detail->severity }}" class="form-control form-control-sm severity-input col-score cell-input d-none" min="1" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->classification ?? '-' }}</span>
                                    <input type="text" name="details[{{ $detail->id }}][classification]" value="{{ $detail->classification }}" class="form-control form-control-sm col-score cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->potential_cause ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][potential_cause]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->potential_cause }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->occurrence ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][occurrence]" value="{{ $detail->occurrence }}" class="form-control form-control-sm occurrence-input col-score cell-input d-none" min="1" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->current_prevention ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][current_prevention]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->current_prevention }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->current_detection ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][current_detection]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->current_detection }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->detection ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][detection]" value="{{ $detail->detection }}" class="form-control form-control-sm detection-input col-score cell-input d-none" min="1" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $soVal }}</span>
                                    <input type="text" class="form-control form-control-sm so-result text-center fw-bold col-so cell-input d-none" value="{{ $soVal }}" readonly>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->rpn ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][rpn]" value="{{ $detail->rpn }}" class="form-control form-control-sm rpn-result col-so cell-input d-none" readonly>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->recommended_action ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][recommended_action]" class="form-control form-control-sm col-text-xl cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->recommended_action }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->responsibility ?? '-' }}</span>
                                    <input type="text" name="details[{{ $detail->id }}][responsibility]" value="{{ $detail->responsibility }}" class="form-control form-control-sm col-text-md cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->target_date ?? '-' }}</span>
                                    <input type="date" name="details[{{ $detail->id }}][target_date]" value="{{ $detail->target_date }}" class="form-control form-control-sm col-date cell-input d-none">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->action_taken ?? '-' }}</span>
                                    <textarea name="details[{{ $detail->id }}][action_taken]" class="form-control form-control-sm col-text-xl cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">{{ $detail->action_taken }}</textarea>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->occurrence_after ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][occurrence_after]" value="{{ $detail->occurrence_after }}" class="form-control form-control-sm occurrence-after-input col-score cell-input d-none" min="1" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->detection_after ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][detection_after]" value="{{ $detail->detection_after }}" class="form-control form-control-sm detection-after-input col-score cell-input d-none" min="1" max="10">
                                </td>
                                <td>
                                    <span class="cell-text">{{ $soAfterVal }}</span>
                                    <input type="text" class="form-control form-control-sm so-after-result text-center fw-bold col-so cell-input d-none" value="{{ $soAfterVal }}" readonly>
                                </td>
                                <td>
                                    <span class="cell-text">{{ $detail->rpn_after ?? '-' }}</span>
                                    <input type="number" name="details[{{ $detail->id }}][rpn_after]" value="{{ $detail->rpn_after }}" class="form-control form-control-sm rpn-after-result col-so cell-input d-none" readonly>
                                </td>
                        </tr>
                        @empty
                            <tr class="no-data-row"><td colspan="{{ $canEditRow ? 21 : 20 }}" class="text-muted py-3">No data rows</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($canEditRow)
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap" id="dfmeaTableActionFooter" style="gap: 10px;">
                <div class="small text-muted">
                    <i class="fa fa-info-circle me-1 text-primary"></i>
                    Klik tombol <strong>Edit</strong> pada baris untuk mengubah data tabel, atau tombol <strong>Add Row</strong> / <strong>Import Excel</strong> untuk menambah data baru.
                </div>
                <div class="d-flex align-items-center flex-wrap ms-auto" style="gap: 10px;">
                    <button type="button" id="btnCancelEditBottom" onclick="cancelTableEdit()" class="btn btn-outline-secondary px-4 py-2 fw-semibold d-none">
                        <i class="bi bi-x-circle me-1"></i> Batal Edit
                    </button>
                    <button type="button" id="btnSaveDataBottom" onclick="submitDfmeaShowTable()" class="btn btn-success px-4 py-2 fw-semibold shadow-sm d-none">
                        <i class="bi bi-save me-1"></i> Save Data
                    </button>
                </div>
            </div>
        @endif
    </div>
</form>

    {{-- ========================= --}}
    {{-- SECTION APPROVAL DFMEA   --}}
    {{-- ========================= --}}
    @php
        use Illuminate\Support\Facades\Auth;

        $approvals      = $doc->approvals;
        $approvalStatus = $doc->approval_status ?? 'pending';
        $canApproveNow  = Auth::check() ? $doc->canUserApproveNow(Auth::user()) : false;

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

        $step1 = $approvals->where('step', 1)->first();
        $step2 = $approvals->where('step', 2)->first();

        $myPendingApproval = $approvals->where('user_id', Auth::id())->where('status', 'pending')->first();
    @endphp

    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-dark fs-6">Approval Progress</h6>
        </div>
        <div class="card-body p-4">
            
            {{-- HORIZONTAL STEPPER PROGRESS BAR (Change Request Style) --}}
            <div class="cr-stepper-wrapper mb-4">
                <div class="cr-stepper-bar">
                    @foreach($approvals->sortBy('step') as $apv)
                        @php
                            $isApvApproved = $apv->status === 'approved';
                            $isApvRejected = $apv->status === 'rejected';
                            $isApvPending  = $apv->status === 'pending';
                            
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
                                <div class="cr-step-status cr-step-status--{{ $apv->status }}">
                                    @if($isApvApproved)
                                        Approved
                                    @elseif($isApvRejected)
                                        Rejected
                                    @else
                                        Waiting
                                    @endif
                                </div>
                                @if($apv->notes)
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
                        <button type="button" class="btn btn-success px-4 py-2 fw-semibold" onclick="openApproveModal({{ $doc->id }})">
                            <i class="fa fa-check me-1"></i> Approve
                        </button>
                        <button type="button" class="btn btn-danger px-4 py-2 fw-semibold" onclick="openRejectModal({{ $doc->id }})">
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

                    <a href="{{ route('dfmea.index') }}" class="btn btn-back-sidebar px-4 py-2 fw-semibold">
                        Back
                    </a>
                </div>
            </div>

        </div>
    </div>


{{-- ── MODAL APPROVE ── --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Konfirmasi Approve</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="approveForm" method="POST" action="" onsubmit="let b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerHTML='<i class=\'fa fa-spinner fa-spin me-1\'></i> Processing...'; }">
                @csrf
                <div class="modal-body">
                    <p class="fs-5">Apakah Anda yakin ingin <strong>Approve</strong> DFMEA ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Ya, Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── MODAL REJECT ── --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Reject dengan Alasan</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <label class="form-label fw-semibold">Alasan Reject <span class="text-danger">*</span></label>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Tuliskan alasan mengapa dokumen ini ditolak..." required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Reject Document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL IMPORT EXCEL DFMEA DATA -->
<div class="modal fade text-start" id="importDfmeaExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="dfmeaImportExcelForm" enctype="multipart/form-data" onsubmit="submitDfmeaExcelImport(event)">
                @csrf
                <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="modal-title fw-bold d-flex align-items-center mb-0 text-white">
                        <i class="fa fa-file-excel-o m-r-xs" style="font-size: 16px;"></i>
                        <span>Import Data DFMEA dari Excel</span>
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
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan datanya langsung dimasukkan ke dalam tabel DFMEA secara otomatis.</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-excel-o text-success m-r-xs" style="font-size: 15px;"></i>
                            <span class="text-dark small fw-semibold">Format Resmi PT X:</span>
                        </div>
                        <a href="{{ route('dfmea.template_excel') }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center font-bold px-3 py-1" style="border-radius: 6px; font-size: 12px;">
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
                            <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>150 MB</strong>)</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                        <i class="fa fa-times-circle m-r-xs"></i> Batal
                    </button>
                    <button type="submit" id="btnSubmitImportExcel" class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm" style="border-radius: 6px;">
                        <i class="fa fa-cloud-upload m-r-xs"></i> Upload & Sync Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('stylesheets')
<style>
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}
.detail-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.detail-value {
    font-size: 0.85rem;
    font-weight: 500;
    color: #1e293b;
    background-color: #f8fafc;
    padding: 0.45rem 0.8rem;
    border-radius: 0.5rem;
    border: 1px solid #e2e8f0;
    min-height: 2.3rem;
    display: flex;
    align-items: center;
    word-break: break-word;
}
.dfmea-table th {
    font-size: 11px;
    vertical-align: middle;
    white-space: nowrap;
}

.dfmea-table input {
    font-size: 12px;
}

.col-text-long {
    min-width: 200px !important;
}
.col-text-xl {
    min-width: 220px !important;
}
.col-text-md {
    min-width: 150px !important;
}
.col-score {
    min-width: 60px !important;
    width: 65px !important;
}
.col-so {
    min-width: 65px !important;
    width: 70px !important;
}
.col-date {
    min-width: 135px !important;
}

.dfmea-table td {
    padding: 4px;
    white-space: nowrap;
}

.dfmea-table textarea.cell-input,
.dfmea-table .new-dynamic-dfmea-row textarea {
    resize: none !important;
    min-height: 38px;
    line-height: 1.35;
    overflow-y: auto;
}

.table-responsive {
    max-height: 70vh;
    overflow: auto;
    contain: layout style;
    will-change: scroll-position;
}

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
</style>
@endpush

@push('scripts')
<script>
function openApproveModal(id) {
    let form = document.getElementById('approveForm');
    form.action = `/dfmea/${id}/approve`;
    var modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}

function openRejectModal(id) {
    let form = document.getElementById('rejectForm');
    form.action = `/dfmea/${id}/reject`;
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}

let newDfmeaCounter = 0;
const currentDocRev = '{{ $doc->revision ?: "No Rev" }}';

function showSaveButtons() {
    const btnBottom = document.getElementById('btnSaveDataBottom');
    const btnCancel = document.getElementById('btnCancelEditBottom');
    if (btnBottom) btnBottom.classList.remove('d-none');
    if (btnCancel) btnCancel.classList.remove('d-none');
}

function hideSaveButtonsIfIdle() {
    const tbody = document.getElementById('dfmeaBody');
    const replaceInput = document.getElementById('replace_all_details');
    const hasReplace = replaceInput && replaceInput.value === '1';
    const hasPending = tbody && tbody.querySelector('tr.dfmea-row.is-editing, tr.new-dynamic-dfmea-row');
    if (!hasReplace && !hasPending) {
        const btnBottom = document.getElementById('btnSaveDataBottom');
        const btnCancel = document.getElementById('btnCancelEditBottom');
        if (btnBottom) btnBottom.classList.add('d-none');
        if (btnCancel) btnCancel.classList.add('d-none');
    }
}

function cancelTableEdit() {
    window.handleCancelTableEdit({
        replaceAllInputId: 'replace_all_details',
        tbodyId: 'dfmeaBody',
        existingRowSelector: 'tr.dfmea-row.is-editing',
        newRowSelector: 'tr.new-dynamic-dfmea-row',
        btnCancelId: 'btnCancelEditBottom',
        btnSaveId: 'btnSaveDataBottom',
        afterRevert: () => {
            document.querySelectorAll('#dfmeaBody tr.dfmea-row .btn-edit-cell').forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
                btn.setAttribute('title', 'Edit baris ini');
            });
            if (typeof reindexDfmeaShowRows === 'function') reindexDfmeaShowRows();
            if (typeof updateBatchDeleteBtnDfmeaShow === 'function') updateBatchDeleteBtnDfmeaShow();
            const tbody = document.getElementById('dfmeaBody');
            if (tbody && tbody.querySelectorAll('tr').length === 0) {
                tbody.innerHTML = `<tr class="no-data-row"><td colspan="{{ $canEditRow ? 21 : 20 }}" class="text-muted py-3">No data rows</td></tr>`;
            }
        }
    });
}

function packDfmeaShowDetailsJson(form) {
    let payload = {
        details: {},
        new_details: {}
    };

    const parseAndSet = (group, input) => {
        const m = input.name.match(/^(details|new_details)\[([^\]]+)\]\[([^\]]+)\]$/);
        if (!m) return;
        const id = m[2];
        const field = m[3];
        if (!payload[group][id]) payload[group][id] = {};
        payload[group][id][field] = input.value;
    };

    form.querySelectorAll('#dfmeaBody tr.is-editing [name^="details["]').forEach(input => {
        parseAndSet('details', input);
    });
    form.querySelectorAll('#dfmeaBody [name^="new_details["]').forEach(input => {
        parseAndSet('new_details', input);
    });

    let hiddenInput = form.querySelector('input[name="details_json_payload"]');
    if (!hiddenInput) {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'details_json_payload';
        form.appendChild(hiddenInput);
    }
    hiddenInput.value = JSON.stringify(payload);

    // Disable original inputs to bypass max_input_vars
    const inputsToDisable = form.querySelectorAll('input[name^="details["], textarea[name^="details["], select[name^="details["], input[name^="new_details["], textarea[name^="new_details["], select[name^="new_details["]');
    inputsToDisable.forEach(input => input.disabled = true);
}

function submitDfmeaShowTable() {
    const form = document.getElementById('dfmeaForm');
    if (!form) return;

    const editingRowsCount = document.querySelectorAll('#dfmeaBody tr.dfmea-row.is-editing').length;
    const newRowsCount = document.querySelectorAll('#dfmeaBody tr.new-dynamic-dfmea-row').length;
    const replaceInput = document.getElementById('replace_all_details');
    const isReplaceAll = replaceInput && replaceInput.value === '1';

    if (!isReplaceAll && editingRowsCount === 0 && newRowsCount === 0) {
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
        ? 'Apakah Anda yakin ingin menyimpan dan mengganti seluruh data DFMEA dengan hasil import?'
        : (newRowsCount > 0
            ? `Apakah Anda yakin ingin menyimpan ${newRowsCount} baris baru dan perubahan tabel DFMEA?`
            : 'Apakah Anda yakin ingin menyimpan perubahan data pada tabel DFMEA?');

    const executeSubmit = () => {
        const btn = document.getElementById('btnSaveDataBottom');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
        }
        packDfmeaShowDetailsJson(form);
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

const showDfmeaFormEl = document.getElementById('dfmeaForm');
if (showDfmeaFormEl) {
    showDfmeaFormEl.addEventListener('submit', function() {
        packDfmeaShowDetailsJson(showDfmeaFormEl);
    });
}

function focusRowInput(btnOrRow) {
    const row = btnOrRow.matches('tr') ? btnOrRow : btnOrRow.closest('tr');
    if (!row) return;

    const editBtn = row.querySelector('.btn-edit-cell');
    const isCurrentlyEditing = row.classList.contains('is-editing');

    if (isCurrentlyEditing) {
        row.classList.remove('is-editing');
        row.querySelectorAll('.cell-text').forEach(el => el.classList.remove('d-none'));
        row.querySelectorAll('.cell-input').forEach(el => el.classList.add('d-none'));
        if (editBtn) {
            editBtn.classList.remove('btn-primary');
            editBtn.classList.add('btn-outline-primary');
            editBtn.setAttribute('title', 'Edit baris ini');
        }
        hideSaveButtonsIfIdle();
        return;
    }

    row.classList.add('is-editing');
    row.querySelectorAll('.cell-text').forEach(el => el.classList.add('d-none'));
    row.querySelectorAll('.cell-input').forEach(el => {
        el.classList.remove('d-none');
    });
    if (editBtn) {
        editBtn.classList.remove('btn-outline-primary');
        editBtn.classList.add('btn-primary');
        editBtn.setAttribute('title', 'Kunci baris');
    }

    showSaveButtons();

    const firstInput = row.querySelector('textarea:not([readonly]), input:not([readonly])');
    if (firstInput) {
        firstInput.focus();
        firstInput.select();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const dfmeaTbody = document.getElementById('dfmeaBody');
    if (dfmeaTbody) {
        dfmeaTbody.addEventListener('input', function(e) {
            const tr = e.target.closest('tr.dfmea-row');
            if (tr && !e.target.classList.contains('dfmea-show-row-cb')) {
                tr.classList.add('is-editing');
            }
        });
    }
});

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// Toggle Select All for DFMEA Show
function toggleSelectAllDfmeaShow(masterCb) {
    const tbody = document.getElementById('dfmeaBody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.dfmea-show-row-cb');
    checkboxes.forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateBatchDeleteBtnDfmeaShow();
}

// Update batch delete button in DFMEA Show
function updateBatchDeleteBtnDfmeaShow() {
    const tbody = document.getElementById('dfmeaBody');
    if (!tbody) return;
    const checked = tbody.querySelectorAll('.dfmea-show-row-cb:checked');
    const total = tbody.querySelectorAll('.dfmea-show-row-cb');
    const btn = document.getElementById('btnBatchDeleteDfmeaShow');
    const countSpan = document.getElementById('selectedCountDfmeaShow');
    const masterCb = document.getElementById('checkAllDfmeaShow');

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

// Batch delete selected rows in DFMEA Show
function batchDeleteDfmeaShowRows() {
    const tbody = document.getElementById('dfmeaBody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.dfmea-show-row-cb:checked'));
    if (checkedBoxes.length === 0) return;

    const performDelete = async () => {
        const existingIds = [];
        const dynamicRows = [];

        checkedBoxes.forEach(cb => {
            const rowId = cb.dataset.rowId;
            const isExisting = cb.dataset.isExisting === 'true';
            if (isExisting && rowId) {
                existingIds.push(rowId);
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
                    await fetch(`/dfmea/detail/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });
                    const tr = document.getElementById(`dfmea-row-${id}`);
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

        reindexDfmeaShowRows();
        updateBatchDeleteBtnDfmeaShow();
        showSaveButtons();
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

function addDynamicDfmeaRow() {
    newDfmeaCounter++;
    const tbody = document.getElementById('dfmeaBody');
    const noData = tbody.querySelector('.no-data-row');
    if (noData) noData.remove();

    const tr = document.createElement('tr');
    tr.className = 'dfmea-row new-dynamic-row';
    tr.innerHTML = `
        <td class="text-center align-middle" style="width: 105px;">
            <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                <input type="checkbox" class="form-check-input dfmea-show-row-cb m-0" data-row-id="${newDfmeaCounter}" data-is-existing="false" onchange="updateBatchDeleteBtnDfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">${newDfmeaCounter}</span>
                <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                    <i class="fa fa-pencil"></i>
                </button>
            </div>
        </td>
        <td><textarea name="new_details[${newDfmeaCounter}][item_function]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><textarea name="new_details[${newDfmeaCounter}][requirement]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><textarea name="new_details[${newDfmeaCounter}][failure_mode]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><textarea name="new_details[${newDfmeaCounter}][potential_effect]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][severity]" class="form-control form-control-sm severity-input col-score" min="1" max="10"></td>
        <td><input type="text" name="new_details[${newDfmeaCounter}][classification]" class="form-control form-control-sm col-score"></td>
        <td><textarea name="new_details[${newDfmeaCounter}][potential_cause]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][occurrence]" class="form-control form-control-sm occurrence-input col-score" min="1" max="10"></td>
        <td><textarea name="new_details[${newDfmeaCounter}][current_prevention]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><textarea name="new_details[${newDfmeaCounter}][current_detection]" class="form-control form-control-sm col-text-long" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][detection]" class="form-control form-control-sm detection-input col-score" min="1" max="10"></td>
        <td><input type="text" class="form-control form-control-sm so-result text-center fw-bold col-so" value="-" readonly></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][rpn]" class="form-control form-control-sm rpn-result col-so" readonly></td>
        <td><textarea name="new_details[${newDfmeaCounter}][recommended_action]" class="form-control form-control-sm col-text-xl" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><input type="text" name="new_details[${newDfmeaCounter}][responsibility]" class="form-control form-control-sm col-text-md"></td>
        <td><input type="date" name="new_details[${newDfmeaCounter}][target_date]" class="form-control form-control-sm col-date"></td>
        <td><textarea name="new_details[${newDfmeaCounter}][action_taken]" class="form-control form-control-sm col-text-xl" rows="2" style="resize: vertical; min-height: 38px;"></textarea></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][occurrence_after]" class="form-control form-control-sm occurrence-after-input col-score" min="1" max="10"></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][detection_after]" class="form-control form-control-sm detection-after-input col-score" min="1" max="10"></td>
        <td><input type="text" class="form-control form-control-sm so-after-result text-center fw-bold col-so" value="-" readonly></td>
        <td><input type="number" name="new_details[${newDfmeaCounter}][rpn_after]" class="form-control form-control-sm rpn-after-result col-so" readonly></td>
    `;
    tbody.appendChild(tr);
    reindexDfmeaShowRows();
    updateBatchDeleteBtnDfmeaShow();
    showSaveButtons();
    tr.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

document.addEventListener('input', function(e) {
    if (e.target.matches('.severity-input, .occurrence-input, .detection-input, .occurrence-after-input, .detection-after-input')) {
        const row = e.target.closest('tr');
        if (!row) return;

        const sevInput = row.querySelector('.severity-input');
        const occInput = row.querySelector('.occurrence-input');
        const detInput = row.querySelector('.detection-input');
        const soResult = row.querySelector('.so-result');
        const rpnResult = row.querySelector('.rpn-result');

        const s = parseInt(sevInput?.value) || 0;
        const o = parseInt(occInput?.value) || 0;
        const d = parseInt(detInput?.value) || 0;

        if (soResult) {
            soResult.value = (s > 0 && o > 0) ? (s * o) : '-';
        }
        if (rpnResult) {
            rpnResult.value = (s > 0 && o > 0 && d > 0) ? (s * o * d) : '';
        }

        const occAfterInput = row.querySelector('.occurrence-after-input');
        const detAfterInput = row.querySelector('.detection-after-input');
        const soAfterResult = row.querySelector('.so-after-result');
        const rpnAfterResult = row.querySelector('.rpn-after-result');

        const oAfter = parseInt(occAfterInput?.value) || 0;
        const dAfter = parseInt(detAfterInput?.value) || 0;

        if (soAfterResult) {
            soAfterResult.value = (s > 0 && oAfter > 0) ? (s * oAfter) : '-';
        }
        if (rpnAfterResult) {
            rpnAfterResult.value = (s > 0 && oAfter > 0 && dAfter > 0) ? (s * oAfter * dAfter) : '';
        }
    }
});

function removeDynamicDfmeaRow(btn) {
    btn.closest('tr').remove();
    reindexDfmeaShowRows();
    updateBatchDeleteBtnDfmeaShow();
}

function reindexDfmeaShowRows() {
    const tbody = document.getElementById('dfmeaBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.dfmea-row');
    rows.forEach((tr, index) => {
        const badge = tr.querySelector('.row-index-badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
}

function deleteExistingDfmeaRow(detailId) {
    if (!confirm('Apakah Anda yakin ingin menghapus baris data ini dari database?')) return;
    
    fetch(`/dfmea/detail/${detailId}`, {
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
            const row = document.getElementById(`dfmea-row-${detailId}`);
            if (row) {
                row.remove();
                reindexDfmeaShowRows();
                updateBatchDeleteBtnDfmeaShow();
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

function submitDfmeaExcelImport(e) {
    e.preventDefault();
    const form = e.target;
    const fileInput = form.querySelector('input[name="file"]');
    
    if (fileInput && fileInput.files && fileInput.files[0]) {
        const file = fileInput.files[0];
        const maxSize = 150 * 1024 * 1024; // 150 MB in bytes
        if (file.size > maxSize) {
            alert('Ukuran file Excel melebihi batas maksimal 150 MB (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB). Silakan gunakan file dengan ukuran maksimal 150 MB.');
            return;
        }
    }

    const btn = document.getElementById('btnSubmitImportExcel');
    const formData = new FormData(form);

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Membaca Excel...';

    fetch('{{ route("dfmea.import_excel") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cloud-arrow-up me-1"></i> Upload & Sync Tabel';

        if (!res.success) {
            // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
            const modalEl = document.getElementById('importDfmeaExcelModal');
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

            const title = res.error_type === 'INVALID_TEMPLATE' ? 'Format Template Excel Tidak Sesuai!' : 'Gagal Mengimpor Excel';
            const message = res.message || 'File Excel yang Anda unggah tidak sesuai dengan format template resmi DFMEA.';
            const downloadUrl = res.template_url || '{{ route("dfmea.template_excel") }}';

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

            if (fileInput) fileInput.value = '';
            return;
        }

        const tbody = document.getElementById('dfmeaBody');
        tbody.innerHTML = ''; // Ganti total (replace mode) seluruh baris lama
        newDfmeaCounter = 0;

        const replaceInput = document.getElementById('replace_all_details');
        if (replaceInput) {
            replaceInput.value = '1';
        }

        res.data.forEach(item => {
            newDfmeaCounter++;

            // Split combined responsibility/date if needed (fallback)
            let respVal = (item.responsibility || '').trim();
            let targetDateVal = (item.target_date || '').trim();

            if (!targetDateVal && respVal) {
                const dateMatches = respVal.match(/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/g);
                if (dateMatches && dateMatches.length > 0) {
                    const validDates = [];
                    dateMatches.forEach(dm => {
                        const rawD = dm.replace(/[\/\.]/g, '-');
                        const parsedT = Date.parse(rawD);
                        if (!isNaN(parsedT)) {
                            const dObj = new Date(parsedT);
                            const yyyy = dObj.getFullYear();
                            const mm = String(dObj.getMonth() + 1).padStart(2, '0');
                            const dd = String(dObj.getDate()).padStart(2, '0');
                            validDates.push(`${yyyy}-${mm}-${dd}`);
                        }
                    });
                    if (validDates.length > 0) {
                        validDates.sort();
                        targetDateVal = validDates[validDates.length - 1];
                    }
                    respVal = respVal.replace(/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/g, '');
                }
            }
            respVal = respVal.split(/[\r\n]+/).map(s => s.replace(/^[ \t\n\r\/\-|、:,;]+|[ \t\n\r\/\-|、:,;]+$/g, '')).filter(Boolean).join(', ');

            const tr = document.createElement('tr');
            tr.className = 'dfmea-row new-dynamic-row';
            tr.innerHTML = `
                <td class="text-center align-middle" style="width: 105px;">
                    <div class="d-flex align-items-center justify-content-center" style="gap: 5px;">
                        <input type="checkbox" class="form-check-input dfmea-show-row-cb m-0" data-row-id="${newDfmeaCounter}" data-is-existing="false" onchange="updateBatchDeleteBtnDfmeaShow()" style="cursor: pointer; width: 15px; height: 15px;">
                        <span class="badge bg-secondary-subtle text-dark border px-1 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 22px; border-color: #cbd5e1 !important;">${newDfmeaCounter}</span>
                        <button type="button" class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris ini">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </div>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.item_function || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][item_function]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.item_function || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.requirement || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][requirement]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.requirement || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.failure_mode || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][failure_mode]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.failure_mode || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.potential_effect || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][potential_effect]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.potential_effect || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${item.severity || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][severity]" value="${item.severity || ''}" class="form-control form-control-sm severity-input col-score cell-input d-none" min="1" max="10">
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.classification || '-')}</span>
                    <input type="text" name="new_details[${newDfmeaCounter}][classification]" value="${escapeHtml(item.classification || '')}" class="form-control form-control-sm col-score cell-input d-none">
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.potential_cause || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][potential_cause]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.potential_cause || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${item.occurrence || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][occurrence]" value="${item.occurrence || ''}" class="form-control form-control-sm occurrence-input col-score cell-input d-none" min="1" max="10">
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.current_prevention || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][current_prevention]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.current_prevention || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.current_detection || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][current_detection]" class="form-control form-control-sm col-text-long cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.current_detection || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${item.detection || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][detection]" value="${item.detection || ''}" class="form-control form-control-sm detection-input col-score cell-input d-none" min="1" max="10">
                </td>
                <td>
                    <span class="cell-text fw-bold text-center">${item.so_val || '-'}</span>
                    <input type="text" class="form-control form-control-sm so-result text-center fw-bold col-so cell-input d-none" value="${item.so_val || '-'}" readonly>
                </td>
                <td>
                    <span class="cell-text fw-bold text-center">${item.rpn_val || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][rpn]" value="${item.rpn_val || ''}" class="form-control form-control-sm rpn-result col-so cell-input d-none" readonly>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.recommended_action || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][recommended_action]" class="form-control form-control-sm col-text-xl cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.recommended_action || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(respVal || '-')}</span>
                    <input type="text" name="new_details[${newDfmeaCounter}][responsibility]" value="${escapeHtml(respVal)}" class="form-control form-control-sm col-text-md cell-input d-none">
                </td>
                <td>
                    <span class="cell-text">${targetDateVal || '-'}</span>
                    <input type="date" name="new_details[${newDfmeaCounter}][target_date]" value="${targetDateVal}" class="form-control form-control-sm col-date cell-input d-none">
                </td>
                <td>
                    <span class="cell-text">${escapeHtml(item.action_taken || '-')}</span>
                    <textarea name="new_details[${newDfmeaCounter}][action_taken]" class="form-control form-control-sm col-text-xl cell-input d-none" rows="2" style="resize: vertical; min-height: 38px;">${escapeHtml(item.action_taken || '')}</textarea>
                </td>
                <td>
                    <span class="cell-text">${item.occurrence_after || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][occurrence_after]" value="${item.occurrence_after || ''}" class="form-control form-control-sm occurrence-after-input col-score cell-input d-none" min="1" max="10">
                </td>
                <td>
                    <span class="cell-text">${item.detection_after || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][detection_after]" value="${item.detection_after || ''}" class="form-control form-control-sm detection-after-input col-score cell-input d-none" min="1" max="10">
                </td>
                <td>
                    <span class="cell-text fw-bold text-center">${item.so_after_val || '-'}</span>
                    <input type="text" class="form-control form-control-sm so-after-result text-center fw-bold col-so cell-input d-none" value="${item.so_after_val || '-'}" readonly>
                </td>
                <td>
                    <span class="cell-text fw-bold text-center">${item.rpn_after_val || '-'}</span>
                    <input type="number" name="new_details[${newDfmeaCounter}][rpn_after]" value="${item.rpn_after_val || ''}" class="form-control form-control-sm rpn-after-result col-so cell-input d-none" readonly>
                </td>
            `;
            tbody.appendChild(tr);
        });

        reindexDfmeaShowRows();
        showSaveButtons();

        // Close modal safely across jQuery and Bootstrap
        const modalEl = document.getElementById('importDfmeaExcelModal');
        try {
            if (window.$ && typeof $(modalEl).modal === 'function') {
                $(modalEl).modal('hide');
            } else if (window.bootstrap && window.bootstrap.Modal) {
                if (typeof window.bootstrap.Modal.getInstance === 'function') {
                    const modalObj = window.bootstrap.Modal.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
                    modalObj.hide();
                } else if (typeof window.bootstrap.Modal === 'function') {
                    new window.bootstrap.Modal(modalEl).hide();
                }
            }
        } catch (err) {}
        try {
            const closeBtn = modalEl ? modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]') : null;
            if (closeBtn && modalEl && modalEl.classList.contains('show')) {
                closeBtn.click();
            }
        } catch (e) {}

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: res.message || 'Data Excel berhasil disinkronkan ke tabel!',
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(res.message);
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cloud-arrow-up me-1"></i> Upload & Sync Tabel';
        console.error(err);

        // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
        const modalEl = document.getElementById('importDfmeaExcelModal');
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
                text: 'Terjadi kesalahan server saat membaca file Excel.',
                confirmButtonColor: '#1ab394'
            });
        } else {
            alert('Terjadi kesalahan server saat membaca file Excel.');
        }
    });
}

// Form submit handler for DFMEA Revision Modal (Validation + SweetAlert Confirm + Loading Indicator)
const formAddDfmeaRev = document.getElementById('formAddDfmeaRev');
if (formAddDfmeaRev) {
    const addModalDfEl = document.getElementById('addDfmeaRevModal');
    if (addModalDfEl) {
        addModalDfEl.addEventListener('show.bs.modal', function() {
            const select = document.getElementById('selectDfmeaRevision');
            if (select && select.selectedOptions.length && select.selectedOptions[0].disabled) {
                for (let i = 0; i < select.options.length; i++) {
                    if (!select.options[i].disabled) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }
            const catSelect = document.getElementById('selectDfmeaCategory');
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
            formId: 'formAddDfmeaRev',
            revSelectId: 'selectDfmeaRevision',
            catSelectId: 'selectDfmeaCategory',
            submitBtnId: 'btnSubmitDfmeaRev'
        });
    }
}
</script>
@endpush

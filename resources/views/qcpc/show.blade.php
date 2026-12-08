@extends('layouts.app-master')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Detail QCPC Document</h5>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <span class="badge fs-6" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 6px 12px; border-radius: 6px;">
                <i class="fa fa-file-text-o mr-1 text-primary"></i> {{ $doc->document_number }}
            </span>
        </div>
    </div>

    <!-- Header Input Info (Readonly mostly, edit in separate view) -->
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

            <div class="row g-3">
                <div class="col-md-3"><strong>Document Number:</strong> <br> {{ $doc->document_number }}</div>
                <div class="col-md-3"><strong>Publish Date:</strong> <br> {{ $doc->publish_date }}</div>
                <div class="col-md-3"><strong>Page:</strong> <br> {{ $doc->page ?? '-' }}</div>
                <div class="col-md-3"><strong>Customer:</strong> <br> {{ $doc->customer_name }}</div>
                
                <div class="col-md-3 mt-3"><strong>Part Name:</strong> <br> {{ $doc->part_name }}</div>
                <div class="col-md-3 mt-3"><strong>Part Number:</strong> <br> {{ $doc->part_number }}</div>
                <div class="col-md-3 mt-3"><strong>Model / Platform:</strong> <br> {{ $doc->model }}</div>
                <div class="col-md-3 mt-3"><strong>Line:</strong> <br> {{ $doc->line }}</div>
                <div class="col-md-3 mt-3"><strong>Revision:</strong> <br> 
                    <span class="badge" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; font-size: 11px;">
                        {{ $doc->revision ?: 'No Rev' }}
                    </span>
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

        $isUnderRevision = $doc->isUnderRevision();
        $isCreator = $authUser && ($doc->created_by == $authUser->id);
        $isPortalCreator = (!$isApproverOfDoc || $isAdmin) && (($canManageRevision ?? false) || \App\Http\Controllers\Qcpc\QcpcController::canUserExportExcel($authUser, $doc) || $isCreator);
        $isFullApproved = ($doc->approval_status === 'approved') || (bool)($doc->is_completed ?? false);
        $canDownloadUnapprovedPdf = !empty($authUser) && $authUser->canDownloadUnapprovedPdf($isPortalCreator, $isApproverOfDoc);
    @endphp

    <!-- REVISION HISTORY & CHECKLIST SECTION -->
    <div class="card mb-4 border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom pt-3 pb-2 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat & Status Catatan Revisi Dokumen</h6>
            <div class="d-flex align-items-center">
                <span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 11px;">
                    Total Revisi: {{ $doc->revisionHistories && $doc->revisionHistories->count() > 0 ? $doc->revisionHistories->count() : 1 }}
                </span>
                @if($canManageRevision)
                    <button type="button" class="btn btn-sm btn-outline-primary ml-3 py-1 px-2" style="font-size: 11px; font-weight: 600; margin-left: 14px !important;" data-toggle="modal" data-target="#addQcpcRevModal" data-bs-toggle="modal" data-bs-target="#addQcpcRevModal">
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
                                    {{ $revItem->revision_date ? \Carbon\Carbon::parse($revItem->revision_date)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    <span class="text-dark">{{ $revItem->description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial process release') }}</span>
                                </td>
                                <td>
                                    <span class="text-dark">{{ $revItem->engineer ?: '-' }}</span>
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
                                        @if(\App\Http\Controllers\Qcpc\QcpcController::canUserExportExcel($authUser, $doc))
                                            <a href="{{ route('qcpc.export_excel', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download Excel untuk revisi {{ $rLabel }}">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>
                                        @endif

                                        @if(($revItem->is_processed && $isFullApproved) || $canDownloadUnapprovedPdf)
                                            <a href="{{ route('qcpc.export_pdf', [$doc->id, 'history_id' => $revItem->id]) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px;" title="Download PDF untuk revisi {{ $rLabel }}">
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
                                                <form action="{{ route('qcpc.toggle_revision', $revItem->id) }}"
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
                                    {{ $doc->publish_date ?: date('d M Y') }}
                                </td>
                                <td>
                                    <span class="text-dark">{{ $doc->revision_description ?: ($itemIsNoRev ? 'Dokumen rilis awal (Original Release)' : 'Initial process release') }}</span>
                                </td>
                                <td>
                                    <span class="text-dark">{{ $doc->creator->name ?? 'Engineer' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 5px 9px; font-size: 11px; border-radius: 5px;">
                                        <i class="fa fa-check-circle me-1"></i> {{ $itemIsNoRev ? 'Original (Active)' : 'Processed' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center flex-wrap justify-content-center" style="gap: 4px;">
                                        @if(\App\Http\Controllers\Qcpc\QcpcController::canUserExportExcel($authUser, $doc))
                                            <a href="{{ route('qcpc.export_excel', $doc->id) }}" class="btn btn-sm" style="background-color: #10b981; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen Excel">
                                                <i class="fa fa-file-excel-o me-1"></i> Excel
                                            </a>
                                        @endif
                                        @if(!$isFullApproved && !$canDownloadUnapprovedPdf)
                                            <button type="button" class="btn btn-sm" disabled style="background-color: #cbd5e1; color: #64748b; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px; cursor: not-allowed; opacity: 0.7;" title="PDF belum dapat diunduh reviewer karena dokumen belum full approved">
                                                <i class="fa fa-file-pdf-o me-1"></i> PDF
                                            </button>
                                        @else
                                            <a href="{{ route('qcpc.export_pdf', $doc->id) }}" class="btn btn-sm" style="background-color: #dc2626; color: #ffffff; padding: 2px 6px; font-size: 10.5px; font-weight: 600; border-radius: 4px;" title="Download Dokumen PDF">
                                                <i class="fa fa-file-pdf-o me-1"></i> PDF
                                            </a>
                                        @endif
                                        @if($canManageRevision)
                                            <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size: 10.5px; padding: 2px 6px !important; font-weight: 600; border-radius: 4px;" data-toggle="modal" data-target="#addQcpcRevModal" data-bs-toggle="modal" data-bs-target="#addQcpcRevModal" title="Edit rincian catatan revisi">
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

    <!-- MODAL TAMBAH REVISI QCPC BARU -->
    <div class="modal fade text-start" id="addQcpcRevModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('qcpc.revision.store') }}" method="POST" id="formAddQcpcRev">
                    @csrf
                    <input type="hidden" name="qcpc_header_id" value="{{ $doc->id }}">
                    <div class="modal-header bg-primary text-white rounded-top-4 border-0 p-3">
                        <h6 class="modal-title fw-bold"><i class="fa fa-plus-circle me-2"></i>Tambah Catatan Revisi QCPC Baru</h6>
                        <button type="button" class="close btn-close btn-close-white text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nomor Revisi <span class="text-danger">*</span></label>
                                    <select name="revision" id="selectQcpcRevision" class="form-control form-select" required>
                                        @php
                                        $existingRevsQc = ($doc->revisionHistories && $doc->revisionHistories->count() > 0) 
                                            ? $doc->revisionHistories->pluck('revision')->map(fn($r) => \App\Services\Revision\DocumentRevisionService::normalizeRevisionString($r))->toArray() 
                                            : [];
                                        $hasExistingHistoriesQc = !empty($existingRevsQc);
                                        $hasNoRevQc = in_array('No Rev', $existingRevsQc, true);
                                        
                                        $nextNumQc = 1;
                                        while (in_array('Rev. ' . str_pad((string)$nextNumQc, 2, '0', STR_PAD_LEFT), $existingRevsQc, true)) {
                                            $nextNumQc++;
                                        }
                                        $nextRevQcSuggested = 'Rev. ' . str_pad((string)$nextNumQc, 2, '0', STR_PAD_LEFT);
                                    @endphp
                                    @if(!$hasExistingHistoriesQc && !$hasNoRevQc)
                                        <option value="No Rev" selected>No Rev (Original Release)</option>
                                        <option value="{{ $nextRevQcSuggested }}">{{ $nextRevQcSuggested }}</option>
                                    @else
                                        <option value="{{ $nextRevQcSuggested }}" selected>{{ $nextRevQcSuggested }}</option>
                                    @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kategori Perubahan Revisi <span class="text-danger">*</span></label>
                                    <select name="revision_category" id="selectQcpcCategory" class="form-control form-select" required>
                                        @if(!$hasExistingHistoriesQc)
                                            <option value="new" selected>New (Rilis Baru / Awal)</option>
                                        @endif
                                        <option value="Engineering change request (internal)" {{ $hasExistingHistoriesQc ? 'selected' : '' }}>Engineering Change Request (Internal)</option>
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
                                    @php $qcpcRevEngineer = $doc->creator->name ?? (auth()->user()->name ?? ''); @endphp
                                    <input type="hidden" name="engineer" value="{{ $qcpcRevEngineer }}">
                                    <input type="text" class="form-control" value="{{ $qcpcRevEngineer }}" disabled aria-readonly="true" style="background-color: #f1f5f9; color: #475569; opacity: 1; pointer-events: none; user-select: none; caret-color: transparent;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <label class="form-label fw-semibold">Uraian / Catatan Perubahan Revisi</label>
                                    <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Penyesuaian standar inspeksi torque..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light rounded-bottom-4 border-0">
                        <button type="button" class="btn btn-secondary px-3" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm" id="btnSubmitQcpcRev"><i class="fa fa-save me-1"></i> Simpan Revisi</button>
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

    <style>
        .qcpc-table {
            min-width: 2350px !important;
            width: 100%;
            table-layout: auto;
        }
        .table-responsive {
            max-height: 72vh;
            overflow-x: auto !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        .qcpc-table textarea.cell-textarea {
            resize: both !important;
            min-height: 42px;
            font-size: 12px;
            line-height: 1.35;
            padding: 5px 8px;
            border-radius: 4px;
            white-space: pre-wrap;
            word-break: break-word;
            box-sizing: border-box;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .qcpc-table textarea.cell-textarea:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
            outline: 0;
        }
        .qcpc-proc-start td {
            border-top: 2px solid #64748b !important;
        }
        .qcpc-proc-sub td {
            border-top: 1px dotted #e2e8f0 !important;
        }
        .qcpc-table td.no-b-bottom {
            border-bottom: 1px solid transparent !important;
        }
        .qcpc-table td.qcpc-sub-empty {
            border-top: 1px solid transparent !important;
            border-bottom: 1px solid transparent !important;
            background-color: #ffffff !important;
        }
        .qcpc-table td.qcpc-sub-last {
            border-top: 1px solid transparent !important;
            background-color: #ffffff !important;
        }
        .qcpc-table td {
            vertical-align: middle;
        }
    </style>

    <!-- TABLE SECTION -->
    <form action="{{ route('qcpc.update', $doc->id) }}" method="POST" id="qcpcForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="replace_all_details" id="replace_all_details" value="0">
        <div class="card mb-3 shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i>QCPC Analysis Data</h6>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    @if(\App\Http\Controllers\Qcpc\QcpcController::canUserExportExcel(auth()->user(), $doc))
                    <a href="{{ route('qcpc.export_excel', $doc->id) }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" title="Export Dokumen ke Excel" style="border-radius: 6px;">
                        <i class="fa fa-file-excel-o mr-1 me-1"></i> Export Excel
                    </a>
                    @endif
                    @if((!$isFullApproved || $isUnderRevision) && !$canDownloadUnapprovedPdf)
                    <button type="button" class="btn btn-sm d-inline-flex align-items-center" disabled style="background-color: #cbd5e1; color: #64748b; border: 1px solid #94a3b8; border-radius: 6px; cursor: not-allowed; opacity: 0.7;" title="{{ !$isFullApproved ? 'PDF belum dapat diunduh reviewer karena dokumen belum full approved' : 'Dokumen sedang dalam tahap revisi' }}">
                        <i class="fa fa-file-pdf-o mr-1 me-1"></i> Export PDF
                    </button>
                    @else
                    <a href="{{ route('qcpc.export_pdf', $doc->id) }}" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" title="Export Dokumen ke PDF" style="border-radius: 6px;">
                        <i class="fa fa-file-pdf-o mr-1 me-1"></i> Export PDF
                    </a>
                    @endif
                    @if($canEditRow)
                        <button type="button" class="btn btn-outline-danger btn-sm d-none" id="btnBatchDeleteQcpcShow" onclick="batchDeleteQcpcShowRows()">
                            <i class="bi bi-trash me-1"></i> Hapus Terpilih (<span id="countSelectedQcpcShow">0</span>)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" data-toggle="modal" data-target="#importQcpcExcelModal" data-bs-toggle="modal" data-bs-target="#importQcpcExcelModal" title="Import Data QCPC dari File Excel" style="border-radius: 6px;">
                            <i class="fa fa-file-excel-o mr-1 me-1"></i> Import Excel
                        </button>
                        <button type="button" class="btn btn-sm text-white fw-semibold" style="background-color: #0d9488; border-color: #0d9488; border-radius: 6px;" onclick="addDynamicQcpcRow()">
                            <i class="fa fa-plus me-1"></i> Add Row
                        </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center qcpc-table">
                        <thead class="table-light">
                            <tr>
                                @if($canEditRow)
                                    <th rowspan="2" class="align-middle bg-light text-muted" style="min-width: 90px; width: 90px;">
                                        <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                                            <input type="checkbox" class="form-check-input mt-0" id="checkAllQcpcShow" onchange="toggleSelectAllQcpcShow(this)" title="Pilih Semua Baris" style="cursor: pointer;">
                                            <span class="small fw-bold text-muted">No</span>
                                        </div>
                                    </th>
                                @else
                                    <th rowspan="2" class="align-middle bg-light text-muted" style="width: 50px; min-width: 50px;">No</th>
                                @endif
                                <th rowspan="2" style="width: 100px; min-width: 100px;">PROCESS FLOW</th>
                                <th rowspan="2" style="width: 170px; min-width: 170px;">PROCESS NAME</th>
                                <th rowspan="2" style="width: 65px; min-width: 65px;">RANK</th>
                                <th rowspan="2" style="width: 170px; min-width: 170px;">BEST CONDITION</th>
                                <th rowspan="2" style="width: 120px; min-width: 120px;">SOURCE</th>
                                <th rowspan="2" style="width: 160px; min-width: 160px;">FAILURE MODE</th>
                                <th rowspan="2" style="width: 130px; min-width: 130px;">FACILITY</th>
                                <th colspan="3" class="bg-primary-subtle">CONTROL POINT</th>
                                <th colspan="5" class="bg-info-subtle">CONTROL INSTRUMENT</th>
                                <th rowspan="2" style="width: 130px; min-width: 130px;">RECORDING PROCESS</th>
                                <th rowspan="2" style="width: 130px; min-width: 130px;">IMPROVEMENT PROCESS</th>
                            </tr>
                            <tr>
                                <th class="bg-primary-subtle" style="width: 130px; min-width: 130px;">EQUIPMENT</th>
                                <th class="bg-primary-subtle" style="width: 160px; min-width: 160px;">PARAMETER CHECK</th>
                                <th class="bg-primary-subtle" style="width: 160px; min-width: 160px;">STANDARD</th>
                                <th class="bg-info-subtle" style="width: 110px; min-width: 110px;">TOOLS</th>
                                <th class="bg-info-subtle" style="width: 100px; min-width: 100px;">METHOD</th>
                                <th class="bg-info-subtle" style="width: 90px; min-width: 90px;">PIC</th>
                                <th class="bg-info-subtle" style="width: 100px; min-width: 100px;">FREQUENCY</th>
                                <th class="bg-info-subtle" style="width: 110px; min-width: 110px;">DOCUMENT</th>
                            </tr>
                        </thead>
                        <tbody id="qcpcBody">
                            @php
                                $detailsCol = $doc->details ? $doc->details->values() : collect();
                                $totalRows = count($detailsCol);
                                $procSpans = [];
                                $condSpans = [];
                                $sourceSpans = [];
                                
                                if (!$canEditRow && $totalRows > 0) {
                                    $pIdx = 0;
                                    while ($pIdx < $totalRows) {
                                        $pName = trim((string)($detailsCol[$pIdx]->process_name ?? ''));
                                        $pStart = $pIdx;
                                        
                                        $pFlow = trim((string)($detailsCol[$pIdx]->process_flow ?? ''));
                                        $pRank = trim((string)($detailsCol[$pIdx]->rank ?? ''));
                                        $pFacility = trim((string)($detailsCol[$pIdx]->facility ?? ''));
                                        $pEquipment = trim((string)($detailsCol[$pIdx]->equipment ?? ''));

                                        while ($pIdx < $totalRows && trim((string)($detailsCol[$pIdx]->process_name ?? '')) === $pName) {
                                            if ($pFlow === '' && trim((string)($detailsCol[$pIdx]->process_flow ?? '')) !== '') {
                                                $pFlow = trim((string)($detailsCol[$pIdx]->process_flow ?? ''));
                                            }
                                            if ($pRank === '' && trim((string)($detailsCol[$pIdx]->rank ?? '')) !== '') {
                                                $pRank = trim((string)($detailsCol[$pIdx]->rank ?? ''));
                                            }
                                            if ($pFacility === '' && trim((string)($detailsCol[$pIdx]->facility ?? '')) !== '') {
                                                $pFacility = trim((string)($detailsCol[$pIdx]->facility ?? ''));
                                            }
                                            if ($pEquipment === '' && trim((string)($detailsCol[$pIdx]->equipment ?? '')) !== '') {
                                                $pEquipment = trim((string)($detailsCol[$pIdx]->equipment ?? ''));
                                            }
                                            $pIdx++;
                                        }
                                        $pSpan = $pIdx - $pStart;
                                        for ($k = $pStart; $k < $pIdx; $k++) {
                                            $procSpans[$k] = [
                                                'is_first'  => ($k === $pStart),
                                                'is_last'   => ($k === $pIdx - 1),
                                                'span'      => $pSpan,
                                                'process'   => $pName,
                                                'flow'      => $pFlow,
                                                'rank'      => $pRank,
                                                'facility'  => $pFacility,
                                                'equipment' => $pEquipment,
                                            ];
                                        }

                                        // Sub-group for best_condition + failure_mode inside this process block
                                        $cIdx = $pStart;
                                        while ($cIdx < $pIdx) {
                                            $cCond = trim((string)($detailsCol[$cIdx]->best_condition ?? ''));
                                            $cSource = trim((string)($detailsCol[$cIdx]->source ?? ''));
                                            $cFm = trim((string)($detailsCol[$cIdx]->failure_mode ?? ''));
                                            $cStart = $cIdx;
                                            while (
                                                $cIdx < $pIdx &&
                                                trim((string)($detailsCol[$cIdx]->best_condition ?? '')) === $cCond &&
                                                trim((string)($detailsCol[$cIdx]->failure_mode ?? '')) === $cFm
                                            ) {
                                                if ($cSource === '' && trim((string)($detailsCol[$cIdx]->source ?? '')) !== '') {
                                                    $cSource = trim((string)($detailsCol[$cIdx]->source ?? ''));
                                                }
                                                $cIdx++;
                                            }
                                            $cSpan = $cIdx - $cStart;
                                            for ($k = $cStart; $k < $cIdx; $k++) {
                                                $condSpans[$k] = [
                                                    'is_first' => ($k === $cStart),
                                                    'is_last'  => ($k === $cIdx - 1),
                                                    'span'     => $cSpan,
                                                    'cond'     => $cCond,
                                                    'source'   => $cSource,
                                                    'fm'       => $cFm,
                                                ];
                                            }
                                        }

                                        // Sub-group for source inside this process block
                                        $sIdx = $pStart;
                                        while ($sIdx < $pIdx) {
                                            $sVal = trim((string)($detailsCol[$sIdx]->source ?? ''));
                                            $sStart = $sIdx;
                                            while ($sIdx < $pIdx && trim((string)($detailsCol[$sIdx]->source ?? '')) === $sVal) {
                                                $sIdx++;
                                            }
                                            $sSpan = $sIdx - $sStart;
                                            for ($k = $sStart; $k < $sIdx; $k++) {
                                                $sourceSpans[$k] = [
                                                    'is_first' => ($k === $sStart),
                                                    'is_last'  => ($k === $sIdx - 1),
                                                    'span'     => $sSpan,
                                                    'source'   => $sVal,
                                                ];
                                            }
                                        }
                                    }
                                }
                            @endphp

                            @forelse($detailsCol as $idx => $detail)
                                @php
                                    $pInfo = $procSpans[$idx] ?? ['is_first' => true, 'span' => 1, 'process' => '', 'flow' => '', 'rank' => '', 'facility' => '', 'equipment' => ''];
                                    $cInfo = $condSpans[$idx] ?? ['is_first' => true, 'span' => 1, 'cond' => '', 'source' => '', 'fm' => ''];
                                @endphp
                                <tr class="qcpc-row {{ $pInfo['is_first'] ? 'qcpc-proc-start' : 'qcpc-proc-sub' }}" id="qcpc-row-{{ $detail->id }}">
                                    @if($canEditRow)
                                        <td class="text-center align-middle" style="min-width: 90px; width: 90px;">
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <input type="checkbox" class="form-check-input mt-0 qcpc-show-row-cb" data-is-existing="true" data-detail-id="{{ $detail->id }}" onchange="updateBatchDeleteBtnQcpcShow()" style="cursor: pointer;">
                                                <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">{{ $idx + 1 }}</span>
                                                <button type="button" class="btn btn-sm btn-outline-primary p-1 btn-edit-cell" style="font-size: 11px; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger p-1 btn-delete-row" style="font-size: 11px; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;" onclick="deleteSingleRowQcpcShow(this)" title="Hapus baris ini">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <select name="details[{{ $detail->id }}][process_flow]" class="form-select form-select-sm text-center fw-bold" style="min-width: 125px; height: 100%;" disabled>
                                                <option value="○ Operasi" {{ (str_contains($detail->process_flow, 'Operasi') || str_contains($detail->process_flow, '○') || empty($detail->process_flow)) && !str_contains($detail->process_flow, 'Garis') && !str_contains($detail->process_flow, '│') && !str_contains($detail->process_flow, 'putus') && !str_contains($detail->process_flow, 'dash') ? 'selected' : '' }}>○ Operasi</option>
                                                <option value="◇ Inspeksi" {{ (str_contains($detail->process_flow, 'Inspeksi') || str_contains($detail->process_flow, '◇')) ? 'selected' : '' }}>◇ Inspeksi</option>
                                                <option value="▽ Penyimpanan" {{ (str_contains($detail->process_flow, 'Penyimpanan') || str_contains($detail->process_flow, '▽')) ? 'selected' : '' }}>▽ Penyimpanan</option>
                                                <option value="⇨ Transportasi" {{ (str_contains($detail->process_flow, 'Transportasi') || str_contains($detail->process_flow, '⇨')) ? 'selected' : '' }}>⇨ Transportasi</option>
                                                <option value="│ Garis Alur (Lanjutan)" {{ str_contains($detail->process_flow, 'Garis') || str_contains($detail->process_flow, '│') || str_contains($detail->process_flow, 'Lanjutan') || str_contains($detail->process_flow, 'putus') || str_contains($detail->process_flow, 'dash') ? 'selected' : '' }}>│ Garis Alur (Lanjutan)</option>
                                            </select>
                                        </td>
                                        <td><textarea name="details[{{ $detail->id }}][process_name]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 140px;" readonly tabindex="-1">{{ $detail->process_name }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][rank]" class="form-control form-control-sm cell-textarea text-center fw-bold" rows="2" style="min-width: 50px; max-width: 65px;" readonly tabindex="-1">{{ $detail->rank }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][best_condition]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 130px;" readonly tabindex="-1">{{ $detail->best_condition }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][source]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 110px;" readonly tabindex="-1">{{ $detail->source }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][failure_mode]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 130px;" readonly tabindex="-1">{{ $detail->failure_mode }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][facility]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 110px;" readonly tabindex="-1">{{ $detail->facility }}</textarea></td>
                                        
                                        <td><textarea name="details[{{ $detail->id }}][equipment]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 110px;" readonly tabindex="-1">{{ $detail->equipment }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][parameter_check]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 130px;" readonly tabindex="-1">{{ $detail->parameter_check }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][standard]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 130px;" readonly tabindex="-1">{{ $detail->standard }}</textarea></td>
                                        
                                        <td><textarea name="details[{{ $detail->id }}][tools]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 110px;" readonly tabindex="-1">{{ $detail->tools }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][method]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 100px;" readonly tabindex="-1">{{ $detail->method }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][pic]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 80px;" readonly tabindex="-1">{{ $detail->pic }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][frequency]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 90px;" readonly tabindex="-1">{{ $detail->frequency }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][document]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 100px;" readonly tabindex="-1">{{ $detail->document }}</textarea></td>
                                        
                                        <td><textarea name="details[{{ $detail->id }}][recording_process]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 110px;" readonly tabindex="-1">{{ $detail->recording_process }}</textarea></td>
                                        <td><textarea name="details[{{ $detail->id }}][improvement_process]" class="form-control form-control-sm cell-textarea" rows="2" style="min-width: 120px;" readonly tabindex="-1">{{ $detail->improvement_process }}</textarea></td>
                                    @else
                                        <!-- No -->
                                        <td class="text-center align-middle" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; width: 50px; min-width: 50px;">
                                            <span class="badge bg-secondary-subtle text-dark border px-2 py-1" style="font-size: 11px; font-weight: 700; min-width: 26px; border-color: #cbd5e1 !important;">{{ $idx + 1 }}</span>
                                        </td>

                                                                                <!-- Process Flow -->
                                        <td class="text-center align-middle bg-white" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 90px; width: 90px; padding: 0 !important; height: 100%; position: relative;">
                                            @php
                                                $flow = trim((string)($detail->process_flow ?: ($pInfo['flow'] ?? '')));
                                                $isLine = str_contains($flow, 'Garis') || str_contains($flow, '│') || str_contains($flow, 'Lanjutan') || str_contains($flow, 'putus') || str_contains($flow, 'dash');
                                                $prevRawFlow = ($idx > 0) ? trim((string)($detailsCol[$idx - 1]->process_flow ?? '')) : '';
                                                $explicitlyNewFlow = ($prevRawFlow !== '' && $detail->process_flow && $detail->process_flow !== $prevRawFlow);
                                                $showNode = $pInfo['is_first'] || $explicitlyNewFlow;
                                            @endphp
                                            <!-- Continuous Seamless Vertical Pipeline Line (Garis Biasa Solid Tanpa Celah) -->
                                            <div style="position: absolute; top: {{ $loop->first ? '50%' : '0' }}; bottom: {{ $loop->last ? '50%' : '0' }}; left: 50%; width: 2.5px; transform: translateX(-50%); background-color: #64748b; z-index: 1;" title="Alur Berlanjut (Garis Biasa)"></div>

                                            @if(!$showNode)
                                                <div style="min-height: 48px; width: 100%; visibility: hidden;"></div>
                                            @else
                                                <div class="d-flex flex-column align-items-center justify-content-center h-100 py-1" style="min-height: 48px; width: 100%; position: relative; z-index: 2;">
                                                    <!-- Node Shape & Label -->
                                                    @if(str_contains($flow, 'Inspeksi') || str_contains($flow, '◇'))
                                                        <div class="d-flex flex-column align-items-center my-1">
                                                            <div style="width: 24px; height: 24px; background: #eff6ff; border: 2.5px solid #2563eb; transform: rotate(45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Inspeksi">
                                                                <div style="width: 5px; height: 5px; background: #2563eb; border-radius: 50%;"></div>
                                                            </div>
                                                            <span class="mt-2 fw-bold bg-white px-1" style="font-size: 8.5px; color: #1e40af; letter-spacing: 0.4px;">INSPEKSI</span>
                                                        </div>
                                                    @elseif(str_contains($flow, 'Penyimpanan') || str_contains($flow, '▽') || str_contains($flow, 'storage'))
                                                        <div class="d-flex flex-column align-items-center my-1">
                                                            <div style="width: 0; height: 0; border-left: 12px solid transparent; border-right: 12px solid transparent; border-top: 20px solid #d97706; position: relative;" title="Penyimpanan">
                                                                <div style="width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 14px solid #fffbeb; position: absolute; top: -19px; left: -8px;"></div>
                                                            </div>
                                                            <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #92400e; letter-spacing: 0.4px;">STORAGE</span>
                                                        </div>
                                                    @elseif(str_contains($flow, 'Transportasi') || str_contains($flow, '⇨'))
                                                        <div class="d-flex flex-column align-items-center my-1">
                                                            <div style="width: 28px; height: 20px; background: #ecfeff; border: 2px solid #0891b2; border-radius: 4px; display: flex; align-items: center; justify-content: center;" title="Transportasi">
                                                                <i class="fa fa-arrow-right text-info" style="font-size: 10px;"></i>
                                                            </div>
                                                            <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #0e7490; letter-spacing: 0.4px;">TRANSPORT</span>
                                                        </div>
                                                    @elseif($isLine)
                                                        <div class="d-flex flex-column align-items-center my-1">
                                                            <div style="width: 24px; height: 24px; background: #f8fafc; border: 2px solid #64748b; border-radius: 4px; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Garis Alur (Lanjutan)">
                                                                <span style="font-size: 13px; font-weight: 900; color: #475569; line-height: 1;">│</span>
                                                            </div>
                                                            <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #475569; letter-spacing: 0.4px;">GARIS ALUR</span>
                                                        </div>
                                                    @else
                                                        <!-- Default Operasi -->
                                                        <div class="d-flex flex-column align-items-center my-1">
                                                            <div style="width: 26px; height: 26px; background: #ecfdf5; border: 2.5px solid #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12);" title="Operasi">
                                                                <div style="width: 6px; height: 6px; background: #059669; border-radius: 50%;"></div>
                                                            </div>
                                                            <span class="mt-1 fw-bold bg-white px-1" style="font-size: 8.5px; color: #065f46; letter-spacing: 0.4px;">OPERASI</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Process Name -->
                                        @php
                                            $procDisp = $detail->process_name ?: ($pInfo['process'] ?? '-');
                                            $rankDisp = $detail->rank ?: ($pInfo['rank'] ?? '-');
                                            $pCellClass = $pInfo['is_first'] ? ($pInfo['is_last'] ? '' : 'no-b-bottom') : ($pInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');
                                            $cCellClass = $cInfo['is_first'] ? ($cInfo['is_last'] ? '' : 'no-b-bottom') : ($cInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');
                                        @endphp
                                        <td class="align-middle bg-white text-start {{ $pCellClass }}" style="min-width: 170px; white-space: normal; word-break: break-word;" title="{{ $procDisp }}">
                                            @if($pInfo['is_first'])
                                                <span class="fw-bold text-dark" style="font-size: 13px;">{{ $procDisp }}</span>
                                            @endif
                                        </td>

                                        <!-- Rank -->
                                        <td class="text-center align-middle bg-white fw-bold {{ $pCellClass }}" style="min-width: 65px;" title="{{ $rankDisp }}">
                                            @if($pInfo['is_first'])
                                                @if($rankDisp === 'A')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 11.5px; font-weight: 700;">A</span>
                                                @elseif($rankDisp === 'B')
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 11.5px; font-weight: 700;">B</span>
                                                @elseif($rankDisp === 'C')
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size: 11.5px; font-weight: 700;">C</span>
                                                @else
                                                    <span class="text-muted">{{ $rankDisp }}</span>
                                                @endif
                                            @endif
                                        </td>

                                        <!-- Best Condition -->
                                        <td class="align-middle bg-white text-start {{ $cCellClass }}" style="min-width: 170px; white-space: normal; word-break: break-word;" title="{{ $cInfo['cond'] ?: '-' }}">
                                            @if($cInfo['is_first'])
                                                <span style="font-weight: 500; color: #1e293b;">{{ $detail->best_condition ?: ($cInfo['cond'] ?? '-') }}</span>
                                            @endif
                                        </td>

                                        <!-- Source -->
                                        @php
                                            $sInfo = $sourceSpans[$idx] ?? ['is_first' => true, 'is_last' => true, 'span' => 1, 'source' => ''];
                                            $sCellClass = $sInfo['is_first'] ? ($sInfo['is_last'] ? '' : 'no-b-bottom') : ($sInfo['is_last'] ? 'qcpc-sub-last' : 'qcpc-sub-empty');
                                        @endphp
                                        <td class="text-center align-middle bg-white {{ $sCellClass }}" style="min-width: 120px; white-space: normal; word-break: break-word;" title="{{ $sInfo['source'] ?: '-' }}">
                                            @if($sInfo['is_first'])
                                                <span class="text-muted">{{ $detail->source ?: ($sInfo['source'] ?? '-') }}</span>
                                            @endif
                                        </td>

                                        <!-- Failure Mode -->
                                        <td class="align-middle bg-white text-start {{ $cCellClass }}" style="min-width: 160px; white-space: normal; word-break: break-word;" title="{{ $cInfo['fm'] ?: '-' }}">
                                            @if($cInfo['is_first'])
                                                <span style="color: #334155;">{{ $detail->failure_mode ?: ($cInfo['fm'] ?? '-') }}</span>
                                            @endif
                                        </td>

                                        <!-- Facility -->
                                        <td class="align-middle bg-white text-start {{ $pCellClass }}" style="min-width: 130px; white-space: normal; word-break: break-word;" title="{{ $pInfo['facility'] ?: '-' }}">
                                            @if($pInfo['is_first'])
                                                <span>{{ $detail->facility ?: ($pInfo['facility'] ?? '-') }}</span>
                                            @endif
                                        </td>

                                        <!-- Equipment -->
                                        <td class="align-middle bg-white text-start {{ $pCellClass }}" style="min-width: 130px; white-space: normal; word-break: break-word;" title="{{ $pInfo['equipment'] ?: '-' }}">
                                            @if($pInfo['is_first'])
                                                <span>{{ $detail->equipment ?: ($pInfo['equipment'] ?? '-') }}</span>
                                            @endif
                                        </td>

                                        <!-- Parameter Check & Standard (Per Row) -->
                                        <td class="align-middle text-start fw-semibold" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 160px; white-space: normal; word-break: break-word;">
                                            {{ $detail->parameter_check ?? '-' }}
                                        </td>
                                        <td class="align-middle text-start" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 160px; white-space: normal; word-break: break-word;">
                                            {{ $detail->standard ?? '-' }}
                                        </td>

                                        <!-- Tools, Method, PIC, Frequency, Document, Recording, Improvement -->
                                        <td class="align-middle text-center" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 110px; white-space: normal; word-break: break-word;">
                                            {{ $detail->tools ?? '-' }}
                                        </td>
                                        <td class="text-center align-middle" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 100px; white-space: normal; word-break: break-word;">
                                            {{ $detail->method ?? '-' }}
                                        </td>
                                        <td class="text-center align-middle" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 90px; white-space: normal; word-break: break-word;">
                                            {{ $detail->pic ?? '-' }}
                                        </td>
                                        <td class="text-center align-middle" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 100px; white-space: normal; word-break: break-word;">
                                            {{ $detail->frequency ?? '-' }}
                                        </td>
                                        <td class="text-center align-middle" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 110px; white-space: normal; word-break: break-word;">
                                            {{ $detail->document ?? '-' }}
                                        </td>
                                        <td class="align-middle text-start" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 130px; white-space: normal; word-break: break-word;">
                                            {{ $detail->recording_process ?? '-' }}
                                        </td>
                                        <td class="align-middle text-start" style="{{ $pInfo['is_first'] ? 'border-top: 2px solid #64748b !important;' : 'border-top: 1px solid #cbd5e1 !important;' }}; min-width: 130px; white-space: normal; word-break: break-word;">
                                            {{ $detail->improvement_process ?? '-' }}
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="{{ $canEditRow ? 18 : 17 }}" class="text-muted py-3 no-data-row">No data rows</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </table>
            </div>

                @if($canEditRow)
                    <div class="mt-3 pt-1 d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px;">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <a href="{{ route('qcpc.index') }}" 
                               class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                               style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                                Back
                            </a>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <button type="button" class="btn btn-sm text-white fw-semibold" style="background-color: #0d9488; border-color: #0d9488;" onclick="addDynamicQcpcRow()">
                                <i class="fa fa-plus me-1"></i> Add Row
                            </button>
                            <button type="button" id="btnBottomRemoveRowQcpcShow" class="btn btn-sm btn-outline-danger" onclick="handleRemoveRowQcpcShow()">
                                <i class="fa fa-trash me-1"></i> Remove Row
                            </button>
                        </div>
                    </div>
                @else
                    <div class="mt-3 pt-1 d-flex align-items-center" style="gap: 10px;">
                        <a href="{{ route('qcpc.index') }}" 
                           class="btn btn-secondary fw-semibold d-inline-flex align-items-center justify-content-center" 
                           style="background-color: #475569; border-color: #475569; color: #ffffff; padding: 7px 20px; font-size: 13px; min-width: 76px; height: 35px; border-radius: 6px; box-sizing: border-box; text-decoration: none;">
                            Back
                        </a>
                    </div>
                @endif
        </div>
        @if($canEditRow)
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap" id="qcpcTableActionFooter" style="gap: 10px;">
                <div class="small text-muted">
                    <i class="fa fa-info-circle me-1 text-primary"></i>
                    Klik kolom tabel atau tombol <strong>Edit</strong> pada baris untuk mengubah data, lalu klik <strong>Save Data</strong> di pojok kanan bawah tabel.
                </div>
                <div class="d-flex align-items-center flex-wrap ms-auto" style="gap: 10px;">
                    <button type="button" id="btnCancelEditBottom" onclick="cancelQcpcEdit()" class="btn btn-outline-secondary px-4 py-2 fw-semibold d-none">
                        <i class="bi bi-x-circle me-1"></i> Batal Edit
                    </button>
                    <button type="button" id="btnSaveDataBottom" onclick="submitQcpcShowTable();" class="btn btn-success px-4 py-2 fw-semibold shadow-sm d-none">
                        <i class="bi bi-save me-1"></i> Save Data
                    </button>
                </div>
            </div>
        @endif
    </div>
</form>

    {{-- ========================= --}}
    {{-- SECTION APPROVAL QCPC     --}}
    {{-- ========================= --}}
    @php
        use Illuminate\Support\Facades\Auth;
        
        $approvals = $doc->approvals;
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

        // Cari pending record user saat ini untuk menampilkan tombol
        $myPendingApproval = $approvals->where('user_id', Auth::id())->where('status', 'pending')->first();

        $safeFormatDate = function ($dateStr, $format = 'd M Y H:i') {
            if (empty($dateStr)) return null;
            try {
                return \Carbon\Carbon::parse($dateStr)->format($format);
            } catch (\Exception $e) {
                return null;
            }
        };
    @endphp

    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-dark fs-6">Approval Progress</h6>
        </div>
        <div class="card-body p-4">

            {{-- HORIZONTAL STEPPER PROGRESS BAR (Change Request Style) --}}
            <div class="cr-stepper-wrapper mb-4">
                <div class="cr-stepper-bar">
                    @php
                        $approvalsList = $doc->approvals->sortByDesc('acted_at')->unique('step')->sortBy('step');
                    @endphp
                    @foreach($approvalsList as $apv)
                        @php
                            $apvStatus     = $apv->status ?? 'pending';
                            $isApvApproved = $apvStatus === 'approved';
                            $isApvRejected = $apvStatus === 'rejected';
                            $roleName      = $apv->dynamic_step_title;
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

                    <a href="{{ route('qcpc.index') }}" class="btn btn-back-sidebar px-4 py-2 fw-semibold">
                        Back
                    </a>
                </div>
            </div>

        </div>
    </div>

{{-- ── MODAL APPROVE ── --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-success text-white rounded-top-4 border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-check-circle me-2"></i>Konfirmasi Approve</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="approveForm" method="POST" action="" onsubmit="let b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerHTML='<i class=\'fa fa-spinner fa-spin me-1\'></i> Processing...'; }">
                @csrf
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-question-circle text-success" style="font-size: 3rem;"></i>
                    </div>
                    <p class="fs-5 text-dark">Apakah Anda yakin ingin <strong>Approve</strong> QCPC ini?</p>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-medium" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 rounded-pill fw-bold shadow-sm"><i class="bi bi-check-circle me-2"></i>Ya, Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── MODAL REJECT ── --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4 border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-x-circle me-2"></i>Reject dengan Alasan</h5>
                <button type="button" class="close text-white btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="rejectForm" method="POST" action="" onsubmit="let b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerHTML='<i class=\'fa fa-spinner fa-spin me-1\'></i> Processing...'; }">
                @csrf
                <div class="modal-body p-4">
                    <label class="form-label fw-semibold text-dark">Alasan Reject <span class="text-danger">*</span></label>
                    <textarea name="notes" rows="4" class="form-control rounded-3" placeholder="Tuliskan alasan mengapa dokumen ini ditolak..." required></textarea>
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
    /* Per-row Pencil Edit Lock Styling */
    tr.qcpc-row:not(.is-editing):not(.new-dynamic-qcpc-row) select.form-select,
    tr.qcpc-row:not(.is-editing):not(.new-dynamic-qcpc-row) textarea.cell-textarea {
        background-color: #f8fafc !important;
        cursor: default !important;
        resize: none !important;
        pointer-events: none;
        color: #334155;
    }
    tr.qcpc-row.is-editing > td {
        background-color: #eff6ff !important;
    }
    tr.qcpc-row.is-editing select.form-select,
    tr.qcpc-row.is-editing textarea.cell-textarea {
        background-color: #ffffff !important;
        border-color: #93c5fd !important;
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

.qcpc-table th {
    font-size: 11px;
    vertical-align: middle;
    white-space: nowrap;
}

.qcpc-table input {
    min-width: 100px;
    font-size: 12px;
}

.qcpc-table td {
    padding: 4px;
    white-space: nowrap;
}

.qcpc-row:hover {
    background-color: #f8fafc;
}

.qcpc-table textarea.cell-textarea {
    resize: none !important;
    line-height: 1.35;
    overflow-y: auto;
}

.new-dynamic-qcpc-row {
    background-color: #f0fdf4 !important;
}

.new-dynamic-qcpc-row input {
    background-color: #ffffff;
    border-color: #86efac;
}

.table-responsive {
    max-height: 70vh;
    overflow: auto;
    contain: layout style;
    will-change: scroll-position;
}
</style>
@endpush

@push('scripts')
<script>
let newQcpcCounter = 0;

function showQcpcSaveButtons() {
    const btnSave = document.getElementById('btnSaveDataBottom');
    const btnCancel = document.getElementById('btnCancelEditBottom');
    if (btnSave) btnSave.classList.remove('d-none');
    if (btnCancel) btnCancel.classList.remove('d-none');
}

function hideQcpcSaveButtonsIfIdle() {
    const tbody = document.getElementById('qcpcBody');
    const replaceInput = document.getElementById('replace_all_details');
    const hasReplace = replaceInput && replaceInput.value === '1';
    const hasPending = tbody && tbody.querySelector('tr.is-editing, tr.is-dirty, tr.new-dynamic-qcpc-row');
    if (!hasReplace && !hasPending) {
        const btnSave = document.getElementById('btnSaveDataBottom');
        const btnCancel = document.getElementById('btnCancelEditBottom');
        if (btnSave) btnSave.classList.add('d-none');
        if (btnCancel) btnCancel.classList.add('d-none');
    }
}

function setQcpcRowLockState(tr, unlocked) {
    if (!tr) return;
    const isNewRow = tr.classList.contains('new-dynamic-qcpc-row');
    const editBtn = tr.querySelector('.btn-edit-cell');

    if (unlocked) {
        tr.classList.add('is-editing');
        tr.querySelectorAll('select[name^="details["]').forEach(sel => {
            sel.disabled = false;
        });
        tr.querySelectorAll('textarea[name^="details["]').forEach(ta => {
            ta.removeAttribute('readonly');
            ta.removeAttribute('tabindex');
        });
        if (editBtn) {
            editBtn.classList.remove('btn-outline-primary');
            editBtn.classList.add('btn-primary');
            editBtn.setAttribute('title', 'Kunci baris');
        }
    } else {
        tr.classList.remove('is-editing');
        if (!isNewRow) {
            tr.querySelectorAll('select[name^="details["]').forEach(sel => {
                sel.disabled = true;
            });
            tr.querySelectorAll('textarea[name^="details["]').forEach(ta => {
                ta.setAttribute('readonly', 'readonly');
                ta.setAttribute('tabindex', '-1');
            });
        }
        if (editBtn) {
            editBtn.classList.remove('btn-primary');
            editBtn.classList.add('btn-outline-primary');
            editBtn.setAttribute('title', 'Edit baris');
        }
    }
}

function cancelQcpcEdit() {
    window.handleCancelTableEdit({
        replaceAllInputId: 'replace_all_details',
        tbodyId: 'qcpcBody',
        existingRowSelector: 'tr.qcpc-row.is-editing, tr.qcpc-row.is-dirty',
        newRowSelector: 'tr.new-dynamic-qcpc-row',
        btnCancelId: 'btnCancelEditBottom',
        btnSaveId: 'btnSaveDataBottom',
        afterRevert: () => {
            document.querySelectorAll('#qcpcBody tr.qcpc-row:not(.new-dynamic-qcpc-row)').forEach(tr => {
                tr.classList.remove('is-dirty');
                setQcpcRowLockState(tr, false);
            });
            if (typeof reindexQcpcShowRows === 'function') reindexQcpcShowRows();
            if (typeof updateBatchDeleteBtnQcpcShow === 'function') updateBatchDeleteBtnQcpcShow();
        }
    });
}

function packQcpcShowDetailsJson(form) {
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

    form.querySelectorAll('#qcpcBody tr.is-dirty [name^="details["]').forEach(input => {
        parseAndSet('details', input);
    });
    form.querySelectorAll('#qcpcBody [name^="new_details["]').forEach(input => {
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

function submitQcpcShowTable() {
    const form = document.getElementById('qcpcForm');
    if (!form) return;

    const dirtyRowsCount = document.querySelectorAll('#qcpcBody tr.qcpc-row.is-dirty').length;
    const editingRowsCount = document.querySelectorAll('#qcpcBody tr.qcpc-row.is-editing').length;
    const newRowsCount = document.querySelectorAll('#qcpcBody tr.new-dynamic-qcpc-row').length;
    const replaceInput = document.getElementById('replace_all_details');
    const isReplaceAll = replaceInput && replaceInput.value === '1';

    if (!isReplaceAll && dirtyRowsCount === 0 && editingRowsCount === 0 && newRowsCount === 0) {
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
        ? 'Apakah Anda yakin ingin menyimpan dan mengganti seluruh data QCPC dengan hasil import?'
        : (newRowsCount > 0
            ? `Apakah Anda yakin ingin menyimpan ${newRowsCount} baris baru dan perubahan tabel QCPC?`
            : 'Apakah Anda yakin ingin menyimpan perubahan data pada tabel QCPC?');

    const executeSubmit = () => {
        const btnBottom = document.getElementById('btnSaveDataBottom');
        if (btnBottom) {
            btnBottom.disabled = true;
            btnBottom.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
        }
        packQcpcShowDetailsJson(form);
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

const showQcpcFormEl = document.getElementById('qcpcForm');
if (showQcpcFormEl) {
    showQcpcFormEl.addEventListener('submit', function() {
        packQcpcShowDetailsJson(showQcpcFormEl);
    });
}

function toggleSelectAllQcpcShow(masterCb) {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const checkboxes = tbody.querySelectorAll('.qcpc-show-row-cb');
    checkboxes.forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateBatchDeleteBtnQcpcShow();
}

function updateBatchDeleteBtnQcpcShow() {
    const tbody = document.getElementById('qcpcBody');
    const batchBtn = document.getElementById('btnBatchDeleteQcpcShow');
    const bottomRemoveBtn = document.getElementById('btnBottomRemoveRowQcpcShow');
    const masterCb = document.getElementById('checkAllQcpcShow');
    const countSpan = document.getElementById('countSelectedQcpcShow');
    if (!tbody) return;

    const checkboxes = tbody.querySelectorAll('.qcpc-show-row-cb');
    const checkedCount = tbody.querySelectorAll('.qcpc-show-row-cb:checked').length;

    if (countSpan) countSpan.textContent = checkedCount;

    if (batchBtn) {
        if (checkedCount > 0) {
            batchBtn.classList.remove('d-none');
        } else {
            batchBtn.classList.add('d-none');
        }
    }

    if (bottomRemoveBtn) {
        if (checkedCount > 0) {
            bottomRemoveBtn.classList.remove('btn-outline-danger');
            bottomRemoveBtn.classList.add('btn-danger');
            bottomRemoveBtn.innerHTML = `<i class="fa fa-trash me-1"></i> Hapus ${checkedCount} Baris Terpilih`;
        } else {
            bottomRemoveBtn.classList.add('btn-outline-danger');
            bottomRemoveBtn.classList.remove('btn-danger');
            bottomRemoveBtn.innerHTML = `<i class="fa fa-trash me-1"></i> Remove Row`;
        }
    }

    if (masterCb) {
        masterCb.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
        masterCb.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
    }
}

function handleRemoveRowQcpcShow() {
    const checkedBoxes = Array.from(document.querySelectorAll('.qcpc-show-row-cb:checked'));
    if (checkedBoxes.length > 0) {
        batchDeleteQcpcShowRows();
        return;
    }

    // Jika tidak ada checkbox yang dicentang, hapus baris draft paling bawah
    const dynamicRows = document.querySelectorAll('.new-dynamic-qcpc-row');
    if (dynamicRows.length > 0) {
        dynamicRows[dynamicRows.length - 1].remove();
        reindexQcpcShowRows();
        updateBatchDeleteBtnQcpcShow();
        return;
    }

    // Jika baris terakhir adalah baris yang sudah tersimpan di database:
    const tbody = document.getElementById('qcpcBody');
    const allRows = tbody ? tbody.querySelectorAll('tr.qcpc-row') : [];
    if (allRows.length > 0) {
        const lastRow = allRows[allRows.length - 1];
        const cb = lastRow.querySelector('.qcpc-show-row-cb');
        const detailId = cb ? cb.dataset.detailId : null;
        if (detailId) {
            deleteSingleRowQcpcShow(lastRow.querySelector('.btn-delete-row') || cb);
            return;
        }
    }

    alert('Tidak ada baris yang dapat dihapus.');
}

function removeLastDynamicQcpcRow() {
    handleRemoveRowQcpcShow();
}

function deleteSingleRowQcpcShow(btn) {
    const tr = btn.closest('tr');
    if (!tr) return;
    const cb = tr.querySelector('.qcpc-show-row-cb');
    const isExisting = cb ? (cb.dataset.isExisting === 'true') : false;
    const detailId = cb ? cb.dataset.detailId : null;

    if (!isExisting || !detailId) {
        // Baris draft belum tersimpan
        tr.remove();
        reindexQcpcShowRows();
        updateBatchDeleteBtnQcpcShow();
        return;
    }

    // Baris tersimpan di database
    const rowNum = tr.querySelector('.row-index-badge')?.textContent || '';

    const executeDelete = () => {
        fetch(`/qcpc/detail/${detailId}`, {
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
                tr.remove();
                reindexQcpcShowRows();
                updateBatchDeleteBtnQcpcShow();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dihapus',
                        text: `Baris ${rowNum} berhasil dihapus dari database.`,
                        timer: 1200,
                        showConfirmButton: false
                    });
                }
            } else {
                alert('Gagal menghapus baris: ' + (data.message || 'Terjadi kesalahan'));
            }
        })
        .catch(err => {
            console.error('Error delete detail:', err);
            alert('Gagal menghapus baris dari server.');
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: `Hapus Baris ${rowNum}?`,
            text: 'Data baris ini akan langsung dihapus permanen dari database.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-trash me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                executeDelete();
            }
        });
    } else {
        if (confirm(`Apakah Anda yakin ingin menghapus baris ${rowNum} dari database?`)) {
            executeDelete();
        }
    }
}

function batchDeleteQcpcShowRows() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const checkedBoxes = Array.from(tbody.querySelectorAll('.qcpc-show-row-cb:checked'));
    if (checkedBoxes.length === 0) return;

    const totalSelected = checkedBoxes.length;
    const existingCheckboxes = checkedBoxes.filter(cb => cb.dataset.isExisting === 'true' && cb.dataset.detailId);
    const dynamicCheckboxes = checkedBoxes.filter(cb => cb.dataset.isExisting !== 'true' || !cb.dataset.detailId);

    const proceedDelete = () => {
        // Delete dynamic rows immediately
        dynamicCheckboxes.forEach(cb => {
            const tr = cb.closest('tr');
            if (tr) tr.remove();
        });

        // Delete existing rows from backend
        if (existingCheckboxes.length > 0) {
            const deletePromises = existingCheckboxes.map(cb => {
                const detailId = cb.dataset.detailId;
                return fetch(`/qcpc/detail/${detailId}`, {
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
                        const tr = cb.closest('tr') || document.getElementById(`qcpc-row-${detailId}`);
                        if (tr) tr.remove();
                        return true;
                    } else {
                        console.error('Gagal menghapus baris detail ID ' + detailId + ':', data.message);
                        return false;
                    }
                })
                .catch(err => {
                    console.error('Error saat menghapus detail ID ' + detailId + ':', err);
                    return false;
                });
            });

            Promise.all(deletePromises).then(() => {
                reindexQcpcShowRows();
                updateBatchDeleteBtnQcpcShow();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dihapus',
                        text: `${totalSelected} baris data berhasil dihapus.`,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        } else {
            reindexQcpcShowRows();
            updateBatchDeleteBtnQcpcShow();
            showQcpcSaveButtons();
        }
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: `Hapus ${totalSelected} Baris Terpilih?`,
            text: existingCheckboxes.length > 0 
                ? 'Baris data yang sudah tersimpan di database akan langsung dihapus permanen.'
                : 'Baris draft yang dipilih akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                proceedDelete();
            }
        });
    } else {
        if (confirm(`Apakah Anda yakin ingin menghapus ${totalSelected} baris terpilih?`)) {
            proceedDelete();
        }
    }
}

function renderQcpcFlowSelect(nameAttr, currentValue) {
    const val = (currentValue || '').trim();
    const isLine = val.includes('Garis') || val.includes('│') || val.includes('Lanjutan') || val.includes('putus') || val.includes('dash');
    const isInspeksi = val.includes('Inspeksi') || val.includes('◇');
    const isPenyimpanan = val.includes('Penyimpanan') || val.includes('▽');
    const isTransportasi = val.includes('Transportasi') || val.includes('⇨');
    const isOperasi = !isLine && (val.includes('Operasi') || val.includes('○') || (!isInspeksi && !isPenyimpanan && !isTransportasi));

    return `
        <select name="${nameAttr}" class="form-select form-select-sm text-center fw-bold" style="min-width: 125px; height: 100%;">
            <option value="○ Operasi" ${isOperasi ? 'selected' : ''}>○ Operasi</option>
            <option value="◇ Inspeksi" ${isInspeksi ? 'selected' : ''}>◇ Inspeksi</option>
            <option value="▽ Penyimpanan" ${isPenyimpanan ? 'selected' : ''}>▽ Penyimpanan</option>
            <option value="⇨ Transportasi" ${isTransportasi ? 'selected' : ''}>⇨ Transportasi</option>
            <option value="│ Garis Alur (Lanjutan)" ${isLine ? 'selected' : ''}>│ Garis Alur (Lanjutan)</option>
        </select>
    `;
}

function addDynamicQcpcRow() {
    newQcpcCounter++;
    const tbody = document.getElementById('qcpcBody');
    const noData = tbody.querySelector('.no-data-row');
    if (noData) noData.remove();

    const tr = document.createElement('tr');
    tr.className = 'qcpc-row new-dynamic-qcpc-row';
    tr.innerHTML = `
        <td class="text-center align-middle" style="min-width: 90px; width: 90px;">
            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                <input type="checkbox" class="form-check-input mt-0 qcpc-show-row-cb" data-is-existing="false" onchange="updateBatchDeleteBtnQcpcShow()" style="cursor: pointer;">
                <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">${newQcpcCounter}</span>
                <button type="button" class="btn btn-sm btn-outline-primary p-1 btn-edit-cell" style="font-size: 11px; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris">
                    <i class="fa fa-pencil"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger p-1 btn-delete-row" style="font-size: 11px; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;" onclick="deleteSingleRowQcpcShow(this)" title="Hapus baris ini">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </td>
        <td>${renderQcpcFlowSelect(`new_details[${newQcpcCounter}][process_flow]`, '│ Garis Alur (Lanjutan)')}</td>
        <td><textarea name="new_details[${newQcpcCounter}][process_name]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;" placeholder="Process..."></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][rank]" class="form-control form-control-sm cell-textarea text-center fw-bold" rows="2" style="max-width: 65px; resize: both;" placeholder="Rank"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][best_condition]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][source]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][failure_mode]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][facility]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][equipment]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][parameter_check]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][standard]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][tools]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][method]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][pic]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][frequency]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][document]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][recording_process]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
        <td><textarea name="new_details[${newQcpcCounter}][improvement_process]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;"></textarea></td>
    `;
    tbody.appendChild(tr);
    reindexQcpcShowRows();
    updateBatchDeleteBtnQcpcShow();
    showQcpcSaveButtons();
    tr.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function removeDynamicQcpcRow(btn) {
    btn.closest('tr').remove();
    reindexQcpcShowRows();
    updateBatchDeleteBtnQcpcShow();
    const dynamicRows = document.querySelectorAll('.new-dynamic-qcpc-row');
    if (dynamicRows.length === 0) {
        const btnSave = document.getElementById('btnSaveDataBottom');
        const btnCancel = document.getElementById('btnCancelEditBottom');
        if (btnSave) btnSave.classList.add('d-none');
        if (btnCancel) btnCancel.classList.add('d-none');
    }
}

function focusRowInput(btn) {
    if (!btn) {
        showQcpcSaveButtons();
        return;
    }

    const tr = btn.closest('tr');
    if (!tr) return;

    if (tr.classList.contains('new-dynamic-qcpc-row')) {
        const firstInput = tr.querySelector('input:not([type=hidden]):not([type=checkbox]), textarea, select');
        if (firstInput) {
            firstInput.focus();
            if (firstInput.select) firstInput.select();
        }
        showQcpcSaveButtons();
        return;
    }

    const willUnlock = !tr.classList.contains('is-editing');
    setQcpcRowLockState(tr, willUnlock);

    if (willUnlock) {
        showQcpcSaveButtons();
        const firstInput = tr.querySelector('textarea:not([readonly]), select:not([disabled]), input:not([type=hidden]):not([type=checkbox])');
        if (firstInput) {
            firstInput.focus();
            if (firstInput.select) firstInput.select();
        }
    } else {
        hideQcpcSaveButtonsIfIdle();
    }
}

document.addEventListener('input', function(e) {
    if (e.target.closest('.qcpc-table')) {
        showQcpcSaveButtons();
    }
});

function removeLastDynamicQcpcRow() {
    const dynamicRows = document.querySelectorAll('.new-dynamic-qcpc-row');
    if (dynamicRows.length > 0) {
        dynamicRows[dynamicRows.length - 1].remove();
        reindexQcpcShowRows();
        updateBatchDeleteBtnQcpcShow();
    } else {
        alert('Tidak ada baris draft baru yang belum disimpan untuk dihapus.');
    }
}

function reindexQcpcShowRows() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.qcpc-row');
    rows.forEach((tr, index) => {
        const badge = tr.querySelector('.row-index-badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
    updateBatchDeleteBtnQcpcShow();
    updateSmartInheritancePlaceholdersShow();
}

function updateSmartInheritancePlaceholdersShow() {
    const tbody = document.getElementById('qcpcBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr.qcpc-row');
    let lastProcess = '';
    let lastRank = '';

    rows.forEach((tr, index) => {
        const procInput = tr.querySelector('textarea[name$="[process_name]"]');
        const rankInput = tr.querySelector('textarea[name$="[rank]"]');

        if (procInput) {
            const val = procInput.value.trim();
            if (val !== '') {
                lastProcess = val;
                procInput.placeholder = 'Process Name';
            } else if (lastProcess !== '') {
                procInput.placeholder = '↳ (' + lastProcess + ')';
            } else {
                procInput.placeholder = 'Process Name';
            }
        }

        if (rankInput) {
            const val = rankInput.value.trim();
            if (val !== '') {
                lastRank = val;
                rankInput.placeholder = 'Rank';
            } else if (lastRank !== '') {
                rankInput.placeholder = '↳ ' + lastRank;
            } else {
                rankInput.placeholder = 'Rank';
            }
        }
    });
}

function deleteExistingQcpcRow(detailId) {
    if (!confirm('Apakah Anda yakin ingin menghapus baris data ini dari database?')) return;

    fetch(`/qcpc/detail/${detailId}`, {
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
            const row = document.getElementById(`qcpc-row-${detailId}`);
            if (row) {
                row.remove();
                reindexQcpcShowRows();
                updateBatchDeleteBtnQcpcShow();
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

function openApproveModal(id) {
    let form = document.getElementById('approveForm');
    form.action = `/qcpc/${id}/approve`;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        var modal = new bootstrap.Modal(document.getElementById('approveModal'));
        modal.show();
    } else {
        $('#approveModal').modal('show');
    }
}

function openRejectModal(id) {
    let form = document.getElementById('rejectForm');
    form.action = `/qcpc/${id}/reject`;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
        modal.show();
    } else {
        $('#rejectModal').modal('show');
    }
}

// Form submit handler for QCPC Revision Modal (Validation + SweetAlert Confirm + Loading Indicator)
if (typeof window.bindRevisionSaveConfirm === 'function') {
    window.bindRevisionSaveConfirm({
        formId: 'formAddQcpcRev',
        revSelectId: 'selectQcpcRevision',
        catSelectId: 'selectQcpcCategory',
        submitBtnId: 'btnSubmitQcpcRev',
        invalidCatMessage: 'Kategori "New (Rilis Baru / Awal)" hanya untuk rilis perdana dokumen. Silakan pilih kategori ECR (Internal) atau ECI (Customer).'
    });
}

function escapeHtml(text) {
    if (!text) return '';
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

@if($canEditRow)
function submitQcpcExcelImportShow(e) {
    e.preventDefault();
    const form = document.getElementById('qcpcImportExcelForm');
    const fileInput = form ? form.querySelector('input[type="file"]') : null;
    const submitBtn = document.getElementById('btnSubmitImportExcelShow');

    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih File Excel',
                text: 'Silakan pilih file Excel (.xlsx, .xls, .csv) terlebih dahulu.',
                confirmButtonColor: '#0284c7'
            });
        } else {
            alert('Pilih file Excel terlebih dahulu!');
        }
        return;
    }

    if (fileInput.files[0]) {
        const file = fileInput.files[0];
        const maxSize = 150 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('Ukuran file Excel melebihi batas maksimal 150 MB (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB).');
            return;
        }
    }

    const formData = new FormData(form);
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...';
    }

    fetch('{{ route("qcpc.import_excel") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-cloud-upload mr-1 me-1"></i> Upload & Sync Tabel';
        }

        if (!data.success) {
            // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
            const modalEl = document.getElementById('importQcpcExcelModal');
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
            const message = data.message || 'File Excel yang Anda unggah tidak sesuai dengan format template resmi QCPC.';
            const downloadUrl = data.template_url || '{{ route("qcpc.template_excel") }}';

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

        const tbody = document.getElementById('qcpcBody');
        if (tbody) {
            tbody.innerHTML = ''; // Ganti total (replace mode)
        }
        newQcpcCounter = 0;

        const replaceInput = document.getElementById('replace_all_details');
        if (replaceInput) {
            replaceInput.value = '1';
        }

        const rows = data.data || [];
        rows.forEach((row) => {
            newQcpcCounter++;
            const tr = document.createElement('tr');
            tr.className = 'qcpc-row new-dynamic-qcpc-row';
            tr.innerHTML = `
                <td class="text-center align-middle" style="min-width: 90px; width: 90px;">
                    <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                        <input type="checkbox" class="form-check-input mt-0 qcpc-show-row-cb" data-is-existing="false" onchange="updateBatchDeleteBtnQcpcShow()" style="cursor: pointer;">
                        <span class="badge bg-secondary-subtle text-dark border px-2 py-1 row-index-badge" style="font-size: 11px; font-weight: 700; min-width: 24px; border-color: #cbd5e1 !important;">${newQcpcCounter}</span>
                        <button type="button" class="btn btn-sm btn-outline-primary p-1 btn-edit-cell" style="font-size: 11px; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;" onclick="focusRowInput(this)" title="Edit baris">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </div>
                </td>
                <td>${renderQcpcFlowSelect(`new_details[${newQcpcCounter}][process_flow]`, row.process_flow)}</td>
                <td><textarea name="new_details[${newQcpcCounter}][process_name]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.process_name || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][rank]" class="form-control form-control-sm cell-textarea text-center fw-bold" rows="2" style="max-width: 65px; resize: both;">${escapeHtml(row.rank || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][best_condition]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.best_condition || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][source]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.source || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][failure_mode]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.failure_mode || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][facility]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.facility || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][equipment]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.equipment || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][parameter_check]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.parameter_check || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][standard]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.standard || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][tools]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.tools || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][method]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.method || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][pic]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.pic || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][frequency]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.frequency || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][document]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.document || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][recording_process]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.recording_process || '')}</textarea></td>
                <td><textarea name="new_details[${newQcpcCounter}][improvement_process]" class="form-control form-control-sm cell-textarea" rows="2" style="resize: both;">${escapeHtml(row.improvement_process || '')}</textarea></td>
            `;
            if (tbody) tbody.appendChild(tr);
        });

        reindexQcpcShowRows();
        updateBatchDeleteBtnQcpcShow();
        showQcpcSaveButtons();

        // Close modal safely across jQuery and Bootstrap versions
        const modalEl = document.getElementById('importQcpcExcelModal');
        try {
            if (typeof $ !== 'undefined' && typeof $('#importQcpcExcelModal').modal === 'function') {
                $('#importQcpcExcelModal').modal('hide');
            } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                if (typeof bootstrap.Modal.getInstance === 'function') {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                    else new bootstrap.Modal(modalEl).hide();
                } else if (typeof bootstrap.Modal === 'function') {
                    new bootstrap.Modal(modalEl).hide();
                }
            }
        } catch (e) {}

        try {
            const closeBtn = modalEl ? modalEl.querySelector('[data-dismiss="modal"], [data-bs-dismiss="modal"]') : null;
            if (closeBtn && modalEl && modalEl.classList.contains('show')) {
                closeBtn.click();
            }
        } catch (e) {}

        if (form) form.reset();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message || `Berhasil mengimpor ${rows.length} baris data Excel ke tabel QCPC! Silakan simpan perubahan data.`,
                confirmButtonColor: '#1ab394',
                timer: 2500,
                timerProgressBar: true
            });
        } else {
            alert(`Berhasil mengimpor ${rows.length} baris data Excel ke tabel QCPC! Silakan simpan perubahan data.`);
        }
    })
    .catch(err => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-cloud-upload mr-1 me-1"></i> Upload & Sync Tabel';
        }
        console.error(err);

        // Tutup modal form import terlebih dahulu agar pop-up tidak terhalangi
        const modalEl = document.getElementById('importQcpcExcelModal');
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
                confirmButtonColor: '#d33'
            });
        } else {
            alert('Terjadi kesalahan server saat membaca file Excel.');
        }
    });
}
@endif

document.addEventListener('DOMContentLoaded', function() {
    if (typeof updateSmartInheritancePlaceholdersShow === 'function') {
        updateSmartInheritancePlaceholdersShow();
    }

    const tbody = document.getElementById('qcpcBody');
    let inheritanceRafId = null;
    if (tbody) {
        const markDirty = function(e) {
            const tr = e.target.closest('tr.qcpc-row');
            if (tr && !e.target.classList.contains('qcpc-show-row-cb')) {
                if (tr.classList.contains('is-editing') || tr.classList.contains('new-dynamic-qcpc-row')) {
                    tr.classList.add('is-dirty');
                }
            }
            if (e.target.matches('textarea[name*="process_name"]') || e.target.matches('textarea[name*="rank"]')) {
                if (inheritanceRafId) cancelAnimationFrame(inheritanceRafId);
                inheritanceRafId = requestAnimationFrame(() => {
                    updateSmartInheritancePlaceholdersShow();
                    inheritanceRafId = null;
                });
            }
        };
        tbody.addEventListener('input', markDirty);
        tbody.addEventListener('change', markDirty);
    }
});
</script>

@if($canEditRow)
<!-- MODAL IMPORT EXCEL QCPC DATA -->
<div class="modal fade text-start" id="importQcpcExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <form id="qcpcImportExcelForm" enctype="multipart/form-data" onsubmit="submitQcpcExcelImportShow(event)">
                @csrf
                <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="modal-title fw-bold d-flex align-items-center mb-0 text-white">
                        <i class="fa fa-file-excel-o mr-2 me-2" style="font-size: 16px;"></i>
                        <span>Import Data QCPC dari Excel</span>
                    </h6>
                    <button type="button" class="close btn-close btn-close-white text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background: transparent; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info d-flex align-items-start py-2 px-3 mb-3 border-0 shadow-sm" style="font-size: 12.5px; border-radius: 8px;">
                        <i class="fa fa-info-circle text-primary mr-2 me-2" style="font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                        <div>
                            <strong class="d-block mb-1 text-dark">Panduan Import File:</strong>
                            <span class="text-muted">File Excel (<strong>.xlsx, .xls, .csv</strong>) akan dibaca dan baris datanya langsung disisipkan ke dalam tabel QCPC.</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-excel-o text-success mr-2 me-2" style="font-size: 15px;"></i>
                            <span class="text-dark small fw-semibold">Format Resmi PT X:</span>
                        </div>
                        <a href="{{ route('qcpc.template_excel') }}?v={{ time() }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center font-bold px-3 py-1" style="border-radius: 6px; font-size: 12px;">
                            <i class="fa fa-download mr-1 me-1"></i> Download Template (.xlsx)
                        </a>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-flex align-items-center mb-1">
                            <i class="fa fa-paperclip text-primary mr-1 me-1"></i>
                            <span>Pilih File Excel <span class="text-danger">*</span></span>
                        </label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="border-radius: 6px;">
                        <div class="form-text text-muted mt-1 d-flex align-items-center" style="font-size: 11.5px;">
                            <i class="fa fa-check-circle text-success mr-1 me-1"></i>
                            <span>Format didukung: <strong>.xlsx, .xls, .csv</strong> (Maksimal ukuran: <strong>150 MB</strong>)</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center px-3" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 6px;">
                        <i class="fa fa-times-circle mr-1 me-1"></i> Batal
                    </button>
                    <button type="submit" id="btnSubmitImportExcelShow" class="btn btn-sm btn-primary d-inline-flex align-items-center px-3 fw-semibold shadow-sm" style="border-radius: 6px;">
                        <i class="fa fa-cloud-upload mr-1 me-1"></i> Upload & Sync Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endpush

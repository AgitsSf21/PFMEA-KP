@extends('layouts.app-master')

@section('title', "Detail PICA - {$pica->nomor_pica}")

@section('content')
<div class="container-fluid">

    {{-- Top Toolbar --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Detail PICA Document</h5>
        <div class="d-flex align-items-center" style="gap: 8px;">
            @if(\App\Http\Controllers\Pica\PicaController::canUserExportExcel(auth()->user(), $pica))
            <a href="{{ route('claim.pica.export_excel', $pica->id) }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center" title="Export Dokumen ke Excel" style="border-radius: 6px;">
                <i class="fa fa-file-excel-o mr-1 me-1"></i> Export Excel
            </a>
            @endif
            <a href="{{ route('claim.pica.export_pdf', $pica->id) }}" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" title="Export Dokumen ke PDF" style="border-radius: 6px;">
                <i class="fa fa-file-pdf-o mr-1 me-1"></i> Export PDF
            </a>
            <span class="badge fs-6" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 6px 12px; border-radius: 6px;">
                <i class="fa fa-file-text-o mr-1 text-primary"></i> {{ $pica->nomor_pica }}
            </span>
            <a href="{{ route('claim.pica.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" style="border-radius: 6px;">
                <i class="fa fa-arrow-left mr-1 me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- 1. DOCUMENT INFORMATION                                   --}}
    {{-- ========================================================= --}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>DOCUMENT INFORMATION</h6>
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
                <div class="col-md-3"><strong>Document Number:</strong> <br> <span class="text-dark fw-bold">{{ $pica->nomor_pica }}</span></div>
                <div class="col-md-3"><strong>Title PICA:</strong> <br> <span class="text-dark">{{ $pica->judul_pica }}</span></div>
                <div class="col-md-3"><strong>Category (Sheet):</strong> <br> <span class="text-dark">{{ $pica->sheet ?? '-' }}</span></div>
                <div class="col-md-3"><strong>Customer:</strong> <br> <span class="text-dark">{{ $pica->customer ?? '-' }}</span></div>

                <div class="col-md-3 mt-3"><strong>Part Name:</strong> <br> <span class="text-dark">{{ $pica->part_name ?? '-' }}</span></div>
                <div class="col-md-3 mt-3"><strong>Part Number:</strong> <br> <span class="text-dark">{{ $pica->part_number ?? '-' }}</span></div>
                <div class="col-md-3 mt-3"><strong>Model:</strong> <br> <span class="text-dark">{{ $pica->model ?? '-' }}</span></div>
                <div class="col-md-3 mt-3"><strong>Qty Defect:</strong> <br> <span class="text-dark">{{ $pica->qty_defect ?? '-' }}</span></div>

                <div class="col-md-3 mt-3"><strong>Class Problem:</strong> <br> <span class="text-dark">{{ $pica->class_problem ?? '-' }}</span></div>
                <div class="col-md-3 mt-3"><strong>Vehicle Class:</strong> <br> <span class="text-dark">{{ $pica->location ?? '-' }}</span></div>
                <div class="col-md-3 mt-3"><strong>Status Claim:</strong> <br> 
                    @php
                        $cStatus = strtolower(trim($pica->status_claim ?? ''));
                        $cBadge = match($cStatus) {
                            'close', 'closed' => 'background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;',
                            'open' => 'background-color: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;',
                            'pending' => 'background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a;',
                            default => 'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;'
                        };
                    @endphp
                    @if($pica->status_claim)
                        <span class="badge" style="{{ $cBadge }} font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                            {{ ucfirst($pica->status_claim) }}
                        </span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </div>
                <div class="col-md-3 mt-3"><strong>Status Approval:</strong> <br> 
                    @php
                        $aStatus = $pica->approval_status ?? 'pending';
                        $aBadgeClass = match($aStatus) {
                            'approved' => 'bg-success',
                            'rejected' => 'bg-danger',
                            'need_revision' => 'bg-warning text-dark',
                            default => 'bg-info'
                        };
                        $aLabel = match($aStatus) {
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                            'need_revision' => 'Need Revision',
                            default => 'On Progress'
                        };
                        $aIcon = match($aStatus) {
                            'approved' => 'fa fa-check-circle',
                            'rejected' => 'fa fa-times-circle',
                            'need_revision' => 'fa fa-refresh',
                            default => 'fa fa-clock-o'
                        };
                    @endphp
                    <span class="badge {{ $aBadgeClass }}" style="font-weight: 600; font-size: 11px; padding: 5px 8px; border-radius: 4px;">
                        <i class="{{ $aIcon }} mr-1"></i> {{ $aLabel }}
                    </span>
                </div>

                <div class="col-md-6 mt-3">
                    <strong>Problem Definition:</strong> <br>
                    <div class="bg-light border rounded p-2 mt-1" style="white-space: pre-wrap; font-size: 13px; color: #1e293b;">{{ $pica->problem_definition ?? '-' }}</div>
                </div>
                <div class="col-md-6 mt-3">
                    <strong>Root Cause:</strong> <br>
                    <div class="bg-light border rounded p-2 mt-1" style="font-size: 13px; color: #1e293b;">
                        @if(!empty($pica->root_cause))
                            @php
                                $rcLines = preg_split('/\r\n|\r|\n/', trim((string)$pica->root_cause));
                            @endphp
                            @if(count($rcLines) > 1)
                                <ol class="mb-0 ps-3">
                                    @foreach($rcLines as $rcLine)
                                        @if(trim($rcLine) !== '')
                                            <li>{{ trim($rcLine) }}</li>
                                        @endif
                                    @endforeach
                                </ol>
                            @else
                                <div style="white-space: pre-wrap;">{{ $pica->root_cause }}</div>
                            @endif
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>




                    {{-- ========================= --}}
                    {{-- 5 WHY ANALYSIS: WHY OCCURS --}}
                    {{-- ========================= --}}
                    @if($pica->whyOccurs && $pica->whyOccurs->isNotEmpty())
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Occurs</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Category</th>
                                            <th>Why 1</th>
                                            <th>Why 2</th>
                                            <th>Why 3</th>
                                            <th>Why 4</th>
                                            <th>Why 5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pica->whyOccurs as $why)
                                        <tr>
                                            <td>{{ $why->category ?? '-' }}</td>
                                            <td>{{ $why->why1 ?? '-' }}</td>
                                            <td>{{ $why->why2 ?? '-' }}</td>
                                            <td>{{ $why->why3 ?? '-' }}</td>
                                            <td>{{ $why->why4 ?? '-' }}</td>
                                            <td>{{ $why->why5 ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ========================= --}}
                    {{-- 5 WHY ANALYSIS: WHY FLOW OUT --}}
                    {{-- ========================= --}}
                    @if($pica->whyFlowOut && $pica->whyFlowOut->isNotEmpty())
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-diagram-3 me-2"></i>Problem Analysis - Why Flow Out</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Category</th>
                                            <th>Why 1</th>
                                            <th>Why 2</th>
                                            <th>Why 3</th>
                                            <th>Why 4</th>
                                            <th>Why 5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pica->whyFlowOut as $why)
                                        <tr>
                                            <td>{{ $why->category ?? '-' }}</td>
                                            <td>{{ $why->why1 ?? '-' }}</td>
                                            <td>{{ $why->why2 ?? '-' }}</td>
                                            <td>{{ $why->why3 ?? '-' }}</td>
                                            <td>{{ $why->why4 ?? '-' }}</td>
                                            <td>{{ $why->why5 ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ========================= --}}
                    {{-- COUNTERMEASURE: WHY OCCURS --}}
                    {{-- ========================= --}}
                    @if($pica->countermeasureOccurs && $pica->countermeasureOccurs->isNotEmpty())
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-box-seam me-2"></i>Countermesure: Why Occurs</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Description</th>
                                            <th width="150">PIC</th>
                                            <th width="120">Due Date</th>
                                            <th width="100">Status</th>
                                            <th width="100">Evidence</th>
                                            <th width="130">Admin Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pica->countermeasureOccurs as $index => $cm)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $cm->description ?? '-' }}</td>
                                            <td>{{ $cm->pic ?? '-' }}</td>
                                            <td>{{ $cm->due_date ?? '-' }}</td>
                                            <td>
                                                @php $s = $cm->status ?? '-'; @endphp
                                                <span class="badge {{ $s === 'Closed' ? 'bg-success' : ($s === 'In Progress' ? 'bg-warning text-dark' : 'bg-primary') }}">{{ $s }}</span>
                                            </td>
                                            <td>
                                                @if($cm->evidence)
                                                    @php
                                                        $extension = strtolower(pathinfo($cm->evidence, PATHINFO_EXTENSION));
                                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp
                                                    @if($isImage)
                                                        <img src="{{ asset($cm->evidence) }}" alt="Evidence" class="img-thumbnail evidence-preview"
                                                             style="max-width: 80px; max-height: 80px; cursor: pointer;"
                                                             onclick="openEvidenceModal('{{ asset($cm->evidence) }}', 'image')">
                                                    @else
                                                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary"
                                                           onclick="openEvidenceModal('{{ asset($cm->evidence) }}', 'pdf')">
                                                            <i class="bi bi-file-pdf"></i> PDF
                                                        </a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php $cmAct = $cm->admin_action ?? null; @endphp
                                                @if($cmAct === 'Approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($cmAct === 'Rejected')
                                                    <span class="badge bg-danger" title="{{ $cm->reject_reason ?? '' }}">Rejected</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ========================= --}}
                    {{-- COUNTERMEASURE: WHY FLOW OUT --}}
                    {{-- ========================= --}}
                    @if($pica->countermeasureFlowOut && $pica->countermeasureFlowOut->isNotEmpty())
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-box-seam me-2"></i>Countermesure: Why Flow Out</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Description</th>
                                            <th width="150">PIC</th>
                                            <th width="120">Due Date</th>
                                            <th width="100">Status</th>
                                            <th width="100">Evidence</th>
                                            <th width="130">Admin Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pica->countermeasureFlowOut as $index => $cm)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $cm->description ?? '-' }}</td>
                                            <td>{{ $cm->pic ?? '-' }}</td>
                                            <td>{{ $cm->due_date ?? '-' }}</td>
                                            <td>
                                                @php $s2 = $cm->status ?? '-'; @endphp
                                                <span class="badge {{ $s2 === 'Closed' ? 'bg-success' : ($s2 === 'In Progress' ? 'bg-warning text-dark' : 'bg-primary') }}">{{ $s2 }}</span>
                                            </td>
                                            <td>
                                                @if($cm->evidence)
                                                    @php
                                                        $extension = strtolower(pathinfo($cm->evidence, PATHINFO_EXTENSION));
                                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp
                                                    @if($isImage)
                                                        <img src="{{ asset($cm->evidence) }}" alt="Evidence" class="img-thumbnail evidence-preview"
                                                             style="max-width: 80px; max-height: 80px; cursor: pointer;"
                                                             onclick="openEvidenceModal('{{ asset($cm->evidence) }}', 'image')">
                                                    @else
                                                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary"
                                                           onclick="openEvidenceModal('{{ asset($cm->evidence) }}', 'pdf')">
                                                            <i class="bi bi-file-pdf"></i> PDF
                                                        </a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php $cm2Act = $cm->admin_action ?? null; @endphp
                                                @if($cm2Act === 'Approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($cm2Act === 'Rejected')
                                                    <span class="badge bg-danger" title="{{ $cm->reject_reason ?? '' }}">Rejected</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ========================= --}}
                    {{-- BUKTI TEMUAN --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-paperclip me-2"></i>Evidence of Finding</strong>
                        </div>
                        <div class="card-body">
                            @if($pica->evidences && $pica->evidences->isEmpty())
                                <span class="text-muted">No files available</span>
                            @elseif($pica->evidences)
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach($pica->evidences as $file)
                                        @php
                                            $extension = strtolower(pathinfo($file->file_path, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        @endphp
                                        @if($isImage)
                                            <div class="text-center">
                                                <img src="{{ asset($file->file_path) }}"
                                                     alt="{{ basename($file->file_path) }}"
                                                     class="img-thumbnail evidence-preview shadow-sm"
                                                     style="max-width: 120px; max-height: 120px; cursor: pointer;"
                                                     onclick="openEvidenceModal('{{ asset($file->file_path) }}', 'image')">
                                                <p class="mb-0 mt-1 text-small" style="font-size: 11px;">{{ Str::limit(basename($file->file_path), 20) }}</p>
                                            </div>
                                        @else
                                            <div class="text-center">
                                                <a href="javascript:void(0)"
                                                   class="btn btn-outline-secondary btn-sm"
                                                   onclick="openEvidenceModal('{{ asset($file->file_path) }}', 'pdf')">
                                                    <i class="bi bi-file-pdf fs-4"></i>
                                                </a>
                                                <p class="mb-0 mt-1 text-small" style="font-size: 11px;">{{ Str::limit(basename($file->file_path), 20) }}</p>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>




                    {{-- ========================= --}}


                    {{-- ========================= --}}
                    {{-- NEED SUPPORT TEAM & TARGET SCOPE --}}
                    {{-- ========================= --}}
                    <div class="card my-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-people me-2"></i>Need Support Team & Target Scope</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    @php
                                        $supportApprovalButtons = [];
                                        $rawDeptTeams = json_decode($pica->need_support_team, true);
                                        $authId       = auth()->id();
                                        $authName     = auth()->user()->name;

                                        $deptTeams = [];
                                        if (is_array($rawDeptTeams)) {
                                            if (isset($rawDeptTeams['temporary']) || isset($rawDeptTeams['permanent'])) {
                                                foreach (['temporary', 'permanent'] as $typeKey) {
                                                    if (!empty($rawDeptTeams[$typeKey]) && is_array($rawDeptTeams[$typeKey])) {
                                                        foreach ($rawDeptTeams[$typeKey] as $item) {
                                                            $parsedItem = is_string($item) ? json_decode($item, true) : $item;
                                                            if (is_numeric($parsedItem)) {
                                                                $deptModel = \App\Models\Department::find($parsedItem);
                                                                if ($deptModel) {
                                                                    $parsedItem = [
                                                                        'dept' => $deptModel->name,
                                                                        'detail_items' => []
                                                                    ];
                                                                }
                                                            }
                                                            if (is_array($parsedItem)) {
                                                                $parsedItem['_action_type'] = $typeKey;
                                                                $deptTeams[] = $parsedItem;
                                                            }
                                                        }
                                                    }
                                                }
                                            } else {
                                                foreach ($rawDeptTeams as $item) {
                                                    $parsedItem = is_string($item) ? json_decode($item, true) : $item;
                                                    if (is_numeric($parsedItem)) {
                                                        $deptModel = \App\Models\Department::find($parsedItem);
                                                        if ($deptModel) {
                                                            $parsedItem = [
                                                                'dept' => $deptModel->name,
                                                                'detail_items' => []
                                                            ];
                                                        }
                                                    }
                                                    if (is_array($parsedItem)) {
                                                        $deptTeams[] = $parsedItem;
                                                    }
                                                }
                                            }
                                        }
                                    @endphp
                                    <label class="text-muted small mb-1">Need Support Team</label>
                                    @if(!empty($deptTeams))
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Department</th>
                                                        <th>Dept Head</th>
                                                        <th>Status DH</th>
                                                        <th>SPV</th>
                                                        <th>Status SPV</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($deptTeams as $deptIndex => $d)
                                                        @php
                                                            if (!is_array($d)) { continue; }
                                                            $deptName = $d['dept'] ?? '-';
                                                            $actionType = $d['_action_type'] ?? 'permanent';

                                                            // ── NEW FORMAT: detail_items array ──
                                                            if (!empty($d['detail_items']) && is_array($d['detail_items'])) {
                                                                $detailItems = $d['detail_items'];
                                                            } else {
                                                                // ── LEGACY FORMAT: single detail_dept ──
                                                                $detailItems = [[
                                                                    'detail_dept'  => $d['detail_dept'] ?? '-',
                                                                    'dept_head'    => $d['dept_head']   ?? '-',
                                                                    'dept_head_id' => $d['dept_head_id'] ?? null,
                                                                    'spv'          => $d['spv']          ?? '-',
                                                                    'spv_id'       => $d['spv_id']       ?? null,
                                                                ]];
                                                            }

                                                            // Dept-level approval status (stored on the dept item, not per detail_item)
                                                            $dhApproval  = $d['dept_head_approval']  ?? null;
                                                            $spvApproval = $d['spv_approval']        ?? null;

                                                            // Find if current user is a DH/SPV across all detail_items
                                                            $canApproveDH  = false;
                                                            $canApproveSPV = false;
                                                            foreach ($detailItems as $di) {
                                                                $dhIdDi  = $di['dept_head_id'] ?? null;
                                                                $spvIdDi = $di['spv_id']       ?? null;
                                                                if (!$canApproveDH)  $canApproveDH  = $dhIdDi  ? ((int)$dhIdDi  === $authId) : (($di['dept_head'] ?? '') === $authName);
                                                                if (!$canApproveSPV) $canApproveSPV = $spvIdDi ? ((int)$spvIdDi === $authId) : (($di['spv']       ?? '') === $authName);
                                                            }
                                                            $canApproveDH  = $canApproveDH  && !$dhApproval;
                                                            $canApproveSPV = $canApproveSPV && !$spvApproval;

                                                            if ($canApproveDH)  { $supportApprovalButtons[] = ['picaId' => $pica->id, 'deptIndex' => $deptIndex, 'role' => 'dept_head', 'actionType' => $actionType]; }
                                                            if ($canApproveSPV) { $supportApprovalButtons[] = ['picaId' => $pica->id, 'deptIndex' => $deptIndex, 'role' => 'spv', 'actionType' => $actionType]; }

                                                            // Collect all DH/SPV names for display
                                                            $dhNames  = collect($detailItems)->pluck('dept_head')->filter(fn($n) => $n && $n !== '-')->unique()->implode(', ') ?: '-';
                                                            $spvNames = collect($detailItems)->pluck('spv')->filter(fn($n) => $n && $n !== '-')->unique()->implode(', ') ?: '-';
                                                        @endphp
                                                        <tr>
                                                            <td><strong>{{ $deptName }}</strong></td>
                                                            <td>{{ $dhNames }}</td>
                                                            <td>
                                                                @if($dhApproval === 'complete' || $dhApproval === 'approved')
                                                                    <span class="badge bg-success px-2 py-1">Complete</span>
                                                                    @if(!empty($d['dept_head_evidence']))
                                                                        <br><a href="{{ asset($d['dept_head_evidence']) }}" target="_blank" class="badge bg-info text-decoration-none mt-1"><i class="bi bi-paperclip"></i> Evidence</a>
                                                                    @endif
                                                                @else
                                                                    <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $spvNames }}</td>
                                                            <td>
                                                                @if($spvApproval === 'complete' || $spvApproval === 'approved')
                                                                    <span class="badge bg-success px-2 py-1">Complete</span>
                                                                    @if(!empty($d['spv_evidence']))
                                                                        <br><a href="{{ asset($d['spv_evidence']) }}" target="_blank" class="badge bg-info text-decoration-none mt-1"><i class="bi bi-paperclip"></i> Evidence</a>
                                                                    @endif
                                                                @else
                                                                    <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="mb-0">-</p>
                                    @endif
                                </div>
                                <div class="col-md-12">
                                    <label class="text-muted small mb-1">Documents to Update</label>
                                    @php
                                        // Coba parse string JSON array (e.g. '["PFMEA"]') jika ada
                                        $docsToUpdate = $pica->document_type;
                                        if (is_string($docsToUpdate) && str_starts_with(trim($docsToUpdate), '[')) {
                                            $parsed = json_decode($docsToUpdate, true);
                                            if (is_array($parsed)) $docsToUpdate = $parsed;
                                        }
                                        if (is_string($docsToUpdate)) {
                                            $docsToUpdate = explode(',', str_replace(['"', '[', ']', '\\'], '', $docsToUpdate));
                                        }
                                    @endphp
                                    <div class="mb-0 d-flex flex-wrap gap-1">
                                        @if(empty($docsToUpdate))
                                            <span class="text-muted">-</span>
                                        @else
                                            @foreach((array)$docsToUpdate as $dt)
                                                @if(trim($dt) !== '')
                                                    <span class="badge bg-primary px-2 py-1 fw-normal" style="font-size:12px;">{{ trim($dt) }}</span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="text-muted small mb-1">Equipment to Improve</label>
                                    @php
                                        $equipToImprove = $pica->equipment_to_improve;
                                        if (is_string($equipToImprove) && str_starts_with(trim($equipToImprove), '[')) {
                                            $parsedEquip = json_decode($equipToImprove, true);
                                            if (is_array($parsedEquip)) $equipToImprove = $parsedEquip;
                                        }
                                        if (is_string($equipToImprove) && !empty($equipToImprove)) {
                                            $equipToImprove = explode(',', str_replace(['"', '[', ']', '\\'], '', $equipToImprove));
                                        }
                                    @endphp
                                    <div class="mb-0 d-flex flex-wrap gap-1">
                                        @if(empty($equipToImprove) || (is_array($equipToImprove) && count(array_filter($equipToImprove)) === 0))
                                            <span class="text-muted">-</span>
                                        @else
                                            @foreach((array)$equipToImprove as $eq)
                                                @if(trim($eq) !== '')
                                                    <span class="badge bg-secondary px-2 py-1 fw-normal" style="font-size:12px;">
                                                        <i class="bi bi-tools me-1"></i>{{ trim($eq) }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- DOCUMENT REFERENCES (Conditional) --}}
                    {{-- ========================= --}}
                    @php
                        $isDocSelected = function($docName) use ($docsToUpdate) {
                            return in_array($docName, (array)$docsToUpdate);
                        };
                    @endphp

                    {{-- 1. PFMEA REFERENCE --}}
                    @if($isDocSelected('PFMEA') && ($pica->pfmea || $pica->pfmeaPic || $pica->pfmea_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-diagram-3 me-2"></i>PFMEA Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PFMEA ID / Number</label>
                                    <p class="mb-0 fw-semibold">
                                        @if($pica->pfmea)
                                            <a href="{{ route('pfmea.show', $pica->pfmea->id) }}" class="text-decoration-none text-primary">
                                                {{ $pica->pfmea->pfmea_number ?? '-' }}
                                            </a>
                                        @else
                                            {{ $pica->pfmea_id ?? '-' }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Part Name / Subject</label>
                                    <p class="mb-0">{{ $pica->pfmea_part_name ?: ($pica->pfmea->subject ?? '-') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update PFMEA</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->pfmeaPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 2. DFMEA REFERENCE --}}
                    @if($isDocSelected('DFMEA') && ($pica->dfmea || $pica->dfmea_id || $pica->dfmeaPic || $pica->dfmea_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-diagram-3 me-2"></i>DFMEA Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">DFMEA ID / Number</label>
                                    <p class="mb-0 fw-semibold">
                                        @php $dfmeaDoc = $pica->dfmea ?: \App\Models\DfmeaHeader::find($pica->dfmea_id); @endphp
                                        @if($dfmeaDoc)
                                            <a href="{{ route('dfmea.show', $dfmeaDoc->id) }}" class="text-decoration-none text-success">
                                                {{ $dfmeaDoc->document_number ?? '-' }}
                                            </a>
                                        @else
                                            {{ $pica->dfmea_id ?? '-' }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Part Name / Keterangan</label>
                                    <p class="mb-0">{{ $pica->dfmea_part_name ?: ($dfmeaDoc->part_name ?? '-') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update DFMEA</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->dfmeaPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 3. QCPC REFERENCE --}}
                    @if($isDocSelected('QCPC') && ($pica->qcpc || $pica->qcpc_id || $pica->qcpcPic || $pica->qcpc_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-file-earmark-spreadsheet me-2"></i>QCPC Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">QCPC ID / Number</label>
                                    <p class="mb-0 fw-semibold">
                                        @php $qcpcDoc = $pica->qcpc ?: \App\Models\QcpcHeader::find($pica->qcpc_id); @endphp
                                        @if($qcpcDoc)
                                            <a href="{{ route('qcpc.show', $qcpcDoc->id) }}" class="text-decoration-none text-info">
                                                {{ $qcpcDoc->part_number ?? ($qcpcDoc->document_number ?? '-') }}
                                            </a>
                                        @else
                                            {{ $pica->qcpc_id ?? '-' }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Part Name / Keterangan</label>
                                    <p class="mb-0">{{ $pica->qcpc_part_name ?: ($qcpcDoc->part_name ?? '-') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update QCPC</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->qcpcPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 4. SOP REFERENCE --}}
                    @if($isDocSelected('SOP') && ($pica->sop_number || $pica->sop_pic_id || $pica->sop_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-file-earmark-text me-2"></i>SOP Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nomor Dokumen SOP</label>
                                    <p class="mb-0 fw-semibold text-dark">{{ $pica->sop_number ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nama Dokumen / Keterangan SOP</label>
                                    <p class="mb-0">{{ $pica->sop_part_name ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update SOP</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->sopPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 5. IK REFERENCE --}}
                    @if($isDocSelected('IK') && ($pica->ik_number || $pica->ik_pic_id || $pica->ik_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-journal-text me-2"></i>IK (Instruksi Kerja) Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nomor Dokumen IK</label>
                                    <p class="mb-0 fw-semibold text-dark">{{ $pica->ik_number ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nama Dokumen / Keterangan IK</label>
                                    <p class="mb-0">{{ $pica->ik_part_name ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update IK</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->ikPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 6. CONTINGENCY PLAN REFERENCE --}}
                    @if($isDocSelected('Contingency Plan') && ($pica->contingency_number || $pica->contingency_pic_id || $pica->contingency_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-shield-check me-2"></i>Contingency Plan Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nomor Dokumen Contingency Plan</label>
                                    <p class="mb-0 fw-semibold text-dark">{{ $pica->contingency_number ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nama Dokumen / Keterangan</label>
                                    <p class="mb-0">{{ $pica->contingency_part_name ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update Contingency Plan</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->contingencyPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 7. SPS REFERENCE --}}
                    @if($isDocSelected('SPS') && ($pica->sps_number || $pica->sps_pic_id || $pica->sps_part_name))
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header text-white" style="background-color: #2f4050;">
                            <strong class="d-flex align-items-center"><i class="bi bi-sliders me-2"></i>SPS Reference</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nomor Dokumen SPS</label>
                                    <p class="mb-0 fw-semibold text-dark">{{ $pica->sps_number ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">Nama Dokumen / Keterangan SPS</label>
                                    <p class="mb-0">{{ $pica->sps_part_name ?: '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">PIC Update SPS</label>
                                    <p class="mb-0"><span class="badge bg-light text-dark border">{{ $pica->spsPic->name ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ========================= --}}
                    {{-- TIMESTAMP --}}
                    {{-- ========================= --}}
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-clock-history me-2"></i>Timestamp</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small mb-1 d-block">Created At</label>
                                    <div class="bg-light border rounded p-2">{{ $pica->created_at->format('d M Y H:i') }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small mb-1 d-block">Last Updated</label>
                                    <div class="bg-light border rounded p-2">
                                        @if($pica->updated_at != $pica->created_at)
                                            {{ $pica->updated_at->format('d M Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================= --}}
                    {{-- COUNTERMEASURE APPROVAL SECTION --}}
                    {{-- ========================= --}}
                    @php
                        $allCm = collect()
                            ->merge($pica->countermeasureOccurs ?? collect())
                            ->merge($pica->countermeasureFlowOut ?? collect());
                        $pendingMyCm = $allCm->filter(function($cm) {
                            $picUserId = $cm->pic_user_id;
                            return $picUserId && (int)$picUserId === auth()->id() && !$cm->admin_action;
                        });
                    @endphp
                    @if($pendingMyCm->isNotEmpty())
                    <div class="card mb-4 border-warning shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <strong><i class="bi bi-person-check me-2"></i>Waiting Anda</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tipe</th>
                                            <th>Description</th>
                                            <th width="120">Due Date</th>
                                            <th width="180">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingMyCm as $cm)
                                        <tr>
                                            <td><span class="badge bg-info text-dark">{{ $cm->type === 'countermeasure_occurs' ? 'Why Occurs' : 'Why Flow Out' }}</span></td>
                                            <td>{{ $cm->description ?? '-' }}</td>
                                            <td>{{ $cm->due_date ?? '-' }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-success me-1"
                                                    onclick="openCmApprove({{ $pica->id }}, {{ $cm->id }})">
                                                    <i class="bi bi-check-circle"></i> Approve
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="openCmReject({{ $pica->id }}, {{ $cm->id }})">
                                                    <i class="bi bi-x-circle"></i> Reject
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif



    {{-- ========================================================= --}}
    {{-- SECTION APPROVAL PICA (Portal Standard / QCPC Style)      --}}
    {{-- ========================================================= --}}
    @php
        $approvals = $pica->claimApprovals()->with(['user', 'master'])->orderBy('order')->get();
        if ($approvals->isEmpty()) {
            $masters = \App\Models\PicaApprovalMaster::orderBy('order')->get();
            $approvals = $masters->map(function($m) {
                return (object)[
                    'order'    => $m->order,
                    'status'   => 'pending',
                    'acted_at' => null,
                    'notes'    => null,
                    'master'   => $m,
                    'user'     => (object)['name' => $m->name ?? $m->label]
                ];
            });
        }
        $approvalStatus = $pica->approval_status ?? 'pending';
        $currentStep    = $pica->currentApprovalStep();
        $canApproveNow  = $pica->canUserApproveNow(Auth::user());
    @endphp

    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-dark fs-6">Approval Progress</h6>
        </div>
        <div class="card-body p-4">

            {{-- HORIZONTAL STEPPER PROGRESS BAR (Change Request Style) --}}
            <div class="cr-stepper-wrapper mb-4">
                <div class="cr-stepper-bar">
                    @foreach($approvals as $apv)
                        @php
                            $apvStatus     = $apv->status ?? 'pending';
                            $isApvApproved = $apvStatus === 'approved';
                            $isApvRejected = $apvStatus === 'rejected';
                            $isApvRevised  = $apvStatus === 'revised';

                            $roleName = isset($apv->dynamic_step_title)
                                ? $apv->dynamic_step_title
                                : (($apv->order ?? 1) == 1 ? 'Check' : (($apv->order ?? 1) == 2 ? 'Approval' : 'Final Approval')) . ' - ' . ($apv->user->name ?? $apv->master->label ?? '-');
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
                            @elseif($isApvRevised)
                                <div class="cr-step-header cr-step-header--revised">
                                    <i class="fa fa-refresh text-warning"></i>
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
                                    {{ $apv->acted_at ? $apv->acted_at->format('d M Y H:i') : '-' }}
                                </div>
                                <div class="cr-step-by">
                                    By: {{ $apv->user->name ?? ($apv->master->name ?? '-') }}
                                </div>
                                <div class="cr-step-status cr-step-status--{{ $apvStatus }}">
                                    @if($isApvApproved)
                                        Approved
                                    @elseif($isApvRejected)
                                        Rejected
                                    @elseif($isApvRevised)
                                        Need Revision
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

            {{-- APPROVAL PREREQUISITES CHECK --}}
            @if($canApproveNow && !$pica->hasMetApprovalPrerequisites())
                <div class="alert alert-warning mb-3">
                    <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Prasyarat Approval Belum Terpenuhi</h6>
                    <p class="mb-2 small">Sebelum melakukan approval, pastikan persyaratan berikut sudah dipenuhi:</p>
                    <ul class="mb-0 small">
                        @php
                            $reqMet = $pica->approvalRequirementsMet ?? [];
                        @endphp

                        @if(empty($reqMet['temp_evidence'] ?? true))
                            <li><strong>Evidence untuk Temporary Action</strong> - Belum diupload oleh Need Support Team</li>
                        @else
                            <li class="text-success"><i class="bi bi-check-circle me-1"></i>Evidence untuk Temporary Action - Sudah diupload</li>
                        @endif

                        @if(empty($reqMet['perm_evidence'] ?? true))
                            <li><strong>Evidence untuk Countermeasure</strong> - Belum diupload oleh Need Support Team</li>
                        @else
                            <li class="text-success"><i class="bi bi-check-circle me-1"></i>Evidence untuk Countermeasure - Sudah diupload</li>
                        @endif

                        @php
                            $documentsToUpdate = json_decode($pica->document_type, true);
                        @endphp
                        @if(is_array($documentsToUpdate) && !empty($documentsToUpdate))
                            @foreach($documentsToUpdate as $docType)
                                @php
                                    $docTypeLower = strtolower($docType);
                                    $picIdField = $docTypeLower . '_pic_id';
                                    $hasPic = !empty($pica->$picIdField);
                                @endphp
                                @if($hasPic && empty($reqMet[$docTypeLower . '_updated'] ?? true))
                                    <li><strong>Dokumen {{ $docType }}</strong> - Belum diupdate oleh PIC</li>
                                @elseif($hasPic)
                                    <li class="text-success"><i class="bi bi-check-circle me-1"></i>Dokumen {{ $docType }} - Sudah diupdate</li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </div>
            @endif

            {{-- REVISION ALERT IF NEED REVISION --}}
            @if($approvalStatus === 'need_revision')
                <div class="alert alert-warning py-2 mb-3">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                    PICA ini sedang <strong>Need Revision</strong> — menunggu requester untuk melakukan perbaikan.
                    @php
                        $lastRevised = $pica->claimApprovals()->where('status','revised')->orderBy('acted_at','desc')->first();
                    @endphp
                    @if($lastRevised && !empty($lastRevised->notes))
                        <br><small class="text-muted">Catatan revisi: <em>"{{ $lastRevised->notes }}"</em></small>
                    @endif
                </div>
            @endif

            {{-- ACTION BUTTONS BAR (Change Request Style) --}}
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top flex-wrap" style="gap: 10px;">
                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    @if($canApproveNow)
                        <button type="button" class="btn btn-success px-4 py-2 fw-semibold {{ $pica->hasMetApprovalPrerequisites() ? '' : 'disabled' }}"
                            @if($pica->hasMetApprovalPrerequisites())
                            onclick="openClaimApprove({{ $pica->id }})"
                            @else
                            disabled
                            @endif
                            >
                            <i class="fa fa-check me-1"></i> Approve
                        </button>
                        <button type="button" class="btn btn-warning px-4 py-2 fw-semibold text-dark"
                            onclick="openClaimRevise({{ $pica->id }})">
                            <i class="fa fa-refresh me-1"></i> Revise
                        </button>
                        <button type="button" class="btn btn-danger px-4 py-2 fw-semibold"
                            onclick="openClaimReject({{ $pica->id }})">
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
                        @elseif($approvalStatus === 'need_revision')
                            <button type="button" class="btn btn-warning px-4 py-2 fw-semibold text-white" disabled style="background-color: #f59e0b; border: none;">
                                Need Revision
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" disabled style="background-color: #cbd5e1; border: none; color: #64748b;">
                                Waiting Approval
                            </button>
                        @endif
                    @endif

                    <a href="{{ route('claim.pica.index') }}" class="btn btn-secondary px-4 py-2 fw-semibold" style="background-color: #475569; border-color: #475569;">
                        Back
                    </a>
                </div>

                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    @if(\App\Http\Controllers\Pica\PicaController::canUserEditPica(auth()->user(), $pica))
                        <a href="{{ route('claim.pica.edit', $pica->id) }}" class="btn btn-primary px-4 py-2 fw-semibold" style="background-color: #0284c7; border-color: #0284c7;" title="Edit Dokumen PICA">
                            <i class="fa fa-pencil me-1"></i> Edit Header
                        </a>
                    @endif
                    @if(!empty($supportApprovalButtons))
                        @foreach($supportApprovalButtons as $btn)
                            <button type="button" class="btn btn-primary px-3 py-2 fw-semibold"
                                onclick="openSupportApprove({{ $btn['picaId'] }}, {{ $btn['deptIndex'] }}, '{{ $btn['role'] }}')">
                                <i class="bi bi-upload me-1"></i>
                                Upload Evidence ({{ $btn['role'] === 'dept_head' ? 'Dept Head' : 'SPV' }})
                            </button>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>

</div> <!-- end container-fluid -->

    <!-- Support Team Approve Confirmation Modal -->
    <div class="modal fade" id="supportApproveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Upload Evidence</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="supportApproveForm" method="POST" action="#" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p class="mb-3">Silakan unggah bukti (evidence) bahwa departemen Anda telah menyelesaikan support ini.</p>
                        <div class="mb-3">
                            <label for="evidence" class="form-label fw-semibold">Silakan lampirkan bukti (Evidence Upload) <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" id="evidence" name="evidence" accept=".pdf,.png,.jpg,.jpeg" required>
                            <div class="form-text">Maksimal 2MB. Format: PDF, PNG, JPG.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <input type="hidden" name="dept_index" id="saModalDeptIndex">
                        <input type="hidden" name="role" id="saModalRole">
                        <input type="hidden" name="action" value="complete">
                        <button type="submit" class="btn btn-primary">Upload & Complete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Countermeasure PIC Approve Modal -->
    <div class="modal fade" id="cmApproveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Konfirmasi Approve</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">Apakah Anda yakin ingin <strong>Approve</strong> countermeasure ini?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="cmApproveForm" method="POST" action="#">
                        @csrf
                        <input type="hidden" name="action" value="Approved">
                        <button type="submit" class="btn btn-success">Ya, Approve</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Countermeasure PIC Reject Modal -->
    <div class="modal fade" id="cmRejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Reject dengan Alasan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="cmRejectForm" method="POST" action="#">
                    @csrf
                    <input type="hidden" name="action" value="Rejected">
                    <div class="modal-body">
                        <label class="form-label fw-semibold">Alasan Reject <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Tuliskan alasan reject..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Submit Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Claim Approval — Approve Modal -->
    <div class="modal fade" id="claimApproveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Konfirmasi Approve</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="claimApproveForm" method="POST" action="#">
                    @csrf
                    <div class="modal-body">
                        <p class="fs-5">Apakah Anda yakin ingin <strong>Approve</strong> PICA ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Ya, Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Claim Approval — Reject Modal -->
    <div class="modal fade" id="claimRejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Reject dengan Alasan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="claimRejectForm" method="POST" action="#">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label fw-semibold">Alasan Reject <span class="text-danger">*</span></label>
                        <textarea id="claimRejectNotes" name="notes" class="form-control" rows="3" placeholder="Tuliskan alasan reject..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Submit Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Claim Approval — Revise Modal -->
    <div class="modal fade" id="claimReviseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-arrow-counterclockwise me-2"></i>Minta Revisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="claimReviseForm" method="POST" action="#">
                    @csrf
                    <div class="modal-body">
                        <p class="text-muted small mb-2">Data PICA akan dikembalikan ke requester untuk diperbaiki. Approval flow akan di-reset dari awal.</p>
                        <label class="form-label fw-semibold">Catatan Revisi <span class="text-danger">*</span></label>
                        <textarea id="claimReviseNotes" name="notes" class="form-control" rows="3" placeholder="Jelaskan apa yang perlu diperbaiki oleh requester..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-dark"><i class="bi bi-arrow-counterclockwise me-1"></i>Kirim untuk Direvisi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Evidence Modal -->
    <div class="modal fade" id="evidenceModal" tabindex="-1" aria-labelledby="evidenceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="evidenceModalLabel">Evidence Preview</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" onclick="closeEvidenceModal()"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="imageContainer" style="display: none;">
                        <img id="modalImage" src="" alt="Evidence" class="img-fluid" style="max-height: 70vh;">
                    </div>
                    <div id="pdfContainer" style="display: none;">
                        <iframe id="modalPdf" src="" style="width: 100%; height: 70vh; border: none;"></iframe>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal" onclick="closeEvidenceModal()">Close</button>
                    <a id="downloadLink" href="#" download class="btn btn-primary">
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
    let evidenceModal = null;

    function openEvidenceModal(filePath, fileType) {
        const modalElement = document.getElementById('evidenceModal');
        const imageContainer = document.getElementById('imageContainer');
        const pdfContainer = document.getElementById('pdfContainer');
        const modalImage = document.getElementById('modalImage');
        const modalPdf = document.getElementById('modalPdf');
        const downloadLink = document.getElementById('downloadLink');

        // Reset containers
        imageContainer.style.display = 'none';
        pdfContainer.style.display = 'none';

        if (fileType === 'image') {
            modalImage.src = filePath;
            imageContainer.style.display = 'block';
        } else if (fileType === 'pdf') {
            modalPdf.src = filePath;
            pdfContainer.style.display = 'block';
        }

        downloadLink.href = filePath;

        // Create or get existing modal instance
        if (!evidenceModal) {
            evidenceModal = new bootstrap.Modal(modalElement);
        }

        // Show modal
        evidenceModal.show();

        // Cleanup when modal is hidden
        modalElement.addEventListener('hidden.bs.modal', function () {
            modalImage.src = '';
            modalPdf.src = '';
            imageContainer.style.display = 'none';
            pdfContainer.style.display = 'none';
        }, { once: true });
    }

    // Close modal function
    function closeEvidenceModal() {
        if (evidenceModal) {
            evidenceModal.hide();
        }
    }

    // Support Team Approve Modal
    function openSupportApprove(picaId, deptIndex, role) {
        const form = document.getElementById('supportApproveForm');
        const baseUrl = '{{ url("claim/pica") }}/' + picaId + '/support-team-approve';
        form.action = baseUrl;
        document.getElementById('saModalDeptIndex').value = deptIndex;
        document.getElementById('saModalRole').value = role;
        new bootstrap.Modal(document.getElementById('supportApproveModal')).show();
    }

    // Support Team Reject Modal
    function openSupportReject(picaId, deptIndex, role) {
        const form = document.getElementById('supportRejectForm');
        const baseUrl = '{{ url("claim/pica") }}/' + picaId + '/support-team-approve';
        form.action = baseUrl;
        document.getElementById('srModalDeptIndex').value = deptIndex;
        document.getElementById('srModalRole').value = role;
        // Clear previous reason
        form.querySelector('textarea[name="reason"]').value = '';
        new bootstrap.Modal(document.getElementById('supportRejectModal')).show();
    }

    // Countermeasure PIC Approve
    function openCmApprove(picaId, detailId) {
        const form = document.getElementById('cmApproveForm');
        form.action = '{{ url("claim/pica") }}/' + picaId + '/pic-detail-approve/' + detailId;
        new bootstrap.Modal(document.getElementById('cmApproveModal')).show();
    }

    // Countermeasure PIC Reject
    function openCmReject(picaId, detailId) {
        const form = document.getElementById('cmRejectForm');
        form.action = '{{ url("claim/pica") }}/' + picaId + '/pic-detail-approve/' + detailId;
        form.querySelector('textarea[name="reason"]').value = '';
        new bootstrap.Modal(document.getElementById('cmRejectModal')).show();
    }

    // helper action
    function setAction(form, value) {
        let input = form.querySelector('input[name="action"]');

        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'action';
            form.appendChild(input);
        }

        input.value = value;
    }

    // Claim Approval — Approve
    function openClaimApprove(picaId) {
        const form = document.getElementById('claimApproveForm');
        form.action = '{{ url("claim/pica") }}/' + picaId + '/approval';

        setAction(form, 'approve');

        new bootstrap.Modal(document.getElementById('claimApproveModal')).show();
    }

    // Claim Approval — Reject
    function openClaimReject(picaId) {
        const form = document.getElementById('claimRejectForm');
        form.action = '{{ url("claim/pica") }}/' + picaId + '/approval';

        setAction(form, 'reject');

        document.getElementById('claimRejectNotes').value = '';
        new bootstrap.Modal(document.getElementById('claimRejectModal')).show();
    }

    // Claim Approval — Revise
    function openClaimRevise(picaId) {
        const form = document.getElementById('claimReviseForm');
        form.action = '{{ url("claim/pica") }}/' + picaId + '/approval';

        setAction(form, 'revise');

        document.getElementById('claimReviseNotes').value = '';
        new bootstrap.Modal(document.getElementById('claimReviseModal')).show();
    }
    </script>

@push('stylesheets')
<style>
    /* Horizontal Stepper (Compact & Left-Aligned) */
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
    .cr-step-header--revised {
        background-color: #f59e0b;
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
    .cr-step-status--revised {
        color: #f59e0b;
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

@endsection

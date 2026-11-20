<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pica;

use App\DTO\Pica\StorePicaDto;
use App\DTO\Pica\UpdatePicaDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pica\StorePicaRequest;
use App\Http\Requests\Pica\UpdatePicaRequest;
use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\DfmeaHeader;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use App\Models\PfmeaHeader;
use App\Models\Pica;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Services\Pica\PicaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class PicaController extends Controller
{
    public static bool $forceStrict = false;

    public function __construct(
        protected PicaService $service
    ) {}

    /**
     * Backward-compatibility static forwarder for checking PICA creation authorization.
     */
    public static function canUserCreatePica(?User $user = null, bool $strict = false): bool
    {
        return app(PicaService::class)->canUserCreatePica($user, $strict);
    }

    /**
     * Backward-compatibility static forwarder for checking PICA management authorization.
     */
    public static function canUserManagePica(?User $user = null, bool $strict = false, ?Pica $doc = null): bool
    {
        return app(PicaService::class)->canUserManagePica($user, $strict, $doc);
    }

    /**
     * Backward-compatibility static forwarder for checking PICA Excel export authorization.
     */
    public static function canUserExportExcel(?User $user = null, ?Pica $doc = null, bool $strict = false): bool
    {
        return app(PicaService::class)->canUserExportExcel($user, $doc, $strict);
    }

    /**
     * Backward-compatibility static forwarder for checking PICA edit authorization.
     */
    public static function canUserEditPica(?User $user = null, ?Pica $doc = null, bool $strict = false): bool
    {
        return app(PicaService::class)->canUserEditPica($user, $doc, $strict);
    }

    /**
     * Backward-compatibility static forwarder for initiating PICA approvals.
     */
    public static function initApprovals($pica): void
    {
        PicaApprovalController::initApprovals($pica);
    }

    /**
     * Backward-compatibility static forwarder for notifying next PICA approver.
     */
    public static function notifyNextApprover($pica): void
    {
        PicaApprovalController::notifyNextApprover($pica);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = auth()->user();
        $canCreate = $this->service->canUserCreatePica($user);
        $canManage = $this->service->canUserManagePica($user);
        $canEditGeneral = $this->service->canUserEditPica($user);
        $canExportExcelGeneral = $this->service->canUserExportExcel($user);
        $currentUserId = $user?->id;

        $picas = Pica::select([
            'id', 'nomor_pica', 'judul_pica', 'sheet', 'part_number', 'part_name',
            'status_claim', 'approval_status'
        ])->orderBy('id', 'asc')->get();

        return view('claim.pica.index', compact('picas', 'canCreate', 'canManage', 'canEditGeneral', 'canExportExcelGeneral', 'currentUserId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View|RedirectResponse
    {
        if (!$this->service->canUserCreatePica()) {
            return redirect()->route('claim.pica.index')->with('error', 'Akses Ditolak: Hanya pembuat resmi (Kurniawan Sandi & Juju Juhana) atau pemegang role request_claim yang diizinkan membuat PICA.');
        }

        $nomorPica = $this->service->generateNomorPica();

        $masterCustomers = MasterCustomer::with('category')
            ->active()
            ->get()
            ->groupBy(fn($c) => $c->category->name ?? 'UNCATEGORIZED');

        $masterParts = MasterPart::with('customer')->active()->get();
        $pfmeaPics   = User::orderBy('name')->get(['id', 'name', 'username', 'dept_id', 'position_id', 'detail_dept_id']);
        $allUsers    = $pfmeaPics;

        $pfmeas = PfmeaHeader::where('approval_status', 'approved')
            ->select('id', 'pfmea_number', 'subject', 'customer_name', 'created_by')
            ->orderByDesc('id')
            ->get();

        $dfmeas = DfmeaHeader::where('approval_status', 'approved')
            ->select('id', 'document_number', 'part_name', 'customer_name', 'created_by')
            ->orderByDesc('id')
            ->get();

        $qcpcs = QcpcHeader::where('approval_status', 'approved')
            ->select('id', 'part_number', 'customer_name', 'part_name', 'created_by')
            ->orderByDesc('id')
            ->get();

        $departments  = Department::orderBy('name')->get(['id', 'name']);
        $detailDepts  = DetailDepartement::orderBy('name')->get(['id', 'name', 'code', 'departement_id']);
        $supportUsers = User::whereIn('position_id', [2, 3])
            ->get(['id', 'name', 'dept_id', 'detail_dept_id', 'position_id']);

        $supportUsersByDept = [];
        foreach ($supportUsers as $user) {
            $deptId = $user->dept_id;
            if (!isset($supportUsersByDept[$deptId])) {
                $supportUsersByDept[$deptId] = [
                    'dept_heads' => [],
                    'spvs'       => [],
                ];
            }
            if ($user->position_id == 2) {
                $supportUsersByDept[$deptId]['dept_heads'][] = $user;
            } elseif ($user->position_id == 3) {
                $supportUsersByDept[$deptId]['spvs'][] = $user;
            }
        }

        $groupedDepartments = $this->getGroupedDepartments();

        return view('claim.pica.create', compact(
            'nomorPica',
            'pfmeaPics',
            'allUsers',
            'masterCustomers',
            'masterParts',
            'groupedDepartments',
            'departments',
            'supportUsersByDept',
            'pfmeas',
            'dfmeas',
            'qcpcs'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePicaRequest $request): RedirectResponse
    {
        if (!$this->service->canUserCreatePica()) {
            return redirect()->route('claim.pica.index')->with('error', 'Akses Ditolak: Hanya pembuat resmi (Kurniawan Sandi & Juju Juhana) atau pemegang role request_claim yang diizinkan membuat PICA.');
        }

        try {
            $dto = StorePicaDto::fromRequest(
                $request->all(),
                (array) $request->file('bukti_temuan', []),
                (array) $request->file('evidence_report', [])
            );

            $this->service->createDocument($dto, $request->user());

            return redirect()->route('claim.pica.index')->with('success', 'PICA berhasil dibuat dan notifikasi dikirim ke Need Support Team.');
        } catch (Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan PICA: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $pica = Pica::with([
            'evidences',
            'details',
            'whyOccurs',
            'whyFlowOut',
            'countermeasureOccurs',
            'countermeasureFlowOut',
            'pfmea:id,pfmea_number,subject',
            'claimApprovals.user:id,name,username,email,dept_id,position_id,detail_dept_id',
            'claimApprovals.user.department',
            'claimApprovals.user.position',
            'claimApprovals.user.detail_department',
            'claimApprovals.master.user.department',
            'claimApprovals.master.user.position',
        ])->findOrFail($id);

        if ($pica->claimApprovals->isEmpty()) {
            PicaApprovalController::initApprovals($pica);
            if ($pica->approval_status === 'approved') {
                $pica->claimApprovals()->update(['status' => 'approved', 'acted_at' => $pica->updated_at ?? now()]);
            }
            $pica->load([
                'claimApprovals.user:id,name,username,email,dept_id,position_id,detail_dept_id',
                'claimApprovals.user.department',
                'claimApprovals.user.position',
                'claimApprovals.user.detail_department',
                'claimApprovals.master.user.department',
                'claimApprovals.master.user.position',
            ]);
        }

        $groupedDepartments = $this->getGroupedDepartments();

        $canManage = $this->service->canUserManagePica(auth()->user(), false, $pica);
        $canEdit = $this->service->canUserEditPica(auth()->user(), $pica, false);

        return view('claim.pica.show', compact('pica', 'groupedDepartments', 'canManage', 'canEdit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View|RedirectResponse
    {
        $pica = Pica::with([
            'whyOccurs',
            'whyFlowOut',
            'countermeasureOccurs',
            'countermeasureFlowOut',
            'evidences',
            'temporaryActions',
            'permanentActions',
        ])->findOrFail($id);

        if (!$this->service->canUserEditPica(auth()->user(), $pica)) {
            return redirect()->route('claim.pica.show', $id)
                ->with('error', 'Akses Ditolak: Hanya pembuat dokumen atau role pembuat yang diizinkan mengedit dokumen PICA ini.');
        }

        $pfmeaPics       = User::role('request_pfmea')->orderBy('name')->get();
        $allUsers        = User::orderBy('name')->get(['id', 'name']);
        $masterParts     = MasterPart::with('customer')->active()->get();
        $masterCustomers = MasterCustomer::with('category')->active()->get()
            ->groupBy(fn($c) => $c->category->name ?? 'UNCATEGORIZED');

        $departments  = Department::orderBy('name')->get(['id', 'name']);
        $detailDepts  = DetailDepartement::orderBy('name')->get(['id', 'name', 'code', 'departement_id']);
        $supportUsers = User::whereIn('position_id', [2, 3])->get(['id', 'name', 'dept_id', 'detail_dept_id', 'position_id']);

        $supportUsersByDept = [];
        foreach ($supportUsers as $user) {
            $deptId = $user->dept_id;
            if (!isset($supportUsersByDept[$deptId])) {
                $supportUsersByDept[$deptId] = [
                    'dept_heads' => [],
                    'spvs'       => [],
                ];
            }
            if ($user->position_id == 2) {
                $supportUsersByDept[$deptId]['dept_heads'][] = $user;
            } elseif ($user->position_id == 3) {
                $supportUsersByDept[$deptId]['spvs'][] = $user;
            }
        }

        $groupedDepartments = $this->getGroupedDepartments();

        return view('claim.pica.edit', compact(
            'pica',
            'pfmeaPics',
            'allUsers',
            'masterCustomers',
            'masterParts',
            'groupedDepartments',
            'departments',
            'supportUsersByDept'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePicaRequest $request, int $id): RedirectResponse
    {
        $pica = Pica::findOrFail($id);

        if (!$this->service->canUserEditPica($request->user(), $pica)) {
            return redirect()->route('claim.pica.show', $id)
                ->with('error', 'Akses Ditolak: Hanya pembuat dokumen atau role pembuat yang diizinkan mengedit dokumen PICA ini.');
        }

        try {
            $dto = UpdatePicaDto::fromRequest(
                $request->all(),
                (array) $request->file('bukti_temuan', []),
                (array) $request->file('evidence_report', [])
            );

            $this->service->updateDocument($pica, $dto, $request->user());

            return redirect()->route('claim.pica.show', $id)
                ->with('success', 'PICA berhasil diupdate dan dikembalikan ke proses approval.');
        } catch (Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate PICA: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $pica = Pica::findOrFail($id);
        if (!$this->service->canUserEditPica(null, $pica, false)) {
            return redirect()->route('claim.pica.index')->with('error', 'Akses Ditolak: Anda tidak memiliki hak untuk menghapus dokumen PICA ini.');
        }

        try {
            $this->service->deleteDocument($pica);

            return redirect()->route('claim.pica.index')->with('success', 'PICA berhasil dihapus');
        } catch (Throwable $e) {
            return redirect()->route('claim.pica.index')->with('error', 'Gagal menghapus PICA: ' . $e->getMessage());
        }
    }

    /**
     * Search PFMEA documents for dropdown
     */
    public function searchPfmea(Request $request): JsonResponse
    {
        $results = $this->service->searchPfmea($request->get('q'));
        return response()->json(['results' => $results]);
    }

    /**
     * Search Departments (Dept Head & SPV) for dropdown
     */
    public function searchDepartments(Request $request): JsonResponse
    {
        $results = $this->service->searchDepartments($request->get('q'));
        return response()->json(['results' => $results]);
    }

    /**
     * Search DFMEA documents for dropdown
     */
    public function searchDfmea(Request $request): JsonResponse
    {
        $results = $this->service->searchDfmea($request->get('q'));
        return response()->json(['results' => $results]);
    }

    /**
     * Search QCPC documents for dropdown
     */
    public function searchQcpc(Request $request): JsonResponse
    {
        $results = $this->service->searchQcpc($request->get('q'));
        return response()->json(['results' => $results]);
    }

    /**
     * Auto-login for email notifications (signed route)
     */
    public function autoLogin(int $id, int $user_id): RedirectResponse
    {
        return redirect()->route('claim.pica.show', $id);
    }

    /**
     * Upload Evidence for Temporary/Permanent Action by SPV or Dept Head
     */
    public function uploadActionEvidence(Request $request, int $picaId): RedirectResponse
    {
        $request->validate([
            'action_type' => 'required|in:temporary,permanent',
            'evidence'    => 'required|mimes:pdf,png,jpg,jpeg|max:2048',
            'role'        => 'required|in:dept_head,spv',
        ]);

        $pica = Pica::findOrFail($picaId);
        $currentUser = Auth::user();

        $success = $this->service->uploadActionEvidence(
            $pica,
            $request->action_type,
            $request->file('evidence'),
            $currentUser,
            $request->role
        );

        if (!$success) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk upload evidence ini.');
        }

        return redirect()->back()->with('success', 'Evidence berhasil diupload.');
    }

    // =========================================================
    // PROXY HELPERS (DELEGASI KE SUB-CONTROLLERS)
    // =========================================================

    public function approvalAction(Request $request, int $picaId)
    {
        return app(PicaApprovalController::class)->approvalAction($request, $picaId);
    }

    public function approveSupportTeam(Request $request, int $id)
    {
        return app(PicaApprovalController::class)->approveSupportTeam($request, $id);
    }

    public function approvePicDetail(Request $request, int $picaId, int $detailId)
    {
        return app(PicaApprovalController::class)->approvePicDetail($request, $picaId, $detailId);
    }

    public function exportExcel(int $id)
    {
        return app(PicaExportController::class)->exportExcel($id);
    }

    public function exportPdf(int $id)
    {
        return app(PicaExportController::class)->exportPdf($id);
    }

    /**
     * Build grouped departments for Need Support Team selection.
     * Separates HRGA, EHS, IT, PE, and ME into distinct categories.
     */
    private function getGroupedDepartments(): array
    {
        $departments  = Department::orderBy('name')->get();
        $detailDepts  = DetailDepartement::orderBy('name')->get();
        $supportUsers = User::whereIn('position_id', [2, 3])
            ->get(['id', 'name', 'dept_id', 'detail_dept_id', 'position_id']);

        $categories = [
            [
                'name' => 'Marketing',
                'dept_id' => 1,
                'detail_dept_codes' => ['MKT'],
            ],
            [
                'name' => 'Product Engineering',
                'dept_id' => 3,
                'detail_dept_codes' => ['NPD', 'RND'],
            ],
            [
                'name' => 'Produksi',
                'dept_id' => 4,
                'detail_dept_codes' => ['PA', 'INJSUR'],
            ],
            [
                'name' => 'HRGA',
                'dept_id' => 5,
                'detail_dept_codes' => ['HR', 'GA'],
            ],
            [
                'name' => 'EHS',
                'dept_id' => 5,
                'detail_dept_codes' => ['EHS'],
            ],
            [
                'name' => 'IT',
                'dept_id' => 5,
                'detail_dept_codes' => ['IT'],
            ],
            [
                'name' => 'Purchasing',
                'dept_id' => 6,
                'detail_dept_codes' => ['PUR'],
            ],
            [
                'name' => 'Finance',
                'dept_id' => 7,
                'detail_dept_codes' => ['FA'],
            ],
            [
                'name' => 'Quality',
                'dept_id' => 8,
                'detail_dept_codes' => ['QC', 'QA'],
            ],
            [
                'name' => 'PPIC',
                'dept_id' => 9,
                'detail_dept_codes' => ['PPC', 'IC'],
            ],
            [
                'name' => 'Process Engineering',
                'dept_id' => 14,
                'detail_dept_codes' => ['PE'],
            ],
            [
                'name' => 'Maintenance Engineering',
                'dept_id' => 14,
                'detail_dept_codes' => ['ME', 'MEUTY'],
            ],
            [
                'name' => 'Board Of Director',
                'dept_id' => 11,
                'detail_dept_codes' => ['BOD'],
            ],
            [
                'name' => 'Admin',
                'dept_id' => 17,
                'detail_dept_codes' => ['ADM'],
            ],
        ];

        $groupedDepartments = [];
        $handledDetailDeptIds = [];

        foreach ($categories as $cat) {
            $matchedDetails = $detailDepts->where('departement_id', $cat['dept_id'])
                ->whereIn('code', $cat['detail_dept_codes']);

            if ($matchedDetails->isEmpty()) {
                continue;
            }

            $detailItems = [];
            foreach ($matchedDetails as $detailDept) {
                $handledDetailDeptIds[] = $detailDept->id;

                $dh = $supportUsers->where('position_id', 2)->where('dept_id', $cat['dept_id'])->where('detail_dept_id', $detailDept->id)->first();
                if (!$dh) {
                    $dh = $supportUsers->where('position_id', 2)->where('dept_id', $cat['dept_id'])->first();
                }

                $spv = $supportUsers->where('position_id', 3)->where('dept_id', $cat['dept_id'])->where('detail_dept_id', $detailDept->id)->first();

                $detailItems[] = [
                    'detail_dept'  => $detailDept->name,
                    'dept_head'    => $dh ? $dh->name : '-',
                    'dept_head_id' => $dh ? $dh->id : null,
                    'spv'          => $spv ? $spv->name : '-',
                    'spv_id'       => $spv ? $spv->id : null,
                ];
            }

            if (count($detailItems) > 0) {
                $groupedDepartments[] = [
                    'id' => json_encode([
                        'dept'         => $cat['name'],
                        'detail_items' => $detailItems,
                    ]),
                    'name' => $cat['name'],
                ];
            }
        }

        // Fallback for any other dynamically added departments not covered by static categories
        foreach ($departments as $dept) {
            $remainingDetails = $detailDepts->where('departement_id', $dept->id)
                ->whereNotIn('id', $handledDetailDeptIds);

            if ($remainingDetails->isNotEmpty()) {
                $detailItems = [];
                foreach ($remainingDetails as $detailDept) {
                    $dh = $supportUsers->where('position_id', 2)->where('dept_id', $dept->id)->where('detail_dept_id', $detailDept->id)->first();
                    if (!$dh) {
                        $dh = $supportUsers->where('position_id', 2)->where('dept_id', $dept->id)->first();
                    }
                    $spv = $supportUsers->where('position_id', 3)->where('dept_id', $dept->id)->where('detail_dept_id', $detailDept->id)->first();
                    $detailItems[] = [
                        'detail_dept'  => $detailDept->name,
                        'dept_head'    => $dh ? $dh->name : '-',
                        'dept_head_id' => $dh ? $dh->id : null,
                        'spv'          => $spv ? $spv->name : '-',
                        'spv_id'       => $spv ? $spv->id : null,
                    ];
                }
                if (count($detailItems) > 0) {
                    $groupedDepartments[] = [
                        'id' => json_encode([
                            'dept'         => $dept->name,
                            'detail_items' => $detailItems,
                        ]),
                        'name' => $dept->name,
                    ];
                }
            }
        }

        return $groupedDepartments;
    }
}

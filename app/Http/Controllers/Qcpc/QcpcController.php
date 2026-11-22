<?php

declare(strict_types=1);

namespace App\Http\Controllers\Qcpc;

use App\DTO\Qcpc\StoreQcpcDto;
use App\DTO\Qcpc\UpdateQcpcDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Qcpc\StoreQcpcRequest;
use App\Http\Requests\Qcpc\UpdateQcpcRequest;
use App\Models\MasterPart;
use App\Models\MasterCustomer;
use App\Models\PfmeaHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Services\Qcpc\QcpcService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class QcpcController extends Controller
{
    public static bool $forceStrict = false;

    public function __construct(
        protected QcpcService $service
    ) {}

    /**
     * Backward-compatibility static forwarder for checking QCPC creation authorization.
     */
    public static function canUserCreateQcpc(?User $user = null, bool $strict = false): bool
    {
        return app(QcpcService::class)->canUserCreateQcpc($user, $strict);
    }

    /**
     * Backward-compatibility static forwarder for checking QCPC management authorization.
     */
    public static function canUserManageQcpc(?User $user = null, bool $strict = false, ?QcpcHeader $doc = null): bool
    {
        return app(QcpcService::class)->canUserManageQcpc($user, $strict, $doc);
    }

    /**
     * Backward-compatibility static forwarder for checking QCPC Excel export authorization.
     */
    public static function canUserExportExcel(?User $user = null, ?QcpcHeader $doc = null, bool $strict = false): bool
    {
        return app(QcpcService::class)->canUserExportExcel($user, $doc, $strict);
    }

    /**
     * Backward-compatibility static forwarder for checking QCPC Edit authorization.
     */
    public static function canUserEditQcpc(?User $user = null, ?QcpcHeader $doc = null, bool $strict = false): bool
    {
        return app(QcpcService::class)->canUserEditQcpc($user, $doc, $strict);
    }

    /**
     * Backward-compatibility static forwarder for initiating QCPC approvals.
     */
    public static function initApprovals(QcpcHeader $qcpc): void
    {
        app(QcpcService::class)->initApprovals($qcpc);
    }

    /**
     * Backward-compatibility static forwarder for notifying QCPC approver.
     */
    public static function notifyApprover(QcpcHeader $qcpc, User $user): void
    {
        app(QcpcService::class)->notifyApprover($qcpc, $user);
    }

    public function index(): View
    {
        $user = auth()->user();
        $canCreate = $this->service->canUserCreateQcpc($user);
        $canManage = $this->service->canUserManageQcpc($user);
        $canEditGeneral = $this->service->canUserEditQcpc($user);
        $canExportExcelGeneral = $this->service->canUserExportExcel($user);
        $currentUserId = $user?->id;

        $documents = QcpcHeader::select([
            'id', 'document_number', 'customer_name', 'part_name', 'part_number',
            'model', 'line', 'revision', 'approval_status', 'created_by'
        ])->with([
            'revisionHistories:id,qcpc_header_id,revision,is_processed,description,engineer,revision_date,revision_category',
            'approvals:id,qcpc_header_id,user_id,status,step',
        ])->orderBy('id', 'asc')->get();

        $masterCustomers = MasterCustomer::active()->orderBy('name')->get();
        $masterParts = MasterPart::active()->with('customer')->orderBy('part_name')->orderBy('part_number')->get();
        $masterPartsList = $masterParts->map(function ($p) {
            return [
                'id' => (string) $p->id,
                'part_number' => (string) $p->part_number,
                'part_name' => (string) $p->part_name,
                'customer_name' => (string) ($p->customer ? $p->customer->name : ''),
                'model' => (string) ($p->model ?? '')
            ];
        })->values();

        return view('qcpc.index', compact('documents', 'canCreate', 'canManage', 'canEditGeneral', 'canExportExcelGeneral', 'currentUserId', 'masterParts', 'masterCustomers', 'masterPartsList'));
    }

    public function create(): View|RedirectResponse
    {
        if (!$this->service->canUserCreateQcpc()) {
            return redirect()->route('qcpc.index')->with('error', 'Akses Ditolak: Anda hanya memiliki izin untuk melihat dokumen QCPC.');
        }

        $defaultDocNumber = $this->service->generateDocNumber(date('Y-m-d'));
        $masterCustomers = MasterCustomer::active()->orderBy('name')->get();
        $masterParts = MasterPart::active()->with('customer')->orderBy('part_name')->orderBy('part_number')->get();
        $masterPartsList = $masterParts->map(function ($p) {
            return [
                'id'            => (string) $p->id,
                'customer_name' => (string) ($p->customer ? $p->customer->name : ''),
                'model'         => (string) ($p->model ?? ''),
                'part_name'     => (string) $p->part_name,
                'part_number'   => (string) $p->part_number,
            ];
        })->values();

        return view('qcpc.create', compact('defaultDocNumber', 'masterCustomers', 'masterPartsList'));
    }

    /**
     * Generate automatic QCPC document number based on year and sequential counter
     * Format: QCPC/[Tahun]/[No Urut 3 Digit] (e.g. QCPC/2026/001)
     */
    public function generateDocNumber(Request $request): JsonResponse
    {
        $publishDate = $request->get('publish_date') ?: date('Y-m-d');
        $documentNumber = $this->service->generateDocNumber($publishDate);

        return response()->json([
            'document_number' => $documentNumber,
            'publish_date'    => $publishDate,
        ]);
    }

    public function store(StoreQcpcRequest $request): RedirectResponse
    {
        if (!$this->service->canUserCreateQcpc()) {
            return redirect()->route('qcpc.index')->with('error', 'Akses Ditolak: Anda hanya memiliki izin untuk melihat dokumen QCPC.');
        }

        try {
            $dto = StoreQcpcDto::fromRequest($request->all());
            $this->service->createDocument($dto, $request->user());

            return redirect()->route('qcpc.index')->with('success', 'Data QCPC berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $doc = QcpcHeader::with([
            'details',
            'approvals.user:id,name,username,email,dept_id,position_id,detail_dept_id',
            'approvals.user.department',
            'approvals.user.position',
            'approvals.user.detail_department',
            'revisionHistories',
            'creator:id,name,username',
            'pfmeaHeader:id,pfmea_number,subject',
        ])->findOrFail($id);

        if ($doc->approvals->isEmpty()) {
            self::initApprovals($doc);
            if ($doc->approval_status === 'approved') {
                $doc->approvals()->update(['status' => 'approved', 'acted_at' => $doc->updated_at ?? now()]);
            }
            $doc->load([
                'approvals.user:id,name,username,email,dept_id,position_id,detail_dept_id',
                'approvals.user.department',
                'approvals.user.position',
                'approvals.user.detail_department',
            ]);
        }

        $authUser = auth()->user();
        $canManage = $this->service->canUserManageQcpc($authUser, false, $doc);
        $canEdit = $this->service->canUserEditQcpc($authUser, $doc);
        $canEditRow = false;
        if ($authUser && $canEdit) {
            $isAuthorizedRole = (
                $doc->created_by == $authUser->id ||
                $authUser->hasRole('admin') ||
                $authUser->hasRole('Admin') ||
                $authUser->hasRole('request_qcpc') ||
                $authUser->hasRole('request_pfmea') ||
                in_array($authUser->username, ['ajisatu', 'admin'], true)
            );
            $canEditRow = $isAuthorizedRole && $doc->isUnderRevision();
        }

        $canManageRevision = $this->canUserManageRevision($doc);

        return view('qcpc.show', compact('doc', 'canEditRow', 'canManage', 'canEdit', 'canManageRevision'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        $doc = QcpcHeader::findOrFail($id);
        if (!$this->service->canUserEditQcpc(auth()->user(), $doc)) {
            return redirect()->route('qcpc.show', $doc->id)->with('error', 'Akses Ditolak: Anda tidak memiliki izin untuk mengedit dokumen QCPC.');
        }

        return view('qcpc.edit', compact('doc'));
    }

    public function update(UpdateQcpcRequest $request, int $id): RedirectResponse
    {
        $header = QcpcHeader::findOrFail($id);
        if (!$this->service->canUserEditQcpc(auth()->user(), $header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Anda tidak memiliki izin untuk memperbarui dokumen QCPC.');
        }

        try {
            $dto = UpdateQcpcDto::fromRequest($request->all());
            $this->service->updateDocument($header, $dto, $request->user());

            return redirect()->back()->with('success', 'Data berhasil diupdate.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        $header = QcpcHeader::findOrFail($id);
        if (!$this->service->canUserEditQcpc(auth()->user(), $header)) {
            return redirect()->route('qcpc.index')->with('error', 'Akses Ditolak: Anda tidak memiliki izin untuk menghapus dokumen QCPC.');
        }

        try {
            $this->service->deleteDocument($header);

            return redirect()->route('qcpc.index')->with('success', 'Dokumen QCPC berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->route('qcpc.index')->with('error', 'Gagal menghapus dokumen QCPC: ' . $e->getMessage());
        }
    }

    public function addRow(int $id): RedirectResponse
    {
        $header = QcpcHeader::findOrFail($id);
        if (!$this->service->canUserEditQcpc(auth()->user(), $header)) {
            return redirect()->back()->with('error', 'Akses Ditolak: Anda tidak memiliki izin menambah baris QCPC.');
        }

        $this->service->addRow($header);

        return redirect()->back()->with('success', 'Baris baru berhasil ditambahkan.');
    }

    public function destroyDetail(int $id): JsonResponse
    {
        try {
            $detail = QcpcDetail::findOrFail($id);
            $header = $detail->header ?? QcpcHeader::find($detail->qcpc_header_id);
            if (!$this->service->canUserEditQcpc(auth()->user(), $header)) {
                return response()->json(['success' => false, 'message' => 'Akses Ditolak: Anda tidak memiliki izin menghapus baris QCPC.'], 403);
            }

            $this->service->deleteDetail($id);

            return response()->json(['success' => true, 'message' => 'Baris berhasil dihapus dari database.']);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus baris: ' . $e->getMessage()], 500);
        }
    }

    public function getPfmeaData(int $id): JsonResponse
    {
        try {
            $data = $this->service->getPfmeaData($id);

            return response()->json(array_merge(['success' => true], $data));
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data PFMEA: ' . $e->getMessage(),
            ], 404);
        }
    }

    public function autoLogin(int $id, int $user_id): RedirectResponse
    {
        return redirect()->route('qcpc.show', $id);
    }

    public function autoLoginList(int $user_id): RedirectResponse
    {
        return redirect()->route('qcpc.index');
    }

    public function canUserManageRevision(QcpcHeader $header): bool
    {
        return app(QcpcRevisionController::class)->canUserManageRevision($header);
    }
}

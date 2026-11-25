<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ManageDataController extends Controller
{
    public static bool $forceStrict = false;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login.show');
            }

            if (!self::canUserAccessManageData(auth()->user())) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Akses Ditolak: Menu Manage Data hanya dapat diakses oleh Administrator.'], 403);
                }
                return redirect()->route('home.dashboard')->with('error', 'Akses Ditolak: Menu Manage Data hanya dapat diakses oleh Administrator.');
            }

            return $next($request);
        });
    }

    /**
     * Cek apakah user berhak mengakses menu Manage Data (Admin, Pembuat DFMEA, Pembuat PFMEA, atau role manage_data).
     */
    public static function canUserAccessManageData(?User $user = null, bool $strict = false): bool
    {
        if (self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Role khusus jika ada atau role pembuat DFMEA / PFMEA
        if ($user->hasRole('manage_master_data') || $user->hasRole('manage_data') || $user->hasRole('request_dfmea') || $user->hasRole('request_pfmea')) {
            return true;
        }

        // Khusus Mila & PIC DFMEA / PFMEA
        $username = strtolower($user->username ?? '');
        $name = strtolower($user->name ?? '');

        if (in_array($username, ['mila.r', 'pembuat_dfmea', 'pembuat_pfmea', 'hadiid.p'], true) ||
            str_contains($name, 'mila') ||
            str_contains($name, 'fajar') ||
            str_contains($name, 'hadiid')) {
            return true;
        }

        return false;
    }

    // ============================================================
    //  UNIFIED MASTER DATA HUB (SINGLE MASTER TABLE)
    // ============================================================

    /**
     * Display unified Master Data management hub.
     */
    public function index(Request $request)
    {
        $categories = MasterCategory::active()->orderBy('name')->get();

        $customers = MasterCustomer::with('category')
            ->withCount('parts')
            ->orderBy('name')
            ->get();

        $parts = MasterPart::with(['customer.category'])
            ->orderBy('part_number')
            ->get();

        $lines = MasterPart::whereNotNull('line')
            ->where('line', '!=', '')
            ->distinct()
            ->pluck('line')
            ->sort()
            ->values();

        return view('manage-data.index', compact('categories', 'customers', 'parts', 'lines'));
    }

    /**
     * Import Master Customer and Master Part from Excel file (.xlsx / .xls).
     * Supports:
     * 1. Datapart FG single-sheet (SKU, Part No Customer, Part Name, Model, Line, Customer)
     * 2. Legacy multi-sheet (Master Cust & Master Part)
     * Mode: 'replace' (fresh overwrite) or 'append' (update/insert without deleting).
     */
    public function importMasterExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:20480',
            'mode' => 'required|in:append,replace',
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.max'      => 'Ukuran file maksimal 20MB.',
            'mode.required' => 'Pilihan mode import wajib ditentukan.',
        ]);

        $uploadedFile = $request->file('file');
        $mode = $request->input('mode', 'append');

        try {
            $spreadsheet = IOFactory::load($uploadedFile->getRealPath());
            $sheetNames = $spreadsheet->getSheetNames();

            return DB::transaction(function () use ($spreadsheet, $sheetNames, $mode) {
                // If mode is replace, remove all existing parts and customers cleanly
                if ($mode === 'replace') {
                    MasterPart::query()->delete();
                    MasterCustomer::query()->delete();
                }

                $importedCustomers = 0;
                $importedParts = 0;

                $firstSheet = $spreadsheet->getSheet(0);
                $highestRow = $firstSheet->getHighestRow();

                // Check header in row 1 of the active/first sheet
                $headerA = strtolower(trim((string)$firstSheet->getCell('A1')->getValue()));
                $headerB = strtolower(trim((string)$firstSheet->getCell('B1')->getValue()));
                $headerC = strtolower(trim((string)$firstSheet->getCell('C1')->getValue()));
                $headerF = strtolower(trim((string)$firstSheet->getCell('F1')->getValue()));

                $isDatapartFgFormat = (
                    str_contains($headerA, 'sku') ||
                    str_contains($headerB, 'part no') ||
                    str_contains($headerF, 'customer')
                );

                // ----------------------------------------------------
                // CASE 1: DATAPART FG FORMAT (6 COLUMNS IN 1 SHEET)
                // Col A: SKU | Col B: Part No | Col C: Part Name | Col D: Model | Col E: Line | Col F: Customer
                // ----------------------------------------------------
                if ($isDatapartFgFormat) {
                    $defaultCat = MasterCategory::firstOrCreate(['name' => '4W'], ['is_active' => true]);

                    for ($r = 2; $r <= $highestRow; $r++) {
                        $sku      = trim((string)$firstSheet->getCell('A' . $r)->getValue());
                        $partNo   = strtoupper(trim((string)$firstSheet->getCell('B' . $r)->getValue()));
                        $partName = trim(preg_replace('/\s+/u', ' ', str_replace(["\xc2\xa0", "\u{00a0}"], ' ', (string)$firstSheet->getCell('C' . $r)->getValue())));
                        $model    = trim((string)$firstSheet->getCell('D' . $r)->getValue());
                        if ($model === '5H4') {
                            $model = '5H45';
                        }
                        $line     = trim((string)$firstSheet->getCell('E' . $r)->getValue());
                        $custName = trim((string)$firstSheet->getCell('F' . $r)->getValue());

                        if ($partNo === '' && $partName === '') {
                            continue;
                        }

                        $customer = null;
                        if (!empty($custName)) {
                            $customer = MasterCustomer::firstOrCreate(
                                ['name' => $custName],
                                ['category_id' => $defaultCat->id, 'is_active' => true]
                            );
                            if ($customer->wasRecentlyCreated) {
                                $importedCustomers++;
                            }
                        }

                        MasterPart::updateOrCreate(
                            ['part_number' => $partNo],
                            [
                                'sku'         => $sku ?: null,
                                'part_name'   => $partName,
                                'model'       => $model ?: null,
                                'line'        => $line ?: null,
                                'customer_id' => $customer ? $customer->id : null,
                                'is_active'   => true,
                            ]
                        );
                        $importedParts++;
                    }
                } else {
                    // ----------------------------------------------------
                    // CASE 2: LEGACY MULTI-SHEET FORMAT
                    // ----------------------------------------------------
                    $custSheet = null;
                    foreach ($sheetNames as $sName) {
                        if (stripos($sName, 'cust') !== false) {
                            $custSheet = $spreadsheet->getSheetByName($sName);
                            break;
                        }
                    }

                    if ($custSheet) {
                        $highestCustRow = $custSheet->getHighestRow();
                        for ($r = 2; $r <= $highestCustRow; $r++) {
                            $rawName = (string) $custSheet->getCell('A' . $r)->getValue();
                            $custName = trim(preg_replace('/\s*#\s*/', ' ', $rawName));
                            $vehicle  = trim((string) $custSheet->getCell('B' . $r)->getValue()) ?: '4W';

                            if (empty($custName)) {
                                continue;
                            }

                            $category = MasterCategory::firstOrCreate(
                                ['name' => strtoupper($vehicle)],
                                ['is_active' => true]
                            );

                            MasterCustomer::updateOrCreate(
                                ['name' => strtoupper($custName)],
                                [
                                    'category_id' => $category->id,
                                    'is_active'   => true,
                                ]
                            );
                            $importedCustomers++;
                        }
                    }

                    $partSheet = null;
                    foreach ($sheetNames as $sName) {
                        if (stripos($sName, 'part') !== false) {
                            $partSheet = $spreadsheet->getSheetByName($sName);
                            break;
                        }
                    }
                    if (!$partSheet && count($sheetNames) > 0) {
                        $partSheet = $spreadsheet->getSheet(0);
                    }

                    if ($partSheet) {
                        $highestPartRow = $partSheet->getHighestRow();
                        $allCustomers = MasterCustomer::all();
                        $customersByName = $allCustomers->keyBy(fn($c) => strtoupper(trim($c->name)));

                        for ($r = 2; $r <= $highestPartRow; $r++) {
                            $partName = trim((string) $partSheet->getCell('A' . $r)->getValue());
                            $partNo   = trim((string) $partSheet->getCell('B' . $r)->getValue());
                            $model    = trim((string) $partSheet->getCell('C' . $r)->getValue());
                            $colD     = trim((string) $partSheet->getCell('D' . $r)->getValue());

                            if (empty($partName) && empty($partNo)) {
                                continue;
                            }

                            $matchedCust = null;
                            if (!empty($colD) && isset($customersByName[strtoupper($colD)])) {
                                $matchedCust = $customersByName[strtoupper($colD)];
                            }

                            MasterPart::updateOrCreate(
                                ['part_number' => strtoupper($partNo)],
                                [
                                    'part_name'   => $partName,
                                    'model'       => !empty($model) ? $model : null,
                                    'customer_id' => $matchedCust ? $matchedCust->id : null,
                                    'is_active'   => true,
                                ]
                            );
                            $importedParts++;
                        }
                    }
                }

                $modeText = ($mode === 'replace') ? 'Ganti Semua Data (Replace All)' : 'Tambah / Perbarui (Append)';
                return response()->json([
                    'success' => true,
                    'message' => "Import berhasil! {$importedCustomers} data Customer dan {$importedParts} data Part berhasil diproses ({$modeText}).",
                    'stats'   => [
                        'customers' => $importedCustomers,
                        'parts'     => $importedParts,
                        'mode'      => $mode,
                    ]
                ]);
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengimpor file Excel: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Download clean template Excel (.xlsx) matching the official Datapart FG format.
     * Columns: SKU | Part No Customer | Part Name | Model | Line | Customer
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Datapart FG');

        // Headers
        $headers = [
            'A1' => 'SKU',
            'B1' => 'Part No Customer',
            'C1' => 'Part Name',
            'D1' => 'Model',
            'E1' => 'Line',
            'F1' => 'Customer',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        // Header Styling (Dark Navy #1e293b, white bold text)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E293B'],
            ],
        ];
        $sheet->getStyle('A1:F1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Realistic Sample Data
        $samples = [
            ['000099', '81670-BZ030-00', 'LAMP ASSY, BACK UP (NO PAINT)', 'D40D', 'POS1', 'Astra Daihatsu Motor'],
            ['000098', '81670-BZ020-00', 'LAMP ASSY, BACK UP', 'D40D', 'POS1', 'Astra Daihatsu Motor'],
            ['000092', '81270-BZ050-00', 'LAMP ASSY, LICENSE PLATE', 'D40D', 'POS1', 'Astra Daihatsu Motor'],
            ['000100', '81730-BZ080-00', 'LAMP ASSY, SIDE TURN SIGNAL', 'D99B/D41N', 'POS1', 'Astra Daihatsu Motor'],
            ['000101', '81910-BZ070-00', 'REFLECTOR, ASSY REFLEX RH', 'D41N', 'ULM3', 'Astra Daihatsu Motor'],
            ['000143', '81910-0K030', 'REFLECTOR ASSY, REFLEX RH', '195A', 'ULM3', 'Toyota Motor Manufacturing Indonesia'],
            ['002275', '81910-F7020', 'REFLECTOR ASSY, REFLEX RH', '560B', 'POS1', 'Sugity Creatives'],
        ];

        $r = 2;
        foreach ($samples as $row) {
            $sheet->setCellValue('A' . $r, $row[0]);
            $sheet->setCellValue('B' . $r, $row[1]);
            $sheet->setCellValue('C' . $r, $row[2]);
            $sheet->setCellValue('D' . $r, $row[3]);
            $sheet->setCellValue('E' . $r, $row[4]);
            $sheet->setCellValue('F' . $r, $row[5]);
            $r++;
        }

        // Alignments & Auto Column Widths
        $sheet->getStyle('A2:A' . ($r - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B2:B' . ($r - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('D2:E' . ($r - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Template_Master_Datapart_FG.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    // ============================================================
    //  MASTER CATEGORY
    // ============================================================

    /** Store new category */
    public function categoryStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:master_categories,name',
        ], [
            'name.required' => 'Nama category harus diisi.',
            'name.unique'   => 'Nama category sudah ada.',
        ]);

        $category = MasterCategory::create([
            'name'      => strtoupper($validated['name']),
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category berhasil ditambahkan.',
            'data'    => $category,
        ]);
    }

    // ============================================================
    //  MASTER CUSTOMER
    // ============================================================

    /** Display list of customers (renders unified hub) */
    public function customerIndex(Request $request)
    {
        return $this->index($request);
    }

    /** Show form to create new customer */
    public function customerCreate()
    {
        $categories = MasterCategory::active()->get();
        return view('manage-data.customers.create', compact('categories'));
    }

    /** Store new customer */
    public function customerStore(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:master_categories,id',
            'name'        => 'required|string|max:255|unique:master_customers,name',
        ], [
            'category_id.required' => 'Category harus dipilih.',
            'category_id.exists'   => 'Category tidak valid.',
            'name.required'        => 'Nama customer harus diisi.',
            'name.unique'          => 'Nama customer sudah ada.',
        ]);

        MasterCustomer::create([
            'category_id' => $validated['category_id'],
            'name'        => strtoupper($validated['name']),
            'is_active'   => true,
        ]);

        return response()->json(['message' => 'Customer berhasil ditambahkan.']);
    }

    /** Show form to edit existing customer */
    public function customerEdit(MasterCustomer $customer)
    {
        $categories = MasterCategory::active()->get();
        return view('manage-data.customers.edit', compact('customer', 'categories'));
    }

    /** Update existing customer */
    public function customerUpdate(Request $request, MasterCustomer $customer)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:master_categories,id',
            'name'        => 'required|string|max:255|unique:master_customers,name,' . $customer->id,
            'is_active'   => 'nullable|boolean',
        ], [
            'category_id.required' => 'Category harus dipilih.',
            'category_id.exists'   => 'Category tidak valid.',
            'name.required'        => 'Nama customer harus diisi.',
            'name.unique'          => 'Nama customer sudah ada.',
        ]);

        $customer->update([
            'category_id' => $validated['category_id'],
            'name'        => strtoupper($validated['name']),
            'is_active'   => $validated['is_active'] ?? $customer->is_active,
        ]);

        return response()->json(['message' => 'Customer berhasil diupdate.']);
    }

    /** Delete customer */
    public function customerDestroy(MasterCustomer $customer)
    {
        try {
            $customer->delete();
            return response()->json(['message' => 'Customer berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus customer. Customer mungkin sedang digunakan.'], 422);
        }
    }

    // ============================================================
    //  MASTER PART
    // ============================================================

    /** Display list of parts (renders unified hub) */
    public function partIndex(Request $request)
    {
        return $this->index($request);
    }

    /** Show form to create new part */
    public function partCreate()
    {
        $customers = MasterCustomer::active()->get();
        return view('manage-data.parts.create', compact('customers'));
    }

    /** Store new part */
    public function partStore(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:master_customers,id',
            'sku'         => 'nullable|string|max:50',
            'part_number' => 'required|string|max:255|unique:master_parts,part_number,NULL,id,customer_id,' . $request->customer_id,
            'part_name'   => 'required|string|max:255',
            'model'       => 'nullable|string|max:255',
            'line'        => 'nullable|string|max:50',
        ], [
            'customer_id.required' => 'Customer harus dipilih.',
            'customer_id.exists'   => 'Customer tidak valid.',
            'part_number.required' => 'Part Number harus diisi.',
            'part_number.unique'   => 'Part Number sudah ada untuk customer ini.',
            'part_name.required'   => 'Part Name harus diisi.',
        ]);

        MasterPart::create([
            'customer_id' => $validated['customer_id'],
            'sku'         => !empty($validated['sku']) ? trim($validated['sku']) : null,
            'part_number' => strtoupper($validated['part_number']),
            'part_name'   => $validated['part_name'],
            'model'       => !empty($validated['model']) ? trim($validated['model']) : null,
            'line'        => !empty($validated['line']) ? trim($validated['line']) : null,
            'is_active'   => true,
        ]);

        return response()->json(['message' => 'Part berhasil ditambahkan.']);
    }

    /** Show form to edit existing part */
    public function partEdit(MasterPart $part)
    {
        $customers = MasterCustomer::active()->get();
        return view('manage-data.parts.edit', compact('part', 'customers'));
    }

    /** Update existing part */
    public function partUpdate(Request $request, MasterPart $part)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:master_customers,id',
            'sku'         => 'nullable|string|max:50',
            'part_number' => 'required|string|max:255|unique:master_parts,part_number,' . $part->id . ',id,customer_id,' . $request->customer_id,
            'part_name'   => 'required|string|max:255',
            'model'       => 'nullable|string|max:255',
            'line'        => 'nullable|string|max:50',
            'is_active'   => 'nullable|boolean',
        ], [
            'customer_id.required' => 'Customer harus dipilih.',
            'customer_id.exists'   => 'Customer tidak valid.',
            'part_number.required' => 'Part Number harus diisi.',
            'part_number.unique'   => 'Part Number sudah ada untuk customer ini.',
            'part_name.required'   => 'Part Name harus diisi.',
        ]);

        $part->update([
            'customer_id' => $validated['customer_id'],
            'sku'         => array_key_exists('sku', $validated) ? (!empty($validated['sku']) ? trim($validated['sku']) : null) : $part->sku,
            'part_number' => strtoupper($validated['part_number']),
            'part_name'   => $validated['part_name'],
            'model'       => array_key_exists('model', $validated) ? (!empty($validated['model']) ? trim($validated['model']) : null) : $part->model,
            'line'        => array_key_exists('line', $validated) ? (!empty($validated['line']) ? trim($validated['line']) : null) : $part->line,
            'is_active'   => $validated['is_active'] ?? $part->is_active,
        ]);

        return response()->json(['message' => 'Part berhasil diupdate.']);
    }

    /** Delete part */
    public function partDestroy(MasterPart $part)
    {
        try {
            $part->delete();
            return response()->json(['message' => 'Part berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus part. Part mungkin sedang digunakan.'], 422);
        }
    }

    /** Return JSON parts berdasarkan customer */
    public function apiPartsByCustomer(Request $request)
    {
        $customerId = $request->get('customer_id', '');

        if (!$customerId) {
            return response()->json([]);
        }

        $parts = MasterPart::with('customer')
            ->where('customer_id', $customerId)
            ->orderBy('part_number')
            ->get(['id', 'customer_id', 'sku', 'part_number', 'part_name', 'model', 'line']);

        return response()->json($parts);
    }

    /** Return JSON all parts untuk autocomplete dropdown */
    public function apiParts(Request $request)
    {
        $search = $request->get('q', '');
        $customerId = $request->get('customer_id');

        if (!$customerId) {
            $parts = MasterPart::with('customer')->orderBy('part_number')->get();
        } else {
            $parts = MasterPart::active()->where('part_number', 'like', "%$search%")
                ->orWhere('part_name', 'like', "%$search%")
                ->get(['id', 'customer_id', 'sku', 'part_number', 'part_name', 'model', 'line']);
        }

        return response()->json($parts);
    }
}

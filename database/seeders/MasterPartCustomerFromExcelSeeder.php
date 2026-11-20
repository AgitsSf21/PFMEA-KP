<?php

namespace Database\Seeders;

use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use Illuminate\Database\Seeder;
use PhpOffice\PhpSpreadsheet\IOFactory;

class MasterPartCustomerFromExcelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Imports Master Customers and Master Parts from 'master part lot cus.xlsx'.
     */
    public function run(): void
    {
        $filePath = base_path('master part lot cus.xlsx');

        if (!file_exists($filePath)) {
            $this->command->error("File not found: {$filePath}");
            return;
        }

        $spreadsheet = IOFactory::load($filePath);

        // 1. Seed Categories & Customers from sheet 'Master Cust'
        $custSheet = $spreadsheet->getSheetByName('Master Cust');
        if ($custSheet) {
            $highestCustRow = $custSheet->getHighestRow();
            for ($r = 2; $r <= $highestCustRow; $r++) {
                $custName = trim((string)$custSheet->getCell('A' . $r)->getValue());
                $custName = trim(preg_replace('/\s*#\s*/', ' ', $custName));
                $vehicle  = trim((string)$custSheet->getCell('B' . $r)->getValue()) ?: '4W';

                if (empty($custName)) {
                    continue;
                }

                $category = MasterCategory::firstOrCreate(
                    ['name' => $vehicle],
                    ['is_active' => true]
                );

                MasterCustomer::updateOrCreate(
                    ['name' => $custName],
                    [
                        'category_id' => $category->id,
                        'is_active'   => true,
                    ]
                );
            }
        }

        // 2. Seed Master Parts from sheet 'Master Part'
        $partSheet = $spreadsheet->getSheetByName('Master Part');
        if ($partSheet) {
            $highestPartRow = $partSheet->getHighestRow();
            $allCustomers = MasterCustomer::all()->keyBy('name');

            // Model to customer name mapping
            $modelToCustMap = [
                'GJRA'   => 'AHM 4',
                'K07A'   => 'AHM 4',
                'K2VM'   => 'AHM 4',
                'K3VA'   => 'AHM 4',

                '700P'   => 'IAMI',
                'VT01'   => 'IAMI',
                'VT02'   => 'IAMI',

                '660A'   => 'TMMIN',
                'D58A'   => 'ADM SAP',
                'D01N'   => 'ADM SAP',
                'D02A'   => 'ADM SAP',
                'D14N'   => 'ADM SAP',
                'D21N'   => 'ADM SAP',
                'D26A'   => 'ADM SAP',
                'D40D'   => 'ADM SAP',
                'D40L'   => 'ADM SAP',
                'D30D'   => 'ADM SAP',
                'D55L'   => 'ADM SAP',
                'D74A'   => 'ADM SAP',

                'KUBOTA' => 'KUBOTA',
                'ISEKI'  => 'YANMAR',
                'YADIN'  => 'TORICA',
                '560B'   => 'SUGITY',
                'DM02'   => 'SEMV',
                '5H45'   => 'ASKI',
            ];

            for ($r = 2; $r <= $highestPartRow; $r++) {
                $partName = trim((string)$partSheet->getCell('A' . $r)->getValue());
                $partNo   = trim((string)$partSheet->getCell('B' . $r)->getValue());
                $model    = trim((string)$partSheet->getCell('C' . $r)->getValue());

                if (empty($partName) && empty($partNo)) {
                    continue;
                }

                $matchedCust = null;
                $targetCustName = $modelToCustMap[$model] ?? null;
                if ($targetCustName && isset($allCustomers[$targetCustName])) {
                    $matchedCust = $allCustomers[$targetCustName];
                }

                if (!$matchedCust && !empty($model)) {
                    $matchedCust = $allCustomers->first(function ($c) use ($model, $partName) {
                        return stripos($c->name, $model) !== false || stripos($model, $c->name) !== false
                            || stripos($partName, $c->name) !== false;
                    });
                }

                MasterPart::updateOrCreate(
                    [
                        'part_number' => $partNo,
                    ],
                    [
                        'part_name'   => $partName,
                        'customer_id' => $matchedCust ? $matchedCust->id : null,
                        'is_active'   => true,
                    ]
                );
            }
        }
    }
}

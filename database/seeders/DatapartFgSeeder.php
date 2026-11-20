<?php

namespace Database\Seeders;

use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use Illuminate\Database\Seeder;

class DatapartFgSeeder extends Seeder
{
    /**
     * Run the database seeds for Master Customers & Parts (Anonymized for Academic Defense).
     */
    public function run(): void
    {
        // 1. Categories
        $cat4W = MasterCategory::firstOrCreate(['name' => '4W'], ['is_active' => true]);
        $cat2W = MasterCategory::firstOrCreate(['name' => '2W'], ['is_active' => true]);

        // Clean previous parts & customers
        MasterPart::query()->delete();
        MasterCustomer::query()->delete();

        // 2. Customers (Anonymized)
        $custAlpha = MasterCustomer::create([
            'name'        => 'OEM Customer Alpha',
            'category_id' => $cat4W->id,
            'is_active'   => true,
        ]);

        $custBeta = MasterCustomer::create([
            'name'        => 'OEM Customer Beta',
            'category_id' => $cat2W->id,
            'is_active'   => true,
        ]);

        // 3. Parts (Anonymized & Representative)
        MasterPart::create([
            'sku'         => 'SKU-001',
            'part_number' => 'PRT-RCL-001',
            'part_name'   => 'Rear Combination Lamp RH',
            'model'       => 'Platform-A (Sedan 1.5L)',
            'line'        => 'Assy Line 1',
            'customer_id' => $custAlpha->id,
            'is_active'   => true,
        ]);

        MasterPart::create([
            'sku'         => 'SKU-002',
            'part_number' => 'PRT-HDL-002',
            'part_name'   => 'Headlamp Assembly LH',
            'model'       => 'Platform-B (SUV 2.0L)',
            'line'        => 'Assy Line 2',
            'customer_id' => $custBeta->id,
            'is_active'   => true,
        ]);

        MasterPart::create([
            'sku'         => 'SKU-003',
            'part_number' => 'PRT-SML-003',
            'part_name'   => 'Side Marker Lamp',
            'model'       => 'Platform-A (Sedan 1.5L)',
            'line'        => 'Assy Line 1',
            'customer_id' => $custAlpha->id,
            'is_active'   => true,
        ]);

        $this->command->info("Master Customers & Parts berhasil disamarkan (2 Customers & 3 Parts aktif)!");
    }
}

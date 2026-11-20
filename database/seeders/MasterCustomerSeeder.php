<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterCategory;
use App\Models\MasterCustomer;

class MasterCustomerSeeder extends Seeder
{
    public function run()
    {
        $customers = [
            'OEM' => [
                'TMMIN','ADM SAP','ADM KAP#1','ADM KAP#2','IAMI',
                'AHM#3','AHM#4','SUGITY','TSC','ASKI',
                'KBI','MDI','PENSTONE','KUBOTA','YANMAR','TORICA',
            ],
            'EXPORT' => [
                'TMV','AHM Eksport',
            ],
            'NONAUTO' => [
                'PAMA','ANDIN',
            ],
        ];

        foreach ($customers as $categoryName => $names) {
            $category = MasterCategory::firstOrCreate(
                ['name' => $categoryName],
                ['is_active' => true]
            );

            foreach ($names as $name) {
                MasterCustomer::firstOrCreate(
                    [
                        'name' => $name,
                        'category_id' => $category->id,
                    ],
                    ['is_active' => true]
                );
            }
        }
    }
}

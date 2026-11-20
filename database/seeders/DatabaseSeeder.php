<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            DatapartFgSeeder::class,
            PfmeaApprovalMasterSeeder::class,
            QcpcRoleAndApproverSeeder::class,
            DfmeaSampleSeeder::class,
            PfmeaSampleSeeder::class,
            QcpcSampleSeeder::class,
        ]);
    }
}

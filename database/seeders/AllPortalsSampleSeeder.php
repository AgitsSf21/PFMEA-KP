<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AllPortalsSampleSeeder extends Seeder
{
    /**
     * Seed 1 sample document for each portal (DFMEA, PFMEA, QCPC, PICA).
     *
     * @return void
     */
    public function run()
    {
        $this->command->info(">>> Memulai proses pembuatan 1 sample dokumen per portal <<<\n");

        $this->call([
            DfmeaSampleSeeder::class,
            PfmeaSampleSeeder::class,
            QcpcSampleSeeder::class,
            PicaSampleSeeder::class,
        ]);

        $this->command->info("\n>>> Semua sample dokumen (DFMEA, PFMEA, QCPC, PICA) berhasil dibuat! <<<");
    }
}

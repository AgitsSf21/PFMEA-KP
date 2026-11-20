<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PfmeaApprovalMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Flow Approval PFMEA:
     * ─────────────────────────────────────────────────────────
     * Step 1 (sequential)  : Dedy.S        → harus approve pertama
     * Step 2 (paralel)     : Jakaria       ─┐
     *                        Riky           │ semua harus approve
     *                        Teguh          │ (bisa bersamaan)
     *                        Ridwan        ─┘
     * Step 3 (sequential)  : Irfina.F      → final approval
     * ─────────────────────────────────────────────────────────
     *
     * @return void
     */
    public function run()
    {
        // Clear previous masters safely
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('pfmea_approval_masters')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $approvers = [
            [
                'step'        => 1,
                'is_parallel' => false,
                'label'       => 'Step 1 - Dedy Sukma Saputra (Section Head PEME)',
                'name'        => 'Dedy Sukma Saputra',
            ],
            [
                'step'        => 2,
                'is_parallel' => false,
                'label'       => 'Step 2 - Jakaria (Section Head Produksi)',
                'name'        => 'Jakaria',
            ],
            [
                'step'        => 3,
                'is_parallel' => false,
                'label'       => 'Step 3 - Riky Sutriadi Putra (Section Head PPIC)',
                'name'        => 'Riky Sutriadi Putra',
            ],
            [
                'step'        => 4,
                'is_parallel' => false,
                'label'       => 'Step 4 - Teguh Nur Tolib (Section Head QA)',
                'name'        => 'Teguh Nur Tolib',
            ],
            [
                'step'        => 5,
                'is_parallel' => false,
                'label'       => 'Step 5 - Ridwan Syarif (Dept. Head PE)',
                'name'        => 'Ridwan Syarif',
            ],
            [
                'step'        => 6,
                'is_parallel' => false,
                'label'       => 'Step 6 - Irfina Febianti (Dept. Head PEME - Final)',
                'name'        => 'Irfina Febianti',
            ],
        ];

        foreach ($approvers as $approver) {
            $user = User::where('name', 'like', '%' . $approver['name'] . '%')->first();

            if ($user) {
                DB::table('pfmea_approval_masters')->insert([
                    'step'        => $approver['step'],
                    'is_parallel' => $approver['is_parallel'],
                    'label'       => $approver['label'],
                    'user_id'     => $user->id,
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            } else {
                $this->command->warn("User [{$approver['name']}] tidak ditemukan.");
            }
        }
    }
}

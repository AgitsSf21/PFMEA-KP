<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SetPfmeaApprovalsSequential extends Migration
{
    /**
     * Run the migrations.
     * Mengatur alur approval PFMEA menjadi sepenuhnya sekuensial (berurutan 1 per 1 dari Step 1 sampai Step 6):
     * Step 1: Dedy Sukma Saputra (Section Head PEME)
     * Step 2: Jakaria (Section Head Produksi)
     * Step 3: Riky Sutriadi Putra (Section Head PPIC)
     * Step 4: Teguh Nur Tolib (Section Head QA)
     * Step 5: Ridwan Syarif (Dept. Head PE)
     * Step 6: Irfina Febianti (Dept. Head PEME - Final)
     */
    public function up()
    {
        $sequentialSteps = [
            [
                'step'        => 1,
                'name'        => 'Dedy Sukma Saputra',
                'label'       => 'Step 1 - Dedy Sukma Saputra (Section Head PEME)',
            ],
            [
                'step'        => 2,
                'name'        => 'Jakaria',
                'label'       => 'Step 2 - Jakaria (Section Head Produksi)',
            ],
            [
                'step'        => 3,
                'name'        => 'Riky Sutriadi Putra',
                'label'       => 'Step 3 - Riky Sutriadi Putra (Section Head PPIC)',
            ],
            [
                'step'        => 4,
                'name'        => 'Teguh Nur Tolib',
                'label'       => 'Step 4 - Teguh Nur Tolib (Section Head QA)',
            ],
            [
                'step'        => 5,
                'name'        => 'Ridwan Syarif',
                'label'       => 'Step 5 - Ridwan Syarif (Dept. Head PE)',
            ],
            [
                'step'        => 6,
                'name'        => 'Irfina Febianti',
                'label'       => 'Step 6 - Irfina Febianti (Dept. Head PEME - Final)',
            ],
        ];

        foreach ($sequentialSteps as $item) {
            $user = User::where('name', 'like', '%' . $item['name'] . '%')->first();
            if ($user) {
                // Update atau buat master record
                $master = DB::table('pfmea_approval_masters')
                    ->where('user_id', $user->id)
                    ->first();

                if ($master) {
                    DB::table('pfmea_approval_masters')
                        ->where('id', $master->id)
                        ->update([
                            'step'        => $item['step'],
                            'is_parallel' => false,
                            'label'       => $item['label'],
                            'is_active'   => true,
                            'updated_at'  => now(),
                        ]);

                    // Sinkronkan step di pfmea_approvals yang mengacu ke master ini jika belum acted
                    DB::table('pfmea_approvals')
                        ->where('pfmea_approval_master_id', $master->id)
                        ->where('status', 'pending')
                        ->update([
                            'step'        => $item['step'],
                            'is_parallel' => false,
                            'updated_at'  => now(),
                        ]);
                } else {
                    DB::table('pfmea_approval_masters')->insert([
                        'step'        => $item['step'],
                        'is_parallel' => false,
                        'label'       => $item['label'],
                        'user_id'     => $user->id,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Revert ke struktur sebelumnya jika diperlukan
    }
}

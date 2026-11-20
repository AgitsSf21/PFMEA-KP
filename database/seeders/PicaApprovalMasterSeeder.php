<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PicaApprovalMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Urutan approval claim PICA:
     * 1. Maulana Ahve      (order = 1, approval pertama)
     * 2. Teguh Nur Tolib   (order = 2, approval kedua)
     * 3. Agung.B           (order = 3, approval terakhir / final)
     *
     * @return void
     */
    public function run()
    {
        // 1. Pastikan Role request_claim ada & diberikan ke Pembuat PICA (Kurniawan Sandi & Juju Juhana)
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'request_claim']);
        $creators = ['kurniawan.s', 'juju.j'];
        foreach ($creators as $uname) {
            $user = User::where('username', $uname)->first();
            if ($user && !$user->hasRole('request_claim')) {
                $user->assignRole('request_claim');
                $this->command->info("Role request_claim diberikan ke: {$user->name} ({$uname})");
            }
        }

        // 2. Bersihkan master approval lama agar tidak ada duplikasi
        DB::table('pica_approval_masters')->delete();

        // 3. Urutan Approval PICA:
        //    Order 1: Check (Maulana Ahve Y)
        //    Order 2: Approval (Teguh Nur Tolib)
        //    Order 3: Final Approval (Agung Budiyanto)
        $approvers = [
            [
                'order'    => 1,
                'label'    => 'Check - Maulana Ahve Y',
                'username' => 'maulana.a',
                'name'     => 'Maulana Ahve',
            ],
            [
                'order'    => 2,
                'label'    => 'Approval - Teguh Nur Tolib',
                'username' => 'teguh.n',
                'name'     => 'Teguh Nur Tolib',
            ],
            [
                'order'    => 3,
                'label'    => 'Final Approval - Agung Budiyanto',
                'username' => 'agung.b',
                'name'     => 'Agung Budiyanto',
            ],
        ];

        foreach ($approvers as $approver) {
            $user = User::where('username', $approver['username'])
                ->orWhere('name', 'like', '%' . $approver['name'] . '%')
                ->first();

            if ($user) {
                DB::table('pica_approval_masters')->insert([
                    'order'      => $approver['order'],
                    'label'      => $approver['label'],
                    'user_id'    => $user->id,
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->command->info("Master approval Step {$approver['order']} ({$approver['label']}) berhasil diset ke {$user->name}");
            } else {
                $this->command->warn("User [{$approver['name']}] tidak ditemukan di tabel users.");
            }
        }
    }
}

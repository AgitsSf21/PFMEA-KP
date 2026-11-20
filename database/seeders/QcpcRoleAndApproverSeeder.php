<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class QcpcRoleAndApproverSeeder extends Seeder
{
    /**
     * Run the database seeds to assign request_qcpc role to authorized creators.
     *
     * @return void
     */
    public function run()
    {
        // 1. Pastikan role request_qcpc ada
        $role = Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);

        // 2. Daftar Pembuat Dokumen QCPC
        $qcpcCreators = [
            'ghradika.a',
            'ghradika.n',
            'm.andika',
        ];

        foreach ($qcpcCreators as $uname) {
            $user = User::where('username', $uname)
                ->orWhere('email', 'like', "%{$uname}%")
                ->first();

            if ($user) {
                if (!$user->hasRole('request_qcpc')) {
                    $user->assignRole('request_qcpc');
                    $this->command?->info("Role request_qcpc berhasil diberikan ke: {$user->name} ({$user->username})");
                } else {
                    $this->command?->info("User {$user->name} ({$user->username}) sudah memiliki role request_qcpc.");
                }
            } else {
                $this->command?->warn("User dengan username [{$uname}] tidak ditemukan di database.");
            }
        }
    }
}

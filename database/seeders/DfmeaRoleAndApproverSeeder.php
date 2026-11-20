<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\DfmeaApproval;

class DfmeaRoleAndApproverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create or get role request_dfmea
        $role = Role::firstOrCreate(['name' => 'request_dfmea']);

        // 2. Daftar PIC Project DFMEA
        $picUsernames = [
            'ridwan.m',  // Muhammad Ridwan
            'yohanes.y', // Yohanes Yerusalem Iskandar
            'andreas.a', // Andreas Adhi Purnawan
            'andaru.d',  // Muhammad Andaru Dwi Diva
            'ajisatu',   // Admin Portal AJI
        ];

        foreach ($picUsernames as $uname) {
            $user = User::where('username', $uname)->first();
            if ($user) {
                if (!$user->hasRole('request_dfmea')) {
                    $user->assignRole('request_dfmea');
                    $this->command->info("Role request_dfmea berhasil diberikan ke: {$user->name} ({$uname})");
                } else {
                    $this->command->info("User {$user->name} ({$uname}) sudah memiliki role request_dfmea.");
                }
            } else {
                $this->command->warn("User dengan username [{$uname}] tidak ditemukan.");
            }
        }

        // 3. Update existing DFMEA approvals to new approvers: M. Ridwan (Step 1 - SPV R&D) & Antony (Step 2 - Dept Head)
        $mRidwan = User::where('username', 'ridwan.m')->first();
        $antony  = User::where('username', 'antony')->first();

        if ($mRidwan) {
            DfmeaApproval::where('step', 1)
                ->where(function ($q) use ($mRidwan) {
                    $q->where('user_id', '!=', $mRidwan->id)
                      ->orWhereNull('user_id');
                })
                ->update(['user_id' => $mRidwan->id]);
            $this->command->info("All DFMEA Step 1 updated to M. Ridwan (Supervisor R&D).");
        }

        if ($antony) {
            DfmeaApproval::where('step', 2)
                ->where(function ($q) use ($antony) {
                    $q->where('user_id', '!=', $antony->id)
                      ->orWhereNull('user_id');
                })
                ->update(['user_id' => $antony->id]);
            $this->command->info("All DFMEA Step 2 updated to Antony (Dept Head).");
        }
    }
}

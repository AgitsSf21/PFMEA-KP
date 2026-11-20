<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class AssignRole extends Command
{
    /**
     * php artisan assign:role {email} {role}
     * Contoh:
     *   php artisan assign:role admin@example.com request_claim
     *   php artisan assign:role admin@example.com request_pfmea
     */
    protected $signature = 'assign:role {email?} {role?} {--list : Tampilkan semua user dan rolenya}';

    protected $description = 'Assign Spatie role ke user berdasarkan email';

    public function handle()
    {
        // --list: tampilkan semua user dan role
        if ($this->option('list')) {
            $users = User::with('roles')->orderBy('name')->get();
            $rows = $users->map(fn($u) => [
                $u->id,
                $u->name,
                $u->email,
                $u->getRoleNames()->join(', ') ?: '(no role)',
            ]);
            $this->table(['ID', 'Nama', 'Email', 'Roles'], $rows);
            return 0;
        }

        $email = $this->argument('email') ?? $this->ask('Email user');
        $role  = $this->argument('role')  ?? $this->anticipate('Role (contoh: request_claim / request_pfmea)', [
            'request_claim', 'request_pfmea',
        ]);

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User dengan email '$email' tidak ditemukan.");
            return 1;
        }

        // Pastikan role ada
        $roleModel = Role::where('name', $role)->first();
        if (!$roleModel) {
            $this->error("Role '$role' tidak ada. Buat dulu dengan: php artisan db:seed --class=PicaRoleSeeder");
            return 1;
        }

        if ($user->hasRole($role)) {
            $this->warn("User '{$user->name}' sudah memiliki role '{$role}'.");
            return 0;
        }

        $user->assignRole($role);
        $this->info("✓ Role '{$role}' berhasil di-assign ke '{$user->name}' ({$user->email}).");
        return 0;
    }
}

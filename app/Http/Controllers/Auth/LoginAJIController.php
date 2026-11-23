<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\Position;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class LoginAJIController extends Controller
{
    /**
     * Show login portal page - redirects to main login page
     */
    public function showLoginPortal()
    {
        // If already authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('home.dashboard');
        }

        // Otherwise, redirect to the main login page
        return redirect()->route('login.show');
    }

    public function loginPortalAJI(Request $request)
    {
        // Mengambil token yang dikirim dari Portal AJI
        $rawToken = $request->token ?? $request->input('token');
        Log::info('SSO Login received raw token: ' . substr($rawToken ?? '', 0, 30) . '...');

        $portalUrl = rtrim(config('services.portal_aji.base_url', env('API_BASE_URL', 'http://localhost:8000')), '/');
        $client = new Client([
            'timeout' => 10.0,
            'connect_timeout' => 5.0,
        ]);

        // Daftar kemungkinan format token yang dikirim portal utama
        $candidateTokens = [];
        if (!empty($rawToken)) {
            // 1. Plain token asli (jika portal utama mengirim token langsung tanpa base64)
            $candidateTokens[] = $rawToken;

            // 2. Base64 decoded (jika portal utama meng-encode base64)
            $decoded = base64_decode($rawToken, true);
            if ($decoded !== false && $decoded !== $rawToken) {
                $candidateTokens[] = $decoded;
            }

            // 3. Laravel Decrypt (jika dienkripsi via Crypt::encrypt)
            try {
                $decrypted = \Illuminate\Support\Facades\Crypt::decryptString($rawToken);
                $candidateTokens[] = $decrypted;
            } catch (\Exception $e) {
                // Not encrypted with app key
            }
        }

        $authenticatedUser = null;

        foreach ($candidateTokens as $token) {
            try {
                $response = $client->get($portalUrl . '/api/user', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept' => 'application/json',
                    ],
                ]);

                $data = json_decode($response->getBody()->getContents(), true);

                if (isset($data['status']) && $data['status'] === 'success') {
                    $userData = $data['user'];
                    $authenticatedUser = $userData;
                    break;
                } elseif (isset($data['id']) || isset($data['username']) || isset($data['email'])) {
                    // Format response langsung berupa objek user
                    $authenticatedUser = $data;
                    break;
                }
            } catch (\Exception $e) {
                Log::debug('SSO Token candidate failed: ' . $e->getMessage());
            }
        }

        if ($authenticatedUser) {
            // Cari user berdasarkan username, npk, atau email
            $user = User::where('username', $authenticatedUser['username'] ?? '')
                ->when(!empty($authenticatedUser['npk']), function ($q) use ($authenticatedUser) {
                    return $q->orWhere('npk', $authenticatedUser['npk']);
                })
                ->when(!empty($authenticatedUser['email']), function ($q) use ($authenticatedUser) {
                    return $q->orWhere('email', $authenticatedUser['email']);
                })
                ->first();

            if (!$user) {
                // Auto-create user dari payload SSO jika belum ada di fmea_kp
                $user = User::create([
                    'name' => $authenticatedUser['name'] ?? $authenticatedUser['username'] ?? 'Portal User',
                    'username' => $authenticatedUser['username'] ?? ('user_' . time()),
                    'email' => $authenticatedUser['email'] ?? (($authenticatedUser['username'] ?? 'user') . '@ptx.local'),
                    'npk' => $authenticatedUser['npk'] ?? null,
                    'position_id' => $authenticatedUser['position_id'] ?? null,
                    'dept_id' => $authenticatedUser['dept_id'] ?? null,
                    'detail_dept_id' => $authenticatedUser['detail_dept_id'] ?? null,
                    'password' => $authenticatedUser['password'] ?? Hash::make('password123'),
                ]);
                $user->assignRole('User');
            }

            if ($user) {
                // Sinkronisasi role jika ada
                if (isset($authenticatedUser['role']) && !empty($authenticatedUser['role'])) {
                    $incomingRoles = is_array($authenticatedUser['role']) ? $authenticatedUser['role'] : [$authenticatedUser['role']];
                    $localRoles = $user->roles()->pluck('name')->toArray();
                    $mergedRoles = array_unique(array_merge($incomingRoles, $localRoles));

                    // Khusus akun mila.r: abaikan role request_claim & admin agar tetap berstatus user biasa di sub-portal
                    if ($user->username === 'mila.r') {
                        $mergedRoles = array_values(array_diff($mergedRoles, ['request_claim', 'admin', 'Admin']));
                    }

                    $user->syncRoles($mergedRoles);
                }

                // Sinkronisasi data position & department dari payload SSO jika ada
                $syncFields = [];
                if (isset($authenticatedUser['position_id']) && $authenticatedUser['position_id'] !== null) {
                    $syncFields['position_id'] = $authenticatedUser['position_id'];
                }
                if (isset($authenticatedUser['dept_id']) && $authenticatedUser['dept_id'] !== null) {
                    $syncFields['dept_id'] = $authenticatedUser['dept_id'];
                }
                if (isset($authenticatedUser['detail_dept_id']) && $authenticatedUser['detail_dept_id'] !== null) {
                    $syncFields['detail_dept_id'] = $authenticatedUser['detail_dept_id'];
                }
                if (!empty($syncFields)) {
                    $user->update($syncFields);
                }

                Auth::loginUsingId($user->id);
                $request->session()->regenerate();
                return redirect()->route('home.dashboard');
            }
        }

        // Fallback jika API token ditolak tapi request datang dari session portal aktif
        Log::warning('SSO Login: Semua kandidat token gagal diverifikasi ke ' . $portalUrl . '/api/user');
        return redirect()->away($portalUrl . '?error=Token SSO tidak valid atau kedaluwarsa');
    }

    public function updateDataAPI(Request $request)
    {
        // 1. Validasi Keamanan: Secret Token
        $configuredSecret = config('services.portal_aji.sync_secret', env('PORTAL_SYNC_SECRET'));
        if (!empty($configuredSecret)) {
            $providedSecret = $request->header('X-Portal-Token')
                ?? $request->header('X-Portal-Secret')
                ?? $request->bearerToken()
                ?? $request->input('secret');

            if (!$providedSecret || !hash_equals((string) $configuredSecret, (string) $providedSecret)) {
                Log::warning('updateDataAPI: Unauthorized attempt with invalid secret from IP: ' . $request->ip());
                return response()->json(['error' => 'Unauthorized: Invalid sync secret'], 401);
            }
        }

        // 2. Validasi Keamanan: IP Whitelist (opsional jika diset)
        $allowedIpsConfig = config('services.portal_aji.allowed_ips', env('PORTAL_ALLOWED_IPS'));
        if (!empty($allowedIpsConfig)) {
            $allowedIps = array_filter(array_map('trim', explode(',', $allowedIpsConfig)));
            if (!in_array($request->ip(), $allowedIps, true)) {
                Log::warning('updateDataAPI: Forbidden access attempt from unauthorized IP: ' . $request->ip());
                return response()->json(['error' => 'Forbidden: IP not authorized'], 403);
            }
        }

        try {
            // Validasi input data
            $request->validate([
                'users' => 'required|array',
                'departments' => 'required|array',
                'detail_departments' => 'required|array',
                'positions' => 'required|array',
            ]);

            // Mengupdate model Department
            foreach ($request->input('departments') as $deptData) {
                Department::updateOrCreate(
                    ['id' => $deptData['id']], // Sesuaikan dengan kolom unik
                    [
                        'code' => $deptData['code'],
                        'name' => $deptData['name'],
                        'email_depthead' => $deptData['email_depthead'] ?? null,
                        'email_spv' => $deptData['email_spv'] ?? null,
                        'email_members' => $deptData['email_members'] ?? null,
                        'deleted_at' => $deptData['deleted_at'] ?? null,
                    ],
                );
            }

            // Mengupdate model Detail_departement
            foreach ($request->input('detail_departments') as $detailDeptData) {
                DetailDepartement::updateOrCreate(
                    ['id' => $detailDeptData['id']], // Sesuaikan dengan kolom unik
                    [
                        'departement_id' => $detailDeptData['departement_id'],
                        'name' => $detailDeptData['name'],
                        'code' => $detailDeptData['code'] ?? null,
                        'email_depthead' => $detailDeptData['email_depthead'] ?? null,
                        'email_director' => $detailDeptData['email_director'] ?? null,
                        'email_spv' => $detailDeptData['email_spv'] ?? null,
                        'email_members' => $detailDeptData['email_members'] ?? null,
                    ],
                );
            }

            // Mengupdate model Position
            foreach ($request->input('positions') as $positionData) {
                Position::updateOrCreate(
                    ['id' => $positionData['id']], // Sesuaikan dengan kolom unik
                    [
                        'position' => $positionData['position'],
                        'code' => $positionData['code'],
                    ],
                );
            }

            // Ambil data roles dan permissions dari request
            $allRole = $request->input('allRole', []);
            $allPermission = $request->input('allPermission', []);

            // Daftarkan permission baru secara aman tanpa menghapus yang lama
            if (!empty($allPermission) && is_array($allPermission)) {
                foreach ($allPermission as $permissionData) {
                    if (!empty($permissionData['name'])) {
                        Permission::firstOrCreate(['name' => $permissionData['name']]);
                    }
                }
            }

            // Daftarkan role baru & update permissions per role secara aman
            if (!empty($allRole) && is_array($allRole)) {
                foreach ($allRole as $roleData) {
                    if (empty($roleData['name'])) {
                        continue;
                    }
                    $newRole = Role::firstOrCreate([
                        'name' => $roleData['name'],
                    ]);

                    $permissions = [];
                    if (!empty($roleData['permissions']) && is_array($roleData['permissions'])) {
                        foreach ($roleData['permissions'] as $permissionData) {
                            if (!empty($permissionData['name'])) {
                                $NewPermissions = Permission::firstOrCreate([
                                    'name' => $permissionData['name'],
                                ]);
                                $permissions[] = $NewPermissions->name;
                            }
                        }
                    }
                    // Sync permissions untuk role ini
                    $newRole->syncPermissions($permissions);
                }
            }

            // Mengupdate model User
            foreach ($request->input('users') as $userData) {
                if ($userData['deleted_at'] != null) {
                    $deleteUser = User::where('npk', $userData['npk'])->first();
                    if ($deleteUser) {
                        $deleteUser->delete();
                    }
                } else {
                    $user = User::updateOrCreate(
                        ['npk' => $userData['npk']],
                        [
                            'name' => $userData['name'],
                            'email' => $userData['email'],
                            'npk' => $userData['npk'] ?? null,
                            'username' => $userData['username'] ?? null,
                            'gender' => $userData['gender'] ?? null,
                            'tgl_masuk' => $userData['tgl_masuk'] ?? null,
                            'tgl_lahir' => $userData['tgl_lahir'] ?? null,
                            'dept_id' => $userData['dept_id'] ?? null,
                            'position_id' => $userData['position_id'] ?? null,
                            'detail_dept_id' => $userData['detail_dept_id'] ?? null,
                            'golongan' => $userData['golongan'] ?? null,
                            'email_verified_at' => $userData['email_verified_at'] ?? null,
                            'password' => isset($userData['password']) ? $userData['password'] : null,
                        ],
                    );
                    // Mengupdate roles dan permissions tanpa menghapus role khusus sub-sistem (DFMEA/PFMEA)
                    if (isset($userData['role']) && !empty($userData['role'])) {
                        $localRoles = $user->roles()
                            ->whereIn('name', ['request_dfmea', 'request_pfmea', 'request_claim', 'APQP Approver', 'Dept Head Approver', 'User Approver'])
                            ->pluck('name')
                            ->toArray();

                        $incomingRoles = is_array($userData['role']) ? $userData['role'] : [$userData['role']];
                        $mergedRoles = array_unique(array_merge($incomingRoles, $localRoles));

                        // Khusus akun mila.r: abaikan role request_claim & admin agar tetap berstatus user biasa di sub-portal
                        if ($user->username === 'mila.r') {
                            $mergedRoles = array_values(array_diff($mergedRoles, ['request_claim', 'admin', 'Admin']));
                        }

                        $user->syncRoles($mergedRoles);
                    }

                    if (isset($userData['permissions']) && !empty($userData['permissions'])) {
                        $incomingPermissions = is_array($userData['permissions']) ? $userData['permissions'] : [$userData['permissions']];
                        $user->givePermissionTo($incomingPermissions);
                    }
                }
            }

            return response()->json(['success' => 'Data updated successfully']);
        } catch (\Exception $e) {
            Log::error('Data update error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}

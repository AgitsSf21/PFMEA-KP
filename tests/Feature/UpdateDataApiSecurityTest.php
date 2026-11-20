<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class UpdateDataApiSecurityTest extends TestCase
{
    public function test_update_data_api_rejects_unauthorized_when_secret_configured(): void
    {
        Config::set('services.portal_aji.sync_secret', 'super-secret-sync-key-123');

        // 1. Without secret
        $response = $this->postJson('/api/updateDataAPI', []);
        $response->assertStatus(401);
        $response->assertJson(['error' => 'Unauthorized: Invalid sync secret']);

        // 2. With wrong secret
        $response = $this->postJson('/api/updateDataAPI', [], [
            'X-Portal-Token' => 'wrong-secret',
        ]);
        $response->assertStatus(401);

        $validPayload = [
            'users' => [
                [
                    'npk' => '999999',
                    'name' => 'Sync Test User',
                    'email' => 'synctest@astra-juoku.com',
                    'username' => 'synctest',
                    'deleted_at' => null,
                ]
            ],
            'departments' => [
                [
                    'id' => 99999,
                    'code' => 'TEST_DEPT',
                    'name' => 'Test Department',
                ]
            ],
            'detail_departments' => [
                [
                    'id' => 99999,
                    'departement_id' => 99999,
                    'name' => 'Test Detail Dept',
                    'code' => 'TDD',
                ]
            ],
            'positions' => [
                [
                    'id' => 99999,
                    'position' => 'Test Position',
                    'code' => 'TP',
                ]
            ],
        ];

        // 3. With correct secret in X-Portal-Token header
        $response = $this->postJson('/api/updateDataAPI', $validPayload, [
            'X-Portal-Token' => 'super-secret-sync-key-123',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => 'Data updated successfully']);

        // 4. With correct secret in Bearer Token
        $response = $this->postJson('/api/updateDataAPI', $validPayload, [
            'Authorization' => 'Bearer super-secret-sync-key-123',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => 'Data updated successfully']);
    }

    public function test_update_data_api_ip_whitelist(): void
    {
        Config::set('services.portal_aji.sync_secret', null);
        Config::set('services.portal_aji.allowed_ips', '10.0.0.1, 10.0.0.2');

        $validPayload = [
            'users' => [
                [
                    'npk' => '999999',
                    'name' => 'Sync Test User',
                    'email' => 'synctest@astra-juoku.com',
                    'username' => 'synctest',
                    'deleted_at' => null,
                ]
            ],
            'departments' => [
                [
                    'id' => 99999,
                    'code' => 'TEST_DEPT',
                    'name' => 'Test Department',
                ]
            ],
            'detail_departments' => [
                [
                    'id' => 99999,
                    'departement_id' => 99999,
                    'name' => 'Test Detail Dept',
                    'code' => 'TDD',
                ]
            ],
            'positions' => [
                [
                    'id' => 99999,
                    'position' => 'Test Position',
                    'code' => 'TP',
                ]
            ],
        ];

        // Request from default test IP (127.0.0.1) should be forbidden
        $response = $this->postJson('/api/updateDataAPI', $validPayload);
        $response->assertStatus(403);
        $response->assertJson(['error' => 'Forbidden: IP not authorized']);

        // Request from allowed IP
        $response = $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
            ->postJson('/api/updateDataAPI', $validPayload);
        $response->assertStatus(200);
        $response->assertJson(['success' => 'Data updated successfully']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Http\Controllers\Pica\PicaController;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PicaAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setupUsers()
    {
        $kurniawan = User::where('username', 'kurniawan.s')->first()
            ?? User::create([
                'username' => 'kurniawan.s',
                'name'     => 'Kurniawan Sandy',
                'email'    => 'kurniawan.sandi@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $juju = User::where('username', 'juju.j')->first()
            ?? User::create([
                'username' => 'juju.j',
                'name'     => 'Juju Juhana',
                'email'    => 'juju.juhana@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $maulana = User::where('username', 'maulana.a')->first()
            ?? User::create([
                'username' => 'maulana.a',
                'name'     => 'Maulana Ahve Yunas',
                'email'    => 'maulana.ahve@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $teguh = User::where('username', 'teguh.n')->first()
            ?? User::create([
                'username' => 'teguh.n',
                'name'     => 'Teguh Nur Tolib',
                'email'    => 'teguh.tolib@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $agung = User::where('username', 'agung.b')->first()
            ?? User::create([
                'username' => 'agung.b',
                'name'     => 'Agung Budiyanto',
                'email'    => 'agung.budiyanto@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $unauthorizedUser = User::create([
            'username' => 'unauth_pica_' . rand(100, 999),
            'name'     => 'Unauthorized PICA User',
            'email'    => 'unauth_' . rand(100, 999) . '@test.com',
            'password' => bcrypt('password'),
        ]);

        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'request_claim', 'guard_name' => 'web']);
        if (!$kurniawan->hasRole('request_claim')) {
            $kurniawan->assignRole('request_claim');
        }
        if (!$juju->hasRole('request_claim')) {
            $juju->assignRole('request_claim');
        }

        return compact('kurniawan', 'juju', 'maulana', 'teguh', 'agung', 'unauthorizedUser');
    }

    /** @test */
    public function it_identifies_pica_creators_and_approvers_correctly()
    {
        $u = $this->setupUsers();

        // Pembuat resmi: Kurniawan Sandi & Juju Juhana
        $this->assertTrue(PicaController::canUserCreatePica($u['kurniawan'], true));
        $this->assertTrue(PicaController::canUserManagePica($u['kurniawan'], true));

        $this->assertTrue(PicaController::canUserCreatePica($u['juju'], true));
        $this->assertTrue(PicaController::canUserManagePica($u['juju'], true));

        // Approvers: Maulana (Check), Teguh (Approval), Agung (Final Approval)
        $this->assertTrue(PicaController::canUserManagePica($u['maulana'], true));
        $this->assertTrue(PicaController::canUserManagePica($u['teguh'], true));
        $this->assertTrue(PicaController::canUserManagePica($u['agung'], true));

        // Unauthorized user
        $this->assertFalse(PicaController::canUserCreatePica($u['unauthorizedUser'], true));
        $this->assertFalse(PicaController::canUserManagePica($u['unauthorizedUser'], true));
    }

    /** @test */
    public function pica_creation_initializes_the_three_step_approval_sequence()
    {
        $u = $this->setupUsers();

        // Pastikan master approval terisi
        \Artisan::call('db:seed', ['--class' => 'PicaApprovalMasterSeeder']);

        $picaNumber = 'PICA/' . date('Y') . '/AUTH_' . rand(100, 999);

        $response = $this->actingAs($u['kurniawan'])->post('/claim/pica', [
            'nomor_pica'          => $picaNumber,
            'judul_pica'          => 'Unit Test Auth PICA',
            'sheet'               => 'Sheet 1',
            'customer'            => 'PT Astra Daihatsu Motor',
            'documents_to_update' => ['PFMEA'],
        ]);

        $response->assertRedirect('/claim/pica');

        $pica = Pica::where('nomor_pica', $picaNumber)->first();
        $this->assertNotNull($pica);

        $approvals = $pica->claimApprovals()->orderBy('order', 'asc')->get();
        $this->assertCount(3, $approvals, 'PICA harus memiliki tepat 3 tahap approval.');

        // Step 1: Check - Maulana Ahve
        $this->assertEquals(1, $approvals[0]->order);
        $this->assertEquals($u['maulana']->id, $approvals[0]->user_id);

        // Step 2: Approval - Teguh Nur Tolib
        $this->assertEquals(2, $approvals[1]->order);
        $this->assertEquals($u['teguh']->id, $approvals[1]->user_id);

        // Step 3: Final Approval - Agung Budiyanto
        $this->assertEquals(3, $approvals[2]->order);
        $this->assertEquals($u['agung']->id, $approvals[2]->user_id);
    }

    /** @test */
    public function pica_index_shows_add_button_only_for_authorized_creators()
    {
        PicaController::$forceStrict = true;
        try {
            $u = $this->setupUsers();

            // Kurniawan Sandi sees Add PICA
            $kurniawanRes = $this->actingAs($u['kurniawan'])->get('/claim/pica');
            $kurniawanRes->assertStatus(200);
            $kurniawanRes->assertSee('Add PICA');

            // Juju Juhana sees Add PICA
            $jujuRes = $this->actingAs($u['juju'])->get('/claim/pica');
            $jujuRes->assertStatus(200);
            $jujuRes->assertSee('Add PICA');

            // Unauthorized user does not see Add PICA
            $unauthRes = $this->actingAs($u['unauthorizedUser'])->get('/claim/pica');
            $unauthRes->assertStatus(200);
            $unauthRes->assertDontSee('Add PICA');
        } finally {
            PicaController::$forceStrict = false;
        }
    }

    /** @test */
    public function mila_r_is_restricted_to_regular_viewer_in_sub_portal()
    {
        PicaController::$forceStrict = true;
        try {
            $mila = User::where('username', 'mila.r')->first()
                ?? User::create([
                    'username' => 'mila.r',
                    'name'     => 'MILA RESA ROSANTI',
                    'email'    => 'mila.rosanti@astra-juoku.com',
                    'password' => bcrypt('password'),
                ]);

            // Pastikan mila.r tidak memiliki role request_claim atau admin
            $this->assertFalse(PicaController::canUserCreatePica($mila, true));
            $this->assertFalse(PicaController::canUserExportExcel($mila, null, true));
            $this->assertFalse(PicaController::canUserEditPica($mila, null, true));

            // View list PICA tetap bisa diakses normal
            $response = $this->actingAs($mila)->get('/claim/pica');
            $response->assertStatus(200);
            $response->assertDontSee('Add PICA');
        } finally {
            PicaController::$forceStrict = false;
        }
    }
}


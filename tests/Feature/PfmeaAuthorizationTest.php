<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Http\Controllers\PfmeaController;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PfmeaAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        PfmeaController::$forceStrict = true;
    }

    protected function tearDown(): void
    {
        PfmeaController::$forceStrict = false;
        parent::tearDown();
    }

    protected function setupUsers(): array
    {
        $hadid = User::where('username', 'hadiid.p')->first() ?? User::create([
            'username' => 'hadiid.p', 'name' => 'Hadiid Putra Lokananta', 'email' => 'hadiid.p@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $dedy = User::where('username', 'dedy.s')->first() ?? User::create([
            'username' => 'dedy.s', 'name' => 'Dedy Sukma Saputra', 'email' => 'dedy.s@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $jakaria = User::where('username', 'jakaria')->first() ?? User::create([
            'username' => 'jakaria', 'name' => 'Jakaria', 'email' => 'jakaria@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $riky = User::where('username', 'riky.s')->first() ?? User::create([
            'username' => 'riky.s', 'name' => 'Riky Sutriadi Putra', 'email' => 'riky.s@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $teguh = User::where('username', 'teguh.n')->first() ?? User::create([
            'username' => 'teguh.n', 'name' => 'Teguh Nur Tolib', 'email' => 'teguh.n@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $ridwan = User::where('username', 'ridwan.s')->first() ?? User::create([
            'username' => 'ridwan.s', 'name' => 'Ridwan Syarif', 'email' => 'ridwan.s@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $irfina = User::where('username', 'irfina.f')->first() ?? User::create([
            'username' => 'irfina.f', 'name' => 'Irfina Febianti', 'email' => 'irfina.f@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        $otherUser = User::where('username', 'operator_pfmea_lain')->first() ?? User::create([
            'username' => 'operator_pfmea_lain', 'name' => 'Operator Luar Tim', 'email' => 'operator_lain@test.com', 'password' => bcrypt('123')
        ]);

        return compact('hadid', 'dedy', 'jakaria', 'riky', 'teguh', 'ridwan', 'irfina', 'otherUser');
    }

    /** @test */
    public function it_identifies_authorized_and_unauthorized_users_correctly()
    {
        $u = $this->setupUsers();

        // 1. Creator: Mas Hadid (hadiid.p) can create and manage
        $this->assertTrue(PfmeaController::canUserCreatePfmea($u['hadid'], true));
        $this->assertTrue(PfmeaController::canUserManagePfmea($u['hadid'], true));

        // 2. 6 Approvers CFT: cannot create, but can manage
        $approvers = ['dedy', 'jakaria', 'riky', 'teguh', 'ridwan', 'irfina'];
        foreach ($approvers as $appKey) {
            $this->assertFalse(
                PfmeaController::canUserCreatePfmea($u[$appKey], true),
                "User {$appKey} should NOT be allowed to create PFMEA"
            );
            $this->assertTrue(
                PfmeaController::canUserManagePfmea($u[$appKey], true),
                "User {$appKey} should be allowed to manage PFMEA"
            );
        }

        // 3. Other unauthorized user: cannot create, cannot manage
        $this->assertFalse(PfmeaController::canUserCreatePfmea($u['otherUser'], true));
        $this->assertFalse(PfmeaController::canUserManagePfmea($u['otherUser'], true));
    }

    /** @test */
    public function unauthorized_user_can_only_view_and_download_pfmea()
    {
        $u = $this->setupUsers();
        $otherUser = $u['otherUser'];

        $doc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'Headlamp Housing Assembly',
            'pfmea_start'            => '2026-09-15',
            'pfmea_revision'         => '2026-09-15',
            'cross_functional'       => 'QA, PE, ME, Produksi, PPIC',
            'pfmea_number'           => 'PFMEA/2026/AUTH-TEST',
            'process_responsibility' => 'Hadiid Putra Lokananta',
            'confidentiality_level'  => 'Internal Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $u['hadid']->id,
        ]);

        \App\Models\PfmeaRevisionHistory::where('pfmea_header_id', $doc->id)->delete();
        \App\Models\PfmeaRevisionHistory::create([
            'pfmea_header_id' => $doc->id,
            'revision'        => 'No Rev',
            'description'     => 'Initial Release',
            'is_processed'    => true,
        ]);

        $proc = PfmeaProcess::create([
            'pfmea_header_id'     => $doc->id,
            'process_item'        => 'Injection Molding',
            'process_step'        => 'Clamping & Injecting',
            'process_work'        => 'Machine Auto Run',
            'function_of_process' => 'Melt resin into cavity',
            'function_of_product' => 'Form housing shape',
            'function_of_work'    => 'Maintain clamping pressure',
        ]);

        PfmeaFailures::create([
            'pfmea_header_id'         => $doc->id,
            'failure_mode'            => 'Short shot',
            'failure_effect'          => 'Incomplete part',
            'severity'                => 7,
            'failure_cause'           => 'Low injection pressure',
            'current_prevention'      => 'Daily machine check',
            'occurrence'              => 4,
            'current_detection'       => 'Visual inspection',
            'detection'               => 4,
            'pfmea_ap'                => 'M',
        ]);

        // 1. Can view index: sees Detail, PDF but NOT Add Data, Edit, Hapus, Excel
        $indexResponse = $this->actingAs($otherUser)->get(route('pfmea.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertDontSee('Add Data');
        $indexResponse->assertDontSee('pfmea.destroy');

        // 2. Can view show detail: sees Export PDF but NOT Edit Header, Tambah Revisi, Save Data
        $showResponse = $this->actingAs($otherUser)->get(route('pfmea.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Export PDF');
        $showResponse->assertDontSee('Edit Header');
        $showResponse->assertDontSee('Tambah Revisi');
        $showResponse->assertDontSee('onclick="addFmeaRow()"', false);

        // 3. Unauthorized user cannot export Excel (403 Forbidden)
        $excelResponse = $this->actingAs($otherUser)->get(route('pfmea.export_excel', $doc->id));
        $excelResponse->assertStatus(403);

        // 4. Can export PDF (200 OK)
        $pdfResponse = $this->actingAs($otherUser)->get(route('pfmea.export_pdf', $doc->id));
        $pdfResponse->assertStatus(200);
    }

    /** @test */
    public function authorized_user_sees_management_actions_in_views()
    {
        $u = $this->setupUsers();
        $hadid = $u['hadid'];

        $doc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'Headlamp Housing Assembly',
            'pfmea_start'            => '2026-09-15',
            'pfmea_revision'         => '2026-09-15',
            'cross_functional'       => 'QA, PE, ME, Produksi, PPIC',
            'pfmea_number'           => 'PFMEA/2026/AUTH-HADID',
            'process_responsibility' => 'Hadiid Putra Lokananta',
            'confidentiality_level'  => 'Internal Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $hadid->id,
            'revision'               => '01',
        ]);

        \App\Models\PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'New Release',
            'description'       => 'Initial Release',
            'is_processed'      => false,
        ]);

        // Mas Hadid sees Add Data, Edit, and Hapus on index
        $indexResponse = $this->actingAs($hadid)->get(route('pfmea.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Add Data');
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('Excel');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertSee('Hapus');

        // Mas Hadid sees Tambah Revisi, Add Row, and Save Data on show
        $showResponse = $this->actingAs($hadid)->get(route('pfmea.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Tambah Revisi');
        $showResponse->assertSee('onclick="addFmeaRow()"', false);
        $showResponse->assertSee('Save Data');
    }
}

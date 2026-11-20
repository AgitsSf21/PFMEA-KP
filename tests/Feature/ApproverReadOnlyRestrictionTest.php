<?php

namespace Tests\Feature;

use App\Models\DfmeaHeader;
use App\Models\PfmeaHeader;
use App\Models\Pica;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Http\Controllers\Pfmea\PfmeaController;
use App\Http\Controllers\Dfmea\DfmeaController;
use App\Http\Controllers\Qcpc\QcpcController;
use App\Http\Controllers\Pica\PicaController;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApproverReadOnlyRestrictionTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        PfmeaController::$forceStrict = true;
        DfmeaController::$forceStrict = true;
        QcpcController::$forceStrict = true;
        PicaController::$forceStrict = true;

        Role::firstOrCreate(['name' => 'request_pfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_dfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_claim', 'guard_name' => 'web']);
    }

    protected function tearDown(): void
    {
        PfmeaController::$forceStrict = false;
        DfmeaController::$forceStrict = false;
        QcpcController::$forceStrict = false;
        PicaController::$forceStrict = false;
        parent::tearDown();
    }

    /** @test */
    public function approver_has_read_only_access_on_pfmea()
    {
        $creator = User::factory()->create([
            'username' => 'pfmea.author',
            'name'     => 'PFMEA Author',
        ]);
        $creator->assignRole('request_pfmea');

        $approver = User::factory()->create([
            'username' => 'dedy.s',
            'name'     => 'Dedy Sukma Saputra',
        ]);

        $doc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'Headlamp Assembly',
            'pfmea_start'            => '2026-09-01',
            'pfmea_revision'         => '2026-09-01',
            'cross_functional'       => 'CFT Team',
            'pfmea_number'           => 'PFMEA/TEST/APPROVER-RO',
            'process_responsibility' => 'PFMEA Team',
            'confidentiality_level'  => 'Internal',
            'status'                 => 'Draft',
            'approval_status'        => 'draft',
            'created_by'             => $creator->id,
        ]);

        $this->assertFalse(PfmeaController::canUserEditPfmea($approver, $doc, true));
        $this->assertTrue(PfmeaController::canUserEditPfmea($creator, $doc, true));

        // Index view: approver sees Detail & PDF, but NOT Edit, Hapus, or Excel
        $indexResponse = $this->actingAs($approver)->get(route('pfmea.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertDontSee(route('pfmea.edit', $doc->id));
        $indexResponse->assertDontSee(route('pfmea.export_excel', $doc->id));

        // Show view: approver sees PDF, but NOT Edit Header, Add Row, Save Data, or Export Excel
        $showResponse = $this->actingAs($approver)->get(route('pfmea.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Export PDF');
        $showResponse->assertDontSee('Edit Header');
        $showResponse->assertDontSee('Add Row');
        $showResponse->assertDontSee('Save Data');
        $showResponse->assertDontSee('Export Excel');

        // Backend route: approver blocked from /edit
        $editResponse = $this->actingAs($approver)->get(route('pfmea.edit', $doc->id));
        $editResponse->assertRedirect(route('pfmea.show', $doc->id));

        // Creator can access /edit
        $creatorEdit = $this->actingAs($creator)->get(route('pfmea.edit', $doc->id));
        $creatorEdit->assertStatus(200);
    }

    /** @test */
    public function approver_has_read_only_access_on_dfmea()
    {
        $creator = User::factory()->create([
            'username' => 'dfmea.author',
            'name'     => 'DFMEA Author',
        ]);
        $creator->assignRole('request_dfmea');

        $approver = User::factory()->create([
            'username' => 'maulana.a',
            'name'     => 'Maulana Ahve Y',
        ]);

        $doc = DfmeaHeader::create([
            'document_number'        => 'DFMEA/TEST/APPROVER-RO',
            'part_name'              => 'Outer Lens',
            'part_number'            => 'PL-001',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => '2026',
            'core_team'              => 'Team A',
            'process_responsibility' => 'Design Eng',
            'prepared_by'            => 'DFMEA Author',
            'status'                 => 'Draft',
            'approval_status'        => 'draft',
            'created_by'             => $creator->id,
        ]);

        $this->assertFalse(DfmeaController::canUserEditDfmea($approver, $doc, true));
        $this->assertTrue(DfmeaController::canUserEditDfmea($creator, $doc, true));

        // Index view: approver sees Detail & PDF, but NOT Edit, Hapus, or Excel
        $indexResponse = $this->actingAs($approver)->get(route('dfmea.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertDontSee(route('dfmea.edit', $doc->id));
        $indexResponse->assertDontSee(route('dfmea.export_excel', $doc->id));

        // Show view: approver sees PDF, but NOT Edit Header, Add Row, Save Data, or Export Excel
        $showResponse = $this->actingAs($approver)->get(route('dfmea.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Export PDF');
        $showResponse->assertDontSee('Edit Header');
        $showResponse->assertDontSee('Add Row');
        $showResponse->assertDontSee('Save Data');
        $showResponse->assertDontSee('Export Excel');

        // Backend route: approver blocked from /edit
        $editResponse = $this->actingAs($approver)->get(route('dfmea.edit', $doc->id));
        $editResponse->assertRedirect(route('dfmea.show', $doc->id));

        // Creator can access /edit
        $creatorEdit = $this->actingAs($creator)->get(route('dfmea.edit', $doc->id));
        $creatorEdit->assertStatus(200);
    }

    /** @test */
    public function approver_has_read_only_access_on_qcpc()
    {
        $creator = User::factory()->create([
            'username' => 'qcpc.author',
            'name'     => 'QCPC Author',
        ]);
        $creator->assignRole('request_qcpc');

        $approver = User::factory()->create([
            'username' => 'maulana.a',
            'name'     => 'Maulana Ahve Y',
        ]);

        $doc = QcpcHeader::create([
            'process_name'    => 'Injection Molding',
            'part_number'     => 'QC-TEST-001',
            'customer_name'   => 'ADM',
            'part_name'       => 'Housing Reflector',
            'model'           => 'D26A',
            'status'          => 'Draft',
            'approval_status' => 'draft',
            'created_by'      => $creator->id,
        ]);

        $this->assertFalse(QcpcController::canUserEditQcpc($approver, $doc, true));
        $this->assertTrue(QcpcController::canUserEditQcpc($creator, $doc, true));

        // Index view: approver sees Detail & PDF, but NOT Edit, Hapus, or Excel
        $indexResponse = $this->actingAs($approver)->get(route('qcpc.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertDontSee(route('qcpc.edit', $doc->id));
        $indexResponse->assertDontSee(route('qcpc.export_excel', $doc->id));

        // Show view: approver sees PDF, but NOT Edit Header, Add Row, Save Data, or Export Excel
        $showResponse = $this->actingAs($approver)->get(route('qcpc.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Export PDF');
        $showResponse->assertDontSee('Edit Header');
        $showResponse->assertDontSee('Add Row');
        $showResponse->assertDontSee('Save Data');
        $showResponse->assertDontSee('Export Excel');

        // Backend route: approver blocked from /edit
        $editResponse = $this->actingAs($approver)->get(route('qcpc.edit', $doc->id));
        $editResponse->assertRedirect(route('qcpc.show', $doc->id));

        // Creator can access /edit
        $creatorEdit = $this->actingAs($creator)->get(route('qcpc.edit', $doc->id));
        $creatorEdit->assertStatus(200);
    }

    /** @test */
    public function approver_has_read_only_access_on_pica()
    {
        $creator = User::factory()->create([
            'username' => 'pica.author',
            'name'     => 'PICA Author',
        ]);
        $creator->assignRole('request_claim');

        $approver = User::factory()->create([
            'username' => 'maulana.a',
            'name'     => 'Maulana Ahve Y',
        ]);

        $doc = Pica::create([
            'nomor_pica'         => 'PICA/TEST/APPROVER-RO',
            'judul_pica'         => 'Test PICA Read-Only for Approver',
            'customer'           => 'ADM',
            'part_name'          => 'Headlamp',
            'part_number'        => 'HL-001',
            'status_claim'       => 'open',
            'approval_status'    => 'pending',
            'created_by'         => $creator->id,
            'problem_definition' => 'Test definition',
            'root_cause'         => 'Test root cause',
        ]);

        $this->assertFalse(PicaController::canUserEditPica($approver, $doc, true));
        $this->assertTrue(PicaController::canUserEditPica($creator, $doc, true));

        // Index view: approver sees Detail & PDF, but NOT Edit, Hapus, or Excel
        $indexResponse = $this->actingAs($approver)->get(route('claim.pica.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('PDF');
        $indexResponse->assertDontSee(route('claim.pica.edit', $doc->id));
        $indexResponse->assertDontSee(route('claim.pica.export_excel', $doc->id));

        // Show view: approver sees PDF, but NOT Edit Header or Export Excel
        $showResponse = $this->actingAs($approver)->get(route('claim.pica.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Export PDF');
        $showResponse->assertDontSee(route('claim.pica.edit', $doc->id));
        $showResponse->assertDontSee('Export Excel');

        // Backend route: approver blocked from /edit
        $editResponse = $this->actingAs($approver)->get(route('claim.pica.edit', $doc->id));
        $editResponse->assertRedirect(route('claim.pica.show', $doc->id));

        // Creator can access /edit
        $creatorEdit = $this->actingAs($creator)->get(route('claim.pica.edit', $doc->id));
        $creatorEdit->assertStatus(200);
    }
}

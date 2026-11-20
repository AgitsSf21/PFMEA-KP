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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ExcelCreatorRoleRestrictionTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        PfmeaController::$forceStrict = true;
        DfmeaController::$forceStrict = true;
        QcpcController::$forceStrict = true;
        PicaController::$forceStrict = true;

        // Pastikan role testing tersedia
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
    public function pfmea_excel_is_restricted_to_creator_role_only()
    {
        $creator = User::factory()->create([
            'username' => 'pfmea.creator',
            'name'     => 'PFMEA Creator',
        ]);
        $creator->assignRole('request_pfmea');

        $approver = User::factory()->create([
            'username' => 'dedy.s',
            'name'     => 'Dedy Sukma Saputra',
        ]);

        $viewer = User::factory()->create([
            'username' => 'general.viewer',
            'name'     => 'General Viewer',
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
            'pfmea_number'           => 'PFMEA/2026/TEST-RESTRICT-EXCEL',
            'process_responsibility' => 'PFMEA Team',
            'confidentiality_level'  => 'Internal',
            'status'                 => 'Approved',
            'approval_status'        => 'approved',
            'created_by'             => $creator->id,
        ]);

        // Helper check
        $this->assertTrue(PfmeaController::canUserExportExcel($creator, $doc, true));
        $this->assertFalse(PfmeaController::canUserExportExcel($approver, $doc, true));
        $this->assertFalse(PfmeaController::canUserExportExcel($viewer, $doc, true));

        // Approver & Viewer cannot export Excel directly (403)
        $this->actingAs($approver)->get(route('pfmea.export_excel', $doc->id))->assertStatus(403);
        $this->actingAs($viewer)->get(route('pfmea.export_excel', $doc->id))->assertStatus(403);

        // Creator can export Excel
        $this->actingAs($creator)->get(route('pfmea.export_excel', $doc->id))->assertStatus(200);

        // Views: Approver does NOT see Excel button
        $showApprover = $this->actingAs($approver)->get(route('pfmea.show', $doc->id));
        $showApprover->assertDontSee('Export Excel');
        $showApprover->assertSee('Export PDF');
    }

    /** @test */
    public function dfmea_excel_is_restricted_to_creator_role_only()
    {
        $creator = User::factory()->create([
            'username' => 'dfmea.creator',
            'name'     => 'DFMEA Creator',
        ]);
        $creator->assignRole('request_dfmea');

        $approver = User::factory()->create([
            'username' => 'antony',
            'name'     => 'Antony Approver',
        ]);

        $viewer = User::factory()->create([
            'username' => 'dfmea.viewer',
            'name'     => 'Viewer DFMEA',
        ]);

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/TEST-RESTRICT-EXCEL',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit',
            'part_number'          => '81110-BZ123',
            'model'                => 'D26A',
            'responsible_engineer' => 'DFMEA Creator',
            'publish_date'         => '2026-09-01',
            'revision'             => '01',
            'status'               => 'approved',
            'approval_status'      => 'approved',
            'created_by'           => $creator->id,
        ]);

        // Helper check
        $this->assertTrue(DfmeaController::canUserExportExcel($creator, $doc, true));
        $this->assertFalse(DfmeaController::canUserExportExcel($approver, $doc, true));
        $this->assertFalse(DfmeaController::canUserExportExcel($viewer, $doc, true));

        // Approver & Viewer cannot export Excel directly (403)
        $this->actingAs($approver)->get(route('dfmea.export_excel', $doc->id))->assertStatus(403);
        $this->actingAs($viewer)->get(route('dfmea.export_excel', $doc->id))->assertStatus(403);

        // Creator can export Excel
        $this->actingAs($creator)->get(route('dfmea.export_excel', $doc->id))->assertStatus(200);

        // Views: Approver does NOT see Excel button
        $showApprover = $this->actingAs($approver)->get(route('dfmea.show', $doc->id));
        $showApprover->assertDontSee('Export Excel');
        $showApprover->assertSee('Export PDF');
    }

    /** @test */
    public function qcpc_excel_is_restricted_to_creator_role_only()
    {
        $creator = User::factory()->create([
            'username' => 'qcpc.creator',
            'name'     => 'QCPC Creator',
        ]);
        $creator->assignRole('request_qcpc');

        $approver = User::factory()->create([
            'username' => 'teguh.n',
            'name'     => 'Teguh Nur Tolib',
        ]);

        $viewer = User::factory()->create([
            'username' => 'qcpc.viewer',
            'name'     => 'Viewer QCPC',
        ]);

        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/TEST-RESTRICT-EXCEL',
            'publish_date'         => '2026-09-01',
            'page'                 => '1 of 1',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit',
            'part_number'          => '81110-BZ123',
            'model'                => 'D26A',
            'line'                 => 'Line 1',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'status'               => 'Approved',
            'approval_status'      => 'approved',
            'created_by'           => $creator->id,
        ]);

        // Helper check
        $this->assertTrue(QcpcController::canUserExportExcel($creator, $doc, true));
        $this->assertFalse(QcpcController::canUserExportExcel($approver, $doc, true));
        $this->assertFalse(QcpcController::canUserExportExcel($viewer, $doc, true));

        // Approver & Viewer cannot export Excel directly (403)
        $this->actingAs($approver)->get(route('qcpc.export_excel', $doc->id))->assertStatus(403);
        $this->actingAs($viewer)->get(route('qcpc.export_excel', $doc->id))->assertStatus(403);

        // Creator can export Excel
        $this->actingAs($creator)->get(route('qcpc.export_excel', $doc->id))->assertStatus(200);

        // Views: Approver does NOT see Excel button
        $showApprover = $this->actingAs($approver)->get(route('qcpc.show', $doc->id));
        $showApprover->assertDontSee('Export Excel');
        $showApprover->assertSee('Export PDF');
    }

    /** @test */
    public function pica_excel_is_restricted_to_creator_role_only()
    {
        $creator = User::factory()->create([
            'username' => 'pica.creator',
            'name'     => 'PICA Creator',
        ]);
        $creator->assignRole('request_claim');

        $approver = User::factory()->create([
            'username' => 'maulana.a',
            'name'     => 'Maulana Ahve Y',
        ]);

        $viewer = User::factory()->create([
            'username' => 'pica.viewer',
            'name'     => 'Viewer PICA',
        ]);

        $pica = Pica::create([
            'nomor_pica'        => 'PICA/2026/TEST-RESTRICT-EXCEL',
            'tanggal_terbit'    => '2026-09-01',
            'customer_name'     => 'PT Astra Daihatsu Motor',
            'part_name'         => 'Headlamp Unit',
            'part_number'       => '81110-BZ123',
            'problem_deskripsi' => 'Testing issue',
            'status'            => 'Approved',
            'approval_status'   => 'approved',
            'created_by'        => $creator->id,
        ]);

        // Helper check
        $this->assertTrue(PicaController::canUserExportExcel($creator, $pica, true));
        $this->assertFalse(PicaController::canUserExportExcel($approver, $pica, true));
        $this->assertFalse(PicaController::canUserExportExcel($viewer, $pica, true));

        // Approver & Viewer cannot export Excel directly (403)
        $this->actingAs($approver)->get(route('claim.pica.export_excel', $pica->id))->assertStatus(403);
        $this->actingAs($viewer)->get(route('claim.pica.export_excel', $pica->id))->assertStatus(403);

        // Creator can export Excel
        $this->actingAs($creator)->get(route('claim.pica.export_excel', $pica->id))->assertStatus(200);

        // Views: Approver does NOT see Excel button
        $showApprover = $this->actingAs($approver)->get(route('claim.pica.show', $pica->id));
        $showApprover->assertDontSee('Export Excel');
        $showApprover->assertSee('Export PDF');
    }
}

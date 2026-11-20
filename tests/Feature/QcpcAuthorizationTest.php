<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use App\Http\Controllers\QcpcController;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QcpcAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        QcpcController::$forceStrict = true;
    }

    protected function tearDown(): void
    {
        QcpcController::$forceStrict = false;
        parent::tearDown();
    }

    protected function setupUsers(): array
    {
        Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Supervisor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Department Head', 'guard_name' => 'web']);

        $ghradika = User::where('username', 'ghradika.a')->first() ?? User::create([
            'username' => 'ghradika.a', 'name' => 'Ghradika Asmara Wrahat Sangka', 'email' => 'ghradika.sangka@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        if (!$ghradika->hasRole('request_qcpc')) {
            $ghradika->assignRole('request_qcpc');
        }

        $andika = User::where('username', 'm.andika')->first() ?? User::create([
            'username' => 'm.andika', 'name' => 'M. Andika', 'email' => 'muhamad.andika@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        if (!$andika->hasRole('request_qcpc')) {
            $andika->assignRole('request_qcpc');
        }

        $teguh = User::where('username', 'teguh.n')->first() ?? User::create([
            'username' => 'teguh.n', 'name' => 'Teguh Nur Tolib', 'email' => 'teguh.tolib@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        if (!$teguh->hasRole('Supervisor')) {
            $teguh->assignRole('Supervisor');
        }

        $agung = User::where('username', 'agung.b')->first() ?? User::create([
            'username' => 'agung.b', 'name' => 'Agung Budiyanto', 'email' => 'agung.budiyanto@astra-juoku.com', 'password' => bcrypt('123')
        ]);
        if (!$agung->hasRole('Department Head')) {
            $agung->assignRole('Department Head');
        }

        $otherUser = User::where('username', 'operator_qcpc_lain')->first() ?? User::create([
            'username' => 'operator_qcpc_lain', 'name' => 'Operator Luar Tim', 'email' => 'operator_qcpc@test.com', 'password' => bcrypt('123')
        ]);
        $otherUser->syncRoles([]);

        return compact('ghradika', 'andika', 'teguh', 'agung', 'otherUser');
    }

    /** @test */
    public function it_identifies_authorized_and_unauthorized_users_correctly()
    {
        $u = $this->setupUsers();

        // 1. Pembuat: Ghradika & M. Andika can create and manage
        $this->assertTrue(QcpcController::canUserCreateQcpc($u['ghradika'], true));
        $this->assertTrue(QcpcController::canUserManageQcpc($u['ghradika'], true));
        $this->assertTrue(QcpcController::canUserCreateQcpc($u['andika'], true));
        $this->assertTrue(QcpcController::canUserManageQcpc($u['andika'], true));

        // 2. Approvers: Check (Teguh) & Final (Agung) cannot create, but can manage
        $this->assertFalse(QcpcController::canUserCreateQcpc($u['teguh'], true));
        $this->assertTrue(QcpcController::canUserManageQcpc($u['teguh'], true));

        $this->assertFalse(QcpcController::canUserCreateQcpc($u['agung'], true));
        $this->assertTrue(QcpcController::canUserManageQcpc($u['agung'], true));

        // 3. Other unauthorized user: cannot create, cannot manage
        $this->assertFalse(QcpcController::canUserCreateQcpc($u['otherUser'], true));
        $this->assertFalse(QcpcController::canUserManageQcpc($u['otherUser'], true));
    }

    /** @test */
    public function unauthorized_user_can_only_view_qcpc()
    {
        $u = $this->setupUsers();
        $otherUser = $u['otherUser'];

        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/AUTH-TEST',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit Assembly',
            'part_number'          => '81110-BZ000',
            'model'                => 'D26A',
            'line'                 => 'Line 1',
            'publish_date'         => '2026-09-15',
            'revision'             => 'No Rev',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $u['ghradika']->id,
        ]);

        QcpcDetail::create([
            'qcpc_header_id' => $doc->id,
            'process_flow'   => 'Hot Melt Dispensing',
            'process_name'   => 'Groove Sealing',
            'best_condition' => 'Nozzle 180C',
        ]);

        // 1. Can view index: sees Detail, but NOT Add Data, Edit, or Hapus
        $indexResponse = $this->actingAs($otherUser)->get(route('qcpc.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Detail');
        $indexResponse->assertDontSee('Add Data');
        $indexResponse->assertDontSee('qcpc.destroy');

        // 2. Can view show detail: sees Back, but NOT Edit Header, Tambah Revisi, Add Row, Save Data
        $showResponse = $this->actingAs($otherUser)->get(route('qcpc.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Back');
        $showResponse->assertDontSee('Edit Header');
        $showResponse->assertDontSee('Tambah Revisi');
        $showResponse->assertDontSee('Add Row');
        $showResponse->assertDontSee('Save Data');
    }

    /** @test */
    public function authorized_creator_sees_management_actions_in_views()
    {
        $u = $this->setupUsers();
        $ghradika = $u['ghradika'];

        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/AUTH-GHRADIKA',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit Assembly',
            'part_number'          => '81110-BZ000',
            'model'                => 'D26A',
            'line'                 => 'Line 1',
            'publish_date'         => '2026-09-15',
            'revision'             => 'No Rev',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $ghradika->id,
            'revision'             => '01',
        ]);

        \App\Models\QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => '01',
            'revision_category' => 'New Release',
            'description'       => 'Initial Release',
            'is_processed'      => false,
        ]);

        // Ghradika sees Add Data, Edit, Hapus on index
        $indexResponse = $this->actingAs($ghradika)->get(route('qcpc.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Add Data');
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('Hapus');

        // Ghradika sees Tambah Revisi, Add Row, Save Data on show
        $showResponse = $this->actingAs($ghradika)->get(route('qcpc.show', $doc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Tambah Revisi');
        $showResponse->assertSee('Add Row');
        $showResponse->assertSee('Save Data');
    }

    /** @test */
    public function qcpc_approval_workflow_steps_work_as_specified()
    {
        $u = $this->setupUsers();

        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/WORKFLOW-TEST',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Housing Assembly',
            'part_number'          => '81110-BZ100',
            'model'                => 'D26A',
            'line'                 => 'Line 1',
            'publish_date'         => '2026-09-15',
            'revision'             => 'No Rev',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $u['ghradika']->id,
        ]);

        QcpcController::initApprovals($doc);

        $approvals = $doc->approvals()->get();
        $this->assertCount(2, $approvals);

        $step1 = $approvals->firstWhere('step', 1);
        $step2 = $approvals->firstWhere('step', 2);

        $this->assertEquals($u['teguh']->id, $step1->user_id, 'Step 1 must be Teguh Nur Tolib (Check)');
        $this->assertEquals($u['agung']->id, $step2->user_id, 'Step 2 must be Agung Budiyanto (Approval Final)');

        // Teguh approves Step 1
        $this->actingAs($u['teguh'])->post(route('qcpc.approve', $doc->id))->assertRedirect();

        $doc->refresh();
        $this->assertEquals('in_progress', $doc->approval_status);
        $this->assertEquals(2, $doc->current_step);

        // Agung approves Step 2
        $this->actingAs($u['agung'])->post(route('qcpc.approve', $doc->id))->assertRedirect();

        $doc->refresh();
        $this->assertEquals('approved', $doc->approval_status);
        $this->assertTrue($doc->is_completed);
    }

    /** @test */
    public function qcpc_excel_pdf_export_and_import_work_seamlessly_for_authorized_users_and_restricted_for_unauthorized()
    {
        $u = $this->setupUsers();
        $ghradika = $u['ghradika'];
        $andika = $u['andika'];
        $otherUser = $u['otherUser'];

        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/EXP-IMP-TEST',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit Assembly',
            'part_number'          => '81110-BZ999',
            'model'                => 'D26A',
            'line'                 => 'Line 1',
            'publish_date'         => '2026-09-15',
            'revision'             => '01',
            'status'               => 'Approved',
            'approval_status'      => 'approved',
            'created_by'           => $ghradika->id,
            'is_completed'         => true,
        ]);

        QcpcDetail::create([
            'qcpc_header_id' => $doc->id,
            'process_flow'   => 'OP 10',
            'process_name'   => 'Hot Melt Dispensing',
            'best_condition' => 'Nozzle 180C',
        ]);

        \App\Models\QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => '01',
            'revision_category' => 'New Release',
            'description'       => 'Initial Release',
            'is_processed'      => true,
        ]);

        // ==========================================
        // 1. GHRADIKA (Role: request_qcpc)
        // ==========================================
        // Excel Export
        $excelGhradika = $this->actingAs($ghradika)->get(route('qcpc.export_excel', $doc->id));
        $excelGhradika->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', $excelGhradika->headers->get('content-type'));

        // PDF Export
        $pdfGhradika = $this->actingAs($ghradika)->get(route('qcpc.export_pdf', $doc->id));
        $pdfGhradika->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfGhradika->headers->get('content-type'));

        // Import Excel Endpoint
        $csvContent = "Process Flow,Process Name,Best Condition\nOP 10,Hot Melt,180C\n";
        $fileGhradika = \Illuminate\Http\UploadedFile::fake()->createWithContent('import_ghradika.csv', $csvContent);
        $importGhradika = $this->actingAs($ghradika)->postJson(route('qcpc.import_excel'), ['file' => $fileGhradika]);
        $importGhradika->assertStatus(200)->assertJson(['success' => true]);

        // Download Template Excel
        $templateResponse = $this->actingAs($ghradika)->get(route('qcpc.template_excel'));
        $templateResponse->assertStatus(200);

        // ==========================================
        // 2. M. ANDIKA (Role: request_qcpc)
        // ==========================================
        // Excel Export
        $excelAndika = $this->actingAs($andika)->get(route('qcpc.export_excel', $doc->id));
        $excelAndika->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', $excelAndika->headers->get('content-type'));

        // PDF Export
        $pdfAndika = $this->actingAs($andika)->get(route('qcpc.export_pdf', $doc->id));
        $pdfAndika->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfAndika->headers->get('content-type'));

        // Import Excel Endpoint
        $fileAndika = \Illuminate\Http\UploadedFile::fake()->createWithContent('import_andika.csv', $csvContent);
        $importAndika = $this->actingAs($andika)->postJson(route('qcpc.import_excel'), ['file' => $fileAndika]);
        $importAndika->assertStatus(200)->assertJson(['success' => true]);

        // ==========================================
        // 3. UNAUTHORIZED USER (Luar Tim / Viewer)
        // ==========================================
        // Dilarang Export Excel (403)
        $excelOther = $this->actingAs($otherUser)->get(route('qcpc.export_excel', $doc->id));
        $excelOther->assertStatus(403);

        // Dilarang Import Excel (403)
        $fileOther = \Illuminate\Http\UploadedFile::fake()->createWithContent('import_other.csv', $csvContent);
        $importOther = $this->actingAs($otherUser)->postJson(route('qcpc.import_excel'), ['file' => $fileOther]);
        $importOther->assertStatus(403);

        // Berhak Export PDF untuk dokumen resmi (200)
        $pdfOther = $this->actingAs($otherUser)->get(route('qcpc.export_pdf', $doc->id));
        $pdfOther->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfOther->headers->get('content-type'));
    }
}

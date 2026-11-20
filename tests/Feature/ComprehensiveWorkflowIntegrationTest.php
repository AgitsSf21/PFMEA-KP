<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ComprehensiveWorkflowIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected $creator;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->creator = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function test_dfmea_rejection_flow()
    {
        // 1. Setup DFMEA approver step 1 (ridwan.m)
        $step1User = User::where('username', 'ridwan.m')->first()
            ?? User::create([
                'username'    => 'ridwan.m',
                'name'        => 'Muhammad Ridwan',
                'email'       => 'muhamad.ridwan@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 3,
                'dept_id'     => 3,
            ]);

        // 2. Create DFMEA
        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/REJ/' . rand(100, 999),
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Reject Test Part',
            'part_number'          => 'RT-01',
            'model'                => 'Model Rej',
            'responsible_engineer' => 'Engineer Rej',
            'publish_date'         => date('Y-m-d'),
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $this->creator->id,
        ]);

        \App\Http\Controllers\DfmeaController::initApprovals($dfmea);

        // 3. Step 1 Reject with notes
        $resReject = $this->actingAs($step1User)->post("/dfmea/{$dfmea->id}/reject", [
            'notes' => 'Severity rating calculation is incorrect',
        ]);
        $resReject->assertSessionHas('success');

        $dfmea->refresh();
        $this->assertEquals('Rejected', $dfmea->status);
        $this->assertEquals('rejected', $dfmea->approval_status);

        // Verify detail approval row marked rejected
        $approvalRow = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
            ->where('step', 1)
            ->first();
        $this->assertEquals('rejected', $approvalRow->status);
        $this->assertEquals('Severity rating calculation is incorrect', $approvalRow->notes);
    }

    /** @test */
    public function test_pfmea_master_approval_and_rejection_workflow()
    {
        // Setup 2 approvers
        $approver1 = User::create([
            'username'    => 'approver1_test_' . rand(1000, 9999),
            'name'        => 'Approver 1 Workflow Test',
            'email'       => 'approver1_wf_' . rand(1000, 9999) . '@astra-juoku.com',
            'password'    => bcrypt('password'),
        ]);

        $approverFinal = User::create([
            'username'    => 'approver_final_test_' . rand(1000, 9999),
            'name'        => 'Approver Final Workflow Test',
            'email'       => 'approver_final_wf_' . rand(1000, 9999) . '@astra-juoku.com',
            'password'    => bcrypt('password'),
        ]);

        $master1 = PfmeaApprovalMaster::create([
            'step'        => 1,
            'is_parallel' => false,
            'label'       => 'Step 1 - Checker Test',
            'user_id'     => $approver1->id,
            'is_active'   => true,
        ]);

        $master2 = PfmeaApprovalMaster::create([
            'step'        => 2,
            'is_parallel' => false,
            'label'       => 'Step 2 - Final Approver Test',
            'user_id'     => $approverFinal->id,
            'is_active'   => true,
        ]);

        // Create PFMEA Document
        $pfmeaNumber = 'PFMEA/APP2/' . rand(100, 999);
        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A 2026',
            'subject'                => 'Approval Unit Test',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => $pfmeaNumber,
            'process_responsibility' => 'Responsible Eng',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $this->creator->id,
        ]);

        PfmeaApproval::create([
            'pfmea_header_id'          => $pfmea->id,
            'pfmea_approval_master_id' => $master1->id,
            'step'                     => 1,
            'is_parallel'              => false,
            'user_id'                  => $approver1->id,
            'status'                   => 'pending',
        ]);

        PfmeaApproval::create([
            'pfmea_header_id'          => $pfmea->id,
            'pfmea_approval_master_id' => $master2->id,
            'step'                     => 2,
            'is_parallel'              => false,
            'user_id'                  => $approverFinal->id,
            'status'                   => 'pending',
        ]);

        // Step 1: Approver 1 approves
        $resApp1 = $this->actingAs($approver1)->post("/pfmea/{$pfmea->id}/master-approve", [
            'notes' => 'Checked and OK',
        ]);
        $resApp1->assertSessionHas('success');
        $pfmea->refresh();
        $this->assertEquals('in_progress', $pfmea->approval_status);

        // Step 2: Approver Final approves
        $resApp2 = $this->actingAs($approverFinal)->post("/pfmea/{$pfmea->id}/master-approve", [
            'notes' => 'Final Approved OK',
        ]);
        $resApp2->assertSessionHas('success');
        $pfmea->refresh();
        $this->assertEquals('approved', $pfmea->approval_status);
        $this->assertEquals('Approved', $pfmea->status);

        // Test rejection on another document
        $pfmeaRej = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A 2026',
            'subject'                => 'Reject Unit Test',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => 'PFMEA/REJ2/' . rand(100, 999),
            'process_responsibility' => 'Responsible Eng',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $this->creator->id,
        ]);

        PfmeaApproval::create([
            'pfmea_header_id'          => $pfmeaRej->id,
            'pfmea_approval_master_id' => $master1->id,
            'step'                     => 1,
            'is_parallel'              => false,
            'user_id'                  => $approver1->id,
            'status'                   => 'pending',
        ]);

        $resRej = $this->actingAs($approver1)->post("/pfmea/{$pfmeaRej->id}/master-reject", [
            'notes' => 'Calculation needs revision',
        ]);
        $resRej->assertSessionHas('error');
        $pfmeaRej->refresh();
        $this->assertEquals('rejected', $pfmeaRej->approval_status);
    }

    /** @test */
    public function test_qcpc_rejection_flow()
    {
        // Setup Step 1: Teguh Nur Tolib
        $teguh = User::where('username', 'teguh.n')->first() ?? User::create([
            'username'    => 'teguh.n',
            'name'        => 'Teguh Nur Tolib',
            'email'       => 'teguh.tolib@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 5,
            'dept_id'     => 8,
        ]);

        $qcpc = QcpcHeader::create([
            'part_number'          => 'PN-QCPC-REJ',
            'part_name'            => 'Part QCPC Reject',
            'customer_name'        => 'Customer Rej',
            'model'                => 'Model Rej',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $this->creator->id,
        ]);

        \App\Http\Controllers\QcpcController::initApprovals($qcpc);

        $resReject = $this->actingAs($teguh)->post("/qcpc/{$qcpc->id}/reject", [
            'notes' => 'Measurement equipment frequency is not aligned with standard',
        ]);
        $resReject->assertSessionHas('success');

        $qcpc->refresh();
        $this->assertEquals('Rejected', $qcpc->status);
        $this->assertEquals('rejected', $qcpc->approval_status);
    }

    /** @test */
    public function test_pfmea_create_excel_preview_and_store_excel_flow()
    {
        // 1. GET /pfmea/create-excel
        $resGet = $this->actingAs($this->creator)->get('/pfmea/create-excel');
        $resGet->assertStatus(200);

        // 2. Clear preview endpoint
        $resClear = $this->actingAs($this->creator)->post('/pfmea/clear-preview');
        $resClear->assertRedirect('/pfmea/create-excel');

        // 3. Store Excel via simulated preview session
        $excelNumber = 'PFMEA/EXCEL/' . rand(100, 999);
        $headerData = [
            'pfmea_number'           => $excelNumber,
            'customer_name'          => 'PT Astra Juoku Indonesia',
            'model_year'             => '2026',
            'subject'                => 'Excel Preview Test Lamp',
            'process_responsibility' => 'Process Engineer',
            'company_name'           => 'PT AJI',
            'plant_location'         => 'Karawang',
            'pfmea_start'            => date('Y-m-d'),
            'confidentiality_level'  => 'Confidential',
        ];

        $detailsData = [
            [
                'process_item'        => 'Assembly Line 1',
                'function_of_process' => 'Screwing lens to housing',
                'failure_mode'        => 'Loose screw',
                'failure_effect'      => 'Vibration rattle',
                'severity'            => 6,
                'failure_cause'       => 'Low torque setting',
                'current_prevention'  => 'Torque wrench calibration',
                'occurrence'          => 2,
                'current_detection'   => 'Torque tester check',
                'detection'           => 2,
                'prevention_action'   => 'Auto shut-off electric driver',
                'responsible_person'  => 'Maintenance Tech',
            ]
        ];

        $resStoreExcel = $this->actingAs($this->creator)
            ->withSession([
                'pfmea_header'  => $headerData,
                'pfmea_details' => $detailsData,
            ])
            ->post('/pfmea/store-excel', [
                'confirm_save' => 1,
            ]);

        $resStoreExcel->assertRedirect('/pfmea');

        $savedPfmea = PfmeaHeader::where('pfmea_number', $excelNumber)->first();
        $this->assertNotNull($savedPfmea, 'PFMEA dari excel preview harus tersimpan.');
        $this->assertEquals('Excel Preview Test Lamp', $savedPfmea->subject);
        $this->assertEquals(1, $savedPfmea->processes()->count());
        $this->assertEquals(1, $savedPfmea->failures()->count());
    }

    /** @test */
    public function test_crud_deletions_and_row_removals()
    {
        // 1. PFMEA add row & delete row & destroy PFMEA
        $pfmea = PfmeaHeader::create([
            'pfmea_number'           => 'PFMEA/DEL/' . rand(100, 999),
            'customer_name'          => 'Customer Del',
            'model_year'             => '2026',
            'subject'                => 'Subject Del',
            'process_responsibility' => 'Eng Del',
            'created_by'             => $this->creator->id,
        ]);

        $proc = PfmeaProcess::create([
            'pfmea_header_id' => $pfmea->id,
            'process_item'    => 'Process To Delete',
        ]);

        $fail = PfmeaFailures::create([
            'pfmea_header_id' => $pfmea->id,
            'process_id'      => $proc->id,
            'failure_mode'    => 'Failure To Delete',
        ]);

        // Destroy Row
        $resDelRow = $this->actingAs($this->creator)->delete("/pfmea/row/{$proc->id}");
        $resDelRow->assertStatus(200);
        $this->assertNull(PfmeaProcess::find($proc->id));
        $this->assertNull(PfmeaFailures::find($fail->id));

        // Destroy PFMEA Document
        $resDelPfmea = $this->actingAs($this->creator)->delete("/pfmea/{$pfmea->id}");
        $resDelPfmea->assertRedirect('/pfmea');
        $this->assertNull(PfmeaHeader::find($pfmea->id));

        // 2. DFMEA delete detail & destroy DFMEA
        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/DEL/' . rand(100, 999),
            'customer_name'        => 'Customer Del',
            'part_name'            => 'Part Del',
            'part_number'          => 'PD-01',
            'model'                => 'Model Del',
            'responsible_engineer' => 'Eng Del',
            'publish_date'         => date('Y-m-d'),
            'created_by'           => $this->creator->id,
        ]);

        $dfmeaDetail = DfmeaDetail::create([
            'dfmea_header_id' => $dfmea->id,
            'item_function'   => 'Function Del',
            'failure_mode'    => 'Failure Del',
        ]);

        $resDelDetail = $this->actingAs($this->creator)->delete("/dfmea/detail/{$dfmeaDetail->id}");
        $resDelDetail->assertStatus(200);
        $this->assertNull(DfmeaDetail::find($dfmeaDetail->id));

        $resDelDfmea = $this->actingAs($this->creator)->delete("/dfmea/{$dfmea->id}");
        $resDelDfmea->assertRedirect('/dfmea');
        $this->assertNull(DfmeaHeader::find($dfmea->id));

        // 3. QCPC delete detail & destroy QCPC
        $qcpc = QcpcHeader::create([
            'part_number'   => 'PN-DEL',
            'part_name'     => 'Part Del',
            'customer_name' => 'Cust Del',
            'model'         => 'Model Del',
            'created_by'    => $this->creator->id,
        ]);

        $qcpcDetail = QcpcDetail::create([
            'qcpc_header_id' => $qcpc->id,
            'process_flow'   => 'Process Del',
            'failure_mode'   => 'Failure Del',
        ]);

        $resDelQcpcDetail = $this->actingAs($this->creator)->delete("/qcpc/detail/{$qcpcDetail->id}");
        $resDelQcpcDetail->assertStatus(200);
        $this->assertNull(QcpcDetail::find($qcpcDetail->id));

        $resDelQcpc = $this->actingAs($this->creator)->delete("/qcpc/{$qcpc->id}");
        $resDelQcpc->assertRedirect('/qcpc');
        $this->assertNull(QcpcHeader::find($qcpc->id));
    }
}

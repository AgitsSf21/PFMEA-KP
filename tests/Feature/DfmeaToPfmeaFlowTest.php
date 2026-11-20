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
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DfmeaToPfmeaFlowTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function test_complete_flow_from_dfmea_creation_approval_to_auto_pfmea_generation()
    {
        // 1. Setup Creator User
        $creator = User::first() ?? User::factory()->create([
            'username' => 'test_engineer',
            'name'     => 'Test Engineer',
        ]);

        // Find or setup Check User (Step 1: M. Ridwan) and Approval Final (Step 2: Antony)
        $step1User = User::where('username', 'ridwan.m')->first()
            ?? User::create([
                'username'    => 'ridwan.m',
                'name'        => 'Muhammad Ridwan',
                'email'       => 'muhamad.ridwan@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 3,
                'dept_id'     => 3,
            ]);

        $step2User = User::where('username', 'antony')->first()
            ?? User::create([
                'username'    => 'antony',
                'name'        => 'Antony',
                'email'       => 'antony@gmail.com',
                'password'    => bcrypt('password'),
                'position_id' => 2,
                'dept_id'     => 3,
            ]);

        // 2. CREATE DFMEA DOKUMEN
        $docNumber = 'DFMEA/' . date('Y') . '/999_' . rand(100, 999);
        $dfmeaResponse = $this->actingAs($creator)->post('/dfmea', [
            'document_number'      => $docNumber,
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Assembly Housing',
            'part_number'          => 'HL-2026-99',
            'model'                => 'D26A 2026',
            'responsible_engineer' => 'Agits Test Engineer',
            'publish_date'         => date('Y-m-d'),
            'revision'             => '00',
            'revision_description' => 'Original Release Test',
            'item_function'        => ['Housing Seal Function', 'Bracket Mounting Function'],
            'requirement'          => ['IP67 Waterproof', '50G Shockproof'],
            'failure_mode'         => ['Water Ingress', 'Bracket Crack'],
            'potential_effect'     => ['Short Circuit', 'Loose Headlamp'],
            'severity'             => [8, 7],
            'classification'       => ['Critical', 'Major'],
            'potential_cause'      => ['Material Shrinkage', 'Molding Stress'],
            'occurrence'           => [3, 2],
            'current_prevention'   => ['Double Gasket', 'Rib Reinforcement'],
            'current_detection'    => ['Leak Test', 'Drop Test'],
            'detection'            => [2, 3],
            'recommended_action'   => ['Upgrade Gasket Spec', 'Optimize Mold Thickness'],
            'responsibility'       => ['Ridwan M', 'Antony'],
            'target_date'          => [date('Y-m-d', strtotime('+30 days')), date('Y-m-d', strtotime('+30 days'))],
            'action_taken'         => ['Gasket silicone installed', 'Rib 2mm added'],
            'severity_after'       => [4, 4],
            'occurrence_after'     => [1, 1],
            'detection_after'      => [2, 2],
            'rpn_after'            => [8, 8],
        ]);
        $dfmeaResponse->assertRedirect(route('dfmea.index'));

        $dfmea = DfmeaHeader::where('document_number', $docNumber)->first();
        $this->assertEquals('00', $dfmea->details()->first()->revision, 'Detail DFMEA harus menyimpan nomor revisi.');

        // Initialize DFMEA Approvals
        \App\Http\Controllers\DfmeaController::initApprovals($dfmea);
        $this->assertDatabaseHas('dfmea_approvals', [
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $step1User->id,
            'step'            => 1,
            'status'          => 'pending',
        ]);
        $this->assertDatabaseHas('dfmea_approvals', [
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $step2User->id,
            'step'            => 2,
            'status'          => 'pending',
        ]);

        // 3. STEP 1 APPROVAL: CHECK (M. RIDWAN) APPROVE
        $step1Response = $this->actingAs($step1User)->post('/dfmea/' . $dfmea->id . '/approve');
        $step1Response->assertRedirect();
        
        $dfmea->refresh();
        $this->assertEquals('On Progress', $dfmea->status);
        $this->assertEquals('in_progress', $dfmea->approval_status);

        // 4. STEP 2 APPROVAL: FINAL APPROVAL (ANTONY) APPROVE
        $step2Response = $this->actingAs($step2User)->post('/dfmea/' . $dfmea->id . '/approve');
        $step2Response->assertRedirect();

        $dfmea->refresh();
        $this->assertEquals('Approved', $dfmea->status);
        $this->assertEquals('approved', $dfmea->approval_status);
        $this->assertTrue((bool)$dfmea->is_completed);

        // 5. VALIDASI BAHWA DFMEA APPROVED TIDAK OTOMATIS MEMBUAT PFMEA (TETAP MANUAL / TERGANTUNG USER)
        $expectedPfmeaNumber = 'PFMEA/' . date('Y') . '/' . str_pad($dfmea->id, 3, '0', STR_PAD_LEFT);
        $autoPfmea = PfmeaHeader::where('pfmea_number', $expectedPfmeaNumber)->first();
        $this->assertNull($autoPfmea, 'PFMEA TIDAK boleh dibuat secara otomatis saat DFMEA disetujui.');

        // 6. VALIDASI FORM CREATE PFMEA BERJALAN BERSIH SECARA MANUAL
        $createResponse = $this->actingAs($creator)->get('/pfmea/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Create PFMEA Document');
        $createResponse->assertSee('PFMEA Analysis Data');

        // 7. USER MENYIMPAN FORM PFMEA SECARA MANUAL
        $manualPfmeaNumber = 'PFMEA/' . date('Y') . '/MANUAL_' . rand(100, 999);
        $storeResponse = $this->actingAs($creator)->post('/pfmea', [
            'dfmea_header_id'        => $dfmea->id,
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => $dfmea->customer_name,
            'model_year'             => $dfmea->model,
            'subject'                => $dfmea->part_name,
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => $manualPfmeaNumber,
            'process_responsibility' => 'Agits Test Engineer',
            'confidentiality_level'  => 'Confidential',
            'revision'               => '00',
            'revision_description'   => 'Manual created with DFMEA sync',
            'process_item'           => ['Housing Seal Function', 'Bracket Mounting Function'],
            'function_of_process'    => ['Housing Seal Function', 'Bracket Mounting Function'],
            'function_of_product'    => ['IP67 Waterproof', '50G Shockproof'],
            'failure_mode'           => ['Water Ingress', 'Bracket Crack'],
            'failure_effect'         => ['Short Circuit', 'Loose Headlamp'],
            'severity'               => [8, 7],
            'failure_cause'          => ['Material Shrinkage', 'Molding Stress'],
            'current_prevention'     => ['Double Gasket', 'Rib Reinforcement'],
            'occurrence'             => [3, 2],
            'current_detection'      => ['Leak Test', 'Drop Test'],
            'detection'              => [2, 3],
            'prevention_action'      => ['Upgrade Gasket Spec', 'Optimize Mold Thickness'],
            'responsible_person'     => ['Ridwan M', 'Antony'],
        ]);
        $storeResponse->assertRedirect('/pfmea');

        $pfmea = PfmeaHeader::where('pfmea_number', $manualPfmeaNumber)->first();
        $this->assertNotNull($pfmea, 'Dokumen PFMEA harus berhasil tersimpan secara manual dengan link DFMEA.');
        $this->assertEquals($dfmea->id, $pfmea->dfmea_header_id);
        $this->assertEquals(2, $pfmea->processes()->count());
        $this->assertEquals(2, $pfmea->failures()->count());

        // Test proses penambahan revisi pada PFMEA
        $revResponse = $this->actingAs($creator)->post('/pfmea/revision/store', [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => '01',
            'revision_category' => 'design_change',
            'revision_date'     => date('Y-m-d'),
            'description'       => 'Penyesuaian proses setelah review DFMEA',
            'engineer'          => 'Agits Test Engineer',
        ]);
        $revResponse->assertRedirect();

        $this->assertDatabaseHas('pfmea_revision_histories', [
            'pfmea_header_id' => $pfmea->id,
            'revision'        => 'Rev. 01',
            'description'     => 'Penyesuaian proses setelah review DFMEA',
        ]);
    }

    /** @test */
    public function test_manual_pfmea_creation_and_row_management_flow()
    {
        $creator = User::first() ?? User::factory()->create([
            'username' => 'test_creator',
            'name'     => 'Test Creator',
        ]);

        // 1. Test Create PFMEA secara manual dengan baris proses & failure
        $pfmeaNumber = 'PFMEA/2026/TEST_' . rand(100, 999);
        $storeResponse = $this->actingAs($creator)->post('/pfmea', [
            'company_name'           => 'PT Akashi Wahana Indonesia',
            'plant_location'         => 'Plant 1',
            'customer_name'          => 'PT Astra Honda Motor',
            'model_year'             => 'K1Z 2026',
            'subject'                => 'Connecting Rod Assembly (CR-8899)',
            'pfmea_start'            => '2026-09-01',
            'pfmea_number'           => $pfmeaNumber,
            'process_responsibility' => 'Engineer Honda Test',
            'confidentiality_level'  => 'Internal',
            'revision'               => 'No Rev',
            'revision_description'   => 'Original Release Test',
            'revision_category'      => 'new',
            'process_item'           => ['Pin Bore Machining', 'Big End Honing', 'Manual Added Row (Packing)'],
            'function_of_process'    => ['Pin Bore Machining', 'Big End Honing', 'Packaging Process'],
            'function_of_product'    => ['Dia 14.00 +/- 0.01 mm', 'Surface Roughness Ra 0.2', 'Clean product'],
            'failure_mode'           => ['Bore Oversize', 'Rough Surface finish', 'Scratch during packing'],
            'failure_effect'         => ['Loose Piston Pin', 'Bearing seizure', 'Customer complaint'],
            'severity'               => [8, 9, 4],
            'failure_cause'          => ['Worn Reamer Tool', 'Glazed honing stone', 'Operator handling'],
            'current_prevention'     => ['Tool change standard', 'Dressing frequency', 'SOP packing'],
            'occurrence'             => [3, 2, 2],
            'current_detection'      => ['Air micrometer', 'Roughness tester', 'Visual inspection'],
            'detection'              => [2, 3, 2],
            'prevention_action'      => ['Auto tool wear comp', 'Auto stone dressing', 'Glove specification'],
            'responsible_person'     => ['Machining SPV', 'Quality Eng', 'Prod Leader'],
            'target_completion'      => ['2026-10-01', '2026-10-15', '2026-09-10'],
        ]);

        $storeResponse->assertRedirect('/pfmea');

        $pfmea = PfmeaHeader::where('pfmea_number', $pfmeaNumber)->first();
        $this->assertNotNull($pfmea);
        $this->assertEquals(3, $pfmea->processes()->count(), 'Harus menyimpan 3 baris manual');
        $this->assertEquals(3, $pfmea->failures()->count());
    }
}


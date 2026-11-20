<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use App\Mail\QcpcApprovalNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PfmeaToQcpcFlowTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function test_complete_flow_from_pfmea_approval_to_qcpc_generation_and_ghradika_approval()
    {
        Mail::fake();

        // 1. Setup Pembuat: Mas Ghradika (QA Staff)
        $ghradika = User::where('username', 'ghradika.a')->first();
        if (!$ghradika) {
            $ghradika = User::create([
                'username'    => 'ghradika.a',
                'name'        => 'Ghradika Asmara Wrahat Sangka',
                'email'       => 'ghradika.sangka@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 5,
                'dept_id'     => 8,
            ]);
        }

        // Setup Check: Teguh Nur Tolib (Step 1)
        $teguh = User::where('username', 'teguh.n')->first();
        if (!$teguh) {
            $teguh = User::create([
                'username'    => 'teguh.n',
                'name'        => 'Teguh Nur Tolib',
                'email'       => 'teguh.tolib@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 5,
                'dept_id'     => 8,
            ]);
        }

        // Setup Approval final: Agung Budiyanto (Step 2)
        $agung = User::where('username', 'agung.b')->first();
        if (!$agung) {
            $agung = User::create([
                'username'    => 'agung.b',
                'name'        => 'Agung Budiyanto',
                'email'       => 'agung.budiyanto@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 2,
                'dept_id'     => 8,
            ]);
        }

        $creator = User::first();

        // 2. CREATE PFMEA DOCUMENT WITH PROCESS & FAILURES
        $pfmeaNumber = 'PFMEA/' . date('Y') . '/TEST_QCPC_' . rand(100, 999);
        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A 2026',
            'subject'                => 'Headlamp Unit QCPC Test',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_revision'         => date('Y-m-d'),
            'revision'               => '00',
            'cross_functional'       => 'Cross Team',
            'pfmea_number'           => $pfmeaNumber,
            'process_responsibility' => 'Responsible Eng',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $creator->id,
        ]);
        $proc = PfmeaProcess::create([
            'pfmea_header_id'     => $pfmea->id,
            'process_item'        => 'Plastic Injection Molding',
            'process_step'        => 'Molding Housing',
            'process_work'        => 'Injection Machine #01',
            'function_of_process' => 'Molding headlamp housing base',
        ]);

        $fail = PfmeaFailures::create([
            'pfmea_header_id'        => $pfmea->id,
            'process_id'             => $proc->id,
            'failure_mode'           => 'Short Shot / Flash',
            'failure_effect'         => 'Gasket Leakage',
            'severity'               => 7,
            'failure_cause'          => 'Low Injection Pressure',
            'current_prevention'     => 'Pressure Monitoring Sensor',
            'occurrence'             => 2,
            'current_detection'      => 'Visual & Dimension Check',
            'detection'              => 2,
            'special_characteristics'=> 'Critical Fitment Dimension',
            'responsible_person'     => 'Quality Engineer',
            'action_taken'           => 'Automated pressure control lock',
        ]);

        // 3. APPROVE PFMEA -> TIDAK MEMBUAT QCPC OTOMATIS
        $pfmea->update(['status' => 'Approved', 'approval_status' => 'approved']);

        // Verifikasi dokumen QCPC TIDAK dibuat otomatis di database
        $autoQcpc = QcpcHeader::where('pfmea_header_id', $pfmea->id)->first();
        $this->assertNull($autoQcpc, 'Dokumen QCPC TIDAK boleh otomatis dibuat saat PFMEA disetujui.');

        // 4. USER (GHRADIKA) MEMBUKA FORM CREATE QCPC SECARA MANUAL
        $createPage = $this->actingAs($ghradika)->get(route('qcpc.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Create QCPC Document');
        $createPage->assertSee('QCPC Analysis Data');

        // 5. USER MENYIMPAN FORM DOKUMEN QCPC SECARA MANUAL
        $qcpcDocNumber = 'QCPC/' . date('Y') . '/MANUAL_' . rand(100, 999);
        $storeResponse = $this->actingAs($ghradika)->post('/qcpc', [
            'pfmea_header_id'      => $pfmea->id,
            'document_number'      => $qcpcDocNumber,
            'publish_date'         => date('Y-m-d'),
            'page'                 => '1 of 1',
            'customer_name'        => $pfmea->customer_name,
            'part_name'            => $pfmea->subject,
            'part_number'          => 'HL-2026-99',
            'model'                => $pfmea->model_year,
            'line'                 => 'Line 1',
            'revision'             => '00',
            'revision_category'    => 'new',
            'revision_description' => 'Original Release QCPC from PFMEA Sync',
            'process_flow'         => ['Plastic Injection Molding'],
            'process_name'         => ['Molding Housing'],
            'best_condition'       => ['Pressure Monitoring Sensor'],
            'source'               => ['PFMEA: ' . $pfmea->pfmea_number],
            'failure_mode'         => ['Short Shot / Flash'],
            'facility'             => ['Plant Production'],
            'equipment'            => ['Injection Machine #01'],
            'parameter_check'      => ['Visual & Dimension Check'],
            'standard'             => ['Critical Fitment Dimension'],
            'tools'                => ['Visual & Dimension Check'],
            'method'               => ['Sampling Inspection'],
            'pic'                  => ['Quality Engineer'],
            'frequency'            => ['Every Lot / Shift'],
            'document'             => [$pfmea->pfmea_number],
            'recording_process'    => ['Checksheet QA'],
            'improvement_process'  => ['Automated pressure control lock'],
        ]);
        $storeResponse->assertRedirect(route('qcpc.index'));

        // Verifikasi dokumen QCPC terbuat secara manual
        $qcpc = QcpcHeader::where('document_number', $qcpcDocNumber)->first();
        $this->assertNotNull($qcpc, 'Dokumen QCPC harus berhasil tersimpan secara manual.');
        $this->assertEquals($pfmea->id, $qcpc->pfmea_header_id, 'pfmea_header_id harus tertaut.');
        $this->assertEquals($ghradika->id, $qcpc->created_by, 'Pembuat QCPC adalah Ghradika Asmara.');
        $this->assertEquals('Waiting', $qcpc->status);
        $this->assertEquals('pending', $qcpc->approval_status);

        // Verifikasi detail QCPC tersinkronisasi
        $detail = $qcpc->details()->first();
        $this->assertNotNull($detail, 'Detail baris QCPC harus terisi.');
        $this->assertEquals('Plastic Injection Molding', $detail->process_flow);
        $this->assertEquals('Short Shot / Flash', $detail->failure_mode);
        $this->assertEquals('Pressure Monitoring Sensor', $detail->best_condition);

        // Verifikasi Approvals terinisialisasi
        $this->assertDatabaseHas('qcpc_approvals', [
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $teguh->id,
            'step'           => 1,
            'status'         => 'pending',
        ]);

        $this->assertDatabaseHas('qcpc_approvals', [
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $agung->id,
            'step'           => 2,
            'status'         => 'pending',
        ]);

        // Verifikasi email dikirim ke Step 1 (Teguh Nur Tolib)
        Mail::assertSent(QcpcApprovalNotification::class, function ($mail) use ($teguh) {
            return $mail->hasTo($teguh->email);
        });

        // 4. STEP 1 APPROVAL OLEH TEGUH NUR TOLIB (CHECK)
        $response = $this->actingAs($teguh)->post('/qcpc/' . $qcpc->id . '/approve');
        $response->assertSessionHas('success');

        $qcpc->refresh();
        $this->assertEquals('in_progress', $qcpc->approval_status);
        $this->assertEquals('On Progress', $qcpc->status);

        // Verifikasi email diteruskan ke Step 2 (Agung Budiyanto)
        Mail::assertSent(QcpcApprovalNotification::class, function ($mail) use ($agung) {
            return $mail->hasTo($agung->email);
        });

        // 5. STEP 2 APPROVAL OLEH AGUNG BUDIYANTO (APPROVAL FINAL)
        $response2 = $this->actingAs($agung)->post('/qcpc/' . $qcpc->id . '/approve');
        $response2->assertSessionHas('success');

        $qcpc->refresh();
        $this->assertEquals('approved', $qcpc->approval_status);
        $this->assertEquals('Approved', $qcpc->status);
        $this->assertTrue((bool)$qcpc->is_completed);
    }
}

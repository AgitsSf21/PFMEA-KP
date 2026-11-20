<?php

namespace Tests\Feature;

use App\Mail\DfmeaReadyForPfmeaNotification;
use App\Mail\PfmeaReadyForQcpcNotification;
use App\Mail\PicaApprovedNotification;
use App\Models\DfmeaApproval;
use App\Models\DfmeaHeader;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\PfmeaHeader;
use App\Models\Pica;
use App\Models\PicaApproval;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Services\Dfmea\DfmeaApprovalService;
use App\Services\Pfmea\PfmeaService;
use App\Services\Pica\PicaApprovalService;
use App\DTO\Pica\PicaApprovalActionDto;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PortalCrossEmailNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'request_dfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_pfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_claim', 'guard_name' => 'web']);
    }

    /** @test */
    public function dfmea_full_approved_sends_email_to_pfmea_creators()
    {
        Mail::fake();

        $dfmeaCreator = User::factory()->create([
            'username' => 'dfmea.pic',
            'name'     => 'DFMEA Author',
            'email'    => 'dfmea.author@example.com',
        ]);
        $dfmeaCreator->assignRole('request_dfmea');

        $pfmeaCreator = User::factory()->create([
            'username' => 'pfmea.pic',
            'name'     => 'PFMEA Author',
            'email'    => 'pfmea.author@example.com',
        ]);
        $pfmeaCreator->assignRole('request_pfmea');

        $approverFinal = User::factory()->create([
            'username' => 'dfmea.approver',
            'name'     => 'Final Approver',
            'email'    => 'dfmea.approver@example.com',
        ]);

        $dfmea = DfmeaHeader::create([
            'document_number'        => 'DFMEA/2026/TEST-CROSS-01',
            'part_name'              => 'Headlamp Lens',
            'part_number'            => 'HL-001',
            'customer_name'          => 'ADM',
            'model_year'             => '2026',
            'process_responsibility' => 'Design',
            'status'                 => 'On Progress',
            'approval_status'        => 'in_progress',
            'created_by'             => $dfmeaCreator->id,
        ]);

        DfmeaApproval::create([
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $approverFinal->id,
            'step'            => 2,
            'status'          => 'pending',
        ]);

        // Act: Final Approver approves DFMEA
        $service = app(DfmeaApprovalService::class);
        $service->approveDocument((int) $dfmea->id, $approverFinal);

        $dfmea->refresh();
        $this->assertEquals('Approved', $dfmea->status);
        $this->assertEquals('approved', $dfmea->approval_status);

        // Assert: DfmeaReadyForPfmeaNotification is sent to PFMEA creator
        Mail::assertSent(DfmeaReadyForPfmeaNotification::class, function ($mail) use ($pfmeaCreator, $dfmea) {
            return $mail->hasTo($pfmeaCreator->email) &&
                   $mail->dfmea->id === $dfmea->id &&
                   $mail->recipient->id === $pfmeaCreator->id;
        });
    }

    /** @test */
    public function pfmea_full_approved_sends_email_to_qcpc_creators()
    {
        Mail::fake();

        $pfmeaCreator = User::factory()->create([
            'username' => 'pfmea.maker',
            'name'     => 'PFMEA Maker',
            'email'    => 'pfmea.maker@example.com',
        ]);
        $pfmeaCreator->assignRole('request_pfmea');

        $qcpcCreator = User::factory()->create([
            'username' => 'qcpc.maker',
            'name'     => 'QCPC Maker',
            'email'    => 'qcpc.maker@example.com',
        ]);
        $qcpcCreator->assignRole('request_qcpc');

        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang',
            'customer_name'          => 'ADM',
            'model_year'             => 'D26A',
            'subject'                => 'Rear Combination Lamp',
            'pfmea_start'            => '2026-09-01',
            'pfmea_revision'         => '2026-09-01',
            'cross_functional'       => 'CFT',
            'pfmea_number'           => 'PFMEA/2026/TEST-CROSS-02',
            'process_responsibility' => 'PFMEA Team',
            'confidentiality_level'  => 'Internal',
            'status'                 => 'Approved',
            'approval_status'        => 'approved',
            'created_by'             => $pfmeaCreator->id,
        ]);

        // Act: notify QCPC creators that PFMEA is ready
        $service = app(PfmeaService::class);
        $service->notifyQcpcPicReady($pfmea);

        // Assert: PfmeaReadyForQcpcNotification is sent to QCPC creator
        Mail::assertSent(PfmeaReadyForQcpcNotification::class, function ($mail) use ($qcpcCreator, $pfmea) {
            return $mail->hasTo($qcpcCreator->email) &&
                   $mail->pfmea->id === $pfmea->id;
        });
    }

    /** @test */
    public function pica_full_approved_sends_email_to_respective_document_creators()
    {
        Mail::fake();

        $picaCreator = User::factory()->create([
            'username' => 'pica.maker',
            'name'     => 'PICA Maker',
            'email'    => 'pica.maker@example.com',
        ]);
        $picaCreator->assignRole('request_claim');

        $pfmeaPic = User::factory()->create([
            'username' => 'pic.pfmea',
            'name'     => 'PIC PFMEA',
            'email'    => 'pic.pfmea@example.com',
        ]);
        $pfmeaPic->assignRole('request_pfmea');

        $dfmeaPic = User::factory()->create([
            'username' => 'pic.dfmea',
            'name'     => 'PIC DFMEA',
            'email'    => 'pic.dfmea@example.com',
        ]);
        $dfmeaPic->assignRole('request_dfmea');

        $approver = User::factory()->create([
            'username' => 'pica.approver',
            'name'     => 'PICA Approver',
            'email'    => 'pica.approver@example.com',
        ]);

        $pica = Pica::create([
            'nomor_pica'         => 'PICA/2026/TEST-CROSS-03',
            'judul_pica'         => 'Flash on Housing Joint',
            'customer'           => 'ADM',
            'part_name'          => 'Housing',
            'part_number'        => 'HSG-001',
            'status_claim'       => 'open',
            'approval_status'    => 'in_progress',
            'document_type'      => json_encode(['PFMEA', 'DFMEA']),
            'pfmea_pic_id'       => $pfmeaPic->id,
            'dfmea_pic_id'       => $dfmeaPic->id,
            'pfmea_updated_at'   => now(),
            'dfmea_updated_at'   => now(),
            'created_by'         => $picaCreator->id,
            'problem_definition' => 'Test def',
            'root_cause'         => 'Test cause',
        ]);

        \App\Models\PicaFile::create([
            'pica_id'   => $pica->id,
            'file_type' => 'temporary_action',
            'file_name' => 'temp.jpg',
            'file_path' => 'temp.jpg',
        ]);
        \App\Models\PicaFile::create([
            'pica_id'   => $pica->id,
            'file_type' => 'permanent_action',
            'file_name' => 'perm.jpg',
            'file_path' => 'perm.jpg',
        ]);

        $master = \App\Models\PicaApprovalMaster::firstOrCreate(
            ['order' => 1],
            ['user_id' => $approver->id, 'label' => 'Check']
        );

        PicaApproval::create([
            'pica_id'                 => $pica->id,
            'pica_approval_master_id' => $master->id,
            'user_id'                 => $approver->id,
            'order'                   => 1,
            'status'                  => 'pending',
        ]);

        // Act: Final step approved on PICA
        $dto = new PicaApprovalActionDto(
            action: 'approve',
            notes: 'Approved without notes'
        );
        $service = app(PicaApprovalService::class);
        $result = $service->processApprovalAction($pica->id, $dto, $approver);
        $this->assertTrue($result['success'] ?? false, $result['message'] ?? 'Failed to approve PICA');

        $pica->refresh();
        $this->assertEquals('approved', $pica->approval_status);

        // Assert: PicaApprovedNotification is sent to both PFMEA PIC and DFMEA PIC
        Mail::assertSent(PicaApprovedNotification::class, function ($mail) use ($pfmeaPic) {
            return $mail->hasTo($pfmeaPic->email) && $mail->documentType === 'PFMEA';
        });

        Mail::assertSent(PicaApprovedNotification::class, function ($mail) use ($dfmeaPic) {
            return $mail->hasTo($dfmeaPic->email) && $mail->documentType === 'DFMEA';
        });
    }

    /** @test */
    public function email_direct_link_and_login_intended_redirect_works_seamlessly()
    {
        $pfmeaCreator = User::factory()->create([
            'username' => 'hadid.pfmea',
            'name'     => 'M. Hadid',
            'password' => 'password123',
        ]);
        $pfmeaCreator->assignRole('request_pfmea');

        $qcpcRecipient = User::factory()->create([
            'username' => 'ghradika.qcpc',
            'name'     => 'Ghradika',
            'password' => 'password123',
        ]);
        $qcpcRecipient->assignRole('request_qcpc');

        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang',
            'customer_name'          => 'ADM',
            'model_year'             => 'D26A',
            'subject'                => 'Rear Lamp Assembly',
            'pfmea_start'            => '2026-09-01',
            'pfmea_revision'         => '2026-09-01',
            'cross_functional'       => 'CFT Team',
            'pfmea_number'           => 'PFMEA/2026/HADID-001',
            'process_responsibility' => 'M. Hadid',
            'confidentiality_level'  => 'Internal',
            'status'                 => 'Approved',
            'approval_status'        => 'approved',
            'created_by'             => $pfmeaCreator->id,
        ]);

        // 1. Check PfmeaReadyForQcpcNotification links directly to the approved PFMEA document
        $mail = new PfmeaReadyForQcpcNotification($pfmea, $qcpcRecipient);
        $this->assertEquals(route('pfmea.show', $pfmea->id), $mail->directLink);

        $mailHtml = $mail->render();
        $this->assertStringContainsString(route('pfmea.show', $pfmea->id), $mailHtml);
        $this->assertStringContainsString('Buka Dokumen PFMEA', $mailHtml);

        // 2. User submits login credentials with intended document link -> gets redirected directly to that PFMEA document
        $loginResponse = $this->post(route('login.perform'), [
            'username' => 'ghradika.qcpc',
            'password' => 'password123',
            'redirect' => route('pfmea.show', $pfmea->id),
        ]);

        $loginResponse->assertRedirect(route('pfmea.show', $pfmea->id));
    }
}


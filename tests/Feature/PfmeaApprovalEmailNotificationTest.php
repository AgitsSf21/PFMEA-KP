<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Mail\PfmeaApprovalNotification;
use App\Mail\PfmeaRejectedNotification;
use App\Mail\PfmeaApprovedNotification;
use App\Mail\PfmeaReadyForQcpcNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PfmeaApprovalEmailNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected $creator;
    protected $approver1;
    protected $approverFinal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::create([
            'username' => 'creator_pfmea_' . rand(1000, 9999),
            'name'     => 'Creator PFMEA Test',
            'email'    => 'creator_pfmea_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);

        $this->approver1 = User::create([
            'username' => 'app1_pfmea_' . rand(1000, 9999),
            'name'     => 'Approver 1 PFMEA Test',
            'email'    => 'approver1_pfmea_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);

        $this->approverFinal = User::create([
            'username' => 'app_final_pfmea_' . rand(1000, 9999),
            'name'     => 'Approver Final PFMEA Test',
            'email'    => 'approver_final_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);
    }

    /** @test */
    public function test_pfmea_rejection_sends_email_to_creator_with_notes()
    {
        Mail::fake();

        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / 2026',
            'subject'                => 'Headlamp Unit',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => 'PFMEA/TEST/REJ/' . rand(100, 999),
            'process_responsibility' => 'Quality Engineer',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $this->creator->id,
        ]);

        $master1 = PfmeaApprovalMaster::create([
            'step'        => 1,
            'is_parallel' => false,
            'label'       => 'Step 1 - Test Lead',
            'user_id'     => $this->approver1->id,
            'is_active'   => true,
        ]);

        $approval1 = PfmeaApproval::create([
            'pfmea_header_id'          => $pfmea->id,
            'pfmea_approval_master_id' => $master1->id,
            'step'                     => 1,
            'is_parallel'              => false,
            'user_id'                  => $this->approver1->id,
            'status'                   => 'pending',
        ]);

        $notes = 'Proses inspeksi pada welding belum detail, mohon diperbaiki batas toleransinya.';

        $response = $this->actingAs($this->approver1)->post(route('pfmea.master.reject', $pfmea->id), [
            'notes' => $notes,
        ]);

        $response->assertSessionHas('error');

        $pfmea->refresh();
        $this->assertEquals('rejected', $pfmea->approval_status);

        // Verifikasi email rejection terkirim ke pembuat dokumen dengan catatan
        Mail::assertSent(PfmeaRejectedNotification::class, function ($mail) use ($pfmea, $notes) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->pfmea->id === $pfmea->id &&
                   $mail->notes === $notes &&
                   $mail->rejectedBy->id === $this->approver1->id;
        });
    }

    /** @test */
    public function test_pfmea_final_approval_sends_email_to_creator()
    {
        Mail::fake();

        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / 2026',
            'subject'                => 'Rear Combination Lamp',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => 'PFMEA/TEST/APP/' . rand(100, 999),
            'process_responsibility' => 'Quality Engineer',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'On Progress',
            'approval_status'        => 'in_progress',
            'created_by'             => $this->creator->id,
        ]);

        $masterFinal = PfmeaApprovalMaster::create([
            'step'        => 6,
            'is_parallel' => false,
            'label'       => 'Step 6 - Final Approver',
            'user_id'     => $this->approverFinal->id,
            'is_active'   => true,
        ]);

        $approvalFinal = PfmeaApproval::create([
            'pfmea_header_id'          => $pfmea->id,
            'pfmea_approval_master_id' => $masterFinal->id,
            'step'                     => 6,
            'is_parallel'              => false,
            'user_id'                  => $this->approverFinal->id,
            'status'                   => 'pending',
        ]);

        $response = $this->actingAs($this->approverFinal)->post(route('pfmea.master.approve', $pfmea->id));
        $response->assertSessionHas('success');

        $pfmea->refresh();
        $this->assertEquals('approved', $pfmea->approval_status);

        // Verifikasi email final approval terkirim ke pembuat dokumen
        Mail::assertSent(PfmeaApprovedNotification::class, function ($mail) use ($pfmea) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->pfmea->id === $pfmea->id &&
                   $mail->approvedBy->id === $this->approverFinal->id;
        });

        // Verifikasi bahwa email pemberitahuan ke pembuat QCPC (Mas Ghradika) terkirim
        Mail::assertSent(PfmeaReadyForQcpcNotification::class, function ($mail) use ($pfmea) {
            return $mail->pfmea->id === $pfmea->id;
        });
    }

    /** @test */
    public function test_pfmea_email_contains_direct_link_requiring_login()
    {
        $pfmea = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / 2026',
            'subject'                => 'Direct Link PFMEA',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => 'PFMEA/TEST/DIR/' . rand(100, 999),
            'process_responsibility' => 'Quality Engineer',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $this->creator->id,
        ]);

        $approval = new \App\Models\PfmeaApproval(['user_id' => $this->approver1->id]);
        $mail = new PfmeaApprovalNotification($pfmea, $approval);

        $this->assertEquals(route('pfmea.show', $pfmea->id), $mail->directLink);
        $this->assertStringNotContainsString('signature=', $mail->directLink);

        // Authenticated access works normally
        $authResponse = $this->actingAs($this->approver1)->get(route('pfmea.show', $pfmea->id));
        $authResponse->assertStatus(200);
    }
}

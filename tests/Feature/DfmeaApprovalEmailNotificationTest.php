<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaApproval;
use App\Mail\DfmeaApprovalNotification;
use App\Mail\DfmeaRejectedNotification;
use App\Mail\DfmeaApprovedNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DfmeaApprovalEmailNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected $creator;
    protected $approver1;
    protected $approverFinal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::create([
            'username' => 'creator_dfmea_' . rand(1000, 9999),
            'name'     => 'Creator DFMEA Test',
            'email'    => 'creator_dfmea_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);

        $this->approver1 = User::create([
            'username' => 'app1_dfmea_' . rand(1000, 9999),
            'name'     => 'Approver 1 DFMEA Test',
            'email'    => 'approver1_dfmea_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);

        $this->approverFinal = User::create([
            'username' => 'app_final_dfmea_' . rand(1000, 9999),
            'name'     => 'Approver Final DFMEA Test',
            'email'    => 'approver_final_dfmea_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);
    }

    /** @test */
    public function test_dfmea_rejection_sends_email_to_creator_with_notes()
    {
        Mail::fake();

        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/MAIL/REJ/' . rand(100, 999),
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Customer Test',
            'part_name'            => 'Headlamp Unit',
            'part_number'          => 'HL-001',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer Test',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $this->creator->id,
        ]);

        DfmeaApproval::create([
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $this->approver1->id,
            'step'            => 1,
            'status'          => 'pending',
        ]);

        $notes = 'Desain part kurang lengkap pada bagian seal bracket.';

        $response = $this->actingAs($this->approver1)->post(route('dfmea.reject', $dfmea->id), [
            'notes' => $notes,
        ]);

        $response->assertSessionHas('success');

        $dfmea->refresh();
        $this->assertEquals('rejected', $dfmea->approval_status);

        Mail::assertSent(DfmeaRejectedNotification::class, function ($mail) use ($dfmea, $notes) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->dfmea->id === $dfmea->id &&
                   $mail->notes === $notes &&
                   $mail->rejectedBy->id === $this->approver1->id;
        });
    }

    /** @test */
    public function test_dfmea_final_approval_sends_email_to_creator()
    {
        Mail::fake();

        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/MAIL/APP/' . rand(100, 999),
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Customer Test',
            'part_name'            => 'Rear Lamp Unit',
            'part_number'          => 'RL-002',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer Test',
            'status'               => 'On Progress',
            'approval_status'      => 'in_progress',
            'current_step'         => 2,
            'created_by'           => $this->creator->id,
        ]);

        DfmeaApproval::create([
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $this->approver1->id,
            'step'            => 1,
            'status'          => 'approved',
            'acted_at'        => now()->subHour(),
        ]);

        DfmeaApproval::create([
            'dfmea_header_id' => $dfmea->id,
            'user_id'         => $this->approverFinal->id,
            'step'            => 2,
            'status'          => 'pending',
        ]);

        $response = $this->actingAs($this->approverFinal)->post(route('dfmea.approve', $dfmea->id));
        $response->assertSessionHas('success');

        $dfmea->refresh();
        $this->assertEquals('approved', $dfmea->approval_status);
        $this->assertTrue((bool)$dfmea->is_completed);

        // Verifikasi email final approval terkirim ke pembuat dokumen DFMEA
        Mail::assertSent(DfmeaApprovedNotification::class, function ($mail) use ($dfmea) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->dfmea->id === $dfmea->id &&
                   $mail->approvedBy->id === $this->approverFinal->id;
        });
    }

    /** @test */
    public function test_dfmea_email_contains_direct_link_requiring_login()
    {
        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/MAIL/DIR/' . rand(100, 999),
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Customer Test',
            'part_name'            => 'Fog Lamp Unit',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer Test',
            'status'               => 'Approved',
            'approval_status'      => 'approved',
            'created_by'           => $this->creator->id,
        ]);

        $mail = new DfmeaApprovedNotification($dfmea, $this->creator, $this->approverFinal);
        $this->assertEquals(route('dfmea.show', $dfmea->id), $mail->directLink);
        $this->assertStringNotContainsString('signature=', $mail->directLink);

        // Authenticated access works normally
        $authResponse = $this->actingAs($this->creator)->get(route('dfmea.show', $dfmea->id));
        $authResponse->assertStatus(200);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use App\Mail\QcpcApprovalNotification;
use App\Mail\QcpcRejectedNotification;
use App\Mail\QcpcApprovedNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class QcpcApprovalEmailNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected $creator;
    protected $approver1;
    protected $approver2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::create([
            'username' => 'creator_test_' . rand(1000, 9999),
            'name'     => 'Creator Test User',
            'email'    => 'creator_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
        ]);

        $this->approver1 = User::create([
            'username' => 'app1_test_' . rand(1000, 9999),
            'name'     => 'Approver 1 QA Engineer',
            'email'    => 'approver1_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 8,
        ]);

        $this->approver2 = User::create([
            'username' => 'app2_test_' . rand(1000, 9999),
            'name'     => 'Approver 2 QA Dept Head',
            'email'    => 'approver2_' . rand(1000, 9999) . '@astra-juoku.com',
            'password' => bcrypt('password'),
            'position_id' => 2,
            'dept_id'     => 8,
        ]);
    }

    /** @test */
    public function test_rejection_sends_email_to_creator_with_notes()
    {
        Mail::fake();

        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/MAIL/REJ/' . rand(100, 999),
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Customer Test',
            'part_name'       => 'Headlamp Unit',
            'part_number'     => 'HL-001',
            'model'           => 'D26A',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $this->creator->id,
        ]);

        QcpcApproval::create([
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $this->approver1->id,
            'step'           => 1,
            'status'         => 'pending',
        ]);

        $notes = 'Parameter check kurang spesifik, mohon diperbaiki toleransi suhunya.';

        $response = $this->actingAs($this->approver1)->post(route('qcpc.reject', $qcpc->id), [
            'notes' => $notes,
        ]);

        $response->assertSessionHas('success');

        $qcpc->refresh();
        $this->assertEquals('rejected', $qcpc->approval_status);

        // Verifikasi email rejection terkirim ke pembuat dokumen dengan catatan
        Mail::assertSent(QcpcRejectedNotification::class, function ($mail) use ($qcpc, $notes) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->qcpc->id === $qcpc->id &&
                   $mail->notes === $notes &&
                   $mail->rejectedBy->id === $this->approver1->id;
        });
    }

    /** @test */
    public function test_final_approval_sends_email_to_creator()
    {
        Mail::fake();

        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/MAIL/APP/' . rand(100, 999),
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Customer Test',
            'part_name'       => 'Rear Combination Lamp',
            'part_number'     => 'RCL-002',
            'model'           => 'D26A',
            'line'            => 'Line 2',
            'revision'        => 'No Rev',
            'status'          => 'On Progress',
            'approval_status' => 'in_progress',
            'current_step'    => 2,
            'created_by'      => $this->creator->id,
        ]);

        QcpcApproval::create([
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $this->approver1->id,
            'step'           => 1,
            'status'         => 'approved',
            'acted_at'       => now()->subHour(),
        ]);

        QcpcApproval::create([
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $this->approver2->id,
            'step'           => 2,
            'status'         => 'pending',
        ]);

        $response = $this->actingAs($this->approver2)->post(route('qcpc.approve', $qcpc->id));
        $response->assertSessionHas('success');

        $qcpc->refresh();
        $this->assertEquals('approved', $qcpc->approval_status);
        $this->assertTrue((bool)$qcpc->is_completed);

        // Verifikasi email final approval terkirim ke pembuat dokumen
        Mail::assertSent(QcpcApprovedNotification::class, function ($mail) use ($qcpc) {
            return $mail->hasTo($this->creator->email) &&
                   $mail->qcpc->id === $qcpc->id &&
                   $mail->approvedBy->id === $this->approver2->id;
        });
    }

    /** @test */
    public function test_qcpc_email_contains_direct_link_requiring_login()
    {
        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/DIR/LOGIN/' . rand(100, 999),
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Customer Test',
            'part_name'       => 'Direct Link Part',
            'part_number'     => 'DL-001',
            'model'           => 'Model DL',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $this->creator->id,
        ]);

        $mail = new QcpcApprovalNotification($qcpc, $this->approver1);
        $this->assertEquals(route('qcpc.show', $qcpc->id), $mail->directLink);
        $this->assertStringNotContainsString('signature=', $mail->directLink);

        QcpcApproval::create([
            'qcpc_header_id' => $qcpc->id,
            'user_id'        => $this->approver1->id,
            'step'           => 1,
            'status'         => 'pending',
        ]);

        // Authenticated access works normally
        $authResponse = $this->actingAs($this->creator)->get(route('qcpc.show', $qcpc->id));
        $authResponse->assertStatus(200);
    }
}

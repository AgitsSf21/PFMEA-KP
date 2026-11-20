<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaApproval;
use App\Models\PfmeaHeader;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Mail\DfmeaApprovalNotification;
use App\Mail\PfmeaApprovalNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationFlowTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function test_email_notifications_flow_for_dfmea_and_pfmea()
    {
        Mail::fake();

        // 1. Setup Approvers: Step 1 (M. Ridwan) & Step 2 (Antony)
        $step1Approver = User::where('username', 'ridwan.m')->first()
            ?? User::create([
                'username'    => 'ridwan.m',
                'name'        => 'Muhammad Ridwan',
                'email'       => 'muhamad.ridwan@astra-juoku.com',
                'password'    => bcrypt('password'),
                'position_id' => 3,
                'dept_id'     => 3,
            ]);

        $step2Approver = User::where('username', 'antony')->first()
            ?? User::create([
                'username'    => 'antony',
                'name'        => 'Antony',
                'email'       => 'antony@gmail.com',
                'password'    => bcrypt('password'),
                'position_id' => 2,
                'dept_id'     => 3,
            ]);

        $creator = User::first();

        // 2. CREATE DFMEA
        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/TEST_MAIL',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit',
            'part_number'          => 'HL-2026-MAIL',
            'model'                => 'D26A',
            'responsible_engineer' => 'Mail Test Eng',
            'status'               => 'Waiting',
            'created_by'           => $creator->id,
        ]);

        // Inisiasi Approval DFMEA -> harus kirim email ke Step 1 (M. Ridwan)
        \App\Http\Controllers\DfmeaController::initApprovals($dfmea);

        Mail::assertSent(DfmeaApprovalNotification::class, function ($mail) use ($step1Approver) {
            return $mail->hasTo($step1Approver->email);
        });

        // 3. STEP 1 APPROVE -> harus kirim email ke Step 2 (Antony)
        $this->actingAs($step1Approver)->post('/dfmea/' . $dfmea->id . '/approve');

        Mail::assertSent(DfmeaApprovalNotification::class, function ($mail) use ($step2Approver) {
            return $mail->hasTo($step2Approver->email);
        });

        // 4. STEP 2 APPROVE -> DFMEA Selesai (Tidak auto-create PFMEA)
        $this->actingAs($step2Approver)->post('/dfmea/' . $dfmea->id . '/approve');

        $dfmea->refresh();
        $this->assertEquals('Approved', $dfmea->status);
        $this->assertEquals('approved', $dfmea->approval_status);

        // Pastikan PFMEA TIDAK terbuat otomatis
        $pfmeaNumber = 'PFMEA/' . date('Y') . '/' . str_pad($dfmea->id, 3, '0', STR_PAD_LEFT);
        $this->assertNull(PfmeaHeader::where('pfmea_number', $pfmeaNumber)->first());

        // 5. Test Notifikasi PFMEA dikirim ketika PFMEA dibuat dan diinisialisasi
        $manualPfmea = PfmeaHeader::create([
            'dfmea_header_id'        => $dfmea->id,
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => $dfmea->customer_name,
            'model_year'             => $dfmea->model,
            'subject'                => $dfmea->part_name,
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_number'           => $pfmeaNumber,
            'process_responsibility' => 'Responsible Eng',
            'confidentiality_level'  => 'Confidential',
            'status'                 => 'Waiting',
            'approval_status'        => 'pending',
            'created_by'             => $creator->id,
        ]);

        \App\Http\Controllers\PfmeaController::initApprovals($manualPfmea);

        // Pastikan notifikasi email PFMEA dikirim ke Step 1
        $step1Master = PfmeaApprovalMaster::where('step', 1)->first();
        if ($step1Master && $step1Master->user && $step1Master->user->email) {
            Mail::assertSent(PfmeaApprovalNotification::class, function ($mail) use ($step1Master) {
                return $mail->hasTo($step1Master->user->email);
            });
        }
    }
}

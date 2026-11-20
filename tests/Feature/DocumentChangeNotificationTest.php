<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\PfmeaHeader;
use App\Models\QcpcHeader;
use App\Mail\DocumentChangedAfterApprovalNotification;
use App\Services\DocumentChangeNotificationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DocumentChangeNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan akun-akun user penting ada di DB
        User::firstOrCreate(
            ['username' => 'hadiid.p'],
            ['name' => 'Hadiid Putra', 'email' => 'hadiid.lokananta@astra-juoku.com', 'password' => bcrypt('password')]
        );
        User::firstOrCreate(
            ['username' => 'dedy.s'],
            ['name' => 'Dedy Sukma', 'email' => 'dedi.saputra@astra-juoku.com', 'password' => bcrypt('password')]
        );
        User::firstOrCreate(
            ['username' => 'ghradika.a'],
            ['name' => 'Ghradika Asmara', 'email' => 'ghradika.sangka@astra-juoku.com', 'password' => bcrypt('password')]
        );
        User::firstOrCreate(
            ['username' => 'ridwan.m'],
            ['name' => 'Muhammad Ridwan', 'email' => 'muhamad.ridwan@astra-juoku.com', 'password' => bcrypt('password')]
        );

        config(['services.document_change_notification.enabled' => true]);
    }

    /** @test */
    public function it_sends_notification_when_approved_dfmea_is_changed()
    {
        Mail::fake();

        $editor = User::where('username', 'ridwan.m')->first();

        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA-TEST-NOTIF-01',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Astra Daihatsu Motor',
            'part_name'            => 'Front Lamp',
            'part_number'          => 'FL-999',
            'model'                => 'D26A',
            'status'               => 'approved',
            'created_by'           => $editor->id,
        ]);

        DocumentChangeNotificationService::notifyOnDocumentChange(
            $dfmea,
            'DFMEA',
            'Pembaruan Data Header',
            'Perubahan minor pada parameter part'
        );

        Mail::assertSent(DocumentChangedAfterApprovalNotification::class, function ($mail) {
            return $mail->portalType === 'DFMEA'
                && in_array($mail->recipient->username, ['hadiid.p', 'dedy.s', 'ghradika.a', 'antony']);
        });

        // Pastikan ajisatu tidak menerima email
        Mail::assertNotSent(DocumentChangedAfterApprovalNotification::class, function ($mail) {
            return strtolower($mail->recipient->username) === 'ajisatu' || strtolower($mail->recipient->email) === 'admin@gmail.com';
        });
    }

    /** @test */
    public function it_does_not_send_notification_when_document_is_draft_or_pending()
    {
        Mail::fake();

        $editor = User::first();

        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA-DRAFT-01',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Toyota Motor',
            'part_name'            => 'Rear Lamp',
            'status'               => 'Waiting', // Not approved
            'created_by'           => $editor->id,
        ]);

        DocumentChangeNotificationService::notifyOnDocumentChange(
            $dfmea,
            'DFMEA',
            'Pembaruan Data Header'
        );

        Mail::assertNothingSent();
    }
}

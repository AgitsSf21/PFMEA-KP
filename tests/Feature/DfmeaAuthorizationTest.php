<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DfmeaAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setupUsers(): array
    {
        $ridwan = User::where('username', 'ridwan.m')->first() ?? User::create([
            'username' => 'ridwan.m', 'name' => 'Muhammad Ridwan', 'email' => 'ridwan.m@test.com', 'password' => bcrypt('123')
        ]);
        $yohanes = User::where('username', 'yohanes.y')->first() ?? User::create([
            'username' => 'yohanes.y', 'name' => 'Yohanes Yerusalem Iskandar', 'email' => 'yohanes.y@test.com', 'password' => bcrypt('123')
        ]);
        $andreas = User::where('username', 'andreas.a')->first() ?? User::create([
            'username' => 'andreas.a', 'name' => 'Andreas Adhi Purnawan', 'email' => 'andreas.a@test.com', 'password' => bcrypt('123')
        ]);
        $andaru = User::where('username', 'andaru.d')->first() ?? User::create([
            'username' => 'andaru.d', 'name' => 'Muhammad Andaru Dwi Diva', 'email' => 'andaru.d@test.com', 'password' => bcrypt('123')
        ]);
        $antony = User::where('username', 'antony')->first() ?? User::create([
            'username' => 'antony', 'name' => 'Antony', 'email' => 'antony@test.com', 'password' => bcrypt('123')
        ]);
        $otherUser = User::where('username', 'operator_lain')->first() ?? User::create([
            'username' => 'operator_lain', 'name' => 'Operator Biasa', 'email' => 'operator@test.com', 'password' => bcrypt('123')
        ]);

        return compact('ridwan', 'yohanes', 'andreas', 'andaru', 'antony', 'otherUser');
    }

    /** @test */
    public function it_identifies_authorized_and_unauthorized_users_correctly()
    {
        $users = $this->setupUsers();

        // 4 PIC Project must be allowed to create
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['ridwan'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['yohanes'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['andreas'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['andaru'], true));

        // Antony is approver, not PIC Project creator
        $this->assertFalse(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['antony'], true));
        // Other user cannot create
        $this->assertFalse(\App\Http\Controllers\DfmeaController::canUserCreateDfmea($users['otherUser'], true));

        // PIC Project and Antony can manage
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['ridwan'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['yohanes'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['andreas'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['andaru'], true));
        $this->assertTrue(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['antony'], true));

        // Other user cannot manage
        $this->assertFalse(\App\Http\Controllers\DfmeaController::canUserManageDfmea($users['otherUser'], true));
    }

    /** @test */
    public function unauthorized_user_can_only_view_and_download_dfmea()
    {
        $users = $this->setupUsers();
        $otherUser = $users['otherUser'];

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/AUTH-TEST',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Lens',
            'part_number'          => '81110-BZ000',
            'model'                => 'D26A',
            'responsible_engineer' => 'Muhammad Ridwan',
            'publish_date'         => '2026-09-15',
            'revision'             => '01',
            'status'               => 'On Progress',
            'approval_status'      => 'in_progress',
            'created_by'           => $users['ridwan']->id,
            'is_completed'         => false,
        ]);

        DfmeaDetail::create([
            'dfmea_header_id' => $doc->id,
            'revision'        => '01',
            'item_function'   => 'Lens clarity',
            'requirement'     => 'Clear transparency',
            'failure_mode'    => 'Haze / fogging',
            'severity'        => 6,
        ]);

        // 1. Can view index
        $indexResponse = $this->actingAs($otherUser)->get(route('dfmea.index'));
        $indexResponse->assertStatus(200);

        // 2. Can view show detail
        $showResponse = $this->actingAs($otherUser)->get(route('dfmea.show', $doc->id));
        $showResponse->assertStatus(200);

        // 3. Unauthorized user cannot export Excel (403 Forbidden)
        $excelResponse = $this->actingAs($otherUser)->get(route('dfmea.export_excel', $doc->id));
        $excelResponse->assertStatus(403);

        // 4. Can export PDF (200 OK)
        $pdfResponse = $this->actingAs($otherUser)->get(route('dfmea.export_pdf', $doc->id));
        $pdfResponse->assertStatus(200);
    }
}

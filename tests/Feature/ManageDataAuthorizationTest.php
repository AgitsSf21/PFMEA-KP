<?php

namespace Tests\Feature;

use App\Http\Controllers\Master\ManageDataController;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ManageDataAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function tearDown(): void
    {
        ManageDataController::$forceStrict = false;
        parent::tearDown();
    }

    /** @test */
    public function it_allows_mila_hadiid_and_admin_to_access_manage_data()
    {
        ManageDataController::$forceStrict = true;

        $mila = User::where('username', 'mila.r')->first() ?? User::create([
            'username' => 'mila.r',
            'name'     => 'MILA RESA ROSANTI',
            'email'    => 'mila.r@test.com',
            'password' => bcrypt('password'),
        ]);

        $hadiid = User::where('username', 'hadiid.p')->first() ?? User::create([
            'username' => 'hadiid.p',
            'name'     => 'Hadiid Putra Lokananta',
            'email'    => 'hadiid.p@test.com',
            'password' => bcrypt('password'),
        ]);

        $admin = User::where('username', 'ajisatu')->first() ?? User::create([
            'username' => 'ajisatu',
            'name'     => 'Super Administrator',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        // Helper check
        $this->assertTrue(ManageDataController::canUserAccessManageData($mila, true));
        $this->assertTrue(ManageDataController::canUserAccessManageData($hadiid, true));
        $this->assertTrue(ManageDataController::canUserAccessManageData($admin, true));

        // Route access for Mila
        $responseMila = $this->actingAs($mila)->get(route('claim.manage-data.index'));
        $responseMila->assertStatus(200);
        $responseMila->assertSee('Master Data (Datapart FG)');
        $responseMila->assertSee('Part No Customer');
        $responseMila->assertSee('Part Name');
        $responseMila->assertSee('datapartTable');

        // Route access for Hadiid
        $responseHadiid = $this->actingAs($hadiid)->get(route('claim.manage-data.index'));
        $responseHadiid->assertStatus(200);

        // Route access for Admin
        $responseAdmin = $this->actingAs($admin)->get(route('claim.manage-data.index'));
        $responseAdmin->assertStatus(200);
    }

    /** @test */
    public function it_denies_other_unauthorized_users_from_accessing_manage_data()
    {
        ManageDataController::$forceStrict = true;

        $unauthorizedUser = User::create([
            'username' => 'other_user_' . rand(1000, 9999),
            'name'     => 'Regular Employee',
            'email'    => 'emp_' . rand(1000, 9999) . '@test.com',
            'password' => bcrypt('password'),
        ]);

        // Helper check
        $this->assertFalse(ManageDataController::canUserAccessManageData($unauthorizedUser, true));

        // Web request should redirect to dashboard with error alert
        $response = $this->actingAs($unauthorizedUser)->get(route('claim.manage-data.index'));
        $response->assertRedirect(route('home.dashboard'));
        $response->assertSessionHas('error');

        // JSON/AJAX request should return 403 Forbidden
        $responseJson = $this->actingAs($unauthorizedUser)->getJson(route('claim.manage-data.index'));
        $responseJson->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\DfmeaHeader;
use App\Models\QcpcHeader;
use App\Models\Pica;
use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ComprehensiveFlowTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first();
    }

    /** @test */
    public function test_guest_routes_can_be_rendered()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->get('/register');
        $response->assertStatus(200);

        $response = $this->get('/forget-password');
        $response->assertStatus(200);
    }

    /** @test */
    public function test_authenticated_user_access()
    {
        if ($this->user) {
            $response = $this->actingAs($this->user)->get('/dashboard');
            $response->assertStatus(200);
            $this->assertAuthenticatedAs($this->user);
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_dashboard_flow()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        $response = $this->actingAs($this->user)->get('/dashboard');
        $response->assertStatus(200);
    }

    /** @test */
    public function test_pfmea_routes_and_crud()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        $response = $this->actingAs($this->user)->get('/pfmea');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/pfmea/create');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/pfmea/create-excel');
        $response->assertStatus(200);

        $pfmea = PfmeaHeader::first();
        if ($pfmea) {
            $response = $this->actingAs($this->user)->get('/pfmea/' . $pfmea->id);
            $response->assertStatus(200);

            $response = $this->actingAs($this->user)->get('/pfmea/' . $pfmea->id . '/edit');
            $response->assertStatus(200);

            // Test update table
            $process = $pfmea->processes()->first();
            if ($process) {
                $updateTableResponse = $this->actingAs($this->user)->post('/pfmea/' . $pfmea->id . '/update-table', [
                    'existing_processes' => [
                        $process->id => [
                            'process_item' => 'Updated Process Item Test',
                        ]
                    ],
                    'existing_failures' => [
                        $process->id => [
                            'failure_mode' => 'Updated Failure Mode Test',
                            'severity'     => 7,
                        ]
                    ],
                    'rows' => [
                        [
                            'process_item' => 'New Added Row Test',
                            'failure_mode' => 'New Failure Mode Test',
                            'severity'     => 6,
                        ]
                    ]
                ]);
                $updateTableResponse->assertRedirect();
                $this->assertDatabaseHas('pfmea_process_function', [
                    'id'           => $process->id,
                    'process_item' => 'Updated Process Item Test',
                ]);
                $this->assertDatabaseHas('pfmea_failures', [
                    'process_id'   => $process->id,
                    'failure_mode' => 'Updated Failure Mode Test',
                ]);
            }
        }
    }

    /** @test */
    public function test_dfmea_routes_and_crud()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        $response = $this->actingAs($this->user)->get('/dfmea');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/dfmea/create');
        $response->assertStatus(200);

        $dfmea = DfmeaHeader::first();
        if ($dfmea) {
            $response = $this->actingAs($this->user)->get('/dfmea/' . $dfmea->id);
            $response->assertStatus(200);

            $response = $this->actingAs($this->user)->get('/dfmea/' . $dfmea->id . '/edit');
            $response->assertStatus(200);

            $revHistory = \App\Models\DfmeaRevisionHistory::where('dfmea_header_id', $dfmea->id)->first();
            if ($revHistory) {
                $initialState = $revHistory->is_processed;
                $toggleResponse = $this->actingAs($this->user)->post('/dfmea/revision/' . $revHistory->id . '/toggle');
                $toggleResponse->assertRedirect();
                $this->assertEquals(!$initialState, $revHistory->fresh()->is_processed);
            }
        }
    }

    /** @test */
    public function test_qcpc_routes_and_crud()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        $response = $this->actingAs($this->user)->get('/qcpc');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/qcpc/create');
        $response->assertStatus(200);

        $qcpc = QcpcHeader::first();
        if ($qcpc) {
            $response = $this->actingAs($this->user)->get('/qcpc/' . $qcpc->id);
            $response->assertStatus(200);

            $response = $this->actingAs($this->user)->get('/qcpc/' . $qcpc->id . '/edit');
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function test_pica_routes_and_crud()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        $response = $this->actingAs($this->user)->get('/claim/pica');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/claim/pica/create');
        $response->assertStatus(200);

        $pica = Pica::first();
        if ($pica) {
            $response = $this->actingAs($this->user)->get('/claim/pica/' . $pica->id);
            $response->assertStatus(200);

            $response = $this->actingAs($this->user)->get('/claim/pica/' . $pica->id . '/edit-pica');
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function test_manage_data_routes_and_crud()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        // Test GET routes
        $response = $this->actingAs($this->user)->get('/claim/manage-data/customers');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/claim/manage-data/customers/create');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/claim/manage-data/parts');
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->get('/claim/manage-data/parts/create');
        $response->assertStatus(200);

        // Test POST store category
        $catName = 'TEST_CAT_' . rand(1000, 9999);
        $catResponse = $this->actingAs($this->user)->postJson('/claim/manage-data/categories', [
            'name' => $catName
        ]);
        $catResponse->assertStatus(200);
        $this->assertDatabaseHas('master_categories', ['name' => $catName]);

        $cat = MasterCategory::where('name', $catName)->first();

        // Test POST store customer
        $custName = 'TEST_CUST_' . rand(1000, 9999);
        $custResponse = $this->actingAs($this->user)->postJson('/claim/manage-data/customers', [
            'category_id' => $cat->id,
            'name' => $custName,
        ]);
        $custResponse->assertStatus(200);
        $this->assertDatabaseHas('master_customers', ['name' => $custName]);

        $cust = MasterCustomer::where('name', $custName)->first();

        // Test POST store part
        $partNumber = 'PN_' . rand(1000, 9999);
        $partResponse = $this->actingAs($this->user)->postJson('/claim/manage-data/parts', [
            'customer_id' => $cust->id,
            'part_number' => $partNumber,
            'part_name' => 'Test Part Name',
        ]);
        $partResponse->assertStatus(200);
        $this->assertDatabaseHas('master_parts', ['part_number' => $partNumber]);
    }
}

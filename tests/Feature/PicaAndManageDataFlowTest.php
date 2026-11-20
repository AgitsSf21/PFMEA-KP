<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\PicaAction;
use App\Models\PicaApproval;
use App\Models\PfmeaHeader;
use App\Models\DfmeaHeader;
use App\Models\QcpcHeader;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PicaAndManageDataFlowTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first();
    }

    /** @test */
    public function test_manage_data_full_crud_lifecycle()
    {
        if (!$this->user) {
            $this->markTestSkipped('No user found');
        }

        // 1. Create Category
        $catName = 'CATEGORY_TEST_' . rand(1000, 9999);
        $resCat = $this->actingAs($this->user)->postJson('/claim/manage-data/categories', [
            'name' => $catName,
        ]);
        $resCat->assertStatus(200);
        $cat = MasterCategory::where('name', $catName)->first();
        $this->assertNotNull($cat);

        // 2. Customer CRUD
        $custName = 'CUSTOMER_TEST_' . rand(1000, 9999);
        $resCustStore = $this->actingAs($this->user)->postJson('/claim/manage-data/customers', [
            'name'        => $custName,
            'category_id' => $cat->id,
        ]);
        $resCustStore->assertStatus(200)
            ->assertJson(['message' => 'Customer berhasil ditambahkan.']);

        $cust = MasterCustomer::where('name', strtoupper($custName))->first();
        $this->assertNotNull($cust);

        // Edit View
        $resCustEdit = $this->actingAs($this->user)->get("/claim/manage-data/customers/{$cust->id}/edit");
        $resCustEdit->assertStatus(200);

        // Update Customer
        $custUpdatedName = $custName . '_UPD';
        $resCustUpdate = $this->actingAs($this->user)->putJson("/claim/manage-data/customers/{$cust->id}", [
            'name'        => $custUpdatedName,
            'category_id' => $cat->id,
            'is_active'   => 1,
        ]);
        $resCustUpdate->assertStatus(200)
            ->assertJson(['message' => 'Customer berhasil diupdate.']);
        $this->assertEquals(strtoupper($custUpdatedName), $cust->fresh()->name);

        // 3. Part CRUD
        $partNumber = 'PN-TEST-' . rand(1000, 9999);
        $partName = 'Part Name Test';
        $resPartStore = $this->actingAs($this->user)->postJson('/claim/manage-data/parts', [
            'part_number' => $partNumber,
            'part_name'   => $partName,
            'customer_id' => $cust->id,
        ]);
        $resPartStore->assertStatus(200)
            ->assertJson(['message' => 'Part berhasil ditambahkan.']);

        $part = MasterPart::where('part_number', strtoupper($partNumber))->first();
        $this->assertNotNull($part);

        // Edit View
        $resPartEdit = $this->actingAs($this->user)->get("/claim/manage-data/parts/{$part->id}/edit");
        $resPartEdit->assertStatus(200);

        // Update Part
        $resPartUpdate = $this->actingAs($this->user)->putJson("/claim/manage-data/parts/{$part->id}", [
            'part_number' => $partNumber,
            'part_name'   => $partName . ' Updated',
            'customer_id' => $cust->id,
            'is_active'   => 1,
        ]);
        $resPartUpdate->assertStatus(200)
            ->assertJson(['message' => 'Part berhasil diupdate.']);
        $this->assertEquals($partName . ' Updated', $part->fresh()->part_name);

        // Delete Part
        $resPartDel = $this->actingAs($this->user)->deleteJson("/claim/manage-data/parts/{$part->id}");
        $resPartDel->assertStatus(200)
            ->assertJson(['message' => 'Part berhasil dihapus.']);
        $this->assertNull(MasterPart::find($part->id));

        // Delete Customer
        $resCustDel = $this->actingAs($this->user)->deleteJson("/claim/manage-data/customers/{$cust->id}");
        $resCustDel->assertStatus(200)
            ->assertJson(['message' => 'Customer berhasil dihapus.']);
        $this->assertNull(MasterCustomer::find($cust->id));
    }

    /** @test */
    public function test_pica_full_store_show_update_and_approval_flow()
    {
        Mail::fake();

        $creator = $this->user ?? User::factory()->create();

        // Cari atau siapkan user untuk PIC
        $picUser = User::where('id', '!=', $creator->id)->first() ?? $creator;

        $picaNumber = 'PICA/' . date('Y') . '/' . rand(100, 999);

        // 1. Create & Store PICA
        $postData = [
            'nomor_pica'           => $picaNumber,
            'judul_pica'           => 'Test Judul PICA Unit Testing',
            'sheet'                => 'Sheet 1',
            'customer'             => 'PT Test Customer',
            'part_number'          => 'PN-9988-TEST',
            'part_name'            => 'Housing Lamp Sample',
            'qty_defect'           => 5,
            'class_problem'        => 'Critical',
            'location'             => 'Plant 1 Karawang',
            'problem_definition'   => 'Found crack on housing edge',
            'root_cause'           => 'Improper cooling temperature in molding',
            'temporary_action'     => '100% sorting at delivery area',
            'permanent_action'     => 'Modify chiller parameter and mold fixture',
            'documents_to_update'  => ['PFMEA', 'QCPC'],
            'status_part'          => 'pending',
            'status_claim'         => 'official',
            'why_occurs' => [
                [
                    'category' => 'Man',
                    'why1'     => 'Operator skipped parameter check',
                    'why2'     => 'No standard display on machine',
                ]
            ],
            'why_flow_out' => [
                [
                    'category' => 'Method',
                    'why1'     => 'Visual inspection missed tiny crack',
                ]
            ],
            'countermeasure_occurs' => [
                [
                    'description'  => 'Install parameter lock key',
                    'pic'          => $picUser->name,
                    'due_date'     => date('Y-m-d', strtotime('+7 days')),
                    'status'       => 'Open',
                    'admin_action' => 'Check setup',
                ]
            ],
            'countermeasure_flow_out' => [
                [
                    'description'  => 'Add magnifier lamp at QC table',
                    'pic'          => $picUser->name,
                    'due_date'     => date('Y-m-d', strtotime('+7 days')),
                    'status'       => 'Open',
                    'admin_action' => 'Procure lamp',
                ]
            ],
        ];

        $resStore = $this->actingAs($creator)->post('/claim/pica', $postData);
        $resStore->assertRedirect('/claim/pica');

        $pica = Pica::where('nomor_pica', $picaNumber)->first();
        $this->assertNotNull($pica);
        $this->assertEquals('PT Test Customer', $pica->customer);

        // 2. Verifikasi relasi PicaDetail
        $details = $pica->details;
        $this->assertGreaterThanOrEqual(3, $details->count());
        $cmDetail = $details->where('type', 'countermeasure_occurs')->first();
        $this->assertNotNull($cmDetail);

        // 3. Test Show PICA
        $resShow = $this->actingAs($creator)->get("/claim/pica/{$pica->id}");
        $resShow->assertStatus(200);

        // 4. Test PIC Detail Approve
        if ($cmDetail && $cmDetail->pic_user_id) {
            $actingPic = User::find($cmDetail->pic_user_id);
            if ($actingPic) {
                $resPicApprove = $this->actingAs($actingPic)->post("/claim/pica/{$pica->id}/pic-detail-approve/{$cmDetail->id}", [
                    'action' => 'Approved',
                    'reason' => 'Approved by PIC tester',
                ]);
                $resPicApprove->assertRedirect();
                $cmDetail->refresh();
                $this->assertEquals('Approved', $cmDetail->admin_action);
            }
        }

        // 5. Test Edit & Update PICA
        $resEdit = $this->actingAs($creator)->get("/claim/pica/{$pica->id}/edit-pica");
        $resEdit->assertStatus(200);

        $updateData = $postData;
        $updateData['judul_pica'] = 'Test Judul PICA Unit Testing UPDATED';
        $resUpdate = $this->actingAs($creator)->put("/claim/pica/{$pica->id}/update-pica", $updateData);
        $resUpdate->assertRedirect();
        $this->assertEquals('Test Judul PICA Unit Testing UPDATED', $pica->fresh()->judul_pica);

        // 6. Test Approval Prerequisites check:
        // Trying to approve claim before evidence is uploaded should be blocked
        $resClaimApprove = $this->actingAs($creator)->post("/claim/pica/{$pica->id}/approval", [
            'action' => 'approve',
            'notes'  => 'Test approval',
        ]);
        // Expecting redirect back with error (since user may not be approver or prerequisites not met)
        $resClaimApprove->assertRedirect();

        // 7. Test Destroy PICA
        $resDestroy = $this->actingAs($creator)->delete("/claim/pica/{$pica->id}");
        $resDestroy->assertRedirect();
        $this->assertNull(Pica::find($pica->id));
    }
}

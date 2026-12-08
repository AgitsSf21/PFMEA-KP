<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QcpcRevisionTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function test_qcpc_store_creates_initial_revision_history()
    {
        $response = $this->actingAs($this->user)->post(route('qcpc.store'), [
            'document_number'      => 'QCPC/TEST/REV/001',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Test Customer',
            'part_name'            => 'Test Part',
            'part_number'          => 'TP-001',
            'model'                => 'Model Test',
            'line'                 => 'Line 1',
            'revision'             => 'No Rev',
            'revision_category'    => 'new',
            'revision_description' => 'Initial Document Release',
        ]);

        $response->assertRedirect(route('qcpc.index'));

        $qcpc = QcpcHeader::where('document_number', 'QCPC/TEST/REV/001')->first();
        $this->assertNotNull($qcpc);
        $this->assertEquals('No Rev', $qcpc->revision);

        $revHistory = QcpcRevisionHistory::where('qcpc_header_id', $qcpc->id)->first();
        $this->assertNotNull($revHistory);
        $this->assertEquals('No Rev', $revHistory->revision);
        $this->assertEquals('new', $revHistory->revision_category);
        $this->assertTrue($revHistory->is_processed);
    }

    /** @test */
    public function test_qcpc_index_and_show_render_revision_information()
    {
        $qcpc = QcpcHeader::create([
            'document_number'      => 'QCPC/TEST/VIEW/001',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Customer View',
            'part_name'            => 'Part View',
            'part_number'          => 'PV-001',
            'model'                => 'Model V',
            'line'                 => 'Line V',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'Engineering change request (internal)',
            'revision_description' => 'Design improvement',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $this->user->id,
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 01',
            'description'       => 'Design improvement',
            'revision_category' => 'Engineering change request (internal)',
            'engineer'          => $this->user->name,
            'revision_date'     => date('Y-m-d'),
            'is_processed'      => false,
        ]);

        // Index page check
        $indexResponse = $this->actingAs($this->user)->get(route('qcpc.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Revision');
        $indexResponse->assertSee('Rev. 01');
        $indexResponse->assertSee('Detail');
        $indexResponse->assertSee('Hapus');

        // Show page check
        $showResponse = $this->actingAs($this->user)->get(route('qcpc.show', $qcpc->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Riwayat & Status Catatan Revisi Dokumen', false);
        $showResponse->assertSee('Design improvement');
        $showResponse->assertSee('ECR (Internal)');
    }

    /** @test */
    public function test_qcpc_revision_crud_and_toggle_flow()
    {
        $qcpc = QcpcHeader::create([
            'document_number'      => 'QCPC/TEST/CRUD/001',
            'publish_date'         => date('Y-m-d'),
            'customer_name'        => 'Cust CRUD',
            'part_name'            => 'Part CRUD',
            'part_number'          => 'PC-001',
            'model'                => 'Model CRUD',
            'line'                 => 'Line CRUD',
            'revision'             => 'No Rev',
            'status'               => 'Waiting',
            'approval_status'      => 'pending',
            'created_by'           => $this->user->id,
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'No Rev',
            'description'       => 'Initial release',
            'revision_category' => 'new',
            'engineer'          => $this->user->name,
            'revision_date'     => date('Y-m-d'),
            'is_processed'      => true,
        ]);

        // 1. Store new revision
        $storeResponse = $this->actingAs($this->user)->post(route('qcpc.revision.store'), [
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => date('Y-m-d'),
            'engineer'          => 'Test Eng',
            'description'       => 'Updated injection parameters',
        ]);
        $storeResponse->assertRedirect();

        $qcpc->refresh();
        $this->assertEquals('Rev. 01', $qcpc->revision);

        $newRev = QcpcRevisionHistory::where('qcpc_header_id', $qcpc->id)
            ->where('revision', 'Rev. 01')
            ->first();
        $this->assertNotNull($newRev);
        $this->assertFalse($newRev->is_processed);
        $this->assertTrue((bool) ($newRev->header_snapshot['awaiting_data_save'] ?? false));

        // 2a. Checklist before editing/saving data must be blocked
        $blockedToggle = $this->actingAs($this->user)->post(route('qcpc.toggle_revision', $newRev->id));
        $blockedToggle->assertRedirect();
        $blockedToggle->assertSessionHas('error');
        $newRev->refresh();
        $this->assertFalse($newRev->is_processed);

        // 2b. Save document/table edit for the revision, then checklist succeeds
        $this->actingAs($this->user)->put(route('qcpc.update', $qcpc->id), [
            'new_details' => [
                ['process_name' => 'Revised Process', 'parameter_check' => 'Param OK'],
            ],
        ])->assertRedirect();

        $newRev->refresh();
        $this->assertFalse((bool) ($newRev->header_snapshot['awaiting_data_save'] ?? false));

        $toggleResponse = $this->actingAs($this->user)->post(route('qcpc.toggle_revision', $newRev->id));
        $toggleResponse->assertRedirect();
        $toggleResponse->assertSessionHas('success');

        $newRev->refresh();
        $this->assertTrue($newRev->is_processed);

        // 3. Update revision
        $updateResponse = $this->actingAs($this->user)->put(route('qcpc.revision.update', $newRev->id), [
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering Change Instruction (costumer)',
            'revision_date'     => date('Y-m-d'),
            'engineer'          => 'Updated Eng',
            'description'       => 'Customer requested change',
        ]);
        $updateResponse->assertRedirect();

        $newRev->refresh();
        $this->assertEquals('Engineering Change Instruction (costumer)', $newRev->revision_category);
        $this->assertEquals('Customer requested change', $newRev->description);

        // 4. Destroy revision
        $destroyResponse = $this->actingAs($this->user)->delete(route('qcpc.revision.destroy', $newRev->id));
        $destroyResponse->assertRedirect();

        $this->assertNull(QcpcRevisionHistory::find($newRev->id));
    }
}

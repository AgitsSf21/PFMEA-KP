<?php

namespace Tests\Feature;

use App\Models\PfmeaFailures;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaRevisionHistory;
use App\Models\User;
use App\Services\Pfmea\PfmeaService;
use App\Services\Revision\DocumentRevisionService;
use App\DTO\Revision\RevisionDto;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PfmeaRevisionSnapshotAndExportTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        $this->user = User::first() ?? User::factory()->create();
    }

    public function test_prior_revision_snapshot_preserves_all_failure_columns_when_new_revision_is_added(): void
    {
        // 1. Create a PFMEA document with 3 processes and 3 failures
        $header = PfmeaHeader::create([
            'pfmea_number'           => 'AJI / PFMEA / TEST / 01',
            'company_name'           => 'PT. Astra Juoku Indonesia',
            'subject'                => 'Headlamp Assembly',
            'pfmea_start'            => '2026-10-11',
            'pfmea_revision'         => '2026-10-11',
            'revision'               => 'No Rev',
            'revision_description'   => 'Dokumen rilis awal (Original Release)',
            'revision_category'      => 'new',
            'status'                 => 'Waiting',
            'created_by'             => $this->user->id,
        ]);

        $proc1 = PfmeaProcess::create([
            'pfmea_header_id'     => $header->id,
            'process_item'        => 'Material Receiving Original',
            'process_step'        => 'Unloading',
            'process_work'        => 'Forklift',
            'function_of_process' => 'Receive goods',
            'function_of_product' => 'Component',
            'function_of_work'    => 'Transport',
        ]);
        PfmeaFailures::create([
            'pfmea_header_id'    => $header->id,
            'process_id'         => $proc1->id,
            'failure_mode'       => 'Packaging damaged',
            'failure_effect'     => 'Part scratched',
            'severity'           => 7,
            'failure_cause'      => 'Dropped box',
            'current_prevention' => 'Safe handling standard',
            'occurrence'         => 3,
            'current_detection'  => 'Visual check',
            'detection'          => 4,
            'pfmea_ap'           => 'M',
        ]);

        $proc2 = PfmeaProcess::create([
            'pfmea_header_id'     => $header->id,
            'process_item'        => 'Inspection Quality',
            'process_step'        => 'Sampling check',
            'process_work'        => 'Caliper',
            'function_of_process' => 'Verify dimension',
            'function_of_product' => 'Lens',
            'function_of_work'    => 'Measuring',
        ]);
        PfmeaFailures::create([
            'pfmea_header_id'    => $header->id,
            'process_id'         => $proc2->id,
            'failure_mode'       => 'Dimension out of spec',
            'failure_effect'     => 'Cannot assemble',
            'severity'           => 8,
            'failure_cause'      => 'Molding shrinkage',
            'current_prevention' => 'Mold tuning',
            'occurrence'         => 2,
            'current_detection'  => 'Gauge check',
            'detection'          => 3,
            'pfmea_ap'           => 'L',
        ]);

        // Create initial No Rev history
        $initialHistory = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $header->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-10-11',
            'description'       => 'Dokumen rilis awal (Original Release)',
            'engineer'          => 'Test Engineer',
            'is_processed'      => true,
            'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
            'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
        ]);

        $this->assertCount(2, $initialHistory->details_snapshot);
        $this->assertNotEmpty($initialHistory->details_snapshot[0]['failures']);
        $this->assertEquals('Packaging damaged', $initialHistory->details_snapshot[0]['failures'][0]['failure_mode']);

        // 2. Add Revision "Rev. 01" via DocumentRevisionService
        $revService = app(DocumentRevisionService::class);
        $dto = new RevisionDto(
            revision: 'Rev. 01',
            date: '2026-10-12',
            description: 'Penambahan revisi 01',
            engineer: 'Engineer 2',
            category: 'Engineering change request (internal)'
        );
        $res = $revService->storePfmeaRevision($header->id, $dto, $this->user);
        $this->assertTrue($res['success']);

        // 3. Edit row 1 in current document
        $proc1->update(['process_item' => 'Material Receiving EDITED']);

        // Verify initial history "No Rev" snapshot is NOT affected by the edit
        $initialHistory->refresh();
        $this->assertEquals('Material Receiving Original', $initialHistory->details_snapshot[0]['process_item']);
        $this->assertEquals('Packaging damaged', $initialHistory->details_snapshot[0]['failures'][0]['failure_mode']);
        $this->assertEquals(7, $initialHistory->details_snapshot[0]['failures'][0]['severity']);

        // 4. Test Export PDF endpoint for target history
        $response = $this->actingAs($this->user)->get(route('pfmea.export_pdf', [
            'pfmea' => $header->id,
            'revision_history_id' => $initialHistory->id,
        ]));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_pfmea_update_table_supports_table_data_json(): void
    {
        $header = PfmeaHeader::create([
            'pfmea_number'           => 'AJI / PFMEA / TEST / JSON / 01',
            'company_name'           => 'PT. Astra Juoku Indonesia',
            'subject'                => 'JSON Alignment Test',
            'pfmea_start'            => '2026-10-11',
            'revision'               => 'No Rev',
            'status'                 => 'Waiting',
            'created_by'             => $this->user->id,
        ]);

        $proc = PfmeaProcess::create([
            'pfmea_header_id' => $header->id,
            'process_item'    => 'Old Process Item',
            'process_step'    => 'Step 1',
        ]);

        $fail = PfmeaFailures::create([
            'pfmea_header_id' => $header->id,
            'process_id'      => $proc->id,
            'failure_mode'    => 'Old Failure Mode',
        ]);

        $payload = [
            'existing_processes' => [
                $proc->id => [
                    'process_item'        => 'Updated Process Item via JSON',
                    'process_step'        => 'Step 1 Updated',
                    'process_work'        => 'Machine',
                    'function_of_process' => 'Process Func',
                    'function_of_product' => 'Product Func',
                    'function_of_work'    => 'Work Func',
                ]
            ],
            'existing_failures' => [
                $proc->id => [
                    'failure_id'   => $fail->id,
                    'failure_mode' => 'Updated Failure Mode via JSON',
                    'severity'     => 9,
                ]
            ],
            'rows' => [
                [
                    'process_item' => 'New Added Process Row',
                    'process_step' => 'New Step',
                    'failure_mode' => 'New Failure Mode',
                    'severity'     => 5,
                ]
            ]
        ];

        $response = $this->actingAs($this->user)->post(route('pfmea.update_table', $header->id), [
            'table_data_json' => json_encode($payload),
        ]);

        $response->assertRedirect(route('pfmea.show', $header->id));

        $proc->refresh();
        $this->assertEquals('Updated Process Item via JSON', $proc->process_item);

        $fail->refresh();
        $this->assertEquals('Updated Failure Mode via JSON', $fail->failure_mode);
        $this->assertEquals(9, $fail->severity);

        $this->assertDatabaseHas('pfmea_process_function', [
            'pfmea_header_id' => $header->id,
            'process_item'    => 'New Added Process Row',
        ]);
    }
}

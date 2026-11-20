<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class JsonKurirAlignmentTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_dfmea_store_with_details_json_payload(): void
    {
        $user = User::where('username', 'ridwan.m')->first() ?? User::factory()->create([
            'username' => 'ridwan.m',
            'name'     => 'Muhammad Ridwan',
        ]);
        $this->actingAs($user);

        // Generate 50 rows for JSON payload
        $itemFunctions = [];
        $requirements = [];
        $failureModes = [];
        $severities = [];
        for ($i = 1; $i <= 50; $i++) {
            $itemFunctions[] = "Function {$i}";
            $requirements[] = "Requirement {$i}";
            $failureModes[] = "Failure Mode {$i}";
            $severities[] = ($i % 10) + 1;
        }

        $payload = [
            'item_function' => $itemFunctions,
            'requirement'   => $requirements,
            'failure_mode'  => $failureModes,
            'severity'      => $severities,
        ];

        $postData = [
            'customer_name'        => 'Test Customer',
            'part_name'            => 'Test Part DFMEA',
            'part_number'          => 'DFMEA-PART-001',
            'model'                => 'Model X',
            'responsible_engineer' => 'Muhammad Ridwan',
            'publish_date'         => '2026-10-11',
            'document_number'      => 'DFMEA/2026/999',
            'details_json_payload' => json_encode($payload),
        ];

        $response = $this->post(route('dfmea.store'), $postData);
        $response->assertSessionHas('success');
        $response->assertRedirect(route('dfmea.index'));

        $header = DfmeaHeader::where('document_number', 'DFMEA/2026/999')->first();
        $this->assertNotNull($header);

        $detailsCount = DfmeaDetail::where('dfmea_header_id', $header->id)->count();
        $this->assertEquals(50, $detailsCount);
    }

    public function test_dfmea_update_with_details_json_payload(): void
    {
        $user = User::where('username', 'ridwan.m')->first() ?? User::factory()->create([
            'username' => 'ridwan.m',
            'name'     => 'Muhammad Ridwan',
        ]);
        $this->actingAs($user);

        $header = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/998',
            'publish_date'         => '2026-10-11',
            'customer_name'        => 'Customer Test',
            'part_name'            => 'Part Test',
            'part_number'          => 'DFMEA-PART-998',
            'model'                => 'Model Y',
            'responsible_engineer' => 'Muhammad Ridwan',
            'created_by'           => $user->id,
        ]);

        $detail1 = DfmeaDetail::create([
            'dfmea_header_id' => $header->id,
            'item_function'   => 'Original Function 1',
        ]);

        $detail2 = DfmeaDetail::create([
            'dfmea_header_id' => $header->id,
            'item_function'   => 'Original Function 2',
        ]);

        $payload = [
            'details' => [
                $detail1->id => [
                    'item_function' => 'Updated Function 1 via JSON',
                ],
                $detail2->id => [
                    'item_function' => 'Updated Function 2 via JSON',
                ],
            ],
            'new_details' => [
                0 => [
                    'item_function' => 'Brand New Row via JSON',
                ],
            ],
        ];

        $putData = [
            'details_json_payload' => json_encode($payload),
        ];

        $response = $this->put(route('dfmea.update', $header->id), $putData);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('dfmea_details', [
            'id'            => $detail1->id,
            'item_function' => 'Updated Function 1 via JSON',
        ]);
        $this->assertDatabaseHas('dfmea_details', [
            'id'            => $detail2->id,
            'item_function' => 'Updated Function 2 via JSON',
        ]);
        $this->assertDatabaseHas('dfmea_details', [
            'dfmea_header_id' => $header->id,
            'item_function'   => 'Brand New Row via JSON',
        ]);
    }

    public function test_qcpc_store_with_details_json_payload(): void
    {
        $user = User::where('username', 'ghradika.a')->first() ?? User::factory()->create([
            'username' => 'ghradika.a',
            'name'     => 'Ghradika Asmara',
        ]);
        $this->actingAs($user);

        // Generate 50 rows for JSON payload
        $flows = [];
        $names = [];
        $standards = [];
        for ($i = 1; $i <= 50; $i++) {
            $flows[] = "OP-{$i}";
            $names[] = "Process Step {$i}";
            $standards[] = "Standard {$i}";
        }

        $payload = [
            'process_flow' => $flows,
            'process_name' => $names,
            'standard'     => $standards,
        ];

        $postData = [
            'document_number'      => 'QCPC/2026/999',
            'publish_date'         => '2026-10-11',
            'customer_name'        => 'Test Customer QCPC',
            'part_name'            => 'Test Part QCPC',
            'part_number'          => 'QCPC-PART-001',
            'model'                => 'Model Q',
            'details_json_payload' => json_encode($payload),
        ];

        $response = $this->post(route('qcpc.store'), $postData);
        $response->assertSessionHas('success');
        $response->assertRedirect(route('qcpc.index'));

        $header = QcpcHeader::where('document_number', 'QCPC/2026/999')->first();
        $this->assertNotNull($header);

        $detailsCount = QcpcDetail::where('qcpc_header_id', $header->id)->count();
        $this->assertEquals(50, $detailsCount);
    }

    public function test_qcpc_update_with_details_json_payload(): void
    {
        $user = User::where('username', 'ghradika.a')->first() ?? User::factory()->create([
            'username' => 'ghradika.a',
            'name'     => 'Ghradika Asmara',
        ]);
        $this->actingAs($user);

        $header = QcpcHeader::create([
            'document_number' => 'QCPC/2026/998',
            'publish_date'    => '2026-10-11',
            'customer_name'   => 'Customer Test',
            'part_name'       => 'Part Test',
            'part_number'     => 'QCPC-PART-998',
            'model'           => 'Model Z',
            'created_by'      => $user->id,
        ]);

        $detail1 = QcpcDetail::create([
            'qcpc_header_id' => $header->id,
            'process_flow'   => 'OP-10',
            'process_name'   => 'Old Name 1',
        ]);

        $detail2 = QcpcDetail::create([
            'qcpc_header_id' => $header->id,
            'process_flow'   => 'OP-20',
            'process_name'   => 'Old Name 2',
        ]);

        $payload = [
            'details' => [
                $detail1->id => [
                    'process_name' => 'Updated Name 1 via JSON',
                ],
                $detail2->id => [
                    'process_name' => 'Updated Name 2 via JSON',
                ],
            ],
            'new_details' => [
                0 => [
                    'process_flow' => 'OP-30',
                    'process_name' => 'New Dynamic Step via JSON',
                ],
            ],
        ];

        $putData = [
            'details_json_payload' => json_encode($payload),
        ];

        $response = $this->put(route('qcpc.update', $header->id), $putData);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('qcpc_details', [
            'id'           => $detail1->id,
            'process_name' => 'Updated Name 1 via JSON',
        ]);
        $this->assertDatabaseHas('qcpc_details', [
            'id'           => $detail2->id,
            'process_name' => 'Updated Name 2 via JSON',
        ]);
        $this->assertDatabaseHas('qcpc_details', [
            'qcpc_header_id' => $header->id,
            'process_name'   => 'New Dynamic Step via JSON',
        ]);
    }
}

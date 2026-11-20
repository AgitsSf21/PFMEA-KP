<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QcpcSyncAndRowTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function test_qcpc_create_view_loads_clean_form_and_row_actions()
    {
        $response = $this->actingAs($this->user)->get(route('qcpc.create'));
        $response->assertStatus(200);
        $response->assertSee('Create QCPC Document');
        $response->assertSee('QCPC Analysis Data');
        $response->assertSee('checkAllQcpc');
        $response->assertSee('addRow', false);
        $response->assertSee('batchDeleteQcpcRows', false);
    }

    /** @test */
    public function test_qcpc_update_saves_new_details_from_dynamic_add_row()
    {
        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/TEST/ADDROW/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust AddRow',
            'part_name'       => 'Part AddRow',
            'part_number'     => 'AR-001',
            'model'           => 'Model AR',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $this->user->id,
        ]);

        $existingDetail = QcpcDetail::create([
            'qcpc_header_id' => $qcpc->id,
            'process_flow'   => 'Original Flow',
            'process_name'   => 'Original Process',
        ]);

        // Submit update with both existing detail update and new_details (dynamic added row)
        $response = $this->actingAs($this->user)->put(route('qcpc.update', $qcpc->id), [
            'details' => [
                $existingDetail->id => [
                    'process_flow' => 'Updated Flow',
                    'process_name' => 'Updated Process',
                ]
            ],
            'new_details' => [
                1 => [
                    'process_flow' => 'Dynamic Added Flow 1',
                    'process_name' => 'Dynamic Added Process 1',
                    'failure_mode' => 'Dynamic Failure Mode',
                    'pic'          => 'Operator 1',
                ]
            ]
        ]);

        $response->assertRedirect();

        $existingDetail->refresh();
        $this->assertEquals('Updated Flow', $existingDetail->process_flow);

        $newRow = QcpcDetail::where('qcpc_header_id', $qcpc->id)
            ->where('process_flow', 'Dynamic Added Flow 1')
            ->first();
        $this->assertNotNull($newRow);
        $this->assertEquals('Dynamic Added Process 1', $newRow->process_name);
        $this->assertEquals('Dynamic Failure Mode', $newRow->failure_mode);
    }

    /** @test */
    public function test_qcpc_destroy_detail_removes_individual_row()
    {
        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/TEST/DELROW/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust DelRow',
            'part_name'       => 'Part DelRow',
            'part_number'     => 'DR-001',
            'model'           => 'Model DR',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $this->user->id,
        ]);

        $detail = QcpcDetail::create([
            'qcpc_header_id' => $qcpc->id,
            'process_flow'   => 'To Be Deleted',
            'process_name'   => 'Delete Me',
        ]);

        $response = $this->actingAs($this->user)->deleteJson(route('qcpc.destroy_detail', $detail->id));
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertNull(QcpcDetail::find($detail->id));
    }

    /** @test */
    public function test_qcpc_show_renders_pfmea_aligned_action_buttons_and_table_structure()
    {
        $qcpc = QcpcHeader::create([
            'document_number' => 'QCPC/TEST/ACTION/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust Action',
            'part_name'       => 'Part Action',
            'part_number'     => 'ACT-001',
            'model'           => 'Model ACT',
            'line'            => 'Line 1',
            'revision'        => '01',
            'status'          => 'Waiting',
            'approval_status' => 'pending',
            'created_by'      => $this->user->id,
        ]);

        \App\Models\QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => '01',
            'revision_category' => 'New Release',
            'description'       => 'Initial Release',
            'is_processed'      => false,
        ]);

        QcpcDetail::create([
            'qcpc_header_id' => $qcpc->id,
            'process_flow'   => 'Flow 1',
            'process_name'   => 'Process 1',
        ]);

        $response = $this->actingAs($this->user)->get(route('qcpc.show', $qcpc->id));
        $response->assertStatus(200);

        // Check PFMEA aligned action column and buttons
        $response->assertSee('Action');
        $response->assertSee('btn-edit-cell', false);
        $response->assertSee('Edit');
        $response->assertSee('Hapus');
        $response->assertSee('deleteExistingQcpcRow', false);
        $response->assertSee('addDynamicQcpcRow', false);
        $response->assertSee('focusRowInput', false);
        $response->assertSee('QCPC Analysis Data', false);
        $response->assertSee('Back');
        $response->assertSee('Save');
    }

    /** @test */
    public function test_qcpc_create_renders_import_excel_button_and_modal()
    {
        $response = $this->actingAs($this->user)->get(route('qcpc.create'));
        $response->assertStatus(200);

        // Check Import Excel button & Modal
        $response->assertSee('Import Excel');
        $response->assertSee('btn-outline-success', false);
        $response->assertSee('importQcpcExcelModal', false);
        $response->assertSee('submitQcpcExcelImportCreate', false);
    }

    /** @test */
    public function test_qcpc_import_excel_endpoint_parses_csv()
    {
        $csvContent = "Process Flow,Process Name,Best Condition,Source,Failure Mode,Facility,Equipment,Parameter Check,Standard,Tools,Method,PIC,Frequency,Document,Recording Process,Improvement Process\n"
                    . "FLOW-01,Injection Molding,Temp 200C,4M,Flash Defect,Line A,M/C 01,Melt Temp,200 +- 5,Thermocouple,Digital Check,Operator,Every 1 Hour,WI-01,Checksheet,Adjust Parameter\n"
                    . "FLOW-02,Painting,Clean Room,Method,Dust Particle,Booth 02,Spray Gun,Air Pressure,3 Bar,Pressure Gauge,Visual Check,QC,Every Lot,WI-02,Inspection Sheet,Clean Filter\n";

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('qcpc_test.csv', $csvContent);

        $response = $this->actingAs($this->user)->postJson(route('qcpc.import_excel'), [
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $data = $response->json('data');
        $this->assertCount(2, $data);
        $this->assertEquals('FLOW-01', $data[0]['process_flow']);
        $this->assertEquals('Injection Molding', $data[0]['process_name']);
        $this->assertEquals('Flash Defect', $data[0]['failure_mode']);
        $this->assertEquals('FLOW-02', $data[1]['process_flow']);
        $this->assertEquals('Painting', $data[1]['process_name']);
    }
    /** @test */
    public function test_qcpc_store_smart_inheritance_for_sub_rows_with_empty_process_name()
    {
        $payload = [
            'document_number' => 'QCPC/TEST/INHERIT/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust Inherit',
            'part_name'       => 'Part Inherit',
            'part_number'     => 'INH-001',
            'model'           => 'Model INH',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'process_flow'    => ['○ Operasi', '○ Operasi', '◇ Inspeksi', '○ Operasi'],
            'process_name'    => ['TRANSPORT', '', 'FINAL INSPECTION', ''],
            'rank'            => ['B', '', 'A', ''],
            'best_condition'  => ['Quantity Valid', 'Quantity Valid', 'Visual Clear', ''],
            'source'          => ['4M', '4M', 'Standard', ''],
            'failure_mode'    => ['Miss Count', 'Miss Label', 'Scratch', ''],
            'facility'        => ['Warehouse', '', 'QC Line', ''],
            'equipment'       => ['Forklift', '', 'Magnifier', ''],
            'parameter_check' => ['Check Total Box', 'Check Barcode', 'Check Lens Surface', 'Check Cleanliness'],
            'standard'        => ['10 Box', 'PO Match', 'No Scratch', 'Clean'],
            'tools'           => ['Manual', 'Scanner', 'Eye', 'Wiper'],
            'method'          => ['Count', 'Scan', 'Visual', 'Wipe'],
            'pic'             => ['Operator 1', 'Operator 2', 'QC 1', 'QC 2'],
            'frequency'       => ['Per Lot', 'Per Lot', '100%', '100%'],
            'document'        => ['WI-01', 'WI-02', 'WI-03', 'WI-04'],
            'recording_process' => ['Sheet 1', 'Sheet 2', 'Sheet 3', 'Sheet 4'],
            'improvement_process' => ['Action 1', 'Action 2', 'Action 3', 'Action 4'],
        ];

        $response = $this->actingAs($this->user)->post(route('qcpc.store'), $payload);
        $response->assertRedirect();

        $header = QcpcHeader::where('document_number', 'QCPC/TEST/INHERIT/001')->first();
        $this->assertNotNull($header);

        $details = $header->details()->orderBy('id', 'asc')->get();
        $this->assertCount(4, $details);

        // Row 0: Original parent
        $this->assertEquals('TRANSPORT', $details[0]->process_name);
        $this->assertEquals('○ Operasi', $details[0]->process_flow);
        $this->assertEquals('B', $details[0]->rank);
        $this->assertEquals('Warehouse', $details[0]->facility);
        $this->assertEquals('Forklift', $details[0]->equipment);

        // Row 1: Sub-row (Inherited from Row 0)
        $this->assertEquals('TRANSPORT', $details[1]->process_name);
        $this->assertEquals('○ Operasi', $details[1]->process_flow);
        $this->assertEquals('B', $details[1]->rank);
        $this->assertEquals('Warehouse', $details[1]->facility);
        $this->assertEquals('Forklift', $details[1]->equipment);
        $this->assertEquals('Miss Label', $details[1]->failure_mode);
        $this->assertEquals('Check Barcode', $details[1]->parameter_check);

        // Row 2: New Process parent
        $this->assertEquals('FINAL INSPECTION', $details[2]->process_name);
        $this->assertEquals('◇ Inspeksi', $details[2]->process_flow);
        $this->assertEquals('A', $details[2]->rank);
        $this->assertEquals('QC Line', $details[2]->facility);
        $this->assertEquals('Magnifier', $details[2]->equipment);

        // Row 3: Sub-row (Inherited from Row 2)
        $this->assertEquals('FINAL INSPECTION', $details[3]->process_name);
        $this->assertEquals('◇ Inspeksi', $details[3]->process_flow);
        $this->assertEquals('A', $details[3]->rank);
        $this->assertEquals('QC Line', $details[3]->facility);
        $this->assertEquals('Magnifier', $details[3]->equipment);
        $this->assertEquals('Visual Clear', $details[3]->best_condition);
        $this->assertEquals('Scratch', $details[3]->failure_mode);
        $this->assertEquals('Check Cleanliness', $details[3]->parameter_check);
    }
    /** @test */
    public function test_qcpc_store_with_garis_alur_lanjutan_option()
    {
        $payload = [
            'document_number' => 'QCPC/TEST/FLOWLINE/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust FlowLine',
            'part_name'       => 'Part FlowLine',
            'part_number'     => 'FL-001',
            'model'           => 'Model FL',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'process_flow'    => ['○ Operasi', '│ Garis Alur (Lanjutan)'],
            'process_name'    => ['TRANSPORT', ''],
            'rank'            => ['B', ''],
            'best_condition'  => ['Quantity Valid', 'Packing Good'],
            'source'          => ['4M', '4M'],
            'failure_mode'    => ['Miss Count', 'Damage'],
            'facility'        => ['Warehouse', ''],
            'equipment'       => ['Forklift', ''],
            'parameter_check' => ['Check Box', 'Check Strapping'],
            'standard'        => ['10 Box', 'Tight'],
            'tools'           => ['Manual', 'Visual'],
            'method'          => ['Count', 'Visual'],
            'pic'             => ['Operator 1', 'Operator 1'],
            'frequency'       => ['Per Lot', 'Per Lot'],
            'document'        => ['WI-01', 'WI-01'],
            'recording_process' => ['Sheet 1', 'Sheet 2'],
            'improvement_process' => ['Action 1', 'Action 2'],
        ];

        $response = $this->actingAs($this->user)->post(route('qcpc.store'), $payload);
        $response->assertRedirect();

        $header = QcpcHeader::where('document_number', 'QCPC/TEST/FLOWLINE/001')->first();
        $this->assertNotNull($header);

        $details = $header->details()->orderBy('id', 'asc')->get();
        $this->assertCount(2, $details);

        // Row 0: Master Operasi
        $this->assertEquals('TRANSPORT', $details[0]->process_name);
        $this->assertEquals('○ Operasi', $details[0]->process_flow);

        // Row 1: Garis Alur Lanjutan
        $this->assertEquals('TRANSPORT', $details[1]->process_name);
        $this->assertEquals('│ Garis Alur (Lanjutan)', $details[1]->process_flow);
        $this->assertEquals('B', $details[1]->rank);
        $this->assertEquals('Warehouse', $details[1]->facility);
    }

    /** @test */
    public function test_qcpc_flow_line_normalizes_to_regular_solid_line()
    {
        $payload = [
            'document_number' => 'QCPC/TEST/SOLIDLINE/001',
            'publish_date'    => date('Y-m-d'),
            'customer_name'   => 'Cust Solid',
            'part_name'       => 'Part Solid',
            'part_number'     => 'SOLID-001',
            'model'           => 'Model SOLID',
            'line'            => 'Line 1',
            'revision'        => 'No Rev',
            'process_flow'    => ['○ Operasi', '│ Garis Alur (Lanjutan)'],
            'process_name'    => ['SUB ASSY', ''],
            'rank'            => ['A', ''],
            'best_condition'  => ['Good 1', 'Good 2'],
            'source'          => ['4M', '4M'],
            'failure_mode'    => ['Fail 1', 'Fail 2'],
            'facility'        => ['Facility A', ''],
            'equipment'       => ['Equipment A', ''],
            'parameter_check' => ['Check 1', 'Check 2'],
            'standard'        => ['Std 1', 'Std 2'],
            'tools'           => ['Tool 1', 'Tool 2'],
            'method'          => ['Method 1', 'Method 2'],
            'pic'             => ['PIC 1', 'PIC 2'],
            'frequency'       => ['Freq 1', 'Freq 2'],
            'document'        => ['Doc 1', 'Doc 2'],
            'recording_process' => ['Rec 1', 'Rec 2'],
            'improvement_process' => ['Imp 1', 'Imp 2'],
        ];

        $response = $this->actingAs($this->user)->post(route('qcpc.store'), $payload);
        $response->assertRedirect();

        $header = QcpcHeader::where('document_number', 'QCPC/TEST/SOLIDLINE/001')->first();
        $this->assertNotNull($header);

        $details = $header->details()->orderBy('id', 'asc')->get();
        $this->assertCount(2, $details);

        // Row 0: Master Operasi
        $this->assertEquals('SUB ASSY', $details[0]->process_name);
        $this->assertEquals('○ Operasi', $details[0]->process_flow);

        // Row 1: Garis Alur Lanjutan biasa
        $this->assertEquals('SUB ASSY', $details[1]->process_name);
        $this->assertEquals('│ Garis Alur (Lanjutan)', $details[1]->process_flow);
        $this->assertEquals('A', $details[1]->rank);
        $this->assertEquals('Facility A', $details[1]->facility);

        // Verify show page renders regular solid line visual (no dashed)
        $showRes = $this->actingAs($this->user)->get(route('qcpc.show', $header->id));
        $showRes->assertStatus(200);
        $showRes->assertSee('Alur Berlanjut (Garis Biasa)', false);
        $showRes->assertDontSee('border-left: 2.5px dashed', false);

        // Verify PDF rendering generates regular solid connector (no dashed)
        $pdfSvg = \App\Http\Controllers\Qcpc\QcpcExportController::renderPdfFlowSvg('│ Garis Alur (Lanjutan)');
        $this->assertStringContainsString('width: 2px;', $pdfSvg);
        $this->assertStringContainsString('background-color: #64748b', $pdfSvg);
        $this->assertStringNotContainsString('dashed', $pdfSvg);

        // Verify resolveFlowSymbol maps any dashed keywords safely to regular solid line
        $this->assertEquals('│ Garis Alur (Lanjutan)', \App\Http\Controllers\Qcpc\QcpcExportController::resolveFlowSymbol('', '', 'Garis Putus-putus'));
        $this->assertEquals('│ Garis Alur (Lanjutan)', \App\Http\Controllers\Qcpc\QcpcExportController::resolveFlowSymbol('', '', 'dashed line'));
        $this->assertEquals('│ Garis Alur (Lanjutan)', \App\Http\Controllers\Qcpc\QcpcExportController::resolveFlowSymbol('', '', '┆'));
        $this->assertEquals('│ Garis Alur (Lanjutan)', \App\Http\Controllers\Qcpc\QcpcExportController::resolveFlowSymbol('dash', '', ''));
    }
}
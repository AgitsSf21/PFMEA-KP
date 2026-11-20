<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PfmeaExcelHeaderDetectionTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Helper to create a CSV file simulating Juoku/AIAG PFMEA spreadsheet format
     * with top metadata header (kop) on rows 0-4 and 2-tier table header on row 5-6.
     */
    protected function createJuokuPfmeaCsv(): UploadedFile
    {
        $rows = [
            // Row 0: Company & Subject & PFMEA ID
            ['Company Name: PT Juoku Technology Indonesia', '', '', 'Subject: Headlamp Assembly Process', '', '', 'PFMEA ID Number: PFMEA-2026-001', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 1: Plant & Start Date & Responsibility
            ['Plant Location: Plant 1 Karawang', '', '', 'PFMEA Start Date: 2026-01-15', '', '', 'Process Responsibility: Production ME', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 2: Customer & Rev Date & Confidentiality
            ['Customer Name: PT Astra Daihatsu Motor', '', '', 'PFMEA Revision Date: 2026-03-01', '', '', 'Confidentiality Level: Confidential', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 3: Model & Cross Functional & Revision
            ['Model Year: D26A (2026)', '', '', 'Cross-Functional Team: QA, ME, PE, Production', '', '', 'Revision: Rev. 01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 4: Spacer
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 5: Table Header Tier 1
            ['Continuous Improvement', 'Structure Analysis (Step 2)', '', '', 'Function Analysis (Step 3)', '', '', 'Failure Analysis (Step 4)', '', '', 'Risk Analysis (Step 5)', '', '', '', '', '', '', '', 'Optimization (Step 6)', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 6: Table Header Tier 2 (31 columns)
            [
                'History / Change Authorization',
                'Process Item', 'Process Step', 'Process Work Element',
                'Function of Process', 'Function of Product', 'Function of Work Element',
                'Failure Mode', 'Failure Effects', 'Severity',
                'Failure Cause', 'Current Prevention Control', 'Occurrence', 'Current Detection Control', 'Detection', 'PFMEA AP', 'Special Char', 'Rank',
                'Prevention Action', 'Detection Action', 'Responsible Person', 'Target Completion Date', 'Status', 'Action Taken', 'Completion Date', 'New S', 'New O', 'New D', 'Special Char Product', 'PFMEA AP Optimization', 'Remarks'
            ],
            // Row 7: Data Row 1
            [
                'ECO-2026-001',
                'Housing Sub-Assy', 'Ultrasonic Welding', 'Operator sets lamp in jig',
                'Join housing & lens', 'Waterproof sealing IP67', 'Clamp parts firmly',
                'Incomplete weld seam', 'Water leak into lamp assembly', '8',
                'Horn pressure too low', 'Daily pressure gauge inspection', '3', 'Visual inspection & pressure leak test', '3', 'M', 'S', 'A',
                'Install digital pressure sensor with auto-cutoff', 'Add 100% helium leak test station', 'Bambang S (ME)', '2026-04-15', 'Open', 'Sensor ordered', '', '8', '2', '2', '', 'L', 'Monitoring after sensor installation'
            ],
            // Row 8: Data Row 2
            [
                'ECO-2026-002',
                'Lens Priming', 'Primer Spraying', 'Robotic primer application',
                'Ensure adhesive bonding', 'Optical transparency & bond strength', 'Maintain nozzle distance 150mm',
                'Uneven primer thickness', 'Adhesive peel off in durability test', '7',
                'Nozzle clogging from dried primer', 'Automated solvent purge every shift', '4', 'Dry film thickness gauge measurement', '3', 'M', '', 'B',
                'Upgrade to heated nozzle with viscosity controller', 'Automated laser inspection gauge', 'Dewi Lestari (QA)', '2026-05-01', 'In Progress', 'Trial on line 2', '', '7', '2', '2', '', 'L', 'Target Cpk > 1.67'
            ],
        ];

        $tempPath = tempnam(sys_get_temp_dir(), 'pfmea_juoku_') . '.csv';
        $fp = fopen($tempPath, 'w');
        fputs($fp, "\xEF\xBB\xBF");
        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        return new UploadedFile($tempPath, 'pfmea_juoku_sample.csv', 'text/csv', null, true);
    }

    /** @test */
    public function it_accurately_detects_table_header_ignoring_kop_and_extracts_pfmea_metadata()
    {
        $user = User::first() ?? User::create([
            'username'    => 'tester.pfmea',
            'name'        => 'PFMEA Tester',
            'email'       => 'tester.pfmea@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $file = $this->createJuokuPfmeaCsv();

        $response = $this->actingAs($user)
            ->postJson(route('pfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $json = $response->json();

        // 1. Verify Metadata Extraction from KOP
        $this->assertArrayHasKey('header', $json);
        $header = $json['header'];

        $this->assertEquals('PT Juoku Technology Indonesia', $header['company_name']);
        $this->assertEquals('Plant 1 Karawang', $header['plant_location']);
        $this->assertEquals('PT Astra Daihatsu Motor', $header['customer_name']);
        $this->assertEquals('D26A (2026)', $header['model_year']);
        $this->assertEquals('Headlamp Assembly Process', $header['subject']);
        $this->assertEquals('2026-01-15', $header['pfmea_start']);
        $this->assertEquals('2026-03-01', $header['pfmea_revision']);
        $this->assertEquals('Rev. 01', $header['revision']);
        $this->assertEquals('QA, ME, PE, Production', $header['cross_functional']);
        $this->assertEquals('PFMEA-2026-001', $header['pfmea_number']);
        $this->assertEquals('Production ME', $header['process_responsibility']);
        $this->assertEquals('Confidential', $header['confidentiality_level']);

        // 2. Verify Table Data Rows
        $this->assertArrayHasKey('data', $json);
        $data = $json['data'];
        $this->assertCount(2, $data);

        // Row 1 checks
        $row1 = $data[0];
        $this->assertEquals('ECO-2026-001', $row1['history_change']);
        $this->assertEquals('Housing Sub-Assy', $row1['process_item']);
        $this->assertEquals('Ultrasonic Welding', $row1['process_step']);
        $this->assertEquals('Operator sets lamp in jig', $row1['process_work']);
        $this->assertEquals('Join housing & lens', $row1['function_of_process']);
        $this->assertEquals('Waterproof sealing IP67', $row1['function_of_product']);
        $this->assertEquals('Clamp parts firmly', $row1['function_of_work']);
        $this->assertEquals('Incomplete weld seam', $row1['failure_mode']);
        $this->assertEquals('Water leak into lamp assembly', $row1['failure_effect']);
        $this->assertEquals(8, $row1['severity']);
        $this->assertEquals('Horn pressure too low', $row1['failure_cause']);
        $this->assertEquals('Daily pressure gauge inspection', $row1['current_prevention']);
        $this->assertEquals(3, $row1['occurrence']);
        $this->assertEquals('Visual inspection & pressure leak test', $row1['current_detection']);
        $this->assertEquals(3, $row1['detection']);
        $this->assertEquals('M', $row1['pfmea_ap']);
        $this->assertEquals('S', $row1['special_characteristics']);
        $this->assertEquals('A', $row1['pfmea_rank']);
        $this->assertEquals('Install digital pressure sensor with auto-cutoff', $row1['prevention_action']);
        $this->assertEquals('Add 100% helium leak test station', $row1['detection_action']);
        $this->assertEquals('Bambang S (ME)', $row1['responsible_person']);
        $this->assertEquals('2026-04-15', $row1['target_completion']);
        $this->assertEquals('Open', $row1['status']);
        $this->assertEquals('Sensor ordered', $row1['action_taken']);
        $this->assertEquals(8, $row1['new_severity']);
        $this->assertEquals(2, $row1['new_occurrence']);
        $this->assertEquals(2, $row1['new_detection']);
        $this->assertEquals('L', $row1['pfmea_ap_optimization']);
        $this->assertEquals('Monitoring after sensor installation', $row1['remark']);

        // Row 2 checks
        $row2 = $data[1];
        $this->assertEquals('ECO-2026-002', $row2['history_change']);
        $this->assertEquals('Lens Priming', $row2['process_item']);
        $this->assertEquals('Uneven primer thickness', $row2['failure_mode']);
        $this->assertEquals(7, $row2['severity']);
        $this->assertEquals(4, $row2['occurrence']);
        $this->assertEquals(3, $row2['detection']);
    }

    /** @test */
    public function it_extracts_metadata_when_labels_and_values_are_in_adjacent_columns()
    {
        $user = User::first() ?? User::create([
            'username'    => 'tester.pfmea2',
            'name'        => 'PFMEA Tester 2',
            'email'       => 'tester2@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $rows = [
            ['Company Name', 'PT Juoku Tech Ind'],
            ['Plant Location', 'Karawang West Java'],
            ['Customer Name', 'Toyota Astra Motor'],
            ['Model Year', 'Yaris Cross 2026'],
            ['Subject', 'Rear Lamp Sealing'],
            ['PFMEA Start Date', '2026-02-01'],
            ['Revision', 'Rev. 02'],
            ['PFMEA Number', 'PFMEA-YARIS-002'],
            ['Process Responsibility', 'Process Engineer Dept'],
            ['Confidentiality', 'Strictly Confidential'],
            ['', ''],
            ['Process Item', 'Process Step', 'Failure Mode', 'Failure Effect', 'Severity', 'Failure Cause', 'Occurrence', 'Current Prevention', 'Current Detection', 'Detection'],
            ['Housing Molding', 'Injection', 'Sink Mark', 'Aesthetic flaw', '6', 'Holding pressure low', '3', 'Cavity pressure monitoring', 'Visual inspection', '2'],
        ];

        $tempPath = tempnam(sys_get_temp_dir(), 'pfmea_adj_') . '.csv';
        $fp = fopen($tempPath, 'w');
        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        $file = new UploadedFile($tempPath, 'pfmea_adj.csv', 'text/csv', null, true);

        $response = $this->actingAs($user)
            ->postJson(route('pfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertEquals('PT Juoku Tech Ind', $json['header']['company_name']);
        $this->assertEquals('Karawang West Java', $json['header']['plant_location']);
        $this->assertEquals('Toyota Astra Motor', $json['header']['customer_name']);
        $this->assertEquals('Yaris Cross 2026', $json['header']['model_year']);
        $this->assertEquals('Rear Lamp Sealing', $json['header']['subject']);
        $this->assertEquals('2026-02-01', $json['header']['pfmea_start']);
        $this->assertEquals('Rev. 02', $json['header']['revision']);
        $this->assertEquals('PFMEA-YARIS-002', $json['header']['pfmea_number']);
        $this->assertEquals('Process Engineer Dept', $json['header']['process_responsibility']);
        $this->assertEquals('Strictly Confidential', $json['header']['confidentiality_level']);

        $this->assertCount(1, $json['data']);
        $this->assertEquals('Housing Molding', $json['data'][0]['process_item']);
        $this->assertEquals('Sink Mark', $json['data'][0]['failure_mode']);
        $this->assertEquals(6, $json['data'][0]['severity']);
        $this->assertEquals(3, $json['data'][0]['occurrence']);
        $this->assertEquals(2, $json['data'][0]['detection']);
    }

    /** @test */
    public function it_successfully_parses_the_generated_valid_juoku_pfmea_standard_template()
    {
        $user = User::first() ?? User::create([
            'username'    => 'tester.pfmea3',
            'name'        => 'PFMEA Tester 3',
            'email'       => 'tester3@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $filePath = public_path('samples/Template_PFMEA_Juoku_Standard.xlsx');
        $this->assertFileExists($filePath);

        $file = new UploadedFile($filePath, 'Template_PFMEA_Juoku_Standard.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $response = $this->actingAs($user)
            ->postJson(route('pfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertTrue($json['success']);
        $this->assertNotEmpty($json['header']['company_name']);
        $this->assertNotEmpty($json['header']['customer_name']);
        if (isset($json['header']['pfmea_number'])) {
            $this->assertNotEmpty($json['header']['pfmea_number']);
        }
        if (isset($json['header']['revision'])) {
            $this->assertNotEmpty($json['header']['revision']);
        }

        // Check sample rows parsed
        $this->assertGreaterThanOrEqual(1, count($json['data']));
        $this->assertNotEmpty($json['data'][0]['process_item']);
        $this->assertNotEmpty($json['data'][0]['failure_mode']);
    }

    /** @test */
    public function it_rejects_oversized_excel_file_exceeding_15mb()
    {
        $user = User::first() ?? User::create([
            'username'    => 'tester.pfmea4',
            'name'        => 'PFMEA Tester 4',
            'email'       => 'tester4@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $file = UploadedFile::fake()->create('contoh_pfmea_kebesaran_oversized.xlsx', 15365);

        $response = $this->actingAs($user)
            ->postJson(route('pfmea.import_excel'), [
                'file' => $file,
            ]);

        // Laravel file validator `max:15360` fails with 422
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file']);
    }

    /** @test */
    public function it_downloads_valid_pfmea_template_file()
    {
        $user = User::first() ?? User::create([
            'username'    => 'tester.pfmea5',
            'name'        => 'PFMEA Tester 5',
            'email'       => 'tester5@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $response = $this->actingAs($user)
            ->get(route('pfmea.template_excel'));

        $response->assertStatus(200);
        $this->assertTrue($response->headers->has('content-disposition'));
        $this->assertStringContainsString('Template_PFMEA_Juoku_Standard.xlsx', $response->headers->get('content-disposition'));
    }

    /** @test */
    public function it_parses_indonesian_dates_and_handles_typos_in_metadata()
    {
        $rawSheet = [
            ['Company Name: PT. Astra Juoku Indonesia', '', '', 'PFMEA Start Date:', '01 Maret 2023', '', 'PFMEA ID Number:', 'AJI / PFMEA / 5H45-STSL/PE/6'],
            ['Plant Location: Karawang', '', '', 'PFMEA Rvision Date:', '09 Februari 2024', '', 'Process Responsibility:', 'Dedi Sukma'],
            ['Customer Name: PT. Penstone Indonesia', '', '', 'Cross Functional Team:', 'Produksi, PPIC, Quality', '', 'Confidentiality Level:', 'Public'],
            ['Model Year: 2023 / 5H45', '', '', '', '', '', '', ''],
            ['Subject: Lamp Assy Side Turn Signal', '', '', '', '', '', '', ''],
            ['Prevention Action', 'Detection Action', '', '', '', '', '', ''],
        ];

        $meta = \App\Http\Controllers\Pfmea\PfmeaController::extractHeaderMetadata($rawSheet);

        $this->assertEquals('2023-03-01', $meta['pfmea_start']);
        $this->assertEquals('2024-02-09', $meta['pfmea_revision']);
        $this->assertEquals('AJI / PFMEA / 5H45-STSL/PE/6', $meta['pfmea_number']);
        $this->assertEquals('PT. Astra Juoku Indonesia', $meta['company_name']);
        // Prevention Action should NOT be mistaken for Revision
        $this->assertArrayNotHasKey('revision', $meta);
    }
}

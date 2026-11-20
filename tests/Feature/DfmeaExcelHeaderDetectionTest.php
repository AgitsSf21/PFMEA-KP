<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DfmeaExcelHeaderDetectionTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Helper to create a CSV file simulating Juoku/AIAG DFMEA spreadsheet format
     * with top metadata header (kop) on rows 1-6 and table header on row 7-8.
     */
    protected function createJuokuDfmeaCsv(): UploadedFile
    {
        $rows = [
            // Row 0: Title
            ['POTENTIAL FAILURE MODE AND EFFECTS ANALYSIS', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 1: System info
            ['System: Rear Combination Lamp', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 2: Customer & Model
            ['Customer 客戶： DMC/ADM', '', '', 'Model 車型： D26A', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 3: Part Name & Part No (contains "Part" which previously triggered false positive header detection)
            ['Part Name 品名： 後燈 (RCL)', '', '', 'Part No. 品號： 11-AT11/12-B0-AM', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 4: Design Responsibility
            ['Prepared By 編制者： 蘇信源', '', '', 'Design Responsibility 設計責任： Engineering Dept', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 5: FMEA Date & Revision
            ['FMEA Date 編制日期： 2019-12-19', '', '', 'Rev 版次： A', '', '', 'Rev. Date 修訂日期： 2020-03-01', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 6: Empty spacer row
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            // Row 7: Real Table Column Headers (English)
            ['Rev', 'Part / Item Function', 'Requirement', 'Potential Failure Mode', 'Potential Effect of Failure', 'Sev', 'Class', 'Potential Cause', 'Occ', 'Current Prevention', 'Current Detection', 'Det', 'Recommend Action', 'Responsibility', 'Target Date', 'Action Taken', "O'", "D'", 'Approval Status'],
            // Row 8: Real Table Sub-headers (Traditional Chinese)
            ['版次', '部品 / 功能', '要求', '不良模式', '影響', '嚴重度', '等級', '原因', '發生率', '預防管制', '偵測管制', '難檢度', '建議措施', '責任者', '目標完成日', '已採取措施', '發生率', '難檢度', '審核'],
            // Row 9: Data Row 1
            ['A', 'Lens Cover', 'Weather resistance', 'Cracking due to UV', 'Water leakage into lamp', '8', 'Critical', 'Material UV degradation', '3', 'Add UV stabilizer', 'Accelerated weathering test', '4', 'Increase UV stabilizer concentration', 'Ridwan', '2020-05-01', 'UV absorber adjusted to 1.5%', '2', '2', 'Approved'],
            // Row 10: Data Row 2
            ['A', 'Housing Base', 'Impact resistance', 'Breakage on drop', 'Internal components exposed', '7', 'Major', 'Thin wall thickness in corner', '4', 'Rib reinforcement design', 'Drop test simulation', '3', 'Add 1.2mm ribs on corner stress points', 'Yohanes', '2020-06-01', 'Mold modification completed', '2', '2', 'Approved'],
        ];

        $tempPath = tempnam(sys_get_temp_dir(), 'dfmea_juoku_') . '.csv';
        $fp = fopen($tempPath, 'w');
        // Add BOM for UTF-8 compatibility
        fputs($fp, "\xEF\xBB\xBF");
        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        return new UploadedFile($tempPath, 'dfmea_juoku_sample.csv', 'text/csv', null, true);
    }

    /** @test */
    public function it_accurately_detects_table_header_ignoring_kop_and_extracts_metadata()
    {
        $user = User::first() ?? User::create([
            'username'    => 'ridwan.m',
            'name'        => 'Muhammad Ridwan',
            'email'       => 'ridwan@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $file = $this->createJuokuDfmeaCsv();

        $response = $this->actingAs($user)
            ->postJson(route('dfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $json = $response->json();

        // 1. Verify Metadata Extraction from Kop (Rows 0-5)
        $this->assertArrayHasKey('header_info', $json);
        $headerInfo = $json['header_info'];

        $this->assertEquals('DMC/ADM', $headerInfo['customer_name'] ?? null);
        $this->assertEquals('D26A', $headerInfo['model'] ?? null);
        $this->assertEquals('後燈 (RCL)', $headerInfo['part_name'] ?? null);
        $this->assertEquals('11-AT11/12-B0-AM', $headerInfo['part_number'] ?? null);
        $this->assertEquals('A', $headerInfo['revision'] ?? null);
        $this->assertEquals('2019-12-19', $headerInfo['publish_date'] ?? null);
        $this->assertEquals('蘇信源', $headerInfo['responsible_engineer'] ?? null);

        // 2. Verify Table Header Detection & Data Rows (Rows 9-10)
        $this->assertArrayHasKey('data', $json);
        $data = $json['data'];
        $this->assertCount(2, $data);

        // Row 1 Assertions
        $row1 = $data[0];
        $this->assertEquals('A', $row1['revision']);
        $this->assertEquals('Lens Cover', $row1['item_function']);
        $this->assertEquals('Weather resistance', $row1['requirement']);
        $this->assertEquals('Cracking due to UV', $row1['failure_mode']);
        $this->assertEquals('Water leakage into lamp', $row1['potential_effect']);
        $this->assertEquals(8, $row1['severity']);
        $this->assertEquals('Critical', $row1['classification']);
        $this->assertEquals('Material UV degradation', $row1['potential_cause']);
        $this->assertEquals(3, $row1['occurrence']);
        $this->assertEquals('Add UV stabilizer', $row1['current_prevention']);
        $this->assertEquals('Accelerated weathering test', $row1['current_detection']);
        $this->assertEquals(4, $row1['detection']);
        $this->assertEquals(24, $row1['so_val']); // 8 * 3
        $this->assertEquals(96, $row1['rpn_val']); // 8 * 3 * 4
        $this->assertEquals('Increase UV stabilizer concentration', $row1['recommended_action']);
        $this->assertEquals('Ridwan', $row1['responsibility']);
        $this->assertEquals('2020-05-01', $row1['target_date']);
        $this->assertEquals('UV absorber adjusted to 1.5%', $row1['action_taken']);
        $this->assertEquals(2, $row1['occurrence_after']);
        $this->assertEquals(2, $row1['detection_after']);
        $this->assertEquals(16, $row1['so_after_val']); // 8 * 2
        $this->assertEquals(32, $row1['rpn_after_val']); // 8 * 2 * 2
        $this->assertEquals('Approved', $row1['approval_status']);

        // Row 2 Assertions
        $row2 = $data[1];
        $this->assertEquals('A', $row2['revision']);
        $this->assertEquals('Housing Base', $row2['item_function']);
        $this->assertEquals('Impact resistance', $row2['requirement']);
        $this->assertEquals('Breakage on drop', $row2['failure_mode']);
        $this->assertEquals(7, $row2['severity']);
        $this->assertEquals(4, $row2['occurrence']);
        $this->assertEquals(3, $row2['detection']);
        $this->assertEquals(28, $row2['so_val']); // 7 * 4
        $this->assertEquals(84, $row2['rpn_val']); // 7 * 4 * 3
        $this->assertEquals('Add 1.2mm ribs on corner stress points', $row2['recommended_action']);
        $this->assertEquals('Yohanes', $row2['responsibility']);
        $this->assertEquals('2020-06-01', $row2['target_date']);
        $this->assertEquals('Mold modification completed', $row2['action_taken']);
    }

    /** @test */
    public function it_extracts_metadata_when_labels_and_values_are_in_adjacent_columns()
    {
        $user = User::first() ?? User::create([
            'username'    => 'andreas.a',
            'name'        => 'Andreas Adhi Purnawan',
            'email'       => 'andreas@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        // Labels in col 0, Values in col 1
        $rows = [
            ['Customer 客戶', 'ADM / TOYOTA'],
            ['Model 車型', 'D55L / D74A'],
            ['Part Name 品名', 'Headlamp RH'],
            ['Part No. 品號', '11-B123-00-1A'],
            ['Rev 版次', 'Rev. 02'],
            ['FMEA Date 編制日期', '2021-08-15'],
            ['Prepared By 編制者', 'Andreas Adhi'],
            ['', ''],
            ['Item Function', 'Requirement', 'Failure Mode', 'Potential Effect', 'Severity', 'Cause', 'Occurrence', 'Prevention', 'Detection', 'Detection Score'],
            ['Housing', 'Sealing', 'Water Leak', 'Short circuit', '9', 'Gasket deformed', '2', 'Poka-yoke jig', 'Air leak tester', '3'],
        ];

        $tempPath = tempnam(sys_get_temp_dir(), 'dfmea_adj_') . '.csv';
        $fp = fopen($tempPath, 'w');
        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        $file = new UploadedFile($tempPath, 'dfmea_adj.csv', 'text/csv', null, true);

        $response = $this->actingAs($user)
            ->postJson(route('dfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertEquals('ADM / TOYOTA', $json['header_info']['customer_name'] ?? null);
        $this->assertEquals('D55L / D74A', $json['header_info']['model'] ?? null);
        $this->assertEquals('Headlamp RH', $json['header_info']['part_name'] ?? null);
        $this->assertEquals('11-B123-00-1A', $json['header_info']['part_number'] ?? null);
        $this->assertEquals('Rev. 02', $json['header_info']['revision'] ?? null);
        $this->assertEquals('2021-08-15', $json['header_info']['publish_date'] ?? null);
        $this->assertEquals('Andreas Adhi', $json['header_info']['responsible_engineer'] ?? null);

        $this->assertCount(1, $json['data']);
        $this->assertEquals('Housing', $json['data'][0]['item_function']);
        $this->assertEquals('Water Leak', $json['data'][0]['failure_mode']);
        $this->assertEquals(9, $json['data'][0]['severity']);
        $this->assertEquals(2, $json['data'][0]['occurrence']);
        $this->assertEquals(3, $json['data'][0]['detection']);
        $this->assertEquals(18, $json['data'][0]['so_val']);
        $this->assertEquals(54, $json['data'][0]['rpn_val']);
    }

    /** @test */
    public function it_successfully_parses_the_generated_valid_juoku_sample_excel()
    {
        $user = User::first() ?? User::create([
            'username'    => 'ridwan.m',
            'name'        => 'Muhammad Ridwan',
            'email'       => 'ridwan@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $filePath = base_path('tests/Fixtures/contoh_dfmea_juoku_valid.xlsx');
        if (!file_exists($filePath)) {
            $filePath = public_path('samples/contoh_dfmea_juoku_valid.xlsx');
        }
        $file = new UploadedFile($filePath, 'contoh_dfmea_juoku_valid.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $response = $this->actingAs($user)
            ->postJson(route('dfmea.import_excel'), [
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertTrue($json['success']);
        $this->assertEquals('DMC/ADM', $json['header_info']['customer_name'] ?? null);
        $this->assertEquals('D26A', $json['header_info']['model'] ?? null);
        $this->assertEquals('後燈 (RCL)', $json['header_info']['part_name'] ?? null);
        $this->assertEquals('11-AT11/12-B0-AM', $json['header_info']['part_number'] ?? null);
        $this->assertEquals('A', $json['header_info']['revision'] ?? null);
        $this->assertEquals('2019-12-19', $json['header_info']['publish_date'] ?? null);
        $this->assertEquals('蘇信源', $json['header_info']['responsible_engineer'] ?? null);

        // Verify all 27 rows from PDF
        $this->assertCount(27, $json['data']);
        $this->assertEquals('Fog in Lamp can not dissipate', $json['data'][0]['failure_mode']);
        $this->assertEquals('Photometric', $json['data'][9]['failure_mode']);
        $this->assertEquals('Lighting function is disabled', $json['data'][26]['failure_mode']);
    }

    /** @test */
    public function it_rejects_oversized_excel_file_exceeding_15mb()
    {
        $user = User::first() ?? User::create([
            'username'    => 'ridwan.m',
            'name'        => 'Muhammad Ridwan',
            'email'       => 'ridwan@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $file = UploadedFile::fake()->create('contoh_dfmea_kebesaran_oversized.xlsx', 15365);

        $response = $this->actingAs($user)
            ->postJson(route('dfmea.import_excel'), [
                'file' => $file,
            ]);

        // Laravel file validator `max:15360` fails with 422
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file']);
    }

    /** @test */
    public function it_downloads_valid_sample_template_file()
    {
        $user = User::first() ?? User::create([
            'username'    => 'ridwan.m',
            'name'        => 'Muhammad Ridwan',
            'email'       => 'ridwan@astra-juoku.com',
            'password'    => bcrypt('password'),
            'position_id' => 3,
            'dept_id'     => 3,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dfmea.template_excel'));

        $response->assertStatus(200);
        $this->assertTrue($response->headers->has('content-disposition'));
        $this->assertStringContainsString('Template_DFMEA_Juoku_Standard.xlsx', $response->headers->get('content-disposition'));
    }
}


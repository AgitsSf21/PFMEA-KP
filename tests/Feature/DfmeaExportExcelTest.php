<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class DfmeaExportExcelTest extends TestCase
{
    use DatabaseTransactions;

    protected function getTestUser(): User
    {
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name'     => 'Test Engineer',
                'username' => 'ridwan.m',
                'email'    => 'ridwan.test@example.com',
                'password' => bcrypt('password123'),
            ]);
        }
        return $user;
    }

    /** @test */
    public function it_exports_dfmea_document_to_valid_excel_spreadsheet()
    {
        $user = $this->getTestUser();

        // 1. Setup Document Header
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/TEST-EXPORT',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit Assembly',
            'part_number'          => '81110-BZ999',
            'model'                => 'D60B All New Xenia',
            'responsible_engineer' => 'Ridwan M',
            'publish_date'         => '2026-09-15',
            'revision'             => '01',
            'status'               => 'approved',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
            'is_completed'         => true,
        ]);

        // 2. Setup Document Details
        $detail = DfmeaDetail::create([
            'dfmea_header_id'    => $doc->id,
            'revision'           => 'Rev. 01',
            'item_function'      => 'Headlamp Lens Cover / Housing',
            'requirement'        => 'Waterproof & High Impact Resistant',
            'failure_mode'       => 'Water leakage through seal edge',
            'potential_effect'   => 'Electrical short and foggy illumination',
            'severity'           => 7,
            'classification'     => 'Critical',
            'potential_cause'    => 'Inadequate hot-melt glue dispensing',
            'occurrence'         => 3,
            'current_prevention' => 'Automated dispensing robot SOP',
            'current_detection'  => 'Pressure decay leak test 100%',
            'detection'          => 2,
            'rpn'                => 42,
            'recommended_action' => 'Increase adhesive bead diameter to 4mm',
            'responsibility'     => 'M. Ridwan',
            'target_date'        => '2026-10-01',
            'action_taken'       => 'Nozzle modified and test validated',
            'severity_after'     => 7,
            'occurrence_after'   => 1,
            'detection_after'    => 2,
            'rpn_after'          => 14,
        ]);

        // 3. Request Export
        $response = $this->actingAs($user)->get(route('dfmea.export_excel', $doc->id));

        // 4. Assert HTTP Response
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $disposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('.xlsx', $disposition);
        $this->assertStringContainsString('DFMEA_2026_TEST-EXPORT', $disposition);

        // 5. Assert Spreadsheet Binary Content
        $content = $response->streamedContent();
        $this->assertNotEmpty($content);

        $tempFile = tempnam(sys_get_temp_dir(), 'export_test_') . '.xlsx';
        file_put_contents($tempFile, $content);

        try {
            $spreadsheet = IOFactory::load($tempFile);
            $sheet = $spreadsheet->getActiveSheet();

            // Check Kop metadata
            $this->assertStringContainsString('POTENTIAL FAILURE MODE AND EFFECTS ANALYSIS', (string)$sheet->getCell('A1')->getValue());
            $this->assertStringContainsString('DFMEA/2026/TEST-EXPORT', (string)$sheet->getCell('O1')->getValue());
            $this->assertStringContainsString('PT Astra Daihatsu Motor', (string)$sheet->getCell('A2')->getValue());
            $this->assertStringContainsString('D60B All New Xenia', (string)$sheet->getCell('E2')->getValue());
            $this->assertStringContainsString('Headlamp Unit Assembly', (string)$sheet->getCell('H2')->getValue());
            $this->assertStringContainsString('81110-BZ999', (string)$sheet->getCell('M2')->getValue());
            $this->assertStringContainsString('Ridwan M', (string)$sheet->getCell('A3')->getValue());

            // Check Header rows
            $this->assertEquals('No', $sheet->getCell('A6')->getValue());
            $this->assertEquals('Part No. / Name / Function', $sheet->getCell('B6')->getValue());
            $this->assertEquals('S x O', $sheet->getCell('M6')->getValue());
            $this->assertEquals('RPN', $sheet->getCell('N6')->getValue());
            $this->assertEquals('RPN', $sheet->getCell('U6')->getValue());
            $this->assertEquals('項次', $sheet->getCell('A7')->getValue());
            $this->assertEquals('部品 / 件號 / 名稱 / 功能', $sheet->getCell('B7')->getValue());
            $this->assertEquals('嚴重度x發生率', $sheet->getCell('M7')->getValue());
            $this->assertEquals('風險優先數', $sheet->getCell('N7')->getValue());
            $this->assertEquals('措施風險優先數', $sheet->getCell('U7')->getValue());

            // Check Row 8 data
            $this->assertEquals(1, (int)$sheet->getCell('A8')->getValue());
            $this->assertEquals('Headlamp Lens Cover / Housing', $sheet->getCell('B8')->getValue());
            $this->assertEquals('Water leakage through seal edge', $sheet->getCell('D8')->getValue());
            $this->assertEquals(7, (int)$sheet->getCell('F8')->getValue());
            $this->assertEquals(3, (int)$sheet->getCell('I8')->getValue());
            $this->assertEquals(2, (int)$sheet->getCell('L8')->getValue());
            $this->assertEquals(21, (int)$sheet->getCell('M8')->getValue());
            $this->assertEquals(42, (int)$sheet->getCell('N8')->getValue());
            $this->assertStringContainsString('M. Ridwan', (string)$sheet->getCell('P8')->getValue());
            $this->assertEquals(1, (int)$sheet->getCell('R8')->getValue());
            $this->assertEquals(2, (int)$sheet->getCell('S8')->getValue());
            $this->assertEquals(7, (int)$sheet->getCell('T8')->getValue());
            $this->assertEquals(14, (int)$sheet->getCell('U8')->getValue());
        } finally {
            if (file_exists($tempFile)) {
                @unlink($tempFile);
            }
        }
    }

    /** @test */
    public function it_exports_empty_dfmea_document_gracefully()
    {
        $user = $this->getTestUser();

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/EMPTY-DOC',
            'customer_name'        => 'PT Toyota Motor',
            'part_name'            => 'Rear Fog Lamp',
            'part_number'          => '81220-BZ100',
            'model'                => 'D26A',
            'responsible_engineer' => 'Yohanes Y',
            'publish_date'         => '2026-09-15',
            'revision'             => 'No Rev',
            'status'               => 'draft',
            'approval_status'      => 'pending',
            'created_by'           => $user->id,
            'is_completed'         => false,
        ]);

        $response = $this->actingAs($user)->get(route('dfmea.export_excel', $doc->id));
        $response->assertStatus(200);

        $content = $response->streamedContent();
        $this->assertNotEmpty($content);
    }

    /** @test */
    public function it_can_roundtrip_exported_excel_back_into_import_excel()
    {
        $user = $this->getTestUser();

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/ROUNDTRIP',
            'customer_name'        => 'PT Honda Prospect Motor',
            'part_name'            => 'Foglamp Bezel Housing',
            'part_number'          => '71103-TG1-T00',
            'model'                => '2SJ Brio RS',
            'responsible_engineer' => 'Ridwan M',
            'publish_date'         => '2026-09-15',
            'revision'             => '02',
            'status'               => 'approved',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
            'is_completed'         => true,
        ]);

        DfmeaDetail::create([
            'dfmea_header_id'    => $doc->id,
            'revision'           => 'Rev. 02',
            'item_function'      => 'Bezel Clip Snapping',
            'requirement'        => 'Insertion force 15-25N',
            'failure_mode'       => 'Clip loose or broken upon assembly',
            'potential_effect'   => 'Bumper loose fitment and rattle noise',
            'severity'           => 6,
            'classification'     => 'Significant',
            'potential_cause'    => 'Insufficient draft angle on undercut mold',
            'occurrence'         => 4,
            'current_prevention' => 'Design guidelines for snap-fit joints',
            'current_detection'  => 'Snap engagement push-pull force check',
            'detection'          => 3,
            'rpn'                => 72,
            'recommended_action' => 'Increase draft angle to 2.5 deg',
            'responsibility'     => 'Andreas A',
            'target_date'        => '2026-10-15',
            'action_taken'       => 'Tooling modified to 2.5 deg draft',
            'severity_after'     => 6,
            'occurrence_after'   => 2,
            'detection_after'    => 2,
            'rpn_after'          => 24,
        ]);

        // 1. Export the document
        $exportResponse = $this->actingAs($user)->get(route('dfmea.export_excel', $doc->id));
        $exportResponse->assertStatus(200);
        $content = $exportResponse->streamedContent();

        // 2. Save exported content to a temporary file
        $tempPath = tempnam(sys_get_temp_dir(), 'roundtrip_') . '.xlsx';
        file_put_contents($tempPath, $content);

        try {
            $uploadedFile = new \Illuminate\Http\UploadedFile(
                $tempPath,
                'Exported_DFMEA.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            // 3. Post to import-excel endpoint
            $importResponse = $this->actingAs($user)->postJson(route('dfmea.import_excel'), [
                'file' => $uploadedFile,
            ]);

            $importResponse->assertStatus(200);
            $importResponse->assertJson(['success' => true]);

            $data = $importResponse->json('data');
            $this->assertNotEmpty($data);
            $this->assertCount(1, $data);

            $firstRow = $data[0];
            $this->assertEquals('Bezel Clip Snapping', $firstRow['item_function']);
            $this->assertEquals('Insertion force 15-25N', $firstRow['requirement']);
            $this->assertEquals('Clip loose or broken upon assembly', $firstRow['failure_mode']);
            $this->assertEquals(6, $firstRow['severity']);
            $this->assertEquals(4, $firstRow['occurrence']);
            $this->assertEquals(3, $firstRow['detection']);
            $this->assertEquals(24, $firstRow['so_val']); // 6 * 4
            $this->assertEquals(72, $firstRow['rpn_val']); // 6 * 4 * 3

            // Check metadata extraction from Kop
            $headerInfo = $importResponse->json('header_info');
            $this->assertEquals('PT Honda Prospect Motor', $headerInfo['customer_name'] ?? '');
            $this->assertEquals('Foglamp Bezel Housing', $headerInfo['part_name'] ?? '');
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }
}

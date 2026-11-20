<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use App\Models\QcpcRevisionHistory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class QcpcExportExcelAndPdfTest extends TestCase
{
    use DatabaseTransactions;

    protected function getTestUser(): User
    {
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name'     => 'Test Engineer',
                'username' => 'test.engineer',
                'email'    => 'test.engineer@example.com',
                'password' => bcrypt('password123'),
            ]);
        }
        return $user;
    }

    protected function createSampleQcpc(User $user): QcpcHeader
    {
        $doc = QcpcHeader::create([
            'document_number'      => 'QCPC/2026/TEST-EXP-01',
            'publish_date'         => '2026-09-16',
            'page'                 => '1 of 1',
            'customer_name'        => 'PT Astra Daihatsu Motor',
            'part_name'            => 'Headlamp Unit D26A',
            'part_number'          => '81110-BZ120',
            'model'                => 'D26A',
            'line'                 => 'Line 1 Final Assembly',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'new',
            'revision_description' => 'Original Release Test Export',
            'status'               => 'Approved',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
            'is_completed'         => true,
        ]);

        QcpcDetail::create([
            'qcpc_header_id'      => $doc->id,
            'process_flow'        => 'OP 10',
            'process_name'        => 'Housing Ultrasonic Welding',
            'rank'                => 'A',
            'best_condition'      => 'Standard Ultrasonic Energy 1200J',
            'source'              => 'PFMEA: PFMEA/2026/001',
            'failure_mode'        => 'Incomplete weld seam',
            'facility'            => 'Plant 1 Karawang',
            'equipment'           => 'Ultrasonic Welder Machine #02',
            'parameter_check'     => 'Amplitude & Weld Depth',
            'standard'            => 'Depth 1.2 +- 0.1 mm',
            'tools'               => 'Digital Dial Gauge',
            'method'              => 'Sampling 5 pcs / lot',
            'pic'                 => 'Operator QA',
            'frequency'           => 'Every 2 hours',
            'document'            => 'WI-QC-WELD-01',
            'recording_process'   => 'Inspection Sheet QA-01',
            'improvement_process' => 'Automated horn sensor feedback',
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-16',
            'description'       => 'Original Release Test Export',
            'engineer'          => $user->name,
            'is_processed'      => true,
        ]);

        // Step 1: Checked By (Teguh Nur Tolib)
        $teguh = User::where('username', 'teguh.n')->first() ?: $user;
        QcpcApproval::create([
            'qcpc_header_id' => $doc->id,
            'step'           => 1,
            'user_id'        => $teguh->id,
            'status'         => 'approved',
            'acted_at'       => now(),
        ]);

        // Step 2: Approved By (Agung Budiyanto)
        $agung = User::where('username', 'agung.b')->first() ?: $user;
        QcpcApproval::create([
            'qcpc_header_id' => $doc->id,
            'step'           => 2,
            'user_id'        => $agung->id,
            'status'         => 'approved',
            'acted_at'       => now(),
        ]);

        return $doc;
    }

    /** @test */
    public function it_exports_qcpc_document_to_valid_excel_spreadsheet()
    {
        $user = $this->getTestUser();
        $this->actingAs($user);

        $doc = $this->createSampleQcpc($user);

        $response = $this->get(route('qcpc.export_excel', $doc->id));

        $response->assertStatus(200);
        $this->assertTrue(
            str_contains(
                $response->headers->get('content-type'),
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            )
        );

        $disposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString('.xlsx', $disposition);

        // Read binary content via PhpSpreadsheet to assert contents
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $tempFile = tempnam(sys_get_temp_dir(), 'qcpc_test_') . '.xlsx';
        file_put_contents($tempFile, $content);

        try {
            $spreadsheet = IOFactory::load($tempFile);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertEquals('QCPC Document', $sheet->getTitle());

            // 1. Title
            $this->assertStringContainsString('QUALITY CONTROL PROCESS CHART', (string)$sheet->getCell('A1')->getValue());

            // 2. KOP Metadata
            $this->assertEquals('Document Number:', (string)$sheet->getCell('A4')->getValue());
            $this->assertEquals($doc->document_number, (string)$sheet->getCell('B4')->getValue());
            $this->assertEquals('Customer:', (string)$sheet->getCell('E4')->getValue());
            $this->assertEquals($doc->customer_name, (string)$sheet->getCell('F4')->getValue());
            $this->assertEquals($doc->part_name, (string)$sheet->getCell('J4')->getValue());
            $this->assertEquals($doc->part_number, (string)$sheet->getCell('N4')->getValue());
            $this->assertEquals($doc->line, (string)$sheet->getCell('J5')->getValue());

            // 3. 17 Analysis Table Headers
            $this->assertStringContainsString('PROCESS', (string)$sheet->getCell('A8')->getValue());
            $this->assertEquals('RANK', (string)$sheet->getCell('C8')->getValue());
            $this->assertStringContainsString('CONTROL POINT', (string)$sheet->getCell('H8')->getValue());
            $this->assertStringContainsString('CONTROL INSTRUMENT', (string)$sheet->getCell('K8')->getValue());
            $this->assertEquals('EQUIPMENT', (string)$sheet->getCell('H9')->getValue());
            $this->assertEquals('PARAMETER CHECK', (string)$sheet->getCell('I9')->getValue());
            $this->assertEquals('STANDARD', (string)$sheet->getCell('J9')->getValue());
            $this->assertEquals('TOOLS', (string)$sheet->getCell('K9')->getValue());
            $this->assertEquals('METHOD', (string)$sheet->getCell('L9')->getValue());
            $this->assertEquals('PIC', (string)$sheet->getCell('M9')->getValue());
            $this->assertEquals('FREQUENCY', (string)$sheet->getCell('N9')->getValue());
            $this->assertEquals('DOCUMENT', (string)$sheet->getCell('O9')->getValue());

            // 4. Data Rows
            $this->assertEquals('OP 10', (string)$sheet->getCell('A10')->getValue());
            $this->assertEquals('Housing Ultrasonic Welding', (string)$sheet->getCell('B10')->getValue());
            $this->assertEquals('A', (string)$sheet->getCell('C10')->getValue());
            $this->assertEquals('Ultrasonic Welder Machine #02', (string)$sheet->getCell('H10')->getValue());
            $this->assertEquals('Depth 1.2 +- 0.1 mm', (string)$sheet->getCell('J10')->getValue());
            $this->assertEquals('Inspection Sheet QA-01', (string)$sheet->getCell('P10')->getValue());

            // 5. Revision & Approval Box Check
            $foundPrepared = false;
            $foundChecked = false;
            $foundApproved = false;

            for ($r = 10; $r <= 35; $r++) {
                $valA = (string)$sheet->getCell("A{$r}")->getValue();
                $valF = (string)$sheet->getCell("F{$r}")->getValue();
                $valL = (string)$sheet->getCell("L{$r}")->getValue();

                if (str_contains($valA, 'Prepared By')) $foundPrepared = true;
                if (str_contains($valF, 'Checked By')) $foundChecked = true;
                if (str_contains($valL, 'Approved By')) $foundApproved = true;
            }

            $this->assertTrue($foundPrepared, 'Approval box Prepared By must exist in spreadsheet');
            $this->assertTrue($foundChecked, 'Approval box Checked By must exist in spreadsheet');
            $this->assertTrue($foundApproved, 'Approval box Approved By must exist in spreadsheet');

        } finally {
            if (file_exists($tempFile)) {
                @unlink($tempFile);
            }
        }
    }

    /** @test */
    public function it_exports_qcpc_document_to_valid_pdf()
    {
        $user = $this->getTestUser();
        $this->actingAs($user);

        $doc = $this->createSampleQcpc($user);

        $response = $this->get(route('qcpc.export_pdf', $doc->id));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));

        $disposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString('.pdf', $disposition);

        // Assert valid PDF binary
        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $content);
    }

    /** @test */
    public function it_handles_empty_details_document_export_gracefully()
    {
        $user = $this->getTestUser();
        $this->actingAs($user);

        $emptyDoc = QcpcHeader::create([
            'document_number'      => 'QCPC/EMPTY/001',
            'publish_date'         => '2026-09-16',
            'customer_name'        => 'Test Customer',
            'part_name'            => 'Test Part',
            'part_number'          => 'TP-001',
            'model'                => 'Platform X',
            'line'                 => 'Line 1',
            'created_by'           => $user->id,
        ]);

        // Excel
        $excelResponse = $this->get(route('qcpc.export_excel', $emptyDoc->id));
        $excelResponse->assertStatus(200);

        // PDF
        $pdfResponse = $this->get(route('qcpc.export_pdf', $emptyDoc->id));
        $pdfResponse->assertStatus(200);
    }
    /** @test */
    public function it_exports_historical_snapshot_with_missing_rank_attribute_without_error()
    {
        $user = $this->getTestUser();
        $this->actingAs($user);

        $doc = $this->createSampleQcpc($user);

        // Create revision history where snapshot detail does NOT have 'rank' attribute
        $history = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'Engineering Change',
            'description'       => 'Test historical snapshot missing rank',
            'engineer'          => 'Miqdad',
            'revision_date'     => date('Y-m-d'),
            'is_processed'      => true,
            'details_snapshot'  => [
                [
                    'process_flow'    => '○ Operasi',
                    'process_name'    => 'Snapshot Process Without Rank',
                    // Note: 'rank' is deliberately missing
                    'best_condition'  => 'Condition A',
                    'failure_mode'    => 'Failure A',
                    'parameter_check' => 'Check A',
                ]
            ]
        ]);

        $response = $this->get(route('qcpc.export_pdf', ['qcpc' => $doc->id, 'history_id' => $history->id]));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());

        // Also test excel export for snapshot
        $excelResponse = $this->get(route('qcpc.export_excel', ['qcpc' => $doc->id, 'history_id' => $history->id]));
        $excelResponse->assertStatus(200);
    }
}
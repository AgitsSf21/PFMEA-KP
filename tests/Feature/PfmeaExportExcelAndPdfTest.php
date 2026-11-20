<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\PfmeaApproval;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PfmeaExportExcelAndPdfTest extends TestCase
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
    public function it_exports_pfmea_document_to_valid_excel_spreadsheet()
    {
        $user = $this->getTestUser();

        $doc = PfmeaHeader::create([
            'pfmea_number'           => 'PFMEA/2026/TEST-EXPORT',
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / 2026',
            'subject'                => 'Headlamp Assembly Process Test',
            'pfmea_start'            => '2026-09-15',
            'pfmea_revision'         => '2026-09-15',
            'revision'               => '01',
            'revision_description'   => 'Test Release',
            'cross_functional'       => 'QA, PE, ME, Production',
            'process_responsibility' => 'Production Engineering',
            'confidentiality_level'  => 'Internal Use Only',
            'approval_status'        => 'approved',
            'created_by'             => $user->id,
            'is_completed'           => true,
        ]);

        PfmeaProcess::create([
            'pfmea_header_id'     => $doc->id,
            'history_change'      => 'Initial Test',
            'process_item'        => 'Housing Assembly',
            'process_step'        => 'Step 10: Hot Melt Dispensing',
            'process_work'        => 'Dispenser Robot No. 1',
            'function_of_process' => 'Apply hot melt evenly along groove',
            'function_of_product' => 'Water tightness IP67',
            'function_of_work'    => 'Maintain nozzle temperature 180C',
        ]);

        PfmeaFailures::create([
            'pfmea_header_id'        => $doc->id,
            'failure_mode'           => 'Insufficient sealant volume',
            'failure_effect'         => 'Water leakage into headlamp assembly',
            'severity'               => 8,
            'failure_cause'          => 'Nozzle partially clogged',
            'current_prevention'     => 'Daily nozzle cleaning check sheet',
            'occurrence'             => 3,
            'current_detection'      => 'Visual inspection & pressure sensor',
            'detection'              => 3,
            'pfmea_ap'               => 'M',
            'special_characteristics'=> 'S',
            'pfmea_rank'             => 1,
            'prevention_action'      => 'Add automated flow sensor on robot',
            'detection_action'       => 'Automated vision inspection camera',
            'responsible_person'     => 'Muhammad Ridwan',
            'target_completion'      => '2026-10-15',
            'status'                 => 'Open',
            'action_taken'           => 'Procured sensor',
            'completion_date'        => null,
            'new_severity'           => 8,
            'new_occurrence'         => 1,
            'new_detection'          => 2,
            'sp_product'             => 'L',
            'pfmea_ap_optimization'  => 'L',
            'remark'                 => 'Sample export row',
        ]);

        $master = \App\Models\PfmeaApprovalMaster::firstOrCreate(
            ['step' => 1, 'user_id' => $user->id],
            ['label' => 'Step 1 - Test Lead', 'is_parallel' => false, 'is_active' => true]
        );

        PfmeaApproval::create([
            'pfmea_header_id'          => $doc->id,
            'pfmea_approval_master_id' => $master->id,
            'step'                     => 1,
            'user_id'                  => $user->id,
            'status'                   => 'approved',
            'notes'                    => 'Approved by test',
        ]);

        $response = $this->actingAs($user)
            ->get(route('pfmea.export_excel', $doc->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', $response->headers->get('content-type'));
        $this->assertStringContainsString('PFMEA_2026_TEST-EXPORT.xlsx', $response->headers->get('content-disposition'));

        // Validate spreadsheet structure
        ob_start();
        $response->sendContent();
        $binaryContent = ob_get_clean();

        $tempFile = tempnam(sys_get_temp_dir(), 'pfmea_test_') . '.xlsx';
        file_put_contents($tempFile, $binaryContent);

        $spreadsheet = IOFactory::load($tempFile);
        $sheet = $spreadsheet->getActiveSheet();

        // Check Title & Kop
        $this->assertEquals('PROCESS FAILURE MODE AND EFFECTS ANALYSIS (PFMEA)', $sheet->getCell('A1')->getValue());
        $this->assertEquals('PT Astra Juoku Indonesia', $sheet->getCell('B3')->getValue());
        $this->assertEquals('Housing Assembly', $sheet->getCell('B11')->getValue());
        $this->assertEquals('Step 10: Hot Melt Dispensing', $sheet->getCell('C11')->getValue());
        $this->assertEquals('Insufficient sealant volume', $sheet->getCell('H11')->getValue());
        $this->assertEquals(8, (int)$sheet->getCell('J11')->getValue());
        $this->assertEquals('M', $sheet->getCell('P11')->getValue());

        if (file_exists($tempFile)) {
            @unlink($tempFile);
        }
    }

    /** @test */
    public function it_exports_empty_pfmea_document_gracefully()
    {
        $user = $this->getTestUser();

        $doc = PfmeaHeader::create([
            'pfmea_number'           => 'PFMEA/EMPTY/001',
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Customer',
            'model_year'             => '2026',
            'subject'                => 'Empty PFMEA Document',
            'pfmea_start'            => '2026-09-15',
            'process_responsibility' => 'PE',
            'confidentiality_level'  => 'Internal',
            'approval_status'        => 'draft',
            'created_by'             => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('pfmea.export_excel', $doc->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', $response->headers->get('content-type'));
    }

    /** @test */
    public function it_exports_pfmea_document_to_valid_pdf()
    {
        $user = $this->getTestUser();

        $doc = PfmeaHeader::create([
            'pfmea_number'           => 'PFMEA/2026/PDF-TEST',
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / 2026',
            'subject'                => 'Headlamp Unit Assembly Process',
            'pfmea_start'            => '2026-09-15',
            'process_responsibility' => 'Production Engineering',
            'confidentiality_level'  => 'Internal Use Only',
            'approval_status'        => 'approved',
            'created_by'             => $user->id,
        ]);

        PfmeaProcess::create([
            'pfmea_header_id'     => $doc->id,
            'process_item'        => 'Lens Assembly',
            'process_step'        => 'Ultrasonic Welding',
            'process_work'        => 'Welder 01',
            'function_of_process' => 'Join lens with housing',
            'function_of_product' => 'Robust seal',
            'function_of_work'    => '20kHz Frequency',
        ]);

        PfmeaFailures::create([
            'pfmea_header_id'    => $doc->id,
            'failure_mode'       => 'Incomplete weld seam',
            'failure_effect'     => 'Air leakage causing fog in lamp',
            'severity'           => 7,
            'failure_cause'      => 'Air pressure fluctuation',
            'current_prevention' => 'Regulator calibration',
            'occurrence'         => 2,
            'current_detection'  => 'Helium leak detector',
            'detection'          => 2,
            'pfmea_ap'           => 'L',
        ]);

        $response = $this->actingAs($user)
            ->get(route('pfmea.export_pdf', $doc->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('PFMEA_2026_PDF-TEST.pdf', $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}

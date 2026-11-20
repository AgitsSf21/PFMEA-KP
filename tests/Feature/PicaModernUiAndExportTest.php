<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Http\Controllers\PicaController;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PicaModernUiAndExportTest extends TestCase
{
    use DatabaseTransactions;

    protected function setupUsers(): array
    {
        $kurniawan = User::where('username', 'kurniawan.s')->first()
            ?? User::create([
                'username' => 'kurniawan.s',
                'name'     => 'Kurniawan Sandy',
                'email'    => 'kurniawan.sandi@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $maulana = User::where('username', 'maulana.a')->first()
            ?? User::create([
                'username' => 'maulana.a',
                'name'     => 'Maulana Ahve Yunas',
                'email'    => 'maulana.ahve@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $teguh = User::where('username', 'teguh.n')->first()
            ?? User::create([
                'username' => 'teguh.n',
                'name'     => 'Teguh Nur Tolib',
                'email'    => 'teguh.tolib@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        $agung = User::where('username', 'agung.b')->first()
            ?? User::create([
                'username' => 'agung.b',
                'name'     => 'Agung Budiyanto',
                'email'    => 'agung.budiyanto@astra-juoku.com',
                'password' => bcrypt('password'),
            ]);

        return compact('kurniawan', 'maulana', 'teguh', 'agung');
    }

    protected function createSamplePica(array $users): Pica
    {
        $creator = $users['kurniawan'];
        $maulana = $users['maulana'];
        $teguh   = $users['teguh'];
        $agung   = $users['agung'];

        $pica = Pica::create([
            'nomor_pica'         => 'PICA-2026-TEST-UI-01',
            'judul_pica'         => 'Crack on Lens Housing D26A',
            'sheet'              => 'Quality Issue',
            'customer'           => 'PT Astra Daihatsu Motor',
            'part_number'        => '81110-BZ120',
            'part_name'          => 'Headlamp Unit D26A',
            'model'              => 'D26A',
            'qty_defect'         => '5 pcs',
            'class_problem'      => 'A (Critical)',
            'location'           => 'Plant 1 Karawang Line 2',
            'status_claim'       => 'Open',
            'approval_status'    => 'in_progress',
            'problem_definition' => 'Ditemukan crack halus pada sambungan ultrasonik housing.',
            'root_cause'         => 'Tekanan clamping berlebih saat proses pengelasan.',
            'temporary_action'   => 'Sortir 100% part di gudang transit.',
            'permanent_action'   => 'Modifikasi jig clamping fixture dan kalibrasi load cell.',
            'corrective_action'  => 'Update SOP pengelasan dan WI QC inspeksi.',
            'notes_reviewer'     => 'Pastikan trial parameter dilakukan bersama tim tooling.',
        ]);

        // Countermeasure Occurs
        PicaDetail::create([
            'pica_id'      => $pica->id,
            'type'         => 'countermeasure_occurs',
            'description'  => 'Kalibrasi load cell clamping mesin',
            'pic_user_id'  => $creator->id,
            'due_date'     => '2026-09-30',
            'status'       => 'Open',
            'admin_action' => 'Pending',
        ]);

        // Countermeasure Flow Out
        PicaDetail::create([
            'pica_id'      => $pica->id,
            'type'         => 'countermeasure_flow_out',
            'description'  => 'Tambah check fixture sebelum packing',
            'pic_user_id'  => $creator->id,
            'due_date'     => '2026-09-25',
            'status'       => 'Open',
            'admin_action' => 'Pending',
        ]);

        // Setup 3-step approvals
        $m1 = PicaApprovalMaster::firstOrCreate(['order' => 1], ['label' => 'Maulana Ahve Yunas', 'user_id' => $maulana->id]);
        $m2 = PicaApprovalMaster::firstOrCreate(['order' => 2], ['label' => 'Teguh Nur Tolib', 'user_id' => $teguh->id]);
        $m3 = PicaApprovalMaster::firstOrCreate(['order' => 3], ['label' => 'Agung Budiyanto', 'user_id' => $agung->id]);

        PicaApproval::create([
            'pica_id'                   => $pica->id,
            'order'                     => 1,
            'pica_approval_master_id'   => $m1->id,
            'user_id'                   => $maulana->id,
            'status'                    => 'pending',
        ]);

        PicaApproval::create([
            'pica_id'                   => $pica->id,
            'order'                     => 2,
            'pica_approval_master_id'   => $m2->id,
            'user_id'                   => $teguh->id,
            'status'                    => 'pending',
        ]);

        PicaApproval::create([
            'pica_id'                   => $pica->id,
            'order'                     => 3,
            'pica_approval_master_id'   => $m3->id,
            'user_id'                   => $agung->id,
            'status'                    => 'pending',
        ]);

        return $pica;
    }

    public function test_pica_index_renders_modern_ui_with_action_buttons()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $response = $this->actingAs($users['kurniawan'])->get(route('claim.pica.index'));

        $response->assertStatus(200);
        $response->assertSee('PICA Document List');
        $response->assertSee('Number');
        $response->assertSee('Title');
        $response->assertSee('Category');
        $response->assertSee('Part Number');
        $response->assertSee('Part Name');
        $response->assertSee('Status Claim');
        $response->assertSee('Status Approval');
        $response->assertSee('Action');

        // Check document presence
        $response->assertSee($pica->nomor_pica);
        $response->assertSee($pica->judul_pica);

        // Check Action buttons
        $response->assertSee('Detail');
        $response->assertSee('Excel');
        $response->assertSee('PDF');
        $response->assertSee('Hapus');
        $response->assertSee(route('claim.pica.export_excel', $pica->id));
        $response->assertSee(route('claim.pica.export_pdf', $pica->id));
    }

    public function test_pica_show_renders_top_toolbar_and_approval_workflow_tracker()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $response = $this->actingAs($users['kurniawan'])->get(route('claim.pica.show', $pica->id));

        $response->assertStatus(200);
        // Top Toolbar
        $response->assertSee('Detail PICA Document');
        $response->assertSee('Export Excel');
        $response->assertSee('Export PDF');
        $response->assertSee(route('claim.pica.export_excel', $pica->id));
        $response->assertSee(route('claim.pica.export_pdf', $pica->id));

        // DOCUMENT INFORMATION card
        $response->assertSee('DOCUMENT INFORMATION');
        $response->assertSee($pica->nomor_pica);
        $response->assertSee($pica->judul_pica);
        $response->assertSee('81110-BZ120');

        // Standardized APPROVAL PROGRESS card (QCPC / DFMEA style)
        $response->assertSee('Approval Progress');
        $response->assertSee('cr-stepper-bar');
        $response->assertSee('cr-step-item');
        $response->assertSee('Check - Maulana Ahve Y');
        $response->assertSee('Approval - Teguh Nur Tolib');
        $response->assertSee('Final Approval - Agung Budiyanto');
        $response->assertSee('Waiting Approval');

        // Legacy vertical timeline card is removed
        $response->assertDontSee('apv-tl');

        // Approver sees integrated approval action buttons
        $approverResponse = $this->actingAs($users['maulana'])->get(route('claim.pica.show', $pica->id));
        $approverResponse->assertStatus(200);
        $approverResponse->assertSee('Approval Progress');
        $approverResponse->assertSee('Approve');
        $approverResponse->assertSee('Revise');
        $approverResponse->assertSee('Reject');
        $approverResponse->assertSee('openClaimRevise(' . $pica->id . ')', false);
        $approverResponse->assertSee('openClaimReject(' . $pica->id . ')', false);
    }

    public function test_pica_export_excel_generates_valid_spreadsheet()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $response = $this->actingAs($users['kurniawan'])->get(route('claim.pica.export_excel', $pica->id));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $contentDisposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment;', $contentDisposition);
        $this->assertStringContainsString('.xlsx', $contentDisposition);

        // Save and verify contents using PhpSpreadsheet
        $tempPath = tempnam(sys_get_temp_dir(), 'pica_test_') . '.xlsx';
        file_put_contents($tempPath, $response->streamedContent());

        try {
            $spreadsheet = IOFactory::load($tempPath);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertStringContainsString('PICA', $sheet->getTitle());

            // Header title check
            $titleVal = (string) $sheet->getCell('A1')->getValue();
            $this->assertStringContainsString('PRODUCT IDENTIFICATION & CORRECTIVE ACTION (PICA)', $titleVal);

            // Document Number check
            $docNoFound = false;
            for ($r = 4; $r <= 12; $r++) {
                $val = (string) $sheet->getCell("B{$r}")->getValue() . ' ' . (string) $sheet->getCell("C{$r}")->getValue();
                if (str_contains($val, $pica->nomor_pica)) {
                    $docNoFound = true;
                    break;
                }
            }
            $this->assertTrue($docNoFound, "PICA number should appear in Excel metadata kop.");

            // 4 Approver boxes check
            $sigRowFound = false;
            for ($r = 20; $r <= 45; $r++) {
                $valA = (string) $sheet->getCell("A{$r}")->getValue();
                $valD = (string) $sheet->getCell("D{$r}")->getValue();
                $valG = (string) $sheet->getCell("G{$r}")->getValue();
                $valJ = (string) $sheet->getCell("J{$r}")->getValue();

                if (str_contains($valA, 'Prepared By') && str_contains($valD, 'Checked By') && str_contains($valG, 'Approved By') && str_contains($valJ, 'Final Approved By')) {
                    $sigRowFound = true;
                    break;
                }
            }
            $this->assertTrue($sigRowFound, "4-part signature boxes must exist in PICA export spreadsheet.");

        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    public function test_pica_export_pdf_generates_valid_pdf()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $response = $this->actingAs($users['kurniawan'])->get(route('claim.pica.export_pdf', $pica->id));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $contentDisposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment;', $contentDisposition);
        $this->assertStringContainsString('.pdf', $contentDisposition);

        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $content);
    }

    public function test_pica_create_and_edit_render_separated_need_support_team_categories()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $createResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('HRGA');
        $createResponse->assertSee('EHS');
        $createResponse->assertSee('IT');
        $createResponse->assertSee('Process Engineering');
        $createResponse->assertSee('Maintenance Engineering');
        $createResponse->assertSee('Vehicle Class');

        $editResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.edit', $pica->id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('HRGA');
        $editResponse->assertSee('EHS');
        $editResponse->assertSee('IT');
        $editResponse->assertSee('Process Engineering');
        $editResponse->assertSee('Maintenance Engineering');
        $editResponse->assertSee('Vehicle Class');

        $showResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.show', $pica->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Vehicle Class:');
    }

    public function test_pica_equipment_to_improve_feature()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);
        $pica->update([
            'equipment_to_improve' => json_encode(['JIG', 'Machine', 'Mold', 'Equipment'])
        ]);

        $createResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Equipment to improve');
        $createResponse->assertSee('JIG');
        $createResponse->assertSee('Machine');
        $createResponse->assertSee('Mold');
        $createResponse->assertSee('Equipment');

        $editResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.edit', $pica->id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Equipment to improve');
        $editResponse->assertSee('JIG');

        $showResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.show', $pica->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Equipment to Improve');
        $showResponse->assertSee('JIG');
        $showResponse->assertSee('Machine');
    }

    public function test_pica_need_support_team_and_document_references_rendering()
    {
        $users = $this->setupUsers();
        $pica = $this->createSamplePica($users);

        $pica->update([
            'document_type' => json_encode(['PFMEA', 'DFMEA']),
            'pfmea_part_name' => 'Ultrasonic Lamp Welding',
            'pfmea_pic_id' => $users['kurniawan']->id,
            'dfmea_part_name' => 'Headlamp Housing D26A',
            'dfmea_pic_id' => $users['maulana']->id,
            'need_support_team' => json_encode([
                'temporary' => [],
                'permanent' => [
                    json_encode([
                        'dept' => 'Quality Control',
                        'detail_items' => [
                            [
                                'detail_dept' => 'QC Incoming',
                                'dept_head' => 'Maulana Ahve Yunas',
                                'dept_head_id' => $users['maulana']->id,
                                'spv' => 'Teguh Nur Tolib',
                                'spv_id' => $users['teguh']->id,
                            ]
                        ]
                    ])
                ]
            ]),
        ]);

        $showResponse = $this->actingAs($users['kurniawan'])->get(route('claim.pica.show', $pica->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Quality Control');
        $showResponse->assertSee('Maulana Ahve Yunas');
        $showResponse->assertSee('Teguh Nur Tolib');
        $showResponse->assertSee('PFMEA Reference');
        $showResponse->assertSee('Ultrasonic Lamp Welding');
        $showResponse->assertSee('DFMEA Reference');
        $showResponse->assertSee('Headlamp Housing D26A');
    }
}


<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DfmeaExportPdfTest extends TestCase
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
    public function it_exports_dfmea_document_to_valid_pdf()
    {
        $user = $this->getTestUser();

        // 1. Setup Document Header
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/TEST-PDF',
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
        DfmeaDetail::create([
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

        // 3. Request Export PDF
        $response = $this->actingAs($user)->get(route('dfmea.export_pdf', $doc->id));

        // 4. Assert HTTP Response
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');

        $disposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('.pdf', $disposition);
        $this->assertStringContainsString('DFMEA_2026_TEST-PDF', $disposition);

        // 5. Assert PDF Binary Content starts with %PDF-
        $content = $response->getContent();
        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF-', $content);
    }

    /** @test */
    public function it_exports_empty_dfmea_document_to_pdf_gracefully()
    {
        $user = $this->getTestUser();

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/2026/EMPTY-PDF',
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

        $response = $this->actingAs($user)->get(route('dfmea.export_pdf', $doc->id));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');

        $content = $response->getContent();
        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF-', $content);
    }
}

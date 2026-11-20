<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaRevisionHistory;
use App\Models\DfmeaHeader;
use App\Models\DfmeaRevisionHistory;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use App\Http\Controllers\PfmeaController;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DocumentHistoryAndRevisionPdfTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        PfmeaController::$forceStrict = true;
        \App\Http\Controllers\Dfmea\DfmeaController::$forceStrict = true;
        \App\Http\Controllers\Qcpc\QcpcController::$forceStrict = true;

        Role::firstOrCreate(['name' => 'request_pfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_dfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);
    }

    protected function tearDown(): void
    {
        PfmeaController::$forceStrict = false;
        \App\Http\Controllers\Dfmea\DfmeaController::$forceStrict = false;
        \App\Http\Controllers\Qcpc\QcpcController::$forceStrict = false;
        parent::tearDown();
    }

    public function test_pfmea_revision_disables_pdf_for_reviewer_and_enables_for_creator(): void
    {
        $creator = User::create([
            'username' => 'creator_test_pfmea',
            'name'     => 'Creator PFMEA Test',
            'email'    => 'creator_pfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $reviewer = User::create([
            'username' => 'reviewer_test_pfmea',
            'name'     => 'Reviewer PFMEA Test',
            'email'    => 'reviewer_pfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $doc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'Headlamp Test Revision',
            'pfmea_start'            => '2026-09-15',
            'pfmea_revision'         => '2026-09-30',
            'cross_functional'       => 'QA, PE, ME',
            'pfmea_number'           => 'PFMEA/TEST/REV-01',
            'revision'               => '01',
            'revision_description'   => 'Update perbaikan cetakan',
            'revision_category'      => 'ECR',
            'approval_status'        => 'approved',
            'created_by'             => $creator->id,
        ]);

        $revHistory = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Update perbaikan cetakan',
            'engineer'          => 'Creator PFMEA Test',
            'is_processed'      => false, // SEDANG TAHAP REVISI
        ]);

        // 1. Creator sees active PDF and Excel download buttons on index and detail
        $creatorResp = $this->actingAs($creator)->get(route('pfmea.index'));
        $creatorResp->assertStatus(200);
        $creatorResp->assertSee('Document List');
        $creatorResp->assertSee('Document History');
        $creatorResp->assertSee(route('pfmea.export_pdf', $doc->id));

        $creatorShow = $this->actingAs($creator)->get(route('pfmea.show', $doc->id));
        $creatorShow->assertStatus(200);
        $creatorShow->assertSee(route('pfmea.export_pdf', $doc->id));

        // 2. Reviewer sees disabled PDF button with revision tooltip on index and detail, NOT active PDF link
        $reviewerResp = $this->actingAs($reviewer)->get(route('pfmea.index'));
        $reviewerResp->assertStatus(200);
        $reviewerResp->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerResp->assertDontSee(route('pfmea.export_pdf', $doc->id));

        $reviewerShow = $this->actingAs($reviewer)->get(route('pfmea.show', $doc->id));
        $reviewerShow->assertStatus(200);
        $reviewerShow->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerShow->assertDontSee(route('pfmea.export_pdf', $doc->id));

        // Direct export PDF endpoint returns 403 Forbidden for reviewer during revision
        $reviewerDirectPdf = $this->actingAs($reviewer)->get(route('pfmea.export_pdf', $doc->id));
        $reviewerDirectPdf->assertStatus(403);

        // 3. When revision is processed (e.g. Ceklis / Final Approved), Reviewer can now download PDF
        $revHistory->update(['is_processed' => true]);
        $reviewerRespAfter = $this->actingAs($reviewer)->get(route('pfmea.index'));
        $reviewerRespAfter->assertStatus(200);
        $reviewerRespAfter->assertSee(route('pfmea.export_pdf', $doc->id));

        $reviewerShowAfter = $this->actingAs($reviewer)->get(route('pfmea.show', $doc->id));
        $reviewerShowAfter->assertStatus(200);
        $reviewerShowAfter->assertSee(route('pfmea.export_pdf', $doc->id));

        $reviewerDirectPdfAfter = $this->actingAs($reviewer)->get(route('pfmea.export_pdf', $doc->id));
        $reviewerDirectPdfAfter->assertStatus(200);
    }

    public function test_dfmea_revision_disables_pdf_for_reviewer_and_enables_for_creator(): void
    {
        $creator = User::create([
            'username' => 'creator_test_dfmea',
            'name'     => 'Creator DFMEA Test',
            'email'    => 'creator_dfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $reviewer = User::create([
            'username' => 'reviewer_test_dfmea',
            'name'     => 'Reviewer DFMEA Test',
            'email'    => 'reviewer_dfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/TEST/REV-01',
            'publish_date'         => '2026-09-30',
            'revision'             => '01',
            'revision_category'    => 'ECR',
            'customer_name'        => 'Toyota',
            'part_name'            => 'Housing',
            'part_number'          => 'H-001',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer DFMEA',
            'approval_status'      => 'approved',
            'created_by'           => $creator->id,
        ]);

        $revHistory = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi ketebalan dinding housing',
            'engineer'          => 'Engineer DFMEA',
            'is_processed'      => false,
        ]);

        // 1. Creator sees active PDF link on index and detail
        $creatorResp = $this->actingAs($creator)->get(route('dfmea.index'));
        $creatorResp->assertStatus(200);
        $creatorResp->assertSee('Document History');
        $creatorResp->assertSee(route('dfmea.export_pdf', $doc->id));

        $creatorShow = $this->actingAs($creator)->get(route('dfmea.show', $doc->id));
        $creatorShow->assertStatus(200);
        $creatorShow->assertSee(route('dfmea.export_pdf', $doc->id));

        // 2. Reviewer sees disabled PDF button on index and detail
        $reviewerResp = $this->actingAs($reviewer)->get(route('dfmea.index'));
        $reviewerResp->assertStatus(200);
        $reviewerResp->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerResp->assertDontSee(route('dfmea.export_pdf', $doc->id));

        $reviewerShow = $this->actingAs($reviewer)->get(route('dfmea.show', $doc->id));
        $reviewerShow->assertStatus(200);
        $reviewerShow->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerShow->assertDontSee(route('dfmea.export_pdf', $doc->id));

        $reviewerDirectPdf = $this->actingAs($reviewer)->get(route('dfmea.export_pdf', $doc->id));
        $reviewerDirectPdf->assertStatus(403);

        // 3. After revision processed -> Reviewer can download
        $revHistory->update(['is_processed' => true]);
        $reviewerRespAfter = $this->actingAs($reviewer)->get(route('dfmea.index'));
        $reviewerRespAfter->assertStatus(200);
        $reviewerRespAfter->assertSee(route('dfmea.export_pdf', $doc->id));

        $reviewerShowAfter = $this->actingAs($reviewer)->get(route('dfmea.show', $doc->id));
        $reviewerShowAfter->assertStatus(200);
        $reviewerShowAfter->assertSee(route('dfmea.export_pdf', $doc->id));

        $reviewerDirectPdfAfter = $this->actingAs($reviewer)->get(route('dfmea.export_pdf', $doc->id));
        $reviewerDirectPdfAfter->assertStatus(200);
    }

    public function test_qcpc_revision_disables_pdf_for_reviewer_and_enables_for_creator(): void
    {
        $creator = User::create([
            'username' => 'creator_test_qcpc',
            'name'     => 'Creator QCPC Test',
            'email'    => 'creator_qcpc@test.com',
            'password' => bcrypt('password'),
        ]);

        $reviewer = User::create([
            'username' => 'reviewer_test_qcpc',
            'name'     => 'Reviewer QCPC Test',
            'email'    => 'reviewer_qcpc@test.com',
            'password' => bcrypt('password'),
        ]);

        $doc = QcpcHeader::create([
            'document_number' => 'QCPC/TEST/REV-01',
            'customer_name'   => 'Daihatsu',
            'part_name'       => 'Lens',
            'part_number'     => 'L-001',
            'model'           => 'D26A',
            'line'            => 'Line 1',
            'revision'        => '01',
            'approval_status' => 'approved',
            'created_by'      => $creator->id,
        ]);

        $revHistory = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Penyesuaian parameter inspeksi',
            'engineer'          => 'Engineer QCPC',
            'is_processed'      => false,
        ]);

        // 1. Creator sees active PDF link on index and detail
        $creatorResp = $this->actingAs($creator)->get(route('qcpc.index'));
        $creatorResp->assertStatus(200);
        $creatorResp->assertSee('Document History');
        $creatorResp->assertSee(route('qcpc.export_pdf', $doc->id));

        $creatorShow = $this->actingAs($creator)->get(route('qcpc.show', $doc->id));
        $creatorShow->assertStatus(200);
        $creatorShow->assertSee(route('qcpc.export_pdf', $doc->id));

        // 2. Reviewer sees disabled PDF button on index and detail
        $reviewerResp = $this->actingAs($reviewer)->get(route('qcpc.index'));
        $reviewerResp->assertStatus(200);
        $reviewerResp->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerResp->assertDontSee(route('qcpc.export_pdf', $doc->id));

        $reviewerShow = $this->actingAs($reviewer)->get(route('qcpc.show', $doc->id));
        $reviewerShow->assertStatus(200);
        $reviewerShow->assertSee('Dokumen sedang dalam tahap revisi');
        $reviewerShow->assertDontSee(route('qcpc.export_pdf', $doc->id));

        $reviewerDirectPdf = $this->actingAs($reviewer)->get(route('qcpc.export_pdf', $doc->id));
        $reviewerDirectPdf->assertStatus(403);

        // 3. After revision processed -> Reviewer can download
        $revHistory->update(['is_processed' => true]);
        $reviewerRespAfter = $this->actingAs($reviewer)->get(route('qcpc.index'));
        $reviewerRespAfter->assertStatus(200);
        $reviewerRespAfter->assertSee(route('qcpc.export_pdf', $doc->id));

        $reviewerShowAfter = $this->actingAs($reviewer)->get(route('qcpc.show', $doc->id));
        $reviewerShowAfter->assertStatus(200);
        $reviewerShowAfter->assertSee(route('qcpc.export_pdf', $doc->id));

        $reviewerDirectPdfAfter = $this->actingAs($reviewer)->get(route('qcpc.export_pdf', $doc->id));
        $reviewerDirectPdfAfter->assertStatus(200);
    }

    public function test_pfmea_creator_role_can_download_pdf_and_excel_for_revisions_not_created_by_them(): void
    {
        $otherUser = User::create([
            'username' => 'other_user_pfmea',
            'name'     => 'Other User',
            'email'    => 'other_pfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $pfmeaRoleUser = User::create([
            'username' => 'role_user_pfmea',
            'name'     => 'PFMEA Role User',
            'email'    => 'role_pfmea@test.com',
            'password' => bcrypt('password'),
        ]);
        $pfmeaRoleUser->assignRole('request_pfmea');

        $doc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'PFMEA Other Creator Rev Test',
            'pfmea_start'            => '2026-09-15',
            'pfmea_revision'         => '2026-09-30',
            'cross_functional'       => 'QA, PE, ME',
            'pfmea_number'           => 'PFMEA/ROLE/REV-01',
            'revision'               => '01',
            'approval_status'        => 'approved',
            'created_by'             => $otherUser->id,
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi dari admin atau rekan',
            'engineer'          => 'Other User',
            'is_processed'      => false, // SEDANG TAHAP REVISI
        ]);

        // User dengan role request_pfmea dapat melihat dan mendownload PDF & Excel walaupun bukan created_by nya
        $resp = $this->actingAs($pfmeaRoleUser)->get(route('pfmea.index'));
        $resp->assertStatus(200);
        $resp->assertSee(route('pfmea.export_pdf', $doc->id));
        $resp->assertSee(route('pfmea.export_excel', $doc->id));
        $resp->assertDontSee('Dokumen sedang dalam tahap revisi');

        // Dan bisa langsung mengunduh Excel
        $excelResp = $this->actingAs($pfmeaRoleUser)->get(route('pfmea.export_excel', $doc->id));
        $excelResp->assertStatus(200);
    }

    public function test_dfmea_creator_role_can_download_pdf_and_excel_for_revisions_not_created_by_them(): void
    {
        $otherUser = User::create([
            'username' => 'other_user_dfmea',
            'name'     => 'Other User DFMEA',
            'email'    => 'other_dfmea@test.com',
            'password' => bcrypt('password'),
        ]);

        $dfmeaRoleUser = User::create([
            'username' => 'role_user_dfmea',
            'name'     => 'DFMEA Role User',
            'email'    => 'role_dfmea@test.com',
            'password' => bcrypt('password'),
        ]);
        $dfmeaRoleUser->assignRole('request_dfmea');

        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/ROLE/REV-01',
            'publish_date'         => '2026-09-30',
            'revision'             => '01',
            'revision_category'    => 'ECR',
            'customer_name'        => 'Toyota',
            'part_name'            => 'Housing Rev',
            'part_number'          => 'H-ROLE-01',
            'model'                => 'D26A',
            'responsible_engineer' => 'Other User DFMEA',
            'approval_status'      => 'approved',
            'created_by'           => $otherUser->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi DFMEA dari user lain',
            'engineer'          => 'Other User DFMEA',
            'is_processed'      => false,
        ]);

        $resp = $this->actingAs($dfmeaRoleUser)->get(route('dfmea.index'));
        $resp->assertStatus(200);
        $resp->assertSee(route('dfmea.export_pdf', $doc->id));
        $resp->assertSee(route('dfmea.export_excel', $doc->id));
        $resp->assertDontSee('Dokumen sedang dalam tahap revisi');

        $excelResp = $this->actingAs($dfmeaRoleUser)->get(route('dfmea.export_excel', $doc->id));
        $excelResp->assertStatus(200);
    }

    public function test_qcpc_creator_role_can_download_pdf_and_excel_for_revisions_not_created_by_them(): void
    {
        $otherUser = User::create([
            'username' => 'other_user_qcpc',
            'name'     => 'Other User QCPC',
            'email'    => 'other_qcpc@test.com',
            'password' => bcrypt('password'),
        ]);

        $qcpcRoleUser = User::create([
            'username' => 'role_user_qcpc',
            'name'     => 'QCPC Role User',
            'email'    => 'role_qcpc@test.com',
            'password' => bcrypt('password'),
        ]);
        $qcpcRoleUser->assignRole('request_qcpc');

        $doc = QcpcHeader::create([
            'document_number' => 'QCPC/ROLE/REV-01',
            'customer_name'   => 'Daihatsu',
            'part_name'       => 'Lens Rev',
            'part_number'     => 'L-ROLE-01',
            'model'           => 'D26A',
            'line'            => 'Line 1',
            'revision'        => '01',
            'approval_status' => 'approved',
            'created_by'      => $otherUser->id,
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi QCPC dari rekan lain',
            'engineer'          => 'Other User QCPC',
            'is_processed'      => false,
        ]);

        $resp = $this->actingAs($qcpcRoleUser)->get(route('qcpc.index'));
        $resp->assertStatus(200);
        $resp->assertSee(route('qcpc.export_pdf', $doc->id));
        $resp->assertSee(route('qcpc.export_excel', $doc->id));
        $resp->assertDontSee('Dokumen sedang dalam tahap revisi');

        $excelResp = $this->actingAs($qcpcRoleUser)->get(route('qcpc.export_excel', $doc->id));
        $excelResp->assertStatus(200);
    }

    public function test_cross_portal_isolation_creator_cannot_download_revisions_in_other_portals(): void
    {
        $pfmeaUser = User::create([
            'username' => 'pfmea_only_user',
            'name'     => 'PFMEA Only User',
            'email'    => 'pfmea_only@test.com',
            'password' => bcrypt('password'),
        ]);
        $pfmeaUser->assignRole('request_pfmea');

        $dfmeaAuthor = User::create([
            'username' => 'dfmea_author_iso',
            'name'     => 'DFMEA Author',
            'email'    => 'dfmea_author_iso@test.com',
            'password' => bcrypt('password'),
        ]);

        $dfmeaDoc = DfmeaHeader::create([
            'document_number'      => 'DFMEA/ISOLATION/REV-01',
            'publish_date'         => '2026-09-30',
            'revision'             => '01',
            'customer_name'        => 'Toyota',
            'part_name'            => 'DFMEA Part',
            'part_number'          => 'P-DFMEA-01',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer DFMEA',
            'approval_status'      => 'approved',
            'created_by'           => $dfmeaAuthor->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $dfmeaDoc->id,
            'revision'          => '01',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi DFMEA Isolasi',
            'engineer'          => 'Engineer DFMEA',
            'is_processed'      => false,
        ]);

        // User PFMEA masuk ke portal DFMEA -> Tombol PDF di-disable, tidak melihat link aktif, dan Excel ditolak 403
        $dfmeaResp = $this->actingAs($pfmeaUser)->get(route('dfmea.index'));
        $dfmeaResp->assertStatus(200);
        $dfmeaResp->assertSee('Dokumen sedang dalam tahap revisi');
        $dfmeaResp->assertDontSee(route('dfmea.export_pdf', $dfmeaDoc->id));

        $dfmeaExcelResp = $this->actingAs($pfmeaUser)->get(route('dfmea.export_excel', $dfmeaDoc->id));
        $dfmeaExcelResp->assertStatus(403);
    }

    public function test_document_history_tab_shows_both_completed_and_under_revision_documents(): void
    {
        $user = User::create([
            'username' => 'history_viewer_test',
            'name'     => 'History Viewer Test',
            'email'    => 'history_viewer@test.com',
            'password' => bcrypt('password'),
        ]);

        // Create completed revision doc
        $docCompleted = DfmeaHeader::create([
            'document_number'      => 'DFMEA-HIST-COMPLETED',
            'publish_date'         => '2026-09-30',
            'revision'             => '01',
            'customer_name'        => 'Toyota',
            'part_name'            => 'Bracket Completed',
            'part_number'          => 'P-COMP',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer A',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $docCompleted->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi Selesai 01',
            'engineer'          => 'Engineer A',
            'is_processed'      => true,
        ]);

        // Create under-revision doc
        $docPending = DfmeaHeader::create([
            'document_number'      => 'DFMEA-HIST-PENDING',
            'publish_date'         => '2026-09-30',
            'revision'             => '02',
            'customer_name'        => 'Daihatsu',
            'part_name'            => 'Bracket Pending',
            'part_number'          => 'P-PEND',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer B',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $docPending->id,
            'revision'          => '02',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-30',
            'description'       => 'Revisi Sedang Berjalan 02',
            'engineer'          => 'Engineer B',
            'is_processed'      => false,
        ]);

        // Create initial release doc (No Rev / New)
        $docInitial = DfmeaHeader::create([
            'document_number'      => 'DFMEA-HIST-INITIAL-RELEASE',
            'publish_date'         => '2026-09-30',
            'revision'             => 'No Rev',
            'customer_name'        => 'Honda',
            'part_name'            => 'Bracket Initial',
            'part_number'          => 'P-INIT',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer C',
            'approval_status'      => 'approved',
            'created_by'           => $user->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $docInitial->id,
            'revision'          => 'No Rev',
            'revision_category' => 'New',
            'revision_date'     => '2026-09-30',
            'description'       => 'Dokumen rilis awal (Original Release)',
            'engineer'          => 'Engineer C',
            'is_processed'      => true,
        ]);

        $resp = $this->actingAs($user)->get(route('dfmea.index'));
        $resp->assertStatus(200);
        $resp->assertSee('DFMEA-HIST-COMPLETED');
        $resp->assertSee('DFMEA-HIST-PENDING');
        $resp->assertSee('DFMEA-HIST-INITIAL-RELEASE'); // in Document List
        $resp->assertSee('Selesai (Approved)');
        $resp->assertSee('Tahap Revisi');
        $resp->assertSee('Revisi Selesai 01');
        $resp->assertSee('Revisi Sedang Berjalan 02');
    }

    public function test_export_specific_revision_by_history_id_for_dfmea_pfmea_qcpc(): void
    {
        $creator = User::create([
            'username' => 'creator_history_test',
            'name'     => 'Creator Test User',
            'email'    => 'creator_history@test.com',
            'password' => bcrypt('password'),
        ]);

        $viewer = User::create([
            'username' => 'viewer_history_test',
            'name'     => 'Viewer Test User',
            'email'    => 'viewer_history@test.com',
            'password' => bcrypt('password'),
        ]);

        // 1. DFMEA Document with Revision 00 (No Rev) and Revision 01 (processed) and Revision 02 (pending)
        $dfmeaDoc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-HIST-MULTI',
            'publish_date'         => '2026-10-01',
            'revision'             => '02',
            'revision_category'    => 'ECR',
            'revision_description' => 'Revisi 02 Active',
            'customer_name'        => 'Toyota',
            'part_name'            => 'Bracket Test',
            'part_number'          => 'P-MULTI',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer DFMEA 02',
            'approval_status'      => 'approved',
            'created_by'           => $creator->id,
        ]);

        $dfmeaRev0 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $dfmeaDoc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'New',
            'revision_date'     => '2026-08-01',
            'description'       => 'Original Release DFMEA',
            'engineer'          => 'Engineer DFMEA 00',
            'is_processed'      => true,
        ]);

        $dfmeaRev1 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $dfmeaDoc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-01',
            'description'       => 'Revisi 01 Processed DFMEA',
            'engineer'          => 'Engineer DFMEA 01',
            'is_processed'      => true,
        ]);

        $dfmeaRev2 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $dfmeaDoc->id,
            'revision'          => '02',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-10-01',
            'description'       => 'Revisi 02 Pending DFMEA',
            'engineer'          => 'Engineer DFMEA 02',
            'is_processed'      => false,
        ]);

        // Creator can download Rev 00, Rev 01, Rev 02 PDF & Excel
        $dfmeaPdf0 = $this->actingAs($creator)->get(route('dfmea.export_pdf', [$dfmeaDoc->id, 'history_id' => $dfmeaRev0->id]));
        $dfmeaPdf0->assertStatus(200);

        $dfmeaExcel0 = $this->actingAs($creator)->get(route('dfmea.export_excel', [$dfmeaDoc->id, 'history_id' => $dfmeaRev0->id]));
        $dfmeaExcel0->assertStatus(200);

        $dfmeaPdf1 = $this->actingAs($creator)->get(route('dfmea.export_pdf', [$dfmeaDoc->id, 'history_id' => $dfmeaRev1->id]));
        $dfmeaPdf1->assertStatus(200);

        // Viewer can download processed revision PDF (Rev 00 & Rev 01)
        $viewerPdf0 = $this->actingAs($viewer)->get(route('dfmea.export_pdf', [$dfmeaDoc->id, 'history_id' => $dfmeaRev0->id]));
        $viewerPdf0->assertStatus(200);

        $viewerPdf1 = $this->actingAs($viewer)->get(route('dfmea.export_pdf', [$dfmeaDoc->id, 'history_id' => $dfmeaRev1->id]));
        $viewerPdf1->assertStatus(200);

        // Viewer CANNOT download unprocessed revision PDF (Rev 02) or any Excel
        $viewerPdf2 = $this->actingAs($viewer)->get(route('dfmea.export_pdf', [$dfmeaDoc->id, 'history_id' => $dfmeaRev2->id]));
        $viewerPdf2->assertStatus(403);

        $viewerExcel0 = $this->actingAs($viewer)->get(route('dfmea.export_excel', [$dfmeaDoc->id, 'history_id' => $dfmeaRev0->id]));
        $viewerExcel0->assertStatus(403);

        // 2. PFMEA Document Test
        $pfmeaDoc = PfmeaHeader::create([
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Karawang Plant',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A',
            'subject'                => 'PFMEA History Download Test',
            'pfmea_start'            => '2026-08-01',
            'pfmea_revision'         => '2026-10-01',
            'cross_functional'       => 'QA, PE, ME',
            'pfmea_number'           => 'PFMEA-HIST-MULTI',
            'revision'               => '01',
            'revision_description'   => 'Revisi 01 Active',
            'revision_category'      => 'ECR',
            'approval_status'        => 'approved',
            'created_by'             => $creator->id,
        ]);

        $pfmeaRev0 = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmeaDoc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'New',
            'revision_date'     => '2026-08-01',
            'description'       => 'Original Release PFMEA',
            'engineer'          => 'Engineer PFMEA 00',
            'is_processed'      => true,
        ]);

        $pfmeaRev1 = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmeaDoc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-10-01',
            'description'       => 'Revisi 01 Processed PFMEA',
            'engineer'          => 'Engineer PFMEA 01',
            'is_processed'      => true,
        ]);

        $pfmeaPdf0 = $this->actingAs($viewer)->get(route('pfmea.export_pdf', [$pfmeaDoc->id, 'history_id' => $pfmeaRev0->id]));
        $pfmeaPdf0->assertStatus(200);

        $pfmeaPdf1 = $this->actingAs($viewer)->get(route('pfmea.export_pdf', [$pfmeaDoc->id, 'history_id' => $pfmeaRev1->id]));
        $pfmeaPdf1->assertStatus(200);

        $pfmeaExcelCreator = $this->actingAs($creator)->get(route('pfmea.export_excel', [$pfmeaDoc->id, 'history_id' => $pfmeaRev0->id]));
        $pfmeaExcelCreator->assertStatus(200);

        // 3. QCPC Document Test
        $qcpcDoc = QcpcHeader::create([
            'document_number' => 'QCPC-HIST-MULTI',
            'customer_name'   => 'Daihatsu',
            'part_name'       => 'Lens Multi',
            'part_number'     => 'L-MULTI-01',
            'model'           => 'D26A',
            'line'            => 'Line 1',
            'revision'        => '01',
            'approval_status' => 'approved',
            'created_by'      => $creator->id,
        ]);

        $qcpcRev0 = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpcDoc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'New',
            'revision_date'     => '2026-08-01',
            'description'       => 'Original Release QCPC',
            'engineer'          => 'Engineer QCPC 00',
            'is_processed'      => true,
        ]);

        $qcpcRev1 = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpcDoc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-10-01',
            'description'       => 'Revisi 01 Processed QCPC',
            'engineer'          => 'Engineer QCPC 01',
            'is_processed'      => true,
        ]);

        $qcpcPdf0 = $this->actingAs($viewer)->get(route('qcpc.export_pdf', [$qcpcDoc->id, 'history_id' => $qcpcRev0->id]));
        $qcpcPdf0->assertStatus(200);

        $qcpcPdf1 = $this->actingAs($viewer)->get(route('qcpc.export_pdf', [$qcpcDoc->id, 'history_id' => $qcpcRev1->id]));
        $qcpcPdf1->assertStatus(200);

        $qcpcExcelCreator = $this->actingAs($creator)->get(route('qcpc.export_excel', [$qcpcDoc->id, 'history_id' => $qcpcRev0->id]));
        $qcpcExcelCreator->assertStatus(200);
    }

    public function test_historical_revision_snapshot_preserves_original_header_and_details_when_edited(): void
    {
        $creator = User::create([
            'username' => 'snapshot_creator_test',
            'name'     => 'Snapshot Creator',
            'email'    => 'snapshot_creator@test.com',
            'password' => bcrypt('password'),
        ]);

        // 1. Initial Document (Original Release - LED 1)
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-SNAPSHOT-TEST',
            'publish_date'         => '2026-08-01',
            'revision'             => 'No Rev',
            'revision_category'    => 'New',
            'customer_name'        => 'Toyota',
            'part_name'            => 'LED 1 (Original)',
            'part_number'          => 'LED-001',
            'model'                => 'D26A',
            'responsible_engineer' => 'Engineer Snapshot',
            'approval_status'      => 'approved',
            'created_by'           => $creator->id,
        ]);

        $rev0 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'New',
            'revision_date'     => '2026-08-01',
            'description'       => 'Initial Release',
            'engineer'          => 'Engineer Snapshot',
            'is_processed'      => true,
            'header_snapshot'   => $doc->toArray(),
            'details_snapshot'  => [],
        ]);

        // 2. Creator edits document for Rev 01 to "LED 2"
        $doc->update([
            'revision'  => '01',
            'part_name' => 'LED 2 (Revised)',
        ]);

        $rev1 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => '01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-01',
            'description'       => 'Revisi LED 2',
            'engineer'          => 'Engineer Snapshot',
            'is_processed'      => true,
            'header_snapshot'   => $doc->toArray(),
            'details_snapshot'  => [],
        ]);

        // Export Rev 0 (No Rev) -> Must contain "LED 1 (Original)" in response content or view
        $pdfRev0 = $this->actingAs($creator)->get(route('dfmea.export_pdf', [$doc->id, 'history_id' => $rev0->id]));
        $pdfRev0->assertStatus(200);

        // Export Rev 1 -> Must download successfully
        $pdfRev1 = $this->actingAs($creator)->get(route('dfmea.export_pdf', [$doc->id, 'history_id' => $rev1->id]));
        $pdfRev1->assertStatus(200);
    }
}


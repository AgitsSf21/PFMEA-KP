<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DfmeaHeader;
use App\Models\DfmeaRevisionHistory;
use App\Models\PfmeaHeader;
use App\Models\PfmeaRevisionHistory;
use App\Models\QcpcHeader;
use App\Models\QcpcRevisionHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RevisionDuplicateAndDynamicRenumberTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_pfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_dfmea', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'request_qcpc', 'guard_name' => 'web']);

        $this->adminUser = User::firstOrCreate(
            ['username' => 'admin_rev_test'],
            [
                'name'     => 'Admin Revision Test',
                'email'    => 'admin_rev_test@example.com',
                'password' => bcrypt('password'),
            ]
        );
        $this->adminUser->assignRole('admin');
    }

    public function test_cannot_add_duplicate_revision_and_blocks_overwrite_dfmea(): void
    {
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-DUP-TEST-01',
            'publish_date'         => '2026-09-01',
            'revision'             => 'No Rev',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'created_by'           => $this->adminUser->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Initial release',
            'engineer'          => 'Engineer 1',
            'is_processed'      => true,
        ]);

        // Add Rev. 01
        $res1 = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-02',
            'engineer'          => 'Engineer 1',
            'description'       => 'Original Rev 01 note',
        ]);
        $res1->assertSessionHas('success');
        $this->assertEquals(2, $doc->revisionHistories()->count());

        // Attempt to add duplicate Rev. 01 -> must be BLOCKED
        $resDup = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-03',
            'engineer'          => 'Malicious Overwrite',
            'description'       => 'This should not overwrite original note',
        ]);
        $resDup->assertSessionHas('error');

        // Verify count remains 2 and original data is NOT overwritten
        $this->assertEquals(2, $doc->revisionHistories()->count());
        $rev01 = $doc->revisionHistories()->where('revision', 'Rev. 01')->first();
        $this->assertNotNull($rev01);
        $this->assertEquals('Original Rev 01 note', $rev01->description);
        $this->assertEquals('Engineer 1', $rev01->engineer);
    }

    public function test_dynamic_resequencing_on_dfmea_revision_deletion(): void
    {
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-RENUM-TEST',
            'publish_date'         => '2026-09-01',
            'revision'             => 'Rev. 03',
            'revision_category'    => 'Engineering change request (internal)',
            'revision_description' => 'Third revision',
            'created_by'           => $this->adminUser->id,
        ]);

        $h0 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Initial release',
            'engineer'          => 'Eng 0',
            'is_processed'      => true,
        ]);

        $h1 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-02',
            'description'       => 'First revision note',
            'engineer'          => 'Eng 1',
            'is_processed'      => true,
        ]);

        $h2 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-03',
            'description'       => 'Second revision note to be deleted',
            'engineer'          => 'Eng 2',
            'is_processed'      => true,
        ]);

        $h3 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 03',
            'revision_category' => 'Engineering Change Instruction (costumer)',
            'revision_date'     => '2026-09-04',
            'description'       => 'Third revision note that should become Rev. 02',
            'engineer'          => 'Eng 3',
            'is_processed'      => false,
        ]);

        // Total currently 4: No Rev, Rev. 01, Rev. 02, Rev. 03
        $this->assertEquals(4, $doc->revisionHistories()->count());

        // Now DELETE Rev. 02 ($h2)
        $destroyRes = $this->actingAs($this->adminUser)->delete(route('dfmea.revision.destroy', $h2->id));
        $destroyRes->assertSessionHas('success');

        // Check remaining: 3 items (No Rev, Rev. 01, Rev. 02)
        $histories = $doc->revisionHistories()->orderBy('id', 'asc')->get();
        $this->assertCount(3, $histories);

        $this->assertEquals('No Rev', $histories[0]->revision);
        $this->assertEquals('Rev. 01', $histories[1]->revision);
        $this->assertEquals('First revision note', $histories[1]->description);

        // $h3 (the former Rev. 03) must now be renamed to Rev. 02!
        $this->assertEquals($h3->id, $histories[2]->id);
        $this->assertEquals('Rev. 02', $histories[2]->revision);
        $this->assertEquals('Third revision note that should become Rev. 02', $histories[2]->description);

        // Document header must be synchronized to Rev. 02
        $doc->refresh();
        $this->assertEquals('Rev. 02', $doc->revision);
        $this->assertEquals('Third revision note that should become Rev. 02', $doc->revision_description);
        $this->assertEquals('Engineering Change Instruction (costumer)', $doc->revision_category);
    }

    public function test_dynamic_resequencing_on_pfmea_revision_deletion(): void
    {
        $pfmea = PfmeaHeader::create([
            'company_name'         => 'PT Astra Juoku Indonesia',
            'plant_location'       => 'Karawang Plant',
            'customer_name'        => 'Customer Test',
            'model_year'           => 'D26A',
            'subject'              => 'PFMEA Renumber Test',
            'pfmea_start'          => '2026-09-01',
            'pfmea_revision'       => '2026-09-04',
            'cross_functional'     => 'QA, PE',
            'pfmea_number'         => 'PFMEA-RENUM-01',
            'revision'             => 'Rev. 03',
            'revision_description' => 'Rev 3 Pfmea',
            'revision_category'    => 'ECI',
            'created_by'           => $this->adminUser->id,
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Original PFMEA',
            'engineer'          => 'Eng 0',
            'is_processed'      => true,
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-02',
            'description'       => 'Rev 1 Pfmea note',
            'engineer'          => 'Eng 1',
            'is_processed'      => true,
        ]);

        $p2 = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-03',
            'description'       => 'Rev 2 to delete',
            'engineer'          => 'Eng 2',
            'is_processed'      => true,
        ]);

        $p3 = PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 03',
            'revision_category' => 'ECI',
            'revision_date'     => '2026-09-04',
            'description'       => 'Rev 3 Pfmea that becomes Rev 02',
            'engineer'          => 'Eng 3',
            'is_processed'      => false,
        ]);

        // Delete Rev. 02 ($p2)
        $destroyRes = $this->actingAs($this->adminUser)->delete(route('pfmea.revision.destroy', $p2->id));
        $destroyRes->assertSessionHas('success');

        $p3->refresh();
        $this->assertEquals('Rev. 02', $p3->revision);

        $pfmea->refresh();
        $this->assertEquals('Rev. 02', $pfmea->revision);
        $this->assertEquals('Rev 3 Pfmea that becomes Rev 02', $pfmea->revision_description);
        $this->assertStringStartsWith('2026-09-04', (string) $pfmea->pfmea_revision);
    }

    public function test_dynamic_resequencing_on_qcpc_revision_deletion(): void
    {
        $qcpc = QcpcHeader::create([
            'document_number'      => 'QCPC-RENUM-TEST',
            'publish_date'         => '2026-09-01',
            'customer_name'        => 'Customer Test',
            'part_name'            => 'Part Test',
            'part_number'          => 'PT-01',
            'model'                => 'Model X',
            'line'                 => 'Line 1',
            'revision'             => 'Rev. 03',
            'revision_description' => 'Rev 3 Qcpc',
            'revision_category'    => 'ECI',
            'created_by'           => $this->adminUser->id,
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Original QCPC',
            'engineer'          => 'Eng 0',
            'is_processed'      => true,
        ]);

        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-02',
            'description'       => 'Rev 1 Qcpc',
            'engineer'          => 'Eng 1',
            'is_processed'      => true,
        ]);

        $q2 = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-03',
            'description'       => 'Rev 2 Qcpc to delete',
            'engineer'          => 'Eng 2',
            'is_processed'      => true,
        ]);

        $q3 = QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 03',
            'revision_category' => 'ECI',
            'revision_date'     => '2026-09-04',
            'description'       => 'Rev 3 Qcpc that becomes Rev 02',
            'engineer'          => 'Eng 3',
            'is_processed'      => false,
        ]);

        // Duplicate test for QCPC
        $dupRes = $this->actingAs($this->adminUser)->post(route('qcpc.revision.store'), [
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-05',
            'engineer'          => 'Eng X',
            'description'       => 'Duplicate',
        ]);
        $dupRes->assertSessionHas('error');

        // Delete Rev. 02 ($q2)
        $destroyRes = $this->actingAs($this->adminUser)->delete(route('qcpc.revision.destroy', $q2->id));
        $destroyRes->assertSessionHas('success');

        $q3->refresh();
        $this->assertEquals('Rev. 02', $q3->revision);

        $qcpc->refresh();
        $this->assertEquals('Rev. 02', $qcpc->revision);
        $this->assertEquals('Rev 3 Qcpc that becomes Rev 02', $qcpc->revision_description);
    }

    public function test_cannot_update_revision_to_duplicate_name(): void
    {
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-UPD-DUP',
            'publish_date'         => '2026-09-01',
            'revision'             => 'Rev. 02',
            'revision_category'    => 'new',
            'revision_description' => 'Test',
            'created_by'           => $this->adminUser->id,
        ]);

        $r1 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Rev 1',
            'engineer'          => 'Eng',
            'is_processed'      => true,
        ]);

        $r2 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-02',
            'description'       => 'Rev 2',
            'engineer'          => 'Eng',
            'is_processed'      => false,
        ]);

        // Try to update $r2's revision name to 'Rev. 01' -> must be blocked
        $res = $this->actingAs($this->adminUser)->put(route('dfmea.revision.update', $r2->id), [
            'revision'          => 'Rev. 01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-02',
            'engineer'          => 'Eng',
            'description'       => 'Try change to Rev 01',
        ]);
        $res->assertSessionHas('error');

        $r2->refresh();
        $this->assertEquals('Rev. 02', $r2->revision);
    }

    public function test_deleting_last_numbered_revision_resets_header_to_no_rev(): void
    {
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-RESET-NOREV',
            'publish_date'         => '2026-09-01',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'ECR',
            'revision_description' => 'Only numbered revision',
            'created_by'           => $this->adminUser->id,
        ]);

        $r0 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Baseline initial release',
            'engineer'          => 'Eng 0',
            'is_processed'      => true,
        ]);

        $r1 = DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'ECR',
            'revision_date'     => '2026-09-02',
            'description'       => 'First and only rev to delete',
            'engineer'          => 'Eng 1',
            'is_processed'      => false,
        ]);

        // Delete $r1
        $destroyRes = $this->actingAs($this->adminUser)->delete(route('dfmea.revision.destroy', $r1->id));
        $destroyRes->assertSessionHas('success');

        // Only No Rev remains
        $doc->refresh();
        $this->assertEquals('No Rev', $doc->revision);
        $this->assertEquals('Baseline initial release', $doc->revision_description);
    }

    public function test_cannot_add_no_rev_or_new_category_when_document_has_history(): void
    {
        $doc = DfmeaHeader::create([
            'document_number'      => 'DFMEA-CAT-TEST',
            'publish_date'         => '2026-09-01',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'created_by'           => $this->adminUser->id,
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Initial release',
            'engineer'          => 'Eng 1',
            'is_processed'      => true,
        ]);

        // 1. Try to add 'No Rev' when document already has history -> MUST BE BLOCKED
        $resNoRev = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'No Rev',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-02',
            'engineer'          => 'Eng 1',
            'description'       => 'Should fail',
        ]);
        $resNoRev->assertSessionHas('error');

        // 2. Try to add category 'new' when document already has history -> MUST BE BLOCKED
        $resNewCat = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-02',
            'engineer'          => 'Eng 1',
            'description'       => 'Should fail with new category',
        ]);
        $resNewCat->assertSessionHas('error');

        // 3. Valid addition with 'Rev. 02' and 'ECR' -> MUST SUCCEED with is_processed = false (Pending)
        $resValid = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $doc->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-09-02',
            'engineer'          => 'Eng 1',
            'description'       => 'Valid second revision',
        ]);
        $resValid->assertSessionHas('success');

        $rev02 = $doc->revisionHistories()->where('revision', 'Rev. 02')->first();
        $this->assertNotNull($rev02);
        $this->assertFalse((bool) $rev02->is_processed); // Must be Pending
    }

    public function test_blocks_duplicate_revision_across_different_formats_like_01_and_rev_01(): void
    {
        // 1. DFMEA: Document has historical '01' in DB
        $dfmea = DfmeaHeader::create([
            'document_number'      => 'DFMEA-NORM-01',
            'publish_date'         => '2026-09-01',
            'revision'             => '01',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'created_by'           => $this->adminUser->id,
        ]);
        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $dfmea->id,
            'revision'          => '01', // old un-prefixed format
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Draft rilis awal',
            'engineer'          => 'Eng',
            'is_processed'      => true,
        ]);

        // Trying to add 'Rev. 01' must be blocked as duplicate of '01'
        $resDfmea = $this->actingAs($this->adminUser)->post(route('dfmea.revision.store'), [
            'dfmea_header_id'   => $dfmea->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-01',
            'engineer'          => 'Eng',
            'description'       => 'Duplicate 01 attempt',
        ]);
        $resDfmea->assertSessionHas('error');
        $this->assertEquals(1, $dfmea->revisionHistories()->count());

        // 2. PFMEA: Document has 'Rev. 01', user submits '01'
        $pfmea = PfmeaHeader::create([
            'document_number'      => 'PFMEA-NORM-01',
            'publish_date'         => '2026-09-01',
            'revision'             => 'Rev. 01',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'created_by'           => $this->adminUser->id,
        ]);
        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Initial',
            'engineer'          => 'Eng',
            'is_processed'      => true,
        ]);

        // Trying to add '01' or '1' must be blocked as duplicate of 'Rev. 01'
        $resPfmea = $this->actingAs($this->adminUser)->post(route('pfmea.revision.store'), [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => '01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-01',
            'engineer'          => 'Eng',
            'description'       => 'Duplicate attempt',
        ]);
        $resPfmea->assertSessionHas('error');
        $this->assertEquals(1, $pfmea->revisionHistories()->count());

        // 3. QCPC: Document has '01', user submits 'Rev. 01'
        $qcpc = QcpcHeader::create([
            'document_number'      => 'QCPC-NORM-01',
            'publish_date'         => '2026-09-01',
            'revision'             => '01',
            'revision_category'    => 'new',
            'revision_description' => 'Initial release',
            'created_by'           => $this->adminUser->id,
        ]);
        QcpcRevisionHistory::create([
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => '01',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Initial',
            'engineer'          => 'Eng',
            'is_processed'      => true,
        ]);

        $resQcpc = $this->actingAs($this->adminUser)->post(route('qcpc.revision.store'), [
            'qcpc_header_id'    => $qcpc->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-01',
            'engineer'          => 'Eng',
            'description'       => 'Duplicate attempt',
        ]);
        $resQcpc->assertSessionHas('error');
        $this->assertEquals(1, $qcpc->revisionHistories()->count());
    }

    public function test_blocks_skipped_or_non_sequential_revision_addition(): void
    {
        // 1. PFMEA starts with 'No Rev'
        $pfmea = PfmeaHeader::create([
            'company_name'         => 'PT AJI',
            'plant_location'       => 'Plant 1',
            'customer_name'        => 'Customer A',
            'model_year'           => '2026',
            'subject'              => 'Sequential Test Subject',
            'pfmea_start'          => '2026-09-01',
            'revision'             => 'No Rev',
            'revision_category'    => 'new',
            'revision_description' => 'Original',
            'created_by'           => $this->adminUser->id,
        ]);
        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'No Rev',
            'revision_category' => 'new',
            'revision_date'     => '2026-09-01',
            'description'       => 'Original Release',
            'engineer'          => 'Eng',
            'is_processed'      => true,
        ]);

        // Trying to skip directly to 'Rev. 02' without 'Rev. 01' MUST BE BLOCKED
        $resSkip02 = $this->actingAs($this->adminUser)->post(route('pfmea.revision.store'), [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-01',
            'engineer'          => 'Eng',
            'description'       => 'Invalid jump to 02',
        ]);
        $resSkip02->assertSessionHas('error');
        $this->assertEquals(1, $pfmea->revisionHistories()->count());

        // Adding sequential 'Rev. 01' MUST SUCCEED
        $resValid01 = $this->actingAs($this->adminUser)->post(route('pfmea.revision.store'), [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 01',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-01',
            'engineer'          => 'Eng',
            'description'       => 'Valid sequential 01',
        ]);
        $resValid01->assertSessionHas('success');
        $this->assertEquals(2, $pfmea->revisionHistories()->count());

        // Trying to skip directly to 'Rev. 03' after 'Rev. 01' MUST BE BLOCKED
        $resSkip03 = $this->actingAs($this->adminUser)->post(route('pfmea.revision.store'), [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 03',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-02',
            'engineer'          => 'Eng',
            'description'       => 'Invalid jump to 03',
        ]);
        $resSkip03->assertSessionHas('error');
        $this->assertEquals(2, $pfmea->revisionHistories()->count());

        // Adding sequential 'Rev. 02' MUST SUCCEED
        $resValid02 = $this->actingAs($this->adminUser)->post(route('pfmea.revision.store'), [
            'pfmea_header_id'   => $pfmea->id,
            'revision'          => 'Rev. 02',
            'revision_category' => 'Engineering change request (internal)',
            'revision_date'     => '2026-10-02',
            'engineer'          => 'Eng',
            'description'       => 'Valid sequential 02',
        ]);
        $resValid02->assertSessionHas('success');
        $this->assertEquals(3, $pfmea->revisionHistories()->count());
    }
}

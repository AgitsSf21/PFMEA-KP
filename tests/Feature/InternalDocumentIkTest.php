<?php

namespace Tests\Feature;

use App\Models\InternalDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InternalDocumentIkTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function it_displays_the_ik_catalog_page_with_imported_data()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();

        $response = $this->actingAs($this->user)->get(route('internal-doc.ik.index'));
        $response->assertStatus(200);
        $response->assertSee('AJI/IK/03-QMS/06');
        $response->assertSee('PENARIKAN DOCUMENT TECHNICAL');

        if ($doc) {
            $response->assertSee(route('internal-doc.ik.show', $doc->id));
        }
    }

    /** @test */
    public function it_displays_the_ik_show_page_matching_technical_document()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $response = $this->actingAs($this->user)->get(route('internal-doc.ik.show', $doc));
        $response->assertStatus(200);
        $response->assertSee('Instruksi Kerja (IK) Detail');
        $response->assertSee('AJI/IK/03-QMS/06');
        $response->assertSee('PENARIKAN DOCUMENT TECHNICAL');
        $response->assertSee('TUJUAN (PURPOSE)', false);
        $response->assertSee('RUANG LINGKUP (SCOPE)', false);
        $response->assertSee('ALUR PROSES & RINCIAN LANGKAH KERJA', false);
    }

    /** @test */
    public function it_returns_json_details_for_the_interactive_modal()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $response = $this->actingAs($this->user)->getJson(route('internal-doc.ik.show', $doc));
        $response->assertStatus(200);
        $response->assertJson([
            'document_number' => 'AJI/IK/03-QMS/06',
            'title'           => 'PENARIKAN DOCUMENT TECHNICAL',
        ]);
        $json = $response->json();
        $this->assertCount(9, $json['steps']);
    }

    /** @test */
    public function it_allows_downloading_the_ik_excel_file()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $response = $this->actingAs($this->user)->get(route('internal-doc.ik.download', $doc));
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_upload_and_parse_an_excel_file_dynamically()
    {
        $sourcePath = base_path('06. IK Penarikan Document Technical (2).xlsx');
        if (!file_exists($sourcePath)) {
            $this->markTestSkipped('Source file not found');
        }

        $uploadedFile = new UploadedFile(
            $sourcePath,
            'Test_IK_Upload.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($this->user)->post(route('internal-doc.ik.upload'), [
            'file' => $uploadedFile,
        ]);

        $response->assertRedirect(route('internal-doc.ik.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('internal_documents', [
            'document_number' => 'AJI/IK/03-QMS/06',
            'type'            => 'IK',
        ]);
    }

    /** @test */
    public function it_displays_the_ik_edit_page()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $response = $this->actingAs($this->user)->get(route('internal-doc.ik.edit', $doc));
        $response->assertStatus(200);
        $response->assertSee('Edit Dokumen Instruksi Kerja (IK)');
        $response->assertSee($doc->document_number);
        $response->assertSee('PT. Astra Juoku Indonesia');
        $response->assertSee('Tandai Perubahan ini sebagai Revisi Baru?');
    }

    /** @test */
    public function it_updates_ik_content_without_revision_trigger()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $initialRevision = $doc->revision;
        $initialHistoryCount = count($doc->change_history ?? []);

        $response = $this->actingAs($this->user)->put(route('internal-doc.ik.update', $doc), [
            'process_name' => 'Custom Support Process',
            'purpose'      => 'Tujuan revisi konten unit test',
            'scope'        => 'Ruang lingkup pengujian',
            'definitions'  => [
                ['term' => 'Term A', 'definition' => 'Def A'],
                ['term' => 'Term B', 'definition' => 'Def B'],
            ],
            'reference_documents' => [
                ['name' => 'Doc Ref 1', 'number' => 'REF-001', 'standard' => 'IATF 16949'],
            ],
            'steps' => [
                [
                    'title'             => 'Langkah Pertama Pengujian',
                    'description'       => 'Deskripsi pengujian langkah 1',
                    'is_decision'       => 0,
                    'pic'               => 'RND Tester',
                    'related_documents' => 'Form Test 1',
                ],
                [
                    'title'             => 'Apakah verifikasi berhasil?',
                    'description'       => 'Evaluasi hasil pengujian',
                    'is_decision'       => 1,
                    'pic'               => 'QC Tester',
                    'related_documents' => '-',
                ],
            ],
            'is_revision' => 0,
        ]);

        $response->assertRedirect(route('internal-doc.ik.show', $doc));
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('Custom Support Process', $doc->process_name);
        $this->assertEquals('Tujuan revisi konten unit test', $doc->purpose);
        $this->assertEquals($initialRevision, $doc->revision);
        $this->assertCount($initialHistoryCount, $doc->change_history ?? []);
        $this->assertCount(2, $doc->definitions);
        $this->assertCount(1, $doc->reference_documents);
        $this->assertCount(2, $doc->steps);
        $this->assertTrue($doc->steps[1]['is_decision']);
    }

    /** @test */
    public function it_updates_ik_content_with_automatic_revision_trigger()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $initialHistoryCount = count($doc->change_history ?? []);

        $response = $this->actingAs($this->user)->put(route('internal-doc.ik.update', $doc), [
            'purpose'          => 'Tujuan update dengan revisi baru',
            'is_revision'      => 1,
            'new_revision'     => 'Rev 02',
            'revision_date'    => '2026-05-10',
            'revision_details' => 'Penyesuaian prosedur pengujian otomatis',
        ]);

        $response->assertRedirect(route('internal-doc.ik.show', $doc));
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('02', $doc->revision);
        $this->assertEquals('2026-05-10', $doc->effective_date->format('Y-m-d'));
        $this->assertCount($initialHistoryCount + 1, $doc->change_history);
        $histories = $doc->change_history;
        $lastHistory = end($histories);
        $this->assertEquals('Rev 02', $lastHistory['revision']);
        $this->assertEquals('Penyesuaian prosedur pengujian otomatis', $lastHistory['details']);
    }

    /** @test */
    public function it_adds_standalone_revision_entry_via_modal()
    {
        $doc = InternalDocument::where('document_number', 'AJI/IK/03-QMS/06')->first();
        if (!$doc) {
            $this->markTestSkipped('Sample doc not seeded');
        }

        $initialHistoryCount = count($doc->change_history ?? []);

        $response = $this->actingAs($this->user)->post(route('internal-doc.ik.revision.store', $doc), [
            'revision' => 'Rev 03',
            'date'     => '2026-06-01',
            'details'  => 'Catatan revisi mandiri dari modal detail',
        ]);

        $response->assertRedirect(route('internal-doc.ik.show', $doc));
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('03', $doc->revision);
        $this->assertEquals('2026-06-01', $doc->effective_date->format('Y-m-d'));
        $this->assertCount($initialHistoryCount + 1, $doc->change_history);
        $histories = $doc->change_history;
        $lastHistory = end($histories);
        $this->assertEquals('Rev 03', $lastHistory['revision']);
        $this->assertEquals('Catatan revisi mandiri dari modal detail', $lastHistory['details']);
    }
}

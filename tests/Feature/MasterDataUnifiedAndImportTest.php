<?php

namespace Tests\Feature;

use App\Models\MasterCategory;
use App\Models\MasterCustomer;
use App\Models\MasterPart;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class MasterDataUnifiedAndImportTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function it_displays_unified_master_data_hub()
    {
        $response = $this->actingAs($this->user)->get('/claim/manage-data');
        $response->assertStatus(200);
        $response->assertViewIs('manage-data.index');
        $response->assertViewHasAll(['categories', 'customers', 'parts', 'lines']);
        $response->assertSee('Master Data Part');
        $response->assertSee('Part No Customer');
        $response->assertSee('SKU');
        $response->assertSee('Line');
    }

    /** @test */
    public function it_renders_legacy_customer_and_part_index_via_unified_hub()
    {
        $resCust = $this->actingAs($this->user)->get('/claim/manage-data/customers');
        $resCust->assertStatus(200);
        $resCust->assertViewIs('manage-data.index');

        $resPart = $this->actingAs($this->user)->get('/claim/manage-data/parts');
        $resPart->assertStatus(200);
        $resPart->assertViewIs('manage-data.index');
    }

    /** @test */
    public function it_downloads_clean_excel_template_matching_datapart_fg()
    {
        $response = $this->actingAs($this->user)->get('/claim/manage-data/download-template');
        $response->assertStatus(200);
        $response->assertHeader('content-disposition');

        // Capture downloaded file stream
        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_') . '.xlsx';
        file_put_contents($tempPath, $response->streamedContent());

        $this->assertFileExists($tempPath);
        $spreadsheet = IOFactory::load($tempPath);
        $sheet = $spreadsheet->getActiveSheet();

        $this->assertEquals('SKU', $sheet->getCell('A1')->getValue());
        $this->assertEquals('Part No Customer', $sheet->getCell('B1')->getValue());
        $this->assertEquals('Part Name', $sheet->getCell('C1')->getValue());
        $this->assertEquals('Model', $sheet->getCell('D1')->getValue());
        $this->assertEquals('Line', $sheet->getCell('E1')->getValue());
        $this->assertEquals('Customer', $sheet->getCell('F1')->getValue());

        @unlink($tempPath);
    }

    /** @test */
    public function it_imports_datapart_fg_excel_with_replace_mode()
    {
        $excelPath = database_path('seeders/data/Datapart FG.xlsx');
        if (!file_exists($excelPath)) {
            $this->markTestSkipped('Datapart FG.xlsx not found.');
        }

        $uploadedFile = new UploadedFile(
            $excelPath,
            'Datapart FG.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($this->user)->postJson('/claim/manage-data/import-excel', [
            'file' => $uploadedFile,
            'mode' => 'replace',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'stats' => ['customers', 'parts', 'mode'],
        ]);
        $response->assertJson([
            'success' => true,
            'stats'   => [
                'mode' => 'replace',
            ],
        ]);

        // Verify customers and parts with SKU and Line were created
        $this->assertGreaterThan(0, MasterCustomer::count());
        $this->assertGreaterThan(0, MasterPart::count());

        $firstWithSku = MasterPart::whereNotNull('sku')->first();
        $this->assertNotNull($firstWithSku);
        $this->assertNotEmpty($firstWithSku->sku);
    }

    /** @test */
    public function it_imports_datapart_fg_excel_with_append_mode()
    {
        $excelPath = database_path('seeders/data/Datapart FG.xlsx');
        if (!file_exists($excelPath)) {
            $this->markTestSkipped('Datapart FG.xlsx not found.');
        }

        $uploadedFile = new UploadedFile(
            $excelPath,
            'Datapart FG.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($this->user)->postJson('/claim/manage-data/import-excel', [
            'file' => $uploadedFile,
            'mode' => 'append',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }
}

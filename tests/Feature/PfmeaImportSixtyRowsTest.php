<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Session;

class PfmeaImportSixtyRowsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_import_pfmea_60_rows()
    {
        $this->withoutMiddleware();

        // 1. Dapatkan user pembuat PFMEA (Hadiid)
        $user = User::where('username', 'hadiid.p')->first() ?? User::factory()->create([
            'username' => 'hadiid.p',
            'name' => 'Hadiid Putra Lokananta'
        ]);

        $this->actingAs($user);

        // 2. Buat file Excel Dummy berisi 60 baris data
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // KOP
        $sheet->setCellValue('D4', 'PT JUOKU INDONESIA');
        $sheet->setCellValue('D5', 'KARAWANG');
        $sheet->setCellValue('D6', 'TOYOTA');
        $sheet->setCellValue('D7', '2026');
        
        $sheet->setCellValue('N4', 'TEST 60 ROWS');
        $sheet->setCellValue('N5', '2026-10-10');
        $sheet->setCellValue('N6', '2026-10-10');
        $sheet->setCellValue('N7', 'Tim A');
        
        $sheet->setCellValue('AA5', 'PFMEA/TEST/001');
        $sheet->setCellValue('AA6', 'Hadiid');
        $sheet->setCellValue('AA7', 'Confidential');

        // Header Kolom
        $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF'];
        foreach ($columns as $col) {
            $sheet->setCellValue($col . '10', 'HEADER');
        }

        // 60 Baris Data (Row 11 to 70)
        for ($i = 11; $i <= 70; $i++) {
            $rowNum = $i - 10;
            // Kita isi secara acak di beberapa kolom agar mendeteksi baris tidak kosong
            $sheet->setCellValue('C'.$i, 'Process Item ' . $rowNum);
            $sheet->setCellValue('D'.$i, 'Step ' . $rowNum);
            $sheet->setCellValue('K'.$i, 5); // Severity
            $sheet->setCellValue('P'.$i, 'AP ' . $rowNum); // AP
        }

        // Simpan Excel
        $tempExcelPath = storage_path('app/temp_pfmea_60_rows.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempExcelPath);

        // Bungkus sebagai UploadedFile
        $file = new UploadedFile($tempExcelPath, 'test_60_rows.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        // 3. Hit Endpoint Upload
        $response = $this->post(route('pfmea.storeExcel'), [
            'file' => $file
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect(route('pfmea.create_excel'));
        
        // 4. Pastikan session berisi tepat 60 data
        $detailsInSession = Session::get('pfmea_details');
        $this->assertNotNull($detailsInSession);
        $this->assertCount(60, $detailsInSession);

        // 5. Hit Endpoint Confirm Save
        $responseSave = $this->post(route('pfmea.storeExcel'), [
            'confirm_save' => 1
        ]);

        $responseSave->assertRedirect(route('pfmea.index'));

        // 6. Cek Database
        $header = PfmeaHeader::where('pfmea_number', 'PFMEA/TEST/001')->first();
        $this->assertNotNull($header);

        $processesCount = PfmeaProcess::where('pfmea_header_id', $header->id)->count();
        $failuresCount = PfmeaFailures::where('pfmea_header_id', $header->id)->count();

        // Harapannya 60 karena ada 60 baris data
        $this->assertEquals(60, $processesCount, "Database processes harus berjumlah 60");
        $this->assertEquals(60, $failuresCount, "Database failures harus berjumlah 60");

        // Cleanup
        @unlink($tempExcelPath);
    }
}

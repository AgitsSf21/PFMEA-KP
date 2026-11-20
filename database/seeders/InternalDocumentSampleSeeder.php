<?php

namespace Database\Seeders;

use App\Models\InternalDocument;
use App\Models\User;
use App\Services\InternalDocumentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class InternalDocumentSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = base_path('06. IK Penarikan Document Technical (2).xlsx');

        if (File::exists($filePath)) {
            $service = new InternalDocumentService();
            $doc = $service->importIkFromExcel($filePath, '06. IK Penarikan Document Technical (2).xlsx');

            // Sanitize imported document
            $scope = str_replace('PT Astra Juoku Indonesia', 'PT X', $doc->scope ?? '');
            $docNum = str_replace('AJI/', 'DOC/', $doc->document_number ?? '');
            $refs = $doc->reference_documents;
            if (is_array($refs)) {
                foreach ($refs as &$ref) {
                    $ref['standard'] = str_replace('Internal AJI', 'Internal PT X', $ref['standard'] ?? '');
                    $ref['number'] = str_replace('AJI/', 'DOC/', $ref['number'] ?? '');
                }
            }
            $doc->update([
                'document_number'     => $docNum,
                'scope'               => $scope,
                'reference_documents' => $refs,
            ]);

            if (isset($this->command)) {
                $this->command->info("Berhasil mengimpor IK dari Excel: {$doc->document_number} - {$doc->title}");
            }
            return;
        }

        // Siapkan file storage fisik agar fitur download & upload bekerja 100%
        $relPath = 'internal_documents/06_IK_Penarikan_Document_Technical.xlsx';
        $fullStoragePath = storage_path('app/public/' . $relPath);

        if (!File::exists(dirname($fullStoragePath))) {
            File::makeDirectory(dirname($fullStoragePath), 0755, true);
        }

        if (!File::exists($fullStoragePath) || !File::exists($filePath)) {
            $spreadsheet = new Spreadsheet();
            $sheet1 = $spreadsheet->getActiveSheet();
            $sheet1->setTitle('Technical Document');
            $sheet1->setCellValue('H4', 'PENARIKAN DOCUMENT TECHNICAL');
            $sheet1->setCellValue('AA2', 'DOC/IK/03-QMS/06');
            $sheet1->setCellValue('AA3', '2024-01-15');
            $sheet1->setCellValue('AA4', '01');
            $sheet1->setCellValue('AA5', 'Support Process');
            $sheet1->setCellValue('AE6', 'Dept Head');
            $sheet1->setCellValue('AI6', 'QMS');
            $sheet1->setCellValue('AM6', 'RND');

            $sheet1->setCellValue('E9', 'Sebagai pedoman dan instruksi kerja dalam penarikan dokumen technical yang sudah tidak berlaku (obsolete) agar tidak terjadi penggunaan dokumen yang salah di area produksi dan operasional.');
            $sheet1->setCellValue('C24', '1.');
            $sheet1->setCellValue('D24', 'Seluruh area Engineering dan R&D PT X');
            $sheet1->setCellValue('C25', '2.');
            $sheet1->setCellValue('D25', 'Departemen Quality Assurance, Production, dan PPIC yang menggunakan technical document');

            $sheet1->setCellValue('F40', 'Dokumen Technical');
            $sheet1->setCellValue('N40', 'Dokumen teknik yang meliputi Drawing, Part List, WI, dan standar spesifikasi produk.');
            $sheet1->setCellValue('F41', 'Obsolete');
            $sheet1->setCellValue('N41', 'Kondisi dokumen yang telah ditarik dan tidak berlaku lagi karena adanya revisi baru.');
            $sheet1->setCellValue('F42', 'PCR / ECR');
            $sheet1->setCellValue('N42', 'Process Change Request / Engineering Change Request sebagai dasar perubahan dokumen.');

            $sheet1->setCellValue('E58', 'Prosedur Pengendalian Dokumen');
            $sheet1->setCellValue('L58', 'SOP/03-QMS/01');
            $sheet1->setCellValue('S58', 'IATF 16949:2016');

            $sheet1->setCellValue('E59', 'IK Distribusi Dokumen Technical');
            $sheet1->setCellValue('L59', 'DOC/IK/03-QMS/05');
            $sheet1->setCellValue('S59', 'Internal PT X');

            $sheet1->setCellValue('E60', 'Form Penarikan Dokumen Obsolete');
            $sheet1->setCellValue('L60', 'FRM/03-QMS/06-01');
            $sheet1->setCellValue('S60', 'Internal PT X');

            $sheet1->setCellValue('B74', '15-Jan-24');
            $sheet1->setCellValue('I74', '01');
            $sheet1->setCellValue('O74', 'Terbitan pertama instruksi kerja penarikan dokumen technical.');

            // Sheet 2: Alur Proses & Rincian Langkah Kerja
            $sheet2 = $spreadsheet->createSheet();
            $sheet2->setTitle('Alur & Rincian');
            $stepsData = [
                1 => ['Identifikasi dan verifikasi dokumen technical yang akan ditarik.', 'Staff RND / Engineering'],
                2 => ['Memeriksa status dokumen terkini di sistem dan menentukan departemen penerima dokumen yang harus ditarik.', 'Document Controller / QMS'],
                3 => ['Mengevaluasi kelayakan penarikan. Apakah penarikan dapat dilanjutkan sesuai jadwal distribusi dokumen baru?', 'Section Head RND'],
                4 => ['Mendapatkan persetujuan penarikan dokumen dari Dept Head Engineering dan Dept Head pemakai dokumen.', 'Dept Head Engineering'],
                5 => ['Mengirimkan notifikasi dan Form Penarikan Dokumen Obsolete ke PIC masing-masing departemen terkait.', 'Document Controller'],
                6 => ['Mengambil fisik dokumen hardcopy yang sudah obsolete dari area kerja dan menggantinya dengan dokumen revisi terbaru.', 'PIC Departemen / Document Controller'],
                7 => ['Melakukan verifikasi di lapangan apakah seluruh copy dokumen obsolete sudah ditarik secara efektif dan tidak ada yang tertinggal.', 'QA / QMS Auditor'],
                8 => ['Jika masih ada dokumen yang belum ditarik, lakukan koordinasi khusus dan penelusuran sampai tuntas.', 'Document Controller & PIC Dept'],
                9 => ['Memberikan stempel OBSOLETE pada master dokumen lama, mencatat di Master List Dokumen, dan mengarsipkan dokumen obsolete.', 'Document Controller'],
            ];

            $rowIdx = 14;
            foreach ($stepsData as $sNum => $sInfo) {
                $sheet2->setCellValue('AC' . $rowIdx, $sNum);
                $sheet2->setCellValue('AD' . $rowIdx, $sInfo[0]);
                $rowIdx++;
                $sheet2->setCellValue('AD' . $rowIdx, 'PIC: ' . $sInfo[1]);
                $rowIdx += 2;
            }

            $writer = new Xlsx($spreadsheet);
            if (!File::exists($fullStoragePath)) {
                $writer->save($fullStoragePath);
            }
            if (!File::exists($filePath)) {
                $writer->save($filePath);
            }
        }

        // Default Seeder 1 Dokumen IK Resmi (Standar PT. Astra Juoku Indonesia)
        $user = User::first();

        $steps = [
            [
                'step_number' => 1,
                'title' => 'Identifikasi dan verifikasi dokumen technical yang akan ditarik',
                'description' => 'Menerima informasi perubahan dari PCR/ECR dan mengidentifikasi dokumen technical yang menjadi obsolete.',
                'pic' => 'Staff RND / Engineering',
                'related_documents' => 'PCR / ECR, Document Technical Obsolete',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 2,
                'title' => 'Verifikasi status dan kebutuhan penarikan',
                'description' => 'Memeriksa status dokumen terkini di sistem dan menentukan departemen penerima dokumen yang harus ditarik.',
                'pic' => 'Document Controller / QMS',
                'related_documents' => 'Dokumen technical update, Document Technical Obsolete',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 3,
                'title' => 'Penarikan dapat dilanjutkan?',
                'description' => 'Mengevaluasi kelayakan penarikan. Apakah penarikan dapat dilanjutkan sesuai jadwal distribusi dokumen baru?',
                'pic' => 'Section Head RND',
                'related_documents' => '-',
                'is_decision' => true,
                'decision_label' => 'Penarikan dapat dilanjutkan?',
            ],
            [
                'step_number' => 4,
                'title' => 'Persetujuan Penarikan',
                'description' => 'Mendapatkan persetujuan penarikan dokumen dari Dept Head Engineering dan Dept Head pemakai dokumen.',
                'pic' => 'Dept Head Engineering',
                'related_documents' => '-',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 5,
                'title' => 'Pemberitahuan Penarikan',
                'description' => 'Mengirimkan notifikasi dan Form Penarikan Dokumen Obsolete ke PIC masing-masing departemen terkait.',
                'pic' => 'Document Controller',
                'related_documents' => 'Form Penarikan Dokumen Obsolete',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 6,
                'title' => 'Pelaksanaan Penarikan Dokumen',
                'description' => 'Mengambil fisik dokumen hardcopy yang sudah obsolete dari area kerja dan menggantinya dengan dokumen revisi terbaru.',
                'pic' => 'PIC Departemen / Document Controller',
                'related_documents' => 'Dokumen technical update, Document Technical Obsolete, IK Distribusi Dokumen Technical',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 7,
                'title' => 'Penarikan sudah Effective?',
                'description' => 'Melakukan verifikasi di lapangan apakah seluruh copy dokumen obsolete sudah ditarik secara efektif dan tidak ada yang tertinggal.',
                'pic' => 'QA / QMS Auditor',
                'related_documents' => 'Form Penarikan Dokumen Obsolete',
                'is_decision' => true,
                'decision_label' => 'Penarikan sudah Effective?',
            ],
            [
                'step_number' => 8,
                'title' => 'Tindak lanjut kekurangan penarikan',
                'description' => 'Jika masih ada dokumen yang belum ditarik, lakukan koordinasi khusus dan penelusuran sampai tuntas.',
                'pic' => 'Document Controller & PIC Dept',
                'related_documents' => '-',
                'is_decision' => false,
                'decision_label' => null,
            ],
            [
                'step_number' => 9,
                'title' => 'Pembaruan status & pengarsipan dokumen',
                'description' => 'Memberikan stempel OBSOLETE pada master dokumen lama, mencatat di Master List Dokumen, dan mengarsipkan dokumen obsolete.',
                'pic' => 'Document Controller',
                'related_documents' => 'Master List Dokumen',
                'is_decision' => false,
                'decision_label' => null,
            ],
        ];

        $definitions = [
            ['term' => 'Dokumen Technical', 'definition' => 'Dokumen teknik yang meliputi Drawing, Part List, WI, dan standar spesifikasi produk.'],
            ['term' => 'Obsolete', 'definition' => 'Kondisi dokumen yang telah ditarik dan tidak berlaku lagi karena adanya revisi baru.'],
            ['term' => 'PCR / ECR', 'definition' => 'Process Change Request / Engineering Change Request sebagai dasar perubahan dokumen.'],
        ];

        $references = [
            ['name' => 'Prosedur Pengendalian Dokumen', 'number' => 'SOP/03-QMS/01', 'standard' => 'IATF 16949:2016'],
            ['name' => 'IK Distribusi Dokumen Technical', 'number' => 'AJI/IK/03-QMS/05', 'standard' => 'Internal AJI'],
            ['name' => 'Form Penarikan Dokumen Obsolete', 'number' => 'FRM/03-QMS/06-01', 'standard' => 'Internal AJI'],
        ];

        $changeHistory = [
            [
                'date' => '2024-01-15',
                'revision' => '01',
                'details' => 'Terbitan pertama instruksi kerja penarikan dokumen technical.',
            ],
        ];

        $doc = InternalDocument::updateOrCreate(
            [
                'type' => 'IK',
                'document_number' => 'AJI/IK/03-QMS/06',
            ],
            [
                'title'               => 'PENARIKAN DOCUMENT TECHNICAL',
                'process_name'        => 'Support Process',
                'revision'            => '01',
                'effective_date'      => '2024-01-15',
                'status'              => 'Active',
                'approved_by'         => 'Dept Head',
                'checked_by'          => 'QMS',
                'prepared_by'         => 'RND',
                'purpose'             => 'Sebagai pedoman dan instruksi kerja dalam penarikan dokumen technical yang sudah tidak berlaku (obsolete) agar tidak terjadi penggunaan dokumen yang salah di area produksi dan operasional.',
                'scope'               => "1. Seluruh area Engineering dan R&D PT Astra Juoku Indonesia\n2. Departemen Quality Assurance, Production, dan PPIC yang menggunakan technical document",
                'definitions'         => $definitions,
                'reference_documents' => $references,
                'steps'               => $steps,
                'change_history'      => $changeHistory,
                'file_path'           => $relPath,
                'original_filename'   => '06. IK Penarikan Document Technical (2).xlsx',
                'created_by'          => $user ? $user->id : null,
            ]
        );

        if (isset($this->command)) {
            $this->command->info("Berhasil membuat seeder IK: {$doc->document_number} - {$doc->title}");
        }
    }
}

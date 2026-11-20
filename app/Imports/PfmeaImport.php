<?php

namespace App\Imports;

use App\Models\PfmeaFailures;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PfmeaImport implements ToCollection
{
    protected $filePath;
    protected $documentId;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    public function collection(Collection $rows)
    {
        /** ===============================
         *  READ HEADER (CELL BASED)
         *  =============================== */
        $spreadsheet = IOFactory::load($this->filePath);
        $sheet = $spreadsheet->getActiveSheet();

        $document = PfmeaHeader::create([
            'company_name' => $sheet->getCell('B4')->getValue(),
            'plant_location' => $sheet->getCell('B5')->getValue(),
            'customer_name' => $sheet->getCell('B6')->getValue(),
            'model_year_platform' => $sheet->getCell('B7')->getValue(),
            'subject' => $sheet->getCell('F4')->getValue(),
            'pfmea_start_date' => $sheet->getCell('F5')->getValue(),
            'pfmea_revision_date' => $sheet->getCell('F6')->getValue(),
            'cross_functional_team' => $sheet->getCell('F7')->getValue(),
            'status' => 'Draft',
            'created_by' => auth()->id(),
        ]);

        /** ===============================
         *  READ DETAIL TABLE (ROW BASED)
         *  =============================== */
        foreach ($rows as $index => $row) {

            // Skip header rows
            if ($index < 9 || empty($row[0])) {
                continue;
            }

            $process = PfmeaProcess::create([
                'pfmea_header_id' => $document->id,
                'process_step' => $row[0],
                'process_work_element' => $row[1],
                'function_of_process' => $row[2],
                'function_of_product' => $row[3],
            ]);

            PfmeaFailures::create([
                'pfmea_header_id' => $process->id,
                'failure_mode' => $row[4],
                'failure_effect' => $row[5],
                'severity' => $row[6],
                'failure_cause' => $row[7],
                'occurrence' => $row[8],
                'current_prevention_control' => $row[9],
                'current_detection_control' => $row[10],
                'detection' => $row[11],
                'rpn' => $row[12],
                'recommended_action' => $row[13],
                'responsible_person' => $row[14],
                'target_completion_date' => $row[15],
                'action_taken' => $row[16],
                'action_status' => $row[17],
                'new_severity' => $row[18],
                'new_occurrence' => $row[19],
                'new_detection' => $row[20],
                'new_rpn' => $row[21],
                'remark' => $row[22],
            ]);
        }
    }
}

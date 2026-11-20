<?php

namespace App\Http\Controllers\Pica;

use App\Http\Controllers\Controller;
use App\Models\Pica;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class PicaExportController extends Controller
{
    // =========================================================
    // EXPORT PICA DOCUMENT TO EXCEL (.XLSX)
    // =========================================================
    public function exportExcel($id)
    {
        $pica = Pica::with([
            'details',
            'evidences',
            'claimApprovals.user',
            'claimApprovals.master',
        ])->findOrFail($id);

        if (!PicaController::canUserExportExcel(auth()->user(), $pica, true)) {
            abort(403, 'Akses Ditolak: Dokumen Excel hanya dapat diunduh oleh pembuat dokumen. Anda dapat mengunduh format PDF.');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('PICA Document');

        // Orientation Landscape A4
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet->setShowGridLines(true);

        $borderThin = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCBD5E1'],
                ],
            ],
        ];

        // 1. Title (Row 1)
        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'PRODUCT IDENTIFICATION & CORRECTIVE ACTION (PICA)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0284C7'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // 2. Subtitle (Row 2)
        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', 'PT ASTRA JUOKU INDONESIA - QUALITY CLAIM & CORRECTIVE ACTION REPORT');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // 3. KOP METADATA (Rows 4-6)
        // Row 4
        $sheet->setCellValue('A4', 'Nomor PICA:');
        $sheet->setCellValue('B4', $pica->nomor_pica);
        $sheet->mergeCells('B4:C4');
        $sheet->setCellValue('D4', 'Customer:');
        $sheet->setCellValue('E4', $pica->customer ?? '-');
        $sheet->mergeCells('E4:F4');
        $sheet->setCellValue('G4', 'Part Name:');
        $sheet->setCellValue('H4', $pica->part_name ?? '-');
        $sheet->mergeCells('H4:I4');
        $sheet->setCellValue('J4', 'Part Number:');
        $sheet->setCellValue('K4', $pica->part_number ?? '-');
        $sheet->mergeCells('K4:L4');

        // Row 5
        $sheet->setCellValue('A5', 'Judul Masalah:');
        $sheet->setCellValue('B5', $pica->judul_pica);
        $sheet->mergeCells('B5:C5');
        $sheet->setCellValue('D5', 'Model / Platform:');
        $sheet->setCellValue('E5', $pica->model ?? '-');
        $sheet->mergeCells('E5:F5');
        $sheet->setCellValue('G5', 'Category / Sheet:');
        $sheet->setCellValue('H5', $pica->sheet ?? '-');
        $sheet->mergeCells('H5:I5');
        $sheet->setCellValue('J5', 'Qty Defect:');
        $sheet->setCellValue('K5', $pica->qty_defect ?? '-');
        $sheet->mergeCells('K5:L5');

        // Row 6
        $sheet->setCellValue('A6', 'Class Problem:');
        $sheet->setCellValue('B6', $pica->class_problem ?? '-');
        $sheet->mergeCells('B6:C6');
        $sheet->setCellValue('D6', 'Location:');
        $sheet->setCellValue('E6', $pica->location ?? '-');
        $sheet->mergeCells('E6:F6');
        $sheet->setCellValue('G6', 'Status Claim:');
        $sheet->setCellValue('H6', ucfirst($pica->status_claim ?? 'Open'));
        $sheet->mergeCells('H6:I6');
        $sheet->setCellValue('J6', 'Status Approval:');
        $sheet->setCellValue('K6', ucfirst($pica->approval_status ?? 'Pending'));
        $sheet->mergeCells('K6:L6');

        // Style Kop Metadata
        $sheet->getStyle('A4:L6')->applyFromArray($borderThin);
        foreach (['A4', 'D4', 'G4', 'J4', 'A5', 'D5', 'G5', 'J5', 'A6', 'D6', 'G6', 'J6'] as $cell) {
            $sheet->getStyle($cell)->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
        }

        // 4. PROBLEM DEFINITION & ROOT CAUSE (Rows 8-10)
        $sheet->mergeCells('A8:F8');
        $sheet->setCellValue('A8', '1. PROBLEM DEFINITION');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));

        $sheet->mergeCells('G8:L8');
        $sheet->setCellValue('G8', '2. ROOT CAUSE');
        $sheet->getStyle('G8')->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));

        $sheet->mergeCells('A9:F10');
        $sheet->setCellValue('A9', $pica->problem_definition ?: '-');
        $sheet->getStyle('A9:F10')->applyFromArray($borderThin);
        $sheet->getStyle('A9')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $sheet->mergeCells('G9:L10');
        $sheet->setCellValue('G9', $pica->root_cause ?: '-');
        $sheet->getStyle('G9:L10')->applyFromArray($borderThin);
        $sheet->getStyle('G9')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        // 5. 5-WHY ANALYSIS (Occurs & Flow Out)
        $currentRow = 12;

        // Occurs Header
        $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", '2.1 5-WHY ANALYSIS: WHY OCCURS');
        $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));
        $currentRow++;

        $whyCols = ['Category', 'Why 1', 'Why 2', 'Why 3', 'Why 4', 'Why 5'];
        $colLetters = ['A', 'B', 'D', 'F', 'H', 'J'];
        $colSpans   = ['A', 'B:C', 'D:E', 'F:G', 'H:I', 'J:L'];

        foreach ($colSpans as $idx => $span) {
            $parts = explode(':', $span);
            if (count($parts) === 2) {
                $sheet->mergeCells("{$parts[0]}{$currentRow}:{$parts[1]}{$currentRow}");
            }
            $sheet->setCellValue("{$parts[0]}{$currentRow}", $whyCols[$idx]);
        }
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $currentRow++;

        if ($pica->whyOccurs && $pica->whyOccurs->isNotEmpty()) {
            foreach ($pica->whyOccurs as $w) {
                $sheet->setCellValue("A{$currentRow}", $w->category ?? '-');
                $sheet->mergeCells("B{$currentRow}:C{$currentRow}");
                $sheet->setCellValue("B{$currentRow}", $w->why1 ?? '-');
                $sheet->mergeCells("D{$currentRow}:E{$currentRow}");
                $sheet->setCellValue("D{$currentRow}", $w->why2 ?? '-');
                $sheet->mergeCells("F{$currentRow}:G{$currentRow}");
                $sheet->setCellValue("F{$currentRow}", $w->why3 ?? '-');
                $sheet->mergeCells("H{$currentRow}:I{$currentRow}");
                $sheet->setCellValue("H{$currentRow}", $w->why4 ?? '-');
                $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
                $sheet->setCellValue("J{$currentRow}", $w->why5 ?? '-');

                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $currentRow++;
            }
        } else {
            $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Tidak ada data Why Occurs.');
            $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $currentRow++;
        }

        $currentRow++;

        // Flow Out Header
        $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", '2.2 5-WHY ANALYSIS: WHY FLOW OUT');
        $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));
        $currentRow++;

        foreach ($colSpans as $idx => $span) {
            $parts = explode(':', $span);
            if (count($parts) === 2) {
                $sheet->mergeCells("{$parts[0]}{$currentRow}:{$parts[1]}{$currentRow}");
            }
            $sheet->setCellValue("{$parts[0]}{$currentRow}", $whyCols[$idx]);
        }
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $currentRow++;

        if ($pica->whyFlowOut && $pica->whyFlowOut->isNotEmpty()) {
            foreach ($pica->whyFlowOut as $w) {
                $sheet->setCellValue("A{$currentRow}", $w->category ?? '-');
                $sheet->mergeCells("B{$currentRow}:C{$currentRow}");
                $sheet->setCellValue("B{$currentRow}", $w->why1 ?? '-');
                $sheet->mergeCells("D{$currentRow}:E{$currentRow}");
                $sheet->setCellValue("D{$currentRow}", $w->why2 ?? '-');
                $sheet->mergeCells("F{$currentRow}:G{$currentRow}");
                $sheet->setCellValue("F{$currentRow}", $w->why3 ?? '-');
                $sheet->mergeCells("H{$currentRow}:I{$currentRow}");
                $sheet->setCellValue("H{$currentRow}", $w->why4 ?? '-');
                $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
                $sheet->setCellValue("J{$currentRow}", $w->why5 ?? '-');

                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $currentRow++;
            }
        } else {
            $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Tidak ada data Why Flow Out.');
            $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $currentRow++;
        }

        $currentRow++;

        // 6. COUNTERMEASURES
        $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", '3. COUNTERMEASURES (OCCURS & FLOW OUT)');
        $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));
        $currentRow++;

        $cmHeaders = [
            'A' => 'No',
            'B' => 'Type',
            'C' => 'Category',
            'D' => 'Description / Action Plan',
            'H' => 'PIC',
            'I' => 'Due Date',
            'J' => 'Status',
            'K' => 'Approval PIC',
            'L' => 'Evidence',
        ];
        $sheet->mergeCells("D{$currentRow}:G{$currentRow}");
        foreach ($cmHeaders as $cCol => $cTitle) {
            $sheet->setCellValue("{$cCol}{$currentRow}", $cTitle);
        }
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $currentRow++;

        $allCms = $pica->details()->whereIn('type', ['countermeasure_occurs', 'countermeasure_flow_out'])->get();
        if ($allCms->isNotEmpty()) {
            foreach ($allCms as $idx => $cm) {
                $typeLabel = $cm->type === 'countermeasure_occurs' ? 'Occurs' : 'Flow Out';
                $sheet->setCellValue("A{$currentRow}", $idx + 1);
                $sheet->setCellValue("B{$currentRow}", $typeLabel);
                $sheet->setCellValue("C{$currentRow}", $cm->category ?? '-');
                $sheet->mergeCells("D{$currentRow}:G{$currentRow}");
                $sheet->setCellValue("D{$currentRow}", $cm->description ?? '-');
                $sheet->setCellValue("H{$currentRow}", $cm->pic ?? '-');
                $sheet->setCellValue("I{$currentRow}", $cm->due_date ?? '-');
                $sheet->setCellValue("J{$currentRow}", $cm->status ?? 'Open');
                $sheet->setCellValue("K{$currentRow}", $cm->admin_action ?? 'Pending');
                $sheet->setCellValue("L{$currentRow}", $cm->evidence ? 'Attached' : '-');

                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
                $sheet->getStyle("A{$currentRow}:C{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("H{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $currentRow++;
            }
        } else {
            $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Tidak ada data countermeasure yang tercatat.');
            $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $currentRow++;
        }

        $currentRow++;

        // 7. ACTIONS & NOTES
        $sheet->mergeCells("A{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", '4. ACTION & NOTES');
        $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0369A1'));
        $currentRow++;

        $actionRows = [
            'Temporary Action'        => $pica->temporary_action ?: '-',
            'Countermeasure'          => $pica->permanent_action ?: '-',
            'Corrective Action'       => $pica->corrective_action ?: '-',
            'Notes Entity / Reviewer' => $pica->notes_entity ?: ($pica->notes_reviewer ?: '-'),
        ];
        foreach ($actionRows as $aLabel => $aVal) {
            $sheet->setCellValue("A{$currentRow}", $aLabel);
            $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
            $sheet->setCellValue("C{$currentRow}", $aVal);
            $sheet->mergeCells("C{$currentRow}:L{$currentRow}");
            $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
            $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
            $sheet->getStyle("A{$currentRow}:B{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $currentRow++;
        }

        $currentRow++;

        // 8. APPROVAL SIGNATURES (4 COLUMNS)
        $step1 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 1) ?: $pica->claimApprovals->firstWhere('step', 1)) : null;
        $step2 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 2) ?: $pica->claimApprovals->firstWhere('step', 2)) : null;
        $step3 = $pica->claimApprovals ? ($pica->claimApprovals->firstWhere('order', 3) ?: $pica->claimApprovals->firstWhere('step', 3)) : null;

        $creatorName = 'Kurniawan Sandi';
        $u1Name = $step1 && $step1->user ? $step1->user->name : 'Maulana Ahve Yunas';
        $u2Name = $step2 && $step2->user ? $step2->user->name : 'Teguh Nur Tolib';
        $u3Name = $step3 && $step3->user ? $step3->user->name : 'Agung Budiyanto';

        $s1Status = ($step1 && $step1->status === 'approved') ? 'CHECKED' : ($step1 && $step1->status ? strtoupper($step1->status) : 'PENDING');
        $s2Status = $step2 && $step2->status ? strtoupper($step2->status) : 'PENDING';
        $s3Status = $step3 && $step3->status ? strtoupper($step3->status) : 'PENDING';

        $s1Date = $step1 && $step1->acted_at ? $step1->acted_at->format('d M Y H:i') : '-';
        $s2Date = $step2 && $step2->acted_at ? $step2->acted_at->format('d M Y H:i') : '-';
        $s3Date = $step3 && $step3->acted_at ? $step3->acted_at->format('d M Y H:i') : '-';

        // Headers
        $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'Prepared By (Creator)');
        $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
        $sheet->setCellValue("D{$currentRow}", 'Checked By (Step 1)');
        $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
        $sheet->setCellValue("G{$currentRow}", 'Approved By (Step 2)');
        $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("J{$currentRow}", 'Final Approved By (Step 3)');

        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Names
        $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $creatorName);
        $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
        $sheet->setCellValue("D{$currentRow}", $u1Name);
        $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
        $sheet->setCellValue("G{$currentRow}", $u2Name);
        $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("J{$currentRow}", $u3Name);

        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8.5);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Roles
        $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'QA Claim Section');
        $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
        $sheet->setCellValue("D{$currentRow}", 'Section Head QA');
        $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
        $sheet->setCellValue("G{$currentRow}", 'Supervisor QA / QC');
        $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("J{$currentRow}", 'Dept Head Quality Assurance');

        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $currentRow++;

        // Status
        $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", 'SUBMITTED');
        $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
        $sheet->setCellValue("D{$currentRow}", $s1Status);
        $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
        $sheet->setCellValue("G{$currentRow}", $s2Status);
        $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("J{$currentRow}", $s3Status);

        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setBold(true)->setSize(8);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF166534'));
        $sheet->getStyle("D{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s1Status === 'CHECKED' ? 'FF166534' : ($s1Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $sheet->getStyle("G{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s2Status === 'APPROVED' ? 'FF166534' : ($s2Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $sheet->getStyle("J{$currentRow}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($s3Status === 'APPROVED' ? 'FF166534' : ($s3Status === 'REJECTED' ? 'FFDC2626' : 'FFD97706')));
        $currentRow++;

        // Dates
        $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
        $sheet->setCellValue("A{$currentRow}", $pica->created_at ? $pica->created_at->format('d M Y H:i') : '-');
        $sheet->mergeCells("D{$currentRow}:F{$currentRow}");
        $sheet->setCellValue("D{$currentRow}", $s1Date);
        $sheet->mergeCells("G{$currentRow}:I{$currentRow}");
        $sheet->setCellValue("G{$currentRow}", $s2Date);
        $sheet->mergeCells("J{$currentRow}:L{$currentRow}");
        $sheet->setCellValue("J{$currentRow}", $s3Date);

        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->applyFromArray($borderThin);
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getFont()->setSize(7.5)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF94A3B8'));
        $sheet->getStyle("A{$currentRow}:L{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        // Column Dimensions
        $sheet->getColumnDimension('A')->setWidth(16);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(18);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(18);
        $sheet->getColumnDimension('I')->setWidth(18);
        $sheet->getColumnDimension('J')->setWidth(16);
        $sheet->getColumnDimension('K')->setWidth(16);
        $sheet->getColumnDimension('L')->setWidth(18);

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $pica->nomor_pica ?: ('PICA_' . $pica->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'PICA') ? '' : 'PICA_';
        $filename = $prefix . $cleanDocNo . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    // =========================================================
    // EXPORT PICA DOCUMENT TO PDF (.PDF)
    // =========================================================
    public function exportPdf($id)
    {
        $pica = Pica::with([
            'details',
            'evidences',
            'claimApprovals.user',
            'claimApprovals.master',
        ])->findOrFail($id);

        $cleanDocNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $pica->nomor_pica ?: ('PICA_' . $pica->id));
        $prefix = str_starts_with(strtoupper($cleanDocNo), 'PICA') ? '' : 'PICA_';
        $filename = $prefix . $cleanDocNo . '.pdf';

        $pdf = Pdf::loadView('claim.pica.pdf', compact('pica'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}

<?php

declare(strict_types=1);

namespace App\DTO\Pica;

final class StorePicaDto
{
    public function __construct(
        public array $mainData,
        public array $whyOccurs = [],
        public array $whyFlowOut = [],
        public array $countermeasureOccurs = [],
        public array $countermeasureFlowOut = [],
        public array $temporaryActions = [],
        public array $permanentActions = [],
        public array $buktiTemuanFiles = [],
        public array $evidenceReportFiles = []
    ) {}

    public static function fromRequest(array $data, array $buktiTemuanFiles = [], array $evidenceReportFiles = []): self
    {
        $mainKeys = [
            'nomor_pica', 'judul_pica', 'sheet', 'customer', 'load_number', 'group',
            'status_part', 'status_claim', 'part_number', 'part_name', 'qty_defect',
            'class_problem', 'location', 'problem_definition', 'root_cause',
            'temporary_action', 'permanent_action', 'notes_entity', 'corrective_action',
            'notes_reviewer', 'pfmea_id', 'pfmea_pic_id', 'dfmea_id', 'dfmea_pic_id',
            'qcpc_id', 'qcpc_pic_id', 'pfmea_part_name', 'dfmea_part_name', 'qcpc_part_name',
            'sop_number', 'sop_part_name', 'sop_pic_id',
            'ik_number', 'ik_part_name', 'ik_pic_id',
            'contingency_number', 'contingency_part_name', 'contingency_pic_id',
            'sps_number', 'sps_part_name', 'sps_pic_id',
        ];

        $mainData = [];
        foreach ($mainKeys as $key) {
            if (array_key_exists($key, $data)) {
                $mainData[$key] = $data[$key];
            }
        }

        $docsToUpdate = $data['documents_to_update'] ?? [];
        $mainData['document_type'] = is_array($docsToUpdate) ? json_encode($docsToUpdate) : $docsToUpdate;

        $equipToImprove = $data['equipment_to_improve'] ?? [];
        $mainData['equipment_to_improve'] = is_array($equipToImprove) ? json_encode($equipToImprove) : $equipToImprove;

        $tempSupport = $data['temporary']['need_support_team'] ?? ($data['temporary_need_support_team'] ?? []);
        $permSupport = $data['permanent']['need_support_team'] ?? ($data['permanent_need_support_team'] ?? []);
        $mainData['need_support_team'] = json_encode([
            'temporary' => $tempSupport,
            'permanent' => $permSupport,
        ]);

        return new self(
            mainData: $mainData,
            whyOccurs: (array) ($data['why_occurs'] ?? []),
            whyFlowOut: (array) ($data['why_flow_out'] ?? []),
            countermeasureOccurs: (array) ($data['countermeasure_occurs'] ?? []),
            countermeasureFlowOut: (array) ($data['countermeasure_flow_out'] ?? []),
            temporaryActions: (array) ($data['temporary_actions'] ?? []),
            permanentActions: (array) ($data['permanent_actions'] ?? []),
            buktiTemuanFiles: $buktiTemuanFiles,
            evidenceReportFiles: $evidenceReportFiles
        );
    }
}

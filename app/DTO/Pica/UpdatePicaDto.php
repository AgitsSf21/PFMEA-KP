<?php

declare(strict_types=1);

namespace App\DTO\Pica;

final class UpdatePicaDto
{
    public function __construct(
        public array $mainData,
        public ?array $whyOccurs = null,
        public ?array $whyFlowOut = null,
        public ?array $countermeasureOccurs = null,
        public ?array $countermeasureFlowOut = null,
        public array $buktiTemuanFiles = [],
        public array $evidenceReportFiles = []
    ) {}

    public static function fromRequest(array $data, array $buktiTemuanFiles = [], array $evidenceReportFiles = []): self
    {
        $mainKeys = [
            'nomor_pica', 'judul_pica', 'sheet', 'customer', 'load_number', 'group',
            'status_part', 'status_claim', 'part_number', 'part_name', 'qty_defect',
            'class_problem', 'location', 'problem_definition', 'root_cause', 'notes_entity',
            'corrective_action', 'notes_reviewer',
            'pfmea_id', 'pfmea_pic_id', 'dfmea_id', 'dfmea_pic_id',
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

        if (array_key_exists('documents_to_update', $data)) {
            $docsToUpdate = $data['documents_to_update'];
            $mainData['document_type'] = is_array($docsToUpdate) ? json_encode($docsToUpdate) : $docsToUpdate;
        }

        if (isset($data['temporary']['action'])) {
            $mainData['temporary_action'] = $data['temporary']['action'];
        }
        if (isset($data['permanent']['action'])) {
            $mainData['permanent_action'] = $data['permanent']['action'];
        }

        if (isset($data['temporary']['need_support_team']) || isset($data['permanent']['need_support_team'])) {
            $mainData['need_support_team'] = json_encode([
                'temporary' => $data['temporary']['need_support_team'] ?? [],
                'permanent' => $data['permanent']['need_support_team'] ?? [],
            ]);
        }

        if (array_key_exists('equipment_to_improve', $data)) {
            $equip = $data['equipment_to_improve'];
            $mainData['equipment_to_improve'] = is_array($equip) ? json_encode($equip) : $equip;
        }

        return new self(
            mainData: $mainData,
            whyOccurs: isset($data['why_occurs']) ? (array) $data['why_occurs'] : null,
            whyFlowOut: isset($data['why_flow_out']) ? (array) $data['why_flow_out'] : null,
            countermeasureOccurs: isset($data['countermeasure_occurs']) ? (array) $data['countermeasure_occurs'] : null,
            countermeasureFlowOut: isset($data['countermeasure_flow_out']) ? (array) $data['countermeasure_flow_out'] : null,
            buktiTemuanFiles: $buktiTemuanFiles,
            evidenceReportFiles: $evidenceReportFiles
        );
    }
}

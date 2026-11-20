<?php

declare(strict_types=1);

namespace App\Http\Requests\Pica;

use Illuminate\Foundation\Http\FormRequest;

class StorePicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nomor_pica')) {
            $this->merge([
                'nomor_pica' => strtoupper(trim((string) $this->nomor_pica)),
            ]);
        }

        if ($this->has('root_causes') && is_array($this->root_causes)) {
            $filtered = array_filter(array_map('trim', $this->root_causes), fn($val) => $val !== '');
            if (!empty($filtered)) {
                $this->merge([
                    'root_cause' => implode("\n", $filtered),
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'nomor_pica'            => 'required|unique:picas,nomor_pica',
            'judul_pica'            => 'required',
            'sheet'                 => 'required',
            'customer'              => 'required',
            'load_number'           => 'nullable|string|max:100',
            'group'                 => 'nullable|string|max:100',
            'status_part'           => 'nullable|in:pending,repair,replacement',
            'status_claim'          => 'nullable|in:official,unofficial',
            'part_number'           => 'nullable',
            'part_name'             => 'nullable',
            'qty_defect'            => 'nullable',
            'class_problem'         => 'nullable',
            'location'              => 'nullable',
            'problem_definition'    => 'nullable',
            'root_cause'            => 'nullable',
            'root_causes'           => 'nullable|array',
            'root_causes.*'         => 'nullable|string',
            'temporary_action'      => 'nullable',
            'permanent_action'      => 'nullable',
            'notes_entity'          => 'nullable',
            'corrective_action'     => 'nullable',
            'notes_reviewer'        => 'nullable',
            'documents_to_update'   => 'required|array',
            'documents_to_update.*' => 'in:PFMEA,DFMEA,QCPC,SOP,IK,Contingency Plan,SPS',
            'equipment_to_improve'   => 'nullable|array',
            'equipment_to_improve.*' => 'in:JIG,Machine,Mold,Equipment',
            'pfmea_id'              => 'nullable',
            'pfmea_pic_id'          => 'nullable',
            'dfmea_id'              => 'nullable',
            'dfmea_pic_id'          => 'nullable',
            'qcpc_id'               => 'nullable',
            'qcpc_pic_id'           => 'nullable',
            'pfmea_part_name'       => 'nullable',
            'dfmea_part_name'       => 'nullable',
            'qcpc_part_name'        => 'nullable',
            'sop_number'            => 'nullable|string|max:255',
            'sop_part_name'         => 'nullable|string|max:255',
            'sop_pic_id'            => 'nullable',
            'ik_number'             => 'nullable|string|max:255',
            'ik_part_name'          => 'nullable|string|max:255',
            'ik_pic_id'             => 'nullable',
            'contingency_number'    => 'nullable|string|max:255',
            'contingency_part_name' => 'nullable|string|max:255',
            'contingency_pic_id'    => 'nullable',
            'sps_number'            => 'nullable|string|max:255',
            'sps_part_name'         => 'nullable|string|max:255',
            'sps_pic_id'            => 'nullable',
            'bukti_temuan'          => 'nullable|array',
            'bukti_temuan.*'        => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            'evidence_report'       => 'nullable|array',
            'evidence_report.*'     => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            'why_occurs'            => 'nullable|array',
            'why_flow_out'          => 'nullable|array',
            'countermeasure_occurs' => 'nullable|array',
            'countermeasure_flow_out' => 'nullable|array',
            'temporary_actions'     => 'nullable|array',
            'permanent_actions'     => 'nullable|array',
        ];
    }
}

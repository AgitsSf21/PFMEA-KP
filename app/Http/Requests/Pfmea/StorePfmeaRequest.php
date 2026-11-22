<?php

declare(strict_types=1);

namespace App\Http\Requests\Pfmea;

use Illuminate\Foundation\Http\FormRequest;

class StorePfmeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('details_json_payload')) {
            $payload = json_decode($this->input('details_json_payload'), true);
            if (is_array($payload)) {
                $this->merge($payload);
            }
        }

        $merges = [];
        if (empty($this->company_name)) {
            $merges['company_name'] = 'PT X';
        }
        if (empty($this->plant_location)) {
            $merges['plant_location'] = 'Kawasan Industri Mitra Karawang';
        }
        if (empty($this->subject)) {
            $processItem = is_array($this->process_item) ? ($this->process_item[0] ?? '') : '';
            $merges['subject'] = !empty($processItem) ? trim((string)$processItem) . ' Process' : 'Process Analysis';
        }
        if (!empty($merges)) {
            $this->merge($merges);
        }
    }

    public function rules(): array
    {
        return [
            'company_name'           => 'required|string|max:255',
            'plant_location'         => 'required|string|max:255',
            'customer_name'          => 'required|string|max:255',
            'model_year'             => 'required|string|max:255',
            'subject'                => 'required|string|max:255',
            'pfmea_start'            => 'required|date',
            'pfmea_revision'         => 'nullable|date',
            'cross_functional'       => 'nullable|string|max:255',
            'pfmea_number'           => 'required|string|max:255',
            'process_responsibility' => 'required|string|max:255',
            'confidentiality_level'  => 'required|string|max:255',
            'dfmea_header_id'        => 'nullable|integer',
            'revision'               => 'nullable|string|max:255',
            'revision_description'   => 'nullable|string',
            'revision_category'      => 'nullable|string|max:255',
            'documents'              => 'nullable|array',
            'documents.*'            => 'nullable|file|mimes:pdf,xls,xlsx|max:5120',
            'process_item'           => 'nullable|array',
            'process_step'           => 'nullable|array',
            'process_work'           => 'nullable|array',
            'function_of_process'    => 'nullable|array',
            'function_of_product'    => 'nullable|array',
            'function_of_work'       => 'nullable|array',
            'failure_mode'           => 'nullable|array',
            'failure_effect'         => 'nullable|array',
            'severity'               => 'nullable|array',
            'failure_cause'          => 'nullable|array',
            'current_prevention'     => 'nullable|array',
            'occurrence'             => 'nullable|array',
            'current_detection'      => 'nullable|array',
            'detection'              => 'nullable|array',
            'pfmea_ap'               => 'nullable|array',
            'special_characteristics'=> 'nullable|array',
            'pfmea_rank'             => 'nullable|array',
            'prevention_action'      => 'nullable|array',
            'detection_action'       => 'nullable|array',
            'responsible_person'     => 'nullable|array',
            'target_completion'      => 'nullable|array',
            'status'                 => 'nullable|array',
            'action_taken'           => 'nullable|array',
            'completion_date'        => 'nullable|array',
            'new_severity'           => 'nullable|array',
            'new_occurrence'         => 'nullable|array',
            'new_detection'          => 'nullable|array',
            'sp_product'             => 'nullable|array',
            'pfmea_ap_optimization'  => 'nullable|array',
            'remark'                 => 'nullable|array',
        ];
    }
}

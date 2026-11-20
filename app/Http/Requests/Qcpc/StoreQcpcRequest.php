<?php

declare(strict_types=1);

namespace App\Http\Requests\Qcpc;

use Illuminate\Foundation\Http\FormRequest;

class StoreQcpcRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('details_json_payload')) {
            $payload = json_decode((string) $this->input('details_json_payload'), true);
            if (is_array($payload)) {
                $this->merge($payload);
            }
        }
    }

    public function rules(): array
    {
        return [
            'document_number'      => 'required|string|max:255',
            'publish_date'         => 'nullable|date',
            'page'                 => 'nullable|string|max:50',
            'customer_name'        => 'nullable|string|max:255',
            'part_name'            => 'nullable|string|max:255',
            'part_number'          => 'nullable|string|max:255',
            'model'                => 'nullable|string|max:255',
            'line'                 => 'nullable|string|max:255',
            'revision'             => 'nullable|string|max:50',
            'revision_category'    => 'nullable|string|max:100',
            'revision_description' => 'nullable|string',
            'revision_date'        => 'nullable|date',
            'pfmea_header_id'      => 'nullable|integer',

            'process_flow'         => 'nullable|array',
            'process_flow.*'       => 'nullable|string',
            'process_name'         => 'nullable|array',
            'rank'                 => 'nullable|array',
            'best_condition'       => 'nullable|array',
            'source'               => 'nullable|array',
            'failure_mode'         => 'nullable|array',
            'facility'             => 'nullable|array',
            'equipment'            => 'nullable|array',
            'parameter_check'      => 'nullable|array',
            'standard'             => 'nullable|array',
            'tools'                => 'nullable|array',
            'method'               => 'nullable|array',
            'pic'                  => 'nullable|array',
            'frequency'            => 'nullable|array',
            'document'             => 'nullable|array',
            'recording_process'    => 'nullable|array',
            'improvement_process'  => 'nullable|array',
        ];
    }
}

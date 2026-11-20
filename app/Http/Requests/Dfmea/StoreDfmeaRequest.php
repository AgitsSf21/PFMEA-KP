<?php

declare(strict_types=1);

namespace App\Http\Requests\Dfmea;

use Illuminate\Foundation\Http\FormRequest;

class StoreDfmeaRequest extends FormRequest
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
            'customer_name'        => 'required|string',
            'part_name'            => 'required|string',
            'part_number'          => 'required|string',
            'model'                => 'required|string',
            'responsible_engineer' => 'required|string',
            'publish_date'         => 'nullable|string',
            'document_number'      => 'nullable|string',
            'revision'             => 'nullable|string',
            'revision_description' => 'nullable|string',
            'revision_category'    => 'nullable|string',
            'revision_date'        => 'nullable|string',
            'item_function'        => 'nullable|array',
            'revision_row'         => 'nullable|array',
            'detail_revision'      => 'nullable|array',
            'requirement'          => 'nullable|array',
            'failure_mode'         => 'nullable|array',
            'potential_effect'     => 'nullable|array',
            'severity'             => 'nullable|array',
            'classification'       => 'nullable|array',
            'potential_cause'      => 'nullable|array',
            'occurrence'           => 'nullable|array',
            'current_prevention'   => 'nullable|array',
            'current_detection'    => 'nullable|array',
            'detection'            => 'nullable|array',
            'rpn'                  => 'nullable|array',
            'recommended_action'   => 'nullable|array',
            'responsibility'       => 'nullable|array',
            'target_date'          => 'nullable|array',
            'action_taken'         => 'nullable|array',
            'severity_after'       => 'nullable|array',
            'occurrence_after'     => 'nullable|array',
            'detection_after'      => 'nullable|array',
            'rpn_after'            => 'nullable|array',
        ];
    }
}

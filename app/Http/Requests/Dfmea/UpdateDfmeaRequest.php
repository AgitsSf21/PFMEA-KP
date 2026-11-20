<?php

declare(strict_types=1);

namespace App\Http\Requests\Dfmea;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDfmeaRequest extends FormRequest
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
            'customer_name'        => 'nullable|string',
            'part_name'            => 'nullable|string',
            'part_number'          => 'nullable|string',
            'model'                => 'nullable|string',
            'responsible_engineer' => 'nullable|string',
            'publish_date'         => 'nullable|string',
            'document_number'      => 'nullable|string',
            'revision'             => 'nullable|string',
            'revision_description' => 'nullable|string',
            'revision_category'    => 'nullable|string',
            'details'              => 'nullable|array',
            'new_details'          => 'nullable|array',
            'pica_id'              => 'nullable|integer',
            'from'                 => 'nullable|string',
        ];
    }
}

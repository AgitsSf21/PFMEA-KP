<?php

declare(strict_types=1);

namespace App\Http\Requests\Pica;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePicaRequest extends FormRequest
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
        $picaId = $this->route('pica');
        if (is_object($picaId)) {
            $picaId = $picaId->id;
        }

        return [
            'nomor_pica'          => [
                'required',
                Rule::unique('picas', 'nomor_pica')->ignore($picaId),
            ],
            'sheet'               => 'required',
            'judul_pica'          => 'required',
            'customer'            => 'nullable',
            'load_number'         => 'nullable|string|max:100',
            'group'               => 'nullable|string|max:100',
            'status_part'         => 'nullable|in:pending,repair,replacement',
            'status_claim'        => 'nullable|in:official,unofficial',
            'part_number'         => 'nullable',
            'part_name'           => 'nullable',
            'qty_defect'          => 'nullable',
            'location'            => 'nullable',
            'problem_definition'  => 'nullable',
            'root_cause'          => 'nullable',
            'root_causes'         => 'nullable|array',
            'root_causes.*'       => 'nullable|string',
            'notes_entity'        => 'nullable',
            'corrective_action'   => 'nullable',
            'notes_reviewer'      => 'nullable',
            'bukti_temuan.*'      => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            'evidence_report.*'   => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
            'why_occurs'          => 'nullable|array',
            'why_flow_out'        => 'nullable|array',
            'countermeasure_occurs' => 'nullable|array',
            'countermeasure_flow_out' => 'nullable|array',
            'equipment_to_improve'   => 'nullable|array',
            'equipment_to_improve.*' => 'in:JIG,Machine,Mold,Equipment',
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Pfmea;

use App\DTO\Pfmea\MasterRejectPfmeaDto;
use Illuminate\Foundation\Http\FormRequest;

class MasterRejectPfmeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notes' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required' => 'Catatan penolakan wajib diisi.',
        ];
    }

    public function toDto(): MasterRejectPfmeaDto
    {
        return new MasterRejectPfmeaDto(
            notes: (string) $this->input('notes')
        );
    }
}

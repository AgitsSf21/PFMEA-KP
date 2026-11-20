<?php

declare(strict_types=1);

namespace App\Http\Requests\Dfmea;

use App\DTO\Dfmea\RejectDocumentDto;
use Illuminate\Foundation\Http\FormRequest;

class RejectDfmeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notes' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required' => 'Catatan penolakan wajib diisi.',
        ];
    }

    public function toDto(): RejectDocumentDto
    {
        return new RejectDocumentDto(
            notes: (string) $this->input('notes')
        );
    }
}

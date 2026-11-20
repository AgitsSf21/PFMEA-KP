<?php

declare(strict_types=1);

namespace App\Http\Requests\Qcpc;

use App\DTO\Qcpc\RejectQcpcDto;
use Illuminate\Foundation\Http\FormRequest;

class RejectQcpcRequest extends FormRequest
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

    public function toDto(): RejectQcpcDto
    {
        return new RejectQcpcDto(
            notes: (string) $this->input('notes')
        );
    }
}

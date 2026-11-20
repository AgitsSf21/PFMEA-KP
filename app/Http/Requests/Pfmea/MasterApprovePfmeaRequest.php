<?php

declare(strict_types=1);

namespace App\Http\Requests\Pfmea;

use App\DTO\Pfmea\MasterApprovePfmeaDto;
use Illuminate\Foundation\Http\FormRequest;

class MasterApprovePfmeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function toDto(): MasterApprovePfmeaDto
    {
        return new MasterApprovePfmeaDto(
            notes: $this->filled('notes') ? (string) $this->input('notes') : null
        );
    }
}

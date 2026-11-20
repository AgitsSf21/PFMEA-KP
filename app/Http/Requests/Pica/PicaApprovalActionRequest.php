<?php

declare(strict_types=1);

namespace App\Http\Requests\Pica;

use App\DTO\Pica\PicaApprovalActionDto;
use Illuminate\Foundation\Http\FormRequest;

class PicaApprovalActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'action' => ['required', 'string', 'in:approve,reject,revise'],
            'notes'  => ['nullable', 'string', 'max:500'],
        ];
    }

    public function toDto(): PicaApprovalActionDto
    {
        return new PicaApprovalActionDto(
            action: (string) $this->input('action'),
            notes: $this->filled('notes') ? (string) $this->input('notes') : null
        );
    }
}

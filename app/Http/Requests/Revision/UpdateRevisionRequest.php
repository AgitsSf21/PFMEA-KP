<?php

declare(strict_types=1);

namespace App\Http\Requests\Revision;

use App\DTO\Revision\RevisionDto;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRevisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'revision'          => ['required', 'string', 'max:50'],
            'revision_category' => ['nullable', 'string', 'max:255'],
            'revision_date'     => ['nullable', 'date'],
            'description'       => ['nullable', 'string'],
            'engineer'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function toDto(): RevisionDto
    {
        return new RevisionDto(
            revision: (string) $this->input('revision'),
            category: (string) $this->input('revision_category', 'new'),
            date: $this->filled('revision_date') ? (string) $this->input('revision_date') : null,
            description: $this->filled('description') ? (string) $this->input('description') : null,
            engineer: $this->filled('engineer') ? (string) $this->input('engineer') : null
        );
    }
}

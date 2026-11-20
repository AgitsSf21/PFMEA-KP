<?php

declare(strict_types=1);

namespace App\Http\Requests\Pica;

use Illuminate\Foundation\Http\FormRequest;

class ApproveSupportTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'dept_index' => ['required', 'integer'],
            'role'       => ['required', 'string', 'in:dept_head,spv'],
            'action'     => ['required', 'string', 'in:complete,approved,rejected'],
            'reason'     => ['nullable', 'string', 'max:500'],
            'evidence'   => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:2048'],
        ];
    }
}

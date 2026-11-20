<?php

declare(strict_types=1);

namespace App\Http\Requests\Pica;

use Illuminate\Foundation\Http\FormRequest;

class ApprovePicDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'action' => ['required', 'string', 'in:Approved,Rejected'],
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}

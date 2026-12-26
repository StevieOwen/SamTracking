<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolveDiscrepancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'manager';
    }

    public function rules(): array
    {
        return [
            'resolution' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ];
    }
}

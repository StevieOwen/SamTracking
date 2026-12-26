<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RespondDiscrepancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'agent';
    }

    public function rules(): array
    {
        return [
            'response' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ];
    }
}

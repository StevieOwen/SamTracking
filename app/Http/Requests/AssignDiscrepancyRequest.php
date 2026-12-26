<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignDiscrepancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'manager';
    }

    public function rules(): array
    {
        return [
            'assigned_to' => [
                'required',
                'uuid',
                'exists:users,user_id',
            ],
            'reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ];
    }
}

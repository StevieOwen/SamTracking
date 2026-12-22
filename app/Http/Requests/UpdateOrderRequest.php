<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');

        return auth()->check()
            && auth()->user()->role === 'agent'
            && $order
            && $order->agent_id === auth()->user()->user_id
            && $order->status === 'active';
    }

    public function rules(): array
    {
        return [
            'vendor_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'vendor_order_reference' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'purchase_date' => [
                'sometimes',
                'required',
                'date',
                'before_or_equal:today',
            ],

            'currency' => [
                'sometimes',
                'required',
                'string',
                'size:3',
                'alpha',
            ],
        ];
    }
}

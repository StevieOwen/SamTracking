<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'agent';
    }

    public function rules(): array
    {
        return [
            'order_id' => [
                'required',
                'integer',
                'exists:orders,id',
            ],

            'carrier' => [
                'required',
                'string',
                'max:255',
            ],

            'tracking_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'shipment_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'expected_delivery_date' => [
                'nullable',
                'date',
                'after_or_equal:shipment_date',
            ],

            'tracking_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'carrier_status' => [
                'nullable',
                'string',
                'max:255',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'items.*' => [
                'required',
                'array:order_item_id,quantity',
            ],

            'items.*.order_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:order_items,id',
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999.999',
                'regex:/^\d+(\.\d{1,3})?$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Select at least one item for this shipment.',
            'items.min' => 'Select at least one item for this shipment.',
            'items.*.order_item_id.distinct' => 'An item can only be selected once per shipment.',
            'items.*.quantity.regex' => 'Quantities may have up to three decimal places.',
            'expected_delivery_date.after_or_equal' => 'The expected delivery date cannot be earlier than the shipment date.',
        ];
    }
}
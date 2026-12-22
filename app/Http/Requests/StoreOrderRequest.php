<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'agent';
    }

    public function rules(): array
    {
        return [
            'vendor_name' => [
                'required',
                'string',
                'max:255',
            ],

            'vendor_order_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'purchase_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
                'alpha',
            ],

            // Order items
            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.item_name' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items.*.sku' => [
                'nullable',
                'string',
                'max:255',
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999.999',
            ],

            'items.*.unit_of_measure' => [
                'nullable',
                'string',
                'max:50',
            ],

            'items.*.unit_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            // Attachments
            'attachments' => [
                'nullable',
                'array:purchase_invoice,product_photos,supporting_documents',
            ],

            // One purchase invoice
            'attachments.purchase_invoice' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png,webp',
            ],

            // Maximum 10 product photos
            'attachments.product_photos' => [
                'nullable',
                'array',
                'max:10',
            ],

            'attachments.product_photos.*' => [
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,webp',
            ],

            // Maximum 10 supporting documents
            'attachments.supporting_documents' => [
                'nullable',
                'array',
                'max:10',
            ],

            'attachments.supporting_documents.*' => [
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png,webp',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' =>
                'An order must contain at least one item.',

            'items.min' =>
                'An order must contain at least one item.',

            'items.*.item_name.required' =>
                'Every order item must have a name.',

            'items.*.quantity.required' =>
                'Every order item must have a quantity.',

            'items.*.quantity.gt' =>
                'Item quantities must be greater than zero.',

            'items.*.quantity.max' =>
                'An item quantity exceeds the maximum allowed value.',

            'items.*.unit_price.max' =>
                'An item price exceeds the maximum allowed value.',

            'purchase_date.before_or_equal' =>
                'The purchase date cannot be in the future.',

            'currency.size' =>
                'Use a three-letter currency code, such as EUR or USD.',

            'attachments.purchase_invoice.max' =>
                'The invoice must not exceed 10 MB.',

            'attachments.product_photos.max' =>
                'You can upload a maximum of 10 product photos.',

            'attachments.supporting_documents.max' =>
                'You can upload a maximum of 10 supporting documents.',

            'attachments.product_photos.*.max' =>
                'Each product photo must not exceed 10 MB.',

            'attachments.supporting_documents.*.max' =>
                'Each supporting document must not exceed 10 MB.',
        ];
    }
}

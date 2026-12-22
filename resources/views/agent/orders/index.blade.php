@extends('layouts.app')

@section('title', 'My Orders')

@section('page-title')
    My Orders
@endsection

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Restore the selected order after edit/cancel validation errors
    |--------------------------------------------------------------------------
    */

    $restoreEditOrder = [];
    $restoreCancelOrder = [];

    if (
        old('_form_type') === 'edit' &&
        old('_order_id')
    ) {
        $orderToEdit = $orders->firstWhere('id', old('_order_id'));

        if ($orderToEdit) {
            $restoreEditOrder = [
                'id' => $orderToEdit->id,
                'order_number' => $orderToEdit->order_number,
                'vendor_name' => old('vendor_name', $orderToEdit->vendor_name),
                'vendor_order_reference' => old(
                    'vendor_order_reference',
                    $orderToEdit->vendor_order_reference
                ),
                'purchase_date' => old(
                    'purchase_date',
                    $orderToEdit->purchase_date?->format('Y-m-d')
                ),
                'currency' => old('currency', $orderToEdit->currency),
            ];
        }
    }

    if (
        old('_form_type') === 'cancel' &&
        old('_order_id')
    ) {
        $orderToCancel = $orders->firstWhere('id', old('_order_id'));

        if ($orderToCancel) {
            $restoreCancelOrder = [
                'id' => $orderToCancel->id,
                'order_number' => $orderToCancel->order_number,
            ];
        }
    }
@endphp

<div
    class="space-y-6"
    x-data="{
        createOpen: {{ $errors->any() && old('_form_type') === 'create' ? 'true' : 'false' }},
        editOpen: {{ $errors->any() && old('_form_type') === 'edit' && !empty($restoreEditOrder) ? 'true' : 'false' }},
        cancelOpen: {{ $errors->any() && old('_form_type') === 'cancel' && !empty($restoreCancelOrder) ? 'true' : 'false' }},

        editingOrder: @js($restoreEditOrder),
        cancellingOrder: @js($restoreCancelOrder),

        cancellationReason: @js(old('_form_type') === 'cancel' ? old('cancellation_reason', '') : ''),

        items: @js(old('items', [[
            'item_name' => '',
            'description' => '',
            'sku' => '',
            'quantity' => '1',
            'unit_of_measure' => '',
            'unit_price' => ''
        ]])),

        openEdit(order) {
            this.editingOrder = { ...order };
            this.editOpen = true;
        },

        openCancel(order) {
            this.cancellingOrder = { ...order };
            this.cancellationReason = '';
            this.cancelOpen = true;
        },

        addItem() {
            this.items.push({
                item_name: '',
                description: '',
                sku: '',
                quantity: '1',
                unit_of_measure: '',
                unit_price: ''
            });
        },

        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },

        formatAmount(value) {
            return Number(value).toFixed(2);
        },

        get calculatedTotal() {
            if (!this.items.length) {
                return null;
            }

            let total = 0;

            for (const item of this.items) {
                if (
                    item.unit_price === '' ||
                    item.unit_price === null ||
                    item.unit_price === undefined
                ) {
                    return null;
                }

                const quantity = Number(item.quantity);
                const price = Number(item.unit_price);

                if (
                    !Number.isFinite(quantity) ||
                    !Number.isFinite(price)
                ) {
                    return null;
                }

                total += quantity * price;
            }

            return total;
        }
    }"
>
    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-sam-ink">
                My Orders
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Manage your purchased orders and track their progress.
            </p>
        </div>

        <button
            type="button"
            @click="createOpen = true"
            class="inline-flex w-full items-center justify-center rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white shadow-sm hover:opacity-90 sm:w-auto"
        >
            <span class="mr-2 text-lg">+</span>
            New order
        </button>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-800">
                Please correct the following errors:
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ORDERS TABLE --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sam-border">
                <thead class="bg-sam-muted/40">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Order
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Vendor
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Purchase date
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Items
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sam-border">
                    @forelse($orders as $order)
                        <tr class="hover:bg-sam-muted/20">
                            <td class="whitespace-nowrap px-5 py-4">
                                <a
                                    href="{{ route('agent.orders.show', $order) }}"
                                    class="font-semibold text-sam-ink hover:text-sam-accent"
                                >
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <td class="px-5 py-4 text-sm text-sam-ink">
                                {{ $order->vendor_name }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                {{ $order->purchase_date?->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $order->order_items_count }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($order->status === 'active')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Cancelled
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a
                                        href="{{ route('agent.orders.show', $order) }}"
                                        class="text-sm font-medium text-sam-accent hover:underline"
                                    >
                                        View
                                    </a>

                                    @if($order->status === 'active')
                                        @php
                                            $editData = [
                                                'id' => $order->id,
                                                'order_number' => $order->order_number,
                                                'vendor_name' => $order->vendor_name,
                                                'vendor_order_reference' => $order->vendor_order_reference,
                                                'purchase_date' => $order->purchase_date?->format('Y-m-d'),
                                                'currency' => $order->currency,
                                            ];
                                        @endphp

                                        <button
                                            type="button"
                                            @click="openEdit(@js($editData))"
                                            class="text-sm font-medium text-gray-600 hover:text-sam-ink"
                                        >
                                            Edit
                                        </button>

                                        @if($order->shipments->isEmpty())
                                            <button
                                                type="button"
                                                @click="openCancel({
                                                    id: {{ $order->id }},
                                                    order_number: @js($order->order_number)
                                                })"
                                                class="text-sm font-medium text-red-600 hover:text-red-800"
                                            >
                                                Cancel
                                            </button>
                                        @else
                                            <span
                                                class="text-xs text-gray-400"
                                                title="An order with recorded shipments cannot be cancelled."
                                            >
                                                Shipment recorded
                                            </span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-sam-ink">
                                    No orders yet
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Register your first purchased order to get started.
                                </p>

                                <button
                                    type="button"
                                    @click="createOpen = true"
                                    class="mt-4 rounded-lg bg-sam-accent px-4 py-2 text-sm font-semibold text-white hover:opacity-90"
                                >
                                    Create your first order
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="border-t border-sam-border px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>


    {{-- ===================================================== --}}
    {{-- CREATE ORDER MODAL --}}
    {{-- ===================================================== --}}

    <div
        x-cloak
        x-show="createOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-2 sm:items-center sm:p-4"
        @keydown.escape.window="createOpen = false"
    >
        <div
            @click.outside="createOpen = false"
            x-transition
            class="my-2 flex max-h-[calc(100vh-1rem)] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl sm:my-4 sm:max-h-[calc(100vh-2rem)]"
        >
            {{-- Modal header --}}
            <div class="flex shrink-0 items-center justify-between gap-3 border-b border-sam-border px-4 py-4 sm:px-6">
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-sam-ink sm:text-lg">
                        Register purchased order
                    </h3>

                    <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                        Enter the details of an order you have already purchased.
                    </p>
                </div>

                <button
                    type="button"
                    @click="createOpen = false"
                    aria-label="Close modal"
                    class="shrink-0 rounded-lg p-2 text-2xl leading-none text-gray-400 hover:bg-sam-muted hover:text-gray-700"
                >
                    &times;
                </button>
            </div>

            <form
                method="POST"
                action="{{ route('agent.orders.store') }}"
                enctype="multipart/form-data"
                class="min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-contain p-4 sm:space-y-6 sm:p-6"
            >
                @csrf

                <input type="hidden" name="_form_type" value="create">

                {{-- ORDER INFORMATION --}}
                <div>
                    <h4 class="mb-4 font-semibold text-sam-ink">
                        Order information
                    </h4>

                    <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label class="mb-1 block text-sm font-medium text-sam-ink">
                                Vendor name *
                            </label>

                            <input
                                type="text"
                                name="vendor_name"
                                required
                                maxlength="255"
                                value="{{ old('vendor_name') }}"
                                class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm focus:border-sam-accent focus:outline-none"
                            >
                        </div>

                        <div class="min-w-0">
                            <label class="mb-1 block text-sm font-medium text-sam-ink">
                                Vendor order reference
                            </label>

                            <input
                                type="text"
                                name="vendor_order_reference"
                                maxlength="255"
                                value="{{ old('vendor_order_reference') }}"
                                class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm focus:border-sam-accent focus:outline-none"
                            >
                        </div>

                        <div class="min-w-0">
                            <label class="mb-1 block text-sm font-medium text-sam-ink">
                                Purchase date *
                            </label>

                            <input
                                type="date"
                                name="purchase_date"
                                required
                                max="{{ today()->toDateString() }}"
                                value="{{ old('purchase_date', today()->toDateString()) }}"
                                class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm focus:border-sam-accent focus:outline-none"
                            >
                        </div>

                        <div class="min-w-0">
                            <label class="mb-1 block text-sm font-medium text-sam-ink">
                                Currency *
                            </label>

                            <input
                                type="text"
                                name="currency"
                                required
                                minlength="3"
                                maxlength="3"
                                placeholder="EUR"
                                value="{{ old('currency') }}"
                                class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm uppercase focus:border-sam-accent focus:outline-none"
                            >

                            <p class="mt-1 text-xs text-gray-500">
                                Three-letter code, for example EUR, USD or XAF.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- ORDER ITEMS --}}
                <div class="border-t border-sam-border pt-5">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h4 class="font-semibold text-sam-ink">
                                Order items
                            </h4>

                            <p class="text-xs text-gray-500">
                                Add every item included in the purchase.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="addItem()"
                            class="w-full rounded-lg border border-sam-accent px-3 py-2.5 text-sm font-medium text-sam-accent hover:bg-sam-muted sm:w-auto"
                        >
                            + Add item
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="mb-4 min-w-0 rounded-lg border border-sam-border p-3 sm:p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-sm font-semibold text-sam-ink">
                                    Item <span x-text="index + 1"></span>
                                </span>

                                <button
                                    type="button"
                                    @click="removeItem(index)"
                                    :disabled="items.length === 1"
                                    class="text-xs font-medium text-red-600 hover:text-red-800 disabled:cursor-not-allowed disabled:opacity-30"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-medium text-gray-600">
                                        Item name *
                                    </label>

                                    <input
                                        type="text"
                                        :name="`items[${index}][item_name]`"
                                        x-model="item.item_name"
                                        required
                                        class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                    >
                                </div>

                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-medium text-gray-600">
                                        SKU / Product code
                                    </label>

                                    <input
                                        type="text"
                                        :name="`items[${index}][sku]`"
                                        x-model="item.sku"
                                        class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                    >
                                </div>

                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-medium text-gray-600">
                                        Description
                                    </label>

                                    <input
                                        type="text"
                                        :name="`items[${index}][description]`"
                                        x-model="item.description"
                                        class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                    >
                                </div>

                                <div class="grid min-w-0 grid-cols-2 gap-3">
                                    <div class="min-w-0">
                                        <label class="mb-1 block text-xs font-medium text-gray-600">
                                            Quantity *
                                        </label>

                                        <input
                                            type="number"
                                            :name="`items[${index}][quantity]`"
                                            x-model="item.quantity"
                                            min="0.001"
                                            step="0.001"
                                            required
                                            class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                        >
                                    </div>

                                    <div class="min-w-0">
                                        <label class="mb-1 block text-xs font-medium text-gray-600">
                                            Unit
                                        </label>

                                        <input
                                            type="text"
                                            :name="`items[${index}][unit_of_measure]`"
                                            x-model="item.unit_of_measure"
                                            placeholder="pcs"
                                            class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                        >
                                    </div>
                                </div>

                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-medium text-gray-600">
                                        Unit price
                                    </label>

                                    <input
                                        type="number"
                                        :name="`items[${index}][unit_price]`"
                                        x-model="item.unit_price"
                                        min="0"
                                        step="0.01"
                                        class="w-full min-w-0 rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                                    >
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- TOTAL --}}
                    <div class="flex justify-end rounded-lg bg-sam-muted/40 px-4 py-3">
                        <div class="text-right">
                            <p class="text-xs text-gray-500">
                                Estimated order total
                            </p>

                            <p class="text-lg font-semibold text-sam-ink">
                                <span
                                    x-show="calculatedTotal !== null"
                                    x-text="formatAmount(calculatedTotal)"
                                ></span>

                                <span x-show="calculatedTotal === null">
                                    Not available
                                </span>
                            </p>

                            <p class="text-xs text-gray-500">
                                Available when every item has a unit price.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- ATTACHMENTS --}}
                <div class="border-t border-sam-border pt-5">
                    <h4 class="font-semibold text-sam-ink">
                        Attachments
                    </h4>

                    <p class="mb-4 text-xs text-gray-500">
                        Maximum file size: 10 MB each.
                    </p>

                    <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="min-w-0">
                            <label class="mb-2 block text-sm font-medium text-sam-ink">
                                Purchase invoice
                            </label>

                            <input
                                type="file"
                                name="attachments[purchase_invoice]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="block w-full min-w-0 text-xs text-gray-600"
                            >
                        </div>

                        <div class="min-w-0">
                            <label class="mb-2 block text-sm font-medium text-sam-ink">
                                Product photos
                            </label>

                            <input
                                type="file"
                                name="attachments[product_photos][]"
                                accept=".jpg,.jpeg,.png,.webp"
                                multiple
                                class="block w-full min-w-0 text-xs text-gray-600"
                            >
                        </div>

                        <div class="min-w-0">
                            <label class="mb-2 block text-sm font-medium text-sam-ink">
                                Supporting documents
                            </label>

                            <input
                                type="file"
                                name="attachments[supporting_documents][]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp"
                                multiple
                                class="block w-full min-w-0 text-xs text-gray-600"
                            >
                        </div>
                    </div>
                </div>

                {{-- CREATE FOOTER --}}
                <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-sam-border pt-4 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="createOpen = false"
                        class="w-full rounded-lg border border-sam-border px-5 py-3 text-sm font-medium text-gray-700 hover:bg-sam-muted sm:w-auto sm:py-2.5"
                    >
                        Close
                    </button>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white hover:opacity-90 sm:w-auto sm:py-2.5"
                    >
                        Save order
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ===================================================== --}}
    {{-- EDIT ORDER MODAL --}}
    {{-- ===================================================== --}}

    <div
        x-cloak
        x-show="editOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-2 sm:items-center sm:p-4"
        @keydown.escape.window="editOpen = false"
    >
        <div
            @click.outside="editOpen = false"
            class="my-2 flex max-h-[calc(100vh-1rem)] w-full max-w-2xl flex-col overflow-hidden rounded-xl bg-white shadow-xl sm:my-4 sm:max-h-[calc(100vh-2rem)]"
        >
            <div class="flex shrink-0 items-center justify-between border-b border-sam-border px-4 py-4 sm:px-6">
                <div class="min-w-0">
                    <h3 class="text-lg font-semibold text-sam-ink">
                        Edit order details
                    </h3>

                    <p
                        class="mt-1 text-sm text-gray-500"
                        x-text="editingOrder.order_number || 'Update order information'"
                    ></p>
                </div>

                <button
                    type="button"
                    @click="editOpen = false"
                    aria-label="Close modal"
                    class="rounded-lg p-2 text-2xl leading-none text-gray-400 hover:bg-sam-muted"
                >
                    &times;
                </button>
            </div>

            <form
                method="POST"
                :action="'{{ url('/orders') }}/' + editingOrder.id"
                class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-6"
            >
                @csrf
                @method('PUT')

                <input type="hidden" name="_form_type" value="edit">
                <input type="hidden" name="_order_id" :value="editingOrder.id">

                <div>
                    <label class="mb-1 block text-sm font-medium text-sam-ink">
                        Vendor name *
                    </label>

                    <input
                        type="text"
                        name="vendor_name"
                        x-model="editingOrder.vendor_name"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-sam-ink">
                        Vendor order reference
                    </label>

                    <input
                        type="text"
                        name="vendor_order_reference"
                        x-model="editingOrder.vendor_order_reference"
                        maxlength="255"
                        class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                    >
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-sam-ink">
                            Purchase date *
                        </label>

                        <input
                            type="date"
                            name="purchase_date"
                            x-model="editingOrder.purchase_date"
                            max="{{ today()->toDateString() }}"
                            required
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-sam-ink">
                            Currency *
                        </label>

                        <input
                            type="text"
                            name="currency"
                            x-model="editingOrder.currency"
                            minlength="3"
                            maxlength="3"
                            required
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm uppercase"
                        >
                    </div>
                </div>

                <div class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">
                    This form updates the order's main details only.
                    Order items and attachments are not changed here.
                </div>

                <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-sam-border pt-4 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="editOpen = false"
                        class="w-full rounded-lg border border-sam-border px-5 py-3 text-sm font-medium text-gray-700 sm:w-auto sm:py-2.5"
                    >
                        Close
                    </button>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white hover:opacity-90 sm:w-auto sm:py-2.5"
                    >
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ===================================================== --}}
    {{-- CANCEL ORDER MODAL --}}
    {{-- ===================================================== --}}

    <div
        x-cloak
        x-show="cancelOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/60 p-2 sm:p-4"
        @keydown.escape.window="cancelOpen = false"
    >
        <div
            @click.outside="cancelOpen = false"
            class="my-2 flex max-h-[calc(100vh-1rem)] w-full max-w-lg flex-col overflow-hidden rounded-xl bg-white shadow-xl sm:my-4 sm:max-h-[calc(100vh-2rem)]"
        >
            <div class="flex shrink-0 items-center justify-between border-b border-sam-border px-4 py-4 sm:px-6">
                <div>
                    <h3 class="text-lg font-semibold text-sam-ink">
                        Cancel order
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Order
                        <span
                            class="font-semibold"
                            x-text="cancellingOrder.order_number"
                        ></span>
                    </p>
                </div>

                <button
                    type="button"
                    @click="cancelOpen = false"
                    aria-label="Close modal"
                    class="rounded-lg p-2 text-2xl leading-none text-gray-400 hover:bg-sam-muted"
                >
                    &times;
                </button>
            </div>

            <form
                method="POST"
                :action="'{{ url('/orders') }}/' + cancellingOrder.id + '/cancel'"
                class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-6"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="_form_type" value="cancel">
                <input type="hidden" name="_order_id" :value="cancellingOrder.id">

                <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                    This will mark the order as cancelled.
                    Its records and attachments will be retained.

                    Orders with recorded shipments cannot be cancelled.
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-sam-ink">
                        Reason for cancellation *
                    </label>

                    <textarea
                        name="cancellation_reason"
                        x-model="cancellationReason"
                        rows="4"
                        minlength="5"
                        maxlength="1000"
                        required
                        class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm focus:border-sam-accent focus:outline-none"
                        placeholder="Explain why this order needs to be cancelled..."
                    ></textarea>
                </div>

                <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-sam-border pt-4 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="cancelOpen = false"
                        class="w-full rounded-lg border border-sam-border px-5 py-3 text-sm font-medium text-gray-700 sm:w-auto sm:py-2.5"
                    >
                        Keep order
                    </button>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700 sm:w-auto sm:py-2.5"
                    >
                        Confirm cancellation
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

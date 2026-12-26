
@extends('layouts.app')

@section('content')
@php
    $oldItems = collect(old('items', []))->keyBy('order_item_id');

    $shipmentOrders = $orders->map(function ($order) use ($oldItems) {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'vendor_name' => $order->vendor_name,
            'items' => $order->orderItems->map(function ($item) use ($order, $oldItems) {
                $shipped = $order->shipments
                    ->flatMap(fn ($shipment) => $shipment->shipmentItems)
                    ->where('order_item_id', $item->id)
                    ->sum('quantity');

                $oldItem = $oldItems->get($item->id);

                return [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'sku' => $item->sku,
                    'ordered' => (float) $item->quantity,
                    'shipped' => (float) $shipped,
                    'remaining' => max(0, (float) $item->quantity - (float) $shipped),
                    'selected' => $oldItem !== null,
                    'quantity' => $oldItem['quantity'] ?? '',
                ];
            })->values(),
        ];
    })->values();
@endphp

<div
    x-data="{
        createOpen: {{ $errors->any() ? 'true' : 'false' }},
        selectedOrderId: @js((string) old('order_id', '')),
        orders: @js($shipmentOrders),

        get selectedOrder() {
            return this.orders.find(order => String(order.id) === String(this.selectedOrderId));
        },

        get availableItems() {
            return this.selectedOrder
                ? this.selectedOrder.items.filter(item => item.remaining > 0)
                : [];
        },

        openCreate() {
            this.selectedOrderId = '';
            this.orders.forEach(order => {
                order.items.forEach(item => {
                    item.selected = false;
                    item.quantity = '';
                });
            });
            this.createOpen = true;
        },

        closeCreate() {
            this.createOpen = false;
        },

        formatQuantity(value) {
            return Number(value).toLocaleString(undefined, {
                maximumFractionDigits: 3
            });
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-sam-ink">Shipments</h1>
            <p class="mt-1 text-sm text-gray-500">
                Register and track shipments associated with your orders.
            </p>
        </div>

        <button
            type="button"
            x-on:click="openCreate()"
            class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90"
        >
            + Register shipment
        </button>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-sam-border bg-white">
        <div class="border-b border-sam-border px-5 py-4">
            <h2 class="font-semibold text-sam-ink">Your shipments</h2>
        </div>

        @if ($shipments->isEmpty())
            <div class="px-5 py-12 text-center">
                <p class="font-medium text-sam-ink">No shipments registered yet.</p>
                <p class="mt-1 text-sm text-gray-500">
                    Register a shipment when goods are dispatched.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">
                    <thead class="bg-sam-muted">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Shipment</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Order</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Carrier</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tracking number</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Shipment date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">
                        @foreach ($shipments as $shipment)
                            <tr class="hover:bg-sam-muted/50">
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-sam-ink">
                                    #{{ $shipment->id }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-sam-ink">
                                    {{ $shipment->order->order_number }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-sam-ink">
                                    {{ $shipment->carrier }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $shipment->tracking_number ?: 'Not provided' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $shipment->shipment_date?->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    <span class="rounded-full bg-sam-muted px-3 py-1 text-xs font-medium text-sam-ink">
                                        {{ str_replace('_', ' ', ucfirst($shipment->status)) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                    <a
                                        href="{{ route('agent.shipments.show', $shipment) }}"
                                        class="font-semibold text-sam-accent hover:underline"
                                    >
                                        View details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-sam-border px-5 py-4">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>

    {{-- Shipment registration modal --}}
    <div
        x-cloak
        x-show="createOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-6"
        x-on:keydown.escape.window="closeCreate()"
    >
        <div
            x-show="createOpen"
            x-transition
            x-on:click.outside="closeCreate()"
            class="max-h-[95vh] w-full max-w-3xl overflow-y-auto rounded-xl bg-white shadow-xl"
        >
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-sam-border bg-white px-6 py-4">
                <div>
                    <h2 class="text-lg font-bold text-sam-ink">Register shipment</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Enter dispatch details and select the items being shipped.
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="closeCreate()"
                    class="rounded-lg px-3 py-2 text-gray-500 hover:bg-sam-muted"
                >
                    ✕
                </button>
            </div>

            <form method="POST" action="{{ route('agent.shipments.store') }}" class="space-y-6 p-6">
                @csrf

                <div>
                    <label for="order_id" class="mb-2 block text-sm font-medium text-sam-ink">
                        Select order <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="order_id"
                        name="order_id"
                        x-model="selectedOrderId"
                        required
                        class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                    >
                        <option value="">Choose an order</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}">
                                {{ $order->order_number }} — {{ $order->vendor_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-show="selectedOrder" x-cloak class="space-y-3">
                    <h3 class="font-semibold text-sam-ink">Items available to ship</h3>

                    <template x-if="availableItems.length === 0">
                        <p class="rounded-lg bg-sam-muted p-4 text-sm text-gray-600">
                            There are no remaining quantities available for shipment in this order.
                        </p>
                    </template>

                    <template x-for="(item, index) in availableItems" :key="item.id">
                        <div class="rounded-lg border border-sam-border p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex items-start gap-3">
                                    <input
                                        type="checkbox"
                                        x-model="item.selected"
                                        class="mt-1 rounded border-sam-border text-sam-accent"
                                    >

                                    <div>
                                        <p class="font-medium text-sam-ink" x-text="item.item_name"></p>
                                        <p class="mt-1 text-xs text-gray-500" x-show="item.sku">
                                            SKU: <span x-text="item.sku"></span>
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-3 text-xs sm:text-right">
                                    <div>
                                        <p class="text-gray-500">Ordered</p>
                                        <p class="mt-1 font-semibold" x-text="formatQuantity(item.ordered)"></p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Shipped</p>
                                        <p class="mt-1 font-semibold" x-text="formatQuantity(item.shipped)"></p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Remaining</p>
                                        <p class="mt-1 font-semibold text-green-700" x-text="formatQuantity(item.remaining)"></p>
                                    </div>
                                </div>
                            </div>

                            <div x-show="item.selected" x-cloak class="mt-4">
                                <label class="mb-1 block text-sm font-medium text-sam-ink">
                                    Quantity to ship
                                </label>

                                <input
                                    type="hidden"
                                    x-bind:name="'items[' + index + '][order_item_id]'"
                                    x-bind:value="item.id"
                                    :disabled="!item.selected"
                                >

                                <input
                                    type="number"
                                    step="0.001"
                                    min="0.001"
                                    x-bind:max="item.remaining"
                                    x-bind:name="'items[' + index + '][quantity]'"
                                    x-model="item.quantity"
                                    :disabled="!item.selected"
                                    placeholder="Enter quantity"
                                    class="w-full rounded-lg border border-sam-border px-3 py-2 text-sm sm:max-w-xs"
                                >
                            </div>
                        </div>
                    </template>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="carrier" class="mb-1 block text-sm font-medium text-sam-ink">
                            Carrier <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="carrier"
                            name="carrier"
                            type="text"
                            value="{{ old('carrier') }}"
                            required
                            maxlength="255"
                            placeholder="e.g. DHL, FedEx, UPS"
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('carrier') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tracking_number" class="mb-1 block text-sm font-medium text-sam-ink">
                            Tracking number
                        </label>
                        <input
                            id="tracking_number"
                            name="tracking_number"
                            type="text"
                            value="{{ old('tracking_number') }}"
                            maxlength="255"
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('tracking_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="shipment_date" class="mb-1 block text-sm font-medium text-sam-ink">
                            Shipment date <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="shipment_date"
                            name="shipment_date"
                            type="date"
                            value="{{ old('shipment_date', now()->toDateString()) }}"
                            max="{{ now()->toDateString() }}"
                            required
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('shipment_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="expected_delivery_date" class="mb-1 block text-sm font-medium text-sam-ink">
                            Expected delivery date
                        </label>
                        <input
                            id="expected_delivery_date"
                            name="expected_delivery_date"
                            type="date"
                            value="{{ old('expected_delivery_date') }}"
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('expected_delivery_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="tracking_url" class="mb-1 block text-sm font-medium text-sam-ink">
                            Tracking URL
                        </label>
                        <input
                            id="tracking_url"
                            name="tracking_url"
                            type="url"
                            value="{{ old('tracking_url') }}"
                            maxlength="2048"
                            placeholder="https://..."
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('tracking_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="carrier_status" class="mb-1 block text-sm font-medium text-sam-ink">
                            Carrier status (optional)
                        </label>
                        <input
                            id="carrier_status"
                            name="carrier_status"
                            type="text"
                            value="{{ old('carrier_status') }}"
                            maxlength="255"
                            placeholder="e.g. Shipment collected"
                            class="w-full rounded-lg border border-sam-border px-3 py-2.5 text-sm"
                        >
                        @error('carrier_status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-sam-border pt-5 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        x-on:click="closeCreate()"
                        class="rounded-lg border border-sam-border px-5 py-2.5 text-sm font-semibold text-sam-ink hover:bg-sam-muted"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90"
                    >
                        Register shipment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

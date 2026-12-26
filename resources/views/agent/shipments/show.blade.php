
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a
                href="{{ route('agent.shipments.index') }}"
                class="text-sm font-medium text-sam-accent hover:underline"
            >
                ← Back to shipments
            </a>

            <h1 class="mt-2 text-2xl font-bold text-sam-ink">
                Shipment #{{ $shipment->id }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Order: {{ $shipment->order->order_number }}
            </p>
        </div>

        <span class="inline-flex w-fit rounded-full bg-sam-muted px-4 py-2 text-sm font-semibold text-sam-ink">
            {{ str_replace('_', ' ', ucfirst($shipment->status)) }}
        </span>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Shipment information --}}
    <div class="rounded-xl border border-sam-border bg-white">
        <div class="border-b border-sam-border px-5 py-4">
            <h2 class="font-semibold text-sam-ink">Shipment information</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Carrier</p>
                <p class="mt-1 font-medium text-sam-ink">{{ $shipment->carrier }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Tracking number</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->tracking_number ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Shipment date</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->shipment_date?->format('d M Y') ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Expected delivery</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->expected_delivery_date?->format('d M Y') ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Carrier status</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->carrier_status ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Registered on</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->created_at?->format('d M Y H:i') }}
                </p>
            </div>

            @if ($shipment->tracking_url)
                <div class="sm:col-span-2 lg:col-span-3">
                    <p class="text-xs font-medium uppercase text-gray-500">Tracking website</p>
                    <a
                        href="{{ $shipment->tracking_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-1 inline-block break-all font-medium text-sam-accent hover:underline"
                    >
                        {{ $shipment->tracking_url }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Associated order --}}
    <div class="rounded-xl border border-sam-border bg-white">
        <div class="flex flex-col gap-2 border-b border-sam-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-sam-ink">Associated order</h2>

            <a
                href="{{ route('agent.orders.show', $shipment->order) }}"
                class="text-sm font-semibold text-sam-accent hover:underline"
            >
                View order →
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Order number</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->order->order_number }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-500">Vendor</p>
                <p class="mt-1 font-medium text-sam-ink">
                    {{ $shipment->order->vendor_name }}
                </p>
            </div>
        </div>
    </div>

    {{-- Items included in this shipment --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white">
        <div class="border-b border-sam-border px-5 py-4">
            <h2 class="font-semibold text-sam-ink">Items in this shipment</h2>
        </div>

        @if ($shipment->shipmentItems->isEmpty())
            <p class="p-5 text-sm text-gray-500">No items are associated with this shipment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">
                    <thead class="bg-sam-muted">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Item</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">SKU</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">Quantity shipped</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">
                        @foreach ($shipment->shipmentItems as $shipmentItem)
                            <tr>
                                <td class="px-5 py-4 text-sm font-medium text-sam-ink">
                                    {{ $shipmentItem->orderItem->item_name }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $shipmentItem->orderItem->sku ?: '—' }}
                                </td>

                                <td class="px-5 py-4 text-right text-sm font-semibold text-sam-ink">
                                    {{ number_format((float) $shipmentItem->quantity, 3) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Attachments --}}
    <div class="rounded-xl border border-sam-border bg-white">
        <div class="border-b border-sam-border px-5 py-4">
            <h2 class="font-semibold text-sam-ink">Shipment attachments</h2>
        </div>

        @if ($shipment->attachments->isEmpty())
            <p class="p-5 text-sm text-gray-500">
                No attachments have been uploaded for this shipment.
            </p>
        @else
            <div class="divide-y divide-sam-border">
                @foreach ($shipment->attachments as $attachment)
                    <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-medium text-sam-ink">
                                {{ $attachment->original_filename }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ ucfirst(str_replace('_', ' ', $attachment->category)) }}
                                ·
                                {{ number_format($attachment->file_size / 1024, 1) }} KB
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Activity history --}}
    <div class="rounded-xl border border-sam-border bg-white">
        <div class="border-b border-sam-border px-5 py-4">
            <h2 class="font-semibold text-sam-ink">Activity history</h2>
        </div>

        @if ($shipment->activityLogs->isEmpty())
            <p class="p-5 text-sm text-gray-500">
                No activity has been recorded for this shipment.
            </p>
        @else
            <div class="divide-y divide-sam-border">
                @foreach ($shipment->activityLogs as $log)
                    <div class="px-5 py-4">
                        <p class="text-sm font-semibold text-sam-ink">
                            {{ ucwords(str_replace('_', ' ', $log->action)) }}
                        </p>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ $log->description }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $log->user?->name ?? 'System' }}
                            ·
                            {{ $log->created_at?->format('d M Y H:i') }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

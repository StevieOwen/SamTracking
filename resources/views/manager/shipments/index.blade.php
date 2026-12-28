@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">
            Shipment Management
        </h1>
        <p class="mt-1 text-sm text-gray-600">
            Monitor shipments across all agents, track delivery progress and inspect reception records.
        </p>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Total Shipments</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $totalShipments }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">In Transit</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">
                {{ $inTransitCount }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Awaiting Cameroon</p>
            <p class="mt-2 text-3xl font-bold text-amber-700">
                {{ $awaitingCameroonCount }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Received in Cameroon</p>
            <p class="mt-2 text-3xl font-bold text-green-700">
                {{ $receivedInCameroonCount }}
            </p>
        </div>

    </div>

    {{-- SEARCH AND FILTER --}}
    <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">

        <form method="GET"
              action="{{ route('manager.shipments.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label for="search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search shipments
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Tracking number, order number, vendor or agent..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                    Filter by status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
                    <option value="">All statuses</option>

                    @foreach ($allowedStatuses as $shipmentStatus)
                        <option value="{{ $shipmentStatus }}"
                            @selected($status === $shipmentStatus)>
                            {{ ucfirst(str_replace('_', ' ', $shipmentStatus)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-3 md:col-span-3">
                <button
                    type="submit"
                    class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
                >
                    Search / Filter
                </button>

                @if ($search !== '' || $status !== '')
                    <a
                        href="{{ route('manager.shipments.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Clear filters
                    </a>
                @endif
            </div>

        </form>
    </div>

    {{-- SHIPMENTS TABLE --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sam-border p-5">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    All Shipments
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Review shipment details and delivery progress.
                </p>
            </div>

            <span class="text-sm text-gray-600">
                {{ $shipments->total() }} shipment(s) found
            </span>
        </div>

        @if ($shipments->isEmpty())

            <div class="p-10 text-center">
                <div class="text-3xl">📦</div>
                <h3 class="mt-3 font-semibold text-sam-ink">
                    No shipments found
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    No shipments match your current search or filter.
                </p>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Shipment
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Order / Agent
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Items
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Shipment Date
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Status
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Reception
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Issues
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">

                        @foreach ($shipments as $shipment)

                            @php
                                $statusClasses = match ($shipment->status) {
                                    'awaiting_shipment_info' => 'bg-gray-100 text-gray-800',
                                    'in_transit' => 'bg-blue-100 text-blue-800',
                                    'awaiting_france_confirmation' => 'bg-amber-100 text-amber-800',
                                    'received_in_france' => 'bg-indigo-100 text-indigo-800',
                                    'awaiting_cameroon_reception' => 'bg-orange-100 text-orange-800',
                                    'received_in_cameroon' => 'bg-green-100 text-green-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp

                            <tr class="transition hover:bg-gray-50">

                                {{-- SHIPMENT --}}
                                <td class="px-5 py-4">
                                    <p class="text-sm font-semibold text-sam-ink">
                                        {{ $shipment->tracking_number ?: 'No tracking number' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-600">
                                        {{ $shipment->carrier }}
                                    </p>
                                </td>

                                {{-- ORDER AND AGENT --}}
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-sam-ink">
                                        {{ $shipment->order?->order_number ?? 'N/A' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-600">
                                        {{ $shipment->order?->agent?->name ?? 'Unassigned' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $shipment->order?->vendor_name ?? '' }}
                                    </p>
                                </td>

                                {{-- ITEMS --}}
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-sam-ink">
                                        {{ $shipment->shipmentItems->count() }} item(s)
                                    </p>

                                    <div class="mt-1 max-w-xs space-y-1">
                                        @foreach ($shipment->shipmentItems->take(2) as $shipmentItem)
                                            <p class="truncate text-xs text-gray-600">
                                                {{ $shipmentItem->orderItem?->item_name ?? 'Unknown item' }}
                                                × {{ $shipmentItem->quantity }}
                                            </p>
                                        @endforeach

                                        @if ($shipment->shipmentItems->count() > 2)
                                            <p class="text-xs font-medium text-sam-accent">
                                                + {{ $shipment->shipmentItems->count() - 2 }} more
                                            </p>
                                        @endif
                                    </div>
                                </td>

                                {{-- DATE --}}
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    {{ $shipment->shipment_date?->format('d M Y') ?? '—' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                                        {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                    </span>
                                </td>

                                {{-- RECEPTION --}}
                                <td class="px-5 py-4">
                                    <div class="space-y-2 text-xs">

                                        <div class="flex items-center gap-2">
                                            @if ($shipment->france_confirmations_count > 0)
                                                <span class="text-green-700">✓</span>
                                                <span class="text-gray-700">France recorded</span>
                                            @else
                                                <span class="text-gray-400">○</span>
                                                <span class="text-gray-600">France pending</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2">
                                            @if ($shipment->cameroon_confirmations_count > 0)
                                                <span class="text-green-700">✓</span>
                                                <span class="text-gray-700">Cameroon recorded</span>
                                            @else
                                                <span class="text-gray-400">○</span>
                                                <span class="text-gray-600">Cameroon pending</span>
                                            @endif
                                        </div>

                                    </div>
                                </td>

                                {{-- DISCREPANCIES --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($shipment->open_discrepancies_count > 0)
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                            {{ $shipment->open_discrepancies_count }} open
                                        </span>
                                    @else
                                        <span class="text-sm text-green-700">
                                            None open
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-sam-border px-5 py-4">
                {{ $shipments->links() }}
            </div>

        @endif

    </div>

</div>
@endsection
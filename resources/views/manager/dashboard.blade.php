@extends('layouts.app')

@section('content')
<div class="space-y-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">
            Manager Dashboard
        </h1>

        <p class="mt-1 text-sm text-gray-600">
            Monitor orders, shipments, discrepancies and Cameroon reception.
        </p>
    </div>

    {{-- ORDER AND WORKFLOW STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Total Orders</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $totalOrders }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                {{ $activeOrders }} active orders
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Awaiting Cameroon Reception
            </p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $awaitingCameroonCount }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Shipments received in France and awaiting handover
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Open Discrepancies
            </p>
            <p class="mt-2 text-3xl font-bold text-red-600">
                {{ $openDiscrepancyCount }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Open or under investigation
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Received in Cameroon
            </p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $receivedInCameroonCount }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Shipments with completed Cameroon reception
            </p>
        </div>

    </div>
    @include('components.dashboard-notifications')

    {{-- DISCREPANCY SUMMARY --}}
    <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    Discrepancy Overview
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Monitor unresolved and completed discrepancy cases.
                </p>
            </div>

            <a href="{{ route('manager.discrepancies.index') }}"
               class="text-sm font-semibold text-sam-accent hover:underline">
                Manage discrepancies
            </a>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-lg bg-red-50 p-4">
                <p class="text-sm text-red-700">Open / Investigating</p>
                <p class="mt-1 text-2xl font-bold text-red-700">
                    {{ $openDiscrepancyCount }}
                </p>
            </div>

            <div class="rounded-lg bg-amber-50 p-4">
                <p class="text-sm text-amber-700">Resolved</p>
                <p class="mt-1 text-2xl font-bold text-amber-700">
                    {{ $resolvedDiscrepancyCount }}
                </p>
            </div>

            <div class="rounded-lg bg-gray-100 p-4">
                <p class="text-sm text-gray-700">Closed</p>
                <p class="mt-1 text-2xl font-bold text-gray-800">
                    {{ $closedDiscrepancyCount }}
                </p>
            </div>

        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div>
        <h2 class="mb-4 font-semibold text-sam-ink">
            Manager Workspace
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <a href="{{ route('manager.shipments.index') }}"
               class="rounded-xl border border-sam-border bg-white p-5 shadow-sm transition hover:border-sam-accent">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-xl">
                        📦
                    </span>

                    <div>
                        <h3 class="font-semibold text-sam-ink">
                            Shipments
                        </h3>
                        <p class="mt-1 text-sm text-gray-600">
                            View and monitor shipment progress.
                        </p>
                    </div>
                </div>
            </a>

            <a href="{{ route('manager.discrepancies.index') }}"
               class="rounded-xl border border-sam-border bg-white p-5 shadow-sm transition hover:border-sam-accent">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-red-50 text-xl">
                        !
                    </span>

                    <div>
                        <h3 class="font-semibold text-sam-ink">
                            Discrepancies
                        </h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Assign, resolve and close discrepancy cases.
                        </p>
                    </div>
                </div>
            </a>

        </div>
    </div>

    {{-- SHIPMENTS AWAITING CAMEROON --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sam-border p-5">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    Shipments Awaiting Cameroon Reception
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Shipments recorded as received in France that still need Cameroon reception.
                </p>
            </div>

            <a href="{{ route('manager.shipments.index') }}"
               class="text-sm font-semibold text-sam-accent hover:underline">
                View all shipments
            </a>
        </div>

        @if($awaitingCameroonShipments->isEmpty())
            <div class="p-8 text-center">
                <p class="font-medium text-gray-700">
                    No shipments are currently awaiting Cameroon reception.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                Tracking Number
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                Order
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                Agent
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                Shipment Date
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                Open Issues
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">

                        @foreach($awaitingCameroonShipments as $shipment)
                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-sam-ink">
                                    {{ $shipment->tracking_number ?: 'Not provided' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    {{ $shipment->order?->order_number ?? 'N/A' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    {{ $shipment->order?->agent?->name ?? 'Unassigned' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    {{ $shipment->shipment_date?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if($shipment->open_discrepancies_count > 0)
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            {{ $shipment->open_discrepancies_count }} unresolved
                                        </span>
                                    @else
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            No open issues
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @endif

    </div>

    {{-- RECENT DISCREPANCIES --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sam-border p-5">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    Recent Discrepancies
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Latest reported discrepancy cases.
                </p>
            </div>

            <a href="{{ route('manager.discrepancies.index') }}"
               class="text-sm font-semibold text-sam-accent hover:underline">
                View all
            </a>
        </div>

        @if($recentDiscrepancies->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-gray-600">
                    No discrepancies have been reported yet.
                </p>
            </div>
        @else
            <div class="divide-y divide-sam-border">

                @foreach($recentDiscrepancies as $discrepancy)
                    <div class="flex flex-wrap items-start justify-between gap-3 p-5">

                        <div class="min-w-0">
                            <p class="font-medium text-sam-ink">
                                {{ ucfirst(str_replace('_', ' ', $discrepancy->type)) }}
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                Order:
                                {{ $discrepancy->shipment?->order?->order_number ?? 'N/A' }}
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                Assigned to:
                                {{ $discrepancy->assignee?->name ?? 'Unassigned' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Reported {{ $discrepancy->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        @php
                            $statusClasses = match($discrepancy->status) {
                                'open' => 'bg-red-100 text-red-700',
                                'investigating' => 'bg-amber-100 text-amber-700',
                                'resolved' => 'bg-blue-100 text-blue-700',
                                'closed' => 'bg-green-100 text-green-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                            {{ ucfirst(str_replace('_', ' ', $discrepancy->status)) }}
                        </span>

                    </div>
                @endforeach

            </div>
        @endif

    </div>

</div>
@endsection
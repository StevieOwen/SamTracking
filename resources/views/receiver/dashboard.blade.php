@extends('layouts.app')

@section('content')
<div class="space-y-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-sam-ink">
                Receiver Dashboard
            </h1>
            <p class="mt-1 text-sm font-medium text-gray-600">
                Monitor incoming shipments and France reception activities.
            </p>
        </div>

        <a href="{{ route('receiver.receptions.index') }}"
           class="inline-flex items-center justify-center rounded-lg bg-sam-accent px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
            View reception records
        </a>
    </div>

    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-gray-700">
                Awaiting inspection
            </p>
            <p class="mt-4 text-3xl font-bold text-sam-ink">
                {{ $pendingCount }}
            </p>
            <p class="mt-1 text-xs font-medium text-gray-600">
                Shipments requiring France inspection
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-gray-700">
                Received in France
            </p>
            <p class="mt-4 text-3xl font-bold text-sam-ink">
                {{ $receivedCount }}
            </p>
            <p class="mt-1 text-xs font-medium text-gray-600">
                Successful reception confirmations
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-gray-700">
                Open discrepancies
            </p>
            <p class="mt-4 text-3xl font-bold text-sam-ink">
                {{ $exceptionCount }}
            </p>
            <p class="mt-1 text-xs font-medium text-gray-600">
                Issues awaiting resolution
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-gray-700">
                Not received
            </p>
            <p class="mt-4 text-3xl font-bold text-sam-ink">
                {{ $notReceivedCount }}
            </p>
            <p class="mt-1 text-xs font-medium text-gray-600">
                Unsuccessful reception attempts
            </p>
        </div>

    </div>
    @include('components.dashboard-notifications')

    {{-- TRACKING NUMBER SEARCH --}}
    <section class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-lg font-bold text-sam-ink">
                Find a shipment
            </h2>
            <p class="mt-1 text-sm font-medium text-gray-600">
                Search for a shipment using its carrier tracking number.
            </p>
        </div>

        <form method="GET"
              action="{{ route('receiver.dashboard') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <input
                    type="text"
                    name="tracking_number"
                    value="{{ $trackingNumber }}"
                    placeholder="Enter tracking number..."
                    class="w-full rounded-lg border border-sam-border bg-white px-4 py-3 text-sm text-sam-ink placeholder:text-gray-500 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
            </div>

            <button type="submit"
                    class="rounded-lg bg-sam-accent px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">
                Search shipment
            </button>

            @if ($trackingNumber !== '')
                <a href="{{ route('receiver.dashboard') }}"
                   class="rounded-lg border border-sam-border px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Clear
                </a>
            @endif

        </form>

        {{-- SEARCH RESULTS --}}
        @if ($trackingNumber !== '')

            <div class="mt-6 border-t border-sam-border pt-5">

                <div class="mb-4">
                    <h3 class="font-semibold text-sam-ink">
                        Search results
                    </h3>
                    <p class="mt-1 text-sm font-medium text-gray-600">
                        Results for tracking number:
                        <span class="font-semibold text-sam-ink">
                            {{ $trackingNumber }}
                        </span>
                    </p>
                </div>

                @if ($searchResults && $searchResults->count() > 0)

                    <div class="space-y-3">

                        @foreach ($searchResults as $shipment)

                            <div class="rounded-lg border border-sam-border p-4">

                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                    <div class="min-w-0 space-y-1">

                                        <p class="font-bold text-sam-ink">
                                            Order {{ $shipment->order?->order_number ?? 'N/A' }}
                                        </p>

                                        <p class="text-sm font-medium text-gray-700">
                                            Tracking number:
                                            <span class="font-semibold text-sam-ink">
                                                {{ $shipment->tracking_number }}
                                            </span>
                                        </p>

                                        <p class="text-sm font-medium text-gray-600">
                                            Carrier: {{ $shipment->carrier }}
                                        </p>

                                        <p class="text-sm font-medium text-gray-600">
                                            Agent: {{ $shipment->order?->agent?->name ?? 'Unknown' }}
                                        </p>

                                        <p class="text-xs font-medium text-gray-600">
                                            Shipment date:
                                            {{ $shipment->shipment_date?->format('d M Y') ?? 'N/A' }}
                                        </p>

                                    </div>

                                    <div class="flex flex-col items-start gap-2 sm:items-end">

                                        @if ($shipment->status === 'received_in_france')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Received in France
                                            </span>
                                        @elseif ($shipment->status === 'received_in_cameroon')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Received in Cameroon
                                            </span>
                                        @elseif ($shipment->status === 'in_transit')
                                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                                In transit
                                            </span>
                                        @elseif ($shipment->status === 'awaiting_france_confirmation')
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                                Awaiting France confirmation
                                            </span>
                                        @elseif ($shipment->status === 'awaiting_cameroon_reception')
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                                Awaiting Cameroon reception
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                            </span>
                                        @endif

                                        <span class="text-xs font-medium text-gray-600">
                                            {{ $shipment->open_discrepancies_count }} open discrepancies
                                        </span>

                                        @if ($shipment->tracking_url)
                                            <a href="{{ $shipment->tracking_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="text-sm font-semibold text-blue-700 hover:underline">
                                                Track with carrier →
                                            </a>
                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="mt-4">
                        {{ $searchResults->links() }}
                    </div>

                @else

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-5">
                        <p class="font-semibold text-amber-900">
                            No matching shipment found.
                        </p>
                        <p class="mt-1 text-sm font-medium text-amber-800">
                            Check the tracking number and try again.
                        </p>
                    </div>

                @endif

            </div>

        @endif

    </section>

    {{-- QUICK ACTIONS --}}
    <section class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-lg font-bold text-sam-ink">
                Quick actions
            </h2>
            <p class="mt-1 text-sm font-medium text-gray-600">
                Access your main reception tasks.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            <a href="{{ route('receiver.receptions.index') }}"
               class="flex items-center gap-4 rounded-lg border border-sam-border p-4 transition hover:border-sam-accent hover:bg-gray-50">

                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-xl">
                    📦
                </span>

                <span>
                    <span class="block text-sm font-bold text-sam-ink">
                        Inspect incoming shipments
                    </span>
                    <span class="mt-1 block text-xs font-medium text-gray-600">
                        Review packages and record reception results.
                    </span>
                </span>

            </a>

            <a href="{{ route('receiver.receptions.index') }}"
               class="flex items-center gap-4 rounded-lg border border-sam-border p-4 transition hover:border-sam-accent hover:bg-gray-50">

                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-xl">
                    ✓
                </span>

                <span>
                    <span class="block text-sm font-bold text-sam-ink">
                        Reception records
                    </span>
                    <span class="mt-1 block text-xs font-medium text-gray-600">
                        View previous France reception confirmations.
                    </span>
                </span>

            </a>

        </div>

    </section>

    {{-- RECENT INCOMING SHIPMENTS --}}
    <section class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-sam-border p-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-sam-ink">
                    Incoming shipments
                </h2>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Shipments currently awaiting France inspection.
                </p>
            </div>

            <a href="{{ route('receiver.receptions.index') }}"
               class="text-sm font-semibold text-blue-700 hover:underline">
                View all shipments
            </a>

        </div>

        @forelse ($recentShipments as $shipment)

            <div class="border-b border-sam-border p-5 last:border-b-0">

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div class="min-w-0">

                        <p class="font-bold text-sam-ink">
                            Order {{ $shipment->order?->order_number ?? 'N/A' }}
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-700">
                            Carrier: {{ $shipment->carrier }}
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-600">
                            Tracking number:
                            {{ $shipment->tracking_number ?: 'Not provided' }}
                        </p>

                        <p class="mt-1 text-xs font-medium text-gray-600">
                            Shipment date:
                            {{ $shipment->shipment_date?->format('d M Y') ?? 'N/A' }}
                        </p>

                    </div>

                    <div class="flex flex-col items-start gap-2 sm:items-end">

                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                            Awaiting inspection
                        </span>

                        <a href="{{ route('receiver.receptions.index') }}"
                           class="text-sm font-semibold text-blue-700 hover:underline">
                            Inspect shipments →
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-8 text-center">
                <p class="font-semibold text-gray-700">
                    No incoming shipments to inspect.
                </p>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    New shipments will appear here when they are ready for France reception.
                </p>
            </div>

        @endforelse

    </section>

    {{-- RECENT RECEPTION CONFIRMATIONS --}}
    <section class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="border-b border-sam-border p-5">
            <h2 class="text-lg font-bold text-sam-ink">
                Recent reception confirmations
            </h2>
            <p class="mt-1 text-sm font-medium text-gray-600">
                Latest reception results recorded in France.
            </p>
        </div>

        @forelse ($recentConfirmations as $confirmation)

            <div class="flex flex-col gap-3 border-b border-sam-border p-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="font-bold text-sam-ink">
                        Order {{ $confirmation->shipment?->order?->order_number ?? 'N/A' }}
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-700">
                        Confirmed by:
                        {{ $confirmation->confirmer?->name ?? 'Unknown' }}
                    </p>

                    <p class="mt-1 text-xs font-medium text-gray-600">
                        {{ $confirmation->confirmed_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                    </p>
                </div>

                <div>
                    @if ($confirmation->result === 'received')
                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            Received
                        </span>
                    @elseif ($confirmation->result === 'received_with_exception')
                        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                            Received with exception
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                            Not received
                        </span>
                    @endif
                </div>

            </div>

        @empty

            <div class="p-8 text-center">
                <p class="font-semibold text-gray-700">
                    No reception confirmations yet.
                </p>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    Your recorded inspections will appear here.
                </p>
            </div>

        @endforelse

    </section>

</div>
@endsection

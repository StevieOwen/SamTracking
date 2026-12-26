@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">France reception dashboard</h1>
        <p class="mt-1 text-sm font-medium text-gray-600">
            Inspect incoming shipments, confirm physical receipt and report discrepancies.
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DASHBOARD STATISTICS --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl border border-sam-border bg-white p-5">
            <p class="text-sm font-semibold text-gray-700">Awaiting inspection</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">{{ $pendingCount }}</p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5">
            <p class="text-sm font-semibold text-gray-700">Open discrepancies</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">{{ $openDiscrepancyCount }}</p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5">
            <p class="text-sm font-semibold text-gray-700">France confirmations</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">{{ $receivedCount }}</p>
        </div>

    </div>

    {{-- INCOMING SHIPMENTS --}}
    <section class="space-y-4">

        <div>
            <h2 class="text-lg font-semibold text-sam-ink">
                Shipments awaiting inspection
            </h2>
            <p class="mt-1 text-sm font-medium text-gray-600">
                Check the shipment and its contents before confirming physical receipt.
            </p>
        </div>

        @forelse ($shipments as $shipment)

            <article class="overflow-hidden rounded-xl border border-sam-border bg-white">

                {{-- SHIPMENT HEADER --}}
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sam-border p-5">

                    <div>
                        <h3 class="font-semibold text-sam-ink">
                            Order {{ $shipment->order?->order_number ?? '—' }}
                        </h3>

                        <p class="mt-1 text-sm font-medium text-gray-600">
                            Shipment #{{ $shipment->id }}
                            · {{ $shipment->carrier }}
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-600">
                            Agent: {{ $shipment->order?->agent?->name ?? 'Unknown' }}
                        </p>
                    </div>

                    <div class="text-sm font-medium text-gray-600">
                        <p>Shipment date</p>
                        <p class="mt-1 font-semibold text-sam-ink">
                            {{ $shipment->shipment_date?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                </div>

                {{-- TRACKING INFORMATION --}}
                <div class="grid gap-4 p-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-600">
                            Tracking number
                        </p>
                        <p class="mt-1 text-sm font-medium text-sam-ink">
                            {{ $shipment->tracking_number ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-600">
                            Expected delivery
                        </p>
                        <p class="mt-1 text-sm font-medium text-sam-ink">
                            {{ $shipment->expected_delivery_date?->format('d M Y') ?? 'Not specified' }}
                        </p>
                    </div>

                    @if ($shipment->tracking_url)
                        <div>
                            <a href="{{ $shipment->tracking_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-sm font-semibold text-sam-accent hover:underline">
                                Open carrier tracking
                            </a>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-600">
                            Discrepancies
                        </p>
                        <p class="mt-1 text-sm font-medium text-sam-ink">
                            {{ $shipment->open_discrepancies_count }} open
                        </p>
                    </div>

                </div>

                {{-- EXPECTED ITEMS --}}
                <div class="border-t border-sam-border px-5 py-4">

                    <h4 class="text-sm font-semibold text-sam-ink">
                        Expected items
                    </h4>

                    <div class="mt-3 space-y-2">

                        @foreach ($shipment->shipmentItems as $shipmentItem)

                            <div class="flex flex-wrap justify-between gap-2 text-sm">

                                <span class="font-medium text-sam-ink">
                                    {{ $shipmentItem->orderItem?->item_name ?? 'Unknown item' }}
                                </span>

                                <span class="font-medium text-gray-700">
                                    Quantity:
                                    {{ number_format((float) $shipmentItem->quantity, 3) }}
                                    {{ $shipmentItem->orderItem?->unit_of_measure }}
                                </span>

                            </div>

                        @endforeach

                    </div>
                </div>

                {{-- CONFIRMATION FORM --}}
                <div class="border-t border-sam-border bg-gray-50 p-5">

                    <h4 class="font-semibold text-sam-ink">
                        Confirm physical inspection
                    </h4>

                    <form method="POST"
                          action="{{ route('receiver.receptions.confirm', $shipment) }}"
                          class="mt-4 space-y-4">

                        @csrf

                        <div>
                            <label for="result-{{ $shipment->id }}"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Inspection result
                            </label>

                            <select id="result-{{ $shipment->id }}"
                                    name="result"
                                    required
                                    class="w-full rounded-lg border border-sam-border bg-white px-3 py-2 text-sm text-sam-ink focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20">

                                <option value="">Select result</option>
                                <option value="received">All goods received correctly</option>
                                <option value="received_with_exception">Received with exceptions</option>
                                <option value="not_received">Goods not received</option>

                            </select>
                        </div>

                        <div>
                            <label for="notes-{{ $shipment->id }}"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Inspection notes
                            </label>

                            <textarea id="notes-{{ $shipment->id }}"
                                      name="notes"
                                      rows="3"
                                      maxlength="5000"
                                      class="w-full rounded-lg border border-sam-border bg-white px-3 py-2 text-sm text-sam-ink placeholder:text-gray-500 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                                      placeholder="Describe the condition of the goods or any exceptions..."></textarea>
                        </div>

                        <button type="submit"
                                class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90">
                            Submit inspection
                        </button>

                    </form>
                </div>

                {{-- REPORT DISCREPANCY --}}
                <details class="border-t border-sam-border p-5">

                    <summary class="cursor-pointer text-sm font-semibold text-sam-ink">
                        Report a missing, damaged or incorrect item
                    </summary>

                    <form method="POST"
                          action="{{ route('receiver.discrepancies.store', $shipment) }}"
                          class="mt-4 space-y-4">

                        @csrf

                        <div>
                            <label for="type-{{ $shipment->id }}"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Discrepancy type
                            </label>

                            <select id="type-{{ $shipment->id }}"
                                    name="type"
                                    required
                                    class="w-full rounded-lg border border-sam-border bg-white px-3 py-2 text-sm text-sam-ink focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20">

                                <option value="">Select issue type</option>
                                <option value="missing_item">Missing item</option>
                                <option value="incorrect_item">Incorrect item</option>
                                <option value="damaged_item">Damaged item</option>
                                <option value="quantity_mismatch">Quantity mismatch</option>
                                <option value="other">Other</option>

                            </select>
                        </div>

                        <div>
                            <label for="description-{{ $shipment->id }}"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Description
                            </label>

                            <textarea id="description-{{ $shipment->id }}"
                                      name="description"
                                      rows="3"
                                      minlength="5"
                                      maxlength="255"
                                      required
                                      class="w-full rounded-lg border border-sam-border bg-white px-3 py-2 text-sm text-sam-ink placeholder:text-gray-500 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                                      placeholder="Describe the issue clearly..."></textarea>
                        </div>

                        <button type="submit"
                                class="rounded-lg border border-sam-border px-5 py-2.5 text-sm font-semibold text-sam-ink transition hover:bg-gray-100">
                            Report discrepancy
                        </button>

                    </form>

                </details>

            </article>

        @empty

            <div class="rounded-xl border border-sam-border bg-white p-8 text-center">

                <h3 class="font-semibold text-sam-ink">
                    No shipments awaiting inspection
                </h3>

                <p class="mt-2 text-sm font-medium text-gray-600">
                    New eligible shipments will appear here.
                </p>

            </div>

        @endforelse

        <div>
            {{ $shipments->links() }}
        </div>

    </section>

    {{-- RECENT FRANCE CONFIRMATIONS --}}
    <section class="space-y-4">

        <div>
            <h2 class="text-lg font-semibold text-sam-ink">
                Recent France confirmations
            </h2>

            <p class="mt-1 text-sm font-medium text-gray-600">
                A record of recent physical reception checks.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-sam-border bg-white">

            @forelse ($recentConfirmations as $confirmation)

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sam-border p-4 last:border-b-0">

                    <div>
                        <p class="text-sm font-semibold text-sam-ink">
                            Order {{ $confirmation->shipment?->order?->order_number ?? '—' }}
                            · Shipment #{{ $confirmation->shipment_id }}
                        </p>

                        <p class="mt-1 text-xs font-medium text-gray-600">
                            {{ $confirmation->confirmed_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                        </p>
                    </div>

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                        {{ ucfirst(str_replace('_', ' ', $confirmation->result)) }}
                    </span>

                </div>

            @empty

                <p class="p-5 text-sm font-medium text-gray-600">
                    No France reception confirmations recorded yet.
                </p>

            @endforelse

        </div>

        {{ $recentConfirmations->links() }}

    </section>

</div>
@endsection

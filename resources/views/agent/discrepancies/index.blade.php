@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">
            My discrepancies
        </h1>
        <p class="mt-1 text-sm text-gray-600">
            Review issues reported against your shipments and respond to them.
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- EMPTY STATE --}}
    @if ($discrepancies->isEmpty())
        <div class="rounded-xl border border-sam-border bg-white p-8 text-center">
            <h2 class="font-semibold text-sam-ink">
                No discrepancies assigned to you
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Any discrepancy assigned to you will appear here.
            </p>
        </div>
    @else

        {{-- DISCREPANCY TABLE --}}
        <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Reference
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Order
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Issue
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Stage
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Status
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-700">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">

                        @foreach ($discrepancies as $discrepancy)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-sam-ink">
                                    #{{ $discrepancy->id }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                    {{ $discrepancy->shipment?->order?->order_number ?? '—' }}
                                </td>

                                <td class="max-w-xs px-4 py-4 text-sm text-sam-ink">
                                    <span class="font-medium">
                                        {{ ucfirst(str_replace('_', ' ', $discrepancy->type)) }}
                                    </span>
                                    <p class="mt-1 truncate text-gray-600">
                                        {{ $discrepancy->description }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                    {{ ucfirst($discrepancy->stage ?? '—') }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-sm">
                                    @php
                                        $statusClasses = match ($discrepancy->status) {
                                            'open' => 'bg-red-100 text-red-800',
                                            'investigating' => 'bg-amber-100 text-amber-800',
                                            'resolved' => 'bg-blue-100 text-blue-800',
                                            'closed' => 'bg-green-100 text-green-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                                        {{ ucfirst($discrepancy->status) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-right text-sm">
                                    <a href="{{ route('agent.discrepancies.show', $discrepancy) }}"
                                       class="font-semibold text-sam-accent hover:underline">
                                        View details
                                    </a>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-sam-border px-4 py-3">
                {{ $discrepancies->links() }}
            </div>
        </div>

    @endif
</div>
@endsection

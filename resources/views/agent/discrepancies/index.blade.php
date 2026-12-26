@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    <div>
        <h1 class="text-2xl font-bold text-sam-ink">My discrepancies</h1>
        <p class="mt-1 text-sm text-sam-muted">
            Review issues reported against your shipments and respond to them.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($discrepancies->isEmpty())
        <div class="rounded-xl border border-sam-border bg-white p-8 text-center">
            <h2 class="font-semibold text-sam-ink">No discrepancies assigned to you</h2>
            <p class="mt-2 text-sm text-sam-muted">
                Any discrepancy assigned to you will appear here.
            </p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-sam-border bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sam-border">
                    <thead class="bg-sam-muted/30">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-sam-muted">Reference</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-sam-muted">Order</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-sam-muted">Issue</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-sam-muted">Stage</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-sam-muted">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-sam-muted">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sam-border">
                        @foreach ($discrepancies as $discrepancy)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-sam-ink">
                                    #{{ $discrepancy->id }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm text-sam-ink">
                                    {{ $discrepancy->shipment?->order?->order_number ?? '—' }}
                                </td>
                                <td class="max-w-xs px-4 py-4 text-sm text-sam-ink">
                                    <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $discrepancy->type)) }}</span>
                                    <p class="mt-1 truncate text-sam-muted">{{ $discrepancy->description }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm text-sam-ink">
                                    {{ ucfirst($discrepancy->stage ?? '—') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm">
                                    <span class="rounded-full bg-sam-muted px-3 py-1 text-xs font-medium text-sam-ink">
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

            <div class="border-t border-sam-border px-4 py-3">
                {{ $discrepancies->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

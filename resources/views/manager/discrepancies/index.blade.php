@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">
            Discrepancy Management
        </h1>
        <p class="mt-1 text-sm text-gray-600">
            Review reported issues, assign responsible agents, resolve problems and close cases.
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION / ERROR MESSAGE --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-semibold">Please check the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Total Discrepancies</p>
            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $totalDiscrepancies }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Open / Investigating</p>
            <p class="mt-2 text-3xl font-bold text-red-700">
                {{ $openDiscrepancyCount }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Resolved</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">
                {{ $resolvedDiscrepancyCount }}
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Closed</p>
            <p class="mt-2 text-3xl font-bold text-green-700">
                {{ $closedDiscrepancyCount }}
            </p>
        </div>

    </div>

    {{-- SEARCH AND FILTERS --}}
    <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">

        <form method="GET"
              action="{{ route('manager.discrepancies.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div class="md:col-span-2">
                <label for="search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search discrepancies
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Description, order, tracking number or agent..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
                    <option value="">All statuses</option>

                    @foreach ($allowedStatuses as $discrepancyStatus)
                        <option value="{{ $discrepancyStatus }}"
                            @selected($status === $discrepancyStatus)>
                            {{ ucfirst($discrepancyStatus) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="stage" class="mb-1 block text-sm font-medium text-gray-700">
                    Stage
                </label>

                <select
                    name="stage"
                    id="stage"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-sam-accent focus:outline-none focus:ring-2 focus:ring-sam-accent/20"
                >
                    <option value="">All stages</option>

                    @foreach ($allowedStages as $discrepancyStage)
                        <option value="{{ $discrepancyStage }}"
                            @selected($stage === $discrepancyStage)>
                            {{ ucfirst($discrepancyStage) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-3 md:col-span-4">
                <button
                    type="submit"
                    class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
                >
                    Search / Filter
                </button>

                @if ($search !== '' || $status !== '' || $stage !== '')
                    <a
                        href="{{ route('manager.discrepancies.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Clear filters
                    </a>
                @endif
            </div>

        </form>
    </div>

    {{-- DISCREPANCY LIST --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sam-border p-5">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    All Discrepancies
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Manage reported issues across all shipments.
                </p>
            </div>

            <span class="text-sm text-gray-600">
                {{ $discrepancies->total() }} record(s) found
            </span>
        </div>

        @if ($discrepancies->isEmpty())

            <div class="p-10 text-center">
                <h3 class="font-semibold text-sam-ink">
                    No discrepancies found
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    There are no discrepancies matching your current filters.
                </p>
            </div>

        @else

            <div class="divide-y divide-sam-border">

                @foreach ($discrepancies as $discrepancy)

                    @php
                        $statusClasses = match ($discrepancy->status) {
                            'open' => 'bg-red-100 text-red-800',
                            'investigating' => 'bg-amber-100 text-amber-800',
                            'resolved' => 'bg-blue-100 text-blue-800',
                            'closed' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800',
                        };

                        $canManage = in_array(
                            $discrepancy->status,
                            ['open', 'investigating'],
                            true
                        );

                        $activityLogs = $activityLogsByDiscrepancy->get(
                            (string) $discrepancy->id,
                            collect()
                        );
                    @endphp

                    <div class="p-5">

                        {{-- MAIN INFORMATION --}}
                        <div class="flex flex-col justify-between gap-4 xl:flex-row">

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-semibold text-sam-ink">
                                        Discrepancy #{{ $discrepancy->id }}
                                    </h3>

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                                        {{ ucfirst($discrepancy->status) }}
                                    </span>

                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ ucfirst($discrepancy->stage ?? 'Unknown stage') }}
                                    </span>
                                </div>

                                <p class="mt-2 text-sm font-medium text-gray-800">
                                    {{ ucfirst(str_replace('_', ' ', $discrepancy->type)) }}
                                </p>

                                <p class="mt-1 text-sm leading-6 text-gray-700">
                                    {{ $discrepancy->description }}
                                </p>

                                <div class="mt-3 grid grid-cols-1 gap-2 text-sm sm:grid-cols-2 xl:grid-cols-3">

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Order:</span>
                                        {{ $discrepancy->shipment?->order?->order_number ?? 'N/A' }}
                                    </p>

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Tracking:</span>
                                        {{ $discrepancy->shipment?->tracking_number ?? 'Not provided' }}
                                    </p>

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Agent:</span>
                                        {{ $discrepancy->shipment?->order?->agent?->name ?? 'Unassigned' }}
                                    </p>

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Reported by:</span>
                                        {{ $discrepancy->reporter?->name ?? 'Unknown' }}
                                    </p>

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Assigned to:</span>
                                        {{ $discrepancy->assignee?->name ?? 'Unassigned' }}
                                    </p>

                                    <p class="text-gray-600">
                                        <span class="font-medium text-gray-800">Reported:</span>
                                        {{ $discrepancy->created_at?->format('d M Y, H:i') ?? '—' }}
                                    </p>

                                </div>

                                @if ($discrepancy->resolution)
                                    <div class="mt-4 rounded-lg border border-blue-100 bg-blue-50 p-3">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-800">
                                            Resolution
                                        </p>
                                        <p class="mt-1 text-sm text-blue-900">
                                            {{ $discrepancy->resolution }}
                                        </p>
                                    </div>
                                @endif

                                @if ($discrepancy->resolved_by || $discrepancy->closed_by)
                                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-gray-600">
                                        @if ($discrepancy->resolver)
                                            <span>
                                                Resolved by: {{ $discrepancy->resolver->name }}
                                            </span>
                                        @endif

                                        @if ($discrepancy->closer)
                                            <span>
                                                Closed by: {{ $discrepancy->closer->name }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                            </div>

                            {{-- ACTIONS --}}
                            <div class="flex flex-wrap items-start gap-2 xl:max-w-xs">

                                @if ($canManage)
                                    <details class="w-full rounded-lg border border-sam-border bg-gray-50 p-3">
                                        <summary class="cursor-pointer text-sm font-semibold text-sam-ink">
                                            Manage discrepancy
                                        </summary>

                                        <div class="mt-4 space-y-5">

                                            {{-- ASSIGN / REASSIGN --}}
                                            <form
                                                method="POST"
                                                action="{{ route('manager.discrepancies.assign', $discrepancy) }}"
                                                class="space-y-3"
                                            >
                                                @csrf

                                                <h4 class="text-sm font-semibold text-gray-800">
                                                    Assign / Reassign agent
                                                </h4>

                                                <div>
                                                    <label class="mb-1 block text-xs font-medium text-gray-700">
                                                        Responsible agent
                                                    </label>

                                                    <select
                                                        name="assigned_to"
                                                        required
                                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900"
                                                    >
                                                        <option value="">Select an agent</option>

                                                        @foreach ($agents as $agent)
                                                            <option
                                                                value="{{ $agent->user_id }}"
                                                                @selected($discrepancy->assigned_to === $agent->user_id)
                                                            >
                                                                {{ $agent->name }} ({{ $agent->email }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-medium text-gray-700">
                                                        Reason for assignment
                                                    </label>

                                                    <textarea
                                                        name="reason"
                                                        rows="2"
                                                        required
                                                        minlength="5"
                                                        maxlength="1000"
                                                        placeholder="Explain why this agent is being assigned..."
                                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900"
                                                    ></textarea>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-100"
                                                >
                                                    Save assignment
                                                </button>
                                            </form>

                                            <div class="border-t border-gray-200"></div>

                                            {{-- RESOLVE --}}
                                            <form
                                                method="POST"
                                                action="{{ route('manager.discrepancies.resolve', $discrepancy) }}"
                                                class="space-y-3"
                                            >
                                                @csrf

                                                <h4 class="text-sm font-semibold text-gray-800">
                                                    Resolve discrepancy
                                                </h4>

                                                <div>
                                                    <label class="mb-1 block text-xs font-medium text-gray-700">
                                                        Resolution details
                                                    </label>

                                                    <textarea
                                                        name="resolution"
                                                        rows="3"
                                                        required
                                                        minlength="5"
                                                        maxlength="5000"
                                                        placeholder="Describe how the discrepancy was resolved..."
                                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900"
                                                    ></textarea>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800"
                                                >
                                                    Mark as resolved
                                                </button>
                                            </form>

                                            <div class="border-t border-gray-200"></div>

                                            {{-- CLOSE --}}
                                            <form
                                                method="POST"
                                                action="{{ route('manager.discrepancies.close', $discrepancy) }}"
                                                class="space-y-3"
                                            >
                                                @csrf

                                                <h4 class="text-sm font-semibold text-gray-800">
                                                    Close discrepancy
                                                </h4>

                                                <p class="text-xs text-gray-600">
                                                    Use closure when the case is ready to be administratively closed, including when you must close it because the responsible agent is unavailable.
                                                </p>

                                                <div>
                                                    <label class="mb-1 block text-xs font-medium text-gray-700">
                                                        Closure reason
                                                    </label>

                                                    <textarea
                                                        name="reason"
                                                        rows="2"
                                                        required
                                                        minlength="5"
                                                        maxlength="5000"
                                                        placeholder="Explain why this case is being closed..."
                                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900"
                                                    ></textarea>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-lg bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900"
                                                >
                                                    Close discrepancy
                                                </button>
                                            </form>

                                        </div>
                                    </details>
                                @else
                                    <span class="text-xs text-gray-500">
                                        No further management actions available.
                                    </span>
                                @endif

                            </div>

                        </div>

                        {{-- ASSIGNMENT HISTORY --}}
                        <details class="mt-5 border-t border-sam-border pt-4">
                            <summary class="cursor-pointer text-sm font-semibold text-sam-accent">
                                Assignment history ({{ $discrepancy->assignments->count() }})
                            </summary>

                            <div class="mt-3 space-y-3">
                                @forelse ($discrepancy->assignments as $assignment)
                                    <div class="rounded-lg bg-gray-50 p-3 text-sm">
                                        <p class="font-medium text-gray-800">
                                            Assigned to:
                                            {{ $assignment->assignee?->name ?? 'Unassigned' }}
                                        </p>

                                        <p class="mt-1 text-gray-600">
                                            By:
                                            {{ $assignment->assigner?->name ?? 'Unknown' }}
                                        </p>

                                        <p class="mt-1 text-gray-600">
                                            Reason: {{ $assignment->reason }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $assignment->assigned_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                                        </p>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-600">
                                        No assignment history recorded.
                                    </p>
                                @endforelse
                            </div>
                        </details>

                        {{-- ACTIVITY HISTORY --}}
                        <details class="mt-4 border-t border-sam-border pt-4">
                            <summary class="cursor-pointer text-sm font-semibold text-sam-accent">
                                Activity history ({{ $activityLogs->count() }})
                            </summary>

                            <div class="mt-3 space-y-3">
                                @forelse ($activityLogs as $activity)
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $activity->action }}
                                        </p>

                                        <p class="mt-1 text-sm text-gray-700">
                                            {{ $activity->description }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $activity->user?->name ?? 'System' }}
                                            ·
                                            {{ $activity->created_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                                        </p>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-600">
                                        No activity records found.
                                    </p>
                                @endforelse
                            </div>
                        </details>

                    </div>

                @endforeach

            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-sam-border px-5 py-4">
                {{ $discrepancies->links() }}
            </div>

        @endif

    </div>

</div>
@endsection

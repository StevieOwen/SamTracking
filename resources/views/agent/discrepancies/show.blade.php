@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('agent.discrepancies.index') }}"
               class="text-sm font-medium text-sam-accent hover:underline">
                ← Back to discrepancies
            </a>

            <h1 class="mt-2 text-2xl font-bold text-sam-ink">
                Discrepancy #{{ $discrepancy->id }}
            </h1>

            <p class="mt-1 text-sm text-sam-muted">
                Order: {{ $discrepancy->shipment?->order?->order_number ?? '—' }}
            </p>
        </div>

        <span class="rounded-full bg-sam-muted px-4 py-2 text-sm font-semibold text-sam-ink">
            {{ ucfirst($discrepancy->status) }}
        </span>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Reported issue --}}
    <section class="rounded-xl border border-sam-border bg-white p-5">
        <h2 class="text-lg font-semibold text-sam-ink">Reported issue</h2>

        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase text-sam-muted">Issue type</dt>
                <dd class="mt-1 text-sm text-sam-ink">
                    {{ ucfirst(str_replace('_', ' ', $discrepancy->type)) }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase text-sam-muted">Stage</dt>
                <dd class="mt-1 text-sm text-sam-ink">
                    {{ ucfirst($discrepancy->stage ?? '—') }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase text-sam-muted">Reported by</dt>
                <dd class="mt-1 text-sm text-sam-ink">
                    {{ $discrepancy->reporter?->name ?? 'Unknown' }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase text-sam-muted">Assigned to</dt>
                <dd class="mt-1 text-sm text-sam-ink">
                    {{ $discrepancy->assignee?->name ?? 'Not assigned' }}
                </dd>
            </div>
        </dl>

        <div class="mt-5 border-t border-sam-border pt-4">
            <h3 class="text-sm font-semibold text-sam-ink">Description</h3>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-sam-muted">{{ $discrepancy->description }}</p>
        </div>

        @if ($discrepancy->shipment)
            <div class="mt-5 border-t border-sam-border pt-4">
                <h3 class="text-sm font-semibold text-sam-ink">Shipment information</h3>

                <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-sam-muted">Carrier</dt>
                        <dd class="mt-1 text-sm text-sam-ink">
                            {{ $discrepancy->shipment->carrier }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-sam-muted">Tracking number</dt>
                        <dd class="mt-1 text-sm text-sam-ink">
                            {{ $discrepancy->shipment->tracking_number ?? 'Not provided' }}
                        </dd>
                    </div>
                </dl>
            </div>
        @endif
    </section>

    {{-- Assignment history --}}
    <section class="rounded-xl border border-sam-border bg-white p-5">
        <h2 class="text-lg font-semibold text-sam-ink">Assignment history</h2>

        @forelse ($discrepancy->assignments as $assignment)
            <div class="mt-4 border-l-2 border-sam-border pl-4">
                <p class="text-sm font-medium text-sam-ink">
                    Assigned to {{ $assignment->assignee?->name ?? 'Unassigned user' }}
                </p>

                <p class="mt-1 text-sm text-sam-muted">
                    By {{ $assignment->assigner?->name ?? 'System' }}
                </p>

                <p class="mt-1 text-sm text-sam-muted">
                    {{ $assignment->reason }}
                </p>

                <p class="mt-1 text-xs text-sam-muted">
                    {{ $assignment->assigned_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                </p>
            </div>
        @empty
            <p class="mt-3 text-sm text-sam-muted">No assignment history available.</p>
        @endforelse
    </section>

    {{-- Activity and responses --}}
    <section class="rounded-xl border border-sam-border bg-white p-5">
        <h2 class="text-lg font-semibold text-sam-ink">Activity and responses</h2>

        @forelse ($activityLogs as $log)
            <div class="mt-4 border-l-2 border-sam-border pl-4">
                <p class="text-sm font-medium text-sam-ink">
                    {{ $log->user?->name ?? 'System' }}
                    <span class="font-normal text-sam-muted">
                        · {{ str_replace('_', ' ', $log->action) }}
                    </span>
                </p>

                <p class="mt-1 whitespace-pre-line text-sm text-sam-muted">
                    {{ $log->description }}
                </p>

                <p class="mt-1 text-xs text-sam-muted">
                    {{ $log->created_at?->format('d M Y, H:i') }}
                </p>
            </div>
        @empty
            <p class="mt-3 text-sm text-sam-muted">No activity recorded yet.</p>
        @endforelse
    </section>

    {{-- Manager resolution --}}
    @if ($discrepancy->resolution)
        <section class="rounded-xl border border-sam-border bg-white p-5">
            <h2 class="text-lg font-semibold text-sam-ink">Manager's resolution</h2>

            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-sam-muted">
                {{ $discrepancy->resolution }}
            </p>

            <p class="mt-3 text-xs text-sam-muted">
                Resolved by {{ $discrepancy->resolver?->name ?? 'Not specified' }}
                @if ($discrepancy->resolved_at)
                    · {{ $discrepancy->resolved_at->format('d M Y, H:i') }}
                @endif
            </p>
        </section>
    @endif

    {{-- Agent response --}}
    @if (in_array($discrepancy->status, ['open', 'investigating'], true))
        <section class="rounded-xl border border-sam-border bg-white p-5">
            <h2 class="text-lg font-semibold text-sam-ink">Submit a response</h2>

            <p class="mt-1 text-sm text-sam-muted">
                Explain the action taken or provide information to help resolve this issue.
            </p>

            <form method="POST"
                  action="{{ route('agent.discrepancies.respond', $discrepancy) }}"
                  class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="response" class="mb-2 block text-sm font-medium text-sam-ink">
                        Your response
                    </label>

                    <textarea
                        id="response"
                        name="response"
                        rows="5"
                        required
                        minlength="5"
                        maxlength="5000"
                        class="w-full rounded-lg border border-sam-border px-3 py-2 text-sm text-sam-ink focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                        placeholder="Describe the action taken or provide an explanation..."
                    >{{ old('response') }}</textarea>

                    @error('response')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90">
                    Submit response
                </button>
            </form>
        </section>
    @else
        <div class="rounded-xl border border-sam-border bg-sam-muted/30 p-5">
            <p class="text-sm font-medium text-sam-ink">
                This discrepancy is {{ $discrepancy->status }}. Responses are no longer accepted.
            </p>
        </div>
    @endif

</div>
@endsection

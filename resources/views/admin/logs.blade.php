
@extends('layouts.app')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-sam-ink">
                System Activity History
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Track actions performed by users across SAMTRACKING.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            {{ $logs->total() }} recorded activities
        </div>
    </div>

    {{-- Activity table --}}
    <div class="bg-white border border-sam-border rounded-xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sam-border">

                <thead class="bg-sam-muted">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Date & Time
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Performed By
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Action
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Description
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Affected User
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-semibold text-sam-ink uppercase tracking-wider">
                            Details
                        </th>
                    </tr>
                </thead>

                
                <tbody class="divide-y divide-sam-border bg-white">

                    @forelse ($logs as $log)

                        <tr x-data="{ expanded: false }">

                            <td class="px-5 py-4">
                                {{ $log->created_at?->format('d M Y H:i:s') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $log->user?->name ?? 'Unknown user' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ \Illuminate\Support\Str::headline(str_replace('.', ' ', $log->action)) }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $log->description }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $log->subject instanceof \App\Models\User
                                    ? $log->subject->name
                                    : ($log->subject_type ? class_basename($log->subject_type) : 'Not specified') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if (!empty($log->properties))
                                    <button
                                        type="button"
                                        @click="expanded = !expanded"
                                        class="text-sm text-sam-accent font-medium hover:underline"
                                    >
                                        <span x-show="!expanded">View details</span>
                                        <span x-show="expanded" x-cloak>Hide details</span>
                                    </button>
                                @else
                                    <span class="text-xs text-gray-400">No details</span>
                                @endif
                            </td>

                            <td colspan="6" x-show="expanded" x-cloak
                                class="px-5 py-4 bg-sam-muted">
                                <p class="font-semibold text-sm mb-2">Activity details</p>
                                <pre class="text-xs whitespace-pre-wrap break-words">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                No activity recorded yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($logs->hasPages())
            <div class="px-5 py-4 border-t border-sam-border">
                {{ $logs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

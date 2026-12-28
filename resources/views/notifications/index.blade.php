@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-sam-ink">
                Notifications
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Stay updated on orders, shipments and package activities.
            </p>
        </div>

        @if($unreadCount > 0)
            <form
                method="POST"
                action="{{ route('notifications.read-all') }}"
            >
                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg
                           bg-sam-ink px-4 py-2.5 text-sm font-medium text-white
                           transition hover:bg-gray-700"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    Mark all as read
                </button>
            </form>
        @endif

    </div>


    {{-- Notification statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"
                        />
                    </svg>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Unread notifications</p>
                    <p class="mt-1 text-2xl font-bold text-sam-ink">
                        {{ $unreadCount }}
                    </p>
                </div>

            </div>
        </div>


        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-green-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total notifications</p>
                    <p class="mt-1 text-2xl font-bold text-sam-ink">
                        {{ $notifications->total() }}
                    </p>
                </div>

            </div>
        </div>

    </div>


    {{-- Notifications list --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-sam-border px-5 py-4">
            <div>
                <h2 class="font-semibold text-sam-ink">
                    All notifications
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Your latest account activities and updates.
                </p>
            </div>

            <span class="text-xs text-gray-500">
                {{ $notifications->total() }} total
            </span>
        </div>


        @forelse($notifications as $notification)

            @php
                $data = $notification->data ?? [];

                $title = $data['title'] ?? 'New notification';
                $message = $data['message']
                    ?? $data['body']
                    ?? $data['description']
                    ?? 'You have a new update.';

                $url = $data['url'] ?? null;
                $category = $data['category'] ?? 'general';

                $isUnread = is_null($notification->read_at);

                $categoryStyles = [
                    'new_orders' => 'bg-blue-50 text-blue-700',
                    'shipments' => 'bg-purple-50 text-purple-700',
                    'discrepancies' => 'bg-red-50 text-red-700',
                    'handover' => 'bg-amber-50 text-amber-700',
                    'general' => 'bg-gray-100 text-gray-600',
                ];

                $categoryLabels = [
                    'new_orders' => 'Order',
                    'shipments' => 'Shipment',
                    'discrepancies' => 'Discrepancy',
                    'handover' => 'Handover',
                    'general' => 'General',
                ];

                $categoryStyle = $categoryStyles[$category] ?? $categoryStyles['general'];
                $categoryLabel = $categoryLabels[$category] ?? ucfirst(str_replace('_', ' ', $category));
            @endphp


            <div
                class="flex flex-col gap-4 border-b border-sam-border px-5 py-5
                       transition last:border-b-0 sm:flex-row sm:items-start
                       {{ $isUnread ? 'bg-blue-50/40' : 'bg-white' }}"
            >

                {{-- Status indicator --}}
                <div class="flex-shrink-0 pt-1">
                    @if($isUnread)
                        <span class="block h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                    @else
                        <span class="block h-2.5 w-2.5 rounded-full bg-gray-300"></span>
                    @endif
                </div>


                {{-- Notification content --}}
                <div class="min-w-0 flex-1">

                    <div class="flex flex-wrap items-center gap-2">

                        <h3 class="text-sm font-semibold text-sam-ink">
                            {{ $title }}
                        </h3>

                        <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide {{ $categoryStyle }}">
                            {{ $categoryLabel }}
                        </span>

                        @if($isUnread)
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-blue-600">
                                New
                            </span>
                        @endif

                    </div>


                    <p class="mt-2 text-sm leading-6 text-gray-600">
                        {{ $message }}
                    </p>


                    <p class="mt-3 text-xs text-gray-400">
                        {{ $notification->created_at?->timezone(auth()->user()->timezone ?? config('app.timezone'))->format('d M Y, h:i A') }}
                    </p>

                </div>


                {{-- Notification actions --}}
                <div class="flex flex-shrink-0 flex-wrap items-center gap-2 sm:justify-end">

                    @if($url && \Illuminate\Support\Str::startsWith($url, ['/']))
                        <a
                            href="{{ $url }}"
                            class="inline-flex items-center gap-1 rounded-lg border
                                   border-sam-border px-3 py-2 text-xs font-medium
                                   text-sam-ink transition hover:bg-sam-background"
                        >
                            Open
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-3.5 w-3.5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </a>
                    @endif


                    @if($isUnread)
                        <form
                            method="POST"
                            action="{{ route('notifications.read', $notification->id) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="rounded-lg px-3 py-2 text-xs font-medium
                                       text-blue-700 transition hover:bg-blue-50"
                            >
                                Mark as read
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-2 text-xs text-gray-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-3.5 w-3.5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>

                            Read
                        </span>
                    @endif

                </div>

            </div>

        @empty

            {{-- Empty state --}}
            <div class="px-6 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-sam-background text-gray-400">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-8 w-8"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"
                        />
                    </svg>
                </div>

                <h3 class="mt-5 text-base font-semibold text-sam-ink">
                    You're all caught up
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-gray-500">
                    You don't have any notifications yet.
                    New order, shipment and package updates will appear here.
                </p>

            </div>

        @endforelse

    </div>


    {{-- Pagination --}}
    @if($notifications->hasPages())
        <div class="rounded-xl border border-sam-border bg-white px-5 py-4 shadow-sm">
            {{ $notifications->links() }}
        </div>
    @endif

</div>

@endsection

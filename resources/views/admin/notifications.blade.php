@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-xl font-semibold text-sam-ink">
                Notifications
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Stay informed about important SAMTRACKING activities.
            </p>
        </div>

        <div class="flex items-center gap-3">

            <span class="inline-flex items-center px-3 py-2 rounded-lg bg-sam-muted text-sm font-medium text-sam-ink">
                {{ $unreadCount }} unread
            </span>

            @if ($unreadCount > 0)
                <form
                    method="POST"
                    action="{{ route('admin.notifications.read_all') }}"
                    onsubmit="return confirm('Mark all notifications as read?')"
                >
                    @csrf

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-sam-accent text-white text-sm font-medium hover:opacity-90 transition"
                    >
                        Mark all as read
                    </button>
                </form>
            @endif

        </div>
    </div>

    {{-- Notifications list --}}
    <div class="bg-white border border-sam-border rounded-xl shadow-sm overflow-hidden">

        @forelse ($notifications as $notification)

            @php
                $data = $notification->data ?? [];

                $title = $data['title']
                    ?? \Illuminate\Support\Str::headline(
                        class_basename($notification->type)
                    );

                $message = $data['message']
                    ?? $data['body']
                    ?? $data['description']
                    ?? 'You have a new notification.';

                $url = $data['url'] ?? null;

                $isUnread = is_null($notification->read_at);
            @endphp

            <div class="px-5 py-5 border-b border-sam-border last:border-b-0
                {{ $isUnread ? 'bg-blue-50/40' : 'bg-white' }}">

                <div class="flex flex-col sm:flex-row sm:items-start gap-4">

                    {{-- Status indicator --}}
                    <div class="flex-shrink-0 pt-1">
                        @if ($isUnread)
                            <span class="block w-3 h-3 rounded-full bg-sam-accent"></span>
                        @else
                            <span class="block w-3 h-3 rounded-full bg-gray-300"></span>
                        @endif
                    </div>

                    {{-- Notification content --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="text-sm font-semibold text-sam-ink">
                                {{ $title }}
                            </h3>

                            @if ($isUnread)
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                    New
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    Read
                                </span>
                            @endif

                        </div>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $message }}
                        </p>

                        <p class="text-xs text-gray-400 mt-3">
                            {{ $notification->created_at?->format('d M Y, H:i') }}
                        </p>

                        @if ($url)
                            <a
                                href="{{ $url }}"
                                class="inline-block mt-3 text-sm font-medium text-sam-accent hover:underline"
                            >
                                View details
                            </a>
                        @endif

                    </div>

                    {{-- Actions --}}
                    @if ($isUnread)
                        <div class="flex-shrink-0">

                            <form
                                method="POST"
                                action="{{ route(
                                    'admin.notifications.read',
                                    $notification->id
                                ) }}"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="text-sm font-medium text-sam-accent hover:underline"
                                >
                                    Mark as read
                                </button>

                            </form>

                        </div>
                    @endif

                </div>

            </div>

        @empty

            <div class="px-5 py-16 text-center">

                <div class="flex flex-col items-center">

                    <div class="w-14 h-14 rounded-full bg-sam-muted flex items-center justify-center mb-4">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-gray-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                            />
                        </svg>
                    </div>

                    <h3 class="text-base font-semibold text-sam-ink">
                        No notifications yet
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Notifications about important activities will appear here.
                    </p>

                </div>

            </div>

        @endforelse

        {{-- Pagination --}}
        @if ($notifications->hasPages())
            <div class="px-5 py-4 border-t border-sam-border">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

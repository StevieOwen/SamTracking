
@php
    $notifications = auth()->user()
        ->notifications()
        ->latest()
        ->limit(5)
        ->get();

    $unreadCount = auth()->user()
        ->unreadNotifications()
        ->count();
@endphp

<section class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-sam-ink">
                Notifications
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Your latest updates and activities.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-700">
                {{ $unreadCount }} unread
            </span>

            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf

                    <button type="submit"
                        class="text-sm font-medium text-sam-accent hover:underline">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="mt-5 divide-y divide-gray-100">
        @forelse($notifications as $notification)
            @php
                $data = $notification->data;
                $title = data_get($data, 'title', 'Notification');
                $message = data_get(
                    $data,
                    'message',
                    data_get($data, 'body', data_get($data, 'description', ''))
                );
                $url = data_get($data, 'url');
                $isUnread = is_null($notification->read_at);
            @endphp

            <div class="flex items-start justify-between gap-4 py-4
                {{ $isUnread ? 'bg-blue-50/50' : '' }}">

                <div class="flex min-w-0 gap-3">
                    <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full
                        {{ $isUnread ? 'bg-blue-600' : 'bg-gray-300' }}">
                    </span>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-sam-ink">
                            {{ $title }}
                        </p>

                        @if($message)
                            <p class="mt-1 text-sm text-gray-600">
                                {{ $message }}
                            </p>
                        @endif

                        <p class="mt-2 text-xs text-gray-500">
                            {{ $notification->created_at?->diffForHumans() }}
                        </p>

                        @if($url)
                            <a href="{{ $url }}"
                                class="mt-2 inline-block text-sm font-medium text-sam-accent hover:underline">
                                View details
                            </a>
                        @endif
                    </div>
                </div>

                @if($isUnread)
                    <form method="POST"
                        action="{{ route('notifications.read', $notification->id) }}"
                        class="shrink-0">
                        @csrf

                        <button type="submit"
                            class="text-xs font-medium text-sam-accent hover:underline">
                            Mark as read
                        </button>
                    </form>
                @else
                    <span class="shrink-0 text-xs text-gray-400">
                        Read
                    </span>
                @endif
            </div>
        @empty
            <div class="py-8 text-center">
                <p class="text-sm font-medium text-gray-600">
                    You're all caught up.
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    New notifications will appear here.
                </p>
            </div>
        @endforelse
    </div>
</section>

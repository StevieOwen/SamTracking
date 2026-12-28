
@php
    $topbarNotifications = auth()->user()
        ->notifications()
        ->latest()
        ->limit(5)
        ->get();

    $topbarUnreadCount = auth()->user()
        ->unreadNotifications()
        ->count();
@endphp

<div
    class="relative"
    x-data="{ notificationsOpen: false }"
    @keydown.escape.window="notificationsOpen = false"
    @click.outside="notificationsOpen = false"
>
    {{-- Notification bell --}}
    <button
        type="button"
        @click="notificationsOpen = !notificationsOpen"
        class="relative flex h-10 w-10 items-center justify-center
               rounded-full border border-sam-border text-sam-ink
               transition hover:bg-sam-background"
        aria-label="Notifications"
        :aria-expanded="notificationsOpen.toString()"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
        </svg>

        @if($topbarUnreadCount > 0)
            <span
                class="absolute -right-1 -top-1 flex h-5 min-w-5
                       items-center justify-center rounded-full
                       bg-red-600 px-1 text-[10px] font-bold text-white"
            >
                {{ $topbarUnreadCount > 99 ? '99+' : $topbarUnreadCount }}
            </span>
        @endif
    </button>

    {{-- Dropdown --}}
    <div
        x-cloak
        x-show="notificationsOpen"
        x-transition.origin.top.right
        class="absolute right-0 z-50 mt-3 w-[min(24rem,calc(100vw-2rem))]
               overflow-hidden rounded-xl border border-sam-border
               bg-white shadow-xl"
    >
        {{-- Dropdown header --}}
        <div class="flex items-center justify-between border-b
                    border-sam-border px-4 py-3">
            <div>
                <h3 class="text-sm font-semibold text-sam-ink">
                    Notifications
                </h3>

                <p class="text-xs text-gray-500">
                    {{ $topbarUnreadCount }} unread
                </p>
            </div>

            @if($topbarUnreadCount > 0)
                <form
                    method="POST"
                    action="{{ route('notifications.read-all') }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="text-xs font-semibold text-sam-accent
                               hover:underline"
                    >
                        Mark all read
                    </button>
                </form>
            @endif
        </div>

        {{-- Notification list --}}
        <div class="max-h-96 overflow-y-auto">
            @forelse($topbarNotifications as $notification)
                @php
                    $notificationData = $notification->data ?? [];
                    $isUnread = is_null($notification->read_at);
                    $notificationUrl = $notificationData['url'] ?? null;
                @endphp

                <div
                    class="border-b border-sam-border px-4 py-3
                           {{ $isUnread ? 'bg-blue-50/60' : 'bg-white' }}"
                >
                    <div class="flex items-start gap-3">
                        <div class="mt-1 h-2.5 w-2.5 flex-shrink-0
                                    rounded-full
                                    {{ $isUnread ? 'bg-blue-600' : 'bg-gray-300' }}">
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-sam-ink">
                                {{ $notificationData['title'] ?? 'Notification' }}
                            </p>

                            <p class="mt-1 text-xs leading-5 text-gray-600">
                                {{ $notificationData['message'] ?? '' }}
                            </p>

                            <div class="mt-2 flex items-center gap-3">
                                @if($notificationUrl)
                                    <a
                                        href="{{ $notificationUrl }}"
                                        class="text-xs font-semibold text-sam-accent
                                               hover:underline"
                                    >
                                        Open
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
                                            class="text-xs text-gray-500
                                                   hover:text-sam-ink hover:underline"
                                        >
                                            Mark as read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <p class="text-sm font-medium text-gray-600">
                        You're all caught up.
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        New notifications will appear here.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Dropdown footer --}}
        <div class="border-t border-sam-border bg-sam-background px-4 py-3">
            <p class="text-center text-xs text-gray-500">
                Showing your 5 most recent notifications
            </p>
        </div>
    </div>
</div>

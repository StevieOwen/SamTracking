<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SamTracking') | SAM Enterprises</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    {{-- PWA --}}
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#1e293b">
    <meta name="mobile-web-app-capable" content="yes">

    {{-- iOS support --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SAMTRACKING">

    <link rel="apple-touch-icon" href="{{ asset('pwa-icons/icon-192.png') }}">
</head>

<body class="bg-sam-background text-sam-ink antialiased">

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    {{-- Mobile sidebar backdrop --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
    ></div>

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col
               bg-sam-ink text-white transition-transform duration-300
               lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >

        {{-- Brand --}}
        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">

            <div class="flex h-12 w-12 items-center justify-center
                        overflow-hidden rounded-xl bg-white">
                <img
                    src="{{ asset('images/brand/sam-logo.webp') }}"
                    alt="SAM Enterprises"
                    class="h-full w-full object-contain"
                >
            </div>

            <div>
                <h1 class="text-lg font-bold tracking-wider">
                    SAMTRACKING
                </h1>

                <p class="text-[10px] uppercase tracking-[0.2em] text-white/50">
                    Operations control
                </p>
            </div>

            <button
                type="button"
                @click="sidebarOpen = false"
                class="ml-auto text-white/60 hover:text-white lg:hidden"
                aria-label="Close navigation"
            >
                ✕
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-6">

            <p class="mb-3 px-3 text-[10px] font-semibold uppercase
                      tracking-[0.2em] text-white/40">
                Workspace
            </p>

            {{-- ADMIN NAVIGATION --}}
            @if(auth()->user()->role === 'admin')

                @if(Route::has('admin.dashboard'))
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">⌂</span>
                        Dashboard
                    </a>
                @endif

                @if(Route::has('admin.index'))
                    <a
                        href="{{ route('admin.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('admin.index', 'admin.update_user', 'admin.activate_user', 'admin.deactivate_user')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">▦</span>
                        User management
                    </a>
                @endif

                @if(Route::has('admin.logs'))
                    <a
                        href="{{ route('admin.logs') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('admin.logs')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">≡</span>
                        Activity logs
                    </a>
                @endif

                @if(Route::has('admin.notifications'))
                    <a
                        href="{{ route('admin.notifications') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('admin.notifications')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">♧</span>
                        Notifications
                    </a>
                @endif

                @if(Route::has('admin.settings'))
                    <a
                        href="{{ route('admin.settings') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('admin.settings')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">⚙</span>
                        Application settings
                    </a>
                @endif

            {{-- MANAGER NAVIGATION --}}
            @elseif(auth()->user()->role === 'manager')

                @if(Route::has('manager.dashboard'))
                    <a
                        href="{{ route('manager.dashboard') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition
                        {{ request()->routeIs('manager.dashboard')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">⌂</span>
                        Dashboard
                    </a>
                @endif

                @if(Route::has('manager.shipments.index'))
                    <a
                        href="{{ route('manager.shipments.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition
                        {{ request()->routeIs('manager.shipments.*')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">▣</span>
                        Shipments
                    </a>
                @endif

                @if(Route::has('manager.discrepancies.index'))
                    <a
                        href="{{ route('manager.discrepancies.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition
                        {{ request()->routeIs('manager.discrepancies.*')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">!</span>
                        Discrepancies
                    </a>
                @endif

            {{-- AGENT NAVIGATION --}}
            @elseif(auth()->user()->role === 'agent')

                @if(Route::has('agent.dashboard'))
                    <a
                        href="{{ route('agent.dashboard') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('agent.dashboard')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">⌂</span>
                        Dashboard
                    </a>
                @endif

                @if(Route::has('agent.orders.index'))
                    <a
                        href="{{ route('agent.orders.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs(
                            'agent.orders.index',
                            'agent.orders.show',
                            'agent.orders.update',
                            'agent.orders.cancel'
                        )
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">▤</span>
                        My orders
                    </a>
                @endif

                @if(Route::has('agent.shipments.index'))
                    <a
                        href="{{ route('agent.shipments.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('agent.shipments.*')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">▣</span>
                        My shipments
                    </a>
                @endif

                @if(Route::has('agent.discrepancies.index'))
                    <a
                        href="{{ route('agent.discrepancies.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                        transition
                        {{ request()->routeIs('agent.discrepancies.*')
                            ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                            : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="w-5 text-center">!</span>
                        My discrepancies
                    </a>
                @endif

            {{-- RECEIVER NAVIGATION --}}
            @elseif(auth()->user()->role === 'receiver')

                <a
                    href="{{ route('receiver.dashboard') }}"
                    @click="sidebarOpen = false"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition
                    {{ request()->routeIs('receiver.dashboard')
                        ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                        : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="w-5 text-center">⌂</span>
                    Dashboard
                </a>

                <a
                    href="{{ route('receiver.receptions.index') }}"
                    @click="sidebarOpen = false"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition
                    {{ request()->routeIs('receiver.receptions.*')
                        ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                        : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="w-5 text-center">✓</span>
                    Reception records
                </a>

            @endif

            {{-- Optional page-specific navigation --}}
            @yield('sidebar-navigation')

            {{-- COMMON ACCOUNT NAVIGATION --}}
            <div class="my-6 border-t border-white/10"></div>

            <p class="mb-3 px-3 text-[10px] font-semibold uppercase
                      tracking-[0.2em] text-white/40">
                My Account
            </p>

            @if(Route::has('settings.index'))
                <a
                    href="{{ route('settings.index') }}"
                    @click="sidebarOpen = false"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                    transition
                    {{ request()->routeIs('settings.*')
                        ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                        : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="w-5 text-center">⚙</span>
                    My Settings
                </a>
            @endif

            {{-- Notifications --}}
            <a
                href="{{ route('notifications.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm
                transition
                {{ request()->routeIs('notifications.*')
                    ? 'bg-white/15 text-white border-l-4 border-sam-accent'
                    : 'text-white/65 hover:bg-white/10 hover:text-white' }}"
            >
                <span class="w-5 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.7">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 00-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
                    </svg>
                </span>

                <span class="flex-1">Notifications</span>

                @php
                    $sidebarUnreadCount = auth()->user()
                        ->unreadNotifications()
                        ->count();
                @endphp

                @if($sidebarUnreadCount > 0)
                    <span class="rounded-full bg-red-500 px-2 py-0.5
                                 text-xs font-semibold text-white">
                        {{ $sidebarUnreadCount > 99 ? '99+' : $sidebarUnreadCount }}
                    </span>
                @endif
            </a>

        </nav>

        {{-- Sidebar footer --}}
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">

                <div class="flex h-9 w-9 items-center justify-center
                            rounded-full bg-sam-accent text-sm font-bold text-sam-ink">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs capitalize text-white/50">
                        {{ auth()->user()->role }}
                    </p>
                </div>

                <a
                    href="{{ route('settings.index') }}"
                    class="text-white/60 hover:text-white"
                    title="My Settings"
                    aria-label="My Settings"
                >
                    ⚙
                </a>
            </div>
        </div>

    </aside>

    {{-- Main workspace --}}
    <div class="min-h-screen lg:pl-72">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex h-20 items-center
                       justify-between border-b border-sam-border
                       bg-white/95 px-3 backdrop-blur sm:px-8">

            <div class="flex min-w-0 items-center gap-3 sm:gap-4">

                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="shrink-0 rounded-lg border border-sam-border p-2
                           text-sam-ink hover:bg-sam-background lg:hidden"
                    aria-label="Open navigation"
                >
                    ☰
                </button>

                <div class="min-w-0">
                    <p class="text-[10px] font-medium uppercase tracking-wider
                              text-sam-accent sm:text-xs">
                        SAM ENTERPRISES
                    </p>

                    <h2 class="truncate text-base font-semibold sm:text-lg">
                        @yield('page-title', 'Workspace')
                    </h2>
                </div>
            </div>

            {{-- Topbar actions --}}
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                {{-- Notification bell --}}
                @include('components.topbar-notifications')

                {{-- PWA Install button --}}
                <button
                    type="button"
                    id="pwaInstallButton"
                    class="inline-flex items-center gap-2 rounded-lg
                           bg-sam-ink px-3 py-2 text-xs font-semibold
                           text-white shadow-sm transition
                           hover:bg-slate-700 sm:px-4 sm:text-sm"
                    aria-label="Install SAMTRACKING"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4 shrink-0"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3"/>
                    </svg>

                    <span class="hidden xs:inline sm:inline">
                        Install app
                    </span>
                    <span class="xs:hidden">Install</span>
                </button>

                {{-- Account dropdown --}}
                <div class="relative" id="accountMenuWrapper">

                    <button
                        type="button"
                        id="accountMenuToggle"
                        class="flex items-center gap-2 rounded-lg
                               border border-sam-border p-1.5
                               hover:bg-sam-background sm:px-2"
                        aria-haspopup="true"
                        aria-expanded="false"
                        aria-controls="accountMenu"
                    >
                        <span class="flex h-9 w-9 items-center justify-center
                                     rounded-full bg-sam-muted text-sm font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                        <span class="hidden text-left sm:block">
                            <span class="block max-w-32 truncate text-sm font-semibold">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="block text-xs capitalize text-gray-500">
                                {{ auth()->user()->role }}
                            </span>
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="hidden h-4 w-4 text-gray-500 sm:block"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        id="accountMenu"
                        class="absolute right-0 top-full z-50 mt-2 hidden
                               w-56 overflow-hidden rounded-xl
                               border border-sam-border bg-white
                               py-2 shadow-xl"
                        role="menu"
                    >
                        <div class="border-b border-sam-border px-4 py-3 sm:hidden">
                            <p class="truncate text-sm font-semibold">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs capitalize text-gray-500">
                                {{ auth()->user()->role }}
                            </p>
                        </div>

                        @if(Route::has('settings.index'))
                            <a
                                href="{{ route('settings.index') }}"
                                class="flex items-center gap-3 px-4 py-3
                                       text-sm text-sam-ink hover:bg-sam-background"
                                role="menuitem"
                            >
                                <span>⚙</span>
                                My Settings
                            </a>
                        @endif

                        {{-- Sign out: available on all screen sizes --}}
                        @if(Route::has('logout'))
                            <div class="border-t border-sam-border pt-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-3
                                               px-4 py-3 text-left text-sm
                                               font-medium text-red-600
                                               hover:bg-red-50"
                                        role="menuitem"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4" fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.8">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15 17l5-5m0 0l-5-5m5 5H9m4 5v1a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h5a2 2 0 012 2v1"/>
                                        </svg>

                                        Sign out
                                    </button>
                                </form>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </header>

        {{-- Page content --}}
        <main class="mx-auto w-full max-w-screen-2xl p-4 sm:p-6 lg:p-8">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-6 rounded-lg border border-green-200
                            bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-6 rounded-lg border border-yellow-200
                            bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    {{ session('warning') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-lg border border-red-200
                            bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Footer --}}
        <footer class="border-t border-sam-border px-6 py-5 text-center
                       text-xs text-gray-500">
            SAMTRACKING · SAM ENTERPRISES
            <span class="mx-1">|</span>
            Internal Operations Platform
        </footer>

    </div>
</div>

{{-- PWA and account menu behavior --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | Account dropdown
    |--------------------------------------------------------------------------
    */

    const accountToggle = document.getElementById('accountMenuToggle');
    const accountMenu = document.getElementById('accountMenu');
    const accountWrapper = document.getElementById('accountMenuWrapper');

    function closeAccountMenu() {
        accountMenu?.classList.add('hidden');
        accountToggle?.setAttribute('aria-expanded', 'false');
    }

    accountToggle?.addEventListener('click', (event) => {
        event.stopPropagation();

        const isClosed = accountMenu.classList.contains('hidden');

        accountMenu.classList.toggle('hidden');
        accountToggle.setAttribute('aria-expanded', String(isClosed));
    });

    document.addEventListener('click', (event) => {
        if (accountWrapper && !accountWrapper.contains(event.target)) {
            closeAccountMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAccountMenu();
        }
    });


    /*
    |--------------------------------------------------------------------------
    | PWA installation
    |--------------------------------------------------------------------------
    */

    const installButton = document.getElementById('pwaInstallButton');

    let deferredInstallPrompt = null;

    const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);

    const isStandalone =
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true;

    // Hide installation control if already installed.
    if (isStandalone) {
        installButton?.classList.add('hidden');
    }

    // Capture the browser's native installation event.
    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredInstallPrompt = event;

        if (!isStandalone) {
            installButton?.classList.remove('hidden');
        }
    });

    // Hide the button once installation is completed.
    window.addEventListener('appinstalled', () => {
        deferredInstallPrompt = null;
        installButton?.classList.add('hidden');
    });

    installButton?.addEventListener('click', async () => {

        // Native installation prompt available (Chrome, Edge, etc.).
        if (deferredInstallPrompt) {

            deferredInstallPrompt.prompt();

            const result = await deferredInstallPrompt.userChoice;

            if (result.outcome === 'accepted') {
                installButton.disabled = true;
                installButton.innerHTML = 'Installing...';
            }

            deferredInstallPrompt = null;

            return;
        }

        // iOS does not support beforeinstallprompt.
        if (isIOS) {
            alert(
                'To install SAMTRACKING on your iPhone or iPad:\n\n' +
                '1. Open this website in Safari.\n' +
                '2. Tap the Share button.\n' +
                '3. Select "Add to Home Screen".\n' +
                '4. Tap "Add".\n\n' +
                'SAMTRACKING will then appear on your home screen.'
            );

            return;
        }

        // Browser has no native prompt available.
        alert(
            'To install SAMTRACKING:\n\n' +
            'Open your browser menu and look for ' +
            '"Install app", "Install SAMTRACKING", or ' +
            '"Add to Home Screen".\n\n' +
            'If the option is unavailable, check that the application ' +
            'is using HTTPS and that its PWA requirements are satisfied.'
        );
    });

});
</script>

</body>
</html>

@extends('layouts.app')

@section('title', 'Agent Dashboard')
@section('page-title', 'Agent Dashboard')

@section('content')

<div class="space-y-8">

    {{-- Welcome section --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-medium text-sam-accent">
                AGENT WORKSPACE
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-sam-ink">
                Welcome back, {{ auth()->user()->name }}
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Monitor your purchased orders and follow their shipment progress.
            </p>
        </div>

        <a
            href="{{ route('agent.orders.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg
                   bg-sam-accent px-5 py-3 text-sm font-semibold
                   text-sam-ink shadow-sm transition hover:opacity-90"
        >
            <span class="text-lg">+</span>
            Register new order
        </a>
    </section>

    {{-- Summary cards --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-sam-ink">
                Order overview
            </h2>

            <p class="text-sm text-gray-500">
                Summary of your registered orders and follow-up activities.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total orders --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Total orders
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-sam-muted text-lg">
                        ▤
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($totalOrders) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    All orders you have registered
                </p>
            </div>

            {{-- Active orders --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Active orders
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-blue-50 text-lg text-blue-700">
                        ✓
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($activeOrders) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Orders not cancelled
                </p>
            </div>

            {{-- Cancelled orders --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Cancelled orders
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-gray-100 text-lg text-gray-600">
                        ×
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($cancelledOrders) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Orders cancelled by you
                </p>
            </div>

            {{-- Awaiting shipment information --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Awaiting shipment information
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-amber-50 text-lg text-amber-700">
                        ◷
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($awaitingShipmentInfo) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Shipments needing tracking information
                </p>
            </div>

            {{-- Open discrepancies --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Open discrepancies
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-red-50 text-lg text-red-700">
                        !
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($openDiscrepancies) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Issues requiring follow-up
                </p>
            </div>

            {{-- Notifications --}}
            <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Unread notifications
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center
                                 rounded-lg bg-purple-50 text-lg text-purple-700">
                        ♧
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-sam-ink">
                    {{ number_format($unreadNotifications) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Notifications waiting for your attention
                </p>
            </div>

        </div>
    </section>
    @include('components.dashboard-notifications')

    {{-- Quick actions --}}
    <section>
        <h2 class="mb-4 text-lg font-semibold text-sam-ink">
            Quick actions
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <a
                href="{{ route('agent.orders.create') }}"
                class="group rounded-xl border border-sam-border bg-white p-5
                       transition hover:border-sam-accent hover:shadow-sm"
            >
                <div class="mb-3 flex h-10 w-10 items-center justify-center
                            rounded-lg bg-sam-muted text-xl">
                    +
                </div>

                <h3 class="font-semibold text-sam-ink">
                    Register an order
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Record a new purchased order and its items.
                </p>

                <p class="mt-4 text-sm font-semibold text-sam-accent">
                    Create order →
                </p>
            </a>

            <a
                href="{{ route('agent.orders.index') }}"
                class="group rounded-xl border border-sam-border bg-white p-5
                       transition hover:border-sam-accent hover:shadow-sm"
            >
                <div class="mb-3 flex h-10 w-10 items-center justify-center
                            rounded-lg bg-sam-muted text-xl">
                    ▤
                </div>

                <h3 class="font-semibold text-sam-ink">
                    View my orders
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Review your orders and their current status.
                </p>

                <p class="mt-4 text-sm font-semibold text-sam-accent">
                    View orders →
                </p>
            </a>

            <a
                href="{{ route('agent.shipments.index') }}"
                class="group rounded-xl border border-sam-border bg-white p-5
                       transition hover:border-sam-accent hover:shadow-sm"
            >
                <div class="mb-3 flex h-10 w-10 items-center justify-center
                            rounded-lg bg-sam-muted text-xl">
                    ▣
                </div>

                <h3 class="font-semibold text-sam-ink">
                    My shipments
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Follow shipment and tracking information.
                </p>

                <p class="mt-4 text-sm font-semibold text-sam-accent">
                    View shipments →
                </p>
            </a>

            <a
                href="{{ route('agent.discrepancies.index') }}"
                class="group rounded-xl border border-sam-border bg-white p-5
                       transition hover:border-sam-accent hover:shadow-sm"
            >
                <div class="mb-3 flex h-10 w-10 items-center justify-center
                            rounded-lg bg-red-50 text-xl text-red-700">
                    !
                </div>

                <h3 class="font-semibold text-sam-ink">
                    My discrepancies
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Review and respond to reported shipment issues.
                </p>

                <p class="mt-4 text-sm font-semibold text-sam-accent">
                    View discrepancies →
                </p>
            </a>

        </div>
    </section>

    {{-- Recent orders --}}
    <section class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-sam-border
                    px-5 py-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-lg font-semibold text-sam-ink">
                    Recent orders
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Your five most recently registered orders.
                </p>
            </div>

            <a
                href="{{ route('agent.orders.index') }}"
                class="text-sm font-semibold text-sam-accent hover:underline"
            >
                View all orders →
            </a>

        </div>

        @if($recentOrders->isNotEmpty())

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="bg-sam-background text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">
                                Order number
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Vendor
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Purchase date
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Items
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Status
                            </th>

                            <th class="px-5 py-4 text-right font-semibold">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sam-border">

                        @foreach($recentOrders as $order)

                            <tr class="transition hover:bg-sam-background/60">

                                <td class="px-5 py-4 font-semibold text-sam-ink">
                                    {{ $order->order_number }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $order->vendor_name }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $order->purchase_date?->format('d M Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $order->order_items_count }}
                                </td>

                                <td class="px-5 py-4">

                                    @if($order->status === 'active')
                                        <span class="inline-flex rounded-full bg-green-50
                                                     px-3 py-1 text-xs font-semibold text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100
                                                     px-3 py-1 text-xs font-semibold text-gray-600">
                                            Cancelled
                                        </span>
                                    @endif

                                </td>

                                <td class="px-5 py-4 text-right">
                                    <a
                                        href="{{ route('agent.orders.show', $order) }}"
                                        class="font-semibold text-sam-accent hover:underline"
                                    >
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

        @else

            <div class="px-5 py-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center
                            rounded-full bg-sam-muted text-xl">
                    ▤
                </div>

                <h3 class="mt-4 font-semibold text-sam-ink">
                    No orders registered yet
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Your registered orders will appear here.
                </p>

                <a
                    href="{{ route('agent.orders.create') }}"
                    class="mt-5 inline-flex rounded-lg bg-sam-accent px-4 py-2
                           text-sm font-semibold text-sam-ink hover:opacity-90"
                >
                    Register your first order
                </a>
            </div>

        @endif

    </section>

    {{-- Recent notifications --}}
    <section class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="border-b border-sam-border px-5 py-5">
            <h2 class="text-lg font-semibold text-sam-ink">
                Recent notifications
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Recent updates concerning your orders and shipments.
            </p>
        </div>

        @if($recentNotifications->isNotEmpty())

            <div class="divide-y divide-sam-border">

                @foreach($recentNotifications as $notification)

                    <div class="flex items-start gap-3 px-5 py-4">

                        <div class="mt-1 flex h-9 w-9 shrink-0 items-center
                                    justify-center rounded-full bg-sam-muted">
                            ♧
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-sm font-medium text-sam-ink">
                                {{ $notification->data['title']
                                    ?? 'SAMTRACKING notification' }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $notification->data['message']
                                    ?? $notification->data['body']
                                    ?? 'You have a new notification.' }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>

                        </div>

                        @if(is_null($notification->read_at))
                            <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-sam-accent"
                                  title="Unread notification"></span>
                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="px-5 py-10 text-center">
                <p class="text-sm text-gray-500">
                    You don't have any notifications yet.
                </p>
            </div>

        @endif

    </section>

</div>

@endsection

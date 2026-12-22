@extends('layouts.app')

@section('content')

@php
    $notificationSettings = old(
        'notifications',
        $preferences->notifications ?? [
            'new_orders' => true,
            'shipments' => true,
            'discrepancies' => true,
            'handover' => true,
        ]
    );

    $timezones = DateTimeZone::listIdentifiers();
@endphp

<div class="max-w-5xl mx-auto space-y-8">

    {{-- Page heading --}}
    <div>
        <h1 class="text-2xl font-bold text-sam-ink">
            Account Settings
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Manage your personal information, regional preferences,
            security and notifications.
        </p>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 mb-2">
                Please correct the following errors:
            </p>

            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Profile and regional preferences --}}
    <section class="bg-white border border-sam-border rounded-xl p-6 shadow-sm">

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-sam-ink">
                Personal Information
            </h2>

            <p class="text-sm text-gray-500">
                Update your name, email address and regional preferences.
            </p>
        </div>

        <form method="POST" action="{{ route('settings.profile.update') }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">
                    Full name
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">
                    Email address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >

                @if ($user->email_verified_at)
                    <p class="text-xs text-green-600 mt-1">
                        Email address verified.
                    </p>
                @else
                    <p class="text-xs text-amber-600 mt-1">
                        Email address not verified.
                    </p>
                @endif
            </div>

            <div>
                <label for="timezone" class="block text-sm font-medium mb-1">
                    Your timezone
                </label>

                <select
                    name="timezone"
                    id="timezone"
                    required
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
                    @foreach ($timezones as $timezone)
                        <option
                            value="{{ $timezone }}"
                            @selected(old(
                                'timezone',
                                $user->timezone ?? config('app.timezone')
                            ) === $timezone)
                        >
                            {{ $timezone }}
                        </option>
                    @endforeach
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    Dates and times will be displayed according to this timezone.
                </p>
            </div>

            <div>
                <label for="date_format" class="block text-sm font-medium mb-1">
                    Date format
                </label>

                <select
                    name="date_format"
                    id="date_format"
                    required
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
                    @foreach ([
                        'd/m/Y' => '20/12/2026 (Day/Month/Year)',
                        'm/d/Y' => '12/20/2026 (Month/Day/Year)',
                        'Y-m-d' => '2026-12-20 (Year-Month-Day)',
                        'd-m-Y' => '20-12-2026 (Day-Month-Year)',
                    ] as $format => $label)
                        <option
                            value="{{ $format }}"
                            @selected(old(
                                'date_format',
                                $user->date_format ?? 'd/m/Y'
                            ) === $format)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-sam-accent text-white font-medium hover:opacity-90"
                >
                    Save Personal Settings
                </button>
            </div>

        </form>
    </section>

    {{-- Password --}}
    <section class="bg-white border border-sam-border rounded-xl p-6 shadow-sm">

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-sam-ink">
                Security
            </h2>

            <p class="text-sm text-gray-500">
                Change your account password.
            </p>
        </div>

        <form method="POST" action="{{ route('settings.password.update') }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="current_password"
                       class="block text-sm font-medium mb-1">
                    Current password
                </label>

                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
            </div>

            <div>
                <label for="password"
                       class="block text-sm font-medium mb-1">
                    New password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
            </div>

            <div>
                <label for="password_confirmation"
                       class="block text-sm font-medium mb-1">
                    Confirm new password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-sam-border focus:border-sam-accent focus:ring-sam-accent"
                >
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-sam-accent text-white font-medium hover:opacity-90"
                >
                    Change Password
                </button>
            </div>

        </form>
    </section>

    {{-- Notifications --}}
    <section class="bg-white border border-sam-border rounded-xl p-6 shadow-sm">

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-sam-ink">
                Notification Preferences
            </h2>

            <p class="text-sm text-gray-500">
                Choose which types of application notifications you want to receive.
            </p>
        </div>

        <form method="POST"
              action="{{ route('settings.preferences.update') }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            @php
                $notificationTypes = [
                    'new_orders' => [
                        'title' => 'New orders',
                        'description' => 'Notifications about newly registered orders.',
                    ],
                    'shipments' => [
                        'title' => 'Shipments',
                        'description' => 'Notifications about package and shipment updates.',
                    ],
                    'discrepancies' => [
                        'title' => 'Discrepancies',
                        'description' => 'Notifications about missing or incorrect materials.',
                    ],
                    'handover' => [
                        'title' => 'Handover',
                        'description' => 'Notifications about package handover activities.',
                    ],
                ];
            @endphp

            @foreach ($notificationTypes as $key => $notification)
                <div class="flex items-start justify-between gap-4 border-b border-sam-border pb-4">

                    <div>
                        <p class="font-medium text-sam-ink">
                            {{ $notification['title'] }}
                        </p>

                        <p class="text-sm text-gray-500">
                            {{ $notification['description'] }}
                        </p>
                    </div>

                    <div class="shrink-0">
                        <input
                            type="hidden"
                            name="notifications[{{ $key }}]"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            name="notifications[{{ $key }}]"
                            value="1"
                            @checked((bool) ($notificationSettings[$key] ?? false))
                            class="rounded border-sam-border text-sam-accent focus:ring-sam-accent"
                        >
                    </div>

                </div>
            @endforeach

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-sam-accent text-white font-medium hover:opacity-90"
                >
                    Save Notification Preferences
                </button>
            </div>

        </form>
    </section>

</div>

@endsection

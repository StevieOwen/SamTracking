
@extends('layouts.app')

@section('title', 'System Settings')
@section('page-title', 'System Settings')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-xl font-semibold text-sam-ink">
            Application Configuration
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Manage the configuration and security policies of SAMTRACKING.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- General settings --}}
        <section class="bg-white border border-sam-border rounded-xl shadow-sm p-6 space-y-5">

            <div>
                <h3 class="text-base font-semibold text-sam-ink">
                    General Configuration
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Configure the application's identity and regional preferences.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-sam-ink mb-2">
                        Application Name
                    </label>
                    <input
                        type="text"
                        name="app_name"
                        value="{{ old('app_name', $settings['app_name']) }}"
                        required
                        maxlength="100"
                        class="w-full rounded-lg border-sam-border focus:ring-sam-accent focus:border-sam-accent"
                    >
                    @error('app_name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-sam-ink mb-2">
                        System Timezone
                    </label>
                    <select
                        name="timezone"
                        required
                        class="w-full rounded-lg border-sam-border focus:ring-sam-accent focus:border-sam-accent"
                    >
                        @foreach (['Africa/Kigali', 'Africa/Douala', 'Europe/Paris', 'UTC', 'Africa/Nairobi', 'Africa/Lagos'] as $timezone)
                            <option
                                value="{{ $timezone }}"
                                @selected(old('timezone', $settings['timezone']) === $timezone)
                            >
                                {{ $timezone }}
                            </option>
                        @endforeach
                    </select>
                    @error('timezone')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-sam-ink mb-2">
                        Date Format
                    </label>
                    <select
                        name="date_format"
                        class="w-full rounded-lg border-sam-border focus:ring-sam-accent focus:border-sam-accent"
                    >
                        <option value="d/m/Y" @selected(old('date_format', $settings['date_format']) === 'd/m/Y')>
                            DD/MM/YYYY
                        </option>
                        <option value="m/d/Y" @selected(old('date_format', $settings['date_format']) === 'm/d/Y')>
                            MM/DD/YYYY
                        </option>
                        <option value="Y-m-d" @selected(old('date_format', $settings['date_format']) === 'Y-m-d')>
                            YYYY-MM-DD
                        </option>
                    </select>
                    @error('date_format')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- User access --}}
        <section class="bg-white border border-sam-border rounded-xl shadow-sm p-6 space-y-5">

            <div>
                <h3 class="text-base font-semibold text-sam-ink">
                    User Access Management
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Configure default account behavior.
                </p>
            </div>

            <label class="flex items-start gap-3 cursor-pointer">
                <input
                    type="checkbox"
                    name="new_users_active"
                    value="1"
                    @checked(old('new_users_active', $settings['new_users_active'] === '1'))
                    class="mt-1 rounded border-sam-border text-sam-accent focus:ring-sam-accent"
                >

                <span>
                    <span class="block text-sm font-medium text-sam-ink">
                        Activate new accounts by default
                    </span>
                    <span class="block text-xs text-gray-500 mt-1">
                        When disabled, newly created accounts will require administrator activation.
                    </span>
                </span>
            </label>
        </section>

        {{-- Security --}}
        <section class="bg-white border border-sam-border rounded-xl shadow-sm p-6 space-y-5">

            <div>
                <h3 class="text-base font-semibold text-sam-ink">
                    Security Settings
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Configure password requirements for user accounts.
                </p>
            </div>

            <div class="max-w-md">
                <label class="block text-sm font-medium text-sam-ink mb-2">
                    Minimum Password Length
                </label>

                <input
                    type="number"
                    name="password_min_length"
                    min="8"
                    max="64"
                    required
                    value="{{ old('password_min_length', $settings['password_min_length']) }}"
                    class="w-full rounded-lg border-sam-border focus:ring-sam-accent focus:border-sam-accent"
                >

                @error('password_min_length')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-start gap-3 cursor-pointer">
                <input
                    type="checkbox"
                    name="password_complexity"
                    value="1"
                    @checked(old('password_complexity', $settings['password_complexity'] === '1'))
                    class="mt-1 rounded border-sam-border text-sam-accent focus:ring-sam-accent"
                >

                <span>
                    <span class="block text-sm font-medium text-sam-ink">
                        Require complex passwords
                    </span>
                    <span class="block text-xs text-gray-500 mt-1">
                        Require uppercase, lowercase, numeric and special characters.
                    </span>
                </span>
            </label>
        </section>

        {{-- Notifications --}}
        <section class="bg-white border border-sam-border rounded-xl shadow-sm p-6 space-y-5">

            <div>
                <h3 class="text-base font-semibold text-sam-ink">
                    Notification Configuration
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Choose which system events can generate notifications.
                </p>
            </div>

            @php
                $notificationOptions = [
                    'notify_new_orders' => 'New order notifications',
                    'notify_shipments' => 'Shipment notifications',
                    'notify_discrepancies' => 'Discrepancy notifications',
                    'notify_handover' => 'Package handover notifications',
                ];
            @endphp

            <div class="space-y-4">
                @foreach ($notificationOptions as $key => $label)
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="{{ $key }}"
                            value="1"
                            @checked(old($key, $settings[$key] === '1'))
                            class="rounded border-sam-border text-sam-accent focus:ring-sam-accent"
                        >

                        <span class="text-sm font-medium text-sam-ink">
                            {{ $label }}
                        </span>
                    </label>
                @endforeach
            </div>
        </section>

        {{-- Audit and data --}}
        <section class="bg-white border border-sam-border rounded-xl shadow-sm p-6 space-y-5">

            <div>
                <h3 class="text-base font-semibold text-sam-ink">
                    Audit & Data Management
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Configure how long audit records should be retained.
                </p>
            </div>

            <div class="max-w-md">
                <label class="block text-sm font-medium text-sam-ink mb-2">
                    Audit Record Retention (Days)
                </label>

                <input
                    type="number"
                    name="audit_retention_days"
                    min="365"
                    max="3650"
                    required
                    value="{{ old('audit_retention_days', $settings['audit_retention_days']) }}"
                    class="w-full rounded-lg border-sam-border focus:ring-sam-accent focus:border-sam-accent"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Minimum retention is 365 days (one year).
                </p>

                @error('audit_retention_days')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Save button --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="px-6 py-3 rounded-lg bg-sam-accent text-white font-medium text-sm hover:opacity-90 transition"
            >
                Save Settings
            </button>
        </div>

    </form>

</div>

@endsection

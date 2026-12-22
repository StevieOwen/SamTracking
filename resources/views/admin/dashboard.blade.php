@extends('layouts.app')

@section('title', 'Administrator')
@section('page-title', 'Administration')

@section('content')

<div class="mb-8">
    <p class="text-sm text-gray-500">
        Operations control center
    </p>

    <h1 class="mt-1 text-2xl font-bold tracking-tight">
        Welcome, {{ auth()->user()->name }}.
    </h1>

    <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">
        Manage users, monitor operational activity and oversee
        the Sam Enterprises order and shipment tracking platform.
    </p>
</div>

{{-- Administration --}}
<div class="mb-5">
    <h2 class="text-lg font-semibold text-sam-ink">
        Administration
    </h2>

    <p class="text-sm text-gray-500">
        Manage the platform and its users.
    </p>
</div>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

    {{-- User management --}}
    <a href="{{ route('admin.index') }}"
       class="group rounded-xl border border-sam-border bg-white p-6
              shadow-sm transition hover:-translate-y-1 hover:shadow-md">

        <div class="mb-5 flex h-11 w-11 items-center justify-center
                    rounded-lg bg-sam-background text-xl">
            ♙
        </div>

        <h3 class="font-semibold">User management</h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Create accounts, manage roles and control user access.
        </p>

        <p class="mt-5 text-sm font-semibold text-sam-accent
                  group-hover:text-sam-ink">
            Manage users →
        </p>
    </a>

    {{-- Activity logs --}}
    <a href="{{ route('admin.logs') }}"
       class="group rounded-xl border border-sam-border bg-white p-6
              shadow-sm transition hover:-translate-y-1 hover:shadow-md">

        <div class="mb-5 flex h-11 w-11 items-center justify-center
                    rounded-lg bg-sam-background text-xl">
            ≡
        </div>

        <h3 class="font-semibold">Activity logs</h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Review administrative actions and operational history.
        </p>

        <p class="mt-5 text-sm font-semibold text-sam-accent
                  group-hover:text-sam-ink">
            View activity →
        </p>
    </a>

    {{-- Notifications --}}
    <a href="{{ route('admin.notifications') }}"
       class="group rounded-xl border border-sam-border bg-white p-6
              shadow-sm transition hover:-translate-y-1 hover:shadow-md">

        <div class="mb-5 flex h-11 w-11 items-center justify-center
                    rounded-lg bg-sam-background text-xl">
            ♧
        </div>

        <h3 class="font-semibold">Notifications</h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Review important system notifications and updates.
        </p>

        <p class="mt-5 text-sm font-semibold text-sam-accent
                  group-hover:text-sam-ink">
            View notifications →
        </p>
    </a>

    {{-- Global settings --}}
    <a href="{{ route('admin.settings') }}"
       class="group rounded-xl border border-sam-border bg-white p-6
              shadow-sm transition hover:-translate-y-1 hover:shadow-md">

        <div class="mb-5 flex h-11 w-11 items-center justify-center
                    rounded-lg bg-sam-background text-xl">
            ⚙
        </div>

        <h3 class="font-semibold">Application settings</h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Configure global application defaults and security settings.
        </p>

        <p class="mt-5 text-sm font-semibold text-sam-accent
                  group-hover:text-sam-ink">
            Configure application →
        </p>
    </a>

</div>

{{-- Personal account --}}
<div class="mb-5 mt-10">
    <h2 class="text-lg font-semibold text-sam-ink">
        My Account
    </h2>

    <p class="text-sm text-gray-500">
        Manage your personal account and preferences.
    </p>
</div>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

    {{-- Personal settings --}}
    <a href="{{ route('settings.index') }}"
       class="group rounded-xl border border-sam-border bg-white p-6
              shadow-sm transition hover:-translate-y-1 hover:shadow-md">

        <div class="mb-5 flex h-11 w-11 items-center justify-center
                    rounded-lg bg-sam-background text-xl">
            ⚙
        </div>

        <h3 class="font-semibold">My Settings</h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Update your personal information, timezone, password
            and notification preferences.
        </p>

        <p class="mt-5 text-sm font-semibold text-sam-accent
                  group-hover:text-sam-ink">
            Manage my account →
        </p>
    </a>

</div>

@endsection

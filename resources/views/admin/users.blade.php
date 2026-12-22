@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')

@php
    $isEditError = $errors->any() && old('_form') === 'edit';
    $isCreateError = $errors->any() && old('_form') === 'create';

    $oldEditUser = $isEditError ? [
        'user_id' => old('_user_id'),
        'name' => old('name'),
        'email' => old('email'),
        'role' => old('role'),
    ] : null;
@endphp

<div
    x-data="userManagement(@js($oldEditUser))"
    x-init="init()"
    class="space-y-6"
>
    {{-- Page heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-sam-ink">
                User Management
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Create, manage and monitor SAMTRACKING user accounts.
            </p>
        </div>

        <button
            type="button"
            @click="openCreate()"
            class="inline-flex items-center justify-center rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
        >
            <span class="mr-2 text-lg">+</span>
            Create User
        </button>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total users
            </p>

            <p class="mt-2 text-3xl font-bold text-sam-ink">
                {{ $users->total() }}
            </p>

            <p class="mt-1 text-xs text-gray-400">
                Matching current filters
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Active users on this page
            </p>

            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $users->getCollection()->where('is_active', true)->count() }}
            </p>

            <p class="mt-1 text-xs text-gray-400">
                Current page only
            </p>
        </div>

        <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Pending password setup
            </p>

            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $users->getCollection()->where('must_change_password', true)->count() }}
            </p>

            <p class="mt-1 text-xs text-gray-400">
                Current page only
            </p>
        </div>

    </div>

    {{-- Search and filters --}}
    <div class="rounded-xl border border-sam-border bg-white p-5 shadow-sm">

        <form
            method="GET"
            action="{{ route('admin.index') }}"
            class="grid grid-cols-1 gap-4 md:grid-cols-4"
        >

            <div class="md:col-span-2">
                <label
                    for="search"
                    class="mb-2 block text-sm font-medium text-sam-ink"
                >
                    Search users
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or email..."
                    class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                >
            </div>

            <div>
                <label
                    for="role"
                    class="mb-2 block text-sm font-medium text-sam-ink"
                >
                    Filter by role
                </label>

                <select
                    id="role"
                    name="role"
                    class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                >
                    <option value="">All roles</option>
                    <option value="admin" @selected(request('role') === 'admin')>
                        Admin
                    </option>
                    <option value="agent" @selected(request('role') === 'agent')>
                        Agent
                    </option>
                    <option value="receiver" @selected(request('role') === 'receiver')>
                        Receiver
                    </option>
                    <option value="manager" @selected(request('role') === 'manager')>
                        Manager
                    </option>
                </select>
            </div>

            <div>
                <label
                    for="status"
                    class="mb-2 block text-sm font-medium text-sam-ink"
                >
                    Account status
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                >
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button
                    type="submit"
                    class="rounded-lg bg-sam-accent px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
                >
                    Apply filters
                </button>

                <a
                    href="{{ route('admin.index') }}"
                    class="rounded-lg border border-sam-border px-5 py-2.5 text-sm font-medium text-sam-ink transition hover:bg-sam-muted"
                >
                    Clear filters
                </a>
            </div>

        </form>
    </div>

    {{-- Users table --}}
    <div class="overflow-hidden rounded-xl border border-sam-border bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-sam-border p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-semibold text-sam-ink">
                    Registered users
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Manage user accounts and invitation status.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                of {{ $users->total() }} users
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-sam-border">

                <thead class="bg-sam-muted">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            User
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Role
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Account status
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Password setup
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Created
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sam-border">

                    @forelse ($users as $user)

                        <tr class="transition hover:bg-sam-muted/50">

                            {{-- User details --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="font-semibold text-sam-ink">
                                    {{ $user->name }}
                                </div>

                                <div class="mt-1 text-sm text-gray-500">
                                    {{ $user->email }}
                                </div>
                            </td>

                            {{-- Role --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full bg-sam-muted px-3 py-1 text-xs font-semibold capitalize text-sam-ink">
                                    {{ $user->role }}
                                </span>
                            </td>

                            {{-- Account status --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($user->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            {{-- Password setup status --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($user->must_change_password)
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Completed
                                    </span>
                                @endif

                            </td>

                            {{-- Creation date --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                {{ $user->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex flex-wrap items-center justify-end gap-2">

                                    {{-- Edit --}}
                                    <button
                                        type="button"
                                        @click="openEdit(@js([
                                            'user_id' => $user->user_id,
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'role' => $user->role,
                                        ]))"
                                        class="rounded-lg border border-sam-border px-3 py-2 text-xs font-semibold text-sam-ink transition hover:bg-sam-muted"
                                    >
                                        Edit
                                    </button>

                                    {{-- Resend invitation --}}
                                    @if ($user->must_change_password)

                                        <form
                                            method="POST"
                                            action="{{ route('admin.resend_invitation', $user->user_id) }}"
                                            onsubmit="return confirm('Send a new password setup invitation to {{ addslashes($user->email) }}?')"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100"
                                            >
                                                Resend invitation
                                            </button>
                                        </form>

                                    @endif

                                    {{-- Activate / deactivate --}}
                                    @if ($user->is_active)

                                        <form
                                            method="POST"
                                            action="{{ route('admin.deactivate_user', $user->user_id) }}"
                                            onsubmit="return confirm('Deactivate this user account?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                            >
                                                Deactivate
                                            </button>
                                        </form>

                                    @else

                                        <form
                                            method="POST"
                                            action="{{ route('admin.activate_user', $user->user_id) }}"
                                            onsubmit="return confirm('Activate this user account?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-green-200 px-3 py-2 text-xs font-semibold text-green-700 transition hover:bg-green-50"
                                            >
                                                Activate
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <p class="font-semibold text-sam-ink">
                                    No users found
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Try changing your search or filter criteria.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="border-t border-sam-border px-5 py-4">
                {{ $users->links() }}
            </div>
        @endif

    </div>


    {{-- CREATE USER MODAL --}}
    <div
        x-cloak
        x-show="createOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
        @keydown.escape.window="closeCreate()"
    >

        <div
            @click.outside="closeCreate()"
            x-transition
            class="my-auto w-full max-w-xl rounded-2xl bg-white shadow-2xl"
        >

            <div class="flex items-center justify-between border-b border-sam-border p-6">

                <div>
                    <h3 class="text-xl font-bold text-sam-ink">
                        Create user
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Register a new SAMTRACKING account.
                    </p>
                </div>

                <button
                    type="button"
                    @click="closeCreate()"
                    class="rounded-lg px-3 py-2 text-xl text-gray-400 hover:bg-sam-muted hover:text-sam-ink"
                >
                    &times;
                </button>

            </div>

            <form
                method="POST"
                action="{{ route('admin.store') }}"
                class="space-y-5 p-6"
            >
                @csrf

                <input type="hidden" name="_form" value="create">

                <div>
                    <label for="create_name" class="mb-2 block text-sm font-medium text-sam-ink">
                        Full name
                    </label>

                    <input
                        id="create_name"
                        type="text"
                        name="name"
                        value="{{ $isCreateError ? old('name') : '' }}"
                        required
                        maxlength="255"
                        placeholder="Enter full name"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('name')
                        @if ($isCreateError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="create_email" class="mb-2 block text-sm font-medium text-sam-ink">
                        Email address
                    </label>

                    <input
                        id="create_email"
                        type="email"
                        name="email"
                        value="{{ $isCreateError ? old('email') : '' }}"
                        required
                        maxlength="255"
                        placeholder="user@example.com"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('email')
                        @if ($isCreateError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="create_role" class="mb-2 block text-sm font-medium text-sam-ink">
                        User role
                    </label>

                    <select
                        id="create_role"
                        name="role"
                        required
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >
                        <option value="">Select a role</option>

                        <option value="agent" @selected($isCreateError && old('role') === 'agent')>
                            Agent
                        </option>

                        <option value="receiver" @selected($isCreateError && old('role') === 'receiver')>
                            Receiver
                        </option>

                        <option value="manager" @selected($isCreateError && old('role') === 'manager')>
                            Manager
                        </option>

                        <option value="admin" @selected($isCreateError && old('role') === 'admin')>
                            Admin
                        </option>
                    </select>

                    @error('role')
                        @if ($isCreateError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="rounded-lg border border-sam-border bg-sam-muted p-4">
                    <p class="text-sm font-semibold text-sam-ink">
                        Temporary password
                    </p>

                    <p class="mt-1 text-sm text-gray-600">
                        Set an initial password for this account. The user must create their own password through the invitation email before signing in.
                    </p>
                </div>

                <div>
                    <label for="create_password" class="mb-2 block text-sm font-medium text-sam-ink">
                        Temporary password
                    </label>

                    <input
                        id="create_password"
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="At least 8 characters"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('password')
                        @if ($isCreateError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="create_password_confirmation" class="mb-2 block text-sm font-medium text-sam-ink">
                        Confirm temporary password
                    </label>

                    <input
                        id="create_password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Confirm temporary password"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >
                </div>

                <div class="flex items-center gap-3">
                    <input
                        id="create_is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(!$isCreateError || old('is_active'))
                        class="h-4 w-4 rounded border-sam-border text-sam-accent focus:ring-sam-accent"
                    >

                    <label for="create_is_active" class="text-sm text-sam-ink">
                        Account active
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-sam-border pt-5 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeCreate()"
                        class="rounded-lg border border-sam-border px-5 py-3 text-sm font-semibold text-sam-ink hover:bg-sam-muted"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white hover:opacity-90"
                    >
                        Create account
                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- EDIT USER MODAL --}}
    <div
        x-cloak
        x-show="editOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
        @keydown.escape.window="closeEdit()"
    >

        <div
            @click.outside="closeEdit()"
            x-transition
            class="my-auto w-full max-w-xl rounded-2xl bg-white shadow-2xl"
        >

            <div class="flex items-center justify-between border-b border-sam-border p-6">

                <div>
                    <h3 class="text-xl font-bold text-sam-ink">
                        Edit user
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Update account details and permissions.
                    </p>
                </div>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="rounded-lg px-3 py-2 text-xl text-gray-400 hover:bg-sam-muted hover:text-sam-ink"
                >
                    &times;
                </button>

            </div>

            <form
                method="POST"
                :action="editAction"
                class="space-y-5 p-6"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="_form" value="edit">

                <input
                    type="hidden"
                    name="_user_id"
                    :value="editUser.user_id"
                >

                <div>
                    <label for="edit_name" class="mb-2 block text-sm font-medium text-sam-ink">
                        Full name
                    </label>

                    <input
                        id="edit_name"
                        type="text"
                        name="name"
                        x-model="editUser.name"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('name')
                        @if ($isEditError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="edit_email" class="mb-2 block text-sm font-medium text-sam-ink">
                        Email address
                    </label>

                    <input
                        id="edit_email"
                        type="email"
                        name="email"
                        x-model="editUser.email"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('email')
                        @if ($isEditError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="edit_role" class="mb-2 block text-sm font-medium text-sam-ink">
                        User role
                    </label>

                    <select
                        id="edit_role"
                        name="role"
                        x-model="editUser.role"
                        required
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >
                        <option value="agent">Agent</option>
                        <option value="receiver">Receiver</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select>

                    @error('role')
                        @if ($isEditError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="rounded-lg border border-sam-border bg-sam-muted p-4">
                    <p class="text-sm font-semibold text-sam-ink">
                        Change password (optional)
                    </p>

                    <p class="mt-1 text-sm text-gray-600">
                        Leave these fields empty if you do not want to change the user's password.
                    </p>
                </div>

                <div>
                    <label for="edit_password" class="mb-2 block text-sm font-medium text-sam-ink">
                        New password
                    </label>

                    <input
                        id="edit_password"
                        type="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Enter a new password"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >

                    @error('password')
                        @if ($isEditError)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="edit_password_confirmation" class="mb-2 block text-sm font-medium text-sam-ink">
                        Confirm new password
                    </label>

                    <input
                        id="edit_password_confirmation"
                        type="password"
                        name="password_confirmation"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Confirm new password"
                        class="w-full rounded-lg border border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:outline-none focus:ring-1 focus:ring-sam-accent"
                    >
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-sam-border pt-5 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-lg border border-sam-border px-5 py-3 text-sm font-semibold text-sam-ink hover:bg-sam-muted"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-sam-accent px-5 py-3 text-sm font-semibold text-white hover:opacity-90"
                    >
                        Save changes
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- Alpine component --}}
<script>
    function userManagement(initialEditUser = null) {
        return {
            createOpen: false,
            editOpen: false,

            editUser: {
                user_id: '',
                name: '',
                email: '',
                role: 'agent',
            },

            editAction: '',

            updateRouteTemplate: @js(route('admin.update_user', ['user' => '__USER_ID__'])),

            init() {
                if (initialEditUser && initialEditUser.user_id) {
                    this.openEdit(initialEditUser);
                }

                @if ($isCreateError)
                    this.createOpen = true;
                @endif
            },

            openCreate() {
                this.closeEdit();
                this.createOpen = true;
            },

            closeCreate() {
                this.createOpen = false;
            },

            openEdit(user) {
                this.closeCreate();

                this.editUser = {
                    user_id: user.user_id,
                    name: user.name,
                    email: user.email,
                    role: user.role,
                };

                this.editAction = this.updateRouteTemplate.replace(
                    '__USER_ID__',
                    encodeURIComponent(user.user_id)
                );

                this.editOpen = true;
            },

            closeEdit() {
                this.editOpen = false;
            },
        };
    }
</script>

@endsection

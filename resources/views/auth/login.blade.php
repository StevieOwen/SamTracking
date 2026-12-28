<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | SAM Tracking</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F3F5] text-[#211D26]">

    <div class="min-h-screen grid lg:grid-cols-2">

        {{-- Branding panel --}}
        <div class="hidden lg:flex flex-col justify-between bg-[#211D26] text-white p-12">

            <div>
                <img
                    src="{{ asset('images/brand/sam-logo.webp') }}"
                    alt="SAM Enterprises"
                    class="h-16 w-auto object-contain"
                >
            </div>

            <div class="max-w-lg">
                <p class="text-sm uppercase tracking-[0.3em] text-[#B8B3BD]">
                    SAM Enterprises
                </p>

                <h1 class="mt-6 text-5xl font-semibold leading-tight">
                    Every shipment.
                    <span class="text-[#AAA4B0]">Every detail.</span>
                    Under control.
                </h1>

                <p class="mt-6 text-lg leading-8 text-[#D8D5DA]">
                    A central workspace for tracking orders, shipments
                    and package deliveries across our operations.
                </p>
            </div>

            <p class="text-sm text-[#99959D]">
                &copy; {{ date('Y') }} SAM Enterprises. All rights reserved.
            </p>

        </div>


        {{-- Login panel --}}
        <div class="flex items-center justify-center px-6 py-12 sm:px-12">

            <div class="w-full max-w-md">

                {{-- Mobile logo --}}
                <div class="mb-10 flex justify-center lg:hidden">
                    <img
                        src="{{ asset('images/brand/sam-logo.webp') }}"
                        alt="SAM Enterprises"
                        class="h-16 w-auto object-contain"
                    >
                </div>


                {{-- Page heading --}}
                <div class="mb-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#817B87]">
                        SAM Tracking Portal
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight">
                        Welcome back
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Sign in to access your tracking workspace.
                    </p>
                </div>


                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                {{-- Session status --}}
                @if (session('status'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif


                {{-- Login form --}}
                <form
                    id="loginForm"
                    method="POST"
                    action="{{ route('login.store') }}"
                    class="space-y-6"
                >
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">
                            Email address
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="name@company.com"
                            class="w-full rounded-lg border border-[#E7E4E9] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#817B87] focus:ring-2 focus:ring-[#99959D]/20"
                        >
                    </div>


                    {{-- Password --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="text-sm font-medium">
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-[#817B87] hover:text-[#211D26]"
                                >
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="relative">

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full rounded-lg border border-[#E7E4E9] bg-white px-4 py-3 pr-16 text-sm outline-none transition focus:border-[#817B87] focus:ring-2 focus:ring-[#99959D]/20"
                            >

                            {{-- Show / Hide password --}}
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Show password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center gap-1.5 px-4 text-sm font-medium text-[#817B87] transition hover:text-[#211D26] focus:outline-none focus:text-[#211D26]"
                            >
                                {{-- Eye icon --}}
                                <svg
                                    id="eyeIcon"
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
                                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"
                                    />
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                {{-- Eye slash icon --}}
                                <svg
                                    id="eyeSlashIcon"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="hidden h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 3l18 18M10.58 10.59a2 2 0 002.83 2.83M9.88 5.09A10.94 10.94 0 0112 4.75c6.25 0 9.75 7.25 9.75 7.25a16.5 16.5 0 01-4.04 4.8M6.61 6.61C3.75 8.52 2.25 12 2.25 12s3.5 7.25 9.75 7.25c1.42 0 2.67-.32 3.75-.82"
                                    />
                                </svg>

                                <span id="togglePasswordText">Show</span>
                            </button>

                        </div>
                    </div>


                    {{-- Remember me --}}
                    <div class="flex items-center">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-[#302B35] focus:ring-[#99959D]"
                        >

                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Remember me
                        </label>
                    </div>


                    {{-- Submit button --}}
                    <div class="relative">

                        <button
                            id="loginButton"
                            type="submit"
                            class="w-full rounded-lg bg-[#211D26] px-4 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#302B35] focus:outline-none focus:ring-2 focus:ring-[#99959D] focus:ring-offset-2"
                        >
                            Sign in to your account
                        </button>

                        {{-- Loading spinner --}}
                        <div
                            id="loginSpinner"
                            class="hidden w-full items-center justify-center gap-3 rounded-lg bg-[#211D26] px-4 py-3.5 text-sm font-semibold text-white shadow-sm"
                            role="status"
                            aria-live="polite"
                        >
                            <svg
                                class="h-5 w-5 animate-spin"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                />

                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                />
                            </svg>

                            <span>Signing in...</span>
                        </div>

                    </div>

                </form>


                {{-- Footer --}}
                <p class="mt-10 text-center text-xs leading-6 text-gray-400">
                    Access is restricted to authorized SAM Enterprises personnel.
                    Contact your administrator if you need assistance.
                </p>

            </div>
        </div>

    </div>


    {{-- Login and password scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ==========================================
            // PASSWORD VISIBILITY TOGGLE
            // ==========================================

            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeSlashIcon = document.getElementById('eyeSlashIcon');
            const toggleText = document.getElementById('togglePasswordText');

            toggleButton.addEventListener('click', function () {

                const isPasswordHidden = passwordInput.type === 'password';

                passwordInput.type = isPasswordHidden ? 'text' : 'password';

                eyeIcon.classList.toggle('hidden', isPasswordHidden);
                eyeSlashIcon.classList.toggle('hidden', !isPasswordHidden);

                toggleText.textContent = isPasswordHidden ? 'Hide' : 'Show';

                toggleButton.setAttribute(
                    'aria-label',
                    isPasswordHidden ? 'Hide password' : 'Show password'
                );

                toggleButton.setAttribute(
                    'aria-pressed',
                    isPasswordHidden ? 'true' : 'false'
                );

            });


            // ==========================================
            // LOGIN LOADING SPINNER
            // ==========================================

            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginButton');
            const loginSpinner = document.getElementById('loginSpinner');

            loginForm.addEventListener('submit', function (event) {

                // Allow browser validation to handle empty or invalid fields.
                if (!loginForm.checkValidity()) {
                    return;
                }

                // Prevent duplicate form submissions.
                if (loginForm.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }

                loginForm.dataset.submitting = 'true';

                // Hide the login button.
                loginButton.classList.add('hidden');

                // Display the loading spinner.
                loginSpinner.classList.remove('hidden');
                loginSpinner.classList.add('flex');

                // Prevent changing the credentials during submission.
                loginForm.querySelectorAll('input').forEach(function (input) {
                    input.readOnly = true;
                });

            });

        });
    </script>

</body>
</html>

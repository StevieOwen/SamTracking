
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Set Your Password | SAMTRACKING</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-sam-background text-sam-ink antialiased">

    <div class="flex min-h-screen items-center justify-center px-4 py-10">

        <div class="w-full max-w-md rounded-2xl border border-sam-border bg-white p-8 shadow-lg">

            <div class="mb-8 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-xl bg-sam-muted">
                    <img
                        src="{{ asset('images/brand/sam-logo.webp') }}"
                        alt="SAM Enterprises"
                        class="h-full w-full object-contain"
                    >
                </div>

                <h1 class="text-2xl font-bold text-sam-ink">
                    Set Your Password
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Choose a new password to activate your SAMTRACKING account.
                </p>

            </div>


            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif


            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">

                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        readonly
                        class="w-full rounded-lg border-sam-border bg-gray-50 px-4 py-3 text-sm"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Enter your new password"
                        class="w-full rounded-lg border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:ring-sam-accent"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Confirm your new password"
                        class="w-full rounded-lg border-sam-border px-4 py-3 text-sm focus:border-sam-accent focus:ring-sam-accent"
                    >
                </div>


                <button
                    type="submit"
                    class="w-full rounded-lg bg-sam-ink px-5 py-3 font-semibold text-white transition hover:opacity-90"
                >
                    Save New Password
                </button>

            </form>


            <p class="mt-6 text-center text-xs text-gray-500">
                SAMTRACKING · SAM ENTERPRISES
            </p>

        </div>

    </div>

</body>
</html>

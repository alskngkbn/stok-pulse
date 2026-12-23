<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign in · StockPulse</title>

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('stockpulse-theme');
                var dark = stored
                    ? stored === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (dark) document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden overflow-hidden bg-slate-950 p-10 text-slate-100 lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-80 w-80 rounded-full bg-brand-500/10 blur-3xl"></div>

            <div class="relative flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Z" />
                        <path d="M3 12l9 4.5 9-4.5" />
                        <path d="M3 16.5 12 21l9-4.5" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight">StockPulse</span>
            </div>

            <div class="relative max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-300">Inventory, quietly organised</p>
                <h1 class="mt-3 text-4xl font-semibold leading-tight tracking-tight">
                    Every unit, every move, in one clear view.
                </h1>
                <p class="mt-4 text-sm leading-6 text-slate-400">
                    Track stock in and out, spot low inventory before it becomes a problem, and keep a clean audit trail of every movement.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-slate-300">
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </span>
                        Live stock levels with low-stock alerts
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </span>
                        Full inbound and outbound history
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </span>
                        Reports and exports for the whole team
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-slate-500">&copy; {{ date('Y') }} StockPulse · Inventory Management</p>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:px-14">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Z" />
                            <path d="M3 12l9 4.5 9-4.5" />
                            <path d="M3 16.5 12 21l9-4.5" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight">StockPulse</span>
                </div>

                <div class="mb-7">
                    <h2 class="text-2xl font-semibold tracking-tight">Welcome back</h2>
                    <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">Sign in to manage your inventory.</p>
                </div>

                @if (session('success'))
                    <div class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        <p class="flex-1">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                        <p class="font-semibold">We couldn't sign you in</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="space-y-4" action="{{ route('login') }}" method="POST">
                    @csrf

                    <div>
                        <label for="email" class="label">Email address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                               placeholder="you@company.com"
                               class="input {{ $errors->has('email') ? 'input-error' : '' }}">
                    </div>

                    <div>
                        <label for="password" class="label">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" autocomplete="current-password" required
                                   placeholder="Enter your password"
                                   class="input pr-11 {{ $errors->has('password') ? 'input-error' : '' }}">
                            <button type="button" data-toggle-password aria-controls="password" aria-label="Show password"
                                    class="absolute inset-y-0 end-0 grid w-11 place-items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z" /><circle cx="12" cy="12" r="3" /></svg>
                                <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18" /><path d="M10.6 5.1A10.9 10.9 0 0 1 12 5c6.4 0 10 6 10 6a18 18 0 0 1-3.2 4.2M6.2 6.6A18 18 0 0 0 2 11s3.6 6 10 6a10.9 10.9 0 0 0 5.4-1.1" /></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600 accent-brand-600 focus:ring-brand-500 dark:border-slate-600 dark:bg-slate-800">
                            Remember me
                        </label>
                        <span class="text-xs text-slate-400">Ask your admin for access.</span>
                    </div>

                    <button type="submit" class="btn-primary w-full py-2.5">
                        Sign in
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </button>
                </form>

                <div class="mt-6 rounded-xl border border-slate-200 bg-white p-3.5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="mb-2 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                        Demo accounts
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-demo="admin@gmail.com" data-demo-password="admin123"
                                class="rounded-lg border border-slate-200 px-2.5 py-2 text-start text-xs font-medium text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-brand-500/10">
                            <span class="block font-semibold">Admin</span>
                            admin@gmail.com
                        </button>
                        <button type="button" data-demo="pegawai@gmail.com" data-demo-password="pegawai123"
                                class="rounded-lg border border-slate-200 px-2.5 py-2 text-start text-xs font-medium text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-brand-500/10">
                            <span class="block font-semibold">Staff</span>
                            pegawai@gmail.com
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            var password = document.getElementById('password');
            var toggle = document.querySelector('[data-toggle-password]');
            var openEye = document.querySelector('[data-eye-open]');
            var closedEye = document.querySelector('[data-eye-closed]');

            toggle?.addEventListener('click', function () {
                var showing = password.type === 'text';
                password.type = showing ? 'password' : 'text';
                openEye.classList.toggle('hidden', !showing);
                closedEye.classList.toggle('hidden', showing);
            });

            document.querySelectorAll('[data-demo]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('email').value = btn.dataset.demo;
                    password.value = btn.dataset.demoPassword;
                    password.focus();
                });
            });
        })();
    </script>
</body>
</html>
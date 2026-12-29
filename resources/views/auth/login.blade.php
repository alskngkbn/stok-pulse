<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <title>Sign in · StockPulse</title>

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('stockpulse-theme');
                var dark = stored
                    ? stored === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (dark) {
                    document.documentElement.classList.add('dark');
                    document.documentElement.style.colorScheme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.style.colorScheme = 'light';
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[slate-50] font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden overflow-hidden bg-[#0D131F] p-10 text-slate-100 lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 h-72 w-72 rounded-full border border-white/10"></div>

            <div class="relative flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500 text-white">
                    <x-icon name="bx-box" class="h-5 w-5" />
                </span>
                <span class="text-lg font-bold tracking-tight">StockPulse</span>
            </div>

            <div class="relative max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-300">Inventory, quietly organised</p>
                <h1 class="mt-3 text-[2.5rem] font-semibold leading-[1.08] tracking-tight sm:text-5xl">
                    Every unit, every move, in one clear view.
                </h1>
                <p class="mt-4 text-base leading-7 text-slate-300">
                    Track stock in and out, spot low inventory before it becomes a problem, and keep a clean audit trail of every movement.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-slate-300">
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <x-icon name="bx-check" class="h-3.5 w-3.5" />
                        </span>
                        Live stock levels with low-stock alerts
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <x-icon name="bx-check" class="h-3.5 w-3.5" />
                        </span>
                        Full inbound and outbound history
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                            <x-icon name="bx-check" class="h-3.5 w-3.5" />
                        </span>
                        Reports and exports for the whole team
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-slate-500 dark:text-slate-400">&copy; {{ date('Y') }} StockPulse · Inventory Management</p>
        </section>

        <section class="flex items-center justify-center bg-[slate-50] px-4 py-10 sm:px-8 lg:px-14 dark:bg-slate-950">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 text-white">
                        <x-icon name="bx-box" class="h-5 w-5" />
                    </span>
                    <span class="text-lg font-bold tracking-tight">StockPulse</span>
                </div>

                <div class="mb-7">
                    <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">Welcome back</h2>
                    <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">Sign in to manage your inventory.</p>
                </div>

                @if (session('success'))
                    <div class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <x-icon name="bx-check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p class="flex-1">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                        <p class="flex items-center gap-1.5 font-semibold">
                            <x-icon name="bx-alert-circle" class="h-4 w-4" />
                            We couldn't sign you in
                        </p>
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
                            <button type="button" data-toggle-password aria-controls="password" aria-label="Show password" aria-pressed="false"
                                    class="absolute inset-y-0 end-0 grid w-11 place-items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                <span data-eye-open class="flex">
                                    <x-icon name="bx-eye" class="h-5 w-5" />
                                </span>
                                <span data-eye-closed class="hidden">
                                    <x-icon name="bx-eye-slash" class="h-5 w-5" />
                                </span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600 accent-brand-600 focus:ring-brand-500 dark:border-slate-600 dark:bg-slate-800">
                            Remember me
                        </label>
                        <span class="text-xs text-slate-400">Need access? Ask your admin.</span>
                    </div>

                    <button type="submit" class="btn-primary w-full py-2.5">
                        Sign in
                        <x-icon name="bx-arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="mt-6 rounded-xl border border-slate-200 bg-white p-3.5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="mb-2 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        <x-icon name="bx-info-circle" class="h-3.5 w-3.5" />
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

                <p class="mt-6 text-center text-xs text-slate-400">Protected by StockPulse · Inventory Management</p>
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
                if (openEye) openEye.classList.toggle('hidden', !showing);
                if (closedEye) closedEye.classList.toggle('hidden', showing);
                toggle.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
                toggle.setAttribute('aria-pressed', showing ? 'true' : 'false');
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
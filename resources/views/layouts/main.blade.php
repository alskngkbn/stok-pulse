<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <title>@yield('title', 'Dashboard') · StockPulse</title>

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
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $navIcons = [
            'Dashboard' => 'bx-home-one-line',
            'Products' => 'bx-package',
            'Categories' => 'bx-shapes-1',
            'Users' => 'bx-group',
            'Stock In' => 'bx-arrows-to-bottom',
            'Stock Out' => 'bx-arrows-from-bottom',
            'History' => 'bx-history',
            'Reports' => 'bx-report',
            'Catalog' => 'bx-book',
        ];

        $navGroups = $isAdmin ? [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ],
            'Master Data' => [
                ['label' => 'Products', 'route' => 'admin.barang.index', 'active' => 'admin.barang.*'],
                ['label' => 'Categories', 'route' => 'admin.kategori.index', 'active' => 'admin.kategori.*'],
                ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
            ],
            'Transactions' => [
                ['label' => 'Stock In', 'route' => 'stock.in', 'active' => 'stock.in'],
                ['label' => 'Stock Out', 'route' => 'stock.out', 'active' => 'stock.out'],
                ['label' => 'History', 'route' => 'stock.history', 'active' => 'stock.history'],
            ],
            'Analytics' => [
                ['label' => 'Reports', 'route' => 'admin.laporan.index', 'active' => 'admin.laporan.*'],
            ],
        ] : [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'pegawai.dashboard', 'active' => 'pegawai.dashboard'],
                ['label' => 'Catalog', 'route' => 'barang.browse', 'active' => 'barang.browse'],
            ],
            'Transactions' => [
                ['label' => 'Stock In', 'route' => 'stock.in', 'active' => 'stock.in'],
                ['label' => 'Stock Out', 'route' => 'stock.out', 'active' => 'stock.out'],
                ['label' => 'History', 'route' => 'stock.history', 'active' => 'stock.history'],
            ],
        ];

        $breadcrumbs = [
            'admin.dashboard' => ['Dashboard'],
            'pegawai.dashboard' => ['Dashboard'],
            'admin.barang.index' => ['Master Data', 'Products'],
            'admin.barang.create' => ['Master Data', 'Products', 'Create'],
            'admin.barang.edit' => ['Master Data', 'Products', 'Edit'],
            'admin.kategori.index' => ['Master Data', 'Categories'],
            'admin.kategori.create' => ['Master Data', 'Categories', 'Create'],
            'admin.kategori.edit' => ['Master Data', 'Categories', 'Edit'],
            'admin.users.index' => ['Master Data', 'Users'],
            'admin.users.create' => ['Master Data', 'Users', 'Create'],
            'admin.users.edit' => ['Master Data', 'Users', 'Edit'],
            'stock.in' => ['Transactions', 'Stock In'],
            'stock.out' => ['Transactions', 'Stock Out'],
            'stock.history' => ['Transactions', 'History'],
            'admin.laporan.index' => ['Analytics', 'Reports'],
            'barang.browse' => ['Catalog'],
        ];

        $crumbs = $breadcrumbs[Route::currentRouteName() ?? '']
            ?? [ucfirst(str_replace('.', ' ', Route::currentRouteName() ?? 'Home'))];
    @endphp

    <div class="flex min-h-screen">
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/60 lg:hidden"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col -translate-x-full border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0 dark:border-[#1E293B] dark:bg-[#0D131F]">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-4 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[10px] bg-brand-600 text-white shadow-sm">
                        <x-icon name="bx-box" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0 leading-tight">
                        <span class="block truncate text-sm font-bold tracking-tight text-slate-900 dark:text-slate-50">StockPulse</span>
                        <span class="block truncate text-[11px] text-slate-500 dark:text-slate-400">Inventory Desk</span>
                    </span>
                </a>
                <button type="button" data-sidebar-close class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Close navigation">
                    <x-icon name="bx-x" class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4">
                <div class="space-y-5">
                    @foreach ($navGroups as $groupTitle => $links)
                        <div>
                            <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400 dark:text-slate-500">{{ $groupTitle }}</p>
                            <ul class="space-y-0.5">
                                @foreach ($links as $link)
                                    @php
                                        $active = Route::has($link['route']) && request()->routeIs($link['active']);
                                        $iconClass = 'h-4 w-4 shrink-0 ' . ($active
                                            ? 'text-brand-600 dark:text-brand-400'
                                            : 'text-slate-400 group-hover:text-slate-500 dark:text-slate-500 dark:group-hover:text-slate-300');
                                        $linkClasses = 'group relative flex min-h-10 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition ' . ($active
                                            ? 'bg-brand-50 text-brand-700 before:absolute before:start-0 before:top-1/2 before:h-5 before:w-1 before:-translate-y-1/2 before:rounded-r-full before:bg-brand-600 dark:bg-brand-500/15 dark:text-brand-300'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white');
                                    @endphp
                                    <li>
                                        <a href="{{ route($link['route']) }}" class="{{ $linkClasses }}" @if ($active) aria-current="page" @endif>
                                            @if (isset($navIcons[$link['label']]))
                                                <x-icon :name="$navIcons[$link['label']]" :class="$iconClass" />
                                            @endif
                                            <span class="truncate">{{ $link['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </nav>

            <div class="border-t border-slate-200 p-3 dark:border-slate-800">
                <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-bold text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                        {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="max-w-[13rem] truncate text-[13px] font-semibold text-slate-800 dark:text-slate-100">{{ $user->nama_lengkap }}</p>
                        <p class="truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $user->role === 'admin' ? 'Admin' : 'Staff' }} · {{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 dark:border-[#1E293B] dark:bg-[#0D131F]/90">
                <button type="button" data-sidebar-open class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Open navigation">
                    <x-icon name="bx-menu" class="h-5 w-5" />
                </button>

                <nav aria-label="Breadcrumb" class="min-w-0 flex-1">
                    <ol class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                        @foreach ($crumbs as $i => $crumb)
                            @if ($i > 0)
                                <x-icon name="bx-chevron-right" class="h-3.5 w-3.5 shrink-0 text-slate-300 dark:text-slate-600" />
                            @endif
                            <li class="truncate">
                                @if ($i === array_key_last($crumbs))
                                    <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $crumb }}</span>
                                @else
                                    <span class="hidden sm:inline">{{ $crumb }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>

                <form action="{{ route('barang.browse') }}" method="GET" role="search" class="hidden md:block">
                    <div class="relative">
                        <x-icon name="bx-search-big" class="pointer-events-none absolute left-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products…" class="h-9 w-56 max-w-sm rounded-lg border border-slate-300 bg-white pl-8 pr-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 lg:w-72 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                    </div>
                </form>

                <button type="button" data-theme-toggle class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Toggle dark mode">
                    <x-icon name="bx-sun" class="h-5 w-5 dark:hidden" />
                    <x-icon name="bx-moon" class="hidden h-5 w-5 dark:block" />
                </button>

                <div class="relative">
                    <button type="button" data-menu-toggle class="flex items-center gap-2 rounded-lg p-1 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Account menu" aria-expanded="false" aria-haspopup="menu">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-bold text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                            {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                        </span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block max-w-[13rem] truncate text-[13px] font-semibold text-slate-800 dark:text-slate-100">{{ $user->nama_lengkap }}</span>
                            <span class="block text-[10px] uppercase tracking-wide text-slate-400">{{ $user->role === 'admin' ? 'Admin' : 'Staff' }}</span>
                        </span>
                    </button>
                    <div id="account-menu" class="absolute end-0 top-full z-30 mt-2 hidden w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-slate-700 dark:bg-slate-900" role="menu" aria-label="Account">
                        <div class="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                            <p class="max-w-[13rem] truncate text-[13px] font-semibold text-slate-800 dark:text-slate-100">{{ $user->nama_lengkap }}</p>
                            <p class="truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('barang.browse') }}" role="menuitem" class="flex items-center gap-2 px-3 py-2 text-[13px] text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">
                            <x-icon name="bx-book" class="h-4 w-4 text-slate-400" /> Catalog
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" role="menuitem" class="flex w-full items-center gap-2 px-3 py-2 text-start text-[13px] text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                <x-icon name="bx-door-open" class="h-4 w-4 shrink-0" /> Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div data-toast class="animate-fade-in mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">
                        <x-icon name="bx-check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p class="flex-1">{{ session('success') }}</p>
                        <button type="button" data-toast-close class="shrink-0 rounded p-0.5 hover:bg-emerald-200/60 dark:hover:bg-emerald-500/20" aria-label="Dismiss">
                            <x-icon name="bx-x" class="h-4 w-4" />
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-toast class="animate-fade-in mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300" role="alert">
                        <x-icon name="bx-alert-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p class="flex-1">{{ session('error') }}</p>
                        <button type="button" data-toast-close class="shrink-0 rounded p-0.5 hover:bg-red-200/60 dark:hover:bg-red-500/20" aria-label="Dismiss">
                            <x-icon name="bx-x" class="h-4 w-4" />
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="animate-fade-in mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300" role="alert">
                        <p class="font-semibold">Please fix the following:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-500 dark:border-slate-800 dark:text-slate-500">
                &copy; {{ date('Y') }} StockPulse · Inventory Management
            </footer>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            var accountMenu = document.getElementById('account-menu');
            var menuBtn = document.querySelector('[data-menu-toggle]');
            var openBtn = document.querySelector('[data-sidebar-open]');
            var closeBtn = document.querySelector('[data-sidebar-close]');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                if (closeBtn) closeBtn.focus();
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                if (!window.matchMedia('(min-width: 1024px)').matches && openBtn) openBtn.focus();
            }

            document.querySelector('[data-sidebar-open]')?.addEventListener('click', openSidebar);
            document.querySelector('[data-sidebar-close]')?.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeSidebar();
                    if (accountMenu) {
                        accountMenu.classList.add('hidden');
                        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
                if (e.matches) closeSidebar();
            });

            document.querySelector('[data-theme-toggle]')?.addEventListener('click', function () {
                var isDark = document.documentElement.classList.toggle('dark');
                document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
                try {
                    localStorage.setItem('stockpulse-theme', isDark ? 'dark' : 'light');
                } catch (e) {}
            });

            menuBtn?.addEventListener('click', function (e) {
                e.stopPropagation();
                var hidden = accountMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            });

            document.addEventListener('click', function (e) {
                if (!accountMenu.classList.contains('hidden') && !e.target.closest('#account-menu') && !e.target.closest('[data-menu-toggle]')) {
                    accountMenu.classList.add('hidden');
                    menuBtn.setAttribute('aria-expanded', 'false');
                }
            });

            document.querySelectorAll('[data-toast]').forEach(function (toast) {
                var closeBtn = toast.querySelector('[data-toast-close]');
                var timer = setTimeout(function () {
                    toast.style.transition = 'opacity 200ms, transform 200ms';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-4px)';
                    setTimeout(function () { toast.remove(); }, 200);
                }, 5000);
                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        clearTimeout(timer);
                        toast.remove();
                    });
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
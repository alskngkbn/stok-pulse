<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · StockPulse</title>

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

    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $navIcons = [
            'Dashboard' => 'home-one-line',
            'Products' => 'package',
            'Categories' => 'grid-search',
            'Users' => 'group',
            'Stock In' => 'arrow-to-bottom',
            'Stock Out' => 'arrow-from-bottom',
            'History' => 'history',
            'Reports' => 'report',
            'Catalog' => 'book-library',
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
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col -translate-x-full border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-4 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand-600 text-white shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Z" />
                            <path d="M3 12l9 4.5 9-4.5" />
                            <path d="M3 16.5 12 21l9-4.5" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight">StockPulse</span>
                        <span class="block text-[11px] text-slate-500 dark:text-slate-400">Inventory Desk</span>
                    </span>
                </a>
                <button type="button" data-sidebar-close class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Close navigation">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
                @foreach ($navGroups as $groupTitle => $links)
                    <div>
                        <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ $groupTitle }}</p>
                        <ul class="space-y-0.5">
                            @foreach ($links as $link)
                                @php
                                    $active = Route::has($link['route']) && request()->routeIs($link['active']);
                                    $iconClass = 'h-4 w-4 shrink-0 ' . ($active
                                        ? 'text-brand-600 dark:text-brand-400'
                                        : 'text-slate-400 group-hover:text-slate-500 dark:text-slate-500 dark:group-hover:text-slate-300');
                                @endphp
                                <li>
                                    <a href="{{ route($link['route']) }}"
                                       class="group flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                                        
                                        @if (isset($navIcons[$link['label']]))
                                            <x-icon :name="$navIcons[$link['label']]" :class="$iconClass" />
                                        @endif

                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-slate-200 p-3 dark:border-slate-800">
                <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-slate-200 text-sm font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-100">
                        {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="max-w-[13rem] truncate text-sm font-semibold">{{ $user->nama_lengkap }}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user->role === 'admin' ? 'Admin' : 'Staff' }} · {{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 dark:border-slate-800 dark:bg-slate-900/90">
                <button type="button" data-sidebar-open class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Open navigation">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>

                <nav aria-label="Breadcrumb" class="min-w-0 flex-1">
                    <ol class="flex items-center gap-1.5 text-sm text-slate-500 dark:text-slate-400">
                        @foreach ($crumbs as $i => $crumb)
                            @if ($i > 0)
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-300 dark:text-slate-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.16 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" /></svg>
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
                        <x-icon name="search-big" class="pointer-events-none absolute left-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products…" class="h-9 w-56 rounded-lg border border-slate-300 bg-white pl-8 pr-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 lg:w-72 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                    </div>
                </form>

                <button type="button" data-theme-toggle class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Toggle dark mode">
                    <x-icon name="sun" class="h-5 w-5 dark:hidden" />
                    <x-icon name="moon" class="hidden h-5 w-5 dark:block" />
                </button>

                <div class="relative">
                    <button type="button" data-menu-toggle class="flex items-center gap-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Account menu" aria-expanded="false">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-200 text-xs font-bold text-slate-700 dark:bg-slate-700 dark:text-slate-100">
                            {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                        </span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block max-w-[13rem] truncate text-sm font-semibold">{{ $user->nama_lengkap }}</span>
                            <span class="block text-[11px] uppercase tracking-wide text-slate-400">{{ $user->role === 'admin' ? 'Admin' : 'Staff' }}</span>
                        </span>
                    </button>
                    <div id="account-menu" class="absolute end-0 top-full z-30 mt-2 hidden w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        <div class="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                            <p class="max-w-[13rem] truncate text-sm font-semibold">{{ $user->nama_lengkap }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('barang.browse') }}" class="block px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">Catalog</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-start text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                <x-icon name="arrow-out-left-circle-half" class="h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:px-6">
                @if (session('success'))
                    <div data-toast class="animate-fade-in mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        <p class="flex-1">{{ session('success') }}</p>
                        <button type="button" data-toast-close class="shrink-0 rounded p-0.5 hover:bg-emerald-200/60 dark:hover:bg-emerald-500/20" aria-label="Dismiss">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-toast class="animate-fade-in mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4M12 17h.01" /><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" /></svg>
                        <p class="flex-1">{{ session('error') }}</p>
                        <button type="button" data-toast-close class="shrink-0 rounded p-0.5 hover:bg-red-200/60 dark:hover:bg-red-500/20" aria-label="Dismiss">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="animate-fade-in mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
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

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            document.querySelector('[data-sidebar-open]')?.addEventListener('click', openSidebar);
            document.querySelector('[data-sidebar-close]')?.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeSidebar();
            });

            document.querySelector('[data-theme-toggle]')?.addEventListener('click', function () {
                var isDark = document.documentElement.classList.toggle('dark');
                try { localStorage.setItem('stockpulse-theme', isDark ? 'dark' : 'light'); } catch (e) {}
            });

            menuBtn?.addEventListener('click', function () {
                var hidden = accountMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            });
            document.addEventListener('click', function (e) {
                if (!accountMenu.classList.contains('hidden') && !e.target.closest('#account-menu') && !e.target.closest('[data-menu-toggle]')) {
                    accountMenu.classList.add('hidden');
                }
            });

            document.querySelectorAll('[data-toast]').forEach(function (toast) {
                var timer = setTimeout(function () {
                    toast.style.transition = 'opacity 200ms, transform 200ms';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-4px)';
                    setTimeout(function () { toast.remove(); }, 200);
                }, 5000);
                toast.querySelector('[data-toast-close]').addEventListener('click', function () {
                    clearTimeout(timer);
                    toast.remove();
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
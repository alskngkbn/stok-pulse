@php
    $user = auth()->user();

    // [label, route name, pola route untuk state aktif]
    $links = $user->isAdmin()
        ? [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['Produk', 'products.index', 'products.*'],
            ['Stok Masuk', 'stock.in', 'stock.in*'],
            ['Stok Keluar', 'stock.out', 'stock.out*'],
            ['Opname', 'admin.stock.adjust', 'admin.stock.adjust*'],
            ['Riwayat', 'stock.history', 'stock.history'],
        ]
        : [
            ['Dashboard', 'pegawai.dashboard', 'pegawai.dashboard'],
            ['Produk', 'products.index', 'products.*'],
            ['Stok Masuk', 'stock.in', 'stock.in*'],
            ['Stok Keluar', 'stock.out', 'stock.out*'],
            ['Riwayat', 'stock.history', 'stock.history'],
        ];

    $masterLinks = $user->isAdmin()
        ? [
            ['Kategori', 'admin.categories.index'],
            ['Satuan', 'admin.units.index'],
            ['Pegawai', 'admin.users.index'],
        ]
        : [];

    $lowStockCount = \App\Models\Product::lowStock()->count();
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-gray-800 text-lg">
                        {{ config('app.name', 'Inventory') }}
                    </a>
                </div>

                {{-- Menu desktop --}}
                <div class="hidden space-x-6 lg:-my-px lg:ms-8 lg:flex">
                    @foreach ($links as [$label, $routeName, $pattern])
                        <x-nav-link :href="route($routeName)" :active="request()->routeIs($pattern)">
                            {{ $label }}
                        </x-nav-link>
                    @endforeach

                    @if ($masterLinks)
                        <div class="flex items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 focus:outline-none transition duration-150 ease-in-out">
                                        Master Data
                                        <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    @foreach ($masterLinks as [$label, $routeName])
                                        <x-dropdown-link :href="route($routeName)">{{ $label }}</x-dropdown-link>
                                    @endforeach
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif
                </div>
            </div>

            <div class="hidden lg:flex lg:items-center lg:ms-6 gap-4">
                {{-- Lonceng stok menipis --}}
                <a href="{{ route('products.index', ['stock' => 'low']) }}"
                   class="relative p-2 text-gray-500 hover:text-gray-700"
                   title="{{ $lowStockCount }} barang stok menipis">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                    @if ($lowStockCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-red-600 text-white text-xs font-semibold">
                            {{ $lowStockCount > 99 ? '99+' : $lowStockCount }}
                        </span>
                    @endif
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700">
                        <x-icon name="bx-door-open" class="h-4 w-4 shrink-0" />
                        Keluar
                    </button>
                </form>
            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($links as [$label, $routeName, $pattern])
                <x-responsive-nav-link :href="route($routeName)" :active="request()->routeIs($pattern)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach

            @foreach ($masterLinks as [$label, $routeName])
                <x-responsive-nav-link :href="route($routeName)" :active="request()->routeIs($routeName)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach

            <x-responsive-nav-link :href="route('products.index', ['stock' => 'low'])">
                Stok Menipis @if ($lowStockCount > 0)<span class="ms-1 inline-flex items-center rounded-full bg-red-600 px-2 text-xs font-semibold text-white">{{ $lowStockCount }}</span>@endif
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                        <x-icon name="bx-door-open" class="h-4 w-4 shrink-0" />
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

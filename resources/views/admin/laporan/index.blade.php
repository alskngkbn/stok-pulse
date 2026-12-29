@extends('layouts.main')

@section('title', 'Reports')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Analytics · Inventory reports</p>
            <h1 class="page-title mt-1">Inventory reports</h1>
            <p class="page-desc">
                Stock in, stock out, and net movement for {{ $periodLabel }}.
            </p>
        </div>
        <a href="{{ route('admin.laporan.print', $filters) }}" target="_blank" rel="noopener" class="btn-secondary">
            <x-icon name="bx-printer" class="h-4 w-4" />
            Print Report
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="inline-flex rounded-lg bg-slate-100 p-1 dark:bg-slate-800" role="group" aria-label="Period">
                @foreach (['daily' => 'Daily', 'monthly' => 'Monthly', 'yearly' => 'Yearly'] as $key => $label)
                    @php($isActive = $period === $key)
                    <a href="{{ route('admin.laporan.index', $tabLinks[$key]) }}"
                       @if ($isActive) aria-current="page" @endif
                       class="rounded-md px-3 py-1.5 text-sm font-medium transition {{ $isActive ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ $transactionCount }} transaction{{ $transactionCount === 1 ? '' : 's' }} ·
                Net {{ $netChange >= 0 ? '+' : '-' }}{{ number_format(abs($netChange)) }} units
            </p>
        </div>

        <form method="GET" action="{{ route('admin.laporan.index') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            <input type="hidden" name="period" value="{{ $period }}">

            @if ($period === 'daily')
                <div>
                    <label for="date" class="label">Date</label>
                    <input type="date" name="date" id="date" value="{{ $date }}" class="input">
                </div>
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
            @elseif ($period === 'monthly')
                <div>
                    <label for="month" class="label">Month</label>
                    <input type="month" name="month" id="month" value="{{ $month }}" class="input">
                </div>
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="year" value="{{ $year }}">
            @else
                <div>
                    <label for="year" class="label">Year</label>
                    <select name="year" id="year" class="input">
                        @foreach ($years as $optionYear)
                            <option value="{{ $optionYear }}" {{ (string) $optionYear === $year ? 'selected' : '' }}>
                                {{ $optionYear }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="month" value="{{ $month }}">
            @endif

            <div>
                <label for="kategori_id" class="label">Category</label>
                <select name="kategori_id" id="kategori_id" class="input">
                    <option value="">All categories</option>
                    @foreach ($kategoriList as $category)
                        <option value="{{ $category->id }}" {{ $kategoriId == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="barang_id" class="label">Product</label>
                <select name="barang_id" id="barang_id" class="input">
                    <option value="">All products</option>
                    @foreach ($barangList as $product)
                        <option value="{{ $product->id }}" {{ $barangId == $product->id ? 'selected' : '' }}>
                            [{{ $product->kode_barang }}] {{ $product->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3 items-end">
                <button type="submit" class="btn-primary flex-1">
                    <x-icon name="bx-filter" class="h-4 w-4" />
                    Apply Filter
                </button>
                <a href="{{ route('admin.laporan.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <x-icon name="bx-arrow-down" class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Total Stock In</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums">{{ number_format($totalIn) }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                    <x-icon name="bx-arrow-up" class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Total Stock Out</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums">{{ number_format($totalOut) }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $netChange >= 0 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400' }}">
                    <x-icon name="bx-calculator" class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Net Stock Change</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums {{ $netChange >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                        {{ $netChange >= 0 ? '+' : '-' }}{{ number_format(abs($netChange)) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="bx-history" class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Total Transactions</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums">{{ number_format($transactionCount) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold">{{ $chartTitle }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    @if ($period === 'daily')
                        Stock in and stock out grouped by hour.
                    @elseif ($period === 'monthly')
                        Stock in and stock out grouped by day.
                    @else
                        Stock in and stock out grouped by month.
                    @endif
                </p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                {{ $period }}
            </span>
        </div>

        <div class="mt-4 h-72">
            <canvas id="stockMovementChart"></canvas>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
            <div>
                <h2 class="text-lg font-semibold">Detailed transactions</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $periodLabel }}</p>
            </div>
            <span class="text-sm text-slate-500 dark:text-slate-400">
                {{ $transactions->total() }} record{{ $transactions->total() === 1 ? '' : 's' }}
            </span>
        </div>

        <div class="overflow-hidden">
            <table class="table-base w-full">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Type</th>
                        <th>Product</th>
                        <th class="text-right">Quantity</th>
                        <th>Processed By</th>
                        <th class="pr-5">Notes / Destination</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($transactions->isEmpty())
                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">
                                <p class="font-medium text-slate-700 dark:text-slate-200">No transactions in this period.</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Try another date, month, or year, or clear the filters to see all movements.
                                </p>
                                <a href="{{ route('admin.laporan.index') }}" class="btn-primary mt-4">
                                    View all reports
                                </a>
                            </td>
                        </tr>
                    @else
                        @foreach ($transactions as $row)
                            <tr>
                                <td class="whitespace-nowrap text-slate-500 dark:text-slate-400">
                                    {{ \Carbon\Carbon::parse($row->moved_at)->format('d M Y, H:i') }}
                                </td>
                                <td>
                                    <span class="badge {{ $row->type === 'in' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30' : 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-500/30' }}">
                                        {{ $row->type === 'in' ? 'Stock in' : 'Stock out' }}
                                    </span>
                                </td>
                                <td class="pr-5">
                                    <p class="font-medium text-slate-800 dark:text-slate-100">{{ $row->product?->nama_barang ?? '-' }}</p>
                                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400">
                                        [{{ $row->product?->kode_barang ?? '-' }}]
                                        · {{ $row->product?->kategori?->nama_kategori ?? '-' }}
                                    </p>
                                </td>
                                <td class="text-right font-semibold tabular-nums {{ $row->type === 'in' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $row->type === 'in' ? '+' : '-' }}{{ number_format($row->quantity) }}
                                </td>
                                <td class="pr-5 text-slate-600 dark:text-slate-300">
                                    {{ $row->processor?->nama_lengkap ?? '-' }}
                                </td>
                                <td class="pr-5 text-sm text-slate-500 dark:text-slate-400">
                                    {{ $row->notes ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        @if (! $transactions->isEmpty())
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const labels = @json($chartLabels);
            const stockIn = @json($chartStockIn);
            const stockOut = @json($chartStockOut);

            function isDark() {
                return document.documentElement.classList.contains('dark');
            }

            Chart.defaults.font.family = '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif';
            Chart.defaults.font.size = 11;

            function colors() {
                return {
                    text: isDark() ? '#F3F4F6' : '#334155',
                    grid: isDark() ? 'rgba(243, 244, 246, 0.10)' : 'rgba(15, 23, 42, 0.10)',
                    tooltipBackground: isDark() ? '#111827' : '#FFFFFF',
                    tooltipText: isDark() ? '#F3F4F6' : '#111827',
                    tooltipBorder: isDark() ? '#1F2937' : '#E2E8F0'
                };
            }

            let chart = null;

            function buildChart() {
                const canvas = document.getElementById('stockMovementChart');
                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                const palette = colors();

                Chart.defaults.color = palette.text;
                Chart.defaults.borderColor = palette.grid;

                chart = new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Stock In',
                                data: stockIn,
                                backgroundColor: 'rgba(99, 102, 241, 0.85)',
                                borderColor: '#6366F1',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false,
                                barPercentage: 0.85,
                                categoryPercentage: 0.8
                            },
                            {
                                label: 'Stock Out',
                                data: stockOut,
                                backgroundColor: 'rgba(244, 63, 94, 0.85)',
                                borderColor: '#F43F5E',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false,
                                barPercentage: 0.85,
                                categoryPercentage: 0.8
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                labels: {
                                    color: palette.text,
                                    usePointStyle: true,
                                    boxWidth: 8
                                }
                            },
                            tooltip: {
                                backgroundColor: palette.tooltipBackground,
                                titleColor: palette.tooltipText,
                                bodyColor: palette.tooltipText,
                                borderColor: palette.tooltipBorder,
                                borderWidth: 1,
                                callbacks: {
                                    label: function (context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += new Intl.NumberFormat('en-US').format(context.parsed.y) + ' units';
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: palette.grid },
                                ticks: { color: palette.text, maxRotation: 0, autoSkipPadding: 20 }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: palette.grid },
                                ticks: {
                                    color: palette.text,
                                    callback: function (value) {
                                        return new Intl.NumberFormat('en-US').format(value);
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function applyTheme() {
                if (!chart) {
                    return;
                }

                const palette = colors();

                chart.options.plugins.legend.labels.color = palette.text;
                chart.options.plugins.tooltip.backgroundColor = palette.tooltipBackground;
                chart.options.plugins.tooltip.titleColor = palette.tooltipText;
                chart.options.plugins.tooltip.bodyColor = palette.tooltipText;
                chart.options.plugins.tooltip.borderColor = palette.tooltipBorder;
                chart.options.scales.x.grid.color = palette.grid;
                chart.options.scales.y.grid.color = palette.grid;
                chart.options.scales.x.ticks.color = palette.text;
                chart.options.scales.y.ticks.color = palette.text;
                chart.update('none');
            }

            document.addEventListener('DOMContentLoaded', function () {
                buildChart();

                document.querySelector('[data-theme-toggle]')?.addEventListener('click', function () {
                    setTimeout(applyTheme, 0);
                });

                new MutationObserver(function () {
                    applyTheme();
                }).observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['class']
                });
            });
        })();
    </script>
@endsection
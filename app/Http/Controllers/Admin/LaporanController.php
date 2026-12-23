<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private const PERIODS = ['daily', 'monthly', 'yearly'];

    public function index(Request $request): View
    {
        return view('admin.laporan.index', $this->reportData($request, true));
    }

    public function print(Request $request): View
    {
        return view('admin.laporan.print', $this->reportData($request, false));
    }

    /**
     * Build the filtered rows, chart data and KPI totals for the selected period.
     */
    private function reportData(Request $request, bool $paginate): array
    {
        $period = $this->normalizePeriod($request->query('period'));
        $date = $this->normalizeDate($request->query('date'));
        $month = $this->normalizeMonth($request->query('month'));
        $year = $this->normalizeYear($request->query('year'));

        $kategoriId = $this->nullableId($request->query('kategori_id'));
        $barangId = $this->nullableId($request->query('barang_id'));

        $start = $this->periodStart($period, $date, $month, $year);
        $end = $this->periodEnd($period, $date, $month, $year);

        $query = $this->transactionsQuery($start, $end, $kategoriId, $barangId);
        $rows = $query->get();

        $transactions = $paginate
            ? (clone $query)->orderByDesc('moved_at')->paginate(20)->withQueryString()
            : $rows->sortByDesc(fn ($row) => $row->moved_at)->values();

        $products = Barang::with('kategori')
            ->whereIn('id', $this->display($transactions)->pluck('id_barang')->filter()->unique()->values())
            ->get()
            ->keyBy('id');

        $users = User::whereIn('id', $this->display($transactions)->pluck('id_user')->filter()->unique()->values())
            ->get()
            ->keyBy('id');

        $this->attachRelations($transactions, $products, $users);

        [$chartLabels, $chartStockIn, $chartStockOut] = $this->aggregateChart($rows, $period, $date, $month, $year);

        $totalIn = (int) $rows->where('type', 'in')->sum('quantity');
        $totalOut = (int) $rows->where('type', 'out')->sum('quantity');

        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $barangList = Barang::orderBy('nama_barang')->get(['id', 'kode_barang', 'nama_barang']);
        $years = range((int) date('Y') - 4, (int) date('Y'));

        $categoryName = $kategoriId
            ? ($kategoriList->firstWhere('id', $kategoriId)?->nama_kategori)
            : null;
        $productName = $barangId
            ? ($barangList->firstWhere('id', $barangId)?->nama_barang)
            : null;

        $tabLinks = $this->tabLinks($period, $date, $month, $year, $rows, $kategoriId, $barangId);

        return [
            'period' => $period,
            'date' => $date,
            'month' => $month,
            'year' => $year,
            'kategoriId' => $kategoriId,
            'barangId' => $barangId,
            'kategoriList' => $kategoriList,
            'barangList' => $barangList,
            'years' => $years,
            'transactions' => $transactions,
            'chartLabels' => $chartLabels,
            'chartStockIn' => $chartStockIn,
            'chartStockOut' => $chartStockOut,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'netChange' => $totalIn - $totalOut,
            'transactionCount' => $rows->count(),
            'chartTitle' => $this->chartTitle($period, $date, $month, $year),
            'periodLabel' => $this->periodLabel($period, $date, $month, $year),
            'filters' => $this->filters($period, $date, $month, $year, $kategoriId, $barangId),
            'tabLinks' => $tabLinks,
            'categoryName' => $categoryName,
            'productName' => $productName,
        ];
    }

    private function transactionsQuery($start, $end, ?int $kategoriId, ?int $barangId)
    {
        $in = DB::table('barang_masuk as m')
            ->whereBetween('m.tanggal_masuk', [$start, $end])
            ->when($barangId, fn ($q, $id) => $q->where('m.id_barang', $id))
            ->when($kategoriId, function ($q, $categoryId) {
                $q->whereExists(function ($sub) use ($categoryId) {
                    $sub->select(DB::raw(1))
                        ->from('barang as b')
                        ->whereColumn('b.id', 'm.id_barang')
                        ->where('b.id_kategori', $categoryId);
                });
            })
            ->select([
                'm.id as mutation_id',
                DB::raw("'in' as type"),
                'm.id_barang',
                'm.id_user',
                'm.tanggal_masuk as moved_at',
                'm.jumlah as quantity',
                'm.keterangan as notes',
            ]);

        $out = DB::table('barang_keluar as k')
            ->whereBetween('k.tanggal_keluar', [$start, $end])
            ->when($barangId, fn ($q, $id) => $q->where('k.id_barang', $id))
            ->when($kategoriId, function ($q, $categoryId) {
                $q->whereExists(function ($sub) use ($categoryId) {
                    $sub->select(DB::raw(1))
                        ->from('barang as b')
                        ->whereColumn('b.id', 'k.id_barang')
                        ->where('b.id_kategori', $categoryId);
                });
            })
            ->select([
                'k.id as mutation_id',
                DB::raw("'out' as type"),
                'k.id_barang',
                'k.id_user',
                'k.tanggal_keluar as moved_at',
                'k.jumlah as quantity',
                'k.tujuan as notes',
            ]);

        return $in->unionAll($out);
    }

    private function aggregateChart($rows, string $period, string $date, string $month, string $year): array
    {
        if ($period === 'daily') {
            $labels = [];
            for ($hour = 0; $hour < 24; $hour++) {
                $labels[] = sprintf('%02d:00', $hour);
            }

            $in = array_fill(0, 24, 0);
            $out = array_fill(0, 24, 0);

            foreach ($rows as $row) {
                $hour = (int) Carbon::parse($row->moved_at)->format('H');
                if ($row->type === 'in') {
                    $in[$hour] += (int) $row->quantity;
                } else {
                    $out[$hour] += (int) $row->quantity;
                }
            }

            return [$labels, $in, $out];
        }

        if ($period === 'monthly') {
            $days = (int) Carbon::createFromFormat('!Y-m', $month)->daysInMonth;
            $labels = range(1, $days);
            $in = array_fill(0, $days, 0);
            $out = array_fill(0, $days, 0);

            foreach ($rows as $row) {
                $day = (int) Carbon::parse($row->moved_at)->format('j');

                if ($day < 1 || $day > $days) {
                    continue;
                }

                if ($row->type === 'in') {
                    $in[$day - 1] += (int) $row->quantity;
                } else {
                    $out[$day - 1] += (int) $row->quantity;
                }
            }

            return [$labels, $in, $out];
        }

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $in = array_fill(0, 12, 0);
        $out = array_fill(0, 12, 0);

        foreach ($rows as $row) {
            $monthIndex = (int) Carbon::parse($row->moved_at)->format('n') - 1;

            if ($row->type === 'in') {
                $in[$monthIndex] += (int) $row->quantity;
            } else {
                $out[$monthIndex] += (int) $row->quantity;
            }
        }

        return [$labels, $in, $out];
    }

    private function chartTitle(string $period, string $date, string $month, string $year): string
    {
        return match ($period) {
            'daily' => 'Stock Movement — Daily Overview ('.Carbon::createFromFormat('!Y-m-d', $date)->format('j F Y').')',
            'monthly' => 'Stock Movement — Monthly Overview ('.Carbon::createFromFormat('!Y-m', $month)->format('F Y').')',
            'yearly' => 'Stock Movement — Yearly Overview ('.$year.')',
        };
    }

    private function periodLabel(string $period, string $date, string $month, string $year): string
    {
        return match ($period) {
            'daily' => 'Daily · '.Carbon::createFromFormat('!Y-m-d', $date)->format('d M Y'),
            'monthly' => 'Monthly · '.Carbon::createFromFormat('!Y-m', $month)->format('F Y'),
            'yearly' => 'Yearly · '.$year,
        };
    }

    private function filters(
        string $period,
        string $date,
        string $month,
        string $year,
        ?int $kategoriId,
        ?int $barangId
    ): array {
        return array_filter([
            'period' => $period,
            'date' => $date,
            'month' => $month,
            'year' => $year,
            'kategori_id' => $kategoriId,
            'barang_id' => $barangId,
        ], fn ($value) => $value !== null && $value !== '');
    }

    private function tabLinks(
        string $currentPeriod,
        string $date,
        string $month,
        string $year,
        $rows,
        ?int $kategoriId,
        ?int $barangId
    ): array {
        $latest = $rows->sortByDesc(fn ($row) => $row->moved_at)->first();
        $latestDate = $latest ? Carbon::parse($latest->moved_at)->toDateString() : null;

        $build = function (string $target) use ($currentPeriod, $date, $month, $year, $latestDate, $kategoriId, $barangId) {
            $targetDate = $date;
            $targetMonth = $month;
            $targetYear = $year;

            if ($target === 'daily') {
                if ($currentPeriod === 'monthly') {
                    $targetDate = $latestDate ?? Carbon::createFromFormat('!Y-m', $month)->startOfMonth()->toDateString();
                } elseif ($currentPeriod === 'yearly') {
                    $targetDate = $latestDate ?? Carbon::createFromFormat('!Y', $year)->startOfYear()->toDateString();
                }
                $targetMonth = Carbon::parse($targetDate)->format('Y-m');
                $targetYear = Carbon::parse($targetDate)->format('Y');
            } elseif ($target === 'monthly') {
                if ($currentPeriod === 'daily') {
                    $targetMonth = Carbon::parse($date)->format('Y-m');
                } elseif ($currentPeriod === 'yearly') {
                    $targetMonth = $latestDate
                        ? Carbon::parse($latestDate)->format('Y-m')
                        : Carbon::now()->format('Y-m');
                }
                $targetDate = Carbon::createFromFormat('!Y-m', $targetMonth)->startOfMonth()->toDateString();
                $targetYear = Carbon::parse($targetMonth)->format('Y');
            } else {
                if ($currentPeriod === 'daily') {
                    $targetYear = Carbon::parse($date)->format('Y');
                } elseif ($currentPeriod === 'monthly') {
                    $targetYear = Carbon::parse($month)->format('Y');
                }
                $targetDate = Carbon::createFromFormat('!Y', $targetYear)->startOfYear()->toDateString();
                $targetMonth = Carbon::createFromFormat('!Y', $targetYear)->format('Y-m');
            }

            return $this->filters($target, $targetDate, $targetMonth, $targetYear, $kategoriId, $barangId);
        };

        return [
            'daily' => $build('daily'),
            'monthly' => $build('monthly'),
            'yearly' => $build('yearly'),
        ];
    }

    private function nullableId($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $id = (int) $value;

        return $id > 0 ? $id : null;
    }

    private function display($rows)
    {
        return $rows instanceof LengthAwarePaginator ? $rows->getCollection() : $rows;
    }

    private function attachRelations($rows, $products, $users): void
    {
        $this->display($rows)->each(function ($row) use ($products, $users) {
            $row->product = $products->get($row->id_barang);
            $row->processor = $users->get($row->id_user);
        });
    }

    private function normalizePeriod($value): string
    {
        return in_array($value, self::PERIODS, true) ? $value : 'monthly';
    }

    private function normalizeDate($value): string
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $parsed = Carbon::createFromFormat('!Y-m-d', $value);

            if ($parsed && $parsed->format('Y-m-d') === $value) {
                return $value;
            }
        }

        return Carbon::today()->toDateString();
    }

    private function normalizeMonth($value): string
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value)) {
            $parsed = Carbon::createFromFormat('!Y-m', $value);

            if ($parsed && $parsed->format('Y-m') === $value) {
                return $value;
            }
        }

        return Carbon::now()->format('Y-m');
    }

    private function normalizeYear($value): string
    {
        if (is_string($value) && preg_match('/^\d{4}$/', $value)) {
            $year = (int) $value;

            if ($year >= 2000 && $year <= 2100) {
                return $value;
            }
        }

        return Carbon::now()->format('Y');
    }

    private function periodStart(string $period, string $date, string $month, string $year)
    {
        return match ($period) {
            'daily' => Carbon::createFromFormat('!Y-m-d', $date)->startOfDay(),
            'monthly' => Carbon::createFromFormat('!Y-m', $month)->startOfMonth(),
            'yearly' => Carbon::createFromFormat('!Y', $year)->startOfYear(),
        };
    }

    private function periodEnd(string $period, string $date, string $month, string $year)
    {
        return match ($period) {
            'daily' => Carbon::createFromFormat('!Y-m-d', $date)->endOfDay(),
            'monthly' => Carbon::createFromFormat('!Y-m', $month)->endOfMonth(),
            'yearly' => Carbon::createFromFormat('!Y', $year)->endOfYear(),
        };
    }
}
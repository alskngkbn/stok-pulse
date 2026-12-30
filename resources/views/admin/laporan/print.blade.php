<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Stock Movement Report - {{ $periodLabel }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Fira+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Fira Sans', 'Segoe UI', Arial, sans-serif; color: #2b2723; }
        .table-bordered th, .table-bordered td { border: 1px solid #e5dace !important; padding: 0.55rem 0.75rem; font-size: 0.85rem; vertical-align: top; }
        .table-bordered thead th { background: #f1eadf; color: #66594d; font-size: 0.72rem; letter-spacing: 0.04em; }
        .table-light { background: #f1eadf !important; color: #66594d !important; }
        .text-muted { color: #66594d !important; }
        .text-success { color: #476547 !important; }
        .text-danger { color: #7a4e42 !important; }
        .text-bg-success { background: #e6efe6 !important; color: #39513b !important; }
        .text-bg-danger { background: #f2e0da !important; color: #623d34 !important; }
        .metric { border: 1px solid #e5dace; border-radius: 0.5rem; padding: 0.75rem; }
        .metric .label { font-size: 0.7rem; letter-spacing: 0.04em; color: #66594d; }
        .metric .value { font-family: 'Fira Code', ui-monospace, monospace; font-size: 1.35rem; font-weight: 600; font-variant-numeric: tabular-nums; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; margin: 0; }
            .table-bordered thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="p-4">

    <!-- Print and back buttons, screen only -->
    <div class="no-print mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.laporan.index', $filters) }}" class="btn btn-secondary btn-sm" style="height:40px">
            <x-icon name="bx-undo" class="h-4 w-4 shrink-0" /> Back to reports
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm" style="height:40px">
            Print / Save as PDF
        </button>
    </div>

    <!-- Report header -->
    <div class="text-center mb-4 border-bottom pb-3">
        <h4 class="fw-bold mb-1">Warehouse Stock Movement Report</h4>
        <p class="mb-0">StockPulse Inventory Management</p>
        <small class="text-muted">
            Period: {{ $periodLabel }} ·
            Printed: {{ \Carbon\Carbon::now()->format('F d, Y, H:i') }} (WIB)
        </small>
    </div>

    <!-- Filters -->
    <div class="row g-2 mb-4">
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Category</div>
                <div class="fw-semibold">{{ $categoryName ?? 'All categories' }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Product</div>
                <div class="fw-semibold">{{ $productName ?? 'All products' }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Period</div>
                <div class="fw-semibold">{{ $periodLabel }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Transactions</div>
                <div class="fw-semibold tabular-nums">{{ number_format($transactionCount) }}</div>
            </div>
        </div>
    </div>

    <!-- Summary metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Total Stock In</div>
                <div class="value text-success">+{{ number_format($totalIn) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Total Stock Out</div>
                <div class="value text-danger">-{{ number_format($totalOut) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Net Stock Change</div>
                <div class="value {{ $netChange >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $netChange >= 0 ? '+' : '-' }}{{ number_format(abs($netChange)) }}
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric">
                <div class="label">Total Transactions</div>
                <div class="value">{{ number_format($transactionCount) }}</div>
            </div>
        </div>
    </div>

    <!-- Transactions -->
    <table class="table table-bordered table-sm align-middle mb-4">
        <thead class="table-light text-center">
            <tr>
                <th style="width: 150px;">Date &amp; Time</th>
                <th style="width: 90px;">Type</th>
                <th>Product</th>
                <th style="width: 110px;">Quantity</th>
                <th style="width: 180px;">Processed By</th>
                <th style="width: 220px;">Notes / Destination</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $row)
                <tr>
                    <td class="align-top text-nowrap">
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($row->moved_at)->format('d M Y') }}</div>
                        <div class="small text-muted">{{ \Carbon\Carbon::parse($row->moved_at)->format('H:i') }}</div>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $row->type === 'in' ? 'text-bg-success' : 'text-bg-danger' }}">
                            {{ $row->type === 'in' ? 'In' : 'Out' }}
                        </span>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $row->product?->nama_barang ?? '-' }}</div>
                        <div class="small text-muted">
                            [{{ $row->product?->kode_barang ?? '-' }}]
                            · {{ $row->product?->kategori?->nama_kategori ?? '-' }}
                        </div>
                    </td>
                    <td class="text-center fw-semibold text-nowrap {{ $row->type === 'in' ? 'text-success' : 'text-danger' }}">
                        {{ $row->type === 'in' ? '+' : '-' }}{{ number_format($row->quantity) }}
                    </td>
                    <td>{{ $row->processor?->nama_lengkap ?? '-' }}</td>
                    <td class="small">{{ $row->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        No transactions in this period. Try another date, month, or year, or clear the filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($transactions->isEmpty())
        <div class="alert alert-warning no-print">No records matched this period.</div>
    @endif

    <!-- Signature -->
    <div class="row mt-5">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p class="mb-5">Acknowledged,<br><strong>Warehouse Manager / Admin</strong></p>
            <br>
            <p class="mt-4 border-top d-inline-block px-4 fw-bold">
                ( {{ Auth::user()->nama_lengkap ?? 'Administrator' }} )
            </p>
        </div>
    </div>

    <div class="text-center small text-muted mt-4">
        Generated by StockPulse · {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}
    </div>
</body>
</html>
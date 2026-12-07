@extends('layouts.app')

@section('title', 'Dashboard - Toko Kelontong')
@section('page_title', 'Dashboard Toko')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="panel p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-secondary fw-medium" style="font-size: 0.85rem;">Omzet Hari Ini</span>
                <span class="status-pill status-ok"><i class="bi bi-cash-stack"></i></span>
            </div>
            <div class="fs-4 fw-bold tabular mb-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.82rem;">{{ $todayTransactions }} transaksi hari ini</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="panel p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-secondary fw-medium" style="font-size: 0.85rem;">Total Penjualan</span>
                <span class="status-pill status-neutral"><i class="bi bi-receipt"></i></span>
            </div>
            <div class="fs-4 fw-bold tabular mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.82rem;">Dari {{ $totalTransactions }} transaksi tercatat</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="panel p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-secondary fw-medium" style="font-size: 0.85rem;">Total Produk</span>
                <span class="status-pill {{ $lowStockCount > 0 ? 'status-warn' : 'status-ok' }}">
                    <i class="bi bi-box-seam"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold tabular mb-1">{{ $totalProducts }} barang</div>
            <div class="text-muted" style="font-size: 0.82rem;">
                @if ($lowStockCount > 0)
                    <a href="{{ route('products.index', ['stock_status' => 'low']) }}" class="text-decoration-none fw-semibold" style="color: var(--amber);">
                        {{ $lowStockCount }} produk stok menipis
                    </a>
                @else
                    Semua stok dalam batas aman
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="panel p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-secondary fw-medium" style="font-size: 0.85rem;">Nilai Inventori</span>
                <span class="status-pill status-neutral"><i class="bi bi-safe"></i></span>
            </div>
            <div class="fs-4 fw-bold tabular mb-1">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.82rem;">{{ $totalSuppliers }} supplier terdaftar</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Penjualan 7 Hari Terakhir -->
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Penjualan 7 Hari Terakhir</h2>
                <a href="{{ route('transactions.index') }}" class="btn btn-soft btn-sm">Lihat Semua</a>
            </div>
            <div class="panel-body">
                @php
                    $maxSale = max(1, $salesChart->max('amount'));
                @endphp
                <div class="d-flex align-items-end justify-content-between gap-2 pt-3" style="height: 210px;">
                    @foreach ($salesChart as $day)
                        @php
                            $pct = $day['amount'] > 0 ? max(8, round(($day['amount'] / $maxSale) * 100)) : 3;
                        @endphp
                        <div class="flex-fill d-flex flex-column align-items-center h-100 justify-content-end">
                            <div class="tabular text-muted mb-1" style="font-size: 0.72rem;">
                                {{ $day['amount'] > 0 ? number_format($day['amount'] / 1000, 0) . 'rb' : '0' }}
                            </div>
                            <div class="w-100 rounded-top" style="max-width: 44px; height: {{ $pct }}%; background-color: {{ $day['amount'] > 0 ? 'var(--accent)' : 'var(--border-subtle)' }};" title="Rp {{ number_format($day['amount'], 0, ',', '.') }}"></div>
                            <div class="text-secondary mt-2" style="font-size: 0.75rem;">{{ $day['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Peringatan Stok Menipis</h2>
                <a href="{{ route('products.index') }}" class="btn btn-soft btn-sm">Kelola Produk</a>
            </div>
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Sisa</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold" style="font-size: 0.9rem;">{{ $item->nama_produk }}</div>
                                    <span class="font-mono text-muted" style="font-size: 0.75rem;">{{ $item->kode_produk }}</span>
                                </td>
                                <td class="text-end tabular">
                                    <span class="status-pill {{ $item->stok <= 0 ? 'status-danger' : 'status-warn' }}">
                                        {{ $item->stok }} {{ $item->satuan }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('products.edit', $item) }}" class="btn btn-soft btn-sm">Restock</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Semua produk memiliki stok cukup.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Transaksi Terbaru -->
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Transaksi Terbaru</h2>
                <a href="{{ route('pos.index') }}" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Transaksi Baru</a>
            </div>
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Metode</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $trx)
                            <tr>
                                <td>
                                    <a href="{{ route('transactions.show', $trx) }}" class="font-mono fw-semibold text-decoration-none" style="color: var(--accent); font-size: 0.85rem;">
                                        {{ $trx->invoice_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $trx->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>{{ $trx->customer_name }}</td>
                                <td><span class="status-pill status-neutral">{{ $trx->payment_method }}</span></td>
                                <td class="text-end fw-semibold tabular">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada transaksi. <a href="{{ route('pos.index') }}" class="text-success fw-semibold">Mulai transaksi di Kasir</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Produk Terlaris</h2>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-soft btn-sm">Log Stok</a>
            </div>
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th class="text-end">Terjual</th>
                            <th class="text-end">Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topProducts as $tp)
                            <tr>
                                <td class="fw-medium">{{ $tp->product_name }}</td>
                                <td class="text-end tabular">{{ $tp->total_qty }}</td>
                                <td class="text-end tabular fw-semibold">Rp {{ number_format($tp->total_sales, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Belum ada data penjualan produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Install Source Code via GitHub -->
<div class="panel p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Pasang Aplikasi Toko Kelontong di PC Lain</h2>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Proyek Laravel 12 lengkap dengan database <code>db_toko.sql</code>, fitur kasir POS, mutasi stok, dan autentikasi tersedia gratis di GitHub.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="btn btn-dark">
                <i class="bi bi-github me-1"></i> Lihat GitHub
            </a>
            <a href="https://github.com/ikram-daffa/toko-kelontong/archive/refs/heads/main.zip" class="btn btn-accent">
                <i class="bi bi-download me-1"></i> Download Source Code (.zip)
            </a>
        </div>
    </div>
</div>
@endsection

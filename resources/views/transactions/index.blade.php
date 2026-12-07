@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Toko Kelontong')
@section('page_title', 'Riwayat Transaksi')

@section('content')
<div class="panel p-3 mb-4">
    <form action="{{ route('transactions.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Cari Invoice / Pelanggan</label>
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="INV-... atau nama pelanggan">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Metode Pembayaran</label>
            <select name="payment_method" class="form-select">
                <option value="">Semua Metode</option>
                @foreach (['Tunai', 'QRIS', 'Transfer'] as $method)
                    <option value="{{ $method }}" {{ request('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-fill">Filter</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="h6 mb-0 fw-bold">Daftar Transaksi Penjualan</h2>
            <small class="text-muted tabular">Total omzet hasil filter: <strong>Rp {{ number_format($totalFilteredRevenue, 0, ',', '.') }}</strong></small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.export') }}" class="btn btn-soft btn-sm">
                <i class="bi bi-filetype-csv me-1"></i> Export CSV
            </a>
            <a href="{{ route('pos.index') }}" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th class="text-center">Item</th>
                    <th class="text-end">Total Belanja</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    <tr>
                        <td class="font-mono fw-semibold" style="font-size: 0.85rem;">{{ $trx->invoice_number }}</td>
                        <td class="tabular text-secondary" style="font-size: 0.85rem;">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->customer_name }}</td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td><span class="status-pill status-neutral">{{ $trx->payment_method }}</span></td>
                        <td class="text-center tabular">{{ $trx->total_items }}</td>
                        <td class="text-end fw-bold tabular">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('transactions.show', $trx) }}" class="btn btn-soft btn-sm">
                                <i class="bi bi-printer me-1"></i> Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

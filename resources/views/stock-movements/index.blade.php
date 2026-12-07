@extends('layouts.app')

@section('title', 'Mutasi Stok - Toko Kelontong')
@section('page_title', 'Riwayat Mutasi Stok')

@section('content')
<div class="panel p-3 mb-4">
    <form action="{{ route('stock-movements.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Cari Produk / Referensi</label>
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama produk, SKU, INV-...">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Jenis Mutasi</label>
            <select name="type" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stok Masuk</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stok Keluar / Penjualan</option>
                <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-fill">Filter</button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="h6 mb-0 fw-bold">Log Pergerakan Stok</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th class="text-end">Perubahan</th>
                    <th class="text-end">Stok Akhir</th>
                    <th>Referensi</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td class="tabular text-secondary" style="font-size: 0.84rem;">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $m->product->nama_produk ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $m->notes }}</div>
                        </td>
                        <td>
                            @if ($m->type === 'in')
                                <span class="status-pill status-ok">Masuk</span>
                            @elseif ($m->type === 'out')
                                <span class="status-pill status-danger">Keluar</span>
                            @else
                                <span class="status-pill status-warn">Penyesuaian</span>
                            @endif
                        </td>
                        <td class="text-end tabular fw-bold {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $m->quantity >= 0 ? '+' . $m->quantity : $m->quantity }}
                        </td>
                        <td class="text-end tabular">{{ $m->stock_after }}</td>
                        <td class="font-mono" style="font-size: 0.82rem;">{{ $m->reference ?? '-' }}</td>
                        <td>{{ $m->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada catatan mutasi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Struk ' . $transaction->invoice_number . ' - Toko Kelontong')
@section('page_title', 'Struk Pembayaran')

@push('styles')
<style>
    @media print {
        .app-sidebar, .app-topbar, footer, .no-print {
            display: none !important;
        }
        .app-content {
            padding: 0 !important;
        }
        .receipt-card {
            border: none !important;
            box-shadow: none !important;
            max-width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ route('transactions.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('pos.index') }}" class="btn btn-soft">Transaksi Baru</a>
        <button type="button" class="btn btn-accent" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Struk
        </button>
    </div>
</div>

<div class="panel receipt-card mx-auto p-4" style="max-width: 540px;">
    <div class="text-center border-bottom pb-3 mb-3">
        <h2 class="h5 fw-bold mb-1">TOKO KELONTONG</h2>
        <div class="text-muted" style="font-size: 0.85rem;">Struk Pembelian Resmi</div>
    </div>

    <div class="row g-2 mb-3 pb-3 border-bottom" style="font-size: 0.88rem;">
        <div class="col-6">
            <div class="text-muted">No. Invoice</div>
            <div class="font-mono fw-semibold">{{ $transaction->invoice_number }}</div>
        </div>
        <div class="col-6 text-end">
            <div class="text-muted">Tanggal</div>
            <div class="tabular">{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="col-6">
            <div class="text-muted">Pelanggan</div>
            <div>{{ $transaction->customer_name }}</div>
        </div>
        <div class="col-6 text-end">
            <div class="text-muted">Kasir / Metode</div>
            <div>{{ $transaction->user->name ?? '-' }} &middot; {{ $transaction->payment_method }}</div>
        </div>
    </div>

    <table class="table table-sm table-borderless mb-3">
        <thead class="border-bottom">
            <tr class="text-secondary" style="font-size: 0.82rem;">
                <th>Barang</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->items as $item)
                <tr style="font-size: 0.88rem;">
                    <td class="fw-medium">{{ $item->product_name }}</td>
                    <td class="text-center tabular">{{ $item->quantity }}</td>
                    <td class="text-end tabular">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-end tabular fw-semibold">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="border-top pt-3" style="font-size: 0.92rem;">
        <div class="d-flex justify-content-between mb-1">
            <span>Total ({{ $transaction->total_items }} item)</span>
            <span class="fw-bold tabular fs-5">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between text-secondary mb-1">
            <span>Dibayar</span>
            <span class="tabular">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between fw-semibold" style="color: var(--accent);">
            <span>Kembalian</span>
            <span class="tabular">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="text-center text-muted border-top mt-4 pt-3" style="font-size: 0.8rem;">
        Terima kasih telah berbelanja di Toko Kelontong.
    </div>
</div>
@endsection

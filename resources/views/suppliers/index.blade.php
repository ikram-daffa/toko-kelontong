@extends('layouts.app')

@section('title', 'Supplier - Toko Kelontong')
@section('page_title', 'Manajemen Supplier')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Tambah Supplier Baru</h2>
            </div>
            <div class="panel-body">
                <form action="{{ route('suppliers.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Supplier</label>
                        <input type="text" name="name" class="form-control" placeholder="PT Sumber Makmur" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">No. Telepon / WA</label>
                        <input type="text" name="phone" class="form-control" placeholder="081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="sales@supplier.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Alamat</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat gudang/kantor"></textarea>
                    </div>
                    <button type="submit" class="btn btn-accent w-100">Simpan Supplier</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Daftar Supplier ({{ $suppliers->count() }})</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Kontak</th>
                            <th class="text-center">Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $sup)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $sup->name }}</div>
                                    <div class="text-muted" style="font-size: 0.8rem;">{{ $sup->address ?: '-' }}</div>
                                </td>
                                <td style="font-size: 0.85rem;">
                                    <div>{{ $sup->phone ?: '-' }}</div>
                                    <div class="text-muted">{{ $sup->email ?: '' }}</div>
                                </td>
                                <td class="text-center tabular">{{ $sup->products_count }}</td>
                                <td class="text-end">
                                    <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier {{ $sup->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data supplier.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

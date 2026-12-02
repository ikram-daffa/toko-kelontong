@extends('layouts.app')

@section('title', 'Daftar Produk - Toko Kelontong')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-success">
                <i class="bi bi-box-seam me-2"></i>Daftar Produk Toko Kelontong
            </h5>
            <small class="text-muted">Kelola stok dan harga barang harian toko</small>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-success text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="13%">Kode Produk</th>
                        <th>Nama Produk</th>
                        <th width="14%">Kategori</th>
                        <th width="15%">Harga</th>
                        <th width="9%">Stok</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $index => $product)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <span class="badge bg-dark">{{ $product->kode_produk }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->nama_produk }}</div>
                                @if($product->deskripsi)
                                    <small class="text-muted">{{ $product->deskripsi }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $product->kategori }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $product->stok > 0 ? 'bg-secondary' : 'bg-danger' }}">
                                    {{ $product->stok }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->nama_produk }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

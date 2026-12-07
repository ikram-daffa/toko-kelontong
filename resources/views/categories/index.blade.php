@extends('layouts.app')

@section('title', 'Kategori Produk - Toko Kelontong')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Tambah Kategori</h2>
            </div>
            <div class="panel-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Kebutuhan Dapur" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Deskripsi (Opsional)</label>
                        <input type="text" name="description" class="form-control" placeholder="Keterangan singkat">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Warna Label</label>
                        <input type="color" name="color" class="form-control form-control-color" value="#166534">
                    </div>
                    <button type="submit" class="btn btn-accent w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Daftar Kategori ({{ $categories->count() }})</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $cat)
                            <tr>
                                <td class="fw-semibold">{{ $cat->name }}</td>
                                <td class="text-muted" style="font-size: 0.85rem;">{{ $cat->description ?: '-' }}</td>
                                <td class="text-center tabular">{{ $cat->products_count }}</td>
                                <td class="text-end">
                                    <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

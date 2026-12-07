@extends('layouts.app')

@section('title', 'Ubah Produk - Toko Kelontong')
@section('page_title', 'Ubah Data Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Edit: {{ $product->nama_produk }}</h2>
                <a href="{{ route('products.index') }}" class="btn btn-soft btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="panel-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="kode_produk" class="form-label fw-medium">Kode Produk</label>
                            <input type="text" class="form-control font-mono" id="kode_produk" name="kode_produk" value="{{ $product->kode_produk }}" maxlength="20">
                        </div>
                        <div class="col-md-4">
                            <label for="kategori" class="form-label fw-medium">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                @foreach ($categories as $kat)
                                    <option value="{{ $kat }}" {{ $product->kategori == $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="supplier_id" class="form-label fw-medium">Supplier</label>
                            <select class="form-select" id="supplier_id" name="supplier_id">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ $product->supplier_id == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-medium">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $product->nama_produk }}" maxlength="100">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-medium">Harga Jual (Rp)</label>
                            <input type="number" class="form-control tabular" id="harga" name="harga" value="{{ $product->harga }}" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="harga_beli" class="form-label fw-medium">Harga Beli / Modal (Rp)</label>
                            <input type="number" class="form-control tabular" id="harga_beli" name="harga_beli" value="{{ $product->harga_beli ?? 0 }}" min="0">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="stok" class="form-label fw-medium">Stok</label>
                            <input type="number" class="form-control tabular" id="stok" name="stok" value="{{ $product->stok }}" min="0">
                        </div>
                        <div class="col-md-4">
                            <label for="stok_minimal" class="form-label fw-medium">Batas Stok Minimal</label>
                            <input type="number" class="form-control tabular" id="stok_minimal" name="stok_minimal" value="{{ $product->stok_minimal ?? 5 }}" min="0">
                        </div>
                        <div class="col-md-4">
                            <label for="satuan" class="form-label fw-medium">Satuan</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" value="{{ $product->satuan ?? 'pcs' }}" maxlength="20">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-medium">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $product->deskripsi }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-soft">Batal</a>
                        <button type="submit" class="btn btn-accent px-4">
                            <i class="bi bi-check2-circle me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

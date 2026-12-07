@extends('layouts.app')

@section('title', 'Tambah Produk - Toko Kelontong')
@section('page_title', 'Tambah Produk Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Informasi Produk</h2>
                <a href="{{ route('products.index') }}" class="btn btn-soft btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="panel-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="kode_produk" class="form-label fw-medium">Kode Produk</label>
                            <input type="text" class="form-control font-mono" id="kode_produk" name="kode_produk" placeholder="KLT-006" maxlength="20">
                        </div>
                        <div class="col-md-4">
                            <label for="kategori" class="form-label fw-medium">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="supplier_id" class="form-label fw-medium">Supplier (Opsional)</label>
                            <select class="form-select" id="supplier_id" name="supplier_id">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-medium">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" placeholder="Contoh: Gula Pasir Gulaku 1kg" maxlength="100">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-medium">Harga Jual (Rp)</label>
                            <input type="number" class="form-control tabular" id="harga" name="harga" placeholder="17500" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="harga_beli" class="form-label fw-medium">Harga Beli / Modal (Rp)</label>
                            <input type="number" class="form-control tabular" id="harga_beli" name="harga_beli" value="0" min="0">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="stok" class="form-label fw-medium">Stok Awal</label>
                            <input type="number" class="form-control tabular" id="stok" name="stok" value="0" min="0">
                        </div>
                        <div class="col-md-4">
                            <label for="stok_minimal" class="form-label fw-medium">Batas Stok Minimal</label>
                            <input type="number" class="form-control tabular" id="stok_minimal" name="stok_minimal" value="5" min="0">
                        </div>
                        <div class="col-md-4">
                            <label for="satuan" class="form-label fw-medium">Satuan</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" value="pcs" maxlength="20" placeholder="pcs / kg / botol">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-medium">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Catatan atau keterangan produk..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-soft">Batal</a>
                        <button type="submit" class="btn btn-accent px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

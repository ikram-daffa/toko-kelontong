@extends('layouts.app')

@section('title', 'Daftar Produk - Toko Kelontong')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="panel p-3 mb-4">
    <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Cari Produk</label>
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama, kode SKU, atau deskripsi...">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" {{ request('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" style="font-size: 0.82rem;">Status Stok</label>
            <select name="stock_status" class="form-select">
                <option value="">Semua Status</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Stok Habis</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-fill">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="h6 mb-0 fw-bold">Daftar Produk Toko Kelontong</h2>
            <small class="text-muted">Menampilkan {{ $products->count() }} produk</small>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="12%">Kode Produk</th>
                    <th>Nama Produk</th>
                    <th width="12%">Kategori</th>
                    <th class="text-end" width="14%">Harga</th>
                    <th class="text-center" width="11%">Stok</th>
                    <th class="text-end" width="22%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $index => $product)
                    <tr>
                        <td class="text-center tabular text-muted">{{ $index + 1 }}</td>
                        <td>
                            <span class="font-mono fw-semibold" style="font-size: 0.84rem;">{{ $product->kode_produk }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $product->nama_produk }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                @if ($product->supplier)
                                    Supplier: {{ $product->supplier->name }}
                                @endif
                                @if ($product->deskripsi)
                                    {{ $product->supplier ? ' · ' : '' }}{{ $product->deskripsi }}
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="status-pill status-neutral">{{ $product->kategori }}</span>
                        </td>
                        <td class="text-end tabular">
                            <div class="fw-bold">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                            @if ($product->harga_beli > 0)
                                <div class="text-muted" style="font-size: 0.75rem;">Modal: Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="text-center tabular">
                            @php
                                $minStock = $product->stok_minimal ?? 5;
                                $stockClass = $product->stok <= 0 ? 'status-danger' : ($product->stok <= $minStock ? 'status-warn' : 'status-ok');
                            @endphp
                            <span class="status-pill {{ $stockClass }}">
                                {{ $product->stok }} {{ $product->satuan ?? 'pcs' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-soft btn-sm"
                                        onclick="showQrModal({{ Js::from($product->kode_produk) }}, {{ Js::from($product->nama_produk) }}, {{ (int) $product->harga }})"
                                        title="Lihat / Cetak QR Code">
                                    <i class="bi bi-qr-code"></i> QR
                                </button>
                                <button type="button" class="btn btn-soft btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#restockModal{{ $product->id }}"
                                        title="Penyesuaian Stok">
                                    <i class="bi bi-plus-slash-minus"></i> Stok
                                </button>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-soft btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->nama_produk }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>

                            <!-- Modal Penyesuaian Stok -->
                            <div class="modal fade text-start" id="restockModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('products.adjust-stock', $product) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h3 class="h6 modal-title fw-bold">Atur Stok: {{ $product->nama_produk }}</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-2 text-muted" style="font-size: 0.82rem;">
                                                    Stok saat ini: <strong class="tabular">{{ $product->stok }} {{ $product->satuan ?? 'pcs' }}</strong>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-medium" style="font-size: 0.82rem;">Jenis Mutasi</label>
                                                    <select name="type" class="form-select form-select-sm">
                                                        <option value="in">Stok Masuk (+)</option>
                                                        <option value="out">Stok Keluar (-)</option>
                                                        <option value="adjustment">Set Stok Akhir (=)</option>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-medium" style="font-size: 0.82rem;">Jumlah</label>
                                                    <input type="number" name="quantity" class="form-control form-control-sm tabular" min="1" value="10" required>
                                                </div>
                                                <div>
                                                    <label class="form-label fw-medium" style="font-size: 0.82rem;">Catatan</label>
                                                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Restock supplier">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-soft btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-accent btn-sm">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Belum ada data produk
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Label QR Code Produk -->
<div class="modal fade" id="qrLabelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="h6 modal-title fw-bold">Label QR Produk</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeBox" class="d-inline-block p-3 bg-white border rounded mb-2"></div>
                <div class="fw-bold" id="qrProductName"></div>
                <div class="font-mono text-muted" id="qrProductCode" style="font-size: 0.85rem;"></div>
                <div class="fw-semibold tabular mt-1" id="qrProductPrice" style="color: var(--accent);"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-accent btn-sm" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Label
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    let qrLabelModalInstance = null;
    function showQrModal(code, name, price) {
        if (!qrLabelModalInstance) {
            qrLabelModalInstance = new bootstrap.Modal(document.getElementById('qrLabelModal'));
        }
        const box = document.getElementById('qrCodeBox');
        box.innerHTML = '';
        new QRCode(box, {
            text: code,
            width: 160,
            height: 160,
            colorDark: '#132A1E',
            colorLight: '#ffffff',
        });
        document.getElementById('qrProductName').textContent = name;
        document.getElementById('qrProductCode').textContent = code;
        document.getElementById('qrProductPrice').textContent = 'Rp ' + Number(price || 0).toLocaleString('id-ID');
        qrLabelModalInstance.show();
    }
</script>
@endpush

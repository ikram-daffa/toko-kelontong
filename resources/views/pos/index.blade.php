@extends('layouts.app')

@section('title', 'Kasir (POS) - Toko Kelontong')
@section('page_title', 'Kasir / Point of Sale')

@section('content')
<div class="row g-4">
    <!-- Katalog Produk -->
    <div class="col-lg-7">
        <div class="panel p-3 mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="posSearch" class="form-control border-start-0" placeholder="Cari nama barang atau SKU...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="posCategory" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex justify-content-md-end">
                    <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="qrModeToggle">
                        <label class="form-check-label fw-medium" for="qrModeToggle" style="font-size: 0.84rem; cursor: pointer;">
                            Mode Scan QR
                        </label>
                    </div>
                </div>
            </div>

            <!-- Bar Scanner QR / Barcode (Muncul saat Mode Scan QR aktif) -->
            <div id="qrScannerBar" class="mt-3 pt-3 border-top d-none">
                <div class="row g-2 align-items-center">
                    <div class="col-sm-8">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-upc-scan text-success"></i></span>
                            <input type="text" id="barcodeInput" class="form-control font-mono" placeholder="Scan QR/Barcode atau ketik kode lalu Enter (contoh: KLT-001)">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-accent w-100" onclick="openCameraScanner()">
                            <i class="bi bi-qr-code-scan me-1"></i> Scan Kamera
                        </button>
                    </div>
                </div>
                <div id="scanFeedback" class="mt-2 small d-none"></div>
            </div>
        </div>

        <div class="row g-3" id="posProductGrid">
            @foreach ($products as $p)
                <div class="col-sm-6 col-md-4 pos-item"
                     data-name="{{ strtolower($p->nama_produk . ' ' . $p->kode_produk) }}"
                     data-category="{{ $p->kategori }}">
                    <button type="button"
                            class="panel p-3 w-100 text-start h-100 d-flex flex-column justify-content-between border {{ $p->stok <= 0 ? 'opacity-50' : '' }}"
                            style="cursor: {{ $p->stok > 0 ? 'pointer' : 'not-allowed' }}; transition: border-color 150ms ease-out, box-shadow 150ms ease-out;"
                            {{ $p->stok <= 0 ? 'disabled' : '' }}
                            onclick="addToCart({{ $p->id }}, {{ Js::from($p->nama_produk) }}, {{ Js::from($p->kode_produk) }}, {{ (int) $p->harga }}, {{ (int) $p->stok }}, {{ Js::from($p->satuan ?? 'pcs') }})">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                                <span class="font-mono text-muted" style="font-size: 0.72rem;">{{ $p->kode_produk }}</span>
                                <span class="status-pill {{ $p->stok <= 0 ? 'status-danger' : ($p->stok <= ($p->stok_minimal ?? 5) ? 'status-warn' : 'status-ok') }}" style="font-size: 0.7rem;">
                                    Stok: {{ $p->stok }}
                                </span>
                            </div>
                            <div class="fw-semibold mb-1" style="font-size: 0.92rem; line-height: 1.35;">{{ $p->nama_produk }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $p->kategori }}</div>
                        </div>
                        <div class="pt-3 mt-2 border-top d-flex justify-content-between align-items-center w-100">
                            <span class="fw-bold tabular" style="color: var(--accent);">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                            <span class="text-secondary" style="font-size: 0.75rem;">/{{ $p->satuan ?? 'pcs' }}</span>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Keranjang & Pembayaran -->
    <div class="col-lg-5">
        <div class="panel sticky-top" style="top: 84px;">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold">Keranjang Belanja</h2>
                <button type="button" class="btn btn-soft btn-sm" onclick="clearCart()">Kosongkan</button>
            </div>

            <form action="{{ route('pos.store') }}" method="POST" id="posForm">
                @csrf
                <div class="panel-body">
                    <div id="cartContainer" class="mb-3" style="max-height: 290px; overflow-y: auto;">
                        <div class="text-center py-4 text-muted" id="emptyCartMsg">
                            Klik produk di sebelah kiri untuk menambahkan ke keranjang.
                        </div>
                    </div>

                    <div id="hiddenCartInputs"></div>

                    <div class="border-top pt-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary">Total Item</span>
                            <span class="fw-semibold tabular" id="summaryQty">0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Bayar</span>
                            <span class="fs-4 fw-bold tabular" style="color: var(--accent);" id="summaryTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-medium" style="font-size: 0.85rem;">Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control" value="Pelanggan Umum" placeholder="Nama pelanggan">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium" style="font-size: 0.85rem;">Metode Bayar</label>
                            <select name="payment_method" class="form-select">
                                <option value="Tunai">Tunai</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer">Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-medium" style="font-size: 0.85rem;">Jumlah Dibayar (Rp)</label>
                        <input type="number" name="paid_amount" id="paidAmount" class="form-control tabular fw-semibold" min="0" value="0" required>
                    </div>

                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <button type="button" class="btn btn-soft btn-sm" onclick="setExactCash()">Uang Pas</button>
                        <button type="button" class="btn btn-soft btn-sm" onclick="addCash(10000)">+10rb</button>
                        <button type="button" class="btn btn-soft btn-sm" onclick="addCash(50000)">+50rb</button>
                        <button type="button" class="btn btn-soft btn-sm" onclick="addCash(100000)">+100rb</button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-2 rounded mb-3" style="background-color: var(--bg-canvas);">
                        <span class="text-secondary fw-medium" style="font-size: 0.9rem;">Kembalian</span>
                        <span class="fw-bold tabular" id="changeDisplay">Rp 0</span>
                    </div>

                    <button type="submit" class="btn btn-accent w-100 py-2" id="checkoutBtn" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Proses &amp; Cetak Struk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Scanner Kamera QR -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="h6 modal-title fw-bold">Scan QR Code Produk</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrReader" style="width: 100%;"></div>
                <div class="text-muted mt-2" style="font-size: 0.82rem;">Arahkan kamera ke QR Code kode produk (contoh: <code>KLT-001</code>).</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const posProducts = @json($products);
    const cart = [];
    const QR_MODE_KEY = 'toko_kelontong_qr_mode';
    let html5QrScanner = null;
    let cameraModalInstance = null;

    // Mode Scan QR Toggle
    const qrToggle = document.getElementById('qrModeToggle');
    const qrBar = document.getElementById('qrScannerBar');
    const barcodeInput = document.getElementById('barcodeInput');

    function applyQrMode(enabled) {
        qrToggle.checked = enabled;
        localStorage.setItem(QR_MODE_KEY, enabled ? '1' : '0');
        if (enabled) {
            qrBar.classList.remove('d-none');
            setTimeout(() => barcodeInput.focus(), 50);
        } else {
            qrBar.classList.add('d-none');
        }
    }

    qrToggle.addEventListener('change', () => applyQrMode(qrToggle.checked));
    applyQrMode(localStorage.getItem(QR_MODE_KEY) === '1');

    function showScanFeedback(msg, isError = false) {
        const fb = document.getElementById('scanFeedback');
        fb.textContent = msg;
        fb.className = 'mt-2 small ' + (isError ? 'text-danger fw-medium' : 'text-success fw-medium');
        fb.classList.remove('d-none');
    }

    function processScannedCode(rawCode) {
        const code = String(rawCode || '').trim().toLowerCase();
        if (!code) return;
        const found = posProducts.find(p => String(p.kode_produk).toLowerCase() === code);
        if (!found) {
            showScanFeedback(`Kode "${rawCode}" tidak ditemukan di daftar produk.`, true);
            return;
        }
        if (found.stok <= 0) {
            showScanFeedback(`Stok ${found.nama_produk} sedang habis.`, true);
            return;
        }
        addToCart(found.id, found.nama_produk, found.kode_produk, Number(found.harga), Number(found.stok), found.satuan || 'pcs');
        showScanFeedback(`Ditambahkan: ${found.nama_produk} (${found.kode_produk})`, false);
    }

    barcodeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            processScannedCode(barcodeInput.value);
            barcodeInput.value = '';
        }
    });

    function openCameraScanner() {
        if (!cameraModalInstance) {
            cameraModalInstance = new bootstrap.Modal(document.getElementById('cameraModal'));
        }
        cameraModalInstance.show();
    }

    document.getElementById('cameraModal').addEventListener('shown.bs.modal', () => {
        if (typeof Html5Qrcode === 'undefined') return;
        html5QrScanner = new Html5Qrcode('qrReader');
        html5QrScanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            (decodedText) => {
                processScannedCode(decodedText);
                cameraModalInstance.hide();
            }
        ).catch(() => {
            showScanFeedback('Kamera tidak tersedia atau izin ditolak. Gunakan input scanner di atas.', true);
        });
    });

    document.getElementById('cameraModal').addEventListener('hidden.bs.modal', () => {
        if (html5QrScanner) {
            html5QrScanner.stop().catch(() => {}).finally(() => {
                html5QrScanner.clear();
                html5QrScanner = null;
            });
        }
    });

    function formatRp(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function addToCart(id, name, code, price, maxStock, unit) {
        const existing = cart.find(i => i.id === id);
        if (existing) {
            if (existing.qty >= maxStock) {
                alert(`Stok ${name} hanya tersisa ${maxStock} ${unit}.`);
                return;
            }
            existing.qty++;
        } else {
            cart.push({ id, name, code, price, maxStock, unit, qty: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const idx = cart.findIndex(i => i.id === id);
        if (idx === -1) return;
        const next = cart[idx].qty + delta;
        if (next <= 0) {
            cart.splice(idx, 1);
        } else if (next > cart[idx].maxStock) {
            alert(`Maksimal stok tersedia ${cart[idx].maxStock}.`);
            return;
        } else {
            cart[idx].qty = next;
        }
        renderCart();
    }

    function clearCart() {
        cart.length = 0;
        renderCart();
    }

    function getTotal() {
        return cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    }

    function setExactCash() {
        document.getElementById('paidAmount').value = getTotal();
        updateChange();
    }

    function addCash(amount) {
        const input = document.getElementById('paidAmount');
        input.value = Number(input.value || 0) + amount;
        updateChange();
    }

    function updateChange() {
        const total = getTotal();
        const paid = Number(document.getElementById('paidAmount').value || 0);
        const change = paid - total;
        const changeEl = document.getElementById('changeDisplay');
        changeEl.textContent = change >= 0 ? formatRp(change) : 'Kurang ' + formatRp(Math.abs(change));
        changeEl.style.color = change >= 0 ? 'var(--accent)' : 'var(--danger)';
        document.getElementById('checkoutBtn').disabled = cart.length === 0 || paid < total;
    }

    function renderCart() {
        const container = document.getElementById('cartContainer');
        const hidden = document.getElementById('hiddenCartInputs');

        if (cart.length === 0) {
            container.innerHTML = '<div class="text-center py-4 text-muted">Klik produk di sebelah kiri untuk menambahkan ke keranjang.</div>';
            hidden.innerHTML = '';
            document.getElementById('summaryQty').textContent = '0';
            document.getElementById('summaryTotal').textContent = 'Rp 0';
            updateChange();
            return;
        }

        let totalQty = 0;
        let total = 0;
        container.innerHTML = cart.map(item => {
            const sub = item.price * item.qty;
            totalQty += item.qty;
            total += sub;
            return `
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold text-truncate" style="font-size: 0.88rem;">${item.name}</div>
                        <div class="text-muted tabular" style="font-size: 0.78rem;">${formatRp(item.price)} &times; ${item.qty}</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-soft btn-sm px-2 py-0" onclick="updateQty(${item.id}, -1)">-</button>
                        <span class="tabular fw-semibold px-1" style="min-width: 24px; text-align: center;">${item.qty}</span>
                        <button type="button" class="btn btn-soft btn-sm px-2 py-0" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                    <div class="fw-bold tabular text-end flex-shrink-0" style="min-width: 84px; font-size: 0.86rem;">
                        ${formatRp(sub)}
                    </div>
                </div>
            `;
        }).join('');

        hidden.innerHTML = cart.map((item, idx) => `
            <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
            <input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">
        `).join('');

        document.getElementById('summaryQty').textContent = totalQty;
        document.getElementById('summaryTotal').textContent = formatRp(total);
        if (Number(document.getElementById('paidAmount').value || 0) === 0) {
            document.getElementById('paidAmount').value = total;
        }
        updateChange();
    }

    document.getElementById('paidAmount').addEventListener('input', updateChange);

    function filterProducts() {
        const q = document.getElementById('posSearch').value.toLowerCase();
        const cat = document.getElementById('posCategory').value;
        document.querySelectorAll('.pos-item').forEach(el => {
            const matchName = el.dataset.name.includes(q);
            const matchCat = !cat || el.dataset.category === cat;
            el.style.display = (matchName && matchCat) ? '' : 'none';
        });
    }

    document.getElementById('posSearch').addEventListener('input', filterProducts);
    document.getElementById('posCategory').addEventListener('change', filterProducts);
</script>
@endpush

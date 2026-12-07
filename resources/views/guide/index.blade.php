@extends('layouts.app')

@section('title', 'Panduan Penggunaan - Toko Kelontong')
@section('page_title', 'Panduan Penggunaan & Scanner QR')

@section('content')
<div class="row g-4">
    <!-- Alur Penggunaan Aplikasi -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold"><i class="bi bi-journal-text me-2 text-success"></i>Cara Menggunakan Aplikasi</h2>
            </div>
            <div class="panel-body">
                <ol class="ps-3 mb-0 d-flex flex-column gap-3" style="font-size: 0.92rem;">
                    <li>
                        <strong>Login atau Daftar Akun</strong>
                        <div class="text-muted">Masuk menggunakan akun yang sudah terdaftar (atau klik <em>Daftar akun baru</em> di halaman login).</div>
                    </li>
                    <li>
                        <strong>Atur Kategori &amp; Supplier (Opsional)</strong>
                        <div class="text-muted">Buka menu <strong>Kategori</strong> dan <strong>Supplier</strong> untuk mengelompokkan barang dan mencatat pemasok.</div>
                    </li>
                    <li>
                        <strong>Kelola Data Produk &amp; Stok</strong>
                        <div class="text-muted">Di menu <strong>Daftar Produk</strong>, Anda bisa menambah produk baru, mengubah harga beli/jual, mengatur batas stok minimal, dan melakukan penyesuaian stok masuk/keluar lewat tombol <strong>Stok</strong>.</div>
                    </li>
                    <li>
                        <strong>Transaksi di Kasir (POS)</strong>
                        <div class="text-muted">Buka menu <strong>Kasir (POS)</strong>, pilih produk ke keranjang, pilih metode pembayaran (<em>Tunai / QRIS / Transfer</em>), masukkan nominal bayar, lalu klik <strong>Proses &amp; Cetak Struk</strong>. Stok otomatis berkurang dan tercatat di <strong>Mutasi Stok</strong>.</div>
                    </li>
                    <li>
                        <strong>Cek Laporan &amp; Export CSV</strong>
                        <div class="text-muted">Buka <strong>Riwayat Transaksi</strong> untuk mencari invoice, mencetak ulang struk, atau mengunduh laporan penjualan dalam format CSV.</div>
                    </li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Panduan Alat Scanner QR / Barcode -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <h2 class="h6 mb-0 fw-bold"><i class="bi bi-upc-scan me-2 text-success"></i>Cara Pakai QR / Barcode dengan Alat Scanner</h2>
            </div>
            <div class="panel-body">
                <ol class="ps-3 mb-3 d-flex flex-column gap-3" style="font-size: 0.92rem;">
                    <li>
                        <strong>Cetak Label QR Produk</strong>
                        <div class="text-muted">Buka menu <strong>Daftar Produk</strong> &rarr; klik tombol <strong>QR</strong> pada produk yang diinginkan &rarr; klik <strong>Cetak Label</strong> dan tempelkan pada kemasan atau rak barang.</div>
                    </li>
                    <li>
                        <strong>Hubungkan Alat Scanner ke PC / Laptop</strong>
                        <div class="text-muted">Colokkan kabel USB alat scanner (atau sambungkan scanner wireless/Bluetooth). Alat scanner kasir otomatis terbaca sebagai <em>Keyboard (HID)</em> tanpa perlu instalasi driver tambahan.</div>
                    </li>
                    <li>
                        <strong>Nyalakan Sakelar "Mode Scan QR" di Kasir</strong>
                        <div class="text-muted">Buka menu <strong>Kasir (POS)</strong> lalu geser sakelar <strong>Mode Scan QR</strong> menjadi aktif. Kursor otomatis siap di kotak <em>Scan QR/Barcode</em>.</div>
                    </li>
                    <li>
                        <strong>Tembak Barcode / QR Barang</strong>
                        <div class="text-muted">Arahkan scanner ke label QR barang. Alat otomatis mengetik kode produk (contoh: <code>KLT-001</code>) dan menekan <code>Enter</code>, sehingga barang langsung masuk ke keranjang kasir.</div>
                    </li>
                    <li>
                        <strong>Jika Toko Tidak Memakai Alat Scanner</strong>
                        <div class="text-muted">Matikan sakelar <strong>Mode Scan QR</strong> untuk memilih barang dengan klik manual, atau gunakan tombol <strong>Scan Kamera</strong> untuk memindai QR lewat webcam/kamera HP.</div>
                    </li>
                </ol>

                <div class="p-3 rounded border" style="background-color: var(--bg-canvas); font-size: 0.84rem;">
                    <div class="fw-semibold mb-1"><i class="bi bi-lightbulb me-1 text-warning"></i>Tips Pengujian Tanpa Alat Fisik:</div>
                    <div class="text-muted">Nyalakan <strong>Mode Scan QR</strong>, klik kotak input scanner, ketik <code>KLT-001</code> lalu tekan <strong>Enter</strong>. Cara kerjanya sama persis dengan tembakan alat scanner minimarket.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

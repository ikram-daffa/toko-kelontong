@extends('layouts.app')

@section('title', 'Login - Toko Kelontong')

@section('content')
<div class="panel p-4">
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Masuk ke Toko Kelontong</h1>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola kasir, stok barang, dan laporan penjualan.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-medium">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label fw-medium">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2">
            Masuk
        </button>
    </form>

    <div class="text-center mt-3 pt-3 border-top">
        <small class="text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--accent);">Daftar akun baru</a>
        </small>
    </div>
</div>
@endsection

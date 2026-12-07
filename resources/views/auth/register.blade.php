@extends('layouts.app')

@section('title', 'Register - Toko Kelontong')

@section('content')
<div class="panel p-4">
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Buat Akun Toko Kelontong</h1>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Daftarkan akun kasir atau pengelola toko.</p>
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

    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Nama Lengkap</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-medium">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-medium">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2">
            Daftar Sekarang
        </button>
    </form>

    <div class="text-center mt-3 pt-3 border-top">
        <small class="text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--accent);">Masuk di sini</a>
        </small>
    </div>
</div>
@endsection

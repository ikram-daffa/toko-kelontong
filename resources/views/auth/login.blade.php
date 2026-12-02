@extends('layouts.app')

@section('title', 'Login - Toko Kelontong')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white py-3 text-center">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login Toko Kelontong
                </h5>
                <small class="text-muted">Masuk untuk mengelola data produk</small>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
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
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar di sini</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

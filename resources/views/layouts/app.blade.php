<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Kelontong — Sistem Kasir & Inventori')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-canvas: #F6F5F1;
            --bg-surface: #FFFFFF;
            --bg-muted: #EFECE4;
            --bg-sidebar: #132A1E;
            --bg-sidebar-hover: rgba(255, 255, 255, 0.08);
            --bg-sidebar-active: #1F4733;
            --text-primary: #18181B;
            --text-secondary: #52525B;
            --text-muted: #71717A;
            --border-subtle: #E4E2DC;
            --border-strong: #D4D1C7;
            --accent: #166534;
            --accent-hover: #14532D;
            --accent-soft: #ECFDF5;
            --amber: #B45309;
            --amber-soft: #FEF3C7;
            --danger: #B91C1C;
            --danger-soft: #FEE2E2;
            --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            --shadow-sm: 0 1px 2px rgba(24, 24, 27, 0.05);
            --shadow-md: 0 4px 12px rgba(24, 24, 27, 0.06);
        }

        html, body {
            overflow-x: clip;
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            font-family: var(--font-sans);
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background-color: var(--accent);
            color: #FFFFFF;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-canvas);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border-radius: 4px;
        }

        :focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .tabular, .font-mono {
            font-variant-numeric: tabular-nums;
        }
        .font-mono {
            font-family: var(--font-mono);
        }

        /* Shell Layout */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .app-sidebar {
            width: 260px;
            flex-shrink: 0;
            background-color: var(--bg-sidebar);
            color: #E2E8F0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #22C55E;
            color: #052E16;
            display: grid;
            place-items: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .nav-group-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94A3B8;
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.875rem;
            border-radius: 8px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 150ms ease-out, color 150ms ease-out;
        }

        .sidebar-link:hover {
            background-color: var(--bg-sidebar-hover);
            color: #FFFFFF;
        }

        .sidebar-link.active {
            background-color: var(--bg-sidebar-active);
            color: #FFFFFF;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 0.875rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .github-install-box {
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .app-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            height: 64px;
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .app-content {
            padding: 1.5rem;
            flex: 1;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        /* Surface & Component Overrides */
        .panel {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
        }

        .panel-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .panel-body {
            padding: 1.25rem;
        }

        .btn-accent {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #FFFFFF;
            font-weight: 600;
            transition: background-color 150ms ease-out, border-color 150ms ease-out, transform 120ms ease-out;
        }
        .btn-accent:hover, .btn-accent:focus {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #FFFFFF;
        }
        .btn-accent:active {
            transform: translateY(1px);
        }

        .btn-soft {
            background-color: var(--bg-muted);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            font-weight: 500;
            transition: background-color 150ms ease-out, border-color 150ms ease-out;
        }
        .btn-soft:hover {
            background-color: var(--border-subtle);
            color: var(--text-primary);
        }

        .table-clean thead th {
            background-color: var(--bg-canvas);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.82rem;
            border-bottom: 1px solid var(--border-strong);
            padding: 0.75rem 1rem;
        }
        .table-clean tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            vertical-align: middle;
        }
        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }
        .table-clean tbody tr:hover {
            background-color: #FAF9F6;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-ok { background-color: var(--accent-soft); color: var(--accent); }
        .status-warn { background-color: var(--amber-soft); color: var(--amber); }
        .status-danger { background-color: var(--danger-soft); color: var(--danger); }
        .status-neutral { background-color: var(--bg-muted); color: var(--text-secondary); }

        .form-control, .form-select {
            border-color: var(--border-strong);
            border-radius: 8px;
            padding: 0.55rem 0.8rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.14);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
    <div class="app-shell">
        <!-- Desktop Sidebar -->
        <aside class="app-sidebar d-none d-lg-flex">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <div class="brand-mark"><i class="bi bi-shop"></i></div>
                <div>
                    <div class="fw-bold lh-sm">Toko Kelontong</div>
                    <small class="text-white-50" style="font-size: 0.75rem;">Kasir &amp; Inventori</small>
                </div>
            </a>

            <nav class="sidebar-nav" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="{{ route('pos.index') }}" class="sidebar-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                    <i class="bi bi-upc-scan"></i> Kasir (POS)
                </a>

                <div class="nav-group-title">Inventori &amp; Data</div>
                <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Daftar Produk
                </a>
                <a href="{{ route('stock-movements.index') }}" class="sidebar-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Mutasi Stok
                </a>
                <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Supplier
                </a>

                <div class="nav-group-title">Laporan</div>
                <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Riwayat Transaksi
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="github-install-box">
                    <div class="d-flex align-items-center gap-2 text-white fw-semibold" style="font-size: 0.82rem;">
                        <i class="bi bi-github"></i> Source Code &amp; Install
                    </div>
                    <p class="text-white-50 mb-2 mt-1" style="font-size: 0.75rem; line-height: 1.35;">
                        Mau pasang di PC lain? Unduh proyek lengkap + SQL di GitHub.
                    </p>
                    <div class="d-flex gap-1">
                        <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light flex-fill" style="font-size: 0.75rem;">
                            Repo
                        </a>
                        <a href="https://github.com/ikram-daffa/toko-kelontong/archive/refs/heads/main.zip" class="btn btn-sm btn-success flex-fill" style="font-size: 0.75rem;">
                            Download ZIP
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 px-1">
                    <div class="text-truncate">
                        <div class="text-white fw-semibold text-truncate" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                        <div class="text-white-50 text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background-color: var(--bg-sidebar) !important; width: 270px;">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <div class="d-flex align-items-center gap-2">
                    <div class="brand-mark"><i class="bi bi-shop"></i></div>
                    <span class="fw-bold text-white">Toko Kelontong</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                <nav class="d-flex flex-column gap-1 flex-grow-1">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                    <a href="{{ route('pos.index') }}" class="sidebar-link {{ request()->routeIs('pos.*') ? 'active' : '' }}"><i class="bi bi-upc-scan"></i> Kasir (POS)</a>
                    <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Daftar Produk</a>
                    <a href="{{ route('stock-movements.index') }}" class="sidebar-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Mutasi Stok</a>
                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a>
                    <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Supplier</a>
                    <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Riwayat Transaksi</a>
                </nav>
                <div class="pt-3 border-top border-secondary border-opacity-25">
                    <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light w-100 mb-2">
                        <i class="bi bi-github me-1"></i> Install via GitHub
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout ({{ Auth::user()->name }})
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Column -->
        <div class="app-main">
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-soft btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-bold">@yield('page_title', 'Toko Kelontong')</h1>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="btn btn-soft btn-sm d-none sm:inline-flex d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-github"></i>
                        <span class="d-none d-md-inline">GitHub</span>
                    </a>
                    <a href="{{ route('pos.index') }}" class="btn btn-accent btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-cart-plus"></i>
                        <span>Buka Kasir</span>
                    </a>
                </div>
            </header>

            <main class="app-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 py-3 border-top bg-white text-muted d-flex flex-wrap justify-content-between align-items-center gap-2" style="font-size: 0.82rem;">
                <span>&copy; 2026 <strong>Toko Kelontong</strong> &mdash; Sistem Manajemen Ritel &amp; Kasir</span>
                <div class="d-flex align-items-center gap-3">
                    <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="text-decoration-none text-secondary">
                        <i class="bi bi-github me-1"></i>GitHub Repository
                    </a>
                    <a href="https://github.com/ikram-daffa/toko-kelontong/archive/refs/heads/main.zip" class="text-decoration-none text-success fw-semibold">
                        <i class="bi bi-download me-1"></i>Download Source Code
                    </a>
                </div>
            </footer>
        </div>
    </div>
@else
    <div class="min-vh-100 d-flex flex-column justify-content-between">
        <header class="py-3 px-4 border-bottom bg-white d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}" class="text-decoration-none text-dark d-flex align-items-center gap-2 fw-bold">
                <span class="brand-mark" style="width: 32px; height: 32px; font-size: 1rem;"><i class="bi bi-shop"></i></span>
                <span>Toko Kelontong</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                    <i class="bi bi-github me-1"></i>GitHub
                </a>
                <a href="https://github.com/ikram-daffa/toko-kelontong/archive/refs/heads/main.zip" class="btn btn-accent btn-sm">
                    <i class="bi bi-download me-1"></i>Download ZIP
                </a>
            </div>
        </header>

        <main class="container py-5 flex-grow-1 d-flex align-items-center justify-content-center">
            <div class="w-100" style="max-width: 440px;">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>

        <footer class="py-3 text-center text-muted border-top bg-white" style="font-size: 0.82rem;">
            &copy; 2026 <strong>Toko Kelontong</strong> &mdash;
            <a href="https://github.com/ikram-daffa/toko-kelontong" target="_blank" rel="noopener" class="text-success text-decoration-none">Install dari GitHub</a>
        </footer>
    </div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

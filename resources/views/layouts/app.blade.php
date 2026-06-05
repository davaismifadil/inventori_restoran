<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventori') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 270px; }
        body { background: #f5f7fb; }
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #18202f;
            z-index: 1040;
            transition: transform .2s ease;
        }
        .sidebar .nav-link { color: #d7dfef; border-radius: .5rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2f6fed; color: #fff; }
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(10, 16, 28, .45);
            z-index: 1030;
            display: none;
        }
        .content {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            transition: margin-left .2s ease;
        }
        body.sidebar-collapsed .sidebar { transform: translateX(calc(var(--sidebar-width) * -1)); }
        body.sidebar-collapsed .content { margin-left: 0; }
        .table td, .table th { vertical-align: middle; }
        @media (max-width: 767.98px) {
            .sidebar { transform: translateX(calc(var(--sidebar-width) * -1)); }
            .content { margin-left: 0; }
            body.sidebar-open .sidebar { transform: translateX(0); }
            body.sidebar-open .sidebar-backdrop { display: block; }
        }
        @media print { .no-print, .sidebar, .sidebar-backdrop { display: none !important; } .content { width: 100% !important; margin-left: 0 !important; } body { background: #fff; } }
    </style>
</head>
<body>
@auth
    <div class="sidebar-backdrop no-print" data-sidebar-close></div>
    <aside class="sidebar p-3 no-print" id="adminSidebar">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="text-white fw-bold">Stok Harian Restoran</div>
            <button type="button" class="btn btn-sm btn-outline-light" data-sidebar-toggle aria-label="Tutup sidebar">×</button>
        </div>
        <nav class="nav flex-column gap-1">
            @php
                $menus = [
                    ['Dashboard', 'dashboard', 'dashboard'],
                    ['Data Kategori', 'kategori.index', 'kategori*'],
                    ['Data Barang', 'barang.index', 'barang*'],
                    ['Input Stok Hari Ini', 'stok-harian.input', 'stok-harian.input'],
                    ['Riwayat Stok Harian', 'stok-harian.riwayat', 'stok-harian.riwayat'],
                    ['Laporan Stok', 'laporan.stok', 'laporan*'],
                ];
            @endphp
            @foreach ($menus as [$label, $route, $pattern])
                <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="btn btn-outline-light w-100">Logout</button>
            </form>
        </nav>
    </aside>
@endauth

<main class="@auth content @else col-12 @endauth p-0">
    @auth
        <nav class="navbar navbar-expand bg-white border-bottom px-3 px-md-4 no-print">
            <button type="button" class="btn btn-outline-primary me-3" data-sidebar-toggle aria-label="Buka atau tutup sidebar">☰</button>
            <span class="navbar-brand mb-0 h1 text-wrap">@yield('title', 'Dashboard')</span>
            <span class="ms-auto text-muted small d-none d-sm-inline">{{ auth()->user()->name }}</span>
        </nav>
    @endauth
    <div class="p-3 p-md-4">
        @if (session('success'))
            <div class="alert alert-success no-print">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger no-print">
                <strong>Periksa kembali input.</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const isMobile = () => window.matchMedia('(max-width: 767.98px)').matches;
    const saved = localStorage.getItem('sidebar-collapsed');

    if (!isMobile() && saved === '1') {
        body.classList.add('sidebar-collapsed');
    }

    function closeMobileSidebar() {
        body.classList.remove('sidebar-open');
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (isMobile()) {
                body.classList.toggle('sidebar-open');
                return;
            }

            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', body.classList.contains('sidebar-collapsed') ? '1' : '0');
        });
    });

    document.querySelectorAll('[data-sidebar-close], .sidebar .nav-link').forEach(function (element) {
        element.addEventListener('click', closeMobileSidebar);
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            closeMobileSidebar();
        }
    });
});
</script>
@endauth
</body>
</html>

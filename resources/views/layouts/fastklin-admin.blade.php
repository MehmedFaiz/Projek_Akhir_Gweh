<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · FastKlin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tema sama dengan layouts/fastklin-orders.blade.php --}}
    <style>
        body { background: #f5f8fc; color: #183153; }
        .navbar, .panel { background: #fff; }
        .panel { border: 1px solid #e5ebf3; border-radius: 16px; box-shadow: 0 8px 28px #17365d0a; }
        .brand { font-weight: 800; color: #1769e0; }
        .page { max-width: 1280px; margin: 36px auto; padding: 0 16px; }
        .btn-primary { background: #1769e0; border-color: #1769e0; }
        .form-control, .form-select { border-radius: 9px; padding: .7rem; }
        .form-control-sm, .form-select-sm { padding: .3rem .6rem; }
        .muted { color: #718096; }
        .admin-nav a { color: #183153; text-decoration: none; padding: 6px 2px; }
        .admin-nav a.active { color: #1769e0; font-weight: 700; border-bottom: 2px solid #1769e0; }
        .status { display: inline-block; padding: 6px 10px; border-radius: 30px; font-size: 12px; font-weight: 700; white-space: nowrap; background: #eaf1ff; color: #1756a5; }
        .status-pending { background: #fff4e0; color: #9a5b00; }
        .status-processing { background: #eaf1ff; color: #1756a5; }
        .status-ready { background: #e6f7ef; color: #127a4b; }
        .status-completed { background: #eef0f3; color: #4a5568; }
        .status-cancelled { background: #fdecec; color: #b42318; }
        .table > :not(caption) > * > * { padding: .8rem .6rem; }
    </style>
</head>
<body>
<nav class="navbar border-bottom">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('admin.dashboard') }}">FastKlin <span class="badge text-bg-primary align-middle fs-6">Admin</span></a>
        <div class="d-flex gap-3 align-items-center admin-nav flex-wrap">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])>Kelola Pesanan</a>
            <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>Kelola Layanan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-primary">Keluar</button>
            </form>
        </div>
    </div>
</nav>

@if (session('success'))
    <div class="container mt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="container mt-3"><div class="alert alert-danger mb-0">{{ session('error') }}</div></div>
@endif

<main class="page">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

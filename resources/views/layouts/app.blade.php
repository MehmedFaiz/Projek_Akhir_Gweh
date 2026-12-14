<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FastKlin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tema disamakan dengan layouts/fastklin-orders.blade.php --}}
    <style>
        body { background: #f5f8fc; color: #183153; }
        .brand { font-weight: 800; color: #1769e0; text-decoration: none; }
        .card { border: 1px solid #e5ebf3; border-radius: 16px; box-shadow: 0 8px 28px #17365d0a; }
        .btn-primary { background: #1769e0; border-color: #1769e0; }
        .form-control, .form-select { border-radius: 9px; padding: .7rem; }
        .muted { color: #718096; }
        a { color: #1769e0; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="text-center mb-4">
            <a href="{{ url('/') }}" class="brand fs-3">FastKlin</a>
        </div>
        @yield('content')
    </div>
</body>
</html>

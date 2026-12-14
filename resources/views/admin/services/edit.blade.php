@extends('layouts.fastklin-admin')
@section('title', 'Ubah Layanan')
@section('content')
<a href="{{ route('admin.services.index') }}" class="text-decoration-none">← Kembali ke daftar layanan</a>
<h1 class="fw-bold mt-3 mb-1">Ubah Layanan</h1>
<p class="muted mb-4">Perubahan harga hanya berlaku untuk pesanan baru. Pesanan lama tetap memakai harga saat dipesan.</p>

<div class="panel p-4 p-md-5" style="max-width: 720px">
    <form method="POST" action="{{ route('admin.services.update', $service) }}">
        @method('PUT')
        @include('admin.services._form')
    </form>
</div>
@endsection

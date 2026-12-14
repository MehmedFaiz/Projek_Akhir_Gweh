@extends('layouts.fastklin-admin')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="fw-bold mb-1">Dashboard Admin</h1>
<p class="muted mb-4">Halo, {{ auth()->user()->name }}</p>

<div class="row g-4">
    <div class="col-md-6">
        <a href="{{ route('admin.orders.index') }}" class="panel p-4 d-block h-100 text-decoration-none text-reset">
            <h5 class="fw-bold">Kelola Pesanan</h5>
            <p class="muted mb-0">Lihat semua pesanan pelanggan, cari berdasarkan kode atau nama, lalu perbarui status dan berat aktual.</p>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('admin.services.index') }}" class="panel p-4 d-block h-100 text-decoration-none text-reset">
            <h5 class="fw-bold">Kelola Layanan</h5>
            <p class="muted mb-0">Tambah atau ubah layanan laundry dan harganya, serta aktif/nonaktifkan layanan.</p>
        </a>
    </div>
</div>
@endsection

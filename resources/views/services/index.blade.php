@extends('layouts.fastklin-orders')
@section('title', 'Informasi Layanan')
@section('content')
<div class="mb-4">
    <h1 class="fw-bold mb-1">Informasi Layanan Laundry</h1>
    <p class="muted mb-0">Pilih layanan yang sesuai kebutuhan Anda. Harga dihitung per kilogram.</p>
</div>

<div class="row g-4 mb-5">
    @forelse ($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="panel p-4 h-100 d-flex flex-column">
                <h5 class="fw-bold">{{ $service->name }}</h5>
                <p class="muted flex-grow-1">{{ $service->description ?: 'Tidak ada deskripsi.' }}</p>
                <div class="fs-4 fw-bold text-primary">Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}<span class="fs-6 muted">/kg</span></div>
                <div class="muted small mb-3">Estimasi selesai {{ $service->estimated_days }} hari</div>
                <a href="{{ route('orders.create', ['layanan' => $service->id]) }}" class="btn btn-primary">Pesan layanan ini</a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel p-4 text-center muted">Belum ada layanan yang tersedia saat ini.</div>
        </div>
    @endforelse
</div>

<div class="panel p-4">
    <h5 class="fw-bold mb-3">Cara Kerja</h5>
    <div class="row g-3">
        <div class="col-md-3"><b>1. Pilih layanan</b><p class="muted small mb-0">Tentukan jenis layanan dan isi data penjemputan.</p></div>
        <div class="col-md-3"><b>2. Pesanan dibuat</b><p class="muted small mb-0">Anda mendapat kode pesanan untuk dilacak.</p></div>
        <div class="col-md-3"><b>3. Cucian diproses</b><p class="muted small mb-0">Status pesanan diperbarui oleh admin.</p></div>
        <div class="col-md-3"><b>4. Siap diambil</b><p class="muted small mb-0">Ambil cucian atau tunggu pengantaran.</p></div>
    </div>
    <p class="muted small mt-3 mb-0">Harga akhir dapat berubah setelah penimbangan.</p>
</div>
@endsection

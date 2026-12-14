@extends('layouts.fastklin-orders')
@section('title', 'Dashboard')
@section('content')
@php
    $badge = ['pending' => 'warning', 'processing' => 'primary', 'ready' => 'info', 'completed' => 'success', 'cancelled' => 'secondary'];
@endphp

<div class="mb-4">
    <h1 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h1>
    <p class="muted mb-0">Selamat datang di FastKlin. Pantau pesanan laundry Anda dari sini.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="panel p-3 h-100">
            <div class="muted small">Total Pesanan</div>
            <div class="fs-3 fw-bold">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="panel p-3 h-100">
            <div class="muted small">Pesanan Aktif</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['aktif'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="panel p-3 h-100">
            <div class="muted small">Pesanan Selesai</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['selesai'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="panel p-3 h-100">
            <div class="muted small">Total Pengeluaran</div>
            <div class="fs-5 fw-bold">Rp{{ number_format($stats['pengeluaran'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('orders.create') }}" class="btn btn-primary">Pesan Laundry</a>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">Riwayat Pesanan</a>
    <a href="{{ route('services.index') }}" class="btn btn-outline-primary">Info Layanan</a>
    <a href="{{ route('profile.show') }}" class="btn btn-outline-primary">Profil Saya</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <a href="{{ route('orders.index') }}" class="small">Lihat semua</a>
            </div>

            @forelse ($recentOrders as $order)
                <a href="{{ route('orders.show', $order) }}" class="d-flex justify-content-between align-items-center text-decoration-none text-reset border-top py-3">
                    <div>
                        <div class="fw-semibold">{{ $order->order_code }}</div>
                        <div class="muted small">{{ $order->service->name ?? '-' }} &bull; {{ $order->weight_kg }} kg &bull; {{ $order->created_at->format('d M Y') }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge text-bg-{{ $badge[$order->status] ?? 'secondary' }}">{{ $order->status_label }}</span>
                        <div class="small fw-semibold mt-1">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                    </div>
                </a>
            @empty
                <div class="text-center muted py-4">
                    Belum ada pesanan.
                    <div class="mt-2"><a href="{{ route('orders.create') }}" class="btn btn-sm btn-primary">Buat pesanan pertama</a></div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Layanan Kami</h5>
                <a href="{{ route('services.index') }}" class="small">Selengkapnya</a>
            </div>

            @forelse ($services as $service)
                <div class="d-flex justify-content-between border-top py-3">
                    <div>
                        <div class="fw-semibold">{{ $service->name }}</div>
                        <div class="muted small">Estimasi {{ $service->estimated_days }} hari</div>
                    </div>
                    <div class="fw-semibold text-primary">Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}/kg</div>
                </div>
            @empty
                <p class="muted mb-0">Belum ada layanan yang tersedia.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

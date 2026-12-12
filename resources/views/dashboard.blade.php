
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2>Dashboard Pelanggan</h2>
            <p>Selamat datang, {{ auth()->user()->name }}!</p>
            <p>Selamat datang di FastKlin. Silakan lakukan pemesanan laundry atau lihat riwayat pesanan Anda.</p>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('orders.create') }}" class="btn btn-primary">
                    Pesan Laundry
                </a>

                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                    Riwayat Pesanan
                </a>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

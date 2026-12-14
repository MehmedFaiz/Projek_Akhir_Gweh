@extends('layouts.fastklin-admin')
@section('title', 'Kelola Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Kelola Layanan</h1>
        <p class="muted mb-0">Layanan aktif tampil di form pemesanan pelanggan. Mengubah harga tidak mengubah pesanan yang sudah ada.</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
</div>

<div class="panel p-3 p-md-4">
    @if ($services->isEmpty())
        <div class="text-center py-5">
            <h5>Belum ada layanan</h5>
            <p class="muted">Tambahkan layanan agar pelanggan bisa memesan.</p>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">Tambah layanan pertama</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="text-end">Harga/kg</th>
                        <th class="text-center">Estimasi</th>
                        <th class="text-center">Dipakai</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr @class(['opacity-75' => ! $service->is_active])>
                            <td>
                                <b>{{ $service->name }}</b>
                                <div class="small muted">{{ $service->description ?: 'Tidak ada deskripsi.' }}</div>
                            </td>
                            <td class="text-end text-nowrap">Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}</td>
                            <td class="text-center text-nowrap">{{ $service->estimated_days }} hari</td>
                            <td class="text-center">{{ $service->orders_count }} pesanan</td>
                            <td>
                                @if ($service->is_active)
                                    <span class="status status-ready">Aktif</span>
                                @else
                                    <span class="status status-completed">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary">{{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    @if ((int) $service->orders_count === 0)
                                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                              onsubmit="return confirm('Hapus layanan ' + @js($service->name) + '?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="small muted mt-3 mb-0">Layanan yang sudah dipakai pesanan tidak bisa dihapus agar riwayat pesanan tetap utuh. Nonaktifkan saja jika tidak dipakai lagi.</p>
    @endif
</div>
@endsection

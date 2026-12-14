@extends('layouts.fastklin-admin')
@section('title', 'Kelola Pesanan')
@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Kelola Pesanan</h1>
        <p class="muted mb-0">Semua pesanan pelanggan. Perbarui status saat cucian diproses.</p>
    </div>
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari kode, nama, atau no. HP" style="min-width: 260px">
        <button class="btn btn-primary">Cari</button>
    </form>
</div>

{{-- Filter status --}}
<div class="d-flex gap-2 flex-wrap mb-3">
    <a href="{{ route('admin.orders.index', array_filter(['q' => $search])) }}"
       class="btn btn-sm {{ $status ? 'btn-outline-secondary' : 'btn-primary' }}">
        Semua <span class="badge text-bg-light ms-1">{{ $counts->sum() }}</span>
    </a>
    @foreach ($statuses as $key => $label)
        <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $search])) }}"
           class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
            {{ $label }} <span class="badge text-bg-light ms-1">{{ $counts[$key] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<div class="panel p-3 p-md-4">
    @if ($orders->isEmpty())
        <div class="text-center py-5">
            <h5>Tidak ada pesanan</h5>
            <p class="muted mb-0">
                @if ($status || $search !== '')
                    Tidak ada pesanan yang cocok dengan filter ini.
                    <a href="{{ route('admin.orders.index') }}">Tampilkan semua</a>
                @else
                    Pesanan pelanggan akan muncul di sini.
                @endif
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th class="text-end">Berat</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th>Ubah status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="text-nowrap"><b>{{ $order->order_code }}</b></td>
                            <td class="text-nowrap">{{ $order->created_at->format('d-m-Y') }}</td>
                            <td>
                                {{ $order->customer_name }}
                                <div class="small muted">{{ $order->customer_phone }}</div>
                            </td>
                            <td>{{ $order->service->name }}</td>
                            <td class="text-end text-nowrap">{{ number_format((float) $order->weight_kg, 1, ',', '.') }} kg</td>
                            <td class="text-end text-nowrap">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="min-width: 190px" aria-label="Status {{ $order->order_code }}">
                                        @foreach ($statuses as $key => $label)
                                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                            </td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection

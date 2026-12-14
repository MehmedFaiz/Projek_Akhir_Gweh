@extends('layouts.fastklin-admin')
@section('title', 'Detail Pesanan '.$order->order_code)
@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-decoration-none">← Kembali ke daftar pesanan</a>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">{{ $order->order_code }}</h1>
        <p class="muted mb-0">Dibuat {{ $order->created_at->format('d M Y H:i') }} · terakhir diubah {{ $order->updated_at->format('d M Y H:i') }}</p>
    </div>
    <span class="status status-{{ $order->status }} fs-6">{{ $order->status_label }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-5 order-lg-2">
        <div class="panel p-4">
            <h5 class="fw-bold">Perbarui pesanan</h5>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-3">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select name="status" id="status" class="form-select">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $order->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="weight">Berat aktual (kg)</label>
                    <input type="number" step="0.1" min="0.1" max="500" name="weight_kg" id="weight" class="form-control"
                           value="{{ old('weight_kg', (float) $order->weight_kg) }}">
                    <small class="muted">Isi setelah cucian ditimbang. Total dihitung ulang dengan tarif Rp{{ number_format($order->price_per_kg, 0, ',', '.') }}/kg.</small>
                    @error('weight_kg')<div><small class="text-danger">{{ $message }}</small></div>@enderror
                </div>

                <div class="p-3 rounded mb-3" style="background:#edf4ff">
                    <div class="d-flex justify-content-between">
                        <span>Total baru</span>
                        <strong id="total">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <button class="btn btn-primary w-100">Simpan perubahan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7 order-lg-1">
        <div class="panel p-4 mb-4">
            <h5 class="fw-bold">Rincian biaya</h5>
            <hr>
            <div class="d-flex justify-content-between py-2"><span>Layanan</span><b>{{ $order->service->name }}</b></div>
            <div class="d-flex justify-content-between py-2"><span>Berat</span><b>{{ number_format((float) $order->weight_kg, 1, ',', '.') }} kg</b></div>
            <div class="d-flex justify-content-between py-2"><span>Harga/kg</span><b>Rp{{ number_format($order->price_per_kg, 0, ',', '.') }}</b></div>
            <hr>
            <div class="d-flex justify-content-between"><b>Total</b><strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong></div>
        </div>

        <div class="panel p-4">
            <h5 class="fw-bold">Data pelanggan &amp; penjemputan</h5>
            <div class="row">
                <div class="col-sm-6">
                    <p class="mb-1 mt-3 muted">Nama</p><b>{{ $order->customer_name }}</b>
                </div>
                <div class="col-sm-6">
                    <p class="mb-1 mt-3 muted">Nomor HP</p><b>{{ $order->customer_phone }}</b>
                </div>
                <div class="col-sm-6">
                    <p class="mb-1 mt-3 muted">Akun pemesan</p><b>{{ $order->user?->email ?? '-' }}</b>
                </div>
                <div class="col-sm-6">
                    <p class="mb-1 mt-3 muted">Tanggal penjemputan</p><b>{{ $order->pickup_date?->format('d M Y') ?? 'Belum ditentukan' }}</b>
                </div>
                <div class="col-12">
                    <p class="mb-1 mt-3 muted">Alamat</p><b>{{ $order->pickup_address }}</b>
                </div>
                <div class="col-12">
                    <p class="mb-1 mt-3 muted">Catatan</p>{{ $order->notes ?: 'Tidak ada catatan.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pratinjau total baru saat berat diubah (perhitungan final tetap di server).
    const weight = document.getElementById('weight');
    const total = document.getElementById('total');
    const pricePerKg = {{ (int) $order->price_per_kg }};
    weight.addEventListener('input', () => {
        const kg = Number(weight.value || 0);
        total.textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Math.round(kg * pricePerKg));
    });
</script>
@endpush

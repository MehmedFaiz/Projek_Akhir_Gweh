@extends('layouts.fastklin-orders')
@section('title', 'Profil Saya')
@section('content')
<div class="mb-4">
    <h1 class="fw-bold mb-1">Profil Saya</h1>
    <p class="muted mb-0">Kelola data akun dan password Anda.</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel p-4">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-2 mb-3" style="width:72px;height:72px">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
            <div class="muted small mb-3">{{ $user->email }}</div>
            <div class="small"><span class="muted">Peran:</span> {{ ucfirst($user->role) }}</div>
            <div class="small"><span class="muted">Bergabung:</span> {{ $user->created_at->format('d M Y') }}</div>
            <div class="small"><span class="muted">Total pesanan:</span> {{ $totalPesanan }}</div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel p-4 mb-4">
            <h5 class="fw-bold mb-3">Data Diri</h5>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" class="form-control @error('no_telepon') is-invalid @enderror">
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>

        <div class="panel p-4">
            <h5 class="fw-bold mb-3">Ganti Password</h5>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Password Lama *</label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru * (min. 8 karakter)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-outline-primary">Ganti Password</button>
            </form>
        </div>
    </div>
</div>
@endsection

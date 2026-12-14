{{-- Dipakai oleh create.blade.php dan edit.blade.php --}}
@csrf

<div class="mb-3">
    <label class="form-label" for="name">Nama layanan *</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $service->name) }}" maxlength="100" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea name="description" id="description" rows="3" maxlength="500"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="price_per_kg">Harga per kg (Rp) *</label>
        <input type="number" name="price_per_kg" id="price_per_kg" min="1" step="1"
               class="form-control @error('price_per_kg') is-invalid @enderror"
               value="{{ old('price_per_kg', $service->price_per_kg) }}" required>
        @error('price_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="estimated_days">Estimasi selesai (hari) *</label>
        <input type="number" name="estimated_days" id="estimated_days" min="1" max="30" step="1"
               class="form-control @error('estimated_days') is-invalid @enderror"
               value="{{ old('estimated_days', $service->estimated_days) }}" required>
        @error('estimated_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-check form-switch mt-4">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
           @checked(old('is_active', $service->is_active))>
    <label class="form-check-label" for="is_active">Aktif (tampil di form pemesanan pelanggan)</label>
</div>

<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.services.index') }}" class="btn btn-light">Batal</a>
</div>

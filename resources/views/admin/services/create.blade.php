@extends('layouts.fastklin-admin')
@section('title', 'Tambah Layanan')
@section('content')
<a href="{{ route('admin.services.index') }}" class="text-decoration-none">← Kembali ke daftar layanan</a>
<h1 class="fw-bold mt-3 mb-4">Tambah Layanan</h1>

<div class="panel p-4 p-md-5" style="max-width: 720px">
    <form method="POST" action="{{ route('admin.services.store') }}">
        @include('admin.services._form')
    </form>
</div>
@endsection

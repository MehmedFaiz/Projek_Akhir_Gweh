@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width: 720px;">
    <div class="card-body p-4">
        <h3 class="fw-bold">Dashboard Admin</h3>
        <p class="muted">Halo, {{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>
</div>
@endsection

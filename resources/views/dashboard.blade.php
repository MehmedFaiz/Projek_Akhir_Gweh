@extends('layouts.app')
@section('content')
<h3>Dashboard Admin</h3>
<p>Halo, {{ auth()->user()->name }}</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-outline-danger">Logout</button>
</form>
@endsection
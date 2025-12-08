@extends('layouts.sidebar')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-4">
        <h1>Dashboard Admin</h1>
        <p class="text-muted">Halo, {{ Auth::user()->name }} (role: {{ Auth::user()->role }})</p>
    </div>
@endsection
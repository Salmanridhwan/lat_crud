@extends('layouts.sidebar')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="py-4">
    <h1>Dashboard Dosen</h1>

    @auth
      <p>Halo, {{ Auth::user()->name }} (role: {{ Auth::user()->role }})</p>

      @if(Auth::user()->role === 'dosen')
        <p>Selamat datang di halaman khusus dosen. Di sini Anda bisa melihat informasi dan tugas dosen.</p>
      @endif

      <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" class="btn btn-dark">Logout</button>
      </form>
    @else
      <p>Kamu belum login. <a href="{{ url('/login') }}">Login</a></p>
    @endauth

</div>
@endsection

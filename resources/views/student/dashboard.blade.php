@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="py-4">
    <h1>Dashboard Mahasiswa</h1>

    @auth
      <p>Halo, {{ Auth::user()->name }} (role: {{ Auth::user()->role }})</p>

      @if(Auth::user()->role === 'user' || Auth::user()->role === 'mahasiswa')
        <p>Selamat datang di halaman khusus mahasiswa. Di sini Anda bisa melihat data dan akses yang relevan.</p>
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

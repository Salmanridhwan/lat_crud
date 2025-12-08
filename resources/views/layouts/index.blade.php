@extends('layouts.sidebar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">@yield('page-title')</h1>
    @php
        $user = auth()->user();
        $isDosen = $user && $user->role === 'dosen';
        $isMahasiswa = $user && $user->role === 'mahasiswa';
        // allow dosen to manage 'nilai' only
        $allowCreateForDosen = request()->is('nilai*');
    @endphp
    @if(!$isMahasiswa && (!$isDosen || $allowCreateForDosen))
        <a href="@yield('create-url')" class="btn btn-dark btn-sm">+ Tambah Data</a>
    @endif
</div>

<table class="table table-light table-sm">
    <thead>
        <tr>
            @yield('table-headers')
        </tr>
    </thead>
    <tbody>
        @yield('table-rows')
    </tbody>
</table>
@endsection
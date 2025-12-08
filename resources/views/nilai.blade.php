@extends('layouts.index')

@section('title', 'Data Nilai')
@section('page-title', 'Data Nilai')
@section('create-url', '/input_nilai')

@section('table-headers')
    <th>NIM</th>
    <th>Nama Mahasiswa</th>
    <th>Mata Kuliah</th>
    <th>Nilai</th>
    <th>Berkas</th> 
    @if(auth()->check() && auth()->user()->role !== 'mahasiswa')
        <th width="150">Action</th>
    @endif
@endsection

@section('table-rows')
    @foreach ($nilai as $n)
        <tr>
            <td>{{$n->mahasiswa->NIM}}</td>
            <td>{{$n->mahasiswa->nama}}</td>
            <td>{{$n->mataKuliah->nama_mk}}</td>
            <td>{{$n->nilai}}</td>

            <td>
                @if($n->berkas)
                    <a href="{{ asset('berkas_nilai/' . $n->berkas) }}" target="_blank" class="btn btn-info btn-sm">
                        Lihat PDF
                    </a>
                @else
                    <em>Tidak ada</em>
                @endif
            </td>

            @if(auth()->check() && auth()->user()->role !== 'mahasiswa')
                <td>
                    <a href="/edit_nilai/{{ $n->id_nilai }}" class="btn btn-dark btn-action">Edit</a>
                    <a href="/hapus_nilai/{{ $n->id_nilai }}" class="btn btn-dark btn-action" onclick="return confirm('Are you sure?')">Hapus</a>
                </td>
            @endif
        </tr>
    @endforeach
@endsection
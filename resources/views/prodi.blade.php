@extends('layouts.index')

@section('title', 'Data Program Studi')
@section('page-title', 'Data Program Studi')
@section('create-url', '/input_prodi')

@section('table-headers')
    <th>Kode Prodi</th>
    <th>Nama Prodi</th>
    <th width="150">Action</th>
@endsection

@section('table-rows')
    @foreach ($prodi as $p)
        <tr>
            <td>{{$p->id_prodi}}</td>
            <td>{{$p->nama_prodi}}</td>
            <td>
                <a href="/edit_prodi/{{ $p->id_prodi }}" class="btn btn-dark btn-action">Edit</a>
                <a href="/hapus_prodi/{{ $p->id_prodi }}" class="btn btn-dark btn-action">Hapus</a>
            </td>
        </tr>
    @endforeach
@endsection
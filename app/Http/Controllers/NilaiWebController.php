<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // untuk menggunakan HTTP request

class NilaiWebController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api/nilai';

    // Tampilkan semua data
    public function index()
    {
        $response = Http::get($this->apiUrl);
        $nilai = $response->json();

        return view('nilai_api.index', compact('nilai'));
    }

    // Form tambah data
    public function create()
    {
        // Ambil data mahasiswa dan matakuliah untuk dropdown
        $mahasiswa = Http::get('http://localhost:8000/api/mahasiswa')->json();
        $matakuliah = Http::get('http://localhost:8000/api/matakuliah')->json();
        
        return view('nilai_api.create', compact('mahasiswa', 'matakuliah'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        Http::post($this->apiUrl, [
            'NIM' => $request->NIM,
            'id_mk' => $request->id_mk,
            'nilai' => $request->nilai,
        ]);

        return redirect('/nilai-api')->with('success', 'Data berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $response = Http::get("{$this->apiUrl}/{$id}");
        $nilai = $response->json();

        // Ambil data mahasiswa dan matakuliah untuk dropdown
        $mahasiswa = Http::get('http://localhost:8000/api/mahasiswa')->json();
        $matakuliah = Http::get('http://localhost:8000/api/matakuliah')->json();

        return view('nilai_api.edit', compact('nilai', 'mahasiswa', 'matakuliah'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        Http::put("{$this->apiUrl}/{$id}", [
            'NIM' => $request->NIM,
            'id_mk' => $request->id_mk,
            'nilai' => $request->nilai,
        ]);

        return redirect('/nilai-api')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        Http::delete("{$this->apiUrl}/{$id}");
        return redirect('/nilai-api')->with('success', 'Data berhasil dihapus');
    }
}

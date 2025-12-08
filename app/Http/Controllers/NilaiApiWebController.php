<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * NilaiApiWebController - VERSI API EKSTERNAL
 * 
 * Controller ini menggunakan HTTP Client untuk memanggil API eksternal.
 * Cocok untuk demo ketika API dan Web App berjalan di server terpisah.
 * 
 * CARA PAKAI:
 * 1. Jalankan API Server: php artisan serve --port=8001
 * 2. Jalankan Web Server: php artisan serve --port=8000  
 * 3. Ganti route di web.php untuk menggunakan controller ini
 */
class NilaiApiWebController extends Controller
{
    private $apiUrl = 'http://localhost:8001/api/nilai';
    private $mahasiswaApiUrl = 'http://localhost:8001/api/mahasiswa';
    private $matakuliahApiUrl = 'http://localhost:8001/api/matakuliah';

    // Tampilkan semua data
    public function index()
    {
        try {
            $response = Http::timeout(5)->get($this->apiUrl);
            
            if ($response->successful()) {
                $nilai = $response->json();
            } else {
                $nilai = [];
                session()->flash('error', 'Gagal mengambil data dari API');
            }
        } catch (\Exception $e) {
            $nilai = [];
            session()->flash('error', 'API Server tidak dapat dihubungi. Pastikan API server running di port 8001');
        }

        return view('nilai_api.index', compact('nilai'));
    }

    // Form tambah data
    public function create()
    {
        try {
            $mahasiswa = Http::timeout(5)->get($this->mahasiswaApiUrl)->json();
            $matakuliah = Http::timeout(5)->get($this->matakuliahApiUrl)->json();
        } catch (\Exception $e) {
            return redirect('/nilai-api')->with('error', 'API Server tidak dapat dihubungi');
        }
        
        return view('nilai_api.create', compact('mahasiswa', 'matakuliah'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        try {
            $response = Http::timeout(5)->post($this->apiUrl, [
                'NIM' => $request->NIM,
                'id_mk' => $request->id_mk,
                'nilai' => $request->nilai,
            ]);

            if ($response->successful()) {
                return redirect('/nilai-api')->with('success', 'Data berhasil ditambahkan');
            } else {
                return back()->with('error', 'Gagal menyimpan data');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'API Server tidak dapat dihubungi');
        }
    }

    // Form edit
    public function edit($id)
    {
        try {
            $nilai = Http::timeout(5)->get("{$this->apiUrl}/{$id}")->json();
            $mahasiswa = Http::timeout(5)->get($this->mahasiswaApiUrl)->json();
            $matakuliah = Http::timeout(5)->get($this->matakuliahApiUrl)->json();
        } catch (\Exception $e) {
            return redirect('/nilai-api')->with('error', 'API Server tidak dapat dihubungi');
        }

        return view('nilai_api.edit', compact('nilai', 'mahasiswa', 'matakuliah'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        try {
            $response = Http::timeout(5)->put("{$this->apiUrl}/{$id}", [
                'NIM' => $request->NIM,
                'id_mk' => $request->id_mk,
                'nilai' => $request->nilai,
            ]);

            if ($response->successful()) {
                return redirect('/nilai-api')->with('success', 'Data berhasil diupdate');
            } else {
                return back()->with('error', 'Gagal mengupdate data');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'API Server tidak dapat dihubungi');
        }
    }

    // Hapus data
    public function destroy($id)
    {
        try {
            $response = Http::timeout(5)->delete("{$this->apiUrl}/{$id}");
            
            if ($response->successful()) {
                return redirect('/nilai-api')->with('success', 'Data berhasil dihapus');
            } else {
                return back()->with('error', 'Gagal menghapus data');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'API Server tidak dapat dihubungi');
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class NilaiWebController extends Controller
{
    /**
     * CATATAN PENTING:
     * Controller ini mengakses Model secara langsung karena API dan Web App 
     * berada di server yang sama. Jika API ada di server terpisah, 
     * gunakan Http::get/post/put/delete untuk memanggil API eksternal.
     * 
     * Untuk demo dengan API eksternal, jalankan 2 server terpisah:
     * - Server 1 (API): php artisan serve --port=8001
     * - Server 2 (Web): php artisan serve --port=8000
     * Lalu ubah $apiUrl ke http://localhost:8001/api/nilai
     */

    // Tampilkan semua data
    public function index()
    {
        // Langsung akses model (karena same server)
        $nilai = Nilai::with(['mahasiswa', 'mataKuliah'])->get()->toArray();

        return view('nilai_api.index', compact('nilai'));
    }

    // Form tambah data
    public function create()
    {
        // Ambil data mahasiswa dan matakuliah untuk dropdown
        $mahasiswa = Mahasiswa::all()->toArray();
        $matakuliah = MataKuliah::all()->toArray();
        
        return view('nilai_api.create', compact('mahasiswa', 'matakuliah'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'NIM' => 'required',
            'id_mk' => 'required',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create([
            'NIM' => $request->NIM,
            'id_mk' => $request->id_mk,
            'nilai' => $request->nilai,
            'berkas' => $request->berkas,
        ]);

        return redirect('/nilai-api')->with('success', 'Data berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $nilai = Nilai::with(['mahasiswa', 'mataKuliah'])->findOrFail($id)->toArray();
        
        // Ambil data mahasiswa dan matakuliah untuk dropdown
        $mahasiswa = Mahasiswa::all()->toArray();
        $matakuliah = MataKuliah::all()->toArray();

        return view('nilai_api.edit', compact('nilai', 'mahasiswa', 'matakuliah'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'NIM' => 'required',
            'id_mk' => 'required',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $nilai = Nilai::findOrFail($id);
        $nilai->update([
            'NIM' => $request->NIM,
            'id_mk' => $request->id_mk,
            'nilai' => $request->nilai,
            'berkas' => $request->berkas,
        ]);

        return redirect('/nilai-api')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();
        
        return redirect('/nilai-api')->with('success', 'Data berhasil dihapus');
    }
}

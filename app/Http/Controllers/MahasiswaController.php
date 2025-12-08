<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // untuk delete file
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    function index()
    {
        $user = Auth::user();
        
        // Jika role mahasiswa, hanya tampilkan data milik mahasiswa yang login
        if ($user && $user->role === 'mahasiswa') {
            // Ambil NIM dari email user (atau bisa dari kolom tambahan di tabel users)
            // Asumsi: email mahasiswa mengandung NIM atau ada kolom NIM di tabel users
            // Untuk sementara, kita cari berdasarkan email yang sesuai dengan email di tabel mahasiswa
            $data_mhs = Mahasiswa::where('email', $user->email)->get();
        } else {
            // Admin dan Dosen bisa melihat semua data
            $data_mhs = Mahasiswa::all();
        }
        
        return view('mahasiswa', ['mhs' => $data_mhs]);
    }

    function input()
    {
        $data_prodi = Prodi::all();
        return view('input_mahasiswa', compact('data_prodi'));
    }



    function simpan(Request $x)
    {

        $namaFile = null;

        if ($x->hasFile('foto')) {
            $file = $x->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto'), $namaFile);
        }

        Mahasiswa::create(
            [
                'NIM' => $x->nim,
                'nama' => $x->nama,
                'email' => $x->email,
                'id_prodi' => $x->prodi,
                'foto' => $namaFile
            ]
        );
        return redirect('/mahasiswa');
    }

    function hapus(Request $x, $NIM)
    {
        $data_mhs = Mahasiswa::findOrFail($NIM);

        if ($data_mhs->foto) {
            $path = public_path('foto/' . $data_mhs->foto);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
        $data_mhs->delete();

        return redirect('/mahasiswa');
    }

    function edit($NIM)
    {
        $data_mhs = Mahasiswa::find($NIM);
        $data_prodi = Prodi::all();
        return view('/edit_mahasiswa', compact('data_mhs', 'data_prodi'));
    }

    function update(Request $a, $NIM)
    {
        $mhs = Mahasiswa::findOrFail($NIM);

        // 2. Cek apakah user mengupload file baru
        if ($a->hasFile('foto')) {

            // 3. Hapus file lama jika ada
            if ($mhs->foto) {
                $oldPath = public_path('foto/' . $mhs->foto);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            // 4. Simpan file baru
            $file = $a->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName(); // Ganti $namaFile dengan nama baru
            $file->move(public_path('foto'), $namaFile);
        } else {
            $namaFile = $a->foto;
        }

        // 5. Lakukan update data ke database
        // (Ini adalah bagian yang hilang dari kode Anda)
        $mhs->update([
            'NIM' => $a->nim,
            'nama' => $a->nama,
            'email' => $a->email,
            'id_prodi' => $a->prodi,
            'foto' => $namaFile
        ]);

        // 6. Redirect kembali
        return redirect('/mahasiswa');
    }

}


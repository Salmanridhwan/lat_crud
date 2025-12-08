<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Jika role mahasiswa, hanya tampilkan nilai milik mahasiswa yang login
        if ($user && $user->role === 'mahasiswa') {
            // Cari NIM mahasiswa berdasarkan email user
            $mahasiswa = Mahasiswa::where('email', $user->email)->first();
            
            if ($mahasiswa) {
                $nilai = Nilai::with(['mahasiswa', 'mataKuliah'])
                    ->where('NIM', $mahasiswa->NIM)
                    ->get();
            } else {
                $nilai = collect(); // empty collection jika mahasiswa tidak ditemukan
            }
        } else {
            // Admin dan Dosen bisa melihat semua nilai
            $nilai = Nilai::with(['mahasiswa', 'mataKuliah'])->get();
        }
        
        return view('nilai', ['nilai' => $nilai]);
    }

    public function input()
    {
        $mahasiswa = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('input_nilai', [
            'mahasiswa' => $mahasiswa,
            'matakuliah' => $matakuliah
        ]);
    }

    public function simpan(Request $request)
    {
        $namaFile = null;
        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('berkas_nilai'), $namaFile);
        }

        $nilai = new Nilai();
        $nilai->NIM = $request->NIM;
        $nilai->id_mk = $request->id_mk;
        $nilai->nilai = $request->nilai;
        $nilai->berkas = $namaFile; 
        $nilai->save();

        return redirect('/nilai');
    }

    public function edit($id)
    {
        $nilai = Nilai::find($id);
        $mahasiswa = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('edit_nilai', [
            'nilai' => $nilai,
            'mahasiswa' => $mahasiswa,
            'matakuliah' => $matakuliah
        ]);
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::find($id);
        $namaFile = $nilai->berkas; 

        if ($request->hasFile('berkas')) {
            if ($nilai->berkas) {
                $oldPath = public_path('berkas_nilai/' . $nilai->berkas);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('berkas');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('berkas_nilai'), $namaFile);
        }

        $nilai->NIM = $request->NIM;
        $nilai->id_mk = $request->id_mk;
        $nilai->nilai = $request->nilai;
        $nilai->berkas = $namaFile; 
        $nilai->save();

        return redirect('/nilai');
    }

    public function hapus($id)
    {
        $nilai = Nilai::find($id);

        if ($nilai->berkas) {
            $path = public_path('berkas_nilai/' . $nilai->berkas);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
        
        $nilai->delete();

        return redirect('/nilai');
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    // GET: /api/nilai 
    public function index()
    {
        $data = Nilai::with(['mahasiswa', 'mataKuliah'])->get();
        return response()->json($data);
    }

    // POST: /api/nilai 
    public function store(Request $request)
    {
        $nilai = Nilai::create($request->all());
        return response()->json(
            ['message' => 'Data ditambahkan', 'data' => $nilai],
            201
        );
    }

    // GET: /api/nilai/{id} 
    public function show(string $id)
    {
        $nilai = Nilai::with(['mahasiswa', 'mataKuliah'])->find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($nilai);
    }

    // PUT: /api/nilai/{id} 
    public function update(Request $request, string $id)
    {
        $nilai = Nilai::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $nilai->update($request->all());
        return response()->json(['message' => 'Data diperbarui', 'data' => $nilai]);
    }

    // DELETE: /api/nilai/{id} 
    public function destroy(string $id)
    {
        $nilai = Nilai::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $nilai->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}

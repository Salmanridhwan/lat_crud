<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // GET: /api/mahasiswa 
    public function index()
    {
        $data = Mahasiswa::all();
        return response()->json($data);
    }

    // GET: /api/mahasiswa/{id} 
    public function show($id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return response()->json(['message' => 'Data tdk ditemukan'], 404);
        }
        return response()->json($mhs);
    }

    // POST: /api/mahasiswa 
    public function store(Request $request)
    {
        $mhs = Mahasiswa::create($request->all());
        return response()->json(
            ['message' => 'Data ditambahkan', 'data' => $mhs],
            201
        );
    }

    // PUT: /api/mahasiswa/{id} 
    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return response()->json(['message' => 'Data tdk ditemukan'], 404);
        }

        $mhs->update($request->all());
        return response()->json(['message' => 'Data diperbarui', 'data' => $mhs]);
    }

    // DELETE: /api/mahasiswa/{id} 
    public function destroy($id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return response()->json(['message' => 'Data tdk ditemukan'], 404);
        }

        $mhs->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}

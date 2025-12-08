<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    // GET: /api/matakuliah
    public function index()
    {
        $data = MataKuliah::with('dosen')->get();
        return response()->json($data);
    }

    // GET: /api/matakuliah/{id}
    public function show(string $id)
    {
        $mk = MataKuliah::with('dosen')->find($id);
        if (!$mk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($mk);
    }

    // POST: /api/matakuliah
    public function store(Request $request)
    {
        $mk = MataKuliah::create($request->all());
        return response()->json(
            ['message' => 'Data ditambahkan', 'data' => $mk],
            201
        );
    }

    // PUT: /api/matakuliah/{id}
    public function update(Request $request, string $id)
    {
        $mk = MataKuliah::find($id);
        if (!$mk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $mk->update($request->all());
        return response()->json(['message' => 'Data diperbarui', 'data' => $mk]);
    }

    // DELETE: /api/matakuliah/{id}
    public function destroy(string $id)
    {
        $mk = MataKuliah::find($id);
        if (!$mk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $mk->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}

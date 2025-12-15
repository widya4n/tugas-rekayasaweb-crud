<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index() {
        return response()->json(Kelas::all());
    }

    public function store(Request $request) {
        // VALIDASI: nama_kelas wajib unik di tabel 'kelas'
        $validated = $request->validate([
            'nama_kelas' => 'required|unique:kelas',
            'jurusan'    => 'required',
        ]);

        $kelas = Kelas::create($validated);
        return response()->json(['message' => 'Data Kelas berhasil dibuat', 'data' => $kelas]);
    }

    public function update(Request $request) {
        $id = $request->id;
        $kelas = Kelas::find($id);

        if(!$kelas) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        $kelas->update($request->all());
        
        return response()->json(['message' => 'Data Kelas berhasil diupdate', 'data' => $kelas]);
    }

    public function destroy(Request $request) {
        $id = $request->id;
        $kelas = Kelas::find($id);

        if(!$kelas) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        $kelas->delete();
        return response()->json(['message' => 'Data Kelas berhasil dihapus']);
    }
}

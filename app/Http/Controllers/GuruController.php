<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function index() {
        return response()->json(Guru::all());
    }

    public function store(Request $request) {
        // VALIDASI: NIP wajib ada dan harus unik di tabel 'gurus'
        $validated = $request->validate([
            'nip'       => 'required|unique:gurus', 
            'nama_guru' => 'required',
            'mapel'     => 'required',
        ]);

        $guru = Guru::create($validated);
        return response()->json(['message' => 'Data Guru berhasil dibuat', 'data' => $guru]);
    }

    public function update(Request $request) {
        $id = $request->id;
        $guru = Guru::find($id);

        if(!$guru) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        // Saat update, kita tidak validasi unique NIP agar tidak error 
        // jika user hanya ingin mengedit nama (kecuali kamu pakai logika 'ignore id')
        $guru->update($request->all());
        
        return response()->json(['message' => 'Data Guru berhasil diupdate', 'data' => $guru]);
    }

    public function destroy(Request $request) {
        $id = $request->id;
        $guru = Guru::find($id);

        if(!$guru) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        $guru->delete();
        return response()->json(['message' => 'Data Guru berhasil dihapus']);
    }
}

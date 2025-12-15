<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    //READ: /siswa/read
    public function index(){
        $data = Siswa::all();
        return response()->json($data);
    }

    //CREATE: /siswa/create
    public function store(Request $request){
        $validated = $request->validate([
                'nis' => 'required|unique:siswas',
                'nama_siswa' => 'required',
                'kelas' => 'required',
        ]);

        $siswa = Siswa::create($validated);
        return response()->json(['message' => 'Data berhasil dibuat', 'data' => $siswa]);
    }

    //UPDATE: /siswa/update (ID dikirim via body/form-data)
    public function update(Request $request) {
        $id = $request->id; //Ambil ID dari input
        $siswa = Siswa::find($id);

        if(!$siswa) return response()->json(['message'=> 'Data tidak ditemukan'], 404);

        $siswa->update($request->all());
        return response()->json(['message'=> 'Data berhasil diupdate','data' => $siswa]);
    }

    //DELETE: /siswa/delete (ID dikirim via body/form-data)
    public function destroy(Request $request) {
        $id = $request->id; //Ambil ID dari input
        $siswa = Siswa::find($id);

        if(!$siswa) return response()->json(['message'=> 'Data tidak ditemukan'], 404);
    
        $siswa->delete();
        return response()->json(['message'=> 'Data berhasil dihapus']);
    }
}

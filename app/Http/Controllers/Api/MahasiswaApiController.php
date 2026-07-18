<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaApiController extends Controller
{
    // get api/mahasiswas
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        return MahasiswaResource::collection($mahasiswas);
    }

    // post /api/mahasiswas
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'nim'       => 'required|string|unique:mahasiswas,nim',
            'prodi'     => 'required|string|max:100',
            'angkatan'  => 'required|integer|min:2000|max:2045',
            'ipk'       => 'required|numeric|min:0|max:4',
            'email'     => 'required|email|max:100',
            'github'    => 'required|string|max:100',
            'bio'       => 'required|string|max:500',
        ]);

        $validated['user_id'] = $request->user()->id;
        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa berhasil ditembahkan!',
            'data'    => new MahasiswaResource($mahasiswa),
        ], 201);
    }

    // get /api/mahasiswas/{id}
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return new MahasiswaResource($mahasiswa);
    }

    // put /api/mahasiswas/{id}
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Tidak diizinkan'], 403);
        }

        $mahasiswa->update($request->validate([
            'nama'      => 'required|string|max:100',
            'nim'       => 'required|string|unique:mahasiswas,nim',
            'ipk'       => 'required|numeric|min:0|max:4',
            'email'     => 'required|email|max:100',
            'github'    => 'required|string|max:100',
            'bio'       => 'required|string|max:500',
        ]));

        return new MahasiswaResource($mahasiswa);
    }

    // delete /api/mahasiswas/{id}
    public function destroy(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Tidak diizinkan!'], 403);
        }

        $mahasiswa->delete();
        return response()->json(['message' => 'Data berhasil dihapus!']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'nim'       => 'required|string|unique:mahasiswas,nim',
            'prodi'     => 'required|string|max:100',
            'angkatan'  => 'required|integer|min:2000|max:2045',
            'ipk'       => 'required|numeric|min:0|max:4',
            'email'     => 'nullable|email|max:100',
            'github'    => 'nullable|string|max:100',
            'bio'       => 'nullable|string|max:500',
        ]);

        /** @phpstan-ignore-next-line */
        $validated['user_id'] = auth::id();


        Mahasiswa::create($validated);

        return redirect()->route('mahasiswas.index')
                         ->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->user_id !== auth::id()) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit data ini. Silahkan login dengan akun yang sesuai');
        }
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        if ($mahasiswa->user_id !== auth::id()) {
            abort(403);
        }

        //langsung cek validasi
        $mahasiswa->update($request->validate([
            'nama'       => 'required|string|max:100',
            'nim'      => 'required|string|unique:mahasiswas,nim' . $id,
            'prodi'     => 'required|string|max:100',
            'angkatan'  => 'required|integer|min:2000|max:2045',
            'ipk'       => 'required|numeric|min:0|max:4',
            'email'     => 'nullable|email|max:100',
            'github'    => 'nullable|string|max:100',
            'bio'       => 'nullable|string|max:500',
        ]));

        return redirect()->route('mahasiswas.index')
                         ->with('success', "Data {$mahasiswa->nama} berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        if ($mahasiswa->user_id !== auth::id()) {
            abort(403);
        }

        $nama = $mahasiswa->nama; //simpan nama sebelum dihapus
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')
                         ->with('success', "Data {$nama} berhasil dihapus.");
    }
}
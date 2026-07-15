<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa; // import model

class ProfilController extends Controller
{
    public function index() 
    {
        // $mahasiswa = [
        //     'nama'      => 'Raditya Ahmad Pratama',
        //     'nim'       => '3337250052',
        //     'prodi'     => 'Informatika',
        //     'angkatan'  => '2025',
        //     'ipk'       => '4.00',
        //     'email'     => 'radityapone@gmail.com',
        //     'github'    => 'https://github.com/Rddit',
        //     'skill'     => ['Networking', 'Python', 'C++', 'HTML', 'CSS', 'Javascript'],
        //     'bio'       => 'Mahasiswa Informatika UNTIRTA yang semangat belajar.',
        // ];

        // ambil dari database, dan urutkan ipk tertinggi dulu
        $mahasiswas = Mahasiswa::orderBy('ipk', 'desc')->get();

        return view('profil', compact('mahasiswas'));
    }

    // Method untuk halaman detail 1 mahasiswa
    public function show($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        return view('profil-detail', compact('mahasiswa'));
    }
}

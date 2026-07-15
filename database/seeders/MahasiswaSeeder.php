<?php

namespace Database\Seeders;

/**use Illuminate\Database\Console\Seeds\WithoutModelEvents;**/
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // hapus data lama, supaya tidak duplikat saat seed ulang
        Mahasiswa::truncate();

        $data = [
            [
                'nama' => 'Raditya Ahmad Pratama', 
                'nim' => '3337250052', 
                'ipk' => 4.00, 
                'prodi' => 'Informatika', 
                'angkatan' => '2025',  
                'email' => 'radityapone@gmail.com', 
                'github' => 'github.com/Rddit', 
                'bio' => 'Mahasiswa Aktif yang tertarik dengan jaringan.'
            ],

            [
                'nama' => 'Radityo Budi Waskito', 
                'nim' => '3337250058', 
                'ipk' => 3.97, 
                'prodi' => 'Informatika', 
                'angkatan' => '2025',  
                'email' => null, 
                'github' => 'github.com/radityobw', 
                'bio' => 'Mahasiswa Informatika yang tertarik dengan Cyber Security'
            ],

            [
                'nama' => 'Zayyan Fadhlur Rahman', 
                'nim' => '3337250010', 
                'ipk' => 3.97, 
                'prodi' => 'Informatika', 
                'angkatan' => '2025',  
                'email' => null, 
                'github' => 'github.com/zayyanfr', 
                'bio' => 'Mahasiswa Informatika yang tertarik dengan Game Developer'
            ],
            [
                'nama' => 'Sandi Riandi', 
                'nim' => '3337250154', 
                'ipk' => 3.97, 
                'prodi' => 'Informatika', 
                'angkatan' => '2025',  
                'email' => null, 
                'github' => null, 
                'bio' => 'Mahasiswa Informatika yang tertarik dengan Artificial Intelligence'
            ],
            [
                'nama' => 'Fauzi Nur Ibrahim', 
                'nim' => '3337250019', 
                'ipk' => 4.00, 
                'prodi' => 'Informatika', 
                'angkatan' => '2025',  
                'email' => null, 
                'github' => 'github.com/Iwbrahh', 
                'bio' => 'Mahasiswa Informatika yang tertarik dengan Artificial Intelligence'
            ],
        ];

        foreach ($data as $mhs) {
            Mahasiswa::create($mhs);
        }
    }
}

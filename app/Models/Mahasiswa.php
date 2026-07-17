<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    //Kolom boleh dengan cara fill() atau create()
    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'angkatan',
        'ipk',
        'email',
        'github',
        'bio',
        'user_id'
    ];

    //convert tipe data otomatis
    protected $casts = [
        'ipk'   => 'decimal:2',
        'angkatan'  => 'integer',
    ];
}

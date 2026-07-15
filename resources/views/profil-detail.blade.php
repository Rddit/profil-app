@extends('layouts.app')
@section('title', 'Profil ' . $mahasiswa->nama)
@section('content')

<a href="{{ route('profil') }}"
   style='color:#690682;text-decoration:none;'>
    ← Kembali ke Daftar</a>

<div style='background:#690682;color:white;padding:30px;
            border-radius:10px;text-align:center;margin:16px 0;'>
    <h1>{{ $mahasiswa->nama }}</h1>
    <p>{{ $mahasiswa->prodi }} • Angkatan {{ $mahasiswa->angkatan }}</p>
    @if($mahasiswa->ipk >= 3.75)
        <span style='background:#8a21b0;padding:1px 16px;
                     border-radius:20px;'>Cumlaude ⭐</span>
    @endif
</div>

<div style="background:white; padding:24px; border-radius:10px; border:1px solid #ddd;">
    <p><strong>NIM: </strong>{{ $mahasiswa->nim }}</p>
    <p><strong>IPK: </strong>{{ $mahasiswa->ipk }}</p>
    @if($mahasiswa->email)
        <p><strong>Email: </strong>
        <a href="mailto:{{ $mahasiswa->email }}" style="text-decoration:none; color:#690682;" target="_blank">{{ $mahasiswa->email }}</a></p>
    @else<p><strong>Email: </strong>-</p>

    @endif
    @if($mahasiswa->github)
        <p><strong>Github: </strong>
        <a href="https://{{ $mahasiswa->github }}" style="text-decoration:none; color:#690682;" target="_blank">{{ $mahasiswa->github }}</a></p>
    @else<p><strong>Github: </strong>-</p>
    @endif

    @if($mahasiswa->bio)
        <p style="margin-top: 12px;"><strong>Bio: </strong>{{ $mahasiswa->bio }}</p>
    @else<p style="margin-top: 12px;"><strong>Bio: </strong>-</p>
    @endif
</div>

@endsection
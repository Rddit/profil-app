<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Profil App')</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;   
        }

        body {
            font-family: Arial, sans-serif;
            background: #140d1a; /* Latar belakang halaman ungu sangat gelap */
            color: #f5f0fa; /* Warna teks utama terang agar nyaman dibaca */
        }

        .navbar {
            background: #2a0b3a; /* Warna navbar ungu gelap sesuai keinginan Anda */
            color: white;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3); /* Efek bayangan navbar */
        }

        .navbar a {
            color: #d366ff; /* Warna tautan diubah menjadi ungu cerah/neon */
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            color: #e599ff; /* Efek saat kursor diarahkan ke link */
        }

        .container {
            max-width: 760px;
            margin: 30px auto;
            padding: 0 16px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #7d658c; /* Warna teks footer ungu redup */
            font-size: 14px; /* Dikecilkan sedikit dari 30px agar lebih proporsional */
        }
    </style>
</head>

<body style="margin: 0; padding: 0; display: flex; flex-direction: column; min-height: 100vh; background-color: #1a0927">
    <nav class="navbar">
        <span>Pemrograman Web - UNTIRTA</span>
        <a href="{{ route('mahasiswas.index') }}" style="background: #340055; border: 2px solid #d366ff">CRUD</a>
        <a href="{{ route('profil') }}">Profil Mahasiswa</a>
    </nav>

    <div class="container" style="flex: 1; width: 100%; max-width: 1200px; padding: 20px;">

        {{-- Flash Message Success --}}
        @if (@session('success'))
            <div style="background: #dcfce7; color: #166534; border: 1px solid #86efac; padding: 14px; border-radius: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 18px;">✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if (session('error'))
            <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 14px; border-radius: 8px; margin-bottom: 16px">
                ⚠️ {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </div>
</body>

<footer>
    &copy; {{ date('Y') }} - Royan Habibie Sukarna
</footer>
</html>
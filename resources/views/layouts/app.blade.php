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

<body>
    <nav class="navbar">
        <span>Pemrograman Web - UNTIRTA</span>
        <a href="{{ route('profil') }}">Profil Saya</a>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>

<footer>
    &copy; {{ date('Y') }} - Royan Habibie Sukarna
</footer>
</html>
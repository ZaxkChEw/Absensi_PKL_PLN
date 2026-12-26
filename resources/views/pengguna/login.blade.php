<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User</title>
    <link rel="stylesheet" href="{{ asset('css/stylePengguna.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="bg1">
    <div class="box">
        <div class="container">
            <div class="loggo"></div>
            <div class="top-header">
                <header>Selamat Datang Kembali</header>
            </div>

            {{-- pesan error/sukses --}}
            @if (session('error'))
                <p style="color:red;">{{ session('error') }}</p>
            @endif
            @if (session('success'))
                <p style="color:green;">{{ session('success') }}</p>
            @endif

            <form action="{{ url('/login') }}" method="post">
                @csrf
                <div class="input-field">
                    <input type="text" name="nama" class="input" placeholder="Masukkan Nama" required>
                    <i class='bx bxs-user'></i> 
                </div>
                <div class="input-field">
                    <input type="password" name="password" class="input" placeholder="Masukkan Password" required>
                    <i class='bx bxs-lock'></i> 
                </div>
                <div class="input-field">
                    <button type="submit" class="btn">Masuk</button>
                </div>
            </form>
            <div class="bottom">
                <div class="left">
                    <span>Belum punya akun? <a href="{{ url('/register') }}">Daftar</a></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

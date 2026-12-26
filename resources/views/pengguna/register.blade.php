<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="{{ asset('css/stylePengguna.css') }}">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="bg1">
    <div class="box">
        <div class="container1">
            <div class="loggo1"></div>
            <div class="top-header">
                <header>Selamat Datang</header>
            </div>
            <form class="kolom" action="{{ url('/register') }}" method="post">
                @csrf
                <div class="input-field">
                    <input type="text" name="nama" class="input" placeholder="Masukkan Nama Lengkap" required>
                    <i class='bx  bxs-user'></i>
                </div>
                <div class="input-field">
                    <input type="text" name="jurusan" class="input" placeholder="Masukkan Nama Jurusan" required>
                    <i class='bxr  bxs-chart-bubble'  ></i> 
                </div>
                <div class="input-field">
                    <input type="text" name="alamat" class="input" placeholder="Masukkan Alamat" required>
                    <i class='bx  bxs-location-blank'></i>
                </div>
                <div class="input-field">
                    <input type="text" name="no_hp" class="input" placeholder="Masukkan No HP" required>
                    <i class='bx  bxs-mobile-alt'></i>
                </div>
                <div class="input-field">
                    <input type="text" name="asal_sekolah" class="input" placeholder="Masukkan Asal Sekolah" required>
                    <i class='bx  bxs-school'></i>
                </div>
                <div class="input-field">
                    <input type="text" name="tanggal_mulai" class="input" placeholder="Tanggal Mulai PKL" required>
                    <i class='bxr  bxs-calendar-alt'  ></i> 
                </div>
                <div class="input-field">
                    <input type="text" name="tanggal_selesai" class="input" placeholder="Tanggal Selesai PKL" required>
                    <i class='bxr  bx-edit'></i>
                </div>
                <div class="input-field">
                    <input type="password" name="password" class="input" placeholder="Masukkan Password" required>
                    <i class='bx  bxs-lock'></i>
                </div>
                <div class="input-field">
                    <button type="submit" class="btn1">Daftar</button>
                </div>
            </form>
            <div class="bottom">
                <div class="left">
                    <span class="pan">Sudah punya akun? <a href="{{ url('/login') }}">Masuk</a></span>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('input[type="text"][name^="tanggal"]').forEach(input => {
            input.addEventListener('focus', () => input.type = 'date');
            input.addEventListener('blur', () => {
                if (!input.value) input.type = 'text';
            });
        });
    </script>
</body>
</html>
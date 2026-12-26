<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/login.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body>
    <div class="box">
        <div class="loggo"></div>
            <div class="container">
                <div class="top-header">
                    <header class="hdr">Selamat Datang Kembali</header>
                </div>
                @if(session('error'))
                    <p style="color:red">{{ session('error') }}</p>
                @endif
                <form action="{{ url('/admin/login') }}" method="POST">
                    @csrf
                    <div class="input-field">
                        <input type="text" name="username" id="" class="input" placeholder="Masukkan Username" required>
                        <i class='bx  bxs-user'></i>
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" id="" class="input" placeholder="Masukkan Password" required>
                        <i class='bx  bxs-lock'></i>
                    </div>
                    <div class="input-field">
                        <button type="submit" name="login" class="btn">Masuk</button>
                    </div>
                </form>
            </div>
    </div>
</body>
</html>

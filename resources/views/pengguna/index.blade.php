<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <link rel="stylesheet" href="{{ asset('css/stylePengguna.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="bgg">
    <div class="menu-btn" onclick="toggleSidebar()">&#9776; Menu</div>
    <main class="header">
    </main>
    <div class="pp">
        <table class="tbb">
            <tr>
                <td>
                    <div class="blur-bg">
                        <img class="img" src="{{ asset('image/Attendance Logo.jpeg') }}" alt="">
                        <br>
                    <p>Selamat Datang!</p>
                    <p>Jangan lupa untuk mengisi kehadiran absensimu.</p>
                </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="side-bar" id="sidebar">
        <div class="text">
            <div class="pg">
                <p><b>Halo, {{ $nama }} Selamat Datang</b></p>
                <p>{{ $asal_sekolah }}</p>
                <p>{{ $durasi_pkl }}</p>
                <hr>
            </div>
            <div class="p2">
                <table class="tbl">
                    <tr><td><a class="active" href="{{ url('/dashboard') }}">Dashboard</a></td></tr>
                    <tr><td><a href="{{ url('/absen') }}">Absen</a></td></tr>
                </table>
            </div>
            <br><br><br>
            <div class="bottom-content">
                <a href="{{ url('/logout') }}" class="log">Logout</a>
            </div>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("active");
        }
    </script>
</body>
</html>

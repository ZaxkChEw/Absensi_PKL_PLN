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
    <div class="menu-btn" onclick="toggleSidebar()">
        &#9776; Menu
    </div>

    <div class="absen-container">
        <h2 class="hh">Pilih Jenis Absen</h2>
        <div class="absen-grid">
            <div class="absen-card">
                <a href="{{ url('/pengguna/absen/masuk') }}">
                    <div class="icon">📷</div>
                    <h3>Absen Masuk</h3>
                </a>
            </div>

            <div class="absen-card">
                <a href="{{ url('/pengguna/absen/lapangan') }}">
                    <div class="icon">📷</div>
                    <h3>Absen Lapangan</h3>
                </a>
            </div>

            <div class="absen-card">
                <a href="{{ url('/pengguna/absen/izin') }}">
                    <div class="icon">📷</div>
                    <h3>Absen Izin</h3>
                </a>
            </div>

            <div class="absen-card">
                <a href="{{ url('/pengguna/absen/pulang') }}">
                    <div class="icon">📷</div>
                    <h3>Absen Pulang</h3>
                </a>
            </div>
        </div>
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
                    <tr>
                        <td><a href="{{ url('/dashboard') }}">Beranda</a></td>
                    </tr>
                    <tr>
                        <td><a class="active" href="{{ url('/absen') }}">Absen</a></td>
                    </tr>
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

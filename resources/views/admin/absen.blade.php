<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/absen.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="admin-body">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Admin</h2>
            <p>{{ session('username') }}</p>
        </div>
        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class='bx bx-home'></i> Dashboard</a></li>
            <li><a href="{{ route('admin.sekolah') }}"><i class='bx bx-building-house'></i> Sekolah</a></li>
            <li class="active"><a href="{{ route('admin.absen') }}"><i class='bx bx-calendar'></i> Absen</a></li>
            <li><a href="{{ route('admin.exportExcel') }}"><i class='bx bx-table'></i> Excel</a></li>
            <li><a href="{{ route('admin.logout') }}" class="logout"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>

    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>Data Absen</h1>
        </div>

        <div class="content-area">
            <div class="dashboard-card" style="width:95%;">
                <form method="GET" action="{{ route('admin.absen') }}" class="filter-tahun">
                    <label for="tahun" class="lbl">Pilih Tahun:</label>
                    <select name="tahun" id="tahun" class="slct" onchange="this.form.submit()">
                        @foreach ($tahunList as $t)
                            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </form>

                <table class="student-table" style="margin-top:20px;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Asal Sekolah</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Lapangan</th>
                            <th>Jam Pulang</th>
                            <th>Keterangan</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absenList as $index => $u)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>{{ $u->asal_sekolah }}</td>
                            <td>{{ $u->tanggal }}</td>
                            <td>{{ $u->jam_masuk ?? '-' }}</td>
                            <td>{{ $u->jam_lapangan ?? '-' }}</td>
                            <td>{{ $u->jam_pulang ?? '-' }}</td>
                            <td>{{ $u->keterangan ?? '-' }}</td>
                            <td>
                                @if($u->foto_masuk)
                                    <button class="foto-btn" onclick="showPopup('{{ asset($u->foto_masuk) }}')">Lihat Foto Masuk</button><br>
                                @endif

                                @if($u->foto_lapangan)
                                    <button class="foto-btn" onclick="showPopup('{{ asset($u->foto_lapangan) }}')">Lihat Foto Lapangan</button><br>
                                @endif

                                @if($u->foto_pulang)
                                    <button class="foto-btn" onclick="showPopup('{{ asset($u->foto_pulang) }}')">Lihat Foto Pulang</button><br>
                                @endif

                                @if($u->foto_izin)
                                    @php
                                        $ext = pathinfo($u->foto_izin, PATHINFO_EXTENSION);
                                    @endphp

                                    @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                        <button class="foto-btn" onclick="showPopup('{{ asset($u->foto_izin) }}')">Lihat Foto Izin</button>
                                    @else
                                        <a href="{{ asset($u->foto_izin) }}" 
                                           class="foto-btn" 
                                           target="_blank" 
                                           style="text-decoration:none; display:inline-block;">
                                            Lihat Dokumen Izin
                                        </a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" style="text-align:center;">Tidak ada data absen di tahun ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- foto -->
    <div id="fotoPopup" class="popup">
        <span class="close" onclick="closePopup()">&times;</span>
        <img class="popup-content" id="popupImg" src="">
    </div>

    <script>
    function showPopup(src) {
        document.getElementById("fotoPopup").style.display = "flex";
        document.getElementById("popupImg").src = src;
    }
    function closePopup() {
        document.getElementById("fotoPopup").style.display = "none";
    }
    </script>
</body>
</html>

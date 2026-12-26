<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/identitas.css') }}">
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
            <li class="active"><a href="{{ route('admin.identitas') }}"><i class='bx bx-id-card'></i> Identitas</a></li>
            <li><a href="{{ route('admin.sekolah') }}"><i class='bx bx-building-house'></i> Sekolah</a></li>
            <li><a href="{{ route('admin.absen') }}"><i class='bx bx-calendar'></i> Absen</a></li>
            <li><a href="{{ route('admin.exportExcel') }}"><i class='bx bx-table'></i> Excel</a></li>
            <li><a href="{{ route('admin.logout') }}" class="logout"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-content">
        <div class="bar">
            <h1 class="h1">Identitas Siswa</h1>
        </div>

        <div class="wew">
            <form method="GET" action="{{ route('admin.identitas') }}" class="filter-tahun">
                <label for="tahun" class="lbl">Pilih Tahun:</label>
                <select name="tahun" id="tahun" class="slct" onchange="this.form.submit()">
                    @foreach ($tahunList as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </form>
            <div class="school-list">
                @forelse ($sekolahList as $s)
            <div class="school-card">
                <div class="school-header" onclick="toggleBody('{{ Str::slug($s->asal_sekolah) }}')">
                    {{ $s->asal_sekolah }}
                    <span>▼</span>
                </div>
            <div class="school-body" id="{{ Str::slug($s->asal_sekolah) }}">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataSiswa[$s->asal_sekolah] as $index => $u)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $u->nama }}</td>
                                <td>{{ $u->jurusan }}</td>
                                <td>{{ $u->no_hp }}</td>
                                <td>{{ $u->alamat }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
                    @empty
                <p style="color: #fff; text-align:center;">Tidak ada data untuk tahun ini.</p>
                @endforelse
            </div>
        </div>
    </main>

    <script>
        function toggleBody(id) {
            const el = document.getElementById(id);
            el.classList.toggle('active');
        }
    </script>
</body>
</html>
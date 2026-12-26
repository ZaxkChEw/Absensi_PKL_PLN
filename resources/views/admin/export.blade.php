<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashbord Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/export.css') }}">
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
            <li><a href="{{ route('admin.absen') }}"><i class='bx bx-calendar'></i> Absen</a></li>
            <li class="active"><a href="{{ route('admin.exportExcel') }}"><i class='bx bx-table'></i> Excel</a></li>
            <li><a href="{{ route('admin.logout') }}" class="logout"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>
    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>Export Data Absen</h1>
        </div>
        <div class="content-area">
            <div class="dashboard-card" style="width:95%;">
                <form method="GET" action="{{ route('admin.exportExcel') }}" class="export-form">
                    <label>Pilih Periode:</label>
                    <select name="periode" class="slct" required>
                        <option value="mingguan" {{ (isset($periode) && $periode=='mingguan') ? 'selected' : '' }}>Per Minggu</option>
                        <option value="bulanan" {{ (isset($periode) && $periode=='bulanan') ? 'selected' : '' }}>Per Bulan</option>
                        <option value="tahunan" {{ (isset($periode) && $periode=='tahunan') ? 'selected' : '' }}>Per Tahun</option>
                    </select>
                    <label>Pilih Tahun:</label>
                    <select name="tahun" class="slct" required>
                        <option value="" disabled selected>-- pilih tahun --</option>
                        @foreach ($tahunList as $t)
                            <option value="{{ $t }}" {{ ($tahun==$t)?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="export-btn">Tampilkan</button>
                    @if(isset($absenList) && $absenList->count() > 0)
                        <a href="{{ route('admin.exportExcel.download', ['periode' => $periode, 'tahun' => $tahun]) }}" class="export-btn" style="background:#1b8b32;">Download Excel</a>
                    @endif
                </form>
                <table class="student-table" style="margin-top:25px;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Sekolah</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absenList as $index => $u)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>{{ $u->asal_sekolah }}</td>
                            <td>{{ $u->keterangan }}</td>
                            <td>{{ $u->status }}</td>
                            <td>{{ $u->tanggal }}</td>
                            <td>{{ $u->waktu }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Belum ada data untuk periode & tahun ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

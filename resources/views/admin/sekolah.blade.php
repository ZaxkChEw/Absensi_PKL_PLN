<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/sekolah.css') }}">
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
            <li class="active"><a href="{{ route('admin.sekolah') }}"><i class='bx bx-building-house'></i> Sekolah</a></li>
            <li><a href="{{ route('admin.absen') }}"><i class='bx bx-calendar'></i> Absen</a></li>
            <li><a href="{{ route('admin.exportExcel') }}"><i class='bx bx-table'></i> Excel</a></li>
            <li><a href="{{ route('admin.logout') }}" class="logout"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>

<div class="dashboard-content">
  <div class="dashboard-header">
    <h1>Data Sekolah</h1>
  </div>

  <div class="content-area">
    <div class="dashboard-card" style="width:750px;">
      <form method="GET" action="{{ route('admin.sekolah') }}" class="filter-tahun">
        <label for="tahun" class="lbl">Pilih Tahun:</label>
        <select name="tahun" id="tahun" class="slct" onchange="this.form.submit()">
          @foreach ($tahunList as $t)
            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
          @endforeach
        </select>
      </form>

      <div class="school-list">
        @foreach ($sekolahList as $s)
          @php $key = \Illuminate\Support\Str::slug($s->asal_sekolah); @endphp

          <div class="school-card">
            <div class="school-header" onclick="toggleBody('{{ $key }}')">
              <div>
                <strong>{{ $s->asal_sekolah }}</strong>
              </div>
              <div style="text-align:right;">
                <small>
                  Mulai: {{ $s->tanggal_mulai ? \Carbon\Carbon::parse($s->tanggal_mulai)->format('d-m-Y') : '-' }} |
                  Selesai: {{ $s->tanggal_selesai ? \Carbon\Carbon::parse($s->tanggal_selesai)->format('d-m-Y') : '-' }}
                </small>
              </div>
            </div>

            <div class="school-body" id="{{ $key }}">
              <p><strong>Jumlah siswa:</strong> {{ $s->jumlah }}</p>

              @if(isset($dataSiswa[$key]) && $dataSiswa[$key]->count() > 0)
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
                    @foreach($dataSiswa[$key] as $i => $u)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $u->nama }}</td>
                        <td>{{ $u->jurusan ?? '-' }}</td>
                        <td>{{ $u->no_hp ?? '-' }}</td>
                        <td>{{ $u->alamat ?? '-' }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              @else
                <p>Tidak ada siswa terdaftar untuk sekolah ini di tahun {{ $tahun }}.</p>
              @endif
            </div>
          </div>
        @endforeach
      </div>

  </div>
</div>

<script>
function toggleBody(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
}
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="admin-body">

    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Admin</h2>
            <p>{{ session('username') }}</p>
        </div>
        <ul class="menu">
            <li class="active"><a href="{{ route('admin.dashboard') }}"><i class='bx bx-home'></i> Dashboard</a></li>
            <li><a href="{{ route('admin.sekolah') }}"><i class='bx bx-building-house'></i> Sekolah</a></li>
            <li><a href="{{ route('admin.absen') }}"><i class='bx bx-calendar'></i> Absen</a></li>
            <li><a href="{{ route('admin.exportExcel') }}"><i class='bx bx-table'></i> Excel</a></li>
            <li><a href="{{ route('admin.logout') }}" class="logout"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-content">
        <header class="dashboard-header">
            <h1>ABSENSI PKL PLN ULP PADALARANG</h1>
        </header>
        <section class="content-area">
            <div class="dashboard-card">
                <div class="loggo"></div>
                <p>Selamat datang kembali, <b>{{ session('username') }}</b> 👋</p>
            </div>
        </section>
    </main>

</body>
</html>

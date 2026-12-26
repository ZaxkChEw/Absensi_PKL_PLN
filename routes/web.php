<?php
// pengguna
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\pengguna\AuthController;
use App\Http\Controllers\pengguna\AbsenMasukController;
use App\Http\Controllers\pengguna\AbsenLapanganController;
use App\Http\Controllers\pengguna\AbsenPulangController;
use App\Http\Controllers\pengguna\AbsenIzinController;


// login sama register
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);


// tampilan awal
Route::get('/dashboard', function () {
    if (!Session::has('id_user')) {
        return redirect('/login');
    }

    $user = User::find(Session::get('id_user'));

    $tanggal_selesai = new DateTime($user->tanggal_selesai);
    $hari_ini = new DateTime();
    $sisa_hari = $hari_ini->diff($tanggal_selesai)->days;

    if ($hari_ini > $tanggal_selesai) {
        $durasi_pkl = "PKL sudah selesai";
    } else {
        $durasi_pkl = "Sisa $sisa_hari hari PKL";
    }

    return view('pengguna.index', [
        'nama' => $user->nama,
        'asal_sekolah' => $user->asal_sekolah,
        'durasi_pkl' => $durasi_pkl,
    ]);
});

// pilih absen
Route::get('/absen', function () {
    if (!Session::has('id_user')) {
        return redirect('/login');
    }

    $user = User::find(Session::get('id_user'));

    $tanggal_selesai = new DateTime($user->tanggal_selesai);
    $hari_ini = new DateTime();
    $sisa_hari = $hari_ini->diff($tanggal_selesai)->days;

    if ($hari_ini > $tanggal_selesai) {
        $durasi_pkl = "PKL sudah selesai";
    } else {
        $durasi_pkl = "Sisa " . $sisa_hari . " hari PKL";
    }

    return view('.pengguna.absen', [
        'nama' => $user->nama,
        'asal_sekolah' => $user->asal_sekolah,
        'durasi_pkl' => $durasi_pkl,
    ]);
});

// absen masuk
Route::get('/pengguna/absen/masuk', [AbsenMasukController::class, 'index'])->name('pengguna.absen.masuk');
Route::post('/pengguna/absen/masuk', [AbsenMasukController::class, 'store'])->name('pengguna.absen.masuk.store');

// absen lapangan
Route::get('/pengguna/absen/lapangan', [AbsenLapanganController::class, 'index'])->name('pengguna.absen.lapangan');
Route::post('/pengguna/absen/lapangan', [AbsenLapanganController::class, 'store'])->name('pengguna.absen.lapangan.store');

// absen pulang
Route::get('/pengguna/absen/pulang', [AbsenPulangController::class, 'index'])->name('pengguna.absen.pulang');
Route::post('/pengguna/absen/pulang', [AbsenPulangController::class, 'store'])->name('pengguna.absen.pulang.store');

// absen izin
Route::get('/pengguna/absen/izin', [AbsenIzinController::class, 'index'])->name('pengguna.absen.izin');
Route::post('/pengguna/absen/izin', [AbsenIzinController::class, 'store'])->name('pengguna.absen.izin.store');

Route::get('/logout', [AuthController::class, 'logout']);

// admin
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\AdminIdentitasController;

// login
Route::get('/admin/login', [AdminController::class, 'loginPage'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// dashboard
Route::get('/admin/dashboard', function () {
    if (!session('id_admin')) {
        return redirect()->route('admin.login');
    }
    return view('admin.dashboard');
})->name('admin.dashboard');

// identitas
Route::get('/admin/identitas', [AdminIdentitasController::class, 'index'])->name('admin.identitas');

// sekolah
use App\Http\Controllers\admin\AdminSekolahController;
Route::get('/admin/sekolah', [AdminSekolahController::class, 'index'])->name('admin.sekolah');

// absen
use App\Http\Controllers\admin\AdminAbsenController;
Route::get('/admin/absen', [AdminAbsenController::class, 'index'])->name('admin.absen');

// export excel
use App\Http\Controllers\admin\AdminExportController;
Route::get('/admin/export', [AdminExportController::class, 'index'])
    ->name('admin.exportExcel'); // buat tampil tabel data
Route::get('/admin/export/download', [AdminExportController::class, 'download'])
    ->name('admin.exportExcel.download'); //proses download excel

// Route::get('/admin/export', [AdminExportController::class, 'index'])->name('admin.exportExcel'); 
// Route::get('/admin/export/download', [AdminExportController::class, 'export'])->name('admin.exportExcel.download');

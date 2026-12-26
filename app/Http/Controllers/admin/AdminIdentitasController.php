<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminIdentitasController extends Controller
{
    public function index(Request $request)
    {
        if (!session('id_admin')) {
            return redirect()->route('admin.login');
        }

        $tahunList = DB::table('users')
            ->selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $tahun = $request->input('tahun', date('Y'));

        $sekolahList = DB::table('users')
            ->select('asal_sekolah')
            ->whereYear('tanggal_mulai', $tahun)
            ->distinct()
            ->orderBy('asal_sekolah')
            ->get();

        $dataSiswa = [];
        foreach ($sekolahList as $s) {
            $dataSiswa[$s->asal_sekolah] = DB::table('users')
                ->where('asal_sekolah', $s->asal_sekolah)
                ->whereYear('tanggal_mulai', $tahun)
                ->get();
        }

        return view('admin.identitas', compact('tahunList', 'tahun', 'sekolahList', 'dataSiswa'));
    }
}

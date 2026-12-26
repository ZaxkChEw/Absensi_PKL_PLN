<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSekolahController extends Controller
{
    public function index(Request $request)
    {
        if (!session('id_admin')) {
            return redirect()->route('admin.login');
        }

        $tahunList = DB::table('users')
            ->selectRaw('DISTINCT YEAR(tanggal_mulai) as tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $tahun = $request->get('tahun', date('Y'));

        $sekolahList = DB::table('users')
        ->select(
            'asal_sekolah',
            DB::raw('COUNT(*) as jumlah'),
            DB::raw('MIN(tanggal_mulai) as tanggal_mulai'),
            DB::raw('MAX(tanggal_selesai) as tanggal_selesai')
            )
            ->whereYear('tanggal_mulai', $tahun)
            ->groupBy('asal_sekolah')
            ->get();


        $dataSiswa = [];
        foreach ($sekolahList as $s) {
            $list = DB::table('users')
                ->where('asal_sekolah', $s->asal_sekolah)
                ->whereYear('tanggal_mulai', $tahun)
                ->select('id_user','nama','jurusan','no_hp','alamat','tanggal_mulai','tanggal_selesai')
                ->orderBy('nama','asc')
                ->get();

            $key = Str::slug($s->asal_sekolah);
            $dataSiswa[$key] = $list;
        }

        return view('admin.sekolah', compact('tahunList','tahun','sekolahList','dataSiswa'));
    }
}
?>
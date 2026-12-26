<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\AbsensiExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminExportController extends Controller
{
    public function index(Request $request)
    {
        if (!session('id_admin')) return redirect()->route('admin.login');

        $tahunList = DB::table('absen')
            ->selectRaw('DISTINCT YEAR(tanggal) as tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $periode = $request->periode ?? null;
        $tahun = $request->tahun ?? null;

        $absenList = collect();

        if ($periode && $tahun) {
            $absenList = $this->filterData($periode, $tahun);
        }

        return view('admin.export', compact('tahunList', 'absenList', 'periode', 'tahun'));
    }
    
    public function download(Request $request)
    {
        $periode = $request->periode;
        $tahun = $request->tahun;

        $data = $this->filterData($periode, $tahun);

        return Excel::download(new AbsensiExport($data), "absensi_{$periode}_{$tahun}.xlsx");
    }
    private function filterData($periode, $tahun) {
        $query = DB::table('absen')
            ->join('users', 'absen.id_user', '=', 'users.id_user')
            ->select(
                'users.id_user',
                'users.nama',
                'users.asal_sekolah',
                'absen.tanggal',
                'absen.jam',
                'absen.jenis_absen',
                'absen.keterangan'
            )
            ->whereYear('absen.tanggal', $tahun);

        if ($periode === 'mingguan') {
            $query->whereBetween('absen.tanggal', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        if ($periode === 'bulanan') {
            $query->whereMonth('absen.tanggal', now()->month);
        }

        $dataRaw = $query->orderBy('absen.tanggal')->orderBy('absen.jam')->get();

        $grouped = [];

        foreach ($dataRaw as $row) {
            $key = $row->id_user . '_' . $row->tanggal;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'nama'          => $row->nama,
                    'asal_sekolah'  => $row->asal_sekolah,
                    'tanggal'       => $row->tanggal,
                    'keterangan'    => $row->keterangan,
                    'masuk'         => null,
                    'lapangan'      => null,
                    'izin'          => null,
                    'pulang'        => null
                ];
            }

            if ($row->jenis_absen == "masuk") {
                $grouped[$key]['masuk'] = $row->jam;
            }
            elseif ($row->jenis_absen == "lapangan") {
                $grouped[$key]['lapangan'] = $row->jam;
            }
            elseif ($row->jenis_absen == "izin") {
                $grouped[$key]['izin'] = $row->jam;
                $grouped[$key]['keterangan'] = $row->keterangan;
            }
            elseif ($row->jenis_absen == "pulang") {
                $grouped[$key]['pulang'] = $row->jam;
            }
        }

        $final = [];

        foreach ($grouped as $g) {

            $times = [];

            if ($g['masuk']) {
                $times[] = "Masuk: " . $g['masuk'];
            }

            if ($g['lapangan']) {
                $times[] = "Lapangan: " . $g['lapangan'];
            }

            if ($g['izin']) {
                $times[] = "Izin: " . $g['izin'];
            }

            if ($g['pulang']) {
                $times[] = "Pulang: " . $g['pulang'];
            }

            $waktu = count($times) ? implode(" | ", $times) : "-";

            if ($g['masuk'] || $g['lapangan']) {
                $status = "Hadir";
            
                if ($g['izin']) {
                    $status = "Izin Setengah Hari";
                }
            }
            else if ($g['izin']) {
                $status = "Izin Setengah Hari";
            }
            else {
                $status = "Tidak Hadir";
            }
            $final[] = (object)[
                'nama'          => $g['nama'],
                'asal_sekolah'  => $g['asal_sekolah'],
                'keterangan'    => $g['keterangan'] ?? '-',
                'status'        => $status,
                'tanggal'       => $g['tanggal'],
                'waktu'         => $waktu,
            ];
        }
        return collect($final)->sortBy('tanggal')->values();
    }
}

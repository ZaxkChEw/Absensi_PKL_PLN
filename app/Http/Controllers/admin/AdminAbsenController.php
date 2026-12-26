<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Absen;
use Carbon\Carbon;

class AdminAbsenController extends Controller
{
    public function index(Request $request)
    {
        return $this->absen($request);
    }

    public function absen(Request $request)
    {
        if (!session('id_admin')) {
            return redirect()->route('admin.login');
        }

        $tahunList = DB::table('absen')
            ->selectRaw('DISTINCT YEAR(tanggal) as tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $tahun = $request->get('tahun', now()->year);

        $absenList = DB::table('absen')
            ->join('users', 'absen.id_user', '=', 'users.id_user')
            ->select(
                'users.nama',
                'users.asal_sekolah',
                'absen.jenis_absen',
                'absen.tanggal',
                'absen.jam',
                'absen.foto',
                'absen.keterangan'
            )
            ->whereYear('absen.tanggal', $tahun)
            ->orderBy('absen.tanggal', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return $item->nama . '-' . $item->tanggal;
            })
            ->map(function ($group) {
                $data = [
                    'nama' => $group->first()->nama,
                    'asal_sekolah' => $group->first()->asal_sekolah,
                    'tanggal' => $group->first()->tanggal,
                    'jam_masuk' => '-',
                    'jam_lapangan' => '-',
                    'jam_pulang' => '-',
                    'foto_masuk' => null,
                    'foto_lapangan' => null,
                    'foto_pulang' => null,
                    'foto_izin' => null,
                    'keterangan' => null,
                ];

                foreach ($group as $item) {
                    switch ($item->jenis_absen) {
                        case 'masuk':
                            $data['jam_masuk'] = $item->jam;
                            $data['foto_masuk'] = $item->foto;
                            break;

                        case 'lapangan':
                            $data['jam_lapangan'] = $item->jam;
                            $data['foto_lapangan'] = $item->foto;
                            break;

                        case 'pulang':
                            $data['jam_pulang'] = $item->jam;
                            $data['foto_pulang'] = $item->foto;
                            break;

                        case 'izin':
                            $data['foto_izin'] = $item->foto;
                            $data['keterangan'] = $item->keterangan ?? '-';

                            if (!$data['jam_masuk']) {
                                $data['jam_masuk'] = '-';
                            }
                        
                            if (!$data['jam_lapangan']) {
                                $data['jam_lapangan'] = '-';
                            }
                        
                            if (!$data['jam_pulang']) {
                                $data['jam_pulang'] = '-';
                            }
                        
                            break;
                    }
                }

                return (object) $data;
            })
            ->values();

        return view('admin.absen', compact('tahunList', 'tahun', 'absenList'));
    }

    public function simpanAbsen($id_user, $namaFileFoto)
    {
        Absen::create([
            'id_user' => $id_user,
            'jenis_absen' => 'masuk',
            'tanggal' => Carbon::now()->format('Y-m-d'),
            'jam' => Carbon::now()->format('H:i:s'),
            'foto' => $namaFileFoto
        ]);
    }
}

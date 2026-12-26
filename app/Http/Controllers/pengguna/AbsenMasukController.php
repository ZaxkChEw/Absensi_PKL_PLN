<?php

namespace App\Http\Controllers\pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absen;
use Illuminate\Support\Facades\Session;

class AbsenMasukController extends Controller
{
    public function index()
    {
        return view('pengguna.absen.masuk');
    }

    public function store(Request $request)
    {   
        
        $id_user = Session::get('id_user'); 

        $image_data = $request->input('foto');
        $data = explode(',', $image_data);
        $file_name = 'Absen_masuk_' . time() . '.png';
        $file_path = public_path('uploads/masuk/' . $file_name);

        file_put_contents($file_path, base64_decode($data[1]));

        Absen::create([
            'id_user' => $id_user,
            'jenis_absen' => 'masuk',
            'tanggal' => date('Y-m-d'),
            'jam' => date('H:i:s'),
            'lokasi' => $request->input('lokasi'),
            'foto' => 'uploads/masuk/' . $file_name,
            'keterangan' => $request->input('keterangan') ?? ''
        ]);

            return redirect()->route('pengguna.absen.masuk')
        ->with('success', '✅ Absen berhasil disimpan!');
    }
}

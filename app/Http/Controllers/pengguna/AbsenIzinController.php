<?php

namespace App\Http\Controllers\pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absen;
use Illuminate\Support\Facades\Session;

class AbsenIzinController extends Controller
{
    public function index()
    {
        return view('pengguna.absen.izin');
    }

    public function store(Request $request)
    {
        $id_user = Session::get('id_user'); 
        $keterangan = $request->keterangan;
    
        $path_to_save = null;
    
        if ($keterangan === 'dokumen') {
        
            if ($request->hasFile('dokumen_file')) {
            
                $file = $request->file('dokumen_file');
                $namaFile = 'izin_dok_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/izin_dokumen'), $namaFile);
            
                $path_to_save = 'uploads/izin_dokumen/' . $namaFile;
            }
        
        } else {
            // Foto mode
            $image_data = $request->input('foto');
            $file_name = 'Absen_izin_' . time() . '.png';
            $file_path = public_path('uploads/izin/' . $file_name);
        
            $data = explode(',', $image_data);
            file_put_contents($file_path, base64_decode($data[1]));
        
            $path_to_save = 'uploads/izin/' . $file_name;
        }
    
        if ($keterangan === 'keperluan' && $request->filled('keterangan_detail')) {
            $keterangan .= ' = ' . $request->keterangan_detail;
        }
    
        Absen::create([
            'id_user' => $id_user,
            'jenis_absen' => 'izin',
            'tanggal' => date('Y-m-d'),
            'jam' => date('H:i:s'),
            'lokasi' => $request->lokasi,
            'foto' => $path_to_save,
            'keterangan' => $keterangan
        ]);
    
        return redirect()->route('pengguna.absen.izin')->with('success', 'Berhasil!');
    }

}
?>
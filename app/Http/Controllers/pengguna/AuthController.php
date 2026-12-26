<?php

namespace App\Http\Controllers\pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('pengguna.login');
    }

    public function showRegister()
    {
        return view('pengguna.register');
    }

    public function register(Request $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'jurusan' => $request->jurusan,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'asal_sekolah' => $request->asal_sekolah,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'password' => Hash::make($request->password),
        ]);

        Session::put('id_user', $user->id_user);
        Session::put('nama', $user->nama);

        return redirect('/dashboard')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->nama . ' 🎉');
    }


    public function login(Request $request)
    {
        $user = User::where('nama', $request->nama)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('id_user', $user->id_user);
            Session::put('nama', $user->nama);
            return redirect('/dashboard');
        } else {
            return back()->with('error', 'Nama atau password salah!');
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}

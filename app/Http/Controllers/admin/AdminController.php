<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function loginPage() {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('username', $request->username)->first();

if ($admin && md5($request->password) === $admin->password) {
    session(['id_admin' => $admin->id_admin, 'username' => $admin->username]);
    return redirect()->route('admin.dashboard');
} 
else {
    return back()->with('error', 'Username atau password salah!');
}
    }
    public function logout()
{
    session()->forget(['id_admin', 'username']);
    return redirect()->route('admin.login');
}

    public function dashboard() {
if (!session('id_admin')) {
    return redirect()->route('admin.login');
}
    }

    
    public function sekolah() {
if (!session('id_admin')) {
    return redirect()->route('admin.login');
}
    }
    
    public function identitas() {
if (!session('id_admin')) {
    return redirect()->route('admin.login');
}
    }

    public function absen() {
if (!session('id_admin')) {
    return redirect()->route('admin.login');
}
    }

    public function excel() {
if (!session('id_admin')) {
    return redirect()->route('admin.login');
}
    }
}


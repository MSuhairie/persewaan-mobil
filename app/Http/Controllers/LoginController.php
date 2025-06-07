<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('Admin.Login.index');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username Wajib Diisi',
            'password.required' => 'Password Wajib Diisi',
        ]);
        if(!Auth::attempt($credentials)) return redirect()->back()->with('error', 'Log in Gagal');

        if (Auth::user()->level == "admin") {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Log in Berhasil');
        } else {
            Auth::logout();
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengakses halaman ini');
        }
    }

    public function logout(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }

    public function loginUser()
    {
        return view('User.Login.index');
    }

    public function loginUser1(Request $request){
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username Wajib Diisi',
            'password.required' => 'Password Wajib Diisi',
        ]);
        if(!Auth::attempt($credentials)) return redirect()->back()->with('error', 'Log in Gagal');

        if (Auth::user()->level == "pengguna") {
            $request->session()->regenerate();
            return redirect()->route('home-user')->with('success', 'Log in Berhasil');
        } else {
            Auth::logout();
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengakses halaman ini');
        }
    }

    public function logoutUser(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}

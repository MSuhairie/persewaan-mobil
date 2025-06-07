<?php

namespace App\Http\Controllers;

use DateTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeUserController extends Controller
{
    public function index()
    {
        if (Auth::user() != NULL) {
            $riwayat = DB::table('riwayat_mobils')
            ->select('*', 'riwayat_mobils.id as id')
            ->join('mobils', 'riwayat_mobils.id_mobil', 'mobils.id')
            ->where('id_user', Auth::user()->id)
            ->get();
        }else{
            $riwayat = '';
        }

        $data = [
            'mobils' => DB::table('mobils')->get(),
            'mobils1' => DB::table('mobils')->where('ketersediaan', 'Ada')->get(),
            'riwayats' => $riwayat,
        ];
        return view('User.Home.index', $data);
    }

    public function register()
    {
        return view('User.Register.index');
    }

    public function registerInsert()
    {
        Request()->validate([
            'name' => 'required',
            'username' => 'required',
            'telp' => 'required',
            'alamat' => 'required',
            'sim' => 'required',
            'password' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'username.required' => 'Username tidak boleh kosong',
            'telp.required' => 'No Telpon tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'sim.required' => 'No SIM tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
        ]);

        DB::table('users')->insert([
            'name' => Request()->name,
            'username' => Request()->username,
            'telp' => Request()->telp,
            'alamat' => Request()->alamat,
            'sim' => Request()->sim,
            'password' => Hash::make(Request()->password),
        ]);
        return redirect()->route('login-user')->with('success', 'Register Berhasil Silakan Login');
    }

    public function mobil()
    {
        $data = [
            'mobils' => DB::table('mobils')->get(),
            'mobils1' => DB::table('mobils')->where('ketersediaan', 'Ada')->get(),
        ];
        return view('User.Mobil.index', $data);
    }

    public function insertRiwayatMobil()
    {
        Request()->validate([
            'id_mobil' =>'required',
            'tgl_mulai' =>'required',
            'tgl_selesai' =>'required',
        ]);

        $y = DB::table('mobils')->where('id', Request()->id_mobil)->first();

        $tgl_mulai = new DateTime(Request()->tgl_mulai);
        $tgl_selesai = new DateTime(Request()->tgl_selesai);

        $diff = $tgl_selesai->getTimestamp() - $tgl_mulai->getTimestamp();

        $total = round($diff / (60 * 60 * 24));

        $data = [
            'id_mobil' => Request()->id_mobil,
            'tgl_mulai' => Request()->tgl_mulai,
            'tgl_selesai' => Request()->tgl_selesai,
            'id_user' => Auth::user()->id,
            'biaya_sewa' => $y->tarif_sewa * $total,
        ];

        DB::table('riwayat_mobils')->insert($data);

        return redirect()->route('home-user')->with('success', 'Rental Berhasil Tunggu Verisikasi dan Cek Status Rental Mobil');
    }
}

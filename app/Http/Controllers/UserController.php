<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'users' => DB::table('users')->where('level', 'pengguna')->get(),
        ];
        return view('Admin.User.index', $data);
    }

    public function tambah()
    {
        return view('Admin.User.tambah');
    }

    public function insert()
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
        return redirect()->route('user')->with('success', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'users' => DB::table('users')->where('id', $id)->first(),
        ];
        return view('Admin.User.edit', $data);
    }

    public function update($id)
    {
        Request()->validate([
            'name' => 'required',
            'username' => 'required',
            'telp' => 'required',
            'alamat' => 'required',
            'sim' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'username.required' => 'Username tidak boleh kosong',
            'telp.required' => 'No Telpon tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'sim.required' => 'No SIM tidak boleh kosong',
        ]);

        DB::table('users')->where('id', $id)->update([
            'name' => Request()->name,
            'username' => Request()->username,
            'telp' => Request()->telp,
            'alamat' => Request()->alamat,
            'sim' => Request()->sim,
        ]);
        return redirect()->route('user')->with('success', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect()->route('user')->with('success', 'Data Berhasil Dihapus');
    }
}

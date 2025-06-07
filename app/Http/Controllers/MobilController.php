<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    private $Mobil;
    public function __construct()
    {
        $this->Mobil = new Mobil();
    }
    public function index()
    {
        $data = [
            'mobils' => $this->Mobil->TampilData()
        ];
        return view('Admin.Mobil.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Mobil.tambah');
    }

    public function edit($id)
    {
        $data = [
            'mobils' => $this->Mobil->DetailData($id)
        ];
        return view('Admin.Mobil.edit', $data);
    }

    public function insert()
    {
        Request()->validate([
            'merek' =>'required',
            'model' =>'required',
            'nomor_plat' =>'required',
            'tarif_sewa' =>'required',
            'gambar' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'merek.required' => 'Merek Mobil Wajib Diisi..',
            'model.required' => 'Model Mobil Wajib Diisi..',
            'nomor_plat.required' => 'Nomor Plat Merek Wajib Diisi..',
            'tarif_sewa.required' => 'Tarif Sewa Wajib Diisi..',
            'gambar.required' => 'Gambar Wajib Diisi !!',
            'gambar.mimes' => 'Gambar Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->gambar;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('foto'), $fileName);

        $data = [
            'merek' => Request()->merek,
            'model' => Request()->model,
            'nomor_plat' => Request()->nomor_plat,
            'tarif_sewa' => Request()->tarif_sewa,
            'gambar' => $fileName,
        ];

        $this->Mobil->TambahData($data);
        return redirect()->route('mobil')->with('success', 'Data Mobil Berhasil Ditambahkan');
    }

    public function update($id)
    {
        Request()->validate([
            'merek' =>'required',
            'model' =>'required',
            'nomor_plat' =>'required',
            'tarif_sewa' =>'required',
            'gambar' => 'mimes:jpg,jpeg,png|max:1024',
        ], [
            'merek.required' => 'Merek Mobil Wajib Diisi..',
            'model.required' => 'Model Mobil Wajib Diisi..',
            'nomor_plat.required' => 'Nomor Plat Merek Wajib Diisi..',
            'tarif_sewa.required' => 'Tarif Sewa Wajib Diisi..',
            'gambar.mimes' => 'Gambar Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (!empty(Request()->gambar)) {
            $file = Request()->gambar;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('foto'), $fileName);

            $data = [
                'merek' => Request()->merek,
                'model' => Request()->model,
                'nomor_plat' => Request()->nomor_plat,
                'tarif_sewa' => Request()->tarif_sewa,
                'ketersediaan' => Request()->ketersediaan,
                'gambar' => $fileName,
            ];
        }else{
            $data = [
                'merek' => Request()->merek,
                'model' => Request()->model,
                'nomor_plat' => Request()->nomor_plat,
                'tarif_sewa' => Request()->tarif_sewa,
                'ketersediaan' => Request()->ketersediaan,
            ];
        }

        $this->Mobil->EditData($id, $data);
        return redirect()->route('mobil')->with('success', 'Data Mobil Berhasil Diedit');
    }

    public function delete($id)
    {
        $mobil = $this->Mobil->DetailData($id);
        if ($mobil->gambar <> "") {
            unlink(public_path('foto') . '/' . $mobil->gambar);
        }
        $this->Mobil->HapusData($id);
        return redirect()->route('mobil')->with('success', 'Data Mobil Berhasil Dihapus');
    }
}

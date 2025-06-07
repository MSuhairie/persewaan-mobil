<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\RiwayatMobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatMobilController extends Controller
{
    private $RiwayatMobil;
    public function __construct()
    {
        $this->RiwayatMobil = new RiwayatMobil();
    }
    public function index()
    {
        $data = [
            'riwayatmobils' => $this->RiwayatMobil->TampilData()
        ];
        return view('Admin.RiwayatMobil.index', $data);
    }

    public function tambah()
    {
        return view('Admin.RiwayatMobil.tambah');
    }

    public function edit($id)
    {
        $data = [
            'riwayatmobils' => $this->RiwayatMobil->DetailData($id)
        ];
        return view('Admin.RiwayatMobil.edit', $data);
    }

    public function update($id)
    {
        Request()->validate([
            'verifikasi' =>'required',
        ], [
            'verifikasi.required' => 'Verifikasi Wajib Dipilih..',
        ]);

        $x = DB::table('riwayat_mobils')->where('id', $id)->first();
        $y = DB::table('mobils')->where('id', $x->id_mobil)->first();

        $data = [
            'verifikasi' => Request()->verifikasi,
        ];

        if (Request()->verifikasi == 'diterima') {
            DB::table('mobils')->where('id', $y->id)->update(['ketersediaan' => 'Tidak Ada']);
            DB::table('riwayat_mobils')->where('id', $id)->update(['status' => 'Peminjaman']);
        }

        $this->RiwayatMobil->EditData($id, $data);
        return redirect()->route('riwayat-mobil')->with('success', 'Data Berhasil Diverifikasi');
    }

    public function update1($id)
    {
        Request()->validate([
            'tgl_selesai' =>'required',
        ], [
            'tgl_selesai.required' => 'Tanggal Selesai Wajib Diisi..',
        ]);

        $x = DB::table('riwayat_mobils')->where('id', $id)->first();
        $y = DB::table('mobils')->where('id', $x->id_mobil)->first();

        $tgl_mulai = new DateTime(Request()->tgl_mulai);
        $tgl_selesai = new DateTime(Request()->tgl_selesai);

        $diff = $tgl_selesai->getTimestamp() - $tgl_mulai->getTimestamp();

        $total = round($diff / (60 * 60 * 24));

        $data = [
            'tgl_selesai' => Request()->tgl_selesai,
            'status' => 'Pengembalian',
            'biaya_sewa' => $y->tarif_sewa * $total,
        ];

        // dd($data);

        DB::table('mobils')->where('id', $y->id)->update(['ketersediaan' => 'Ada']);

        $this->RiwayatMobil->EditData($id, $data);
        return redirect()->route('riwayat-mobil')->with('success', 'Data Mobil Berhasil Diedit');
    }

    public function delete($id)
    {
        $this->RiwayatMobil->HapusData($id);
        return redirect()->route('riwayat-mobil')->with('success', 'Data Mobil Berhasil Dihapus');
    }
}

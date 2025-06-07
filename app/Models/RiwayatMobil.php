<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatMobil extends Model
{
    public function TampilData()
    {
        return DB::table('riwayat_mobils')
        ->select('*', 'riwayat_mobils.id as id')
        ->join('mobils', 'riwayat_mobils.id_mobil', 'mobils.id')
        ->join('users', 'riwayat_mobils.id_user', 'users.id')
        ->get();
    }

    public function DetailData($id)
    {
        return DB::table('riwayat_mobils')
        ->select('*', 'riwayat_mobils.id as id')
        ->join('mobils', 'riwayat_mobils.id_mobil', 'mobils.id')
        ->join('users', 'riwayat_mobils.id_user', 'users.id')
        ->where('riwayat_mobils.id', $id)
        ->first();
    }

    public function TambahData($data)
    {
        DB::table('riwayat_mobils')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('riwayat_mobils')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('riwayat_mobils')->where('id', $id)->delete();
    }
}

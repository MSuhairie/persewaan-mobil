<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mobil extends Model
{
    public function TampilData()
    {
        return DB::table('mobils')->get();
    }

    public function DetailData($id)
    {
        return DB::table('mobils')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('mobils')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('mobils')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('mobils')->where('id', $id)->delete();
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'users' => DB::table('users')->where('level', 'pengguna')->count(),
            'mobils' => DB::table('mobils')->count(),
        ];
        return view('Admin.Home.index', $data);
    }
}

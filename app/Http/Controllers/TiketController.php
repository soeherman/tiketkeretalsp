<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tiket;

class TiketController extends Controller
{
    public function index()
    {
        $data = Tiket::all();
        return view('beranda', compact('data'));
    }

    public function pesan($id)
    {
        $d = Tiket::find($id);
        return view('pesan', compact('d'));
    }
}

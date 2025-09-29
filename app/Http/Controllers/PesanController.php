<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\Penumpang;
use App\Models\Pemesanan;


class PesanController extends Controller
{
    public function pesan(Request $request){
        $data = Tiket::find($request->id);
        $simpanpenumpang = new Penumpang();
        $simpanpenumpang->nama = $request->namapemesan;
        $simpanpenumpang->nohp = $request->nohp;
        $simpanpenumpang->save();

        $idpenumpang = $simpanpenumpang->id;

        $simpanpemesanan = new Pemesanan();
        $simpanpemesanan->penumpang_id = $idpenumpang;
        $simpanpemesanan->tiket_id = $data->id;
        $simpanpemesanan->tanggalpesan = now();
        $simpanpemesanan->jumlahpenumpang = $request->jumlahpenumpang;
        $simpanpemesanan->totalbayar = $data->harga * $request->jumlahpenumpang;
        $simpanpemesanan->tanggalberangkat = $data->tanggal;
        $simpanpemesanan->save();

        $idpemesanan = $simpanpemesanan->id;

        return redirect('cetaktiket/'.$idpemesanan);
    }

    public function pengecekan(Request $request)
    {
        $caripemesanan = Pemesanan::find($request->nomorpesanan);
        if($caripemesanan){
            return redirect('cetaktiket/'.$caripemesanan->id);
        }
        else{
            return redirect('cektiket');
        }
    }
    public function cetaktiket($id)
    {
        $data = Pemesanan::find($id);
        return view('cetakteiket2', compact('data'));
    }
}

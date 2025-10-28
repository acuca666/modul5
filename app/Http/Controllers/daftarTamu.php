<?php

namespace App\Http\Controllers;

use App\Models\Tamu;

use Illuminate\Http\Request;

class daftarTamu extends Controller
{
    public function formtamu()
    {
        return view('formtamu');
    }

    public function simpantamu(Request $request)
    {
        Tamu::create([
            'nama'=> $request->nama,
            'nomorkamar'=>$request->nomorkamar,
            'tanggalchekin'=>$request->tanggalchekin,
            'tanggalchekout'=>$request->tanggalchekout,
             'statuspembayaran'=>$request->statuspembayaran,
        
        ]);
        return " Data tamu berhasil disimpan!";
    }

    public function daftartamu()
    {
        $data = Tamu::all();
        return view('tamu',['tamu'=> $data]);
    }
}

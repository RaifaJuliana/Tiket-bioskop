<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TiketController extends Controller
{
    // Formulir pemesanan tiket (publik)
    public function formulirPemesanan()
    {
        return view('formulir_pemesanan');
    }

    // Proses pemesanan tiket oleh publik
    public function prosesPemesanan(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:tikets,email',
            'nomor_telepon' => 'required|regex:/^08[0-9]{8,12}$/',
        ]);
        $data['nomor_tiket'] = strtoupper('TIKET' . uniqid());
        $data['sudah_checkin'] = false;

        $tiket = \App\Models\Tiket::create($data);
        return view('berhasil_pesan', ['tiket' => $tiket]);
    }

    //
}

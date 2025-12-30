<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckinController extends Controller
{
    // Formulir check-in (admin)
    public function formulirCheckin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        return view('formulir_checkin');
    }

    // Proses check-in tiket (admin)
    public function prosesCheckin(\Illuminate\Http\Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $nomor_tiket = $request->input('nomor_tiket');
        $tiket = \App\Models\Tiket::where('nomor_tiket', $nomor_tiket)->first();
        if (!$tiket) {
            return back()->withErrors(['nomor_tiket' => 'Nomor tiket tidak ditemukan']);
        }
        if ($tiket->sudah_checkin) {
            return back()->withErrors(['nomor_tiket' => 'Tiket sudah digunakan untuk check-in']);
        }
        // Update status checkin
        $tiket->sudah_checkin = true;
        $tiket->save();
        \App\Models\Checkin::create([
            'tiket_id' => $tiket->id,
            'pengguna_id' => session('admin_id')
            'waktu_checkin' => now()
        ]);
        return view('berhasil_checkin', ['tiket' => $tiket]);
    }

    //
}

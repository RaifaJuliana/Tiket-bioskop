<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    // Daftar pemesan - admin
    public function daftarPemesan()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $tiket = \App\Models\Tiket::all();
        return view('daftar_pemesan', ['tiket' => $tiket]);
    }

    // Tampilkan form edit tiket
    public function formEditTiket($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $pesanan = \App\Models\Tiket::findOrFail($id);
        return view('edit_pemesanan', compact('pesanan'));
    }

    // Proses update tiket oleh admin
    public function updateTiket(\Illuminate\Http\Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $pesanan = \App\Models\Tiket::findOrFail($id);
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:tikets,email,' . $id,
            'nomor_telepon' => 'required|regex:/^08[0-9]{8,12}$/',
        ]);
        $pesanan->update($data);
        return redirect()->route('admin.daftar.pesanan')->with('status', 'Data pemesan berhasil diperbarui!');
    }

    // Hapus pesanan tiket (admin)
    public function hapusPemesanan($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $tiket = \App\Models\Tiket::findOrFail($id);
        $tiket->delete();
        return redirect()->route('admin.daftar.pesanan')->with('status', 'Tiket berhasil dihapus!');
    }

    // Laporan kehadiran
    public function laporanKehadiran()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login.admin');
        }
        $sudah = \App\Models\Tiket::where('sudah_checkin', true)->get();
        $belum = \App\Models\Tiket::where('sudah_checkin', false)->get();
        return view('laporan_kehadiran', ['sudah' => $sudah, 'belum' => $belum]);
    }

    //
}

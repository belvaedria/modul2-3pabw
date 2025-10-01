<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NavigasiController extends Controller
{
    // Fungsi ini untuk menampilkan halaman form navigasi
    public function index()
    {
        return view('navigasi.index'); // Mengarahkan ke view form
    }

    // Fungsi ini untuk memproses input titik awal dan tujuan
    public function cari(Request $request)
    {
        // Mengambil data dari input form
        $titik_awal = $request->input('titik_awal');
        $tujuan = $request->input('tujuan');

        // Jika salah satu input kosong, kembalikan ke form dengan pesan error
        if (empty($titik_awal) || empty($tujuan)) {
            return redirect('/navigasi')->with('error', 'Titik awal dan tujuan harus diisi!');
        }

        // Mengirim data input ke view 'hasil'
        return view('navigasi.hasil', compact('titik_awal', 'tujuan'));
    }
}

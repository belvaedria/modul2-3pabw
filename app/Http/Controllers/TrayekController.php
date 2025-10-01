<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrayekController extends Controller
{
    // Ini adalah simulasi database kita.
    private function getDataTrayek()
    {
        return [
            [
                'id' => 'stasiun-gunungbatu',
                'nama' => 'Stasiun Hall - Gunung Batu',
                'jalur_lewat' => 'Jl. Stasiun Timur -> Jl. Perintis Kemerdekaan -> Jl. Wastukencana -> Jl. Pajajaran -> Jl. Dr. Djunjunan (Pasteur) -> Jl. Gunung Batu',
                'gambar_peta' => 'https://via.placeholder.com/600x400.png?text=Peta+Trayek+Stasiun+-+Gunung+Batu'
            ],
            [
                'id' => 'cicaheum-ciroyom',
                'nama' => 'Cicaheum - Ciroyom',
                'jalur_lewat' => 'Terminal Cicaheum -> Jl. Ahmad Yani -> Jl. Kosambi -> Jl. Asia Afrika -> Jl. Sudirman -> Jl. Ciroyom',
                'gambar_peta' => 'https://via.placeholder.com/600x400.png?text=Peta+Trayek+Cicaheum+-+Ciroyom'
            ],
            [
                'id' => 'dago-kalapa',
                'nama' => 'Dago - Kalapa',
                'jalur_lewat' => 'Terminal Dago -> Jl. Ir. H. Djuanda -> Jl. Merdeka -> Jl. Lembong -> Jl. Tamblong -> Jl. Dewi Sartika -> Terminal Kalapa',
                'gambar_peta' => 'https://via.placeholder.com/600x400.png?text=Peta+Trayek+Dago+-+Kalapa'
            ]
        ];
    }

    // Fungsi untuk menampilkan halaman utama
    public function index()
    {
        $semua_trayek = $this->getDataTrayek();
        // Mengirim semua data trayek ke view
        return view('trayek.index', ['semua_trayek' => $semua_trayek]);
    }

    // Fungsi untuk menampilkan detail trayek yang dipilih
    public function show($id_trayek)
    {
        $semua_trayek = $this->getDataTrayek();
        $trayek_dipilih = null;

        // Cari trayek yang cocok berdasarkan ID dari URL
        foreach ($semua_trayek as $trayek) {
            if ($trayek['id'] == $id_trayek) {
                $trayek_dipilih = $trayek;
                break;
            }
        }
        
        // Jika trayek tidak ditemukan, hentikan proses (atau tampilkan halaman 404)
        if (!$trayek_dipilih) {
            abort(404);
        }

        // Kirim semua data trayek (untuk sidebar) dan data trayek yang dipilih (untuk konten)
        return view('trayek.index', [
            'semua_trayek' => $semua_trayek,
            'trayek_dipilih' => $trayek_dipilih
        ]);
    }

    // Fungsi untuk menampilkan halaman form edit
    public function edit($id_trayek)
    {
        $semua_trayek = $this->getDataTrayek();
        $trayek_dipilih = null;

        // Cari trayek yang cocok berdasarkan ID
        foreach ($semua_trayek as $trayek) {
            if ($trayek['id'] == $id_trayek) {
                $trayek_dipilih = $trayek;
                break;
            }
        }
        
        if (!$trayek_dipilih) {
            abort(404);
        }

        // Kirim data trayek yang akan di-edit ke view form edit
        return view('trayek.edit', ['trayek' => $trayek_dipilih]);
    }

    // Fungsi untuk "memproses" update
    public function update(Request $request, $id_trayek)
    {
        // Ambil data baru dari form
        $nama_trayek_baru = $request->input('nama');
        $jalur_lewat_baru = $request->input('jalur_lewat');

        // Tampilkan halaman konfirmasi bahwa data "berhasil diupdate"
        // Kita tidak benar-benar mengubah array karena ini hanya simulasi
        return "<h1>Simulasi Berhasil</h1>
                <p>Data untuk trayek dengan ID <strong>{$id_trayek}</strong> telah diupdate.</p>
                <p>Nama Baru: {$nama_trayek_baru}</p>
                <p>Jalur Lewat Baru: {$jalur_lewat_baru}</p>
                <a href='" . route('trayek.index') . "'>Kembali ke Daftar Trayek</a>";
    }

    // Fungsi untuk menampilkan halaman konfirmasi hapus
    public function confirmDelete($id_trayek)
    {
        // Tampilkan halaman konfirmasi sederhana
        return "<h1>Konfirmasi Hapus</h1>
                <p>Apakah Anda yakin ingin menghapus data trayek dengan ID: <strong>{$id_trayek}</strong>?</p>
                <form action='" . route('trayek.destroy', ['id_trayek' => $id_trayek]) . "' method='post' style='display:inline;'>
                    " . csrf_field() . "
                    <button type='submit'>Ya, Hapus</button>
                </form>
                <a href='" . route('trayek.index') . "'>Batal</a>";
    }

    // Fungsi untuk "memproses" hapus
    public function destroy($id_trayek)
    {
        // Tampilkan pesan bahwa data "berhasil dihapus"
        return "<h1>Simulasi Berhasil</h1>
                <p>Data untuk trayek dengan ID <strong>{$id_trayek}</strong> telah dihapus.</p>
                <a href='" . route('trayek.index') . "'>Kembali ke Daftar Trayek</a>";
    }
}
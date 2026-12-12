<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $jumlahPerJenis = Tanaman::jumlahPerJenis();

        return view('admin.dashboard', [
            'totalTanaman' => $jumlahPerJenis->sum(),
            'totalLokasi' => Tanaman::distinct()->count('lokasi_penanaman'),
            'rataRataUmur' => (int) round((float) Tanaman::avg('umur')),
            'jumlahPerJenis' => $jumlahPerJenis,
            'daftarJenis' => Tanaman::DAFTAR_JENIS,
            'tanamanTerbaru' => Tanaman::latest('id_tanaman')->take(5)->get(),
        ]);
    }
}

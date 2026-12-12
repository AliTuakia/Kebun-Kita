<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /**
     * Public landing page: plant catalogue with search and type filter.
     */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->input('cari', ''));
        $jenis = (string) $request->input('jenis', '');

        $daftarTanaman = Tanaman::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nama_tanaman', 'like', "%{$cari}%")
                        ->orWhere('lokasi_penanaman', 'like', "%{$cari}%");
                });
            })
            ->when(in_array($jenis, Tanaman::DAFTAR_JENIS, true), fn ($query) => $query->where('jenis', $jenis))
            ->orderBy('nama_tanaman')
            ->paginate(9)
            ->withQueryString();

        $jumlahPerJenis = Tanaman::jumlahPerJenis();

        return view('beranda.index', [
            'daftarTanaman' => $daftarTanaman,
            'cari' => $cari,
            'jenisAktif' => $jenis,
            'daftarJenis' => Tanaman::DAFTAR_JENIS,
            'jumlahPerJenis' => $jumlahPerJenis,
            'totalTanaman' => $jumlahPerJenis->sum(),
            'totalLokasi' => Tanaman::distinct()->count('lokasi_penanaman'),
        ]);
    }

    /**
     * Public detail page for one plant.
     */
    public function show(Tanaman $tanaman): View
    {
        $tanamanLain = Tanaman::where('jenis', $tanaman->jenis)
            ->where('id_tanaman', '!=', $tanaman->id_tanaman)
            ->orderBy('nama_tanaman')
            ->take(3)
            ->get();

        return view('beranda.detail', compact('tanaman', 'tanamanLain'));
    }
}

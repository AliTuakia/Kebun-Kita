<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use Illuminate\Database\Seeder;

class TanamanSeeder extends Seeder
{
    /**
     * Sample garden plants. Photos live in public/uploads/tanaman.
     */
    public function run(): void
    {
        $daftarTanaman = [
            ['seed-tomat.jpg', 'Tomat', 'Sayuran', 3, 'Bedeng A1 - Kebun Depan', 'Penyiraman Rutin'],
            ['seed-cabe-rawit.jpg', 'Cabe Rawit', 'Rempah', 4, 'Bedeng A2 - Kebun Depan', 'Pengendalian Hama'],
            ['seed-bayam.jpg', 'Bayam Hijau', 'Sayuran', 1, 'Bedeng B1 - Kebun Tengah', 'Penyiraman Rutin'],
            ['seed-kangkung.jpg', 'Kangkung Darat', 'Sayuran', 1, 'Bedeng B2 - Kebun Tengah', 'Penyiangan Gulma'],
            ['seed-selada.jpg', 'Selada Keriting', 'Sayuran', 2, 'Rak Hidroponik 1 - Green House', 'Pemupukan Berkala'],
            ['seed-terung.jpg', 'Terung Ungu', 'Sayuran', 5, 'Bedeng A3 - Kebun Depan', 'Pemupukan Berkala'],
            ['seed-jahe.jpg', 'Jahe Merah', 'Tanaman Obat', 8, 'Polybag Blok C - Kebun Belakang', 'Penyiangan Gulma'],
            ['seed-kunyit.jpg', 'Kunyit', 'Tanaman Obat', 9, 'Polybag Blok C - Kebun Belakang', 'Penyiangan Gulma'],
            ['seed-sereh.jpg', 'Sereh Wangi', 'Rempah', 14, 'Pagar Timur - Kebun Belakang', 'Pemangkasan'],
            ['seed-lidah-buaya.png', 'Lidah Buaya', 'Tanaman Obat', 18, 'Pot Teras - Area Pintu Masuk', 'Penyiraman Rutin'],
            ['seed-mawar.jpg', 'Mawar', 'Tanaman Hias', 24, 'Taman Bunga - Area Pintu Masuk', 'Pemangkasan'],
            ['seed-stroberi.jpg', 'Stroberi', 'Buah', 6, 'Rak Vertikal 2 - Green House', 'Pengendalian Hama'],
        ];

        foreach ($daftarTanaman as [$gambar, $nama, $jenis, $umur, $lokasi, $perawatan]) {
            Tanaman::create([
                'gambar' => $gambar,
                'nama_tanaman' => $nama,
                'jenis' => $jenis,
                'umur' => $umur,
                'lokasi_penanaman' => $lokasi,
                'jenis_perawatan' => $perawatan,
            ]);
        }
    }
}

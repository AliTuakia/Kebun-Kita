<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tanaman Kebun</title>
    <style>
        @page { margin: 28px 32px 48px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1c2420; }

        .kop { border-bottom: 2px solid #1b4332; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { font-size: 17px; margin: 0 0 2px; color: #1b4332; }
        .kop p { margin: 0; color: #4b5650; }

        .meta { width: 100%; margin-bottom: 10px; }
        .meta td { padding: 0; color: #4b5650; }
        .meta td.kanan { text-align: right; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th {
            background: #1b4332;
            color: #fff;
            font-size: 9px;
            text-transform: uppercase;
            padding: 7px 6px;
            text-align: left;
        }
        table.data td { border-bottom: 1px solid #dfe3dc; padding: 6px; vertical-align: middle; }
        table.data tr:nth-child(even) td { background: #f4f7f3; }
        table.data img { width: 54px; height: 42px; }
        .tengah { text-align: center; }

        .ringkasan { margin-top: 14px; color: #4b5650; }

        footer { position: fixed; bottom: -30px; left: 0; right: 0; font-size: 8.5px; color: #5f6a63; }
        footer .halaman:after { content: "Halaman " counter(page); }
    </style>
</head>
<body>
    <footer>
        <table style="width:100%"><tr>
            <td>Kebun Kita &middot; Laporan Data Tanaman Kebun &middot; NIM 251011700957</td>
            <td style="text-align:right"><span class="halaman"></span></td>
        </tr></table>
    </footer>

    <div class="kop">
        <h1>Laporan Data Tanaman Kebun</h1>
        <p>Kebun Kita &middot; UAS Rekayasa Web &middot; Program Studi Sistem Informasi, Universitas Pamulang</p>
    </div>

    <table class="meta">
        <tr>
            <td>Jumlah data: <strong>{{ $daftarTanaman->count() }} tanaman</strong></td>
            <td class="kanan">Dicetak: {{ $dicetakPada->translatedFormat('d F Y, H:i') }} WIB &middot; oleh {{ auth()->user()->name }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="tengah" style="width:24px">No</th>
                <th style="width:58px">ID Tanaman</th>
                <th style="width:62px">Gambar</th>
                <th>Nama Tanaman</th>
                <th>Jenis</th>
                <th style="width:80px">Umur</th>
                <th>Lokasi Penanaman</th>
                <th>Jenis Perawatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarTanaman as $tanaman)
                @php
                    // Photos live in the database, so they are inlined as data
                    // URIs. Falls back to the sample files under public/ for
                    // rows that still point at one.
                    $berkas = $tanaman->berkasGambar;
                    $pathGambar = public_path(\App\Models\Tanaman::UPLOAD_DIR.'/'.$tanaman->gambar);

                    $sumberGambar = match (true) {
                        $berkas !== null => 'data:'.$berkas->mime.';base64,'.base64_encode($berkas->data),
                        is_file($pathGambar) => $pathGambar,
                        default => null,
                    };
                @endphp
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $tanaman->kode }}</td>
                    <td>
                        @if ($sumberGambar !== null)
                            <img src="{{ $sumberGambar }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $tanaman->nama_tanaman }}</strong></td>
                    <td>{{ $tanaman->jenis }}</td>
                    <td>{{ $tanaman->umur_label }}</td>
                    <td>{{ $tanaman->lokasi_penanaman }}</td>
                    <td>{{ $tanaman->jenis_perawatan }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="tengah">Belum ada data tanaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

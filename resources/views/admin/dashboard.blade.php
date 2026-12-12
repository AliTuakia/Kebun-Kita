@extends('layouts.admin')

@section('title', 'Dashboard')

@section('extra-css')
    .stat-card { display: flex; align-items: center; gap: 1rem; }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: var(--color-accent-bg);
        color: var(--color-accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .stat-value { font-size: 1.6rem; font-weight: 700; line-height: 1.1; font-variant-numeric: tabular-nums; }
    .stat-label { font-size: .82rem; color: var(--color-ink-muted); }
    .panel-title { font-size: 1rem; font-weight: 600; margin-bottom: 1.25rem; }
    .bar-row { display: grid; grid-template-columns: 110px 1fr 32px; align-items: center; gap: .75rem; margin-bottom: .85rem; font-size: .86rem; }
    .bar-track { height: 10px; background: var(--color-bg); border-radius: 999px; overflow: hidden; }
    .bar-fill { height: 100%; background: var(--color-accent); border-radius: 999px; }
    .bar-value { text-align: right; font-weight: 600; font-variant-numeric: tabular-nums; }
    .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: var(--color-bg); }
@endsection

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="text-secondary mb-0 small">Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan data kebun saat ini.</p>
    </div>
    <a href="{{ route('tanaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Tanaman</a>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['bi-flower2', $totalTanaman, 'Total tanaman'],
        ['bi-tags', $jumlahPerJenis->count(), 'Jenis terisi dari '.count($daftarJenis)],
        ['bi-geo-alt', $totalLokasi, 'Lokasi penanaman'],
        ['bi-hourglass-split', $rataRataUmur.' bln', 'Rata-rata umur'],
    ] as [$ikon, $nilai, $label])
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat-card">
                <span class="stat-icon"><i class="bi {{ $ikon }}" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-value">{{ $nilai }}</div>
                    <div class="stat-label">{{ $label }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <h2 class="panel-title">Jumlah Tanaman per Jenis</h2>
            @php($jumlahTerbanyak = max(1, $jumlahPerJenis->max() ?? 1))
            @foreach ($daftarJenis as $jenis)
                @php($jumlah = $jumlahPerJenis[$jenis] ?? 0)
                <div class="bar-row">
                    <span>{{ $jenis }}</span>
                    <div class="bar-track" role="presentation">
                        <div class="bar-fill" style="width: {{ $jumlah / $jumlahTerbanyak * 100 }}%"></div>
                    </div>
                    <span class="bar-value">{{ $jumlah }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="panel-title mb-0">Tanaman Terbaru</h2>
                <a href="{{ route('tanaman.index') }}" class="small fw-medium text-decoration-none">Lihat semua &rarr;</a>
            </div>
            @if ($tanamanTerbaru->isEmpty())
                <p class="text-secondary mb-0">Belum ada data tanaman. <a href="{{ route('tanaman.create') }}">Tambah data pertama</a>.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody>
                            @foreach ($tanamanTerbaru as $tanaman)
                                <tr>
                                    <td style="width:56px"><img src="{{ $tanaman->gambar_url }}" alt="" class="thumb"></td>
                                    <td>
                                        <div class="fw-semibold">{{ $tanaman->nama_tanaman }}</div>
                                        <div class="small text-secondary">{{ $tanaman->kode }} &middot; {{ $tanaman->jenis }}</div>
                                    </td>
                                    <td class="small text-secondary d-none d-md-table-cell">{{ $tanaman->lokasi_penanaman }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('tanaman.edit', $tanaman) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

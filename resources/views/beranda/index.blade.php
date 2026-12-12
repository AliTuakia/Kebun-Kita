@extends('layouts.public')

@section('title', 'Kebun Kita - Data Tanaman Kebun')

@php
    $fotoCadangan = "this.onerror=null;this.src='data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22800%22 height=%22600%22%3E%3Crect fill=%22%23e3e2d9%22 width=%22800%22 height=%22600%22/%3E%3Ctext fill=%22%235f6a63%22 font-family=%22sans-serif%22 font-size=%2228%22 text-anchor=%22middle%22 x=%22400%22 y=%22310%22%3EFoto tidak tersedia%3C/text%3E%3C/svg%3E';";
@endphp

@section('extra-css')
    .hero { padding: 4rem 0 3rem; }
    .hero-title {
        font-family: var(--font-serif);
        font-size: clamp(2.1rem, 4.5vw, 3.1rem);
        font-weight: 700;
        line-height: 1.12;
        letter-spacing: -0.02em;
        margin-bottom: 1rem;
    }
    .hero-sub {
        font-size: 1.05rem;
        color: var(--color-ink-light);
        max-width: 520px;
        line-height: 1.65;
        margin-bottom: 2rem;
    }
    .hero-stats {
        display: flex;
        gap: 2.5rem;
        flex-wrap: wrap;
    }
    .hero-stat-value {
        font-family: var(--font-serif);
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-accent-dark);
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }
    .hero-stat-label {
        font-size: .82rem;
        color: var(--color-ink-muted);
        margin-top: .35rem;
    }
    .hero-collage {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        grid-template-rows: 1fr 1fr;
        gap: .75rem;
        height: 380px;
    }
    .hero-collage img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        background: var(--color-border);
    }
    .hero-collage img:first-child { grid-row: span 2; }
    @media (max-width: 991.98px) {
        .hero-collage { height: 260px; }
    }

    .koleksi-head {
        padding: 2.5rem 0 1.5rem;
        border-top: 1px solid var(--color-border);
    }
    .section-title {
        font-family: var(--font-serif);
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: .35rem;
    }
    .section-sub { color: var(--color-ink-light); margin-bottom: 1.5rem; }

    .filter-bar {
        display: flex;
        gap: 1rem;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    .chip-list { display: flex; gap: .5rem; flex-wrap: wrap; }
    .chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        border: 1px solid var(--color-border);
        background: var(--color-surface);
        color: var(--color-ink-light);
        border-radius: 999px;
        padding: .45rem .95rem;
        font-size: .85rem;
        font-weight: 500;
        min-height: 44px;
    }
    .chip:hover { border-color: var(--color-accent); color: var(--color-accent); }
    .chip.active {
        background: var(--color-accent-dark);
        border-color: var(--color-accent-dark);
        color: #fff;
    }
    .chip-count {
        font-size: .75rem;
        opacity: .75;
        font-variant-numeric: tabular-nums;
    }
    .search-bar { display: flex; gap: .5rem; min-width: 280px; flex: 0 1 380px; }
    .search-bar input {
        flex: 1;
        min-width: 0;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        padding: .55rem .9rem;
        font-size: .9rem;
        min-height: 44px;
        background: var(--color-surface);
        color: var(--color-ink);
    }
    .search-bar input:focus { outline: none; border-color: var(--color-accent); box-shadow: 0 0 0 3px rgba(45,106,79,.15); }
    .search-bar button {
        background: var(--color-ink);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: .55rem 1.1rem;
        font-size: .875rem;
        font-weight: 500;
        min-height: 44px;
    }
    .search-bar button:hover { background: var(--color-accent-dark); }
    .search-meta {
        margin-top: 1rem;
        font-size: .85rem;
        color: var(--color-ink-muted);
    }

    .plant-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.75rem;
        padding: 1.5rem 0 2.5rem;
    }
    @media (max-width: 991.98px) { .plant-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575.98px) {
        .plant-grid { grid-template-columns: 1fr; }
        .search-bar { min-width: 0; flex-basis: 100%; }
    }

    .plant-card {
        display: flex;
        flex-direction: column;
        background: var(--color-surface);
        border: 1px solid var(--color-border-light);
        border-radius: 8px;
        overflow: hidden;
        color: var(--color-ink);
        transition: box-shadow .2s ease, transform .2s ease;
    }
    .plant-card:hover {
        box-shadow: 0 6px 22px rgba(28,36,32,.08);
        transform: translateY(-2px);
        border-color: var(--color-accent);
        color: var(--color-ink);
    }
    .plant-card-img { position: relative; aspect-ratio: 4 / 3; background: var(--color-border); overflow: hidden; }
    .plant-card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .plant-card-badge {
        position: absolute;
        top: .75rem;
        left: .75rem;
        background: rgba(255,255,255,.94);
        color: var(--color-accent-dark);
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .03em;
        border-radius: 999px;
        padding: .25rem .65rem;
    }
    .plant-card-body { padding: 1.1rem 1.25rem 1.25rem; display: flex; flex-direction: column; flex: 1; }
    .plant-card-name {
        font-family: var(--font-serif);
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: .75rem;
    }
    .plant-meta { list-style: none; padding: 0; margin: 0; display: grid; gap: .45rem; }
    .plant-meta li { display: flex; gap: .55rem; font-size: .86rem; color: var(--color-ink-light); }
    .plant-meta i { color: var(--color-accent); width: 1rem; flex-shrink: 0; }

    .pagination-wrap { display: flex; justify-content: center; padding-bottom: 1rem; }
    .pagination-wrap .page-link { color: var(--color-ink-light); }
    .pagination-wrap .page-item.active .page-link { background: var(--color-accent-dark); border-color: var(--color-accent-dark); color: #fff; }

    .empty-state {
        text-align: center;
        padding: 3.5rem 1rem;
        color: var(--color-ink-muted);
        background: var(--color-surface);
        border: 1px dashed var(--color-border);
        border-radius: 8px;
        margin: 1.5rem 0 2.5rem;
    }
    .empty-state i { font-size: 2rem; color: var(--color-accent); }
    .empty-state h3 { font-family: var(--font-serif); color: var(--color-ink); margin: .75rem 0 .5rem; font-size: 1.35rem; }

    .care-section { padding: 3rem 0 1rem; border-top: 1px solid var(--color-border); }
    .care-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; }
    .care-item { padding: 1.25rem; background: var(--color-surface); border: 1px solid var(--color-border-light); border-radius: 8px; }
    .care-item i { font-size: 1.4rem; color: var(--color-soil); }
    .care-item h3 { font-size: 1rem; font-weight: 600; margin: .75rem 0 .4rem; }
    .care-item p { font-size: .86rem; color: var(--color-ink-light); line-height: 1.6; margin-bottom: 0; }
@endsection

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center gx-4 gy-5 gx-lg-5">
            <div class="col-lg-6">
                <h1 class="hero-title">Semua yang tumbuh di Kebun Kita, tercatat rapi.</h1>
                <p class="hero-sub">Lihat jenis, umur, lokasi bedeng, dan cara perawatan setiap tanaman. Data ini dikelola langsung oleh pengurus kebun.</p>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-value">{{ $totalTanaman }}</div>
                        <div class="hero-stat-label">Tanaman tercatat</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">{{ $jumlahPerJenis->count() }}</div>
                        <div class="hero-stat-label">Jenis tanaman</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">{{ $totalLokasi }}</div>
                        <div class="hero-stat-label">Lokasi penanaman</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                @php($fotoHero = $daftarTanaman->take(3))
                @if ($fotoHero->count() === 3)
                    <div class="hero-collage">
                        @foreach ($fotoHero as $tanaman)
                            <img src="{{ $tanaman->gambar_url }}"
                                 alt="Foto {{ $tanaman->nama_tanaman }}"
                                 width="800"
                                 height="600"
                                 @if ($loop->first) fetchpriority="high" @endif
                                 onerror="{{ $fotoCadangan }}">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section id="koleksi" class="koleksi-head">
    <div class="container">
        <h2 class="section-title">Koleksi Tanaman</h2>
        <p class="section-sub">Pilih jenis atau cari berdasarkan nama tanaman dan lokasinya. Klik kartu untuk membuka halaman detailnya.</p>

        <div class="filter-bar">
            <nav class="chip-list" aria-label="Filter jenis tanaman">
                <a href="{{ route('beranda', array_filter(['cari' => $cari])) }}#koleksi" class="chip {{ $jenisAktif === '' ? 'active' : '' }}">
                    Semua <span class="chip-count">{{ $totalTanaman }}</span>
                </a>
                @foreach ($daftarJenis as $jenis)
                    <a href="{{ route('beranda', array_filter(['jenis' => $jenis, 'cari' => $cari])) }}#koleksi"
                       class="chip {{ $jenisAktif === $jenis ? 'active' : '' }}">
                        {{ $jenis }} <span class="chip-count">{{ $jumlahPerJenis[$jenis] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>

            <form action="{{ route('beranda') }}#koleksi" method="GET" class="search-bar" role="search">
                @if ($jenisAktif !== '')
                    <input type="hidden" name="jenis" value="{{ $jenisAktif }}">
                @endif
                <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau lokasi..." aria-label="Cari tanaman">
                <button type="submit">Cari</button>
            </form>
        </div>

        <p class="search-meta">
            {{ $daftarTanaman->total() }} tanaman ditampilkan
            @if ($cari !== '' || $jenisAktif !== '')
                &middot; <a href="{{ route('beranda') }}#koleksi">Hapus filter</a>
            @endif
        </p>

        @if ($daftarTanaman->count())
            <div class="plant-grid">
                @foreach ($daftarTanaman as $tanaman)
                    <a class="plant-card" href="{{ route('tanaman.show', $tanaman) }}">
                        <div class="plant-card-img">
                            <img src="{{ $tanaman->gambar_url }}" alt="Foto {{ $tanaman->nama_tanaman }}" width="800" height="600" loading="lazy" onerror="{{ $fotoCadangan }}">
                            <span class="plant-card-badge">{{ $tanaman->jenis }}</span>
                        </div>
                        <div class="plant-card-body">
                            <h3 class="plant-card-name">{{ $tanaman->nama_tanaman }}</h3>
                            <ul class="plant-meta">
                                <li><i class="bi bi-hourglass-split" aria-hidden="true"></i><span>Umur {{ $tanaman->umur_label }}</span></li>
                                <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ $tanaman->lokasi_penanaman }}</span></li>
                                <li><i class="bi bi-heart-pulse" aria-hidden="true"></i><span>{{ $tanaman->jenis_perawatan }}</span></li>
                            </ul>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($daftarTanaman->hasPages())
                <div class="pagination-wrap">
                    {{ $daftarTanaman->fragment('koleksi')->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="bi bi-search" aria-hidden="true"></i>
                <h3>Tanaman tidak ditemukan</h3>
                <p class="mb-0">Coba kata kunci lain atau <a href="{{ route('beranda') }}#koleksi">tampilkan semua tanaman</a>.</p>
            </div>
        @endif
    </div>
</section>

<section id="perawatan" class="care-section">
    <div class="container">
        <h2 class="section-title">Cara Kami Merawat Kebun</h2>
        <p class="section-sub">Setiap tanaman punya jenis perawatan utama. Ini yang dilakukan pengurus kebun untuk masing-masing.</p>
        <div class="care-grid">
            @foreach (\App\Models\Tanaman::KETERANGAN_PERAWATAN as $perawatan => [$ikon, $keterangan])
                <div class="care-item">
                    <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                    <h3>{{ $perawatan }}</h3>
                    <p>{{ $keterangan }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

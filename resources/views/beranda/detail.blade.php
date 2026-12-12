@extends('layouts.public')

@section('title', $tanaman->nama_tanaman.' - Kebun Kita')

@php
    $fotoCadangan = "this.onerror=null;this.src='data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22800%22 height=%22600%22%3E%3Crect fill=%22%23e3e2d9%22 width=%22800%22 height=%22600%22/%3E%3Ctext fill=%22%235f6a63%22 font-family=%22sans-serif%22 font-size=%2228%22 text-anchor=%22middle%22 x=%22400%22 y=%22310%22%3EFoto tidak tersedia%3C/text%3E%3C/svg%3E';";

    [$ikonPerawatan, $keteranganPerawatan] = \App\Models\Tanaman::KETERANGAN_PERAWATAN[$tanaman->jenis_perawatan]
        ?? ['bi-heart-pulse', 'Perawatan dicatat oleh pengurus kebun.'];
@endphp

@section('extra-css')
    .detail-wrap { padding: 2rem 0 1rem; }
    .detail-crumb { font-size: .85rem; color: var(--color-ink-light); margin-bottom: 1.5rem; }
    .detail-crumb a { color: var(--color-ink-light); }
    .detail-crumb a:hover { color: var(--color-accent); }

    .detail-foto {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        border-radius: 10px;
        background: var(--color-border);
        display: block;
    }

    .detail-jenis {
        display: inline-block;
        font-size: .85rem;
        font-weight: 600;
        color: var(--color-accent-dark);
        background: var(--color-accent-bg);
        border-radius: 999px;
        padding: .3rem .85rem;
        margin-bottom: .75rem;
    }
    .detail-nama {
        font-family: var(--font-serif);
        font-size: clamp(1.9rem, 4vw, 2.6rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
        margin-bottom: 1.5rem;
    }

    .detail-fakta { margin: 0 0 2rem; display: grid; gap: 1px; background: var(--color-border); border: 1px solid var(--color-border); border-radius: 8px; overflow: hidden; }
    .detail-fakta > div { display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; background: var(--color-surface); padding: .85rem 1.1rem; }
    .detail-fakta dt { font-size: .85rem; font-weight: 400; color: var(--color-ink-muted); }
    .detail-fakta dd { margin: 0; font-weight: 600; text-align: right; }

    .detail-rawat { background: var(--color-surface); border: 1px solid var(--color-border-light); border-radius: 8px; padding: 1.25rem; }
    .detail-rawat i { font-size: 1.4rem; color: var(--color-soil); }
    .detail-rawat h2 { font-size: 1.05rem; font-weight: 600; margin: .6rem 0 .4rem; }
    .detail-rawat p { font-size: .9rem; color: var(--color-ink-light); line-height: 1.65; margin: 0; }

    .lain-section { padding: 3rem 0 1rem; border-top: 1px solid var(--color-border); margin-top: 3rem; }
    .lain-title { font-family: var(--font-serif); font-size: 1.5rem; font-weight: 700; margin-bottom: 1.25rem; }
    .lain-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
    @media (max-width: 767.98px) { .lain-grid { grid-template-columns: 1fr; } }

    .lain-card {
        display: flex;
        gap: .9rem;
        align-items: center;
        background: var(--color-surface);
        border: 1px solid var(--color-border-light);
        border-radius: 8px;
        padding: .75rem;
        color: var(--color-ink);
        transition: border-color .2s ease;
    }
    .lain-card:hover { border-color: var(--color-accent); color: var(--color-ink); }
    .lain-card img { width: 64px; height: 64px; object-fit: cover; border-radius: 6px; flex-shrink: 0; background: var(--color-border); }
    .lain-card .lain-nama { display: block; font-weight: 600; }
    .lain-card .lain-lokasi { display: block; font-size: .82rem; color: var(--color-ink-muted); }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        min-height: 44px;
        padding: .6rem 1.1rem;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background: var(--color-surface);
        color: var(--color-ink-light);
        font-size: .9rem;
        font-weight: 500;
    }
    .btn-kembali:hover { border-color: var(--color-accent); color: var(--color-accent); }
@endsection

@section('content')
<section class="detail-wrap">
    <div class="container">
        <nav class="detail-crumb" aria-label="breadcrumb">
            <a href="{{ route('beranda') }}">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('beranda', ['jenis' => $tanaman->jenis]) }}#koleksi">{{ $tanaman->jenis }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ $tanaman->nama_tanaman }}</span>
        </nav>

        <div class="row gx-4 gx-lg-5 gy-4">
            <div class="col-lg-6">
                <img class="detail-foto"
                     src="{{ $tanaman->gambar_url }}"
                     alt="Foto {{ $tanaman->nama_tanaman }}"
                     width="800"
                     height="600"
                     fetchpriority="high"
                     onerror="{{ $fotoCadangan }}">
            </div>

            <div class="col-lg-6">
                <span class="detail-jenis">{{ $tanaman->jenis }}</span>
                <h1 class="detail-nama">{{ $tanaman->nama_tanaman }}</h1>

                <dl class="detail-fakta">
                    <div><dt>ID Tanaman</dt><dd>{{ $tanaman->kode }}</dd></div>
                    <div><dt>Umur</dt><dd>{{ $tanaman->umur_label }}</dd></div>
                    <div><dt>Lokasi Penanaman</dt><dd>{{ $tanaman->lokasi_penanaman }}</dd></div>
                    <div><dt>Jenis Perawatan</dt><dd>{{ $tanaman->jenis_perawatan }}</dd></div>
                </dl>

                <div class="detail-rawat">
                    <i class="bi {{ $ikonPerawatan }}" aria-hidden="true"></i>
                    <h2>Perawatan: {{ $tanaman->jenis_perawatan }}</h2>
                    <p>{{ $keteranganPerawatan }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="lain-section">
    <div class="container">
        @if ($tanamanLain->isEmpty())
            <h2 class="lain-title">Tanaman {{ $tanaman->jenis }} lainnya</h2>
            <p class="text-muted mb-4">Belum ada tanaman {{ strtolower($tanaman->jenis) }} lain yang tercatat.</p>
        @else
            <h2 class="lain-title">Tanaman {{ $tanaman->jenis }} lainnya</h2>
            <div class="lain-grid mb-4">
                @foreach ($tanamanLain as $lain)
                    <a class="lain-card" href="{{ route('tanaman.show', $lain) }}">
                        <img src="{{ $lain->gambar_url }}" alt="Foto {{ $lain->nama_tanaman }}" width="64" height="64" loading="lazy" onerror="{{ $fotoCadangan }}">
                        <span>
                            <span class="lain-nama">{{ $lain->nama_tanaman }}</span>
                            <span class="lain-lokasi">{{ $lain->lokasi_penanaman }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif

        <a href="{{ route('beranda') }}#koleksi" class="btn-kembali">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke koleksi tanaman
        </a>
    </div>
</section>
@endsection

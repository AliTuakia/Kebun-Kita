@extends('layouts.public')

@section('title', 'Halaman tidak ditemukan - Kebun Kita')

@section('extra-css')
    .galat { max-width: 520px; margin: 0 auto; padding: 5rem 1rem; text-align: center; }
    .galat i { font-size: 2.75rem; color: var(--color-accent); }
    .galat h1 { font-family: var(--font-serif); font-size: 1.9rem; font-weight: 700; margin: 1rem 0 .5rem; }
    .galat p { color: var(--color-ink-light); line-height: 1.65; margin-bottom: 1.75rem; }
    .galat .btn-nav { min-height: 44px; }
@endsection

@section('content')
<div class="galat">
    <i class="bi bi-signpost-split" aria-hidden="true"></i>
    <h1>Halaman ini tidak ada</h1>
    <p>Alamat yang Anda buka tidak cocok dengan halaman mana pun di Kebun Kita. Mungkin data tanamannya sudah dihapus, atau alamatnya salah ketik.</p>
    <a href="{{ route('beranda') }}" class="btn-nav"><i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>
</div>
@endsection

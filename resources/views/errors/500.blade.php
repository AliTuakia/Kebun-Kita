@extends('layouts.public')

@section('title', 'Terjadi kesalahan - Kebun Kita')

@section('extra-css')
    .galat { max-width: 520px; margin: 0 auto; padding: 5rem 1rem; text-align: center; }
    .galat i { font-size: 2.75rem; color: var(--color-soil); }
    .galat h1 { font-family: var(--font-serif); font-size: 1.9rem; font-weight: 700; margin: 1rem 0 .5rem; }
    .galat p { color: var(--color-ink-light); line-height: 1.65; margin-bottom: 1.75rem; }
    .galat .btn-nav { min-height: 44px; }
@endsection

@section('content')
<div class="galat">
    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
    <h1>Terjadi kesalahan di server</h1>
    <p>Permintaan Anda gagal diproses. Silakan muat ulang halaman ini. Jika masih gagal, periksa log aplikasi di <code>storage/logs/laravel.log</code>.</p>
    <a href="{{ route('beranda') }}" class="btn-nav"><i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>
</div>
@endsection

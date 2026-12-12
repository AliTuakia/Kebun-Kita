@extends('layouts.admin')

@section('title', 'Tambah Tanaman')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Data Tanaman</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tanaman.index') }}">Data Tanaman</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="panel">
    <form action="{{ route('tanaman.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.tanaman._form')
    </form>
</div>
@endsection

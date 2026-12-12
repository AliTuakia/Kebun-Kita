@extends('layouts.admin')

@section('title', 'Data Tanaman')

@section('extra-head')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endsection

@section('extra-css')
    .thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; background: var(--color-bg); }
    #tabelTanaman th { font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; color: var(--color-ink-muted); font-weight: 600; white-space: nowrap; }
    #tabelTanaman td { font-size: .88rem; }
    .badge-jenis { background: var(--color-accent-bg); color: var(--color-accent-dark); font-weight: 600; }
    .aksi { display: flex; gap: .5rem; justify-content: flex-end; flex-wrap: nowrap; }
    .btn-aksi { width: 44px; height: 44px; display: inline-flex; align-items: center; justify-content: center; padding: 0; }
    .page-item.active .page-link { background-color: var(--color-accent); border-color: var(--color-accent); }
    .page-link { color: var(--color-accent); }
@endsection

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data Tanaman</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Tanaman</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('tanaman.pdf') }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Export PDF</a>
        <a href="{{ route('tanaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Data</a>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table id="tabelTanaman" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Tanaman</th>
                    <th>Gambar</th>
                    <th>Nama Tanaman</th>
                    <th>Jenis</th>
                    <th>Umur</th>
                    <th>Lokasi Penanaman</th>
                    <th>Jenis Perawatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarTanaman as $tanaman)
                    <tr>
                        <td></td>
                        <td class="fw-medium text-nowrap" data-order="{{ $tanaman->id_tanaman }}">{{ $tanaman->kode }}</td>
                        <td><img src="{{ $tanaman->gambar_url }}" alt="Foto {{ $tanaman->nama_tanaman }}" class="thumb" loading="lazy"></td>
                        <td class="fw-semibold">{{ $tanaman->nama_tanaman }}</td>
                        <td><span class="badge badge-jenis">{{ $tanaman->jenis }}</span></td>
                        <td data-order="{{ $tanaman->umur }}">{{ $tanaman->umur_label }}</td>
                        <td>{{ $tanaman->lokasi_penanaman }}</td>
                        <td>{{ $tanaman->jenis_perawatan }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('tanaman.edit', $tanaman) }}" class="btn btn-sm btn-warning btn-aksi" title="Edit" aria-label="Edit {{ $tanaman->nama_tanaman }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-danger btn-aksi"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapusModal"
                                        data-nama="{{ $tanaman->nama_tanaman }}"
                                        data-url="{{ route('tanaman.destroy', $tanaman) }}"
                                        title="Hapus"
                                        aria-label="Hapus {{ $tanaman->nama_tanaman }}">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formHapus" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="hapusModalLabel">Hapus data tanaman?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Data <strong id="hapusNama"></strong> beserta gambarnya akan dihapus permanen dan tidak bisa dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extra-js')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/id.js') }}"></script>
<script>
    $(function () {
        var tabel = new DataTable('#tabelTanaman', {
            language: window.DATATABLES_ID,
            order: [[1, 'desc']],
            autoWidth: false,
            pageLength: 10,
            columnDefs: [
                { targets: 0, orderable: false, searchable: false, width: '40px' },
                { targets: [2, 8], orderable: false, searchable: false }
            ]
        });

        tabel.on('draw.dt', function () {
            var info = tabel.page.info();
            tabel.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function (cell, i) {
                cell.textContent = info.start + i + 1;
            });
        }).draw();

        document.getElementById('hapusModal').addEventListener('show.bs.modal', function (event) {
            var tombol = event.relatedTarget;
            document.getElementById('hapusNama').textContent = tombol.dataset.nama;
            document.getElementById('formHapus').action = tombol.dataset.url;
        });
    });
</script>
@endsection

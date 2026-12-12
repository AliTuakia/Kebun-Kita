@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>Data belum bisa disimpan. Periksa isian berikut:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <label for="gambar" class="form-label fw-semibold">Gambar @if (! $tanaman->exists)<span class="text-danger">*</span>@endif</label>
        <div class="preview-box mb-2">
            <img id="previewGambar"
                 src="{{ $tanaman->exists ? $tanaman->gambar_url : '' }}"
                 alt="Pratinjau gambar tanaman"
                 class="{{ $tanaman->exists ? '' : 'd-none' }}">
            <div id="previewKosong" class="preview-empty {{ $tanaman->exists ? 'd-none' : '' }}">
                <i class="bi bi-image" aria-hidden="true"></i>
                <span>Belum ada gambar</span>
            </div>
        </div>
        <input type="file"
               id="gambar"
               name="gambar"
               accept=".jpg,.jpeg,.png,.webp"
               class="form-control @error('gambar') is-invalid @enderror"
               aria-describedby="gambarHelp">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div id="gambarHelp" class="form-text">
            JPG, PNG, atau WEBP, maksimal 2 MB.
            @if ($tanaman->exists) Kosongkan jika tidak ingin mengganti gambar. @endif
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3">
            @if ($tanaman->exists)
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="kode">ID Tanaman</label>
                    <input type="text" id="kode" class="form-control" value="{{ $tanaman->kode }}" readonly disabled>
                </div>
            @endif

            <div class="{{ $tanaman->exists ? 'col-md-8' : 'col-12' }}">
                <label for="nama_tanaman" class="form-label fw-semibold">Nama Tanaman <span class="text-danger">*</span></label>
                <input type="text"
                       id="nama_tanaman"
                       name="nama_tanaman"
                       value="{{ old('nama_tanaman', $tanaman->nama_tanaman) }}"
                       maxlength="100"
                       placeholder="Contoh: Cabe Rawit"
                       class="form-control @error('nama_tanaman') is-invalid @enderror">
                @error('nama_tanaman')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="jenis" class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih jenis --</option>
                    @foreach ($daftarJenis as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis', $tanaman->jenis) === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
                @error('jenis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="umur" class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                <div class="input-group has-validation">
                    <input type="number"
                           id="umur"
                           name="umur"
                           value="{{ old('umur', $tanaman->umur) }}"
                           min="0"
                           max="600"
                           step="1"
                           inputmode="numeric"
                           placeholder="Contoh: 4"
                           class="form-control @error('umur') is-invalid @enderror">
                    <span class="input-group-text">bulan</span>
                    @error('umur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-12">
                <label for="lokasi_penanaman" class="form-label fw-semibold">Lokasi Penanaman <span class="text-danger">*</span></label>
                <input type="text"
                       id="lokasi_penanaman"
                       name="lokasi_penanaman"
                       value="{{ old('lokasi_penanaman', $tanaman->lokasi_penanaman) }}"
                       maxlength="150"
                       placeholder="Contoh: Bedeng A1 - Kebun Depan"
                       class="form-control @error('lokasi_penanaman') is-invalid @enderror">
                @error('lokasi_penanaman')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="jenis_perawatan" class="form-label fw-semibold">Jenis Perawatan <span class="text-danger">*</span></label>
                <select id="jenis_perawatan" name="jenis_perawatan" class="form-select @error('jenis_perawatan') is-invalid @enderror">
                    <option value="">-- Pilih jenis perawatan --</option>
                    @foreach ($daftarPerawatan as $perawatan)
                        <option value="{{ $perawatan }}" @selected(old('jenis_perawatan', $tanaman->jenis_perawatan) === $perawatan)>{{ $perawatan }}</option>
                    @endforeach
                </select>
                @error('jenis_perawatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('tanaman.index') }}" class="btn btn-light">Batal</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1" aria-hidden="true"></i>{{ $tanaman->exists ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
</div>

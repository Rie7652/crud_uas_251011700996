@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Koleksi</h2>
    <p class="text-muted">Perbarui data koleksi museum.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.koleksi.update', $koleksi->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Gambar Koleksi</label>

                @if ($koleksi->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $koleksi->gambar) }}"
                             alt="{{ $koleksi->nama_koleksi }}"
                             width="150">
                    </div>
                @endif

                <input type="file" name="gambar" class="form-control"
                       accept="image/jpeg,image/png">

                @error('gambar')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Koleksi</label>
                <input type="text"
                       name="nama_koleksi"
                       class="form-control"
                       value="{{ old('nama_koleksi', $koleksi->nama_koleksi) }}"
                       required>

                @error('nama_koleksi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun</label>
                <input type="number"
                       name="tahun"
                       class="form-control"
                       value="{{ old('tahun', $koleksi->tahun) }}"
                       required>

                @error('tahun')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ old('kategori_id', $koleksi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('kategori_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi Penyimpanan</label>
                <input type="text"
                       name="lokasi_penyimpanan"
                       class="form-control"
                       value="{{ old('lokasi_penyimpanan', $koleksi->lokasi_penyimpanan) }}"
                       required>

                @error('lokasi_penyimpanan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Asal Koleksi</label>
                <input type="text"
                       name="asal_koleksi"
                       class="form-control"
                       value="{{ old('asal_koleksi', $koleksi->asal_koleksi) }}"
                       required>

                @error('asal_koleksi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          rows="4">{{ old('keterangan', $koleksi->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.koleksi.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
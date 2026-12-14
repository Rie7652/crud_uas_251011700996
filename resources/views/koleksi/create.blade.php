@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Tambah Koleksi</h2>
    <p class="text-muted">Masukkan data koleksi museum.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.koleksi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Gambar Koleksi</label>
                <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png">
                @error('gambar')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Koleksi</label>
                <input type="text" name="nama_koleksi" class="form-control"
                       value="{{ old('nama_koleksi') }}" required>
                @error('nama_koleksi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control"
                       value="{{ old('tahun') }}" required>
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
                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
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
                <input type="text" name="lokasi_penyimpanan" class="form-control"
                       value="{{ old('lokasi_penyimpanan') }}" required>
                @error('lokasi_penyimpanan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Asal Koleksi</label>
                <input type="text" name="asal_koleksi" class="form-control"
                       value="{{ old('asal_koleksi') }}" required>
                @error('asal_koleksi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="4">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Koleksi
            </button>

            <a href="{{ route('admin.koleksi.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
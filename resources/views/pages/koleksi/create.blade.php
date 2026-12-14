@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Tambah Koleksi Museum</h2>

    <a href="{{ route('admin.koleksi.index') }}"
       class="btn btn-secondary mb-3">
        Kembali
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.koleksi.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Gambar Koleksi</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Koleksi</label>
            <input type="text" name="nama_koleksi"
                   class="form-control"
                   value="{{ old('nama_koleksi') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun"
                   class="form-control"
                   value="{{ old('tahun') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori"
                   class="form-control"
                   value="{{ old('kategori') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi Penyimpanan</label>
            <input type="text" name="lokasi_penyimpanan"
                   class="form-control"
                   value="{{ old('lokasi_penyimpanan') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Asal Koleksi</label>
            <input type="text" name="asal_koleksi"
                   class="form-control"
                   value="{{ old('asal_koleksi') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan Koleksi</label>
            <textarea name="keterangan" class="form-control"
                      rows="5"
                      placeholder="Ceritakan sejarah atau informasi koleksi...">{{ old('keterangan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Koleksi
        </button>

    </form>
</div>
@endsection
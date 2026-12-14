@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Tambah Kategori</h2>
    <p class="text-muted">Masukkan data kategori koleksi museum.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       value="{{ old('nama_kategori') }}"
                       placeholder="Contoh: Senjata Tradisional"
                       required>

                @error('nama_kategori')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan keterangan kategori">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Kategori
            </button>

            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
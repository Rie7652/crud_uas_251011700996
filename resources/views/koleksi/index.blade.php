@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Data Koleksi</h2>
        <p class="text-muted mb-0">Kelola seluruh koleksi museum.</p>
    </div>

    <a href="{{ route('admin.koleksi.create') }}" class="btn btn-primary">
        + Tambah Koleksi
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Koleksi</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Lokasi Penyimpanan</th>
                        <th>Asal Koleksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($koleksis as $koleksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($koleksi->gambar)
                                    <img src="{{ asset('storage/' . $koleksi->gambar) }}"
                                         width="70"
                                         alt="{{ $koleksi->nama_koleksi }}">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $koleksi->nama_koleksi }}</td>
                            <td>{{ $koleksi->tahun }}</td>
                            <td>{{ $koleksi->kategoriData->nama_kategori ?? $koleksi->kategori ?? '-' }}</td>
                            <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                            <td>{{ $koleksi->asal_koleksi }}</td>

                            <td>
                                <a href="{{ route('admin.koleksi.show', $koleksi->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>

                                <a href="{{ route('admin.koleksi.edit', $koleksi->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.koleksi.destroy', $koleksi->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus koleksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data koleksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
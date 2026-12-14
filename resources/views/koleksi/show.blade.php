@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Detail Koleksi</h2>
        <p class="text-muted mb-0">Informasi lengkap koleksi museum.</p>
    </div>

    <a href="{{ route('admin.koleksi.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="row">

            <div class="col-md-4 mb-4">
                @if ($koleksi->gambar)
                    <img src="{{ asset('storage/' . $koleksi->gambar) }}"
                         class="img-fluid rounded"
                         alt="{{ $koleksi->nama_koleksi }}">
                @else
                    <div class="bg-light text-center p-5 rounded">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            <div class="col-md-8">

                <table class="table table-bordered">
                    <tr>
                        <th width="35%">ID Koleksi</th>
                        <td>{{ $koleksi->id }}</td>
                    </tr>

                    <tr>
                        <th>Nama Koleksi</th>
                        <td>{{ $koleksi->nama_koleksi }}</td>
                    </tr>

                    <tr>
                        <th>Tahun</th>
                        <td>{{ $koleksi->tahun }}</td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>{{ $koleksi->kategoriData->nama_kategori ?? $koleksi->kategori ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Lokasi Penyimpanan</th>
                        <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                    </tr>

                    <tr>
                        <th>Asal Koleksi</th>
                        <td>{{ $koleksi->asal_koleksi }}</td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $koleksi->keterangan ?? '-' }}</td>
                    </tr>
                </table>

                <a href="{{ route('admin.koleksi.edit', $koleksi->id) }}"
                   class="btn btn-warning">
                    Edit Koleksi
                </a>

            </div>

        </div>

    </div>
</div>

@endsection
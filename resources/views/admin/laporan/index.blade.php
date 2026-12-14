@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Laporan Data Koleksi</h2>
            <p class="text-muted">Daftar seluruh koleksi Museum Kita.</p>
        </div>

        <a href="{{ route('admin.laporan.koleksi.pdf') }}"
           target="_blank"
           class="btn btn-danger">
            Cetak / Export PDF
        </a>
    </div>

    <div class="card shadow-sm">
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
                                             height="60"
                                             style="object-fit: cover;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $koleksi->nama_koleksi }}</td>
                                <td>{{ $koleksi->tahun }}</td>
                                <td>{{ $koleksi->kategoriData->nama_kategori ?? $koleksi->kategori ?? '-' }}</td>
                                <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                                <td>{{ $koleksi->asal_koleksi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data koleksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted mt-3">
                Total Koleksi: <strong>{{ $koleksis->count() }}</strong>
            </div>

        </div>
    </div>

</div>

@endsection
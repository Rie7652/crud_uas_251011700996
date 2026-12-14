@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Selamat datang di halaman Admin Museum Kita.</p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Koleksi</h6>
                <h2 class="fw-bold text-primary">{{ $jumlahKoleksi }}</h2>
                <p class="mb-0">Seluruh koleksi museum</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Koleksi Terbaru</h6>
                <h2 class="fw-bold text-success">{{ $koleksiTerbaru->count() }}</h2>
                <p class="mb-0">Data terbaru ditampilkan</p>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Data Koleksi Terbaru</h5>
    </div>

    <div class="card-body">

        @if ($koleksiTerbaru->count() > 0)

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Koleksi</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($koleksiTerbaru as $koleksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $koleksi->nama_koleksi }}</td>
                                <td>{{ $koleksi->kategori }}</td>
                                <td>{{ $koleksi->tahun }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="text-center text-muted py-4">
                Belum ada data koleksi.
            </div>
        @endif

        <a href="{{ route('admin.koleksi.index') }}"
           class="btn btn-primary mt-3">
            Lihat Data Koleksi
        </a>

    </div>
</div>

@endsection
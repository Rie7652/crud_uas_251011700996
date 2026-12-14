@extends('layouts.pengunjung')

@section('title', $koleksi->nama_koleksi . ' - Museum Kita')

@section('content')

<section class="py-5">
    <div class="container">

        <a href="{{ route('pengunjung.koleksi.index') }}"
           class="btn btn-outline-warning mb-4">
            &larr; Kembali ke Koleksi
        </a>

        <div class="row g-5 align-items-start">

            <div class="col-lg-6">

                @if($koleksi->gambar)
                    <img
                        src="{{ asset('storage/' . $koleksi->gambar) }}"
                        alt="{{ $koleksi->nama_koleksi }}"
                        class="img-fluid rounded"
                        style="width:100%; max-height:500px; object-fit:cover;">
                @else
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                         style="height:400px;">
                        <span class="text-white">Belum ada gambar</span>
                    </div>
                @endif

            </div>

            <div class="col-lg-6">

                <span class="text-warning">
                    {{ $koleksi->kategori }}
                </span>

                <h1 class="section-title mt-2 mb-4">
                    {{ $koleksi->nama_koleksi }}
                </h1>

                <h5 class="text-warning mb-3">Informasi Koleksi</h5>

                <table class="table table-dark table-bordered">
                    <tr>
                        <th width="40%">ID Koleksi</th>
                        <td>{{ $koleksi->id }}</td>
                    </tr>
                    <tr>
                        <th>Tahun</th>
                        <td>{{ $koleksi->tahun }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $koleksi->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Asal Koleksi</th>
                        <td>{{ $koleksi->asal_koleksi }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi Penyimpanan</th>
                        <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                    </tr>
                </table>

                <h5 class="text-warning mt-4">Keterangan Koleksi</h5>

                <p class="text-secondary" style="line-height:1.8;">
                    {{ $koleksi->keterangan ?: 'Belum ada keterangan untuk koleksi ini.' }}
                </p>

            </div>

        </div>

    </div>
</section>

@endsection
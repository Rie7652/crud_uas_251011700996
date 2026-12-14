@extends('layouts.pengunjung')

@section('title', 'Daftar Koleksi - Museum Kita')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="section-title">Koleksi Museum</h1>
            <p class="text-secondary">
                Jelajahi berbagai koleksi bersejarah yang tersedia di Museum Kita.
            </p>
        </div>

        @if($koleksis->count() > 0)

            <div class="row g-4">

                @foreach($koleksis as $koleksi)
                    <div class="col-md-6 col-lg-4">

                        <div class="card collection-card">

                            @if($koleksi->gambar)
                                <img
                                    src="{{ asset('storage/' . $koleksi->gambar) }}"
                                    class="card-img-top"
                                    alt="{{ $koleksi->nama_koleksi }}">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center"
                                     style="height:220px;">
                                    <span class="text-white">Belum ada gambar</span>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">

                                <span class="text-warning small mb-2">
                                    {{ $koleksi->kategori }}
                                </span>

                                <h5 class="card-title">
                                    {{ $koleksi->nama_koleksi }}
                                </h5>

                                <p class="text-secondary mb-2">
                                    Tahun: {{ $koleksi->tahun }}
                                </p>

                                <p class="card-text text-secondary">
                                    {{ $koleksi->keterangan
                                        ? \Illuminate\Support\Str::limit($koleksi->keterangan, 100)
                                        : 'Belum ada keterangan koleksi.' }}
                                </p>

                                <a href="{{ route('pengunjung.koleksi.show', $koleksi->id) }}"
                                   class="btn btn-gold mt-auto">
                                    Lihat Detail
                                </a>

                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

        @else

            <div class="text-center py-5">
                <h4 class="text-secondary">Belum Ada Koleksi</h4>
                <p class="text-secondary">
                    Koleksi museum akan ditampilkan di halaman ini.
                </p>
            </div>

        @endif

    </div>
</section>

@endsection
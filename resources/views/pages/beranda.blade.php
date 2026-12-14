@extends('layouts.pengunjung')

@section('title', 'Beranda - Museum Kita')

@section('content')

<!-- HERO -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4 py-4">

            <div class="col-lg-6">
                <h1 class="display-4 fw-bold section-title">
                    Mengenal Sejarah, Menjaga Warisan Budaya
                </h1>

                <p class="text-secondary mt-3">
                    Selamat datang di Museum Kita. Temukan berbagai koleksi
                    bersejarah yang menyimpan cerita dan perjalanan masa lalu.
                </p>

                <a href="{{ route('pengunjung.koleksi.index') }}"
                   class="btn btn-gold mt-3">
                    Jelajahi Koleksi
                </a>
            </div>

            <div class="col-lg-6">
                <img
                    src="https://commons.wikimedia.org/wiki/Special:FilePath/Whitney_Museum_interior.jpg"
                    alt="Interior Museum"
                    class="img-fluid rounded"
                    style="width:100%; height:350px; object-fit:cover;">
            </div>

        </div>
    </div>
</section>

<!-- KOLEKSI TERBARU -->
<section class="py-5" id="koleksi">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Koleksi Museum</h2>
            <p class="text-secondary">
                Beberapa koleksi yang tersedia di Museum Kita.
            </p>
        </div>

        @if($koleksis->count() > 0)

            <div class="row g-4">

                @foreach($koleksis as $koleksi)
                    <div class="col-md-6 col-lg-4">
                        <div class="card collection-card">

                            <a href="{{ route('pengunjung.koleksi.show', $koleksi->id) }}">
                                @if($koleksi->gambar)
                                    <img
                                        src="{{ asset('storage/' . $koleksi->gambar) }}"
                                        alt="{{ $koleksi->nama_koleksi }}">
                                @else
                                    <div class="bg-secondary d-flex align-items-center justify-content-center"
                                         style="height:220px;">
                                        <span class="text-white">Belum ada gambar</span>
                                    </div>
                                @endif
                            </a>

                            <div class="card-body d-flex flex-column">

                                <span class="text-warning small mb-2">
                                    {{ $koleksi->kategori }}
                                </span>

                                <h5 class="card-title">
                                    {{ $koleksi->nama_koleksi }}
                                </h5>

                                <p class="text-secondary">
                                    Tahun: {{ $koleksi->tahun }}
                                </p>

                                <p class="text-secondary">
                                    {{ $koleksi->keterangan
                                        ? \Illuminate\Support\Str::limit($koleksi->keterangan, 90)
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

            <div class="text-center mt-5">
                <a href="{{ route('pengunjung.koleksi.index') }}"
                   class="btn btn-outline-warning">
                    Lihat Semua Koleksi
                </a>
            </div>

        @else

            <div class="text-center py-5">
                <h4 class="text-secondary">Belum Ada Koleksi</h4>
                <p class="text-secondary">
                    Koleksi museum akan muncul di sini setelah ditambahkan oleh admin.
                </p>
            </div>

        @endif

    </div>
</section>

<!-- TENTANG -->
<section class="py-5" id="tentang">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                <img
                    src="https://commons.wikimedia.org/wiki/Special:FilePath/Guggenheim_Museum_interior.JPG"
                    alt="Suasana Museum"
                    class="img-fluid rounded"
                    style="width:100%; height:320px; object-fit:cover;">
            </div>

            <div class="col-lg-6">
                <h2 class="section-title">Tentang Museum Kita</h2>

                <p class="text-secondary mt-3" style="line-height:1.8;">
                    Museum Kita merupakan tempat untuk mengenal, mempelajari,
                    dan menjaga berbagai benda bersejarah. Setiap koleksi
                    memiliki nilai sejarah dan cerita yang penting untuk
                    diketahui oleh generasi sekarang maupun mendatang.
                </p>

                <a href="{{ route('pengunjung.koleksi.index') }}"
                   class="btn btn-gold mt-2">
                    Lihat Koleksi
                </a>
            </div>

        </div>
    </div>
</section>

@endsection
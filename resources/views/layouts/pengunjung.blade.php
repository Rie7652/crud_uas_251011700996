<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Museum Kita')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #111;
            color: #eee;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #080808;
            border-bottom: 2px solid #c9a227;
        }

        .navbar-brand,
        .nav-link {
            color: #fff !important;
        }

        .navbar-brand {
            color: #d4af37 !important;
            font-weight: bold;
        }

        .nav-link:hover {
            color: #d4af37 !important;
        }

        .btn-gold {
            background-color: #c9a227;
            color: #111;
            border: none;
            font-weight: bold;
        }

        .btn-gold:hover {
            background-color: #e0bd45;
            color: #111;
        }

        .btn-admin {
            background-color: #a51d24;
            color: white !important;
            border-radius: 5px;
            padding: 8px 16px;
        }

        .btn-admin:hover {
            background-color: #c52b32;
        }

        .section-title {
            color: #d4af37;
            font-weight: bold;
        }

        .collection-card {
            background-color: #1c1c1c;
            border: 1px solid #383838;
            color: #eee;
            height: 100%;
        }

        .collection-card img {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        footer {
            background-color: #080808;
            border-top: 2px solid #c9a227;
            color: #aaa;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                MUSEUM KITA
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('beranda') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pengunjung.koleksi.index') }}">
                            Koleksi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('beranda') }}#tentang">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link btn-admin" href="{{ route('admin.login') }}">
                            ADMIN
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ISI HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">Museum Kita</p>
            <small>2026 | Sistem Informasi Koleksi Museum</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
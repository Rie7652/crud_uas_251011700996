<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Museum Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #212529;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-title {
            color: white;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #444;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .logout-button:hover {
            background: #bb2d3b;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="sidebar-title">
            ADMIN PANEL
        </div>

        <nav>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.koleksi.index') }}"
               class="{{ request()->routeIs('admin.koleksi.*') ? 'active' : '' }}">
                Data Koleksi
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                Kategori Koleksi
            </a>

            <a href="{{ route('admin.laporan.koleksi') }}"
               class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                Laporan PDF
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">
        @yield('content')
    </main>

</body>
</html>
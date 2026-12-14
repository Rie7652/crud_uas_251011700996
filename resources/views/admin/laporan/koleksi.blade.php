<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Koleksi Museum</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        h2, p {
            text-align: center;
            margin: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #eeeeee;
        }

        img {
            width: 65px;
            height: 55px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA KOLEKSI MUSEUM KITA</h2>
    <p>Daftar Koleksi Museum</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Koleksi</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Lokasi Penyimpanan</th>
                <th>Asal Koleksi</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($koleksis as $koleksi)
                <tr>
                    <td>{{ $koleksi->id }}</td>

                    <td>
                        @if ($koleksi->gambar && file_exists(public_path('storage/' . $koleksi->gambar)))
                            <img src="{{ public_path('storage/' . $koleksi->gambar) }}">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $koleksi->nama_koleksi }}</td>
                    <td>{{ $koleksi->tahun }}</td>
                    <td>{{ $koleksi->kategoriData->nama_kategori ?? $koleksi->kategori ?? '-' }}</td>
                    <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                    <td>{{ $koleksi->asal_koleksi }}</td>
                    <td>{{ $koleksi->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data koleksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
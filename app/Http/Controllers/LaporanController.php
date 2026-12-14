<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function koleksi()
    {
        $koleksis = Koleksi::with('kategoriData')
            ->orderBy('nama_koleksi')
            ->get();

        return view('admin.laporan.index', compact('koleksis'));
    }

    public function cetakPdf()
    {
        $koleksis = Koleksi::with('kategoriData')
            ->orderBy('nama_koleksi')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.koleksi', compact('koleksis'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Data_Koleksi_Museum.pdf');
    }
}
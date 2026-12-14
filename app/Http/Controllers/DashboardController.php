<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKoleksi = Koleksi::count();

        $koleksiTerbaru = Koleksi::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'jumlahKoleksi',
            'koleksiTerbaru'
        ));
    }
}
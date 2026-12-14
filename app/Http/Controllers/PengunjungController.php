<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;

class PengunjungController extends Controller
{
    // Halaman beranda
    public function beranda()
    {
        $koleksis = Koleksi::latest()->take(3)->get();

        return view('pages.beranda', compact('koleksis'));
    }

    // Halaman daftar koleksi
    public function index()
    {
        $koleksis = Koleksi::latest()->get();

        return view('pages.koleksi.index', compact('koleksis'));
    }

    // Halaman detail koleksi
    public function show(Koleksi $koleksi)
    {
        return view('pages.koleksi.show', compact('koleksi'));
    }
}
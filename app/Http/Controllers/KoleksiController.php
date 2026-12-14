<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksis = Koleksi::with('kategoriData')->latest()->get();

        return view('koleksi.index', compact('koleksis'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('koleksi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_koleksi' => 'required',
            'tahun' => 'required|digits:4',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_penyimpanan' => 'required',
            'asal_koleksi' => 'required',
            'keterangan' => 'nullable',
        ]);

        $data = $request->except('kategori');
        $kategori = Kategori::findOrFail($request->kategori_id);

        $data['kategori'] = $kategori->nama_kategori;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('uploads/koleksi', 'public');
        }

        Koleksi::create($data);

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Data koleksi berhasil ditambahkan.');
    }

    public function show(Koleksi $koleksi)
    {
        return view('koleksi.show', compact('koleksi'));
    }

    public function edit(Koleksi $koleksi)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('koleksi.edit', compact('koleksi', 'kategoris'));
    }

    public function update(Request $request, Koleksi $koleksi)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_koleksi' => 'required',
            'tahun' => 'required|digits:4',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_penyimpanan' => 'required',
            'asal_koleksi' => 'required',
            'keterangan' => 'nullable',
        ]);

        $data = $request->except('kategori');
        $kategori = Kategori::findOrFail($request->kategori_id);

        $data['kategori'] = $kategori->nama_kategori;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('uploads/koleksi', 'public');
        }

        $koleksi->update($data);

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Data koleksi berhasil diperbarui.');
    }

    public function destroy(Koleksi $koleksi)
    {
        $koleksi->delete();

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Data koleksi berhasil dihapus.');
    }
}
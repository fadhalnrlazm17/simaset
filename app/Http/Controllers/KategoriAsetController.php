<?php

namespace App\Http\Controllers;

use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategoriAset = KategoriAset::latest()->get();
        return view('pages.kategori-aset.index', compact('kategoriAset'));
    }

    public function create()
    {
        return view('pages.kategori-aset.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        KategoriAset::create($request->all());

        return redirect()->route('kategori-aset.index')
            ->with('success', 'Kategori Aset berhasil ditambahkan.');
    }

    public function show(KategoriAset $kategoriAset)
    {
        return abort(404); // Tidak dipakai di instruksi, skip saja
    }

    public function edit(KategoriAset $kategoriAset)
    {
        return view('pages.kategori-aset.edit', compact('kategoriAset'));
    }

    public function update(Request $request, KategoriAset $kategoriAset)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $kategoriAset->update($request->all());

        return redirect()->route('kategori-aset.index')
            ->with('success', 'Kategori Aset berhasil diperbarui.');
    }

    public function destroy(KategoriAset $kategoriAset)
    {
        $kategoriAset->delete();
        return redirect()->route('kategori-aset.index')
            ->with('success', 'Kategori Aset berhasil dihapus.');
    }
}

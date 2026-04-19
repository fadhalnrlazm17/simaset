<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        // Eager loading relasi biar ga N+1 query problem
        $asets = Aset::with(['kategori', 'lokasi'])->latest()->get();
        return view('pages.aset.index', compact('asets'));
    }

    public function create()
    {
        $kategori = KategoriAset::all();
        $lokasi = Lokasi::all();
        return view('pages.aset.create', compact('kategori', 'lokasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_aset' => 'required|string|max:50|unique:aset,kode_aset',
            'nama_aset' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori_aset,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'kondisi' => 'required|string|max:30',
            'jumlah' => 'required|integer|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric',
            'keterangan' => 'nullable|string',
        ]);

        Aset::create($request->all());

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $aset = Aset::with(['kategori', 'lokasi'])->findOrFail($id);
        return view('pages.aset.show', compact('aset')); // Kalau gak bikin view show, biarin aja atau arahin ke index
    }

    public function edit(string $id)
    {
        $aset = Aset::findOrFail($id);
        $kategori = KategoriAset::all();
        $lokasi = Lokasi::all();
        return view('pages.aset.edit', compact('aset', 'kategori', 'lokasi'));
    }

    public function update(Request $request, string $id)
    {
        $aset = Aset::findOrFail($id);

        $request->validate([
            // Ignore ID unik untuk data yang sedang diedit
            'kode_aset' => 'required|string|max:50|unique:aset,kode_aset,' . $id,
            'nama_aset' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori_aset,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'kondisi' => 'required|string|max:30',
            'jumlah' => 'required|integer|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $aset->update($request->all());

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $aset = Aset::findOrFail($id);
        $aset->delete();

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}

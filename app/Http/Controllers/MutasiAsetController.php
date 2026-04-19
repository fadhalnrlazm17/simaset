<?php

namespace App\Http\Controllers;

use App\Models\MutasiAset;
use App\Models\Aset;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiAsetController extends Controller
{
    public function index()
    {
        $mutasis = MutasiAset::with(['aset', 'lokasiAsal', 'lokasiTujuan', 'user'])->latest()->get();
        return view('pages.mutasi-aset.index', compact('mutasis'));
    }

    public function create()
    {
        $asets = Aset::all();
        $lokasis = Lokasi::all();
        return view('pages.mutasi-aset.create', compact('asets', 'lokasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aset_id' => 'required|exists:aset,id',
            'lokasi_tujuan_id' => 'required|exists:lokasi,id',
            'tanggal_mutasi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $aset = Aset::findOrFail($request->aset_id);

        if ($aset->lokasi_id == $request->lokasi_tujuan_id) {
            return back()->withInput()->withErrors(['lokasi_tujuan_id' => 'Lokasi tujuan tidak boleh sama dengan lokasi asal.']);
        }

        // Gunakan DB Transaction agar jika gagal update aset, data mutasi tidak tersimpan (menjaga konsistensi data)
        DB::transaction(function () use ($request, $aset) {
            // 1. Simpan history mutasi
            MutasiAset::create([
                'aset_id' => $aset->id,
                'lokasi_asal_id' => $aset->lokasi_id,
                'lokasi_tujuan_id' => $request->lokasi_tujuan_id,
                'tanggal_mutasi' => $request->tanggal_mutasi,
                'keterangan' => $request->keterangan,
                'user_id' => Auth::id(),
            ]);

            // 2. Update lokasi_id di tabel aset secara otomatis
            $aset->update([
                'lokasi_id' => $request->lokasi_tujuan_id
            ]);
        });

        return redirect()->route('mutasi-aset.index')
            ->with('success', 'Mutasi Aset berhasil dicatat dan lokasi aset telah diperbarui.');
    }

    // Untuk Mutasi, fungsi Edit/Update/Destroy biasanya di-disable untuk menjaga integritas data riwayat
    // Tapi karena wajib ada route resource, kita buat minimalis. Sebaiknya hindari edit mutasi di UI.
    public function show(string $id) { return abort(404); }
    public function edit(string $id) { return abort(403, 'Riwayat mutasi tidak boleh diedit.'); }
    public function update(Request $request, string $id) { return abort(403); }
    public function destroy(string $id) { return abort(403, 'Riwayat mutasi tidak boleh dihapus.'); }
}

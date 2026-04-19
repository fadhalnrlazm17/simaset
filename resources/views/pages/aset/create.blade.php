@extends('master')
@section('title', 'Tambah Aset')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('aset.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Aset *</label>
                    <input type="text" name="kode_aset" class="form-control" value="{{ old('kode_aset') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Aset *</label>
                    <input type="text" name="nama_aset" class="form-control" value="{{ old('nama_aset') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kategori *</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Lokasi *</label>
                    <select name="lokasi_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($lokasi as $lok)
                            <option value="{{ $lok->id }}" {{ old('lokasi_id') == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kondisi *</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah *</label>
                    <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', 1) }}" min="0" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan Data Aset</button>
            <a href="{{ route('aset.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection

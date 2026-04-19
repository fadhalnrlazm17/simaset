@extends('master')
@section('title', 'Input Mutasi Aset')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Info:</strong> Menyimpan mutasi otomatis akan memindahkan lokasi terkini aset ke Lokasi Tujuan[cite: 244].
        </div>

        <form action="{{ route('mutasi-aset.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Pilih Aset yang Dimutasi *</label>
                <select name="aset_id" class="form-select" required>
                    <option value="">-- Pilih Aset --</option>
                    @foreach($asets as $aset)
                        <option value="{{ $aset->id }}">
                            {{ $aset->kode_aset }} - {{ $aset->nama_aset }} (Lokasi Saat Ini: {{ $aset->lokasi->nama_lokasi }})
                        </option>
                    @endforeach
                </select>
                @error('aset_id') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Lokasi Tujuan Baru *</label>
                    <select name="lokasi_tujuan_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi Tujuan --</option>
                        @foreach($lokasis as $lok)
                            <option value="{{ $lok->id }}">{{ $lok->nama_lokasi }}</option>
                        @endforeach
                    </select>
                    @error('lokasi_tujuan_id') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Mutasi *</label>
                    <input type="date" name="tanggal_mutasi" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Keterangan Mutasi</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Alasan perpindahan..."></textarea>
            </div>

            <button type="submit" class="btn btn-success">Proses Mutasi</button>
            <a href="{{ route('mutasi-aset.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@extends('master')
@section('title', 'Riwayat Mutasi Aset')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mutasi</h5>
        <a href="{{ route('mutasi-aset.create') }}" class="btn btn-primary btn-sm">Buat Mutasi Baru</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Aset</th>
                    <th>Lokasi Asal</th>
                    <th>Lokasi Tujuan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasis as $mutasi)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}</td>
                    <td>{{ $mutasi->aset->nama_aset ?? '-' }} ({{ $mutasi->aset->kode_aset ?? '-' }})</td>
                    <td>{{ $mutasi->lokasiAsal->nama_lokasi ?? '-' }}</td>
                    <td><strong>{{ $mutasi->lokasiTujuan->nama_lokasi ?? '-' }}</strong></td>
                    <td>{{ $mutasi->user->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Belum ada riwayat mutasi aset.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

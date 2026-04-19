@extends('master')
@section('title', 'Daftar Lokasi')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Lokasi Penyimpanan</h5>
        <a href="{{ route('lokasi.create') }}" class="btn btn-primary btn-sm">Tambah Lokasi</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama Lokasi</th>
                    <th width="45%">Keterangan</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lokasis as $lokasi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $lokasi->nama_lokasi }}</td>
                    <td>{{ $lokasi->keterangan ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('lokasi.edit', $lokasi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('lokasi.destroy', $lokasi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini? Jika ada aset di lokasi ini, bisa jadi ikut terhapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data lokasi belum tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

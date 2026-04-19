@extends('master')
@section('title', 'Dashboard')

@section('content')
<div class="alert alert-primary shadow-sm mb-4">
    Selamat Datang, <strong>{{ auth()->user()->name }}</strong>! Anda login sebagai <strong>{{ auth()->user()->role }}</strong>.
</div>

<div class="row text-center">

    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <h6>TOTAL ASET</h6>
                <h2 class="mb-0">{{ $totalAset }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <h6>KATEGORI</h6>
                <h2 class="mb-0">{{ $totalKategori }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white shadow-sm">
            <div class="card-body">
                <h6>LOKASI</h6>
                <h2 class="mb-0">{{ $totalLokasi }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark shadow-sm">
            <div class="card-body">
                <h6>MUTASI</h6>
                <h2 class="mb-0">{{ $totalMutasi }}</h2>
            </div>
        </div>
    </div>

</div>
@endsection

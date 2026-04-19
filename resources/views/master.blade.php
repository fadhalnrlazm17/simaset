<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="d-flex">
    <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
        <h4 class="text-center">Sistem Aset</h4>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
            </li>

            <li class="nav-item mt-3 px-3"><small class="text-white-50 fw-bold">INFORMASI</small></li>
            <li class="nav-item">
                <a href="{{ route('aset.index') }}" class="nav-link text-white">Daftar Aset</a>
            </li>

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'operator')
                <li class="nav-item mt-3 px-3"><small class="text-white-50 fw-bold">MASTER DATA</small></li>
                <li class="nav-item">
                    <a href="{{ route('kategori-aset.index') }}" class="nav-link text-white">Kategori Aset</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('lokasi.index') }}" class="nav-link text-white">Lokasi</a>
                </li>

                <li class="nav-item mt-3 px-3"><small class="text-white-50 fw-bold">TRANSAKSI</small></li>
                <li class="nav-item">
                    <a href="{{ route('mutasi-aset.index') }}" class="nav-link text-white">Mutasi Aset</a>
                </li>
            @endif
        </ul>
        <hr>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <div class="flex-grow-1 p-4 overflow-auto vh-100">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4">@yield('title', 'Dashboard')</h2>
            <div>Halo, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</div>
        </div>

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}'
        });
    @endif
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul') · Laju Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@include('partials.icons')
<div class="app">
    <aside class="sisi" id="menu-samping">
        <div class="merk">
            <div class="merk-tanda">LR</div>
            <div><b>Laju Rental</b><small>Sistem rental kendaraan</small></div>
        </div>

        <nav class="menu">
            <div class="menu-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}"><x-icon name="layout-dashboard"/> Dashboard</a>
            <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'aktif' : '' }}"><x-icon name="receipt"/> Transaksi Sewa</a>

            <div class="menu-label">Data Master</div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('kendaraan.index') }}" class="{{ request()->routeIs('kendaraan.*') ? 'aktif' : '' }}"><x-icon name="car"/> Kendaraan</a>
            @endif
            <a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'aktif' : '' }}"><x-icon name="users"/> Pelanggan</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('petugas.index') }}" class="{{ request()->routeIs('petugas.*') ? 'aktif' : '' }}"><x-icon name="user-cog"/> Akun Petugas</a>

                <div class="menu-label">Laporan</div>
                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'aktif' : '' }}"><x-icon name="chart-column"/> Laporan Sewa</a>
            @endif
        </nav>

        <div class="sisi-bawah">
            <div class="pengguna">
                <div class="avatar">{{ auth()->user()->inisial }}</div>
                <div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->role }}</small></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="keluar"><x-icon name="log-out"/> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="utama">
        <div class="atas">
            <b>Laju Rental</b>
            <button type="button" id="tombol-menu" class="tombol-hamburger" aria-label="Buka menu" aria-controls="menu-samping" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
        <button type="button" class="menu-latar" aria-label="Tutup menu" tabindex="-1"></button>
        <main class="isi">
            @if (session('sukses'))
                <div class="notif notif-sukses"><x-icon name="circle-check"/> <div>{{ session('sukses') }}</div></div>
            @endif
            @if (session('galat'))
                <div class="notif notif-galat"><x-icon name="triangle-alert"/> <div>{{ session('galat') }}</div></div>
            @endif
            @if ($errors->has('status'))
                <div class="notif notif-galat"><x-icon name="triangle-alert"/> <div>{{ $errors->first('status') }}</div></div>
            @elseif ($errors->any())
                <div class="notif notif-galat"><x-icon name="triangle-alert"/> <div>Data belum dapat disimpan. Periksa kembali isian yang ditandai.</div></div>
            @endif

            @yield('isi')
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('skrip')
</body>
</html>

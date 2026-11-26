<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') | Portofolio Siswa RPL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @yield('css')
</head>
<body class="app-siswa">
@php
    $ikon = [
        'rumah'  => '<path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'kubus'  => '<path d="M12 2l9 5v10l-9 5-9-5V7z"/><path d="M3 7l9 5 9-5M12 12v10"/>',
        'kisi'   => '<rect x="3" y="3" width="7" height="7" rx="1.500"/><rect x="14" y="3" width="7" height="7" rx="1.500"/><rect x="3" y="14" width="7" height="7" rx="1.500"/><rect x="14" y="14" width="7" height="7" rx="1.500"/>',
        'hati'   => '<path d="M12 21s-8-5.500-8-11a4.500 4.500 0 0 1 8-2.800A4.500 4.500 0 0 1 20 10c0 5.500-8 11-8 11z"/>',
        'profil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'gerigi' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.900 4.900L7 7M17 17l2.100 2.100M4.900 19.100L7 17M17 7l2.100-2.100"/>',
    ];
    $menu = [
        ['Dasbor',           route('siswa.dashboard'), 'rumah',  'siswa/dashboard'],
        ['Eksplorasi Karya', url('/galeri'),           'kubus',  'galeri*'],
        ['Karya Saya',       '#',                      'kisi',   'siswa/proyek*'],
        ['Favorit Saya',     '#',                      'hati',   'siswa/favorit*'],
        ['Profil Saya',      route('siswa.profil'),    'profil', 'siswa/profil*'],
        ['Pengaturan',       '#',                      'gerigi', 'siswa/pengaturan*'],
    ];
    $nama = auth()->user()?->name ?? 'Syafira';
@endphp

<div class="app">
    <aside class="sisi">
        <a href="{{ url('/') }}" class="sisi-logo">
            <img src="{{ asset('images/logo-pink.png') }}" alt="">
            <span>Projects Studio</span>
        </a>
        <nav aria-label="Menu siswa">
            @foreach ($menu as [$label, $path, $ik, $pola])
                <a href="{{ $path }}" class="menu {{ request()->is($pola) ? 'aktif' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ikon[$ik] !!}</svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="isi">
        <header class="atas">
            <div>
                <h1>@yield('judul', 'Halo, '.$nama.'!')</h1>
                <p class="sapa">@yield('subjudul', 'Berikut adalah informasi mengenai progres dan karya Anda.')</p>
            </div>
            <div class="aksi">
                <button class="ikon-btn" aria-label="Cari"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg></button>
                <button class="ikon-btn titik" aria-label="Notifikasi"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></svg></button>
                <div class="pengguna"><span class="avatar-s">{{ mb_substr($nama, 0, 1) }}</span>{{ $nama }}</div>
            </div>
        </header>

        <main>@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
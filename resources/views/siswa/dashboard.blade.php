<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dasbor Siswa | Projects Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
</head>
<body class="siswa-body">
<div class="sw-app">

    {{-- SIDEBAR --}}
    <aside class="sw-sidebar">
        <div class="sw-brand">
            <img src="{{ asset('images/logo.png') }}" alt="" width="55" height="55" onerror="this.style.display='none'">
            <span>Projects Studio</span>
        </div>

        <nav class="sw-menu">
            <a href="{{ route('siswa.dashboard') }}" class="active">
                <svg viewBox="0 0 24 24"><path d="M4 10.5L12 4l8 6.5V19a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19z"/><path d="M9.5 20.5v-5h5v5"/></svg>
                Dasbor
            </a>
            <a href="{{ route('galeri') }}">
                <svg viewBox="0 0 24 24"><rect x="3.5" y="9" width="11" height="11" rx="3.5"/><path d="M9 6.5A4.5 4.5 0 0 1 13.5 3h3A4.5 4.5 0 0 1 21 7.5v3a4.5 4.5 0 0 1-3.5 4.4"/></svg>
                Eksplorasi Karya
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/><rect x="3.5" y="13.5" width="7" height="7" rx="2"/><rect x="13.5" y="13.5" width="7" height="7" rx="2"/></svg>
                Karya Saya
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-6l-4 3.5V17H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/><circle cx="9.5" cy="10.5" r=".6"/><circle cx="14.5" cy="10.5" r=".6"/></svg>
                Favorit Saya
            </a>
            <a href="{{ route('siswa.profil') }}">
                <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="4"/><circle cx="12" cy="10.5" r="3"/><path d="M7 18c1.2-3 8.8-3 10 0"/></svg>
                Profil Saya
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 13a7.5 7.5 0 0 0 0-2l2-1.6-2-3.4-2.4.9a7.5 7.5 0 0 0-1.7-1L15 3.3h-4L10.7 6a7.5 7.5 0 0 0-1.7 1l-2.4-.9-2 3.4 2 1.6a7.5 7.5 0 0 0 0 2l-2 1.6 2 3.4 2.4-.9a7.5 7.5 0 0 0 1.7 1l.3 2.7h4l.3-2.7a7.5 7.5 0 0 0 1.7-1l2.4.9 2-3.4z"/></svg>
                Pengaturan
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="sw-logout">
            @csrf
            <button type="submit">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </aside>

    {{-- KONTEN --}}
    <main class="sw-main">
        <header class="sw-top">
            <div class="sw-greet">
                <h1>Halo, {{ $nama }}!</h1>
                <p>Berikut adalah informasi mengenai progres dan karya Anda.</p>
                <i class="sw-underline"></i>
            </div>
            <div class="sw-tools">
                <button class="sw-icon-btn" aria-label="Cari">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                </button>
                <button class="sw-icon-btn has-dot" aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 7 2 7H4s2-1 2-7z"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>
                </button>
                <div class="sw-user">
                    <span class="sw-avatar">
                        {{ strtoupper(substr($nama, 0, 1)) }}
                        <img src="{{ asset('images/avatar-siswa.png') }}" alt="" onerror="this.remove()">
                    </span>
                    <span class="sw-user-text"><b>{{ $nama }}</b><small>Siswa</small></span>
                </div>
            </div>
        </header>

        {{-- STATISTIK --}}
        <section class="sw-card sw-stats">
            <div class="sw-stat">
                <em class="sw-stat-ico"><svg viewBox="0 0 24 24"><rect x="3.5" y="9" width="11" height="11" rx="3.5"/><path d="M9 6.5A4.5 4.5 0 0 1 13.5 3h3A4.5 4.5 0 0 1 21 7.5v3a4.5 4.5 0 0 1-3.5 4.4"/></svg></em>
                <strong>{{ $ringkasan['total'] }}</strong><span>Total Karya Saya</span>
            </div>
            <div class="sw-stat">
                <em class="sw-stat-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg></em>
                <strong>{{ $ringkasan['dipublikasi'] }}</strong><span>Karya dipublikasikan</span>
            </div>
            <div class="sw-stat">
                <em class="sw-stat-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></em>
                <strong>{{ $ringkasan['review'] }}</strong><span>Menunggu Review</span>
            </div>
            <div class="sw-stat">
                <em class="sw-stat-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5v.5"/></svg></em>
                <strong>{{ $ringkasan['revisi'] }}</strong><span>Perlu Revisi</span>
            </div>
        </section>

        <div class="sw-grid">
            {{-- GRAFIK AKTIVITAS --}}
            <section class="sw-card sw-activity">
                <div class="sw-card-head">
                    <div>
                        <h2>Aktivitas Unggahan Karya Saya</h2>
                        <p>Jumlah karya yang Anda diunggah setiap bulan</p>
                    </div>
                    <button class="sw-select" type="button">Bulanan
                        <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                </div>
                <div id="chart" class="sw-chart"></div>
            </section>

            {{-- DONAT KATEGORI --}}
            <section class="sw-card sw-category">
                <h2>Kategori Karya Saya</h2>
                <p>Distribusi kategori dari karya saya</p>

                <svg class="sw-donut" viewBox="0 0 206 206" role="img" aria-label="Distribusi kategori karya">
                    <defs>
                        <linearGradient id="g-blue"   x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#00a3ff"/><stop offset=".6" stop-color="#27b0ff"/><stop offset="1" stop-color="#cdeeff"/></linearGradient>
                        <linearGradient id="g-purple" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b44bff"/><stop offset=".6" stop-color="#b86bff"/><stop offset="1" stop-color="#eadcff"/></linearGradient>
                        <linearGradient id="g-pink"   x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ee4a9b"/><stop offset=".6" stop-color="#f06aa8"/><stop offset="1" stop-color="#fbd3e5"/></linearGradient>
                        <linearGradient id="g-yellow" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffc400"/><stop offset="1" stop-color="#ffe9a0"/></linearGradient>
                    </defs>
                    @php $r = [97, 76, 55, 34]; $c = 103; @endphp
                    @foreach ($kategori as $i => $k)
                        @php
                            $t  = 2 * M_PI * $k['persen'] / 100;
                            $ex = $c - $r[$i] * sin($t);
                            $ey = $c - $r[$i] * cos($t);
                            $besar = $t > M_PI ? 1 : 0;
                        @endphp
                        <circle cx="{{ $c }}" cy="{{ $c }}" r="{{ $r[$i] }}" fill="none" stroke="#f8eff4" stroke-width="11"/>
                        <path d="M {{ $c }},{{ $c - $r[$i] }} A {{ $r[$i] }} {{ $r[$i] }} 0 {{ $besar }} 0 {{ round($ex, 2) }},{{ round($ey, 2) }}"
                              fill="none" stroke="url(#g-{{ $k['warna'] }})" stroke-width="11" stroke-linecap="round"/>
                    @endforeach
                </svg>

                <ul class="sw-legend">
                    @foreach ($kategori as $k)
                        <li><i class="dot dot-{{ $k['warna'] }}"></i>{{ $k['nama'] }}</li>
                    @endforeach
                </ul>
            </section>
        </div>

        {{-- KARYA TERBARU --}}
        <section class="sw-card sw-recent">
            <div class="sw-card-head">
                <h2 class="sw-recent-title">Karya Terbaru Saya</h2>
                <button class="sw-select" type="button">Bulanan
                    <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                </button>
            </div>

            <div class="sw-table-wrap">
                <table class="sw-table">
                    <thead>
                        <tr><th>Karya</th><th>Kategori</th><th>Tanggal unggah</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($terbaru as $p)
                            <tr>
                                <td><span class="sw-thumb"></span>{{ $p['judul'] }}</td>
                                <td>{{ $p['kategori'] }}</td>
                                <td>{{ $p['tanggal'] }}</td>
                                <td>
                                    @if ($p['status'] === 'terbit')
                                        <span class="sw-badge b-terbit">Dipublikasikan</span>
                                    @elseif ($p['status'] === 'review')
                                        <span class="sw-badge b-review">Menunggu Review</span>
                                    @else
                                        <span class="sw-badge b-revisi">Perlu Revisi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<script>
(function () {
    var data = @json($grafik);
    var bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
    var box = document.getElementById('chart');
    var aktifFrac = 0.618; // posisi tooltip (sekitar Agustus), sama seperti desain

    function kurva(p) {
        var d = 'M' + p[0][0] + ',' + p[0][1];
        for (var i = 0; i < p.length - 1; i++) {
            var p0 = p[i - 1] || p[i], p1 = p[i], p2 = p[i + 1], p3 = p[i + 2] || p2;
            d += ' C' + (p1[0] + (p2[0] - p0[0]) / 6) + ',' + (p1[1] + (p2[1] - p0[1]) / 6)
               + ' ' + (p2[0] - (p3[0] - p1[0]) / 6) + ',' + (p2[1] - (p3[1] - p1[1]) / 6)
               + ' ' + p2[0] + ',' + p2[1];
        }
        return d;
    }

    function gambar() {
        var W = box.clientWidth, T = 22, PH = 200, B = 44, H = T + PH + B;
        var L = 42, R = 2, PW = W - L - R, n = data.length;
        var x = function (i) { return L + PW * i / (n - 1); };
        var y = function (v) { return T + PH - PH * v / 100; };

        var s = '<svg width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '">';
        s += '<defs><linearGradient id="barG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fbd3e6"/><stop offset="1" stop-color="#ee4a9b"/></linearGradient></defs>';

        for (var g = 0; g <= 100; g += 20) {
            s += '<line x1="' + L + '" x2="' + (W - R) + '" y1="' + y(g) + '" y2="' + y(g) + '" stroke="#fdeaf3"/>';
            s += '<text x="' + (L - 14) + '" y="' + (y(g) + 4) + '" text-anchor="end" font-size="13" fill="#a0a6bd">' + g + '</text>';
        }
        var bin = PW / 12;
        bulan.forEach(function (b, i) {
            s += '<text x="' + (L + bin * i + 12) + '" y="' + (T + PH + 30) + '" text-anchor="middle" font-size="13" fill="#ef6fa8">' + b + '</text>';
        });

        var fi = aktifFrac * (n - 1), lo = Math.floor(fi), hi = Math.min(lo + 1, n - 1);
        var v = data[lo] + (data[hi] - data[lo]) * (fi - lo);
        var bx = L + PW * aktifFrac, by = y(v);

        s += '<rect x="' + (bx - 14) + '" y="' + by + '" width="28" height="' + (y(0) - by) + '" rx="14" fill="url(#barG)"/>';
        s += '<path d="' + kurva(data.map(function (d, i) { return [x(i), y(d)]; })) + '" fill="none" stroke="#c9005f" stroke-width="2" stroke-linejoin="round"/>';
        s += '<circle cx="' + bx + '" cy="' + by + '" r="3.5" fill="#e8318a" stroke="#fff" stroke-width="1.5"/>';
        s += '</svg>';
        s += '<div class="sw-tip" style="left:' + bx + 'px;top:' + (by - 66) + 'px"><small>15 Mei 2026</small><b>2 Karya</b></div>';

        box.innerHTML = s;
    }
    gambar();
    window.addEventListener('resize', gambar);
})();
</script>
</body>
</html>
@extends('siswa._layout')

@section('title', 'Dasbor')

@php
    // ---- Grafik garis: titik -> kurva halus (Catmull-Rom ke Bezier) ----
    $W = 560; $H = 230; $kiri = 34; $kanan = 12; $atas = 16; $bawah = 30;
    $n = count($aktivitas['nilai']);
    $lebar = $W - $kiri - $kanan; $tinggi = $H - $atas - $bawah;
    $px = fn ($i) => $kiri + $i * $lebar / ($n - 1);
    $py = fn ($v) => $atas + (1 - $v / 100) * $tinggi;
    $pts = [];
    foreach ($aktivitas['nilai'] as $i => $v) { $pts[] = [$px($i), $py($v)]; }
    $d = 'M'.round($pts[0][0], 1).','.round($pts[0][1], 1);
    for ($i = 0; $i < $n - 1; $i++) {
        $p0 = $pts[max($i - 1, 0)]; $p1 = $pts[$i]; $p2 = $pts[$i + 1]; $p3 = $pts[min($i + 2, $n - 1)];
        $c1 = [$p1[0] + ($p2[0] - $p0[0]) / 6, $p1[1] + ($p2[1] - $p0[1]) / 6];
        $c2 = [$p2[0] - ($p3[0] - $p1[0]) / 6, $p2[1] - ($p3[1] - $p1[1]) / 6];
        $d .= ' C'.round($c1[0], 1).','.round($c1[1], 1).' '.round($c2[0], 1).','.round($c2[1], 1).' '.round($p2[0], 1).','.round($p2[1], 1);
    }
    $s = $aktivitas['sorot'];
    $barX = $px($s); $barY = $py($aktivitas['nilai'][$s]); $dasar = $py(0);

    // ---- Cincin kategori ----
    $maks = max(array_column($kategori, 'jumlah'));
    $jari = [66, 52, 38, 24];

    $ikonRingkas = [
        'kotak' => '<path d="M12 2l9 5v10l-9 5-9-5V7z"/><path d="M3 7l9 5 9-5"/>',
        'cek'   => '<circle cx="12" cy="12" r="9"/><path d="M8 12.500l3 3 5-6"/>',
        'jam'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'seru'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.500v.5"/>',
    ];
@endphp

@section('content')
    {{-- Ringkasan --}}
    <section class="ringkasan" aria-label="Ringkasan karya">
        @foreach ($ringkasan as $r)
            <div class="rk">
                <div>
                    <b>{{ $r['angka'] }}</b>
                    <span>{{ $r['label'] }}</span>
                </div>
                <i class="rk-ikon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ikonRingkas[$r['ikon']] !!}</svg></i>
            </div>
        @endforeach
    </section>

    <div class="baris-2">
        {{-- Aktivitas unggahan --}}
        <section class="kartu-s">
            <div class="kartu-kepala">
                <div>
                    <h2>Aktivitas Unggahan Karya Saya</h2>
                    <p>Jumlah karya yang Anda diunggah setiap bulan</p>
                </div>
                <select class="pilih" aria-label="Rentang waktu"><option>Bulanan</option><option>Mingguan</option></select>
            </div>

            <div class="grafik">
                <svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Grafik unggahan karya per bulan">
                    <defs>
                        <linearGradient id="bar" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f6b3d0"/><stop offset="1" stop-color="#ec4899"/></linearGradient>
                    </defs>
                    @foreach ([0, 20, 40, 60, 80, 100] as $t)
                        <line x1="{{ $kiri }}" x2="{{ $W - $kanan }}" y1="{{ $py($t) }}" y2="{{ $py($t) }}" stroke="#f6e3ec" stroke-width="1"/>
                        <text x="{{ $kiri - 8 }}" y="{{ $py($t) + 3 }}" text-anchor="end" font-size="9" fill="#a99aa4">{{ $t }}</text>
                    @endforeach
                    <rect x="{{ $barX - 7 }}" y="{{ $barY }}" width="14" height="{{ $dasar - $barY }}" rx="7" fill="url(#bar)"/>
                    <path d="{{ $d }}" fill="none" stroke="#d6246e" stroke-width="1.8" stroke-linecap="round"/>
                    @foreach ($aktivitas['bulan'] as $i => $b)
                        <text x="{{ $px($i) }}" y="{{ $H - 8 }}" text-anchor="middle" font-size="9" fill="#ec4899">{{ $b }}</text>
                    @endforeach
                </svg>
                <div class="tip" style="left:{{ $barX / $W * 100 }}%;top:{{ ($barY - 62) / $H * 100 }}%">
                    <small>{{ $aktivitas['tooltip']['tanggal'] }}</small>
                    <b>{{ $aktivitas['tooltip']['jumlah'] }} Karya</b>
                </div>
            </div>
        </section>

        {{-- Kategori --}}
        <section class="kartu-s">
            <h2>Kategori Karya Saya</h2>
            <p>Distribusi kategori dari karya saya</p>
            <svg class="cincin" viewBox="0 0 160 160" role="img" aria-label="Distribusi kategori karya">
                @foreach ($kategori as $i => $k)
                    @php $kel = 2 * M_PI * $jari[$i]; $isi = $kel * 0.9 * $k['jumlah'] / $maks; @endphp
                    <circle cx="80" cy="80" r="{{ $jari[$i] }}" fill="none" stroke="#f6e9f0" stroke-width="9"/>
                    <circle cx="80" cy="80" r="{{ $jari[$i] }}" fill="none" stroke="{{ $k['warna'] }}" stroke-width="9" stroke-linecap="round"
                            stroke-dasharray="{{ round($isi, 1) }} {{ round($kel, 1) }}" transform="rotate(-90 80 80)"/>
                @endforeach
            </svg>
            <ul class="legenda">
                @foreach ($kategori as $k)
                    <li><i style="background:{{ $k['warna'] }}"></i>{{ $k['nama'] }}</li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
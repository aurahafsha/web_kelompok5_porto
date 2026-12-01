<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    /**
     * Dashboard siswa.
     * Data di bawah masih dummy; ganti dengan query ke Model
     * setelah tabel proyek siap (Model/DB diatur lewat grup).
     */
    public function dashboard()
{
    $siswa = Auth::guard('siswa')->user();
    $nama  = Str::words($siswa->nama_lengkap ?? 'Syafira', 1, '');

    $ringkasan = [
        'total'       => 25,
        'dipublikasi' => 20,
        'review'      => 3,
        'revisi'      => 2,
    ];

    // Titik grafik (0-100) dari Januari sampai Desember. Dummy.
    $grafik = [
        33,31,27,22,23,27,25,37,33,35,32,30,31,36,48,49,47,49,42,38,
        41,52,55,56,55,62,62,61,67,66,67,72,72,67,62,61,64,65,66,62,
        60,63,60,61,64,64,68,60,58,62,51,50,52,56,52,50,50,50,53,49,
    ];

    // persen tiap cincin donat (0-100)
    $kategori = [
        ['nama' => 'Website', 'persen' => 76, 'warna' => 'blue'],
        ['nama' => 'Mobile',  'persen' => 62, 'warna' => 'purple'],
        ['nama' => 'Game',    'persen' => 52, 'warna' => 'pink'],
        ['nama' => 'Design',  'persen' => 28, 'warna' => 'yellow'],
    ];

    // Dummy. Ganti dengan query proyek milik siswa ini.
    $terbaru = [
        ['judul' => 'Aplikasi Kasir Kantin',      'kategori' => 'Aplikasi Web',    'tanggal' => '28 Nov 2026', 'status' => 'terbit'],
        ['judul' => 'Game Petualangan Nusantara', 'kategori' => 'Game',            'tanggal' => '20 Nov 2026', 'status' => 'review'],
        ['judul' => 'Aplikasi Jadwal Sekolah',    'kategori' => 'Aplikasi Mobile', 'tanggal' => '12 Nov 2026', 'status' => 'terbit'],
        ['judul' => 'Portofolio Pribadi',         'kategori' => 'Aplikasi Web',    'tanggal' => '03 Nov 2026', 'status' => 'revisi'],
    ];

    return view('siswa.dashboard', compact('nama', 'ringkasan', 'grafik', 'kategori', 'terbaru'));
}
}
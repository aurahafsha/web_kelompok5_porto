<?php

namespace App\Http\Controllers;

class SiswaController extends Controller
{
    public function dashboard()
    {
        // Data sementara; ganti dengan query dari Model/database bila sudah siap.
        $ringkasan = [
            ['angka' => 25, 'label' => 'Total Karya Saya',    'ikon' => 'kotak'],
            ['angka' => 20, 'label' => 'Karya dipublikasikan', 'ikon' => 'cek'],
            ['angka' => 3,  'label' => 'Menunggu Review',     'ikon' => 'jam'],
            ['angka' => 2,  'label' => 'Perlu Revisi',        'ikon' => 'seru'],
        ];

        $aktivitas = [
            'bulan' => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            'nilai' => [33, 22, 24, 45, 55, 58, 72, 63, 64, 50, 51, 49],
            'sorot' => 7, // indeks bulan yang diberi tooltip (Agu)
            'tooltip' => ['tanggal' => '15 Mei 2026', 'jumlah' => 2],
        ];

        $kategori = [
            ['nama' => 'Website', 'warna' => '#1ea5e9', 'jumlah' => 12],
            ['nama' => 'Mobile',  'warna' => '#a65cf2', 'jumlah' => 8],
            ['nama' => 'Game',    'warna' => '#ec4899', 'jumlah' => 5],
            ['nama' => 'Design',  'warna' => '#f5b82e', 'jumlah' => 3],
        ];

        return view('siswa.dashboard', compact('ringkasan', 'aktivitas', 'kategori'));
    }
}
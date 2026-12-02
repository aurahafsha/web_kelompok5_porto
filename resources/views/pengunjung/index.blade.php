@extends('layouts.app')

@section('judul', 'Beranda')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/pengunjung.css') }}">
@endsection

@section('konten')
<div class="landing">

    {{-- ===================== NAVBAR (menempel di atas) ===================== --}}
    <header class="nav-landing" id="navLanding">
        <a href="#beranda" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Projects Studio"
                 onerror="this.replaceWith(Object.assign(document.createElement('span'),{textContent:'Projects Studio'}))">
        </a>

        <nav class="nav-menu" id="navMenu">
            <a href="#beranda" class="nav-item aktif">Beranda</a>
            <a href="#tentang" class="nav-item">Tentang</a>
            <a href="#kategori" class="nav-item">Kategori Karya</a>
            <a href="#galeri" class="nav-item">Galeri Karya</a>
            <a href="#ulasan" class="nav-item">Ulasan</a>
            <a href="{{ url('/daftar') }}" class="nav-item nav-daftar-mobile">Daftar</a>
        </nav>

        <div class="nav-aksi">
            <a href="{{ url('/daftar') }}" class="tombol-putih">Daftar</a>
            <a href="{{ route('login') }}" class="tombol-masuk">Masuk</a>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    {{-- ===================== HERO ===================== --}}
    <section id="beranda" class="hero">
        <div class="hero-body">

            {{-- HERO KIRI --}}
            <div class="hero-kiri">
                <h1>Mulai Tunjukkan<br>Karya, Buka Jalan<br>Karier</h1>

                <p>
                    Eksplorasi ribuan karya inovatif siswa. Bangun reputasi
                    kreatif yang terhubung dengan industri, dan kelola
                    portofolio dalam satu ruang terpadu.
                </p>

                <form class="hero-cari" method="GET" action="{{ route('galeri') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="M20 20l-4-4"/>
                    </svg>

                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari inspirasi karya ...">

                    <button type="submit">Jelajahi Karya</button>
                </form>
            </div>

            {{-- HERO KANAN --}}
            <div class="hero-kanan">

                {{-- Garis penghubung dari kotak ilustrasi ke kartu 500+ --}}
                <svg class="hero-garis" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M75 63 V92 H28"/>
                </svg>

                {{-- Kotak ilustrasi utama --}}
                <div class="hero-box">
                    <img src="{{ asset('images/hero-ilus-1.png') }}" alt="Ilustrasi Projects Studio"
                         onerror="this.style.display='none'">
                </div>

                {{-- Ikon chat kecil di kiri bawah --}}
                <img class="hero-chat" src="{{ asset('images/hero-ilus-2.png') }}" alt=""
                     onerror="this.style.display='none'">

                {{-- Kartu kepercayaan --}}
                <div class="kartu-hero kartu-atas">
                    <div class="kartu-judul">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="#ec4899" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4z"/>
                            <path d="M7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/>
                        </svg>
                        <strong>#1</strong>
                    </div>
                    <span>Dipercaya oleh<br>Ratusan Siswa</span>
                </div>

                {{-- Kartu pengguna aktif --}}
                <div class="kartu-hero kartu-bawah">
                    <strong>500+</strong>
                    <span>
                        <svg width="12" height="12" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-1a6 6 0 0 1 12 0v1M16 3a4 4 0 0 1 0 8M22 21v-1a6 6 0 0 0-4-5.6"/>
                        </svg>
                        Pengguna Aktif
                    </span>
                </div>

            </div>
        </div>
    </section>

    {{-- ===================== TENTANG ===================== --}}
    <section id="tentang" class="tentang">
        <div class="tentang-kiri reveal">
            <span class="pill">Tentang Projects Studio</span>
            <h2>Wadah Pembuktian Talenta<br>Digital <span class="teks-pink">Siswa</span></h2>
            <p>Projects Studio didirikan untuk menjembatani kreativitas siswa SMK Rekayasa Perangkat Lunak dengan standar industri modern. Kami percaya setiap baris kode, prototipe desain, dan produk yang dihasilkan layak mendapatkan panggung profesional yang terkurasi.</p>

            <div class="stat-grid">
                {{-- DATA CONTOH --}}
                <div class="stat-kartu">
                    <strong class="teks-pink">500+</strong>
                    <span>Karya Terbit</span>
                </div>
                <div class="stat-kartu">
                    <strong class="teks-pink">120+</strong>
                    <span>Siswa Aktif</span>
                </div>
                <div class="stat-kartu">
                    <strong class="teks-hijau">98%</strong>
                    <span>Siap Industri</span>
                </div>
            </div>
        </div>

        <div class="tentang-kanan reveal reveal-2">
            <div class="panel-penilaian">
                <h3>Penilaian &amp; Validasi Karya</h3>
                <p class="sub">Penilaian karya dan validasi karya siswa.</p>

                <div class="item-penilaian item-pink">
                    <span class="centang"></span>
                    <div>
                        <strong>Showcase Inovasi</strong>
                        <p>Siswa dapat menampilkan ide dan teknologi yang dikembangkan melalui karya.</p>
                    </div>
                </div>
                <div class="item-penilaian">
                    <span class="centang"></span>
                    <div>
                        <strong>Persiapan Karier</strong>
                        <p>Membantu siswa untuk mempersiapkan portofolio guna memasuki dunia kerja.</p>
                    </div>
                </div>
                <div class="item-penilaian item-pink">
                    <span class="centang"></span>
                    <div>
                        <strong>Feedback Karya</strong>
                        <p>Pengunjung memberikan motivasi, feedback, dan juga dukungan untuk siswa.</p>
                    </div>
                </div>

                <div class="panel-footer">
                    <span class="hijau-titik">92% Karya Lolos Penilaian</span>
                    <span>2026</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== KATEGORI ===================== --}}
    <section id="kategori" class="kategori">
        <div class="sec-head reveal">
            <span class="pill">Kategori Karya Siswa</span>
            <h2>Ragam Bidang Spesialisasi Teknologi</h2>
            <p>Karya dirancang dan dikembangkan sesuai minat spesialisasi industri digital terkini.</p>
        </div>

        <div class="kat-grid">
            <article class="kat-card kat-web reveal">
                <span class="kat-ikon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                </span>
                <div class="kat-judul">
                    <h3>Web Development</h3>
                    <span class="badge badge-biru">940+ Karya</span>
                </div>
                <p>Aplikasi berbasis web modern dengan arsitektur tangguh, terintegrasi basis data, dan antarmuka responsif.</p>
                <div class="tags tags-biru tags-bawah">
                    <span>Fullstack</span><span>Laravel</span><span>React</span><span>Tailwind</span>
                </div>
            </article>

            <article class="kat-card kat-mobile reveal reveal-2">
                <span class="kat-ikon">
                    <svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                </span>
                <div class="kat-judul">
                    <h3>Mobile Apps</h3>
                    <span class="badge badge-ungu">95+ Karya</span>
                </div>
                <p>Pengembangan aplikasi mobile multi-platform yang intuitif, cepat, dan siap digunakan pengguna Android maupun iOS.</p>
                <div class="tags tags-ungu">
                    <span>Flutter</span><span>Kotlin</span><span>React Native</span>
                </div>
            </article>

            <div class="kat-bawah">
                <article class="kat-card kat-game reveal">
                    <span class="kat-ikon">
                        <svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="16" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/></svg>
                    </span>
                    <div class="kat-judul">
                        <h3>Game Development</h3>
                        <span class="badge badge-pink">60+ Karya</span>
                    </div>
                    <p>Karya permainan edukasi dan petualangan interaktif dengan mekanik seru serta visual aset kreatif siswa.</p>
                    <div class="tags tags-pink tags-bawah">
                        <span>Unity</span><span>Godot</span><span>2D/3D Assets</span>
                    </div>
                </article>

                <article class="kat-card kat-ui reveal reveal-2">
                    <span class="kat-ikon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                    </span>
                    <div class="kat-judul">
                        <h3>UI/UX Design</h3>
                        <span class="badge badge-kuning">110+ Karya</span>
                    </div>
                    <p>Eksplorasi estetika dan fungsionalitas melalui riset pengguna, wireframing, serta sistem desain interaktif.</p>
                    <div class="tags tags-kuning tags-bawah">
                        <span>Design System</span><span>Figma Prototype</span><span>Wireframing</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ===================== GALERI ===================== --}}
    <section id="galeri" class="galeri">
        <div class="galeri-head reveal">
            <div>
                <span class="pill">Galeri Unggulan</span>
                <h2>Karya Terbaru Pilihan Siswa</h2>
                <p>Jelajahi inovasi digital dan desain terbaik yang telah diselesaikan oleh para siswa.</p>
            </div>
            <div class="filter-pills" id="filterGaleri">
                <button type="button" class="aktif" data-filter="semua">Semua</button>
                <button type="button" data-filter="web">Web Dev</button>
                <button type="button" data-filter="mobile">Mobile Apps</button>
                <button type="button" data-filter="ui">UI/UX Design</button>
                <button type="button" data-filter="game">Game Dev</button>
            </div>
        </div>

        {{-- DATA CONTOH: nanti dari tabel tb_proyek (status disetujui) --}}
        <div class="galeri-grid">
            <article class="kartu-karya reveal" data-kategori="web">
                <div class="karya-thumb thumb-web">
                    <button type="button" class="btn-suka" aria-label="Sukai karya">
                        <svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </button>
                    <span class="badge-thumb">Web App</span>
                    <div class="mock mw-dots"><i></i><i></i><i></i></div>
                    <div class="mock mw-side"><b></b><b></b><b></b><b></b></div>
                    <div class="mock mw-top"><b></b><b></b></div>
                    <div class="mock mw-chart"><b></b><b></b><b></b><b></b><b></b><b></b></div>
                </div>
                <div class="karya-isi">
                    <span class="pilihan">★ Pilihan Editor</span>
                    <h3>EduKasir: Point of Sales Praktikum Sekolah</h3>
                    <p class="deskripsi">Sistem kasir cerdas berbasis web untuk unit produksi SMK dengan pencatatan inventaris otomatis dan laporan penjualan.</p>
                    <div class="tags"><span>Laravel</span><span>Vue 3</span></div>
                    <div class="karya-penulis">
                        <span class="avatar-kecil">AF</span>
                        <span><b>Ahmad Fauzi</b> <span class="role">• Siswa RPL</span></span>
                    </div>
                    <div class="karya-meta">
                        <div class="stat">
                            <span><svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>240 Suka</span>
                            <span><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>1.2k Dilihat</span>
                        </div>
                        <a href="{{ route('galeri') }}">Lihat Detail →</a>
                    </div>
                </div>
            </article>

            <article class="kartu-karya reveal reveal-2" data-kategori="mobile">
                <div class="karya-thumb thumb-mobile">
                    <button type="button" class="btn-suka" aria-label="Sukai karya">
                        <svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </button>
                    <span class="badge-thumb ungu">Mobile UI</span>
                    <div class="mock mm-phone">
                        <i></i>
                        <b class="bar"></b>
                        <b class="sq a"></b><b class="sq b"></b>
                        <b class="ln l1"></b><b class="ln l2"></b>
                    </div>
                </div>
                <div class="karya-isi">
                    <h3>RuangBakat: Portofolio Kreatif &amp; Kolaborasi</h3>
                    <p class="deskripsi">Aplikasi mobile Flutter untuk menampilkan karya seni multimedia, portofolio animasi, dan feed interaktif.</p>
                    <div class="tags"><span>Flutter</span><span>Figma</span></div>
                    <div class="karya-penulis">
                        <span class="avatar-kecil">NP</span>
                        <span><b>Nadia Putri</b> <span class="role">• Siswa Multimedia</span></span>
                    </div>
                    <div class="karya-meta">
                        <div class="stat">
                            <span><svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>318 Suka</span>
                            <span><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>1.8k Dilihat</span>
                        </div>
                        <a href="{{ route('galeri') }}">Lihat Detail →</a>
                    </div>
                </div>
            </article>

            <article class="kartu-karya reveal reveal-3" data-kategori="ui">
                <div class="karya-thumb thumb-ui">
                    <button type="button" class="btn-suka" aria-label="Sukai karya">
                        <svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </button>
                    <span class="badge-thumb ungu">UI/UX System</span>
                    <div class="mock mu-label">DESIGN TOKENS</div>
                    <div class="mock mu-dots"><i></i><i></i><i></i></div>
                    <div class="mock mu-kiri"><span class="aa mock">Aa Bb Cc</span><b class="btn1"></b><b class="btn2"></b></div>
                    <div class="mock mu-kanan"><b class="sw"></b><b class="ln l1"></b><b class="ln l2"></b></div>
                </div>
                <div class="karya-isi">
                    <h3>SimpusGo: Redesign UI Perpustakaan Digital</h3>
                    <p class="deskripsi">Studi kasus desain antarmuka komprehensif dengan design tokens, auto-layout, serta prototipe interaktif.</p>
                    <div class="tags"><span>Figma</span><span>Prototype</span></div>
                    <div class="karya-penulis">
                        <span class="avatar-kecil ungu">RA</span>
                        <span><b>Rizky Ananda</b> <span class="role">• Siswa RPL</span></span>
                    </div>
                    <div class="karya-meta">
                        <div class="stat">
                            <span><svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>195 Suka</span>
                            <span><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>940 Dilihat</span>
                        </div>
                        <a href="{{ route('galeri') }}">Lihat Detail →</a>
                    </div>
                </div>
            </article>
        </div>

        <p class="galeri-kosong" id="galeriKosong" hidden>Belum ada karya pada kategori ini.</p>

        <div class="galeri-cta reveal">
            <a href="{{ route('galeri') }}" class="tombol-utama">Eksplorasi Semua Karya →</a>
        </div>
    </section>

    {{-- ===================== ULASAN ===================== --}}
    <section id="ulasan" class="ulasan-wrap">
        <div class="ulasan">
            <div class="ulasan-kiri reveal">
                <span class="bintang">★ ✦</span>
                <h2>Apa Kata Mereka<br><span class="teks-pink">Tentang Projects Studio</span></h2>
                <p>Siswa, guru pembimbing, dan mitra industri berbagi pengalaman serta apresiasi terhadap portofolio digital yang telah terkurasi rapi di Projects Studio.</p>
                <a href="{{ route('galeri') }}" class="tombol-utama">Lihat Semua →</a>
            </div>

            <div class="ulasan-kanan">
                {{-- DATA CONTOH: nanti dari tb_testimoni (status tampil) --}}
                <div class="kartu-testi reveal">
                    <span class="avatar-testi">RD</span>
                    <div>
                        <strong>Riki Dwi</strong>
                        <span>Siswa</span>
                        <p>“Tampilan portofolionya rapi banget dan bikin karya siswa jadi jauh lebih mudah dipamerkan.”</p>
                    </div>
                </div>
                <div class="kartu-testi kartu-testi-sorot reveal reveal-2">
                    <span class="avatar-testi">NP</span>
                    <div>
                        <strong>Nadia Putri</strong>
                        <span>Siswa</span>
                        <p>“Proses kurasi dan feedback-nya sangat membantu untuk menyempurnakan proyek sebelum ditampilkan ke publik.”</p>
                    </div>
                </div>
                <div class="kartu-testi reveal reveal-3">
                    <span class="avatar-testi">FR</span>
                    <div>
                        <strong>Fajar Ramadhan</strong>
                        <span>Siswa</span>
                        <p>“Senang bisa melihat beragam karya website, mobile, dan desain dari teman-teman dalam satu tempat.”</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="footer">
        <div class="footer-cta reveal">
            <div>
                <h2>Wujudkan &amp; Pamerkan Karya<br>Terbaik Siswa.</h2>
                <p>Platform terintegrasi untuk eksplorasi dan apresiasi karya siswa.</p>
            </div>
            <div class="cta-email">
                <span>Tetap Terhubung dengan Kami!</span>
                <form id="formEmail">
                    <input type="email" placeholder="Masukkan email Anda" required>
                    <button type="submit">Kirim</button>
                </form>
            </div>
        </div>

        <div class="garis-hatch"></div>

        <div class="footer-kolom reveal">
            <div>
                <h4>Informasi Kontak</h4>
                <div class="kontak-item">
                    <span class="ikon-bulat"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span>
                    projectsstudio@gmail.com
                </div>
                <div class="kontak-item">
                    <span class="ikon-bulat"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
                    +62 812-3456-7890
                </div>
            </div>
            <div>
                <h4>Tentang</h4>
                <a href="#tentang">Tentang Platform</a>
                <a href="#tentang">Penilaian dan Validasi</a>
            </div>
            <div>
                <h4>Karya &amp; Galeri</h4>
                <a href="#kategori">Kategori Karya</a>
                <a href="#galeri">Galeri Karya</a>
            </div>
            <div>
                <h4>Ikuti Kami</h4>
                {{-- Ganti URL dengan akun sosial media Projects Studio --}}
                <div class="sosial">
                    <a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/></svg>
                    </a>
                    <a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/></svg>
                    </a>
                    <a href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v5M8 8v.01M12 16v-5M12 13a2.5 2.5 0 0 1 5 0v3"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="garis-hatch"></div>

        <div class="footer-bawah">
            <span>© 2026 Projects Studio. Hak Cipta Dilindungi.</span>
            <nav>
                <a href="{{ url('/kebijakan-privasi') }}">Kebijakan Privasi</a>
                <a href="{{ url('/syarat-ketentuan') }}">Syarat &amp; Ketentuan</a>
            </nav>
        </div>
    </footer>

</div>

<script>
    document.documentElement.classList.add('js');
    (function () {
        /* ---- Animasi muncul saat digulir ---- */
        var els = document.querySelectorAll('.landing .reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('show'); });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) {
                        en.target.classList.add('show');
                        io.unobserve(en.target);
                    }
                });
            }, { threshold: 0.12 });
            els.forEach(function (el) { io.observe(el); });
        }

        /* ---- Navbar: efek saat digulir + menu aktif (scrollspy) ---- */
        var nav = document.getElementById('navLanding');
        var toggle = document.getElementById('navToggle');
        var links = document.querySelectorAll('.nav-menu .nav-item[href^="#"]');
        var ids = ['beranda', 'tentang', 'kategori', 'galeri', 'ulasan'];
        var sections = ids.map(function (id) { return document.getElementById(id); });

        function setAktif(id) {
            links.forEach(function (a) {
                a.classList.toggle('aktif', a.getAttribute('href') === '#' + id);
            });
        }

        function onScroll() {
            nav.classList.toggle('scrolled', window.scrollY > 40);

            var garis = window.scrollY + window.innerHeight * 0.4;
            var aktif = ids[0];
            sections.forEach(function (sec, i) {
                if (!sec) return;
                var atas = sec.getBoundingClientRect().top + window.scrollY;
                if (atas <= garis) aktif = ids[i];
            });
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
                aktif = 'ulasan';
            }
            setAktif(aktif);
        }

        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () { onScroll(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', onScroll);
        onScroll();

        /* ---- Menu hamburger (layar kecil) ---- */
        function tutupMenu() {
            nav.classList.remove('buka');
            toggle.setAttribute('aria-expanded', 'false');
        }
        toggle.addEventListener('click', function () {
            var buka = nav.classList.toggle('buka');
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target)) tutupMenu();
        });

        /* ---- Scroll halus untuk link #section ---- */
        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var id = a.getAttribute('href').slice(1);
                var target = id ? document.getElementById(id) : null;
                if (!target) return;
                e.preventDefault();
                tutupMenu();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.replaceState(null, '', '#' + id);
            });
        });

        /* ---- Filter galeri ---- */
        var tombol = document.querySelectorAll('#filterGaleri button');
        var kartu = document.querySelectorAll('.kartu-karya');
        var kosong = document.getElementById('galeriKosong');
        tombol.forEach(function (b) {
            b.addEventListener('click', function () {
                var f = b.getAttribute('data-filter');
                var jumlah = 0;
                tombol.forEach(function (x) { x.classList.toggle('aktif', x === b); });
                kartu.forEach(function (c) {
                    var cocok = f === 'semua' || c.getAttribute('data-kategori') === f;
                    c.hidden = !cocok;
                    if (cocok) jumlah++;
                });
                kosong.hidden = jumlah > 0;
            });
        });

        /* ---- Tombol suka (tampilan saja) ---- */
        document.querySelectorAll('.btn-suka').forEach(function (b) {
            b.addEventListener('click', function () { b.classList.toggle('suka'); });
        });

        /* ---- Form email footer (tampilan saja) ---- */
        var form = document.getElementById('formEmail');
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button');
            btn.textContent = 'Terkirim ✓';
            form.reset();
            setTimeout(function () { btn.textContent = 'Kirim'; }, 2500);
        });
    })();
</script>
@endsection
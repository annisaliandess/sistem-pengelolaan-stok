<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PACIFIC JAYA — Toko Bangunan &amp; Sistem Manajemen Stok</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_pj_icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #06141B;
        }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Palet Arctic Harbor & Deep Pacific Steel (#06141B, #11212D, #16314A, #253745, #2E4F6B, #4A5C6A, #5F7F9B, #9BA8AB, #CCD0CF, #E8EFF3) */
        .hero-stary {
            background-image:
                linear-gradient(180deg, rgba(6, 20, 27, 0.76) 0%, rgba(17, 33, 45, 0.62) 45%, rgba(6, 20, 27, 0.94) 100%),
                url('{{ asset('images/toko_pacific_jaya.jpg') }}');
            background-size: cover;
            background-position: center;
        }
        .glass-floating {
            background: rgba(17, 33, 45, 0.78);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(169, 189, 201, 0.28);
        }
        .sidebar-gradient {
            background:
                radial-gradient(circle at 12% 18%, rgba(95, 127, 155, 0.25) 0%, transparent 45%),
                linear-gradient(175deg, #06141B 0%, #11212D 55%, #253745 100%);
        }
        .brand-header-gradient {
            background: linear-gradient(135deg, #16314A 0%, #2E4F6B 55%, #5F7F9B 100%);
        }
        .grad-card-1 {
            background: linear-gradient(135deg, #06141B 0%, #16314A 52%, #2E4F6B 100%);
            box-shadow: 0 18px 36px -10px rgba(6, 20, 27, 0.45);
        }
        .grad-card-2 {
            background: linear-gradient(135deg, #11212D 0%, #253745 50%, #4A5C6A 100%);
            box-shadow: 0 18px 36px -10px rgba(17, 33, 45, 0.4);
        }
        .grad-card-3 {
            background: linear-gradient(135deg, #1E374C 0%, #2E4F6B 50%, #5F7F9B 100%);
            box-shadow: 0 18px 36px -10px rgba(46, 79, 107, 0.42);
        }
        .grad-card-4 {
            background: linear-gradient(135deg, #253745 0%, #4A5C6A 55%, #758A99 100%);
            box-shadow: 0 18px 36px -10px rgba(37, 55, 69, 0.38);
        }
        .surface-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(155, 168, 171, 0.45);
            box-shadow: 0 14px 34px -12px rgba(6, 20, 27, 0.10);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .surface-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 44px -14px rgba(6, 20, 27, 0.16);
            border-color: rgba(95, 127, 155, 0.58);
        }
        .grad-card-1, .grad-card-2, .grad-card-3, .grad-card-4, .pj-float-card {
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 30px -10px rgba(6, 20, 27, 0.16), 0 4px 12px -4px rgba(22, 49, 74, 0.08);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, filter 0.25s ease, border-color 0.25s ease;
        }
        .grad-card-1, .grad-card-2, .grad-card-3, .grad-card-4 {
            cursor: default;
        }
        .grad-card-1::after, .grad-card-2::after, .grad-card-3::after, .grad-card-4::after, .pj-float-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 22%, rgba(255, 255, 255, 0.22) 48%, transparent 74%);
            transform: translateX(-140%);
            transition: transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
            z-index: 1;
        }
        .grad-card-1:hover, .grad-card-2:hover, .grad-card-3:hover, .grad-card-4:hover, .pj-float-card:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 22px 42px -12px rgba(6, 20, 27, 0.24), 0 8px 18px -6px rgba(46, 79, 107, 0.16);
            filter: brightness(1.04);
        }
        .grad-card-1:hover::after, .grad-card-2:hover::after, .grad-card-3:hover::after, .grad-card-4:hover::after, .pj-float-card:hover::after {
            transform: translateX(140%);
        }
        .pj-float-row {
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 8px 20px -8px rgba(6, 20, 27, 0.15);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, background-color 0.2s ease;
        }
        .pj-float-row:hover {
            transform: translateY(-2px);
            background: #FFFFFF;
            box-shadow: 0 15px 28px -8px rgba(22, 49, 74, 0.22);
        }
        .nav-active {
            background: linear-gradient(90deg, rgba(95, 127, 155, 0.38) 0%, rgba(46, 79, 107, 0.14) 100%);
            border-left: 3px solid #A9BDC9;
            color: #FFFFFF !important;
        }

        /* Efek Sentuhan Ripple & Tactile Feedback Global */
        button, a, .pj-touch {
            position: relative;
            overflow: hidden;
            transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, background-color 0.2s ease, border-color 0.2s ease, opacity 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }
        button:active:not(:disabled):not(.pj-no-scale), a:active, .pj-touch:active {
            transform: scale(0.97);
        }
        /* Sembunyikan ikon reveal bawaan Microsoft Edge agar tidak bertumpuk dengan tombol mata kustom */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
        @media print {
            body * {
                visibility: hidden !important;
            }
            #pjPrintSheet, #pjPrintSheet * {
                visibility: visible !important;
            }
            #pjPrintSheet {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                height: auto !important;
                max-height: none !important;
                overflow: visible !important;
                background: #FFFFFF !important;
                color: #000000 !important;
                padding: 16px !important;
                box-shadow: none !important;
                border: none !important;
            }
        }
        .pj-ripple-wave {
            position: absolute;
            border-radius: 9999px;
            pointer-events: none;
            transform: scale(0);
            background: radial-gradient(circle, rgba(255, 255, 255, 0.45) 0%, rgba(169, 189, 201, 0.18) 65%, transparent 100%);
            animation: pjRippleAnim 0.58s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            z-index: 5;
        }
        .pj-ripple-wave.dark {
            background: radial-gradient(circle, rgba(22, 49, 74, 0.24) 0%, rgba(95, 127, 155, 0.12) 65%, transparent 100%);
        }
        @keyframes pjRippleAnim {
            to {
                transform: scale(3.2);
                opacity: 0;
            }
        }
        @keyframes pjToastIn {
            from { opacity: 0; transform: translateY(16px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes pjToastBar {
            from { width: 100%; }
            to   { width: 0%; }
        }
        .pj-toast-enter {
            animation: pjToastIn 0.34s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .pj-toast-bar {
            animation: pjToastBar 4.5s linear forwards;
        }

        /* Transisi Tab Panel & Interaksi Input/Tabel */
        @keyframes tabFadeUp {
            from { opacity: 0; transform: translateY(10px) scale(0.995); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .tab-panel.active {
            display: block;
            animation: tabFadeUp 0.34s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        input, select, textarea {
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.18s ease, background-color 0.2s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2E4F6B !important;
            box-shadow: 0 0 0 3px rgba(95, 127, 155, 0.26);
        }
        tbody tr {
            transition: background-color 0.2s ease, transform 0.18s ease;
        }

        /* Animasi Transisi Login (Splash -> Card Morph + Curved Header) */
        @keyframes pjSplashOut {
            0%   { opacity: 1; transform: scale(1); }
            72%  { opacity: 1; transform: scale(1.02); }
            100% { opacity: 0; transform: scale(1.08); visibility: hidden; pointer-events: none; }
        }
        @keyframes pjLoginCardIn {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes pjSlideUpStagger {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pjFloatOrb {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50%      { transform: translateY(-10px) translateX(6px); }
        }
        .pj-login-splash {
            animation: pjSplashOut 0.85s cubic-bezier(0.77, 0, 0.175, 1) 0.38s forwards;
        }
        .pj-login-card {
            animation: pjLoginCardIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both;
        }
        .pj-stagger-1 { animation: pjSlideUpStagger 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both; }
        .pj-stagger-2 { animation: pjSlideUpStagger 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.34s both; }
        .pj-stagger-3 { animation: pjSlideUpStagger 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.43s both; }
        .pj-stagger-4 { animation: pjSlideUpStagger 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.52s both; }
        .pj-orb-float { animation: pjFloatOrb 6s ease-in-out infinite; }

        /* Sidebar Accordion & Collapsible Expanding Rail */
        .acc-items {
            overflow: hidden;
            transition: max-height 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
            max-height: 500px;
            opacity: 1;
        }
        .acc-group.acc-closed .acc-items {
            max-height: 0;
            opacity: 0;
        }
        .acc-chevron {
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .acc-group.acc-closed .acc-chevron {
            transform: rotate(-90deg);
        }
        body.sidebar-collapsed .acc-header {
            display: none !important;
        }
        body.sidebar-collapsed .acc-group.acc-closed .acc-items {
            max-height: 500px !important;
            opacity: 1 !important;
        }

        /* Animasi Tutup / Buka Sidebar & Scroll Vertical */
        #appSidebar {
            transition: width 0.28s cubic-bezier(0.16, 1, 0.3, 1), transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            scrollbar-width: thin;
            scrollbar-color: rgba(169, 189, 201, 0.35) transparent;
        }
        #appSidebar::-webkit-scrollbar {
            width: 5px;
        }
        #appSidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        #appSidebar::-webkit-scrollbar-thumb {
            background: rgba(169, 189, 201, 0.32);
            border-radius: 9999px;
        }
        #appSidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(169, 189, 201, 0.55);
        }
        #appMainContent {
            transition: margin-left 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        body.sidebar-collapsed #appSidebar {
            width: 5rem; /* 80px */
        }
        body.sidebar-collapsed #appMainContent {
            margin-left: 5rem;
        }
        body.sidebar-collapsed .sidebar-text,
        body.sidebar-collapsed .sidebar-badge,
        body.sidebar-collapsed .sidebar-section-label {
            display: none !important;
        }
        body.sidebar-collapsed .sidebar-nav-header {
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0.45rem !important;
            padding: 0.85rem 0.5rem !important;
        }
        body.sidebar-collapsed .nav-btn {
            justify-content: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        body.sidebar-collapsed #collapseIconLeft {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="{{ $viewMode === 'dashboard' ? 'bg-gradient-to-br from-[#E8EFF3] via-[#D9E2E8] to-[#CCD0CF] min-h-screen flex' : 'bg-[#06141B] text-[#E8EFF3] min-h-screen' }} antialiased">

@php
    // Helper Gambar Fisik Asli Produk Toko Bangunan Pacific Jaya (Tersimpan Lokal & Terverifikasi)
    $getMaterialImage = function($nama, $satuan) {
        $n = strtolower($nama);
        if (str_contains($n, 'keramik') || str_contains($n, 'digiuno')) {
            return asset('images/produk/keramik.jpg');
        }
        if (str_contains($n, 'siku') && str_contains($n, 'bgs')) {
            return asset('images/produk/besi_siku_jw.jpg');
        }
        if (str_contains($n, 'siku') || str_contains($n, 'besi')) {
            return asset('images/produk/besi_siku_bgs.jpg');
        }
        if (str_contains($n, 'cat') || str_contains($n, 'yoko')) {
            return asset('images/produk/cat_yoko.jpg');
        }
        if (str_contains($n, 'kunci') || str_contains($n, 'silinder') || str_contains($n, 'martello')) {
            return asset('images/produk/silinder_kunci.jpg');
        }
        if (str_contains($n, 'lisplang')) {
            return asset('images/produk/lisplang.jpg');
        }
        return asset('images/produk/hero_konstruksi.jpg');
    };

    // Urutkan Produk Berdasarkan yang Paling Laris Terjual di Toko
    $produkTerlaris = collect($rekapPergerakan)->sortByDesc('total_terjual')->values();
    $mapTerjual = collect($rekapPergerakan)->pluck('total_terjual', 'kode_barang');
    $katalogPublikSorted = collect($katalogPublik)->sortByDesc(fn($item) => $mapTerjual[$item->kode_barang] ?? 0)->values();
@endphp

{{-- ======================================================================= --}}
{{-- MODE 1: HALAMAN DEPAN RESMI TOKO BANGUNAN PACIFIC JAYA                  --}}
{{-- ======================================================================= --}}
@if($viewMode === 'landing')
    @php
        $landingKritisCount = collect($rekapPergerakan)->filter(fn($item) => $item->stok <= $item->stok_minimum)->count();
        $landingPendingPoCount = $poButuhPersetujuan->count();
    @endphp
    <div class="p-3 sm:p-5">
        <section class="hero-stary relative rounded-3xl overflow-hidden min-h-[540px] flex flex-col justify-between p-6 sm:p-10 border border-[#5F7F9B]/35 shadow-2xl">

            <!-- Top Navbar -->
            <header class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white/95 p-1.5 flex items-center justify-center shadow-lg border border-[#A9BDC9]/50">
                        <img src="{{ asset('images/logo_pj_icon.png') }}" alt="Logo Pacific Jaya" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="font-extrabold tracking-wider text-base text-white block leading-none">PACIFIC JAYA</span>
                        <span class="text-[11px] text-[#A9BDC9] tracking-widest uppercase">Toko Bahan Bangunan &amp; Listrik</span>
                    </div>
                </div>

                <nav class="hidden md:flex items-center gap-1.5 glass-floating px-3 py-1.5 rounded-xl text-xs font-semibold text-[#CCD0CF]">
                    <a href="#modul-internal" class="px-3.5 py-1.5 rounded-lg bg-[#2E4F6B] text-white transition">Ruang Kerja</a>
                    <a href="#alur-sistem" class="px-3.5 py-1.5 rounded-lg hover:text-white transition">Alur Divisi</a>
                    <a href="#galeri-toko" class="px-3.5 py-1.5 rounded-lg hover:text-white transition">Lokasi Toko</a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#06141B]/65 border border-white/15 text-[11px] font-mono-num text-[#E8EFF3]">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span id="landingLiveClock">--:--:-- WIB</span>
                        <span class="text-[#9BA8AB]">|</span>
                        <span id="landingLiveShift" class="font-sans font-bold text-[#A9BDC9]">Operasional Toko</span>
                    </div>
                    <a href="{{ $user ? route('dashboard') : route('login') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-extrabold tracking-wide shadow-xl transition flex items-center gap-2"
                       style="background: linear-gradient(135deg, #E8EFF3 0%, #A9BDC9 100%); color: #06141B;">
                        <span>{{ $user ? 'Buka Ruang Kerja (' . strtoupper($user->peran) . ')' : 'Masuk Portal Staf' }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </header>

            <!-- Ringkasan Gerbang Operasional Toko -->
            <div class="relative z-10 max-w-3xl my-auto py-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg text-[11px] font-bold mb-4 bg-[#06141B]/70 border border-[#A9BDC9]/30 text-[#E8EFF3]">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Sistem Operasional Harian Toko Bangunan Pacific Jaya
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.14] text-white drop-shadow-sm">
                    Kendali Stok Gudang, Pengadaan &amp; Kasir Harian.
                </h1>

                <p class="mt-4 text-sm text-[#E8EFF3]/90 max-w-2xl leading-relaxed font-medium">
                    Pencatatan stok material bangunan, pengadaan PO supplier, penerimaan surat jalan, transaksi kasir, hingga pemeriksaan fisik rak toko dalam satu tempat.
                </p>

                <!-- Strip Status Operasional Langsung -->
                <div class="mt-6 grid grid-cols-3 gap-3 max-w-xl">
                    <div class="rounded-xl px-4 py-3 bg-[#06141B]/70 border border-white/15 backdrop-blur">
                        <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Katalog Aktif</span>
                        <strong class="font-mono-num text-xl font-extrabold text-white">{{ $barangs->count() }} SKU</strong>
                    </div>
                    <div class="rounded-xl px-4 py-3 bg-[#06141B]/70 border {{ $landingKritisCount > 0 ? 'border-amber-400/50' : 'border-white/15' }} backdrop-blur">
                        <span class="text-[10px] uppercase tracking-wider text-amber-200 block">Stok Menipis</span>
                        <strong class="font-mono-num text-xl font-extrabold {{ $landingKritisCount > 0 ? 'text-amber-300' : 'text-emerald-300' }}">{{ $landingKritisCount }} Item</strong>
                    </div>
                    <div class="rounded-xl px-4 py-3 bg-[#06141B]/70 border border-white/15 backdrop-blur">
                        <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Antrean PO ACC</span>
                        <strong class="font-mono-num text-xl font-extrabold text-white">{{ $landingPendingPoCount }} PO</strong>
                    </div>
                </div>
            </div>

            <!-- Akses Cepat Per Divisi -->
            <div class="relative z-10">
                <div class="glass-floating rounded-2xl p-4 shadow-2xl">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-bold text-[#E8EFF3]">
                            Pilih Divisi untuk Masuk ke Ruang Kerja
                        </span>
                        <span id="landingLiveDate" class="text-[11px] font-mono-num text-[#A9BDC9]">
                            --
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @php
                            $divisiPortal = [
                                ['username' => 'owner',  'label' => 'Owner / Pimpinan',   'desc' => 'Persetujuan PO > Rp20 Jt, Akun & Pantau'],
                                ['username' => 'admin',  'label' => 'Admin & Pengadaan',  'desc' => 'Master Material, Harga Jual & Terbit PO'],
                                ['username' => 'gudang', 'label' => 'Pengelola Gudang',   'desc' => 'Surat Jalan Masuk, Kurir & Koreksi Stok'],
                                ['username' => 'kasir',  'label' => 'Kasir Penjualan',    'desc' => 'Nota Penjualan & Rekap Harian CSV'],
                            ];
                        @endphp
                        @foreach($divisiPortal as $div)
                            <a href="{{ $user ? route('dashboard') : route('login', ['username' => $div['username']]) }}"
                               class="p-3.5 rounded-xl bg-[#06141B]/65 hover:bg-[#2E4F6B]/80 border border-[#5F7F9B]/35 hover:border-[#A9BDC9]/70 transition flex items-center justify-between gap-2 group">
                                <div>
                                    <strong class="text-xs font-extrabold text-white block">{{ $div['label'] }}</strong>
                                    <span class="text-[11px] text-[#A9BDC9] block mt-0.5">{{ $div['desc'] }}</span>
                                </div>
                                <span class="text-white/70 group-hover:translate-x-1 transition">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </section>
    </div>

    <!-- RINGKASAN ALUR KERJA HARIAN TOKO -->
    <section id="modul-internal" class="max-w-7xl mx-auto px-4 sm:px-8 py-8">
        <div class="rounded-2xl p-6 sm:p-8 shadow-xl bg-white border border-[#9BA8AB]/45 text-[#06141B]">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-[#E8EFF3]">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#06141B]">
                        Alur Kerja Harian &amp; Modul Toko Pacific Jaya
                    </h2>
                    <p class="text-xs text-[#4A5C6A] mt-0.5">
                        Akses menu kerja disesuaikan otomatis dengan peran masing-masing staf setelah login.
                    </p>
                </div>

                <a href="{{ $user ? route('dashboard') : route('login') }}"
                   class="text-xs font-bold px-5 py-2.5 rounded-xl bg-[#16314A] text-white hover:bg-[#2E4F6B] transition shadow">
                    {{ $user ? 'Buka Dashboard' : 'Masuk Sekarang' }} &rarr;
                </a>
            </div>

            @php
                $modulInternal = [
                    [
                        'accent' => '#16314A',
                        'svg' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/>',
                        'badge' => 'Admin & Owner',
                        'judul' => 'Pengadaan & Purchase Order',
                        'desk' => 'Pemesanan stok ke distributor tercatat rapi. PO bernilai di atas Rp20 juta otomatis diteruskan untuk persetujuan Owner.',
                    ],
                    [
                        'accent' => '#1D636E',
                        'svg' => '<path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
                        'badge' => 'Gudang & Admin',
                        'judul' => 'Penerimaan Surat Jalan & Kurir',
                        'desk' => 'Barang masuk diverifikasi langsung terhadap PO yang aktif sekaligus memantau jadwal pengantaran armada kurir toko.',
                    ],
                    [
                        'accent' => '#2E4F6B',
                        'svg' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M6 8h.01M10 8h.01M14 8h.01M18 8h.01M6 12h.01M10 12h.01M14 12h.01M18 12h.01M6 16h12"/>',
                        'badge' => 'Kasir & Admin',
                        'judul' => 'Pencatatan Kasir & Impor Rekap',
                        'desk' => 'Input nota penjualan ambil di toko maupun diantar kurir, serta unggah rekap harian kasir agar saldo stok tetap sinkron.',
                    ],
                    [
                        'accent' => '#4A5C6A',
                        'svg' => '<path d="M3 3v18h18"/><path d="M18 9l-5 5-4-4-3 3"/>',
                        'badge' => 'Owner & Admin',
                        'judul' => 'Pembaruan Harga Modal & Retail',
                        'desk' => 'Hitung harga pokok dari distributor ditambah ongkos angkut, pantau margin keuntungan, dan lihat tren perubahan harga.',
                    ],
                    [
                        'accent' => '#253745',
                        'svg' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/>',
                        'badge' => 'Owner & Admin',
                        'judul' => 'Master Material & Daftar Supplier',
                        'desk' => 'Daftar kode SKU, kategori, satuan barang, batas stok minimum, waktu kirim, dan nomor kontak sales supplier.',
                    ],
                    [
                        'accent' => '#92400E',
                        'svg' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
                        'badge' => 'Gudang, Admin, Owner',
                        'judul' => 'Koreksi Stok & Kontrol Keamanan',
                        'desk' => 'Penyesuaian selisih hitung rak gudang, jurnal keluar-masuk harian, serta pengawasan batas nominal transaksi staf.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($modulInternal as $mod)
                    <div class="pj-float-card rounded-2xl p-5 bg-[#F8FAFC] border border-[#9BA8AB]/45 flex flex-col justify-between gap-3">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-sm" style="background: {{ $mod['accent'] }};">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        {!! $mod['svg'] !!}
                                    </svg>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-[#E8EFF3] text-[#16314A] border border-[#9BA8AB]/40">
                                    {{ $mod['badge'] }}
                                </span>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-[#06141B]">{{ $mod['judul'] }}</h3>
                                <p class="text-xs text-[#4A5C6A] mt-1 leading-relaxed">{{ $mod['desk'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- DOKUMENTASI TOKO & PEMBAGIAN 4 PERAN -->
    <section id="alur-sistem" class="max-w-7xl mx-auto px-4 sm:px-8 pb-12 space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Kiri (7 Kolom): Foto Asli Toko & Meja Kasir Pacific Jaya -->
            <div id="galeri-toko" class="lg:col-span-7 rounded-2xl p-6 sm:p-7 flex flex-col justify-between border border-[#4A5C6A]/40 shadow-xl"
                 style="background: linear-gradient(145deg, #11212D 0%, #16314A 55%, #253745 100%);">
                <div>
                    <h3 class="text-xl font-extrabold text-white">Toko Bangunan Pacific Jaya</h3>
                    <p class="text-xs text-[#CCD0CF] mt-1.5 leading-relaxed">
                        Melayani material konstruksi dan alat listrik: pipa Rucika, granit Imperial &amp; Seranosa, Taco ACP Seven, plafon PVC &amp; Shera, atap Musim Roof, semen, cat pelapis, serta pengiriman armada kurir toko.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                    <div class="relative h-48 rounded-xl overflow-hidden border border-[#5F7F9B]/30 group">
                        <img src="{{ asset('images/toko_pacific_jaya.jpg') }}" alt="Bangunan Toko Pacific Jaya" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#06141B]/90 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3.5 text-xs font-bold text-white">Tampak Depan Toko</span>
                    </div>
                    <div class="relative h-48 rounded-xl overflow-hidden border border-[#5F7F9B]/30 group">
                        <img src="{{ asset('images/kasir.jpeg') }}" alt="Operasional Kasir Pacific Jaya" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#06141B]/90 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3.5 text-xs font-bold text-white">Meja Kasir &amp; Layanan</span>
                    </div>
                </div>
            </div>

            <!-- Kanan (5 Kolom): 4 Peran + Logo Resmi -->
            <div class="lg:col-span-5 rounded-2xl p-6 sm:p-7 flex flex-col justify-between bg-white border border-[#9BA8AB]/45 shadow-xl text-[#06141B]">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-lg font-extrabold text-[#06141B]">Pembagian 4 Peran Staf</h3>
                        <img src="{{ asset('images/logo_pacific_jaya.png') }}" alt="Pacific Jaya" class="h-10 w-auto object-contain">
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E8EFF3]">
                            <strong class="text-[#06141B] block">1. Owner</strong>
                            <span class="text-[#4A5C6A]">Persetujuan PO &gt; Rp20 juta, manajemen akun pegawai, laporan margin &amp; notifikasi aktivitas.</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E8EFF3]">
                            <strong class="text-[#06141B] block">2. Admin</strong>
                            <span class="text-[#4A5C6A]">Kelola master barang, kontak supplier, harga modal/jual, dan penerbitan PO.</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E8EFF3]">
                            <strong class="text-[#06141B] block">3. Pengelola Gudang</strong>
                            <span class="text-[#4A5C6A]">Validasi surat jalan barang masuk, jadwal kirim kurir, dan koreksi stok fisik.</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E8EFF3]">
                            <strong class="text-[#06141B] block">4. Kasir</strong>
                            <span class="text-[#4A5C6A]">Input nota penjualan harian &amp; impor rekap CSV kasir.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <a href="{{ $user ? route('dashboard') : route('login') }}"
                       class="w-full py-3 px-5 rounded-xl font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition hover:opacity-95 text-white"
                       style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                        <span>{{ $user ? 'Buka Dashboard Sekarang' : 'Masuk ke Portal Staf' }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

        </div>

        <footer class="rounded-xl px-5 py-3.5 bg-[#11212D]/85 border border-[#4A5C6A]/35 flex flex-wrap items-center justify-between gap-3 text-xs text-[#A9BDC9]">
            <span class="font-bold text-white">PACIFIC JAYA • Toko Bahan Bangunan &amp; Alat Listrik</span>
            <span>Sistem Operasional Internal</span>
        </footer>
    </section>

    <script>
        (function initLandingClock() {
            const clockEl = document.getElementById('landingLiveClock');
            const dateEl = document.getElementById('landingLiveDate');
            const shiftEl = document.getElementById('landingLiveShift');
            function tick() {
                const now = new Date();
                if (clockEl) clockEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false }) + ' WIB';
                if (dateEl) dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
                if (shiftEl) {
                    const h = now.getHours();
                    shiftEl.textContent = (h >= 7 && h < 13) ? 'Shift Pagi' : ((h >= 13 && h < 18) ? 'Shift Sore' : 'Di Luar Jam Toko');
                }
            }
            tick();
            setInterval(tick, 1000);
        })();
    </script>

{{-- ======================================================================= --}}
{{-- MODE 2: PORTAL LOGIN PROFESIONAL                                        --}}
{{-- ======================================================================= --}}
@elseif($viewMode === 'login')
    @if(!session('error') && !$errors->any())
    <!-- Splash Transisi Pembuka Gaya Modern -->
    <div id="pjLoginSplash"
         onclick="this.style.display='none'"
         class="pj-login-splash fixed inset-0 z-50 flex flex-col items-center justify-center bg-[#06141B] text-white select-none cursor-pointer">
        <div class="w-20 h-20 rounded-3xl bg-white/95 p-2 flex items-center justify-center shadow-2xl border border-[#A9BDC9]/50 animate-pulse">
            <img src="{{ asset('images/logo_pj_icon.png') }}" alt="Logo Pacific Jaya" class="w-full h-full object-contain">
        </div>
        <h2 class="mt-4 text-lg font-extrabold tracking-[0.25em] text-white">PACIFIC JAYA</h2>
        <p class="text-[11px] text-[#A9BDC9] tracking-widest uppercase mt-1">Toko Bangunan &amp; Alat Listrik</p>
    </div>
    @endif

    <!-- Overlay Transisi Masuk Saat Form Disubmit -->
    <div id="pjLoginSubmitting" class="hidden fixed inset-0 z-50 flex-col items-center justify-center bg-[#06141B]/90 backdrop-blur-md text-white transition-opacity duration-300">
        <div class="w-14 h-14 rounded-2xl border-2 border-[#A9BDC9]/40 border-t-white animate-spin"></div>
        <p class="mt-4 text-sm font-extrabold tracking-wide">Memeriksa Akun...</p>
        <p class="text-[11px] text-[#A9BDC9] mt-1">Menyiapkan ruang kerja Anda</p>
    </div>

    <div class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden"
         style="background: radial-gradient(circle at 20% 20%, rgba(95, 127, 155, 0.35) 0%, transparent 45%), linear-gradient(145deg, #06141B 0%, #11212D 50%, #253745 100%);">

        <!-- Ambient Floating Orbs -->
        <div class="pj-orb-float pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#5F7F9B]/20 blur-3xl"></div>
        <div class="pj-orb-float pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-[#2E4F6B]/25 blur-3xl" style="animation-delay: -3s;"></div>

        <div class="pj-login-card max-w-5xl w-full rounded-[32px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-[#5F7F9B]/35 relative z-10"
             style="background: linear-gradient(180deg, #E8EFF3 0%, #CCD0CF 100%); color: #06141B;">

            <!-- Kiri: Foto Asli Toko & Logo Pacific Jaya (Lebih Lebar) -->
            <div class="md:col-span-7 min-h-[460px] p-8 sm:p-10 text-[#E8EFF3] flex flex-col justify-between relative overflow-hidden md:rounded-r-[36px] shadow-xl"
                 style="background-image: linear-gradient(165deg, rgba(6,20,27,0.82) 0%, rgba(22,49,74,0.78) 55%, rgba(46,79,107,0.88) 100%), url('{{ asset('images/toko_pacific_jaya.jpg') }}'); background-size: cover; background-position: center;">

                <div class="relative z-10 pj-stagger-1">
                    <div class="flex items-center justify-between mb-8">
                        <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-2xl border border-[#A9BDC9]/30 bg-[#06141B]/65 backdrop-blur">
                            <span class="w-8 h-8 rounded-xl bg-white/95 p-1 flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/logo_pj_icon.png') }}" alt="PJ" class="w-full h-full object-contain">
                            </span>
                            <span class="font-extrabold text-xs tracking-wider">PACIFIC JAYA</span>
                        </div>
                        <a href="{{ route('landing') }}" class="text-xs font-bold text-[#E8EFF3] px-3 py-1.5 rounded-xl hover:bg-white/10 transition">
                            &larr; Beranda
                        </a>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-snug text-white mb-3 max-w-md">
                        Portal Kerja Manajemen Stok &amp; Toko
                    </h1>
                    <p class="text-xs sm:text-sm text-[#CCD0CF] leading-relaxed max-w-md">
                        Masuk sesuai akun divisi untuk mengelola katalog barang, supplier, PO pengadaan, penerimaan surat jalan gudang, kasir, dan koreksi stok.
                    </p>
                </div>

                <div class="relative z-10 border-t border-[#A9BDC9]/25 pt-4 mt-8 text-xs text-[#A9BDC9] pj-stagger-2">
                    <p class="font-bold text-white">Toko Bangunan Pacific Jaya</p>
                    <p class="text-[11px]">Material Konstruksi &amp; Alat Listrik</p>
                </div>
            </div>

            <!-- Kanan: Form Otentikasi (Ringkas) -->
            <div class="md:col-span-5 p-7 sm:p-9 flex flex-col justify-center">
                <div class="pj-stagger-1">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2E4F6B]">Masuk Akun Pegawai</span>
                    <h2 class="text-2xl font-extrabold text-[#06141B] mt-1">Masuk ke Ruang Kerja</h2>
                    <p class="text-xs text-[#4A5C6A] mb-6">Masukkan akun sesuai divisi operasional Anda.</p>
                </div>

                @if(session('error'))
                    <div class="bg-rose-900/10 border border-rose-800/30 text-rose-900 px-4 py-2.5 rounded-2xl text-xs font-semibold mb-4 pj-stagger-2">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-emerald-900/10 border border-emerald-800/30 text-emerald-900 px-4 py-2.5 rounded-2xl text-xs font-semibold mb-4 pj-stagger-2">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" id="formLoginUtama" autocomplete="off" class="space-y-4 pj-stagger-2"
                      onsubmit="const ov = document.getElementById('pjLoginSubmitting'); if(ov){ ov.classList.remove('hidden'); ov.classList.add('flex'); }">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#11212D] mb-1.5" for="login_username">Username</label>
                        <input type="text" name="username" id="login_username"
                            value="{{ old('username', request('username', '')) }}"
                            placeholder="Masukkan username akun"
                            autocomplete="off" autocapitalize="none" spellcheck="false"
                            @if(!filled(old('username', request('username', '')))) readonly onfocus="this.removeAttribute('readonly')" onmousedown="this.removeAttribute('readonly')" @endif
                            required
                            class="w-full border border-[#9BA8AB] bg-white rounded-2xl px-4 py-2.5 text-sm font-semibold text-[#06141B]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#11212D] mb-1.5" for="login_password">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="login_password"
                                value=""
                                placeholder="Masukkan kata sandi"
                                autocomplete="new-password"
                                readonly onfocus="this.removeAttribute('readonly')" onmousedown="this.removeAttribute('readonly')"
                                required
                                class="w-full border border-[#9BA8AB] bg-white rounded-2xl px-4 py-2.5 pr-12 text-sm font-semibold text-[#06141B]">
                            <button type="button" id="togglePwdBtn" onclick="togglePasswordLogin()"
                                title="Tampilkan kata sandi" aria-label="Tampilkan kata sandi" aria-pressed="false"
                                style="position: absolute; right: 0.5rem; top: 0; bottom: 0; margin: auto; height: 2.25rem; width: 2.25rem; z-index: 20;"
                                class="pj-no-scale rounded-xl text-[#2E4F6B] hover:bg-[#E8EFF3] hover:text-[#06141B] transition flex items-center justify-center cursor-pointer">
                                <!-- Mata Tertutup (default saat kata sandi tersembunyi) -->
                                <svg id="eyeClosedIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" class="w-5 h-5 pointer-events-none" style="display: block;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                                <!-- Mata Terbuka (tampil saat kata sandi terlihat) -->
                                <svg id="eyeOpenIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" class="w-5 h-5 hidden pointer-events-none" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full text-white font-bold py-3.5 rounded-2xl text-xs uppercase tracking-wider shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all"
                        style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 55%, #5F7F9B 100%);">
                        Masuk ke Sistem &rarr;
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        function togglePasswordLogin() {
            const inp = document.getElementById('login_password');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');
            const btn = document.getElementById('togglePwdBtn');
            if (!inp || !eyeOpen || !eyeClosed) return;
            const showPlain = inp.type === 'password';
            inp.type = showPlain ? 'text' : 'password';
            eyeOpen.style.display = showPlain ? 'block' : 'none';
            eyeClosed.style.display = showPlain ? 'none' : 'block';
            eyeOpen.classList.toggle('hidden', !showPlain);
            eyeClosed.classList.toggle('hidden', showPlain);
            if (btn) {
                btn.title = showPlain ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
                btn.setAttribute('aria-label', btn.title);
                btn.setAttribute('aria-pressed', showPlain ? 'true' : 'false');
            }
        }
        (function bersihkanAutofillBrowser() {
            const adaPresetUsername = @json(filled(old('username', request('username', ''))));
            function resetJikaAutofill() {
                const uInp = document.getElementById('login_username');
                const pInp = document.getElementById('login_password');
                if (uInp && !adaPresetUsername && uInp.hasAttribute('readonly')) {
                    uInp.value = '';
                }
                if (pInp && pInp.hasAttribute('readonly')) {
                    pInp.value = '';
                }
            }
            window.addEventListener('pageshow', resetJikaAutofill);
            document.addEventListener('DOMContentLoaded', () => {
                resetJikaAutofill();
                setTimeout(resetJikaAutofill, 80);
            });
        })();
    </script>

{{-- ======================================================================= --}}
{{-- MODE 3: DASHBOARD INTERNAL HYBRID (LECTOR GAMBAR 2 + PLANFIX GAMBAR 3)  --}}
{{-- ======================================================================= --}}
@else
    @php
        $defaultTab = match($user->peran) {
            'kasir' => 'kasir',
            'gudang' => 'gudang',
            default => 'monitoring'
        };
        $activeTab = request('tab', $defaultTab);
        $stokKritisCount = $peringatanStokMinimum->count();
        $pendingAccCount = $poButuhPersetujuan->count();
    @endphp

    <!-- SIDEBAR NAVIGASI KIRI (BISA TUTUP / BUKA) -->
    <aside id="appSidebar" class="w-64 sidebar-gradient text-[#CCD0CF] flex flex-col justify-between h-screen overflow-y-auto overflow-x-hidden fixed left-0 top-0 z-30 shadow-2xl border-r border-[#4A5C6A]/30">
        <div>
            <div class="brand-header-gradient sidebar-nav-header px-5 py-4 flex items-center justify-between gap-2 shadow-md border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-white/95 p-1 flex items-center justify-center shadow border border-[#E8EFF3]/50">
                        <img src="{{ asset('images/logo_pj_icon.png') }}" alt="PJ" class="w-full h-full object-contain">
                    </div>
                    <div class="sidebar-text overflow-hidden min-w-0">
                        <span class="block text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Manajemen Stok</span>
                        <span class="block text-xs font-bold text-white truncate">Menu Operasional</span>
                    </div>
                </div>
                <button type="button" onclick="toggleSidebar()" title="Tutup / Buka Menu"
                        class="text-[#E8EFF3] hover:text-white p-1.5 rounded-xl hover:bg-[#06141B]/35 transition shrink-0">
                    <svg id="collapseIconLeft" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M11 17l-5-5 5-5M18 17l-5-5 5-5"/>
                    </svg>
                </button>
            </div>

            <div class="px-3 py-4 space-y-2">
                <!-- Grup 1: Monitoring & Analitik -->
                @if(in_array($user->peran, ['owner', 'admin', 'gudang']))
                <div class="acc-group" id="acc-monitoring">
                    <button type="button" onclick="toggleAccordion('acc-monitoring')"
                            class="acc-header w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-[#9BA8AB] hover:text-white transition">
                        <span>Monitoring</span>
                        <svg class="acc-chevron w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="acc-items space-y-1 mt-1">
                        <button type="button" onclick="bukaTab('monitoring')" id="nav-monitoring" title="Analitik & Grafik"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 9l-5 5-4-4-3 3"/></svg>
                                <span class="sidebar-text">{{ $canSeeCost ? 'Analitik & Proyeksi' : 'Analitik Gudang' }}</span>
                            </span>
                        </button>
                    </div>
                </div>
                @endif

                <!-- Grup 2: Master Data & Harga -->
                <div class="acc-group" id="acc-master">
                    <button type="button" onclick="toggleAccordion('acc-master')"
                            class="acc-header w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-[#9BA8AB] hover:text-white transition">
                        <span>Master Data</span>
                        <svg class="acc-chevron w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="acc-items space-y-1 mt-1">
                        <button type="button" onclick="bukaTab('barang')" id="nav-barang" title="Katalog & Stok Master"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                <span class="sidebar-text">Katalog &amp; Stok Master</span>
                            </span>
                            <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-mono-num font-bold {{ $stokKritisCount > 0 ? 'bg-amber-400 text-[#06141B]' : 'bg-[#253745] text-[#A9BDC9]' }}">
                                {{ $barangs->count() }}
                            </span>
                        </button>

                        @if(in_array($user->peran, ['owner', 'admin']))
                        <button type="button" onclick="bukaTab('supplier')" id="nav-supplier" title="Master Supplier & Telepon"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
                                <span class="sidebar-text">Master Supplier</span>
                            </span>
                            <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-mono-num font-bold bg-[#253745] text-[#A9BDC9]">
                                {{ $suppliers->count() }}
                            </span>
                        </button>

                        <button type="button" onclick="bukaTab('harga')" id="nav-harga" title="Manajemen Harga & HPP"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                <span class="sidebar-text">Manajemen Harga &amp; HPP</span>
                            </span>
                        </button>
                        @endif
                    </div>
                </div>

                <!-- Grup 3: Operasional Transaksi -->
                <div class="acc-group" id="acc-ops">
                    <button type="button" onclick="toggleAccordion('acc-ops')"
                            class="acc-header w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-[#9BA8AB] hover:text-white transition">
                        <span>Operasional</span>
                        <svg class="acc-chevron w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="acc-items space-y-1 mt-1">
                        @if(in_array($user->peran, ['owner', 'admin']))
                        <button type="button" onclick="bukaTab('po')" id="nav-po" title="Purchase Order (PO)"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
                                <span class="sidebar-text">Purchase Order (PO)</span>
                            </span>
                            <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-mono-num font-bold {{ $pendingAccCount > 0 ? 'bg-amber-400 text-[#06141B]' : 'bg-[#253745] text-[#A9BDC9]' }}">
                                {{ $pendingAccCount > 0 ? $pendingAccCount . ' ACC' : $daftarPo->count() }}
                            </span>
                        </button>
                        @endif

                        @if(in_array($user->peran, ['owner', 'gudang', 'admin']))
                        <button type="button" onclick="bukaTab('gudang')" id="nav-gudang" title="Penerimaan Gudang & Kurir"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                <span class="sidebar-text">Penerimaan &amp; Kurir</span>
                            </span>
                        </button>
                        @endif

                        @if(in_array($user->peran, ['owner', 'kasir', 'admin']))
                        <button type="button" onclick="bukaTab('kasir')" id="nav-kasir" title="Kasir & Ringkasan Penjualan"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M6 8h.01M10 8h.01M14 8h.01M18 8h.01M6 12h.01M10 12h.01M14 12h.01M18 12h.01M6 16h12"/></svg>
                                <span class="sidebar-text">{{ $user->peran === 'kasir' ? 'Kasir & Penjualan' : 'Sinkronisasi Kasir' }}</span>
                            </span>
                        </button>
                        @endif

                        @if(in_array($user->peran, ['owner', 'gudang', 'admin']))
                        <button type="button" onclick="bukaTab('opname')" id="nav-opname" title="Mutasi & Koreksi Stok"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                <span class="sidebar-text">Mutasi &amp; Koreksi Stok</span>
                            </span>
                            <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-mono-num font-bold bg-[#253745] text-[#A9BDC9]">
                                {{ $daftarKoreksi->count() }}
                            </span>
                        </button>
                        @endif
                    </div>
                </div>

                @if($user->peran === 'owner')
                <!-- Grup 4: Administrasi Owner -->
                <div class="acc-group" id="acc-admin">
                    <button type="button" onclick="toggleAccordion('acc-admin')"
                            class="acc-header w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-[#9BA8AB] hover:text-white transition">
                        <span>Administrasi</span>
                        <svg class="acc-chevron w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="acc-items space-y-1 mt-1">
                        <button type="button" onclick="bukaTab('pengguna')" id="nav-pengguna" title="Kelola Akun & Audit Log"
                            class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-r-xl text-xs font-semibold text-[#A9BDC9] hover:text-white hover:bg-[#253745]/50 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <span class="sidebar-text">Akun &amp; Audit Log</span>
                            </span>
                        </button>
                    </div>
                </div>
                @endif

                <div class="pt-3 mt-3 border-t border-[#253745]">
                    <p class="sidebar-section-label px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#9BA8AB] mb-2">
                        Halaman Depan
                    </p>
                    <a href="{{ route('landing') }}" title="Katalog Etalase Depan"
                       class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold text-[#E8EFF3] bg-[#253745]/60 hover:bg-[#2E4F6B] transition border border-[#5F7F9B]/30">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-[#A9BDC9]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <span class="sidebar-text">Katalog Etalase Depan</span>
                        </span>
                        <span class="sidebar-text">&nearr;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tombol Collapse Menu & Logout -->
        <div class="p-3.5 border-t border-[#253745] bg-[#06141B]/60 space-y-2.5 shrink-0">
            <button type="button" onclick="toggleSidebar()"
                    class="w-full py-2 px-3 rounded-xl bg-[#253745]/70 hover:bg-[#2E4F6B] text-[#A9BDC9] hover:text-white text-xs font-bold transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                <span class="sidebar-text">Tutup / Buka Menu</span>
            </button>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar / Ganti Akun"
                    class="w-full py-2 px-3 rounded-xl bg-[#11212D] hover:bg-[#2E4F6B] border border-[#4A5C6A]/50 text-[#E8EFF3] text-xs font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    <span class="sidebar-text">Keluar / Ganti Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA KANAN -->
    <div id="appMainContent" class="flex-1 ml-64 flex flex-col min-h-screen">

        <!-- TOPBAR RINGKAS (KIRI: NAMA PACIFIC JAYA + USER | TENGAH: PENCARIAN | KANAN: TOMBOL AKSI & NOTIFIKASI) -->
        <header class="bg-white/95 backdrop-blur-md border-b border-[#9BA8AB]/40 px-6 py-3 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-40 shadow-sm">
            <div class="flex flex-wrap items-center gap-5 flex-1 min-w-0">
                <!-- Kiri: Nama PACIFIC JAYA + Pengguna Aktif di Bawahnya (Tanpa Duplikat Logo & Tetap Tampil Saat Sidebar Ditutup) -->
                <div class="leading-tight shrink-0 pr-3 border-r border-[#9BA8AB]/40" id="topbarBrandIdentity">
                    <h1 class="font-extrabold text-[#06141B] text-sm tracking-wider leading-none">PACIFIC JAYA</h1>
                    <div class="mt-1 flex items-center gap-1.5 text-[11px]">
                        <span class="font-extrabold text-[#16314A]">{{ $user->nama }}</span>
                        <span class="text-[#9BA8AB]">&bull;</span>
                        <span class="font-bold uppercase tracking-wider text-[10px] text-[#2E4F6B]">Divisi {{ ucfirst($user->peran) }}</span>
                    </div>
                </div>

                <!-- Pencarian Global Tetap Tersedia di Header -->
                <div class="relative flex-1 min-w-[200px] max-w-md">
                    <svg class="w-4 h-4 text-[#4A5C6A] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input type="text" id="globalSearchInput" oninput="filterTabelBarang(this.value)"
                           placeholder="Cari kode SKU, nama material, satuan, atau status stok..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl text-xs font-medium bg-[#E8EFF3] border border-[#9BA8AB]/60 text-[#06141B] placeholder-[#4A5C6A] focus:outline-none focus:ring-2 focus:ring-[#2E4F6B]">
                </div>
            </div>

            <!-- Kanan: Tombol Aksi Cepat & Lonceng Notifikasi -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if(in_array($user->peran, ['owner', 'admin']))
                    <button type="button" onclick="bukaTab('harga')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold text-white shadow-sm transition"
                            style="background: linear-gradient(135deg, #16314A, #2E4F6B);">
                        + Pembaruan Harga
                    </button>
                    <button type="button" onclick="bukaTab('po')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold text-white shadow-sm transition"
                            style="background: linear-gradient(135deg, #253745, #4A5C6A);">
                        + Buat PO
                    </button>
                @endif
                @if(in_array($user->peran, ['owner', 'gudang']))
                    <button type="button" onclick="bukaTab('gudang')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold bg-[#E8EFF3] hover:bg-[#CCD0CF] text-[#11212D] border border-[#9BA8AB] transition">
                        + Surat Jalan
                    </button>
                @endif
                @if(in_array($user->peran, ['owner', 'kasir']))
                    <button type="button" onclick="bukaTab('kasir')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold bg-[#E8EFF3] hover:bg-[#CCD0CF] text-[#11212D] border border-[#9BA8AB] transition">
                        + Sinkronisasi Kasir
                    </button>
                @endif

                <span id="dashboardLiveClock" class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#E8EFF3]/80 border border-[#9BA8AB]/45 text-[11px] font-mono-num font-bold text-[#16314A]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>--:-- WIB</span>
                </span>

                <div class="h-6 w-px bg-[#9BA8AB]/50 mx-1"></div>

                @if($user->peran === 'owner')
                <!-- TOMBOL BUKA HALAMAN / TAB NOTIFIKASI AKTIVITAS & LOGIN (KHUSUS OWNER) -->
                <div class="relative overflow-visible" id="notifLoginWrapper">
                    <button type="button" id="btnNotifLogin" onclick="bukaTab('notifikasi')"
                            title="Buka Halaman Notifikasi Aktivitas Karyawan &amp; Login ({{ $unreadNotifCount }} belum dibaca)" aria-label="Buka Halaman Notifikasi"
                            class="p-2.5 rounded-xl bg-[#E8EFF3] hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                        </svg>
                    </button>
                    @if($unreadNotifCount > 0)
                        <span id="notifLoginCountBadge" class="pointer-events-none absolute -top-1.5 -right-1.5 min-w-[19px] h-[19px] px-1 rounded-full bg-amber-600 text-white text-[10px] font-mono-num font-extrabold flex items-center justify-center shadow ring-2 ring-white z-10">
                            {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                        </span>
                    @elseif(count($readNotifications) > 0)
                        <span id="notifHistoryDotBadge" class="pointer-events-none absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-[#2E4F6B] ring-2 ring-white z-10"></span>
                    @endif
                </div>
                @endif
            </div>
        </header>

        <main class="p-7 space-y-6 flex-1">

            @php
                $toastSuccessMsg = session('success') ?? session('flash_success');
                $toastErrorMsg = session('error');
            @endphp
            @if($toastSuccessMsg || $toastErrorMsg || $errors->any())
                <div id="pjToastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none">
                    @if($toastSuccessMsg)
                        <div class="pj-toast-item pj-toast-enter pointer-events-auto rounded-2xl overflow-hidden shadow-2xl border border-[#A9BDC9]/50 text-white"
                             style="background: linear-gradient(135deg, #06141B 0%, #16314A 70%, #2E4F6B 100%);">
                            <div class="px-4 py-3.5 flex items-start justify-between gap-3 text-xs">
                                <div class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-emerald-500/25 text-emerald-300 flex items-center justify-center shrink-0 mt-0.5 font-extrabold">&#10003;</span>
                                    <div>
                                        <strong class="block text-white font-extrabold">Berhasil</strong>
                                        <span class="text-[#E8EFF3] leading-relaxed">{{ $toastSuccessMsg }}</span>
                                    </div>
                                </div>
                                <button type="button" onclick="this.closest('.pj-toast-item').remove()" class="pj-no-scale text-[#A9BDC9] hover:text-white font-bold text-sm leading-none p-1">&times;</button>
                            </div>
                            <div class="h-1 bg-white/10"><div class="pj-toast-bar h-full bg-emerald-400"></div></div>
                        </div>
                    @endif

                    @if($toastErrorMsg)
                        <div class="pj-toast-item pj-toast-enter pointer-events-auto rounded-2xl overflow-hidden shadow-2xl border border-rose-500/50 bg-rose-950 text-rose-100">
                            <div class="px-4 py-3.5 flex items-start justify-between gap-3 text-xs">
                                <div class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-rose-500/25 text-rose-300 flex items-center justify-center shrink-0 mt-0.5 font-extrabold">!</span>
                                    <div>
                                        <strong class="block text-white font-extrabold">Perhatian</strong>
                                        <span class="leading-relaxed">{{ $toastErrorMsg }}</span>
                                    </div>
                                </div>
                                <button type="button" onclick="this.closest('.pj-toast-item').remove()" class="pj-no-scale text-rose-300 hover:text-white font-bold text-sm leading-none p-1">&times;</button>
                            </div>
                            <div class="h-1 bg-white/10"><div class="pj-toast-bar h-full bg-rose-400"></div></div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="pj-toast-item pj-toast-enter pointer-events-auto rounded-2xl overflow-hidden shadow-2xl border border-rose-500/50 bg-rose-950 text-rose-100">
                            <div class="px-4 py-3.5 flex items-start justify-between gap-3 text-xs">
                                <ul class="list-disc list-inside space-y-0.5">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" onclick="this.closest('.pj-toast-item').remove()" class="pj-no-scale text-rose-300 hover:text-white font-bold text-sm leading-none p-1">&times;</button>
                            </div>
                            <div class="h-1 bg-white/10"><div class="pj-toast-bar h-full bg-rose-400"></div></div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- TAB 1: ANALITIK & PROYEKSI INTELIJEN (OWNER, ADMIN, GUDANG - LEGA DENGAN SUB-NAVIGASI & 4 KARTU VARIATIF) -->
            @if(in_array($user->peran, ['owner', 'admin', 'gudang']))
            @php
                $defaultSubAnalitik = $canSeeCost ? request('sub_analitik', 'proyeksi') : request('sub_analitik', 'grafik');
            @endphp
            <div id="panel-monitoring" class="tab-panel space-y-6">

                <!-- 4 KARTU RINGKASAN VARIATIF (TIDAK MONOTON & BISA DIKLIK KE MENU TERKAIT) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- Kartu 1: Navy Gelap + Katalog -->
                    <button type="button" onclick="bukaTab('barang')"
                            class="pj-float-card text-left rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between border border-[#5F7F9B]/30"
                            style="background: linear-gradient(135deg, #06141B 0%, #16314A 100%);">
                        <div class="flex items-start justify-between w-full">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#A9BDC9]">Total Katalog Material</span>
                                <p class="font-mono-num text-3xl font-extrabold mt-1"><span class="pj-count-up" data-target="{{ $barangs->count() }}">{{ $barangs->count() }}</span> <span class="text-xs font-normal text-[#CCD0CF]">SKU</span></p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/10 text-[#E8EFF3] border border-white/15">Katalog &rarr;</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between w-full text-[11px] text-[#A9BDC9]">
                            <span>Persediaan Gudang Utama</span>
                            <span class="font-bold text-white">Buka Stok</span>
                        </div>
                    </button>

                    <!-- Kartu 2: Amber Alert Kontras (Saat Kritis) / Teal -->
                    <button type="button" onclick="bukaTab('barang')"
                            class="pj-float-card text-left rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between border {{ $stokKritisCount > 0 ? 'border-amber-300/50' : 'border-emerald-300/30' }}"
                            style="background: {{ $stokKritisCount > 0 ? 'linear-gradient(135deg, #5C2808 0%, #92400E 55%, #D97706 100%)' : 'linear-gradient(135deg, #062E2B 0%, #0F524C 100%)' }};">
                        <div class="flex items-start justify-between w-full">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider {{ $stokKritisCount > 0 ? 'text-amber-200' : 'text-emerald-200' }}">Stok Di Bawah Minimum</span>
                                <p class="font-mono-num text-3xl font-extrabold mt-1 text-white">
                                    <span class="pj-count-up" data-target="{{ $stokKritisCount }}">{{ $stokKritisCount }}</span> <span class="text-xs font-normal opacity-80">Item</span>
                                </p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-black/25 text-white border border-white/20">
                                {{ $stokKritisCount > 0 ? 'Perlu Restock' : 'Semua Aman' }}
                            </span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between w-full text-[11px] text-white/90">
                            <span>Prioritas Pemesanan Ulang</span>
                            <span class="font-bold">Lihat Daftar &rarr;</span>
                        </div>
                    </button>

                    <!-- Kartu 3: Kontras Cerah Putih Kaca (Memecah Monoton Gelap) -->
                    <div class="pj-float-card rounded-2xl p-5 bg-white/95 text-[#06141B] relative overflow-hidden flex flex-col justify-between border border-[#9BA8AB]/60">
                        <div class="flex items-start justify-between">
                            <div>
                                @if($canSeeCost)
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#2E4F6B]">Margin Produk Terpilih</span>
                                    <p class="font-mono-num text-3xl font-extrabold mt-1 text-[#06141B]">{{ $marginAktual }}%</p>
                                @else
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#2E4F6B]">Jadwal Pengantaran Kurir</span>
                                    <p class="font-mono-num text-3xl font-extrabold mt-1 text-[#06141B]">{{ $daftarPengantaranKurir->count() }} <span class="text-xs font-normal text-[#4A5C6A]">Order</span></p>
                                @endif
                            </div>
                            <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-[#E8EFF3] text-[#16314A] border border-[#9BA8AB]/50">
                                @if($canSeeCost)
                                    Acuan {{ $targetMarginAktif }}%
                                @else
                                    Armada Kurir
                                @endif
                            </span>
                        </div>
                        @if($canSeeCost)
                            @php $barPct = min(100, max(10, round(($marginAktual / max(1, $targetMarginAktif * 2)) * 100))); @endphp
                            <div class="mt-3 space-y-1.5">
                                <div class="w-full h-2 rounded-full bg-[#E8EFF3] overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $barPct }}%; background: linear-gradient(90deg, #16314A, #5F7F9B);"></div>
                                </div>
                                <span class="text-[11px] text-[#4A5C6A] block truncate font-semibold">{{ $selectedBarang->nama_barang ?? '-' }}</span>
                            </div>
                        @else
                            <div class="mt-4 pt-3 border-t border-[#9BA8AB]/30 text-[11px] text-[#4A5C6A] font-semibold">
                                Siap kirim armada toko
                            </div>
                        @endif
                    </div>

                    <!-- Kartu 4: Gradien Baja Medium -->
                    <button type="button" onclick="bukaTab('{{ $canSeeCost ? 'po' : 'gudang' }}')"
                            class="pj-float-card text-left rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between border border-[#A9BDC9]/30"
                            style="background: linear-gradient(135deg, #223E56 0%, #4A6D8A 100%);">
                        <div class="flex items-start justify-between w-full">
                            <div>
                                @if($canSeeCost)
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#E8EFF3]">Persetujuan PO (&gt; 20 Jt)</span>
                                    <p class="font-mono-num text-3xl font-extrabold mt-1 {{ $pendingAccCount > 0 ? 'text-amber-300' : 'text-white' }}"><span class="pj-count-up" data-target="{{ $pendingAccCount }}">{{ $pendingAccCount }}</span> <span class="text-xs font-normal text-[#E8EFF3]">PO</span></p>
                                @else
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#E8EFF3]">PO Siap Diterima Gudang</span>
                                    @php $poSiapGudangCount = $daftarPo->whereIn('status_po', ['Dipesan', 'Disetujui'])->count(); @endphp
                                    <p class="font-mono-num text-3xl font-extrabold mt-1 text-white"><span class="pj-count-up" data-target="{{ $poSiapGudangCount }}">{{ $poSiapGudangCount }}</span> <span class="text-xs font-normal text-[#E8EFF3]">PO</span></p>
                                @endif
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/15 text-white">
                                {{ $canSeeCost ? 'Persetujuan Pemilik' : 'Penerimaan' }}
                            </span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between w-full text-[11px] text-[#E8EFF3]">
                            <span>
                                @if($canSeeCost)
                                    {{ $pendingAccCount > 0 ? 'Menunggu ACC Owner' : 'Semua PO terkendali' }}
                                @else
                                    Validasi surat jalan
                                @endif
                            </span>
                            <span class="font-bold">Lihat &rarr;</span>
                        </div>
                    </button>

                </div>

                <!-- SUB-NAVIGASI ANALITIK (AGAR TIDAK PADAT & SESAK DALAM 1 LAYAR) -->
                <div class="flex flex-wrap items-center justify-between gap-3 bg-white/85 backdrop-blur px-4 py-3 rounded-2xl border border-[#9BA8AB]/45 shadow-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($canSeeCost)
                        <button type="button" id="subBtn-proyeksi" onclick="bukaSubAnalitik('proyeksi')"
                                class="sub-analitik-btn px-4 py-2 rounded-xl text-xs font-extrabold transition">
                            Proyeksi Harga &amp; Stok
                        </button>
                        @endif
                        <button type="button" id="subBtn-grafik" onclick="bukaSubAnalitik('grafik')"
                                class="sub-analitik-btn px-4 py-2 rounded-xl text-xs font-extrabold transition">
                            Grafik Operasional &amp; Perputaran
                        </button>
                        <button type="button" id="subBtn-logistik" onclick="bukaSubAnalitik('logistik')"
                                class="sub-analitik-btn px-4 py-2 rounded-xl text-xs font-extrabold transition">
                            Aktivitas &amp; Kapasitas Material
                        </button>
                    </div>
                    <span class="text-[11px] text-[#4A5C6A] font-semibold hidden sm:inline">Ringkasan analitik operasional toko</span>
                </div>

                @if($canSeeCost)
                <!-- SUB-VIEW 1: PROYEKSI HARGA & KETAHANAN STOK -->
                <div id="subPanel-proyeksi" class="sub-analitik-panel space-y-6">

                    <!-- Strip Terlaris Ringkas Horizontal (4 Item Kompak) -->
                    <div class="surface-card rounded-[26px] p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2E4F6B]">Produk Terlaris</span>
                                <h3 class="text-sm font-extrabold text-[#06141B]">Pilih Material Terlaris untuk Melihat Proyeksinya</h3>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach($produkTerlaris->take(4) as $rank => $top)
                                @php
                                    $topImg = $getMaterialImage($top->nama_barang, $top->satuan);
                                    $isSelected = ($selectedBarang && $selectedBarang->kode_barang === $top->kode_barang);
                                @endphp
                                <a href="{{ route('dashboard', ['tab' => 'monitoring', 'sub_analitik' => 'proyeksi', 'kode_barang_grafik' => $top->kode_barang, 'periode_moving' => $periodeMoving]) }}"
                                   class="flex items-center gap-3 p-2.5 rounded-2xl border transition-all {{ $isSelected ? 'bg-[#16314A] text-white border-[#16314A] shadow-md' : 'bg-[#E8EFF3]/75 hover:bg-white text-[#06141B] border-[#9BA8AB]/50' }}">
                                    <img src="{{ $topImg }}" alt="{{ $top->nama_barang }}" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-white/30">
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[9px] font-extrabold uppercase {{ $isSelected ? 'text-amber-300' : 'text-[#2E4F6B]' }} block">
                                            #{{ $rank + 1 }} Terlaris &bull; {{ $top->total_terjual }} {{ strtoupper($top->satuan) }}
                                        </span>
                                        <p class="text-xs font-extrabold truncate">{{ $top->nama_barang }}</p>
                                        <span class="text-[10px] font-mono-num {{ $isSelected ? 'text-[#CCD0CF]' : 'text-[#4A5C6A]' }}">
                                            Stok: {{ $top->stok }} &bull; Rp {{ number_format($top->harga_jual, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2 Kolom Lega: Grafik Fluktuasi Harga (7 Cols) + Proyeksi Ketahanan Stok (5 Cols) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                        <div class="lg:col-span-7 surface-card rounded-[26px] p-6 flex flex-col justify-between space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#9BA8AB]/35 pb-4">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2E4F6B]">Analisis Harga &amp; Margin</span>
                                    <h3 class="text-base font-extrabold text-[#06141B]">Fluktuasi HPP &amp; Harga Retail</h3>
                                </div>
                                <form action="{{ route('dashboard') }}" method="GET">
                                    <input type="hidden" name="tab" value="monitoring">
                                    <input type="hidden" name="sub_analitik" value="proyeksi">
                                    <input type="hidden" name="periode_moving" value="{{ $periodeMoving }}">
                                    <select name="kode_barang_grafik" onchange="this.form.submit()"
                                        class="rounded-xl px-3 py-2 text-xs font-bold text-white shadow-sm cursor-pointer"
                                        style="background: linear-gradient(135deg, #11212D, #2E4F6B);">
                                        @foreach($barangs as $b)
                                            <option value="{{ $b->kode_barang }}" {{ $selectedBarang->kode_barang === $b->kode_barang ? 'selected' : '' }} class="bg-[#11212D] text-white">
                                                [{{ $b->kode_barang }}] {{ $b->nama_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="p-3 rounded-2xl text-white" style="background: linear-gradient(145deg, #06141B, #16314A);">
                                    <span class="text-[10px] text-[#A9BDC9] block">Harga Pokok (HPP)</span>
                                    <strong class="font-mono-num text-sm">Rp {{ number_format($selectedBarang->harga_modal, 0, ',', '.') }}</strong>
                                </div>
                                <div class="p-3 rounded-2xl bg-[#E8EFF3] border border-[#9BA8AB]/60">
                                    <span class="text-[10px] text-[#4A5C6A] font-bold block">Harga Retail</span>
                                    <strong class="font-mono-num text-sm text-[#06141B]">Rp {{ number_format($selectedBarang->harga_jual, 0, ',', '.') }}</strong>
                                </div>
                                <div class="p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/40">
                                    <span class="text-[10px] text-[#4A5C6A] font-bold block">Proyeksi HPP Depan</span>
                                    <strong class="font-mono-num text-sm text-[#16314A]">Rp {{ number_format($prediksiHargaModalDepan, 0, ',', '.') }}</strong>
                                </div>
                                <div class="p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/40">
                                    <span class="text-[10px] text-[#4A5C6A] font-bold block">Saran Jual Depan</span>
                                    <strong class="font-mono-num text-sm text-[#16314A]">Rp {{ number_format($rekomendasiHargaJualDepan, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <div class="h-60">
                                <canvas id="chartHarga"></canvas>
                            </div>
                        </div>

                        <div class="lg:col-span-5 surface-card rounded-[26px] p-6 flex flex-col justify-between space-y-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2E4F6B]">Estimasi Persediaan</span>
                                    <h4 class="text-base font-extrabold text-[#06141B]">Proyeksi Ketahanan Stok</h4>
                                    <p class="text-xs text-[#4A5C6A]">Konsumsi rata-rata: <strong>{{ $rataRataLakuHarian }} {{ $selectedBarang->satuan }}/hari</strong> &bull; Pengiriman: <strong>{{ $leadTimeSupplier }} hari</strong></p>
                                </div>
                                <span class="text-[11px] font-mono-num font-bold px-2.5 py-1 rounded-lg shrink-0 {{ $estimasiHariHabis <= $leadTimeSupplier ? 'bg-amber-500/20 text-amber-900 border border-amber-600/30' : 'bg-[#16314A] text-white' }}">
                                    {{ $estimasiHariHabis >= 999 ? 'Stok Stabil' : '± ' . $estimasiHariHabis . ' Hari' }}
                                </span>
                            </div>

                            <div class="h-52">
                                <canvas id="chartStok"></canvas>
                            </div>

                            <div class="p-3.5 rounded-2xl text-xs leading-relaxed {{ ($selectedBarang->stok <= $selectedBarang->stok_minimum || $estimasiHariHabis <= $leadTimeSupplier) ? 'bg-amber-500/15 border border-amber-600/30 text-[#06141B]' : 'bg-[#E8EFF3] text-[#11212D]' }}">
                                @if($estimasiHariHabis <= $leadTimeSupplier)
                                    <strong>Rekomendasi Pengadaan:</strong> Sisa stok ({{ $selectedBarang->stok }} {{ $selectedBarang->satuan }}) diperkirakan habis dalam <strong>{{ $estimasiHariHabis }} hari</strong>, sedangkan kirim supplier butuh {{ $leadTimeSupplier }} hari. <strong>Segera terbitkan PO.</strong>
                                @elseif($selectedBarang->stok <= $selectedBarang->stok_minimum)
                                    <strong>Peringatan Batas Minimum:</strong> Saldo menyentuh batas minimum ({{ $selectedBarang->stok_minimum }} {{ $selectedBarang->satuan }}). Disarankan pesan ulang.
                                @else
                                    <strong>Ketersediaan Aman:</strong> Saldo berada di atas ambang batas minimum ({{ $selectedBarang->stok_minimum }} {{ $selectedBarang->satuan }}).
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
                @endif

                <!-- SUB-VIEW 2: GRAFIK OPERASIONAL & PERPUTARAN -->
                <div id="subPanel-grafik" class="sub-analitik-panel hidden space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="surface-card rounded-[26px] p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-800">Pemantauan Stok Kritis</span>
                                    <h4 class="text-sm font-extrabold text-[#06141B]">Grafik Stok Menipis vs Minimum</h4>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-900">{{ $stokKritisCount }} Item</span>
                            </div>
                            <div class="h-64">
                                <canvas id="chartKritis"></canvas>
                            </div>
                        </div>

                        <div class="surface-card rounded-[26px] p-6 space-y-3">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2E4F6B]">Rekap Pergerakan Gudang</span>
                                <h4 class="text-sm font-extrabold text-[#06141B]">Grafik Mutasi Masuk / Keluar / Koreksi</h4>
                            </div>
                            <div class="h-64">
                                <canvas id="chartMutasi"></canvas>
                            </div>
                        </div>

                        <div class="surface-card rounded-[26px] p-6 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2E4F6B]">Kecepatan Penjualan (Kumulatif / Periode)</span>
                                    <h4 class="text-sm font-extrabold text-[#06141B]">Komposisi Fast / Medium / Slow</h4>
                                </div>
                                <form action="{{ route('dashboard') }}" method="GET">
                                    <input type="hidden" name="tab" value="monitoring">
                                    <input type="hidden" name="sub_analitik" value="grafik">
                                    @if($selectedBarang)
                                        <input type="hidden" name="kode_barang_grafik" value="{{ $selectedBarang->kode_barang }}">
                                    @endif
                                    <select name="periode_moving" onchange="this.form.submit()" class="text-[10px] font-bold border border-[#9BA8AB] bg-white rounded-lg px-2 py-1">
                                        <option value="kumulatif" {{ $periodeMoving === 'kumulatif' ? 'selected' : '' }}>Semua Riwayat</option>
                                        <option value="30_hari" {{ $periodeMoving === '30_hari' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                        <option value="bulanan" {{ $periodeMoving === 'bulanan' ? 'selected' : '' }}>Bulan Ini</option>
                                    </select>
                                </form>
                            </div>
                            <div class="h-64">
                                <canvas id="chartMoving"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SUB-VIEW 3: AKTIVITAS LOGISTIK & KAPASITAS MATERIAL -->
                <div id="subPanel-logistik" class="sub-analitik-panel hidden space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                        <div class="lg:col-span-4 surface-card rounded-[26px] p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-extrabold text-[#06141B]">Aktivitas Logistik Terbaru</h4>
                                    <p class="text-[11px] text-[#4A5C6A]">Laporan mutasi masuk, keluar, &amp; koreksi stok</p>
                                </div>
                                <button type="button" onclick="bukaTab('opname')" class="text-xs font-bold text-[#2E4F6B] hover:underline">
                                    Jurnal Lengkap &rarr;
                                </button>
                            </div>

                            <div class="relative pl-5 space-y-3.5 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#9BA8AB]/60">
                                @foreach($daftarMutasi->take(4) as $m)
                                    <div class="relative">
                                        <span class="w-3.5 h-3.5 rounded-full absolute -left-[19px] top-1 border-2 border-white shadow
                                            {{ $m->jenis_mutasi === 'Barang Masuk' ? 'bg-[#16314A]' : ($m->jenis_mutasi === 'Penjualan' ? 'bg-[#5F7F9B]' : 'bg-amber-500') }}">
                                        </span>
                                        <div class="p-3 rounded-2xl bg-[#E8EFF3]/80 border border-[#9BA8AB]/40 text-xs">
                                            <div class="flex items-center justify-between">
                                                <strong class="text-[#06141B]">{{ $m->nama_barang }}</strong>
                                                <span class="font-mono-num font-bold {{ $m->perubahan_stok > 0 ? 'text-[#16314A]' : 'text-rose-700' }}">
                                                    {{ $m->perubahan_stok > 0 ? '+' . $m->perubahan_stok : $m->perubahan_stok }}
                                                </span>
                                            </div>
                                            <p class="text-[11px] text-[#253745] mt-0.5">{{ $m->jenis_mutasi }} &bull; Ref: <span class="font-mono-num">{{ $m->no_referensi }}</span></p>
                                            <div class="flex items-center justify-between mt-1.5 pt-1.5 border-t border-[#9BA8AB]/30 text-[10px] text-[#4A5C6A]">
                                                <span>{{ $m->petugas }}</span>
                                                <span class="font-semibold text-[#16314A]">{{ $m->tanggal }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tabel Kapasitas Persediaan dengan Gambar Produk -->
                        <div class="lg:col-span-8 surface-card rounded-[26px] p-6 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h4 class="text-sm font-extrabold text-[#06141B]">Kapasitas Persediaan &amp; Klasifikasi Perputaran Material</h4>
                                    <p class="text-[11px] text-[#4A5C6A]">
                                        Periode: <strong>{{ $periodeMoving === '30_hari' ? '30 Hari Terakhir' : ($periodeMoving === 'bulanan' ? 'Bulan Berjalan' : 'Semua Riwayat') }}</strong>
                                    </p>
                                </div>
                                @if($canSeeCost)
                                <button type="button" onclick="bukaTab('barang')"
                                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-sm"
                                        style="background: linear-gradient(135deg, #16314A, #2E4F6B);">
                                    Lihat Katalog Lengkap &rarr;
                                </button>
                                @endif
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="rounded-xl text-white uppercase text-[10px] tracking-wider"
                                            style="background: linear-gradient(90deg, #06141B 0%, #16314A 50%, #253745 100%);">
                                            <th class="py-3 px-4 rounded-l-xl">Material</th>
                                            @if($canSeeCost)
                                                <th class="py-3 px-3">Harga Pokok</th>
                                            @endif
                                            <th class="py-3 px-3">Harga Retail</th>
                                            <th class="py-3 px-4 w-44">Kapasitas Stok</th>
                                            <th class="py-3 px-3 rounded-r-xl">Klasifikasi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#9BA8AB]/35">
                                        @foreach($rekapPergerakan as $b)
                                            @php
                                                $rasio = min(100, round(($b->stok / max(1, $b->stok_minimum * 2.5)) * 100));
                                                $kritis = $b->stok <= $b->stok_minimum;
                                                $thumb = $getMaterialImage($b->nama_barang, $b->satuan);
                                            @endphp
                                            <tr class="hover:bg-[#E8EFF3]/70 transition">
                                                <td class="py-3 px-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="{{ $thumb }}" alt="{{ $b->nama_barang }}" class="w-10 h-10 rounded-xl object-cover border border-[#9BA8AB]">
                                                        <div>
                                                            <span class="font-mono-num text-[10px] font-bold text-[#2E4F6B] block">SKU {{ $b->kode_barang }}</span>
                                                            <strong class="text-[#06141B]">{{ $b->nama_barang }}</strong>
                                                        </div>
                                                    </div>
                                                </td>
                                                @if($canSeeCost)
                                                    <td class="py-3 px-3 font-mono-num font-semibold text-[#253745]">
                                                        Rp {{ number_format($b->harga_modal, 0, ',', '.') }}
                                                    </td>
                                                @endif
                                                <td class="py-3 px-3 font-mono-num font-extrabold text-[#06141B]">
                                                    Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3 px-4">
                                                    <div class="flex justify-between text-[11px] font-bold mb-1">
                                                        <span>{{ $b->stok }} {{ strtoupper($b->satuan) }}</span>
                                                        <span class="text-[#4A5C6A]">Min: {{ $b->stok_minimum }}</span>
                                                    </div>
                                                    <div class="w-full h-2.5 rounded-full bg-[#CCD0CF] overflow-hidden">
                                                        <div class="h-full rounded-full"
                                                             style="width: {{ $rasio }}%; background: {{ $kritis ? 'linear-gradient(90deg, #b45309, #f59e0b)' : 'linear-gradient(90deg, #16314A, #5F7F9B)' }};">
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3 px-3">
                                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                                        {{ $kritis ? 'bg-amber-500/20 text-amber-900 border border-amber-600/30' : ($b->status_pergerakan === 'Slow Moving' ? 'bg-slate-200 text-slate-800' : 'bg-[#16314A]/15 text-[#16314A]') }}">
                                                        {{ $kritis ? 'Perlu Restock' : $b->status_pergerakan }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            @endif

            <!-- TAB 2: KATALOG & STOK MASTER (HEADER SPLIT + PERINGATAN STRIP + TABEL MENGAMBANG + MODAL TAMBAH/EDIT) -->
            <div id="panel-barang" class="tab-panel space-y-5">
                @php
                    $skuAmanCount = $rekapPergerakan->filter(fn($item) => $item->stok > $item->stok_minimum)->count();
                    $skuMenipisCount = $rekapPergerakan->filter(fn($item) => $item->stok <= $item->stok_minimum)->count();
                @endphp

                <!-- Header Aksi Katalog -->
                <div class="rounded-2xl p-5 text-white shadow-lg border border-[#5F7F9B]/30 flex flex-wrap items-center justify-between gap-4"
                     style="background: linear-gradient(120deg, #06141B 0%, #16314A 52%, #2E4F6B 100%);">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-white">Katalog Master Material &amp; Saldo Stok</h3>
                    </div>

                    @if(in_array($user->peran, ['owner', 'admin']))
                        <button type="button" onclick="bukaModal('modalTambahBarang')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-[#06141B] bg-[#E8EFF3] hover:bg-white shadow-lg hover:-translate-y-0.5 transition-all">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Tambah Material
                        </button>
                    @endif
                </div>

                <!-- RINGKASAN KONDISI STOK (MENIPIS VS AMAN & BISA DIKLIK FILTER) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button type="button" onclick="filterStatusStokBarang('menipis', this)"
                            class="barang-spotlight-btn pj-float-card text-left rounded-2xl p-5 text-white flex flex-col justify-between border {{ $skuMenipisCount > 0 ? 'border-amber-300/60 ring-2 ring-amber-400/50' : 'border-white/15' }}"
                            style="background: {{ $skuMenipisCount > 0 ? 'linear-gradient(135deg, #451A03 0%, #92400E 55%, #D97706 100%)' : 'linear-gradient(135deg, #1E293B 0%, #334155 100%)' }};">
                        <div class="flex items-center justify-between w-full gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-amber-200">Stok Menipis</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-black/25 text-amber-100 border border-amber-200/30">
                                {{ $skuMenipisCount > 0 ? 'Perlu Pesan Ulang' : 'Terkendali' }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <strong class="pj-count-up font-mono-num text-4xl font-extrabold text-white" data-target="{{ $skuMenipisCount }}">{{ $skuMenipisCount }}</strong>
                            <span class="text-xs font-bold text-amber-100">Material di bawah batas minimum</span>
                        </div>
                        <span class="mt-3 pt-2.5 border-t border-white/15 text-[11px] text-amber-100/90 flex items-center justify-between w-full">
                            <span>Tampilkan barang perlu restock</span>
                            <strong>Filter &darr;</strong>
                        </span>
                    </button>

                    <button type="button" onclick="filterStatusStokBarang('aman', this)"
                            class="barang-spotlight-btn pj-float-card text-left rounded-2xl p-5 text-white flex flex-col justify-between border border-emerald-300/35"
                            style="background: linear-gradient(135deg, #062E2B 0%, #0F524C 55%, #1D7870 100%);">
                        <div class="flex items-center justify-between w-full gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-200">Stok Aman</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-black/25 text-emerald-100 border border-emerald-200/30">
                                Tersedia Cukup
                            </span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <strong class="pj-count-up font-mono-num text-4xl font-extrabold text-white" data-target="{{ $skuAmanCount }}">{{ $skuAmanCount }}</strong>
                            <span class="text-xs font-bold text-emerald-100">Material di atas batas minimum</span>
                        </div>
                        <span class="mt-3 pt-2.5 border-t border-white/15 text-[11px] text-emerald-100/90 flex items-center justify-between w-full">
                            <span>Tampilkan persediaan aman</span>
                            <strong>Filter &darr;</strong>
                        </span>
                    </button>

                    <button type="button" onclick="filterStatusStokBarang('ALL', this)"
                            class="barang-spotlight-btn pj-float-card ring-2 ring-[#5F7F9B] text-left rounded-2xl p-5 text-white flex flex-col justify-between border border-[#5F7F9B]/40"
                            style="background: linear-gradient(135deg, #06141B 0%, #16314A 58%, #2E4F6B 100%);">
                        <div class="flex items-center justify-between w-full gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Total Katalog</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-white/15 text-white">
                                Semua Barang
                            </span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <strong class="pj-count-up font-mono-num text-4xl font-extrabold text-white" data-target="{{ $rekapPergerakan->count() }}">{{ $rekapPergerakan->count() }}</strong>
                            <span class="text-xs font-bold text-[#CCD0CF]">Material terdaftar</span>
                        </div>
                        <span class="mt-3 pt-2.5 border-t border-white/15 text-[11px] text-[#CCD0CF] flex items-center justify-between w-full">
                            <span>Tampilkan seluruh material</span>
                            <strong>Semua &darr;</strong>
                        </span>
                    </button>
                </div>

                @if($peringatanStokMinimum->isNotEmpty() && $user->peran !== 'kasir')
                    <div class="p-4 rounded-2xl bg-amber-500/15 border border-amber-600/30 text-xs flex flex-wrap items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg bg-amber-600 text-white font-extrabold text-[10px] uppercase tracking-wider shrink-0">
                            Segera Pesan Ulang
                        </span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($peringatanStokMinimum as $warn)
                                <span class="px-3 py-1 rounded-full bg-white/95 border border-amber-400/50 text-[#06141B] font-semibold shadow-sm">
                                    [{{ $warn->kode_barang }}] {{ $warn->nama_barang }} — Sisa {{ $warn->stok }}/{{ $warn->stok_minimum }} {{ strtoupper($warn->satuan) }} (Kurang {{ $warn->kekurangan_stok }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Kanvas Gradasi Lembut Katalog Material (Tabel Mengambang) -->
                <div id="daftarBarangSection" class="rounded-[28px] p-5 sm:p-6 border border-[#9BA8AB]/45 shadow-lg space-y-3"
                     style="background: linear-gradient(175deg, #CAD8E2 0%, #DFEAEE 46%, #F3F7F9 100%);">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#16314A]">Daftar Saldo Katalog Material</h4>
                        <div class="flex items-center gap-2">
                            <span id="barangFilterBadge" class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#16314A] text-white">Semua Material ({{ $rekapPergerakan->count() }})</span>
                            <button type="button" id="btnResetFilterBarang" onclick="filterStatusStokBarang('ALL')"
                                    class="hidden px-3 py-1 rounded-full text-[11px] font-bold bg-white text-[#06141B] border border-[#9BA8AB] hover:bg-[#E8EFF3] transition">
                                Tampilkan Semua
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto pb-1">
                        <table class="w-full text-left border-separate border-spacing-y-2.5 text-xs" id="tabelMasterBarang">
                            <thead>
                                <tr class="text-white uppercase text-[10px] tracking-wider shadow-md"
                                    style="background: linear-gradient(90deg, #06141B 0%, #16314A 52%, #2E4F6B 100%);">
                                    <th class="py-3.5 px-4 rounded-l-2xl">Material</th>
                                    <th class="py-3.5 px-4">Satuan</th>
                                    @if($canSeeCost)
                                        <th class="py-3.5 px-4">Harga Pokok (HPP)</th>
                                    @endif
                                    <th class="py-3.5 px-4">Harga Retail</th>
                                    <th class="py-3.5 px-4 text-center">Stok Tersedia</th>
                                    <th class="py-3.5 px-4 text-center">Ambang Minimum</th>
                                    <th class="py-3.5 px-4 {{ $canSeeCost ? '' : 'rounded-r-2xl' }}">Status Persediaan</th>
                                    @if($canSeeCost)
                                        <th class="py-3.5 px-4 text-right rounded-r-2xl">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekapPergerakan as $b)
                                <tr data-stok-status="{{ $b->stok <= $b->stok_minimum ? 'menipis' : 'aman' }}"
                                    class="baris-barang pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-3 px-4 rounded-l-2xl">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $getMaterialImage($b->nama_barang, $b->satuan) }}" alt="{{ $b->nama_barang }}" class="w-10 h-10 rounded-xl object-cover border border-[#9BA8AB]">
                                            <div>
                                                <span class="font-mono-num text-[10px] font-bold text-[#16314A] block">SKU {{ $b->kode_barang }} • {{ $b->kategori }}</span>
                                                <strong class="text-[#06141B]">{{ $b->nama_barang }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 uppercase font-bold text-[#4A5C6A]">{{ $b->satuan }}</td>
                                    @if($canSeeCost)
                                        <td class="py-3 px-4 font-mono-num font-bold text-[#253745]">
                                            Rp {{ number_format($b->harga_modal, 0, ',', '.') }}
                                        </td>
                                    @endif
                                    <td class="py-3 px-4 font-mono-num font-extrabold text-[#06141B]">
                                        Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                                    </td>
                                    @php
                                        $stokCapPct = min(100, max(8, round(($b->stok / max($b->stok_minimum * 3, $b->stok, 1)) * 100)));
                                        $isLowStok = $b->stok <= $b->stok_minimum;
                                    @endphp
                                    <td class="py-3 px-4 text-center">
                                        <span class="font-mono-num font-extrabold text-sm {{ $isLowStok ? 'text-amber-700' : 'text-[#06141B]' }}">{{ $b->stok }}</span>
                                        <div class="w-16 mx-auto h-1.5 rounded-full bg-[#E8EFF3] overflow-hidden mt-1" title="Kapasitas stok terhadap ambang minimum">
                                            <div class="h-full rounded-full {{ $isLowStok ? 'bg-amber-500' : 'bg-emerald-600' }}" style="width: {{ $stokCapPct }}%;"></div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono-num text-[#4A5C6A]">{{ $b->stok_minimum }}</td>
                                    <td class="py-3 px-4 {{ $canSeeCost ? '' : 'rounded-r-2xl' }}">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $b->stok <= $b->stok_minimum ? 'bg-amber-500/20 text-amber-900' : 'bg-[#16314A]/15 text-[#16314A]' }}">
                                            {{ $b->stok <= $b->stok_minimum ? 'Stok Menipis' : 'Stok Aman' }}
                                        </span>
                                        @if(($masukHariIniMap[$b->kode_barang] ?? 0) > 0)
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-600/15 text-emerald-800 font-bold text-[10px] ml-1">
                                                +{{ $masukHariIniMap[$b->kode_barang] }} Masuk Hari Ini
                                            </span>
                                        @endif
                                        <span class="text-[10px] text-[#4A5C6A] ml-1.5">{{ $b->status_pergerakan }}</span>
                                    </td>
                                    @if($canSeeCost)
                                    <td class="py-3 px-4 text-right whitespace-nowrap rounded-r-2xl">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" title="Edit Material SKU" aria-label="Edit SKU {{ $b->nama_barang }}"
                                                onclick="bukaEditBarang('{{ $b->kode_barang }}', @js($b->nama_barang), @js($b->kategori), '{{ $b->satuan }}', {{ (int) $b->harga_modal }}, {{ (int) $b->harga_jual }}, {{ (int) $b->stok_minimum }})"
                                                class="p-2 rounded-xl bg-[#E8EFF3] hover:bg-[#16314A] text-[#11212D] hover:text-white border border-[#9BA8AB]/60 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                                </svg>
                                            </button>
                                            <form action="{{ route('barang.destroy', $b->kode_barang) }}" method="POST" onsubmit="return konfirmasiHapusForm(event, this, @js('Hapus material "' . $b->nama_barang . '" dari katalog?'));">
                                                @csrf
                                                <button type="submit" title="Hapus Material" aria-label="Hapus SKU {{ $b->nama_barang }}"
                                                    class="p-2 rounded-xl bg-rose-50 hover:bg-rose-700 text-rose-700 hover:text-white border border-rose-300/70 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if(in_array($user->peran, ['owner', 'admin']))
            <!-- MODAL TAMBAH BARANG BARU -->
            <div id="modalTambahBarang" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalTambahBarang')">
                <div class="w-full max-w-2xl rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Master Barang</span>
                            <h3 class="text-base font-extrabold">Registrasi SKU Material Baru</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalTambahBarang')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto">
                        <form action="{{ route('barang.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Kode Barang (SKU)</label>
                                <input type="text" name="kode_barang" placeholder="00002010" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Kategori Material</label>
                                <input type="text" name="kategori" placeholder="Contoh: Besi & Baja" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="font-bold block mb-1">Nama Lengkap Material</label>
                                <input type="text" name="nama_barang" placeholder="Contoh: Besi Beton Polos 10mm SNI" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Satuan Standar</label>
                                <select name="satuan" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                                    <option value="btg">BTG (Batang)</option>
                                    <option value="sak">SAK</option>
                                    <option value="dus">DUS</option>
                                    <option value="rol">ROL</option>
                                    <option value="klg">KLG (Kaleng)</option>
                                    <option value="pcs">PCS</option>
                                    <option value="lbr">LBR (Lembar)</option>
                                    <option value="kg">KG</option>
                                    <option value="meter">METER</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="font-bold block mb-1">Stok Awal</label>
                                    <input type="number" name="stok" value="25" min="0" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">Stok Minimum</label>
                                    <input type="number" name="stok_minimum" value="5" min="0" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Harga Pokok Awal (Rp)</label>
                                <input type="number" name="harga_modal" value="75000" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Harga Jual Retail (Rp)</label>
                                <input type="number" name="harga_jual" value="90000" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalTambahBarang')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-6 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Daftarkan Material</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT BARANG -->
            <div id="modalEditBarang" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalEditBarang')">
                <div class="w-full max-w-2xl rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Pembaruan Data &amp; Harga</span>
                            <h3 class="text-base font-extrabold">Edit Material SKU: <span id="edit_barang_kode_label" class="font-mono-num text-[#E8EFF3]"></span></h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalEditBarang')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto">
                        <form id="formEditBarang" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            @csrf
                            <div class="md:col-span-2">
                                <label class="font-bold block mb-1">Nama Material</label>
                                <input type="text" name="nama_barang" id="edit_barang_nama" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Kategori</label>
                                <input type="text" name="kategori" id="edit_barang_kategori" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Satuan</label>
                                <select name="satuan" id="edit_barang_satuan" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                                    <option value="btg">BTG</option>
                                    <option value="sak">SAK</option>
                                    <option value="dus">DUS</option>
                                    <option value="rol">ROL</option>
                                    <option value="klg">KLG</option>
                                    <option value="pcs">PCS</option>
                                    <option value="lbr">LBR</option>
                                    <option value="kg">KG</option>
                                    <option value="meter">METER</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Harga Modal (Rp)</label>
                                <input type="number" name="harga_modal" id="edit_barang_modal" min="0" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Harga Jual (Rp)</label>
                                <input type="number" name="harga_jual" id="edit_barang_jual" min="0" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Stok Minimum</label>
                                <input type="number" name="stok_minimum" id="edit_barang_min" min="0" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3.5 py-2">
                            </div>
                            <div class="flex items-end justify-end gap-2">
                                <button type="button" onclick="tutupModal('modalEditBarang')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Simpan Perubahan SKU</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 2B: MASTER SUPPLIER & MULTI-NOMOR TELEPON (DIREKTORI KARTU KONTAK GRID + MODAL TAMBAH/EDIT) -->
            @if($canSeeCost)
            <div id="panel-supplier" class="tab-panel space-y-6">
                <div class="rounded-[28px] p-6 text-white shadow-xl border border-[#5F7F9B]/35 flex flex-wrap items-center justify-between gap-4"
                     style="background: linear-gradient(135deg, #11212D 0%, #253745 48%, #4A5C6A 100%);">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Direktori Mitra Distributor</span>
                        <h3 class="text-lg font-extrabold text-white">Master Supplier &amp; Multi-Nomor Telepon</h3>
                        <p class="text-xs text-[#CCD0CF]">Tersedia {{ $suppliers->count() }} supplier aktif dengan rata-rata lead time {{ round($suppliers->avg('lead_time_hari') ?? 3, 1) }} hari pengiriman.</p>
                    </div>
                    <button type="button" onclick="bukaModal('modalTambahSupplier')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-[#06141B] bg-[#E8EFF3] hover:bg-white shadow-lg hover:-translate-y-0.5 transition-all">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Tambah Supplier
                    </button>
                </div>

                <!-- Grid Direktori Kartu Supplier (Berbeda dari Tab Tabel Lain) -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($suppliers as $s)
                    <div class="pj-float-card rounded-[26px] p-5 border border-[#9BA8AB]/45 flex flex-col justify-between space-y-4"
                         style="background: linear-gradient(160deg, #FFFFFF 0%, #EEF4F8 58%, #DDE7EE 100%);">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#16314A]/15 text-[#16314A] mb-1.5">
                                        Lead Time: {{ $s->lead_time_hari }} Hari
                                    </span>
                                    <h4 class="text-base font-extrabold text-[#06141B] leading-snug">{{ $s->nama_supplier }}</h4>
                                </div>
                                <div class="inline-flex items-center gap-1 shrink-0">
                                    <button type="button" title="Edit Supplier"
                                            onclick="bukaEditSupplier({{ $s->id_supplier }}, @js($s->nama_supplier), @js($s->alamat ?? ''), {{ (int) $s->lead_time_hari }})"
                                            class="p-1.5 rounded-lg bg-white hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('supplier.destroy', $s->id_supplier) }}" method="POST" onsubmit="return konfirmasiHapusForm(event, this, @js('Hapus supplier "' . $s->nama_supplier . '" beserta kontak terkait?'))">
                                        @csrf
                                        <button type="submit" title="Hapus Supplier" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-700 text-rose-700 hover:text-white border border-rose-300/70 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="text-xs text-[#4A5C6A] leading-relaxed">{{ $s->alamat ?: 'Alamat belum dilengkapi' }}</p>
                        </div>

                        <div class="pt-3 border-t border-[#9BA8AB]/40 space-y-2.5">
                            <div class="flex flex-wrap gap-1.5 items-center">
                                @forelse($s->daftar_telepon as $telp)
                                    <form action="{{ route('supplier.telepon.destroy', $telp->id_telepon) }}" method="POST" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-[#9BA8AB]/60 text-[11px] shadow-sm">
                                        @csrf
                                        <span class="font-mono-num font-bold text-[#16314A]">{{ $telp->no_telepon }}</span>
                                        <span class="text-[10px] text-[#4A5C6A]">({{ $telp->keterangan }})</span>
                                        <button type="submit" title="Hapus nomor" class="text-rose-700 font-bold ml-0.5 hover:text-rose-900">&times;</button>
                                    </form>
                                @empty
                                    <span class="text-[11px] text-[#4A5C6A]">Belum ada nomor telepon</span>
                                @endforelse
                            </div>
                            <form action="{{ route('supplier.telepon.store', $s->id_supplier) }}" method="POST" class="flex items-center gap-1.5 text-xs">
                                @csrf
                                <input type="text" name="no_telepon" placeholder="No. Telp baru" required class="border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5 text-[11px] flex-1 min-w-0">
                                <input type="text" name="keterangan" placeholder="Ket" class="border border-[#9BA8AB] bg-white rounded-xl px-2 py-1.5 text-[11px] w-16">
                                <button type="submit" title="Tambah Nomor Telepon" aria-label="Tambah Nomor Telepon"
                                        class="w-8 h-8 rounded-xl bg-[#2E4F6B] hover:bg-[#16314A] text-white flex items-center justify-center shrink-0 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- MODAL TAMBAH SUPPLIER -->
            <div id="modalTambahSupplier" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalTambahSupplier')">
                <div class="w-full max-w-lg rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #11212D 0%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Mitra Pemasok</span>
                            <h3 class="text-base font-extrabold">Tambah Supplier Baru</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalTambahSupplier')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('supplier.store') }}" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Nama Supplier</label>
                                <input type="text" name="nama_supplier" placeholder="PT Baja Nusantara" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" rows="2" placeholder="Jl. Medan - Banda Aceh..." class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold block mb-1">Lead Time (Hari)</label>
                                    <input type="number" name="lead_time_hari" min="1" value="3" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">No. Telepon Awal</label>
                                    <input type="text" name="no_telepon" placeholder="0812-xxxx-xxxx" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Keterangan Nomor</label>
                                <input type="text" name="keterangan" value="Utama" placeholder="Utama / Sales / Admin Gudang" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalTambahSupplier')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Simpan Supplier Baru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT SUPPLIER -->
            <div id="modalEditSupplier" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalEditSupplier')">
                <div class="w-full max-w-lg rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #11212D 0%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Perbarui Profil Supplier</span>
                            <h3 class="text-base font-extrabold">Edit Data Supplier</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalEditSupplier')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6">
                        <form id="formEditSupplier" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Nama Supplier</label>
                                <input type="text" name="nama_supplier" id="edit_sup_nama" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" id="edit_sup_alamat" rows="2" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2"></textarea>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Lead Time Pengiriman (Hari)</label>
                                <input type="number" name="lead_time_hari" id="edit_sup_lead" min="1" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalEditSupplier')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 3: MANAJEMEN HARGA & HPP (STRIP METRIK + KANVAS LAPORAN GRADASI PERLAHAN + MODAL KALKULATOR) -->
            @if(in_array($user->peran, ['owner', 'admin']))
            @php
                $avgMarginHarga = $daftarHargaBarang->count() > 0 ? round($daftarHargaBarang->avg('margin_persen'), 1) : 0;
                $diBawahAcuanCount = $daftarHargaBarang->filter(fn($hb) => $hb->margin_persen < $targetMarginAktif)->count();
            @endphp
            <div id="panel-harga" class="tab-panel space-y-6">
                <!-- Strip Ringkasan Margin (Kartu ke-3 Interaktif Filter SKU Margin Rendah) -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-stretch">
                    <div class="md:col-span-4 rounded-2xl p-4 text-white grad-card-3 flex flex-col justify-between">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#E8EFF3]">Rata-Rata Margin</span>
                        <p class="font-mono-num text-2xl font-extrabold mt-1">{{ $avgMarginHarga }}%</p>
                        <span class="text-[11px] text-[#E8EFF3]/80">Seluruh SKU Aktif</span>
                    </div>
                    <div class="md:col-span-4 rounded-2xl p-4 text-white grad-card-1 flex flex-col justify-between">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#A9BDC9]">Acuan Target Margin</span>
                        <p class="font-mono-num text-2xl font-extrabold mt-1">{{ $targetMarginAktif }}%</p>
                        <span class="text-[11px] text-[#CCD0CF]">Standar Keuntungan Toko</span>
                    </div>
                    <button type="button" id="btnFilterMarginRendah" onclick="toggleFilterMarginRendah(this)"
                            title="Klik untuk menyaring SKU dengan margin di bawah target"
                            class="md:col-span-4 rounded-2xl p-4 text-white grad-card-2 text-left flex flex-col justify-between border border-transparent hover:border-amber-300/60 transition-all">
                        <div class="flex items-center justify-between w-full">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#A9BDC9]">Margin Di Bawah Target</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-white/15 text-amber-200 font-bold">Filter &rarr;</span>
                        </div>
                        <p class="font-mono-num text-2xl font-extrabold mt-1 {{ $diBawahAcuanCount > 0 ? 'text-amber-300' : 'text-emerald-300' }}">{{ $diBawahAcuanCount }} SKU</p>
                        <span class="text-[11px] text-[#CCD0CF]" id="labelFilterMarginRendah">Lihat daftar barang di bawah target</span>
                    </button>
                </div>

                <!-- Kanvas Bersih Daftar Harga & Kalkulator HPP -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-4 bg-white border border-[#9BA8AB]/45 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Daftar Harga Pokok, Retail &amp; Kalkulasi HPP</h3>
                        </div>
                        <!-- Tombol Fungsi Kalkulator (Berbeda Visual & Ikon dari Tombol "+" CRUD) -->
                        <button type="button" onclick="bukaModal('modalUpdateHarga')" title="Buka Kalkulator Simulasi HPP & Harga Jual"
                                class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl text-xs font-extrabold text-[#06141B] shadow-lg hover:-translate-y-0.5 transition-all border border-amber-200"
                                style="background: linear-gradient(135deg, #FDE68A 0%, #F59E0B 100%);">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <rect x="4" y="2" width="16" height="20" rx="3"/>
                                <line x1="8" y1="7" x2="16" y2="7"/>
                                <circle cx="8" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="16" cy="12" r="1"/>
                                <circle cx="8" cy="16" r="1"/><circle cx="12" cy="16" r="1"/><circle cx="16" cy="16" r="1"/>
                            </svg>
                            Kalkulator HPP
                        </button>
                    </div>

                    <div class="rounded-2xl p-4 bg-white/92 backdrop-blur-md border border-white/60 shadow-xl overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                            <thead>
                                <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #11212D, #2E4F6B);">
                                    <th class="py-3 px-3 rounded-l-xl">Update Terakhir</th>
                                    <th class="py-3 px-3">Material</th>
                                    <th class="py-3 px-3">Supplier PO Terakhir</th>
                                    <th class="py-3 px-3">Harga Modal</th>
                                    <th class="py-3 px-3">Harga Jual</th>
                                    <th class="py-3 px-3 text-center">Margin</th>
                                    <th class="py-3 px-3 text-right rounded-r-xl">Simulasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daftarHargaBarang as $hb)
                                <tr data-margin-low="{{ $hb->margin_persen < $targetMarginAktif ? '1' : '0' }}"
                                    class="baris-harga pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-3 px-3 text-[#4A5C6A] whitespace-nowrap rounded-l-xl font-mono-num">{{ $hb->tanggal_update_harga }}</td>
                                    <td class="py-3 px-3 font-bold text-[#06141B]">
                                        <span class="font-mono-num text-[10px] text-[#2E4F6B] block">{{ $hb->kode_barang }}</span>
                                        {{ $hb->nama_barang }}
                                    </td>
                                    <td class="py-3 px-3 text-[#4A5C6A]">{{ $hb->supplier_terakhir }}</td>
                                    <td class="py-3 px-3 font-mono-num font-bold text-[#16314A]">Rp {{ number_format($hb->harga_modal, 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 font-mono-num font-extrabold text-[#06141B]">Rp {{ number_format($hb->harga_jual, 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full font-mono-num font-bold text-[10px] {{ $hb->margin_persen < $targetMarginAktif ? 'bg-amber-500/20 text-amber-900' : 'bg-emerald-600/15 text-emerald-900' }}">
                                            {{ $hb->margin_persen }}%
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right rounded-r-2xl">
                                        <button type="button" onclick="bukaModalHargaUntuk('{{ $hb->kode_barang }}')" title="Simulasikan & Hitung Harga SKU Ini"
                                                class="p-2 rounded-xl bg-amber-500/15 hover:bg-amber-500 text-amber-900 hover:text-[#06141B] border border-amber-500/40 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                <rect x="4" y="2" width="16" height="20" rx="3"/>
                                                <line x1="8" y1="7" x2="16" y2="7"/>
                                                <circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/>
                                                <circle cx="9" cy="16" r="1"/><circle cx="15" cy="16" r="1"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL KALKULATOR & UPDATE HARGA -->
            <div id="modalUpdateHarga" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalUpdateHarga')">
                <div class="w-full max-w-lg rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Kalkulator Harga &amp; Margin</span>
                            <h3 class="text-base font-extrabold">Kalkulasi HPP &amp; Harga Retail</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalUpdateHarga')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto">
                        <form action="{{ route('harga.update') }}" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Pilih Material</label>
                                <select name="kode_barang" id="calc_barang" onchange="pilihMaterialHarga()" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2.5">
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->kode_barang }}"
                                                data-modal="{{ $b->harga_modal }}"
                                                data-jual="{{ $b->harga_jual }}"
                                                data-margin="{{ $targetMarginAktif }}">
                                            [{{ $b->kode_barang }}] {{ $b->nama_barang }} (Modal: Rp {{ number_format($b->harga_modal, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold block mb-1">Harga Beli Distributor (Rp)</label>
                                    <input type="number" name="harga_beli_supplier" id="calc_beli" value="{{ (int) ($barangs->first()->harga_modal ?? 75000) }}" oninput="hitungRekomendasiHarga()" required
                                        class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">Biaya Logistik / Angkut (Rp)</label>
                                    <input type="number" name="biaya_angkut" id="calc_angkut" value="0" min="0" oninput="hitungRekomendasiHarga()"
                                        class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Target Margin Kalkulator (%)</label>
                                <input type="number" id="calc_margin" value="{{ $targetMarginAktif }}" min="1" max="200" oninput="hitungRekomendasiHarga()"
                                    class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="p-4 rounded-2xl text-white space-y-1.5" style="background: linear-gradient(135deg, #06141B, #16314A);">
                                <div class="flex justify-between">
                                    <span class="text-[#A9BDC9]">Total Harga Modal Baru:</span>
                                    <strong id="label_modal_baru" class="font-mono-num text-sm">Rp {{ number_format($barangs->first()->harga_modal ?? 0, 0, ',', '.') }}</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-[#A9BDC9]">Rekomendasi Harga Retail:</span>
                                    <strong id="label_rekom_jual" class="font-mono-num text-sm text-emerald-300">Rp {{ number_format(($barangs->first()->harga_modal ?? 0) * (1 + ($targetMarginAktif / 100)), 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Harga Jual Retail Final (Rp)</label>
                                <input type="number" name="harga_jual" id="calc_jual" value="{{ (int) ($barangs->first()->harga_jual ?? 90000) }}" required
                                    class="w-full border-2 border-[#2E4F6B] bg-white rounded-xl px-3 py-2 font-mono-num font-extrabold text-[#06141B] text-sm">
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalUpdateHarga')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Terapkan Harga Baru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 4: PURCHASE ORDER / PO (PIPELINE STATUS STRIP + ANTREAN ACC + TABEL LAPORAN GRADASI + MODAL BUAT PO) -->
            @if(in_array($user->peran, ['owner', 'admin']))
            @php
                $poSiapCount = $daftarPo->whereIn('status_po', ['Dipesan', 'Disetujui'])->count();
                $poSelesaiCount = $daftarPo->where('status_po', 'Selesai')->count();
            @endphp
            <div id="panel-po" class="tab-panel space-y-6">
                <!-- Baris Pipeline Status PO Interaktif (Warna Tajam & Bisa Diklik ke Riwayat/Halaman Terkait) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
                    <div class="lg:col-span-10 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <button type="button" onclick="filterStatusPo('ALL', this)"
                                class="po-stat-btn pj-float-card ring-2 ring-[#5F7F9B] text-left rounded-2xl p-4 text-white flex flex-col justify-between"
                                style="background: linear-gradient(135deg, #06141B 0%, #16314A 100%);">
                            <div class="flex items-center justify-between w-full">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#A9BDC9]">Total Dokumen</span>
                                <span class="text-[10px] text-[#E8EFF3] opacity-80">Semua &darr;</span>
                            </div>
                            <strong class="font-mono-num text-xl font-extrabold mt-1">{{ $daftarPo->count() }} PO</strong>
                        </button>

                        <button type="button" onclick="filterStatusPo('Menunggu Persetujuan', this)"
                                class="po-stat-btn pj-float-card text-left rounded-2xl p-4 text-white flex flex-col justify-between"
                                style="background: {{ $pendingAccCount > 0 ? 'linear-gradient(135deg, #78350F 0%, #B45309 100%)' : 'linear-gradient(135deg, #1E293B 0%, #334155 100%)' }};">
                            <div class="flex items-center justify-between w-full">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-200">Menunggu Persetujuan</span>
                                <span class="text-[10px] text-amber-100 opacity-85">Lihat &darr;</span>
                            </div>
                            <strong class="font-mono-num text-xl font-extrabold mt-1">{{ $pendingAccCount }} PO</strong>
                        </button>

                        <div class="po-stat-btn pj-float-card rounded-2xl p-4 text-white flex flex-col justify-between cursor-pointer"
                             onclick="filterStatusPo('SIAP', this)"
                             style="background: linear-gradient(135deg, #0F3D45 0%, #1D636E 100%);">
                            <div class="flex items-center justify-between w-full gap-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-200">Aktif / Siap Terima</span>
                                <button type="button" onclick="event.stopPropagation(); bukaTab('gudang');"
                                        title="Langsung buka halaman Penerimaan & Surat Jalan"
                                        class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-white/20 hover:bg-white text-white hover:text-[#06141B] transition">
                                    Gudang &rarr;
                                </button>
                            </div>
                            <strong class="font-mono-num text-xl font-extrabold mt-1">{{ $poSiapCount }} PO</strong>
                        </div>

                        <button type="button" onclick="filterStatusPo('Selesai', this)"
                                class="po-stat-btn pj-float-card text-left rounded-2xl p-4 text-white flex flex-col justify-between"
                                style="background: linear-gradient(135deg, #1E374C 0%, #3D5F7D 100%);">
                            <div class="flex items-center justify-between w-full">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#CCD0CF]">Selesai</span>
                                <span class="text-[10px] text-[#E8EFF3] opacity-80">Riwayat &darr;</span>
                            </div>
                            <strong class="font-mono-num text-xl font-extrabold mt-1">{{ $poSelesaiCount }} PO</strong>
                        </button>
                    </div>

                    <div class="lg:col-span-2 flex lg:justify-end items-center">
                        <button type="button" onclick="bukaModal('modalBuatPo')"
                                class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl text-xs font-extrabold text-white shadow-xl hover:-translate-y-0.5 transition-all whitespace-nowrap"
                                style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Terbitkan PO
                        </button>
                    </div>
                </div>

                @if($user->peran === 'owner' && $poButuhPersetujuan->isNotEmpty())
                    <div id="antreanAccOwner" class="p-4 rounded-[24px] bg-amber-500/15 border border-amber-600/35 space-y-2.5 text-xs shadow-sm">
                        <strong class="text-amber-950 block uppercase text-[11px] tracking-wider">Antrean Persetujuan Pemilik (Di Atas Rp 20 Jt):</strong>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                            @foreach($poButuhPersetujuan as $pendingPo)
                                <div class="pj-float-card flex items-center justify-between gap-2 bg-white/95 px-4 py-3 rounded-2xl border border-amber-400/50">
                                    <div>
                                        <strong class="font-mono-num text-[#16314A] block">{{ $pendingPo->nomor_po }}</strong>
                                        <span class="text-[#253745]">{{ $pendingPo->nama_supplier }} • Oleh {{ $pendingPo->dibuat_oleh }}</span>
                                    </div>
                                    <strong class="font-mono-num text-amber-900">Rp {{ number_format($pendingPo->total_po, 0, ',', '.') }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Kanvas Dokumen PO Terdaftar (Terang & Nyaman Dibaca) -->
                <div id="daftarPoSection" class="rounded-2xl p-5 sm:p-6 space-y-4 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Dokumen Purchase Order Terdaftar</h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" id="poSearchInput" oninput="filterPoSearch(this.value)"
                                   placeholder="Cari no. PO / supplier..."
                                   class="w-44 sm:w-52 px-3 py-1.5 rounded-full text-xs bg-white border border-[#9BA8AB]/70 text-[#06141B] placeholder-[#4A5C6A] focus:outline-none">
                            <span id="poFilterBadge" class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#16314A] text-white">Semua Status</span>
                            <button type="button" id="btnResetFilterPo" onclick="filterStatusPo('ALL')"
                                    class="hidden px-3 py-1 rounded-full text-[11px] font-bold bg-white text-[#06141B] border border-[#9BA8AB] hover:bg-[#E8EFF3] transition">
                                Tampilkan Semua
                            </button>
                        </div>
                    </div>

                    <div class="rounded-2xl p-4 bg-white/92 backdrop-blur-md border border-white/60 shadow-xl overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                            <thead>
                                <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #06141B, #253745);">
                                    <th class="py-3 px-3 rounded-l-xl">Nomor &amp; Tanggal PO</th>
                                    <th class="py-3 px-3">Distributor &amp; Item</th>
                                    <th class="py-3 px-3 text-right">Total Nilai</th>
                                    <th class="py-3 px-3 text-center">Status</th>
                                    <th class="py-3 px-3 text-right rounded-r-xl">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daftarPo as $po)
                                @php
                                    $badgeClass = match($po->status_po) {
                                        'Menunggu Persetujuan' => 'bg-amber-500/20 text-amber-900 border border-amber-500/40',
                                        'Disetujui' => 'bg-emerald-600/15 text-emerald-900 border border-emerald-500/30',
                                        'Ditolak' => 'bg-rose-600/15 text-rose-900 border border-rose-500/30',
                                        'Selesai' => 'bg-[#16314A] text-white',
                                        default => 'bg-[#2E4F6B]/15 text-[#16314A]',
                                    };
                                @endphp
                                <tr data-po-status="{{ $po->status_po }}"
                                    class="po-doc-row pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-3 px-3 rounded-l-xl whitespace-nowrap">
                                        <strong class="font-mono-num text-[#06141B] block">{{ $po->nomor_po }}</strong>
                                        <span class="text-[10px] text-[#4A5C6A]">{{ $po->tanggal_po }} • {{ $po->nama_pembuat }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <strong class="text-[#16314A] block">{{ $po->nama_supplier }}</strong>
                                        @if(isset($detailPoMap[$po->id_po]))
                                            @foreach($detailPoMap[$po->id_po] as $item)
                                                <span class="block text-[11px] text-[#2E4F6B]">• {{ $item->nama_barang }}: {{ $item->jumlah_pesan }} {{ strtoupper($item->satuan) }} × Rp {{ number_format($item->harga_beli_satuan, 0, ',', '.') }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono-num font-extrabold text-[#06141B] whitespace-nowrap">
                                        Rp {{ number_format($po->total_po, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $badgeClass }}">{{ $po->status_po }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right rounded-r-xl whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" title="Cetak Dokumen PO"
                                                    onclick="cetakDokumenPo(@js($po->nomor_po), @js($po->tanggal_po), @js($po->nama_pembuat), @js($po->nama_supplier), @js($po->status_po), {{ (float) $po->total_po }}, @js($detailPoMap[$po->id_po] ?? []))"
                                                    class="p-2 rounded-xl bg-[#E8EFF3] hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                                                </svg>
                                            </button>
                                            @if($po->status_po === 'Menunggu Persetujuan' && $user->peran === 'owner')
                                                <form action="{{ route('po.approve', $po->id_po) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" title="Setujui PO" class="p-2 rounded-xl bg-[#16314A] hover:bg-emerald-700 text-white shadow transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                                    </button>
                                                </form>
                                                <form action="{{ route('po.reject', $po->id_po) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" title="Tolak PO" class="p-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white shadow transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL BUAT PURCHASE ORDER MULTI-ITEM -->
            <div id="modalBuatPo" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalBuatPo')">
                <div class="w-full max-w-xl rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Pengadaan &gt; Rp 20 Jt Memerlukan Persetujuan Pemilik</span>
                            <h3 class="text-base font-extrabold">Penerbitan Purchase Order (PO)</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalBuatPo')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto">
                        <form action="{{ route('po.store') }}" method="POST" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Mitra Distributor</label>
                                <select name="id_supplier" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2.5">
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }} ({{ $s->no_telepon }} • Lead time: {{ $s->lead_time_hari }} hari)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="font-bold">Daftar Item Material PO (Multi-Item)</label>
                                    <button type="button" onclick="tambahBarisPo()" title="Tambah Baris Item PO" aria-label="Tambah Baris Item PO"
                                            class="w-7 h-7 rounded-lg bg-[#E8EFF3] hover:bg-[#16314A] text-[#11212D] hover:text-white flex items-center justify-center border border-[#9BA8AB]/70 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                    </button>
                                </div>
                                <div id="poItemsContainer" class="space-y-2.5">
                                    <div class="po-item-row p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/60 space-y-2">
                                        <div>
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Material Dipesan</label>
                                            <select name="items[0][kode_barang]" onchange="syncHargaBarisPo(this)" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                                @foreach($barangs as $b)
                                                    <option value="{{ $b->kode_barang }}" data-modal="{{ $b->harga_modal }}">
                                                        [{{ $b->kode_barang }}] {{ $b->nama_barang }} (Sisa Stok: {{ $b->stok }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Kuantitas</label>
                                                <input type="number" name="items[0][jumlah_pesan]" min="1" value="50" required oninput="hitungTotalPo()" class="po-qty-input w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-1.5">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Harga Beli Satuan (Rp)</label>
                                                <input type="number" name="items[0][harga_beli_satuan]" min="1" value="{{ (int) ($barangs->first()->harga_modal ?? 75000) }}" required oninput="hitungTotalPo()" class="po-harga-input w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-1.5">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="poLiveEstimateBox" class="p-3 rounded-xl bg-[#06141B] text-white flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Estimasi Total PO</span>
                                    <strong id="poLiveTotalText" class="font-mono-num text-base font-extrabold text-white">Rp 0</strong>
                                </div>
                                <span id="poLiveLimitBadge" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/15 text-[#E8EFF3]">Langsung Dipesan</span>
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalBuatPo')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Terbitkan Purchase Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 5: PENERIMAAN GUDANG, SURAT JALAN & PENGANTARAN KURIR (ATAS: ARMADA KURIR + TOMBOL SURAT JALAN | BAWAH: LAPORAN TABEL GRADASI) -->
            @if(in_array($user->peran, ['owner', 'gudang', 'admin']))
            @php
                $poSiapTerima = $daftarPo->filter(fn($p) => in_array($p->status_po, ['Dipesan', 'Disetujui']));
            @endphp
            <div id="panel-gudang" class="tab-panel space-y-6">
                <!-- Atas: Panel Armada Kurir & Tombol Verifikasi Surat Jalan -->
                <div class="surface-card rounded-2xl p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Jadwal Pengantaran Armada Kurir &amp; Barang Masuk</h3>
                        </div>
                        <button type="button" onclick="bukaModal('modalPenerimaan')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-lg hover:-translate-y-0.5 transition-all"
                                style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Verifikasi Surat Jalan ({{ $poSiapTerima->count() }} PO)
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @forelse($daftarPengantaranKurir as $kurir)
                            <div class="pj-float-card p-3.5 rounded-2xl bg-[#E8EFF3]/90 border border-[#9BA8AB]/50 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <strong class="font-mono-num text-[#16314A]">{{ $kurir->nomor_nota }}</strong>
                                    <span class="font-bold text-[#06141B] ml-1.5">{{ $kurir->nama_pelanggan }}</span>
                                    <p class="text-[11px] text-[#4A5C6A] mt-0.5">Alamat: {{ $kurir->alamat_kirim }} • Waktu: {{ $kurir->tanggal_nota }} • Kasir: {{ $kurir->kasir }}</p>
                                </div>
                                @if($user->peran !== 'gudang')
                                <span class="font-mono-num font-extrabold text-[#06141B] whitespace-nowrap">
                                    Rp {{ number_format($kurir->total_nota, 0, ',', '.') }}
                                </span>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-[#4A5C6A] md:col-span-2">Belum ada pengantaran kurir terjadwal.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Bawah: Riwayat Penerimaan Fisik Gudang -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-4 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Riwayat Penerimaan Fisik &amp; Surat Jalan</h3>
                        <input type="text" id="gudangSearchInput" oninput="filterGudangSearch(this.value)"
                               placeholder="Cari surat jalan, PO, material..."
                               class="w-48 sm:w-60 px-3 py-1.5 rounded-full text-xs bg-white border border-[#9BA8AB]/70 text-[#06141B] placeholder-[#4A5C6A] focus:outline-none">
                    </div>

                    <div class="rounded-2xl p-4 bg-white/92 backdrop-blur-md border border-white/60 shadow-xl overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                            <thead>
                                <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #11212D, #2E4F6B);">
                                    <th class="py-3 px-3 rounded-l-xl">No. Surat Jalan</th>
                                    <th class="py-3 px-3">PO &amp; Supplier</th>
                                    <th class="py-3 px-3">Material Masuk</th>
                                    <th class="py-3 px-3 text-center">Qty</th>
                                    <th class="py-3 px-3">Kondisi</th>
                                    <th class="py-3 px-3 rounded-r-xl">Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daftarPenerimaan as $tr)
                                <tr class="gudang-tr-row pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-3 px-3 rounded-l-xl whitespace-nowrap">
                                        <strong class="font-mono-num text-[#06141B] block">{{ $tr->no_surat_jalan }}</strong>
                                        <span class="text-[10px] text-[#4A5C6A]">{{ $tr->tanggal_terima }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <strong class="font-mono-num text-[#16314A] block">{{ $tr->nomor_po }}</strong>
                                        <span class="text-[11px] text-[#4A5C6A]">{{ $tr->nama_supplier }}</span>
                                    </td>
                                    <td class="py-3 px-3 font-bold text-[#06141B]">{{ $tr->nama_barang }}</td>
                                    <td class="py-3 px-3 text-center font-mono-num font-extrabold text-emerald-800">+{{ $tr->jumlah_diterima }} {{ strtoupper($tr->satuan) }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-[#16314A] text-white">{{ $tr->kondisi_barang }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-[#253745] rounded-r-xl">{{ $tr->petugas }}</td>
                                </tr>
                                @empty
                                <tr class="bg-white/80">
                                    <td colspan="6" class="py-6 text-center text-[#4A5C6A] rounded-xl">Belum ada catatan penerimaan gudang.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL PENERIMAAN SURAT JALAN GUDANG -->
            <div id="modalPenerimaan" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalPenerimaan')">
                <div class="w-full max-w-xl rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Penerimaan Barang Masuk</span>
                            <h3 class="text-base font-extrabold">Verifikasi Surat Jalan &amp; Penerimaan Gudang</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalPenerimaan')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto space-y-4">
                        <p class="text-xs text-[#4A5C6A]">
                            Hanya PO berstatus Dipesan atau Disetujui Pemilik yang dapat diproses. Stok bertambah otomatis saat disimpan.
                            @if($user->peran === 'admin')
                                <span class="block mt-1 font-bold text-amber-800">Batas Transaksi Admin: Maksimal Rp 20.000.000 per penerimaan.</span>
                            @endif
                        </p>
                        <form action="{{ route('penerimaan.store') }}" method="POST" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Referensi Nomor PO Aktif</label>
                                <select name="id_po" id="penerimaan_id_po" onchange="muatItemPoPenerimaan()" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2.5" {{ $poSiapTerima->isEmpty() ? 'disabled' : '' }}>
                                    @forelse($poSiapTerima as $po)
                                        <option value="{{ $po->id_po }}">{{ $po->nomor_po }} — {{ $po->nama_supplier }} ({{ $po->status_po }})</option>
                                    @empty
                                        <option value="">Tidak ada PO berstatus Dipesan / Disetujui</option>
                                    @endforelse
                                </select>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Nomor Surat Jalan Ekspedisi</label>
                                <input type="text" name="no_surat_jalan" placeholder="SJ-01B-2611-0098" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div id="penerimaanItemsContainer" class="space-y-2.5">
                                @if($poSiapTerima->isNotEmpty() && isset($detailPoMap[$poSiapTerima->first()->id_po]))
                                    @foreach($detailPoMap[$poSiapTerima->first()->id_po] as $idxItem => $dpItem)
                                        <div class="p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/60 space-y-2">
                                            <input type="hidden" name="items[{{ $idxItem }}][kode_barang]" value="{{ $dpItem->kode_barang }}">
                                            <p class="font-bold text-[#06141B]">[{{ $dpItem->kode_barang }}] {{ $dpItem->nama_barang }} <span class="text-[#4A5C6A] font-normal">(Pesan: {{ $dpItem->jumlah_pesan }} {{ strtoupper($dpItem->satuan) }})</span></p>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label class="text-[10px] font-bold text-[#4A5C6A] block">Qty Diterima</label>
                                                    <input type="number" name="items[{{ $idxItem }}][jumlah_diterima]" min="1" value="{{ $dpItem->jumlah_pesan }}" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                                                </div>
                                                <div>
                                                    <label class="text-[10px] font-bold text-[#4A5C6A] block">Kondisi Barang</label>
                                                    <input type="text" name="items[{{ $idxItem }}][kondisi_barang]" value="Baik" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Catatan Penerimaan (Opsional)</label>
                                <input type="text" name="catatan" placeholder="Diterima lengkap di gudang utama" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalPenerimaan')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" {{ $poSiapTerima->isEmpty() ? 'disabled' : '' }}
                                        class="px-5 py-2.5 rounded-xl text-white font-bold shadow {{ $poSiapTerima->isEmpty() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        style="background: linear-gradient(135deg, #16314A, #2E4F6B);">
                                    Sahkan Penerimaan &amp; Tambah Stok
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 6: SINKRONISASI KASIR (1X/HARI TUTUP KASIR) & BARANG KELUAR -->
            @if(in_array($user->peran, ['owner', 'kasir', 'admin']))
            <div id="panel-kasir" class="tab-panel space-y-6">
                @if($user->peran === 'kasir')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="grad-card-1 rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#A9BDC9]">Total Katalog Material</span>
                                <p class="font-mono-num text-3xl font-extrabold mt-1"><span class="pj-count-up" data-target="{{ $barangs->count() }}">{{ $barangs->count() }}</span> <span class="text-xs font-normal text-[#CCD0CF]">SKU</span></p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/10 text-[#E8EFF3] border border-white/15">Aktif</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-end justify-between">
                            <span class="text-[11px] text-[#A9BDC9]">Katalog Siap Jual</span>
                        </div>
                    </div>
                    <div class="grad-card-2 rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#A9BDC9]">Stok Di Bawah Minimum</span>
                                <p class="font-mono-num text-3xl font-extrabold mt-1 {{ $stokKritisCount > 0 ? 'text-amber-300' : 'text-white' }}">
                                    {{ $stokKritisCount }} <span class="text-xs font-normal text-[#CCD0CF]">Item</span>
                                </p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-amber-400/20 text-amber-200 border border-amber-300/30">Perhatian</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-end justify-between">
                            <span class="text-[11px] text-[#CCD0CF]">Cek saldo sebelum nota</span>
                        </div>
                    </div>
                    <div class="grad-card-3 rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#E8EFF3]">Nota Penjualan Hari Ini</span>
                                <p class="font-mono-num text-3xl font-extrabold mt-1">{{ $ringkasanKasir['nota_hari_ini'] }} <span class="text-xs font-normal text-[#E8EFF3]">Nota</span></p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/15 text-white">Kasir Aktif</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/15 flex items-end justify-between">
                            <span class="text-[11px] text-[#E8EFF3]/90">Total {{ $ringkasanKasir['total_nota'] }} nota tercatat</span>
                        </div>
                    </div>
                    <div class="grad-card-4 rounded-2xl p-5 text-white relative overflow-hidden flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#E8EFF3]">Omzet Penjualan Hari Ini</span>
                                <p class="font-mono-num text-2xl font-extrabold mt-1">Rp {{ number_format($ringkasanKasir['omzet_hari_ini'], 0, ',', '.') }}</p>
                            </div>
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/15 text-white">Harga Retail</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/15 flex items-end justify-between">
                            <span class="text-[11px] text-[#E8EFF3]/90">Total Omzet: Rp {{ number_format($ringkasanKasir['total_omzet'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endif
                <!-- Banner Aksi Kasir & Sinkronisasi CSV (2 Tombol Modal + Template) -->
                <div class="rounded-[28px] p-5 sm:p-6 text-white shadow-xl border border-[#5F7F9B]/35 flex flex-wrap items-center justify-between gap-4"
                     style="background: linear-gradient(128deg, #06141B 0%, #16314A 50%, #2E4F6B 100%);">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Sinkronisasi POS &amp; Barang Keluar</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-white">Transaksi Kasir &amp; Faktur Penjualan</h3>
                        <p class="text-xs text-[#CCD0CF]">Catat faktur satuan langsung atau unggah rekap CSV tutup kasir harian untuk memotong stok otomatis.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('penjualan.template_csv') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white border border-white/20 transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            Contoh CSV
                        </a>
                        <button type="button" onclick="bukaModal('modalKasirCsv')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-[#5F7F9B] hover:bg-[#4A6A86] text-white shadow transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
                            </svg>
                            Upload CSV
                        </button>
                        <button type="button" onclick="bukaModal('modalKasirNota')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-[#E8EFF3] hover:bg-white text-[#06141B] shadow-lg transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Buat Faktur / Bon
                        </button>
                    </div>
                </div>

                @if($user->peran === 'kasir')
                <div class="surface-card rounded-[26px] p-6 space-y-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2E4F6B]">Ringkasan Penjualan Retail</span>
                        <h3 class="text-base font-extrabold text-[#06141B]">Grafik Produk Terjual &amp; Omzet Penjualan</h3>
                        <p class="text-xs text-[#4A5C6A]">Menampilkan data harga jual resmi dan volume transaksi kasir.</p>
                    </div>
                    <div class="h-52">
                        <canvas id="chartKasir"></canvas>
                    </div>
                </div>
                @endif

                <!-- Kanvas Bersih Faktur Penjualan -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-4 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Riwayat Sinkronisasi Kasir &amp; Barang Keluar</h3>
                        <input type="text" id="kasirSearchInput" oninput="filterKasirSearch(this.value)"
                               placeholder="Cari no. nota, pelanggan, material..."
                               class="w-48 sm:w-64 px-3 py-1.5 rounded-full text-xs bg-white border border-[#9BA8AB]/70 text-[#06141B] placeholder-[#4A5C6A] focus:outline-none">
                    </div>

                    <div class="rounded-2xl p-4 bg-white/95 border border-[#9BA8AB]/40 shadow-sm overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                            <thead>
                                <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #06141B, #253745);">
                                    <th class="py-3 px-4 rounded-l-xl">No. Nota</th>
                                    <th class="py-3 px-4">Waktu</th>
                                    <th class="py-3 px-4">Pelanggan &amp; Item</th>
                                    <th class="py-3 px-4">Metode &amp; Alamat</th>
                                    <th class="py-3 px-4 text-right">Total Nota</th>
                                    <th class="py-3 px-4 text-right rounded-r-xl">Cetak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detailNotaMap as $idNota => $notaItems)
                                @php $nj = $notaItems->first(); @endphp
                                <tr class="kasir-nota-row pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-3 px-4 font-mono-num font-bold text-[#16314A] rounded-l-xl">{{ $nj->nomor_nota }}</td>
                                    <td class="py-3 px-4 text-[#4A5C6A] whitespace-nowrap">{{ $nj->tanggal_nota }}</td>
                                    <td class="py-3 px-4">
                                        <strong class="text-[#06141B] block">{{ $nj->nama_pelanggan }}</strong>
                                        @foreach($notaItems as $nItem)
                                            <span class="block text-[11px] text-[#2E4F6B]">&bull; {{ $nItem->nama_barang }} ({{ $nItem->jumlah_jual }} {{ strtoupper($nItem->satuan) }} &times; Rp {{ number_format($nItem->harga_jual_satuan, 0, ',', '.') }})</span>
                                        @endforeach
                                    </td>
                                    <td class="py-3 px-4 text-[#4A5C6A]">
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold mb-0.5 {{ $nj->metode_kirim === 'Diantar Kurir' ? 'bg-[#16314A]/15 text-[#16314A]' : 'bg-[#CCD0CF]/60 text-[#253745]' }}">
                                            {{ $nj->metode_kirim }}
                                        </span>
                                        <span class="block text-[11px]">{{ $nj->alamat_kirim ?: '-' }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono-num font-extrabold text-[#06141B]">Rp {{ number_format($nj->total_nota, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right rounded-r-xl whitespace-nowrap">
                                        <button type="button" title="Cetak Struk Nota"
                                                onclick="cetakStrukNota(@js($nj->nomor_nota), @js($nj->tanggal_nota), @js($nj->nama_pelanggan), @js($nj->metode_kirim), @js($nj->alamat_kirim ?? '-'), {{ (float) $nj->total_nota }}, @js($notaItems->values()))"
                                                class="p-2 rounded-xl bg-[#E8EFF3] hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($user->peran !== 'kasir')
                <div class="surface-card rounded-[26px] p-6 space-y-3">
                    <div>
                        <h4 class="text-sm font-extrabold text-[#06141B]">Daftar Pengantaran Armada Kurir</h4>
                        <p class="text-[11px] text-[#4A5C6A]">Daftar pengiriman aktif khusus transaksi dengan metode Diantar Kurir.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        @forelse($daftarPengantaranKurir->take(6) as $kurir)
                            <div class="p-3 rounded-2xl bg-[#E8EFF3]/80 border border-[#9BA8AB]/40 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <strong class="font-mono-num text-[#16314A]">{{ $kurir->nomor_nota }}</strong>
                                    <span class="font-bold text-[#06141B] ml-1.5">{{ $kurir->nama_pelanggan }}</span>
                                    <p class="text-[11px] text-[#4A5C6A]">Alamat: {{ $kurir->alamat_kirim }} • Kasir: {{ $kurir->kasir }}</p>
                                </div>
                                <span class="font-mono-num font-extrabold text-[#06141B] whitespace-nowrap">
                                    Rp {{ number_format($kurir->total_nota, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-[#4A5C6A]">Belum ada jadwal pengantaran kurir.</p>
                        @endforelse
                    </div>
                </div>
                @endif
            </div>

            <!-- MODAL INPUT MANUAL FAKTUR / BON BARANG KELUAR -->
            <div id="modalKasirNota" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalKasirNota')">
                <div class="w-full max-w-xl rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Faktur Penjualan &amp; Bon Kurir</span>
                            <h3 class="text-base font-extrabold">Catat Barang Keluar / Faktur Kasir</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalKasirNota')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 max-h-[82vh] overflow-y-auto">
                        <form action="{{ route('penjualan.store') }}" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            @if($user->peran === 'admin')
                                <div class="p-2.5 rounded-xl bg-amber-500/15 border border-amber-500/40 text-[11px] font-bold text-amber-900">
                                    Batas Transaksi Admin: Maksimal Rp 20.000.000 per faktur.
                                </div>
                            @endif
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="font-bold">Daftar Item Penjualan (Multi-Item)</label>
                                    <button type="button" onclick="tambahBarisKasir()" title="Tambah Baris Item Nota" aria-label="Tambah Baris Item Nota"
                                            class="w-7 h-7 rounded-lg bg-[#E8EFF3] hover:bg-[#16314A] text-[#11212D] hover:text-white flex items-center justify-center border border-[#9BA8AB]/70 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                    </button>
                                </div>
                                <div id="kasirItemsContainer" class="space-y-2">
                                    <div class="kasir-item-row p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/60 grid grid-cols-12 gap-2 items-end">
                                        <div class="col-span-9">
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Material (Pantau Info Masuk Hari Ini)</label>
                                            <select name="items[0][kode_barang]" onchange="hitungTotalKasir()" class="kasir-barang-select w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-2">
                                                @foreach($barangs as $b)
                                                    <option value="{{ $b->kode_barang }}" data-jual="{{ (int) $b->harga_jual }}">
                                                        {{ $b->nama_barang }} — Rp {{ number_format($b->harga_jual, 0, ',', '.') }}/{{ $b->satuan }} (Stok: {{ $b->stok }}@if(($masukHariIniMap[$b->kode_barang] ?? 0) > 0), +{{ $masukHariIniMap[$b->kode_barang] }} Masuk Hari Ini @endif)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-span-3">
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Qty</label>
                                            <input type="number" name="items[0][jumlah_jual]" min="1" value="1" required oninput="hitungTotalKasir()" class="kasir-qty-input w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="kasirLiveEstimateBox" class="p-3 rounded-xl bg-[#06141B] text-white flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Estimasi Total Faktur</span>
                                    <strong id="kasirLiveTotalText" class="font-mono-num text-base font-extrabold text-white">Rp 0</strong>
                                </div>
                                <span id="kasirLiveLimitBadge" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/15 text-[#E8EFF3]">Siap Diproses</span>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Nama Pelanggan (Opsional)</label>
                                <input type="text" name="nama_pelanggan" placeholder="Kosongkan untuk Pelanggan Umum" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold block mb-1">Metode Pengiriman</label>
                                    <select name="metode_kirim" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                        <option value="Ambil di Toko">Ambil di Toko</option>
                                        <option value="Diantar Kurir">Diantar Kurir</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">Alamat Kirim (Wajib jika Kurir)</label>
                                    <input type="text" name="alamat_kirim" placeholder="Contoh: Jl. Merdeka No. 12, Lhokseumawe" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalKasirNota')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Simpan &amp; Potong Stok Gudang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL UPLOAD CSV SINKRONISASI KASIR -->
            <div id="modalKasirCsv" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalKasirCsv')">
                <div class="w-full max-w-md rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Rekap Penjualan Kasir Harian</span>
                            <h3 class="text-base font-extrabold">Upload Rekap Penjualan (.CSV)</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalKasirCsv')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6 space-y-4">
                        <p class="text-xs text-[#4A5C6A]">Unggah file rekap ekspor dari mesin kasir saat tutup toko untuk memotong saldo stok gudang secara massal sekaligus.</p>
                        <form action="{{ route('penjualan.import_csv') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1.5">Pilih File Rekap POS (.csv)</label>
                                <input type="file" name="file_csv" accept=".csv,.txt" required
                                       class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#E8EFF3] file:text-[#11212D]">
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="tutupModal('modalKasirCsv')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Proses Sinkronisasi CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 7: MUTASI STOK & KOREKSI STOK (OWNER, ADMIN, GUDANG) -->
            @if(in_array($user->peran, ['owner', 'gudang', 'admin']))
            @php
                $totalOpnameCount = $daftarKoreksi->count();
                $opnameSurplusCount = $daftarKoreksi->where('selisih', '>', 0)->count();
                $opnameMinusCount = $daftarKoreksi->where('selisih', '<', 0)->count();
                $opnameTerakhir = $daftarKoreksi->first();
            @endphp
            <div id="panel-opname" class="tab-panel space-y-6">

                <!-- BARIS ATAS: KIRI = JURNAL MUTASI & FILTER KALENDER TANGGAL (8 KOLOM) | KANAN = TOMBOL KOREKSI + TOTAL OPNAME (4 KOLOM) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- ATAS KIRI (8 KOLOM): JURNAL MUTASI STOK & FILTER KALENDER TANGGAL -->
                    <div class="lg:col-span-8 rounded-2xl p-5 sm:p-6 space-y-4 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg overflow-hidden relative">

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Jurnal Mutasi Stok Terpadu</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-mono-num font-bold bg-[#16314A] text-white">
                                {{ $daftarMutasi->count() }} Aktivitas
                            </span>
                        </div>

                        <!-- Filter Kalender Tanggal + Jenis + Petugas Menyatu di Kanvas Jurnal -->
                        <form action="{{ route('dashboard') }}" method="GET"
                              class="grid grid-cols-1 sm:grid-cols-5 gap-2.5 text-xs bg-white p-3.5 rounded-xl border border-[#9BA8AB]/50 text-[#06141B] shadow-sm">
                            <input type="hidden" name="tab" value="opname">
                            <div>
                                <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Dari Tanggal</label>
                                <input type="date" name="mutasi_tgl_awal" value="{{ $mutasiTglAwal }}" class="w-full border border-[#9BA8AB] bg-white text-[#06141B] rounded-xl px-2.5 py-1.5 font-semibold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Sampai Tanggal</label>
                                <input type="date" name="mutasi_tgl_akhir" value="{{ $mutasiTglAkhir }}" class="w-full border border-[#9BA8AB] bg-white text-[#06141B] rounded-xl px-2.5 py-1.5 font-semibold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Jenis Mutasi</label>
                                <select name="mutasi_jenis" class="w-full border border-[#9BA8AB] bg-white text-[#06141B] rounded-xl px-2.5 py-1.5 font-semibold">
                                    <option value="">Semua Jenis</option>
                                    <option value="Barang Masuk" {{ $mutasiJenis === 'Barang Masuk' ? 'selected' : '' }}>Barang Masuk</option>
                                    <option value="Penjualan" {{ $mutasiJenis === 'Penjualan' ? 'selected' : '' }}>Penjualan</option>
                                    <option value="Koreksi Stok" {{ $mutasiJenis === 'Koreksi Stok' ? 'selected' : '' }}>Koreksi Stok</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-[#CCD0CF] block mb-0.5">Petugas</label>
                                <select name="mutasi_petugas" class="w-full border border-white/20 bg-white/95 text-[#06141B] rounded-xl px-2.5 py-1.5 font-semibold">
                                    <option value="">Semua Petugas</option>
                                    @foreach($mutasiPetugasList as $ptg)
                                        <option value="{{ $ptg }}" {{ $mutasiPetugas === $ptg ? 'selected' : '' }}>{{ $ptg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end gap-1.5">
                                <button type="submit" class="flex-1 py-1.5 px-3 rounded-xl bg-[#5F7F9B] hover:bg-[#4A6A86] text-white font-bold shadow">Filter</button>
                                <a href="{{ route('dashboard', ['tab' => 'opname']) }}" class="py-1.5 px-2.5 rounded-xl bg-white/90 hover:bg-white text-[#11212D] font-bold">Reset</a>
                            </div>
                        </form>

                        <!-- Tabel Jurnal Mutasi di Area Gradasi Terang -->
                        <div class="rounded-2xl p-4 bg-white/92 backdrop-blur-md border border-white/60 shadow-xl">
                            <div class="overflow-x-auto max-h-[340px] overflow-y-auto pr-1">
                                <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                                    <thead>
                                        <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #11212D, #2E4F6B);">
                                            <th class="py-2.5 px-3 rounded-l-xl">Waktu &amp; Referensi</th>
                                            <th class="py-2.5 px-3">Material</th>
                                            <th class="py-2.5 px-3">Jenis</th>
                                            <th class="py-2.5 px-3 text-center">Perubahan</th>
                                            <th class="py-2.5 px-3 rounded-r-xl">Petugas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($daftarMutasi as $m)
                                        <tr class="pj-float-row ring-1 ring-[#9BA8AB]/25">
                                            <td class="py-2.5 px-3 rounded-l-xl whitespace-nowrap">
                                                <strong class="font-mono-num text-[#16314A] block">{{ $m->no_referensi }}</strong>
                                                <span class="text-[10px] text-[#4A5C6A] font-mono-num">{{ $m->tanggal }}</span>
                                            </td>
                                            <td class="py-2.5 px-3 font-bold text-[#06141B]">
                                                <span class="font-mono-num text-[10px] text-[#4A5C6A] block">{{ $m->kode_barang }}</span>
                                                {{ $m->nama_barang }}
                                            </td>
                                            <td class="py-2.5 px-3 uppercase font-extrabold text-[10px] text-[#2E4F6B]">{{ $m->jenis_mutasi }}</td>
                                            <td class="py-2.5 px-3 text-center font-mono-num font-bold {{ $m->perubahan_stok > 0 ? 'text-[#16314A]' : 'text-rose-700' }}">
                                                {{ $m->perubahan_stok > 0 ? '+' . $m->perubahan_stok : $m->perubahan_stok }}
                                            </td>
                                            <td class="py-2.5 px-3 text-[#253745] rounded-r-xl">{{ $m->petugas }}</td>
                                        </tr>
                                        @empty
                                        <tr class="bg-white/80">
                                            <td colspan="5" class="py-6 text-center text-[#4A5C6A] rounded-xl">Tidak ada mutasi stok pada filter yang dipilih.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ATAS KANAN (4 KOLOM): TOMBOL + KOREKSI STOK & KARTU TOTAL KOREKSI -->
                    <div class="lg:col-span-4 space-y-4">
                        <div class="flex justify-end">
                            <button type="button" id="btnBukaModalKoreksi" onclick="bukaModalKoreksi()"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all"
                                    style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                Koreksi Stok
                            </button>
                        </div>

                        <!-- KARTU TOTAL KOREKSI STOK -->
                        <div class="grad-card-1 rounded-[26px] p-6 text-white relative overflow-hidden space-y-5 border border-[#5F7F9B]/35">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Ringkasan Audit Rak</span>
                                    <h4 class="text-sm font-extrabold text-white mt-0.5">Total Koreksi Stok</h4>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/10 text-[#E8EFF3] border border-white/15">
                                    Tercatat
                                </span>
                            </div>

                            <div class="flex items-baseline gap-2.5">
                                <p class="font-mono-num text-4xl font-extrabold text-white">{{ $totalOpnameCount }}</p>
                                <span class="text-xs text-[#CCD0CF]">Catatan Koreksi Fisik</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div class="p-3 rounded-2xl bg-white/10 border border-white/10">
                                    <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Penambahan (+)</span>
                                    <strong class="font-mono-num text-lg text-emerald-300">+{{ $opnameSurplusCount }}</strong>
                                </div>
                                <div class="p-3 rounded-2xl bg-white/10 border border-white/10">
                                    <span class="text-[10px] uppercase tracking-wider text-[#A9BDC9] block">Pengurangan (-)</span>
                                    <strong class="font-mono-num text-lg text-amber-300">{{ $opnameMinusCount }}</strong>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-white/15 flex items-center justify-between text-[11px] text-[#CCD0CF]">
                                <span>Terakhir: <strong class="font-mono-num text-white">{{ $opnameTerakhir->nomor_koreksi ?? '-' }}</strong></span>
                                <span class="font-mono-num text-[#A9BDC9]">{{ $opnameTerakhir ? substr((string) $opnameTerakhir->tanggal_koreksi, 0, 10) : '-' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- BARIS BAWAH (12 KOLOM PENUH): RIWAYAT KOREKSI STOK DENGAN EFEK MENGAMBANG -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-4 border border-[#9BA8AB]/45 bg-[#F1F5F9] shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Riwayat Koreksi Stok</h3>
                        </div>
                        <input type="text" id="opnameSearchInput" oninput="filterOpnameSearch(this.value)"
                               placeholder="Cari no. koreksi, material, petugas..."
                               class="w-48 sm:w-64 px-3 py-1.5 rounded-full text-xs bg-white border border-[#9BA8AB]/70 text-[#06141B] placeholder-[#4A5C6A] focus:outline-none">
                    </div>

                    <div class="overflow-x-auto pb-1">
                        <table class="w-full text-left border-separate border-spacing-y-2.5 text-xs">
                            <thead>
                                <tr class="text-[#E8EFF3] uppercase text-[10px] shadow-md" style="background: linear-gradient(90deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                                    <th class="py-3 px-4 rounded-l-2xl">No. Koreksi</th>
                                    <th class="py-3 px-4">Material</th>
                                    <th class="py-3 px-4 text-center">Sistem</th>
                                    <th class="py-3 px-4 text-center">Fisik</th>
                                    <th class="py-3 px-4 text-center">Selisih</th>
                                    <th class="py-3 px-4">Alasan &amp; Petugas</th>
                                    <th class="py-3 px-4 text-right rounded-r-2xl">Cetak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daftarKoreksi as $k)
                                <tr class="opname-koreksi-row pj-float-row backdrop-blur-sm ring-1 ring-[#9BA8AB]/30">
                                    <td class="py-3.5 px-4 whitespace-nowrap rounded-l-2xl">
                                        <strong class="font-mono-num text-[#16314A] block">{{ $k->nomor_koreksi }}</strong>
                                        <span class="text-[10px] text-[#4A5C6A]">{{ $k->tanggal_koreksi }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-[#06141B]">{{ $k->nama_barang }}</td>
                                    <td class="py-3.5 px-4 text-center font-mono-num text-[#4A5C6A]">{{ $k->stok_sistem }}</td>
                                    <td class="py-3.5 px-4 text-center font-mono-num font-bold text-[#06141B]">{{ $k->stok_fisik }}</td>
                                    <td class="py-3.5 px-4 text-center font-mono-num font-extrabold">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] {{ $k->selisih >= 0 ? 'bg-emerald-500/15 text-emerald-900' : 'bg-rose-500/15 text-rose-800' }}">
                                            {{ $k->selisih > 0 ? '+' . $k->selisih : $k->selisih }} {{ strtoupper($k->satuan) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#253745]">{{ $k->alasan_koreksi }} <span class="text-[#4A5C6A]">({{ $k->petugas }})</span></td>
                                    <td class="py-3.5 px-4 text-right rounded-r-2xl whitespace-nowrap">
                                        <button type="button" title="Cetak Berita Acara Koreksi Stok"
                                                onclick="cetakBeritaAcaraOpname(@js($k->nomor_koreksi), @js($k->tanggal_koreksi), @js($k->nama_barang), {{ (int) $k->stok_sistem }}, {{ (int) $k->stok_fisik }}, {{ (int) $k->selisih }}, @js($k->satuan), @js($k->alasan_koreksi), @js($k->petugas))"
                                                class="p-2 rounded-xl bg-[#E8EFF3] hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr class="bg-white/90 shadow-md">
                                    <td colspan="7" class="py-8 text-center text-[#4A5C6A] rounded-2xl">Belum ada riwayat koreksi stok.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL POP-UP: FORMULIR KOREKSI STOK -->
            <div id="modalKoreksiOpname" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModalKoreksi()">
                <div class="w-full max-w-lg rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden animate-[pjFadeSlideUp_0.25s_ease-out]">
                    <div class="px-6 py-4 flex items-center justify-between text-white"
                         style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Penyesuaian Saldo Rak</span>
                            <h3 class="text-base font-extrabold text-white">Formulir Koreksi Stok</h3>
                        </div>
                        <button type="button" onclick="tutupModalKoreksi()"
                                class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white flex items-center justify-center font-bold transition"
                                aria-label="Tutup jendela">
                            &times;
                        </button>
                    </div>

                    <div class="p-6 max-h-[82vh] overflow-y-auto space-y-4">
                        <p class="text-xs text-[#4A5C6A]">
                            Masukkan <strong>hasil hitung fisik aktual</strong> di rak. Sistem otomatis menyesuaikan selisih dan memperbarui saldo stok.
                            @if($user->peran === 'admin')
                                <span class="block mt-1 font-bold text-amber-800">Batas Transaksi Admin: Maksimal nilai selisih Rp 20.000.000.</span>
                            @endif
                        </p>

                        <form action="{{ route('koreksi.store') }}" method="POST" class="space-y-4 text-xs">
                            @csrf
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="font-bold text-[#06141B]">Item Koreksi Fisik (Multi-Item)</label>
                                    <button type="button" onclick="tambahBarisKoreksi()" title="Tambah Baris Koreksi Barang" aria-label="Tambah Baris Koreksi Barang"
                                            class="w-7 h-7 rounded-lg bg-[#E8EFF3] hover:bg-[#16314A] text-[#11212D] hover:text-white flex items-center justify-center border border-[#9BA8AB]/70 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                    </button>
                                </div>
                                <div id="koreksiItemsContainer" class="space-y-2.5">
                                    <div class="koreksi-item-row p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/60 space-y-2">
                                        <div>
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Material</label>
                                            <select name="items[0][kode_barang]" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-2">
                                                @foreach($barangs as $b)
                                                    <option value="{{ $b->kode_barang }}">[{{ $b->kode_barang }}] {{ $b->nama_barang }} (Saldo: {{ $b->stok }} {{ strtoupper($b->satuan) }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Hasil Hitung Fisik Aktual</label>
                                            <input type="number" name="items[0][stok_fisik]" min="0" value="8" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold text-[#4A5C6A] block mb-0.5">Alasan Koreksi (Wajib)</label>
                                            <input type="text" name="items[0][alasan_koreksi]" placeholder="Audit fisik mingguan gudang utama" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1 text-[#06141B]">Catatan Berita Acara (Opsional)</label>
                                <input type="text" name="keterangan" placeholder="Hasil pemeriksaan fisik rak utama" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div class="flex items-center gap-2.5 pt-1">
                                <button type="button" onclick="tutupModalKoreksi()" class="px-4 py-3 rounded-xl font-bold text-[#4A5C6A] bg-[#E8EFF3] hover:bg-[#CCD0CF] transition">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 text-white font-bold py-3 rounded-xl shadow"
                                        style="background: linear-gradient(135deg, #16314A, #2E4F6B);">
                                    Simpan Koreksi Stok
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- TAB 8: MANAJEMEN AKUN PENGGUNA & AUDIT LOG (GRID KARTU PROFIL + TABEL AUDIT GRADASI HALUS + MODAL AKUN) -->
            @if($user->peran === 'owner')
            <div id="panel-pengguna" class="tab-panel space-y-6">
                <!-- Header Manajemen Akun + Tombol Tambah Pegawai -->
                <div class="flex flex-wrap items-center justify-between gap-3 bg-white/90 rounded-[26px] p-5 border border-[#9BA8AB]/45 shadow-md">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2E4F6B]">Kontrol Akses Karyawan</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Manajemen Akun Pegawai ({{ $semuaPengguna->count() }} Akun)</h3>
                        <p class="text-xs text-[#4A5C6A]">Setiap karyawan memiliki akun masing-masing untuk menjaga kejelasan tanggung jawab tiap transaksi.</p>
                    </div>
                    <button type="button" onclick="bukaModal('modalTambahPengguna')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-lg hover:-translate-y-0.5 transition-all"
                            style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Tambah Akun Pegawai
                    </button>
                </div>

                <!-- Grid Kartu Profil Pegawai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($semuaPengguna as $uItem)
                    <div class="pj-float-card rounded-[24px] p-5 border border-[#9BA8AB]/45 flex items-center justify-between gap-3"
                         style="background: linear-gradient(145deg, #FFFFFF 0%, #EFF5F8 60%, #E1EBF1 100%);">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-11 h-11 rounded-2xl font-extrabold text-xs uppercase text-white flex items-center justify-center shrink-0 shadow"
                                 style="background: linear-gradient(135deg, #16314A, #2E4F6B);">
                                {{ strtoupper(substr($uItem->nama, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="text-sm font-extrabold text-[#06141B] truncate">{{ $uItem->nama }}</h4>
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold {{ (int) $uItem->status_aktif === 1 ? 'bg-emerald-600/15 text-emerald-900' : 'bg-rose-600/15 text-rose-900' }}">
                                        {{ (int) $uItem->status_aktif === 1 ? 'AKTIF' : 'NONAKTIF' }}
                                    </span>
                                </div>
                                <p class="text-[11px] font-mono-num text-[#4A5C6A] mt-0.5">{{ $uItem->username }} &bull; Divisi {{ ucfirst($uItem->peran) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" title="Edit Akun / Reset Sandi"
                                    onclick="bukaEditPengguna({{ $uItem->id_pengguna }}, @js($uItem->nama), @js($uItem->username), '{{ $uItem->peran }}', {{ (int) $uItem->status_aktif }})"
                                    class="p-2 rounded-xl bg-white hover:bg-[#16314A] text-[#16314A] hover:text-white border border-[#9BA8AB]/60 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                </svg>
                            </button>
                            @if((int) $uItem->id_pengguna !== (int) $user->id_pengguna)
                                <form action="{{ route('pengguna.toggle', $uItem->id_pengguna) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="{{ (int) $uItem->status_aktif === 1 ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                            class="p-2 rounded-xl {{ (int) $uItem->status_aktif === 1 ? 'bg-amber-50 hover:bg-amber-600 text-amber-800 hover:text-white border border-amber-300' : 'bg-emerald-50 hover:bg-emerald-600 text-emerald-800 hover:text-white border border-emerald-300' }} transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1 0 12.728 0M12 3v9"/>
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('pengguna.destroy', $uItem->id_pengguna) }}" method="POST" onsubmit="return konfirmasiHapusForm(event, this, @js('Hapus akun pegawai "' . $uItem->username . '" secara permanen?'))">
                                    @csrf
                                    <button type="submit" title="Hapus Akun"
                                            class="p-2 rounded-xl bg-rose-50 hover:bg-rose-700 text-rose-700 hover:text-white border border-rose-300/70 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Kanvas Catatan Aktivitas Sistem -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-4 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#06141B]">Riwayat Aktivitas Penting</h3>
                    </div>

                    <div class="rounded-2xl p-4 bg-white/92 backdrop-blur-md border border-white/60 shadow-xl overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2 text-xs">
                            <thead>
                                <tr class="text-white uppercase text-[10px]" style="background: linear-gradient(90deg, #11212D, #253745);">
                                    <th class="py-3 px-3 rounded-l-xl">Waktu</th>
                                    <th class="py-3 px-3">Pengguna</th>
                                    <th class="py-3 px-3">Aksi</th>
                                    <th class="py-3 px-3">Target</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3 rounded-r-xl">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($auditLogs as $log)
                                <tr class="pj-float-row ring-1 ring-[#9BA8AB]/25">
                                    <td class="py-2.5 px-3 text-[#4A5C6A] whitespace-nowrap font-mono-num rounded-l-xl">{{ $log->timestamp ?? '-' }}</td>
                                    <td class="py-2.5 px-3 font-bold">{{ $log->username ?? 'guest' }} <span class="text-[10px] text-[#4A5C6A]">({{ $log->peran ?? '-' }})</span></td>
                                    <td class="py-2.5 px-3 font-mono-num font-bold text-[#16314A]">{{ $log->action ?? '-' }}</td>
                                    <td class="py-2.5 px-3 font-mono-num">{{ $log->target ?? '-' }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($log->status ?? '') === 'SUCCESS' ? 'bg-emerald-600/15 text-emerald-900' : 'bg-rose-600/15 text-rose-900' }}">
                                            {{ $log->status ?? 'INFO' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-[#253745] rounded-r-xl">{{ $log->details ?? '' }}</td>
                                </tr>
                                @empty
                                <tr class="bg-white/80">
                                    <td colspan="6" class="py-6 text-center text-[#4A5C6A] rounded-xl">Belum ada catatan audit log.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL TAMBAH AKUN PENGGUNA -->
            <div id="modalTambahPengguna" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalTambahPengguna')">
                <div class="w-full max-w-md rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 55%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Registrasi Karyawan</span>
                            <h3 class="text-base font-extrabold">Tambah Akun Pengguna Baru</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalTambahPengguna')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Username Unik</label>
                                <input type="text" name="username" placeholder="kasir2" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Kata Sandi (Min. 6 Karakter)</label>
                                <div class="relative flex items-center">
                                    <input type="password" id="add_usr_password" name="password" minlength="6" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2 pr-10">
                                    <button type="button" onclick="togglePasswordById('add_usr_password', 'addUsrEyeOpen', 'addUsrEyeClosed', this)"
                                            title="Tampilkan kata sandi"
                                            style="position: absolute; right: 0.35rem; top: 0; bottom: 0; margin: auto; height: 1.9rem; width: 1.9rem;"
                                            class="pj-no-scale rounded-lg text-[#2E4F6B] hover:bg-[#E8EFF3] flex items-center justify-center cursor-pointer">
                                        <svg id="addUsrEyeClosed" class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: block;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                        <svg id="addUsrEyeOpen" class="w-4 h-4 hidden pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold block mb-1">Peran</label>
                                    <select name="peran" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                        <option value="kasir">Kasir</option>
                                        <option value="gudang">Gudang</option>
                                        <option value="admin">Admin</option>
                                        <option value="owner">Owner</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">Status Awal</label>
                                    <select name="status_aktif" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                        <option value="1">Aktif</option>
                                        <option value="0">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalTambahPengguna')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Buat Akun Pengguna</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT AKUN PENGGUNA -->
            <div id="modalEditPengguna" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
                 onclick="if(event.target === this) tutupModal('modalEditPengguna')">
                <div class="w-full max-w-md rounded-[28px] bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #16314A 0%, #2E4F6B 100%);">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Ubah Peran / Reset Sandi</span>
                            <h3 class="text-base font-extrabold">Edit Akun Pengguna</h3>
                        </div>
                        <button type="button" onclick="tutupModal('modalEditPengguna')" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                    </div>
                    <div class="p-6">
                        <form id="formEditPengguna" method="POST" class="space-y-3.5 text-xs">
                            @csrf
                            <div>
                                <label class="font-bold block mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" id="edit_usr_nama" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Username</label>
                                <input type="text" name="username" id="edit_usr_username" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2 font-mono-num">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold block mb-1">Peran</label>
                                    <select name="peran" id="edit_usr_peran" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                        <option value="owner">Owner</option>
                                        <option value="admin">Admin</option>
                                        <option value="kasir">Kasir</option>
                                        <option value="gudang">Gudang</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold block mb-1">Status</label>
                                    <select name="status_aktif" id="edit_usr_status" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2">
                                        <option value="1">Aktif</option>
                                        <option value="0">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="font-bold block mb-1">Reset Kata Sandi Baru (Opsional)</label>
                                <div class="relative flex items-center">
                                    <input type="password" id="edit_usr_password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-3 py-2 pr-10">
                                    <button type="button" onclick="togglePasswordById('edit_usr_password', 'editUsrEyeOpen', 'editUsrEyeClosed', this)"
                                            title="Tampilkan kata sandi"
                                            style="position: absolute; right: 0.35rem; top: 0; bottom: 0; margin: auto; height: 1.9rem; width: 1.9rem;"
                                            class="pj-no-scale rounded-lg text-[#2E4F6B] hover:bg-[#E8EFF3] flex items-center justify-center cursor-pointer">
                                        <svg id="editUsrEyeClosed" class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: block;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                        <svg id="editUsrEyeOpen" class="w-4 h-4 hidden pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="tutupModal('modalEditPengguna')" class="px-4 py-2.5 rounded-xl bg-[#E8EFF3] text-[#4A5C6A] font-bold">Batal</button>
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold shadow" style="background: linear-gradient(135deg, #16314A, #2E4F6B);">Simpan Perubahan Akun</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- TAB KHUSUS: HALAMAN NOTIFIKASI AKTIVITAS KARYAWAN & LOGIN (DIBUKA DARI IKON LONCENG) -->
            <div id="panel-notifikasi" class="tab-panel space-y-6">
                @php
                    $notifBlockedCount = count(array_filter($ownerNotifications, fn($l) => in_array($l->status ?? '', ['DENIED', 'BLOCKED'], true)));
                    $notifActionLabels = [
                        'LOGIN_SUCCESS' => 'Login Berhasil',
                        'LOGIN_FAILED' => 'Gagal Login',
                        'LOGIN_BLOCKED' => 'Login Akun Nonaktif Ditolak',
                        'LOGOUT' => 'Keluar Sistem',
                        'BARANG_CREATE' => 'Tambah Material Baru',
                        'BARANG_UPDATE' => 'Ubah Data Material',
                        'BARANG_DELETE' => 'Hapus Material',
                        'HARGA_UPDATE' => 'Pembaruan Harga & Margin',
                        'SUPPLIER_CREATE' => 'Tambah Supplier',
                        'SUPPLIER_UPDATE' => 'Ubah Data Supplier',
                        'SUPPLIER_DELETE' => 'Hapus Supplier',
                        'SUPPLIER_PHONE_ADD' => 'Tambah Nomor Telepon Supplier',
                        'SUPPLIER_PHONE_DELETE' => 'Hapus Nomor Telepon Supplier',
                        'PO_CREATE' => 'Penerbitan Purchase Order',
                        'PO_APPROVE' => 'Persetujuan Purchase Order',
                        'PO_REJECT' => 'Penolakan Purchase Order',
                        'PENERIMAAN_CREATE' => 'Penerimaan Surat Jalan Gudang',
                        'NOTA_CREATE' => 'Faktur Penjualan Kasir',
                        'NOTA_CSV_IMPORT' => 'Impor Rekap CSV Kasir',
                        'KOREKSI_CREATE' => 'Koreksi Stok',
                        'USER_CREATE' => 'Buat Akun Pegawai',
                        'USER_UPDATE' => 'Ubah Data Akun Pegawai',
                        'USER_TOGGLE_STATUS' => 'Ubah Status Aktif Akun',
                        'USER_DELETE' => 'Hapus Akun Pegawai',
                        'ADMIN_LIMIT_EXCEEDED' => 'Peringatan Batas Transaksi Admin',
                    ];
                @endphp

                <div class="rounded-[28px] p-6 text-white shadow-xl border border-[#5F7F9B]/35 flex flex-wrap items-center justify-between gap-4"
                     style="background: linear-gradient(125deg, #06141B 0%, #16314A 52%, #2E4F6B 100%);">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#A9BDC9]">Pusat Pemantauan Pemilik</span>
                        <h3 class="text-lg font-extrabold text-white">Notifikasi Aktivitas &amp; Login Karyawan</h3>
                        <p class="text-xs text-[#CCD0CF]">Notifikasi baru akan masuk ke riwayat setelah ditandai dibaca agar tidak menumpuk di lonceng.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($unreadNotifCount > 0)
                            <form action="{{ route('notifikasi.read') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mode" value="all">
                                <button type="submit"
                                        class="px-4 py-2.5 rounded-xl text-xs font-extrabold bg-amber-400 hover:bg-amber-300 text-[#06141B] shadow-lg transition flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                    </svg>
                                    Tandai Semua Dibaca ({{ $unreadNotifCount }})
                                </button>
                            </form>
                        @endif
                        <button type="button" onclick="bukaTab('pengguna')"
                                class="px-4 py-2.5 rounded-xl text-xs font-extrabold bg-[#E8EFF3] hover:bg-white text-[#06141B] shadow-lg transition">
                            Kelola Akun &amp; Riwayat Lengkap &rarr;
                        </button>
                    </div>
                </div>

                <!-- 4 Kartu Ringkasan Notifikasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl p-4 text-white grad-card-1 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A9BDC9] block">Belum Dibaca</span>
                            <strong class="font-mono-num text-2xl font-extrabold">{{ $unreadNotifCount }}</strong>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $unreadNotifCount > 0 ? 'bg-amber-500/30 text-amber-200 border border-amber-300/30' : 'bg-white/15' }}">
                            {{ $unreadNotifCount > 0 ? 'Baru' : 'Bersih' }}
                        </span>
                    </div>
                    <div class="rounded-2xl p-4 text-white grad-card-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#E8EFF3] block">Sudah Dibaca (Riwayat)</span>
                            <strong class="font-mono-num text-2xl font-extrabold">{{ count($readNotifications) }}</strong>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/15">Arsip</span>
                    </div>
                    <div class="rounded-2xl p-4 text-white grad-card-3 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#E8EFF3] block">Aktivitas Login Hari Ini</span>
                            <strong class="font-mono-num text-2xl font-extrabold">{{ $loginNotifHariIni }}</strong>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/15">Sesi Masuk</span>
                    </div>
                    <div class="pj-float-card rounded-2xl p-4 text-white flex items-center justify-between border border-amber-300/35"
                         style="background: {{ $notifBlockedCount > 0 ? 'linear-gradient(135deg, #5C2808 0%, #92400E 60%, #D97706 100%)' : 'linear-gradient(135deg, #1E293B 0%, #334155 100%)' }};">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-200 block">Ditolak / Peringatan</span>
                            <strong class="font-mono-num text-2xl font-extrabold">{{ $notifBlockedCount }}</strong>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-black/25">{{ $notifBlockedCount > 0 ? 'Perlu Cek' : 'Aman' }}</span>
                    </div>
                </div>

                <!-- Kanvas Daftar Notifikasi Bersih & Terang -->
                <div class="rounded-2xl p-5 sm:p-6 space-y-6 bg-[#F1F5F9] border border-[#9BA8AB]/45 shadow-lg">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            <button type="button" onclick="filterNotifJenis('ALL', this)" class="notif-filter-btn px-3.5 py-1.5 rounded-full font-extrabold bg-[#16314A] text-white shadow">Semua Aktivitas</button>
                            <button type="button" onclick="filterNotifJenis('LOGIN', this)" class="notif-filter-btn px-3.5 py-1.5 rounded-full font-bold bg-white text-[#16314A] border border-[#9BA8AB]/60 hover:bg-[#E8EFF3]">Login &amp; Keluar</button>
                            <button type="button" onclick="filterNotifJenis('OPS', this)" class="notif-filter-btn px-3.5 py-1.5 rounded-full font-bold bg-white text-[#16314A] border border-[#9BA8AB]/60 hover:bg-[#E8EFF3]">Transaksi &amp; Data</button>
                            <button type="button" onclick="filterNotifJenis('ALERT', this)" class="notif-filter-btn px-3.5 py-1.5 rounded-full font-bold bg-white text-[#16314A] border border-[#9BA8AB]/60 hover:bg-[#E8EFF3]">Ditolak / Peringatan</button>
                        </div>

                        <input type="text" id="notifSearchInput" oninput="cariNotifikasi(this.value)"
                               placeholder="Cari nama karyawan atau aktivitas..."
                               class="w-full sm:w-64 rounded-xl px-3.5 py-2 text-xs bg-white text-[#06141B] border border-[#9BA8AB]/70 placeholder-[#4A5C6A] focus:outline-none">
                    </div>

                    <!-- BAGIAN 1: NOTIFIKASI BARU (BELUM DIBACA) -->
                    <div id="notifUnreadSection" class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-extrabold uppercase tracking-widest text-amber-800 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                Notifikasi Baru (Belum Dibaca) &bull; {{ $unreadNotifCount }} Item
                            </h4>
                        </div>

                        <div class="space-y-2.5">
                            @forelse($unreadNotifications as $nLog)
                                @php
                                    $act = (string) ($nLog->action ?? '');
                                    $st = (string) ($nLog->status ?? 'SUCCESS');
                                    $isLoginType = str_starts_with($act, 'LOGIN') || $act === 'LOGOUT';
                                    $isAlertType = in_array($st, ['DENIED', 'BLOCKED'], true);
                                    $notifLabel = $notifActionLabels[$act] ?? $act;
                                    $badgeTxt = match($st) {
                                        'DENIED' => 'DITOLAK',
                                        'BLOCKED' => 'DIBLOKIR',
                                        default => $act === 'LOGIN_SUCCESS' ? 'MASUK' : ($act === 'LOGOUT' ? 'KELUAR' : 'BERHASIL'),
                                    };
                                    $badgeStyle = $st === 'SUCCESS'
                                        ? ($isLoginType ? 'bg-sky-600/15 text-sky-900' : 'bg-emerald-600/15 text-emerald-900')
                                        : ($st === 'BLOCKED' ? 'bg-amber-500/20 text-amber-900' : 'bg-rose-600/15 text-rose-900');
                                @endphp
                                <div data-notif-group="{{ $isLoginType ? 'LOGIN' : 'OPS' }}"
                                     data-notif-alert="{{ $isAlertType ? '1' : '0' }}"
                                     class="notif-item-row pj-float-card rounded-2xl p-4 bg-white/95 ring-1 ring-amber-400/50 flex flex-wrap sm:flex-nowrap items-center justify-between gap-3">
                                    <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl font-extrabold text-xs uppercase text-white flex items-center justify-center shrink-0"
                                             style="background: {{ $isAlertType ? 'linear-gradient(135deg, #991B1B, #D97706)' : 'linear-gradient(135deg, #16314A, #2E4F6B)' }};">
                                            {{ strtoupper(substr((string) ($nLog->nama ?? $nLog->username ?? 'TM'), 0, 2)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-amber-500 text-[#06141B]">BARU</span>
                                                <strong class="text-sm text-[#06141B]">{{ $nLog->nama ?? $nLog->username ?? 'Tamu' }}</strong>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E8EFF3] text-[#16314A]">
                                                    Divisi {{ ucfirst((string) ($nLog->peran ?? '-')) }}
                                                </span>
                                                <span class="text-xs font-extrabold text-[#2E4F6B]">{{ $notifLabel }}</span>
                                            </div>
                                            <p class="text-xs text-[#4A5C6A] mt-0.5 break-words">{{ $nLog->details ?? '-' }}</p>
                                            <span class="text-[11px] font-mono-num text-[#4A5C6A] block mt-1">{{ $nLog->timestamp ?? '-' }} &bull; IP {{ $nLog->ip ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold {{ $badgeStyle }}">
                                            {{ $badgeTxt }}
                                        </span>
                                        <form action="{{ route('notifikasi.read') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="notif_id" value="{{ $nLog->notif_id }}">
                                            <button type="submit" title="Tandai sudah dibaca dan pindahkan ke riwayat"
                                                    class="px-3 py-1.5 rounded-xl text-[11px] font-extrabold bg-[#16314A] hover:bg-[#2E4F6B] text-white shadow transition flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                                </svg>
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl p-6 bg-white/90 text-center text-xs font-semibold text-[#16314A]">
                                    Semua notifikasi sudah ditandai dibaca dan tersimpan di riwayat di bawah.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- BAGIAN 2: RIWAYAT NOTIFIKASI (SUDAH DIBACA) -->
                    <div id="notifReadSection" class="space-y-3 pt-4 border-t border-[#9BA8AB]/35">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-extrabold uppercase tracking-widest text-[#2E4F6B]">
                                Riwayat Notifikasi (Sudah Dibaca) &bull; {{ count($readNotifications) }} Item
                            </h4>
                        </div>

                        <div class="space-y-2.5">
                            @forelse($readNotifications as $nLog)
                                @php
                                    $act = (string) ($nLog->action ?? '');
                                    $st = (string) ($nLog->status ?? 'SUCCESS');
                                    $isLoginType = str_starts_with($act, 'LOGIN') || $act === 'LOGOUT';
                                    $isAlertType = in_array($st, ['DENIED', 'BLOCKED'], true);
                                    $notifLabel = $notifActionLabels[$act] ?? $act;
                                    $badgeTxt = match($st) {
                                        'DENIED' => 'DITOLAK',
                                        'BLOCKED' => 'DIBLOKIR',
                                        default => $act === 'LOGIN_SUCCESS' ? 'MASUK' : ($act === 'LOGOUT' ? 'KELUAR' : 'BERHASIL'),
                                    };
                                    $badgeStyle = $st === 'SUCCESS'
                                        ? ($isLoginType ? 'bg-sky-600/15 text-sky-900' : 'bg-emerald-600/15 text-emerald-900')
                                        : ($st === 'BLOCKED' ? 'bg-amber-500/20 text-amber-900' : 'bg-rose-600/15 text-rose-900');
                                @endphp
                                <div data-notif-group="{{ $isLoginType ? 'LOGIN' : 'OPS' }}"
                                     data-notif-alert="{{ $isAlertType ? '1' : '0' }}"
                                     class="notif-item-row pj-float-card rounded-2xl p-4 bg-white/85 ring-1 ring-[#9BA8AB]/30 flex flex-wrap sm:flex-nowrap items-center justify-between gap-3">
                                    <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl font-extrabold text-xs uppercase text-white flex items-center justify-center shrink-0 opacity-85"
                                             style="background: {{ $isAlertType ? 'linear-gradient(135deg, #991B1B, #D97706)' : 'linear-gradient(135deg, #253745, #4A5C6A)' }};">
                                            {{ strtoupper(substr((string) ($nLog->nama ?? $nLog->username ?? 'TM'), 0, 2)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <strong class="text-sm text-[#06141B]">{{ $nLog->nama ?? $nLog->username ?? 'Tamu' }}</strong>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E8EFF3] text-[#16314A]">
                                                    Divisi {{ ucfirst((string) ($nLog->peran ?? '-')) }}
                                                </span>
                                                <span class="text-xs font-extrabold text-[#2E4F6B]">{{ $notifLabel }}</span>
                                            </div>
                                            <p class="text-xs text-[#4A5C6A] mt-0.5 break-words">{{ $nLog->details ?? '-' }}</p>
                                            <span class="text-[11px] font-mono-num text-[#4A5C6A] block mt-1">
                                                {{ $nLog->timestamp ?? '-' }} &bull; IP {{ $nLog->ip ?? '-' }} &bull; Dibaca {{ $nLog->read_at ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold {{ $badgeStyle }}">
                                            {{ $badgeTxt }}
                                        </span>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#E8EFF3] text-[#4A5C6A] border border-[#9BA8AB]/40">
                                            Sudah Dibaca
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl p-6 bg-white/75 text-center text-xs text-[#4A5C6A]">
                                    Belum ada riwayat notifikasi yang ditandai dibaca.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </main>
    </div>

    <script>
        const poDetailMapData = @json($detailPoMap);

        function toggleSidebar() {
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('pj_sidebar_collapsed', isCollapsed ? '1' : '0');
        }

        function toggleAccordion(groupId) {
            const grp = document.getElementById(groupId);
            if (!grp) return;
            grp.classList.toggle('acc-closed');
        }

        function bukaTab(tabName) {
            document.querySelectorAll('.tab-panel').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('nav-active'));

            const targetPanel = document.getElementById('panel-' + tabName);
            const targetNav = document.getElementById('nav-' + tabName);

            if (targetPanel) {
                targetPanel.classList.add('active');
            } else {
                const firstPanel = document.querySelector('.tab-panel');
                if (firstPanel) firstPanel.classList.add('active');
            }

            if (targetNav) {
                targetNav.classList.add('nav-active');
                const parentAcc = targetNav.closest('.acc-group');
                if (parentAcc) parentAcc.classList.remove('acc-closed');
            }

            const notifBtn = document.getElementById('btnNotifLogin');
            if (notifBtn) {
                notifBtn.classList.toggle('bg-[#16314A]', tabName === 'notifikasi');
                notifBtn.classList.toggle('text-white', tabName === 'notifikasi');
                notifBtn.classList.toggle('bg-[#E8EFF3]', tabName !== 'notifikasi');
                notifBtn.classList.toggle('text-[#16314A]', tabName !== 'notifikasi');
            }

            if (targetPanel) {
                animateCountUpScope(targetPanel);
            }
        }

        function animateCountUpScope(rootEl) {
            if (!rootEl) return;
            rootEl.querySelectorAll('.pj-count-up').forEach(el => {
                const targetVal = parseInt(el.getAttribute('data-target') || '0', 10);
                if (Number.isNaN(targetVal) || targetVal <= 0) {
                    el.textContent = String(targetVal || 0);
                    return;
                }
                const duration = 480;
                const start = performance.now();
                function step(now) {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = String(Math.round(targetVal * eased));
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = String(targetVal);
                }
                requestAnimationFrame(step);
            });
        }

        (function initDashboardLiveUX() {
            const clockWrap = document.getElementById('dashboardLiveClock');
            if (clockWrap) {
                const txt = clockWrap.querySelector('span:last-child');
                const tick = () => {
                    if (txt) txt.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false }) + ' WIB';
                };
                tick();
                setInterval(tick, 1000);
            }
            const toasts = document.querySelectorAll('.pj-toast-item');
            if (toasts.length > 0) {
                setTimeout(() => {
                    toasts.forEach(t => {
                        t.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                        t.style.opacity = '0';
                        t.style.transform = 'translateY(10px)';
                        setTimeout(() => t.remove(), 320);
                    });
                }, 4600);
            }
            document.addEventListener('DOMContentLoaded', () => {
                const activePanel = document.querySelector('.tab-panel.active');
                animateCountUpScope(activePanel);
            });
        })();

        function filterTabelBarang(keyword) {
            bukaTab('barang');
            const q = keyword.toLowerCase();
            document.querySelectorAll('.baris-barang').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        let activeNotifFilter = 'ALL';
        function filterNotifJenis(grp, btn) {
            activeNotifFilter = grp;
            document.querySelectorAll('.notif-filter-btn').forEach(b => {
                b.classList.remove('bg-[#16314A]', 'text-white', 'font-extrabold', 'shadow');
                b.classList.add('bg-white', 'text-[#16314A]', 'font-bold', 'border', 'border-[#9BA8AB]/60');
            });
            if (btn) {
                btn.classList.remove('bg-white', 'text-[#16314A]', 'font-bold', 'border', 'border-[#9BA8AB]/60');
                btn.classList.add('bg-[#16314A]', 'text-white', 'font-extrabold', 'shadow');
            }
            terapkanFilterNotif();
        }
        function cariNotifikasi(keyword) {
            terapkanFilterNotif(keyword);
        }
        function terapkanFilterNotif(keywordOverride) {
            const q = (keywordOverride !== undefined
                ? keywordOverride
                : (document.getElementById('notifSearchInput')?.value || '')
            ).toLowerCase().trim();
            document.querySelectorAll('.notif-item-row').forEach(row => {
                const g = row.getAttribute('data-notif-group') || 'OPS';
                const isAlert = row.getAttribute('data-notif-alert') === '1';
                const matchGroup = activeNotifFilter === 'ALL'
                    || (activeNotifFilter === 'ALERT' && isAlert)
                    || (activeNotifFilter !== 'ALERT' && g === activeNotifFilter);
                const matchText = !q || row.innerText.toLowerCase().includes(q);
                row.style.display = (matchGroup && matchText) ? '' : 'none';
            });
        }

        function bukaSubAnalitik(sub) {
            document.querySelectorAll('.sub-analitik-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.sub-analitik-btn').forEach(b => {
                b.classList.remove('bg-[#16314A]', 'text-white', 'shadow-md');
                b.classList.add('bg-[#E8EFF3]', 'text-[#253745]', 'hover:bg-[#CCD0CF]');
            });
            const panel = document.getElementById('subPanel-' + sub);
            const btn = document.getElementById('subBtn-' + sub);
            if (panel) {
                panel.classList.remove('hidden');
                panel.querySelectorAll('canvas').forEach(cv => {
                    const ch = typeof Chart !== 'undefined' && Chart.getChart ? Chart.getChart(cv) : null;
                    if (ch) ch.resize();
                });
            }
            if (btn) {
                btn.classList.remove('bg-[#E8EFF3]', 'text-[#253745]', 'hover:bg-[#CCD0CF]');
                btn.classList.add('bg-[#16314A]', 'text-white', 'shadow-md');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('pj_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
            bukaTab('{{ $activeTab }}');
            @if(in_array($user->peran, ['owner', 'admin', 'gudang']))
                bukaSubAnalitik('{{ $defaultSubAnalitik }}');
            @endif
            hitungTotalPo();
            hitungTotalKasir();
        });

        function bukaModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function tutupModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.pj-modal').forEach(m => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
            }
        });

        function bukaEditBarang(kode, nama, kategori, satuan, modal, jual, minStok) {
            const form = document.getElementById('formEditBarang');
            if (!form) return;
            form.action = '/barang/' + encodeURIComponent(kode) + '/update';
            document.getElementById('edit_barang_kode_label').innerText = kode;
            document.getElementById('edit_barang_nama').value = nama;
            document.getElementById('edit_barang_kategori').value = kategori;
            document.getElementById('edit_barang_satuan').value = satuan;
            document.getElementById('edit_barang_modal').value = modal;
            document.getElementById('edit_barang_jual').value = jual;
            document.getElementById('edit_barang_min').value = minStok;
            bukaModal('modalEditBarang');
        }

        function bukaEditSupplier(id, nama, alamat, leadTime) {
            const form = document.getElementById('formEditSupplier');
            if (!form) return;
            form.action = '/supplier/' + encodeURIComponent(id) + '/update';
            document.getElementById('edit_sup_nama').value = nama;
            document.getElementById('edit_sup_alamat').value = alamat || '';
            document.getElementById('edit_sup_lead').value = leadTime || 3;
            bukaModal('modalEditSupplier');
        }

        function bukaModalHargaUntuk(kode) {
            const select = document.getElementById('calc_barang');
            if (select) {
                select.value = kode;
                pilihMaterialHarga();
            }
            bukaModal('modalUpdateHarga');
        }

        let hanyaMarginRendah = false;
        function toggleFilterMarginRendah(btn) {
            hanyaMarginRendah = !hanyaMarginRendah;
            document.querySelectorAll('.baris-harga').forEach(row => {
                const isLow = row.getAttribute('data-margin-low') === '1';
                row.style.display = (!hanyaMarginRendah || isLow) ? '' : 'none';
            });
            const lbl = document.getElementById('labelFilterMarginRendah');
            if (lbl) lbl.innerText = hanyaMarginRendah ? 'Menampilkan SKU di bawah target (klik reset)' : 'Klik untuk sorot SKU perlu ditinjau';
            if (btn) btn.classList.toggle('ring-2', hanyaMarginRendah);
            if (btn) btn.classList.toggle('ring-amber-300', hanyaMarginRendah);
        }

        function filterStatusStokBarang(status, btn) {
            const rows = document.querySelectorAll('.baris-barang');
            let shown = 0;
            rows.forEach(row => {
                const st = row.getAttribute('data-stok-status') || '';
                const match = status === 'ALL' || st === status;
                row.style.display = match ? '' : 'none';
                if (match) shown++;
            });

            document.querySelectorAll('.barang-spotlight-btn').forEach(el => el.classList.remove('ring-2', 'ring-[#5F7F9B]', 'ring-white', 'ring-amber-300', 'ring-emerald-300'));
            if (btn) {
                btn.classList.add('ring-2');
                btn.classList.add(status === 'menipis' ? 'ring-amber-300' : (status === 'aman' ? 'ring-emerald-300' : 'ring-white'));
            }

            const badge = document.getElementById('barangFilterBadge');
            const resetBtn = document.getElementById('btnResetFilterBarang');
            if (badge) {
                const labelMap = { 'ALL': 'Semua Material', 'menipis': 'Stok Menipis (Restock)', 'aman': 'Stok Aman' };
                badge.innerText = (labelMap[status] || status) + ' (' + shown + ')';
            }
            if (resetBtn) resetBtn.classList.toggle('hidden', status === 'ALL');

            const sec = document.getElementById('daftarBarangSection');
            if (sec && btn) sec.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function filterStatusPo(status, btn) {
            const rows = document.querySelectorAll('.po-doc-row');
            let shown = 0;
            rows.forEach(row => {
                const st = row.getAttribute('data-po-status') || '';
                const match = status === 'ALL'
                    || (status === 'SIAP' && (st === 'Dipesan' || st === 'Disetujui'))
                    || st === status;
                row.style.display = match ? '' : 'none';
                if (match) shown++;
            });

            document.querySelectorAll('.po-stat-btn').forEach(el => el.classList.remove('ring-2', 'ring-[#5F7F9B]', 'ring-white'));
            if (btn) btn.classList.add('ring-2', 'ring-white');

            const badge = document.getElementById('poFilterBadge');
            const resetBtn = document.getElementById('btnResetFilterPo');
            if (badge) {
                const labelMap = {
                    'ALL': 'Semua Status',
                    'Menunggu Persetujuan': 'Butuh ACC Owner',
                    'SIAP': 'Aktif / Siap Terima',
                    'Selesai': 'Selesai'
                };
                badge.innerText = (labelMap[status] || status) + ' (' + shown + ' PO)';
            }
            if (resetBtn) resetBtn.classList.toggle('hidden', status === 'ALL');

            const targetEl = status === 'Menunggu Persetujuan'
                ? (document.getElementById('antreanAccOwner') || document.getElementById('daftarPoSection'))
                : document.getElementById('daftarPoSection');
            if (targetEl) targetEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function bukaEditPengguna(id, nama, username, peran, statusAktif) {
            const form = document.getElementById('formEditPengguna');
            if (!form) return;
            form.action = '/pengguna/' + encodeURIComponent(id) + '/update';
            document.getElementById('edit_usr_nama').value = nama;
            document.getElementById('edit_usr_username').value = username;
            document.getElementById('edit_usr_peran').value = peran;
            document.getElementById('edit_usr_status').value = String(statusAktif);
            bukaModal('modalEditPengguna');
        }

        let poRowIdx = 1;
        function tambahBarisPo() {
            const container = document.getElementById('poItemsContainer');
            const firstRow = container?.querySelector('.po-item-row');
            if (!container || !firstRow) return;
            const clone = firstRow.cloneNode(true);
            const idx = poRowIdx++;
            clone.querySelectorAll('select, input').forEach(el => {
                if (el.name) el.name = el.name.replace(/items\[\d+\]/, 'items[' + idx + ']');
            });
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-[10px] font-bold text-rose-700 hover:underline';
            removeBtn.innerText = 'Hapus Baris';
            removeBtn.onclick = () => { clone.remove(); hitungTotalPo(); };
            clone.appendChild(removeBtn);
            container.appendChild(clone);
            hitungTotalPo();
        }

        function syncHargaBarisPo(selectEl) {
            const row = selectEl.closest('.po-item-row');
            const input = row ? row.querySelector('.po-harga-input') : null;
            if (!input) return;
            const opt = selectEl.options[selectEl.selectedIndex];
            const modal = parseFloat(opt.getAttribute('data-modal') || '0');
            if (modal > 0) input.value = Math.round(modal);
            hitungTotalPo();
        }

        function hitungTotalPo() {
            const container = document.getElementById('poItemsContainer');
            const totalEl = document.getElementById('poLiveTotalText');
            const badgeEl = document.getElementById('poLiveLimitBadge');
            if (!container || !totalEl) return;
            let total = 0;
            container.querySelectorAll('.po-item-row').forEach(row => {
                const qty = parseFloat(row.querySelector('.po-qty-input')?.value || '0') || 0;
                const harga = parseFloat(row.querySelector('.po-harga-input')?.value || '0') || 0;
                total += qty * harga;
            });
            totalEl.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
            if (badgeEl) {
                if (total > 20000000) {
                    badgeEl.textContent = 'Butuh ACC Owner (> 20 Jt)';
                    badgeEl.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-400 text-[#06141B]';
                } else {
                    badgeEl.textContent = 'Langsung Dipesan';
                    badgeEl.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/25 text-emerald-200 border border-emerald-400/30';
                }
            }
        }

        function muatItemPoPenerimaan() {
            const select = document.getElementById('penerimaan_id_po');
            const container = document.getElementById('penerimaanItemsContainer');
            if (!select || !container) return;
            const poId = select.value;
            const items = poDetailMapData[poId] || [];
            container.innerHTML = '';
            items.forEach((dpItem, idx) => {
                const div = document.createElement('div');
                div.className = 'p-3 rounded-2xl bg-[#E8EFF3]/70 border border-[#9BA8AB]/60 space-y-2';
                div.innerHTML = `
                    <input type="hidden" name="items[${idx}][kode_barang]" value="${dpItem.kode_barang}">
                    <p class="font-bold text-[#06141B]">[${dpItem.kode_barang}] ${dpItem.nama_barang} <span class="text-[#4A5C6A] font-normal">(Pesan: ${dpItem.jumlah_pesan} ${String(dpItem.satuan).toUpperCase()})</span></p>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-[10px] font-bold text-[#4A5C6A] block">Qty Diterima</label>
                            <input type="number" name="items[${idx}][jumlah_diterima]" min="1" value="${dpItem.jumlah_pesan}" required class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-[#4A5C6A] block">Kondisi Barang</label>
                            <input type="text" name="items[${idx}][kondisi_barang]" value="Baik" class="w-full border border-[#9BA8AB] bg-white rounded-xl px-2.5 py-1.5">
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        let kasirRowIdx = 1;
        function tambahBarisKasir() {
            const container = document.getElementById('kasirItemsContainer');
            const firstRow = container?.querySelector('.kasir-item-row');
            if (!container || !firstRow) return;
            const clone = firstRow.cloneNode(true);
            const idx = kasirRowIdx++;
            clone.querySelectorAll('select, input').forEach(el => {
                if (el.name) el.name = el.name.replace(/items\[\d+\]/, 'items[' + idx + ']');
            });
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'col-span-12 text-right text-[10px] font-bold text-rose-700 hover:underline';
            removeBtn.innerText = 'Hapus Item';
            removeBtn.onclick = () => { clone.remove(); hitungTotalKasir(); };
            clone.appendChild(removeBtn);
            container.appendChild(clone);
            hitungTotalKasir();
        }

        function hitungTotalKasir() {
            const container = document.getElementById('kasirItemsContainer');
            const totalEl = document.getElementById('kasirLiveTotalText');
            const badgeEl = document.getElementById('kasirLiveLimitBadge');
            if (!container || !totalEl) return;
            let total = 0;
            container.querySelectorAll('.kasir-item-row').forEach(row => {
                const sel = row.querySelector('.kasir-barang-select');
                const opt = sel ? sel.options[sel.selectedIndex] : null;
                const harga = parseFloat(opt?.getAttribute('data-jual') || '0') || 0;
                const qty = parseFloat(row.querySelector('.kasir-qty-input')?.value || '0') || 0;
                total += qty * harga;
            });
            totalEl.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
            const isAdmin = @json($user->peran === 'admin');
            if (badgeEl) {
                if (isAdmin && total > 20000000) {
                    badgeEl.textContent = 'Melebihi Batas Admin (> 20 Jt)';
                    badgeEl.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500 text-white';
                } else {
                    badgeEl.textContent = 'Siap Diproses';
                    badgeEl.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/25 text-emerald-200 border border-emerald-400/30';
                }
            }
        }

        let koreksiRowIdx = 1;
        function tambahBarisKoreksi() {
            const container = document.getElementById('koreksiItemsContainer');
            const firstRow = container?.querySelector('.koreksi-item-row');
            if (!container || !firstRow) return;
            const clone = firstRow.cloneNode(true);
            const idx = koreksiRowIdx++;
            clone.querySelectorAll('select, input').forEach(el => {
                if (el.name) el.name = el.name.replace(/items\[\d+\]/, 'items[' + idx + ']');
            });
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-[10px] font-bold text-rose-700 hover:underline';
            removeBtn.innerText = 'Hapus Baris';
            removeBtn.onclick = () => clone.remove();
            clone.appendChild(removeBtn);
            container.appendChild(clone);
        }

        function pilihMaterialHarga() {
            const select = document.getElementById('calc_barang');
            if (!select) return;
            const opt = select.options[select.selectedIndex];
            const modal = parseFloat(opt.getAttribute('data-modal') || '0');
            const beliEl = document.getElementById('calc_beli');
            const angkutEl = document.getElementById('calc_angkut');
            if (beliEl) beliEl.value = Math.round(modal);
            if (angkutEl) angkutEl.value = 0;
            hitungRekomendasiHarga();
        }

        function hitungRekomendasiHarga() {
            const select = document.getElementById('calc_barang');
            if (!select) return;
            const marginInput = document.getElementById('calc_margin');
            const opt = select.options[select.selectedIndex];
            const margin = parseFloat(marginInput ? marginInput.value : (opt.getAttribute('data-margin') || '15'));
            const beli = parseFloat(document.getElementById('calc_beli').value || '0');
            const angkut = parseFloat(document.getElementById('calc_angkut').value || '0');

            const modalBaru = beli + angkut;
            const rekomJual = Math.ceil((modalBaru * (1 + (margin / 100))) / 500) * 500;

            document.getElementById('label_modal_baru').innerText = 'Rp ' + modalBaru.toLocaleString('id-ID');
            document.getElementById('label_rekom_jual').innerText = 'Rp ' + rekomJual.toLocaleString('id-ID');
            document.getElementById('calc_jual').value = rekomJual;
        }

        @if(in_array($user->peran, ['owner', 'admin']))
        const ctxHarga = document.getElementById('chartHarga');
        if (ctxHarga) {
            const gCtx = ctxHarga.getContext('2d');
            const gradModal = gCtx.createLinearGradient(0, 0, 0, 240);
            gradModal.addColorStop(0, 'rgba(22, 49, 74, 0.45)');
            gradModal.addColorStop(1, 'rgba(22, 49, 74, 0.0)');

            const gradJual = gCtx.createLinearGradient(0, 0, 0, 240);
            gradJual.addColorStop(0, 'rgba(95, 127, 155, 0.45)');
            gradJual.addColorStop(1, 'rgba(95, 127, 155, 0.0)');

            new Chart(ctxHarga, {
                type: 'line',
                data: {
                    labels: @json($chartHargaLabels),
                    datasets: [
                        {
                            label: 'Harga Pokok Pembelian (HPP)',
                            data: @json($chartHargaModal),
                            borderColor: '#16314A',
                            backgroundColor: gradModal,
                            fill: true,
                            borderWidth: 3,
                            tension: 0.42,
                            pointBackgroundColor: '#06141B',
                            pointRadius: 4
                        },
                        {
                            label: 'Harga Jual Retail',
                            data: @json($chartHargaJual),
                            borderColor: '#5F7F9B',
                            backgroundColor: gradJual,
                            fill: true,
                            borderWidth: 3,
                            tension: 0.42,
                            pointBackgroundColor: '#2E4F6B',
                            pointRadius: 4
                        },
                        {
                            label: 'Proyeksi HPP Berikutnya',
                            data: @json($chartHargaModalPrediksi),
                            borderColor: '#d97706',
                            borderDash: [6, 6],
                            borderWidth: 2.5,
                            tension: 0.42,
                            pointBackgroundColor: '#d97706',
                            pointRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } } }
                    }
                }
            });
        }

        const ctxStok = document.getElementById('chartStok');
        if (ctxStok) {
            const sCtx = ctxStok.getContext('2d');
            const gradStok = sCtx.createLinearGradient(0, 0, 0, 180);
            gradStok.addColorStop(0, 'rgba(46, 79, 107, 0.42)');
            gradStok.addColorStop(1, 'rgba(46, 79, 107, 0.02)');

            new Chart(ctxStok, {
                type: 'line',
                data: {
                    labels: @json($chartStokLabels),
                    datasets: [
                        {
                            label: 'Proyeksi Saldo Stok',
                            data: @json($chartStokProyeksi),
                            borderColor: '#2E4F6B',
                            backgroundColor: gradStok,
                            fill: true,
                            borderWidth: 3,
                            tension: 0.38,
                            pointRadius: 4
                        },
                        {
                            label: 'Ambang Minimum (ROP)',
                            data: @json($chartBatasMinimum),
                            borderColor: '#d97706',
                            borderDash: [5, 5],
                            borderWidth: 2,
                            pointRadius: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                    },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        @endif

        @if(in_array($user->peran, ['owner', 'admin', 'gudang']))
        const ctxKritis = document.getElementById('chartKritis');
        if (ctxKritis) {
            new Chart(ctxKritis, {
                type: 'bar',
                data: {
                    labels: @json($chartKritisLabels),
                    datasets: [
                        { label: 'Stok Tersedia', data: @json($chartKritisStok), backgroundColor: '#d97706', borderRadius: 6 },
                        { label: 'Batas Minimum', data: @json($chartKritisMin), backgroundColor: '#16314A', borderRadius: 6 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const ctxMutasi = document.getElementById('chartMutasi');
        if (ctxMutasi) {
            new Chart(ctxMutasi, {
                type: 'bar',
                data: {
                    labels: @json($chartMutasiLabels),
                    datasets: [
                        { label: 'Jumlah Transaksi', data: @json($chartMutasiCounts), backgroundColor: ['#16314A', '#2E4F6B', '#d97706'], borderRadius: 8 },
                        { label: 'Total Unit Mutasi', data: @json($chartMutasiVolume), backgroundColor: ['#5F7F9B', '#9BA8AB', '#f59e0b'], borderRadius: 8 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const ctxMoving = document.getElementById('chartMoving');
        if (ctxMoving) {
            new Chart(ctxMoving, {
                type: 'doughnut',
                data: {
                    labels: @json($chartMovingLabels),
                    datasets: [{
                        data: @json($chartMovingCounts),
                        backgroundColor: ['#16314A', '#5F7F9B', '#d97706'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }
                }
            });
        }
        @endif

        @if(in_array($user->peran, ['owner', 'gudang', 'admin']))
        function bukaModalKoreksi() {
            const modal = document.getElementById('modalKoreksiOpname');
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function tutupModalKoreksi() {
            const modal = document.getElementById('modalKoreksiOpname');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupModalKoreksi();
        });
        @endif

        @if($user->peran === 'kasir')
        const ctxKasir = document.getElementById('chartKasir');
        if (ctxKasir) {
            new Chart(ctxKasir, {
                type: 'bar',
                data: {
                    labels: @json($chartKasirLabels),
                    datasets: [
                        { label: 'Unit Terjual', data: @json($chartKasirQty), backgroundColor: '#16314A', borderRadius: 8 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        @endif
    </script>
@endif

    <!-- MODAL KONFIRMASI HAPUS KUSTOM (MENGGANTIKAN CONFIRM BAWAAN BROWSER) -->
    <div id="modalKonfirmasiHapus" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/70 backdrop-blur-sm"
         onclick="if(event.target === this) tutupModal('modalKonfirmasiHapus')">
        <div class="w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
            <div class="px-5 py-4 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #7F1D1D 0%, #991B1B 100%);">
                <h3 class="text-sm font-extrabold">Konfirmasi Penghapusan Data</h3>
                <button type="button" onclick="tutupModal('modalKonfirmasiHapus')" class="pj-no-scale w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
            </div>
            <div class="p-5 space-y-4 text-xs">
                <p id="hapusConfirmText" class="text-[#253745] leading-relaxed font-medium">Yakin ingin menghapus data ini?</p>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModal('modalKonfirmasiHapus')" class="px-4 py-2 rounded-xl bg-[#E8EFF3] hover:bg-[#CCD0CF] text-[#16314A] font-bold transition">Batal</button>
                    <button type="button" id="btnKonfirmasiHapusYa" class="px-4 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white font-bold shadow transition">Ya, Hapus Data</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PRATINJAU & CETAK DOKUMEN (PO / NOTA / OPNAME) -->
    <div id="modalCetakDokumen" class="pj-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#06141B]/75 backdrop-blur-sm"
         onclick="if(event.target === this) tutupModal('modalCetakDokumen')">
        <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-[#9BA8AB]/60 overflow-hidden">
            <div class="px-5 py-3.5 flex items-center justify-between text-white" style="background: linear-gradient(135deg, #06141B 0%, #16314A 100%);">
                <h3 id="cetakModalTitle" class="text-sm font-extrabold">Pratinjau Cetak Dokumen</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="px-3.5 py-1.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#06141B] text-xs font-extrabold shadow transition">
                        Cetak / Simpan PDF
                    </button>
                    <button type="button" onclick="tutupModal('modalCetakDokumen')" class="pj-no-scale w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold">&times;</button>
                </div>
            </div>
            <div id="pjPrintSheet" class="p-6 max-h-[75vh] overflow-y-auto text-xs text-[#06141B] bg-white">
                <!-- Diisi dinamis saat klik tombol Cetak -->
            </div>
        </div>
    </div>

<script>
    let pendingDeleteForm = null;
    function konfirmasiHapusForm(e, formEl, pesan) {
        if (formEl.dataset.confirmed === '1') return true;
        e.preventDefault();
        pendingDeleteForm = formEl;
        const msgEl = document.getElementById('hapusConfirmText');
        if (msgEl) msgEl.textContent = pesan || 'Apakah Anda yakin ingin menghapus data ini?';
        bukaModal('modalKonfirmasiHapus');
        return false;
    }
    document.getElementById('btnKonfirmasiHapusYa')?.addEventListener('click', () => {
        if (!pendingDeleteForm) return;
        pendingDeleteForm.dataset.confirmed = '1';
        tutupModal('modalKonfirmasiHapus');
        pendingDeleteForm.submit();
    });

    function togglePasswordById(inputId, openId, closedId, btn) {
        const inp = document.getElementById(inputId);
        const eyeOpen = document.getElementById(openId);
        const eyeClosed = document.getElementById(closedId);
        if (!inp || !eyeOpen || !eyeClosed) return;
        const showPlain = inp.type === 'password';
        inp.type = showPlain ? 'text' : 'password';
        eyeOpen.style.display = showPlain ? 'block' : 'none';
        eyeClosed.style.display = showPlain ? 'none' : 'block';
        eyeOpen.classList.toggle('hidden', !showPlain);
        eyeClosed.classList.toggle('hidden', showPlain);
        if (btn) btn.title = showPlain ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
    }

    function filterPoSearch(q) {
        const kw = (q || '').toLowerCase().trim();
        document.querySelectorAll('.po-doc-row').forEach(r => {
            r.style.display = (!kw || r.innerText.toLowerCase().includes(kw)) ? '' : 'none';
        });
    }
    function filterGudangSearch(q) {
        const kw = (q || '').toLowerCase().trim();
        document.querySelectorAll('.gudang-tr-row').forEach(r => {
            r.style.display = (!kw || r.innerText.toLowerCase().includes(kw)) ? '' : 'none';
        });
    }
    function filterKasirSearch(q) {
        const kw = (q || '').toLowerCase().trim();
        document.querySelectorAll('.kasir-nota-row').forEach(r => {
            r.style.display = (!kw || r.innerText.toLowerCase().includes(kw)) ? '' : 'none';
        });
    }
    function filterOpnameSearch(q) {
        const kw = (q || '').toLowerCase().trim();
        document.querySelectorAll('.opname-koreksi-row').forEach(r => {
            r.style.display = (!kw || r.innerText.toLowerCase().includes(kw)) ? '' : 'none';
        });
    }

    function fmtRpPrint(val) {
        return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
    }
    function escHtmlPrint(s) {
        return String(s ?? '-').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function cetakDokumenPo(nomorPo, tanggal, pembuat, supplier, status, totalPo, items) {
        document.getElementById('cetakModalTitle').textContent = 'Cetak Purchase Order — ' + nomorPo;
        const rowsHtml = (items || []).map((it, idx) => `
            <tr style="border-bottom: 1px solid #CBD5E1;">
                <td style="padding: 8px 6px;">${idx + 1}</td>
                <td style="padding: 8px 6px;"><strong>${escHtmlPrint(it.nama_barang)}</strong><br><span style="color:#475569;font-size:10px;">SKU ${escHtmlPrint(it.kode_barang)}</span></td>
                <td style="padding: 8px 6px; text-align:center;">${it.jumlah_pesan} ${escHtmlPrint(String(it.satuan || '').toUpperCase())}</td>
                <td style="padding: 8px 6px; text-align:right;">${fmtRpPrint(it.harga_beli_satuan)}</td>
                <td style="padding: 8px 6px; text-align:right;"><strong>${fmtRpPrint((it.jumlah_pesan || 0) * (it.harga_beli_satuan || 0))}</strong></td>
            </tr>
        `).join('');
        document.getElementById('pjPrintSheet').innerHTML = `
            <div style="border-bottom: 2px solid #06141B; padding-bottom: 12px; margin-bottom: 14px; display:flex; justify-content:space-between; align-items:flex-end;">
                <div>
                    <h2 style="font-size: 18px; font-weight: 800; color: #06141B; margin:0;">TOKO BANGUNAN PACIFIC JAYA</h2>
                    <p style="font-size: 11px; color: #475569; margin: 2px 0 0;">Material Konstruksi &amp; Alat Listrik • Dokumen Pengadaan Resmi</p>
                </div>
                <div style="text-align:right;">
                    <strong style="font-size: 14px; color:#16314A;">PURCHASE ORDER</strong>
                    <div style="font-family: monospace; font-size: 12px;">${escHtmlPrint(nomorPo)}</div>
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; font-size:11px;">
                <div><strong>Supplier:</strong> ${escHtmlPrint(supplier)}<br><strong>Status PO:</strong> ${escHtmlPrint(status)}</div>
                <div style="text-align:right;"><strong>Tanggal:</strong> ${escHtmlPrint(tanggal)}<br><strong>Dibuat Oleh:</strong> ${escHtmlPrint(pembuat)}</div>
            </div>
            <table style="width:100%; border-collapse:collapse; font-size:11px; margin-bottom:14px;">
                <thead>
                    <tr style="background:#16314A; color:#FFFFFF;">
                        <th style="padding:8px 6px; text-align:left;">No</th>
                        <th style="padding:8px 6px; text-align:left;">Material</th>
                        <th style="padding:8px 6px; text-align:center;">Qty</th>
                        <th style="padding:8px 6px; text-align:right;">Harga Satuan</th>
                        <th style="padding:8px 6px; text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>${rowsHtml || '<tr><td colspan="5" style="padding:10px;text-align:center;">Tidak ada rincian item</td></tr>'}</tbody>
            </table>
            <div style="text-align:right; font-size:14px; font-weight:800; padding-top:8px; border-top:2px solid #06141B;">
                Total Nilai PO: ${fmtRpPrint(totalPo)}
            </div>
        `;
        bukaModal('modalCetakDokumen');
    }

    function cetakStrukNota(nomorNota, tanggal, pelanggan, metode, alamat, totalNota, items) {
        document.getElementById('cetakModalTitle').textContent = 'Cetak Nota Penjualan — ' + nomorNota;
        const itemRows = (items || []).map((it) => `
            <tr style="border-bottom: 1px dashed #CBD5E1;">
                <td style="padding:7px 0;">
                    <strong>${escHtmlPrint(it.nama_barang)}</strong>
                    <div style="font-size:10px; color:#475569;">${it.jumlah_jual} ${escHtmlPrint(String(it.satuan || '').toUpperCase())} &times; ${fmtRpPrint(it.harga_jual_satuan)}</div>
                </td>
                <td style="padding:7px 0; text-align:right; white-space:nowrap;"><strong>${fmtRpPrint(it.subtotal)}</strong></td>
            </tr>
        `).join('');
        document.getElementById('pjPrintSheet').innerHTML = `
            <div style="max-width: 440px; margin: 0 auto; border: 1px dashed #64748B; padding: 18px; border-radius: 10px;">
                <div style="text-align:center; border-bottom: 1px dashed #64748B; padding-bottom: 10px; margin-bottom: 12px;">
                    <h2 style="font-size: 16px; font-weight: 800; margin:0;">TOKO BANGUNAN PACIFIC JAYA</h2>
                    <p style="font-size: 10px; color: #475569; margin: 2px 0 0;">Material Konstruksi &amp; Alat Listrik</p>
                </div>
                <div style="font-size:11px; line-height:1.6; margin-bottom: 10px;">
                    <div><strong>No. Nota:</strong> <span style="font-family:monospace;">${escHtmlPrint(nomorNota)}</span></div>
                    <div><strong>Waktu:</strong> ${escHtmlPrint(tanggal)}</div>
                    <div><strong>Pelanggan:</strong> ${escHtmlPrint(pelanggan)}</div>
                    <div><strong>Metode:</strong> ${escHtmlPrint(metode)}</div>
                    ${alamat && alamat !== '-' ? `<div><strong>Alamat Kirim:</strong> ${escHtmlPrint(alamat)}</div>` : ''}
                </div>
                <table style="width:100%; border-collapse:collapse; font-size:11px; border-top: 1px dashed #64748B; border-bottom: 1px dashed #64748B; margin-bottom:10px;">
                    <tbody>${itemRows}</tbody>
                </table>
                <div style="display:flex; justify-content:space-between; font-size:14px; font-weight:800;">
                    <span>TOTAL NOTA</span>
                    <span>${fmtRpPrint(totalNota)}</span>
                </div>
                <p style="text-align:center; font-size:10px; color:#64748B; margin-top:12px;">Terima kasih telah berbelanja di Pacific Jaya.</p>
            </div>
        `;
        bukaModal('modalCetakDokumen');
    }

    function cetakBeritaAcaraOpname(nomor, tanggal, barang, sistem, fisik, selisih, satuan, alasan, petugas) {
        document.getElementById('cetakModalTitle').textContent = 'Berita Acara Koreksi Stok — ' + nomor;
        const selFmt = selisih > 0 ? '+' + selisih : String(selisih);
        document.getElementById('pjPrintSheet').innerHTML = `
            <div style="border-bottom: 2px solid #06141B; padding-bottom: 10px; margin-bottom: 14px; display:flex; justify-content:space-between;">
                <div>
                    <h2 style="font-size: 17px; font-weight: 800; margin:0;">TOKO BANGUNAN PACIFIC JAYA</h2>
                    <p style="font-size: 11px; color: #475569; margin: 2px 0 0;">Berita Acara Koreksi Stok</p>
                </div>
                <div style="text-align:right; font-family:monospace; font-size:12px;"><strong>${escHtmlPrint(nomor)}</strong><br>${escHtmlPrint(tanggal)}</div>
            </div>
            <table style="width:100%; border-collapse:collapse; font-size:12px; margin-bottom:14px;">
                <tr style="background:#16314A; color:#FFF;">
                    <th style="padding:8px; text-align:left;">Material</th>
                    <th style="padding:8px; text-align:center;">Stok Sistem</th>
                    <th style="padding:8px; text-align:center;">Stok Fisik</th>
                    <th style="padding:8px; text-align:center;">Selisih</th>
                </tr>
                <tr style="border-bottom:1px solid #CBD5E1;">
                    <td style="padding:10px 8px;"><strong>${escHtmlPrint(barang)}</strong></td>
                    <td style="padding:10px 8px; text-align:center;">${sistem} ${escHtmlPrint(String(satuan).toUpperCase())}</td>
                    <td style="padding:10px 8px; text-align:center;">${fisik} ${escHtmlPrint(String(satuan).toUpperCase())}</td>
                    <td style="padding:10px 8px; text-align:center;"><strong>${selFmt} ${escHtmlPrint(String(satuan).toUpperCase())}</strong></td>
                </tr>
            </table>
            <p style="font-size:11px; margin-bottom:18px;"><strong>Alasan Koreksi:</strong> ${escHtmlPrint(alasan)}</p>
            <div style="display:flex; justify-content:space-between; font-size:11px; margin-top:24px;">
                <div>Petugas Pemeriksa:<br><br><br><strong>${escHtmlPrint(petugas)}</strong></div>
                <div style="text-align:right;">Mengetahui Pimpinan:<br><br><br><strong>Owner Pacific Jaya</strong></div>
            </div>
        `;
        bukaModal('modalCetakDokumen');
    }

    // Efek Sentuhan Ripple Hidup Global pada Semua Tombol, Link, Kartu Akun, & Navigasi
    document.addEventListener('pointerdown', function (e) {
        const target = e.target.closest('button, a, .pj-touch');
        if (!target || target.disabled) return;

        const rect = target.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) return;

        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - (size / 2);
        const y = e.clientY - rect.top - (size / 2);

        const ripple = document.createElement('span');
        const isLightSurface = target.classList.contains('bg-white')
            || target.classList.contains('bg-white/85')
            || target.classList.contains('bg-[#E8EFF3]')
            || target.classList.contains('pj-account-pill');

        ripple.className = 'pj-ripple-wave' + (isLightSurface ? ' dark' : '');
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';

        target.appendChild(ripple);
        const cleanup = () => ripple.remove();
        ripple.addEventListener('animationend', cleanup, { once: true });
        setTimeout(cleanup, 700);
    }, { passive: true });
</script>

</body>
</html>

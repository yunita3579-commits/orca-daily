<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.classList.add('js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Promo Spesial &amp; Ulasan Pembeli &mdash; Orca Daily</title>
    <meta name="description" content="Klaim voucher promo diskon belanja terbaru dan lihat ulasan asli pembeli produk unggulan di Orca Daily.">
    <meta name="theme-color" content="#0c6b58">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* Custom Enhancements for Promo & Review Page */
        .promo-hero {
            background: linear-gradient(135deg, #084a3d 0%, #0c6b58 60%, #17836d 100%);
            color: #ffffff;
            padding: 56px 0 60px;
            border-radius: 0 0 32px 32px;
            position: relative;
            overflow: hidden;
        }
        .promo-hero::after {
            content: "";
            position: absolute;
            right: -60px;
            bottom: -60px;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            pointer-events: none;
        }
        .promo-hero__title {
            color: #ffffff;
            font-size: clamp(2rem, 4vw, 2.8rem);
            margin-bottom: 12px;
        }
        .promo-hero__lead {
            color: #d1ece4;
            max-width: 620px;
            font-size: 1.05rem;
            margin-bottom: 0;
        }

        /* Voucher Card Tickets */
        .voucher-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-top: -30px;
            position: relative;
            z-index: 5;
        }
        .voucher-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e1ebe6;
            box-shadow: 0 10px 30px rgba(16, 33, 29, 0.07);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease);
        }
        .voucher-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(12, 107, 88, 0.12);
        }
        .voucher-top {
            padding: 24px 24px 20px;
            background: #ffffff;
            position: relative;
        }
        .voucher-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 12px;
        }
        .voucher-badge--discount {
            background: #fdeee7;
            color: #f26430;
        }
        .voucher-badge--shipping {
            background: #e7f3ef;
            color: #0c6b58;
        }
        .voucher-badge--new {
            background: #eaf1fb;
            color: #2f7de1;
        }
        .voucher-amount {
            font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif);
            font-size: 1.85rem;
            font-weight: 800;
            color: #16211d;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .voucher-desc {
            color: #5d7169;
            font-size: 0.92rem;
            margin: 0;
        }

        /* Ticket Notch & Divider */
        .voucher-divider {
            position: relative;
            height: 20px;
            background: transparent;
            display: flex;
            align-items: center;
        }
        .voucher-divider::before {
            content: "";
            position: absolute;
            left: -10px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #f4f8f6;
            box-shadow: inset -2px 0 3px rgba(0,0,0,0.04);
        }
        .voucher-divider::after {
            content: "";
            position: absolute;
            right: -10px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #f4f8f6;
            box-shadow: inset 2px 0 3px rgba(0,0,0,0.04);
        }
        .voucher-divider span {
            width: 100%;
            border-top: 2px dashed #dce5e1;
            margin: 0 16px;
        }

        .voucher-bottom {
            padding: 18px 24px 22px;
            background: #fafcfb;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .voucher-code-wrap {
            display: flex;
            flex-direction: column;
        }
        .voucher-code-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #7b8e87;
            letter-spacing: 0.05em;
        }
        .voucher-code {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 800;
            font-size: 1.15rem;
            color: #0c6b58;
            letter-spacing: 0.05em;
        }
        .btn-copy {
            background: #0c6b58;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-copy:hover {
            background: #084a3d;
            transform: scale(1.03);
            color: #ffffff;
        }
        .btn-copy.copied {
            background: #198754;
        }

        /* Review Section Styling */
        .review-wrapper {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e5eae8;
            padding: 36px;
            box-shadow: 0 6px 24px rgba(16, 33, 29, 0.04);
        }
        .review-form-card {
            background: #f8faf9;
            border-radius: 20px;
            border: 1px solid #e1ebe6;
            padding: 30px;
        }
        .star-rating-select {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 8px;
            font-size: 2rem;
        }
        .star-rating-select input {
            display: none;
        }
        .star-rating-select label {
            color: #d1ded8;
            cursor: pointer;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        .star-rating-select label:hover,
        .star-rating-select label:hover ~ label,
        .star-rating-select input:checked ~ label {
            color: #f5a623;
            transform: scale(1.1);
        }
        .rating-feedback-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #0c6b58;
            min-height: 24px;
        }
        .rev-card {
            background: #ffffff;
            border-bottom: 1px solid #edf2f0;
            padding: 24px 0;
        }
        .rev-card:last-child {
            border-bottom: none;
        }
        .rev-product-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f4f8f6;
            border: 1px solid #e2ebe6;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            color: #475a53;
            margin-bottom: 12px;
        }
        .toast-copy {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            background: #0c6b58;
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .toast-copy.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body style="background-color: #f4f8f6;">

    <a class="skip-link" href="#main">Lewati ke konten</a>

    <!-- Top Announcement Bar -->
    <div class="announce" role="region" aria-label="Pengumuman Toko">
        <div class="container announce__inner">
            <p class="announce__msg">
                <span aria-hidden="true">✦</span> Promo Spesial: Gunakan kode <strong>ORCAHEMAT30</strong> untuk diskon s.d 30%!
            </p>
            <div class="announce__links">
                <a href="{{ url('/') }}"><i class="bi bi-shop me-1"></i> Beranda Toko</a>
                <a href="{{ url('/ulasan-promo') }}" class="fw-bold text-white"><i class="bi bi-tag-fill me-1"></i> Voucher &amp; Ulasan</a>
                <a href="{{ url('/admin/promo-ulasan') }}" class="badge bg-warning text-dark text-decoration-none px-2 py-1"><i class="bi bi-shield-lock me-1"></i> Panel Admin</a>
                <span class="announce__cc" aria-label="Mata Uang">IDR Rp</span>
            </div>
        </div>
    </div>

    <!-- Header / Navbar -->
    <header class="site-header" id="site-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg emp-nav" aria-label="Navigasi Utama">
                <a class="navbar-brand emp-brand" href="{{ url('/') }}" aria-label="Orca Daily Beranda">
                    <span class="emp-brand__mark" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="emp-brand__name">Orca Daily</span>
                </a>

                <!-- Pencarian -->
                <form class="emp-search" role="search" aria-label="Cari produk" onsubmit="event.preventDefault();">
                    <label for="q" class="visually-hidden">Cari produk</label>
                    <input id="q" type="search" class="emp-search__input" placeholder="Cari ulasan, produk, promo hemat…" autocomplete="off">
                    <button type="submit" class="emp-search__btn" aria-label="Cari">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </form>

                <div class="emp-nav__actions">
                    <a href="{{ url('/admin/promo-ulasan') }}" class="btn-line d-none d-md-inline-flex align-items-center" style="font-size: 0.85rem; padding: 8px 16px;">
                        <i class="bi bi-gear-fill me-1 text-success"></i> Kelola di Admin
                    </a>
                    <a href="{{ url('/') }}" class="emp-iconlink" aria-label="Akun">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <span class="visually-hidden">Akun</span>
                    </a>
                    <button type="button" class="emp-cartpill" data-cart-open aria-label="Buka keranjang">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16l-1.4 8.1a2 2 0 0 1-2 1.7H7.4a2 2 0 0 1-2-1.7L4 6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.4" fill="currentColor"/><circle cx="17" cy="20" r="1.4" fill="currentColor"/></svg>
                        <span class="emp-cartpill__label">Keranjang</span>
                        <span class="emp-cartpill__count" data-cart-count>0</span>
                    </button>
                    <button class="emp-burger" type="button" aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu" data-menu-toggle>
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Categories & Navigation Bar -->
        <div class="emp-catbar">
            <div class="container">
                <ul class="emp-catbar__list" aria-label="Kategori toko">
                    <li><a href="{{ url('/') }}#categories"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> Semua Kategori</a></li>
                    <li><a href="{{ url('/') }}#products">Elektronik</a></li>
                    <li><a href="{{ url('/') }}#products">Fashion &amp; Aksesoris</a></li>
                    <li><a href="{{ url('/') }}#products">Rumah &amp; Dapur</a></li>
                    <li><a href="{{ url('/') }}#deals">Promo Kilat</a></li>
                    <li><a href="{{ url('/ulasan-promo') }}" class="is-current emp-catbar__deal" style="background: var(--brand-050); color: var(--brand-700); font-weight: 700;"><i class="bi bi-tag-fill me-1"></i> Kupon &amp; Ulasan Pembeli</a></li>
                    <li><a href="{{ url('/admin/promo-ulasan') }}" style="color: var(--accent); font-weight: 700;"><i class="bi bi-shield-lock me-1"></i> Panel Admin</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="emp-mobile" id="mobileMenu" hidden>
        <form class="emp-search emp-search--mobile" role="search" aria-label="Cari produk">
            <label for="qm" class="visually-hidden">Cari produk</label>
            <input id="qm" type="search" class="emp-search__input" placeholder="Cari ulasan & voucher…" autocomplete="off">
            <button type="submit" class="emp-search__btn" aria-label="Cari">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </form>
        <nav aria-label="Navigasi Mobile">
            <ul class="emp-mobile__list">
                <li><a href="{{ url('/') }}">Beranda Toko</a></li>
                <li><a href="{{ url('/ulasan-promo') }}" class="fw-bold text-success"><i class="bi bi-tag-fill me-1"></i> Kupon Promo &amp; Ulasan</a></li>
                <li><a href="{{ url('/admin/promo-ulasan') }}" class="fw-bold text-danger"><i class="bi bi-shield-lock me-1"></i> Halaman Panel Admin</a></li>
                <li><a href="{{ url('/') }}#products">Semua Produk</a></li>
                <li><a href="{{ url('/') }}#deals">Hari Promo Spesial</a></li>
            </ul>
        </nav>
        <div class="emp-mobile__foot">
            <a href="{{ url('/admin/promo-ulasan') }}" class="btn-line"><i class="bi bi-gear-fill me-1"></i> Panel Admin</a>
            <a href="{{ url('/') }}" class="btn-line">Toko Utama</a>
        </div>
    </div>

    <main id="main">

        <!-- ========================================== -->
        <!-- HERO BANNER PROMO                          -->
        <!-- ========================================== -->
        <section class="promo-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255,255,255,0.15); font-size: 0.85rem; font-weight: 700;">
                            <i class="bi bi-stars text-warning"></i> Penawaran Eksklusif Terbatas
                        </div>
                        <h1 class="promo-hero__title">
                            Klaim Kupon Diskon &amp; Ulasan Terpercaya
                        </h1>
                        <p class="promo-hero__lead">
                            Salin kode voucher aktif di bawah untuk potongan belanja instan. Baca juga ribuan ulasan kepuasan dari pembeli terverifikasi kami!
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <a href="#tulis-ulasan" class="btn btn-light rounded-pill px-4 py-3 fw-bold text-success shadow">
                            <i class="bi bi-pencil-square me-2"></i> Tulis Ulasan Anda
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- BAGIAN 1: DAFTAR VOUCHER PROMO AKTIF       -->
        <!-- ========================================== -->
        <section class="container py-2" id="daftar-voucher">
            <div class="voucher-grid">

                <!-- Voucher 1 -->
                <div class="voucher-card">
                    <div class="voucher-top">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="voucher-badge voucher-badge--discount">
                                <i class="bi bi-fire"></i> Terpopuler
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                <i class="bi bi-check-circle-fill me-1"></i> Aktif
                            </span>
                        </div>
                        <div class="voucher-amount">Diskon 30% OFF</div>
                        <p class="voucher-desc">
                            Maksimal potongan Rp 50.000 dengan minimal belanja Rp 150.000 untuk semua kategori produk.
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3 text-muted small">
                            <i class="bi bi-clock-history text-danger"></i>
                            <span>Berlaku s/d: <strong>30 November 2026</strong></span>
                        </div>
                    </div>

                    <div class="voucher-divider">
                        <span></span>
                    </div>

                    <div class="voucher-bottom">
                        <div class="voucher-code-wrap">
                            <span class="voucher-code-label">Kode Voucher</span>
                            <span class="voucher-code" id="code-v1">ORCAHEMAT30</span>
                        </div>
                        <button type="button" class="btn-copy" onclick="salinKode('ORCAHEMAT30', this)" aria-label="Salin kode ORCAHEMAT30">
                            <i class="bi bi-clipboard"></i>
                            <span>Salin Kode</span>
                        </button>
                    </div>
                </div>

                <!-- Voucher 2 -->
                <div class="voucher-card">
                    <div class="voucher-top">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="voucher-badge voucher-badge--shipping">
                                <i class="bi bi-truck"></i> Ongkir Hemat
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                <i class="bi bi-check-circle-fill me-1"></i> Aktif
                            </span>
                        </div>
                        <div class="voucher-amount">Gratis Ongkir Rp 20.000</div>
                        <p class="voucher-desc">
                            Bebas ongkir pengiriman reguler &amp; instan dengan minimum pembelian cukup Rp 50.000.
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3 text-muted small">
                            <i class="bi bi-clock-history text-danger"></i>
                            <span>Berlaku s/d: <strong>25 November 2026</strong></span>
                        </div>
                    </div>

                    <div class="voucher-divider">
                        <span></span>
                    </div>

                    <div class="voucher-bottom">
                        <div class="voucher-code-wrap">
                            <span class="voucher-code-label">Kode Voucher</span>
                            <span class="voucher-code" id="code-v2">FREESHIP50</span>
                        </div>
                        <button type="button" class="btn-copy" onclick="salinKode('FREESHIP50', this)" aria-label="Salin kode FREESHIP50">
                            <i class="bi bi-clipboard"></i>
                            <span>Salin Kode</span>
                        </button>
                    </div>
                </div>

                <!-- Voucher 3 -->
                <div class="voucher-card">
                    <div class="voucher-top">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="voucher-badge voucher-badge--new">
                                <i class="bi bi-gift-fill"></i> Pengguna Baru
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                <i class="bi bi-check-circle-fill me-1"></i> Aktif
                            </span>
                        </div>
                        <div class="voucher-amount">Potongan Rp 35.000</div>
                        <p class="voucher-desc">
                            Voucher selamat datang spesial untuk transaksi pertama Anda dengan minimal belanja Rp 100.000.
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3 text-muted small">
                            <i class="bi bi-clock-history text-muted"></i>
                            <span>Berlaku s/d: <strong>31 Desember 2026</strong></span>
                        </div>
                    </div>

                    <div class="voucher-divider">
                        <span></span>
                    </div>

                    <div class="voucher-bottom">
                        <div class="voucher-code-wrap">
                            <span class="voucher-code-label">Kode Voucher</span>
                            <span class="voucher-code" id="code-v3">ORCANEWUSER</span>
                        </div>
                        <button type="button" class="btn-copy" onclick="salinKode('ORCANEWUSER', this)" aria-label="Salin kode ORCANEWUSER">
                            <i class="bi bi-clipboard"></i>
                            <span>Salin Kode</span>
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <!-- ========================================== -->
        <!-- BAGIAN 2: ULASAN PRODUK & FORM TAMBAH      -->
        <!-- ========================================== -->
        <section class="section" id="ulasan-produk">
            <div class="container">

                <div class="section__head mb-4">
                    <div>
                        <p class="eyebrow"><i class="bi bi-chat-heart-fill text-warning me-1"></i> Testimoni Pelanggan</p>
                        <h2 class="section__title">Ulasan Produk &amp; Pengalaman Belanja</h2>
                    </div>
                    <div class="d-none d-md-block text-muted small">
                        Diperbarui otomatis berdasarkan verifikasi pesanan selesai.
                    </div>
                </div>

                <div class="row g-4">

                    <!-- Kolom Kiri: Ringkasan Rating & Daftar Ulasan -->
                    <div class="col-lg-7">
                        <div class="review-wrapper h-100">

                            <!-- Ringkasan Rating Skor (Sesuai Komponen Template) -->
                            <div class="revsum mb-4">
                                <div class="revsum__score">
                                    <strong>4.8</strong>
                                    <div class="stars my-2" style="--rate:96%" aria-hidden="true"></div>
                                    <span class="revsum__based">Berdasarkan <strong>1.284</strong> ulasan pembeli</span>
                                </div>
                                <ul class="revsum__bars">
                                    <li><span>5★</span><span class="revbar"><span style="width:82%"></span></span><span>82%</span></li>
                                    <li><span>4★</span><span class="revbar"><span style="width:12%"></span></span><span>12%</span></li>
                                    <li><span>3★</span><span class="revbar"><span style="width:4%"></span></span><span>4%</span></li>
                                    <li><span>2★</span><span class="revbar"><span style="width:1%"></span></span><span>1%</span></li>
                                    <li><span>1★</span><span class="revbar"><span style="width:1%"></span></span><span>1%</span></li>
                                </ul>
                            </div>

                            <!-- Filter Tab Ulasan -->
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom flex-wrap">
                                <span class="fw-bold small text-muted me-1">Filter:</span>
                                <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 py-1">Semua Ulasan</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">Bintang 5 (1.050)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">Dengan Foto (430)</button>
                            </div>

                            <!-- Daftar Ulasan Pembeli -->
                            <div class="review-list" id="daftarUlasanKontainer">

                                <!-- Ulasan 1 -->
                                <article class="rev-card">
                                    <div class="rev-product-pill">
                                        <img src="{{ asset('assets/img/product-headphones.jpg') }}" alt="Produk" width="22" height="22" class="rounded">
                                        <span>Produk: <strong>Aurora Wireless Headphones</strong></span>
                                    </div>
                                    <div class="rev__head">
                                        <img src="{{ asset('assets/img/person-2.jpg') }}" width="46" height="46" loading="lazy" alt="Foto Marcus Feld" class="rounded-circle">
                                        <div>
                                            <strong class="d-block text-dark">Marcus Feld</strong>
                                            <span class="rev__verified"><i class="bi bi-patch-check-fill me-1"></i>Pembeli Terverifikasi</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="stars" style="--rate:100%" aria-label="Rating 5 dari 5"></span>
                                            <div class="text-muted small" style="font-size: 0.75rem;">10 November 2026</div>
                                        </div>
                                    </div>
                                    <p class="rev__body">
                                        "Suara bass mantap sekali dan peredam bising ANC sangat bekerja optimal di kereta harian. Baterai awet dipakai seminggu tanpa harus charge ulang. Sangat sebanding dengan harganya!"
                                    </p>
                                </article>

                                <!-- Ulasan 2 -->
                                <article class="rev-card">
                                    <div class="rev-product-pill">
                                        <img src="{{ asset('assets/img/product-watch.jpg') }}" alt="Produk" width="22" height="22" class="rounded">
                                        <span>Produk: <strong>PulseFit Smart Watch</strong></span>
                                    </div>
                                    <div class="rev__head">
                                        <img src="{{ asset('assets/img/person-1.jpg') }}" width="46" height="46" loading="lazy" alt="Foto Danielle Osei" class="rounded-circle">
                                        <div>
                                            <strong class="d-block text-dark">Danielle Osei</strong>
                                            <span class="rev__verified"><i class="bi bi-patch-check-fill me-1"></i>Pembeli Terverifikasi</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="stars" style="--rate:80%" aria-label="Rating 4 dari 5"></span>
                                            <div class="text-muted small" style="font-size: 0.75rem;">11 November 2026</div>
                                        </div>
                                    </div>
                                    <p class="rev__body">
                                        "Fitur tracking olahraga cukup akurat, strap silicone-nya nyaman dipakai jogging seharian. Pengiriman aman dengan bubble wrap tebal. Hanya saja aplikasi butuh update sedikit lagi."
                                    </p>
                                </article>

                                <!-- Ulasan 3 -->
                                <article class="rev-card">
                                    <div class="rev-product-pill">
                                        <img src="{{ asset('assets/img/best-speaker.jpg') }}" alt="Produk" width="22" height="22" class="rounded">
                                        <span>Produk: <strong>Boom Mini Wireless Speaker</strong></span>
                                    </div>
                                    <div class="rev__head">
                                        <img src="{{ asset('assets/img/person-3.jpg') }}" width="46" height="46" loading="lazy" alt="Foto Priya Raman" class="rounded-circle">
                                        <div>
                                            <strong class="d-block text-dark">Priya Raman</strong>
                                            <span class="rev__verified"><i class="bi bi-patch-check-fill me-1"></i>Pembeli Terverifikasi</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="stars" style="--rate:100%" aria-label="Rating 5 dari 5"></span>
                                            <div class="text-muted small" style="font-size: 0.75rem;">08 November 2026</div>
                                        </div>
                                    </div>
                                    <p class="rev__body">
                                        "Ukurannya ringkas dan portable, tapi suara bass-nya benar-benar nendang! Cocok banget buat nemenin kerja di meja atau dibawa traveling outdoor. Next time bakal order lagi buat kado."
                                    </p>
                                </article>

                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Form Tambah Ulasan Baru -->
                    <div class="col-lg-5" id="tulis-ulasan">
                        <div class="review-form-card sticky-top" style="top: 100px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-success-subtle text-success p-2 rounded-circle">
                                    <i class="bi bi-chat-square-quote-fill"></i>
                                </span>
                                <h3 class="h5 fw-bold mb-0" style="font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif);">
                                    Beri Penilaian &amp; Ulasan
                                </h3>
                            </div>
                            <p class="text-muted small mb-4">
                                Bagikan pengalaman belanja Anda untuk membantu pembeli lain dalam memilih produk terbaik.
                            </p>

                            <!-- Alert Sukses Tambah Ulasan -->
                            <div id="formReviewSuccessAlert" class="alert alert-success d-none fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong>Terima kasih!</strong> Ulasan Anda telah terkirim dan segera ditampilkan setelah moderasi admin.
                            </div>

                            <form id="formTambahUlasanUser" onsubmit="event.preventDefault(); submitUserReview(this);">
                                <!-- Input Nama -->
                                <div class="mb-3">
                                    <label for="nama_pembeli" class="form-label fw-semibold small">Nama Lengkap Anda <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_pembeli" name="nama_pembeli" placeholder="Contoh: Rian Anggara" required>
                                </div>

                                <!-- Input Email -->
                                <div class="mb-3">
                                    <label for="email_pembeli" class="form-label fw-semibold small">Email Anda (Opsional)</label>
                                    <input type="email" class="form-control" id="email_pembeli" name="email_pembeli" placeholder="nama@email.com">
                                    <small class="text-muted" style="font-size: 0.75rem;">Email tidak akan dipublikasikan ke publik.</small>
                                </div>

                                <!-- Pilihan Produk -->
                                <div class="mb-3">
                                    <label for="pilihan_produk" class="form-label fw-semibold small">Produk yang Diulas <span class="text-danger">*</span></label>
                                    <select class="form-select" id="pilihan_produk" name="pilihan_produk" required>
                                        <option value="" disabled selected>-- Pilih Produk yang Telah Diterima --</option>
                                        <option value="Aurora Wireless Headphones">Aurora Wireless Headphones</option>
                                        <option value="PulseFit Smart Watch">PulseFit Smart Watch</option>
                                        <option value="Boom Mini Wireless Speaker">Boom Mini Wireless Speaker</option>
                                        <option value="Orbit Pro Wireless Earbuds">Orbit Pro Wireless Earbuds</option>
                                        <option value="Clack Mechanical Keyboard">Clack Mechanical Keyboard</option>
                                    </select>
                                </div>

                                <!-- Pilihan Rating 1 - 5 Bintang Interaktif -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small d-block mb-1">Rating Kepuasan <span class="text-danger">*</span></label>
                                    <div class="star-rating-select">
                                        <input type="radio" id="star5" name="rating" value="5" required onclick="updateRatingFeedback('★★★★★ Sangat Puas! (5/5)')">
                                        <label for="star5" title="5 Bintang - Sangat Puas">★</label>

                                        <input type="radio" id="star4" name="rating" value="4" onclick="updateRatingFeedback('★★★★☆ Puas & Bagus (4/5)')">
                                        <label for="star4" title="4 Bintang - Puas">★</label>

                                        <input type="radio" id="star3" name="rating" value="3" onclick="updateRatingFeedback('★★★☆☆ Cukup Standar (3/5)')">
                                        <label for="star3" title="3 Bintang - Cukup">★</label>

                                        <input type="radio" id="star2" name="rating" value="2" onclick="updateRatingFeedback('★★☆☆☆ Kurang Memuaskan (2/5)')">
                                        <label for="star2" title="2 Bintang - Kurang">★</label>

                                        <input type="radio" id="star1" name="rating" value="1" onclick="updateRatingFeedback('★☆☆☆☆ Sangat Kecewa (1/5)')">
                                        <label for="star1" title="1 Bintang - Buruk">★</label>
                                    </div>
                                    <div class="rating-feedback-text mt-1" id="ratingDesc">
                                        <small class="text-muted">Klik bintang di atas untuk memilih rating.</small>
                                    </div>
                                </div>

                                <!-- Kolom Komentar -->
                                <div class="mb-3">
                                    <label for="komentar_ulasan" class="form-label fw-semibold small">Kolom Komentar / Ulasan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="komentar_ulasan" name="komentar_ulasan" rows="4" placeholder="Ceritakan bagaimana performa produk, kualitas barang, dan pengalaman pengiriman paket Anda..." required></textarea>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="checkTnc" required checked>
                                    <label class="form-check-label small text-muted" for="checkTnc">
                                        Saya menyatakan ulasan ini berdasarkan pengalaman belanja asli dan mengikuti panduan komunitas.
                                    </label>
                                </div>

                                <button type="submit" class="btn-emp btn-emp--primary btn-emp--block py-3">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Ulasan Sekarang
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </main>

    <!-- Floating Copy Toast Notification -->
    <div id="toastCopy" class="toast-copy">
        <i class="bi bi-check-circle-fill text-warning fs-5"></i>
        <span>Kode promo <strong id="toastPromoCode">ORCAHEMAT30</strong> berhasil disalin ke clipboard!</span>
    </div>

    <!-- Footer -->
    <footer class="foot mt-5">
        <div class="container">
            <div class="foot__top">
                <div class="foot__brand">
                    <a class="emp-brand emp-brand--foot" href="{{ url('/') }}">
                        <span class="emp-brand__mark" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="emp-brand__name">Orca Daily</span>
                    </a>
                    <p class="foot__tag">Belanja produk berkualitas harian dengan diskon hemat, garansi resmi, dan pelayanan terpercaya setiap hari.</p>
                </div>
                <div class="foot__links">
                    <div class="foot__col">
                        <h3>Kupon &amp; Menu</h3>
                        <ul>
                            <li><a href="{{ url('/ulasan-promo') }}">Voucher Promo Aktif</a></li>
                            <li><a href="{{ url('/ulasan-promo') }}#ulasan-produk">Ulasan Pelanggan</a></li>
                            <li><a href="{{ url('/') }}#deals">Promo Spesial Mingguan</a></li>
                            <li><a href="{{ url('/admin/promo-ulasan') }}">Halaman Panel Admin</a></li>
                        </ul>
                    </div>
                    <div class="foot__col">
                        <h3>Bantuan</h3>
                        <ul>
                            <li><a href="#">Cara Klaim Voucher</a></li>
                            <li><a href="#">Kebijakan Pengembalian</a></li>
                            <li><a href="#">Lacak Pesanan</a></li>
                            <li><a href="#">Hubungi CS</a></li>
                        </ul>
                    </div>
                    <div class="foot__col">
                        <h3>Tentang Kami</h3>
                        <ul>
                            <li><a href="#">Tentang Orca Daily</a></li>
                            <li><a href="#">Mitra Merchant</a></li>
                            <li><a href="#">Kebijakan Privasi</a></li>
                            <li><a href="#">Syarat &amp; Ketentuan</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="foot__bottom">
                <p>&copy; 2026 <strong>Orca Daily</strong>. Hak cipta dilindungi undang-undang. Template oleh Emporium Bootstrap 5.</p>
                <ul class="foot__pay" aria-label="Metode pembayaran diterima">
                    <li>QRIS</li><li>BCA</li><li>Mandiri</li><li>GoPay</li><li>OVO</li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- Cart drawer (Komponen Template) -->
    <div class="cart-overlay" data-cart-overlay hidden></div>
    <aside class="cart" id="cartDrawer" aria-label="Keranjang belanja" aria-modal="true" role="dialog" aria-hidden="true" tabindex="-1">
        <div class="cart__head">
            <h2 class="cart__title">Keranjang Belanja <span data-cart-count-text>(0)</span></h2>
            <button type="button" class="cart__close" data-cart-close aria-label="Tutup keranjang">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div class="cart__ship" data-ship-wrap>
            <p class="cart__shipmsg" data-ship-msg>Tambahkan barang untuk menikmati gratis ongkir!</p>
            <div class="cart__shipbar"><span data-ship-bar style="width:0%"></span></div>
        </div>
        <ul class="cart__items" data-cart-items></ul>
        <div class="cart__empty" data-cart-empty>
            <p>Keranjang Anda masih kosong.</p>
            <a href="{{ url('/') }}" class="btn-emp btn-emp--ghost">Mulai Belanja Sekarang</a>
        </div>
        <div class="cart__foot" data-cart-foot hidden>
            <div class="cart__subtotal">
                <span>Total Pesanan</span>
                <strong data-cart-subtotal>Rp 0</strong>
            </div>
            <p class="cart__note">Diskon promo akan dihitung saat proses checkout.</p>
            <button type="button" class="btn-emp btn-emp--primary btn-emp--block">Lanjut ke Pembayaran</button>
        </div>
    </aside>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Interactive Script for Copy Code & Review Form -->
    <script>
        function salinKode(kode, btnElement) {
            // Copy to clipboard
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(kode);
            } else {
                const tempInput = document.createElement('input');
                tempInput.value = kode;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
            }

            // Visual feedback on button
            const originalHTML = btnElement.innerHTML;
            btnElement.innerHTML = '<i class="bi bi-check2"></i> <span>Tersalin!</span>';
            btnElement.classList.add('copied');

            // Floating Toast notification
            const toast = document.getElementById('toastCopy');
            document.getElementById('toastPromoCode').innerText = kode;
            toast.classList.add('show');

            setTimeout(() => {
                btnElement.innerHTML = originalHTML;
                btnElement.classList.remove('copied');
            }, 2500);

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        }

        function updateRatingFeedback(text) {
            const descElem = document.getElementById('ratingDesc');
            descElem.innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>' + text + '</span>';
        }

        function submitUserReview(form) {
            const nama = form.nama_pembeli.value;
            const produk = form.pilihan_produk.value;
            const komentar = form.komentar_ulasan.value;
            const ratingRadio = form.querySelector('input[name="rating"]:checked');
            const ratingVal = ratingRadio ? parseInt(ratingRadio.value) : 5;

            // Generate Star rate percentage
            const ratePercent = (ratingVal / 5) * 100;

            // Prepend new review to the list immediately
            const container = document.getElementById('daftarUlasanKontainer');
            const newArticle = document.createElement('article');
            newArticle.className = 'rev-card bg-light p-3 rounded-4 mb-3 border';
            newArticle.style.animation = 'fade 0.5s ease';
            newArticle.innerHTML = `
                <div class="rev-product-pill">
                    <i class="bi bi-box-seam text-success"></i>
                    <span>Produk: <strong>${produk}</strong></span>
                    <span class="badge bg-warning text-dark ms-2" style="font-size:0.7rem;">Ulasan Baru Anda</span>
                </div>
                <div class="rev__head">
                    <div class="avatar-circle rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width:44px; height:44px;">
                        ${nama.charAt(0).toUpperCase()}
                    </div>
                    <div>
                        <strong class="d-block text-dark">${nama}</strong>
                        <span class="rev__verified text-muted small"><i class="bi bi-clock me-1"></i>Baru saja</span>
                    </div>
                    <div class="text-end">
                        <span class="stars" style="--rate:${ratePercent}%" aria-label="Rating ${ratingVal} dari 5"></span>
                        <div class="text-muted small" style="font-size: 0.75rem;">Hari ini</div>
                    </div>
                </div>
                <p class="rev__body mt-2">
                    "${komentar}"
                </p>
            `;

            container.prepend(newArticle);

            // Show success alert
            const alertSuccess = document.getElementById('formReviewSuccessAlert');
            alertSuccess.classList.remove('d-none');
            alertSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Reset form
            form.reset();
            document.getElementById('ratingDesc').innerHTML = '<small class="text-muted">Klik bintang di atas untuk memilih rating.</small>';
        }
    </script>
</body>
</html>

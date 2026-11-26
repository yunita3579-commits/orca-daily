<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin — Manajemen Promo &amp; Moderasi Ulasan | Orca Daily</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Template Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        :root {
            --brand-dark: #084a3d;
            --brand-primary: #0c6b58;
            --brand-light: #e7f3ef;
            --accent-warm: #f26430;
        }
        body {
            background-color: #f6f9f8;
            font-family: var(--ff-body, 'Manrope', sans-serif);
            color: #16211d;
        }
        .admin-nav {
            background: #ffffff;
            border-bottom: 1px solid #e2e8e5;
            box-shadow: 0 2px 12px rgba(12, 107, 88, 0.05);
        }
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif);
            font-weight: 800;
            color: var(--brand-primary);
            text-decoration: none;
            font-size: 1.25rem;
        }
        .admin-badge {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: var(--brand-light);
            color: var(--brand-primary);
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e5eae8;
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.05);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .card-custom {
            background: #ffffff;
            border: 1px solid #e5eae8;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(16, 33, 29, 0.04);
            margin-bottom: 28px;
            overflow: hidden;
        }
        .card-custom__header {
            padding: 18px 24px;
            border-bottom: 1px solid #edf2f0;
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .card-custom__title {
            font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif);
            font-weight: 800;
            font-size: 1.15rem;
            color: #16211d;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-custom__body {
            padding: 24px;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #2b3b35;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border: 1.5px solid #dbe2df;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.93rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(12, 107, 88, 0.15);
        }
        .table-custom {
            margin: 0;
        }
        .table-custom th {
            font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif);
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5d7169;
            background: #f8faf9;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8e5;
            font-weight: 700;
        }
        .table-custom td {
            padding: 16px 18px;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f0;
            font-size: 0.92rem;
        }
        .table-custom tbody tr:hover {
            background-color: #fafcfb;
        }
        .code-pill {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background: #eef6f3;
            color: var(--brand-primary);
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            border: 1px dashed #b7d9ce;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-brand {
            background: var(--brand-primary);
            color: #fff;
            border: none;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 999px;
            transition: all 0.2s ease;
        }
        .btn-brand:hover {
            background: #0a5a4a;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(12, 107, 88, 0.25);
        }
        .btn-brand-outline {
            background: transparent;
            color: var(--brand-primary);
            border: 1.5px solid var(--brand-primary);
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 999px;
        }
        .btn-brand-outline:hover {
            background: var(--brand-light);
            color: var(--brand-primary);
        }
        .stars-gold {
            color: #f5a623;
            letter-spacing: 2px;
            font-size: 0.95rem;
        }
        .product-thumb {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e2e8e5;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--brand-light);
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .alert-spam {
            background: #fdf2f2;
            border-left: 4px solid #e03131;
            padding: 10px 14px;
            border-radius: 6px;
            color: #902020;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

    <!-- Header / Navbar Admin -->
    <header class="admin-nav sticky-top py-3">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ url('/') }}" class="admin-brand">
                        <span class="emp-brand__mark" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>Orca Daily</span>
                    </a>
                    <span class="admin-badge"><i class="bi bi-shield-check me-1"></i> Admin Dashboard</span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ url('/ulasan-promo') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" target="_blank">
                        <i class="bi bi-eye me-1"></i> Lihat Halaman User
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-brand rounded-pill px-3">
                        <i class="bi bi-shop me-1"></i> Ke Toko Utama
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Sub Navigation Tabs -->
    <div class="bg-white border-bottom py-2">
        <div class="container">
            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link active rounded-pill px-3 py-1" style="background: var(--brand-primary); font-size: 0.88rem; font-weight: 600;" href="#section-voucher">
                        <i class="bi bi-ticket-perforated me-1"></i> Manajemen Voucher
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary rounded-pill px-3 py-1" style="font-size: 0.88rem; font-weight: 600;" href="#section-moderasi">
                        <i class="bi bi-chat-heart me-1"></i> Moderasi Ulasan
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">

            <!-- Breadcrumb & Title -->
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="font-size: 0.82rem;">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Promo &amp; Moderasi Ulasan</li>
                        </ol>
                    </nav>
                    <h1 class="h3 fw-bold mb-0" style="font-family: var(--ff-display, 'Plus Jakarta Sans', sans-serif); color: #16211d;">
                        Manajemen Promo &amp; Moderasi Ulasan
                    </h1>
                    <p class="text-muted small mb-0">Kelola kupon diskon aktif toko dan pantau review dari pembeli secara real-time.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-success btn-sm rounded-pill" onclick="window.location.reload();">
                        <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data
                    </button>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: #e7f3ef; color: #0c6b58;">
                            <i class="bi bi-ticket-detailed-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Voucher Aktif</span>
                            <span class="fs-4 fw-bold text-dark">3</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: #eaf1fb; color: #2f7de1;">
                            <i class="bi bi-chat-left-text-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Total Ulasan</span>
                            <span class="fs-4 fw-bold text-dark">3</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: #fdf2f2; color: #e03131;">
                            <i class="bi bi-shield-exclamation"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Spam Terdeteksi</span>
                            <span class="fs-4 fw-bold text-danger">1</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: #fef8eb; color: #f5a623;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Rating Toko</span>
                            <span class="fs-4 fw-bold text-dark">4.8 <span class="fs-6 text-muted fw-normal">/5.0</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast / Alert Notifikasi Simulasi -->
            <div id="actionAlert" class="alert alert-success alert-dismissible fade d-none" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <span id="actionAlertMsg">Aksi berhasil dilakukan (Data statis demo).</span>
                <button type="button" class="btn-close" onclick="document.getElementById('actionAlert').classList.add('d-none')"></button>
            </div>

            <!-- ========================================== -->
            <!-- BAGIAN 1: MANAJEMEN VOUCHER PROMO          -->
            <!-- ========================================== -->
            <section id="section-voucher" class="mb-5">
                <div class="row g-4">
                    <!-- Form Tambah Voucher Baru -->
                    <div class="col-lg-5">
                        <div class="card-custom h-100">
                            <div class="card-custom__header">
                                <h2 class="card-custom__title">
                                    <i class="bi bi-plus-circle-fill text-success"></i> Form Tambah Voucher
                                </h2>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Kupon Baru</span>
                            </div>
                            <div class="card-custom__body">
                                <form id="formTambahVoucher" onsubmit="event.preventDefault(); showSuccessToast('Voucher promo baru berhasil disimpan!'); this.reset();">
                                    <div class="mb-3">
                                        <label for="kode_promo" class="form-label">Kode Promo <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="bi bi-upc"></i></span>
                                            <input type="text" class="form-control text-uppercase" id="kode_promo" name="kode_promo" placeholder="Contoh: MEGASALE50" required>
                                        </div>
                                        <small class="text-muted" style="font-size: 0.78rem;">Gunakan huruf kapital dan angka tanpa spasi.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="judul_promo" class="form-label">Judul Promo <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="judul_promo" name="judul_promo" placeholder="Contoh: Diskon Gajian Seru Akhir Pekan" required>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label for="jenis_diskon" class="form-label">Jenis Diskon <span class="text-danger">*</span></label>
                                            <select class="form-select" id="jenis_diskon" name="jenis_diskon" required>
                                                <option value="persentase">Persentase (%)</option>
                                                <option value="nominal">Potongan Tetap (Rp)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nominal" class="form-label">Nominal Diskon <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="nominal" name="nominal" placeholder="30 / 25000" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="minimal_belanja" class="form-label">Minimal Belanja <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">Rp</span>
                                            <input type="number" class="form-control" id="minimal_belanja" name="minimal_belanja" placeholder="100000" required>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-4">
                                        <div class="col-md-6">
                                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="2026-11-12" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="tanggal_berakhir" class="form-label">Tanggal Berakhir <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="tanggal_berakhir" name="tanggal_berakhir" value="2026-11-30" required>
                                        </div>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-brand py-2">
                                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Simpan &amp; Terbitkan Voucher
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Daftar Voucher -->
                    <div class="col-lg-7">
                        <div class="card-custom h-100">
                            <div class="card-custom__header">
                                <h2 class="card-custom__title">
                                    <i class="bi bi-tags-fill text-primary"></i> Daftar Voucher Promo Aktif
                                </h2>
                                <span class="badge bg-secondary-subtle text-secondary border">3 Voucher Terdaftar</span>
                            </div>
                            <div class="card-custom__body p-0">
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle">
                                        <thead>
                                            <tr>
                                                <th>Kode &amp; Judul</th>
                                                <th>Diskon &amp; Min. Belanja</th>
                                                <th>Masa Berlaku</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Voucher 1 -->
                                            <tr id="voucher-row-1">
                                                <td>
                                                    <span class="code-pill mb-1">
                                                        <i class="bi bi-ticket-perforated"></i> ORCAHEMAT30
                                                    </span>
                                                    <div class="fw-semibold text-dark mt-1">Diskon Gajian Seru</div>
                                                    <small class="text-muted">Kuota: 500 klaim</small>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-success">30% OFF</div>
                                                    <small class="text-muted d-block">Min. Rp 150.000</small>
                                                    <small class="badge bg-light text-dark border">Maks Rp 50.000</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                                        <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Aktif
                                                    </span>
                                                    <div class="small text-muted" id="voucher-date-1">01 Nov 2026 s/d 30 Nov 2026</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditVoucher1" title="Edit Masa Berlaku">
                                                            <i class="bi bi-calendar-event me-1"></i> Edit
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusVoucher1" title="Hapus Voucher">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Voucher 2 -->
                                            <tr id="voucher-row-2">
                                                <td>
                                                    <span class="code-pill mb-1">
                                                        <i class="bi bi-truck"></i> FREESHIP50
                                                    </span>
                                                    <div class="fw-semibold text-dark mt-1">Gratis Ongkir Se-Indonesia</div>
                                                    <small class="text-muted">Kuota: 1.000 klaim</small>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-primary">Potongan Rp 20.000</div>
                                                    <small class="text-muted d-block">Min. Rp 50.000</small>
                                                    <small class="badge bg-light text-dark border">Ongkos Kirim</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                                        <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Aktif
                                                    </span>
                                                    <div class="small text-muted" id="voucher-date-2">10 Nov 2026 s/d 25 Nov 2026</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditVoucher2" title="Edit Masa Berlaku">
                                                            <i class="bi bi-calendar-event me-1"></i> Edit
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusVoucher2" title="Hapus Voucher">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Voucher 3 -->
                                            <tr id="voucher-row-3">
                                                <td>
                                                    <span class="code-pill mb-1">
                                                        <i class="bi bi-gift"></i> ORCANEWUSER
                                                    </span>
                                                    <div class="fw-semibold text-dark mt-1">Welcome Diskon Pelanggan Baru</div>
                                                    <small class="text-muted">Khusus Registrasi Pertama</small>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-warning-emphasis">Potongan Rp 35.000</div>
                                                    <small class="text-muted d-block">Min. Rp 100.000</small>
                                                    <small class="badge bg-light text-dark border">Semua Kategori</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                                        <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Aktif
                                                    </span>
                                                    <div class="small text-muted" id="voucher-date-3">01 Jan 2026 s/d 31 Des 2026</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditVoucher3" title="Edit Masa Berlaku">
                                                            <i class="bi bi-calendar-event me-1"></i> Edit
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusVoucher3" title="Hapus Voucher">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- BAGIAN 2: MODERASI ULASAN PEMBELI          -->
            <!-- ========================================== -->
            <section id="section-moderasi">
                <div class="card-custom">
                    <div class="card-custom__header">
                        <div>
                            <h2 class="card-custom__title">
                                <i class="bi bi-chat-quote-fill text-warning"></i> Moderasi Ulasan Pembeli
                            </h2>
                            <span class="text-muted small">Tinjau ulasan produk yang masuk, ubah status persetujuan, atau hapus ulasan spam berbahaya.</span>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                                <i class="bi bi-check2-circle me-1"></i> 2 Disetujui
                            </span>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle p-2">
                                <i class="bi bi-exclamation-triangle me-1"></i> 1 Terdeteksi Spam
                            </span>
                        </div>
                    </div>
                    <div class="card-custom__body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 22%;">Produk</th>
                                        <th style="width: 20%;">Pembeli</th>
                                        <th style="width: 15%;">Rating</th>
                                        <th style="width: 28%;">Komentar</th>
                                        <th style="width: 15%;" class="text-center">Tindakan Moderasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Ulasan 1 (Normal / Approved) -->
                                    <tr id="review-row-1">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('assets/img/product-headphones.jpg') }}" alt="Aurora Headphones" class="product-thumb">
                                                <div>
                                                    <div class="fw-bold text-dark">Aurora Wireless Headphones</div>
                                                    <small class="text-muted">SKU: AUR-HP-01</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('assets/img/person-2.jpg') }}" alt="Marcus Feld" class="rounded-circle" width="34" height="34">
                                                <div>
                                                    <div class="fw-semibold text-dark">Marcus Feld</div>
                                                    <span class="badge bg-success-subtle text-success" style="font-size: 0.72rem;">Verified Buyer</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="stars-gold">★★★★★</div>
                                            <small class="fw-bold text-dark">5.0 / 5.0</small>
                                            <div class="text-muted" style="font-size: 0.75rem;">10 Nov 2026</div>
                                        </td>
                                        <td>
                                            <p class="mb-1 text-dark" id="comment-text-1" style="font-size: 0.9rem;">
                                                "Suara bass mantap sekali dan peredam bising ANC sangat bekerja optimal di kereta harian. Baterai awet berhari-hari. Recommended seller!"
                                            </p>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-eye me-1"></i> Tampil di Publik
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column gap-1 align-items-center">
                                                <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#modalEditUlasan1">
                                                    <i class="bi bi-pencil-square me-1"></i> Edit Ulasan
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalHapusUlasan1">
                                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Ulasan 2 (Normal / Approved) -->
                                    <tr id="review-row-2">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('assets/img/product-watch.jpg') }}" alt="PulseFit Smart Watch" class="product-thumb">
                                                <div>
                                                    <div class="fw-bold text-dark">PulseFit Smart Watch</div>
                                                    <small class="text-muted">SKU: PLS-WT-09</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('assets/img/person-1.jpg') }}" alt="Danielle Osei" class="rounded-circle" width="34" height="34">
                                                <div>
                                                    <div class="fw-semibold text-dark">Danielle Osei</div>
                                                    <span class="badge bg-success-subtle text-success" style="font-size: 0.72rem;">Verified Buyer</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="stars-gold">★★★★☆</div>
                                            <small class="fw-bold text-dark">4.0 / 5.0</small>
                                            <div class="text-muted" style="font-size: 0.75rem;">11 Nov 2026</div>
                                        </td>
                                        <td>
                                            <p class="mb-1 text-dark" id="comment-text-2" style="font-size: 0.9rem;">
                                                "Fitur tracking olahraga cukup akurat, strap nyaman dipakai seharian. Pengiriman sangat cepat, hanya saja buku panduan kurang detail."
                                            </p>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-eye me-1"></i> Tampil di Publik
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column gap-1 align-items-center">
                                                <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#modalEditUlasan2">
                                                    <i class="bi bi-pencil-square me-1"></i> Edit Ulasan
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalHapusUlasan2">
                                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Ulasan 3 (Spam Detected) -->
                                    <tr id="review-row-3" class="table-danger-subtle bg-danger-subtle">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('assets/img/deal-earbuds.jpg') }}" alt="Orbit Pro Wireless Earbuds" class="product-thumb">
                                                <div>
                                                    <div class="fw-bold text-dark">Orbit Pro Earbuds</div>
                                                    <small class="text-muted">SKU: ORB-EB-04</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-danger-subtle text-danger">
                                                    <i class="bi bi-robot"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-danger">BotSpam99_Win</div>
                                                    <span class="badge bg-danger text-white" style="font-size: 0.7rem;">Unverified Bot</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="stars-gold text-muted">★☆☆☆☆</div>
                                            <small class="fw-bold text-danger">1.0 / 5.0</small>
                                            <div class="text-muted" style="font-size: 0.75rem;">12 Nov 2026</div>
                                        </td>
                                        <td>
                                            <div class="alert-spam mb-1" id="comment-text-3">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                <strong>Terindikasi Tautan Phishing/Spam:</strong><br>
                                                "DAPATKAN HADIAH GRATIS &amp; UANG JUTAAN DI WWW.KLIK-BONUS-PALSU.XYZ SEKARANG BURUAN KLIK WA 08123456789!"
                                            </div>
                                            <span class="badge bg-danger text-white">
                                                <i class="bi bi-eye-slash me-1"></i> Disembunyikan Otomatis
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column gap-1 align-items-center">
                                                <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#modalEditUlasan3">
                                                    <i class="bi bi-pencil-square me-1"></i> Edit Ulasan
                                                </button>
                                                <!-- Tombol Hapus Ulasan Spam Spesial -->
                                                <button type="button" class="btn btn-sm btn-danger w-100 fw-bold" data-bs-toggle="modal" data-bs-target="#modalHapusUlasanSpam">
                                                    <i class="bi bi-shield-x me-1"></i> Hapus Ulasan Spam
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- ======================================================== -->
    <!-- MODAL-MODAL BOOTSTRAP (EDIT MASA BERLAKU & HAPUS VOUCHER)-->
    <!-- ======================================================== -->

    <!-- Modal Edit Masa Berlaku 1 -->
    <div class="modal fade" id="modalEditVoucher1" tabindex="-1" aria-labelledby="modalLabelV1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: var(--brand-primary); color: #fff;">
                    <h5 class="modal-title fw-bold" id="modalLabelV1"><i class="bi bi-calendar-check me-2"></i>Edit Masa Berlaku: ORCAHEMAT30</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="event.preventDefault(); simpanMasaBerlaku('1', this.tanggal_mulai.value, this.tanggal_selesai.value); bootstrap.Modal.getInstance(document.getElementById('modalEditVoucher1')).hide();">
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">Atur tanggal awal dan tanggal kadaluarsa kupon diskon agar promo aktif sesuai jadwal kampanye.</p>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai Berlaku</label>
                            <input type="date" class="form-control" name="tanggal_mulai" value="2026-11-01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Berakhir (Expired)</label>
                            <input type="date" class="form-control" name="tanggal_selesai" value="2026-11-30" required>
                        </div>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="switchStatus1" checked>
                            <label class="form-check-label small" for="switchStatus1">Status Kupon Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Masa Berlaku 2 -->
    <div class="modal fade" id="modalEditVoucher2" tabindex="-1" aria-labelledby="modalLabelV2" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: var(--brand-primary); color: #fff;">
                    <h5 class="modal-title fw-bold" id="modalLabelV2"><i class="bi bi-calendar-check me-2"></i>Edit Masa Berlaku: FREESHIP50</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="event.preventDefault(); simpanMasaBerlaku('2', this.tanggal_mulai.value, this.tanggal_selesai.value); bootstrap.Modal.getInstance(document.getElementById('modalEditVoucher2')).hide();">
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">Atur tanggal awal dan tanggal kadaluarsa kupon diskon gratis ongkir.</p>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai Berlaku</label>
                            <input type="date" class="form-control" name="tanggal_mulai" value="2026-11-10" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Berakhir (Expired)</label>
                            <input type="date" class="form-control" name="tanggal_selesai" value="2026-11-25" required>
                        </div>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="switchStatus2" checked>
                            <label class="form-check-label small" for="switchStatus2">Status Kupon Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Masa Berlaku 3 -->
    <div class="modal fade" id="modalEditVoucher3" tabindex="-1" aria-labelledby="modalLabelV3" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: var(--brand-primary); color: #fff;">
                    <h5 class="modal-title fw-bold" id="modalLabelV3"><i class="bi bi-calendar-check me-2"></i>Edit Masa Berlaku: ORCANEWUSER</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="event.preventDefault(); simpanMasaBerlaku('3', this.tanggal_mulai.value, this.tanggal_selesai.value); bootstrap.Modal.getInstance(document.getElementById('modalEditVoucher3')).hide();">
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">Atur periode masa berlaku kupon selamat datang pelanggan baru.</p>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai Berlaku</label>
                            <input type="date" class="form-control" name="tanggal_mulai" value="2026-01-01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Berakhir (Expired)</label>
                            <input type="date" class="form-control" name="tanggal_selesai" value="2026-12-31" required>
                        </div>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="switchStatus3" checked>
                            <label class="form-check-label small" for="switchStatus3">Status Kupon Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Voucher 1 -->
    <div class="modal fade" id="modalHapusVoucher1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4" style="border-radius: 16px;">
                <div class="text-danger mb-3" style="font-size: 3rem;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Voucher?</h5>
                <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus voucher <strong>ORCAHEMAT30</strong>? Pelanggan tidak akan bisa memakainya lagi.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-3" onclick="hapusBaris('voucher-row-1', 'Voucher ORCAHEMAT30 berhasil dihapus!'); bootstrap.Modal.getInstance(document.getElementById('modalHapusVoucher1')).hide();">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Voucher 2 -->
    <div class="modal fade" id="modalHapusVoucher2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4" style="border-radius: 16px;">
                <div class="text-danger mb-3" style="font-size: 3rem;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Voucher?</h5>
                <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus voucher <strong>FREESHIP50</strong>?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-3" onclick="hapusBaris('voucher-row-2', 'Voucher FREESHIP50 berhasil dihapus!'); bootstrap.Modal.getInstance(document.getElementById('modalHapusVoucher2')).hide();">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Voucher 3 -->
    <div class="modal fade" id="modalHapusVoucher3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4" style="border-radius: 16px;">
                <div class="text-danger mb-3" style="font-size: 3rem;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Voucher?</h5>
                <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus voucher <strong>ORCANEWUSER</strong>?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-3" onclick="hapusBaris('voucher-row-3', 'Voucher ORCANEWUSER berhasil dihapus!'); bootstrap.Modal.getInstance(document.getElementById('modalHapusVoucher3')).hide();">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL-MODAL BOOTSTRAP (EDIT & HAPUS ULASAN / SPAM)       -->
    <!-- ======================================================== -->

    <!-- Modal Edit Ulasan 1 -->
    <div class="modal fade" id="modalEditUlasan1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: var(--brand-primary); color: #fff;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Ulasan: Marcus Feld</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form onsubmit="event.preventDefault(); simpanEditUlasan('comment-text-1', this.komentar.value); bootstrap.Modal.getInstance(document.getElementById('modalEditUlasan1')).hide();">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control bg-light" value="Aurora Wireless Headphones" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating Diberikan</label>
                            <select class="form-select">
                                <option value="5" selected>★★★★★ (5 Bintang)</option>
                                <option value="4">★★★★☆ (4 Bintang)</option>
                                <option value="3">★★★☆☆ (3 Bintang)</option>
                                <option value="2">★★☆☆☆ (2 Bintang)</option>
                                <option value="1">★☆☆☆☆ (1 Bintang)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teks Ulasan / Komentar</label>
                            <textarea class="form-control" name="komentar" rows="4">Suara bass mantap sekali dan peredam bising ANC sangat bekerja optimal di kereta harian. Baterai awet berhari-hari. Recommended seller!</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Moderasi</label>
                            <select class="form-select">
                                <option value="approved" selected>Disetujui (Tampil di Toko)</option>
                                <option value="pending">Menunggu Moderasi</option>
                                <option value="hidden">Sembunyikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Simpan Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Ulasan 2 -->
    <div class="modal fade" id="modalEditUlasan2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: var(--brand-primary); color: #fff;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Ulasan: Danielle Osei</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form onsubmit="event.preventDefault(); simpanEditUlasan('comment-text-2', this.komentar.value); bootstrap.Modal.getInstance(document.getElementById('modalEditUlasan2')).hide();">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control bg-light" value="PulseFit Smart Watch" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating Diberikan</label>
                            <select class="form-select">
                                <option value="5">★★★★★ (5 Bintang)</option>
                                <option value="4" selected>★★★★☆ (4 Bintang)</option>
                                <option value="3">★★★☆☆ (3 Bintang)</option>
                                <option value="2">★★☆☆☆ (2 Bintang)</option>
                                <option value="1">★☆☆☆☆ (1 Bintang)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teks Ulasan / Komentar</label>
                            <textarea class="form-control" name="komentar" rows="4">Fitur tracking olahraga cukup akurat, strap nyaman dipakai seharian. Pengiriman sangat cepat, hanya saja buku panduan kurang detail.</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Moderasi</label>
                            <select class="form-select">
                                <option value="approved" selected>Disetujui (Tampil di Toko)</option>
                                <option value="pending">Menunggu Moderasi</option>
                                <option value="hidden">Sembunyikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Simpan Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Ulasan 3 (Spam) -->
    <div class="modal fade" id="modalEditUlasan3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="bi bi-shield-exclamation me-2"></i>Edit Status Ulasan #3</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form onsubmit="event.preventDefault(); showSuccessToast('Status ulasan berhasil diperbarui!'); bootstrap.Modal.getInstance(document.getElementById('modalEditUlasan3')).hide();">
                    <div class="modal-body p-4">
                        <div class="alert alert-warning small">
                            <i class="bi bi-info-circle me-1"></i> Ulasan ini mengandung kata kunci mencurigakan yang dilarang oleh filter sistem toko.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pengirim</label>
                            <input type="text" class="form-control bg-light" value="BotSpam99_Win (spammer88@fake.net)" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teks Komentar</label>
                            <textarea class="form-control" rows="3">DAPATKAN HADIAH GRATIS &amp; UANG JUTAAN DI WWW.KLIK-BONUS-PALSU.XYZ SEKARANG BURUAN KLIK WA 08123456789!</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tindakan Moderasi</label>
                            <select class="form-select">
                                <option value="spam" selected>Tandai Sebagai SPAM &amp; Blokir Akun</option>
                                <option value="hidden">Sembunyikan Saja</option>
                                <option value="approved">Loloskan (Publikasikan)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">Update Tindakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Ulasan 1 -->
    <div class="modal fade" id="modalHapusUlasan1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4" style="border-radius: 16px;">
                <div class="text-danger mb-3" style="font-size: 3rem;">
                    <i class="bi bi-trash3"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Ulasan?</h5>
                <p class="text-muted small mb-4">Ulasan dari <strong>Marcus Feld</strong> akan dihapus secara permanen dari basis data.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-3" onclick="hapusBaris('review-row-1', 'Ulasan Marcus Feld berhasil dihapus.'); bootstrap.Modal.getInstance(document.getElementById('modalHapusUlasan1')).hide();">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Ulasan 2 -->
    <div class="modal fade" id="modalHapusUlasan2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4" style="border-radius: 16px;">
                <div class="text-danger mb-3" style="font-size: 3rem;">
                    <i class="bi bi-trash3"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Ulasan?</h5>
                <p class="text-muted small mb-4">Ulasan dari <strong>Danielle Osei</strong> akan dihapus secara permanen.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-3" onclick="hapusBaris('review-row-2', 'Ulasan Danielle Osei berhasil dihapus.'); bootstrap.Modal.getInstance(document.getElementById('modalHapusUlasan2')).hide();">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Ulasan Spam (Spesial Hapus Spam) -->
    <div class="modal fade" id="modalHapusUlasanSpam" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4" style="border-radius: 16px; border: 2px solid #e03131;">
                <div class="text-center text-danger mb-3" style="font-size: 3.5rem;">
                    <i class="bi bi-shield-slash-fill"></i>
                </div>
                <h4 class="fw-bold text-center text-danger mb-2">Konfirmasi Hapus Ulasan Spam</h4>
                <p class="text-muted text-center small mb-3">
                    Ulasan ini terindikasi bot iklan phishing. Menghapus ulasan ini akan membersihkan komentar spam dari sistem dan menambahkan alamat email ke daftar blokir proteksi toko.
                </p>
                <div class="bg-light p-3 rounded mb-4 font-monospace small border">
                    <div class="text-danger fw-bold"><i class="bi bi-x-circle me-1"></i> Pengirim: BotSpam99_Win</div>
                    <div class="text-muted text-truncate">"DAPATKAN HADIAH GRATIS &amp; UANG JUTAAN DI WWW..."</div>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4 fw-bold" onclick="hapusBaris('review-row-3', 'Ulasan Spam berhasil dibersihkan dan pengirim telah diblokir!'); bootstrap.Modal.getInstance(document.getElementById('modalHapusUlasanSpam')).hide();">
                        <i class="bi bi-trash3-fill me-1"></i> Ya, Bersihkan Spam
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Admin -->
    <footer class="py-4 mt-5 border-top bg-white">
        <div class="container text-center text-muted small">
            <p class="mb-1">&copy; 2026 <strong>Orca Daily</strong> &mdash; Template E-Commerce Emporium Admin Layer.</p>
            <div>
                <a href="{{ url('/') }}" class="text-decoration-none text-muted me-3">Halaman Toko</a>
                <a href="{{ url('/ulasan-promo') }}" class="text-decoration-none text-muted me-3">Halaman User Promo &amp; Ulasan</a>
                <a href="#site-header" class="text-decoration-none text-muted">Kembali ke Atas</a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>

    <!-- JavaScript Interaktif Demo -->
    <script>
        function showSuccessToast(message) {
            const alertBox = document.getElementById('actionAlert');
            const alertMsg = document.getElementById('actionAlertMsg');
            alertMsg.innerHTML = message;
            alertBox.classList.remove('d-none');
            alertBox.classList.add('show');
            window.scrollTo({ top: 120, behavior: 'smooth' });
            setTimeout(() => {
                alertBox.classList.remove('show');
                alertBox.classList.add('d-none');
            }, 4000);
        }

        function simpanMasaBerlaku(id, mulai, selesai) {
            const dateElem = document.getElementById('voucher-date-' + id);
            if (dateElem) {
                dateElem.innerHTML = mulai + ' s/d ' + selesai;
            }
            showSuccessToast('Masa berlaku voucher berhasil diperbarui ke tanggal: ' + mulai + ' s/d ' + selesai);
        }

        function simpanEditUlasan(targetId, newText) {
            const textElem = document.getElementById(targetId);
            if (textElem) {
                textElem.innerText = '"' + newText + '"';
            }
            showSuccessToast('Teks ulasan berhasil diperbarui!');
        }

        function hapusBaris(rowId, pesan) {
            const row = document.getElementById(rowId);
            if (row) {
                row.style.transition = 'all 0.4s ease';
                row.style.opacity = '0';
                row.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    row.remove();
                }, 400);
            }
            showSuccessToast(pesan);
        }
    </script>
</body>
</html>

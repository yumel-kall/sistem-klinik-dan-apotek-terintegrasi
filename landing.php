<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
/** @var mysqli $conn */

// Statistik publik
$total_pasien      = (int) mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pasien"))[0];
$total_dokter      = (int) mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM dokter"))[0];
$total_pemeriksaan = (int) mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pemeriksaan"))[0];

// Ambil daftar dokter & spesialisasi unik
$q_dokter = mysqli_query(
    $conn,
    "SELECT u.nama, d.spesialisasi, d.jadwal_praktik
     FROM dokter d
     JOIN users u ON d.id_user = u.id_user
     ORDER BY u.nama ASC"
);
$dokter_rows = $q_dokter ? mysqli_fetch_all($q_dokter, MYSQLI_ASSOC) : [];

$spesialisasi_list = [];
foreach ($dokter_rows as $dr) {
    $sp = trim($dr['spesialisasi']);
    if ($sp !== '' && !in_array($sp, $spesialisasi_list)) {
        $spesialisasi_list[] = $sp;
    }
}
sort($spesialisasi_list);

function inisialDokter($nama) {
    $bersih = preg_replace('/^(dr\.|drg\.|prof\.|h\.|hj\.)\s*/i', '', trim($nama));
    $kata = preg_split('/\s+/', trim($bersih));
    $inisial = strtoupper(substr($kata[0] ?? '', 0, 1));
    if (!empty($kata[1])) {
        $inisial .= strtoupper(substr($kata[1], 0, 1));
    }
    return $inisial !== '' ? $inisial : 'DR';
}

$sudah_login = isset($_SESSION['id_user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELA &mdash; Klinik &amp; Apotek Terintegrasi</title>
    <link rel="icon" type="image/webp" href="assets/img/logo-vela.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --vela-dark: #073f3b;
            --vela-primary: #0f766e;
            --vela-mid: #14968c;
            --vela-soft: #e6f4f1;
            --vela-blob: #eff8f6;
            --vela-text: #112a28;
            --vela-muted: #647b78;
            --vela-border: #e6eeec;
            --nav-height: 68px;
        }
        * { box-sizing: border-box; }
        html {
            scroll-behavior: smooth;
            scroll-padding-top: var(--nav-height);
            overflow-x: hidden;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--vela-text);
            background-color: #ffffff;
            overflow-x: hidden;
            margin: 0;
        }
        .section-layer {
            width: 100%;
            min-height: calc(100svh - var(--nav-height));
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            padding: clamp(3rem, 6vh, 5rem) 0;
        }
        .section-layer > .container { width: 100%; }
        .accent-line {
            width: 34px;
            height: 2px;
            background-color: var(--vela-primary);
            border-radius: 2px;
        }
        .navbar-vela {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            min-height: var(--nav-height);
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(15, 118, 110, 0.06);
        }
        .navbar-vela .nav-link {
            color: var(--vela-muted);
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.4rem 0.9rem;
            transition: color 0.15s ease;
        }
        .navbar-vela .nav-link:hover,
        .navbar-vela .nav-link.active { color: var(--vela-primary); }
        .btn-pill-vela {
            background-color: var(--vela-primary);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 0.6rem 1.7rem;
            font-size: 0.86rem;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.18);
            transition: all 0.2s ease;
        }
        .btn-pill-vela:hover {
            background-color: var(--vela-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-pill-outline {
            background: #fff;
            color: var(--vela-dark);
            border: 1px solid #d5e2df;
            border-radius: 999px;
            padding: 0.45rem 1.45rem;
            font-size: 0.84rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-pill-outline:hover {
            border-color: var(--vela-primary);
            color: var(--vela-primary);
        }
        .hero-wrap { overflow: hidden; }
        .hero-title {
            font-size: clamp(1.9rem, 4.2vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--vela-text);
            text-transform: uppercase;
        }
        .hero-blob-bg {
            position: absolute;
            top: -60px;
            right: -60px;
            width: 52%;
            height: 100%;
            max-height: 620px;
            background: var(--vela-blob);
            border-bottom-left-radius: 180px;
            z-index: 0;
        }
        .hero-visual-frame {
            position: relative;
            z-index: 1;
            border-radius: 36px 36px 36px 140px;
            overflow: hidden;
            background: linear-gradient(145deg, #d7ede8 0%, #eef7f5 100%);
            min-height: clamp(260px, 44vh, 400px);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: -12px 16px 0 var(--vela-soft);
        }
        .hero-visual-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .section-soft {
            background: linear-gradient(180deg, #ffffff 0%, var(--vela-blob) 35%, #f7fbfa 75%, #ffffff 100%);
        }
        .feat-item {
            text-align: center;
            padding: 0.75rem 0.5rem;
        }
        .feat-icon-box {
            width: clamp(68px, 8vw, 88px);
            height: clamp(68px, 8vw, 88px);
            margin: 0 auto 1rem;
            background: #ffffff;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 30px rgba(15, 118, 110, 0.08);
            color: var(--vela-primary);
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .feat-item:hover .feat-icon-box {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(15, 118, 110, 0.14);
        }
        .feat-label {
            font-size: clamp(0.82rem, 1.2vw, 0.92rem);
            font-weight: 600;
            color: var(--vela-text);
            max-width: 180px;
            margin: 0 auto;
        }
        .float-tile {
            background: #fff;
            border-radius: 16px;
            padding: clamp(1.2rem, 2.5vw, 1.75rem) 1rem;
            text-align: center;
            box-shadow: 0 18px 40px rgba(15, 118, 110, 0.09);
            transition: transform 0.25s ease;
        }
        .float-tile:hover { transform: translateY(-4px); }
        .float-tile.solid {
            background: var(--vela-primary);
            color: #fff;
            box-shadow: 0 18px 40px rgba(15, 118, 110, 0.24);
        }
        .float-tile i {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            display: block;
            margin-bottom: 0.6rem;
        }
        .checklist-vela li {
            font-size: 0.88rem;
            color: var(--vela-muted);
            margin-bottom: 0.55rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checklist-vela i { color: var(--vela-primary); font-size: 0.95rem; }
        .pill-switcher {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: center;
            background: #f1f6f5;
            padding: 4px;
            border-radius: 999px;
            gap: 4px;
            max-width: 100%;
        }
        .pill-switcher button {
            border: none;
            background: transparent;
            color: var(--vela-muted);
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.45rem 1.05rem;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.18s ease;
        }
        .pill-switcher button.active {
            background: var(--vela-primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.22);
        }
        .doc-card {
            background: #fff;
            border: 1px solid var(--vela-border);
            border-radius: 14px;
            padding: 1.4rem 1.1rem;
            text-align: center;
            height: 100%;
            box-shadow: 0 8px 24px rgba(15, 118, 110, 0.04);
            transition: all 0.22s ease;
        }
        .doc-card:hover {
            border-color: var(--vela-primary);
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(15, 118, 110, 0.1);
        }
        .doc-avatar {
            width: 56px;
            height: 56px;
            margin: 0 auto 0.85rem;
            border-radius: 50%;
            background: var(--vela-soft);
            color: var(--vela-dark);
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .doc-spec {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--vela-primary);
            background: var(--vela-soft);
            padding: 0.22rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.8rem;
        }
        .doc-schedule {
            font-size: 0.8rem;
            color: var(--vela-muted);
            padding-top: 0.7rem;
            border-top: 1px dashed var(--vela-border);
        }
        .footer-wave-bg {
            background: var(--vela-blob);
            border-top-left-radius: 60% 38px;
            border-top-right-radius: 60% 38px;
            padding: 3.5rem 0 2rem;
        }
        .cta-capsule {
            background: var(--vela-primary);
            color: #fff;
            border-radius: 999px;
            padding: 0.95rem 1.25rem 0.95rem 2.25rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 720px;
            margin: 0 auto 3rem;
            box-shadow: 0 14px 30px rgba(15, 118, 110, 0.22);
        }
        .footer-links a {
            color: var(--vela-muted);
            text-decoration: none;
            font-size: 0.84rem;
            display: block;
            margin-bottom: 0.35rem;
        }
        .footer-links a:hover { color: var(--vela-primary); }
        @media (max-width: 991.98px) {
            .hero-wrap { text-align: center; }
            .hero-wrap .accent-line { margin-left: auto; margin-right: auto; }
            .hero-wrap .d-flex { justify-content: center; }
            .hero-visual-frame {
                border-radius: 28px;
                box-shadow: 0 12px 0 var(--vela-soft);
            }
            .navbar-vela .navbar-collapse {
                padding-top: 0.75rem;
                padding-bottom: 0.5rem;
            }
        }
        @media (max-width: 575.98px) {
            .section-layer {
                min-height: auto;
                padding: 3.25rem 0;
            }
            .pill-switcher {
                border-radius: 16px;
                padding: 6px;
            }
            .cta-capsule {
                border-radius: 20px;
                padding: 1.25rem;
                text-align: center;
                justify-content: center;
            }
            .footer-wave-bg {
                border-top-left-radius: 30px 24px;
                border-top-right-radius: 30px 24px;
            }
        }
    </style>
<style id="vela-mobile-fix">
@media (max-width: 575.98px) {
    .section-layer {
        min-height: auto !important;
        padding: 2.5rem 0 !important;
    }
    .pill-switcher {
        display: flex !important;
        flex-wrap: nowrap !important;
        justify-content: flex-start !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        border-radius: 999px !important;
        padding: 4px !important;
        width: 100% !important;
        gap: 4px !important;
    }
    .pill-switcher::-webkit-scrollbar { display: none; }
    .pill-switcher button {
        flex: 0 0 auto !important;
        padding: 0.4rem 0.9rem !important;
        font-size: 0.78rem !important;
    }
    .doc-card {
        display: grid !important;
        grid-template-columns: 44px 1fr;
        column-gap: 0.85rem;
        row-gap: 0.15rem;
        align-items: center;
        text-align: left !important;
        padding: 0.85rem 1rem !important;
    }
    .doc-avatar {
        grid-column: 1;
        grid-row: 1 / 4;
        width: 44px !important;
        height: 44px !important;
        font-size: 0.85rem !important;
        margin: 0 !important;
    }
    .doc-card > .fw-bold,
    .doc-info {
        grid-column: 2;
        margin-bottom: 0 !important;
    }
    .doc-spec {
        grid-column: 2;
        justify-self: start;
        margin-bottom: 0.1rem !important;
        padding: 0.15rem 0.55rem !important;
        font-size: 0.68rem !important;
    }
    .doc-schedule {
        grid-column: 2;
        border-top: none !important;
        padding-top: 0 !important;
        font-size: 0.75rem !important;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-vela sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="landing.php" style="color: var(--vela-dark); letter-spacing: 0.04em;">
            <img src="assets/img/logo-vela.webp" alt="Logo VELA" style="height: 30px;">
            <span>VELA</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-lg-2 my-2 my-lg-0">
                <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Sistem</a></li>
                <li class="nav-item"><a class="nav-link" href="#dokter">Jadwal Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= $sudah_login ? 'index.php' : 'auth/login.php'; ?>" class="btn btn-pill-outline">
                    <?= $sudah_login ? 'Dashboard' : 'Login'; ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section id="beranda" class="hero-wrap section-layer">
    <div class="hero-blob-bg d-none d-lg-block"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <h1 class="hero-title mb-3">
                    Klinik &amp; Apotek<br>Terpadu.
                </h1>
                <div class="accent-line mb-3"></div>
                <p class="text-muted mb-4" style="font-size: 0.96rem; line-height: 1.65;">
                    Layanan kesehatan modern dengan <?= $total_dokter; ?> dokter aktif dan pencatatan rekam medis terintegrasi untuk pelayanan yang lebih cepat.
                </p>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#dokter" class="btn btn-pill-vela">Lihat Jadwal Dokter</a>
                    <a href="<?= $sudah_login ? 'index.php' : 'auth/login.php'; ?>" class="text-decoration-none fw-semibold small" style="color: var(--vela-primary);">
                        Masuk Staf <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-visual-frame p-4">
                    <!-- Ganti blok ini dengan <img src="assets/img/hero-klinik.jpg" alt="Klinik VELA"> jika sudah punya foto asli -->
                    <div class="text-center p-4">
                        <div class="bg-white rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center mb-3" style="width: 96px; height: 96px;">
                            <img src="assets/img/logo-vela.webp" alt="VELA" style="height: 54px; width: auto;">
                        </div>
                        <div class="row g-3 justify-content-center mt-2" style="max-width: 420px; margin: 0 auto;">
                            <div class="col-4">
                                <div class="bg-white rounded-3 py-2 px-3 shadow-sm">
                                    <div class="fw-bold fs-4" style="color: var(--vela-primary);"><?= $total_pasien; ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Pasien</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-white rounded-3 py-2 px-3 shadow-sm">
                                    <div class="fw-bold fs-4" style="color: var(--vela-primary);"><?= $total_dokter; ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Dokter</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-white rounded-3 py-2 px-3 shadow-sm">
                                    <div class="fw-bold fs-4" style="color: var(--vela-primary);"><?= $total_pemeriksaan; ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Periksa</div>
                                </div>
                            </div>
                        </div>
                        <div class="small text-muted mt-3">
                            <i class="bi bi-clock me-1"></i> Senin &ndash; Sabtu &bull; 08:00 &ndash; 20:00 WIB
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Utama (Clean Icon Grid) -->
<section id="layanan" class="section-soft section-layer">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Layanan Kesehatan Praktis &amp; Terorganisir</h2>
            <div class="accent-line mx-auto"></div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-4">
                <div class="feat-item">
                    <div class="feat-icon-box"><i class="bi bi-journal-medical"></i></div>
                    <div class="feat-label">Pencatatan Rekam Medis</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="feat-item">
                    <div class="feat-icon-box"><i class="bi bi-chat-square-heart"></i></div>
                    <div class="feat-label">Konsultasi Dokter Spesialis</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="feat-item">
                    <div class="feat-icon-box"><i class="bi bi-calendar2-check"></i></div>
                    <div class="feat-label">Jadwal Praktik Real-Time</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="feat-item">
                    <div class="feat-icon-box"><i class="bi bi-sliders"></i></div>
                    <div class="feat-label">Dashboard Manajemen</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="feat-item">
                    <div class="feat-icon-box"><i class="bi bi-capsule-pill"></i></div>
                    <div class="feat-label">Integrasi Klinik &amp; Apotek</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Terintegrasi (Staggered Floating Tiles) -->
<section id="fitur" class="section-layer">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="row g-3 align-items-center">
                    <div class="col-6">
                        <div class="float-tile mb-3">
                            <i class="bi bi-calendar-event" style="color: var(--vela-primary);"></i>
                            <div class="fw-semibold small">Jadwal Teratur</div>
                        </div>
                        <div class="float-tile ms-md-4">
                            <i class="bi bi-clipboard2-check" style="color: var(--vela-primary);"></i>
                            <div class="fw-semibold small">Standar ICD-10</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-tile solid mt-4">
                            <i class="bi bi-shield-check"></i>
                            <div class="fw-semibold small">Data Aman &amp; Terkendali</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-2">Satu Sistem Terintegrasi</h2>
                <div class="accent-line mb-3"></div>
                <p class="text-muted mb-4" style="font-size: 0.94rem; line-height: 1.7;">
                    VELA menghubungkan proses pendaftaran pasien, pemeriksaan dokter, hingga laporan kunjungan dalam satu alur kerja yang aman dan mudah digunakan oleh seluruh staf klinik.
                </p>
                <div class="row">
                    <div class="col-sm-6">
                        <ul class="list-unstyled checklist-vela mb-0">
                            <li><i class="bi bi-check2"></i> Nomor Rekam Medis Otomatis</li>
                            <li><i class="bi bi-check2"></i> Riwayat Pemeriksaan Pasien</li>
                            <li><i class="bi bi-check2"></i> Hak Akses Multi-Role</li>
                        </ul>
                    </div>
                    <div class="col-sm-6">
                        <ul class="list-unstyled checklist-vela mb-0">
                            <li><i class="bi bi-check2"></i> Master Diagnosis ICD-10</li>
                            <li><i class="bi bi-check2"></i> Filter Laporan per Tanggal</li>
                            <li><i class="bi bi-check2"></i> Cetak Laporan Siap PDF</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jadwal Dokter (Pill Switcher + Clean Cards) -->
<section id="dokter" class="section-layer">
    <div class="container py-3">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-2">Jadwal Praktik Dokter</h2>
            <p class="text-muted small mb-4">Pilih spesialisasi di bawah untuk melihat jadwal dokter yang tersedia.</p>

            <?php if (!empty($spesialisasi_list)): ?>
                <div class="pill-switcher" id="filterSpesialisasi">
                    <button type="button" class="active" data-filter="all">Semua</button>
                    <?php foreach ($spesialisasi_list as $sp): ?>
                        <button type="button" data-filter="<?= htmlspecialchars(strtolower($sp)); ?>">
                            <?= htmlspecialchars($sp); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="row g-3 mt-2" id="gridDokter">
            <?php if (!empty($dokter_rows)): ?>
                <?php foreach ($dokter_rows as $d): ?>
                    <div class="col-sm-6 col-lg-4 dokter-item" data-spesialisasi="<?= htmlspecialchars(strtolower(trim($d['spesialisasi']))); ?>">
                        <div class="doc-card">
                            <div class="doc-avatar">
                                <?= htmlspecialchars(inisialDokter($d['nama'])); ?>
                            </div>
                            <div class="fw-bold mb-1" style="font-size: 0.98rem;">
                                <?= htmlspecialchars($d['nama']); ?>
                            </div>
                            <span class="doc-spec"><?= htmlspecialchars($d['spesialisasi']); ?></span>
                            <div class="doc-schedule">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?= htmlspecialchars($d['jadwal_praktik'] ?? 'Hubungi administrasi'); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">Belum ada data jadwal dokter.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Bottom CTA Capsule & Light Footer -->
<footer id="kontak" class="footer-wave-bg">
    <div class="container">
        <div class="cta-capsule">
            <div class="fw-bold fs-5">Dashboard Staf VELA</div>
            <a href="<?= $sudah_login ? 'index.php' : 'auth/login.php'; ?>"
               class="btn btn-light rounded-pill px-4 py-2 fw-semibold small" style="color: var(--vela-primary);">
                <?= $sudah_login ? 'Buka Dashboard' : 'Masuk ke Sistem'; ?>
            </a>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 border-bottom" style="border-color: #d9e6e3 !important;">
            <div>
                <div class="d-flex align-items-center gap-2 fw-bold mb-1" style="color: var(--vela-dark);">
                    <img src="assets/img/logo-vela.webp" alt="Logo VELA" style="height: 26px;">
                    <span>VELA</span>
                </div>
                <div class="small text-muted">Sumatera Utara, Indonesia &bull; Telp: (061) 123-4567</div>
            </div>
            <div class="d-flex flex-wrap gap-3 small">
                <a href="#beranda" class="text-muted text-decoration-none">Beranda</a>
                <a href="#layanan" class="text-muted text-decoration-none">Layanan</a>
                <a href="#dokter" class="text-muted text-decoration-none">Jadwal Dokter</a>
            </div>
        </div>

        <div class="text-center small text-muted pt-3">
            &copy; <?= date('Y'); ?> VELA &mdash; Klinik &amp; Apotek Terintegrasi. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('#filterSpesialisasi button').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#filterSpesialisasi button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.filter;
        document.querySelectorAll('.dokter-item').forEach(card => {
            const sp = card.dataset.spesialisasi;
            card.style.display = (filter === 'all' || sp === filter) ? '' : 'none';
        });
    });
});
</script>
</body>
</html>
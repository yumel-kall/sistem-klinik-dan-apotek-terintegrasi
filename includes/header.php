<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

// Deteksi path relatif otomatis (root vs folder pages/)
$self_norm = str_replace('\\', '/', $_SERVER['PHP_SELF']);
$in_sub = str_contains($self_norm, '/pages/') || str_contains($self_norm, '/dashboard/');
$base = $in_sub ? '../' : '';
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'staff';
$nama_user = $_SESSION['nama'] ?? 'Staf';
$inisial_user = strtoupper(substr(trim($nama_user), 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Dashboard'); ?> &mdash; VELA Klinik &amp; Apotek</title>
    <link rel="icon" type="image/webp" href="<?= $base; ?>assets/img/logo-vela.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --vela-dark: #063834;
            --vela-primary: #0f766e;
            --vela-soft: #e6f4f1;
            --vela-bg: #f6f8f7;
            --vela-text: #142826;
            --vela-muted: #647b78;
            --vela-border: #e2ebe8;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--vela-bg);
            color: var(--vela-text);
            min-height: 100svh;
            display: flex;
            flex-direction: column;
        }
        /* Top Navbar */
        .vela-topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--vela-border);
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .vela-nav-link {
            color: var(--vela-muted);
            font-size: 0.86rem;
            font-weight: 500;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .vela-nav-link:hover {
            background: var(--vela-bg);
            color: var(--vela-text);
        }
        .vela-nav-link.active {
            background: var(--vela-soft);
            color: var(--vela-primary);
            font-weight: 600;
        }
        .vela-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--vela-primary);
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Panel & Card bersih */
        .vela-card {
            background: #fff;
            border: 1px solid var(--vela-border);
            border-radius: 12px;
        }
        .btn-vela {
            background: var(--vela-primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
        }
        .btn-vela:hover {
            background: var(--vela-dark);
            color: #fff;
        }
        .vela-main {
            flex: 1 0 auto;
            padding: 1.75rem 0 2.5rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg vela-topbar py-2">
    <div class="container-xl">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold me-4" href="<?= $base; ?>index.php" style="color: var(--vela-dark); letter-spacing: 0.04em;">
            <img src="<?= $base; ?>assets/img/logo-vela.webp" alt="VELA" style="height: 28px;">
            <span>VELA</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#velaTopMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="velaTopMenu">
                        <div class="navbar-nav me-auto gap-1 my-2 my-lg-0">
                <?php if ($role === 'super_admin'): ?>
                    <a class="vela-nav-link <?= $current_page === 'super_admin.php' ? 'active' : ''; ?>" href="<?= $base; ?>dashboard/super_admin.php">Dashboard</a>
                    <a class="vela-nav-link <?= $current_page === 'pasien.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pasien.php">Pasien</a>
                    <a class="vela-nav-link <?= $current_page === 'dokter.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/dokter.php">Dokter</a>
                    <a class="vela-nav-link <?= $current_page === 'diagnosis.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/diagnosis.php">ICD-10</a>
                    <a class="vela-nav-link <?= $current_page === 'pemeriksaan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pemeriksaan.php">Pemeriksaan</a>
                    <a class="vela-nav-link <?= $current_page === 'laporan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/laporan.php">Laporan</a>
                    <a class="vela-nav-link <?= $current_page === 'users.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/users.php">Users</a>
                <?php elseif ($role === 'admin_loket'): ?>
                    <a class="vela-nav-link <?= $current_page === 'admin_loket.php' ? 'active' : ''; ?>" href="<?= $base; ?>dashboard/admin_loket.php">Dashboard</a>
                    <a class="vela-nav-link <?= $current_page === 'pasien.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pasien.php">Pasien</a>
                    <a class="vela-nav-link <?= $current_page === 'pemeriksaan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pemeriksaan.php">Pemeriksaan</a>
                <?php elseif ($role === 'admin_kasir'): ?>
                    <a class="vela-nav-link <?= $current_page === 'admin_kasir.php' ? 'active' : ''; ?>" href="<?= $base; ?>dashboard/admin_kasir.php">Dashboard</a>
                    <a class="vela-nav-link <?= $current_page === 'laporan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/laporan.php">Laporan</a>
                    <a class="vela-nav-link <?= $current_page === 'pemeriksaan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pemeriksaan.php">Pemeriksaan</a>
                <?php elseif ($role === 'dokter'): ?>
                    <a class="vela-nav-link <?= $current_page === 'dokter.php' ? 'active' : ''; ?>" href="<?= $base; ?>dashboard/dokter.php">Dashboard</a>
                    <a class="vela-nav-link <?= $current_page === 'pemeriksaan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pemeriksaan.php">Pemeriksaan</a>
                    <a class="vela-nav-link <?= $current_page === 'pasien.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pasien.php">Pasien</a>
                <?php else: ?>
                    <a class="vela-nav-link <?= $current_page === 'apoteker.php' ? 'active' : ''; ?>" href="<?= $base; ?>dashboard/apoteker.php">Dashboard</a>
                    <a class="vela-nav-link <?= $current_page === 'pemeriksaan.php' ? 'active' : ''; ?>" href="<?= $base; ?>pages/pemeriksaan.php">Pemeriksaan</a>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center gap-3 pt-2 pt-lg-0 border-top border-lg-0" style="border-color: var(--vela-border) !important;">
                <div class="d-flex align-items-center gap-2">
                    <div class="vela-avatar"><?= htmlspecialchars($inisial_user); ?></div>
                    <div class="lh-sm">
                        <div class="fw-semibold" style="font-size: 0.84rem;"><?= htmlspecialchars($nama_user); ?></div>
                        <div class="text-muted text-capitalize" style="font-size: 0.72rem;"><?= htmlspecialchars(str_replace("_", " ", $role)); ?></div>
                    </div>
                </div>
                <a href="<?= $base; ?>auth/logout.php" class="btn btn-sm btn-outline-secondary rounded-2" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="vela-main">
    <div class="container-xl">
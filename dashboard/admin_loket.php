<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */
if (($_SESSION['role'] ?? '') !== 'admin_loket') {
    header("Location: ../index.php");
    exit;
}

$jml_pasien = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pasien"))['c'];
$antrean    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan WHERE status = 'Menunggu'"))['c'];

$page_title = 'Dashboard Admin Loket';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Admin Loket</h4>
        <p class="text-muted small mb-0">Pendaftaran pasien baru dan pengelolaan antrean klinik.</p>
    </div>
    <a href="../pages/pasien.php" class="btn btn-sm btn-vela">Kelola Pasien</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Total Pasien Terdaftar</div><div class="fs-3 fw-bold mt-1"><?= $jml_pasien; ?></div></div></div>
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Antrean Menunggu</div><div class="fs-3 fw-bold mt-1"><?= $antrean; ?></div></div></div>
</div>

<div class="vela-card p-3">
    <div class="fw-semibold mb-2">Menu Loket</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="../pages/pasien.php" class="btn btn-sm btn-light border">Registrasi / Data Pasien</a>
        <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-light border">Antrean Pemeriksaan</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

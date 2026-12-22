<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */
if (($_SESSION['role'] ?? '') !== 'dokter') {
    header("Location: ../index.php");
    exit;
}

$menunggu = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan WHERE status = 'Menunggu'"))['c'];
$diperiksa = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan WHERE status = 'Diperiksa'"))['c'];

$page_title = 'Dashboard Dokter';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Dokter</h4>
        <p class="text-muted small mb-0">Daftar antrean pasien dan pencatatan diagnosis ICD-10.</p>
    </div>
    <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-vela">Mulai Pemeriksaan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Menunggu Diperiksa</div><div class="fs-3 fw-bold mt-1"><?= $menunggu; ?></div></div></div>
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Sedang Diperiksa</div><div class="fs-3 fw-bold mt-1"><?= $diperiksa; ?></div></div></div>
</div>

<div class="vela-card p-3">
    <div class="fw-semibold mb-2">Menu Dokter</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-light border">Antrean &amp; Pemeriksaan</a>
        <a href="../pages/pasien.php" class="btn btn-sm btn-light border">Rekam Medis Pasien</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */
if (($_SESSION['role'] ?? '') !== 'super_admin') {
    header("Location: ../index.php");
    exit;
}

$jml_pasien  = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pasien"))['c'];
$jml_dokter  = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM dokter"))['c'];
$jml_periksa = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan"))['c'];
$jml_user    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];

$page_title = 'Dashboard Super Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Super Admin</h4>
        <p class="text-muted small mb-0">Ringkasan operasional penuh klinik &amp; apotek VELA.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="../pages/users.php" class="btn btn-sm btn-outline-secondary">Kelola Users</a>
        <a href="../pages/laporan.php" class="btn btn-sm btn-vela">Lihat Laporan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="vela-card p-3"><div class="small text-muted">Total Pasien</div><div class="fs-3 fw-bold mt-1"><?= $jml_pasien; ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="vela-card p-3"><div class="small text-muted">Total Dokter</div><div class="fs-3 fw-bold mt-1"><?= $jml_dokter; ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="vela-card p-3"><div class="small text-muted">Pemeriksaan</div><div class="fs-3 fw-bold mt-1"><?= $jml_periksa; ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="vela-card p-3"><div class="small text-muted">Total Akun</div><div class="fs-3 fw-bold mt-1"><?= $jml_user; ?></div></div></div>
</div>

<div class="vela-card p-3">
    <div class="fw-semibold mb-2">Akses Cepat Master Data</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="../pages/pasien.php" class="btn btn-sm btn-light border">Data Pasien</a>
        <a href="../pages/dokter.php" class="btn btn-sm btn-light border">Data Dokter</a>
        <a href="../pages/diagnosis.php" class="btn btn-sm btn-light border">Diagnosis ICD-10</a>
        <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-light border">Pemeriksaan</a>
        <a href="../pages/users.php" class="btn btn-sm btn-light border">Manajemen Users</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

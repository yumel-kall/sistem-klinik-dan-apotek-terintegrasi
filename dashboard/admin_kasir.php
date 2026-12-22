<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */
if (($_SESSION['role'] ?? '') !== 'admin_kasir') {
    header("Location: ../index.php");
    exit;
}

$jml_periksa = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan"))['c'];
$jml_selesai = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan WHERE status = 'Selesai'"))['c'];

$page_title = 'Dashboard Admin Kasir';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Admin Kasir</h4>
        <p class="text-muted small mb-0">Rekap transaksi kunjungan dan cetak laporan klinik.</p>
    </div>
    <a href="../pages/laporan.php" class="btn btn-sm btn-vela">Buka Laporan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Total Kunjungan</div><div class="fs-3 fw-bold mt-1"><?= $jml_periksa; ?></div></div></div>
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Status Selesai</div><div class="fs-3 fw-bold mt-1"><?= $jml_selesai; ?></div></div></div>
</div>

<div class="vela-card p-3">
    <div class="fw-semibold mb-2">Menu Kasir</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="../pages/laporan.php" class="btn btn-sm btn-light border">Laporan &amp; Cetak</a>
        <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-light border">Data Pemeriksaan</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

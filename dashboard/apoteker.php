<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */
if (($_SESSION['role'] ?? '') !== 'apoteker') {
    header("Location: ../index.php");
    exit;
}

$jml_periksa = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pemeriksaan"))['c'];

$page_title = 'Dashboard Apoteker';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Apoteker</h4>
        <p class="text-muted small mb-0">Pantau hasil pemeriksaan dan tindak lanjut layanan apotek.</p>
    </div>
    <a href="../pages/pemeriksaan.php" class="btn btn-sm btn-vela">Lihat Pemeriksaan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="vela-card p-3"><div class="small text-muted">Total Data Pemeriksaan</div><div class="fs-3 fw-bold mt-1"><?= $jml_periksa; ?></div></div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$tgl_awal      = trim($_GET['tgl_awal'] ?? '');
$tgl_akhir     = trim($_GET['tgl_akhir'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

$sql = "SELECT pr.id_pemeriksaan, pr.tanggal_periksa, pr.keluhan, pr.catatan_dokter, pr.status,
               p.no_rm, p.nama_lengkap AS nama_pasien,
               u.nama AS nama_dokter, d.kode_icd, d.nama_diagnosis
        FROM pemeriksaan pr
        JOIN pasien p ON pr.id_pasien = p.id_pasien
        JOIN dokter dk ON pr.id_dokter = dk.id_dokter
        JOIN users u ON dk.id_user = u.id_user
        LEFT JOIN pemeriksaan_diagnosis pd ON pr.id_pemeriksaan = pd.id_pemeriksaan AND pd.jenis_diagnosis = 'utama'
        LEFT JOIN diagnosis d ON pd.id_diagnosis = d.id_diagnosis
        WHERE 1=1";

$params = [];
$types = "";

if ($tgl_awal !== '') {
    $sql .= " AND DATE(pr.tanggal_periksa) >= ?";
    $params[] = $tgl_awal;
    $types .= "s";
}
if ($tgl_akhir !== '') {
    $sql .= " AND DATE(pr.tanggal_periksa) <= ?";
    $params[] = $tgl_akhir;
    $types .= "s";
}
if (in_array($filter_status, ['menunggu', 'diperiksa', 'selesai', 'batal'])) {
    $sql .= " AND pr.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

$sql .= " ORDER BY pr.tanggal_periksa DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Hitung ringkasan
$rekap = ['total' => count($rows), 'menunggu' => 0, 'diperiksa' => 0, 'selesai' => 0, 'batal' => 0];
foreach ($rows as $r) {
    if (isset($rekap[$r['status']])) {
        $rekap[$r['status']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemeriksaan - Sistem Klinik & Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">Klinik & Apotek</a>
        <div class="d-flex align-items-center text-white gap-3">
            <a href="../index.php" class="text-white text-decoration-none small">Dashboard</a>
            <span class="small"><?= htmlspecialchars($_SESSION['nama']); ?> (<?= htmlspecialchars($_SESSION['role']); ?>)</span>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Laporan Pemeriksaan Klinik</h4>
            <div class="text-muted small">
                Periode:
                <?= $tgl_awal ? htmlspecialchars($tgl_awal) : 'Awal'; ?> s/d
                <?= $tgl_akhir ? htmlspecialchars($tgl_akhir) : 'Sekarang'; ?>
            </div>
        </div>
        <button onclick="window.print()" class="btn btn-success btn-sm no-print">Cetak / PDF</button>
    </div>

    <!-- Filter Tanggal & Status -->
    <form method="GET" class="row g-2 mb-3 no-print">
        <div class="col-md-3">
            <label class="form-label small mb-0">Dari Tanggal</label>
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_awal); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_akhir); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['menunggu', 'diperiksa', 'selesai', 'batal'] as $st): ?>
                    <option value="<?= $st; ?>" <?= $filter_status === $st ? 'selected' : ''; ?>><?= ucfirst($st); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
            <a href="laporan.php" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>

    <!-- Ringkasan -->
    <div class="row g-2 mb-3 text-center">
        <div class="col"><div class="card border-0 shadow-sm py-2"><div class="small text-muted">Total</div><div class="fw-bold"><?= $rekap['total']; ?></div></div></div>
        <div class="col"><div class="card border-0 shadow-sm py-2"><div class="small text-muted">Menunggu</div><div class="fw-bold text-secondary"><?= $rekap['menunggu']; ?></div></div></div>
        <div class="col"><div class="card border-0 shadow-sm py-2"><div class="small text-muted">Diperiksa</div><div class="fw-bold text-warning"><?= $rekap['diperiksa']; ?></div></div></div>
        <div class="col"><div class="card border-0 shadow-sm py-2"><div class="small text-muted">Selesai</div><div class="fw-bold text-success"><?= $rekap['selesai']; ?></div></div></div>
        <div class="col"><div class="card border-0 shadow-sm py-2"><div class="small text-muted">Batal</div><div class="fw-bold text-danger"><?= $rekap['batal']; ?></div></div></div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Diagnosis Utama</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($rows as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($row['tanggal_periksa'])); ?></td>
                            <td><?= htmlspecialchars($row['no_rm']); ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                            <td><?= htmlspecialchars($row['keluhan']); ?></td>
                            <td><?= $row['kode_icd'] ? htmlspecialchars($row['kode_icd'] . ' - ' . $row['nama_diagnosis']) : '-'; ?></td>
                            <td><?= ucfirst(htmlspecialchars($row['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data pemeriksaan pada filter yang dipilih.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
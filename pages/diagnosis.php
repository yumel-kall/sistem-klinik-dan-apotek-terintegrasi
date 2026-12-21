<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";
$tipe_pesan = "success";

// PROSES TAMBAH & EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi           = $_POST['aksi'] ?? '';
    $id_diagnosis   = (int) ($_POST['id_diagnosis'] ?? 0);
    $kode_icd       = strtoupper(trim($_POST['kode_icd'] ?? ''));
    $nama_diagnosis = trim($_POST['nama_diagnosis'] ?? '');
    $deskripsi      = trim($_POST['deskripsi'] ?? '');

    if ($kode_icd === '' || $nama_diagnosis === '') {
        $pesan = "Kode ICD dan Nama Diagnosis wajib diisi.";
        $tipe_pesan = "danger";
    } else {
        $deskripsi_val = ($deskripsi === '') ? null : $deskripsi;

        if ($aksi === 'tambah') {
            $stmt = mysqli_prepare($conn, "INSERT INTO diagnosis (kode_icd, nama_diagnosis, deskripsi) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $kode_icd, $nama_diagnosis, $deskripsi_val);

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Data diagnosis berhasil ditambahkan.";
            } else {
                $pesan = (mysqli_errno($conn) == 1062)
                    ? "Kode ICD sudah terdaftar, gunakan kode lain."
                    : "Gagal menambah data: " . mysqli_error($conn);
                $tipe_pesan = "danger";
            }
            mysqli_stmt_close($stmt);
        } elseif ($aksi === 'edit' && $id_diagnosis > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE diagnosis SET kode_icd=?, nama_diagnosis=?, deskripsi=? WHERE id_diagnosis=?");
            mysqli_stmt_bind_param($stmt, "sssi", $kode_icd, $nama_diagnosis, $deskripsi_val, $id_diagnosis);

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Data diagnosis berhasil diperbarui.";
            } else {
                $pesan = (mysqli_errno($conn) == 1062)
                    ? "Kode ICD sudah dipakai diagnosis lain."
                    : "Gagal mengubah data: " . mysqli_error($conn);
                $tipe_pesan = "danger";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM diagnosis WHERE id_diagnosis = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data diagnosis berhasil dihapus.";
    } else {
        $pesan = (mysqli_errno($conn) == 1451)
            ? "Diagnosis tidak bisa dihapus karena sedang digunakan pada data pemeriksaan."
            : "Gagal menghapus data: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
    mysqli_stmt_close($stmt);
}

// PENCARIAN & AMBIL DATA
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $keyword = "%{$cari}%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM diagnosis WHERE kode_icd LIKE ? OR nama_diagnosis LIKE ? OR deskripsi LIKE ? ORDER BY kode_icd ASC");
    mysqli_stmt_bind_param($stmt, "sss", $keyword, $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM diagnosis ORDER BY id_diagnosis DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diagnosis - Sistem Klinik & Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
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
        <h4 class="mb-0">Master Diagnosis (ICD-10)</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Diagnosis</button>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars($pesan); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Pencarian -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari kode ICD atau nama diagnosis..." value="<?= htmlspecialchars($cari); ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="diagnosis.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode ICD</th>
                        <th>Nama Diagnosis</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['kode_icd']); ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama_diagnosis']); ?></td>
                            <td><?= htmlspecialchars($row['deskripsi'] ?? '-'); ?></td>
                            <td class="text-center text-nowrap">
                                <button class="btn btn-warning btn-sm py-0 px-2"
                                    onclick="isiModalEdit(
                                        <?= (int)$row['id_diagnosis']; ?>,
                                        '<?= htmlspecialchars($row['kode_icd'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['nama_diagnosis'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars(str_replace(["\r","\n"], ' ', $row['deskripsi'] ?? ''), ENT_QUOTES); ?>'
                                    )"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                                <a href="diagnosis.php?hapus=<?= (int)$row['id_diagnosis']; ?>"
                                   class="btn btn-danger btn-sm py-0 px-2"
                                   onclick="return confirm('Yakin ingin menghapus diagnosis ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no === 1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Data diagnosis tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="aksi" value="tambah">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Master Diagnosis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Kode ICD *</label>
                    <input type="text" name="kode_icd" class="form-control form-control-sm" placeholder="Contoh: J06.9" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Nama Diagnosis *</label>
                    <input type="text" name="nama_diagnosis" class="form-control form-control-sm" placeholder="Contoh: ISPA Akut" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id_diagnosis" id="edit_id">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Master Diagnosis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Kode ICD *</label>
                    <input type="text" name="kode_icd" id="edit_kode" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Nama Diagnosis *</label>
                    <input type="text" name="nama_diagnosis" id="edit_nama" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control form-control-sm" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning btn-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function isiModalEdit(id, kode, nama, deskripsi) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi;
}
</script>
</body>
</html>
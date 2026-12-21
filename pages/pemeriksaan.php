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
    $id_pemeriksaan = (int) ($_POST['id_pemeriksaan'] ?? 0);
    $id_pasien      = (int) ($_POST['id_pasien'] ?? 0);
    $id_dokter      = (int) ($_POST['id_dokter'] ?? 0);
    $tanggal_periksa = trim($_POST['tanggal_periksa'] ?? '');
    $keluhan        = trim($_POST['keluhan'] ?? '');
    $catatan_dokter = trim($_POST['catatan_dokter'] ?? '');
    $status         = $_POST['status'] ?? 'menunggu';
    $id_diagnosis   = (int) ($_POST['id_diagnosis'] ?? 0);

    $status_valid = ['menunggu', 'diperiksa', 'selesai', 'batal'];

    if ($id_pasien <= 0 || $id_dokter <= 0 || $keluhan === '' || !in_array($status, $status_valid)) {
        $pesan = "Pasien, Dokter, Keluhan, dan Status wajib diisi dengan benar.";
        $tipe_pesan = "danger";
    } else {
        $tgl_val = ($tanggal_periksa !== '') ? str_replace('T', ' ', $tanggal_periksa) : date('Y-m-d H:i:s');
        $catatan_val = ($catatan_dokter === '') ? null : $catatan_dokter;

        if ($aksi === 'tambah') {
            mysqli_begin_transaction($conn);
            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO pemeriksaan (id_pasien, id_dokter, tanggal_periksa, keluhan, catatan_dokter, status) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iissss", $id_pasien, $id_dokter, $tgl_val, $keluhan, $catatan_val, $status);
                mysqli_stmt_execute($stmt);
                $new_id = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt);

                if ($id_diagnosis > 0) {
                    $stmt_d = mysqli_prepare($conn, "INSERT INTO pemeriksaan_diagnosis (id_pemeriksaan, id_diagnosis, jenis_diagnosis) VALUES (?, ?, 'utama')");
                    mysqli_stmt_bind_param($stmt_d, "ii", $new_id, $id_diagnosis);
                    mysqli_stmt_execute($stmt_d);
                    mysqli_stmt_close($stmt_d);
                }

                mysqli_commit($conn);
                $pesan = "Data pemeriksaan berhasil ditambahkan.";
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $pesan = "Gagal menambah pemeriksaan: " . $e->getMessage();
                $tipe_pesan = "danger";
            }
        } elseif ($aksi === 'edit' && $id_pemeriksaan > 0) {
            mysqli_begin_transaction($conn);
            try {
                $stmt = mysqli_prepare($conn, "UPDATE pemeriksaan SET id_pasien=?, id_dokter=?, tanggal_periksa=?, keluhan=?, catatan_dokter=?, status=? WHERE id_pemeriksaan=?");
                mysqli_stmt_bind_param($stmt, "iissssi", $id_pasien, $id_dokter, $tgl_val, $keluhan, $catatan_val, $status, $id_pemeriksaan);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Perbarui diagnosis utama
                $stmt_del = mysqli_prepare($conn, "DELETE FROM pemeriksaan_diagnosis WHERE id_pemeriksaan=? AND jenis_diagnosis='utama'");
                mysqli_stmt_bind_param($stmt_del, "i", $id_pemeriksaan);
                mysqli_stmt_execute($stmt_del);
                mysqli_stmt_close($stmt_del);

                if ($id_diagnosis > 0) {
                    $stmt_d = mysqli_prepare($conn, "INSERT INTO pemeriksaan_diagnosis (id_pemeriksaan, id_diagnosis, jenis_diagnosis) VALUES (?, ?, 'utama')");
                    mysqli_stmt_bind_param($stmt_d, "ii", $id_pemeriksaan, $id_diagnosis);
                    mysqli_stmt_execute($stmt_d);
                    mysqli_stmt_close($stmt_d);
                }

                mysqli_commit($conn);
                $pesan = "Data pemeriksaan berhasil diperbarui.";
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $pesan = "Gagal mengubah pemeriksaan: " . $e->getMessage();
                $tipe_pesan = "danger";
            }
        }
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM pemeriksaan WHERE id_pemeriksaan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data pemeriksaan berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus data: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
    mysqli_stmt_close($stmt);
}

// FILTER & PENCARIAN
$cari = trim($_GET['cari'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

$sql = "SELECT pr.*, p.no_rm, p.nama_lengkap AS nama_pasien, u.nama AS nama_dokter,
               pd.id_diagnosis, d.kode_icd, d.nama_diagnosis
        FROM pemeriksaan pr
        JOIN pasien p ON pr.id_pasien = p.id_pasien
        JOIN dokter dk ON pr.id_dokter = dk.id_dokter
        JOIN users u ON dk.id_user = u.id_user
        LEFT JOIN pemeriksaan_diagnosis pd ON pr.id_pemeriksaan = pd.id_pemeriksaan AND pd.jenis_diagnosis = 'utama'
        LEFT JOIN diagnosis d ON pd.id_diagnosis = d.id_diagnosis
        WHERE 1=1";

$params = [];
$types = "";

if ($cari !== '') {
    $sql .= " AND (p.nama_lengkap LIKE ? OR p.no_rm LIKE ? OR u.nama LIKE ? OR pr.keluhan LIKE ?)";
    $kw = "%{$cari}%";
    array_push($params, $kw, $kw, $kw, $kw);
    $types .= "ssss";
}

if (in_array($filter_status, ['menunggu', 'diperiksa', 'selesai', 'batal'])) {
    $sql .= " AND pr.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

$sql .= " ORDER BY pr.id_pemeriksaan DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Data dropdown
$list_pasien    = mysqli_query($conn, "SELECT id_pasien, no_rm, nama_lengkap FROM pasien ORDER BY nama_lengkap ASC");
$list_dokter    = mysqli_query($conn, "SELECT d.id_dokter, u.nama, d.spesialisasi FROM dokter d JOIN users u ON d.id_user = u.id_user ORDER BY u.nama ASC");
$list_diagnosis = mysqli_query($conn, "SELECT id_diagnosis, kode_icd, nama_diagnosis FROM diagnosis ORDER BY kode_icd ASC");

$arr_pasien = mysqli_fetch_all($list_pasien, MYSQLI_ASSOC);
$arr_dokter = mysqli_fetch_all($list_dokter, MYSQLI_ASSOC);
$arr_diag   = mysqli_fetch_all($list_diagnosis, MYSQLI_ASSOC);

function badgeStatus($status) {
    return match ($status) {
        'menunggu'  => 'bg-secondary',
        'diperiksa' => 'bg-warning text-dark',
        'selesai'   => 'bg-success',
        'batal'     => 'bg-danger',
        default     => 'bg-light text-dark'
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan - Sistem Klinik & Apotek</title>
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
        <h4 class="mb-0">Data Pemeriksaan</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Pemeriksaan</button>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars($pesan); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Pencarian & Filter Status -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari pasien, dokter, atau keluhan..." value="<?= htmlspecialchars($cari); ?>">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['menunggu','diperiksa','selesai','batal'] as $st): ?>
                    <option value="<?= $st; ?>" <?= $filter_status === $st ? 'selected' : ''; ?>><?= ucfirst($st); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if ($cari !== '' || $filter_status !== ''): ?>
                <a href="pemeriksaan.php" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Diagnosis Utama</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="text-nowrap"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($row['tanggal_periksa']))); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_pasien']); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['no_rm']); ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                            <td><?= htmlspecialchars($row['keluhan']); ?></td>
                            <td>
                                <?php if ($row['kode_icd']): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($row['kode_icd']); ?></span>
                                    <?= htmlspecialchars($row['nama_diagnosis']); ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= badgeStatus($row['status']); ?>"><?= ucfirst($row['status']); ?></span></td>
                            <td class="text-center text-nowrap">
                                <button class="btn btn-warning btn-sm py-0 px-2"
                                    onclick="isiModalEdit(
                                        <?= (int)$row['id_pemeriksaan']; ?>,
                                        <?= (int)$row['id_pasien']; ?>,
                                        <?= (int)$row['id_dokter']; ?>,
                                        '<?= date('Y-m-d\TH:i', strtotime($row['tanggal_periksa'])); ?>',
                                        '<?= htmlspecialchars(str_replace(["\r","\n"], ' ', $row['keluhan']), ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars(str_replace(["\r","\n"], ' ', $row['catatan_dokter'] ?? ''), ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['status'], ENT_QUOTES); ?>',
                                        <?= (int)($row['id_diagnosis'] ?? 0); ?>
                                    )"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                                <a href="pemeriksaan.php?hapus=<?= (int)$row['id_pemeriksaan']; ?>"
                                   class="btn btn-danger btn-sm py-0 px-2"
                                   onclick="return confirm('Yakin ingin menghapus data pemeriksaan ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no === 1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Data pemeriksaan tidak ditemukan.</td>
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
                <h6 class="modal-title fw-bold">Tambah Pemeriksaan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Pasien *</label>
                    <select name="id_pasien" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php foreach ($arr_pasien as $p): ?>
                            <option value="<?= $p['id_pasien']; ?>"><?= htmlspecialchars($p['no_rm'] . ' - ' . $p['nama_lengkap']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Dokter *</label>
                    <select name="id_dokter" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php foreach ($arr_dokter as $d): ?>
                            <option value="<?= $d['id_dokter']; ?>"><?= htmlspecialchars($d['nama'] . ' (' . $d['spesialisasi'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label class="form-label small">Tanggal & Jam *</label>
                        <input type="datetime-local" name="tanggal_periksa" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i'); ?>" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label small">Status *</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="menunggu">Menunggu</option>
                            <option value="diperiksa">Diperiksa</option>
                            <option value="selesai">Selesai</option>
                            <option value="batal">Batal</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Keluhan *</label>
                    <textarea name="keluhan" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Diagnosis Utama (Opsional)</label>
                    <select name="id_diagnosis" class="form-select form-select-sm">
                        <option value="0">-- Belum Ada Diagnosis --</option>
                        <?php foreach ($arr_diag as $dg): ?>
                            <option value="<?= $dg['id_diagnosis']; ?>"><?= htmlspecialchars($dg['kode_icd'] . ' - ' . $dg['nama_diagnosis']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Catatan Dokter</label>
                    <textarea name="catatan_dokter" class="form-control form-control-sm" rows="2"></textarea>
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
            <input type="hidden" name="id_pemeriksaan" id="edit_id">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Pemeriksaan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Pasien *</label>
                    <select name="id_pasien" id="edit_pasien" class="form-select form-select-sm" required>
                        <?php foreach ($arr_pasien as $p): ?>
                            <option value="<?= $p['id_pasien']; ?>"><?= htmlspecialchars($p['no_rm'] . ' - ' . $p['nama_lengkap']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Dokter *</label>
                    <select name="id_dokter" id="edit_dokter" class="form-select form-select-sm" required>
                        <?php foreach ($arr_dokter as $d): ?>
                            <option value="<?= $d['id_dokter']; ?>"><?= htmlspecialchars($d['nama'] . ' (' . $d['spesialisasi'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label class="form-label small">Tanggal & Jam *</label>
                        <input type="datetime-local" name="tanggal_periksa" id="edit_tgl" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label small">Status *</label>
                        <select name="status" id="edit_status" class="form-select form-select-sm" required>
                            <option value="menunggu">Menunggu</option>
                            <option value="diperiksa">Diperiksa</option>
                            <option value="selesai">Selesai</option>
                            <option value="batal">Batal</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Keluhan *</label>
                    <textarea name="keluhan" id="edit_keluhan" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Diagnosis Utama</label>
                    <select name="id_diagnosis" id="edit_diagnosis" class="form-select form-select-sm">
                        <option value="0">-- Belum Ada Diagnosis --</option>
                        <?php foreach ($arr_diag as $dg): ?>
                            <option value="<?= $dg['id_diagnosis']; ?>"><?= htmlspecialchars($dg['kode_icd'] . ' - ' . $dg['nama_diagnosis']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Catatan Dokter</label>
                    <textarea name="catatan_dokter" id="edit_catatan" class="form-control form-control-sm" rows="2"></textarea>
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
function isiModalEdit(id, pasien, dokter, tgl, keluhan, catatan, status, diagnosis) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_pasien').value = pasien;
    document.getElementById('edit_dokter').value = dokter;
    document.getElementById('edit_tgl').value = tgl;
    document.getElementById('edit_keluhan').value = keluhan;
    document.getElementById('edit_catatan').value = catatan;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_diagnosis').value = diagnosis;
}
</script>
</body>
</html>
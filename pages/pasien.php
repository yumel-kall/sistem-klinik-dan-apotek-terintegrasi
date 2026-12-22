<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = '';
$tipe_pesan = 'success';

// Proses Tambah / Edit Pasien
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi          = $_POST['aksi'] ?? '';
    $no_rm         = trim($_POST['no_rm'] ?? '');
    $nama_lengkap  = trim($_POST['nama_lengkap'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? 'L';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $no_hp         = trim($_POST['no_hp'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');

    if ($aksi === 'tambah') {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO pasien (no_rm, nama_lengkap, jenis_kelamin, tanggal_lahir, no_hp, alamat)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssss", $no_rm, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $no_hp, $alamat);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data pasien berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambahkan pasien: " . mysqli_stmt_error($stmt);
            $tipe_pesan = 'danger';
        }
        mysqli_stmt_close($stmt);
    } elseif ($aksi === 'edit') {
        $id_pasien = (int) ($_POST['id_pasien'] ?? 0);
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pasien
             SET no_rm = ?, nama_lengkap = ?, jenis_kelamin = ?, tanggal_lahir = ?, no_hp = ?, alamat = ?
             WHERE id_pasien = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssssssi", $no_rm, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $no_hp, $alamat, $id_pasien);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data pasien berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui pasien: " . mysqli_stmt_error($stmt);
            $tipe_pesan = 'danger';
        }
        mysqli_stmt_close($stmt);
    }
}

// Proses Hapus Pasien
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM pasien WHERE id_pasien = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);
    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data pasien berhasil dihapus.";
    } else {
        $pesan = "Pasien tidak bisa dihapus karena masih terkait data pemeriksaan.";
        $tipe_pesan = 'danger';
    }
    mysqli_stmt_close($stmt);
}

// Generator No. RM berikutnya otomatis
$q_max = mysqli_query($conn, "SELECT MAX(id_pasien) AS max_id FROM pasien");
$next_num = ((int) (mysqli_fetch_assoc($q_max)['max_id'] ?? 0)) + 1;
$auto_rm = 'RM-' . str_pad((string) $next_num, 4, '0', STR_PAD_LEFT);

// Pencarian & Ambil Data
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $like = "%{$cari}%";
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM pasien
         WHERE no_rm LIKE ? OR nama_lengkap LIKE ? OR no_hp LIKE ?
         ORDER BY id_pasien DESC"
    );
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $res = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id_pasien DESC");
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
}

$page_title = 'Data Pasien';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Pasien</h4>
        <p class="text-muted small mb-0">Kelola rekam medis dan kontak pasien klinik VELA.</p>
    </div>
    <button type="button" class="btn btn-vela d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modalTambahPasien">
        <i class="bi bi-plus-lg"></i> Tambah Pasien
    </button>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show small py-2 px-3 rounded-3" role="alert">
        <?= htmlspecialchars($pesan); ?>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="vela-card overflow-hidden">
    <div class="p-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="border-color: var(--vela-border) !important;">
        <form method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
            <input type="text" name="cari" class="form-control form-control-sm"
                   placeholder="Cari No. RM, nama, atau No. HP..."
                   value="<?= htmlspecialchars($cari); ?>">
            <button type="submit" class="btn btn-sm btn-outline-secondary px-3">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="pasien.php" class="btn btn-sm btn-light">Reset</a>
            <?php endif; ?>
        </form>
        <div class="small text-muted">Total: <strong><?= count($rows); ?></strong> pasien</div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. RM</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Tgl. Lahir</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th class="text-end pe-3" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $p): ?>
                        <tr>
                            <td class="ps-3 fw-semibold" style="color: var(--vela-primary);">
                                <?= htmlspecialchars($p['no_rm']); ?>
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($p['nama_lengkap']); ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $p['jenis_kelamin'] === 'L' ? 'bg-light text-dark border' : 'bg-light text-dark border'; ?>">
                                    <?= $p['jenis_kelamin'] === 'L' ? 'L' : 'P'; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($p['tanggal_lahir']); ?></td>
                            <td><?= htmlspecialchars($p['no_hp']); ?></td>
                            <td class="text-muted text-truncate" style="max-width: 220px;">
                                <?= htmlspecialchars($p['alamat']); ?>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border btn-edit-pasien"
                                        title="Edit"
                                        data-id="<?= (int) $p['id_pasien']; ?>"
                                        data-rm="<?= htmlspecialchars($p['no_rm']); ?>"
                                        data-nama="<?= htmlspecialchars($p['nama_lengkap']); ?>"
                                        data-jk="<?= htmlspecialchars($p['jenis_kelamin']); ?>"
                                        data-tgl="<?= htmlspecialchars($p['tanggal_lahir']); ?>"
                                        data-hp="<?= htmlspecialchars($p['no_hp']); ?>"
                                        data-alamat="<?= htmlspecialchars($p['alamat']); ?>"
                                        data-bs-toggle="modal" data-bs-target="#modalEditPasien">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="pasien.php?hapus=<?= (int) $p['id_pasien']; ?>"
                                   class="btn btn-sm btn-light border text-danger"
                                   title="Hapus"
                                   onclick="return confirm('Hapus data pasien <?= htmlspecialchars(addslashes($p['nama_lengkap'])); ?>?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Data pasien tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Pasien -->
<div class="modal fade" id="modalTambahPasien" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow">
            <input type="hidden" name="aksi" value="tambah">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Pasien Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">No. RM</label>
                        <input type="text" name="no_rm" class="form-control form-control-sm" value="<?= htmlspecialchars($auto_rm); ?>" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select form-select-sm" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-vela">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pasien -->
<div class="modal fade" id="modalEditPasien" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id_pasien" id="edit_id_pasien">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Data Pasien</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">No. RM</label>
                        <input type="text" name="no_rm" id="edit_no_rm" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="edit_jenis_kelamin" class="form-select form-select-sm" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" id="edit_no_hp" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" id="edit_alamat" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-vela">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-edit-pasien').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_pasien').value = btn.dataset.id;
        document.getElementById('edit_no_rm').value = btn.dataset.rm;
        document.getElementById('edit_nama_lengkap').value = btn.dataset.nama;
        document.getElementById('edit_jenis_kelamin').value = btn.dataset.jk;
        document.getElementById('edit_tanggal_lahir').value = btn.dataset.tgl;
        document.getElementById('edit_no_hp').value = btn.dataset.hp;
        document.getElementById('edit_alamat').value = btn.dataset.alamat;
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
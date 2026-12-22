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

// Proses Tambah / Edit Dokter
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi           = $_POST['aksi'] ?? '';
    $spesialisasi   = trim($_POST['spesialisasi'] ?? '');
    $no_sip         = trim($_POST['no_sip'] ?? '');
    $jadwal_praktik = trim($_POST['jadwal_praktik'] ?? '');

    if ($aksi === 'tambah') {
        $id_user = (int) ($_POST['id_user'] ?? 0);
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO dokter (id_user, spesialisasi, no_sip, jadwal_praktik)
             VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "isss", $id_user, $spesialisasi, $no_sip, $jadwal_praktik);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data dokter berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambahkan dokter: " . mysqli_stmt_error($stmt);
            $tipe_pesan = 'danger';
        }
        mysqli_stmt_close($stmt);
    } elseif ($aksi === 'edit') {
        $id_dokter = (int) ($_POST['id_dokter'] ?? 0);
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE dokter
             SET spesialisasi = ?, no_sip = ?, jadwal_praktik = ?
             WHERE id_dokter = ?"
        );
        mysqli_stmt_bind_param($stmt, "sssi", $spesialisasi, $no_sip, $jadwal_praktik, $id_dokter);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data dokter berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui dokter: " . mysqli_stmt_error($stmt);
            $tipe_pesan = 'danger';
        }
        mysqli_stmt_close($stmt);
    }
}

// Proses Hapus Dokter
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM dokter WHERE id_dokter = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);
    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data dokter berhasil dihapus.";
    } else {
        $pesan = "Dokter tidak bisa dihapus karena masih terkait data pemeriksaan.";
        $tipe_pesan = 'danger';
    }
    mysqli_stmt_close($stmt);
}

// Akun user role dokter yang belum terdaftar di tabel dokter (untuk dropdown Tambah)
$q_avail = mysqli_query(
    $conn,
    "SELECT id_user, nama, username
     FROM users
     WHERE role = 'dokter'
       AND id_user NOT IN (SELECT id_user FROM dokter)
     ORDER BY nama ASC"
);
$avail_users = $q_avail ? mysqli_fetch_all($q_avail, MYSQLI_ASSOC) : [];

// Pencarian & Ambil Data Dokter
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $like = "%{$cari}%";
    $stmt = mysqli_prepare(
        $conn,
        "SELECT d.id_dokter, d.id_user, u.nama, u.username, d.spesialisasi, d.no_sip, d.jadwal_praktik
         FROM dokter d
         JOIN users u ON d.id_user = u.id_user
         WHERE u.nama LIKE ? OR d.spesialisasi LIKE ? OR d.no_sip LIKE ?
         ORDER BY u.nama ASC"
    );
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $res = mysqli_query(
        $conn,
        "SELECT d.id_dokter, d.id_user, u.nama, u.username, d.spesialisasi, d.no_sip, d.jadwal_praktik
         FROM dokter d
         JOIN users u ON d.id_user = u.id_user
         ORDER BY u.nama ASC"
    );
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
}

$page_title = 'Data Dokter';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Dokter</h4>
        <p class="text-muted small mb-0">Kelola spesialisasi, nomor SIP, dan jadwal praktik dokter.</p>
    </div>
    <button type="button" class="btn btn-vela d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modalTambahDokter">
        <i class="bi bi-plus-lg"></i> Tambah Dokter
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
                   placeholder="Cari nama, spesialisasi, atau No. SIP..."
                   value="<?= htmlspecialchars($cari); ?>">
            <button type="submit" class="btn btn-sm btn-outline-secondary px-3">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="dokter.php" class="btn btn-sm btn-light">Reset</a>
            <?php endif; ?>
        </form>
        <div class="small text-muted">Total: <strong><?= count($rows); ?></strong> dokter</div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. SIP</th>
                    <th>Jadwal Praktik</th>
                    <th class="text-end pe-3" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $d): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-medium"><?= htmlspecialchars($d['nama']); ?></div>
                                <div class="text-muted" style="font-size: 0.74rem;">@<?= htmlspecialchars($d['username']); ?></div>
                            </td>
                            <td>
                                <span class="badge rounded-pill fw-medium"
                                      style="background: var(--vela-soft); color: var(--vela-primary);">
                                    <?= htmlspecialchars($d['spesialisasi']); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($d['no_sip']); ?></td>
                            <td class="text-muted"><?= htmlspecialchars($d['jadwal_praktik']); ?></td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border btn-edit-dokter"
                                        title="Edit"
                                        data-id="<?= (int) $d['id_dokter']; ?>"
                                        data-nama="<?= htmlspecialchars($d['nama']); ?>"
                                        data-sp="<?= htmlspecialchars($d['spesialisasi']); ?>"
                                        data-sip="<?= htmlspecialchars($d['no_sip']); ?>"
                                        data-jadwal="<?= htmlspecialchars($d['jadwal_praktik']); ?>"
                                        data-bs-toggle="modal" data-bs-target="#modalEditDokter">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="dokter.php?hapus=<?= (int) $d['id_dokter']; ?>"
                                   class="btn btn-sm btn-light border text-danger"
                                   title="Hapus"
                                   onclick="return confirm('Hapus data dokter <?= htmlspecialchars(addslashes($d['nama'])); ?>?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Data dokter tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Dokter -->
<div class="modal fade" id="modalTambahDokter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow">
            <input type="hidden" name="aksi" value="tambah">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Data Dokter</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (empty($avail_users)): ?>
                    <div class="alert alert-warning small mb-0">
                        Semua akun dengan role <strong>dokter</strong> sudah terdaftar. Buat akun dokter baru terlebih dahulu di menu <a href="users.php">Users</a>.
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Akun Dokter</label>
                        <select name="id_user" class="form-select form-select-sm" required>
                            <option value="">-- Pilih User --</option>
                            <?php foreach ($avail_users as $u): ?>
                                <option value="<?= (int) $u['id_user']; ?>">
                                    <?= htmlspecialchars($u['nama']); ?> (@<?= htmlspecialchars($u['username']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control form-control-sm" placeholder="Contoh: Umum, Gigi, Anak" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">No. SIP</label>
                        <input type="text" name="no_sip" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Jadwal Praktik</label>
                        <input type="text" name="jadwal_praktik" class="form-control form-control-sm" placeholder="Contoh: Senin-Jumat 08:00-14:00" required>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
                <?php if (!empty($avail_users)): ?>
                    <button type="submit" class="btn btn-sm btn-vela">Simpan</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Dokter -->
<div class="modal fade" id="modalEditDokter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id_dokter" id="edit_id_dokter">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Data Dokter</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Dokter</label>
                    <input type="text" id="edit_nama_dokter" class="form-control form-control-sm bg-light" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Spesialisasi</label>
                    <input type="text" name="spesialisasi" id="edit_spesialisasi" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. SIP</label>
                    <input type="text" name="no_sip" id="edit_no_sip" class="form-control form-control-sm" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Jadwal Praktik</label>
                    <input type="text" name="jadwal_praktik" id="edit_jadwal_praktik" class="form-control form-control-sm" required>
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
document.querySelectorAll('.btn-edit-dokter').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_dokter').value = btn.dataset.id;
        document.getElementById('edit_nama_dokter').value = btn.dataset.nama;
        document.getElementById('edit_spesialisasi').value = btn.dataset.sp;
        document.getElementById('edit_no_sip').value = btn.dataset.sip;
        document.getElementById('edit_jadwal_praktik').value = btn.dataset.jadwal;
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
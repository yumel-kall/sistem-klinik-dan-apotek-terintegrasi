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
$role_valid = ['admin', 'dokter', 'apoteker', 'petugas'];

// PROSES TAMBAH & EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $id_user  = (int) ($_POST['id_user'] ?? 0);
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    if ($nama === '' || $username === '' || !in_array($role, $role_valid)) {
        $pesan = "Nama, Username, dan Role wajib diisi dengan benar.";
        $tipe_pesan = "danger";
    } else {
        if ($aksi === 'tambah') {
            if (strlen($password) < 4) {
                $pesan = "Password minimal 4 karakter.";
                $tipe_pesan = "danger";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $role);

                if (mysqli_stmt_execute($stmt)) {
                    $pesan = "Akun user berhasil ditambahkan.";
                } else {
                    $pesan = (mysqli_errno($conn) == 1062)
                        ? "Username sudah digunakan, pilih username lain."
                        : "Gagal menambah user: " . mysqli_error($conn);
                    $tipe_pesan = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } elseif ($aksi === 'edit' && $id_user > 0) {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, username=?, password=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "ssssi", $nama, $username, $hash, $role, $id_user);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, username=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $role, $id_user);
            }

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Data user berhasil diperbarui.";
            } else {
                $pesan = (mysqli_errno($conn) == 1062)
                    ? "Username sudah dipakai akun lain."
                    : "Gagal mengubah user: " . mysqli_error($conn);
                $tipe_pesan = "danger";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if ($id_hapus === (int) $_SESSION['id_user']) {
        $pesan = "Tidak bisa menghapus akun yang sedang digunakan untuk login.";
        $tipe_pesan = "danger";
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_hapus);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Akun user berhasil dihapus.";
        } else {
            $pesan = (mysqli_errno($conn) == 1451)
                ? "User tidak bisa dihapus karena terhubung dengan data dokter."
                : "Gagal menghapus user: " . mysqli_error($conn);
            $tipe_pesan = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// PENCARIAN & AMBIL DATA
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $kw = "%{$cari}%";
    $stmt = mysqli_prepare($conn, "SELECT id_user, nama, username, role FROM users WHERE nama LIKE ? OR username LIKE ? OR role LIKE ? ORDER BY id_user DESC");
    mysqli_stmt_bind_param($stmt, "sss", $kw, $kw, $kw);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT id_user, nama, username, role FROM users ORDER BY id_user DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users - Sistem Klinik & Apotek</title>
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
        <h4 class="mb-0">Manajemen Users</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah User</button>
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
            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama, username, atau role..." value="<?= htmlspecialchars($cari); ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="users.php" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($row['role'])); ?></span></td>
                            <td class="text-center text-nowrap">
                                <button class="btn btn-warning btn-sm py-0 px-2"
                                    onclick="isiModalEdit(
                                        <?= (int)$row['id_user']; ?>,
                                        '<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['username'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['role'], ENT_QUOTES); ?>'
                                    )"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                                <?php if ((int)$row['id_user'] !== (int)$_SESSION['id_user']): ?>
                                    <a href="users.php?hapus=<?= (int)$row['id_user']; ?>"
                                       class="btn btn-danger btn-sm py-0 px-2"
                                       onclick="return confirm('Yakin ingin menghapus akun ini?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no === 1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Data user tidak ditemukan.</td>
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
                <h6 class="modal-title fw-bold">Tambah User Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Username *</label>
                    <input type="text" name="username" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Password *</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="4" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Role *</label>
                    <select name="role" class="form-select form-select-sm" required>
                        <option value="admin">Admin</option>
                        <option value="dokter">Dokter</option>
                        <option value="apoteker">Apoteker</option>
                        <option value="petugas">Petugas</option>
                    </select>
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
            <input type="hidden" name="id_user" id="edit_id">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Nama Lengkap *</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Username *</label>
                    <input type="text" name="username" id="edit_username" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Role *</label>
                    <select name="role" id="edit_role" class="form-select form-select-sm" required>
                        <option value="admin">Admin</option>
                        <option value="dokter">Dokter</option>
                        <option value="apoteker">Apoteker</option>
                        <option value="petugas">Petugas</option>
                    </select>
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
function isiModalEdit(id, nama, username, role) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_role').value = role;
}
</script>
</body>
</html>
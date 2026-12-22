<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */

if (isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id_user, nama, username, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id_user']  = $user['id_user'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            header("Location: ../index.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; VELA Klinik &amp; Apotek</title>
    <link rel="icon" type="image/webp" href="../assets/img/logo-vela.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --vela-dark: #063834;
            --vela-primary: #0f766e;
            --vela-soft: #e6f4f1;
            --vela-text: #112a28;
            --vela-muted: #647b78;
            --vela-border: #dce7e4;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            max-width: 100vw;
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--vela-text);
            background-color: #ffffff;
        }
        .auth-wrapper {
            min-height: 100svh;
            width: 100%;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
        }

        /* Panel Kiri — Bersih, Editorial, Tanpa Ornamen AI */
        .brand-panel {
            background-color: #0b4f4a;
            color: #fff;
            padding: 2.5rem clamp(2.5rem, 5vw, 4.5rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
        }
        .brand-logo-box {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-logo-box img {
            height: 26px;
            width: auto;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 500;
            transition: color 0.18s ease;
        }
        .back-link:hover {
            color: #fff;
        }
        .brand-body {
            max-width: 420px;
        }
        .brand-line {
            width: 36px;
            height: 2px;
            background: rgba(255, 255, 255, 0.45);
            margin-bottom: 1.25rem;
        }
        .brand-headline {
            font-size: clamp(1.9rem, 2.9vw, 2.5rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }
        .brand-desc {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.94rem;
            line-height: 1.7;
            margin: 0;
        }
        .brand-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 1.15rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.5rem 1.5rem;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.65);
        }

        /* Panel Kanan — Form Login */
        .form-panel {
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem clamp(1.5rem, 4vw, 3.5rem);
            min-width: 0;
        }
        .form-box {
            width: 100%;
            max-width: 370px;
            animation: fadeIn 0.4s ease both;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .input-vela {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--vela-border);
            border-radius: 10px;
            background: #fff;
            padding: 0 0.85rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .input-vela:focus-within {
            border-color: var(--vela-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }
        .input-vela i.lead-icon {
            color: var(--vela-muted);
            font-size: 0.98rem;
            margin-right: 0.65rem;
        }
        .input-vela:focus-within i.lead-icon {
            color: var(--vela-primary);
        }
        .input-vela input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 0.75rem 0;
            font-size: 0.92rem;
            color: var(--vela-text);
            outline: none;
        }
        .input-vela input::placeholder {
            color: #96aba8;
        }
        .toggle-pw {
            border: none;
            background: transparent;
            color: var(--vela-muted);
            padding: 0.25rem;
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        .toggle-pw:hover {
            color: var(--vela-primary);
        }

        .btn-vela-submit {
            background: var(--vela-primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            font-size: 0.93rem;
            font-weight: 600;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.18s ease;
        }
        .btn-vela-submit:hover {
            background: var(--vela-dark);
            color: #fff;
        }
        .btn-vela-submit:disabled {
            opacity: 0.8;
            cursor: wait;
        }

        .mobile-only { display: none; }

        @media (min-width: 992px) {
            html, body {
                height: 100svh;
                overflow: hidden;
            }
            .auth-wrapper {
                height: 100svh;
                overflow: hidden;
            }
        }
        @media (max-width: 991.98px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }
            .brand-panel {
                display: none;
            }
            .form-panel {
                background: #f4f8f7;
                padding: 2rem 1.25rem;
            }
            .form-box {
                background: #fff;
                padding: 2rem 1.6rem;
                border-radius: 16px;
                border: 1px solid var(--vela-border);
            }
            .mobile-only { display: block; }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <!-- Panel Kiri -->
    <aside class="brand-panel">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-logo-box">
                    <img src="../assets/img/logo-vela.webp" alt="Logo VELA">
                </div>
                <div>
                    <div class="fw-bold lh-1" style="letter-spacing: 0.05em;">VELA</div>
                    <small style="color: rgba(255,255,255,0.62); font-size: 0.72rem;">Klinik &amp; Apotek</small>
                </div>
            </div>
            <a href="../landing.php" class="back-link">
                <i class="bi bi-arrow-left"></i> Beranda
            </a>
        </div>

        <div class="brand-body">
            <div class="brand-line"></div>
            <h1 class="brand-headline">Sistem Internal Klinik &amp; Apotek.</h1>
            <p class="brand-desc">
                Portal staf untuk manajemen pasien, jadwal praktik dokter, pencatatan pemeriksaan ICD-10, dan laporan kunjungan harian.
            </p>
        </div>

        <div class="brand-footer">
            <span>Sumatera Utara, Indonesia</span>
            <span>&copy; <?= date('Y'); ?> VELA</span>
        </div>
    </aside>

    <!-- Panel Kanan -->
    <main class="form-panel">
        <div class="form-box">
            <div class="mobile-only text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2"
                     style="width: 52px; height: 52px; background: var(--vela-soft);">
                    <img src="../assets/img/logo-vela.webp" alt="Logo VELA" style="height: 30px;">
                </div>
                <div class="fw-bold fs-5" style="letter-spacing: 0.04em; color: var(--vela-dark);">VELA</div>
            </div>

            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="font-size: 1.5rem; letter-spacing: -0.02em;">Masuk ke Akun</h2>
                <p class="text-muted small mb-0">Gunakan username dan password staf yang terdaftar.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2 rounded-3">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold mb-1">Username</label>
                    <div class="input-vela">
                        <i class="bi bi-person lead-icon"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username"
                               value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold mb-1">Password</label>
                    <div class="input-vela">
                        <i class="bi bi-lock lead-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-pw" id="togglePassword" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-vela-submit" id="btnSubmit">
                    <span>Masuk</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="text-center mt-4 mobile-only">
                <a href="../landing.php" class="text-decoration-none small fw-medium" style="color: var(--vela-primary);">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>
</div>

<script>
const toggleBtn = document.getElementById('togglePassword');
const pwInput = document.getElementById('password');
toggleBtn.addEventListener('click', () => {
    const isHidden = pwInput.type === 'password';
    pwInput.type = isHidden ? 'text' : 'password';
    toggleBtn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
});

document.getElementById('loginForm').addEventListener('submit', () => {
    const btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span><span>Memproses...</span>';
});
</script>
</body>
</html>
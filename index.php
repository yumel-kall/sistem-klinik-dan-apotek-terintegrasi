<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

switch ($_SESSION['role'] ?? '') {
    case 'super_admin':
        header("Location: dashboard/super_admin.php");
        break;
    case 'admin_loket':
        header("Location: dashboard/admin_loket.php");
        break;
    case 'admin_kasir':
        header("Location: dashboard/admin_kasir.php");
        break;
    case 'dokter':
        header("Location: dashboard/dokter.php");
        break;
    case 'apoteker':
        header("Location: dashboard/apoteker.php");
        break;
    default:
        header("Location: auth/logout.php");
        break;
}
exit;
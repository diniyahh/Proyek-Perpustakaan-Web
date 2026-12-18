<?php
// Halaman utama: arahkan ke dashboard jika sudah login, jika belum ke halaman login
require 'config/session.php';
if (!empty($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
} else {
    header("Location: auth/login.php");
}
exit;
?>
<?php
// Fungsi bantuan: session, proteksi halaman, escape output, flash message, CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output untuk mencegah XSS
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Proteksi halaman: wajib login
function wajib_login($root = '../')
{
    if (empty($_SESSION['user_id'])) {
        header("Location: {$root}auth/login.php");
        exit;
    }
}

// Pesan sementara (flash)
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// Token CSRF untuk form POST
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function cek_csrf()
{
    if (empty($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(400);
        die("Permintaan tidak valid (token CSRF salah).");
    }
}

// Upload gambar: validasi ekstensi, ukuran, dan isi file. Mengembalikan nama file atau null.
function upload_gambar($file, &$error, $maks = 2097152)
{
    $error = '';
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // tidak ada file diunggah
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gagal (kode error ' . $file['error'] . ').';
        return null;
    }
    if ($file['size'] > $maks) {
        $error = 'Ukuran file maksimal 2 MB.';
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        $error = 'Ekstensi file harus jpg, jpeg, png, atau webp.';
        return null;
    }
    if (@getimagesize($file['tmp_name']) === false) {
        $error = 'File yang diunggah bukan gambar yang valid.';
        return null;
    }
    $namaBaru = bin2hex(random_bytes(8)) . '.' . $ext;
    $tujuan = __DIR__ . '/../assets/uploads/' . $namaBaru;
    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        $error = 'Gagal menyimpan file ke server.';
        return null;
    }
    return $namaBaru;
}

function hapus_gambar($nama)
{
    if ($nama) {
        $path = __DIR__ . '/../assets/uploads/' . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

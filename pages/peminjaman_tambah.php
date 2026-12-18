<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$bukuList = $pdo->query("SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul")->fetchAll();
$anggotaList = $pdo->query("SELECT id, nim, nama FROM anggota ORDER BY nama")->fetchAll();

$errors = [];
$data = [
    'buku_id' => '',
    'anggota_id' => '',
    'tanggal_pinjam' => date('Y-m-d'),
    'lama' => 7,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['buku_id'] = (int) ($_POST['buku_id'] ?? 0);
    $data['anggota_id'] = (int) ($_POST['anggota_id'] ?? 0);
    $data['tanggal_pinjam'] = $_POST['tanggal_pinjam'] ?? '';
    $data['lama'] = (int) ($_POST['lama'] ?? 0);

    $tgl = DateTime::createFromFormat('Y-m-d', $data['tanggal_pinjam']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tanggal_pinjam']) $errors[] = 'Tanggal pinjam tidak valid.';
    if ($data['lama'] < 1 || $data['lama'] > 30) $errors[] = 'Lama pinjam harus 1-30 hari.';

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            // Kunci baris buku agar stok konsisten
            $cekBuku = $pdo->prepare("SELECT stok FROM buku WHERE id = :id FOR UPDATE");
            $cekBuku->execute(['id' => $data['buku_id']]);
            $buku = $cekBuku->fetch();

            $cekAnggota = $pdo->prepare("SELECT id FROM anggota WHERE id = :id");
            $cekAnggota->execute(['id' => $data['anggota_id']]);

            if (!$buku) {
                $errors[] = 'Buku tidak valid.';
            } elseif ($buku['stok'] < 1) {
                $errors[] = 'Stok buku habis.';
            } elseif (!$cekAnggota->fetch()) {
                $errors[] = 'Anggota tidak valid.';
            }

            if (!$errors) {
                $jatuhTempo = (clone $tgl)->modify("+{$data['lama']} days")->format('Y-m-d');
                $ins = $pdo->prepare(
                    "INSERT INTO peminjaman (buku_id, anggota_id, tanggal_pinjam, tanggal_jatuh_tempo, status)
                     VALUES (:buku, :anggota, :pinjam, :tempo, 'Dipinjam')"
                );
                $ins->execute([
                    'buku' => $data['buku_id'],
                    'anggota' => $data['anggota_id'],
                    'pinjam' => $data['tanggal_pinjam'],
                    'tempo' => $jatuhTempo,
                ]);
                $pdo->prepare("UPDATE buku SET stok = stok - 1 WHERE id = :id")->execute(['id' => $data['buku_id']]);
                $pdo->commit();

                set_flash('sukses', 'Peminjaman berhasil dicatat.');
                header("Location: peminjaman.php");
                exit;
            }
            $pdo->rollBack();
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'Terjadi kesalahan saat menyimpan data.';
        }
    }
}

$judul_halaman = 'Catat Peminjaman';
$menu_aktif = 'peminjaman';
$root = '../';
require '../includes/header.php';
?>
<h1>Catat Peminjaman</h1>
<p class="sub">Stok buku otomatis berkurang saat peminjaman dicatat.</p>
<section class="card">
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="form-grup">
                <label for="buku_id">Buku</label>
                <select id="buku_id" name="buku_id" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php foreach ($bukuList as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (int) $data['buku_id'] === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['judul']) ?> (stok <?= (int) $b['stok'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="anggota_id">Anggota</label>
                <select id="anggota_id" name="anggota_id" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach ($anggotaList as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= (int) $data['anggota_id'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['nama']) ?> (<?= e($a['nim']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= e($data['tanggal_pinjam']) ?>" required>
            </div>
            <div class="form-grup">
                <label for="lama">Lama Pinjam (hari)</label>
                <input type="number" id="lama" name="lama" min="1" max="30" value="<?= e($data['lama']) ?>" required>
            </div>
        </div>
        <div class="form-aksi">
            <button type="submit" class="btn">Simpan Peminjaman</button>
            <a href="peminjaman.php" class="btn btn-abu">Batal</a>
        </div>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

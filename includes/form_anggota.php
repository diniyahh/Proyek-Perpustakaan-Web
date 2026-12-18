<?php
// Field form anggota (dipakai bersama oleh anggota_tambah.php dan anggota_edit.php)
// Variabel: $data, $tombol
?>
<div class="form-grid">
    <div class="form-grup">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" maxlength="20" value="<?= e($data['nim']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($data['nama']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?= e($data['email']) ?>">
    </div>
    <div class="form-grup">
        <label for="telepon">Telepon</label>
        <input type="text" id="telepon" name="telepon" maxlength="20" value="<?= e($data['telepon']) ?>">
    </div>
</div>
<div class="form-aksi">
    <button type="submit" class="btn"><?= e($tombol) ?></button>
    <a href="anggota.php" class="btn btn-abu">Batal</a>
</div>

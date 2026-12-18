<?php
// Field form buku (dipakai bersama oleh buku_tambah.php dan buku_edit.php)
// Variabel: $data, $kategori, $tombol, $sampul_lama (opsional)
?>
<div class="form-grid">
    <div class="form-grup penuh">
        <label for="judul">Judul Buku</label>
        <input type="text" id="judul" name="judul" maxlength="150" value="<?= e($data['judul']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" maxlength="100" value="<?= e($data['penulis']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="penerbit">Penerbit</label>
        <input type="text" id="penerbit" name="penerbit" maxlength="100" value="<?= e($data['penerbit']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= (int) $data['kategori_id'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-grup">
        <label for="tahun_terbit">Tahun Terbit</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="<?= date('Y') + 1 ?>" value="<?= e($data['tahun_terbit']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= e($data['stok']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="sampul">Sampul Buku</label>
        <input type="file" id="sampul" name="sampul" accept=".jpg,.jpeg,.png,.webp">
        <span class="bantuan">Format jpg/jpeg/png/webp, maksimal 2 MB<?= !empty($sampul_lama) ? '. Kosongkan jika tidak ingin mengganti.' : '.' ?></span>
        <?php if (!empty($sampul_lama)): ?>
            <img class="preview-sampul" src="../assets/uploads/<?= e($sampul_lama) ?>" alt="Sampul saat ini">
        <?php endif; ?>
    </div>
</div>
<div class="form-aksi">
    <button type="submit" class="btn"><?= e($tombol) ?></button>
    <a href="buku.php" class="btn btn-abu">Batal</a>
</div>

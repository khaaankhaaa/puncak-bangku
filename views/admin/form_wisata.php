<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container" style="max-width: 600px;">
    <div style="background: #141414; padding: 32px; border-radius: 16px; border: 1px solid rgba(212,175,55,0.2);">
        <h2 style="color: #D4AF37; margin-bottom: 20px;"><?= $destinasi ? 'Edit Tempat Wisata' : 'Tambah Tempat Wisata' ?></h2>
        <form method="POST">
            <label>Nama Tempat</label>
            <input type="text" name="nama" required value="<?= $destinasi['nama'] ?? '' ?>">

            <label>Lokasi</label>
            <input type="text" name="lokasi" required value="<?= $destinasi['lokasi'] ?? '' ?>">

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" required><?= $destinasi['deskripsi'] ?? '' ?></textarea>

            <label>Harga Sewa (Rp per hari per orang)</label>
            <input type="number" name="harga" required value="<?= $destinasi['harga'] ?? '' ?>">

            <label>Kapasitas Maksimal (Orang)</label>
            <input type="number" name="kapasitas" required value="<?= $destinasi['kapasitas'] ?? 10 ?>">

            <label>URL Gambar</label>
            <input type="url" name="gambar" required value="<?= $destinasi['gambar'] ?? '' ?>" placeholder="https://...">

            <button type="submit" class="btn-gold">Simpan Data</button>
            <a href="index.php?page=admin_dashboard" style="color: #888; margin-left: 16px; text-decoration: none;">Batal</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
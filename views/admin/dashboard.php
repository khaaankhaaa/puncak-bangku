<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Kelola Tempat Wisata (Admin)</h2>
        <a href="index.php?page=admin_create_wisata" class="btn-gold">+ Tambah Tempat Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Tempat</th>
                <th>Lokasi</th>
                <th>Harga /Hari/Org</th>
                <th>Kapasitas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($destinasiList as $d): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($d['gambar']) ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px;"></td>
                    <td><strong><?= htmlspecialchars($d['nama']) ?></strong></td>
                    <td><?= htmlspecialchars($d['lokasi']) ?></td>
                    <td style="color: #D4AF37;">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td><?= $d['kapasitas'] ?> org</td>
                    <td>
                        <a href="index.php?page=admin_edit_wisata&id=<?= $d['id'] ?>" class="btn-outline">Edit</a>
                        <a href="index.php?page=admin_delete_wisata&id=<?= $d['id'] ?>" onclick="return confirm('Hapus tempat ini?')" style="color: #f87171; margin-left: 10px; text-decoration: none;">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
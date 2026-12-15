<?php require __DIR__ . '/layouts/header.php'; ?>

<section style="padding: 100px 20px; text-align: center; background: radial-gradient(circle at center, #1a160b 0%, #080808 70%);">
    <h1 style="font-size: 3.2rem; margin-bottom: 16px; background: linear-gradient(135deg, #fff 30%, #D4AF37 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Jelajahi Dunia dengan Kemewahan
    </h1>
    <p style="color: #9ca3af; max-width: 600px; margin: 0 auto;">Pilih destinasi wisata eksklusif dan rasakan pengalaman perjalanan kelas dunia.</p>
</section>

<div class="container">
    <h2 style="margin-bottom: 32px; font-size: 1.8rem;">Destinasi Pilihan</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 28px;">
        <?php foreach ($destinasiList as $item): ?>
            <div style="background: #141414; border: 1px solid rgba(212,175,55,0.2); border-radius: 16px; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <img src="<?= htmlspecialchars($item['gambar']) ?>" style="width: 100%; height: 220px; object-fit: cover;">
                <div style="padding: 24px;">
                    <h3 style="font-size: 1.3rem; margin-bottom: 6px;"><?= htmlspecialchars($item['nama']) ?></h3>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 12px;">📍 <?= htmlspecialchars($item['lokasi']) ?> • Kapasitas: <?= $item['kapasitas'] ?> orang</p>
                    <p style="color: #ccc; font-size: 0.9rem; margin-bottom: 20px; line-height: 1.5;"><?= htmlspecialchars($item['deskripsi']) ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #262626; padding-top: 16px;">
                        <div>
                            <span style="font-size: 0.8rem; color: #888; display: block;">Mulai dari</span>
                            <strong style="color: #D4AF37; font-size: 1.1rem;">Rp <?= number_format($item['harga'], 0, ',', '.') ?></strong> <small>/hari/org</small>
                        </div>
                        <a href="index.php?page=book&id=<?= $item['id'] ?>" class="btn-gold">Sewa Tempat</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
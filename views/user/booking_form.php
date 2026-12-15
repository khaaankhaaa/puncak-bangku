<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container">
    <h2 style="margin-bottom: 16px;">Riwayat Penyewaan Saya</h2>
    <?php if (isset($_GET['success'])): ?>
        <div style="background: rgba(34,197,94,0.15); border: 1px solid #4ade80; color: #4ade80; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
            Penyewaan berhasil diajukan! Menunggu konfirmasi dari Admin.
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Destinasi</th>
                <th>Tanggal Mulai</th>
                <th>Durasi & Tamu</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($b['nama_destinasi']) ?></strong><br><small style="color:#888"><?= htmlspecialchars($b['lokasi']) ?></small></td>
                    <td><?= $b['tanggal_mulai'] ?></td>
                    <td><?= $b['durasi_hari'] ?> Hari / <?= $b['jumlah_orang'] ?> Orang</td>
                    <td style="color: #D4AF37; font-weight: bold;">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-<?= $b['status'] ?>"><?= strtoupper($b['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container">
    <h2 style="margin-bottom: 20px;">Daftar Penyewaan Masuk</h2>
    <table>
        <thead>
            <tr>
                <th>Penyewa</th>
                <th>Destinasi</th>
                <th>Jadwal & Durasi</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['nama_user']) ?><br><small style="color:#888"><?= htmlspecialchars($b['email']) ?></small></td>
                    <td><?= htmlspecialchars($b['nama_destinasi']) ?></td>
                    <td><?= $b['tanggal_mulai'] ?> (<?= $b['durasi_hari'] ?> hr, <?= $b['jumlah_orang'] ?> org)</td>
                    <td style="color: #D4AF37;">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-<?= $b['status'] ?>"><?= strtoupper($b['status']) ?></span></td>
                    <td>
                        <?php if ($b['status'] === 'pending'): ?>
                            <a href="index.php?page=admin_booking_status&id=<?= $b['id'] ?>&status=confirmed" class="btn-gold" style="padding: 6px 12px; font-size: 0.8rem;">Setujui</a>
                            <a href="index.php?page=admin_booking_status&id=<?= $b['id'] ?>&status=cancelled" style="color: #f87171; margin-left: 8px; font-size: 0.85rem; text-decoration: none;">Tolak</a>
                        <?php elseif ($b['status'] === 'confirmed'): ?>
                            <a href="index.php?page=admin_booking_status&id=<?= $b['id'] ?>&status=completed" class="btn-outline" style="padding: 5px 10px; font-size: 0.8rem;">Selesaikan</a>
                        <?php else: ?>
                            <span style="color: #666;">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
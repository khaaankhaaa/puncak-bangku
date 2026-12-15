<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container" style="max-width: 420px; margin-top: 80px;">
    <div style="background: #141414; padding: 32px; border-radius: 16px; border: 1px solid rgba(212,175,55,0.2);">
        <h2 style="margin-bottom: 20px; color: #D4AF37;">Daftar Akun Baru</h2>
        <?php if (!empty($error)): ?><p style="color: #f87171; margin-bottom: 12px;"><?= $error ?></p><?php endif; ?>
        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn-gold" style="width: 100%; margin-top: 8px;">Daftar</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
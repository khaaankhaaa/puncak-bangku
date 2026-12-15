<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="container" style="max-width: 420px; margin-top: 80px;">
    <div style="background: #141414; padding: 32px; border-radius: 16px; border: 1px solid rgba(212,175,55,0.2);">
        <h2 style="margin-bottom: 20px; color: #D4AF37;">Login Akun</h2>
        <?php if (!empty($error)): ?><p style="color: #f87171; margin-bottom: 12px;"><?= $error ?></p><?php endif; ?>
        <?php if (isset($_GET['registered'])): ?><p style="color: #4ade80; margin-bottom: 12px;">Registrasi berhasil! Silakan login.</p><?php endif; ?>
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required placeholder="admin@deltawisata.com">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
            <button type="submit" class="btn-gold" style="width: 100%; margin-top: 8px;">Masuk</button>
        </form>
        <p style="margin-top: 16px; font-size: 0.9rem; color: #888; text-align: center;">
            Belum punya akun? <a href="index.php?page=register" style="color: #D4AF37;">Daftar sekarang</a>
        </p>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
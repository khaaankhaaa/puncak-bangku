<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeltaWisata - Luxury Travel Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #080808;
            --bg-card: #141414;
            --accent-gold: #D4AF37;
            --accent-gold-hover: #e6c34d;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: rgba(212, 175, 55, 0.2);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: var(--bg-primary); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 48px; background: rgba(8, 8, 8, 0.9);
            border-bottom: 1px solid var(--border-color); position: sticky; top: 0; z-index: 100;
        }
        .logo { font-size: 1.5rem; font-weight: 700; letter-spacing: 2px; color: var(--accent-gold); text-decoration: none; }
        .logo span { color: #fff; }
        nav a { color: var(--text-muted); text-decoration: none; margin-left: 24px; font-size: 0.95rem; transition: 0.3s; }
        nav a:hover { color: var(--accent-gold); }
        .btn-gold {
            background: var(--accent-gold); color: #080808; padding: 10px 20px; border-radius: 8px;
            font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: 0.3s; display: inline-block;
        }
        .btn-gold:hover { background: var(--accent-gold-hover); transform: translateY(-2px); }
        .btn-outline {
            border: 1px solid var(--accent-gold); color: var(--accent-gold); padding: 8px 16px;
            border-radius: 8px; text-decoration: none; font-size: 0.9rem; transition: 0.3s; display: inline-block;
        }
        .btn-outline:hover { background: var(--accent-gold); color: #080808; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 24px; }
        input, textarea, select {
            width: 100%; padding: 12px; margin-top: 6px; margin-bottom: 16px;
            background: #1f1f1f; border: 1px solid #333; color: #fff; border-radius: 8px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: var(--bg-card); border-radius: 12px; overflow: hidden; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid #262626; }
        th { color: var(--accent-gold); font-weight: 600; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-pending { background: rgba(234, 179, 8, 0.2); color: #facc15; }
        .badge-confirmed { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .badge-cancelled { background: rgba(239, 68, 68, 0.2); color: #f87171; }
    </style>
</head>
<body>
<header>
    <a href="index.php" class="logo">DELTA<span>WISATA</span></a>
    <nav>
        <a href="index.php">Beranda</a>
        <?php if (isset($_SESSION['user'])): ?>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?page=admin_dashboard">Kelola Tempat</a>
                <a href="index.php?page=admin_bookings">Kelola Sewa</a>
            <?php else: ?>
                <a href="index.php?page=my_bookings">Pesanan Saya</a>
            <?php endif; ?>
            <a href="index.php?page=logout" style="color: #f87171;">Logout (<?= htmlspecialchars($_SESSION['user']['nama']) ?>)</a>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register" class="btn-gold">Daftar</a>
        <?php endif; ?>
    </nav>
</header>
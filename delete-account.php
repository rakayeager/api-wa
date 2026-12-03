<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nama  = $_SESSION["nama"] ?? "Siswa";
$userId = (int) $_SESSION["user_id"];

$namaParts = explode(" ", trim($nama));
$inisial = strtoupper(substr($namaParts[0], 0, 1));
if (count($namaParts) > 1) {
    $inisial .= strtoupper(substr($namaParts[1], 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Akun - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="sidebar-logo-badge">🎓</div>
            <div>
                <h2>Portal Siswa</h2>
                <p>Sistem Informasi</p>
            </div>
        </div>

        <div class="sidebar-section-label">Menu Utama</div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php">
                    <span class="menu-icon">🏠</span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="dashboard-siswa.php">
                    <span class="menu-icon">🎒</span>
                    <span>Dashboard Siswa</span>
                </a>
            </li>
            <li>
                <a href="update-profile.php">
                    <span class="menu-icon">👤</span>
                    <span>Update Profile</span>
                </a>
            </li>
            <li>
                <a href="delete-account.php" class="active">
                    <span class="menu-icon">🗑️</span>
                    <span>Hapus Akun</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-logout">
            <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?');">
                <span class="menu-icon">🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Buka menu">☰</button>
                <div>
                    <h1>Hapus Akun</h1>
                    <p>Kelola penghapusan akun secara permanen.</p>
                </div>
            </div>

            <div class="profile-mini">
                <div class="avatar"><?= htmlspecialchars($inisial); ?></div>
                <div>
                    <strong><?= htmlspecialchars($nama); ?></strong>
                    <span>Siswa • ID #<?= $userId; ?></span>
                </div>
            </div>
        </header>

        <section style="max-width: 560px; width: 100%;">
            <div class="card" style="text-align: center;">
                <div class="status-icon danger">🗑️</div>
                <h2 style="font-size: 22px; margin-bottom: 8px;">Hapus Akun Permanen</h2>
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 22px;">
                    Apakah Anda yakin ingin menghapus akun <strong><?= htmlspecialchars($nama); ?></strong>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="alert alert-warning">
                    <strong>⚠️ Perhatian!</strong><br>
                    Semua data akun Anda akan dihapus dari sistem secara permanen.
                    Notifikasi WhatsApp akan dikirim sebelum akun dihapus dari sesi login.
                </div>

                <form
                    action="api/delete-account.php"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus akun?');"
                >
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="dashboard.php" class="btn btn-secondary" style="flex: 1; min-width: 140px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-danger" style="flex: 1; min-width: 160px;">
                            Ya, Hapus Akun
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <footer class="app-footer">
            © <?= date("Y"); ?> Sistem Informasi Siswa • WhatsApp Notification System
        </footer>
    </main>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
</body>
</html>

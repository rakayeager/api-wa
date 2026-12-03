<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nama  = $_SESSION["nama"] ?? "Siswa";
$email = $_SESSION["email"] ?? "";
$no_hp = $_SESSION["no_hp"] ?? "";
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
    <title>Update Profile - Sistem Informasi Siswa</title>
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
                <a href="update-profile.php" class="active">
                    <span class="menu-icon">👤</span>
                    <span>Update Profile</span>
                </a>
            </li>
            <li>
                <a href="delete-account.php">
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
                    <h1>Update Profile</h1>
                    <p>Perbarui data nama, email, atau nomor WhatsApp Anda.</p>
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

        <section style="max-width: 620px; width: 100%;">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>✏️ Edit Informasi Akun</h2>
                        <p>Notifikasi perubahan profil akan dikirim ke WhatsApp Anda.</p>
                    </div>
                </div>

                <form action="api/update-profile.php" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <div class="input-wrap">
                            <span class="input-icon">👤</span>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($nama) ?>"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-wrap">
                            <span class="input-icon">📧</span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($email) ?>"
                                placeholder="Masukkan alamat email"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">Nomor WhatsApp</label>
                        <div class="input-wrap">
                            <span class="input-icon">📱</span>
                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="<?= htmlspecialchars($no_hp) ?>"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>
                        <span class="form-hint">Gunakan format aktif (10–15 digit angka), contoh: 081234567890.</span>
                    </div>

                    <div style="display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap;">
                        <a href="dashboard.php" class="btn btn-secondary" style="flex: 1; min-width: 140px;">
                            ← Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" style="flex: 2; min-width: 180px;">
                            💾 Simpan Perubahan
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

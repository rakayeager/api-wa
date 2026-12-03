<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nama  = $_SESSION["nama"] ?? "Siswa";
$email = $_SESSION["email"] ?? "-";
$no_hp = $_SESSION["no_hp"] ?? "-";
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
    <title>Dashboard - Sistem Informasi Siswa</title>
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
                <a href="dashboard.php" class="active">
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
                    <h1>Dashboard</h1>
                    <p>Ringkasan akun dan akses cepat sistem informasi.</p>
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

        <section class="welcome-banner">
            <div>
                <h2>Halo, <?= htmlspecialchars($nama); ?>! 👋</h2>
                <p>
                    Selamat datang di Sistem Informasi &amp; Notifikasi WhatsApp.
                    Anda dapat memantau aktivitas belajar di Dashboard Siswa atau mengelola profil akun Anda di sini.
                </p>
            </div>
            <a href="dashboard-siswa.php" class="btn-banner">🎒 Buka Dashboard Siswa</a>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">👤</div>
                    <span class="badge badge-primary">Terdaftar</span>
                </div>
                <h3>Nama Lengkap</h3>
                <p><?= htmlspecialchars($nama); ?></p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon indigo">📧</div>
                    <span class="badge badge-success">Terverifikasi</span>
                </div>
                <h3>Email Akun</h3>
                <p><?= htmlspecialchars($email); ?></p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">📱</div>
                    <span class="badge badge-success">WA Aktif</span>
                </div>
                <h3>Nomor WhatsApp</h3>
                <p><?= htmlspecialchars($no_hp); ?></p>
            </div>
        </section>

        <section class="content-grid">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>📋 Informasi Profil</h2>
                        <p>Detail akun yang sedang aktif digunakan.</p>
                    </div>
                    <span class="badge badge-success">Aktif</span>
                </div>

                <div class="profile-item">
                    <span class="label">Nama Lengkap</span>
                    <span class="value"><?= htmlspecialchars($nama); ?></span>
                </div>
                <div class="profile-item">
                    <span class="label">Email</span>
                    <span class="value"><?= htmlspecialchars($email); ?></span>
                </div>
                <div class="profile-item">
                    <span class="label">Nomor WhatsApp</span>
                    <span class="value"><?= htmlspecialchars($no_hp); ?></span>
                </div>
                <div class="profile-item">
                    <span class="label">Status Akun</span>
                    <span class="value">Aktif</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>⚙️ Kelola Akun &amp; Portal</h2>
                        <p>Pilih menu yang ingin Anda akses.</p>
                    </div>
                </div>

                <a href="dashboard-siswa.php" class="action-item">
                    <div class="action-icon">🎒</div>
                    <div class="action-text">
                        <strong>Dashboard Siswa</strong>
                        <span>Lihat jadwal, daftar tugas, nilai, dan pengumuman</span>
                    </div>
                </a>

                <a href="update-profile.php" class="action-item">
                    <div class="action-icon">✏️</div>
                    <div class="action-text">
                        <strong>Update Profile</strong>
                        <span>Ubah nama, email, atau nomor WhatsApp</span>
                    </div>
                </a>

                <a href="delete-account.php" class="action-item delete">
                    <div class="action-icon">🗑️</div>
                    <div class="action-text">
                        <strong>Hapus Akun</strong>
                        <span>Hapus akun secara permanen dari sistem</span>
                    </div>
                </a>

                <a href="logout.php" class="action-item" onclick="return confirm('Apakah Anda yakin ingin logout?');">
                    <div class="action-icon">🚪</div>
                    <div class="action-text">
                        <strong>Logout</strong>
                        <span>Keluar dari sesi login saat ini</span>
                    </div>
                </a>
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

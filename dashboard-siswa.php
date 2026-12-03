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
    <title>Dashboard Siswa - Sistem Informasi</title>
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
                <a href="dashboard-siswa.php" class="active">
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
                    <h1>Dashboard Siswa</h1>
                    <p>Pantau jadwal belajar, tugas, nilai, dan notifikasi WhatsApp Anda.</p>
                </div>
            </div>

            <div class="profile-mini">
                <div class="avatar"><?= htmlspecialchars($inisial); ?></div>
                <div>
                    <strong><?= htmlspecialchars($nama); ?></strong>
                    <span>Siswa Aktif • ID #<?= $userId; ?></span>
                </div>
            </div>
        </header>

        <section class="welcome-banner">
            <div>
                <h2>Selamat Belajar, <?= htmlspecialchars($nama); ?>! 📚</h2>
                <p>
                    Semua aktivitas akademik, jadwal pelajaran hari ini, serta pengingat tugas
                    terhubung dengan notifikasi WhatsApp ke nomor <strong><?= htmlspecialchars($no_hp); ?></strong>.
                </p>
            </div>
            <a href="update-profile.php" class="btn-banner">✏️ Perbarui Data Siswa</a>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">📅</div>
                    <span class="badge badge-success">Sangat Baik</span>
                </div>
                <h3>Kehadiran Semester</h3>
                <p>96%</p>
                <span class="stat-sub">24 dari 25 pertemuan hadir</span>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">🏆</div>
                    <span class="badge badge-primary">Peringkat 5</span>
                </div>
                <h3>Rata-rata Nilai</h3>
                <p>89.5</p>
                <span class="stat-sub">+2.4 poin dari bulan lalu</span>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon amber">📝</div>
                    <span class="badge badge-warning" id="activeTaskBadge">3 Aktif</span>
                </div>
                <h3>Tugas Mendatang</h3>
                <p id="activeTaskCount">3 Tugas</p>
                <span class="stat-sub">Centang tugas yang sudah selesai</span>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon indigo">💬</div>
                    <span class="badge badge-success">Terhubung</span>
                </div>
                <h3>Notifikasi WhatsApp</h3>
                <p><?= htmlspecialchars($no_hp); ?></p>
                <span class="stat-sub">Pengingat otomatis aktif</span>
            </div>
        </section>

        <section class="content-grid">
            <!-- JADWAL HARI INI -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>🗓️ Jadwal Pelajaran Hari Ini</h2>
                        <p>Jadwal kelas dan materi yang berlangsung hari ini.</p>
                    </div>
                    <span class="badge badge-primary">Hari Ini</span>
                </div>

                <div class="schedule-list">
                    <div class="schedule-item">
                        <div class="schedule-time">07:30 - 09:00</div>
                        <div class="schedule-info">
                            <strong>Matematika Lanjutan</strong>
                            <span>Ruang 204 • Ibu Ratna Sari, M.Pd.</span>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">09:15 - 10:45</div>
                        <div class="schedule-info">
                            <strong>Pemrograman Web &amp; API</strong>
                            <span>Lab Komputer 1 • Bapak Dimas Pratama, S.Kom.</span>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">11:00 - 12:30</div>
                        <div class="schedule-info">
                            <strong>Bahasa Inggris Akademik</strong>
                            <span>Ruang 108 • Ms. Nadia Putri</span>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">13:30 - 15:00</div>
                        <div class="schedule-info">
                            <strong>Basis Data Relasional</strong>
                            <span>Lab Komputer 2 • Bapak Andi Wijaya, M.T.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DAFTAR TUGAS -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>✅ Daftar Tugas &amp; Deadline</h2>
                        <p>Kelola dan tandai tugas yang telah Anda kerjakan.</p>
                    </div>
                </div>

                <div class="filter-tabs" role="tablist">
                    <button type="button" class="filter-tab active" data-filter="all">Semua</button>
                    <button type="button" class="filter-tab" data-filter="pending">Belum Selesai</button>
                    <button type="button" class="filter-tab" data-filter="done">Selesai</button>
                </div>

                <div class="task-list" id="taskList">
                    <div class="task-item" data-id="t1">
                        <div class="task-left">
                            <input type="checkbox" class="task-checkbox" aria-label="Tandai tugas Matematika">
                            <div>
                                <span class="task-title">Latihan Soal Integral &amp; Turunan</span>
                                <span class="task-meta">Matematika • Deadline: Besok, 23:59</span>
                            </div>
                        </div>
                        <span class="badge badge-danger">Prioritas</span>
                    </div>

                    <div class="task-item" data-id="t2">
                        <div class="task-left">
                            <input type="checkbox" class="task-checkbox" aria-label="Tandai tugas Pemrograman Web">
                            <div>
                                <span class="task-title">Integrasi Webhook Notifikasi WhatsApp</span>
                                <span class="task-meta">Pemrograman Web • Deadline: 3 hari lagi</span>
                            </div>
                        </div>
                        <span class="badge badge-warning">Mendatang</span>
                    </div>

                    <div class="task-item" data-id="t3">
                        <div class="task-left">
                            <input type="checkbox" class="task-checkbox" aria-label="Tandai tugas Basis Data">
                            <div>
                                <span class="task-title">Normalisasi Tabel &amp; ERD Sistem Sekolah</span>
                                <span class="task-meta">Basis Data • Deadline: 5 hari lagi</span>
                            </div>
                        </div>
                        <span class="badge badge-primary">Aktif</span>
                    </div>

                    <div class="task-item completed" data-id="t4">
                        <div class="task-left">
                            <input type="checkbox" class="task-checkbox" checked aria-label="Tandai tugas Bahasa Inggris">
                            <div>
                                <span class="task-title">Essay Reading Comprehension Unit 4</span>
                                <span class="task-meta">Bahasa Inggris • Dikumpulkan</span>
                            </div>
                        </div>
                        <span class="badge badge-success">Selesai</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-grid">
            <!-- PROGRESS BELAJAR -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>📊 Progress Mata Pelajaran</h2>
                        <p>Capaian materi semester berjalan.</p>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-head">
                        <span>Pemrograman Web &amp; API</span>
                        <span>92%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width: 92%;"></div></div>
                </div>

                <div class="progress-item">
                    <div class="progress-head">
                        <span>Basis Data Relasional</span>
                        <span>88%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width: 88%;"></div></div>
                </div>

                <div class="progress-item">
                    <div class="progress-head">
                        <span>Matematika Lanjutan</span>
                        <span>84%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width: 84%;"></div></div>
                </div>

                <div class="progress-item">
                    <div class="progress-head">
                        <span>Bahasa Inggris Akademik</span>
                        <span>95%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width: 95%;"></div></div>
                </div>
            </div>

            <!-- PENGUMUMAN & PROFIL SINGKAT -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2>📢 Pengumuman &amp; Info Akun</h2>
                        <p>Informasi terbaru dari sekolah &amp; sistem notifikasi.</p>
                    </div>
                </div>

                <div class="announcement-list">
                    <div class="announcement-item">
                        <strong>Ujian Tengah Semester (UTS) Dimulai 2 Minggu Lagi</strong>
                        <p>Pastikan nomor WhatsApp Anda aktif untuk menerima kartu ujian &amp; pengingat jadwal.</p>
                        <span class="announcement-date">Diperbarui hari ini • Akademik</span>
                    </div>

                    <div class="announcement-item" style="border-left-color: var(--success);">
                        <strong>Notifikasi WhatsApp Fonnte Aktif</strong>
                        <p>Email: <?= htmlspecialchars($email); ?> • No. WA: <?= htmlspecialchars($no_hp); ?></p>
                        <span class="announcement-date">Status akun: Aktif &amp; Terverifikasi</span>
                    </div>
                </div>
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

(function initTasks() {
    const storageKey = 'siswa_tasks_<?= $userId; ?>';
    const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
    const items = document.querySelectorAll('.task-item');
    const tabs = document.querySelectorAll('.filter-tab');
    let currentFilter = 'all';

    function updateSummary() {
        const pending = document.querySelectorAll('.task-item:not(.completed)').length;
        document.getElementById('activeTaskCount').textContent = pending + ' Tugas';
        document.getElementById('activeTaskBadge').textContent = pending + ' Aktif';
    }

    function applyFilter() {
        items.forEach(item => {
            const isDone = item.classList.contains('completed');
            if (currentFilter === 'all') {
                item.style.display = 'flex';
            } else if (currentFilter === 'pending') {
                item.style.display = isDone ? 'none' : 'flex';
            } else {
                item.style.display = isDone ? 'flex' : 'none';
            }
        });
    }

    items.forEach(item => {
        const id = item.dataset.id;
        const checkbox = item.querySelector('.task-checkbox');
        if (Object.prototype.hasOwnProperty.call(saved, id)) {
            checkbox.checked = saved[id];
            item.classList.toggle('completed', saved[id]);
        }

        checkbox.addEventListener('change', () => {
            item.classList.toggle('completed', checkbox.checked);
            saved[id] = checkbox.checked;
            localStorage.setItem(storageKey, JSON.stringify(saved));
            updateSummary();
            applyFilter();
        });
    });

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentFilter = tab.dataset.filter;
            applyFilter();
        });
    });

    updateSummary();
})();
</script>
</body>
</html>

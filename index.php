<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-brand-icon">🎓</div>
                <span class="auth-brand-text">PORTAL SISWA &amp; WHATSAPP</span>
            </div>

            <h1>Daftar Akun</h1>
            <p class="subtitle">Buat akun baru untuk mengakses portal siswa &amp; notifikasi WhatsApp</p>

            <form action="api/register.php" method="POST">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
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
                            placeholder="nama@email.com"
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
                            placeholder="Contoh: 081234567890"
                            required
                        >
                    </div>
                    <span class="form-hint">Notifikasi pendaftaran akan dikirim ke nomor ini.</span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Buat password yang kuat"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePass('password', this)" aria-label="Tampilkan password">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 6px;">
                    Daftar Sekarang →
                </button>
            </form>

            <p class="auth-footer">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>
        </div>
    </div>

<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.textContent = isHidden ? '🙈' : '👁️';
}
</script>
</body>
</html>

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-brand-icon">🎓</div>
                <span class="auth-brand-text">PORTAL SISWA &amp; WHATSAPP</span>
            </div>

            <h1>Selamat Datang</h1>
            <p class="subtitle">Masuk ke akun Anda untuk membuka Dashboard &amp; Portal Siswa</p>

            <form action="api/login.php" method="POST">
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
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePass('password', this)" aria-label="Tampilkan password">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 6px;">
                    Masuk ke Akun →
                </button>
            </form>

            <p class="auth-footer">
                Belum punya akun?
                <a href="index.php">Daftar sekarang</a>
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

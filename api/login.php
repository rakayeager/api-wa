<?php

session_start();

require_once "../config/database.php";
require_once "../functions/fonnte.php";


// ========================================
// 1. Pastikan menggunakan POST
// ========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    die("Method tidak diizinkan.");

}


// ========================================
// 2. Ambil data login
// ========================================

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


// ========================================
// 3. Validasi
// ========================================

if ($email === "" || $password === "") {

    die("Email dan password wajib diisi.");

}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Format email tidak valid.");

}


// ========================================
// 4. Cari user berdasarkan email
// ========================================

$stmt = $conn->prepare(
    "SELECT id, nama, email, no_hp, password
     FROM users
     WHERE email = ?"
);

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$result = $stmt->get_result();


// ========================================
// 5. Cek apakah user ditemukan
// ========================================

if ($result->num_rows === 0) {

    die("Email atau password salah.");

}


$user = $result->fetch_assoc();

$stmt->close();


// ========================================
// 6. Verifikasi password
// ========================================

if (!password_verify($password, $user["password"])) {

    die("Email atau password salah.");

}


// ========================================
// 7. Login berhasil
// ========================================

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["nama"] = $user["nama"];
$_SESSION["email"] = $user["email"];
$_SESSION["no_hp"] = $user["no_hp"];


// ========================================
// 8. Buat pesan WhatsApp
// ========================================

$pesan = "🔐 LOGIN BERHASIL

Halo, {$user["nama"]}!

Anda berhasil login ke akun Anda.

📧 Email:
{$user["email"]}

📱 WhatsApp:
{$user["no_hp"]}

Jika Anda tidak merasa melakukan login, segera hubungi administrator.

Terima kasih.";


// ========================================
// 9. Kirim WhatsApp
// ========================================

$hasilWhatsApp = kirimWhatsApp(
    $user["no_hp"],
    $pesan
);


// ========================================
// 10. Tampilkan hasil
// ========================================
$waBerhasil = isset($hasilWhatsApp["status"]) && $hasilWhatsApp["status"] === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Berhasil - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="../style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card" style="text-align: center;">
            <div class="status-icon <?= $waBerhasil ? 'success' : 'warning' ?>">
                <?= $waBerhasil ? "✓" : "!" ?>
            </div>

            <h1>Login Berhasil! 🎉</h1>
            <p class="subtitle">
                Selamat datang kembali, <strong><?= htmlspecialchars($user["nama"]) ?></strong>
            </p>

            <div class="info-box">
                <div class="info-row">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($user["email"]) ?></strong>
                </div>
                <div class="info-row">
                    <span>WhatsApp</span>
                    <strong><?= htmlspecialchars($user["no_hp"]) ?></strong>
                </div>
            </div>

            <?php if ($waBerhasil): ?>
                <div class="alert alert-success">
                    ✅ Notifikasi WhatsApp berhasil dikirim ke nomor Anda.
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    ⚠️ Login berhasil, tetapi notifikasi WhatsApp gagal dikirim.
                </div>
                <details class="debug-box">
                    <summary>Lihat detail error</summary>
                    <pre><?php print_r($hasilWhatsApp); ?></pre>
                </details>
            <?php endif; ?>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="../dashboard.php" class="btn btn-secondary" style="flex: 1;">
                    🏠 Dashboard
                </a>
                <a href="../dashboard-siswa.php" class="btn btn-primary" style="flex: 1;">
                    🎒 Dashboard Siswa
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
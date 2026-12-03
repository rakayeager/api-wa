<?php

require_once "../config/database.php";
require_once "../functions/fonnte.php";


// ==================================================
// 1. CEK METHOD REQUEST
// ==================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Method tidak diizinkan.");
}


// ==================================================
// 2. AMBIL DATA DARI FORM
// ==================================================

$nama     = trim($_POST["nama"] ?? "");
$email    = trim($_POST["email"] ?? "");
$no_hp    = trim($_POST["no_hp"] ?? "");
$password = $_POST["password"] ?? "";


// ==================================================
// 3. VALIDASI DATA
// ==================================================

if ($nama === "" || $email === "" || $no_hp === "" || $password === "") {

    die("
        <h2>Registrasi Gagal</h2>
        <p>Semua field wajib diisi.</p>
        <a href='../index.php'>Kembali ke Register</a>
    ");

}


// ==================================================
// 4. VALIDASI EMAIL
// ==================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("
        <h2>Registrasi Gagal</h2>
        <p>Format email tidak valid.</p>
        <a href='../index.php'>Kembali ke Register</a>
    ");

}


// ==================================================
// 5. BERSIHKAN NOMOR WHATSAPP
// ==================================================

$no_hp = preg_replace('/[^0-9]/', '', $no_hp);


// ==================================================
// 6. VALIDASI NOMOR WHATSAPP
// ==================================================

if (strlen($no_hp) < 10 || strlen($no_hp) > 15) {

    die("
        <h2>Registrasi Gagal</h2>
        <p>Nomor WhatsApp tidak valid.</p>
        <a href='../index.php'>Kembali ke Register</a>
    ");

}


// ==================================================
// 7. CEK EMAIL SUDAH TERDAFTAR
// ==================================================

$stmt = $conn->prepare(
    "SELECT id FROM users WHERE email = ?"
);

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();

    die("
        <h2>Registrasi Gagal</h2>
        <p>Email <strong>" . htmlspecialchars($email) . "</strong> sudah terdaftar.</p>
        <a href='../login.php'>Login</a>
    ");
}

$stmt->close();


// ==================================================
// 8. CEK NOMOR WHATSAPP SUDAH TERDAFTAR
// ==================================================

$stmt = $conn->prepare(
    "SELECT id FROM users WHERE no_hp = ?"
);

$stmt->bind_param("s", $no_hp);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();

    die("
        <h2>Registrasi Gagal</h2>
        <p>Nomor WhatsApp tersebut sudah terdaftar.</p>
        <a href='../login.php'>Login</a>
    ");
}

$stmt->close();


// ==================================================
// 9. HASH PASSWORD
// ==================================================

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ==================================================
// 10. SIMPAN USER KE DATABASE
// ==================================================

$stmt = $conn->prepare(
    "INSERT INTO users
    (nama, email, no_hp, password)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $nama,
    $email,
    $no_hp,
    $password_hash
);


// ==================================================
// 11. CEK APAKAH DATABASE BERHASIL
// ==================================================

if (!$stmt->execute()) {

    echo "
        <h2>Registrasi Gagal</h2>
        <p>Data gagal disimpan ke database.</p>
        <p>Error: " . htmlspecialchars($stmt->error) . "</p>
        <a href='../index.php'>Kembali</a>
    ";

    $stmt->close();
    $conn->close();

    exit;
}


// ==================================================
// 12. DATABASE BERHASIL
// ==================================================

$stmt->close();


// ==================================================
// 13. BUAT PESAN WHATSAPP
// ==================================================

$pesan = "🎉 REGISTRASI BERHASIL

Halo, {$nama}! 👋

Selamat, akun Anda telah berhasil dibuat.

📧 Email:
{$email}

📱 WhatsApp:
{$no_hp}

Anda sekarang sudah dapat menggunakan akun Anda.

Terima kasih telah melakukan registrasi.";


// ==================================================
// 14. KIRIM WHATSAPP MELALUI FONNTE
// ==================================================

$hasilWhatsApp = kirimWhatsApp(
    $no_hp,
    $pesan
);


// ==================================================
// 15. TENTUKAN STATUS WHATSAPP
// ==================================================

$waBerhasil = false;

if (
    isset($hasilWhatsApp["status"]) &&
    $hasilWhatsApp["status"] === true
) {
    $waBerhasil = true;
}


// ==================================================
// 16. TAMPILKAN HASIL
// ==================================================

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="../style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
</head>
<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card" style="text-align: center;">
            <div class="status-icon <?= $waBerhasil ? 'success' : 'warning' ?>">
                <?= $waBerhasil ? "✓" : "!" ?>
            </div>

            <h1>Registrasi Berhasil!</h1>
            <p class="subtitle">Akun Anda telah berhasil dibuat dan siap digunakan.</p>

            <div class="info-box">
                <div class="info-row">
                    <span>Nama</span>
                    <strong><?= htmlspecialchars($nama) ?></strong>
                </div>
                <div class="info-row">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($email) ?></strong>
                </div>
                <div class="info-row">
                    <span>WhatsApp</span>
                    <strong><?= htmlspecialchars($no_hp) ?></strong>
                </div>
            </div>

            <?php if ($waBerhasil): ?>
                <div class="alert alert-success">
                    <strong>✓ WhatsApp berhasil dikirim!</strong><br>
                    Silakan cek WhatsApp Anda untuk melihat notifikasi registrasi.
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <strong>⚠ Registrasi berhasil.</strong><br>
                    Namun notifikasi WhatsApp gagal dikirim.
                </div>
                <details class="debug-box">
                    <summary>Lihat detail response Fonnte</summary>
                    <pre><?php print_r($hasilWhatsApp); ?></pre>
                </details>
            <?php endif; ?>

            <a href="../login.php" class="btn btn-primary">
                Login ke Akun →
            </a>

            <p class="auth-footer">
                Sudah punya akun?
                <a href="../login.php">Login di sini</a>
            </p>
        </div>
    </div>

</body>
</html>

<?php
$conn->close();
?>
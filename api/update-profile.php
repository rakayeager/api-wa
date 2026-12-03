<?php

session_start();

require_once "../config/database.php";
require_once "../functions/fonnte.php";


// ==================================================
// 1. CEK LOGIN
// ==================================================

if (!isset($_SESSION["user_id"])) {

    header("Location: ../login.php");

    exit;
}


// ==================================================
// 2. CEK METHOD
// ==================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    die("Method tidak diizinkan.");

}


// ==================================================
// 3. AMBIL DATA
// ==================================================

$user_id = $_SESSION["user_id"];

$nama = trim($_POST["nama"] ?? "");

$email = trim($_POST["email"] ?? "");

$no_hp = trim($_POST["no_hp"] ?? "");


// ==================================================
// 4. VALIDASI
// ==================================================

if (
    $nama === "" ||
    $email === "" ||
    $no_hp === ""
) {

    die("
        <h2>Update Gagal</h2>

        <p>
            Semua field wajib diisi.
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ");

}


// ==================================================
// 5. VALIDASI EMAIL
// ==================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("
        <h2>Update Gagal</h2>

        <p>
            Format email tidak valid.
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ");

}


// ==================================================
// 6. BERSIHKAN NOMOR
// ==================================================

$no_hp = preg_replace(
    '/[^0-9]/',
    '',
    $no_hp
);


// ==================================================
// 7. VALIDASI NOMOR
// ==================================================

if (
    strlen($no_hp) < 10 ||
    strlen($no_hp) > 15
) {

    die("
        <h2>Update Gagal</h2>

        <p>
            Nomor WhatsApp tidak valid.
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ");

}


// ==================================================
// 8. CEK EMAIL MILIK USER LAIN
// ==================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM users
     WHERE email = ?
     AND id != ?"
);

$stmt->bind_param(
    "si",
    $email,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $stmt->close();

    die("
        <h2>Update Gagal</h2>

        <p>
            Email tersebut sudah digunakan akun lain.
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ");
}

$stmt->close();


// ==================================================
// 9. CEK NOMOR MILIK USER LAIN
// ==================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM users
     WHERE no_hp = ?
     AND id != ?"
);

$stmt->bind_param(
    "si",
    $no_hp,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $stmt->close();

    die("
        <h2>Update Gagal</h2>

        <p>
            Nomor WhatsApp tersebut sudah digunakan
            akun lain.
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ");
}

$stmt->close();


// ==================================================
// 10. UPDATE DATABASE
// ==================================================

$stmt = $conn->prepare(
    "UPDATE users
     SET nama = ?,
         email = ?,
         no_hp = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sssi",
    $nama,
    $email,
    $no_hp,
    $user_id
);


if (!$stmt->execute()) {

    echo "
        <h2>Update Gagal</h2>

        <p>
            Data gagal diperbarui.
        </p>

        <p>
            Error:
            " . htmlspecialchars($stmt->error) . "
        </p>

        <a href='../update-profile.php'>
            Kembali
        </a>
    ";

    $stmt->close();

    $conn->close();

    exit;
}


$stmt->close();


// ==================================================
// 11. UPDATE SESSION
// ==================================================

$_SESSION["nama"] = $nama;

$_SESSION["email"] = $email;

$_SESSION["no_hp"] = $no_hp;


// ==================================================
// 12. BUAT PESAN WHATSAPP
// ==================================================

$pesan = "🔔 PROFILE BERHASIL DIPERBARUI

Halo, {$nama}! 👋

Informasi profile akun Anda telah berhasil diperbarui.

📧 Email:
{$email}

📱 WhatsApp:
{$no_hp}

Perubahan telah tersimpan di sistem.

Jika Anda tidak melakukan perubahan ini, segera hubungi administrator.

Terima kasih.";


// ==================================================
// 13. KIRIM WHATSAPP
// ==================================================

$hasilWhatsApp = kirimWhatsApp(
    $no_hp,
    $pesan
);


// ==================================================
// 14. CEK STATUS WA
// ==================================================

$waBerhasil = false;

if (
    isset($hasilWhatsApp["status"]) &&
    (
        $hasilWhatsApp["status"] === true ||
        $hasilWhatsApp["status"] === 1 ||
        $hasilWhatsApp["status"] === "1" ||
        $hasilWhatsApp["status"] === "true"
    )
) {

    $waBerhasil = true;
}

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile Berhasil - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="../style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
</head>
<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card" style="text-align: center;">
            <div class="status-icon <?= $waBerhasil ? 'success' : 'warning' ?>">
                <?= $waBerhasil ? "✓" : "!" ?>
            </div>

            <h1>Profile Diperbarui!</h1>
            <p class="subtitle">Perubahan data akun Anda telah disimpan.</p>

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
                    <strong>✓ Notifikasi WhatsApp berhasil dikirim!</strong><br>
                    Silakan cek WhatsApp Anda untuk konfirmasi perubahan.
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <strong>⚠ Profile berhasil diperbarui.</strong><br>
                    Namun notifikasi WhatsApp gagal dikirim.
                </div>
                <details class="debug-box">
                    <summary>Lihat response Fonnte</summary>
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
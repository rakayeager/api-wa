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
// 3. AMBIL DATA SESSION
// ==================================================

$user_id = $_SESSION["user_id"];

$nama = $_SESSION["nama"];

$email = $_SESSION["email"];

$no_hp = $_SESSION["no_hp"];


// ==================================================
// 4. BUAT PESAN WHATSAPP
// ==================================================

$pesan = "âš ï¸ AKUN TELAH DIHAPUS

Halo, {$nama}.

Akun Anda telah berhasil dihapus dari sistem.

ðŸ“§ Email:
{$email}

ðŸ“± WhatsApp:
{$no_hp}

Data akun Anda sudah tidak dapat digunakan
untuk login kembali.

Jika Anda tidak melakukan penghapusan akun ini,
segera hubungi administrator.

Terima kasih telah menggunakan sistem kami.";


// ==================================================
// 5. KIRIM NOTIFIKASI WHATSAPP
// ==================================================

$hasilWhatsApp = kirimWhatsApp(
    $no_hp,
    $pesan
);


// ==================================================
// 6. CEK STATUS WHATSAPP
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


// ==================================================
// 7. HAPUS USER DARI DATABASE
// ==================================================

$stmt = $conn->prepare(
    "DELETE FROM users WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $user_id
);


if (!$stmt->execute()) {

    echo "

        <h2>Hapus Akun Gagal</h2>

        <p>
            Data akun gagal dihapus dari database.
        </p>

        <p>
            Error:
            " . htmlspecialchars($stmt->error) . "
        </p>

        <a href='../dashboard.php'>
            Kembali ke Dashboard
        </a>

    ";

    $stmt->close();

    $conn->close();

    exit;
}


$stmt->close();


// ==================================================
// 8. HAPUS SESSION
// ==================================================

$_SESSION = array();


// Hapus cookie session jika tersedia

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}


session_destroy();


// ==================================================
// 9. TUTUP DATABASE
// ==================================================

$conn->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Dihapus - Sistem Informasi Siswa</title>
    <link rel="stylesheet" href="../style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-card" style="text-align: center;">
        <div class="status-icon <?= $waBerhasil ? 'success' : 'warning' ?>">
            <?= $waBerhasil ? "✓" : "!" ?>
        </div>

        <h1>Akun Berhasil Dihapus</h1>
        <p class="subtitle">Akun Anda telah berhasil dihapus dari sistem secara permanen.</p>

        <?php if ($waBerhasil): ?>
            <div class="alert alert-success">
                <strong>✓ Notifikasi WhatsApp berhasil dikirim!</strong><br>
                Silakan cek WhatsApp Anda untuk melihat notifikasi penghapusan akun.
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <strong>⚠️ Akun berhasil dihapus.</strong><br>
                Namun notifikasi WhatsApp gagal dikirim.
            </div>
            <details class="debug-box">
                <summary>Lihat response Fonnte</summary>
                <pre><?php print_r($hasilWhatsApp); ?></pre>
            </details>
        <?php endif; ?>

        <a href="../login.php" class="btn btn-primary">
            Kembali ke Login →
        </a>
    </div>
</div>

</body>
</html>

<?php

require_once "../functions/fonnte.php";

$nomor = "081234567890";

$pesan = "Halo 👋

Ini adalah pesan percobaan dari project API WhatsApp.

Jika pesan ini diterima, berarti integrasi Fonnte berhasil.";

$result = kirimWhatsApp($nomor, $pesan);

echo "<pre>";
print_r($result);
echo "</pre>";
<?php

require_once __DIR__ . "/../config/fonnte.php";

function formatNomorWhatsApp($nomor)
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    }

    return $nomor;
}


function kirimWhatsApp($nomor, $pesan)
{
    global $fonnte_token;

    $target = formatNomorWhatsApp($nomor);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",

        CURLOPT_POSTFIELDS => [
            "target" => $target,
            "message" => $pesan,
            "countryCode" => "62"
        ],

        CURLOPT_HTTPHEADER => [
            "Authorization: " . $fonnte_token
        ],
    ]);

    $response = curl_exec($curl);

    $error = curl_error($curl);

    curl_close($curl);

    if ($error) {
        return [
            "status" => false,
            "error" => $error,
            "response" => null
        ];
    }

    $responseData = json_decode($response, true);

    return [
        "status" => $responseData["status"] ?? false,
        "error" => null,
        "response" => $responseData
    ];
}
<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

include '../db_connection.php';

$yaziSorgu = $conn->query("SELECT COUNT(*) AS sayi FROM hakkimizda");
$yazi = $yaziSorgu->fetch_assoc()['sayi'];

$resimSorgu = $conn->query("SELECT COUNT(*) AS sayi FROM fiyatlar WHERE resimler IS NOT NULL AND resimler != ''");
$resim = $resimSorgu->fetch_assoc()['sayi'];

$uyeSorgu = $conn->query("SELECT COUNT(*) AS sayi FROM users");
$uye = $uyeSorgu->fetch_assoc()['sayi'];

echo json_encode([
    'yazi' => $yazi,
    'resim' => $resim,
    'uye'  => $uye
]);

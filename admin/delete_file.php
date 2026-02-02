<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    http_response_code(403);
    exit("Yetkisiz erişim");
}

$file = $_POST['file'];
$full_path = "../" . $file;

if (file_exists($full_path)) {
    unlink($full_path);
    echo "Silindi";
} else {
    echo "Dosya bulunamadı";
}

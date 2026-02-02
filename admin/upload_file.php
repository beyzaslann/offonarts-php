<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    http_response_code(403);
    exit("Yetkisiz erişim");
}

$upload_dir = "../uploads/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
    $name = basename($_FILES['images']['name'][$key]);
    $target = $upload_dir . time() . "_" . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $name);
    move_uploaded_file($tmp_name, $target);
}

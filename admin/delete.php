<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$type = $_GET['type'];
$id = intval($_GET['id']);

if (!in_array($type, ['hakkimizda', 'fiyatlar'])) {
    die("Geçersiz içerik türü!");
}

$stmt = $conn->prepare("DELETE FROM $type WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: $type.php");
    exit;
} else {
    echo "Silme başarısız!";
}

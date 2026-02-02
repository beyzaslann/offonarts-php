<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    exit("Yetkisiz giriş!");
}
include 'config.php';

$id = intval($_GET['id']);
$conn->query("DELETE FROM backgroundlar WHERE id = $id");
header("Location: background.php");
exit;

<?php
$servername = "localhost"; // veya sunucu IP'n
$username = "root";        // genelde "root"
$password = "";            // XAMPP veya WAMP'de genelde boş
$dbname = "kullanici"; // senin veritabanı adın

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
?>

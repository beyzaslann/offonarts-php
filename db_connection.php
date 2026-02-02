<?php

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "kullanici";

if (!isset($conn)) {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }
}

register_shutdown_function(function() use ($conn) {
    if (isset($conn)) {
        $conn->close();
    }
});

$sql = "SELECT * FROM fiyatlar"; 
$result = $conn->query($sql);

$sql = "SELECT * FROM hakkimizda"; 
$result = $conn->query($sql);

?>

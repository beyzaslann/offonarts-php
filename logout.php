<?php
session_start();
session_unset(); // Oturumdaki tüm verileri temizler
session_destroy(); // Oturumu tamamen sonlandırır

header("Location: index.php"); // Anasayfaya yönlendirir
exit;
?>
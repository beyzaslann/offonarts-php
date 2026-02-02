<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Hizmet Ekle</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/hizmet_ekle.css"> <!-- Bu dosyayı oluşturacağız -->
</head>
<body>
<div class="container fade-in">
    <header>
        <h1>➕ Yeni Hizmet Ekle</h1>
        <a href="fiyatlar.php" class="btn back">⬅ Geri</a>
    </header>

    <div class="card form-card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" action="hizmet_kaydet.php" onsubmit="return formatFiyatAraligi();">
                <label>Hizmet Görseli:</label>
                <input type="file" name="resim" accept="image/*" required>

                <label>İçerik:</label>
                <input type="text" name="icerik" required>

                <div class="fiyat-row">
                    <div class="fiyat-col">
                        <label>Minimum Fiyat (₺):</label>
                        <input type="number" name="minFiyat" id="minFiyat" placeholder="Örn: 10000" required>
                    </div>

                    <div class="fiyat-col">
                        <label>Maksimum Fiyat (₺):</label>
                        <input type="number" name="maxFiyat" id="maxFiyat" placeholder="Örn: 100000">

                    </div>
                </div>

                <input type="hidden" name="fiyatAraligi" id="fiyatAraligi">

                <label>Zaman:</label>
                <input type="text" name="zaman" placeholder="İsteğe bağlı">

                <button type="submit" class="btn">💾 Kaydet</button>
            </form>
        </div>
    </div>
</div>

        <script>
                function formatFiyatAraligi() {
                    const min = document.getElementById('minFiyat').value.trim();
                    const max = document.getElementById('maxFiyat').value.trim();
                    const hiddenInput = document.getElementById('fiyatAraligi');

                    if (!min) {
                        alert("Lütfen minimum fiyatı giriniz.");
                        return false;
                    }

                    if (max && parseFloat(max) > parseFloat(min)) {
                        hiddenInput.value = `${min}₺ - ${max}₺`;
                    } else {
                        hiddenInput.value = `${min}₺`;
                    }

                    return true;
                }
        </script>

</body>
</html>

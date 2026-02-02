<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bolum = $_POST['bolum'];
    $resimURL = '';

    if (isset($_FILES['resim']) && $_FILES['resim']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES['resim']['name']);
        $target = $upload_dir . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $filename);

        if (move_uploaded_file($_FILES['resim']['tmp_name'], $target)) {
            $resimURL = "uploads/" . basename($target);
            $stmt = $conn->prepare("INSERT INTO backgroundlar (bolum, resim) VALUES (?, ?)");
            $stmt->bind_param("ss", $bolum, $resimURL);
            $stmt->execute();
        }
    }
}

$result = $conn->query("SELECT * FROM backgroundlar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Arka Plan Ayarları</title>
    <link rel="stylesheet" href="css/background.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="container fade-in">
    <header>
        <h1>🎨 Arka Plan Yönetimi</h1>
        <a href="index.php" class="btn back">⬅ Geri</a>
    </header>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <label for="bolum">Sayfa Bölümü:</label>
            <select name="bolum" id="bolum" required>
                <option value="">Bölüm Seçin</option>
                <option value="home">Giriş (home)</option>
                <option value="portfolio">Hizmetler (portfolio)</option>
                <option value="contact-us">İletişim (contact-us)</option>
            </select>

            <label for="resim">Görsel Seç:</label>
            <input type="file" name="resim" id="resim" accept="image/*" required>

            <button type="submit" class="btn">📤 Yükle</button>
        </form>
    </div>

    <h2 class="section-title">🖼️ Yüklenmiş Görseller</h2>

    <div class="gallery">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="gallery-item">
                <img src="../<?= $row['resim'] ?>" alt="Görsel">
                <div class="info">
                    <span><strong>ID:</strong> <?= $row['id'] ?></span>
                    <span><strong>Bölüm:</strong> <?= $row['bolum'] ?></span>
                </div>
                <a href="delete_background.php?id=<?= $row['id'] ?>" class="btn danger" onclick="return confirm('Silinsin mi?')">❌ Sil</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$result = $conn->query("SELECT * FROM fiyatlar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Fiyatlar Yönetimi</title>
    <link rel="stylesheet" href="css/fiyatlar.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <header>
        <h1>💰 Hizmetler</h1>
        <a href="index.php" class="btn back">⬅ Geri</a>
        <a href="yeni_hizmet_ekle.php" class="btn add">➕ Yeni Hizmet Ekle</a>
    </header>

    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <?php
                    $resimYolu = "../" . $row['resimler'];
                    if (!empty($row['resimler']) && file_exists($resimYolu)) {
                        echo '<img src="' . $resimYolu . '" alt="Hizmet Görseli">';
                    } else {
                        echo '<div class="no-image">[Görsel Yok]</div>';
                    }
                ?>
                <div class="card-body">
                    <h3><?= htmlspecialchars($row['icerik']) ?></h3>
                    <p><strong>Fiyat:</strong> <?= htmlspecialchars($row['fiyatAraligi']) ?></p>
                    <p><strong>Zaman:</strong> <?= htmlspecialchars($row['zaman']) ?></p>
                    <div class="card-actions">
                        <a href="edit.php?type=fiyatlar&id=<?= $row['id'] ?>" class="btn small">✏️ Düzenle</a>
                        <a href="delete.php?type=fiyatlar&id=<?= $row['id'] ?>" class="btn small danger" onclick="return confirm('Silmek istediğine emin misin?')">🗑️ Sil</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>

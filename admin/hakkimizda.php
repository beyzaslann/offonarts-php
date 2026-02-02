<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$result = $conn->query("SELECT * FROM hakkimizda ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hakkımızda Yönetimi</title>
    <link rel="stylesheet" href="css/hakkimizda.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1>📘 Makale Düzenleme</h1>
            <a href="index.php" class="btn back">⬅ Geri</a>
        </header>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bölüm</th>
                        <th>Başlık</th>
                        <th>İçerik</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= ucfirst($row['bolum']) ?></td>
                        <td><?= htmlspecialchars($row['baslik']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['icYazi'])) ?></td>
                        <td>
                            <a href="edit.php?type=hakkimizda&id=<?= $row['id'] ?>" class="btn small">✏️</a>
                            <a href="delete.php?type=hakkimizda&id=<?= $row['id'] ?>" class="btn small danger" onclick="return confirm('Silmek istediğine emin misin?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Silme işlemi kontrolü
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM mesajlar WHERE id = $id");
    header("Location: mesajlar.php");
    exit;
}

$result = $conn->query("SELECT * FROM mesajlar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>📬 Gelen Mesajlar</title>
    <link rel="stylesheet" href="css/panel-style.css"> <!-- yeni stil dosyası -->
    <style>
        .mesaj-tablosu {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .mesaj-tablosu th,
        .mesaj-tablosu td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .mesaj-tablosu th {
            background-color: #ff7d27;
            color: white;
        }

        .mesaj-tablosu tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .mesaj-tablosu tr:hover {
            background-color: #f1f1f1;
        }

        .button {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        .button.back {
            background: #777;
            color: #fff;
        }

        .button.delete {
            background: #e74c3c;
            color: white;
        }

        .panel {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 40px;
        }

        h2 {
            margin-bottom: 20px;
            color: #ff7d27;
        }

        .delete-icon {
            font-size: 15px;
            margin-left: 4px;
        }
    </style>
</head>
<body>
<div class="panel">
    <h2>📬 Gelen Kullanıcı Mesajları</h2>
    <a href="index.php" class="button back">⬅ Geri</a>

    <table class="mesaj-tablosu">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Email</th>
                <th>Mesaj</th>
                <th>Tarih</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['kullanici_adi']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['kullanici_mesaji'])) ?></td>
                <td><?= $row['tarih'] ?></td>
                <td>
                    <a href="mesajlar.php?delete=<?= $row['id'] ?>" class="button delete" onclick="return confirm('Bu mesaj silinsin mi?')">
                        Sil 🗑
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

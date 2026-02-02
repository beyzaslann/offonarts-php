<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Silme işlemi
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: kullanicilar.php");
    exit;
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi</title>
    <link rel="stylesheet" href="css/panel-style.css">
    <style>
        .panel {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 40px;
        }

        h2 {
            margin-bottom: 20px;
            color: #ff7d27;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: #ff7d27;
            color: #fff;
        }

        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .button {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-right: 4px;
        }

        .button.back {
            background: #777;
            color: #fff;
        }

        .button.edit {
            background: #3498db;
            color: white;
        }

        .button.delete {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
<div class="panel">
    <h2>👥 Kayıtlı Kullanıcılar</h2>
    <a href="index.php" class="button back">⬅ Geri</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kullanıcı Adı</th>
                <th>Email</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <!-- Edit gelecekte eklenecekse -->
                    <!-- <a href="kullanici_duzenle.php?id=<?= $user['id'] ?>" class="button edit">Düzenle</a> -->
                    <a href="kullanicilar.php?delete=<?= $user['id'] ?>" class="button delete" onclick="return confirm('Bu kullanıcı silinsin mi?')">Sil 🗑</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

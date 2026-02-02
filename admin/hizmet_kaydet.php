<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$mesaj = "";
$mesajTipi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $icerik = $_POST['icerik'];
    $fiyat = $_POST['fiyatAraligi'];
    $zaman = $_POST['zaman'];
    $resimYolu = "";

    if (isset($_FILES['resim']) && $_FILES['resim']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = time() . "_" . basename($_FILES['resim']['name']);
        $targetPath = $uploadDir . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $fileName);

        if (move_uploaded_file($_FILES['resim']['tmp_name'], $targetPath)) {
            $resimYolu = str_replace('\\', '/', "uploads/" . basename($targetPath));
        }
    }

    $stmt = $conn->prepare("INSERT INTO fiyatlar (resimler, icerik, fiyatAraligi, zaman) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $resimYolu, $icerik, $fiyat, $zaman);

    if ($stmt->execute()) {
        $mesaj = "✅ Hizmet başarıyla eklendi!";
        $mesajTipi = "success";
    } else {
        $mesaj = "❌ Hata oluştu: " . $conn->error;
        $mesajTipi = "error";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hizmet Kayıt Durumu</title>
    <link rel="stylesheet" href="css/hizmet_kaydet.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .message-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.6s ease-in-out forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .message-box h2 {
            color: #ff7d27;
            font-size: 24px;
        }

        .message-box p.success {
            color: #2ecc71;
            font-weight: bold;
            margin-top: 20px;
        }

        .message-box p.error {
            color: #e74c3c;
            font-weight: bold;
            margin-top: 20px;
        }

        .btn {
            background-color: #ff7d27;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 25px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #e0671a;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h2>📦 Hizmet Kayıt Durumu</h2>
        <?php if (!empty($mesaj)): ?>
            <p class="<?= $mesajTipi ?>"><?= $mesaj ?></p>
            <a href="fiyatlar.php" class="btn">⬅ Fiyat Listesine Dön</a>
        <?php else: ?>
            <p class="error">Yetkisiz erişim.</p>
            <a href="yeni_hizmet_ekle.php" class="btn">⬅ Geri Dön</a>
        <?php endif; ?>
    </div>
</body>
</html>

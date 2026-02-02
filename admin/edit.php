<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$type = $_GET['type'];
$id = intval($_GET['id']);

if (!in_array($type, ['hakkimizda', 'fiyatlar'])) {
    die("Geçersiz içerik türü!");
}

$stmt = $conn->prepare("SELECT * FROM $type WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("İçerik bulunamadı!");
}

$min = $max = '';

if ($type === 'fiyatlar' && !empty($data['fiyatAraligi'])) {
    $fiyatSplit = explode('-', str_replace('₺', '', $data['fiyatAraligi']));
    $min = trim($fiyatSplit[0]);
    $max = isset($fiyatSplit[1]) ? trim($fiyatSplit[1]) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'hakkimizda') {
        $baslik = $_POST['baslik'];
        $icYazi = $_POST['icYazi'];
        $update = $conn->prepare("UPDATE hakkimizda SET baslik = ?, icYazi = ? WHERE id = ?");
        $update->bind_param("ssi", $baslik, $icYazi, $id);
    } else if ($type === 'fiyatlar') {
        $icerik = $_POST['icerik'];
        $zaman = $_POST['zaman'];
        $minFiyat = $_POST['minFiyat'];
        $maxFiyat = $_POST['maxFiyat'];
        $fiyatAraligi = $maxFiyat ? "{$minFiyat}₺ - {$maxFiyat}₺" : "{$minFiyat}₺";

        $resimURL = $data['resimler'];
        if (isset($_FILES['resim']) && $_FILES['resim']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $filename = time() . "_" . basename($_FILES['resim']['name']);
            $target_path = $upload_dir . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $filename);

            if (move_uploaded_file($_FILES['resim']['tmp_name'], $target_path)) {
                $resimURL = "uploads/" . basename($target_path);
            }
        }

        $update = $conn->prepare("UPDATE fiyatlar SET resimler = ?, icerik = ?, fiyatAraligi = ?, zaman = ? WHERE id = ?");
        $update->bind_param("ssssi", $resimURL, $icerik, $fiyatAraligi, $zaman, $id);
    }

    if ($update->execute()) {
        header("Location: $type.php");
        exit;
    } else {
        $error = "Güncelleme başarısız!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İçerik Düzenle</title>
    <link rel="stylesheet" href="css/edit.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
</head>
<body>
<div class="edit-container">
    <h2>📝 Fiyatlar Düzenleme</h2>
    <a href="<?= $type ?>.php" class="btn back">⬅ Geri</a>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data" class="edit-form">
        <?php if ($type === 'hakkimizda'): ?>
            <label>Başlık:</label>
            <input type="text" name="baslik" value="<?= htmlspecialchars($data['baslik']) ?>" required>

            <label>İçerik Yazısı:</label>
            <textarea name="icYazi" rows="6" required><?= htmlspecialchars($data['icYazi']) ?></textarea>

        <?php elseif ($type === 'fiyatlar'): ?>
            <label>Mevcut Resim:</label>
            <img src="../<?= htmlspecialchars($data['resimler']) ?>" class="img-preview">

            <label>Yeni Resim Yükle:</label>
            <input type="file" name="resim" accept="image/*">

            <label>İçerik:</label>
            <input type="text" name="icerik" value="<?= htmlspecialchars($data['icerik']) ?>" required>

            <label>Minimum Fiyat (₺):</label>
            <input type="number" name="minFiyat" id="minFiyat" placeholder="Örn: 10000" value="<?= $min ?>" required>

            <label>Maksimum Fiyat (₺):</label>
            <input type="number" name="maxFiyat" id="maxFiyat" placeholder="Örn: 100000" value="<?= $max ?>">

            <label>Zaman:</label>
            <input type="text" name="zaman" value="<?= htmlspecialchars($data['zaman']) ?>" placeholder="İsteğe bağlı">
        <?php endif; ?>

        <button type="submit" class="btn">💾 Kaydet</button>
    </form>
</div>
</body>
</html>

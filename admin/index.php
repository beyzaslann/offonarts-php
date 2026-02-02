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
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>OffonArts</h2>
    </div>
    
    <ul class="sidebar-menu">
        <li><a href="kullanicilar.php">👤 Kullanıcılar</a></li>
        <li><a href="hakkimizda.php">📄 Makaleler</a></li>
        <li><a href="fiyatlar.php">💰 Hizmetler</a></li>
        <li><a href="background.php">🖼 Arka Planlar</a></li>
        <li><a href="mesajlar.php" class="button">📬 Gelen Mesajlar</a></li>
        <li><a href="logout.php" class="logout">🚪 Çıkış</a></li>
    </ul>
    
    <div class="dark-toggle">
    <label class="switch">
        <input type="checkbox" id="darkToggle">
        <span class="slider"></span>
    </label>
    <span class="toggle-label">Dark Mode</span>
</div>
</div>

<div class="main-content">
    <h1>📊 Administrator</h1>
    <div class="stats-grid">
        <div class="stat-card">
            <h3>📝 Yazı Sayısı</h3>
            <p id="stat-yazi">0</p>
        </div>
        <div class="stat-card">
            <h3>🖼 Görsel Sayısı</h3>
            <p id="stat-resim">0</p>
        </div>
        <div class="stat-card">
            <h3>👥 Üye Sayısı</h3>
            <p id="stat-uye">0</p>
        </div>
    </div>
    <?php
            include 'config.php';
            $mesajlar = $conn->query("SELECT kullanici_adi, kullanici_mesaji, tarih FROM mesajlar ORDER BY id DESC");
            ?>
            <div class="mesajlar-slider">
                <h3>📬 Son Gelen Mesajlar</h3>
                <div class="slider-container">
                    <ul class="message-list">
                        <?php while ($msg = $mesajlar->fetch_assoc()): ?>
                            <li>
                                <strong><?= htmlspecialchars($msg['kullanici_adi']) ?>:</strong> <?= htmlspecialchars($msg['kullanici_mesaji']) ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
</div>

<script src="js/dashboard.js"></script>
</body>
</html>

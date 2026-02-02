<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    die("Yetkisiz erişim!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dosya Yöneticisi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .upload-zone {
            border: 2px dashed #aaa;
            padding: 40px;
            text-align: center;
            margin-bottom: 20px;
            background: #fafafa;
            cursor: pointer;
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .thumb {
            position: relative;
        }
        .thumb img {
            width: 120px;
            border-radius: 4px;
        }
        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            width: 24px;
            height: 24px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="panel">
    <h2>🗂️ Gelişmiş Dosya Yöneticisi</h2>

    <div class="upload-zone" id="uploadZone">
        Görselleri buraya sürükle veya tıkla
        <input type="file" id="fileInput" multiple hidden>
    </div>

    <div class="gallery" id="gallery">
        <?php
        $files = glob("../uploads/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
        foreach ($files as $file):
            $short = substr($file, 3);
        ?>
        <div class="thumb" data-path="<?= $short ?>">
            <button class="delete-btn" onclick="deleteImage('<?= $short ?>')">×</button>
            <img src="../<?= $short ?>" alt="">
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.getElementById('uploadZone').addEventListener('click', () => {
    document.getElementById('fileInput').click();
});

document.getElementById('uploadZone').addEventListener('dragover', e => {
    e.preventDefault();
    e.target.style.background = '#e0e0e0';
});

document.getElementById('uploadZone').addEventListener('dragleave', e => {
    e.preventDefault();
    e.target.style.background = '#fafafa';
});

document.getElementById('uploadZone').addEventListener('drop', e => {
    e.preventDefault();
    e.target.style.background = '#fafafa';
    uploadFiles(e.dataTransfer.files);
});

document.getElementById('fileInput').addEventListener('change', e => {
    uploadFiles(e.target.files);
});

function uploadFiles(files) {
    const formData = new FormData();
    for (const file of files) {
        formData.append('images[]', file);
    }

    fetch('upload_file.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(() => location.reload());
}

function deleteImage(path) {
    if (!confirm("Bu dosyayı silmek istiyor musun?")) return;

    fetch('delete_file.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'file=' + encodeURIComponent(path)
    })
    .then(res => res.text())
    .then(() => location.reload());
}
</script>
</body>
</html>

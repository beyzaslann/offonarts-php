<?php
session_start();
include 'db_connection.php';

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Form verilerini al
    $kullaniciAdi = $_POST['username'];
    $email = $_POST['email'];
    $sifre = $_POST['password'];

    // Aynı kullanıcı adı var mı kontrolü
    $kontrol = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $kontrol->bind_param("s", $kullaniciAdi);
    $kontrol->execute();
    $kontrolSonuc = $kontrol->get_result();

    if ($kontrolSonuc->num_rows > 0) {
        $message = "❗ Bu kullanıcı adı zaten kayıtlı. Lütfen başka bir ad seçin.";
        $messageType = "error";
    } else {
        // Güvenli kayıt
        $sql = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $sql->bind_param("sss", $kullaniciAdi, $email, $sifre);

        if ($sql->execute()) {
            $message = "✅ Kayıt başarılı! <a href='login.php'>Giriş yap</a>";
            $messageType = "success";
        } else {
            $message = "❌ Kayıt sırasında bir hata oluştu: " . $sql->error;
            $messageType = "error";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('img/backregister.jpg'); /* Arka plan resmi */
            background-size: cover; /* Resmi tam sayfaya yayar */
            background-position: center; /* Resmi ortalar */
            background-attachment: fixed; /* Resmi sabitler */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-weight: 600;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #555;
        }

        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #fb8800;
            outline: none;
            background-color: #fff;
        }

        button {
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            text-shadow: 0px 2px 3px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #fb8800 0%, #fbb700 100%);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            opacity: 0.9;
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
        }

        .form-footer a {
            text-decoration: none;
            color: #fbb700;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .form-footer a:hover {
            color: #fb8800;
        }

        .message {
            margin-top: 15px;
            font-size: 14px;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
        }

        .message.success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Kayıt Ol</h2>
        <form method="post" action="">
            <label for="username">Kullanıcı Adı:</label>
            <input type="text" name="username" id="username" placeholder="Kullanıcı adınızı girin" required>

            <label for="email">E-posta:</label>
            <input type="email" name="email" id="email" placeholder="E-posta adresinizi girin" required>

            <label for="password">Şifre:</label>
            <input type="password" name="password" id="password" placeholder="Şifrenizi girin" required>

            <button type="submit">Kayıt Ol</button>
        </form>
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>"> <?php echo $message; ?> </div>
        <?php endif; ?>
        <div class="form-footer">
            <p>Zaten bir hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
        </div>
    </div>
</body>
</html>
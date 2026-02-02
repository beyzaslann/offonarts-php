<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: forgot_password.php");
    exit;
}

include 'db_connection.php';

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newPassword = $_POST['password'];
    $username = $_SESSION['username'];

    if (strlen($newPassword) < 6) {
        $message = "Şifre en az 6 karakter uzunluğunda olmalıdır!";
        $messageType = "error";
    } else {
        $sql = "UPDATE users SET password = ? WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $newPassword, $username);

            if ($stmt->execute()) {
                $message = "Şifreniz başarıyla sıfırlandı. Giriş sayfasına yönlendiriliyorsunuz.";
                $messageType = "success";
                unset($_SESSION['username']);
                header("refresh:3; url=login.php"); // 3 saniye sonra login.php'ye yönlendirir
            } else {
                $message = "Şifre sıfırlama işlemi başarısız oldu!";
                $messageType = "error";
            }

            $stmt->close();
        } else {
            $message = "Veritabanı sorgusu hazırlanamıyor!";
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
    <title>Şifre Sıfırla</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('img/backforgot.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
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
            background: linear-gradient(135deg, #fb8800 0%, #fbb700 100%);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            opacity: 0.9;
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
        <h2>Şifre Sıfırla</h2>
        <form method="post" action="">
            <label for="password">Yeni Şifre:</label>
            <input type="password" name="password" id="password" placeholder="Yeni şifrenizi girin" required>
            <button type="submit">Şifreyi Sıfırla</button>
        </form>
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $messageType; ?>"> <?php echo $message; ?> </div>
        <?php endif; ?>
    </div>
</body>
</html>

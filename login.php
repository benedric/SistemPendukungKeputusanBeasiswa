<?php
session_start();
require 'config/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Cek email di database
    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        // Password plain text (tanpa hashing)
        if ($password === $data['password']) {
            $_SESSION['user'] = $data['name'];
            $_SESSION['role'] = $data['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SPK Beasiswa</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            width: 380px;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .input-group {
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            color: #34495e;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #dfe6e9;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #0984e3;
            outline: none;
            box-shadow: 0 0 4px rgba(9, 132, 227, 0.4);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #0984e3;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 5px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #0773c5;
        }

        .error {
            margin-bottom: 15px;
            padding: 10px;
            background: #ff7675;
            color: white;
            border-radius: 8px;
            text-align: center;
            font-size: 14px;
        }

        .info {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #636e72;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>Login SPK Beasiswa</h2>

        <?php if ($error != "") : ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email kamu" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button class="btn-login" type="submit">Masuk</button>
        </form>

        <div class="info">
            SPK Beasiswa – Metode SAW
        </div>
        <div class="info">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>

    </div>

</body>

</html>
<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil level juga
    $stmt = $conn->prepare("SELECT id, password, level FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {

        $stmt->bind_result($id, $hash, $level);
        $stmt->fetch();

        if (password_verify($password, $hash)) {

            // Simpan data session lengkap
            $_SESSION['user_id']  = $id;
            $_SESSION['username'] = $username;
            $_SESSION['level']    = $level;  // ⬅ penting untuk akses fitur

            header("Location: dashboard.php");
            exit;

        } else {
            $message = "❌ Password salah.";
        }

    } else {
        $message = "❌ User tidak ditemukan.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Tambah Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('feb.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(2px);
        }

        .login-box {
            position: relative;
            width: 240px;
            padding: 35px 90px;

            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);

            border-radius: 45px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            border: 2px solid rgba(255,255,255,0.25);

            text-align: center;
            animation: bubbleIn 0.8s ease;
        }

        @keyframes bubbleIn {
            0% { transform: scale(0.7); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        h2 {
            color: white;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* INPUT GROUP FIXED */
        .input-group {
            position: relative;
            width: 80%;
        }

        .input-group input {
            width: 100%;
            padding: 15px 45px 15px 25px; /* ruang kanan untuk ikon 👁️ */
            margin: 10px 0;
            border-radius: 30px;
            border: none;
            outline: none;
        }

        .input-group .fa-user,
        .input-group .fa-lock {
            position: absolute;
            top: 50%;
            left: 5px;
            transform: translateY(-50%);
            color: #444;
            font-size: 18px;
        }

        /* Ikon mata berada di kanan */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: -45px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #444;
            font-size: 18px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #1e40af;
            transform: scale(1.03);
        }

        .error {
            color: #ffdddd;
            margin-top: 10px;
            font-size: 14px;
        }

        a {
            color: #aad7ff;
            text-decoration: none;
        }

        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🔐 Login</h2>

        <form method="post" action="">

            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>

                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Password" 
                       required>

                <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="error"><?= $message ?></p>

        <p style="margin-top: 10px; color:white;">
            Belum punya akun?  
            <a href="register.php">Daftar</a>
        </p>
    </div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>

<?php
require 'db.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "❌ Password tidak cocok.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash);

        if ($stmt->execute()) {
            $message = "✅ Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        } else {
            $message = "❌ Username sudah digunakan.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;

            background: url('feb.jpg') no-repeat center center fixed;
            background-size: cover;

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
            backdrop-filter: blur(3px);
        }

        .box {
            position: relative;
            width: 320px;
            padding: 35px 90px;

            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);

            border-radius: 45px;
            border: 2px solid rgba(255,255,255,0.25);

            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            animation: bubbleIn 0.8s ease;
            text-align: center;
        }

        @keyframes bubbleIn {
            0% { transform: scale(0.7); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        h2 {
            color: white;
            font-size: 26px;
            margin-bottom: 25px;
        }

        /* WRAP INPUT */
        .input-group {
            position: relative;
            width: 80%;
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 30px;
            border-radius: 50px;
            border: none;
            outline: none;
            font-size: 15px;
        }

        /* Ikon kiri */
        .input-group i.fa-user,
        .input-group i.fa-lock {
            position: absolute;
            top: 50%;
            left: 7px;
            transform: translateY(-50%);
            color: #555;
            font-size: 17px;
        }

        /* Ikon mata */
        .toggle-password {
            position: absolute;
            left: 275px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #555;
            font-size: 17px;
        }

        button {
            width: 100%;
            padding: 12px;

            background: #16a34a;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.28s;
            margin-top: 8px;
        }

        button:hover {
            background: #0f6a36;
            transform: scale(1.04);
        }

        .msg {
            margin-top: 15px;
            font-size: 14px;
            color: white;
        }

        .success { color: #8aff94; }
        .error   { color: #ffb4b4; }

        a { color: #aad7ff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="box">
        <h2>📝 Register</h2>

        <form method="post" action="">

            <!-- Username + icon -->
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <!-- Password -->
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="fa fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
            </div>

            <!-- Confirm password -->
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" id="confirm" name="confirm" placeholder="Konfirmasi Password" required>
                <i class="fa fa-eye toggle-password" onclick="togglePassword('confirm', this)"></i>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <p class="msg <?= (strpos($message,'✅')!==false?'success':'error') ?>">
            <?= $message ?>
        </p>

        <p style="margin-top: 8px; color:white;">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>
    </div>

<script>
function togglePassword(id, iconEl) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        iconEl.classList.remove("fa-eye");
        iconEl.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        iconEl.classList.remove("fa-eye-slash");
        iconEl.classList.add("fa-eye");
    }
}
</script>

</body>
</html>

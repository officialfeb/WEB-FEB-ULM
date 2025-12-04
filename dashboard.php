<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Surat - Elegant UI</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: url('feb.jpg') center/cover no-repeat fixed;
        color: white;
        overflow-x: hidden;
    }

    .blur-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        backdrop-filter: blur(12px);
        background: rgba(0,0,0,0.60);
        z-index: 0;
    }

    /* HEADER TOP */
    .top-header {
        position: fixed;
        top: 20px;
        right: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        z-index: 20;
    }

    .welcome-box {
        padding: 10px 18px;
        background: rgba(255,255,255,0.15);
        border-radius: 10px;
        font-weight: bold;
        font-size: 16px;
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0px 2px 8px rgba(0,0,0,0.4);
        white-space: nowrap;
    }

    .logout-btn {
        padding: 12px 22px;
        background: rgba(255, 50, 50, 0.9);
        border-radius: 40px;
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 15px;
        box-shadow: 0px 3px 8px rgba(255,0,0,0.7);
        backdrop-filter: blur(6px);
        transition: 0.25s;
    }

    .logout-btn:hover {
        transform: scale(1.05);
        background: red;
        box-shadow: 0px 0px 12px red;
    }

    /* LOGO CENTER */
    .logo-center {
        width: 100%;
        text-align: center;
        margin-top: 70px;
        position: relative;
        z-index: 5;
    }

    .logo-center img {
        width: 120px;
        opacity: 0.95;
        filter: drop-shadow(0px 0px 8px rgba(0,0,0,0.8));
    }

    .logo-center h1 {
        margin-top: 10px;
        font-size: 24px;
        letter-spacing: 1px;
        text-shadow: 0px 0px 5px black;
    }

    /* SOCIAL ICON STYLE */
    .social-icons {
        width: 100%;
        text-align: center;
        margin-top: 15px;
        margin-bottom: 5px;
    }

    .social-icons img {
        width: 40px;
        margin: 0 10px;
        opacity: 0.9;
        filter: drop-shadow(0px 0px 5px rgba(0,0,0,0.5));
        transition: 0.3s;
    }

    .social-icons img:hover {
        transform: scale(1.15);
        opacity: 1;
        filter: drop-shadow(0px 0px 10px rgba(255,255,255,0.9));
    }

    .container {
        width: 90%;
        max-width: 600px;
        margin: 140px auto 40px;
        position: relative;
        z-index: 2;
        text-align: center;
        animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    h2 {
        margin-top: 30px;
        font-size: 20px;
        font-weight: bold;
        text-shadow: 0px 0px 5px black;
    }

    .btn-menu {
        display: block;
        width: 100%;
        padding: 18px 0;
        border-radius: 45px;
        background: rgba(255,255,255,0.12);
        color: white;
        text-decoration: none;
        font-size: 17px;
        font-weight: bold;
        margin: 18px 0;
        letter-spacing: 1px;
        border: 1px solid rgba(255,255,255,0.25);
        transition: all 0.35s ease;
        backdrop-filter: blur(6px);
        text-align: center;
    }

    .btn-menu:hover {
        background: rgba(255,255,255,0.25);
        box-shadow: 0 0 15px rgba(255,255,255,0.4);
        transform: translateY(-3px);
    }

    /* FOOTER COPYRIGHT */
    .footer {
        width: 100%;
        background:blurw6px);
        color: white;
        text-align: center;
        padding: 12px 0;
        font-size: 13px;
        letter-spacing: 0.5px;
        position: fixed;
        bottom: 0;
        left: 0;
        z-index: 50;
        backdrop-filter: blur(4px);
    }
</style>
</head>
<body>

<div class="blur-overlay"></div>

<!-- TOP RIGHT -->
<div class="top-header">
    <div class="welcome-box">Welcome, <?= $username ?></div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- LOGO TENGAH -->
<div class="logo-center">
    <img src="logo.png" alt="Logo">
    <h1>WEBSITE FEB ULM</h1>
</div>

<!-- SOCIAL ICONS -->
<div class="social-icons">
    <img src="web2.png" alt="Website">
    <img src="ig.png" alt="Instagram">
    <img src="yt.png" alt="YouTube">
    <img src="tele.png" alt="Telegram">
    <img src="wa.png" alt="WhatsApp">
</div>
<div class="container">
    
    <h2>Data Ruang Ujian</h2>
    <a class="btn-menu" href="ruang_ujian.php">📘 Data Ruang Ujian</a>

    <h2>SK (SURAT KEPUTUSAN)</h2>
    <a class="btn-menu" href="data_sk.php">📄 Data SK</a>

    <h2>RASUK (SURAT MASUK)</h2>
    <a class="btn-menu" href="index.php">📥 Data Rasuk</a>

    <h2>SULAR (SURAT KELUAR)</h2>
    <a class="btn-menu" href="sular.php">📤 Data Sular</a>

    <h2>SITOP (IZIN PEMINJAMAN TEMPAT)</h2>
    <a class="btn-menu" href="sitop.php">🏫 Data Sitop</a>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2025 FEB ULM. All Rights Reserved</div>

</body>
</html>

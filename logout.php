<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout...</title>

<style>
    body {
        background:#f0f2f5;
        font-family: Arial, sans-serif;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        margin:0;
    }

    .box {
        background:white;
        padding:40px;
        border-radius:15px;
        text-align:center;
        box-shadow:0 4px 12px rgba(0,0,0,0.15);
        animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity:0; transform:scale(0.9); }
        to { opacity:1; transform:scale(1); }
    }

    .loading {
        width:50px;
        height:50px;
        border:5px solid #ddd;
        border-top:5px solid #0078ff;
        border-radius:50%;
        margin:20px auto;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform:rotate(360deg); }
    }

    h2 {
        margin:0;
        color:#333;
    }

    p {
        color:#555;
        margin-top:10px;
    }
</style>
</head>
<body>

<div class="box">
    <h2>Anda Telah Logout</h2>
    <p>Mengarahkan ke halaman login...</p>
    <div class="loading"></div>
</div>

<script>
    setTimeout(() => {
        window.location.href = "login.php";
    }, 2000);
</script>

</body>
</html>

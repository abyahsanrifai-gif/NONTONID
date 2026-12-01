<?php
session_start();

if (isset($_SESSION['fullname'])) {
    header("Location: dashboard.php");
    exit();
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
</head>
<body>
    <div class="logo-pojok">
        NONTON<span>ID</span>
    </div>
    
    <div class="lang-container">
        <select id="lang-switcher">
            <option value="id">Bahasa Indonesia</option>
            <option value="en">English</option>
        </select>
    </div>
    
    <div class="register-link">
        <p>
            <span data-i18n="new-here">Baru di NONTONID?</span> 
            <a href="daftar.php" id="btnDaftar" data-i18n="reg-now">Daftar Sekarang</a>
        </p>
    </div>

    <div class="login-container">
        <div class="login-box">
            <h2 class="judul-login" data-i18n="login-title">Login</h2>
            <p data-i18n="login-desc">Masuk dan tonton Film-Film serunya!</p>
            <form action="proses_login.php" method="POST">
                <div class="input-namapengguna" data-i18n="label-user">Email</div>
                <input type="text" name="email" id="username" placeholder="Masukkan Email" autocomplete="one-time-code" required>
                
                <div class="input-sandi" data-i18n="label-pass">Kata Sandi</div>
                <input type="password" name="password" id="password" placeholder="Masukkan Kata Sandi" autocomplete="new-password" required>

                <div class="forget-password">
                    <a href="forgot_password.php" id="btnLupaSandi" data-i18n="forget-pass">Lupa Sandi?</a>
                </div>

                <button type="submit" class="btn-login" data-i18n="btn-login">Masuk</button>
            </form>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
</body>
</html>
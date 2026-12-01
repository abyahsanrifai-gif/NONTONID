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
    <title>NONTONID - Daftar</title>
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

    <div class="login-container">
        <div class="daftar-box">
            <h2 class="judul-login" data-i18n="reg-title">Daftar</h2>
            <p data-i18n="reg-desc">Gabung dan mulai eksplorasi Film serunya!</p>
            
            <form id="registerForm" action="proses_daftar.php" method="POST">
                <div class="input-namapengguna" data-i18n="label-fullname">Nama Pengguna</div>
                <input type="text" name="fullname" id="fullname" placeholder="Masukkan Nama Lengkap" required>

                <div class="input-email" data-i18n="label-email">Email</div>
                <input type="email" name="email" id="email" placeholder="contoh@gmail.com" autocomplete="one-time-code" required>

                <div class="input-sandi" data-i18n="label-pass">Kata Sandi</div>
                <input type="password" name="password" id="password" placeholder="Buat Kata Sandi" autocomplete="new-password" required>

                <button type="submit" class="btn-daftar" data-i18n="btn-create">Buat</button>
            </form>

            <div class="back-link">
                <p>
                    <span data-i18n="have-account">Sudah punya akun?</span> 
                    <a href="login.php" data-i18n="link-login">Masuk</a>
                </p>
            </div>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
</body>
</html>
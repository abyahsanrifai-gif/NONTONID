<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}

$fullname = $_SESSION['fullname'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID Premium - Langganan Akun</title>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-Al7OV-lFWvIv3Agb"></script>
    <style>
        body {
            background-color: #141414;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 0;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh;
        }
        .container { width: 90%; max-width: 800px; text-align: center; padding: 20px; }
        h1 { margin-bottom: 10px; color: #fff; }
        .highlight { color: #e50914; }
        p.subtitle { color: #aaa; margin-bottom: 40px; }
        .grid-paket { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        .card-paket {
            background-color: #1f1f1f; border: 2px solid #333; border-radius: 12px;
            padding: 30px; width: 250px; transition: transform 0.3s, border-color 0.3s;
            position: relative;
        }
        .card-paket:hover { transform: translateY(-5px); border-color: #e50914; }
        .card-paket h3 { margin-top: 0; font-size: 1.4rem; }
        .harga { font-size: 1.8rem; font-weight: bold; color: #e50914; margin: 15px 0; }
        .fitur { list-style: none; padding: 0; color: #ccc; margin: 20px 0; font-size: 0.9rem; }
        .fitur li { margin: 10px 0; }
        .btn-beli {
            background-color: #e50914; color: white; border: none;
            padding: 12px 24px; font-weight: bold; border-radius: 6px;
            cursor: pointer; width: 100%; transition: background 0.2s;
        }
        .btn-beli:hover { background-color: #b80710; }
        .btn-back { display: inline-block; margin-top: 30px; color: #aaa; text-decoration: none; font-size: 0.9rem; }
        .btn-back:hover { color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <h1>Buka Akses Tanpa Batas di <span class="highlight">NONTONID</span> 👑</h1>
    <p class="subtitle">Pilih paket terbaikmu dan bayar pakai QRIS/Transfer Bank simulasi bray.</p>

    <div class="grid-paket">
        <!-- Paket 1 Bulan -->
        <div class="card-paket">
            <h3>Paket Bulanan</h3>
            <div class="harga">Rp 29.000</div>
            <ul class="fitur">
                <li>✅ Akses Premium 1 Bulan</li>
                <li>✅ Nonton Sepuasnya</li>
                <li>✅ Kualitas Full HD</li>
            </ul>
            <button onclick="bayarPaket(1, 29000)" class="btn-beli">Pilih Paket</button>
        </div>

        <!-- Paket 3 Bulan -->
        <div class="card-paket" style="border-color: #b8860b;">
            <h3>Paket 3 Bulan</h3>
            <div class="harga">Rp 79.000</div>
            <ul class="fitur">
                <li>✅ Akses Premium 3 Bulan</li>
                <li>✅ Nonton Sepuasnya</li>
                <li>✅ Kualitas 4K Streaming</li>
            </ul>
            <button onclick="bayarPaket(3, 79000)" class="btn-beli" style="background-color: #b8860b;">Pilih Paket</button>
        </div>
    </div>
    <br>
    <a href="dashboard.php" class="btn-back">⬅️ Kembali ke Dashboard</a>
</div>

<script font-weight="bold">
function bayarPaket(durasi, harga) {
    fetch('proses_langganan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `durasi=${durasi}&harga=${harga}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.token) {
            window.snap.pay(data.token, {
                onSuccess: function(result){
                    alert("GOKIL! Pembayaran sukses bray! Akun lu sekarang PREMIUM 👑");
                    window.location.href = 'update_premium.php';
                },
                onPending: function(result){
                    alert("Menunggu pembayaran lu nih, buruan bayar ya!");
                },
                onError: function(result){
                    alert("Aduh, pembayaran gagal. Coba lagi!");
                }
            });
        } else {
            alert("Gagal mendapatkan token pembayaran: " + data.error);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Terjadi kesalahan jaringan bray.");
    });
}
</script>
</body>
</html>
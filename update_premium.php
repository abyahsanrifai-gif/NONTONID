<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['fullname']) || !isset($_SESSION['pending_durasi'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = isset($_SESSION['id_user']) ? intval($_SESSION['id_user']) : 0;
$durasi_bulan = intval($_SESSION['pending_durasi']);

if ($user_id > 0) {
    $query_cek = mysqli_query($conn, "SELECT premium_until FROM users WHERE id = '$user_id'");
    $user_data = mysqli_fetch_assoc($query_cek);
    
    $base_date_sql = "NOW()";
    
    if ($user_data && !empty($user_data['premium_until'])) {
        if (strtotime($user_data['premium_until']) > time()) {
            $base_date_sql = "'" . mysqli_real_escape_string($conn, $user_data['premium_until']) . "'";
        }
    }
    
    $query_update = "UPDATE users SET 
                     is_premium = 1, 
                     premium_until = DATE_ADD($base_date_sql, INTERVAL $durasi_bulan MONTH) 
                     WHERE id = '$user_id'";
                     
    if (mysqli_query($conn, $query_update)) {
        $_SESSION['is_premium'] = 1;

        unset($_SESSION['pending_durasi']);
        unset($_SESSION['pending_order_id']);
        
        echo "<script>
                alert('👑 AKUN KAMU SEKARANG SUDAH PREMIUM!');
                window.location.href = 'dashboard.php';
              </script>";
        exit();
    } else {
        echo "Gagal mengupdate status premium: " . mysqli_error($conn);
    }
} else {
    echo "Sesi user tidak valid. Silakan login ulang.";
}
?>
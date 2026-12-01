<?php
include 'koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cari user berdasarkan email
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Cek password hash
        if (password_verify($password, $user['password'])) {
            // 🚀 DUA JALUR SAKTI: Biar sinkron sama file kuis dan fitur lainnya bray!
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['user_id'] = $user['id']; 
            
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
    
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Email tidak terdaftar!'); window.history.back();</script>";
    }
}
?>
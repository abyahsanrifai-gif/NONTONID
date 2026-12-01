<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// 1. Validasi Autentikasi User
if (!isset($_SESSION['fullname'])) {
    echo json_encode(['unlocked' => false, 'error' => 'Akses ditolak bray']);
    exit;
}

// 2. Ambil parameter & bersihkan input untuk mencegah SQL Injection
$user_id = isset($_SESSION['id_user']) ? intval($_SESSION['id_user']) : (isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0);
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;
$movie_id = isset($_POST['unlock_movie_id']) ? mysqli_real_escape_string($conn, $_POST['unlock_movie_id']) : '';

// Jika user_id kosong atau format movie_id tidak valid, langsung hentikan proses
if ($user_id === 0 || empty($movie_id)) {
    echo json_encode(['unlocked' => false, 'error' => 'Parameter tidak valid bray']);
    exit;
}

// 3. Eksekusi Logika Kelulusan Misi
if ($score >= 50) {
    // 🔍 Cek dulu bray, apakah film ini sudah pernah di-unlock sebelumnya oleh user tersebut?
    $query_cek = "SELECT id FROM unlocked_movies WHERE user_id = '$user_id' AND movie_id = '$movie_id'";
    $hasil_cek = mysqli_query($conn, $query_cek);

    if (mysqli_num_rows($hasil_cek) == 0) {
        // 💾 Jika belum ada, baru insert data baru ke tabel unlocked_movies
        $query_insert = "INSERT INTO unlocked_movies (user_id, movie_id, unlocked_at) VALUES ('$user_id', '$movie_id', NOW())";
        mysqli_query($conn, $query_insert);
    }
    
    // Opsional: Reset last_failed_attempt di tabel users agar cooldown-nya hilang karena misi sudah sukses
    mysqli_query($conn, "UPDATE users SET last_failed_attempt = NULL WHERE id = '$user_id'");

    echo json_encode(['unlocked' => true]);
} else {
    // 🛑 JIKA GAGAL: Cap waktu sekarang ke database biar kena cooldown bray!
    $query_gagal = "UPDATE users SET last_failed_attempt = NOW() WHERE id = '$user_id'";
    mysqli_query($conn, $query_gagal);

    echo json_encode(['unlocked' => false]);
}
?>
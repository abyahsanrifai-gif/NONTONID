<?php
include 'koneksi.php'; // Pakai file koneksi lu, sesuaikan kalau di file nonton.php pakainya $koneksi bray
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['fullname']) || !isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ilegal bray.']);
    exit();
}

$id_komentar = intval($_GET['id']);
$fullname_login = $_SESSION['fullname'];

$fullname_aman = mysqli_real_escape_string($conn, $fullname_login); // Ganti ke $koneksi kalau koneksi.php lu pake nama itu

// Hapus berdasarkan id komentar dan dicrosscheck fullname biar aman bray
$query_delete = "DELETE FROM comments WHERE id = $id_komentar AND fullname = '{$fullname_aman}'";

if (mysqli_query($conn, $query_delete)) { // Ganti ke $koneksi jika perlu
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}
?>
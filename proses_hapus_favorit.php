<?php
include 'koneksi.php';
session_start();

header('Content-Type: application/json');

// Proteksi akses bray
if (!isset($_SESSION['fullname']) || !isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak bray.']);
    exit();
}

$id_fav = intval($_GET['id']);
$fullname_login = $_SESSION['fullname'];

// Amankan string username/fullname login bray
$fullname_aman = mysqli_real_escape_string($conn, $fullname_login);

// Query hapus data, wajib di-crosscheck fullname-nya biar user gak bisa asal tembak hapus id favorit orang lain bray
$query_delete = "DELETE FROM favorites WHERE id = $id_fav AND fullname = '{$fullname_aman}'";

if (mysqli_query($conn, $query_delete)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}
?>
<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['fullname'])) {
    echo "Upss, anda harus login!";
    exit();
}

if (isset($_POST['movie_id'])) {
    $fullname      = mysqli_real_escape_string($conn, $_SESSION['fullname']); 
    $movie_id      = mysqli_real_escape_string($conn, $_POST['movie_id']);
    $movie_title   = mysqli_real_escape_string($conn, $_POST['movie_title']);
    $movie_poster  = mysqli_real_escape_string($conn, $_POST['movie_poster']);

    $cek_database = mysqli_query($conn, "SELECT * FROM favorites WHERE fullname = '{$fullname}' AND movie_id = '{$movie_id}'");

    if (mysqli_num_rows($cek_database) > 0) {
        echo "Film ini sudah ada didalam daftar favorit";
    } else {
        $query_insert = "INSERT INTO favorites (fullname, movie_id, movie_title, movie_poster) 
                         VALUES ('{$fullname}', '{$movie_id}', '{$movie_title}', '{$movie_poster}')";
        
        if (mysqli_query($conn, $query_insert)) {
            echo "Berhasil ditambahkan ke favorit";
        } else {
            echo "Gagal menambahkan ke favorit: " . mysqli_error($conn);
        }
    }
} else {
    echo "Akses ilegal!";
}
?>
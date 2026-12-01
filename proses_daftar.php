<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tambahkan mysqli_real_escape_string supaya tanda kutip aman
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Query untuk memasukkan data
    $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
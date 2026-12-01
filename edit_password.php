<?php
session_start();

if (!isset($_SESSION['fullname'])) {
    header("Location: index.html");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nontonid"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$fullname = $_SESSION['fullname'];
$pesan_sukses = "";
$pesan_gagal = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $old_pass = mysqli_real_escape_string($koneksi, $_POST['old_password']);
    $new_pass = mysqli_real_escape_string($koneksi, $_POST['new_password']);
    $confirm_pass = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);
    
    if (!empty($old_pass) && !empty($new_pass) && !empty($confirm_pass)) {
        
        $query_user = mysqli_query($koneksi, "SELECT password FROM users WHERE fullname = '$fullname'");
        $data_user = mysqli_fetch_assoc($query_user);
        
        if (password_verify($old_pass, $data_user['password'])) {
            
            if ($new_pass === $confirm_pass) {
                
                $password_baru_hash = password_hash($new_pass, PASSWORD_BCRYPT);
                
                $query_update = "UPDATE users SET password = '$password_baru_hash' WHERE fullname = '$fullname'";
                if (mysqli_query($koneksi, $query_update)) {
                    $pesan_sukses = "Sandi berhasil diperbarui";
                } else {
                    $pesan_gagal = "Gagal mengubah sandi di database: " . mysqli_error($koneksi);
                }
                
            } else {
                $pesan_gagal = "Konfirmasi sandi baru gak cocok!";
            }
            
        } else {
            $pesan_gagal = "Sandi lama kamu salah!";
        }
        
    } else {
        $pesan_gagal = "Semua kolom wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Ubah Sandi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/edit_password.css">
</head>
<body>

    <div class="password-card">
        <h2>Ubah Sandi</h2>
        <p class="subtitle">Amankan akun NONTONID kamu secara berkala</p>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($pesan_gagal)): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $pesan_gagal; ?></div>
        <?php endif; ?>

        <form action="edit_password.php" method="POST">
            
            <div class="form-group">
                <label>Sandi Lama</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock-open"></i>
                    <input type="password" name="old_password" class="form-control" placeholder="Masukkan sandi lama" required>
                </div>
            </div>

            <div class="form-group">
                <label>Sandi Baru</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-key"></i>
                    <input type="password" name="new_password" class="form-control" placeholder="Masukkan sandi baru" required>
                </div>
            </div>

            <div class="form-group">
                <label>Konfirmasi sandi Baru</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-circle-check"></i>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi sandi baru" required>
                </div>
            </div>

            <div class="btn-group">
                <a href="profile.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                <button type="submit" name="change_password" class="btn btn-primary"><i class="fa-solid fa-shield-halved"></i> Perbarui</button>
            </div>

        </form>
    </div>

</body>
</html>
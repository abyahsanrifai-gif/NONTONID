<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nontonid";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$pesan_sukses = "";
$pesan_gagal = "";
$user_ditemukan = false;
$email_target = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cek_akun'])) {
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $fullname = mysqli_real_escape_string($koneksi, trim($_POST['fullname']));
    
    if (!empty($email) && !empty($fullname)) {
        $query_cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email' AND fullname = '$fullname'");
        
        if (mysqli_num_rows($query_cek) > 0) {
            $user_ditemukan = true;
            $email_target = $email; 
        } else {
            $pesan_gagal = "Data tidak cocok! Email atau Nama Lengkap salah!";
        }
    } else {
        $pesan_gagal = "Semua kolom wajib diisi!";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email_target']);
    $new_pass = mysqli_real_escape_string($koneksi, $_POST['new_password']);
    $confirm_pass = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);
    
    if ($new_pass === $confirm_pass) {
        $password_terenkripsi = password_hash($new_pass, PASSWORD_BCRYPT);
        $query_update = "UPDATE users SET password = '$password_terenkripsi' WHERE email = '$email'";
        
        if (mysqli_query($koneksi, $query_update)) {
            $pesan_sukses = "Password berhasil di-reset! Silakan login kembali.";
        } else {
            $pesan_gagal = "Gagal memperbarui password: " . mysqli_error($koneksi);
        }
    } else {
        $user_ditemukan = true;
        $email_target = $email;
        $pesan_gagal = "Konfirmasi password baru gak cocok, bro!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Lupa Sandi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/forgot_password.css">
</head>
<body>

    <div class="forgot-card">
        <h2>Pemulihan Akun</h2>
        <p class="subtitle">Minta akses reset sandi untuk akun NONTONID kamu</p>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $pesan_sukses; ?></div>
            <a href="index.html" class="btn btn-secondary">Kembali ke Halaman Login</a>
        <?php else: ?>
            
            <?php if (!empty($pesan_gagal)): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $pesan_gagal; ?></div>
            <?php endif; ?>

            <?php if (!$user_ditemukan): ?>
                <form action="forgot_password.php" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap Anda</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="fullname" class="form-control" placeholder="Masukkan nama lengkap pendaftaran" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Email</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email terdaftar" required>
                        </div>
                    </div>

                    <button type="submit" name="cek_akun" class="btn btn-primary">Verifikasi Akun Saya</button>
                    <a href="index.html" class="btn btn-secondary" style="margin-top: 10px;">Batal</a>
                </form>

            <?php else: ?>
                <form action="forgot_password.php" method="POST">
                    <input type="hidden" name="email_target" value="<?php echo $email_target; ?>">

                    <div class="form-group">
                        <label>Sandi Baru</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="new_password" class="form-control" placeholder="Buat sandi baru" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi sandi Baru</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-circle-check"></i>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi sandi baru" required>
                        </div>
                    </div>

                    <button type="submit" name="reset_password" class="btn btn-primary">Simpan sandi Baru</button>
                </form>
            <?php endif; ?>

        <?php endif; ?>
    </div>

</body>
</html>
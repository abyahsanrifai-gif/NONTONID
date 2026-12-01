<?php
session_start();

// 1. Cek session login lo
if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}

// 2. Koneksi ke database MySQL lo
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nontonid"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$fullname = $_SESSION['fullname'];
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'user@nontonid.com';

$pesan_sukses = "";
$pesan_gagal = "";

// 3. Proses ketika tombol "Simpan Perubahan" diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $nama_baru = mysqli_real_escape_with_string($koneksi, $_POST['new_fullname']);
    $email_baru = mysqli_real_escape_with_string($koneksi, $_POST['new_email']);
    
    if (!empty($nama_baru) && !empty($email_baru)) {
        $query = "UPDATE users SET fullname = '$nama_baru', email = '$email_baru' WHERE email = '$email'";
        $result = mysqli_query($koneksi, $query);
        
        if ($result) {
            $_SESSION['fullname'] = stripslashes($nama_baru);
            $_SESSION['email'] = stripslashes($email_baru);
        
            $fullname = $_SESSION['fullname'];
            $email = $_SESSION['email'];
            
            $pesan_sukses = "Pengaturan berhasil diperbarui!";
        } else {
            $pesan_gagal = "Gagal memperbarui database: " . mysqli_error($koneksi);
        }
    } else {
        $pesan_gagal = "Semua kolom wajib diisi, bro!";
    }
}

function mysqli_real_escape_with_string($koneksi, $data) {
    return mysqli_real_escape_string($koneksi, trim($data));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Pengaturan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/settings.css">
</head>
<body>

    <div class="settings-card">
        <h2>Pengaturan</h2>
        <p class="subtitle">Perbarui informasi profil NONTONID kamu</p>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($pesan_gagal)): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $pesan_gagal; ?></div>
        <?php endif; ?>

        <form action="settings.php" method="POST">
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="new_fullname" class="form-control" value="<?php echo $fullname; ?>" placeholder="Masukkan nama baru">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="new_email" class="form-control" value="<?php echo $email; ?>" placeholder="Masukkan email baru">
                </div>
            </div>

            <div class="btn-group">
                <a href="dashboard.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                <button type="submit" name="update_profile" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
            </div>

        </form>
    </div>

</body>
</html>
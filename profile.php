<?php
session_start();

if (!isset($_SESSION['fullname'])) {
    header("Location: index.html");
    exit();
}

$fullname = $_SESSION['fullname'];
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'user@nontonid.com';

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nontonid"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$fullname_clean = mysqli_real_escape_string($koneksi, $_SESSION['fullname']);

// Ambil data user dari database
$query_user = mysqli_query($koneksi, "SELECT foto FROM users WHERE fullname = '{$fullname_clean}'");
$data_user = mysqli_fetch_assoc($query_user);

if (!empty($data_user['foto']) && file_exists($data_user['foto'])) {
    $foto_profil = $data_user['foto'];
} else if (isset($_SESSION['user_avatar']) && file_exists($_SESSION['user_avatar'])) {
    $foto_profil = $_SESSION['user_avatar'];
} else {
    $foto_profil = "https://api.dicebear.com/7.x/initials/svg?seed=" . urlencode($fullname);
}

// 🛠️ PROSES BACKEND: Menerima data gambar hasil Crop (Format Base64)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['avatar_base64'])) {
    $base64_string = $_POST['avatar_base64'];
    
    // Pecah header Base64 data:image/jpeg;base64,......
    list($type, $data) = explode(';', $base64_string);
    list(, $data)      = explode(',', $data);
    $file_decoded      = base64_decode($data);
    
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }
    
    // Amankan nama file
    $nama_clean = preg_replace("/[^a-zA-Z0-9]/", "", $fullname);
    $nama_baru = "avatar_" . $nama_clean . "_" . time() . ".jpg";
    $jalur_simpan = 'uploads/' . $nama_baru;
    
    // Simpan data text tadi kembali menjadi file gambar fisik
    if (file_put_contents($jalur_simpan, $file_decoded)) {
        $_SESSION['user_avatar'] = $jalur_simpan;
        
        $query_foto = "UPDATE users SET foto = '{$jalur_simpan}' WHERE fullname = '{$fullname_clean}'";
        mysqli_query($koneksi, $query_foto);
        
        echo "success";
        exit();
    } else {
        echo "failed";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/profile.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
</head>
<body>
    <div class="profile-card">
        
        <div class="avatar-container" onclick="document.getElementById('fileInput').click();" title="Klik untuk ubah foto profil">
            <img src="<?php echo $foto_profil; ?>" alt="Avatar" id="avatarImage">
            <div class="avatar-overlay">
                <i class="fa-solid fa-camera"></i>
            </div>
            <input type="file" id="fileInput" accept="image/*" style="display: none;">
        </div>

        <h2><?php echo $fullname; ?></h2>
        <div class="username-tag">Terverifikasi</div>

        <div class="info-group">
            <i class="fa-solid fa-envelope"></i>
            <div class="info-text">
                <label>Alamat Email</label>
                <p><?php echo $email; ?></p>
            </div>
        </div>

        <div class="info-group">
            <i class="fa-solid fa-user-shield"></i>
            <div class="info-text">
                <label>Status Akun</label>
                <p>Standard Member</p>
            </div>
        </div>

        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <a href="edit_password.php" class="btn btn-primary"><i class="fa-solid fa-key"></i> Ubah Sandi</a>
        </div>
    </div>

    <div class="crop-modal" id="cropModal">
        <div class="crop-content">
            <h3 style="color: #fff; margin-top: 0; margin-bottom: 15px;">Sesuaikan Foto Profil</h3>
            <div class="crop-area">
                <img id="imageToCrop" src="">
            </div>
            <div class="crop-btn-group">
                <button type="button" class="btn-crop btn-cancel" id="btnCancelCrop">Batal</button>
                <button type="button" class="btn-crop btn-save" id="idEksekusiCrop">Simpan</button>
            </div>
        </div>
    </div>
    <script src="assets/js/crop.js"></script>
</body>
</html>
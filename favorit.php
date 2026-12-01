<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}

$fullname_login = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Favorit</title>
    <link rel="stylesheet" href="assets/css/favorit.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="header-box">
        <h1> Koleksi Favorit <?php echo htmlspecialchars($fullname_login); ?></h1>
        <a href="dashboard.php" class="btn-kembali"> Kembali ke Dashboard</a>
    </div>

    <!-- Tambahkan ID ke container grid biar gampang diakses JS bray -->
    <div class="favorite-grid" id="container-favorit">
        <?php
        $fullname_aman = mysqli_real_escape_string($conn, $fullname_login);
        $query_fav = mysqli_query($conn, "SELECT * FROM favorites WHERE fullname = '{$fullname_aman}' ORDER BY id DESC");

        if (mysqli_num_rows($query_fav) > 0) {
            while ($row = mysqli_fetch_assoc($query_fav)) {
                $poster_path = $row['movie_poster'];
                $id_fav = $row['id']; // Ambil ID primary key tabel favorites bray
                
                // URL Gambar Poster TMDB
                $full_poster_url = $poster_path ? "https://image.tmdb.org/t/p/w500" . $poster_path : "https://via.placeholder.com/200x300?text=No+Poster";
                ?>
                
                <!-- Kita kasih ID unik ke setiap card berdasarkan ID favorit di database -->
                <div class="movie-card" id="fav-card-<?php echo $id_fav; ?>">
                    <img src="<?php echo $full_poster_url; ?>" alt="<?php echo $row['movie_title']; ?>">
                    <div class="movie-info">
                        <div class="movie-title" title="<?php echo $row['movie_title']; ?>">
                            <?php echo $row['movie_title']; ?>
                        </div>
                        
                        <!-- Flexbox container untuk tombol nonton dan tombol hapus bray -->
                        <div style="display: flex; gap: 8px; align-items: center; width: 100%; margin-top: 5px;">
                            <a href="nonton.php?id=<?php echo $row['movie_id']; ?>" class="btn-nonton" style="flex-grow: 1;">Tonton Sekarang</a>
                            
                            <!-- Tombol Hapus Favorit -->
                            <button onclick="hapusDariFavorit(event, <?php echo $id_fav; ?>)" style="background: rgba(220, 38, 38, 0.15); border: 1px solid #dc2626; color: #ff4444; padding: 8px 12px; border-radius: 6px; cursor: pointer; transition: 0.2s;" title="Hapus dari Favorit">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <?php
            }
        } else {
            echo "<div class='kosong-text' id='pesan-kosong'>
                    <p>Belum ada film favorit yang kamu simpan</p>
                    <p style='font-size:0.9rem; margin-top:5px; color:#666;'>Yuk ke dashboard, dan klik Tambah ke Favorit di film kesukaan kamu</p>
                  </div>";
        }
        ?>
    </div>

<script>
function hapusDariFavorit(event, idFav) {
    event.stopPropagation();

    if (confirm("Hapus film ini dari daftar favorit kamu?")) {
        fetch(`proses_hapus_favorit.php?id=${idFav}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                // Efek real-time menghapus card dari layar bray
                const card = document.getElementById(`fav-card-${idFav}`);
                if (card) {
                    card.style.transform = 'scale(0.8)';
                    card.style.opacity = '0';
                    
                    setTimeout(() => {
                        card.remove();
                        
                        // Cek kalau semua card sudah habis, tampilin pesan kosong bray
                        const container = document.getElementById('container-favorit');
                        if (container.querySelectorAll('.movie-card').length === 0) {
                            container.innerHTML = `
                                <div class='kosong-text' id='pesan-kosong'>
                                    <p>Belum ada film favorit yang kamu simpan</p>
                                    <p style='font-size:0.9rem; margin-top:5px; color:#666;'>Yuk ke dashboard, dan klik Tambah ke Favorit di film kesukaan kamu</p>
                                </div>`;
                        }
                    }, 300);
                }
            } else {
                alert("Gagal menghapus: " + data.message);
            }
        })
        .catch(err => console.error("Error:", err));
    }
}
</script>

</body>
</html>
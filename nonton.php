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

$movie_id_sekarang = isset($_GET['id']) ? intval($_GET['id']) : 0; 

if (isset($_SESSION['id_user']) && $movie_id_sekarang > 0) {
    $id_user = intval($_SESSION['id_user']);
    
    $query_history = "INSERT INTO riwayat_nonton (id_user, id_movie) 
                      VALUES (?, ?) 
                      ON DUPLICATE KEY UPDATE waktu_nonton = CURRENT_TIMESTAMP";
    
    if ($stmt = mysqli_prepare($koneksi, $query_history)) {
        mysqli_stmt_bind_param($stmt, "ii", $id_user, $movie_id_sekarang);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Detail & Trailer</title>
    <link rel="stylesheet" href="assets/css/nonton.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container" id="watch-page-container" data-movie-id="<?php echo $movie_id_sekarang; ?>">
        <a href="dashboard.php" class="btn-back"> Kembali ke Dashboard</a>

        <div style="position: absolute; top: 25px; right: 5%; z-index: 100; font-family: sans-serif;">
            <h2 style="font-family: 'Bebas Neue', sans-serif; color: #ffffff; font-size: 8vh; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); font-weight: 800; letter-spacing: 1px; margin: 0; text-transform: uppercase;">
                NONTON<span style="color: #dc2626;">ID</span>
            </h2>
        </div>

        <div class="watch-main-layout">
            
            <div class="trailer-section" style="margin-bottom: 0;">
                <h2 style="font-size: 1.6rem; border-left: 4px solid #dc2626; padding-left: 12px; margin-bottom: 20px;">🎬 Official Trailer Resmi</h2>
                <div class="video-wrapper">
                    <iframe id="youtube-player" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>

            <div class="recommendation-section">
                <div class="recommendation-title">Rekomendasi Lainnya</div>
                <div class="rec-list" id="python-recommendations">
                    <p style="color: #aaa; font-style: italic; font-size: 0.85rem;">Mencari film serupa...</p>
                </div>
            </div>

        </div> <div style="margin-top: 40px;"></div>

        <div class="movie-detail-box">
            <div class="movie-poster">
                <img id="detail-poster" src="https://via.placeholder.com/300x450?text=Memuat..." alt="Poster Film">
            </div>
            <div class="movie-info">
                <h1 id="detail-title">Memuat Judul...</h1>
                
                <div class="meta-data">
                    <div class="meta-item"><span id="detail-date">📅 --</span></div>
                    <div class="meta-item">|</div>
                    <div class="meta-item"><span id="detail-rating" class="rating-badge">⭐ --</span></div>
                    <div class="meta-item">|</div>
                    <div class="meta-item"><span id="detail-genres">🎭 --</span></div>
                </div>

                <button id="btn-favorite" style="background: #dc2626; color: white; border: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; margin-top: 15px; margin-bottom: 5px;">
                    Tambah ke Favorit
                </button>

                <h3>Sinopsis Cerita</h3>
                <p id="detail-overview">Sedang menarik data sinopsis resmi dari server TMDB...</p>
            </div>
        </div>

        <div class="comment-section" style="margin-top: 30px; background: #1a1a1a; padding: 25px; border-radius: 12px; color: #fff;">
            <h3 style="border-left: 4px solid #dc2626; padding-left: 10px; margin-bottom: 20px;">💬 Diskusi & Komentar</h3>

            <form action="" method="POST" style="margin-bottom: 30px;">
                <textarea name="isi_komentar" rows="3" placeholder="Tulis pendapat kamu tentang film ini..." style="width: 100%; background: #222; color: #fff; border: 1px solid #444; border-radius: 8px; padding: 12px; font-family: sans-serif; resize: none; margin-bottom: 10px;" required></textarea>
                <button type="submit" name="submit_komentar" style="background: #dc2626; color: #ffffff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                    Kirim Komentar 
                </button>
            </form>

            <?php
            if (isset($_POST['submit_komentar'])) {
                $session_name = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'User Anonim';
                $fullname = mysqli_real_escape_string($koneksi, $session_name);
                $comment_text = mysqli_real_escape_string($koneksi, $_POST['isi_komentar']);
                $movie_id_get = intval($_GET['id']); 

                if (!empty($comment_text) && $movie_id_get > 0) {
                    $query_comment = "INSERT INTO comments (movie_id, fullname, comment_text) VALUES ('{$movie_id_get}', '{$fullname}', '{$comment_text}')";
                    if (mysqli_query($koneksi, $query_comment)) {
                        echo "<script>window.location.href = window.location.href;</script>";
                    } else {
                        echo "<p style='color: red;'>Gagal mengirim komentar: " . mysqli_error($koneksi) . "</p>";
                    }
                }
            }
            ?>

            <div class="comments-list">
                <?php
                $current_movie_id = intval($_GET['id']);
                $get_comments = mysqli_query($koneksi, "SELECT * FROM comments WHERE movie_id = '{$current_movie_id}' ORDER BY id DESC");

                if (mysqli_num_rows($get_comments) > 0) {
                    while ($com = mysqli_fetch_assoc($get_comments)) {
                        $id_komen = $com['id']; // Ambil primary key id komentar bray
                        ?>
                        <div class="comment-box" id="komen-box-<?php echo $id_komen; ?>" style="background: #262626; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 3px solid #666; display: flex; justify-content: space-between; align-items: flex-start;">
                            <div style="flex-grow: 1; padding-right: 15px;">
                                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 5px;">
                                    <strong style="color: #dc2626;"><?php echo htmlspecialchars($com['fullname']); ?></strong>
                                    <small style="color: #aaa; font-size: 0.8rem;">
                                        <?php echo isset($com['created_at']) ? date('d M Y, H:i', strtotime($com['created_at'])) : date('d M Y, H:i'); ?>
                                    </small>
                                </div>
                                <p style="margin: 0; color: #ddd; line-height: 1.5; font-size: 0.95rem;"><?php echo htmlspecialchars($com['comment_text']); ?></p>
                            </div>

                            <?php if (isset($_SESSION['fullname']) && $com['fullname'] === $_SESSION['fullname']): ?>
                                <button onclick="hapusKomentarKu(<?php echo $id_komen; ?>)" style="background: none; border: none; color: #ff4444; cursor: pointer; font-size: 0.85rem; padding: 4px 8px; transition: 0.2s; font-weight: 500;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#ff4444'" title="Hapus Komentar">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='color: #aaa; font-style: italic;'>Belum ada komentar di film ini. Jadi yang pertama berkomentar!</p>";
                }
                ?>
            </div>  
        </div>

        <div class="kategori-wrapper" style="margin-top: 50px; margin-bottom: 30px; background: #1a1a1a; padding: 25px; border-radius: 12px; font-family: sans-serif;">
            <h2 style="color: #ffffff; font-size: 1.4rem; margin-bottom: 20px; border-left: 4px solid #dc2626; padding-left: 12px; font-weight: bold;">
                📊 Analisis Emosi Penonton (AI NLP Engine)
            </h2>
            
            <div id="emotion-loading" style="color: #aaa; font-style: italic; font-size: 0.9rem;">
                Sedang menganalisis teks komentar...
            </div>

            <div id="emotion-dashboard" style="display: none; flex-direction: column; gap: 15px;">
                <div>
                    <div style="display: flex; justify-content: space-between; color: #fff; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>😊 Senang / Puas</span>
                        <span id="pct-senang">0%</span>
                    </div>
                    <div style="background: #333; height: 12px; border-radius: 6px; overflow: hidden;">
                        <div id="bar-senang" style="background: #22c55e; height: 100%; width: 0%; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; color: #fff; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>⚡ Tegang / Seru (Action/Horor)</span>
                        <span id="pct-tegang">0%</span>
                    </div>
                    <div style="background: #333; height: 12px; border-radius: 6px; overflow: hidden;">
                        <div id="bar-tegang" style="background: #eab308; height: 100%; width: 0%; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; color: #fff; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>😢 Sedih / Terharu / Kecewa</span>
                        <span id="pct-sedih">0%</span>
                    </div>
                    <div style="background: #333; height: 12px; border-radius: 6px; overflow: hidden;">
                        <div id="bar-sedih" style="background: #3b82f6; height: 100%; width: 0%; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; color: #fff; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>😐 Biasa Aja / Netral</span>
                        <span id="pct-netral">0%</span>
                    </div>
                    <div style="background: #333; height: 12px; border-radius: 6px; overflow: hidden;">
                        <div id="bar-netral" style="background: #6b7280; height: 100%; width: 0%; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
    <script src="assets/js/nonton.js"></script>

    <script>
    function hapusKomentarKu(idKomen) {
        if (confirm("Apakah kamu yakin ingin menghapus komentar ini?")) {
            fetch(`proses_hapus_komentar.php?id=${idKomen}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const elemenKomen = document.getElementById(`komen-box-${idKomen}`);
                    if (elemenKomen) {
                        elemenKomen.style.opacity = '0';
                        elemenKomen.style.transform = 'scale(0.95)';
                        elemenKomen.style.transition = '0.3s ease';
                        setTimeout(() => {
                            elemenKomen.remove();
                        }, 300);
                    }
                } else {
                    alert("Gagal menghapus komentar: " + data.message);
                }
            })
            .catch(err => console.error("Error saat hapus komentar:", err));
        }
    }
    </script>
</body>
</html>
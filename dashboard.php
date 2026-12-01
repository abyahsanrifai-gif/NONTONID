<?php
session_start();

if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}

$fullname = $_SESSION['fullname'];
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'user@nontonid.com';

// Membuat inisial nama untuk avatar cadangan jika foto kosong
$nama_bersih = preg_replace('/[^a-zA-Z0-9\s]/', '', $fullname);
$kata_nama = explode(' ', trim($nama_bersih));
$inisial = strtoupper(substr($kata_nama[0], 0, 1));
if (count($kata_nama) > 1) {
    $inisial .= strtoupper(substr($kata_nama[1], 0, 1));
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nontonid"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$fullname_clean = mysqli_real_escape_string($koneksi, $_SESSION['fullname']);
$query_dashboard = mysqli_query($koneksi, "SELECT id, foto, is_premium, premium_until FROM users WHERE fullname = '{$fullname_clean}'");
$data_dashboard = mysqli_fetch_assoc($query_dashboard);

$is_premium = 0;
$user_id = 0;

if ($data_dashboard) {
    $user_id = intval($data_dashboard['id']);
    $is_premium = intval($data_dashboard['is_premium']);
    $premium_until = $data_dashboard['premium_until'];

    // Pengaman tambahan: Kalau waktu premiumnya ternyata udah habis/lewat tanggal, turn-off otomatis
    if ($is_premium == 1 && !empty($premium_until)) {
        if (strtotime($premium_until) < time()) {
            mysqli_query($koneksi, "UPDATE users SET is_premium = 0 WHERE fullname = '{$fullname_clean}'");
            $is_premium = 0;
        }
    }
}

// Simpan status premium terbaru ke session biar bisa dibaca di seluruh halaman
$_SESSION['is_premium'] = $is_premium; 
$_SESSION['id_user'] = $user_id; // 🔥 SINKRONISASI: Menggunakan id_user secara konsisten
// =========================================================================

// =========================================================================
// 🔓 AMBIL DAFTAR FILM YANG SUDAH DI-UNLOCK VIA KUIS BRAY!
// =========================================================================
$unlocked_movie_ids = [];
if ($user_id > 0) {
    $get_unlocked = mysqli_query($koneksi, "SELECT movie_id FROM unlocked_movies WHERE user_id = '$user_id'");
    while ($row = mysqli_fetch_assoc($get_unlocked)) {
        // Simpan sebagai string agar nanti pas dicocokkan di JS .includes() tidak crash tipe datanya
        $unlocked_movie_ids[] = (string)$row['movie_id'];
    }
}
// =========================================================================

if (!empty($data_dashboard['foto']) && file_exists($data_dashboard['foto'])) {
    $foto_profil = $data_dashboard['foto'];
} else if (isset($_SESSION['user_avatar']) && file_exists($_SESSION['user_avatar'])) {
    $foto_profil = $_SESSION['user_avatar'];
} else {
    $foto_profil = "https://api.dicebear.com/7.x/initials/svg?seed=" . urlencode($fullname);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Dashboard</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    
    <!-- 👑 JEMBATAN STATUS PREMIUM & UNLOCKED MOVIES PHP KE JAVASCRIPT BRAY! -->
    <script>
        window.USER_PREMIUM = <?php echo intval($_SESSION['is_premium']); ?>;
        window.UNLOCKED_BY_QUIZ = <?php echo json_encode($unlocked_movie_ids); ?>;
        
        console.log("👑 Status Premium di Dashboard:", window.USER_PREMIUM === 1 ? "PREMIUM" : "GRATISAN");
        console.log("🎮 Film Ter-unlock via Kuis:", window.UNLOCKED_BY_QUIZ);
    </script>
</head>
<body>
    <div class="container">
        
        <div class="search-box" style="position: relative;">
            <input type="text" id="search-input" placeholder="Film apa yang ingin kamu tonton?" autocomplete="off">
            <button id="search-button"><i class="fas fa-search"></i></button>
            
            <div id="boxSaran" style="position: absolute; top: 85%; right: 20px; width:100%; max-width: 300px; background: rgba(26, 26, 26, 0.95); backdrop-filter: blur(10px); border: 1px solid #333;
             border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.7); z-index: 9999; display: none; overflow: hidden; text-align: left;"></div>
        </div>

<script>
const kolomSearch = document.getElementById('search-input');
const boxSaran = document.getElementById('boxSaran');

kolomSearch.addEventListener('keyup', function() {
    let kataKunci = kolomSearch.value.trim();

    if (kataKunci.length > 0) {
        fetch(`jembatan_search.php?keyword=${encodeURIComponent(kataKunci)}`)
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                let listHtml = '';
                
                data.forEach(film => {
                    let judulAman = film.movie_title.replace(/'/g, "\\'");
                    listHtml += `
                        <div class="item-saran" style="padding: 12px; color: #fff; cursor: pointer; border-bottom: 1px solid #2a2a2a; transition: 0.2s; font-family: sans-serif;" 
                             onclick="pilihFilm('${judulAman}')" 
                             onmouseover="this.style.backgroundColor='#dc2626'" 
                             onmouseout="this.style.backgroundColor='transparent'">
                             🎬 ${film.movie_title}
                        </div>`;
                });
                
                boxSaran.innerHTML = listHtml;
                boxSaran.style.display = 'block'; 
            } else {
                const currentLang = localStorage.getItem("preferredLang") || "id";
                const noMovieText = currentLang === "id" ? "Film tidak ditemukan..." : "Movie not found...";
                boxSaran.innerHTML = `<div style="padding: 12px; color: #aaa; font-style: italic; font-size: 0.9rem;">${noMovieText}</div>`;
                boxSaran.style.display = 'block';
            }
        })
        .catch(err => {
            console.error("Eror koneksi:", err);
            const currentLang = localStorage.getItem("preferredLang") || "id";
            const errorServerText = currentLang === "id" ? "Server pencarian sedang istirahat..." : "Search server is resting...";
            boxSaran.innerHTML = `<div style="padding: 12px; color: #ff4444; font-size: 0.9rem;">${errorServerText}</div>`;
            boxSaran.style.display = 'block';
        });
    } else {
        boxSaran.style.display = 'none'; 
    }
});

function pilihFilm(judul) {
    kolomSearch.value = judul;
    boxSaran.style.display = 'none';
}

document.addEventListener('click', function(e) {
    if (e.target !== kolomSearch) {
        boxSaran.style.display = 'none';
    }
});
</script>

        <div class="box-tengah">
            
            <?php
            $id_user_login = isset($_SESSION['id_user']) ? intval($_SESSION['id_user']) : 0;
            $movie_ids = [];

            if ($id_user_login > 0) {
                $query_ambil = "SELECT id_movie FROM riwayat_nonton WHERE id_user = ? ORDER BY waktu_nonton DESC LIMIT 5";
                if ($stmt = mysqli_prepare($koneksi, $query_ambil)) {
                    mysqli_stmt_bind_param($stmt, "i", $id_user_login);
                    mysqli_stmt_execute($stmt);
                    $result_ambil = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_assoc($result_ambil)) {
                        $movie_ids[] = $row['id_movie'];
                    }
                    mysqli_stmt_close($stmt);
                }
            }
            ?>

            <?php if (!empty($movie_ids)): ?>
            <div class="kategori-wrapper" style="margin-bottom: 30px; font-family: sans-serif;">
                <h2 class="judul-kategori" style="color: #ffffff; margin-bottom: 15px; font-size: 1.4rem; border-left: 4px solid #dc2626; padding-left: 12px; font-weight: bold;">🍿 Baru saja ditonton </h2>
                <div id="history-container" class="movie-grid"></div>
            </div>

            <script>
            document.addEventListener("DOMContentLoaded", function() {
                const historyIds = <?php echo json_encode($movie_ids); ?>;
                const historyContainer = document.getElementById("history-container");
                const apiKey = "513437774c33c7db22d40594928b9da6"; 

                historyIds.forEach(id => {
                    fetch(`https://api.themoviedb.org/3/movie/${id}?api_key=${apiKey}&language=id-ID`)
                        .then(res => res.json())
                        .then(movie => {
                            if(movie.id) {
                                const poster = movie.poster_path ? `https://image.tmdb.org/t/p/w500${movie.poster_path}` : 'assets/img/no-poster.jpg';
                                const rating = movie.vote_average ? movie.vote_average.toFixed(1) : '0.0';
                                
                                // Di sini langsung diarahkan tanpa gembok karena ini riwayat tontonan user sendiri
                                const cardHTML = `
                                    <div class="movie-card" onclick="window.location.href='nonton.php?id=${movie.id}'" style="cursor: pointer;">
                                        <img src="${poster}" alt="${movie.title}">
                                        <h3>${movie.title}</h3>
                                        <p>⭐ ${rating}</p>
                                    </div>
                                `;
                                historyContainer.innerHTML += cardHTML;
                            }
                        })
                        .catch(err => console.error("Gagal memuat riwayat film:", err));
                });
            });
            </script>
            <?php endif; ?>
            
            <div class="kategori-wrapper">
                <h2 class="judul-kategori" id="title-trending" data-i18n="trending-title" style="color: #b3b3b3; margin-bottom: 10px; font-size: 1.4rem;">🔥 Populer Minggu Ini</h2>
                <main id="trending-container" class="movie-grid"></main>
            </div>

            <div style="margin-top: 40px;"></div>

            <div class="kategori-wrapper">
                <h2 class="judul-kategori" id="title-search" data-i18n="search-result-title" style="color: #b3b3b3; margin-bottom: 10px; font-size: 1.4rem;">🔍 Hasil Pencarian</h2>
                <div id="search-container" class="movie-grid">
                    <p class="placeholder-text" data-i18n="search-placeholder-msg">Silakan ketik judul film di kolom pencarian untuk menampilkan list film di sini...</p>
                </div>
            </div>
        </div>

        <div class="box-atas">
            <header>
                <h1>
                    <a href="dashboard.php" style="font-family: 'Bebas Neue', sans-serif; text-decoration: none; color: inherit;">
                        NONTON<span>ID</span>
                    </a>
                </h1>
            </header>
            <div class="navbar-center">
        
                <div class="filter-item">
                    <button class="filter-btn" onclick="toggleMenu('genre')">
                        <i class="fa-solid fa-film icon-genre-left"></i> 
                        <span data-i18n="nav-genre">Genre</span> 
                        <span class="chevron">▾</span>
                    </button>
                    <div id="genre" class="dropdown dropdown-grid">
                        <a href="dashboard.php?genre=Action" data-i18n="g-action">Aksi</a>
                        <a href="dashboard.php?genre=Animation" data-i18n="g-animation">Animasi</a>
                        <a href="dashboard.php?genre=Drama" data-i18n="g-drama">Drama</a>
                        <a href="dashboard.php?genre=Fantasy" data-i18n="g-fantasy">Fantasi</a>
                        <a href="dashboard.php?genre=Horror" data-i18n="g-horror">Horor</a>
                        <a href="dashboard.php?genre=Comedy" data-i18n="g-comedy">Komedi</a>
                        <a href="dashboard.php?genre=Romance" data-i18n="g-romance">Romantis</a>
                        <a href="dashboard.php?genre=Sci-Fi" data-i18n="g-scifi">Sci-Fi</a>
                    </div>
                </div>

                <div class="filter-item">
                    <button class="filter-btn" onclick="toggleMenu('series')">
                        <i class="fa-solid fa-heart"></i> 
                        <span data-i18n="nav-series">Series</span> 
                        <span class="chevron">▾</span>
                    </button>
                    <div id="series" class="dropdown dropdown-grid">
                        <a href="dashboard.php?type=series" data-i18n="s-list">Daftar Series</a>
                        <a href="dashboard.php?type=series&status=ongoing" data-i18n="s-ongoing">Series Ongoing</a>
                        <a href="dashboard.php?type=series&status=complete" data-i18n="s-complete">Series Complete</a>
                        <a href="dashboard.php?type=series&region=asian" data-i18n="s-asian">Series Asian</a>
                        <a href="dashboard.php?type=series&region=west" data-i18n="s-west">Series West</a>
                        <a href="dashboard.php?type=series&order=latest" data-i18n="s-latest">Series Terbaru</a>
                    </div>
                </div>

                <div class="filter-item">
                    <button class="filter-btn" onclick="toggleMenu('populer')">
                        <i class="fa-solid fa-star"></i>
                        <span data-i18n="nav-popular">Populer</span> 
                        <span class="chevron">▾</span>
                    </button>
                    <div id="populer" class="dropdown dropdown-grid">
                        <a href="dashboard.php?sort=popular" data-i18n="p-most">Terpopuler</a>
                        <a href="dashboard.php?sort=comments" data-i18n="p-comments">Komen Terbanyak</a>
                        <a href="dashboard.php?sort=rating" data-i18n="p-rating">Rating</a>
                        <a href="dashboard.php?sort=release" data-i18n="p-release">Release</a>
                        <a href="dashboard.php?sort=newest" data-i18n="p-newupload">Baru Upload</a>
                    </div>
                </div>

                <div class="filter-item">
                    <button class="filter-btn" onclick="toggleMenu('negara')">
                        <i class="fa-solid fa-globe"></i> 
                        <span data-i18n="nav-country">Negara</span> 
                        <span class="chevron">▾</span>
                    </button>
                    <div id="negara" class="dropdown dropdown-grid">
                        <a href="dashboard.php?country=ID" data-i18n="c-id">Indonesia</a>
                        <a href="dashboard.php?country=KR" data-i18n="c-kr">Korea</a>
                        <a href="dashboard.php?country=JP" data-i18n="c-jp">Jepang</a>
                        <a href="dashboard.php?country=US" data-i18n="c-us">Amerika</a>
                        <a href="dashboard.php?country=CN" data-i18n="c-cn">China</a>
                        <a href="dashboard.php?country=TH" data-i18n="c-th">Thailand</a>
                        <a href="dashboard.php?country=AU" data-i18n="c-au">Australia</a>
                        <a href="dashboard.php?country=PH" data-i18n="c-ph">Philipina</a>
                        <a href="dashboard.php?country=RU" data-i18n="c-ru">Rusia</a>
                        <a href="dashboard.php?country=IN" data-i18n="c-in">India</a>
                        <a href="dashboard.php?country=CA" data-i18n="c-ca">Canada</a>
                        <a href="dashboard.php?country=FR" data-i18n="c-fr">Prancis</a>
                    </div>
                </div>

                <div class="filter-item">
                    <button class="filter-btn" onclick="toggleMenu('tahun')">
                        <i class="fa-solid fa-calendar-days"></i> 
                        <span data-i18n="nav-year">Tahun</span> 
                        <span class="chevron">▾</span>
                    </button>
                    <div id="tahun" class="dropdown dropdown-grid">
                        <a href="dashboard.php?year=2026">2026</a><a href="dashboard.php?year=2025">2025</a>
                        <a href="dashboard.php?year=2024">2024</a><a href="dashboard.php?year=2023">2023</a>
                        <a href="dashboard.php?year=2022">2022</a><a href="dashboard.php?year=2021">2021</a>
                        <a href="dashboard.php?year=2020">2020</a><a href="dashboard.php?year=2019">2019</a>
                        <a href="dashboard.php?year=2018">2018</a><a href="dashboard.php?year=2017">2017</a>
                        <a href="dashboard.php?year=2016">2016</a><a href="dashboard.php?year=2015">2015</a>
                        <a href="dashboard.php?year=2014">2014</a><a href="dashboard.php?year=2013">2013</a>
                        <a href="dashboard.php?year=2012">2012</a><a href="dashboard.php?year=2011">2011</a>
                        <a href="dashboard.php?year=2010">2010</a>
                    </div>
                </div>

                <div class="lang-container">
                    <select id="lang-translate">
                        <option value="id">Bahasa Indonesia</option>
                        <option value="en">English</option>
                    </select>
                </div>

                <div class="user-menu">
                    <div class="profile-circle" id="profileTrigger">
                        <?php if ($foto_profil): ?>
                            <img src="<?php echo $foto_profil; ?>" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block;">
                        <?php else: ?>
                            <span><?php echo $inisial; ?></span>
                        <?php endif; ?>
                    </div>

                    <div id="userDropdown" class="dropdown-profile">
                        <div class="dropdown-header">
                            <p class="u-name"><?php echo $fullname; ?></p>
                            <p class="u-email"><?php echo $email; ?></p>
                        </div>
                        <hr>
                        <a href="profile.php"><i class="fa-solid fa-user"></i> <span data-i18n="d-profile">Profil</span></a>
                        <a href="settings.php"><i class="fa-solid fa-gear"></i> <span data-i18n="d-settings">Pengaturan</span></a>
                        <a href="favorit.php"><i class="fa-solid fa-bookmark"></i> <span data-i18n="d-favorite">Favorit</span></a>
                        <hr>   
                        <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> <span data-i18n="d-logout">Keluar</span></a>
                    </div>
                </div>

            </div>
        </div>

        <footer class="box-bawah">
            <div class="footer-blur">
                <div class="content-box">
                    <footer class="footer-wrapper">
                        <div class="footer-main">
                            <div class="footer-col">
                                <h3><span data-i18n="f-about-title">Tentang</span> <span1>NONTON<span2>ID</span1></span2></h3>
                                <p class="about-text" data-i18n="f-about-desc">
                                    <strong>NONTONID</strong> adalah sebuah platform katalog film berbasis web yang dirancang untuk memberikan kemudahan bagi para pencinta sinema dalam menjelajahi informasi film-film populer dunia. Dengan mengusung antarmuka yang bersih, responsif, dan minimalis.
                                </p>
                            </div>

                            <div class="footer-col">
                                <h4 data-i18n="f-mission-title">Misi</h4>
                                <p data-i18n="f-mission-desc">Mengembangkan antarmuka web yang intuitif, ringan, dan responsif agar pengguna dapat mencari informasi film tanpa distraksi visual yang berlebihan.</p>
                                <div class="rating-box">
                                    <span data-i18n="f-rating-label">Web Rating:</span>
                                    <div class="stars">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                        <span>4.8/5</span>
                                    </div>
                                </div>
                            </div>

                            <div class="footer-col">
                                <h4>Library</h4>
                                <ul class="lib-list">
                                    <li><i class="fas fa-microchip"></i> TMDB & Dicebear API</li>
                                    <li><i class="fab fa-font-awesome"></i> Font Awesome</li>
                                    <li><i class="fas fa-font"></i> Google Fonts</li>
                                    <li><i class="fab fa-python"></i> Flask Framework</li>
                                    <li><i class="fas fa-shield-alt"></i> Flask-CORS</li>
                                    <li><i class="fas fa-table"></i> Pandas</li>
                                    <li><i class="fas fa-database"></i> PyMySQL Driver</li>
                                </ul>
                                
                                <div class="social-grid-dev">
                                    <h5>Developer</h5>
                                    <div class="social-icon">
                                        <a href="https://github.com/username" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                                        <a href="https://www.instagram.com/abiiahsnrifai?igsh=ejhiZmVwcHZtM3Bo&utm_source=qr" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                                        <a href="https://linkedin.com/in/username" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                                        <a href="https://www.tiktok.com/@biiahsnrfai?_r=1&_t=ZS-96XJFiTLFav" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
                                    </div>
                                </div>
                            </div>

                            <div class="footer-col">
                                <h4 data-i18n="f-contact-title">Hubungi</h4>
                                <p><i class="fas fa-headset"></i> CS: abyahsanrifai0102@gmail.com</p>
                                <div class="comment-box">
                                    <input type="text" id="footer-feedback-input" placeholder="Tulis masukan...">
                                    <button><i class="fas fa-paper-plane"></i></button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="footer-bottom">
                            <p>&copy; 2026 NONTONID. All Right Reserved.</p>
                        </div>
                    </footer>
                </div>
            </div>
        </footer>
    </div>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/dashboard_lang.js"></script>
</body>
</html>
<?php
// 🛠️ Paksa PHP buat nampilin error biar gak putih polos lagi bray
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php'; 

// Cek autentikasi lewat nama session utama lu
if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}

// Gunakan $_SESSION['id_user'] sebagai prioritas utama
$user_id = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0);
$unlock_movie_id = isset($_GET['unlock_movie_id']) ? mysqli_real_escape_string($conn, $_GET['unlock_movie_id']) : '1'; 

// Jika session ID gagal didapat, coba tembak berdasarkan fullname agar sistem gak collapse
if ($user_id == 0 && isset($_SESSION['fullname'])) {
    $fullname_safe = mysqli_real_escape_string($conn, $_SESSION['fullname']);
    $query_find_user = mysqli_query($conn, "SELECT id FROM users WHERE fullname = '$fullname_safe' OR username = '$fullname_safe'");
    if ($row_user = mysqli_fetch_assoc($query_find_user)) {
        $user_id = $row_user['id'];
        $_SESSION['id_user'] = $user_id; // Set langsung biar sesi berikutnya lancar
    }
}

// ⏰ KONTROL COOLDOWN
$query_cooldown = mysqli_query($conn, "SELECT last_failed_attempt FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($query_cooldown);

$is_cooldown = false;
$sisa_detik_cooldown = 0;
// ... (sisa kode ke bawah tetap sama bray)

if ($user_data && !empty($user_data['last_failed_attempt'])) {
    $waktu_gagal = strtotime($user_data['last_failed_attempt']);
    $waktu_sekarang = time();
    $selisih_detik = $waktu_sekarang - $waktu_gagal;
    $durasi_cooldown = 24 * 60 * 60; // 24 jam dalam hitungan detik

    if ($selisih_detik < $durasi_cooldown) {
        $is_cooldown = true;
        $sisa_detik_cooldown = $durasi_cooldown - $selisih_detik;
    }
}

$api_key = "513437774c33c7db22d40594928b9da6"; 
$page_acak = rand(1, 3); 
$tmdb_url = "https://api.themoviedb.org/3/movie/popular?api_key={$api_key}&language=id-ID&page={$page_acak}";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $tmdb_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$movies = isset($data['results']) ? $data['results'] : [];

$valid_movies = array_values(array_filter($movies, function($m) {
    return !empty($m['overview']) && !empty($m['title']);
}));

shuffle($valid_movies);

$quiz_data = [];
$total_soal = count($valid_movies) > 5 ? 5 : count($valid_movies);

for ($i = 0; $i < $total_soal; $i++) {
    $target = $valid_movies[$i];
    $wrong_options = [];
    foreach ($valid_movies as $wm) {
        if ($wm['id'] !== $target['id'] && !in_array($wm['title'], $wrong_options)) {
            $wrong_options[] = $wm['title'];
        }
        if (count($wrong_options) == 3) break;
    }
    while(count($wrong_options) < 3) {
        $wrong_options[] = "Film Alternatif " . count($wrong_options);
    }
    $options = array_merge([$target['title']], $wrong_options);
    shuffle($options);
    
    $quiz_data[] = [
        'overview' => $target['overview'],
        'correct' => $target['title'],
        'options' => $options
    ];
}
$json_quiz = json_encode($quiz_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NONTONID - Misi Kuis Unlock Film</title>
    <link rel="stylesheet" href="assets/css/favorit.css">
    <style>
        .quiz-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            max-width: 650px;
            margin: 40px auto;
            color: #fff;
            font-family: sans-serif;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .btn-option {
            display: block; width: 100%; background: rgba(255, 255, 255, 0.05); color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.1); padding: 14px 20px; margin-bottom: 12px;
            border-radius: 8px; cursor: pointer; text-align: left; font-size: 1rem; transition: 0.2s ease;
        }
        .btn-option:hover { background: #dc2626; border-color: #dc2626; transform: translateX(5px); }
        .clue-box { background: #111; padding: 20px; border-left: 4px solid #eab308; border-radius: 6px; margin-bottom: 25px; font-style: italic; color: #dddddd; }
        .cooldown-box { text-align: center; padding: 40px 20px; }
        .timer-display { font-size: 2.5rem; font-weight: bold; color: #ef4444; margin: 20px 0; letter-spacing: 2px; }
    </style>
</head>
<body>

    <div class="header-box">
        <h1>🎮 Misi Tebak Film Premium</h1>
        <a href="dashboard.php" class="btn-kembali">Kembali</a>
    </div>

    <div class="quiz-container" id="quiz-wrapper">
        <?php if ($is_cooldown): ?>
            <!-- 🛑 TAMPILAN JIKA USER KENA BAN COOLDOWN 24 JAM -->
            <div class="cooldown-box">
                <h2 style="color: #ef4444; margin-top:0;">🛑 Akses Kuis Terkunci!</h2>
                <p>Kamu gagal dalam misi sebelumnya, silahkan kembali lagi setelah Cooldown selesai:</p>
                <div class="timer-display" id="cooldown-timer">--:--:--</div>
                <a href="dashboard.php" class="btn-option" style="background:#334155; text-align:center; text-decoration:none;">Kembali ke Dashboard</a>
            </div>
        <?php else: ?>
            <!-- 🎮 TAMPILAN NORMAL KUIS -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px;">
                <span id="question-number" style="font-weight: bold; color: #eab308;">Pertanyaan 1 dari 5</span>
                <span id="score-counter" style="background: rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 20px; font-size: 0.9rem;">Skor: 0</span>
            </div>
            <h3 style="margin-top: 0; color: #dc2626; font-size: 1.1rem;">🔍 Petunjuk / Sinopsis Cerita:</h3>
            <div class="clue-box" id="clue-text">Loading sinopsis...</div>
            <h3 style="margin-bottom: 15px; font-size: 1.1rem;">Pilih Judul Film yang Tepat:</h3>
            <div id="options-container"></div>
        <?php endif; ?>
    </div>

<script>
<?php if ($is_cooldown): ?>
    // ⏰ Hitung Mundur Cooldown di Sisi Client bray
    let sisaDetik = <?php echo $sisa_detik_cooldown; ?>;
    const timerElement = document.getElementById('cooldown-timer');

    function updateTimer() {
        if (sisaDetik <= 0) {
            window.location.reload();
            return;
        }
        let jam = Math.floor(sisaDetik / 3600);
        let menit = Math.floor((sisaDetik % 3600) / 60);
        let detik = sisaDetik % 60;

        jam = jam < 10 ? '0' + jam : jam;
        menit = menit < 10 ? '0' + menit : menit;
        detik = detik < 10 ? '0' + detik : detik;

        timerElement.innerText = `${jam}:${menit}:${detik}`;
        sisaDetik--;
    }
    setInterval(updateTimer, 1000);
    updateTimer();
<?php else: ?>
    // 🎮 Script Logic Game Seperti Biasa
    const quizData = <?php echo $json_quiz; ?>;
    const unlockMovieId = "<?php echo $unlock_movie_id; ?>"; 
    let currentQuestionIndex = 0, totalScore = 0, canClick = true;

    function loadQuestion() {
        canClick = true;
        const currentQuiz = quizData[currentQuestionIndex];
        document.getElementById('question-number').innerText = `Pertanyaan ${currentQuestionIndex + 1} dari 5`;
        document.getElementById('clue-text').innerText = `"${currentQuiz.overview}"`;
        const container = document.getElementById('options-container');
        container.innerHTML = '';
        currentQuiz.options.forEach(opt => {
            const btn = document.createElement('button');
            btn.className = 'btn-option';
            btn.innerHTML = `🍿 &nbsp; ${escapeHtml(opt)}`;
            btn.addEventListener('click', () => handleAnswer(btn, opt, currentQuiz.correct));
            container.appendChild(btn);
        });
    }

    function handleAnswer(selectedBtn, chosen, correct) {
        if (!canClick) return; canClick = false;
        if (chosen === correct) {
            selectedBtn.style.background = "#22c55e"; selectedBtn.style.borderColor = "#22c55e";
            totalScore += 10; document.getElementById('score-counter').innerText = `Skor: ${totalScore}`;
        } else {
            selectedBtn.style.background = "#dc2626"; selectedBtn.style.borderColor = "#dc2626";
        }
        setTimeout(() => {
            currentQuestionIndex++;
            if (currentQuestionIndex < 5) { loadQuestion(); } else { finishQuiz(); }
        }, 1200);
    }

    function finishQuiz() {
        const wrapper = document.getElementById('quiz-wrapper');
        wrapper.innerHTML = `
            <div style="text-align: center; padding: 20px 0;">
                <h2 style="color: #eab308; margin-bottom: 10px;">🏆 Kuis Selesai!</h2>
                <p style="font-size: 1.2rem; margin-bottom: 25px;">Total Skor kamu: <strong style="color: #22c55e; font-size: 1.5rem;">${totalScore}</strong> / 50</p>
                <div id="reward-status">Menyimpan skor & mengecek misi unlock...</div>
            </div>
        `;

        fetch('proses_simpan_skor.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `score=${totalScore}&unlock_movie_id=${encodeURIComponent(unlockMovieId)}`
        })
        .then(res => res.json())
        .then(data => {
            const statusBox = document.getElementById('reward-status');
            if (data.unlocked === true) {
                statusBox.innerHTML = `
                    <div style="background: rgba(34,197,94,0.2); border: 1px solid #22c55e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        🎉 <strong>MISI BERHASIL!</strong> Film Premium sukses kamu jebol!
                    </div>
                    <a href="dashboard.php" class="btn-option" style="background:#22c55e; text-align:center; text-decoration:none;">Gas Tonton Film Premium kamu!</a>
                `;
            } else {
                statusBox.innerHTML = `
                    <div style="background: rgba(220,38,38,0.2); border: 1px solid #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        ❌ <strong>MISI GAGAL!</strong> Skor kamu cuma ${totalScore}. Kuis dikunci, kembali lagi besok yaa...
                    </div>
                    <a href="dashboard.php" class="btn-option" style="background:#eab308; text-align:center; color:#000; text-decoration:none;">Kembali ke Dashboard</a>
                `;
            }
        });
    }

    function escapeHtml(text) {
        return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    loadQuestion();
<?php endif; ?>
</script>
</body>
</html>
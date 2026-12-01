const apiKey = '513437774c33c7db22d40594928b9da6'; 
const BASE_URL = 'https://api.themoviedb.org/3';
const IMG_URL = 'https://image.tmdb.org/t/p/w500';

const searchBtn = document.getElementById('search-button');
const searchInput = document.getElementById('search-input');

// Ambil dua kontainer baris baru kita
const trendingContainer = document.getElementById('trending-container');
const searchContainer = document.getElementById('search-container');

// 1. FUNGSI UNTUK MENCARI FILM (Hasil Pencarian di Baris Bawah)
async function searchMovies(query) {
    searchContainer.innerHTML = '<p class="placeholder-text" style="color:#fff; padding:20px;">Searching...</p>';
    
    try {
        const response = await fetch(`${BASE_URL}/search/movie?api_key=${apiKey}&query=${query}&language=id-ID`);
        const data = await response.json();

        if (data.results && data.results.length > 0) {
            // Render hasilnya khusus ke kontainer pencarian
            displayMovies(data.results, searchContainer);
            
            // Auto scroll browser dikit ke bawah biar user langsung fokus ke baris hasil pencarian
            searchContainer.scrollIntoView({ behavior: 'smooth' });
        } else {
            searchContainer.innerHTML = `<p class="placeholder-text" style="color:#b3b3b3; padding:20px;">Ups! Film "${query}" tidak ditemukan. Coba cari judul lain!</p>`;
        }
    } catch (error) {
        console.error("Error fetching data:", error);
        searchContainer.innerHTML = `<p class="placeholder-text" style="color:#ff4444; padding:20px;">Gagal mengambil data, cek koneksi internet kamu!</p>`;
    }
}

// 2. FUNGSI MENAMPILKAN FILM YANG LAGI TRENDING (Kondisi Awal / Jika app_movies.py mati)
async function getTrendingMovies() {
    if (!trendingContainer) return;
    trendingContainer.innerHTML = '<p class="placeholder-text" style="color:#fff; padding:20px;">Memuat film terpopuler...</p>';
    try {
        const response = await fetch(`${BASE_URL}/trending/movie/week?api_key=${apiKey}&language=id-ID`);
        const data = await response.json();
        
        if (data.results) {
            displayMovies(data.results, trendingContainer);
        }
    } catch (error) {
        console.error("Error fetching trending data:", error);
        trendingContainer.innerHTML = '<p class="placeholder-text" style="color:#ff4444; padding:20px;">Gagal memuat film trending.</p>';
    }
}

// 3. FUNGSI MERENDER KARTU FILM HASIL PENCARIAN (SUNTIK LOGIC PREMIUM ACAK BRAY!)
function displayMovies(movies, targetContainer) {
    targetContainer.innerHTML = ''; // Kosongkan loader/placeholder awal
    
    // Ambil status premium user & list kuis ter-unlock dari window global
    const isUserPremium = window.USER_PREMIUM === 1;
    const unlockedMovies = window.UNLOCKED_BY_QUIZ || [];

    movies.forEach((movie, index) => {
        const poster = movie.poster_path ? `${IMG_URL}${movie.poster_path}` : 'https://via.placeholder.com/300x450?text=No+Poster';
        const tahun = movie.release_date ? movie.release_date.split('-')[0] : 'N/A';
        const rating = movie.vote_average ? movie.vote_average.toFixed(1) : '0.0';

        // 🔥 LOGIC ACAK PREMIUM: Setiap index yang habis dibagi 3 otomatis premium bray (sekitar 30%)
        const isMoviePremium = (index % 3 === 0);
        
        // 🔓 UPDATE: Cek apakah film premium ini sudah berhasil di-unlock lewat kuis
        const isUnlockedViaQuiz = unlockedMovies.includes(String(movie.id));

        const movieCard = document.createElement('div');
        
        // Jika film premium, dan user BUKAN premium, DAN belum pernah unlock lewat kuis -> Tampilkan Gembok
        if (isMoviePremium && !isUserPremium && !isUnlockedViaQuiz) {
            // 🔒 TAMPILAN PREMIUM TERKUNCI (Rada gelap + 2 Tombol di Tengah)
            movieCard.className = 'movie-card premium-locked';
            movieCard.style.position = 'relative';
            movieCard.style.cursor = 'default';
            movieCard.innerHTML = `
                <span class="badge-premium" data-i18n="badge-premium"><i class="fa-solid fa-crown"></i> Premium</span>
                <img src="${poster}" alt="${movie.title}" style="filter: brightness(0.3); transition: 0.3s; display: block; width: 100%;">
                
                <div class="premium-overlay">
                    <button class="btn-premium subscribe" onclick="window.location.href='http://127.0.0.1:5000/langganan?movie_id=${movie.id}'">
                        <i class="fa-solid fa-credit-card"></i> Langganan
                    </button>
                    <button class="btn-premium play-quiz" onclick="window.location.href='kuis.php?unlock_movie_id=${movie.id}'">
                        <i class="fa-solid fa-gamepad"></i> Main Kuis
                    </button>
                </div>

                <h3 style="margin-top: 10px;">${movie.title}</h3>
                <p>⭐ ${rating} | ${tahun}</p>
            `;
        } else {
            // 🔓 TAMPILAN GRATIS / SUDAH UNLOCKED PREMIUM
            movieCard.className = 'movie-card';
            movieCard.style.cursor = 'pointer';
            movieCard.style.position = 'relative';
            movieCard.onclick = () => {
                window.location.href = `nonton.php?id=${movie.id}`;
            };

            // Badge badge khusus jika film tersebut adalah premium yang berhasil diakses
            let premiumBadge = '';
            if (isMoviePremium) {
                if (isUserPremium) {
                    premiumBadge = `
                        <span class="badge-premium-unlocked" style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #f59e0b, #d97706); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; z-index: 10; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                            <i class="fa-solid fa-crown"></i> Premium Unlocked
                        </span>`;
                } else if (isUnlockedViaQuiz) {
                    // Penanda khusus kalau kebuka lewat jalur kuis bray!
                    premiumBadge = `
                        <span class="badge-premium-unlocked" style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #10b981, #059669); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; z-index: 10; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                            <i class="fa-solid fa-gamepad"></i> Quiz Unlocked
                        </span>`;
                }
            }

            movieCard.innerHTML = `
                ${premiumBadge}
                <img src="${poster}" alt="${movie.title}" style="display: block; width: 100%;">
                <h3>${movie.title}</h3>
                <p>⭐ ${rating} | ${tahun}</p>
            `;
        }

        targetContainer.appendChild(movieCard);
    });
}

// EVENT LISTENER TOMBOL CARI
searchBtn.addEventListener('click', () => {
    if (searchInput.value !== '') searchMovies(searchInput.value);
});

searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter' && searchInput.value !== '') searchMovies(searchInput.value);
});


// =========================================================================
// LOGIKA AMBIL FILM DARI APP_MOVIES.PY (PORT 5002) + SUNTIK PREMIUM ACAK
// =========================================================================

function ambilParamURL(namaParam) {
    const parameterURL = new URLSearchParams(window.location.search);
    return parameterURL.get(namaParam);
}

document.addEventListener("DOMContentLoaded", () => {
    const genre = ambilParamURL("genre");
    const country = ambilParamURL("country");
    const year = ambilParamURL("year");
    const type = ambilParamURL("type");
    const sort = ambilParamURL("sort");

    let urlFlask = "http://127.0.0.1:5002/api/movies"; 
    let teksJudulKategori = "🔥 Populer Minggu Ini";

    if (genre) {
        urlFlask = `http://127.0.0.1:5002/api/movies?genre=${encodeURIComponent(genre)}`;
        teksJudulKategori = `🎬 Genre: ${genre}`;
    } else if (country) {
        urlFlask = `http://127.0.0.1:5002/api/movies?country=${encodeURIComponent(country)}`;
        teksJudulKategori = `🌐 Negara: ${country}`;
    } else if (year) {
        urlFlask = `http://127.0.0.1:5002/api/movies?year=${encodeURIComponent(year)}`;
        teksJudulKategori = `📅 Tahun: ${year}`;
    } else if (type) {
        let status = ambilParamURL("status") || "";
        let region = ambilParamURL("region") || "";
        let order = ambilParamURL("order") || "";
        urlFlask = `http://127.0.0.1:5002/api/movies?type=${type}&status=${status}&region=${region}&order=${order}`;
        teksJudulKategori = `📺 Kategori: Series`;
    } else if (sort) {
        urlFlask = `http://127.0.0.1:5002/api/movies?sort=${encodeURIComponent(sort)}`;
        teksJudulKategori = `⭐ Urutan: ${sort}`;
    }

    const komponenJudul = document.getElementById("title-trending");
    if (komponenJudul) {
        if (genre || country || year || type || sort) {
            komponenJudul.textContent = teksJudulKategori;
            komponenJudul.removeAttribute("data-i18n");
        } else {
            komponenJudul.setAttribute("data-i18n", "trending-title"); 
            komponenJudul.textContent = "🔥 Populer Minggu Ini";
            if (typeof updateContent === "function") {
                updateContent();
            }
        }
    }

    eksekusiAmbilFilm(urlFlask);
});

// 4. FUNGSI AJAX FETCH UTAMA UNTUK FILTER LIST FILM (SUNTIK LOGIC PREMIUM DI SINI JUGA BRAY!)
function eksekusiAmbilFilm(urlTujuan) {
    const kontainerFilm = document.getElementById("trending-container");
    if (!kontainerFilm) return;

    kontainerFilm.innerHTML = `<div style="color: #aaa; font-style: italic; padding: 20px; text-align: center; width: 100%;">Memuat list film pilihanmu bray...</div>`;

    fetch(urlTujuan)
        .then(response => {
            if (!response.ok) throw new Error("Gagal konek ke API Flask app_movies bray");
            return response.json();
        })
        .then(data => {
            kontainerFilm.innerHTML = ""; 

            if (!data || data.length === 0) {
                kontainerFilm.innerHTML = `<div style="color: #ff4444; font-style: italic; padding: 20px; text-align: center; width: 100%;">Waduh, belum ada film di kategori ini bray...</div>`;
                return;
            }

            // Ambil status premium user & list kuis ter-unlock dari window global
            const isUserPremium = window.USER_PREMIUM === 1;
            const unlockedMovies = window.UNLOCKED_BY_QUIZ || [];
            let isiHtml = "";

            data.forEach((film, index) => {
                const idFilm = String(film.id); // Samakan tipe data string agar sinkron
                const poster = film.poster_path; 
                const judul = film.movie_title;
                const rating = film.rating;

                // 🔥 LOGIC ACAK PREMIUM: Setiap index yang habis dibagi 3 otomatis premium bray!
                const isMoviePremium = (index % 3 === 0);
                
                // 🔓 Cek apakah film premium ini sudah berhasil di-unlock lewat kuis
                const isUnlockedViaQuiz = unlockedMovies.includes(idFilm);

                // Jika film premium, user bukan premium, dan belum pernah unlock via kuis
                if (isMoviePremium && !isUserPremium && !isUnlockedViaQuiz) {
                    // 🔒 CARD LIST FILTER PREMIUM TERKUNCI (Rada gelap + 2 Tombol di Tengah)
                    isiHtml += `
                    <div class="movie-card premium-locked hidden show" style="position: relative; cursor: default; transition: transform 0.2s ease-out, box-shadow 0.2s ease-out;">
                        <span class="badge-premium" data-i18n="badge-premium"><i class="fa-solid fa-crown"></i> Premium</span>
                        <img src="${poster}" alt="${judul}" class="movie-poster" loading="lazy" style="filter: brightness(0.3); transition: 0.3s;">
                        
                        <div class="premium-overlay">
                            <button class="btn-premium subscribe" onclick="window.location.href='http://127.0.0.1:5000/langganan?movie_id=${idFilm}'">
                                <i class="fa-solid fa-credit-card"></i> Langganan
                            </button>
                            <button class="btn-premium play-quiz" onclick="window.location.href='kuis.php?unlock_movie_id=${idFilm}'">
                                <i class="fa-solid fa-gamepad"></i> Main Kuis
                            </button>
                        </div>

                        <div class="movie-info">
                            <h3 class="movie-title">${judul}</h3>
                            <span class="movie-rating">
                                <i class="fas fa-star" style="color: #ffc107;"></i> ${rating}
                            </span>
                        </div>
                    </div>`;
                } else {
                    // 🔓 CARD LIST FILTER GRATISAN / SUDAH UNLOCKED PREMIUM
                    let premiumBadge = '';
                    if (isMoviePremium) {
                        if (isUserPremium) {
                            premiumBadge = `
                                <span class="badge-premium-unlocked" style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #f59e0b, #d97706); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; z-index: 10; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                                    <i class="fa-solid fa-crown"></i> Premium Unlocked
                                </span>`;
                        } else if (isUnlockedViaQuiz) {
                            // Badge spesial warna hijau elegan jika kebuka via kuis!
                            premiumBadge = `
                                <span class="badge-premium-unlocked" style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #10b981, #059669); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; z-index: 10; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                                    <i class="fa-solid fa-gamepad"></i> Quiz Unlocked
                                </span>`;
                        }
                    }

                    isiHtml += `
                    <div class="movie-card hidden show" 
                        onclick="window.location.href='nonton.php?id=${idFilm}'" 
                        style="cursor: pointer; position: relative; transition: transform 0.2s ease-out, box-shadow 0.2s ease-out;">
                        ${premiumBadge}
                        <img src="${poster}" alt="${judul}" class="movie-poster" loading="lazy">
                        <div class="movie-info">
                            <h3 class="movie-title">${judul}</h3>
                            <span class="movie-rating">
                                <i class="fas fa-star" style="color: #ffc107;"></i> ${rating}
                            </span>
                        </div>
                    </div>`;
                }
            });

            kontainerFilm.innerHTML = isiHtml;
        })
        .catch(err => {
            console.error("Error Fetch Film:", err);
            // Fallback kalau app_movies.py mati, kita panggil fungsi getTrendingMovies bawaan JS
            getTrendingMovies();
        });
}
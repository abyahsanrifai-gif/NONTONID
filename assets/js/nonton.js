const apiKey = '513437774c33c7db22d40594928b9da6';
const BASE_URL = 'https://api.themoviedb.org/3';
const IMG_URL = 'https://image.tmdb.org/t/p/w500';

const urlParams = new URLSearchParams(window.location.search);
const movieId = urlParams.get('id');

let currentMovieData = null;

async function fetchMovieDetails() {
    if (!movieId) {
        alert("Upss, ID filmnya kosong");
        return;
    }

    try {
        const detailResponse = await fetch(`${BASE_URL}/movie/${movieId}?api_key=${apiKey}&language=id-ID`);
        const movie = await detailResponse.json();

        currentMovieData = movie;

        document.getElementById('detail-title').innerText = movie.title;
        document.getElementById('detail-poster').src = movie.poster_path ? `${IMG_URL}${movie.poster_path}` : 'https://via.placeholder.com/300x450?text=No+Poster';
        document.getElementById('detail-date').innerText = `📅 ${movie.release_date ? movie.release_date.split('-')[0] : 'N/A'}`;
        document.getElementById('detail-rating').innerText = `⭐ ${movie.vote_average.toFixed(1)}`;
        document.getElementById('detail-overview').innerText = movie.overview || "Maaf, sinopsis resmi belum tersedia dalam Bahasa Indonesia untuk film ini.";
        
        const genreNames = movie.genres.map(g => g.name).join(', ');
        document.getElementById('detail-genres').innerText = `🎭 ${genreNames || 'General'}`;

        const videoResponse = await fetch(`${BASE_URL}/movie/${movieId}/videos?api_key=${apiKey}`);
        const videoData = await videoResponse.json();

        const officialTrailer = videoData.results.find(v => v.type === 'Trailer' && v.site === 'YouTube');

        if (officialTrailer) {
            document.getElementById('youtube-player').src = `https://www.youtube.com/embed/${officialTrailer.key}`;
        } else {
            document.getElementById('youtube-player').srcdoc = `
                <div style="background:#000;color:#fff;display:flex;justify-content:center;align-items:center;height:100vh;flex-direction:column;font-family:sans-serif;">
                    <h3>Maaf! 🚫</h3>
                    <p>Official trailer video belum dimasukkan oleh pihak studio ke server TMDB.</p>
                </div>
            `;
        }

    } catch (error) {
        console.error("Gagal mengambil detail dari TMDB:", error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Jalankan fungsi pencarian detail film dari TMDB
    fetchMovieDetails();

    const btnFavorite = document.getElementById('btn-favorite');
    if (btnFavorite) {
        btnFavorite.addEventListener('click', async () => {
            if (!currentMovieData) {
                alert("Sabar bro, data film belum selesai dimuat!");
                return;
            }

            const formData = new FormData();
            formData.append('movie_id', currentMovieData.id);
            formData.append('movie_title', currentMovieData.title);
            formData.append('movie_poster', currentMovieData.poster_path);

            try {
                const response = await fetch('tambah_favorit.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.text();
                alert(result); 
            } catch (error) {
                console.error("Gagal menyimpan favorit:", error);
                alert("Gagal menyambung ke server database!");
            }
        });
    }
});

const urlParamsAI = new URLSearchParams(window.location.search);
    const movieIdAI = urlParamsAI.get('id');

    if (movieIdAI) {
        fetch(`http://localhost:5000/analyze_emotion?id=${movieIdAI}`)
            .then(response => response.json())
            .then(res => {
                const loadingText = document.getElementById('emotion-loading');
                const dashboard = document.getElementById('emotion-dashboard');

                if (res.status === 'success') {
                    loadingText.style.display = 'none';
                    dashboard.style.display = 'flex';

                    document.getElementById('pct-senang').innerText = res.data.Senang + '%';
                    document.getElementById('pct-tegang').innerText = res.data.Tegang + '%';
                    document.getElementById('pct-sedih').innerText = res.data.Sedih + '%';
                    document.getElementById('pct-netral').innerText = res.data.Netral + '%';

                    setTimeout(() => {
                        document.getElementById('bar-senang').style.width = res.data.Senang + '%';
                        document.getElementById('bar-tegang').style.width = res.data.Tegang + '%';
                        document.getElementById('bar-sedih').style.width = res.data.Sedih + '%';
                        document.getElementById('bar-netral').style.width = res.data.Netral + '%';
                    }, 200);

                } else if (res.status === 'no_comments') {
                    loadingText.innerHTML = '<p style="color: #aaa; font-style: italic; margin: 0;">Belum ada komentar di film ini. Tulis komentar kamu di atas untuk memicu analisis emosi AI!</p>';
                } else {
                    loadingText.innerText = 'Gagal memproses analisis emosi.';
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('emotion-loading').innerText = 'Gagal terhubung ke Engine Python AI.';
            });
    }

    document.addEventListener("DOMContentLoaded", function() {
            const watchContainer = document.getElementById("watch-page-container");
            const idMovie = watchContainer ? parseInt(watchContainer.getAttribute("data-movie-id")) : 0;
    
            const recContainer = document.getElementById("python-recommendations");

            if(idMovie > 0) {

                fetch(`http://127.0.0.1:5002/api/recommend?movie_id=${idMovie}`)
                    .then(response => response.json())
                    .then(data => {
                        recContainer.innerHTML = ""; 

                        if(data.results && data.results.length > 0) {
                            data.results.slice(0, 5).forEach(film => {
                                const posterPath = film.poster_path 
                                    ? `https://image.tmdb.org/t/p/w200${film.poster_path}` 
                                    : 'https://via.placeholder.com/70x100?text=No+Image';
                                
                                const rating = film.vote_average ? film.vote_average.toFixed(1) : '0.0';
                                const tahun = film.release_date ? film.release_date.substring(0, 4) : '----';

                                const cardHTML = `
                                    <a href="nonton.php?id=${film.id}" class="rec-card">
                                        <img src="${posterPath}" class="rec-poster" alt="${film.title}">
                                        <div class="rec-info">
                                            <h4 class="rec-movie-title">${film.title}</h4>
                                            <div class="rec-meta">⭐ ${rating} | 📅 ${tahun}</div>
                                        </div>
                                    </a>
                                `;
                                recContainer.innerHTML += cardHTML;
                            });
                        } else {
                            recContainer.innerHTML = "<p style='color:#aaa; font-style:italic; font-size:0.85rem;'>Tidak ada rekomendasi sejenis.</p>";
                        }
                    })
                    .catch(err => {
                        console.error("Gagal load dari Flask:", err);
                        recContainer.innerHTML = "<p style='color:#dc2626; font-style:italic; font-size:0.85rem;'>Gagal memuat rekomendasi (Python Flask Offline).</p>";
                    });
            }
        });
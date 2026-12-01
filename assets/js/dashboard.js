const allDropdowns = document.querySelectorAll('.dropdown');

function toggleMenu(id) {
    const targetMenu = document.getElementById(id);
    const currentButton = event.currentTarget;
    const chevron = currentButton.querySelector('.chevron');

    // 1. Tutup semua dropdown lain & reset semua icon panah
    allDropdowns.forEach(menu => {
        if (menu.id !== id) {
            menu.style.setProperty('display', 'none', 'important');
        }
    });

    document.querySelectorAll('.chevron').forEach(icon => {
        if (icon !== chevron) {
            icon.classList.remove('rotate');
        }
    });

    // 2. Logika Buka-Tutup
    const currentDisplay = window.getComputedStyle(targetMenu).display;

    if (currentDisplay === 'none') {
        targetMenu.style.setProperty('display', 'flex', 'important');
        if (chevron) chevron.classList.add('rotate');
    } else {
        targetMenu.style.setProperty('display', 'none', 'important');
        if (chevron) chevron.classList.remove('rotate');
    }
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        } else {
            entry.target.classList.remove('show');
        }
    });
});

// Ambil semua elemen yang punya class .hidden
const hiddenElements = document.querySelectorAll('.hidden');
hiddenElements.forEach((el) => observer.observe(el));

// ==================== 🎬 CORE ENGINE: FETCH & RENDER TMDB PREMIUM RANDOM ====================
document.addEventListener('DOMContentLoaded', () => {
    const trendingContainer = document.getElementById('trending-container');
    
    if (trendingContainer) {
        const apiKey = "513437774c33c7db22d40594928b9da6"; 
        
        // Tarik data film popular dari TMDB
        fetch(`https://api.themoviedb.org/3/movie/popular?api_key=${apiKey}&language=id-ID&page=1`)
            .then(response => response.json())
            .then(data => {
                const movies = data.results || [];
                trendingContainer.innerHTML = ''; // Reset loading text

                // Ambil status premium user dari window global (default false jika tidak ada)
                const isUserPremium = window.USER_PREMIUM === 1;

                movies.forEach((movie, index) => {
                    const poster = movie.poster_path ? `https://image.tmdb.org/t/p/w500${movie.poster_path}` : 'assets/img/no-poster.jpg';
                    const rating = movie.vote_average ? movie.vote_average.toFixed(1) : '0.0';
                    
                    // 👑 LOGIC ACAK PREMIUM: Setiap index yang habis dibagi 3 adalah film premium
                    const isMoviePremium = (index % 3 === 0); 
                    
                    let cardHTML = '';

                    if (isMoviePremium && !isUserPremium) {
                        // 🔒 CARD PREMIUM TERKUNCI (Menggunakan class "badge-premium" default untuk ditranslasi)
                        cardHTML = `
                            <div class="movie-card premium-locked" style="position: relative; cursor: default;">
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
                                <p>⭐ ${rating}</p>
                            </div>
                        `;
                    } else {
                        // 🔓 CARD TERBUKA: Film biasa, atau film premium yang sudah sukses ter-unlock!
                        // Menggunakan class khusus "badge-premium-unlocked" agar tidak tersapu oleh script bahasa
                        const premiumBadge = (isMoviePremium && isUserPremium) 
                            ? `
                            <span class="badge-premium-unlocked" style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #f59e0b, #d97706); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; z-index: 10; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                                <i class="fa-solid fa-crown"></i> Premium Unlocked
                            </span>` 
                            : '';

                        cardHTML = `
                            <div class="movie-card" onclick="window.location.href='nonton.php?id=${movie.id}'" style="cursor: pointer; position: relative;">
                                ${premiumBadge}
                                <img src="${poster}" alt="${movie.title}" style="display: block; width: 100%;">
                                <h3 style="margin-top: 10px;">${movie.title}</h3>
                                <p>⭐ ${rating}</p>
                            </div>
                        `;
                    }

                    trendingContainer.innerHTML += cardHTML;
                });
            })
            .catch(err => {
                console.error("Gagal meload film populer:", err);
                trendingContainer.innerHTML = `<p style='color: red;'>Gagal memuat film bray. Cek koneksi internet lu.</p>`;
            });
    }

    // Dropdown Profile Logic
    const trigger = document.getElementById('profileTrigger');
    const dropdown = document.getElementById('userDropdown');

    if (trigger && dropdown) {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    }
});

// Dropdown Bahasa
const langBtn = document.getElementById('langBtn');
const langMenu = document.getElementById('langMenu');

if (langBtn && langMenu) {
    langBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        langMenu.classList.toggle('show');
        document.getElementById('userDropdown')?.classList.remove('show');
    });
}

document.addEventListener('click', function () {
    langMenu?.classList.remove('show');
});
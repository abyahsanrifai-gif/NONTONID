const dashboardTranslations = {
    id: {
        "trending-title": "🔥 Populer Minggu Ini",
        "search-result-title": "🔍 Hasil Pencarian",
        "search-placeholder-msg": "Silakan ketik judul film di kolom pencarian untuk menampilkan list film di sini...",
        "search-bar-hint": "Film apa yang ingin kamu tonton?",
        
        // Navbar Menu
        "nav-genre": "Genre", "nav-series": "Series", "nav-popular": "Populer", "nav-country": "Negara", "nav-year": "Tahun",
        
        // Dropdown Genre
        "g-action": "Aksi", "g-animation": "Animasi", "g-drama": "Drama", "g-fantasy": "Fantasi",
        "g-horror": "Horor", "g-comedy": "Komedi", "g-romance": "Romantis", "g-scifi": "Sci-Fi",
        
        // Dropdown Series
        "s-list": "Daftar Series", "s-ongoing": "Series Ongoing", "s-complete": "Series Complete",
        "s-asian": "Series Asian", "s-west": "Series West", "s-latest": "Series Terbaru",
        
        // Dropdown Populer
        "p-most": "Terpopuler", "p-comments": "Komen Terbanyak", "p-rating": "Rating", "p-release": "Release", "p-newupload": "Baru Upload",
        
        // Dropdown Negara
        "c-id": "Indonesia", "c-kr": "Korea", "c-jp": "Jepang", "c-us": "Amerika", "c-cn": "China", "c-th": "Thailand", "c-au": "Australia", "c-ph": "Philipina", "c-ru": "Rusia", "c-in": "India", "c-ca": "Canada", "c-fr": "Prancis",
        
        // Dropdown Profile
        "d-profile": "Profil", "d-settings": "Pengaturan", "d-favorite": "Favorit", "d-logout": "Keluar",
        
        // Footer Section
        "f-about-title": "Tentang",
        "f-about-desc": "NONTONID adalah sebuah platform katalog film berbasis web yang dirancang untuk memberikan kemudahan bagi para pencinta sinema dalam menjelajahi informasi film-film populer dunia. Dengan mengusung antarmuka yang bersih, responsif, dan minimalis.",
        "f-mission-title": "Misi",
        "f-mission-desc": "Mengembangkan antarmuka web yang intuitif, ringan, dan responsif agar pengguna dapat mencari informasi film tanpa distraksi visual yang berlebihan.",
        "f-rating-label": "Web Rating:", "f-contact-title": "Hubungi", "f-feedback-placeholder": "Tulis masukan..."
    },
    en: {
        "trending-title": "🔥 Popular This Week",
        "search-result-title": "🔍 Search Results",
        "search-placeholder-msg": "Please type a movie title in the search bar to display the movie list here...",
        "search-bar-hint": "What movie do you want to watch?",
        
        // Navbar Menu
        "nav-genre": "Genre", "nav-series": "Series", "nav-popular": "Popular", "nav-country": "Country", "nav-year": "Year",
        
        // Dropdown Genre
        "g-action": "Action", "g-animation": "Animation", "g-drama": "Drama", "g-fantasy": "Fantasy",
        "g-horror": "Horror", "g-comedy": "Comedy", "g-romance": "Romance", "g-scifi": "Sci-Fi",
        
        // Dropdown Series
        "s-list": "Series List", "s-ongoing": "Ongoing Series", "s-complete": "Completed Series", "s-asian": "Asian Series", "s-west": "Western Series", "s-latest": "Latest Series",
        
        // Dropdown Populer
        "p-most": "Most Popular", "p-comments": "Most Comments", "p-rating": "Rating", "p-release": "Release Date", "p-newupload": "Recently Uploaded",
        
        // Dropdown Negara
        "c-id": "Indonesia", "c-kr": "Korea", "c-jp": "Japan", "c-us": "America", "c-cn": "China", "c-th": "Thailand", "c-au": "Australia", "c-ph": "Philippines", "c-ru": "Russia", "c-in": "India", "c-ca": "Canada", "c-fr": "France",
        
        // Dropdown Profile
        "d-profile": "Profile", "d-settings": "Settings", "d-favorite": "Favorites", "d-logout": "Logout",
        
        // Footer Section
        "f-about-title": "About",
        "f-about-desc": "NONTONID is a web-based movie catalog platform designed to make it easy for cinema lovers to explore information on popular world movies. Featuring a clean, responsive, and minimalist interface.",
        "f-mission-title": "Mission",
        "f-mission-desc": "Developing an intuitive, lightweight, and responsive web interface so users can find movie information without excessive visual distractions.",
        "f-rating-label": "Web Rating:", "f-contact-title": "Contact Us", "f-feedback-placeholder": "Write feedback..."
    }
};

function applyDashboardLanguage(lang) {
    const elements = document.querySelectorAll("[data-i18n]");
    
    elements.forEach(element => {
        const key = element.getAttribute("data-i18n");
        if (dashboardTranslations[lang] && dashboardTranslations[lang][key]) {
            element.textContent = dashboardTranslations[lang][key];
        }
    });

    const searchInput = document.getElementById("search-input");
    if (searchInput) {
        searchInput.placeholder = dashboardTranslations[lang]["search-bar-hint"];
    }

    const feedbackInput = document.getElementById("footer-feedback-input");
    if (feedbackInput) {
        feedbackInput.placeholder = dashboardTranslations[lang]["f-feedback-placeholder"];
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const langSwitcher = document.getElementById("lang-translate");
    
    const savedLang = localStorage.getItem("preferredLang") || "id";
    
    if (langSwitcher) {
        langSwitcher.value = savedLang;
        
        langSwitcher.addEventListener("change", (e) => {
            const selectedLang = e.target.value;
            localStorage.setItem("preferredLang", selectedLang); 
            
            window.location.reload(); 
        });
    }

    applyDashboardLanguage(savedLang);
});
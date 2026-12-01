// 1. KAMUS BAHASA LENGKAP
const translations = {
    id: {
        "new-here": "Baru di NONTONID?",
        "reg-now": "Daftar Sekarang",
        "login-title": "Login",
        "login-desc": "Masuk dan tonton Film-Film serunya!",
        "reg-title": "Daftar",
        "reg-desc": "Gabung dan mulai eksplorasi Film serunya!",
        "label-fullname": "Nama Pengguna",
        "label-user": "Email",
        "label-email": "Email",
        "label-pass": "Kata Sandi",
        "forget-pass": "Lupa Sandi?",
        "btn-login": "Masuk",
        "btn-create": "Buat",
        "have-account": "Sudah punya akun?",
        "link-login": "Masuk",
        "placeholder-fullname": "Masukkan Nama Lengkap",
        "placeholder-user": "Masukkan Email",
        "placeholder-login-pass": "Masukkan Kata Sandi",
        "placeholder-reg-pass": "Buat Kata Sandi",
        "placeholder-email": "contoh@gmail.com",
        "alert-wrong": "Sandi yang anda masukkan salah!"
    },
    en: {
        "new-here": "New to NONTONID?",
        "reg-now": "Register Now",
        "login-title": "Login",
        "login-desc": "Login and watch exciting Movies!",
        "reg-title": "Register",
        "reg-desc": "Join and start exploring exciting Movies!",
        "label-fullname": "Usename",
        "label-user": "Email",
        "label-email": "Email",
        "label-pass": "Password",
        "forget-pass": "Forgot Password?",
        "btn-login": "Login",
        "btn-create": "Create",
        "have-account": "Already have an account?",
        "link-login": "Login",
        "placeholder-fullname": "Enter Fullname",
        "placeholder-user": "Enter Email",
        "placeholder-login-pass": "Enter Password",
        "placeholder-reg-pass": "Create Password",
        "placeholder-email": "example@gmail.com",
        "alert-wrong": "The password you entered is incorrect!"
    }
};

// 2. FUNGSI MENERAPKAN BAHASA
function applyLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(element => {
        const key = element.getAttribute('data-i18n');
        if (translations[lang][key]) {
            element.innerText = translations[lang][key];
        }
    });

    // Handle Placeholder secara aman (cek ada elemennya dulu)
    const fields = {
        'fullname': 'placeholder-fullname',
        'username': 'placeholder-user',
        'email': 'placeholder-email',
        'password': 'placeholder-login-pass'
    };

    for (let id in fields) {
        const el = document.getElementById(id);
        if (el) el.placeholder = translations[lang][fields[id]];
    }
}

// 4. EVENT LISTENER DROPDOWN
const switcher = document.getElementById('lang-switcher');
if (switcher) {
    switcher.addEventListener('change', function() {
        localStorage.setItem('layarfilm_lang', this.value);
        setTimeout(() => { location.reload(); }, 100);
    });
}

// 5. JALANKAN SAAT HALAMAN DILOAD
window.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('layarfilm_lang') || 'id';
    
    if (switcher) {
        switcher.value = savedLang;
    }
    
    applyLanguage(savedLang);
});


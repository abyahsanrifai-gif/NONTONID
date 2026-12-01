  let cropper;
    const fileInput = document.getElementById('fileInput');
    const cropModal = document.getElementById('cropModal');
    const imageToCrop = document.getElementById('imageToCrop');
    const btnCancelCrop = document.getElementById('btnCancelCrop');
    const idEksekusiCrop = document.getElementById('idEksekusiCrop');

    // 1. Deteksi ketika user memilih gambar baru
    fileInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(event) {
                // Set gambar modal dengan file pilihan user
                imageToCrop.src = event.target.result;
                cropModal.style.display = 'flex';
                
                if (cropper) cropper.destroy();
                
                // Nyalakan library Cropper.js (Rasio 1:1 kotak presisi)
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1,
                    viewMode: 1,
                    background: false
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    // 2. Tombol Batal diklik
    btnCancelCrop.addEventListener('click', function() {
        cropModal.style.display = 'none';
        fileInput.value = ''; // Reset pilihan file
        if (cropper) cropper.destroy();
    });

    // 3. Tombol Potong & Simpan diklik (Proses Kirim Data ke PHP)
    idEksekusiCrop.addEventListener('click', function() {
        if (!cropper) return;
        
        // Ambil area gambar yang dipotong dengan resolusi 400x400 pixel (pas buat avatar)
        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400
        });
        
        // Ubah canvas gambar jadi teks Base64
        const base64Image = canvas.toDataURL('image/jpeg');
        
        // Kirim string teks Base64 ke server profile.php menggunakan AJAX Async Fetch
        const formData = new FormData();
        formData.append('avatar_base64', base64Image);
        
        idEksekusiCrop.innerText = "Menyimpan...";
        idEksekusiCrop.disabled = true;

        fetch('profile.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(response => {
            if (response.trim() === 'success') {
                window.location.reload(); // Refresh halaman agar foto profil baru langsung muncul
            } else {
                alert('Gagal mengunggah gambar hasil potong');
                idEksekusiCrop.innerText = "Potong & Simpan";
                idEksekusiCrop.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            idEksekusiCrop.innerText = "Potong & Simpan";
            idEksekusiCrop.disabled = false;
        });
    });
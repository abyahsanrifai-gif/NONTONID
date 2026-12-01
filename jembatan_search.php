<?php
// Ambil huruf yang diketik user dari JavaScript
$keyword = isset($_GET['keyword']) ? urlencode($_GET['keyword']) : '';

if ($keyword !== '') {
    // PHP diam-diam menembak server Python lokal di port 5001 (Aman dari blokir Chrome)
    $url = "http://127.0.0.1:5001/autocomplete?keyword=" . $keyword;
    
    $response = @file_get_contents($url);
    
    if ($response !== false) {
        header('Content-Type: application/json');
        echo $response;
        exit();
    }
}

// Balikin array kosong kalau tidak ada ketikan/eror
echo json_encode([]);
?>
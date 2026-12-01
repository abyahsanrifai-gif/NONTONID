<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Memastikan user sudah login & request berupa POST
if (!isset($_SESSION['fullname']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    echo json_encode(['error' => 'Akses tidak sah bray.']);
    exit();
}

// 💥 SINKRONISASI: Menggunakan 'id_user' sesuai session di dashboard.php
$user_id = isset($_SESSION['id_user']) ? intval($_SESSION['id_user']) : 0;
$durasi_bulan = isset($_POST['durasi']) ? intval($_POST['durasi']) : 0;
$harga = isset($_POST['harga']) ? intval($_POST['harga']) : 0;

// Validasi durasi paket premium yang diperbolehkan (1 bulan atau 3 bulan)
if ($user_id > 0 && ($durasi_bulan == 1 || $durasi_bulan == 3)) {
    
    $server_key = "Mid-server-YgA6bj4ON6KJPY8diH5Kk_MR"; 
    $auth_string = base64_encode($server_key . ":");

    $order_id = "LAYARFILM-" . $user_id . "-" . time();
    $_SESSION['pending_order_id'] = $order_id;
    $_SESSION['pending_durasi'] = $durasi_bulan;

    // Siapkan data untuk dikirim ke Midtrans
    $transaction_details = [
        'order_id' => $order_id,
        'gross_amount' => $harga,
    ];

    $item_details = [
        [
            'id' => 'PREMIUM-' . $durasi_bulan,
            'price' => $harga,
            'quantity' => 1,
            'name' => 'LayarFilm Premium ' . $durasi_bulan . ' Bulan'
        ]
    ];

    $customer_details = [
        'first_name' => $_SESSION['fullname'],
        'email' => isset($_SESSION['email']) ? $_SESSION['email'] : 'user@nontonid.com'
    ];

    $payload = [
        'transaction_details' => $transaction_details,
        'item_details' => $item_details,
        'customer_details' => $customer_details
    ];

    // Request Snap Token ke Midtrans menggunakan cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://app.sandbox.midtrans.com/snap/v1/transactions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Accept: application/json",
        "Authorization: Basic " . $auth_string
    ]);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        echo json_encode(['error' => 'Gagal koneksi ke payment gateway: ' . $err]);
    } else {
        $result = json_decode($response, true);
        if (isset($result['token'])) {
            // Simpan status sementara untuk diproses setelah sukses bayar
            $_SESSION['pay_token'] = $result['token'];
            echo json_encode(['token' => $result['token']]);
        } else {
            echo json_encode(['error' => 'Respon gagal dari Midtrans: ' . json_encode($result)]);
        }
    }
} else {
    echo json_encode(['error' => 'Data tidak valid bray.']);
}
?>
<?php
session_start();

// 1. Kosongkan semua data session
$_SESSION = array();

// 2. Hancurkan session yang menempel di browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 3. JALUR UTAMA: Tendang balik ke halaman login versi PHP!
header("Location: login.php");
exit();
?>
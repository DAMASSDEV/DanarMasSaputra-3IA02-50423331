<?php
    // Konfigurasi Database
    define('DB_HOST', 'server saya ini');
    define('DB_USER', 'blogku_usr');
    define('DB_PASS', 'blogku123');
    define('DB_NAME', 'blogku_db');
    define('DB_PORT', 3306);

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        die("Koneksi Gagal: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');
?>

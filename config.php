<?php
// config.php
$host   = "localhost";
$dbname = "desa_apiapi";
$user   = "root";      // ganti sesuai hosting
$pass   = "";          // ganti sesuai hosting

// sesuaikan dengan domain / subdomain di hosting Anda
$base_url = "http://localhost/desa-apiapi"; 

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

session_start();
?>

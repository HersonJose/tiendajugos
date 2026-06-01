<?php
// ============================================
// CONFIGURACION DE BASE DE DATOS (RAILWAY)
// ============================================

define('DB_HOST', 'zephyr.proxy.rlwy.net');
define('DB_PORT', '25565');
define('DB_USER', 'root');
define('DB_PASS', 'KbKfeFogTWiJ1ldHqVwgwVmbhQAarDLe');
define('DB_NAME', 'railway'); // Usamos railway porque ahí se crearon tus tablas

// Conexión principal por si algún archivo viejo la usa directamente
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if (!$conn) {
    die("Error de conexión global: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');


// Conexión estándar (sin prepared statements - vulnerable para la práctica de SQL Injection)
function getConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if (!$conn) {
        die("Error de conexión vulnerable: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

// Conexión segura (con prepared statements)
function getSecureConnection() {
    try {
        return new PDO(
            "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        die("Error de conexión segura: " . $e->getMessage());
    }
}
?>
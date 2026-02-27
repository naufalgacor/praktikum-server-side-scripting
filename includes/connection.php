<?php
/**
 * Database Connection Configuration
 * File untuk menghubungkan aplikasi dengan database MySQL di Laragon
 */

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'juno_db';

try {
    // Buat koneksi ke database MySQL
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    
    // Set error mode ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set fetch mode ke associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Tampilkan error message jika koneksi gagal
    die('Database Connection Error: ' . $e->getMessage());
}
?>

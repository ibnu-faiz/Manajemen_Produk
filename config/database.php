<?php
/**
 * File: config/database.php
 * Fungsi: Mengelola koneksi ke database MySQL
 * 
 * File ini berisi konfigurasi koneksi database dan fungsi
 * untuk membuat koneksi ke MySQL database
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_produk');

/**
 * Fungsi untuk membuat koneksi ke database
 * 
 * @return mysqli|false Objek koneksi database atau false jika gagal
 */
function getConnection() {
    // Membuat koneksi baru ke database
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Cek apakah koneksi berhasil
    if (!$conn) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }
    
    // Set charset ke UTF-8 untuk mendukung karakter khusus
    mysqli_set_charset($conn, "utf8");
    
    return $conn;
}

/**
 * Fungsi untuk menutup koneksi database
 * 
 * @param mysqli $conn Objek koneksi database yang akan ditutup
 * @return void
 */
function closeConnection($conn) {
    if ($conn) {
        mysqli_close($conn);
    }
}
?>
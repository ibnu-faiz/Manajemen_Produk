<?php
/**
 * File: functions.php
 * Fungsi: Berisi fungsi-fungsi helper umum yang digunakan di seluruh aplikasi
 * 
 * File ini berisi fungsi-fungsi utility yang dapat digunakan
 * di berbagai bagian aplikasi untuk menghindari duplikasi kode
 */

/**
 * Fungsi untuk redirect ke halaman lain
 * 
 * @param string $url URL tujuan redirect
 * @return void
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Fungsi untuk escape HTML special characters
 * Mencegah XSS (Cross-Site Scripting) attack
 * 
 * @param string $text Text yang akan di-escape
 * @return string Text yang sudah di-escape
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi untuk set flash message (pesan sementara)
 * Flash message akan hilang setelah ditampilkan sekali
 * 
 * @param string $type Tipe pesan (success, error, warning, info)
 * @param string $message Isi pesan
 * @return void
 */
function setFlashMessage($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Fungsi untuk mengambil dan menghapus flash message
 * 
 * @return array|null Array berisi type dan message, atau null jika tidak ada
 */
function getFlashMessage() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    
    return null;
}

/**
 * Fungsi untuk format angka menjadi format rupiah
 * 
 * @param float $number Angka yang akan diformat
 * @return string Angka dalam format rupiah
 */
function formatRupiah($number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Fungsi untuk format tanggal Indonesia
 * 
 * @param string $date Tanggal dalam format MySQL (Y-m-d H:i:s)
 * @return string Tanggal dalam format Indonesia
 */
function formatTanggal($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($date);
    $tanggal = date('d', $timestamp);
    $bulanIndex = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    $waktu = date('H:i', $timestamp);
    
    return $tanggal . ' ' . $bulan[$bulanIndex] . ' ' . $tahun . ' ' . $waktu;
}

/**
 * Fungsi untuk validasi apakah user sudah login (opsional untuk pengembangan lanjut)
 * 
 * @return bool True jika user sudah login, false jika belum
 */
function isLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['user_id']);
}

/**
 * Fungsi untuk debug data (hanya untuk development)
 * 
 * @param mixed $data Data yang akan di-debug
 * @param bool $die Apakah script akan dihentikan setelah debug
 * @return void
 */
function dd($data, $die = true) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    
    if ($die) {
        die();
    }
}

/**
 * Fungsi untuk sanitasi input string
 * 
 * @param string $input Input yang akan disanitasi
 * @return string Input yang sudah disanitasi
 */
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

/**
 * Fungsi untuk get base URL aplikasi
 * 
 * @return string Base URL aplikasi
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = dirname($_SERVER['SCRIPT_NAME']);
    
    return $protocol . '://' . $host . $script;
}
?>
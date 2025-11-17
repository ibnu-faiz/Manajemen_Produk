<?php
/**
 * File: index.php
 * Fungsi: File utama aplikasi yang berfungsi sebagai router
 * 
 * File ini menjadi entry point aplikasi dan mengarahkan request
 * ke controller yang sesuai berdasarkan parameter page dan action
 */

// Start session untuk flash message
session_start();

// Include file yang diperlukan
require_once __DIR__ . '/controllers/ProductController.php';

// Inisialisasi controller
$controller = new ProductController();

// Ambil parameter dari URL
$page = $_GET['page'] ?? 'index';
$action = $_GET['action'] ?? 'index';

/**
 * Router sederhana untuk mengarahkan request
 * 
 * Struktur URL:
 * - index.php                    -> Halaman daftar produk
 * - index.php?page=create        -> Halaman form tambah produk
 * - index.php?action=store       -> Proses simpan produk baru
 * - index.php?page=edit&id=1     -> Halaman form edit produk
 * - index.php?action=update      -> Proses update produk
 * - index.php?action=delete&id=1 -> Proses hapus produk
 */

// Handle action untuk proses CRUD
if ($action !== 'index') {
    switch ($action) {
        case 'store':
            // Proses tambah produk baru
            $controller->store();
            break;

        case 'update':
            // Proses update produk
            $controller->update();
            break;

        case 'delete':
            // Proses hapus produk
            $controller->delete();
            break;

        default:
            // Jika action tidak dikenali, redirect ke halaman utama
            header('Location: index.php');
            exit();
    }
} else {
    // Handle page untuk menampilkan view
    switch ($page) {
        case 'create':
            // Tampilkan halaman form tambah produk
            $controller->create();
            break;

        case 'edit':
            // Tampilkan halaman form edit produk
            $controller->edit();
            break;

        case 'index':
        default:
            // Tampilkan halaman daftar produk (default)
            $controller->index();
            break;
    }
}
?>
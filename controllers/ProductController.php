<?php
/**
 * File: controllers/ProductController.php
 * Fungsi: Controller untuk menangani logika bisnis dan alur aplikasi produk
 * 
 * Class ini bertugas sebagai penghubung antara Model dan View,
 * menangani request dari user dan memberikan response yang sesuai
 */

// Include file yang diperlukan
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../functions.php';

class ProductController {
    private $db;
    private $productModel;
    
    /**
     * Constructor - inisialisasi database dan model
     */
    public function __construct() {
        $this->db = getConnection();
        $this->productModel = new Product($this->db);
    }
    
    /**
     * Menampilkan halaman daftar produk
     * 
     * @return void
     */
    public function index() {
        // Ambil semua data produk dari model
        $products = $this->productModel->getAllProducts();
        
        // Ambil pesan notifikasi jika ada
        $message = getFlashMessage();
        
        // Load view untuk menampilkan daftar produk
        include __DIR__ . '/../views/products/index.php';
    }
    
    /**
     * Menampilkan halaman form tambah produk
     * 
     * @return void
     */
    public function create() {
        // Load view form tambah produk
        include __DIR__ . '/../views/products/create.php';
    }
    
    /**
     * Memproses penambahan produk baru
     * 
     * @return void
     */
    public function store() {
        // Validasi apakah request method adalah POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php');
            return;
        }
        
        // Ambil data dari form
        $nama_produk = trim($_POST['nama_produk'] ?? '');
        $harga = trim($_POST['harga'] ?? '');
        $stok = trim($_POST['stok'] ?? '');
        
        // Validasi input
        $errors = $this->validateProductInput($nama_produk, $harga, $stok);
        
        if (!empty($errors)) {
            // Jika ada error, kembali ke form dengan pesan error
            setFlashMessage('error', implode('<br>', $errors));
            redirect('index.php?page=create');
            return;
        }
        
        // Simpan produk ke database
        if ($this->productModel->createProduct($nama_produk, $harga, $stok)) {
            setFlashMessage('success', 'Produk berhasil ditambahkan!');
            redirect('index.php');
        } else {
            setFlashMessage('error', 'Gagal menambahkan produk. Silakan coba lagi.');
            redirect('index.php?page=create');
        }
    }
    
    /**
     * Menampilkan halaman form edit produk
     * 
     * @return void
     */
    public function edit() {
        // Ambil ID produk dari parameter URL
        $id = $_GET['id'] ?? 0;
        
        // Ambil data produk berdasarkan ID
        $product = $this->productModel->getProductById($id);
        
        // Jika produk tidak ditemukan, redirect ke halaman utama
        if (!$product) {
            setFlashMessage('error', 'Produk tidak ditemukan!');
            redirect('index.php');
            return;
        }
        
        // Load view form edit produk
        include __DIR__ . '/../views/products/edit.php';
    }
    
    /**
     * Memproses update data produk
     * 
     * @return void
     */
    public function update() {
        // Validasi apakah request method adalah POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php');
            return;
        }
        
        // Ambil data dari form
        $id = $_POST['id'] ?? 0;
        $nama_produk = trim($_POST['nama_produk'] ?? '');
        $harga = trim($_POST['harga'] ?? '');
        $stok = trim($_POST['stok'] ?? '');
        
        // Validasi input
        $errors = $this->validateProductInput($nama_produk, $harga, $stok);
        
        if (!empty($errors)) {
            // Jika ada error, kembali ke form edit dengan pesan error
            setFlashMessage('error', implode('<br>', $errors));
            redirect('index.php?page=edit&id=' . $id);
            return;
        }
        
        // Update produk di database
        if ($this->productModel->updateProduct($id, $nama_produk, $harga, $stok)) {
            setFlashMessage('success', 'Produk berhasil diupdate!');
            redirect('index.php');
        } else {
            setFlashMessage('error', 'Gagal mengupdate produk. Silakan coba lagi.');
            redirect('index.php?page=edit&id=' . $id);
        }
    }
    
    /**
     * Menghapus produk dari database
     * 
     * @return void
     */
    public function delete() {
        // Ambil ID produk dari parameter URL
        $id = $_GET['id'] ?? 0;
        
        // Hapus produk dari database
        if ($this->productModel->deleteProduct($id)) {
            setFlashMessage('success', 'Produk berhasil dihapus!');
        } else {
            setFlashMessage('error', 'Gagal menghapus produk. Silakan coba lagi.');
        }
        
        redirect('index.php');
    }
    
    /**
     * Validasi input data produk
     * 
     * @param string $nama_produk Nama produk
     * @param string $harga Harga produk
     * @param string $stok Stok produk
     * @return array Array berisi pesan error (kosong jika tidak ada error)
     */
    private function validateProductInput($nama_produk, $harga, $stok) {
        $errors = [];
        
        // Validasi nama produk
        if (empty($nama_produk)) {
            $errors[] = 'Nama produk harus diisi!';
        } elseif (strlen($nama_produk) > 100) {
            $errors[] = 'Nama produk maksimal 100 karakter!';
        }
        
        // Validasi harga
        if (empty($harga)) {
            $errors[] = 'Harga harus diisi!';
        } elseif (!is_numeric($harga) || $harga < 0) {
            $errors[] = 'Harga harus berupa angka positif!';
        }
        
        // Validasi stok
        if (empty($stok) && $stok !== '0') {
            $errors[] = 'Stok harus diisi!';
        } elseif (!is_numeric($stok) || $stok < 0 || floor($stok) != $stok) {
            $errors[] = 'Stok harus berupa angka bulat positif!';
        }
        
        return $errors;
    }
    
    /**
     * Destructor - menutup koneksi database
     */
    public function __destruct() {
        closeConnection($this->db);
    }
}
?>
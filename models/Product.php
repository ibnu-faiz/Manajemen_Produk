<?php
/**
 * File: models/Product.php
 * Fungsi: Model untuk mengelola data produk dalam database
 * 
 * Class ini berisi semua operasi database untuk tabel produk
 * mengikuti prinsip CRUD (Create, Read, Update, Delete)
 */

class Product
{
    private $conn;
    private $table = 'produk';

    /**
     * Constructor - inisialisasi koneksi database
     * 
     * @param mysqli $db Objek koneksi database
     */
    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Mengambil semua data produk dari database
     * 
     * @return mysqli_result|false Hasil query atau false jika gagal
     */
    public function getAllProducts()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        return mysqli_query($this->conn, $query);
    }

    /**
     * Mengambil data produk berdasarkan ID
     * 
     * @param int $id ID produk yang akan diambil
     * @return array|null Data produk atau null jika tidak ditemukan
     */
    public function getProductById($id)
    {
        // Sanitasi input untuk mencegah SQL injection
        $id = mysqli_real_escape_string($this->conn, $id);

        $query = "SELECT * FROM {$this->table} WHERE id = '{$id}' LIMIT 1";
        $result = mysqli_query($this->conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }

        return null;
    }

    /**
     * Menambah produk baru ke database
     * 
     * @param string $nama_produk Nama produk
     * @param float $harga Harga produk
     * @param int $stok Jumlah stok produk
     * @return bool True jika berhasil, false jika gagal
     */
    public function createProduct($nama_produk, $harga, $stok)
    {
        // Sanitasi semua input
        $nama_produk = mysqli_real_escape_string($this->conn, $nama_produk);
        $harga = mysqli_real_escape_string($this->conn, $harga);
        $stok = mysqli_real_escape_string($this->conn, $stok);

        $query = "INSERT INTO {$this->table} (nama_produk, harga, stok) 
                  VALUES ('{$nama_produk}', '{$harga}', '{$stok}')";

        return mysqli_query($this->conn, $query);
    }

    /**
     * Mengupdate data produk yang sudah ada
     * 
     * @param int $id ID produk yang akan diupdate
     * @param string $nama_produk Nama produk baru
     * @param float $harga Harga produk baru
     * @param int $stok Jumlah stok baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function updateProduct($id, $nama_produk, $harga, $stok)
    {
        // Sanitasi semua input
        $id = mysqli_real_escape_string($this->conn, $id);
        $nama_produk = mysqli_real_escape_string($this->conn, $nama_produk);
        $harga = mysqli_real_escape_string($this->conn, $harga);
        $stok = mysqli_real_escape_string($this->conn, $stok);

        $query = "UPDATE {$this->table} 
                  SET nama_produk = '{$nama_produk}', 
                      harga = '{$harga}', 
                      stok = '{$stok}' 
                  WHERE id = '{$id}'";

        return mysqli_query($this->conn, $query);
    }

    /**
     * Menghapus produk dari database
     * 
     * @param int $id ID produk yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function deleteProduct($id)
    {
        // Sanitasi input
        $id = mysqli_real_escape_string($this->conn, $id);

        $query = "DELETE FROM {$this->table} WHERE id = '{$id}'";

        return mysqli_query($this->conn, $query);
    }

    /**
     * Menghitung total produk dalam database
     * 
     * @return int Jumlah total produk
     */
    public function countProducts()
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = mysqli_query($this->conn, $query);

        if ($result) {
            $data = mysqli_fetch_assoc($result);
            return $data['total'];
        }

        return 0;
    }
}
?>
<?php
/**
 * File: views/products/create.php
 * Fungsi: Halaman form untuk menambah produk baru
 * 
 * Halaman ini berisi form input untuk menambahkan produk baru
 * dengan validasi di sisi client menggunakan HTML5
 */

// Set judul halaman
$pageTitle = 'Tambah Produk Baru - Manajemen Produk';

// Include header template
include __DIR__ . '/../templates/header.php';

// Ambil flash message jika ada
$message = getFlashMessage();
?>

<!-- Header Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Tambah Produk</li>
            </ol>
        </nav>
        <h2><i class="bi bi-plus-circle"></i> Tambah Produk Baru</h2>
        <p class="text-muted">Isi formulir di bawah untuk menambahkan produk baru</p>
    </div>
</div>

<?php
// Tampilkan flash message jika ada
if ($message) {
    $alertType = ($message['type'] === 'success') ? 'alert-success' : 'alert-danger';
    echo '<div class="alert ' . $alertType . ' alert-dismissible fade show" role="alert">';
    echo '<i class="bi bi-' . ($message['type'] === 'success' ? 'check-circle' : 'exclamation-triangle') . '"></i> ';
    echo $message['message'];
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    echo '</div>';
}
?>

<!-- Form Tambah Produk -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Form Tambah Produk</h5>
            </div>
            <div class="card-body">
                <form action="index.php?action=store" method="POST" id="formTambahProduk">

                    <!-- Input Nama Produk -->
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">
                            <i class="bi bi-tag"></i> Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                            placeholder="Contoh: Laptop ASUS ROG" maxlength="100" required>
                        <div class="form-text">Maksimal 100 karakter</div>
                    </div>

                    <!-- Input Harga -->
                    <div class="mb-3">
                        <label for="harga" class="form-label">
                            <i class="bi bi-currency-dollar"></i> Harga <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="harga" name="harga"
                                placeholder="Contoh: 5000000 (tanpa titik/koma)" min="0" max="999999999999" step="1"
                                required>
                        </div>
                        <div class="form-text">Masukkan harga dalam rupiah (tanpa titik atau koma). Contoh: 8500000
                            untuk Rp 8.500.000</div>
                    </div>

                    <!-- Input Stok -->
                    <div class="mb-3">
                        <label for="stok" class="form-label">
                            <i class="bi bi-box"></i> Stok <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="stok" name="stok" placeholder="0" min="0"
                            required>
                        <div class="form-text">Jumlah stok produk yang tersedia</div>
                    </div>

                    <!-- Info -->
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <small>Semua field yang bertanda <span class="text-danger">*</span> wajib diisi</small>
                    </div>

                    <!-- Tombol Submit dan Batal -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card mt-3 border-success">
            <div class="card-body">
                <h6 class="card-title text-success">
                    <i class="bi bi-lightbulb"></i> Tips Pengisian
                </h6>
                <ul class="mb-0 small">
                    <li>Pastikan nama produk jelas dan mudah dipahami</li>
                    <li>Harga harus dalam bentuk angka tanpa titik atau koma pemisah ribuan</li>
                    <li>Stok harus berupa angka bulat (tidak boleh desimal)</li>
                    <li>Periksa kembali data sebelum menyimpan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
include __DIR__ . '/../templates/footer.php';
?>
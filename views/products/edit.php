<?php
/**
 * File: views/products/edit.php
 * Fungsi: Halaman form untuk mengedit data produk yang sudah ada
 * 
 * Halaman ini berisi form input yang sudah terisi dengan data produk
 * yang akan diedit, memungkinkan user untuk mengubah data produk
 */

// Set judul halaman
$pageTitle = 'Edit Produk - Manajemen Produk';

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
                <li class="breadcrumb-item active">Edit Produk</li>
            </ol>
        </nav>
        <h2><i class="bi bi-pencil-square"></i> Edit Produk</h2>
        <p class="text-muted">Ubah data produk sesuai kebutuhan Anda</p>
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

<!-- Form Edit Produk -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Form Edit Produk</h5>
            </div>
            <div class="card-body">
                <form action="index.php?action=update" method="POST" id="formEditProduk">

                    <!-- Hidden Input untuk ID -->
                    <input type="hidden" name="id" value="<?php echo e($product['id']); ?>">

                    <!-- Info Produk -->
                    <div class="alert alert-light border">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i>
                            Anda sedang mengedit produk:
                            <strong><?php echo e($product['nama_produk']); ?></strong>
                        </small>
                    </div>

                    <!-- Input Nama Produk -->
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">
                            <i class="bi bi-tag"></i> Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                            value="<?php echo e($product['nama_produk']); ?>" placeholder="Contoh: Laptop ASUS ROG"
                            maxlength="100" required>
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
                                value="<?php echo e($product['harga']); ?>"
                                placeholder="Contoh: 5000000 (tanpa titik/koma)" min="0" max="999999999999" step="1"
                                required>
                        </div>
                        <div class="form-text">Masukkan harga dalam rupiah (tanpa titik atau koma). Contoh: 8500000
                            untuk Rp 8.500.000
                        </div>
                    </div>

                    <!-- Input Stok -->
                    <div class="mb-3">
                        <label for="stok" class="form-label">
                            <i class="bi bi-box"></i> Stok <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="stok" name="stok"
                            value="<?php echo e($product['stok']); ?>" placeholder="0" min="0" required>
                        <div class="form-text">Jumlah stok produk yang tersedia</div>
                    </div>

                    <!-- Info -->
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <small>Pastikan data yang Anda ubah sudah benar sebelum menyimpan</small>
                    </div>

                    <!-- Tombol Submit dan Batal -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Info Terakhir Diupdate -->
        <?php if (isset($product['updated_at'])): ?>
            <div class="card mt-3 border-info">
                <div class="card-body">
                    <small class="text-muted">
                        <i class="bi bi-clock-history"></i>
                        Terakhir diupdate: <strong><?php echo formatTanggal($product['updated_at']); ?></strong>
                    </small>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer template
include __DIR__ . '/../templates/footer.php';
?>
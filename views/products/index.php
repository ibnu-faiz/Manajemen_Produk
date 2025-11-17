<?php
/**
 * File: views/products/index.php
 * Fungsi: Halaman utama untuk menampilkan daftar produk dalam bentuk tabel
 * 
 * Halaman ini menampilkan semua produk yang ada di database
 * dengan fitur edit dan hapus untuk setiap produk
 */

// Set judul halaman
$pageTitle = 'Daftar Produk - Manajemen Produk';

// Include header template
include __DIR__ . '/../templates/header.php';
?>

<!-- Header Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-box-seam"></i> Daftar Produk</h2>
                <p class="text-muted">Kelola semua produk Anda di sini</p>
            </div>
            <div>
                <a href="index.php?page=create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Produk Baru
                </a>
            </div>
        </div>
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

<!-- Tabel Produk -->
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-table"></i> Data Produk</h5>
    </div>
    <div class="card-body">
        <?php if ($products && mysqli_num_rows($products) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="35%">Nama Produk</th>
                            <th width="20%" class="text-end">Harga</th>
                            <th width="15%" class="text-center">Stok</th>
                            <th width="15%" class="text-center">Status</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Loop untuk menampilkan setiap produk
                        while ($product = mysqli_fetch_assoc($products)):
                            // Tentukan status stok
                            if ($product['stok'] == 0) {
                                $statusBadge = '<span class="badge bg-danger">Habis</span>';
                            } elseif ($product['stok'] < 10) {
                                $statusBadge = '<span class="badge bg-warning text-dark">Terbatas</span>';
                            } else {
                                $statusBadge = '<span class="badge bg-success">Tersedia</span>';
                            }
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo e($product['nama_produk']); ?></strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success">
                                        <?php echo formatRupiah($product['harga']); ?>
                                    </strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        <?php echo e($product['stok']); ?> unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php echo $statusBadge; ?>
                                </td>
                                <td class="text-center">
                                    <!-- Tombol Edit -->
                                    <a href="index.php?page=edit&id=<?php echo $product['id']; ?>"
                                        class="btn btn-sm btn-warning" title="Edit Produk">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <a href="javascript:void(0)"
                                        onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo e($product['nama_produk']); ?>')"
                                        class="btn btn-sm btn-danger" title="Hapus Produk">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <!-- Tampilkan pesan jika tidak ada data -->
            <div class="alert alert-info text-center" role="alert">
                <i class="bi bi-info-circle"></i>
                <h5 class="mt-2">Belum Ada Data Produk</h5>
                <p>Silakan tambahkan produk baru untuk memulai.</p>
                <a href="index.php?page=create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Produk Sekarang
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($products && mysqli_num_rows($products) > 0): ?>
        <div class="card-footer text-muted">
            <small>
                <i class="bi bi-info-circle"></i>
                Total: <strong><?php echo mysqli_num_rows($products); ?></strong> produk terdaftar
            </small>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer template
include __DIR__ . '/../templates/footer.php';
?>
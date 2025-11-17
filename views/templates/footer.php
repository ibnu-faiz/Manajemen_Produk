<?php
/**
 * File: views/templates/footer.php
 * Fungsi: Template footer yang digunakan di semua halaman
 * 
 * File ini berisi penutup HTML dan script JavaScript yang diperlukan
 */
?>
    </div> <!-- End of container -->
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Aplikasi Manajemen Produk - Junior Web Developer</p>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 untuk konfirmasi hapus -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>
</body>
</html>
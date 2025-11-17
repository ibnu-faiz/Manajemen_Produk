/**
 * File: assets/js/script.js
 * Fungsi: Custom JavaScript untuk interaktivitas aplikasi
 * 
 * File ini berisi fungsi-fungsi JavaScript untuk meningkatkan
 * user experience dan menambah interaktivitas pada aplikasi
 */

// ============================================
// KONFIRMASI HAPUS PRODUK
// ============================================

/**
 * Fungsi untuk menampilkan konfirmasi sebelum menghapus produk
 * Menggunakan SweetAlert2 untuk UI yang lebih menarik
 * 
 * @param {number} id - ID produk yang akan dihapus
 * @param {string} namaProduk - Nama produk yang akan dihapus
 */
function confirmDelete(id, namaProduk) {
    // Tampilkan SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Apakah Anda yakin?',
        html: `Anda akan menghapus produk:<br><strong>${namaProduk}</strong>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        // Jika user confirm, redirect ke URL delete
        if (result.isConfirmed) {
            // Tampilkan loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Redirect ke URL delete
            window.location.href = `index.php?action=delete&id=${id}`;
        }
    });
}

// ============================================
// AUTO HIDE ALERT
// ============================================

/**
 * Fungsi untuk auto hide alert setelah beberapa detik
 * Alert akan fade out secara smooth
 */
document.addEventListener('DOMContentLoaded', function() {
    // Cari semua alert
    const alerts = document.querySelectorAll('.alert:not(.alert-info)');
    
    // Set timeout untuk setiap alert
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Fade out dengan Bootstrap
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 detik
    });
});

// ============================================
// FORM VALIDATION ENHANCEMENT
// ============================================

/**
 * Fungsi untuk validasi form sebelum submit
 * Menambahkan validasi client-side tambahan
 */
document.addEventListener('DOMContentLoaded', function() {
    // Ambil semua form
    const forms = document.querySelectorAll('form');
    
    // Loop untuk setiap form
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            // Cek validasi HTML5
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            // Tambahkan class Bootstrap validation
            form.classList.add('was-validated');
        });
    });
});

// ============================================
// SMOOTH SCROLL TO TOP
// ============================================

/**
 * Fungsi untuk smooth scroll ke atas halaman
 * Ditampilkan saat user scroll ke bawah
 */
document.addEventListener('DOMContentLoaded', function() {
    // Buat button scroll to top
    const scrollButton = document.createElement('button');
    scrollButton.innerHTML = '<i class="bi bi-arrow-up"></i>';
    scrollButton.className = 'btn btn-primary position-fixed bottom-0 end-0 m-3 rounded-circle';
    scrollButton.style.display = 'none';
    scrollButton.style.width = '50px';
    scrollButton.style.height = '50px';
    scrollButton.style.zIndex = '1000';
    scrollButton.setAttribute('title', 'Scroll ke atas');
    
    // Append ke body
    document.body.appendChild(scrollButton);
    
    // Show/hide button based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollButton.style.display = 'block';
        } else {
            scrollButton.style.display = 'none';
        }
    });
    
    // Scroll to top on click
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});

// ============================================
// TABLE SEARCH FILTER (OPSIONAL)
// ============================================

/**
 * Fungsi untuk filter/search table secara real-time
 * User dapat mencari produk berdasarkan nama
 */
function initTableSearch() {
    const searchInput = document.getElementById('searchTable');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(function(row) {
                const productName = row.cells[1].textContent.toLowerCase();
                
                if (productName.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
}

// Initialize table search jika ada
document.addEventListener('DOMContentLoaded', initTableSearch);

// ============================================
// CONSOLE LOG INFO
// ============================================

// Log info aplikasi ke console
console.log('%c Aplikasi Manajemen Produk ', 'background: #007bff; color: white; padding: 5px 10px; border-radius: 5px;');
console.log('Version: 1.0.0');
console.log('Developer: Junior Web Developer');
console.log('Framework: PHP Native + Bootstrap 5');
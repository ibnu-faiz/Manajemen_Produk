# 📦 Aplikasi Manajemen Produk

Aplikasi web sederhana berbasis PHP Native untuk mengelola data produk dengan fitur CRUD lengkap (Create, Read, Update, Delete).

## 🎯 Fitur Utama

- ✅ Menampilkan daftar produk dalam tabel
- ✅ Tambah produk baru
- ✅ Edit/Update data produk
- ✅ Hapus produk dengan konfirmasi
- ✅ Validasi input form
- ✅ Notifikasi flash message
- ✅ Desain responsif dengan Bootstrap 5
- ✅ Struktur kode yang rapi dan terorganisir (MVC Pattern)

## 📁 Struktur Folder Project

```
manajemen_produk/
│
├── assets/                 # File static (CSS, JS, Images)
│   ├── css/
│   │   └── style.css      # Custom CSS styling
│   ├── js/
│   │   └── script.js      # Custom JavaScript
│   └── img/               # Folder untuk gambar/logo
│
├── config/                # Konfigurasi aplikasi
│   └── database.php       # Koneksi database
│
├── models/                # Model untuk database operations
│   └── Product.php        # Model untuk tabel produk
│
├── controllers/           # Controller untuk logika bisnis
│   └── ProductController.php
│
├── views/                 # Tampilan/UI aplikasi
│   ├── templates/         # Template reusable
│   │   ├── header.php    # Header template
│   │   └── footer.php    # Footer template
│   ├── products/          # View untuk produk
│   │   ├── index.php     # Halaman daftar produk
│   │   ├── create.php    # Form tambah produk
│   │   └── edit.php      # Form edit produk
│
├── functions.php          # Fungsi helper umum
├── index.php             # Entry point aplikasi (Router)
└── README.md             # Dokumentasi project
```

## 🔧 Teknologi yang Digunakan

- **Backend:** PHP Native 7.4+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **CSS Framework:** Bootstrap 5.3.0
- **Icons:** Bootstrap Icons
- **Alert Library:** SweetAlert2
- **Server:** Apache (XAMPP)

## 📋 Persyaratan Sistem

- PHP versi 7.4 atau lebih tinggi
- MySQL/MariaDB
- Web Server (Apache)
- XAMPP (recommended) atau server lokal lainnya
- Browser modern (Chrome, Firefox, Edge)

## 🚀 Cara Instalasi

### 1. Persiapan Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru bernama `db_produk`
3. Jalankan query SQL berikut:

```sql
CREATE DATABASE db_produk;

USE db_produk;

CREATE TABLE produk (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT(11) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert data sample (opsional)
INSERT INTO produk (nama_produk, harga, stok) VALUES
('Laptop ASUS', 8500000, 15),
('Mouse Logitech', 150000, 50),
('Keyboard Mechanical', 750000, 30);
```

### 2. Setup Project

1. Download/Clone project ini
2. Ekstrak file ke folder `htdocs` (jika menggunakan XAMPP)
   - Path: `C:\xampp\htdocs\manajemen_produk\`
3. Pastikan struktur folder sesuai dengan struktur di atas

### 3. Konfigurasi Database

Edit file `config/database.php` jika diperlukan:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosongkan jika tanpa password
define('DB_NAME', 'db_produk');
```

### 4. Jalankan Aplikasi

1. Start Apache dan MySQL di XAMPP Control Panel
2. Buka browser dan akses:
   ```
   http://localhost/manajemen_produk/
   ```

## 📖 Penjelasan Fungsi Setiap Direktori

### 📂 assets/
Menyimpan semua file static seperti CSS, JavaScript, dan gambar. File-file di sini digunakan untuk styling dan interaktivitas aplikasi.

**Fungsi:**
- `css/style.css` - Custom styling untuk mempercantik tampilan
- `js/script.js` - Interaktivitas dan validasi client-side
- `img/` - Menyimpan logo dan gambar lainnya

### 📂 config/
Berisi file konfigurasi aplikasi, terutama koneksi database.

**Fungsi:**
- `database.php` - Mengelola koneksi ke database MySQL

### 📂 models/
Berisi class Model yang berinteraksi langsung dengan database. Mengikuti prinsip MVC (Model-View-Controller).

**Fungsi:**
- `Product.php` - Model untuk operasi CRUD pada tabel produk
  - `getAllProducts()` - Mengambil semua data produk
  - `getProductById()` - Mengambil produk berdasarkan ID
  - `createProduct()` - Menambah produk baru
  - `updateProduct()` - Mengupdate data produk
  - `deleteProduct()` - Menghapus produk

### 📂 controllers/
Berisi class Controller yang menangani logika bisnis dan alur aplikasi.

**Fungsi:**
- `ProductController.php` - Menghubungkan Model dan View
  - `index()` - Menampilkan daftar produk
  - `create()` - Menampilkan form tambah
  - `store()` - Memproses penambahan produk
  - `edit()` - Menampilkan form edit
  - `update()` - Memproses update produk
  - `delete()` - Memproses penghapusan produk

### 📂 views/
Berisi file tampilan (UI) aplikasi yang ditampilkan ke user.

**Fungsi:**
- `templates/` - Template yang digunakan berulang
  - `header.php` - Header, navbar, dan CDN
  - `footer.php` - Footer dan script JavaScript
- `products/` - Halaman untuk manajemen produk
  - `index.php` - Daftar produk dalam tabel
  - `create.php` - Form tambah produk
  - `edit.php` - Form edit produk

### 📄 functions.php
File berisi fungsi-fungsi helper yang digunakan di seluruh aplikasi.

**Fungsi utama:**
- `redirect()` - Redirect ke halaman lain
- `e()` - Escape HTML (mencegah XSS)
- `setFlashMessage()` - Set pesan notifikasi
- `getFlashMessage()` - Ambil pesan notifikasi
- `formatRupiah()` - Format angka ke rupiah
- `formatTanggal()` - Format tanggal Indonesia

### 📄 index.php
File utama yang berfungsi sebagai router aplikasi.

**Fungsi:**
- Entry point aplikasi
- Mengarahkan request ke controller yang sesuai
- Mengelola routing berdasarkan parameter URL

## 🧪 Testing Aplikasi

### Test Case 1: Tambah Produk

1. Klik tombol "Tambah Produk Baru"
2. Isi form dengan data:
   - Nama Produk: "Monitor LG 24 inch"
   - Harga: 2500000
   - Stok: 20
3. Klik "Simpan Produk"
4. **Expected Result:** Produk berhasil ditambahkan dan muncul di daftar

### Test Case 2: Edit Produk

1. Klik tombol edit (icon pensil) pada salah satu produk
2. Ubah data produk (misalnya ubah stok menjadi 25)
3. Klik "Update Produk"
4. **Expected Result:** Data produk berhasil diupdate

### Test Case 3: Hapus Produk

1. Klik tombol hapus (icon trash) pada salah satu produk
2. Konfirmasi penghapusan pada dialog SweetAlert
3. **Expected Result:** Produk berhasil dihapus dari database

### Test Case 4: Validasi Form

1. Coba submit form kosong
2. **Expected Result:** Muncul pesan validasi "field harus diisi"
3. Coba input harga dengan huruf
4. **Expected Result:** Validasi menolak input non-angka

## 🎨 Prinsip Clean Code yang Diterapkan

### ✅ Naming Convention
- **Variabel:** camelCase (`$namaProduk`, `$hargaProduk`)
- **Fungsi:** camelCase (`getAllProducts()`, `createProduct()`)
- **Class:** PascalCase (`Product`, `ProductController`)
- **Konstanta:** UPPER_CASE (`DB_HOST`, `DB_NAME`)

### ✅ Single Responsibility Principle
- Setiap fungsi hanya memiliki satu tanggung jawab
- Model hanya handle database operations
- Controller hanya handle logika bisnis
- View hanya handle tampilan

### ✅ Don't Repeat Yourself (DRY)
- Fungsi yang sering digunakan dipisah ke `functions.php`
- Template header dan footer dipisah untuk reusability
- Koneksi database menggunakan fungsi terpusat

### ✅ Readable Code
- Setiap file memiliki komentar header
- Setiap fungsi memiliki dokumentasi PHPDoc
- Indentasi dan spacing yang konsisten
- Nama variabel dan fungsi yang deskriptif

### ✅ Security
- Sanitasi input menggunakan `mysqli_real_escape_string()`
- Escape output menggunakan `htmlspecialchars()`
- Validasi input di client dan server side

## 📊 Analisis Code Review

### Kerapian Struktur Project ✅
- Struktur folder terorganisir dengan baik (MVC pattern)
- Pemisahan concern yang jelas antara Model, View, dan Controller
- File static (CSS, JS) dipisah ke folder `assets/`

### Konsistensi Penulisan Kode ✅
- Naming convention konsisten di seluruh project
- Indentasi menggunakan 4 spasi
- Bracket style konsisten (K&R style)
- Komentar ditulis dengan jelas dan informatif

### Efisiensi Logika Program ✅
- Tidak ada query database di view
- Fungsi reusable dikelompokkan di satu file
- Penggunaan prepared statement untuk keamanan (bisa ditingkatkan)
- Error handling yang baik

### Penerapan Clean Code ✅
- Single Responsibility: setiap class/fungsi punya 1 tugas
- DRY: tidak ada duplikasi kode
- KISS: kode sederhana dan mudah dipahami
- Separation of Concerns: logic, view, data access terpisah

## 🔍 Debugging & Troubleshooting

### Error: "Connection failed"
**Solusi:**
- Pastikan MySQL running di XAMPP
- Cek konfigurasi di `config/database.php`
- Pastikan database `db_produk` sudah dibuat

### Error: "Table doesn't exist"
**Solusi:**
- Jalankan ulang query SQL untuk create table
- Pastikan nama database dan table sudah benar

### Error: "Cannot modify header information"
**Solusi:**
- Pastikan tidak ada output sebelum `header()` dipanggil
- Cek tidak ada spasi atau karakter sebelum tag `<?php`

### Styling tidak muncul
**Solusi:**
- Pastikan path ke file CSS benar
- Clear cache browser (Ctrl+F5)
- Cek apakah file `style.css` ada di `assets/css/`

## 📝 Perbaikan yang Dilakukan

### Sebelum Review:
- Query SQL langsung di view
- Tidak ada validasi input
- Kode duplikat di beberapa tempat
- Tidak ada flash message

### Setelah Review:
- ✅ Semua query dipindah ke Model
- ✅ Validasi input di Controller dan client-side
- ✅ Fungsi helper untuk menghindari duplikasi
- ✅ Implementasi flash message untuk feedback
- ✅ Security enhancement (sanitasi input/output)

## 👨‍💻 Pengembangan Selanjutnya

- [ ] Implementasi authentication & authorization
- [ ] Export data ke Excel/PDF
- [ ] Upload gambar produk
- [ ] Kategori produk
- [ ] Pagination untuk data banyak
- [ ] Advanced search & filter
- [ ] Dashboard dengan statistik
- [ ] Riwayat perubahan data (audit trail)

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi developer atau buat issue di repository.

---

**Dibuat dengan ❤️ untuk Uji Kompetensi Junior Web Developer**

**Sesuai SKKNI 282/2016**

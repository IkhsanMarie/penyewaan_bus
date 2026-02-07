# � Sistem Penyewaan Bus

Aplikasi web untuk mengelola bisnis penyewaan bus dengan fitur lengkap dan mudah digunakan.

## 📋 Fitur Utama

### 1. **Manajemen Data Bus (CRUD)**
   - ✅ Data Bus: Tambah, Edit, Hapus, dan Lihat daftar bus
   - ✅ Data Pelanggan: Kelola data pelanggan dengan identitas dan kontak

### 2. **Transaksi Penyewaan & Pengembalian**
   - ✅ Buat penyewaan bus baru dengan perhitungan otomatis durasi dan harga
   - ✅ Proses pengembalian bus dengan pencatatan kondisi
   - ✅ Perhitungan denda otomatis untuk keterlambatan

### 3. **Manajemen Denda**
   - ✅ Catat denda keterlambatan (per hari)
   - ✅ Denda kerusakan/penambahan
   - ✅ Lihat riwayat pembayaran denda
   - ✅ Konfirmasi pembayaran denda

### 4. **Manajemen Stok Bus**
   - ✅ Update status bus otomatis (tersedia, sedang disewa, maintenance)
   - ✅ Riwayat perubahan stok

### 5. **Laporan Penyewaan**
   - ✅ Laporan riwayat transaksi dengan ringkasan pendapatan
   - ✅ Laporan stok bus
   - ✅ Laporan pelanggan aktif
   - ✅ Fitur cetak laporan

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7.x+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP)

## 📦 Instalasi

### 1. Copy Files ke XAMPP
```
Copy folder sewa_bus ke: C:\xampp\htdocs\
```

### 2. Import Database
```
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru atau gunakan yang ada
3. Import file: config/database.sql
```

### 3. Konfigurasi Koneksi
Edit file `config/koneksi.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sewa_kendaraan');
```

### 4. Akses Aplikasi
```
http://localhost/sewa_bus
```

## 👤 Login Default

- **Username**: admin
- **Password**: admin123

## 📂 Struktur Folder

```
sewa_bus/
├── config/
│   ├── koneksi.php          # Konfigurasi database
│   ├── database.sql         # Schema database (Bus only)
│   ├── login.php            # Halaman login
│   └── logout.php           # Proses logout
├── admin/
│   ├── index.php            # Dashboard
│   ├── kendaraan.php        # CRUD Data Bus
│   ├── pelanggan.php        # CRUD Data Pelanggan
│   ├── sewa.php             # Penyewaan Bus
│   ├── pengembalian.php     # Pengembalian Bus
│   ├── denda.php            # Manajemen Denda
│   └── laporan.php          # Laporan Penyewaan
├── includes/
│   └── check_auth.php       # Validasi login
├── assets/
│   └── css/
│       └── style.css        # Styling aplikasi
└── index.php                # Redirect ke login
```

## 📊 Database Schema

### Tabel Utama:
1. **users** - Data admin/user
2. **kendaraan** - Data bus (jenis: Bus)
3. **pelanggan** - Data pelanggan
4. **transaksi_sewa** - Data penyewaan dan pengembalian bus
5. **denda** - Detail denda
6. **stok_kendaraan** - Riwayat perubahan stok bus

## 🚀 Cara Penggunaan

### Tambah Bus
1. Login dengan akun admin
2. Pilih menu "Data Bus"
3. Klik "Tambah Bus"
4. Isi form bus dan klik "Simpan"

### Tambah Pelanggan
1. Pilih menu "Data Pelanggan"
2. Klik "Tambah Pelanggan"
3. Isi data pelanggan lengkap
4. Klik "Simpan"

### Buat Penyewaan Bus
1. Pilih menu "Penyewaan"
2. Pilih pelanggan dan bus
3. Tentukan tanggal sewa dan kembali
4. Klik "Buat Penyewaan"
5. Status bus otomatis berubah ke "Sedang Disewa"

### Proses Pengembalian Bus
1. Pilih menu "Pengembalian"
2. Pilih transaksi dari daftar penyewaan aktif
3. Masukkan tanggal pengembalian
4. Tambahkan denda jika ada kerusakan (opsional)
5. Klik "Proses Pengembalian"
6. Denda otomatis dihitung jika terlambat

### Manajemen Denda
1. Pilih menu "Denda"
2. Lihat daftar denda belum lunas
3. Klik "Lunas" untuk mencatat pembayaran
4. Lihat riwayat denda yang sudah lunas

### Cetak Laporan Penyewaan
1. Pilih menu "Laporan"
2. Lihat semua laporan (transaksi, stok bus, pelanggan)
3. Klik "Cetak Laporan" untuk print

## 🔒 Fitur Keamanan

- ✅ Session-based authentication
- ✅ SQL Injection prevention (mysqli_real_escape_string)
- ✅ Password hashing (MD5)
- ✅ Authorization check di setiap halaman

## 📝 Catatan

- Harga sewa dapat disesuaikan per bus
- Denda keterlambatan: Rp 100.000 per hari
- Semua tanggal menggunakan format: YYYY-MM-DD
- Laporan dapat dicetak langsung dari browser
- Sistem khusus untuk penyewaan bus saja (kapasitas minimal 20 kursi)

## 📞 Support

Untuk pertanyaan atau bug report, silakan hubungi developer.

---
penyewaan bus
**Dibuat dengan ❤️ untuk kemudahan mengelola sewa kendaraan**

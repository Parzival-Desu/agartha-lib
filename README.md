# SISTEM INFORMASI PEMINJAMAN BUKU PERPUSTAKAAN

Website perpustakaan lengkap dengan fitur admin dan user, CRUD buku, sistem peminjaman, approval, dan riwayat.

## 🚀 FITUR UTAMA

### ADMIN:
- ✅ Login Admin
- ✅ Dashboard dengan statistik
- ✅ CRUD Buku (Create, Read, Update, Delete)
- ✅ Approve/Reject Peminjaman
- ✅ Proses Pengembalian Buku
- ✅ Lihat Semua Peminjaman (dengan filter)
- ✅ Manajemen User

### USER:
- ✅ Registrasi & Login User
- ✅ Lihat Katalog Buku
- ✅ Pencarian & Filter Buku
- ✅ Pinjam Buku
- ✅ Lihat Riwayat Peminjaman Sendiri

## 📋 REQUIREMENTS

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web Server (Apache/Nginx) atau XAMPP/WAMP

## 🛠️ CARA INSTALL (LOKAL)

### 1. Setup Database

1. Buka phpMyAdmin
2. Buat database baru dengan nama `db_perpustakaan`
3. Import file `database.sql` ke database tersebut
   - Klik database `db_perpustakaan`
   - Pilih tab "Import"
   - Pilih file `database.sql`
   - Klik "Go"

### 2. Konfigurasi Database

Buka file `db.php` dan sesuaikan konfigurasi:

```php
$host = 'localhost';
$user = 'root';        // Ganti jika berbeda
$pass = '';            // Ganti jika ada password
$db = 'db_perpustakaan';
```

### 3. Copy File Project

Copy semua file ke folder htdocs (XAMPP) atau www (WAMP):
- Windows XAMPP: `C:\xampp\htdocs\perpustakaan`
- Windows WAMP: `C:\wamp64\www\perpustakaan`

### 4. Jalankan

1. Start Apache dan MySQL di XAMPP/WAMP
2. Buka browser dan akses: `http://localhost/perpustakaan`

## 🔐 AKUN DEFAULT

### Admin:
- Username: `admin`
- Password: `password`

### User:
Daftar manual melalui halaman registrasi

## 🌐 CARA HOSTING (ONLINE)

### 1. Buat Domain di DobelHost

1. Kunjungi https://www.dobelhost.com/
2. Cek ketersediaan domain (contoh: perpustakaanku.my.id)
3. Daftar dan beli domain
4. Verifikasi email dan aktifkan 2FA

### 2. Beli Hosting di AnymHost

1. Kunjungi https://anymhost.id/
2. Pilih paket hosting (contoh: Warrior)
3. Pilih "I will use my existing domain"
4. Masukkan domain dari DobelHost
5. Lengkapi registrasi dan bayar

### 3. Upload File ke Hosting

1. Login ke AnymHost
2. Klik "Log in to cPanel"
3. Buka "File Manager"
4. Masuk ke folder `public_html`
5. Upload semua file: `index.php`, `api.php`, `db.php`

### 4. Buat Database di cPanel

1. Di cPanel, klik "Manage My Database"
2. Buat database baru (contoh: `db_perpustakaan`)
3. Buat user database (gunakan Password Generator)
4. **SIMPAN password di tempat aman!**
5. Hubungkan user ke database (pilih "All Privileges")
6. Buka phpMyAdmin
7. Import file `database.sql`

### 5. Update File db.php

Edit file `db.php` di File Manager:

```php
$host = 'localhost';
$user = 'nama_database_user';  // Sesuaikan
$pass = 'password_database';    // Password yang disimpan tadi
$db = 'nama_database';          // Sesuaikan
```

### 6. Update File index.php

Edit file `index.php`, cari baris ini (sekitar line 1080):

```javascript
const apiUrl = 'api.php';
```

Ganti menjadi:

```javascript
const apiUrl = 'https://perpustakaanku.my.id/api.php'; // Sesuaikan domain
```

### 7. Hubungkan Domain dan Hosting

1. Login ke DobelHost
2. Klik "Domain" > "Domain Saya"
3. Klik domain yang ingin dikonfigurasi
4. Scroll ke bawah, klik "Change the nameserver"
5. Centang "Gunakan custom nameserver"
6. Masukkan nameserver dari AnymHost:
   - Nameserver 1: `ns1.anymhost.id`
   - Nameserver 2: `ns2.anymhost.id`
7. Klik "Ubah Nameserver"
8. Tunggu propagasi DNS (1-24 jam)

### 8. Testing

Setelah propagasi selesai, buka domain di browser:
`https://perpustakaanku.my.id`

Test semua fitur:
- Login Admin & User
- Registrasi User
- CRUD Buku
- Pinjam Buku
- Approve/Reject
- Return Buku
- Lihat Riwayat

## 📁 STRUKTUR FILE

```
perpustakaan/
├── index.php      # Halaman utama (UI)
├── api.php        # Backend API endpoints
├── db.php         # Konfigurasi database
└── database.sql   # SQL untuk setup database
```

## 🔧 TROUBLESHOOTING

### Error "Database connection failed"
- Cek konfigurasi di `db.php`
- Pastikan MySQL sudah running
- Pastikan database `db_perpustakaan` sudah dibuat

### Halaman blank/error setelah upload
- Cek error log di cPanel
- Pastikan file `db.php` sudah dikonfigurasi dengan benar
- Pastikan database sudah di-import

### Domain belum bisa diakses
- Tunggu propagasi DNS (bisa sampai 24 jam)
- Cek nameserver sudah benar
- Clear cache browser atau coba browser lain

### Fitur tidak berjalan
- Cek console browser (F12) untuk error JavaScript
- Pastikan `apiUrl` di `index.php` sudah diganti ke domain online
- Cek file `api.php` dapat diakses: `https://domainanda.my.id/api.php`

## 📝 CATATAN PENTING

1. **Password Default Admin**: Ganti password default admin setelah install
2. **Backup Database**: Selalu backup database secara berkala
3. **Update PHP**: Gunakan PHP versi terbaru untuk keamanan
4. **HTTPS**: Gunakan SSL certificate untuk keamanan (gratis di cPanel)

## 👨‍💻 TEKNOLOGI YANG DIGUNAKAN

- **Backend**: PHP Native
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5
- **Icons**: Bootstrap Icons

## 📞 BANTUAN

Jika ada masalah atau pertanyaan, silakan hubungi dosen pengampu atau teman-teman sekelas.

---

**Dibuat untuk**: Ujian Akhir Semester - Pemrograman Web 1
**Universitas**: Universitas Teknologi Bandung
**Tahun**: 2025

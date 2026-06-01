# Sistem Registrasi Event Kampus

# 📋 CRUD Admin - Fitur Ibnu Rahman Mulmuflihun

Folder ini berisi implementasi lengkap **CRUD Admin** (Create, Read, Update, Delete) untuk Sistem Registrasi Event Kampus Dhikara Nirmala.

## ✅ Fitur yang Telah Diimplementasikan

### 1. **Manajemen Admin** (`admin/`)
- ✅ `kelola_admin.php` - Halaman daftar semua admin dengan tombol aksi
- ✅ `tambah_admin.php` - Form tambah admin baru dengan:
	- Validasi username unik
	- Password hashing menggunakan `password_hash()` PHP
	- Validasi password minimal 6 karakter
- ✅ `edit_admin.php` - Form edit data admin dengan:
	- Opsi ganti password atau biarkan kosong
	- Validasi username unik (kecuali admin yang sedang diedit)
- ✅ `hapus_admin.php` - Proses hapus admin dengan konfirmasi JavaScript
- ✅ `dashboard.php` - Dashboard admin dengan link "Kelola Admin"

### 2. **Manajemen Event** (`admin/`)
- ✅ `dashboard.php` - Daftar event dengan tombol Edit & Hapus
- ✅ `tambah_event.php` - Form tambah event dengan upload gambar
- ✅ `edit_event.php` - Form edit event dengan opsi ganti gambar

### 3. **Manajemen Peserta** (`admin/`)
- ✅ `peserta.php` - Daftar peserta dengan tombol Edit & Hapus
- ✅ `tambah_peserta.php` - Form tambah peserta
- ✅ `edit_peserta.php` - Form edit peserta dengan opsi ganti password
- ✅ `hapus_peserta.php` - Proses hapus peserta

### 4. **Kelola Registrasi & Pembayaran** (`admin/`)
- ✅ `kelola_registrasi.php` - Daftar registrasi peserta
- ✅ `kelola_pembayaran.php` - Validasi dan verifikasi pembayaran

### 5. **Dashboard Peserta** (`peserta/`)
- ✅ `dashboard.php` - Dashboard peserta dengan daftar event yang diikuti
- ✅ `profile.php` - Halaman profil peserta
- ✅ `pembayaran.php` - Form upload bukti pembayaran

### 6. **Fitur Global**
- ✅ `header.php` - Navbar responsive dengan session awareness
- ✅ `footer.php` - Footer dengan Bootstrap JS
- ✅ `login.php` - Login untuk admin & peserta
- ✅ `signup.php` - Registrasi akun peserta baru
- ✅ `logout.php` - Logout dengan destroy session
- ✅ `index.php` - Halaman publik daftar event
- ✅ `detail_event.php` - Detail event & form daftar
- ✅ `koneksi.php` - Koneksi database dengan sanitize

## 🔒 Fitur Keamanan

- ✅ **Password Hashing**: Semua password menggunakan `password_hash()` dan `password_verify()`
- ✅ **Session Protection**: Semua halaman admin dilindungi dengan `$_SESSION['username_admin']`
- ✅ **SQL Injection Prevention**: Menggunakan `mysqli_real_escape_string()` dan sanitize
- ✅ **Konfirmasi Hapus**: Dialog JavaScript `onclick="return confirm()"`

## 📁 Struktur Folder

```
04-pbw-uas-feat-ibnu/
├── admin/
│   ├── dashboard.php (dengan link Kelola Admin ✨)
│   ├── kelola_admin.php (CRUD Admin)
│   ├── tambah_admin.php
│   ├── edit_admin.php
│   ├── hapus_admin.php
│   ├── peserta.php
│   ├── tambah_peserta.php
│   ├── edit_peserta.php
│   ├── hapus_peserta.php
│   ├── kelola_registrasi.php
│   ├── kelola_pembayaran.php
│   ├── tambah_event.php
│   └── edit_event.php
├── peserta/
│   ├── dashboard.php
│   ├── profile.php
│   └── pembayaran.php
├── uploads/
│   ├── events/ (folder untuk gambar event)
│   └── payments/ (folder untuk bukti pembayaran)
├── header.php
├── footer.php
├── koneksi.php
├── login.php
├── signup.php
├── logout.php
├── index.php
├── detail_event.php
└── README.md
```

## 🚀 Cara Menggunakan

### Login Admin
1. Buka halaman login (`login.php`)
2. Gunakan username & password admin (default: admin / admin123)
3. Setelah login, masuk ke Panel Admin

### Kelola Admin (CRUD)
1. Di Dashboard Admin, klik tombol **"Kelola Admin"**
2. Halaman `kelola_admin.php` akan menampilkan daftar semua admin
3. Klik **"+ Tambah Admin Baru"** untuk menambah admin
4. Klik **"Edit"** untuk mengubah data admin
5. Klik **"Hapus"** untuk menghapus admin (dengan konfirmasi)

### Fitur Tambah Admin
- Username harus unik (sistem cek di database)
- Password minimal 6 karakter
- Password akan otomatis di-hash sebelum disimpan
- Konfirmasi password harus sesuai

### Fitur Edit Admin
- Username dapat diubah (cek keunikan)
- Password bisa diubah atau dibiarkan kosong (untuk keep password lama)
- Nama admin selalu bisa diubah

## 📊 Database Schema

Tabel `admin`:
```sql
CREATE TABLE admin (
		id_admin INT AUTO_INCREMENT PRIMARY KEY,
		username VARCHAR(50) NOT NULL UNIQUE,
		password VARCHAR(255) NOT NULL,
		nama_admin VARCHAR(100) NOT NULL
);
```

## 💻 Styling & UI

- **Framework**: Bootstrap 5.3
- **Font**: Poppins (Google Fonts)
- **Color**: Primary Red (#E53935)
- **Responsive**: Mobile-friendly design
- **Border Radius**: Konsisten 8-16px

## 📝 Catatan Penting

- Semua file admin dilindungi dengan session check `if (!isset($_SESSION['username_admin']))`
- Password tidak boleh disimpan dalam plain text
- Gunakan `password_verify()` untuk login, bukan `==`
- Path include selalu dari root: `__DIR__ . '/../koneksi.php'`
- Upload folder harus writable oleh web server

## ✨ Inovasi Ibnu

- **CRUD Admin** yang lengkap dan aman
- Validasi username unik di database
- Password hashing dengan `PASSWORD_DEFAULT`
- UI yang konsisten dengan desain existing
- Session protection di semua halaman admin

---

**Diimplementasikan oleh**: Ibnu Rahman Mulmuflihun  
**Tanggal**: 1 Juni 2026  
**Versi**: v0.12-alpha

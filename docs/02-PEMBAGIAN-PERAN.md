# 👥 Pembagian Peran & Tanggung Jawab — Kelompok 5

**Proyek:** Dhikara Nirmala — Sistem Registrasi Event Kampus  
**Tanggal:** 1 Juni 2026

---

## Ringkasan Pembagian Modul CRUD

| No | Anggota | Modul CRUD | Branch Git | Status |
|----|---|---|---|---|
| 1 | **Ibnu Rahman Mulmuflihun** | CRUD Data Admin | `feat/ibnu` | ❌ Belum ada kode |
| 2 | **Atika Sari Ramadhani** | CRUD Data Peserta | `feat/atika` | ⚠️ Ada tapi butuh perbaikan |
| 3 | **Ratu Bilqis Febriyani** | CRUD Data Event | `feat/ratu` | ✅ Selesai |
| 4 | **Deandra Putra Yuriansyah** | CRUD Data Registrasi | `feat/dean` | ✅ Selesai |
| 5 | **Kira/Novellea** | CRUD Data Pembayaran | `feat/novellea` | ✅ Selesai |

---

## 1. Ibnu Rahman Mulmuflihun — CRUD Admin [Modul: Admin]

### Tanggung Jawab

| Operasi | Deskripsi | Status |
|---|---|---|
| **C**reate | Menambahkan data admin baru | ❌ Belum |
| **R**ead | Melihat daftar admin | ❌ Belum |
| **U**pdate | Mengubah informasi admin | ❌ Belum |
| **D**elete | Menghapus data admin | ❌ Belum |

### File yang Harus Dibuat

| File | Fungsi |
|---|---|
| `admin/kelola_admin.php` | Daftar admin + tabel CRUD |
| `admin/tambah_admin.php` | Form tambah admin baru |
| `admin/edit_admin.php` | Form edit data admin |
| `admin/hapus_admin.php` | Proses hapus admin |

### Spesifikasi Teknis

- **Tabel DB:** `admin` (id_admin, username, password, nama_admin)
- **Password:** Harus menggunakan `password_hash()` saat simpan, `password_verify()` saat login
- **Proteksi:** Hanya admin yang sudah login bisa mengakses
- **Koneksi:** Gunakan variabel `$conn` (dari `koneksi.php`), **BUKAN** `$koneksi`

### Catatan

> ⚠️ Branch `feat/ibnu` masih di commit awal (`initial commit`). Belum ada kode CRUD admin sama sekali.

---

## 2. Atika Sari Ramadhani — CRUD Peserta [Modul: Peserta]

### Tanggung Jawab

| Operasi | Deskripsi | File | Status |
|---|---|---|---|
| **C**reate | Input data peserta baru | `admin/tambah_peserta.php` | ⚠️ Ada, perlu perbaikan |
| **R**ead | Menampilkan data peserta | `admin/peserta.php` | ⚠️ Ada, perlu perbaikan |
| **U**pdate | Memperbarui profil peserta | `admin/edit_peserta.php` | ⚠️ Ada, perlu perbaikan |
| **D**elete | Menghapus akun peserta | `admin/hapus_peserta.php` | ⚠️ Ada, perlu perbaikan |

### File yang Ada (Dari Branch `feat/atika`)

| File | Masalah |
|---|---|
| `admin/peserta.php` | Menggunakan `$koneksi` bukan `$conn`, kolom `id` bukan `id_peserta` |
| `admin/tambah_peserta.php` | Menggunakan `$koneksi` bukan `$conn`, tidak ada kolom `jurusan`, `password` |
| `admin/edit_peserta.php` | Menggunakan `$koneksi` bukan `$conn`, tidak ada kolom `jurusan` |
| `admin/hapus_peserta.php` | Menggunakan `$koneksi` bukan `$conn`, kolom `id` bukan `id_peserta` |
| `peserta/profile.php` | Menggunakan `$koneksi` dan `$_SESSION['id']` bukan `$_SESSION['id_peserta']` |

### Perbaikan yang Diperlukan

1. **Ganti `$koneksi` → `$conn`** di semua file
2. **Ganti `id` → `id_peserta`** sesuai skema DB
3. **Tambahkan kolom `jurusan` dan `password`** di form tambah/edit peserta
4. **Tambahkan styling Bootstrap/Poppins** agar konsisten dengan file lain
5. **Tambahkan proteksi session admin** di setiap halaman
6. **Profile peserta:** Ganti `$_SESSION['id']` → `$_SESSION['id_peserta']`

---

## 3. Ratu Bilqis Febriyani — CRUD Event [Modul: Event & UI/Auth Global]

### Tanggung Jawab

| Operasi | Deskripsi | File | Status |
|---|---|---|---|
| **C**reate | Membuat event baru + upload gambar | `admin/tambah_event.php` | ✅ Selesai |
| **R**ead | Menampilkan daftar event | `admin/dashboard.php` | ✅ Selesai |
| **U**pdate | Mengedit detail event | `admin/edit_event.php` | ✅ Selesai |
| **D**elete | Menghapus event | `admin/dashboard.php` (inline) | ✅ Selesai |

### File yang Sudah Jadi

| File | Fitur |
|---|---|
| `admin/dashboard.php` | Panel admin utama, tabel event, tombol edit/hapus, styling lengkap |
| `admin/tambah_event.php` | Form: nama, tanggal, waktu, lokasi, kuota, jenis, harga, deskripsi, upload gambar |
| `admin/edit_event.php` | Form edit dengan data pre-filled, upload gambar pengganti |
| `index.php` | Tampilan event publik dengan card view |
| `detail_event.php` | Detail event + tombol daftar + cek kuota |

### Kontribusi Tambahan

- Header & Footer global (`header.php`, `footer.php`)
- Desain UI/UX keseluruhan sistem (warna, typography, layout)
- Login page styling
- Signup page
- Skema database final (versi 25 & 30 Mei)
- Use Case Diagram, Activity Diagram, ERD (dbdiagram.io)

---

## 4. Deandra Putra Yuriansyah (Dean) — CRUD Registrasi [Modul: Registrasi]

### Tanggung Jawab

| Operasi | Deskripsi | File | Status |
|---|---|---|---|
| **C**reate | Menambahkan data registrasi event | `detail_event.php` (form daftar) | ✅ Selesai |
| **R**ead | Melihat riwayat registrasi | `admin/kelola_registrasi.php` + `peserta/dashboard-peserta.php` | ✅ Selesai |
| **U**pdate | Mengubah status registrasi (Approve/Reject) | `admin/kelola_registrasi.php` | ✅ Selesai |
| **D**elete | Menghapus data registrasi | `admin/kelola_registrasi.php` + `peserta/dashboard-peserta.php` | ✅ Selesai |

### File yang Sudah Jadi

| File | Fitur |
|---|---|
| `detail_event.php` | Peserta menekan tombol "Daftar Event" → INSERT ke tabel `pendaftaran` |
| `admin/kelola_registrasi.php` | Admin: Setujui, Tolak, Hapus pendaftaran (JOIN 3 tabel) |
| `peserta/dashboard-peserta.php` | Peserta: Lihat riwayat event + batalkan pendaftaran |

### Catatan Penting

> ⚠️ Kode menggunakan tabel `pendaftaran` dengan kolom `id`, `tgl_daftar`, `status`. Ini **berbeda** dari skema DB resmi yang menggunakan tabel `registrasi` dengan kolom `id_registrasi`, `tanggal_daftar`, `status_registrasi`. **Harus disinkronkan.**

---

## 5. Kira/Novellea — CRUD Pembayaran [Modul: Pembayaran & Tiket]

### Tanggung Jawab

| Operasi | Deskripsi | Status |
|---|---|---|
| **C**reate | Menambahkan data pembayaran | ✅ Selesai |
| **R**ead | Menampilkan data pembayaran peserta | ✅ Selesai |
| **U**pdate | Memvalidasi status pembayaran | ✅ Selesai |
| **D**elete | Menghapus data pembayaran | ✅ Selesai |

### File yang Sudah Jadi

| File | Fungsi |
|---|---|
| `peserta/pembayaran.php` | Halaman pembayaran peserta (upload bukti, lihat status) |
| `admin/kelola_pembayaran.php` | Admin: lihat, validasi, hapus data pembayaran |

### Spesifikasi Teknis

- **Tabel DB:** `pembayaran` (id_pembayaran, id_registrasi, jumlah_bayar, bukti_pembayaran, tanggal_bayar, status_pembayaran)
- **Status:** `Pending`, `Lunas`, `Ditolak`
- **Upload:** Bukti pembayaran (gambar) ke folder `uploads/`
- **Mekanisme:** Manual upload bukti pembayaran
- **Halaman pembayaran ditolak** harus didesain (catatan dosen)

### Modul Terkait: Tiket Masuk

- **Tabel DB:** `tiket_masuk` (id_tiket, id_registrasi, kode_tiket, status_tiket)
- Auto-generate kode tiket setelah pembayaran `Lunas`
- Fitur download/cetak tiket PDF

---

## Tanggung Jawab Bersama / Shared [Modul: Shared & Infrastruktur]

| Tugas | Penanggung Jawab |
|---|---|
| Skema Database Final | Ratu (lead), diskusi bersama |
| Login System | Ratu (implementasi awal), Kira/Novellea (perbaikan) |
| Git Repository Management | Kira/Novellea (repo owner) |
| Dokumentasi & Master Docs | Bersama |
| Testing & Debugging | Bersama |
| Deploy ke Public | Bersama |
| Wawancara Klien | Atika, Ratu, Dean, Ibnu |
| Use Case & Activity Diagram | Ratu (lead) |
| Presentasi Slide | Bersama |

---

## Peta File per Anggota

```
Ibnu (CRUD Admin):
├── admin/kelola_admin.php     [BELUM ADA]
├── admin/tambah_admin.php     [BELUM ADA]
├── admin/edit_admin.php       [BELUM ADA]
└── admin/hapus_admin.php      [BELUM ADA]

Atika (CRUD Peserta):
├── admin/peserta.php          [ADA - PERLU PERBAIKAN]
├── admin/tambah_peserta.php   [ADA - PERLU PERBAIKAN]
├── admin/edit_peserta.php     [ADA - PERLU PERBAIKAN]
├── admin/hapus_peserta.php    [ADA - PERLU PERBAIKAN]
└── peserta/profile.php        [ADA - PERLU PERBAIKAN]

Ratu (CRUD Event):
├── admin/dashboard.php        [SELESAI ✅]
├── admin/tambah_event.php     [SELESAI ✅]
├── admin/edit_event.php       [SELESAI ✅]
├── index.php                  [SELESAI ✅]
├── detail_event.php           [SELESAI ✅]
├── header.php                 [SELESAI ✅]
├── footer.php                 [SELESAI ✅]
├── login.php                  [SELESAI ✅]
└── signup.php                 [SELESAI ✅]

Dean (CRUD Registrasi):
├── admin/kelola_registrasi.php      [SELESAI ✅]
└── peserta/dashboard-peserta.php    [SELESAI ✅]

Kira/Novellea (CRUD Pembayaran):
├── peserta/pembayaran.php           [SELESAI ✅]
├── peserta/cetak_tiket.php          [SELESAI ✅]
├── admin/kelola_pembayaran.php      [SELESAI ✅]
├── koneksi.php                      [SELESAI ✅]
├── logout.php                       [SELESAI ✅]
└── peserta/dashboard.php            [SELESAI ✅]
```

---

*Dokumen ini disusun berdasarkan kode sumber aktual, referensi pembagian tugas, dan git history per 1 Juni 2026.*

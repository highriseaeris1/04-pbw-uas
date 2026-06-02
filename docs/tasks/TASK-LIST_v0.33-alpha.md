# ✅ Task List per Anggota — Kelompok 5

**Proyek:** Dhikara Nirmala — Sistem Registrasi Event Kampus  
**Deadline UAS:** Deploy ke public

---

### 📌 Versioning

| Versi | Tanggal | Perubahan |
|---|---|---|
| **v0.1-alpha** | **2026-06-01** | Rilis awal — task list lengkap berdasarkan analisis kode & referensi (sebelumnya v1.0) |
| **v0.2-alpha** | **2026-06-01** | Kira/Novellea: Menghapus integrasi Midtrans (diganti manual upload) dan notifikasi email (sebelumnya v1.1) |
| **v0.3-alpha** | **2026-06-01** | Kira/Novellea: Perbaikan logika UML & Sinkronisasi alur validasi manual antara Registrasi dan Pembayaran |
| **v0.4-alpha** | **2026-06-01** | Kira/Novellea: Manajemen folder uploads (pemisahan events dan payments) |
| **v0.5-alpha** | **2026-06-01** | Kira/Novellea: Update Task List berdasarkan hasil recheck inkonsistensi kode vs dokumen |
| **v0.6-alpha** | **2026-06-01** | Kira/Novellea: Penyederhanaan layout dan pengelompokan (grouping) pada Use Case Diagram agar lebih mudah dibaca |
| **v0.7-alpha** | **2026-06-01** | Kira/Novellea: Penyelesaian inkonsistensi nama tabel, kolom, `$conn`, base_url, dan login bypass |
| **v0.8-alpha** | **2026-06-01** | Kira/Novellea: Implementasi CRUD Pembayaran, upload bukti bayar, auto-generate tiket, manajemen folder media |
| **v0.9-alpha** | **2026-06-01** | Kira/Novellea: Update seed database untuk user default dan perbaikan hash password |
| **v0.10-alpha**| **2026-06-01** | Kira/Novellea: Sinkronisasi akhir penandaan modul di dokumen dan perbaikan status task list |
| **v0.11-alpha**| **2026-06-01** | Kira/Novellea: Implementasi cetak tiket PDF dan pemisahan FPDF ke `libs/` |
| **v0.12-alpha**| **2026-06-01** | Kira/Novellea: Pemindahan FPDF ke `libs/pdf/` dan pembaruan dokumen referensi |
| **v0.13-alpha**| **2026-06-01** | Dean: Perbaikan fitur registrasi (dashboard, index, kelola registrasi, header) |
| **v0.14-alpha**| **2026-06-01** | Atika: Implementasi CRUD Peserta (profil, edit profil, dashboard, kelola peserta admin) |
| **v0.15-alpha**| **2026-06-01** | Kira/Novellea: Resolusi konflik penggabungan branch atika dan perbaikan navbar dinamis |
| **v0.16-alpha**| **2026-06-01** | Kira/Novellea: Implementasi Export Laporan PDF/Excel dan otomatisasi tiket event |
| **v0.17-alpha**| **2026-06-01** | Bersama: Bugfix halaman login yang ter-overwrite, penghapusan bypass 123456, dan perbaikan struktur session |
| **v0.18-alpha**| **2026-06-01** | Kira/Novellea: Pemulihan akses menu navigasi admin ke CRUD Peserta pada dashboard |
| **v0.20-alpha**| **2026-06-01** | Kira/Novellea: Pemusatan desain Admin Navbar tanpa membuat file baru, cukup modifikasi header.php secara dinamis |
| **v0.21-alpha**| **2026-06-01** | Kira/Novellea: Penyeragaman *style* UI tabel admin (premium layout) secara global melalui header.php |
| **v0.22-alpha**| **2026-06-01** | Bersama: Merge fitur CRUD Admin oleh Ibnu ke struktur v0.21 dengan resolusi anomali *history* |
| **v0.23-alpha**| **2026-06-01** | Bersama: Bugfix *undefined function sanitize* pada CRUD Admin (edit & tambah admin) |
| **v0.24-alpha**| **2026-06-01** | Kira/Novellea: Restrukturisasi UI navigasi Admin (menghapus Admin Navbar dari header dan memindahkannya menjadi *inline buttons* di tiap modul) |
| **v0.25-alpha**| **2026-06-01** | Kira/Novellea: Refactoring UI form (*tambah/edit*) untuk seluruh entitas agar seragam dengan desain `.form-card` pada *Kelola Admin*, penyelarasan ukuran/warna tombol aksi, dan perbaikan margin kontainer halaman Admin. |
| **v0.26-alpha**| **2026-06-01** | Kira/Novellea: Bugfix inkonsistensi warna dan dimensi (padding `py-2.5` diubah ke `py-2`) pada seluruh tombol aksi utama (Tambah & Export) agar mengacu penuh pada warna branding merah (`#E53935`). |
| **v0.27-alpha**| **2026-06-01** | Kira/Novellea: Standarisasi ukuran dan layout komponen tabel Admin (Kelola Registrasi & Pembayaran) agar dimensinya setara dengan Kelola Event, dan injeksi *footer* global ke seluruh halaman Admin. |
| **v0.28-alpha**| **2026-06-01** | Kira/Novellea: Pengembalian koneksi.php ke semula, perbaikan konfigurasi .htaccess agar aman dan kompatibel (mengamankan folder docs & memblokir eksekusi skrip di uploads), serta pemecahan masalah upload di deployment publik dengan pembuatan folder dinamis. |
| **v0.29-alpha**| **2026-06-01** | Kira/Novellea: Bugfix path absolut untuk direktori upload menggunakan `__DIR__` pada proses `move_uploaded_file` serta penambahan deteksi kode error pada variabel `$_FILES` untuk mencegah kegagalan unggah (upload) di lingkungan produksi. |
| **v0.30-alpha**| **2026-06-01** | Kira/Novellea: Pembersihan karakter khusus (sanitasi nama file) untuk menghindari malfungsi penyimpanan di server OS, serta menambahkan proteksi pengecekan hak tulis (is_writable) direktori unggah dengan notifikasi GUI interaktif perintah terminal jika terjadi kegagalan. |
| **v0.31-alpha**| **2026-06-02** | Kira/Novellea: Penyatuan dashboard ganda peserta (menghapus dashboard.php dan menyatukannya ke dashboard-peserta.php) agar terdapat satu tempat terpadu untuk kirim bukti pembayaran, cek status, dan cetak tiket. |
| **v0.32-alpha**| **2026-06-02** | Kira/Novellea: Perbaikan konfigurasi .htaccess uploads agar kompatibel dengan server Apache 2.4, serta perbaikan path gambar banner di edit_event.php agar merujuk uploads/events/. |
| **v0.33-alpha**| **2026-06-02** | Kira/Novellea: Restrukturisasi target chmod, realpath, dan pesan kesalahan perizinan folder uploads ke subfolder tujuan dinamis masing-masing (uploads/events dan uploads/payments). |

---

## Legend

- `[ ]` Belum dikerjakan
- `[/]` Sedang dikerjakan / ada tapi perlu perbaikan
- `[x]` Selesai

---

## Status Implementasi Keseluruhan

### ✅ Sudah Diimplementasikan

| Fitur | File | Status |
|---|---|---|
| Koneksi DB + Sanitize | `koneksi.php` | ✅ Berfungsi |
| Login Admin & Peserta | `login.php` | ✅ Berfungsi |
| Signup Peserta | `signup.php` | ✅ Berfungsi |
| Logout | `logout.php` | ✅ Berfungsi |
| Header Navbar (session-aware) | `header.php` | ✅ Berfungsi |
| Daftar Event Publik | `index.php` | ✅ Berfungsi |
| Detail Event + Daftar | `detail_event.php` | ✅ Berfungsi |
| Admin Dashboard (CRUD Event) | `admin/dashboard.php` | ✅ Berfungsi |
| Tambah Event + Upload Gambar | `admin/tambah_event.php` | ✅ Berfungsi |
| Edit Event | `admin/edit_event.php` | ✅ Berfungsi |
| Hapus Event | `admin/dashboard.php` (inline) | ✅ Berfungsi |
| CRUD Peserta (Admin) | `admin/peserta.php` + terkait | ✅ Berfungsi |
| Kelola Registrasi | `admin/kelola_registrasi.php` | ✅ Berfungsi |
| Dashboard Peserta | `peserta/dashboard-peserta.php` (Dua dashboard disatukan) | ✅ Berfungsi |
| Profil Peserta | `peserta/profile.php` | ✅ Berfungsi |
| CRUD Pembayaran | `peserta/pembayaran.php`, `admin/kelola_pembayaran.php` | ✅ Berfungsi |
| Halaman Pembayaran Ditolak | `peserta/pembayaran.php` | ✅ Berfungsi |
| Tiket Masuk (generate) | `peserta/dashboard-peserta.php`, `admin/kelola_pembayaran.php` | ✅ Berfungsi |
| CRUD Admin | `admin/kelola_admin.php`, dll | ✅ Berfungsi |

| Filter & Pencarian Event | 🟢 RENDAH |
| Dashboard Rekapitulasi Admin | 🟡 SEDANG |
| Deploy ke Public | 🔴 TINGGI |

### ⚠️ Masalah Teknis yang Ditemukan

1. ~~**Inkonsistensi variabel koneksi:** `peserta.php`, `edit_peserta.php`, `tambah_peserta.php`, `hapus_peserta.php`, dan `profile.php` menggunakan `$koneksi` sedangkan file lain menggunakan `$conn`.~~ (Resolved)
2. ~~**Inkonsistensi nama tabel:** `detail_event.php` dan `kelola_registrasi.php` menggunakan tabel `pendaftaran` sedangkan skema DB resmi menggunakan `registrasi`.~~ (Resolved)
3. ~~**Inkonsistensi nama kolom:** `peserta.php` menggunakan `id` sedangkan skema DB menggunakan `id_peserta`. Juga menggunakan `nama_peserta` vs `nama`.~~ (Resolved)
4. ~~**Hardcoded password bypass:** `login.php` mengizinkan password `'123456'` sebagai bypass — **harus dihapus sebelum deploy**.~~ (Resolved)
5. **SQL Injection vulnerability:** Beberapa file tidak menggunakan prepared statements.
6. ~~**Base URL hardcoded:** `header.php` menggunakan `$base_url = "http://localhost/PBW_PHP/db_event_kampus/"`.~~ (Resolved)

---

## 1. Ibnu Rahman Mulmuflihun — CRUD Admin [Modul: Admin]

### Kode (Backend + Frontend)

- `[x]` Buat file `admin/kelola_admin.php` — Halaman daftar admin (tabel + tombol aksi)
- `[x]` Buat file `admin/tambah_admin.php` — Form: username, password, nama_admin
  - `[x]` Gunakan `password_hash()` untuk enkripsi password
  - `[x]` Validasi username unik
- `[x]` Buat file `admin/edit_admin.php` — Form edit (pre-filled data lama)
  - `[x]` Opsi: bisa ganti password atau biarkan kosong
- `[x]` Buat file `admin/hapus_admin.php` — Proses hapus + konfirmasi JS
- `[x]` Semua file harus pakai `$conn` (bukan `$koneksi`)
- `[x]` Semua file harus punya proteksi `$_SESSION['username_admin']`
- `[x]` Styling konsisten dengan Bootstrap 5.3 + Poppins font

### Navigasi & Integrasi

- `[x]` Tambahkan link "Kelola Admin" di navbar admin (`admin/dashboard.php`)
- `[x]` Pastikan semua include pakai `__DIR__ . '/../koneksi.php'`

### Testing

- `[x]` Test Create: Tambah admin baru, pastikan password ter-hash
- `[x]` Test Read: Daftar admin tampil dengan benar
- `[x]` Test Update: Edit admin, pastikan data berubah
- `[x]` Test Delete: Hapus admin, pastikan terhapus dari DB
- `[x]` Test Login: Admin baru bisa login dengan password yang benar

---

## 2. Atika Sari Ramadhani — CRUD Peserta [Modul: Peserta]

### Perbaikan Kode yang Sudah Ada

- `[/]` Fix `admin/peserta.php`:
  - `[x]` Ganti `$koneksi` → `$conn`
  - `[x]` Ganti kolom `$d['id']` → `$d['id_peserta']`
  - `[x]` Tambah kolom `jurusan` di tabel tampilan
  - `[x]` Tambahkan proteksi session admin
  - `[x]` Tambahkan styling Bootstrap + Poppins
  - `[x]` Tambahkan link navigasi ke dashboard admin

- `[x]` Fix `admin/tambah_peserta.php`:
  - `[x]` Ganti `$koneksi` → `$conn`
  - `[x]` Tambah field `jurusan` dan `password`
  - `[x]` Gunakan `password_hash()` untuk password
  - `[x]` Tambahkan styling & proteksi session

- `[x]` Fix `admin/edit_peserta.php`:
  - `[x]` Ganti `$koneksi` → `$conn`
  - `[x]` Ganti `id` → `id_peserta` di WHERE clause
  - `[x]` Tambah field `jurusan`
  - `[x]` Tambahkan opsi ganti password
  - `[x]` Tambahkan styling & proteksi session

- `[x]` Fix `admin/hapus_peserta.php`:
  - `[x]` Ganti `$koneksi` → `$conn`
  - `[x]` Ganti `id` → `id_peserta`
  - `[x]` Tambahkan proteksi session
  - `[x]` Tambahkan konfirmasi JavaScript sebelum hapus

- `[x]` Fix `peserta/profile.php`:
  - `[x]` Ganti `$koneksi` → `$conn`
  - `[x]` Ganti `$_SESSION['id']` → `$_SESSION['id_peserta']`
  - `[x]` Ganti kolom sesuai skema DB (`nama`, `npm`, `jurusan`, `email`, `no_hp`)
  - `[x]` Tambahkan styling Bootstrap + Poppins
  - `[x]` Tambahkan fitur edit profil (FR-P11)

### Fitur Tambahan

- `[x]` Buat fitur update profil peserta (form + proses update)
- `[x]` Validasi email/NPM unik saat tambah/edit

### Testing

- `[x]` Test CRUD peserta dari panel admin
- `[x]` Test profil peserta bisa dilihat setelah login
- `[x]` Test edit profil peserta dari sisi peserta

---

## 3. Ratu Bilqis Febriyani — CRUD Event [Modul: Event & UI/Auth Global]

### Kode (Sudah Selesai ✅)

- `[x]` `admin/dashboard.php` — Panel admin dengan tabel event
- `[x]` `admin/tambah_event.php` — Form tambah event + upload gambar
- `[x]` `admin/edit_event.php` — Form edit event + ganti gambar
- `[x]` Hapus event via GET parameter di dashboard
- `[x]` `index.php` — Tampilan publik event (card view)
- `[x]` `detail_event.php` — Detail event + daftar + cek kuota
- `[x]` `header.php` — Navbar session-aware
- `[x]` `footer.php` — Footer + Bootstrap JS
- `[x]` `login.php` — Login admin & peserta
- `[x]` `signup.php` — Registrasi akun peserta

### Perbaikan yang Perlu Dilakukan

- `[x]` Fix `header.php`: Ganti `$base_url` hardcoded ke dinamis
- `[x]` Fix `login.php`: Hapus bypass password `'123456'` sebelum deploy
- `[x]` Fix `detail_event.php`: Sinkronkan nama tabel `pendaftaran` → `registrasi`
- `[x]` **Penting (Perbaikan Logika):** Di `detail_event.php`, ubah insert registrasi untuk event berbayar dari status "Pending" menjadi "Menunggu Pembayaran" (sesuai UML terbaru).
- `[x]` Tambahkan link navigasi admin ke halaman peserta, registrasi, pembayaran
- `[x]` **Penting (Manajemen Media):** Ubah semua path upload gambar di `tambah_event.php`, `edit_event.php`, `index.php`, dan `detail_event.php` dari folder `uploads/` menjadi `uploads/events/` agar tidak tercampur dengan bukti pembayaran. Pindahkan juga gambar *default* jika ada.

### Tambahan & Polish

- `[ ]` Dashboard rekapitulasi admin (FR-A8): total peserta, total event, pendapatan
- `[x]` Konfirmasi hapus event dengan dialog JavaScript (FR-A7) — sudah ada `onclick confirm`
- `[ ]` Responsive mobile check semua halaman

### Dokumentasi

- `[x]` Skema database final (ERD via dbdiagram.io)
- `[x]` Use Case Diagram
- `[x]` Activity Diagram


---

## 4. Deandra Putra Yuriansyah (Dean) — CRUD Registrasi [Modul: Registrasi]

### Kode (Sudah Selesai ✅)

- `[x]` `admin/kelola_registrasi.php` — Admin kelola registrasi (Setujui/Tolak/Hapus)
- `[x]` `peserta/dashboard-peserta.php` — Peserta lihat riwayat + batalkan
- `[x]` `detail_event.php` (bagian pendaftaran) — Create registrasi saat klik "Daftar"

### Perbaikan yang Perlu Dilakukan

- `[x]` Sinkronkan nama tabel & kolom:
  - `[x]` `pendaftaran` → `registrasi`
  - `[x]` `id` → `id_registrasi`
  - `[x]` `tgl_daftar` → `tanggal_daftar`
  - `[x]` `status` → `status_registrasi`
  - `[x]` `nama_peserta` → `nama` (sesuai tabel peserta)
- `[x]` Pastikan query JOIN menggunakan nama kolom yang benar
- `[x]` **Penting (Perbaikan Logika di Admin):** Modifikasi `kelola_registrasi.php`. Fungsi Approve/Reject sebaiknya dihapus atau dibatasi HANYA untuk event Gratis. Validasi event berbayar WAJIB melalui menu `kelola_pembayaran` oleh admin.
- `[x]` **Penting (Perbaikan Logika di Peserta):** Modifikasi `peserta/dashboard-peserta.php`. Sesuaikan logic pengecekan status ("Menunggu Pembayaran", "Menunggu Validasi", "Disetujui"). Tombol "Batalkan" hanya boleh muncul saat status "Menunggu Pembayaran".
- `[x]` Tambah link navigasi di sidebar/navbar admin

### Testing

- `[x]` Test daftar event gratis → status langsung "Disetujui"
- `[x]` Test daftar event berbayar → status "Pending"
- `[x]` Test approve/reject dari admin
- `[x]` Test hapus registrasi dari admin
- `[x]` Test batalkan dari peserta (hanya status Pending)

---

## 5. Kira/Novellea — CRUD Pembayaran + Tiket [Modul: Pembayaran & Tiket]

### CRUD Pembayaran

- `[x]` Buat `peserta/pembayaran.php`:
  - `[x]` Tampilkan daftar event yang statusnya "Menunggu Pembayaran"
  - `[x]` Form upload bukti pembayaran (gambar)
  - `[x]` **Penting (Manajemen Media):** Gunakan `move_uploaded_file()` untuk menyimpan gambar ke folder `uploads/payments/` dengan format nama unik seperti `bukti_{id_registrasi}_{timestamp}.jpg`
  - `[x]` INSERT ke tabel `pembayaran` (status: "Pending")
  - `[x]` Tampilkan status pembayaran peserta

- `[x]` Buat `admin/kelola_pembayaran.php`:
  - `[x]` Tabel semua pembayaran (JOIN registrasi + peserta + event)
  - `[x]` Tombol Validasi (status pembayaran → "Lunas", status registrasi → "Disetujui")
  - `[x]` **Penting:** Saat validasi, simpan `$_SESSION['id_admin']` ke kolom `id_admin` di tabel `pembayaran` sebagai tracking siapa yang memvalidasi
  - `[x]` Tombol Tolak (status pembayaran → "Ditolak", status registrasi → "Pembayaran Ditolak")
  - `[x]` Tombol Hapus data pembayaran
  - `[x]` Tampilkan bukti pembayaran (gambar preview)

- `[x]` Buat halaman pembayaran ditolak (catatan dosen):
  - `[x]` Informasi alasan penolakan
  - `[x]` Opsi upload ulang bukti pembayaran

### Tiket Masuk

- `[x]` Auto-generate `kode_tiket` saat pembayaran "Lunas" atau event "Gratis"
  - `[x]` Format: `TKT-{id_event}-{id_peserta}-{random}`
- `[x]` INSERT ke tabel `tiket_masuk` (status: "Aktif")
- `[x]` Tampilkan tiket di `peserta/dashboard-peserta.php`
- `[x]` Fitur cetak/download tiket PDF (opsional, menggunakan FPDF/TCPDF)

### Infrastruktur & Shared

- `[x]` `koneksi.php` — Koneksi database + sanitize
- `[x]` `logout.php` — Destroy session
- `[x]` `peserta/dashboard.php` — Welcome page peserta (disatukan ke dashboard-peserta.php)

### Testing

- `[x]` Test upload bukti pembayaran
- `[x]` Test validasi pembayaran dari admin
- `[x]` Test penolakan pembayaran
- `[x]` Test generate tiket otomatis
- `[x]` Test tampilan tiket di peserta

---

## 6. Tugas Bersama (Semua Anggota) [Modul: Shared & Infrastruktur]

### Integrasi & Sinkronisasi

- `[x]` Sinkronkan SEMUA file agar menggunakan variabel `$conn` (bukan `$koneksi`)
- `[x]` Sinkronkan nama tabel & kolom sesuai skema DB final:
  - Tabel: `admin`, `peserta`, `event`, `registrasi`, `pembayaran`, `tiket_masuk`
  - Kolom PK: `id_admin`, `id_peserta`, `id_event`, `id_registrasi`, `id_pembayaran`, `id_tiket`
- `[x]` **Penting:** Fix `login.php` untuk login admin, pastikan menambahkan `$_SESSION['id_admin'] = $data_admin['id_admin'];` agar tracking validator pembayaran berjalan
- `[x]` Fix `$base_url` di `header.php` agar dinamis (bukan hardcoded localhost)
- `[x]` Hapus password bypass `'123456'` di `login.php`
- `[x]` Pastikan semua file include dengan `__DIR__`

### Navigasi Admin Panel

- `[x]` Tambahkan sidebar/menu navigasi di panel admin:
  - `[x]` Dashboard (Kelola Event)
  - `[x]` Data Peserta
  - `[x]` Data Admin
  - `[x]` Kelola Registrasi
  - `[x]` Kelola Pembayaran
  - `[x]` Logout

### Deploy

- `[ ]` Pilih hosting (InfinityFree / 000webhost / Heroku / VPS)
- `[ ]` Export database ke SQL dump
- `[ ]` Upload semua file
- `[ ]` Konfigurasi `koneksi.php` sesuai hosting
- `[ ]` Test semua fitur di server live
- `[ ]` Catat URL untuk presentasi UAS

### Dokumentasi Final

- `[x]` Master Document
- `[x]` Pembagian Peran
- `[x]` Diagram UML (Use Case, Activity, ERD, Class, Sequence)
- `[ ]` Screenshot UI semua halaman
- `[ ]` Slide presentasi final
- `[ ]` Video demo (opsional)

---

## Prioritas Deadline

| Prioritas | Task | Penanggung Jawab |
|---|---|---|
| 🔴 P0 | Fix inkonsistensi kode (tabel, variabel) | ✅ Selesai |
| 🔴 P0 | CRUD Admin selesai | ✅ Selesai |
| 🔴 P0 | CRUD Peserta diperbaiki | ✅ Selesai |
| 🔴 P0 | CRUD Pembayaran selesai | ✅ Selesai |
| 🔴 P0 | Tiket Masuk selesai | ✅ Selesai |
| 🟡 P1 | Navigasi admin panel lengkap | ✅ Selesai |
| 🟡 P1 | Dashboard rekapitulasi | Ratu |
| 🟡 P1 | Halaman pembayaran ditolak | ✅ Selesai |
| 🟢 P2 | Export PDF/Excel | ✅ Selesai |
| 🟡 P1 | Deploy ke public | Semua |
| 🟢 P2 | Filter & pencarian event | Opsional |

---

*Task list ini harus di-update secara berkala. Saat update, buat file baru dengan versi baru (misal `TASK-LIST_v0.28-alpha.md`).*

# 📋 MASTER DOCUMENT — Sistem Pendaftaran/Registrasi Event Kampus

**Nama Proyek:** Dhikara Nirmala — Sistem Registrasi Event Kampus  
**Mata Kuliah:** Pemrograman Berbasis Web (PBW) — UAS  
**Kelompok:** 5  
**Repository:** [github.com/evernightbluerose/04-pbw-uas](https://github.com/evernightbluerose/04-pbw-uas)  
**Target Klien:** Himpunan Mahasiswa Akuntansi (HIMA AKSI) — Kabinet Adikara Nirmala  
**Tanggal Dokumen:** 1 Juni 2026

---

## 1. Anggota Kelompok

| No | Nama Lengkap | NPM | Branch Git |
|----|---|---|---|
| 1 | Ratu Bilqis Febriyani | 2410631170044 | `feat/ratu` |
| 2 | Atika Sari Ramadhani | 241063117013 | `feat/atika` |
| 3 | Ibnu Rahman Mulmuflihun | 2410631170075 | `feat/ibnu` |
| 4 | Deandra Putra Yuriansyah | 2410631170133 | `feat/dean` |
| 5 | Kira/Novellea | — | `feat/novellea` |

---

## 2. Pendahuluan

### 2.1 Latar Belakang

Saat ini, informasi dan pendaftaran event di jurusan lain masih dilakukan secara terpisah menggunakan berbagai form yang berbeda-beda (Google Form). Hal tersebut membuat informasi event menjadi kurang terpusat sehingga mahasiswa kesulitan melihat event yang sedang tersedia, baik seminar, webinar, workshop, maupun lomba.

Berdasarkan permasalahan tersebut, kami membuat **Website Registrasi Event Kampus** berbasis web yang bertujuan untuk memusatkan seluruh informasi dan proses pendaftaran event dalam satu platform. Dengan adanya website ini, mahasiswa dapat melihat daftar event, melakukan registrasi, melakukan pembayaran, hingga mendapatkan tiket masuk dengan lebih mudah dalam satu website.

Selain membantu peserta, sistem ini juga membantu admin dalam mengelola event, melihat data peserta, serta memvalidasi pembayaran dengan lebih praktis.

### 2.2 Hasil Wawancara (Observasi User)

- **Interviewer:** Atika, Ratu, Dean, Ibnu
- **Tanggal:** 25 Mei 2026
- **Target Klien:** HIMA AKSI (Himpunan Mahasiswa Akuntansi)
- **Narasumber:** Nadia (Sekretaris), Arin (Bendahara), Gina (Koordinator Bidang 1)
- **Nama Kabinet:** Adikara Nirmala

| Aspek | Hasil |
|---|---|
| Target Klien | HIMA AKSI |
| Sistem Saat Ini | Menggunakan Google Form |
| Platform Lama | Website hanya untuk pengaduan |
| Permasalahan | Data Pendaftaran Terpisah |
| Kebutuhan | Website Registrasi Terpusat |
| Jenis Event | Seminar, Lomba, Workshop, Olahraga |
| Event Berbayar | Ada |
| Event Gratis | Ada |

### 2.3 Daftar Event (Proker) HIMA AKSI

1. **Accounting Celebration (Action):** Lomba cerdas cermat & debat (SMA/SMK + Mahasiswa), DGT Audit with Atlas (Workshop). *Gratis.*
2. **Dies Natalis (Disnat):** Aksi Berdaya (sosialisasi), Seminar Internasional, Acara Puncak. *HTM ±Rp15.000 untuk Acara Puncak.*
3. **Minat dan Bakat (Mikat):** Futsal, Badminton, Jogging.
4. **Balance:** Lomba badminton tambahan akhir kepengurusan.

### 2.4 Warna & Branding

- **Warna Kabinet:** Biru, Oranye, Pink Muda
- **Warna Dasar Logo:** Abu-abu, Merah, Kuning, Biru, Putih
- **Warna Sistem (Implementasi):** Primary Red `#E53935`, Background `#F8F9FA`

---

## 3. Fitur Sistem

### Fitur Utama

| Fitur | Deskripsi | Modul Utama | Penanggung Jawab |
|---|---|---|---|
| Kelola Event Kampus | Admin CRUD event (tambah, edit, hapus, lihat) | **Modul Event** | Ratu |
| Informasi Event Terpusat | Semua event tersedia dalam satu website | **Modul Event** | Ratu |
| Registrasi Peserta | Peserta mendaftar event dan kelola pendaftarannya | **Modul Registrasi** | Dean |
| Validasi Registrasi | Admin setujui/tolak registrasi (khusus gratis) | **Modul Registrasi** | Dean |
| Pembayaran Event | Peserta upload bukti bayar event berbayar | **Modul Pembayaran** | Kira/Novellea |
| Validasi Pembayaran | Admin setujui/tolak pembayaran (generate tiket) | **Modul Pembayaran** | Kira/Novellea |
| Kelola Data Peserta | Admin melihat, menambah, mengubah data peserta | **Modul Peserta** | Atika |
| Profil Peserta | Peserta dapat melihat/mengubah data dirinya | **Modul Peserta** | Atika |
| Kelola Data Admin | Pengelolaan data hak akses admin sistem | **Modul Admin** | Ibnu |

### Batasan Sistem

- Sistem hanya digunakan untuk pengelolaan event kampus
- Sistem memiliki dua hak akses: **Admin** dan **Peserta**
- Registrasi event dilakukan melalui website
- Pembayaran dilakukan melalui upload bukti pembayaran secara manual
- Pembayaran divalidasi secara manual oleh admin
- Tiket masuk akan diberikan dalam bentuk PDF

---

## 4. System Requirements

### 4.1 Functional Requirements — Peserta

| ID | Requirement | Deskripsi |
|----|---|---|
| FR-P1 | Registrasi Akun Peserta | Peserta membuat akun menggunakan data diri valid |
| FR-P2 | Login Peserta | Login menggunakan email/NPM dan password |
| FR-P3 | Menampilkan Daftar Event | Menampilkan daftar event kampus tersedia |
| FR-P4 | Menampilkan Detail Event | Info detail: nama, tanggal, waktu, lokasi, kuota, deskripsi, harga, gambar |
| FR-P5 | Registrasi Event | Pendaftaran pada event yang dipilih |
| FR-P6 | Proses Pembayaran Event | Pembayaran melalui upload bukti pembayaran |
| FR-P7 | Menampilkan Status Pembayaran | Status pembayaran berdasarkan transaksi |
| FR-P8 | Pembuatan Tiket Masuk | Tiket otomatis setelah pembayaran berhasil / event gratis |
| FR-P9 | Menampilkan Tiket Event | Tiket event yang dimiliki peserta |
| FR-P10 | Logout Peserta | Keluar dari akun |
| FR-P11 | Pembaruan Profil | Update informasi profil (no HP, password) |
| FR-P13 | Filter & Pencarian Event | Pencarian berdasarkan kata kunci/kategori |
| FR-P14 | Riwayat Event | Daftar event yang pernah diikuti |

### 4.2 Functional Requirements — Admin

| ID | Requirement | Deskripsi |
|----|---|---|
| FR-A1 | Login Admin | Login ke dashboard admin |
| FR-A2 | Pengelolaan Data Event (CRUD) | Tambah, lihat, ubah, hapus data event |
| FR-A3 | Melihat Data Peserta Event | Data peserta terdaftar per event |
| FR-A4 | Melihat Data Pembayaran | Status transaksi pembayaran peserta |
| FR-A5 | Melihat Laporan Registrasi Event | Data registrasi event |
| FR-A6 | Pengelolaan Data Peserta & Admin (CRUD) | CRUD data peserta & admin |
| FR-A7 | Konfirmasi Penghapusan | Dialog konfirmasi sebelum hapus |
| FR-A8 | Dashboard Rekapitulasi | Ringkasan total peserta, event aktif, pendapatan |
| FR-A9 | Manajemen Tiket | Daftar tiket terbit & status |
| FR-A10 | Upload Poster Event | Upload gambar poster saat buat/edit event |
| FR-A11 | Export Laporan | Download data pendaftar & transaksi ke PDF/Excel |

### 4.3 Non-Functional Requirements

| ID | Kategori | Deskripsi |
|----|---|---|
| NFR1 | Security | Password terenkripsi (password_hash) |
| NFR2 | Usability | UI sederhana, responsif, mudah digunakan |
| NFR3 | Performance | Waktu respons cepat |
| NFR4 | Availability | Tersedia selama server & internet aktif |
| NFR5 | Compatibility | Chrome, Firefox, Edge |
| NFR6 | Reliability | Data konsisten tanpa kehilangan |
| NFR8 | Maintainability | Struktur mudah dikembangkan |
| NFR9 | Scalability | Menangani lebih banyak event & peserta |
| NFR10 | Sanitasi Input | mysqli_real_escape_string / Prepared Statements |
| NFR11 | Error Handling | Pesan kesalahan informatif |

---

## 5. Data Modeling — Database (ERD)

### 5.1 Skema Database Final (Versi 30 Mei 2026)

**Database:** `db_event_kampus` (kode) / `nyobaduluPBW` (development)

#### Tabel `admin`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_admin | INT | PK, AUTO_INCREMENT |
| username | VARCHAR(50) | NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| nama_admin | VARCHAR(100) | NOT NULL |

#### Tabel `peserta`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_peserta | INT | PK, AUTO_INCREMENT |
| nama | VARCHAR(100) | NOT NULL |
| npm | VARCHAR(20) | NOT NULL |
| jurusan | VARCHAR(100) | NOT NULL |
| email | VARCHAR(100) | NOT NULL |
| no_hp | VARCHAR(20) | NOT NULL |
| password | VARCHAR(255) | NOT NULL |

#### Tabel `event`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_event | INT | PK, AUTO_INCREMENT |
| nama_event | VARCHAR(100) | NOT NULL |
| tanggal | DATE | NOT NULL |
| waktu | VARCHAR(50) | — |
| lokasi | VARCHAR(100) | NOT NULL |
| kuota | INT | NOT NULL |
| deskripsi | TEXT | — |
| jenis_event | VARCHAR(20) | NOT NULL |
| harga | INT | DEFAULT 0 |
| gambar_event | VARCHAR(255) | — |

#### Tabel `registrasi`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_registrasi | INT | PK, AUTO_INCREMENT |
| id_peserta | INT | FK → peserta(id_peserta), NOT NULL |
| id_event | INT | FK → event(id_event), NOT NULL |
| tanggal_daftar | DATE | NOT NULL |
| status_registrasi | VARCHAR(255) | NOT NULL |

#### Tabel `pembayaran`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_pembayaran | INT | PK, AUTO_INCREMENT |
| id_registrasi | INT | FK → registrasi(id_registrasi), NOT NULL |
| id_admin | INT | FK → admin(id_admin), NULL (Validator) |
| jumlah_bayar | INT | NOT NULL |
| bukti_pembayaran | VARCHAR(255) | — |
| tanggal_bayar | DATE | — |
| status_pembayaran | VARCHAR(20) | NOT NULL |

#### Tabel `tiket_masuk`

| Kolom | Tipe Data | Constraint |
|---|---|---|
| id_tiket | INT | PK, AUTO_INCREMENT |
| id_registrasi | INT | FK → registrasi(id_registrasi), NOT NULL |
| kode_tiket | VARCHAR(50) | NOT NULL |
| status_tiket | VARCHAR(20) | NOT NULL |

### 5.2 Relasi Antar Tabel

```
peserta (1) ──────< registrasi >────── (1) event
                        │
                        │ (1)
                        ▼
                   pembayaran
                        │
                   tiket_masuk
```

- `registrasi.id_peserta` → `peserta.id_peserta`
- `registrasi.id_event` → `event.id_event`
- `pembayaran.id_registrasi` → `registrasi.id_registrasi`
- `pembayaran.id_admin` → `admin.id_admin`
- `tiket_masuk.id_registrasi` → `registrasi.id_registrasi`

---

## 6. Arsitektur & Teknologi

### 6.1 Technology Stack

| Layer | Teknologi |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5.3.0, Google Fonts (Poppins) |
| Backend | PHP (Vanilla/Prosedural) |
| Database | MySQL / MariaDB |
| Server | Apache (XAMPP/Laragon) |
| Version Control | Git + GitHub |

### 6.2 Struktur File Proyek

```
04-pbw-uas/
├── index.php                  # Halaman utama [Modul: Event | PIC: Ratu]
├── login.php                  # Halaman login [Modul: Auth | PIC: Bersama]
├── signup.php                 # Halaman registrasi akun peserta [Modul: Auth | PIC: Ratu]
├── logout.php                 # Proses logout [Modul: Auth | PIC: Bersama]
├── koneksi.php                # Koneksi DB [Modul: Shared | PIC: Bersama]
├── header.php                 # Navbar global [Modul: UI | PIC: Ratu]
├── footer.php                 # Footer web [Modul: UI | PIC: Ratu]
├── detail_event.php           # Detail + daftar event [Modul: Event/Registrasi | PIC: Ratu/Dean]
│
├── admin/
│   ├── dashboard.php          # Panel admin CRUD Event [Modul: Event | PIC: Ratu]
│   ├── tambah_event.php       # Form tambah event baru [Modul: Event | PIC: Ratu]
│   ├── edit_event.php         # Form edit event [Modul: Event | PIC: Ratu]
│   ├── peserta.php            # Daftar peserta admin [Modul: Peserta | PIC: Atika]
│   ├── tambah_peserta.php     # Form peserta admin [Modul: Peserta | PIC: Atika]
│   ├── edit_peserta.php       # Edit peserta admin [Modul: Peserta | PIC: Atika]
│   ├── hapus_peserta.php      # Hapus peserta [Modul: Peserta | PIC: Atika]
│   ├── kelola_registrasi.php  # Validasi registrasi [Modul: Registrasi | PIC: Dean]
│   ├── kelola_pembayaran.php  # Validasi pembayaran & tiket [Modul: Pembayaran | PIC: Kira/Novellea]
│   ├── kelola_admin.php       # Daftar admin [Modul: Admin | PIC: Ibnu]
│   ├── tambah_admin.php       # Form tambah admin baru [Modul: Admin | PIC: Ibnu]
│   ├── edit_admin.php         # Form edit data admin [Modul: Admin | PIC: Ibnu]
│   ├── hapus_admin.php        # Hapus data admin [Modul: Admin | PIC: Ibnu]
│   ├── export_pdf.php         # Export laporan PDF [Modul: Laporan | PIC: Kira/Novellea]
│   └── export_excel.php       # Export laporan Excel [Modul: Laporan | PIC: Kira/Novellea]
│
├── peserta/
│   ├── dashboard-peserta.php  # Halaman Dashboard Peserta Terpadu (Menu, Riwayat, Pembayaran & Tiket) [Modul: Registrasi/Pembayaran | PIC: Dean/Novellea]
│   ├── profile.php            # Profil peserta [Modul: Peserta | PIC: Atika]
│   ├── pembayaran.php         # Halaman upload pembayaran [Modul: Pembayaran | PIC: Kira/Novellea]
│   └── cetak_tiket.php        # Script generate PDF Tiket [Modul: Tiket | PIC: Kira/Novellea]
│
├── uploads/                   # Media penyimpanan
│   ├── events/                # Poster event [Modul: Event | PIC: Ratu]
│   └── payments/              # Bukti transfer [Modul: Pembayaran | PIC: Kira/Novellea]
│
└── references/                # Dokumentasi & referensi
    ├── docs/                  # Dokumen-dokumen master
    └── raws/                  # File referensi mentah
```

### 6.3 Alur Session & Autentikasi

```
Login → Cek admin? → Ya → $_SESSION['username_admin'] → admin/dashboard.php
                    → Tidak → Cek peserta? → Ya → $_SESSION['id_peserta'] → index.php
                                            → Tidak → Error message
```

**Session Variables:**
- Admin: `$_SESSION['username_admin']`, `$_SESSION['nama_admin']`, `$_SESSION['id_admin']` (akan ditambahkan)
- Peserta: `$_SESSION['id_peserta']`, `$_SESSION['nama_peserta']`

### 6.4 Manajemen File Upload (Direktori `/uploads`)

Folder `uploads/` adalah direktori pusat yang digunakan untuk menyimpan seluruh file media (gambar) dalam aplikasi. Untuk mencegah tercampurnya file sistem, direktori ini dipecah menjadi dua peruntukan modul:

1.  **`uploads/events/` (Manajemen Poster Event)**
    -   **Fungsi:** Menyimpan gambar/poster dari setiap event yang dibuat.
    -   **Modul Terkait:** CRUD Event.
    -   **Aktor:** Admin (Upload & Hapus), Peserta (View).
    -   **Penanggung Jawab (Tugas):** **Ratu**.
    -   **Status:** ✅ Sudah diimplementasikan (Path upload sudah diubah dan gambar lama dipindahkan).

2.  **`uploads/payments/` (Manajemen Bukti Transfer)**
    -   **Fungsi:** Menyimpan gambar tangkapan layar (screenshot) atau struk bukti pembayaran dari peserta.
    -   **Modul Terkait:** CRUD Pembayaran.
    -   **Aktor:** Peserta (Upload), Admin (View / Review).
    -   **Penanggung Jawab (Tugas):** **Kira/Novellea**.
    -   **Status:** ✅ Sudah diimplementasikan dengan `move_uploaded_file()` dan auto-naming menggunakan format unik.

---

## 7. Git Workflow

### 7.1 Branch Strategy

| Branch | Fungsi |
|---|---|
| `main` | Kode final siap demo/deploy (ZONA TERLARANG) |
| `dev` | Penggabungan semua kodingan |
| `feat/ratu` | CRUD Event — Ratu |
| `feat/dean` | CRUD Registrasi — Dean |
| `feat/ibnu` | CRUD Admin — Ibnu |
| `feat/atika` | CRUD Peserta — Atika |
| `feat/novellea` | CRUD Pembayaran — Kira/Novellea |

### 7.2 Workflow

1. `git clone` repo
2. `git checkout feat/nama-kalian`
3. `git pull origin dev` (sebelum mulai coding)
4. Coding...
5. `git add . && git commit -m "deskripsi"`
6. `git push origin feat/nama-kalian`
7. Buat **Pull Request** ke `dev` (JANGAN merge sendiri)

---

## 8. Catatan Dosen

1. Setiap modul **harus ada CRUD**
2. Harus bikin **login**
3. Perbaiki **Use Case** & database
4. Buat desain halaman **pembayaran ditolak**
5. Halaman login peserta: ada **master event** dan **pembayaran**
6. Desain harus fix, code harus jalan, bawa hasil wawancara **real**
7. Pas UAS harus **sudah deploy ke public**

---

## 9. Status Implementasi & Task List

> **→ [`docs/tasks.tar.gz`](tasks.tar.gz) (diarsipkan)**
>
> File arsip tersebut berisi data history status fitur (selesai/belum/perlu perbaikan), daftar masalah teknis, checklist per anggota, dan prioritas deadline.

---

*Dokumen ini disusun berdasarkan referensi, kode sumber, dan arahan dosen per 1 Juni 2026.*

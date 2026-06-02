# 📊 Diagram UML & Grafik Pelengkap

**Proyek:** Dhikara Nirmala — Sistem Registrasi Event Kampus  
**Tanggal:** 1 Juni 2026 (v0.27-alpha)

---

## 1. Pemetaan Modul & Penanggung Jawab

Tabel berikut memperjelas penanggung jawab (PIC) untuk setiap modul atau entitas (Use Case) pada sistem:

| Modul / Domain | Penanggung Jawab (PIC) | Branch | Use Case Utama |
|---|---|---|---|
| **Auth & UI Global** | Ratu & Bersama | `feat/ratu` dkk. | Login, Register, Template Frontend |
| **Event** | Ratu Bilqis Febriyani | `feat/ratu` | Kelola Event (CRUD), Daftar Event Publik |
| **Registrasi** | Deandra Putra Y. (Dean) | `feat/dean` | Pendaftaran, Kelola & Validasi Registrasi |
| **Pembayaran & Tiket** | Kira / Novellea | `feat/novellea` | Upload Bukti, Validasi Lunas, Auto-Generate Tiket |
| **Peserta** | Atika Sari Ramadhani | `feat/atika` | Profil Peserta, Kelola Data Peserta oleh Admin |
| **Admin** | Ibnu Rahman M. | `feat/ibnu` | Kelola Data Akun Admin |

---

## 2. Use Case Diagram

```mermaid
graph LR
    ADMIN((Admin))
    PESERTA((Peserta))

    subgraph SISTEM["SISTEM REGISTRASI EVENT KAMPUS"]
        direction TB
        
        UC_AUTH["Login / Logout"]
        
        UC_A1["Kelola Data Admin"]
        UC_A2["Kelola Event"]
        UC_A3["Kelola Data Peserta"]
        UC_A4["Kelola Registrasi"]
        UC_A5["Validasi Pembayaran & Tiket"]
        UC_A6["Export Laporan PDF/Excel"]
        
        UC_P1["Sign Up"]
        UC_P2["Kelola Profil"]
        UC_P3["Lihat & Daftar Event"]
        UC_P4["Upload Bukti Pembayaran"]
        UC_P5["Lihat Riwayat & Tiket"]
    end

    ADMIN --> UC_AUTH
    PESERTA --> UC_AUTH

    ADMIN --> UC_A1
    ADMIN --> UC_A2
    ADMIN --> UC_A3
    ADMIN --> UC_A4
    ADMIN --> UC_A5
    ADMIN --> UC_A6

    PESERTA --> UC_P1
    PESERTA --> UC_P2
    PESERTA --> UC_P3
    PESERTA --> UC_P4
    PESERTA --> UC_P5
```

---

## 3. Use Case Scenario Tables

### UC-A2: Kelola Event (CRUD)

| Elemen | Deskripsi |
|---|---|
| **Aktor** | Admin |
| **Deskripsi** | Admin mengelola data event kampus |
| **Pre-Condition** | Admin sudah login |
| **Main Flow** | 1. Admin membuka dashboard → 2. Klik "Tambah Event" → 3. Isi form → 4. Upload gambar → 5. Simpan |
| **Alt Flow** | Admin bisa Edit/Hapus event yang sudah ada |
| **Post-Condition** | Data event tersimpan/terubah/terhapus di database |
| **Tabel DB** | `event` |
| **File** | `admin/dashboard.php`, `admin/tambah_event.php`, `admin/edit_event.php` |

### UC-P5: Daftar Event

| Elemen | Deskripsi |
|---|---|
| **Aktor** | Peserta |
| **Deskripsi** | Peserta mendaftar pada event yang dipilih |
| **Pre-Condition** | Peserta sudah login, event memiliki sisa kuota |
| **Main Flow** | 1. Peserta buka detail event → 2. Klik "Daftar" → 3. Sistem cek kuota → 4. INSERT ke registrasi → 5. Alert berhasil |
| **Alt Flow** | Jika kuota habis: tombol disabled. Jika belum login: redirect ke login |
| **Post-Condition** | Data registrasi tersimpan. Status: "Disetujui" (gratis) / "Menunggu Pembayaran" (berbayar) |
| **Tabel DB** | `registrasi` (pendaftaran) |
| **File** | `detail_event.php` |

### UC-P6: Melakukan Pembayaran

| Elemen | Deskripsi |
|---|---|
| **Aktor** | Peserta |
| **Deskripsi** | Peserta melakukan pembayaran untuk event berbayar |
| **Pre-Condition** | Peserta sudah terdaftar di event berbayar, status registrasi "Menunggu Pembayaran" |
| **Main Flow** | 1. Peserta upload bukti bayar → 2. INSERT ke tabel pembayaran (Pending) → 3. UPDATE status registrasi menjadi "Menunggu Validasi" → 4. Admin validasi → 5. Status Lunas |
| **Post-Condition** | Data pembayaran tersimpan, menunggu validasi admin |
| **Tabel DB** | `pembayaran` |
| **File** | `peserta/pembayaran.php`, `admin/kelola_pembayaran.php` |

---

## 4. Activity Diagram — Peserta

```mermaid
flowchart TD
    A((Mulai)) --> B[Sign Up<br/>jika belum punya akun]
    B --> C[Login]
    C --> D[Lihat Dashboard Event]
    D --> E[Lihat Detail Event]
    E --> F[Klik Daftar Event]
    F --> G{Event Berbayar?}

    G -->|Tidak| H[Registrasi Berhasil<br/>Status: Disetujui]
    G -->|Ya| I[Status: Menunggu Pembayaran]
    I --> J[Upload Bukti Bayar]
    J --> K[Status: Menunggu Validasi]
    K --> L{Admin: Validasi Pembayaran?}

    L -->|Ya| M[Registrasi Berhasil<br/>Pembayaran Lunas]
    L -->|Tidak / Revisi| N[Status: Pembayaran Ditolak<br/>Upload Ulang Bukti]
    N --> J

    H --> O[Generate Tiket Masuk]
    M --> O
    O --> P[Lihat / Download Tiket]
    P --> Q[Logout]
    Q --> R((Selesai))
```

---

## 5. Activity Diagram — Admin

```mermaid
flowchart TD
    A((Mulai)) --> B[Login Admin]
    B --> C[Masuk Dashboard Admin]
    C --> D[Kelola Event<br/>Tambah / Edit / Hapus]
    D --> E[Lihat Data Peserta]
    E --> F[Lihat Registrasi Peserta]
    F --> G[Kelola Pembayaran<br/>Lihat Bukti]
    G --> H{Validasi: Bukti Valid?}

    H -->|Ya| I[Update Pembayaran: Lunas<br/>Update Registrasi: Disetujui]
    H -->|Tidak| J[Update Pembayaran: Ditolak<br/>Update Registrasi: Pembayaran Ditolak]

    I --> K[Generate Tiket Peserta]
    J --> L[Selesai]

    K --> L[Lihat Tiket Peserta]
    L --> M[Logout]
    M --> N((Selesai))
```

---

## 6. Entity Relationship Diagram (ERD) — Mermaid

```mermaid
erDiagram
    admin {
        int id_admin PK
        varchar username
        varchar password
        varchar nama_admin
    }

    peserta {
        int id_peserta PK
        varchar nama
        varchar npm
        varchar jurusan
        varchar email
        varchar no_hp
        varchar password
    }

    event {
        int id_event PK
        varchar nama_event
        date tanggal
        varchar waktu
        varchar lokasi
        int kuota
        text deskripsi
        varchar jenis_event
        int harga
        varchar gambar_event
    }

    registrasi {
        int id_registrasi PK
        int id_peserta FK
        int id_event FK
        date tanggal_daftar
        varchar status_registrasi
    }

    pembayaran {
        int id_pembayaran PK
        int id_registrasi FK
        int id_admin FK
        int jumlah_bayar
        varchar bukti_pembayaran
        date tanggal_bayar
        varchar status_pembayaran
    }

    tiket_masuk {
        int id_tiket PK
        int id_registrasi FK
        varchar kode_tiket
        varchar status_tiket
    }

    peserta ||--o{ registrasi : "mendaftar"
    event ||--o{ registrasi : "memiliki"
    registrasi ||--o| pembayaran : "memiliki"
    admin ||--o{ pembayaran : "memvalidasi"
    registrasi ||--o| tiket_masuk : "menghasilkan"
```

---

## 7. Class Diagram (Konseptual)

```mermaid
classDiagram
    class Admin {
        +int id_admin
        +string username
        +string password
        +string nama_admin
        +login()
        +logout()
        +tambahAdmin()
        +editAdmin()
        +hapusAdmin()
    }

    class Peserta {
        +int id_peserta
        +string nama
        +string npm
        +string jurusan
        +string email
        +string no_hp
        +string password
        +register()
        +login()
        +logout()
        +updateProfile()
        +lihatProfil()
    }

    class Event {
        +int id_event
        +string nama_event
        +date tanggal
        +string waktu
        +string lokasi
        +int kuota
        +string deskripsi
        +string jenis_event
        +int harga
        +string gambar_event
        +tambahEvent()
        +editEvent()
        +hapusEvent()
        +lihatDetail()
        +cekKuota()
    }

    class Registrasi {
        +int id_registrasi
        +int id_peserta
        +int id_event
        +date tanggal_daftar
        +string status_registrasi
        +daftarEvent()
        +approve()
        +reject()
        +batalkan()
    }

    class Pembayaran {
        +int id_pembayaran
        +int id_registrasi
        +int id_admin
        +int jumlah_bayar
        +string bukti_pembayaran
        +date tanggal_bayar
        +string status_pembayaran
        +uploadBukti()
        +validasi()
        +hapusPembayaran()
    }

    class TiketMasuk {
        +int id_tiket
        +int id_registrasi
        +string kode_tiket
        +string status_tiket
        +generateTiket()
        +cetakPDF()
    }

    Admin --> Event : mengelola
    Admin --> Registrasi : memvalidasi
    Admin --> Pembayaran : memvalidasi
    Admin --> Peserta : mengelola
    Peserta --> Registrasi : membuat
    Event --> Registrasi : memiliki
    Registrasi --> Pembayaran : memiliki
    Registrasi --> TiketMasuk : menghasilkan
```

---

## 8. Sequence Diagram — Pendaftaran Event (Gratis)

```mermaid
sequenceDiagram
    actor P as Peserta
    participant V as Browser/View
    participant C as detail_event.php
    participant DB as Database

    P->>V: Klik "Daftar Event"
    V->>C: POST daftar_event
    C->>C: Cek session login
    C->>DB: SELECT kuota FROM event
    DB-->>C: kuota data
    C->>C: Cek sisa kuota > 0
    C->>DB: INSERT INTO registrasi (status='Disetujui')
    C->>DB: INSERT INTO tiket_masuk (status='Aktif')
    DB-->>C: Success
    C-->>V: Alert "Pendaftaran Berhasil! Tiket Diterbitkan."
    V-->>P: Redirect ke detail event
```

---

## 9. Sequence Diagram — Pendaftaran Event (Berbayar)

```mermaid
sequenceDiagram
    actor P as Peserta
    participant V as Browser/View
    participant C as Controller PHP
    participant DB as Database
    actor A as Admin

    P->>V: Klik "Daftar Event"
    V->>C: POST daftar_event
    C->>DB: INSERT INTO registrasi (status='Menunggu Pembayaran')
    DB-->>C: Success
    C-->>V: Alert "Silakan lakukan pembayaran"

    P->>V: Upload bukti pembayaran
    V->>C: POST upload bukti
    C->>DB: INSERT INTO pembayaran (status='Pending')
    C->>DB: UPDATE registrasi SET status='Menunggu Validasi'
    DB-->>C: Success

    A->>V: Buka kelola pembayaran
    V->>C: GET data pembayaran
    C->>DB: SELECT pembayaran JOIN registrasi JOIN peserta
    DB-->>C: data
    C-->>V: Tampilkan tabel

    A->>V: Klik "Validasi Lunas"
    V->>C: GET approve
    C->>DB: UPDATE pembayaran SET status='Lunas', id_admin=X
    C->>DB: UPDATE registrasi SET status='Disetujui'
    C->>DB: INSERT INTO tiket_masuk (kode_tiket, status='Aktif')
    DB-->>C: Success
    C-->>V: Alert "Pembayaran Divalidasi & Tiket Diterbitkan"
```

---

## 10. Sequence Diagram — Login System

```mermaid
sequenceDiagram
    actor U as User
    participant V as login.php
    participant DB as Database

    U->>V: Input email/username + password
    V->>V: POST login

    V->>DB: SELECT * FROM admin WHERE username=?
    alt Admin ditemukan
        DB-->>V: data admin
        V->>V: password_verify()
        V->>V: Set $_SESSION admin
        V-->>U: Redirect → admin/dashboard.php
    else Bukan admin
        V->>DB: SELECT * FROM peserta WHERE email=? OR npm=?
        alt Peserta ditemukan
            DB-->>V: data peserta
            V->>V: password_verify()
            V->>V: Set $_SESSION peserta
            V-->>U: Redirect → index.php
        else Tidak ditemukan
            V-->>U: Error "Username/Password salah!"
        end
    end
```

---

## 11. Deployment Diagram

```mermaid
graph LR
    subgraph Client["Client Browser"]
        A[Chrome / Firefox / Edge]
    end

    subgraph Server["Web Server"]
        B[Apache HTTP Server<br/>XAMPP / Laragon]
        C[PHP 8.x Engine]
    end

    subgraph Database["Database Server"]
        D[(MySQL / MariaDB<br/>db_event_kampus)]
    end

    subgraph Storage["File Storage"]
        E[uploads/]
    end

    A -->|HTTP Request| B
    B --> C
    C -->|mysqli| D
    C -->|move_uploaded_file| E
    B -->|HTTP Response| A
```

---

## 12. Sitemap / Navigation Map

```mermaid
graph TD
    INDEX["/index.php<br/>Beranda (Daftar Event)"]
    LOGIN["/login.php<br/>Login Admin & Peserta"]
    SIGNUP["/signup.php<br/>Registrasi Akun Peserta"]
    LOGOUT["/logout.php<br/>Logout"]
    DETAIL["/detail_event.php?id=X<br/>Detail + Daftar Event"]

    subgraph ADMIN["Panel Admin"]
        A_DASH["admin/dashboard.php<br/>Kelola Event (CRUD)"]
        A_ADD["admin/tambah_event.php<br/>Tambah Event"]
        A_EDIT["admin/edit_event.php<br/>Edit Event"]
        A_PST["admin/peserta.php<br/>Daftar Peserta"]
        A_TADD["admin/tambah_peserta.php<br/>Tambah Peserta"]
        A_TEDIT["admin/edit_peserta.php<br/>Edit Peserta"]
        A_TREG["admin/kelola_registrasi.php<br/>Kelola Registrasi"]
        A_TPAY["admin/kelola_pembayaran.php<br/>Kelola Pembayaran"]
        A_ADM["admin/kelola_admin.php<br/>Kelola Admin"]
        A_AADD["admin/tambah_admin.php<br/>Tambah Admin"]
        A_AEDIT["admin/edit_admin.php<br/>Edit Admin"]
        A_EPDF["admin/export_pdf.php<br/>Export PDF"]
        A_EEXL["admin/export_excel.php<br/>Export Excel"]
    end

    subgraph PESERTA["Panel Peserta"]
        P_DASH["peserta/dashboard-peserta.php<br/>Dashboard Peserta"]
        P_PROF["peserta/profile.php<br/>Profil Saya"]
        P_PAY["peserta/pembayaran.php<br/>Pembayaran"]
        P_PRINT["peserta/cetak_tiket.php<br/>Cetak PDF Tiket"]
    end

    INDEX --> LOGIN
    INDEX --> SIGNUP
    INDEX --> DETAIL
    LOGIN -->|Admin| A_DASH
    LOGIN -->|Peserta| INDEX
    INDEX -->|Peserta logged in| P_DASH

    A_DASH --> A_ADD
    A_DASH --> A_EDIT
    A_DASH --> A_PST
    A_DASH --> A_TREG
    A_DASH --> A_TPAY
    A_DASH --> A_ADM
    A_DASH --> LOGOUT

    A_PST --> A_TADD
    A_PST --> A_TEDIT

    A_ADM --> A_AADD
    A_ADM --> A_AEDIT

    A_TREG --> A_EPDF
    A_TREG --> A_EEXL
    A_TPAY --> A_EPDF
    A_TPAY --> A_EEXL

    P_DASH --> P_PROF
    P_DASH --> P_PAY
    P_DASH --> P_PRINT
    P_DASH --> INDEX
    P_DASH --> LOGOUT
```

---

*Semua diagram di atas menggunakan format Mermaid dan dapat dirender di GitHub, VS Code (dengan extension), atau tool online seperti mermaid.live.*

# ArenaHub Esports - Sistem Manajemen Turnamen Esports (MVVM PHP Native)

Aplikasi web berbasis **PHP Native** dengan arsitektur **Model-View-ViewModel (MVVM)** menggunakan **Pure HTML View** untuk mengelola data turnamen esports secara terstruktur. Aplikasi terhubung ke basis data MySQL `turnamen_esports_db` melalui **PDO (*PHP Data Objects*)** dengan *Prepared Statements* penuh untuk mencegah *SQL Injection*. Lapisan **View** dibuat 100% murni HTML (`.html`) tanpa tag `<?php ... ?>`, menggunakan placeholder `{{...}}` yang di-bind oleh **ViewModel** melalui `file_get_contents()` dan `str_replace()`, serta diamankan dengan `htmlspecialchars()` terhadap serangan XSS.

---

## 1. Desain dan Fungsi Program

**ArenaHub Esports** mengelola **6 entitas utama** yang saling berelasi dalam penyelenggaraan turnamen esports:

- **Game (`game`):** Mengelola data master judul game esports beserta genre-nya (misalnya *Valorant*, *Mobile Legends: Bang Bang*, *Dota 2*, *PUBG Mobile*).
- **Turnamen (`turnamen`):** Mengelola jadwal turnamen untuk masing-masing game, tanggal mulai, total hadiah (*prize pool*), serta status (`Pendaftaran`, `Berlangsung`, `Selesai`).
- **Tim (`tim`):** Mengelola daftar tim esports peserta beserta divisi game yang diikuti dan asal kota.
- **Pemain (`pemain`):** Mengelola data roster pemain (*nickname*, nama asli, dan *role*) yang tergabung dalam suatu tim.
- **Pendaftaran (`pendaftaran`):** Mengelola relasi pendaftaran tim ke turnamen tertentu lengkap dengan tanggal daftar dan status verifikasi (`Menunggu`, `Terverifikasi`, `Ditolak`).
- **Pertandingan (`pertandingan`):** Mengelola jadwal pertandingan antar dua tim (`Tim A` vs `Tim B`) dalam suatu turnamen, skor masing-masing tim, dan status pertandingan (`Terjadwal`, `Berlangsung`, `Selesai`).

### Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    GAME ||--o{ TURNAMEN : memiliki
    GAME ||--o{ TIM : diikuti
    TIM ||--o{ PEMAIN : beranggotakan
    TURNAMEN ||--o{ PENDAFTARAN : membuka
    TIM ||--o{ PENDAFTARAN : mendaftar
    TURNAMEN ||--o{ PERTANDINGAN : menjadwalkan
    TIM ||--o{ PERTANDINGAN : bertanding_sebagai_A
    TIM ||--o{ PERTANDINGAN : bertanding_sebagai_B

    GAME {
        int id PK
        varchar nama_game
        varchar genre
    }

    TURNAMEN {
        int id PK
        int id_game FK
        varchar nama_turnamen
        date tanggal_mulai
        int hadiah_total
        varchar status
    }

    TIM {
        int id PK
        int id_game FK
        varchar nama_tim
        varchar asal_kota
    }

    PEMAIN {
        int id PK
        int id_tim FK
        varchar nickname
        varchar nama_asli
        varchar role
    }

    PENDAFTARAN {
        int id PK
        int id_turnamen FK
        int id_tim FK
        date tanggal_daftar
        varchar status_verifikasi
    }

    PERTANDINGAN {
        int id PK
        int id_turnamen FK
        int id_tim_a FK
        int id_tim_b FK
        datetime jadwal
        int skor_a
        int skor_b
        varchar status
    }
```

### Diagram Arsitektur MVVM (Pure HTML View)

```mermaid
flowchart LR
    subgraph Browser ["Client / Browser"]
        User["Pengguna"]
    end

    subgraph EntryPoint ["Router / Entry Point"]
        Index["index.php\n(?entity=...&action=...)"]
    end

    subgraph MVVM ["Arsitektur MVVM PHP Native"]
        ViewModel["ViewModel\n(Game/Turnamen/Tim/Pemain/\nPendaftaran/PertandinganViewModel)\n- Format & Sanitasi (htmlspecialchars)\n- Data Binding (str_replace)"]
        Model["Model\n(Game/Turnamen/Tim/Pemain/\nPendaftaran/PertandinganModel)\n- PDO Prepared Statements\n- Operasi CRUD & JOIN"]
        View["Pure HTML View\n(Views/*.html + layout.html)\n- Bebas tag PHP\n- Placeholder {{...}}"]
    end

    subgraph Storage ["Basis Data"]
        MySQL[("MySQL\nturnamen_esports_db")]
    end

    User -->|HTTP GET / POST| Index
    Index -->|Panggil Aksi| ViewModel
    ViewModel -->|Ambil / Mutasi Data| Model
    Model -->|Query Prepared| MySQL
    MySQL -->|Hasil Query| Model
    Model -->|Array Data| ViewModel
    ViewModel -->|file_get_contents & str_replace| View
    View -->|HTML Utuh| ViewModel
    ViewModel -->|Respons Render| Index
    Index -->|Kirim Halaman Web| User
```

### Fitur Utama

- **CRUD Lengkap pada 6 Tabel:** Seluruh entitas (`game`, `turnamen`, `tim`, `pemain`, `pendaftaran`, `pertandingan`) mendukung *Create, Read, Update,* dan *Delete*.
- **Pure HTML View & Data Binding:** Seluruh berkas di `Views/*.html` murni HTML tanpa blok `<?php ... ?>`, menggunakan placeholder `{{...}}` yang di-bind oleh ViewModel via `file_get_contents()` dan `str_replace()`.
- **Keamanan XSS & SQL Injection:** Sanitasi output menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` di ViewModel dan 100% *PDO Prepared Statements* di Model.
- **Relasi Dropdown Otomatis:** Form entitas berelasi (`Turnamen`, `Tim`, `Pemain`, `Pendaftaran`, `Pertandingan`) otomatis mengisi `<select>` dari data tabel induknya.
- **Antarmuka Light Mode Bertema Esports:** Menggunakan `assets/style.css` dan ilustrasi vektor datar di `layout.html` dengan tata letak responsif, bilah navigasi aktif otomatis (`{{nav_*}}`), tombol aksi taktil, serta *badge* status berwarna pastel.

---

## 2. Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP 8.x Native (OOP dengan arsitektur MVVM tanpa framework)
- **Antarmuka (UI):** HTML5 Murni (*Pure HTML Template*) dan CSS3 kustom (`assets/style.css`)
- **Basis Data:** MySQL / MariaDB (`turnamen_esports_db`)
- **Akses Basis Data:** PDO (*PHP Data Objects*) dengan *Prepared Statements*
- **Web Server Lokal:** Apache & MySQL via XAMPP
- **Peramban Web:** Google Chrome / Microsoft Edge
- **Editor:** Visual Studio Code

---

## 3. Penjelasan Alur Program

1. **Inisialisasi & Routing (`project/index.php`):**
   - Membaca parameter `entity` (default `turnamen`) dan `action` (default `list`) dari URL.
   - Menginisialisasi Model dan ViewModel yang sesuai dengan `entity` tujuan.
2. **Alur Menampilkan Data (`action=list`):**
   - `index.php` memanggil `renderList()` pada ViewModel.
   - ViewModel mengambil data dari Model (`getAll()`), melakukan sanitasi `htmlspecialchars()`, merakit baris `<tr>...</tr>`, lalu mengganti placeholder `{{..._rows}}` pada template `*_list.html` dan `{{content}}` pada `layout.html`.
3. **Alur Tambah & Ubah Data (`action=add` / `action=edit` & `save` / `update`):**
   - Pada mode `add` atau `edit`, ViewModel memanggil `renderForm()`, mengisi opsi `<select>` dari Model relasi terkait, serta melakukan *pre-fill* nilai lama saat `edit`.
   - Saat form dikirim (`POST`), `index.php` meneruskan input ke method `add*()` atau `update*()` pada ViewModel, diteruskan ke Model, lalu melakukan *redirect* kembali ke halaman daftar (`list`).
4. **Alur Hapus Data (`action=delete`):**
   - Pengguna mengonfirmasi dialog `confirm()` pada tombol Hapus.
   - `index.php` memanggil `delete*($id)` pada ViewModel, menghapus baris di MySQL via Prepared Statement, lalu melakukan *redirect* ke halaman daftar.

---

## 4. Dokumentasi Demonstrasi

Rekaman layar (*screenrecord*) demonstrasi pengujian seluruh fitur CRUD pada keenam tabel beserta navigasi antarmuka tersedia pada folder `dokumentasi/`:

- **Video Rekaman Layar:** [dokumentasi/screenrecord-dokumentasi.mp4](dokumentasi/screenrecord-dokumentasi.mp4)

---

## 5. Struktur Project

```text
TP10DPBO2526/
├── project/
│   ├── assets/
│   │   └── style.css
│   ├── config/
│   │   └── database.php
│   ├── database/
│   │   └── turnamen_esports.sql
│   ├── Models/
│   │   ├── GameModel.php
│   │   ├── TurnamenModel.php
│   │   ├── TimModel.php
│   │   ├── PemainModel.php
│   │   ├── PendaftaranModel.php
│   │   └── PertandinganModel.php
│   ├── ViewModels/
│   │   ├── GameViewModel.php
│   │   ├── TurnamenViewModel.php
│   │   ├── TimViewModel.php
│   │   ├── PemainViewModel.php
│   │   ├── PendaftaranViewModel.php
│   │   └── PertandinganViewModel.php
│   ├── Views/
│   │   ├── layout.html
│   │   ├── game_list.html
│   │   ├── game_form.html
│   │   ├── turnamen_list.html
│   │   ├── turnamen_form.html
│   │   ├── tim_list.html
│   │   ├── tim_form.html
│   │   ├── pemain_list.html
│   │   ├── pemain_form.html
│   │   ├── pendaftaran_list.html
│   │   ├── pendaftaran_form.html
│   │   ├── pertandingan_list.html
│   │   └── pertandingan_form.html
│   └── index.php
├── dokumentasi/
│   └── screenrecord-dokumentasi.mp4
└── README.md
```

---

## 6. Penjelasan Class dan File

- **`project/index.php`:** *Entry point* dan router utama yang memetakan parameter `entity` dan `action` ke Model serta ViewModel yang sesuai.
- **`project/config/database.php`:** Menyediakan objek koneksi `$pdo` ke basis data `turnamen_esports_db` dengan `ERRMODE_EXCEPTION` dan `FETCH_ASSOC`.
- **`project/database/turnamen_esports.sql`:** Skrip SQL untuk membuat database, 6 tabel beserta 8 relasi *Foreign Key*, dan data awal (*seeding*).
- **`project/Models/*.php`:** Enam kelas Model (`GameModel`, `TurnamenModel`, `TimModel`, `PemainModel`, `PendaftaranModel`, `PertandinganModel`) yang mengeksekusi query CRUD dan `JOIN` menggunakan PDO Prepared Statements.
- **`project/ViewModels/*.php`:** Enam kelas ViewModel (`GameViewModel`, `TurnamenViewModel`, `TimViewModel`, `PemainViewModel`, `PendaftaranViewModel`, `PertandinganViewModel`) yang memformat data, merakit dropdown relasi, mengamankan output dengan `htmlspecialchars()`, dan mengikat data ke template HTML menggunakan `file_get_contents()` dan `str_replace()`.
- **`project/Views/*.html`:** Template HTML murni (*Pure HTML View*) berisi struktur daftar tabel, formulir input, dan `layout.html` dengan placeholder `{{...}}`.
- **`project/assets/style.css`:** Stylesheet eksternal untuk tampilan antarmuka tema esports yang responsif.

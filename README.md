# CI4 Project — Integrasi Template AdminLTE

**Nama:** Quina Salsabila
**NIM:** 25.230.0053
**Kelas:** 3P51
**Prodi:** Sistem Informasi
**Mata Kuliah:** Pemrograman Web 2

---

## Tentang

Proyek CodeIgniter 4 dengan template dashboard AdminLTE 3 yang dipisah menjadi
beberapa View modular (header, sidebar, topbar, footer, main) menggunakan fitur
View Layout `$this->renderSection()`.

Halaman yang tersedia:

| Halaman | URL | Keterangan |
|---|---|---|
| Dashboard | `/dashboard` | 4 kotak statistik + tabel jadwal kuliah |
| Profil Mahasiswa | `/profil` | Kartu profil + data mahasiswa |

Kedua halaman bisa dibuka tanpa mengetik `index.php` di URL.

---

## Struktur Penting

```
app/
├── Config/
│   ├── App.php                  → baseURL + indexPage = ''
│   └── Routes.php               → daftar rute
├── Controllers/
│   ├── Dashboard.php
│   └── Profil.php
└── Views/
    ├── layout/
    │   ├── header.php           → <head>, CSS
    │   ├── sidebar.php          → menu samping
    │   ├── topbar.php           → navbar atas + profil user
    │   ├── footer.php           → copyright + JS
    │   └── main.php             → kerangka + renderSection('content')
    ├── dashboard.php            → extends layout/main
    └── profil.php               → extends layout/main

public/assets/
├── css/adminlte.min.css
├── js/adminlte.min.js
├── img/                         → gambar + avatar
└── plugins/
    ├── jquery/
    ├── bootstrap/
    └── fontawesome-free/
```

---

## Cara Menjalankan

### Kalau baru clone dari GitHub

Folder `vendor/` tidak ikut di-commit. Jalankan sekali:

```bash
composer install
```

### 1. Cara cepat (bawaan CodeIgniter)

```bash
cd CI4_Project_25.230.0053
php spark serve
```

Buka **http://localhost:8080**

### 2. Lewat XAMPP

1. Salin folder proyek ke `xampp/htdocs/`
2. Start Apache
3. Buka **http://localhost/CI4_Project_25.230.0053/public/**

Kalau ingin URL tanpa folder `public`, arahkan DocumentRoot Apache ke folder `public`
atau gunakan berkas `.htaccess` yang sudah disediakan CodeIgniter.

---

## Catatan

- Aset AdminLTE disimpan lokal di `public/assets/`, tidak memakai CDN.
- Data pada halaman Profil masih statis dari Controller (`app/Controllers/Profil.php`),
  belum memakai database.
- Versi CodeIgniter: lihat `composer.json`.

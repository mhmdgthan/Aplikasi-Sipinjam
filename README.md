# 📦 SiPinjam — Sistem Peminjaman Barang

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white)

**Aplikasi web untuk mengelola peminjaman barang secara digital, efisien, dan terorganisir.**

Dibuat oleh **Muhammad Gathan Prayoga**

</div>

---

## 📋 Deskripsi

SiPinjam adalah aplikasi berbasis **Laravel** yang dirancang untuk memudahkan pengelolaan peminjaman barang. Sistem ini mendukung **2 role pengguna** yaitu Admin dan User (Peminjam) dengan hak akses yang berbeda.

---

## ✨ Fitur Utama

- 📊 **Dashboard Admin** dengan statistik peminjaman real-time
- 📦 **Manajemen Barang** — tambah, edit, hapus, dan cek stok barang
- 👥 **Manajemen Peminjam** — kelola data peminjam beserta riwayatnya
- 📝 **Manajemen Peminjaman** — catat, update status, dan kembalikan barang
- 📄 **Laporan Peminjaman** — filter berdasarkan periode dan status
- 🔐 **Sistem Role** — Admin dan User dengan akses berbeda
- 📋 **Riwayat Peminjaman** — user dapat melihat riwayat peminjaman sendiri
- ✅ **Validasi Stok** — sistem otomatis cek ketersediaan barang sebelum dipinjam

---

## 👥 Role Pengguna

| Role | Akses |
|------|-------|
| 👑 Admin | Kelola barang, peminjam, peminjaman, laporan, dan semua data |
| 👤 User | Daftar akun, lihat barang tersedia, ajukan peminjaman, lihat riwayat |

---

## 🛠️ Teknologi

| Kategori | Teknologi |
|----------|-----------|
| Framework | Laravel 11.x |
| Database | MySQL |
| Frontend | Tailwind CSS |
| Icons | Font Awesome 6.4 |
| Charts | Chart.js |

---

## 🚀 Cara Install & Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/mhmdgthan/web_peminjaman_barang.git
cd web_peminjaman_barang

# 2. Install dependencies
composer install
npm install

# 3. Salin file environment
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Sesuaikan konfigurasi database di file .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_peminjaman
DB_USERNAME=root
DB_PASSWORD=

# 6. Import database
# Import file db_peminjaman.sql ke MySQL menggunakan phpMyAdmin atau terminal:
mysql -u root -p db_peminjaman < db_peminjaman.sql

# 7. Jalankan migrasi untuk tabel users & sessions
php artisan migrate

# 8. Jalankan server
php artisan serve
```

Akses aplikasi di: `http://127.0.0.1:8000`

---

## 🔐 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@admin.com` | `password` |
| User | Daftar akun baru di halaman Register | — |

---

## 📁 Struktur Modul

```
├── Auth
│   ├── Login
│   └── Register (khusus User)
├── Admin
│   ├── Dashboard
│   ├── Manajemen Barang
│   ├── Manajemen Peminjam
│   ├── Manajemen Peminjaman
│   └── Laporan
└── User
    ├── Dashboard
    ├── Lihat Barang Tersedia
    ├── Ajukan Peminjaman
    └── Riwayat Peminjaman
```

---

## 📦 Kategori Barang

- Elektronik
- Alat Tulis
- Olahraga
- Laboratorium
- Lainnya

---

## 👤 Developer

**Muhammad Gathan Prayoga**

---

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran.

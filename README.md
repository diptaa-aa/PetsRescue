
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# PetRescue — Animal Rescue Platform

**PetRescue** adalah platform berbasis web yang dikembangkan untuk mendukung proses pelaporan dan penyebaran informasi mengenai hewan yang membutuhkan pertolongan.

Platform ini bertujuan mempermudah pengguna dalam melaporkan kejadian terkait hewan, menemukan informasi laporan, serta meningkatkan kepedulian masyarakat terhadap kesejahteraan hewan.

## ✨ Fitur Utama

### 1. User Authentication
- Registrasi akun pengguna.
- Login dan logout.
- Verifikasi akun menggunakan OTP melalui email.
- Pengelolaan profil pengguna.

### 2. Animal Reporting
- Membuat laporan hewan yang membutuhkan pertolongan.
- Mengunggah foto hewan.
- Menyimpan informasi dan deskripsi laporan.
- Mengelola informasi laporan hewan.

### 3. Map & Report Information
- Menampilkan lokasi laporan hewan melalui peta.
- Menampilkan daftar laporan hewan.
- Menampilkan informasi laporan yang telah terverifikasi.
- Mempermudah pengguna menemukan informasi lokasi kejadian.

### 4. User Profile
- Menampilkan informasi pengguna.
- Mengelola informasi profil.
- Mengakses informasi aktivitas pelaporan.

### 5. How It Works
- Menyediakan informasi mengenai cara kerja platform.
- Memberikan panduan kepada pengguna dalam menggunakan layanan PetRescue.

## 🛠️ Teknologi yang Digunakan

**Frontend:**
- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- Laravel Blade

**Backend:**
- PHP
- Laravel

**Database:**
- MySQL

**Development Tools:**
- Visual Studio Code
- Git & GitHub
- Composer
- Node.js & NPM

## 📂 Struktur Proyek

```text
PetRescue/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   └── migrations/
│
├── public/
│   └── assets/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── components/
│       ├── landing/
│       ├── home/
│       ├── auth/
│       ├── profile/
│       ├── report/
│       └── how-it-works/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── composer.json
├── package.json
└── README.md
```

*Struktur di atas merupakan gambaran direktori utama Laravel dan dapat berkembang sesuai implementasi proyek.*

## 🚀 Cara Menjalankan

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/PetsRescue.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd PetsRescue
```

### 3. Instal Dependensi Laravel

```bash
composer install
```

### 4. Instal Dependensi Frontend

```bash
npm install
```

### 5. Konfigurasi Environment

Salin file environment:

```bash
copy .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petsrescue
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Migrasi Database

```bash
php artisan migrate
```

### 8. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 🎨 UI/UX Design

PetRescue dikembangkan dengan memperhatikan kemudahan penggunaan dan pengalaman pengguna.

Beberapa prinsip desain yang diterapkan:

- Antarmuka modern dan responsif.
- Navigasi yang sederhana dan mudah dipahami.
- Penggunaan warna yang konsisten.
- Layout yang nyaman digunakan pada desktop maupun perangkat mobile.
- Komponen antarmuka yang dapat digunakan kembali.

## 🎯 Tujuan Pengembangan

PetRescue dikembangkan sebagai proyek pembelajaran dan penerapan pengembangan aplikasi web menggunakan Laravel.

Melalui proyek ini, pengembangan difokuskan pada penerapan:

- Frontend development menggunakan Laravel Blade dan Tailwind CSS.
- Backend application menggunakan Laravel.
- Database management menggunakan MySQL.
- Authentication dan email verification.
- Pengelolaan data laporan dan relasi database.
- Integrasi informasi lokasi melalui peta.
- Kolaborasi pengembangan menggunakan Git dan GitHub.

## 👨‍💻 Developer

**Pradipta**

Informatics Engineering Student | Aspiring Web Developer

GitHub: https://github.com/diptaa-aa

## Developer
- UI/Frontend dan Database                : Dipta
- Backend 1 (Akun, Admin, dan Audit)      : Tia
- Backend 2 (Laporan dan Bot Verifikasi)  : Wahyu
- Backend 3 (Relawan, Shelter, Peta, dan Notifikasi)  : Pandu

## Design UI/UX
Figma:
[https://www.figma.com/design/UI PetRescue](https://www.figma.com/design/c9lcfgVUvQF6WC3k4NPE47/PETS-RESCUE-UI?node-id=0-1&p=f&t=QxI6y0U9fi1KmYVf-0)
>>>>>>> 758931f73af969efcf82016ce36f15d3e6427e9a

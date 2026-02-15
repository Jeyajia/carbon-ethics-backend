# 🌿 Carbon Ethics - Backend API Service

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)

API Service ini dikembangkan sebagai bagian dari tantangan teknis untuk sistem manajemen produk konservasi lingkungan dan pemrosesan pesanan (checkout). Sistem ini dibangun menggunakan **Laravel 11** dan **Laravel Sanctum** untuk keamanan autentikasi.

---

## 🚀 Fitur Utama

* **Autentikasi Robust**: Registrasi, Login, dan Logout menggunakan Bearer Token (Laravel Sanctum).
* **Katalog Produk**: Manajemen data produk (Bibit Mangrove, Bakau, dll) dengan sistem status.
* **Sistem Pesanan (Order)**: Logika checkout otomatis yang menghitung total harga berdasarkan item yang dipilih.
* **Database Seeding**: Skrip otomatis untuk mengisi data awal user dan produk untuk keperluan testing.
* **Response JSON Standar**: Format API yang konsisten untuk memudahkan integrasi Frontend.

---

## 🛠️ Persyaratan Sistem

* PHP >= 8.2
* Composer
* MySQL / MariaDB
* Laravel 11

---

## 📥 Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan project di lingkungan lokal Anda:

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/Jeyajia/carbon-ethics-backend.git](https://github.com/Jeyajia/carbon-ethics-backend.git)
    cd carbon-ethics-backend
    ```

2.  **Instal Dependensi**
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda:
    ```bash
    cp .env.example .env
    ```

4.  **Generate App Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrasi & Seeding Database**
    Jalankan perintah ini untuk membuat tabel dan mengisi data awal (User & Produk):
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Jalankan Server**
    ```bash
    php artisan serve
    ```

---

## 🔑 Kredensial Testing (Default Seeder)

Anda dapat menggunakan akun berikut untuk menguji fitur yang membutuhkan autentikasi:

* **Email**: `admin@gmail.com`
* **Password**: `password123`

---

## 📋 Daftar Endpoint API

### 🔐 Autentikasi
| Method | Endpoint | Fungsi | Akses |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Daftar akun baru | Public |
| `POST` | `/api/login` | Masuk & dapatkan token | Public |
| `POST` | `/api/logout` | Keluar & hapus token | Bearer Token |

### 🌳 Produk
| Method | Endpoint | Fungsi | Akses |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/products` | Lihat semua produk | Public |
| `GET` | `/api/products/{id}` | Detail produk | Public |
| `POST` | `/api/products` | Tambah produk baru | Bearer Token |

### 🛒 Pesanan (Order)
| Method | Endpoint | Fungsi | Akses |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/orders` | Proses Checkout | Bearer Token |
| `GET` | `/api/orders` | Riwayat pesanan user | Bearer Token |

---

## 🧪 Cara Testing Order (Postman)

Untuk melakukan pemesanan, kirimkan request `POST` ke `/api/orders` dengan struktur body sebagai berikut:

```json
{
    "items": [
        {
            "product_id": 1,
            "qty": 5
        }
    ]
}
```

Developer
Jeahan Fitria Goenadiningrat

© 2026 Carbon Ethics Backend Project.

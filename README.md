# Spendly Backend

## Deskripsi

Spendly Backend merupakan RESTful API yang dikembangkan menggunakan Laravel sebagai backend dari aplikasi **Spendly**, yaitu aplikasi manajemen keuangan pribadi (Personal Finance).

Backend ini bertanggung jawab dalam proses autentikasi pengguna, pengelolaan wallet, kategori, transaksi, dashboard, serta penyediaan data statistik yang digunakan oleh aplikasi Flutter.

---

## Teknologi

- PHP 8.x
- Laravel 12
- MySQL
- JWT Authentication
- Eloquent ORM

---

## Fitur

### Authentication

- Register
- Login
- Logout
- Refresh Token
- Get Authenticated User

### Dashboard

- Total Balance
- Total Income
- Total Expense
- Recent Transactions
- Monthly Summary

### Wallet

- Get Wallets
- Create Wallet
- Update Wallet
- Delete Wallet

### Category

- Default Categories
- Get Categories
- Create Category
- Update Category
- Delete Category

### Transaction

- Get Transactions
- Create Transaction
- Update Transaction
- Delete Transaction
- Filter Transactions

### Statistics

- Monthly Income vs Expense

---

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
│
├── Models/
│
database/
├── migrations/
├── seeders/
│
routes/
└── api.php
```

---

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
```

Masuk ke folder project.

```bash
cd spendly_backend
```

---

### 2. Install Dependency

```bash
composer install
```

---

### 3. Konfigurasi Environment

Salin file `.env`.

```bash
cp .env.example .env
```

---

### 4. Generate Application Key

```bash
php artisan key:generate
```

---

### 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

---

### 6. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spendly
DB_USERNAME=root
DB_PASSWORD=
```

---

### 7. Migrasi Database

```bash
php artisan migrate
```

---

### 8. Jalankan Seeder

```bash
php artisan db:seed
```

Seeder akan membuat kategori bawaan untuk setiap pengguna.

---

### 9. Jalankan Server

```bash
php artisan serve
```

Server akan berjalan pada:

```
http://127.0.0.1:8000
```

---

## Base URL API

```
http://127.0.0.1:8000/api
```

---

## Endpoint

### Authentication

| Method | Endpoint |
|---------|----------|
| POST | /register |
| POST | /login |
| POST | /logout |
| POST | /refresh |
| GET | /me |

### Dashboard

| Method | Endpoint |
|---------|----------|
| GET | /dashboard |

### Wallet

| Method | Endpoint |
|---------|----------|
| GET | /wallets |
| POST | /wallets |
| GET | /wallets/{id} |
| PUT | /wallets/{id} |
| DELETE | /wallets/{id} |

### Category

| Method | Endpoint |
|---------|----------|
| GET | /categories |
| POST | /categories |
| GET | /categories/{id} |
| PUT | /categories/{id} |
| DELETE | /categories/{id} |

### Transaction

| Method | Endpoint |
|---------|----------|
| GET | /transactions |
| POST | /transactions |
| GET | /transactions/{id} |
| PUT | /transactions/{id} |
| DELETE | /transactions/{id} |

### Statistics

| Method | Endpoint |
|---------|----------|
| GET | /statistics/monthly |

---

## Integrasi

Backend ini digunakan oleh aplikasi **Spendly Frontend** yang dikembangkan menggunakan Flutter. Seluruh komunikasi dilakukan melalui REST API dengan autentikasi JWT.

---

## Developer

Rachel Anastasya Maharani B.

Program Studi Teknik Informatika

Universitas Dipa Makassar

---

## Lisensi

Project ini dikembangkan untuk keperluan akademik sebagai bagian dari tugas akhir/proyek perkuliahan dan tidak diperuntukkan untuk penggunaan komersial.
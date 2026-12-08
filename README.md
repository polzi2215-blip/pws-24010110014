# REST API Wilayah - City dan District

## Identitas Mahasiswa

- **Nama:** M. SAIFUL AZIZI
- **NIM:** 24010110014
- **Nomor Provinsi:** 15
- **Provinsi:** Jawa Timur

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 14

Rumus: (14 mod 38) + 1 = 15

Provinsi nomor 15 adalah Jawa Timur.

## Teknologi

- Laravel
- PHP
- MySQL
- REST API
- Postman

## Daftar Endpoint

### Province

| Method | Endpoint |
|---|---|
| GET | `/api/provinces` |
| POST | `/api/provinces` |
| GET | `/api/provinces/{province}` |
| PUT/PATCH | `/api/provinces/{province}` |
| DELETE | `/api/provinces/{province}` |

### City

| Method | Endpoint |
|---|---|
| GET | `/api/cities` |
| GET | `/api/provinces/{province}/cities` |
| GET | `/api/cities/{city}` |
| POST | `/api/cities` |
| PUT/PATCH | `/api/cities/{city}` |
| DELETE | `/api/cities/{city}` |

### District

| Method | Endpoint |
|---|---|
| GET | `/api/districts` |
| GET | `/api/cities/{city}/districts` |
| GET | `/api/districts/{district}` |
| POST | `/api/districts` |
| PUT/PATCH | `/api/districts/{district}` |
| DELETE | `/api/districts/{district}` |

## Fitur

- CRUD Province, City, dan District.
- Validasi data menggunakan Form Request.
- Pagination 10 data.
- Relasi Province, City, dan District.
- Soft Delete.
- Pencegahan penghapusan data induk yang masih memiliki data anak.

## Cara Menjalankan

1. Jalankan MySQL.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan serve`.

## Catatan

File `.env` dan folder `vendor` tidak disertakan dalam repository.
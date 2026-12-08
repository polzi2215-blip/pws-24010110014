# REST API Wilayah - City dan District

REST API untuk pengelolaan data wilayah Indonesia menggunakan Laravel. Proyek ini mencakup pengelolaan Province, City, dan District dengan relasi antarwilayah.

## 1. Identitas Mahasiswa

- **Nama:** M. SAIFUL AZIZI
- **NIM:** 24010110014
- **Nomor Provinsi:** 15
- **Provinsi:** Jawa Timur

## 2. Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 14.

Rumus:

`(14 mod 38) + 1 = 15`

Berdasarkan hasil perhitungan, nomor provinsi adalah 15, yaitu Jawa Timur.

## 3. Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- REST API
- Postman
- Git dan GitHub

## 4. Daftar Endpoint API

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

## 5. Fitur Sistem

- CRUD Province, City, dan District.
- Validasi input menggunakan Form Request.
- Pagination sebanyak 10 data.
- Relasi Province memiliki banyak City.
- Relasi City memiliki banyak District.
- Menampilkan data relasi menggunakan API Resource.
- Soft Delete untuk penghapusan data.
- Mencegah penghapusan Province yang masih memiliki City.
- Mencegah penghapusan City yang masih memiliki District.
- Validasi kode wilayah agar tidak duplikat.

## 6. Struktur Database

### Tabel provinces
Menyimpan informasi provinsi.

### Tabel cities
Menyimpan informasi kota atau kabupaten dan memiliki relasi ke tabel provinces melalui `province_id`.

### Tabel districts
Menyimpan informasi kecamatan dan memiliki relasi ke tabel cities melalui `city_id`.

Relasi database:

`Province → City → District`

## 7. Validasi dan HTTP Response

| Status HTTP | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 204 | Data berhasil dihapus |
| 404 | Data tidak ditemukan |
| 409 | Data tidak dapat dihapus karena masih memiliki data anak |
| 422 | Validasi input gagal |

## 8. Pengujian API

Pengujian endpoint dilakukan menggunakan Postman.

Pengujian meliputi:

- Menampilkan seluruh data.
- Menampilkan detail data berdasarkan ID.
- Menambahkan data baru.
- Menguji kode yang duplikat.
- Menguji ID relasi yang tidak valid.
- Memperbarui data menggunakan PUT dan PATCH.
- Menghapus data menggunakan Soft Delete.
- Menguji pencegahan penghapusan data induk yang masih memiliki data anak.

## 9. Cara Menjalankan Project

1. Jalankan MySQL melalui XAMPP.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database pada `.env`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan serve`.

API dapat diakses melalui:

`http://127.0.0.1:8000/api`

## 10. Repository GitHub

Repository project:

https://github.com/polzi2215-blip/pws-24010110014

## 11. Catatan

- File `.env` tidak disertakan dalam repository.
- Folder `vendor` tidak disertakan dalam repository.
- Folder `node_modules` tidak disertakan dalam repository.
- Gunakan `.env.example` sebagai panduan konfigurasi database.
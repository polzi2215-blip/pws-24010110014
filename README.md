## 12. Tugas 3 – Autentikasi JWT dan Hak Akses

Tugas 3 menerapkan autentikasi menggunakan JSON Web Token (JWT) dan pembatasan hak akses berdasarkan tiga peran pengguna, yaitu admin, operator, dan user.

### 12.1 Akun Pengujian

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | Admin |
| operator@example.com | operator123 | Operator |
| user@example.com | user123 | User |

### 12.2 Hak Akses Pengguna

| Endpoint | Tanpa Token | User | Operator | Admin |
|---|---|---|---|---|
| GET Province, City, District | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE Province | 401 | 403 | 403 | Diizinkan |
| POST, PUT, PATCH, DELETE City dan District | 401 | 403 | Diizinkan | Diizinkan |
| POST Restore City dan District | 401 | 403 | 403 | Diizinkan |

### 12.3 Gate dan Middleware

| Gate | Hak Akses |
|---|---|
| manage-provinces | Admin |
| manage-regions | Admin dan Operator |
| restore-regions | Admin |

Semua endpoint City dan District dilindungi menggunakan middleware `auth:api`.

### 12.4 Endpoint Restore

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/cities/{id}/restore` | Memulihkan City |
| POST | `/api/districts/{id}/restore` | Memulihkan District |

Endpoint restore hanya dapat digunakan oleh Admin.

### 12.5 Respons Restore Berhasil (200)

Contoh respons pemulihan City:

```json
{
    "data": {
        "id": 6,
        "province_id": 1,
        "code": "99.99",
        "name": "Kota Uji"
    }
}
```

### 12.6 Respons Restore Ditolak (409)

Jika Province induk sudah dihapus:

```json
{
    "message": "Province is deleted."
}
```

Jika City induk sudah dihapus:

```json
{
    "message": "City is deleted."
}
```

### 12.7 Pengujian Hak Akses

Pengujian dilakukan menggunakan Postman dengan hasil berikut:

| Pengujian | Hasil |
|---|---|
| User membaca City | 200 OK |
| User menambah City | 403 Forbidden |
| Operator menambah City | 201 Created |
| Operator menghapus City | 204 No Content |
| Operator menambah Province | 403 Forbidden |
| Operator mengubah Province | 403 Forbidden |
| Operator melakukan restore | 403 Forbidden |
| Admin menambah Province | 201 Created |
| Admin mengubah Province | 200 OK |
| Admin menambah City | 201 Created |
| Admin menambah District | 201 Created |
| Restore District ketika City terhapus | 409 Conflict |
| Restore City ketika Province terhapus | 409 Conflict |

### 12.8 Kesimpulan

Sistem REST API Wilayah telah menerapkan autentikasi JWT dan otorisasi berdasarkan peran pengguna. Admin memiliki akses penuh, Operator dapat mengelola City dan District, sedangkan User hanya dapat membaca data. Fitur restore hanya tersedia untuk Admin dan memeriksa kondisi data induk sebelum pemulihan dilakukan.
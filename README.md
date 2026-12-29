## 12. Tugas 3 – Autentikasi JWT dan Hak Akses

Tugas 3 menerapkan autentikasi menggunakan JSON Web Token (JWT) dan pembatasan hak akses berdasarkan tiga peran pengguna, yaitu admin, operator, dan user.

Tujuan implementasi ini adalah mengamankan seluruh endpoint City dan District serta menyediakan fitur pemulihan data yang telah dihapus (Restore) khusus untuk Admin.

### 12.1 Akun Pengujian

Sistem menyediakan tiga akun pengujian:

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | Admin |
| operator@example.com | operator123 | Operator |
| user@example.com | user123 | User |

### 12.2 Hak Akses Pengguna

Berikut tabel pembagian hak akses berdasarkan role:

| Endpoint | Tanpa Token | User | Operator | Admin |
|---|---|---|---|---|
| GET Province, City, District | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE Province | 401 | 403 | 403 | Diizinkan |
| POST, PUT, PATCH, DELETE City dan District | 401 | 403 | Diizinkan | Diizinkan |
| POST Restore City dan District | 401 | 403 | 403 | Diizinkan |

Keterangan:
- 200: Request berhasil.
- 401: Belum melakukan autentikasi.
- 403: Tidak memiliki hak akses.

### 12.3 Gate dan Middleware

Pembatasan hak akses menggunakan Gate Laravel yang didaftarkan pada `AppServiceProvider.php`.

| Gate | Hak Akses | Fungsi |
|---|---|---|
| manage-provinces | Admin | Mengelola Province |
| manage-regions | Admin dan Operator | Mengelola City dan District |
| restore-regions | Admin | Memulihkan City dan District |

Semua endpoint City dan District dilindungi menggunakan middleware `auth:api`.

Middleware `can:` digunakan untuk membatasi operasi berdasarkan hak akses pengguna.

### 12.4 Endpoint Restore

Sistem menyediakan dua endpoint untuk memulihkan data yang telah dihapus.

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/cities/{id}/restore` | Memulihkan data City |
| POST | `/api/districts/{id}/restore` | Memulihkan data District |

Endpoint restore hanya dapat digunakan oleh pengguna dengan role Admin.

### 12.5 Respons Restore Berhasil (200)

Contoh respons ketika Admin berhasil memulihkan data City:

```json
{
    "data": {
        "id": 10,
        "province_id": 15,
        "code": "97.01",
        "name": "Kota Uji Restore"
    }
}
```

Status HTTP: `200 OK`.

### 12.6 Respons Restore Ditolak (409)

Sistem akan menolak pemulihan data apabila data induknya sudah dihapus.

**A. Province induk City sudah dihapus**

```json
{
    "message": "Province is deleted."
}
```

Status HTTP: `409 Conflict`.

**B. City induk District sudah dihapus**

```json
{
    "message": "City is deleted."
}
```

Status HTTP: `409 Conflict`.

### 12.7 Status Respons Restore

| Kondisi | HTTP Status | Pesan Respons |
|---|---|---|
| Restore berhasil | 200 | Data berhasil dipulihkan |
| Tanpa token | 401 | Unauthenticated. |
| Token tidak valid | 401 | Unauthenticated. |
| User mencoba restore | 403 | This action is unauthorized. |
| Operator mencoba restore | 403 | This action is unauthorized. |
| Data tidak ditemukan | 404 | Data not found. |
| Data masih aktif | 404 | Data not found. |
| Province induk City terhapus | 409 | Province is deleted. |
| City induk District terhapus | 409 | City is deleted. |

### 12.8 Pengujian Hak Akses

Pengujian dilakukan menggunakan Postman dengan akun Admin, Operator, dan User.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | User membaca City | 200 OK |
| 2 | User menambah City | 403 Forbidden |
| 3 | Operator menambah City | 201 Created |
| 4 | Operator menghapus City | 204 No Content |
| 5 | Operator menambah Province | 403 Forbidden |
| 6 | Operator mengubah Province | 403 Forbidden |
| 7 | Operator melakukan restore City/District | 403 Forbidden |
| 8 | Admin menambah Province | 201 Created |
| 9 | Admin mengubah Province | 200 OK |
| 10 | Admin menghapus Province | 204 No Content |
| 11 | Admin menambah City | 201 Created |
| 12 | Admin menambah District | 201 Created |
| 13 | Restore District ketika City terhapus | 409 Conflict |
| 14 | Restore City ketika Province terhapus | 409 Conflict |

### 12.9 Kesimpulan

Sistem REST API Wilayah telah menerapkan autentikasi JWT dan otorisasi berdasarkan peran pengguna.

Pembagian hak akses terdiri dari:
- **Admin:** Memiliki hak untuk mengelola Province, City, dan District serta memulihkan data yang telah dihapus.
- **Operator:** Dapat mengelola City dan District, tetapi tidak dapat mengelola Province maupun melakukan restore.
- **User:** Hanya dapat membaca data Province, City, dan District.

Fitur restore dilengkapi pemeriksaan data induk untuk mencegah pemulihan data yang memiliki relasi dengan data induk yang sudah dihapus.

Dengan implementasi ini, keamanan API dan pembatasan hak akses berdasarkan peran pengguna telah diterapkan sesuai kebutuhan Tugas 3.
## 13. Tugas 4 – Audit Log, Dokumentasi, dan Pengujian Otomatis API Wilayah

Tugas 4 mengembangkan REST API Wilayah dengan menambahkan fitur Audit Log, dokumentasi API menggunakan Laravel Scramble, serta pengujian otomatis.

### 13.1 Audit Log

Audit Log digunakan untuk mencatat aktivitas perubahan data pada Province, City, dan District.

Aktivitas yang dicatat:
- `created`: Data baru dibuat.
- `updated`: Data diperbarui.
- `deleted`: Data dihapus.
- `restored`: Data dipulihkan.

Audit Log menggunakan channel `audit` dengan driver daily dan format JSON.

Lokasi penyimpanan: `storage/logs/audit.log`

### 13.2 Struktur Informasi Audit Log

| Field | Keterangan |
|---|---|
| message | Jenis aktivitas dan nama entitas |
| user_id | ID pengguna yang melakukan aktivitas |
| id | ID data yang mengalami perubahan |
| changes | Nilai lama dan nilai baru |

Contoh Audit Log:

```json
{
    "message": "city.updated",
    "context": {
        "user_id": null,
        "id": 1,
        "changes": {
            "name": {
                "old": "Mataram",
                "new": "Kota Mataram"
            }
        }
    }

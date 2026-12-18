# FacilityCare
### Sistem Informasi Pengelolaan dan Pemantauan Kondisi Fasilitas Berbasis Web

FacilityCare adalah aplikasi berbasis web yang digunakan untuk mengelola dan memantau kondisi fasilitas agar data fasilitas lebih mudah dicatat, diperbarui, dan dipantau.

## Fitur Aplikasi
- Dashboard informasi jumlah fasilitas.
- Menambahkan data fasilitas.
- Mengedit data fasilitas.
- Menghapus data fasilitas.
- Mencari fasilitas berdasarkan nama atau lokasi.
- Menampilkan kondisi fasilitas: Baik, Rusak, dan Perbaikan.

## Teknologi yang Digunakan
- HTML dan CSS
- PHP 8.2
- MySQL 8.0
- Apache Web Server
- Docker dan Docker Compose

## Arsitektur Sistem
FacilityCare menggunakan dua layanan utama:
1. **Web Server:** menjalankan aplikasi PHP menggunakan Apache.
2. **Database Server:** menyimpan data fasilitas menggunakan MySQL.

Kedua layanan dijalankan menggunakan Docker Compose.

## Struktur Folder
```text
FacilityCare/
├── app/
│   ├── index.php
│   └── db.php
├── database/
│   └── init.sql
├── Dockerfile
├── docker-compose.yml
├── .gitignore
└── README.md
```

## Cara Menjalankan Aplikasi

### 1. Persiapan
Pastikan Docker Desktop sudah terpasang dan berjalan.

### 2. Konfigurasi Database
Buat file `.env` di folder utama proyek dengan isi:

```env
MYSQL_ROOT_PASSWORD=GantiDenganPasswordKamu
MYSQL_DATABASE=facilitycare
```

Ganti password contoh tersebut dengan password milik sendiri.

### 3. Menjalankan Aplikasi
Buka terminal pada folder FacilityCare, kemudian jalankan:

```bash
docker compose up --build -d
```

### 4. Membuka Aplikasi
Buka browser dan akses:

http://localhost:8080

### 5. Menghentikan Aplikasi
Jalankan perintah:

```bash
docker compose down
```

Perintah tersebut tidak menghapus volume database.

## Docker Hub
Image aplikasi tersedia di:

https://hub.docker.com/r/suci2006/facilitycare

Versi image: `1.1`

## GitHub
Repository proyek:

https://github.com/suciandaka06-cell/FacilityCare

---

**FacilityCare — Memudahkan Pengelolaan dan Pemantauan Fasilitas.**

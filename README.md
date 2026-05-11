# Praktikum ETL Data Warehouse (PHP + MySQL + Docker)

Project praktikum ETL (Extract, Transform, Load) sederhana untuk data warehouse penjualan menggunakan:
- PHP 8.3 (Apache)
- MySQL 8.0
- Chart.js
- Docker Compose

OLTP dan OLAP berada dalam satu database tanpa normalisasi.

## Fitur

- Proses ETL lengkap melalui antarmuka web:
  1. **Extract** – memindahkan data dari tabel `transaksi` ke tabel `staging_penjualan`
  2. **Transform** – menampilkan hasil transformasi (agregasi per bulan, tahun, produk, kota)
  3. **Load** – memuat data hasil transformasi ke tabel `fact_penjualan`
  4. **Dashboard** – grafik penjualan bulanan (bar chart menggunakan Chart.js)
- Seed data otomatis saat container MySQL pertama kali dibuat

## Struktur Project

| File | Deskripsi |
|---|---|
| `index.php` | Halaman utama, menu navigasi proses ETL |
| `koneksi.php` | Koneksi database (mysqli) |
| `extract.php` | Proses Extract: transaksi → staging_penjualan |
| `transform.php` | Proses Transform: menampilkan hasil agregasi dari staging |
| `load.php` | Proses Load: staging_penjualan → fact_penjualan |
| `dashboard.php` | Dashboard grafik penjualan bulanan |
| `init.sql` | Schema + dummy data MySQL |
| `.env` | Konfigurasi database |
| `Dockerfile` | Image PHP Apache + extension `pdo_mysql` dan `mysqli` |
| `docker-compose.yml` | Orkestrasi service app dan MySQL |

## Tabel Database

- **`transaksi`** – Data OLTP (sumber data mentah)
- **`staging_penjualan`** – Tabel staging untuk proses ETL
- **`fact_penjualan`** – Tabel fact data warehouse (hasil akhir)

## Prasyarat

- Docker
- Docker Compose

## Menjalankan Project

1. Clone atau masuk ke folder project.

2. Buat file `.env` (jika belum ada):

   ```
   DB_NAME=dw7
   DB_USER=mysqluser
   DB_PASSWORD=secret
   ```

3. Jalankan stack:

   ```bash
   sudo docker compose up -d --build
   ```

4. Buka halaman utama:

   ```
   http://localhost:8000
   ```

5. Jalankan proses ETL secara berurutan melalui menu di halaman utama:
   - Klik **Jalankan EXTRACT**
   - Klik **Lihat TRANSFORM**
   - Klik **Jalankan LOAD**
   - Klik **Dashboard** untuk melihat grafik

## Konfigurasi Environment

File `.env`:

| Variable | Default | Keterangan |
|---|---|---|
| `DB_NAME` | `dw7` | Nama database |
| `DB_USER` | `mysqluser` | User database |
| `DB_PASSWORD` | `secret` | Password database |

Port MySQL di host dipublish ke `3306` (`3306:3306`).

## Reset Database (Re-seed)

Jika data berubah atau ingin inisialisasi ulang:

```bash
sudo docker compose down -v
sudo docker compose up -d --build
```

Perintah `down -v` akan menghapus volume MySQL sehingga `init.sql` dieksekusi ulang.

## Verifikasi Tabel

Untuk cek tabel sudah terbentuk:

```bash
sudo docker compose exec mysql mysql -u mysqluser -psecret dw7 -e "SHOW TABLES;"
```

Tabel yang diharapkan:
- `transaksi`
- `staging_penjualan`
- `fact_penjualan`

## Troubleshooting

1. **Error `Class "mysqli" not found`**
   - Pastikan Dockerfile menginstall extension `mysqli`
   - Rebuild image: `sudo docker compose up -d --build`

2. **Public Key Retrieval is not allowed (DBeaver)**
   - Pada DBeaver, buka **Driver properties** → set `allowPublicKeyRetrieval` = `true`
   - Atau pastikan `docker-compose.yml` memiliki `command: --default-authentication-plugin=mysql_native_password`

3. **Container `dw7-mysql` unhealthy**
   - Cek log:
     ```bash
     sudo docker compose logs mysql --tail=200
     ```

4. **Port 8000 atau 3306 bentrok**
   - Ubah mapping port pada `docker-compose.yml`, contoh `8080:80` atau `3307:3306`

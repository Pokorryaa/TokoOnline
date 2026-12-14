# TokoKita — Toko Online Sederhana

Aplikasi toko online berbasis **Laravel** untuk kebutuhan tugas/proyek pemrograman web. Menyediakan katalog produk, keranjang, checkout, riwayat pesanan, konfirmasi pembayaran, serta panel admin untuk mengelola produk, kategori, dan pesanan.

**Penulis:** Anggi Arya Wiguna

---

## Deskripsi Aplikasi

TokoKita adalah aplikasi e-commerce sederhana yang memungkinkan pelanggan melihat katalog produk, mencari dan memfilter produk berdasarkan kategori, menambahkan produk ke keranjang, melakukan checkout, serta memantau status pesanan. Pelanggan juga dapat mengonfirmasi pembayaran dengan mengunggah bukti transfer.

Admin memiliki panel khusus untuk mengelola data produk dan kategori, memverifikasi pembayaran, serta memperbarui status pesanan (diproses, dikirim, selesai, atau dibatalkan).

## Fitur

### Pelanggan

- Katalog produk dengan pencarian, filter kategori, dan pengurutan harga/nama.
- Halaman detail produk.
- Keranjang belanja (tambah, ubah jumlah, hapus, kosongkan).
- Checkout dengan data penerima dan metode pembayaran.
- Riwayat dan detail pesanan.
- Konfirmasi pembayaran dengan unggah bukti transfer.
- Pembatalan pesanan.
- Registrasi dan login.

### Admin

- Dashboard ringkasan toko.
- CRUD produk (tambah, edit, hapus, aktif/nonaktif).
- CRUD kategori.
- Daftar dan detail pesanan.
- Verifikasi/tolak pembayaran.
- Perubahan status pesanan.

## Teknologi

| Komponen     | Versi                    |
| ------------ | ------------------------ |
| PHP          | 8.3+ (diuji pada 8.4)    |
| Laravel      | 13.x                     |
| Tailwind CSS | 4.x                      |
| Vite         | 8.x                      |
| Database     | SQLite (default) / MySQL |

## Kebutuhan Sistem

- PHP **8.3** atau lebih baru
- Composer
- Node.js dan npm
- SQLite (bawaan PHP) atau MySQL

## Langkah Instalasi

1. **Clone repository**

    ```bash
    git clone https://github.com/Pokorryaa/TokoOnline.git
    cd TokoOnline
    ```

2. **Install dependency PHP**

    ```bash
    composer install
    ```

3. **Siapkan file environment**

    ```bash
    copy .env.example .env
    ```

    Di Linux/macOS:

    ```bash
    cp .env.example .env
    ```

4. **Generate application key**

    ```bash
    php artisan key:generate
    ```

5. **Konfigurasi database**

    Secara default aplikasi memakai SQLite. Buat file database jika belum ada:

    ```bash
    type nul > database\database.sqlite
    ```

    Di Linux/macOS:

    ```bash
    touch database/database.sqlite
    ```

    Jika ingin memakai MySQL, ubah bagian berikut pada `.env`:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=toko_online
    DB_USERNAME=root
    DB_PASSWORD=
    ```

6. **Jalankan migrasi dan seeder**

    ```bash
    php artisan migrate --seed
    ```

    Seeder akan membuat kategori, produk contoh, pesanan demo, serta akun admin dan pelanggan.

7. **Install dependency frontend dan build asset**

    ```bash
    npm install
    npm run build
    ```

    Untuk development, gunakan `npm run dev` agar perubahan Tailwind langsung ter-reload.

8. **Jalankan aplikasi**

    ```bash
    php artisan serve
    ```

    Buka `http://127.0.0.1:8000`.

    Jika memakai Laragon, akses melalui `http://localhost/TokoOnline/public` (sesuaikan dengan lokasi folder).

## Akun Login Contoh

| Role      | Email             | Password       | Akses    |
| --------- | ----------------- | -------------- | -------- |
| Admin     | `admin@toko.test` | `admin123`     | `/admin` |
| Pelanggan | `budi@mail.test`  | `pelanggan123` | `/`      |

Akun di atas dibuat otomatis oleh `DatabaseSeeder`. Ganti password jika aplikasi dipakai di lingkungan publik.

## Halaman Utama

| Halaman         | URL              |
| --------------- | ---------------- |
| Katalog produk  | `/`              |
| Detail produk   | `/produk/{slug}` |
| Keranjang       | `/keranjang`     |
| Checkout        | `/checkout`      |
| Riwayat pesanan | `/pesanan`       |
| Login           | `/masuk`         |
| Registrasi      | `/daftar`        |
| Panel admin     | `/admin`         |

## Menjalankan Test

```bash
php artisan test
```

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran. Silakan gunakan dan modifikasi sesuai kebutuhan.

--

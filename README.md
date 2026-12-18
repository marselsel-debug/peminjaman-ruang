## Peminjaman Ruang Rapat

Aplikasi Laravel untuk mengajukan dan mengelola peminjaman ruang rapat, melihat jadwal, serta mengelola persetujuan dan data ruangan.

### Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm

### Menjalankan secara lokal

1. Salin `.env.example` menjadi `.env`.
2. Buat berkas kosong `database/database.sqlite`.
3. Isi `ADMIN_PASSWORD` di `.env` dengan kata sandi yang kuat. Sesuaikan `ADMIN_EMAIL` bila perlu.
4. Jalankan:

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   npm install
   npm run build
   php artisan serve
   ```

Buka `http://127.0.0.1:8000`. Jangan masukkan `.env`, kata sandi, atau basis data lokal ke Git.

### Pengujian

```sh
php artisan test
```

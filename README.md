# API Sistem Pembelian Toko Elektronik

## Penjelasan Project
API Sistem Pembelian Toko Elektronik adalah layanan backend berbasis REST API (Laravel 12, PHP 8.4+) yang mengelola katalog produk elektronik (laptop, smartphone, TV, audio, aksesoris), proses checkout, pembayaran, dan status pesanan. Aplikasi ini tidak memiliki tampilan, hanya menyediakan data berformat JSON.

Untuk siapa:
- Pemilik atau admin toko elektronik, yang membutuhkan sistem untuk mencatat produk, stok, dan pesanan pelanggan.
- Developer frontend atau aplikasi mobile, yang bisa menghubungkan antarmuka toko online ke API ini.
- Pelanggan toko, sebagai pengguna akhir yang melakukan pembelian lewat aplikasi yang memakai API ini.

Masalah yang diselesaikan:
- Stok otomatis dan aman
- Perhitungan pembayaran otomatis
- Alur status pesanan yang terkontrol
- Pesan error yang jelas

Penerapan OOP: pewarisan (`BaseRepository`, `StoreException`), komposisi (`Order` dan `OrderItem`, `OrderService`), interface (`PaymentProcessorInterface`), enum berperilaku (`OrderStatus`, `PaymentMethod`), custom exception yang membawa data, serta Repository Pattern dengan Dependency Injection lewat constructor.

## Instalasi
1. Clone repository:
   ```bash
   git clone <https://github.com/I-Gede-Ardhika/Tugas-Besar_Praktikum-PBO-A_Kelompok-5>
   cd <Tugas-Besar_Praktikum-PBO-A_Kelompok-5>
   ```
2. Pastikan PHP 8.4+, Composer, dan MySQL sudah terpasang (ekstensi `pdo_mysql` aktif).
3. Install dependency:
   ```bash
   composer install
   ```
4. Salin file environment dan buat app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Buat database MySQL(Phpmyadmin):
   ```sql
   CREATE DATABASE toko_elektronik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
6. Atur koneksi database di `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toko_elektronik
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Pastikan `bootstrap/app.php` memuat route API dan respons error JSON:
   ```php
   ->withRouting(
       web: __DIR__.'/../routes/web.php',
       api: __DIR__.'/../routes/api.php',
       commands: __DIR__.'/../routes/console.php',
       health: '/up',
   )
   ->withExceptions(function (Exceptions $exceptions): void {
       $exceptions->shouldRenderJsonWhen(fn () => true);
   })
   ```
8. Jalankan migrasi dan seeder:
   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   ```
9. Jalankan server:
   ```bash
   php artisan serve
   ```
   API tersedia di `http://localhost:8000/api`.
10. (Opsional) Jalankan unit test (10 test):
    ```bash
    php artisan test
    ```

## Alur Penggunaan
1. Thunder Client → tab Env → New Environment, Tambahkan variabel base_url dengan nilai http://127.0.0.1:8000/api dan set value ke 1
2. Thunder Client → Klik New Request Pilih method dan isi URL → Tab Headers, tambahkan: Accept = application/json.
1. Akses endpoint `GET /api/products` untuk melihat daftar produk beserta stok dan harganya.
2. Akses endpoint `GET /api/products/{id}` untuk melihat detail satu produk.
3. (Opsional) Akses endpoint `POST /api/products` untuk menambah produk baru.
4. Akses endpoint `POST /api/orders` dengan `customer_id`, `payment_method` (`bank_transfer` / `ewallet` / `cod`), dan daftar `items` untuk membuat pesanan. Stok berkurang otomatis. Pesanan Transfer Bank dan E-Wallet langsung berstatus `paid`, sedangkan COD berstatus `pending`.
5. Akses endpoint `GET /api/orders` dan `GET /api/orders/{id}` untuk memantau pesanan.
6. Akses endpoint `PATCH /api/orders/{id}/status` untuk mengubah status (`shipped`, `completed`, atau `cancelled`). Perpindahan status yang tidak sah ditolak dengan error `409`.

Alur status pesanan: `pending` → `paid` → `shipped` → `completed`. Pesanan `pending` atau `paid` dapat `cancelled`. Pesanan COD boleh langsung dari `pending` ke `shipped`.

## Endpoint
| Method | URL | Deskripsi | Hasil |
| --- | --- | --- | --- |
| GET | http://localhost:8000/api/products | Menampilkan daftar produk (paginasi) | `{ "current_page": 1, "data": [ { "id": 1, "name": "Laptop Nusantara Pro 14", "price": 12500000, "stock": 15, "category": { ... } } ], ... }` |
| GET | http://localhost:8000/api/products/{id} | Menampilkan detail satu produk | `{ "data": { "id": 1, "sku": "LTP-NP14", "name": "Laptop Nusantara Pro 14", "stock": 15, "category": { ... } } }` |
| POST | http://localhost:8000/api/products | Menambah produk baru (body: `category_id`, `name`, `sku`, `description`, `price`, `stock`) | `201` `{ "data": { "id": 10, "sku": "LTP-UJI", ... } }` |
| GET | http://localhost:8000/api/orders | Menampilkan semua pesanan beserta pelanggan | `{ "data": [ { "id": 1, "code": "ORD-XXXXXXXX", "status": "paid", "total": 25004000, "customer": { ... } } ] }` |
| POST | http://localhost:8000/api/orders | Checkout pesanan (body: `customer_id`, `payment_method`, `items[]`) | `201` `{ "message": "Pesanan berhasil dibuat.", "data": { "code": "ORD-XXXXXXXX", "status": "paid", "subtotal": 25000000, "fee": 4000, "total": 25004000, "items": [ ... ] } }` |
| GET | http://localhost:8000/api/orders/{id} | Menampilkan detail pesanan beserta item dan pelanggan | `{ "data": { "id": 1, "status": "paid", "items": [ { "quantity": 2, "product": { ... } } ], "customer": { ... } } }` |
| PATCH | http://localhost:8000/api/orders/{id}/status | Mengubah status pesanan (body: `status`) | `{ "message": "Status pesanan diperbarui.", "data": { "id": 1, "status": "shipped", ... } }` |

Contoh respons error (custom exception):

| Kondisi | Kode | Hasil |
| --- | --- | --- |
| Stok tidak cukup | 422 | `{ "error": "InsufficientStockException", "message": "...", "data": { "product_id": 1, "requested": 999, "available": 15 } }` |
| Produk tidak ditemukan | 404 | `{ "error": "ProductNotFoundException", "data": { "product_id": 9999 } }` |
| Perpindahan status tidak sah | 409 | `{ "error": "InvalidOrderTransitionException", "data": { "from": "cancelled", "to": "paid", "allowed": [] } }` |
| Pembayaran gagal | 402 | `{ "error": "PaymentFailedException", "data": { "method": "ewallet", "amount": 11004000, "reason": "..." } }` |

## ERD
![ERD](docs/diagram/erd.png)

## Class Diagram
![Class Diagram](docs/diagram/class-diagram.png)

Sequence Diagram (checkout): file sumber PlantUML ada di `docs/diagram/sequence-checkout.puml`.

![Sequence Diagram](docs/diagram/sequence-checkout.png)

## Tim Pengembang
| Nama | NPM | Kontribusi |
| Nabil Nugraha Syamdjaya | 4525210052 | File dalam folder database, routes, docs, dan ppt.|

| I Gede Ardhika Arimbawa Tangkas | 4525210080 | File dalam folder app, test,  pembuatan README.md, running di thunderclient, pembuatan laporan word.|
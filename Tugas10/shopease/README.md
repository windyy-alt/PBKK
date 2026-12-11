# ShopEase – Tugas 10 PBKK

ShopEase merupakan prototipe toko online berbasis CodeIgniter 4. Tugas ini berfokus pada penerapan routing, controller, dan view pada landing page dan navigasi halaman publik.

## Fitur

- Beranda dengan banner, kategori, produk terlaris, dan produk terbaru.
- Katalog dengan pencarian, filter kategori, dan pengurutan harga.
- Detail produk berdasarkan slug, halaman About dan Contact.
- Layout responsif dan komponen kartu produk yang dapat digunakan ulang.

Data produk berupa array contoh di controller; tidak ada database, autentikasi, transaksi atau pembayaran pada versi ini. Ilustrasi produk berupa SVG lokal. Bootstrap dimuat dari CDN; CSS utama tersedia secara lokal.

## Teknologi

PHP, CodeIgniter 4, Bootstrap 5, HTML, CSS, dan SVG.

## Menjalankan aplikasi

Dari folder project CI4 (`Tugas10`):

```bash
composer install
php spark serve --port 8081
```

Salin `env` menjadi `.env` bila belum ada, lalu set `CI_ENVIRONMENT = development` dan `app.baseURL = 'http://localhost:8081/'`. Buka http://localhost:8081/.

## Routing

| Method | URL | Controller | Named route |
| --- | --- | --- | --- |
| GET | / | HomeController::index | home |
| GET | /catalog | HomeController::catalog | catalog |
| GET | /product/(:segment) | HomeController::detail | product.detail |
| GET | /about | HomeController::about | about |
| GET | /contact | HomeController::contact | contact |

Routing didefinisikan di `app/Config/Routes.php`. Controller menerima request, mengolah data contoh dan mengirim data ke view. View menggunakan layout `layouts/store.php` dan komponen `components/product_card.php`. URL dihasilkan dengan `url_to()` berdasarkan nama route.

## Pengujian lokal

Jalankan `php spark routes`, buka setiap halaman melalui browser, coba pencarian dan filter, serta pastikan slug yang tidak dikenal mengembalikan 404. Periksa tampilan pada ukuran desktop dan mobile. Hasil pengujian browser dan screenshot dapat ditambahkan setelah aplikasi dijalankan.

## Referensi

- [MVC dan Routing CI – materi dosen](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html)
- PRD, Studi Kasus, dan Hands-On Lab ShopEase CodeIgniter 4.

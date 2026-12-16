# ShopEase — Product Management

Repository tugas Pertemuan 12 mata kuliah Pemrograman Berbasis Kerangka Kerja (PBKK) — Teknik Informatika, Institut Teknologi Sepuluh Nopember.

## Deskripsi

ShopEase merupakan aplikasi berbasis web yang dikembangkan menggunakan CodeIgniter 4 dan SQL Server. Project ini merupakan pengembangan dari ShopEase Authentication pada pertemuan sebelumnya.

Pengembangan difokuskan pada implementasi CRUD, manajemen kategori, manajemen produk, galeri gambar, pengelolaan inventaris, serta dashboard statistik.

## Fitur Aplikasi

### Authentication & Authorization

- Registrasi pengguna.
- Login dan logout.
- Password hashing.
- Session-based authentication.
- Role-based access control.
- Role Admin, Operator, dan Customer.
- CSRF protection.

### Category Management

- Menampilkan daftar kategori.
- Menambahkan kategori.
- Mengubah kategori.
- Menghapus kategori.
- Slug kategori otomatis.
- Validasi kategori yang masih memiliki produk.
- Kategori dinamis pada katalog publik.

### Product Management

- Menampilkan daftar produk.
- Menambahkan produk.
- Mengubah produk.
- Menghapus produk.
- Relasi produk dengan kategori.
- Pengaturan harga dan stok.
- Pengaturan status aktif dan nonaktif.

### Search, Filter & Pagination

- Pencarian berdasarkan nama produk.
- Filter berdasarkan kategori.
- Filter berdasarkan status produk.
- Filter berdasarkan ketersediaan stok.
- Pagination enam produk per halaman.

### Product Gallery

- Upload beberapa gambar sekaligus.
- Mendukung format JPG, JPEG, PNG, dan WEBP.
- Maksimal ukuran gambar 2 MB per file.
- Preview gambar produk.
- Pemilihan gambar utama.
- Penghapusan gambar.
- Integrasi gambar utama dengan katalog publik.

### Inventory Management

- Quick update jumlah stok.
- Indikator stok menipis.
- Indikator stok habis.
- Filter ketersediaan produk.

Klasifikasi stok:

| Status       | Jumlah Stok  |
| ------------ | ------------ |
| Stok Habis   | 0            |
| Stok Menipis | 1–5          |
| Stok Aman    | Lebih dari 5 |

### Dashboard Statistics

- Total produk.
- Total kategori.
- Produk aktif.
- Produk nonaktif.
- Produk dengan stok menipis.
- Produk dengan stok habis.
- Produk dengan stok aman.

## Teknologi

| Teknologi          | Keterangan                   |
| ------------------ | ---------------------------- |
| PHP                | Backend Programming Language |
| CodeIgniter 4      | Web Framework                |
| SQL Server Express | Database Management System   |
| SQLSRV             | Database Driver              |
| HTML               | Struktur Antarmuka           |
| CSS                | Styling Antarmuka            |
| Composer           | Dependency Management        |
| Git                | Version Control              |

## Database

Database yang digunakan:

`ShopEaseProductDB`

### Struktur Tabel

| Tabel          | Keterangan                     |
| -------------- | ------------------------------ |
| users          | Menyimpan data pengguna        |
| categories     | Menyimpan kategori produk      |
| products       | Menyimpan data produk          |
| product_images | Menyimpan galeri gambar produk |

### Relasi Database

```text
users

categories
    |
    | One-to-Many
    |
products
    |
    | One-to-Many
    |
product_images
```

## Struktur Project

```text
site/
├── app/
│   ├── Config/
│   ├── Controllers/
│   │   ├── AccountController.php
│   │   ├── AuthController.php
│   │   ├── CategoryController.php
│   │   ├── ProductController.php
│   │   ├── ProductImageController.php
│   │   └── Shop.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── CategoryModel.php
│   │   ├── ProductModel.php
│   │   └── ProductImageModel.php
│   └── Views/
│       ├── auth/
│       ├── management/
│       ├── nav.php
│       └── shop.php
├── public/
│   ├── assets/
│   └── uploads/
├── writable/
├── composer.json
└── spark
```

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/djep-byte/P12-ShopEase-Product-Management.git
cd P12-ShopEase-Product-Management/site
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Database

Buat database melalui SQL Server Management Studio.

```sql
CREATE DATABASE ShopEaseProductDB;
```

Sesuaikan konfigurasi pada `app/Config/Database.php`.

```php
'hostname' => 'localhost\SQLEXPRESS',
'username' => '',
'password' => '',
'database' => 'ShopEaseProductDB',
'DBDriver' => 'SQLSRV',
'DBPrefix' => '',
'charset'  => 'UTF-8',
'port'     => '',
'encrypt'  => false,
```

Konfigurasi tersebut menggunakan Windows Authentication.

### 4. SQLSRV Named Instance Workaround

Pada lingkungan pengembangan ini, driver SQLSRV CodeIgniter dapat menambahkan port 0 pada hostname SQL Server named instance.

Jika terjadi masalah tersebut, periksa file:

```text
vendor/codeigniter4/framework/system/Database/SQLSRV/Connection.php
```

Sesuaikan kondisi penambahan port menjadi:

```php
if (! str_contains($this->hostname, ',') && (int) $this->port > 0) {
    $this->hostname .= ', ' . $this->port;
}
```

Workaround ini bersifat lokal dan mungkin perlu diterapkan kembali setelah instalasi Composer.

### 5. Database Migration

```bash
php spark migrate
```

### 6. Product Seeder

```bash
php spark db:seed ProductSeeder
```

Seeder digunakan untuk menyediakan contoh kategori dan produk.

### 7. Upload Directory

Pastikan direktori berikut tersedia dan dapat ditulis oleh aplikasi.

```text
public/uploads/products/
```

### 8. Menjalankan Aplikasi

```bash
php spark serve
```

Buka aplikasi melalui:

```text
http://localhost:8080
```

## Application Routes

| Method | Route                         | Keterangan                  |
| ------ | ----------------------------- | --------------------------- |
| GET    | /                             | Beranda                     |
| GET    | /products                     | Katalog produk              |
| GET    | /category/{slug}              | Produk berdasarkan kategori |
| GET    | /login                        | Login                       |
| GET    | /register                     | Registrasi                  |
| GET    | /manage                       | Dashboard management        |
| GET    | /manage/categories            | Manajemen kategori          |
| GET    | /manage/products              | Manajemen produk            |
| GET    | /manage/products/create       | Tambah produk               |
| GET    | /manage/products/edit/{id}    | Edit produk                 |
| GET    | /manage/products/gallery/{id} | Galeri produk               |
| POST   | /manage/products/stock/{id}   | Update stok                 |

## Hak Akses

| Fitur                | Admin | Operator | Customer |
| -------------------- | ----- | -------- | -------- |
| Katalog Produk       | Ya    | Ya       | Ya       |
| Manajemen Kategori   | Ya    | Ya       | Tidak    |
| Manajemen Produk     | Ya    | Ya       | Tidak    |
| Product Gallery      | Ya    | Ya       | Tidak    |
| Inventory Management | Ya    | Ya       | Tidak    |
| Dashboard Management | Ya    | Ya       | Tidak    |

## Referensi

- https://codeigniter.com/
- https://learn.microsoft.com/en-us/sql/connect/php/
- https://fajarbaskoro.blogspot.com/2021/05/crud-dalam-ci.html

## Author

Derryell Josua Ekklesio Pandiangan

Teknik Informatika

Institut Teknologi Sepuluh Nopember

Pemrograman Berbasis Kerangka Kerja — Pertemuan 12

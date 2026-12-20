# BerbagiKita – Platform Donasi Sosial

## Deskripsi
BerbagiKita merupakan aplikasi berbasis web yang dikembangkan untuk memudahkan masyarakat dalam melakukan kegiatan donasi secara online. Aplikasi ini menyediakan informasi kampanye donasi, pengelolaan donasi, serta fitur administrasi untuk mengelola kegiatan penggalangan dana.

## Tujuan
- Mempermudah masyarakat menemukan kampanye donasi.
- Memudahkan proses pengiriman donasi.
- Membantu admin mengelola kampanye dan data donasi.
- Menyediakan informasi donasi secara lebih terstruktur.

## Teknologi yang Digunakan
- Laravel 12
- PHP 8.2
- MySQL
- Blade Template
- Bootstrap dan CSS
- Laravel Sanctum
- JavaScript
- Git dan GitHub

## Fitur Utama
1. Registrasi dan login pengguna.
2. Dashboard pengguna.
3. Pengelolaan kampanye donasi.
4. Pengelolaan kategori kampanye.
5. Pengiriman dan pengelolaan donasi.
6. Pembatasan akses berdasarkan role admin dan donatur.
7. REST API untuk data kampanye dan donasi.
8. Integrasi API menggunakan Fetch API.

## Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/dimaghfiqih-glitch/BerbagiKIta.git
```

### 2. Masuk ke Folder
```bash
cd BerbagiKIta
```

### 3. Install Dependency
```bash
composer install
npm install
```

### 4. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`.

### 5. Migrasi Database
```bash
php artisan migrate --seed
```

### 6. Jalankan Aplikasi
```bash
npm run build
php artisan serve
```

Buka aplikasi melalui:
`http://127.0.0.1:8000`

## Endpoint REST API

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | /api/v1/kampanye | Menampilkan kampanye |
| GET | /api/v1/kampanye/{id} | Detail kampanye |
| POST | /api/v1/kampanye | Membuat kampanye |
| DELETE | /api/v1/kampanye/{id} | Menghapus kampanye |
| GET | /api/v1/donasi | Menampilkan donasi |
| POST | /api/v1/donasi | Mengirim donasi |

## Pengembang
**Dimagh Fiqih Isnain Sholikhan**

Proyek UAS Rekayasa Web – Universitas Pamulang.

\# Panduan Deployment Aplikasi BerbagiKita



\## 1. Pendahuluan



Deployment merupakan proses mempersiapkan aplikasi BerbagiKita agar dapat dijalankan pada lingkungan produksi. Sebelum aplikasi dipublikasikan, diperlukan konfigurasi server, database, dan keamanan.



\## 2. Persiapan Server



Beberapa kebutuhan untuk menjalankan aplikasi:



1\. PHP dengan versi yang sesuai dengan kebutuhan Laravel.

2\. Composer.

3\. Database MySQL.

4\. Web server seperti Apache atau Nginx.

5\. Ekstensi PHP yang dibutuhkan Laravel.



\## 3. Konfigurasi Environment



File `.env` digunakan untuk mengatur konfigurasi aplikasi, seperti:



\- APP\_ENV

\- APP\_DEBUG

\- APP\_URL

\- DB\_CONNECTION

\- DB\_HOST

\- DB\_DATABASE

\- DB\_USERNAME

\- DB\_PASSWORD



Untuk lingkungan produksi, `APP\_DEBUG` harus dinonaktifkan agar informasi kesalahan internal tidak ditampilkan kepada pengguna.



\## 4. Persiapan Database



Database harus dibuat terlebih dahulu sesuai konfigurasi aplikasi. Selanjutnya, jalankan migrasi Laravel untuk membuat tabel:



```bash

php artisan migrate --force

```



Jika diperlukan, data awal dapat dimasukkan melalui seeder yang sudah disiapkan.



\## 5. Optimasi Aplikasi



Beberapa perintah yang dapat digunakan untuk mengoptimalkan aplikasi Laravel:



```bash

php artisan config:cache

php artisan route:cache

php artisan view:cache

```



Pastikan direktori `storage` dan `bootstrap/cache` memiliki hak akses tulis yang sesuai.



\## 6. Keamanan Aplikasi



Beberapa hal yang harus diperhatikan:



1\. Tidak mengunggah file `.env` ke repository publik.

2\. Menonaktifkan mode debug pada produksi.

3\. Menggunakan password database yang aman.

4\. Menjaga keamanan APP\_KEY.

5\. Menggunakan HTTPS pada website produksi.

6\. Membatasi akses pengguna berdasarkan role.



\## 7. Kesimpulan



Persiapan deployment dilakukan untuk memastikan aplikasi BerbagiKita dapat dijalankan dengan konfigurasi yang sesuai, aman, dan siap digunakan pada lingkungan produksi.


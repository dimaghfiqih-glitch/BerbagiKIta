\# Dokumentasi REST API BerbagiKita



\## 1. Pendahuluan



BerbagiKita menyediakan REST API versi 1 yang digunakan untuk mengakses data kampanye donasi dan melakukan transaksi donasi. API dibuat menggunakan Laravel dan Laravel Sanctum untuk autentikasi berbasis token.



\## 2. Base URL



```text

http://127.0.0.1:8000/api/v1

```



\## 3. Daftar Endpoint API



| No. | Method | Endpoint | Keterangan |

|---|---|---|---|

| 1 | GET | /kampanye | Menampilkan daftar kampanye |

| 2 | GET | /kampanye/{id} | Menampilkan detail kampanye |

| 3 | POST | /kampanye | Menambahkan kampanye (Admin) |

| 4 | DELETE | /kampanye/{id} | Menghapus kampanye (Admin) |

| 5 | GET | /donasi | Menampilkan riwayat donasi |

| 6 | POST | /donasi | Membuat transaksi donasi |



\## 4. Autentikasi



Endpoint yang membutuhkan autentikasi menggunakan Laravel Sanctum. Token dikirim melalui HTTP Header:



```text

Authorization: Bearer TOKEN

Accept: application/json

```



Endpoint pengelolaan kampanye hanya dapat diakses oleh pengguna dengan role Admin. Endpoint donasi membutuhkan pengguna yang sudah terautentikasi.



\## 5. Pengujian API



Pengujian dilakukan menggunakan aplikasi Postman dengan beberapa skenario:



1\. Mengambil daftar kampanye.

2\. Mengambil detail kampanye.

3\. Menambahkan kampanye menggunakan token Admin.

4\. Menghapus kampanye menggunakan token Admin.

5\. Mengambil daftar donasi menggunakan token.

6\. Membuat donasi menggunakan token Donatur.

7\. Mengakses daftar donasi tanpa token.

8\. Menambahkan kampanye tanpa token.



Pengujian dilakukan untuk memastikan endpoint dapat memberikan respons sesuai kebutuhan, termasuk respons berhasil dan penolakan akses ketika autentikasi tidak terpenuhi.



\## 6. Kesimpulan



REST API BerbagiKita menyediakan layanan untuk mengakses data kampanye dan donasi. Penggunaan Laravel Sanctum membantu membatasi akses terhadap endpoint berdasarkan autentikasi dan hak akses pengguna.


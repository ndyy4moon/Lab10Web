# Praktikum 10 -- PHP OOP dan Framework Modular

## Identitas

-   **Nama:** Nadya Nisaqilah Putri Budiman
-   **NIM:** 312510191
-   **Mata Kuliah:** Pemrograman Web
-   **Praktikum:** 10 -- PHP OOP dan Framework Modular

## 1. Deskripsi Praktikum

Praktikum ini membahas penerapan Object Oriented Programming (OOP)
menggunakan PHP dan pembuatan aplikasi dengan struktur modular. Pada
praktikum ini, class Form digunakan untuk membuat form secara dinamis,
sedangkan class Database digunakan untuk mengelola koneksi dan operasi
database. Aplikasi juga menggunakan module, template, dan routing agar
kode lebih terorganisir.

## 2. Tujuan Praktikum

1.  Memahami konsep class dan object pada PHP.
2.  Memahami property, method, constructor, dan visibility.
3.  Membuat class Form untuk menghasilkan form secara dinamis.
4.  Membuat class Database untuk mengelola data.
5.  Menerapkan struktur aplikasi modular.
6.  Menggunakan template untuk tampilan bersama.
7.  Menerapkan routing menggunakan `index.php` dan `.htaccess`.
8.  Menguji fungsi CRUD dan navigasi aplikasi.

## 3. Perangkat yang Digunakan

-   Laptop/komputer dengan Windows.
-   XAMPP (Apache dan MySQL).
-   PHP dan MySQL/MariaDB.
-   phpMyAdmin.
-   Visual Studio Code.
-   Browser Google Chrome.

## 4. Struktur Folder

``` text
lab10_php_oop/
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── barang/
│       ├── list.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── screenshot/
├── config.php
├── index.php
├── .htaccess
└── README.md
```

## 5. Konfigurasi Database

Database yang digunakan adalah `latihan1` dengan tabel `data_barang`.

  Keterangan   Nilai
  ------------ -------------
  Host         localhost
  Username     root
  Password     Kosong
  Database     latihan1
  Tabel        data_barang

Pengaturan koneksi disimpan pada file `config.php`. Pastikan Apache dan
MySQL sudah aktif melalui XAMPP sebelum menjalankan aplikasi.

## 6. Langkah Menjalankan Aplikasi

1.  Jalankan XAMPP, lalu aktifkan Apache dan MySQL.

2.  Letakkan folder `lab10_php_oop` di dalam direktori `htdocs`.

3.  Buka phpMyAdmin dan pastikan database `latihan1` serta tabel
    `data_barang` tersedia.

4.  Periksa konfigurasi koneksi pada `config.php`.

5.  Buka aplikasi melalui browser dengan alamat:

    `http://localhost/lab10_php_oop/barang/list`

## 7. Daftar Route

  Route               Fungsi
  ------------------- ------------------------------------
  `/artikel/index`    Menampilkan halaman artikel
  `/artikel/tambah`   Menampilkan halaman tambah artikel
  `/artikel/ubah`     Menampilkan halaman ubah artikel
  `/barang/list`      Menampilkan daftar barang
  `/barang/tambah`    Menampilkan form tambah barang
  `/barang/ubah`      Menampilkan form ubah barang
  `/barang/hapus`     Menghapus data barang

`index.php` berfungsi sebagai front controller untuk membaca route dan
memanggil module yang sesuai. File `.htaccess` mengatur URL rewrite agar
permintaan halaman diarahkan ke front controller.

## 8. Dokumentasi Screenshot

Screenshot hasil praktikum disimpan di folder `screenshot`.

### A. Class dan Form

![Hasil Class Mobil](screenshot/hasilclassmobil.png)

![Hasil Class Mahasiswa](screenshot/hasilclassmahasiswa.png)

![Hasil Form Dinamis](screenshot/hasilformdinamis.png)

![Form Pengembangan](screenshot/formpengembangan.png)

![Hasil POST](screenshot/hasilpost.png)

### B. Database dan Integrasi

![Data Masuk Database](screenshot/datamasukdatabase.png)

![Integrasi Form Database](screenshot/integrasiformdatabase.png)

### C. Routing dan Halaman

![Routing Daftar Artikel](screenshot/routingdaftarartikel.png)

![Routing Halaman 404](screenshot/routinghalaman404.png)

![Routing Tambah Artikel](screenshot/routingtambahartikel.png)

![Routing Ubah Artikel](screenshot/routingubahartikel.png)

![Halaman 404](screenshot/halaman404.png)

### D. Pengujian CRUD dan Navigasi

![Halaman Daftar Barang](screenshot/halamandaftarbarang.png)

![Fitur Tambah Barang](screenshot/fiturtambahbarang.png)

![Ubah Barang](screenshot/ubahbarang.png)

![Hapus Barang](screenshot/hapusbarang.png)

![Tes Navigasi](screenshot/tesnavigasi.png)

## 9. Pengujian Aplikasi

Pengujian aplikasi meliputi: 1. Membuka halaman daftar barang. 2.
Menambahkan data barang baru. 3. Mengubah data barang. 4. Menghapus data
barang. 5. Membuka halaman artikel melalui menu navigasi. 6. Kembali ke
halaman daftar barang dan membuka form tambah barang. 7. Mengakses URL
yang tidak terdaftar untuk menguji halaman 404.

## 10. Kendala dan Solusi

**Kendala:** Pada proses pengembangan, perlu diperhatikan konfigurasi
koneksi database, pemanggilan file class, dan pengaturan routing
menggunakan `.htaccess`.

**Solusi:** Memeriksa kembali konfigurasi database, lokasi file,
pemanggilan class menggunakan `require_once`, serta aturan rewrite pada
`.htaccess`. Setelah perbaikan, aplikasi diuji kembali melalui browser.

## 11. Pertanyaan Pemahaman

### 1. Apa perbedaan antara class dan object dalam PHP OOP?

Class merupakan cetak biru atau rancangan untuk membuat object. Object
adalah hasil dari class yang memiliki property dan method. Contohnya,
class Mobil dapat digunakan untuk membuat object mobil.

### 2. Apa fungsi constructor dalam PHP?

Constructor digunakan untuk melakukan inisialisasi object. Method
`__construct()` dijalankan secara otomatis ketika object dibuat.

### 3. Jelaskan perbedaan public, private, dan protected.

-   `public` dapat diakses dari dalam maupun luar class.
-   `private` hanya dapat diakses dari dalam class yang
    mendefinisikannya.
-   `protected` dapat diakses dari dalam class dan class turunannya.

### 4. Apa fungsi `$this` dalam PHP OOP?

`$this` digunakan untuk mengakses property dan method milik object yang
sedang digunakan, misalnya `$this->warna`.

### 5. Bagaimana cara menggunakan class library dalam PHP?

File class dipanggil menggunakan `include` atau `require`, kemudian
dibuat object dari class tersebut dan method yang diperlukan dapat
dipanggil.

### 6. Bagaimana cara menggunakan class Form untuk membuat form dinamis?

Memanggil file `Form.php`, membuat object dari class Form, menambahkan
field menggunakan `addField()`, lalu menampilkan form menggunakan
`displayForm()`.

### 7. Apa fungsi class Database dalam aplikasi?

Class Database mengatur koneksi database dan operasi pengolahan data,
seperti menampilkan, menambahkan, mengubah, dan menghapus data.

### 8. Mengapa konfigurasi database dipisahkan ke dalam file config.php?

Agar pengaturan koneksi tersimpan di satu tempat dan lebih mudah diubah
tanpa harus mengedit class Database.

### 9. Apa fungsi folder module dan template?

Folder `module` menyimpan halaman berdasarkan fitur aplikasi. Folder
`template` menyimpan bagian tampilan yang digunakan bersama, seperti
header, sidebar, dan footer.

### 10. Apa fungsi index.php sebagai front controller?

`index.php` menjadi pintu masuk utama aplikasi. File ini membaca
permintaan halaman, memeriksa route, kemudian memanggil file module yang
sesuai.

### 11. Apa fungsi file .htaccess dalam routing?

`.htaccess` mengatur URL rewrite agar URL yang diminta dapat diarahkan
ke `index.php`.

### 12. Mengapa routing menggunakan whitelist?

Whitelist membatasi route yang dapat diakses sehingga aplikasi hanya
memanggil halaman yang sudah didaftarkan.

### 13. Apa yang dimaksud SQL Injection dan bagaimana cara mencegahnya?

SQL Injection adalah serangan yang memanfaatkan input pengguna untuk
memanipulasi perintah SQL. Pencegahannya antara lain menggunakan
prepared statement agar input dipisahkan dari perintah SQL.

### 14. Jelaskan alur kerja aplikasi modular dengan routing.

Browser mengirim permintaan ke Apache. `.htaccess` mengarahkan
permintaan ke `index.php`. Selanjutnya, `index.php` membaca URL dan
memeriksa route. Jika route terdaftar, file module dipanggil dan
ditampilkan menggunakan template, kemudian hasilnya dikirim ke browser.

## 12. Kesimpulan

Melalui praktikum ini, konsep OOP pada PHP diterapkan menggunakan class
Form dan Database. Struktur modular, template, dan routing membantu
membuat susunan aplikasi lebih terorganisir serta memudahkan pengelolaan
halaman dan data CRUD.

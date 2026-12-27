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

---

# Praktikum 11 – Autentikasi dan Manajemen Sesi PHP

## 13. Deskripsi Praktikum

Praktikum 11 membahas penerapan autentikasi dan manajemen sesi menggunakan PHP. Pada praktikum ini, project Praktikum 10 dikembangkan dengan menambahkan fitur registrasi, login, logout, dashboard, serta pembatasan hak akses berdasarkan role pengguna.

## 14. Tujuan Praktikum

1. Memahami konsep authentication dan authorization.
2. Membuat fitur registrasi pengguna.
3. Menerapkan login menggunakan `password_hash()` dan `password_verify()`.
4. Mengelola sesi pengguna menggunakan PHP Session.
5. Membatasi akses halaman berdasarkan status login.
6. Menerapkan hak akses berdasarkan role user dan admin.

## 15. Struktur Folder

Struktur folder project setelah pengembangan Praktikum 11:

```text
lab10_php_oop/
├── class/
│   ├── auth.php
│   ├── database.php
│   └── form.php
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── barang/
│   └── dashboard/
│       └── index.php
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

## 16. Konfigurasi Database

Database yang digunakan masih sama, yaitu `latihan1`.

Pada Praktikum 11 ditambahkan tabel `users` untuk menyimpan informasi akun pengguna.

Struktur tabel `users`:

| Field | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary Key |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(100) | Email pengguna |
| password_hash | VARCHAR(255) | Password dalam bentuk hash |
| role | VARCHAR(20) | Hak akses pengguna |

Role pengguna secara default adalah `user`.

Password disimpan menggunakan fungsi `password_hash()` agar tidak tersimpan sebagai teks biasa.

## 17. Fitur dan Daftar Route

| Route | Fungsi |
|---|---|
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login pengguna |
| `/auth/logout` | Logout pengguna |
| `/dashboard/index` | Halaman dashboard |
| `/admin/kelola` | Halaman khusus admin |
| `/barang/list` | Daftar barang |
| `/barang/tambah` | Tambah barang |
| `/barang/ubah` | Ubah barang |
| `/barang/hapus` | Hapus barang |

## 18. Dokumentasi Screenshot Praktikum 11

Screenshot hasil praktikum disimpan di folder `screenshot`.

### A. Registrasi dan Password

![Registrasi Berhasil](screenshot/registberhasil.png)

![Password Hash](screenshot/passwordhash.png)

### B. Pengujian Menu

![Menu Saat Belum Login](screenshot/praktikum11menulogin.png)

![Menu Saat Sudah Login](screenshot/praktikum11menulogout.png)

### C. Pengujian Hak Akses

![Pengujian Role User 403](screenshot/roleuser403.png)

## 19. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur autentikasi dan manajemen sesi berjalan dengan baik.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Membuka halaman registrasi | Berhasil |
| 2 | Registrasi menggunakan email yang sudah terdaftar | Menampilkan pesan kesalahan |
| 3 | Registrasi akun baru | Berhasil |
| 4 | Password tersimpan dalam bentuk hash | Berhasil |
| 5 | Login menggunakan akun terdaftar | Berhasil |
| 6 | Menampilkan dashboard setelah login | Berhasil |
| 7 | Logout pengguna | Berhasil |
| 8 | Mengakses dashboard tanpa login | Dialihkan ke halaman login |
| 9 | User mengakses halaman admin | Ditolak dengan pesan 403 |
| 10 | Menu berubah sesuai status login | Berhasil |

## 20. Akun Pengujian

Akun yang digunakan untuk pengujian registrasi dan login:

| Keterangan | Data |
|---|---|
| Nama | Nadya |
| Email | nadyapraktikum11@gmail.com |
| Role | user |

Password tidak dicantumkan dalam README untuk menjaga keamanan akun.

## 21. Kendala dan Solusi

**1. Email sudah terdaftar**

Kendala terjadi ketika pengguna mencoba melakukan registrasi menggunakan email yang sudah tersimpan di database.

Solusi: Sistem melakukan pengecekan email terlebih dahulu sebelum menyimpan data pengguna baru.

**2. Pengguna biasa tidak dapat membuka halaman admin**

Ketika pengguna dengan role `user` mencoba membuka halaman admin, sistem menampilkan pesan 403.

Solusi: Sistem melakukan pemeriksaan role pengguna menggunakan method `requireRole()` sehingga halaman admin hanya dapat diakses oleh pengguna dengan role admin.

## 22. Pertanyaan Pemahaman

### 1. Apa perbedaan authentication dan authorization?

Authentication adalah proses memeriksa identitas pengguna, sedangkan authorization adalah proses menentukan hak akses pengguna.

### 2. Mengapa password tidak boleh disimpan dalam bentuk teks biasa?

Karena password dapat diketahui secara langsung apabila database mengalami kebocoran.

### 3. Apa fungsi `password_hash()` dan `password_verify()`?

`password_hash()` digunakan untuk mengubah password menjadi hash, sedangkan `password_verify()` digunakan untuk memeriksa kecocokan password dengan hash yang tersimpan.

### 4. Apa fungsi `session_start()`?

`session_start()` digunakan untuk memulai atau melanjutkan sesi pengguna pada aplikasi PHP.

### 5. Mengapa `session_regenerate_id(true)` digunakan setelah login?

Untuk membuat ID sesi baru setelah login sehingga membantu mencegah serangan session fixation.

### 6. Data apa saja yang sebaiknya disimpan dalam session?

Data seperti id, nama, email, dan role pengguna.

### 7. Mengapa dashboard harus diperiksa dari sisi server?

Agar pengguna yang belum login tidak dapat mengakses dashboard hanya dengan mengetik URL secara langsung.

### 8. Mengapa menyembunyikan menu saja tidak cukup untuk membatasi akses?

Karena pengguna masih dapat membuka URL secara langsung. Oleh karena itu, pemeriksaan hak akses harus dilakukan di sisi server.

### 9. Mengapa pengguna tidak boleh memilih role admin saat registrasi?

Agar pengguna umum tidak dapat memberikan hak akses administrator kepada dirinya sendiri.

### 10. Jelaskan alur login sampai masuk dashboard.

Pengguna memasukkan email dan password. Sistem memeriksa data pengguna di database. Jika password sesuai, sistem membuat session dan mengarahkan pengguna ke halaman dashboard.

## 23. Kesimpulan

Melalui Praktikum 11, saya mempelajari penerapan autentikasi dan manajemen sesi menggunakan PHP. Saya berhasil menambahkan fitur registrasi, login, logout, dashboard, serta pembatasan hak akses berdasarkan role pengguna.

Dengan praktikum ini, saya memahami penggunaan session untuk mengelola status login serta penerapan pembatasan akses antara user dan admin.


---

# Praktikum 12 -- Integrasi API dan Web Dinamis

## Deskripsi Praktikum

Pada Praktikum 12 ini dilakukan pengembangan aplikasi web dengan mengintegrasikan API dan Fetch API menggunakan PHP, JavaScript, dan MySQL. Praktikum ini bertujuan untuk memahami proses komunikasi antara frontend dan backend melalui HTTP request dan response menggunakan format JSON.

Implementasi dilakukan dengan membuat endpoint API menggunakan method GET, POST, PUT, dan DELETE. Selain itu, dilakukan penerapan validasi data pada sisi server, autentikasi pengguna menggunakan session, serta penggunaan prepared statement untuk pengelolaan data pada database.

Pada praktikum ini juga dilakukan pengujian request dan response melalui Developer Tools pada bagian Network. Pengembangan dilakukan dengan tetap mempertahankan fitur CRUD dari Praktikum 10 dan autentikasi dari Praktikum 11.

## 1. Tujuan Praktikum

1. Memahami konsep API dan REST API.
2. Membuat endpoint untuk mengambil dan mengelola data.
3. Menggunakan Fetch API untuk komunikasi frontend dan backend.
4. Mengirim dan menerima data menggunakan format JSON.
5. Menerapkan validasi data pada sisi server.
6. Mengintegrasikan API dengan database MySQL.
7. Memahami penggunaan HTTP method GET, POST, PUT, dan DELETE.
8. Mempertahankan fitur CRUD dan autentikasi dari Praktikum 10 dan 11.

## 2. Dasar Teori

### 2.1 API

API (Application Programming Interface) merupakan penghubung yang memungkinkan dua aplikasi atau sistem saling berkomunikasi dan bertukar data.

### 2.2 REST API

REST API merupakan salah satu jenis API yang menggunakan prinsip REST dan protokol HTTP untuk melakukan komunikasi antara client dan server.

### 2.3 HTTP Method

HTTP method yang digunakan dalam praktikum ini:

- **GET:** Mengambil data.
- **POST:** Menambahkan data baru.
- **PUT:** Memperbarui data.
- **PATCH:** Memperbarui sebagian data.
- **DELETE:** Menghapus data.

### 2.4 JSON

JSON (JavaScript Object Notation) merupakan format pertukaran data yang ringan dan mudah dibaca. JSON digunakan untuk mengirim data dari frontend ke backend maupun sebaliknya.

### 2.5 Fetch API

Fetch API digunakan untuk melakukan request HTTP dari JavaScript ke server sehingga halaman web dapat mengambil atau mengirim data tanpa harus melakukan reload halaman.

## 3. Implementasi Praktikum

### 3.1 Membuat Endpoint GET

Endpoint dibuat pada file `api/barang.php` untuk mengambil seluruh data barang dari tabel `data_barang`.

Data diambil menggunakan method `getAllBarang()` pada class `Database`, kemudian dikirimkan dalam format JSON.

**Hasil endpoint GET:**

![Endpoint GET JSON](screenshot/endpointgetjson.png)

### 3.2 Mengambil Data Menggunakan Fetch

Pada file `assets/js/barang-api.js`, dibuat fungsi `loadBarang()` untuk mengambil data barang menggunakan Fetch API.

Data yang diterima ditampilkan pada halaman frontend tanpa melakukan reload halaman.

Pada proses ini juga diterapkan tiga kondisi tampilan, yaitu:

- Loading state untuk menampilkan proses pengambilan data.
- Empty state ketika belum ada data barang.
- Error state ketika terjadi kegagalan mengambil data.

![Fetch GET Barang](screenshot/fetchgetbarang.png)

### 3.3 Menambahkan Data Menggunakan POST

Method POST digunakan untuk menambahkan data barang baru ke database.

Data dikirim menggunakan format JSON. Setelah berhasil disimpan, halaman menampilkan pesan berhasil dan daftar barang diperbarui menggunakan Fetch tanpa reload halaman.

![Fetch POST Barang 1](screenshot/fetchpostbarang1.png)

![Fetch POST Barang 2](screenshot/fetchpostbarang2.png)

### 3.4 Validasi Data

Validasi dilakukan pada sisi frontend dan backend untuk memastikan data yang dikirim sesuai dengan ketentuan.

Validasi mencakup nama barang, kategori, harga jual, harga beli, dan stok. Data yang tidak sesuai akan ditolak oleh server.

![Validasi Input Browser](screenshot/validasiinputbrowser.png)

![Validasi POST API](screenshot/validasipostapi.png)

### 3.5 Autentikasi pada Endpoint POST

Endpoint POST dibatasi hanya untuk pengguna yang sudah login. Pemeriksaan dilakukan menggunakan session PHP.

Apabila pengguna belum login, server mengembalikan status HTTP 401 dengan pesan bahwa pengguna harus login terlebih dahulu.

![POST Tanpa Login](screenshot/posttanpalogin.png)

### 3.6 Implementasi PUT

Method PUT digunakan untuk memperbarui data barang berdasarkan `id_barang`.

Sebelum proses update dilakukan, server memeriksa ID dan melakukan validasi data. Proses pembaruan menggunakan method `updateBarang()` pada class `Database` dengan prepared statement.

![Pengujian PUT](screenshot/pengujianput.png)

![Network PUT](screenshot/networkput.png)

### 3.7 Implementasi DELETE

Method DELETE digunakan untuk menghapus data barang berdasarkan `id_barang`.

Server memeriksa ID barang terlebih dahulu. Jika data ditemukan, proses penghapusan dilakukan menggunakan method `deleteBarang()` pada class `Database` dengan prepared statement.

![Pengujian DELETE](screenshot/pengujiandelete.png)

![Network DELETE](screenshot/networkdelete.png)

![Database DELETE](screenshot/databasedelete.png)

### 3.8 Penggunaan Prepared Statement

Operasi database menggunakan prepared statement untuk membantu mencegah SQL Injection.

Method database yang menggunakan prepared statement antara lain:

- `getBarangById()`
- `insertBarang()`
- `updateBarang()`
- `deleteBarang()`

Proses pengiriman parameter dilakukan menggunakan `bind_param()`.

### 3.9 Pengujian Network

Pengujian dilakukan melalui Developer Tools pada browser, khususnya tab Network. Pengujian digunakan untuk melihat request, HTTP method, status code, dan response JSON dari server.

**Network GET**

![Network GET](screenshot/networkget.png)

**Response JSON**

![Response JSON](screenshot/responsejson.png)

![Response JSON 2](screenshot/responsejson2.png)

**Network POST**

![Network POST](screenshot/networkpost.png)

**Response POST**

![Response POST](screenshot/responsepost.png)

**Pengujian HTTP 405**

![Pengujian HTTP 405](screenshot/pengujianhttp405.png)

## 4. Struktur File

File dan folder utama yang digunakan dalam Praktikum 12:

```text
Lab10_php_oop/
│
├── api/
│   └── barang.php
│
├── assets/
│   └── js/
│       └── barang-api.js
│
├── class/
│   └── Database.php
│
├── module/
│   └── barang/
│       └── api-demo.php
│
├── screenshot/
│
├── config.php
├── index.php
└── README.md
```

File Praktikum 10 dan Praktikum 11 tetap dipertahankan.

## 5. Hasil Pengujian

Berdasarkan implementasi dan pengujian yang telah dilakukan, diperoleh hasil sebagai berikut:

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Endpoint GET | Berhasil |
| 2 | Fetch GET | Berhasil |
| 3 | POST menambahkan barang | Berhasil |
| 4 | POST tanpa login | Ditolak |
| 5 | Validasi input | Berhasil |
| 6 | PUT memperbarui barang | Berhasil |
| 7 | DELETE menghapus barang | Berhasil |
| 8 | Network GET | Berhasil |
| 9 | Network POST | Berhasil |
| 10 | Network PUT | Berhasil |
| 11 | Network DELETE | Berhasil |
| 12 | CRUD Praktikum 10 | Berhasil |
| 13 | Autentikasi Praktikum 11 | Berhasil |

## 6. Keamanan API

Beberapa penerapan keamanan yang digunakan dalam praktikum ini:

1. Melakukan validasi data pada sisi server.
2. Membatasi penggunaan POST, PUT, dan DELETE untuk pengguna yang sudah login.
3. Menggunakan prepared statement pada operasi database.
4. Menggunakan HTTP status code untuk menunjukkan hasil request.
5. Mempertimbangkan perlindungan CSRF pada API yang menggunakan session cookie.

**Catatan:** Perlindungan CSRF menggunakan token belum diterapkan dan diverifikasi dalam praktikum ini. Penerapan token CSRF masih diperlukan untuk meningkatkan keamanan request yang mengubah data.

## 7. Kesimpulan

Pada Praktikum 12 ini, saya telah mempelajari dan menerapkan integrasi API dengan web dinamis menggunakan PHP, MySQL, JavaScript, dan Fetch API.

Saya berhasil membuat endpoint GET dan POST serta mengembangkan method PUT dan DELETE untuk mengelola data barang. Data dikirim dan diterima menggunakan format JSON, kemudian diproses melalui backend dan database.

Selain itu, dilakukan validasi data, pembatasan akses berdasarkan session login, penggunaan prepared statement, serta pengujian request dan response melalui Network tab pada browser.

Fitur CRUD dan autentikasi dari Praktikum 10 dan 11 juga tetap dapat digunakan setelah integrasi API dilakukan.

## 8. Pertanyaan Pemahaman

### 1. Apa perbedaan API dan REST API?

API (Application Programming Interface) adalah penghubung yang memungkinkan dua aplikasi atau sistem saling berkomunikasi dan bertukar data. REST API merupakan salah satu jenis API yang menggunakan prinsip REST (Representational State Transfer), biasanya melalui protokol HTTP dengan method seperti GET, POST, PUT, dan DELETE.

### 2. Apa fungsi endpoint?

Endpoint adalah alamat atau URL yang digunakan untuk mengakses fungsi atau sumber data tertentu pada API. Contohnya, `api/barang.php` digunakan untuk mengakses data barang pada aplikasi.

### 3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.

- GET digunakan untuk mengambil atau membaca data.
- POST digunakan untuk menambahkan data baru.
- PUT digunakan untuk memperbarui seluruh data atau representasi sumber daya.
- PATCH digunakan untuk memperbarui sebagian data.
- DELETE digunakan untuk menghapus data.

### 4. Mengapa API sering menggunakan JSON?

JSON sering digunakan karena formatnya sederhana, mudah dibaca manusia, ringan, dan dapat diproses oleh berbagai bahasa pemrograman. JSON juga cocok digunakan untuk pertukaran data antara frontend dan backend.

### 5. Apa perbedaan request body JSON dengan form-urlencoded?

Request body JSON mengirimkan data dalam format JSON dengan struktur pasangan key dan value. Sementara itu, form-urlencoded mengirimkan data dalam format teks dengan pasangan key dan value yang dipisahkan menggunakan tanda `&`. JSON biasanya menggunakan header `Content-Type: application/json`, sedangkan form-urlencoded menggunakan `application/x-www-form-urlencoded`.

### 6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?

Karena Fetch tidak otomatis menganggap status HTTP seperti 400 atau 500 sebagai error. Properti `response.ok` digunakan untuk memeriksa apakah respons memiliki status berhasil, yaitu pada rentang 200–299. Dengan begitu, aplikasi dapat menangani respons gagal sebelum memproses datanya.

### 7. Apa fungsi JSON.stringify() dan response.json()?

`JSON.stringify()` digunakan untuk mengubah objek JavaScript menjadi teks JSON agar dapat dikirim ke server. Sementara itu, `response.json()` digunakan untuk membaca dan mengubah respons JSON dari server menjadi objek JavaScript sehingga dapat diproses oleh frontend.

### 8. Mengapa POST harus divalidasi di server?

POST harus divalidasi di server karena validasi pada frontend dapat dilewati atau dimanipulasi oleh pengguna. Validasi server memastikan data yang masuk sesuai dengan aturan aplikasi, sehingga dapat mengurangi kesalahan input dan mencegah data yang tidak valid tersimpan ke database.

### 9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?

Karena browser dapat mengirimkan session cookie secara otomatis ketika pengguna mengakses suatu aplikasi. Hal ini dapat dimanfaatkan oleh pihak lain untuk mengirimkan request tanpa sepengetahuan pengguna. Oleh karena itu, API perlu menerapkan perlindungan CSRF, misalnya menggunakan token CSRF, pemeriksaan Origin, dan pengaturan cookie yang sesuai.

### 10. Apa perbedaan status 401, 403, 404, dan 500?

- **401 Unauthorized:** Pengguna belum terautentikasi atau belum login.
- **403 Forbidden:** Pengguna sudah terautentikasi, tetapi tidak memiliki izin untuk mengakses sumber daya.
- **404 Not Found:** Data atau halaman yang diminta tidak ditemukan.
- **500 Internal Server Error:** Terjadi kesalahan pada sisi server ketika memproses request.

---

# Praktikum 13 -- Testing, Debugging, Evaluasi Performa dan Usability

## 1. Pendahuluan

Pada Praktikum 13 dilakukan pengujian terhadap aplikasi web yang telah dikembangkan pada praktikum sebelumnya. Pengujian ini bertujuan untuk memastikan seluruh fitur berjalan dengan baik, menemukan kemungkinan kesalahan, mengevaluasi performa aplikasi, serta mengetahui tingkat kemudahan penggunaan aplikasi dari sudut pandang pengguna.

Pengujian dilakukan pada fitur login, autentikasi, pengelolaan data barang, API, pagination, pencarian AJAX, dan validasi input.

## 2. Tujuan Praktikum

Tujuan praktikum ini adalah:

1. Melakukan pengujian fungsional terhadap aplikasi.
2. Mengidentifikasi dan memperbaiki kesalahan melalui debugging.
3. Menguji kembali fitur setelah dilakukan perbaikan.
4. Mengevaluasi performa halaman aplikasi.
5. Melakukan pengujian usability kepada responden.
6. Menyusun hasil evaluasi dan rekomendasi pengembangan aplikasi.

## 3. Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Sistem Operasi | Windows 11 |
| Web Server | Apache |
| Database | MySQL |
| Bahasa Pemrograman | PHP |
| Browser | Google Chrome |
| Code Editor | Visual Studio Code |
| Database | latihan1 |
| Tabel | data_barang |
| Tools Pengujian | Chrome Developer Tools |

Aplikasi dijalankan menggunakan server lokal melalui XAMPP.

## 4. Pengujian Fungsional

### 4.1 Tujuan Pengujian

Pengujian fungsional dilakukan untuk memastikan setiap fitur aplikasi dapat berjalan sesuai dengan fungsi yang telah dibuat. Pengujian mencakup autentikasi, pengelolaan data barang, API, pagination, dan pencarian menggunakan AJAX.

### 4.2 Skenario dan Hasil Pengujian

Seluruh skenario pengujian berikut telah berhasil dijalankan.

| No. | Fitur | Skenario Pengujian | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Login | Memasukkan username dan password yang benar | Berhasil masuk ke aplikasi | PASS |
| 2 | Login | Memasukkan username atau password yang salah | Sistem menolak login | PASS |
| 3 | Autentikasi | Mengakses halaman tanpa sesi login | Akses ditolak oleh sistem | PASS |
| 4 | Create Barang | Menambahkan data barang baru | Data berhasil ditambahkan | PASS |
| 5 | Validasi Form | Memasukkan data yang tidak sesuai | Validasi berhasil ditampilkan | PASS |
| 6 | Update Barang | Mengubah data barang | Data berhasil diperbarui | PASS |
| 7 | Delete Barang | Menghapus data barang | Data berhasil dihapus | PASS |
| 8 | API Valid | Mengirim request API yang valid | API memberikan respons sesuai permintaan | PASS |
| 9 | API Invalid | Mengirim request tanpa autentikasi yang diperlukan | Sistem memberikan respons penolakan | PASS |
| 10 | Pagination | Membuka halaman pertama | Data halaman pertama berhasil ditampilkan | PASS |
| 11 | Pagination | Membuka halaman kedua | Data halaman kedua berhasil ditampilkan | PASS |
| 12 | Pencarian AJAX | Mencari data dengan kata kunci Headset | Data yang sesuai berhasil ditampilkan | PASS |
| 13 | Pencarian AJAX | Mencari data yang tidak tersedia | Sistem menampilkan hasil kosong | PASS |
| 14 | Pencarian AJAX | Melakukan pencarian dari halaman terakhir | Hasil pencarian ditampilkan mulai halaman pertama | PASS |
| 15 | Request AJAX | Menguji request yang gagal | Sistem menangani request gagal | PASS |
| 16 | Logout | Keluar dari aplikasi | Sesi berhasil diakhiri | PASS |

**Kesimpulan Pengujian:** Seluruh 16 skenario pengujian berhasil dijalankan sesuai dengan hasil yang diharapkan.

### 4.3 Dokumentasi Pengujian

**A. Login dan Autentikasi**

![Login Valid](praktikum%2013/screenshot13/loginvalid.png)

![Login Tidak Valid](praktikum%2013/screenshot13/logintidakvalid.png)

![Akses Tanpa Sesi](praktikum%2013/screenshot13/aksestanpasesi.png)

**B. Pengelolaan Data Barang**

![Create Barang](praktikum%2013/screenshot13/createbarang.png)

![Validasi Form](praktikum%2013/screenshot13/validasiform.png)

![Update Barang](praktikum%2013/screenshot13/updatebarang.png)

![Delete Barang](praktikum%2013/screenshot13/deletebarang.png)

**C. Pengujian API**

![API Valid](praktikum%2013/screenshot13/APIvalid.png)

![API Invalid](praktikum%2013/screenshot13/APIinvalid.png)

**D. Pagination dan Pencarian AJAX**

![Pagination Halaman 1](praktikum%2013/screenshot13/paginationhalaman1.png)

![Pagination Halaman 2](praktikum%2013/screenshot13/paginationhalaman2.png)

![Pencarian Berhasil](praktikum%2013/screenshot13/pencarianberhasil.png)

![Pencarian Kosong](praktikum%2013/screenshot13/pencariankosong.png)

![Pencarian dari Halaman Akhir](praktikum%2013/screenshot13/pencariandarihalamanakhir.png)

![Input Pencarian Kosong](praktikum%2013/screenshot13/inputpencariankosong.png)

![Request Gagal](praktikum%2013/screenshot13/requestgagal.png)

**E. Logout**

![Logout](praktikum%2013/screenshot13/logout.png)

## 5. Debugging

### 5.1 Tujuan Debugging

Debugging dilakukan untuk mengetahui penyebab kesalahan yang mungkin terjadi ketika aplikasi dijalankan. Proses debugging menggunakan Chrome Developer Tools, khususnya bagian Console dan Network.

### 5.2 Tahapan Debugging

Tahapan debugging yang dilakukan adalah:

1. Menjalankan aplikasi melalui browser.
2. Membuka Developer Tools menggunakan tombol F12.
3. Memeriksa Console untuk melihat pesan error.
4. Memeriksa Network untuk melihat request yang dikirim.
5. Memeriksa payload dan response.
6. Menelusuri kode program yang berkaitan dengan proses tersebut.
7. Melakukan perbaikan dan pengujian ulang.

### 5.3 Pemeriksaan dan Temuan

**Temuan 1: Penanganan Request AJAX**

Pada proses pengujian, dilakukan pemeriksaan terhadap request AJAX melalui tab Network. Pemeriksaan dilakukan untuk memastikan request dikirim ke endpoint yang benar dan mendapatkan respons dari server.

Pemeriksaan payload dan response membantu mengetahui data yang dikirim oleh browser serta hasil yang dikembalikan oleh server.

**Temuan 2: Proses Pencarian dan Pagination**

Pada fitur pencarian, nomor halaman perlu dikembalikan ke halaman pertama ketika pengguna memasukkan kata kunci baru. Hal ini diperlukan agar hasil pencarian tidak tetap menggunakan nomor halaman sebelumnya.

Perbaikan dilakukan dengan mengatur ulang halaman pencarian sebelum request AJAX dikirim kembali ke server.

### 5.4 Hasil Perbaikan

Setelah dilakukan pemeriksaan dan perbaikan pada alur pencarian, pengujian ulang menunjukkan bahwa pencarian dapat menampilkan hasil dengan benar, termasuk ketika pencarian dilakukan dari halaman terakhir.

Penanganan request juga diperiksa melalui Network untuk memastikan proses komunikasi antara browser dan server berjalan sesuai kebutuhan.

### 5.5 Dokumentasi Debugging

![Developer Tools](praktikum%2013/screenshot13/developertools.png)

![Debug Console](praktikum%2013/screenshot13/debugconsole.png)

![Debug Network API](praktikum%2013/screenshot13/debugnetworkAPI.png)

![Debug Payload](praktikum%2013/screenshot13/debugpayload.png)

![Debug Response](praktikum%2013/screenshot13/debugresponse.png)

## 6. Evaluasi Performa

### 6.1 Tujuan Evaluasi

Evaluasi performa dilakukan untuk mengetahui kemampuan aplikasi ketika diakses melalui browser. Pengujian dilakukan pada dua halaman, yaitu halaman daftar barang dan halaman login.

### 6.2 Metode Evaluasi

Evaluasi dilakukan menggunakan fitur audit pada browser. Aspek yang diperhatikan meliputi:

1. Waktu pemuatan halaman.
2. Jumlah request.
3. Ukuran halaman.
4. Pemuatan resource.
5. Respons halaman ketika diakses.

### 6.3 Hasil Audit Performa

**A. Halaman Daftar Barang**

![Audit Performa Barang](praktikum%2013/screenshot13/auditperformabarang.png)

**B. Halaman Login**

![Audit Performa Login](praktikum%2013/screenshot13/auditperformalogin.png)

Kedua halaman telah diperiksa menggunakan fitur audit performa browser. Hasil pemeriksaan didokumentasikan melalui screenshot sebagai bukti evaluasi.

### 6.4 Optimasi Aplikasi

Beberapa penerapan yang mendukung efisiensi aplikasi adalah:

1. Pagination untuk membatasi jumlah data yang ditampilkan dalam satu halaman.
2. Penggunaan AJAX untuk memuat data tanpa refresh seluruh halaman.
3. Penggunaan debounce pada fitur pencarian untuk mengurangi request yang terlalu sering.
4. Penggunaan prepared statement untuk proses query database.
5. Pengaturan ulang nomor halaman ketika pengguna melakukan pencarian baru.

Pada fitur pencarian, debounce digunakan dengan jeda sekitar 350 milidetik sebelum request dikirim.

### 6.5 Kesimpulan Evaluasi Performa

Berdasarkan pemeriksaan terhadap halaman daftar barang dan halaman login, evaluasi performa memberikan gambaran mengenai proses pemuatan halaman dan resource aplikasi.

Penerapan pagination dan AJAX membantu proses penampilan data menjadi lebih terstruktur. Penggunaan debounce juga membantu mengurangi pengiriman request pencarian secara berulang dalam waktu berdekatan.

## 7. Pengujian Usability

### 7.1 Tujuan Pengujian

Pengujian usability dilakukan untuk mengetahui tingkat kemudahan aplikasi ketika digunakan oleh pengguna secara langsung.

Pengujian dilakukan kepada tiga responden yang mencoba menggunakan aplikasi dan memberikan penilaian melalui kuesioner.

### 7.2 Responden

Jumlah responden yang mengikuti pengujian adalah tiga orang.

### 7.3 Skenario Pengujian

Responden mencoba beberapa aktivitas dalam aplikasi, yaitu:

1. Melakukan login.
2. Melihat daftar barang.
3. Melakukan pencarian barang.
4. Berpindah halaman menggunakan pagination.
5. Mengelola data barang sesuai fitur yang tersedia.

### 7.4 Kuesioner Usability

Responden memberikan penilaian terhadap enam pernyataan berikut:

1. Struktur navigasi aplikasi mudah dipahami.
2. Label dan menu mudah dimengerti.
3. Form memberikan informasi yang jelas ketika terjadi kesalahan.
4. Pengguna dapat menyelesaikan tugas tanpa banyak bantuan.
5. Tampilan aplikasi memiliki konsistensi.
6. Aplikasi nyaman digunakan.

Skala penilaian yang digunakan adalah:

| Skor | Keterangan |
|---|---|
| 1 | Sangat Tidak Setuju |
| 2 | Tidak Setuju |
| 3 | Netral |
| 4 | Setuju |
| 5 | Sangat Setuju |

### 7.5 Hasil Kuesioner

Hasil penilaian dari ketiga responden adalah:

| Responden | Total Skor |
|---|---:|
| Responden 1 | 24 |
| Responden 2 | 25 |
| Responden 3 | 24 |
| **Total** | **73** |

Jumlah seluruh jawaban:

3 responden × 6 pernyataan = 18 jawaban.

Perhitungan rata-rata:

73 ÷ 18 = 4,06

Dengan demikian, rata-rata penilaian usability adalah **4,06 dari 5**.

Nilai tersebut merupakan rata-rata penilaian kuesioner yang digunakan dalam praktikum ini dan bukan skor SUS standar.

### 7.6 Analisis Hasil Usability

Berdasarkan hasil kuesioner, rata-rata penilaian sebesar 4,06 dari 5 menunjukkan bahwa responden cenderung memberikan penilaian positif terhadap aplikasi.

Aspek yang dinilai meliputi navigasi, kejelasan menu, feedback form, kemudahan menyelesaikan tugas, konsistensi tampilan, dan kenyamanan penggunaan.

Hasil ini dapat menjadi bahan evaluasi untuk pengembangan aplikasi selanjutnya.

## 8. Evaluasi dan Rekomendasi

Berdasarkan hasil pengujian yang telah dilakukan, fitur utama aplikasi dapat berjalan sesuai dengan skenario pengujian.

Pengujian mencakup proses autentikasi, pengelolaan data barang, API, pagination, dan pencarian AJAX. Proses debugging juga dilakukan untuk memeriksa komunikasi antara browser dan server serta alur pencarian data.

Evaluasi performa dilakukan pada dua halaman, sedangkan pengujian usability memperoleh rata-rata penilaian sebesar 4,06 dari 5.

Beberapa rekomendasi pengembangan aplikasi selanjutnya adalah:

1. Meningkatkan keamanan autentikasi dan pengelolaan sesi.
2. Mengembangkan validasi input agar lebih konsisten.
3. Mengoptimalkan pemuatan data ketika jumlah data semakin banyak.
4. Meningkatkan tampilan agar lebih responsif pada berbagai ukuran layar.
5. Melakukan pengujian usability dengan jumlah responden yang lebih banyak.
6. Melakukan evaluasi performa secara berkala.

## 9. Refleksi Praktikum

### 9.1 Apa tujuan pengujian fungsional?

Pengujian fungsional bertujuan memastikan fitur aplikasi berjalan sesuai fungsi yang telah ditentukan.

### 9.2 Apa perbedaan pengujian fungsional dan usability?

Pengujian fungsional berfokus pada kebenaran fungsi aplikasi, sedangkan usability berfokus pada kemudahan dan kenyamanan pengguna.

### 9.3 Mengapa debugging diperlukan?

Debugging diperlukan untuk menemukan penyebab kesalahan pada aplikasi sehingga dapat dilakukan perbaikan.

### 9.4 Apa fungsi Developer Tools?

Developer Tools digunakan untuk memeriksa elemen halaman, pesan error pada Console, request pada Network, serta payload dan response dari server.

### 9.5 Mengapa performa aplikasi perlu dievaluasi?

Evaluasi performa diperlukan untuk mengetahui proses pemuatan halaman dan membantu meningkatkan pengalaman pengguna.

### 9.6 Apa manfaat pagination dan AJAX?

Pagination membantu membatasi jumlah data yang ditampilkan dalam satu halaman, sedangkan AJAX memungkinkan data dimuat tanpa refresh seluruh halaman.

### 9.7 Apa manfaat pengujian usability?

Pengujian usability membantu mengetahui pengalaman pengguna sehingga pengembang dapat menentukan bagian yang perlu ditingkatkan.

## 10. Kesimpulan

Berdasarkan Praktikum 13 yang telah dilakukan, dapat disimpulkan bahwa pengujian merupakan bagian penting dalam pengembangan aplikasi web.

Pengujian fungsional dilakukan terhadap fitur autentikasi, pengelolaan data barang, API, pagination, pencarian AJAX, dan logout. Seluruh skenario pengujian yang dilakukan berhasil dijalankan.

Debugging dilakukan menggunakan Developer Tools untuk memeriksa Console, Network, payload, dan response. Evaluasi performa dilakukan pada halaman daftar barang dan halaman login.

Pengujian usability dilakukan kepada tiga responden dengan enam pernyataan dan memperoleh rata-rata penilaian sebesar 4,06 dari 5.

Melalui praktikum ini, diperoleh pemahaman mengenai pentingnya pengujian fungsional, debugging, evaluasi performa, dan usability dalam menghasilkan aplikasi web yang berjalan dengan baik dan mudah digunakan.


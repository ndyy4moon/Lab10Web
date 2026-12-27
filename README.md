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

## 1. Deskripsi Praktikum

Praktikum 13 membahas pengujian kualitas aplikasi web yang telah dikembangkan pada praktikum sebelumnya. Pengujian dilakukan untuk memastikan fitur aplikasi berjalan dengan baik, menemukan kesalahan, memeriksa performa, serta mengevaluasi kemudahan penggunaan aplikasi.

Pada praktikum ini dilakukan beberapa kegiatan, yaitu pengujian fungsional, debugging menggunakan Chrome Developer Tools, audit performa, usability testing, serta pengembangan fitur tambahan Pagination dan pencarian data menggunakan AJAX dengan Fetch API.

Pengembangan dilakukan pada project Lab10Web yang sudah ada, dengan database `latihan1` dan tabel `data_barang`.

## 2. Tujuan Praktikum

1. Memahami proses pengujian aplikasi web.
2. Membuat dan menjalankan test case.
3. Menguji fitur autentikasi dan pengelolaan data.
4. Melakukan debugging menggunakan Developer Tools.
5. Memeriksa request dan response pada aplikasi.
6. Melakukan audit performa halaman.
7. Melakukan usability testing kepada pengguna.
8. Mengembangkan fitur Pagination.
9. Mengimplementasikan pencarian data menggunakan Fetch API.
10. Menangani kondisi data kosong dan request gagal.

## 3. Perangkat dan Lingkungan Pengujian

### A. Perangkat yang Digunakan

| Perangkat | Keterangan |
|---|---|
| Sistem Operasi | Windows 11 |
| Web Server | Apache |
| Database Server | MySQL/MariaDB |
| Bahasa Pemrograman | PHP |
| Frontend | HTML, CSS, JavaScript |
| Editor Kode | Visual Studio Code |
| Local Server | XAMPP |
| Browser | Google Chrome |
| Developer Tools | Chrome DevTools |

### B. Konfigurasi Database

| Keterangan | Nilai |
|---|---|
| Nama Database | latihan1 |
| Nama Tabel | data_barang |
| Database Management | MySQL/MariaDB |
| Koneksi | MySQLi |

Database digunakan untuk menyimpan dan mengambil data barang yang ditampilkan pada aplikasi.

![Database](screenshot13/database.png)

### C. Alamat Pengujian

Halaman utama aplikasi:

`http://localhost/lab10_php_oop/`

Halaman Pagination:

`http://localhost/lab10_php_oop/barang/pagination`

Endpoint API Pagination:

`http://localhost/lab10_php_oop/api/barang-list.php`

## 4. Pengujian Fungsional

Pengujian fungsional dilakukan untuk memastikan setiap fitur aplikasi dapat berjalan sesuai dengan fungsi yang diharapkan.

### A. Skenario Pengujian

| No. | Fitur yang Diuji | Hasil yang Diharapkan |
|---|---|---|
| 1 | Login valid | Pengguna berhasil masuk |
| 2 | Login tidak valid | Sistem menolak login |
| 3 | Logout | Pengguna berhasil keluar |
| 4 | Akses tanpa sesi | Sistem menolak akses |
| 5 | Menambahkan barang | Data barang berhasil ditambahkan |
| 6 | Mengubah barang | Data barang berhasil diperbarui |
| 7 | Menghapus barang | Data barang berhasil dihapus |
| 8 | Validasi form | Input tidak valid ditolak |
| 9 | API valid | API memberikan respons JSON |
| 10 | API tidak valid | API memberikan respons kesalahan |

### B. Hasil Pengujian

Pengujian dilakukan dengan menjalankan fitur aplikasi secara langsung melalui browser.

![Login Valid](screenshot13/loginvalid.png)

![Login Tidak Valid](screenshot13/logintidakvalid.png)

![Logout](screenshot13/logout.png)

![Akses Tanpa Sesi](screenshot13/aksestanpasesi.png)

![Create Barang](screenshot13/createbarang.png)

![Update Barang](screenshot13/updatebarang.png)

![Delete Barang](screenshot13/deletebarang.png)

![Validasi Form](screenshot13/validasiform.png)

## 5. Debugging Menggunakan Chrome Developer Tools

Debugging merupakan proses mencari dan memperbaiki kesalahan pada aplikasi. Pada praktikum ini, debugging dilakukan menggunakan Chrome Developer Tools.

Beberapa bagian yang digunakan:

| Bagian | Fungsi |
|---|---|
| Console | Memeriksa pesan error JavaScript |
| Network | Memeriksa request dan response |
| Payload | Melihat data yang dikirim ke server |
| Response | Melihat data yang dikembalikan server |
| Developer Tools | Membantu menganalisis masalah aplikasi |

### A. Developer Tools

Developer Tools digunakan untuk memeriksa kondisi aplikasi ketika dijalankan melalui browser.

![Developer Tools](screenshot13/developertools.png)

### B. Console

Console digunakan untuk melihat pesan error dan informasi yang dihasilkan oleh JavaScript.

![Debug Console](screenshot13/debugconsole.png)

### C. Network

Network digunakan untuk memeriksa komunikasi antara browser dan server.

![Debug Network API](screenshot13/debugnetworkAPI.png)

### D. Payload

Payload digunakan untuk melihat data yang dikirim oleh browser melalui request.

![Debug Payload](screenshot13/debugpayload.png)

### E. Response

Response digunakan untuk memeriksa hasil yang dikirimkan server setelah menerima request.

![Debug Response](screenshot13/debugresponse.png)

## 6. Audit Performa

Audit performa dilakukan untuk mengetahui kondisi dan kecepatan pemuatan halaman aplikasi.

Pengujian dilakukan pada dua halaman, yaitu halaman daftar barang dan halaman login.

### A. Audit Performa Halaman Barang

Pemeriksaan dilakukan untuk mengetahui performa halaman daftar barang ketika diakses melalui browser.

![Audit Performa Barang](screenshot13/auditperformabarang.png)

### B. Audit Performa Halaman Login

Pemeriksaan juga dilakukan pada halaman login untuk melihat performa halaman tersebut.

![Audit Performa Login](screenshot13/auditperformalogin.png)

### C. Evaluasi

Hasil audit digunakan sebagai bahan evaluasi untuk mengetahui bagian aplikasi yang dapat ditingkatkan. Pemeriksaan performa membantu mengetahui proses pemuatan halaman dan aktivitas resource yang digunakan aplikasi.

## 7. Usability Testing

Usability testing dilakukan untuk mengetahui kemudahan penggunaan aplikasi berdasarkan pengalaman pengguna secara langsung.

### A. Responden

Pengujian dilakukan kepada tiga responden.

### B. Pertanyaan Kuesioner

Penilaian menggunakan skala 1 sampai 5 dengan enam pernyataan berikut:

1. Saya dapat memahami struktur navigasi aplikasi.
2. Label menu dan tombol mudah dipahami.
3. Formulir mudah diisi dan memberikan umpan balik yang jelas.
4. Saya dapat menyelesaikan tugas tanpa banyak bantuan.
5. Tampilan aplikasi konsisten pada halaman yang saya gunakan.
6. Saya merasa nyaman menggunakan aplikasi ini.

Keterangan skala penilaian:

| Skor | Keterangan |
|---|---|
| 1 | Sangat Tidak Setuju |
| 2 | Tidak Setuju |
| 3 | Netral |
| 4 | Setuju |
| 5 | Sangat Setuju |

### C. Hasil Kuesioner

| Responden | Total Skor |
|---|---:|
| Responden 1 | 24 |
| Responden 2 | 25 |
| Responden 3 | 24 |
| **Jumlah** | **73** |

### D. Perhitungan Nilai Rata-Rata

Jumlah seluruh jawaban:

`3 responden x 6 pernyataan = 18 jawaban`

Perhitungan:

`73 / 18 = 4,06`

Berdasarkan hasil tersebut, diperoleh nilai rata-rata sebesar **4,06 dari skala 5**.

### E. Evaluasi

Hasil kuesioner menunjukkan bahwa aplikasi memperoleh penilaian yang cukup baik dari ketiga responden. Penilaian tersebut dapat digunakan sebagai bahan evaluasi untuk meningkatkan kemudahan navigasi, penggunaan formulir, dan kenyamanan pengguna.

Hasil ini merupakan evaluasi sederhana berdasarkan tiga responden dan tidak mewakili seluruh populasi pengguna.

## 8. Implementasi Pagination dan Pencarian AJAX

### A. Deskripsi

Pada materi tambahan dilakukan pengembangan fitur Pagination dan pencarian data berbasis AJAX menggunakan Fetch API.

Pagination digunakan untuk membagi data barang menjadi beberapa halaman. AJAX memungkinkan browser mengambil data dari server tanpa harus memuat ulang seluruh halaman.

### B. Tujuan Pengembangan

1. Memahami penggunaan Pagination pada aplikasi web.
2. Menggunakan LIMIT dan OFFSET pada query database.
3. Mengambil data melalui Fetch API.
4. Menampilkan data tanpa reload halaman.
5. Menggabungkan fitur pencarian dan Pagination.
6. Menangani data kosong dan request gagal.

### C. Struktur File Tambahan

File yang digunakan dalam pengembangan fitur ini:

| File | Fungsi |
|---|---|
| `api/barang-list.php` | Endpoint untuk mengambil data barang dalam format JSON |
| `assets/js/barang-list.js` | Mengatur pencarian dan Pagination menggunakan Fetch API |
| `module/barang/pagination.php` | Menampilkan halaman Pagination |
| `class/Database.php` | Mengelola query dan pengambilan data dari database |
| `index.php` | Mengatur routing halaman Pagination |

### D. Cara Kerja Pagination

Pagination membatasi jumlah data yang ditampilkan dalam satu halaman.

Pada praktikum ini, jumlah data yang ditampilkan adalah 5 barang per halaman.

Rumus OFFSET:

`OFFSET = (halaman - 1) x jumlah data per halaman`

Contoh:

Halaman 1:

`OFFSET = (1 - 1) x 5 = 0`

Halaman 2:

`OFFSET = (2 - 1) x 5 = 5`

Dengan demikian, data barang ditampilkan secara bertahap sesuai nomor halaman.

### E. Cara Kerja AJAX

1. Pengguna membuka halaman Pagination.
2. JavaScript mengirim request ke endpoint API.
3. Server menerima parameter halaman dan kata kunci pencarian.
4. Server mengambil data dari database.
5. Server mengirimkan hasil dalam format JSON.
6. JavaScript menerima response dari server.
7. Daftar barang dan navigasi halaman diperbarui tanpa reload penuh.

### F. Fitur yang Dikembangkan

- Menampilkan maksimal 5 barang dalam satu halaman.
- Navigasi halaman berikutnya dan sebelumnya.
- Pencarian barang berdasarkan kata kunci.
- Mengambil data menggunakan Fetch API.
- Menggunakan debounce pada pencarian.
- Mengembalikan halaman ke halaman pertama ketika kata kunci berubah.
- Menampilkan pesan ketika data tidak ditemukan.
- Menangani request yang gagal.

### G. Pengujian Pagination

Pengujian dilakukan dengan membuka halaman Pagination dan mencoba berpindah halaman.

![Pagination Halaman 1](screenshot13/paginationhalaman1.png)

![Pagination Halaman 2](screenshot13/paginationhalaman2.png)

### H. Pengujian Pencarian

Pencarian dilakukan dengan memasukkan kata kunci barang pada kolom pencarian.

![Pencarian Berhasil](screenshot13/pencarianberhasil.png)

![Pencarian Kosong](screenshot13/pencariankosong.png)

![Input Pencarian Kosong](screenshot13/inputpencariankosong.png)

![Pencarian dari Halaman Akhir](screenshot13/pencariandarihalamanakhir.png)

### I. Pengujian Network AJAX

Pengujian Network dilakukan untuk memeriksa request yang dikirim oleh Fetch API dan response yang diterima dari server.

![Network AJAX](screenshot13/networkajax.png)

![Request Gagal](screenshot13/requestgagal.png)

## 9. Pengujian API

Pengujian API dilakukan untuk memastikan endpoint dapat memberikan respons sesuai dengan kondisi request.

### A. API Valid

Pengujian dilakukan dengan mengirim request yang sesuai sehingga endpoint memberikan respons yang diharapkan.

![API Valid](screenshot13/APIvalid.png)

### B. API Tidak Valid

Pengujian dilakukan untuk mengetahui respons ketika request tidak sesuai atau tidak dapat diproses.

![API Invalid](screenshot13/APIinvalid.png)

## 10. Analisis dan Rekomendasi

Berdasarkan pengujian aplikasi, terdapat beberapa hal yang perlu diperhatikan dalam pengembangan selanjutnya.

| No. | Aspek | Evaluasi | Rekomendasi |
|---|---|---|---|
| 1 | Autentikasi | Akses pengguna perlu diperiksa melalui sesi login | Mempertahankan pemeriksaan autentikasi |
| 2 | Validasi | Input perlu diperiksa sebelum diproses | Mempertahankan validasi pada sisi server |
| 3 | API | Request dan response perlu diperiksa | Mempertahankan format JSON dan penanganan error |
| 4 | Pagination | Data ditampilkan secara bertahap | Menyesuaikan jumlah data sesuai kebutuhan |
| 5 | Pencarian | Pencarian dilakukan tanpa reload halaman | Mempertahankan penggunaan Fetch API dan debounce |
| 6 | Usability | Kemudahan penggunaan perlu dievaluasi | Meningkatkan navigasi dan kejelasan informasi |

## 11. Struktur Folder Dokumentasi Screenshot

Seluruh dokumentasi screenshot Praktikum 13 disimpan di dalam folder `screenshot13` yang berada di dalam folder `Lab10_php_oop`.

```text
Lab10_php_oop/
├── screenshot13/
│   ├── aksestanpasesi.png
│   ├── APIinvalid.png
│   ├── APIvalid.png
│   ├── auditperformabarang.png
│   ├── auditperformalogin.png
│   ├── createbarang.png
│   ├── database.png
│   ├── debugconsole.png
│   ├── debugnetworkAPI.png
│   ├── debugpayload.png
│   ├── debugresponse.png
│   ├── deletebarang.png
│   ├── developertools.png
│   ├── inputpencariankosong.png
│   ├── logintidakvalid.png
│   ├── loginvalid.png
│   ├── logout.png
│   ├── networkajax.png
│   ├── paginationhalaman1.png
│   ├── paginationhalaman2.png
│   ├── pencarianberhasil.png
│   ├── pencariandarihalamanakhir.png
│   ├── pencariankosong.png
│   ├── requestgagal.png
│   ├── updatebarang.png
│   └── validasiform.png

## 12. Kendala dan Solusi

Selama pengerjaan Praktikum 13, terdapat beberapa kendala yang ditemukan, baik ketika melakukan pengujian aplikasi maupun saat mengembangkan fitur Pagination dan pencarian AJAX.

### A. Kendala Pengujian API

Ketika melakukan pengujian API, diperlukan pemeriksaan terhadap request dan response untuk mengetahui apakah data berhasil diproses oleh server.

**Solusi:** Menggunakan tab Network pada Chrome Developer Tools untuk memeriksa status request, payload, dan response yang diterima.

### B. Kendala Pencarian dan Pagination

Pengujian pencarian perlu memperhatikan kondisi halaman yang sedang aktif. Ketika pengguna melakukan pencarian dari halaman terakhir, hasil pencarian perlu ditampilkan mulai dari halaman pertama.

**Solusi:** Mengatur ulang nomor halaman menjadi halaman pertama setiap kali kata kunci pencarian berubah.

### C. Kendala Request Gagal

Request AJAX dapat mengalami kegagalan ketika endpoint tidak dapat diakses atau server tidak memberikan respons sesuai harapan.

**Solusi:** Melakukan pemeriksaan melalui Network dan menyediakan penanganan error agar pengguna mendapatkan informasi ketika request gagal.

## 13. Kesimpulan

Berdasarkan Praktikum 13 yang telah dilakukan, dapat disimpulkan bahwa pengujian merupakan bagian penting dalam pengembangan aplikasi web. Pengujian fungsional membantu memastikan setiap fitur berjalan sesuai kebutuhan, sedangkan debugging membantu menemukan dan menganalisis kesalahan pada aplikasi.

Audit performa dilakukan untuk mengevaluasi kondisi halaman, sementara usability testing digunakan untuk mengetahui kemudahan aplikasi berdasarkan pengalaman pengguna. Berdasarkan hasil kuesioner dari tiga responden, diperoleh rata-rata penilaian sebesar 4,06 dari skala 5.

Selain itu, pengembangan Pagination dan pencarian AJAX menggunakan Fetch API membuat proses menampilkan dan mencari data barang menjadi lebih praktis tanpa harus memuat ulang seluruh halaman.

Dengan adanya pengujian dan evaluasi ini, aplikasi dapat diketahui kondisinya serta memiliki beberapa rekomendasi untuk pengembangan selanjutnya.

## 14. Pertanyaan Refleksi

### 1. Apa perbedaan functional testing dan non-functional testing? Berikan contohnya.

Functional testing digunakan untuk menguji apakah fitur aplikasi berjalan sesuai fungsinya. Contohnya adalah pengujian login, tambah barang, ubah barang, dan hapus barang.

Non-functional testing digunakan untuk menguji kualitas aplikasi, seperti performa, keamanan, dan kemudahan penggunaan.

### 2. Mengapa test case harus memiliki expected result dan actual result?

Expected result merupakan hasil yang diharapkan, sedangkan actual result merupakan hasil yang benar-benar diperoleh saat pengujian. Keduanya diperlukan untuk membandingkan hasil pengujian dan menentukan apakah suatu fitur berhasil atau gagal.

### 3. Bagaimana cara membedakan masalah pada frontend, backend, database, dan API?

Masalah frontend biasanya berkaitan dengan tampilan atau interaksi pengguna. Masalah backend berkaitan dengan proses yang dijalankan pada server. Masalah database berkaitan dengan penyimpanan dan pengambilan data, sedangkan masalah API berkaitan dengan komunikasi antara aplikasi dan server.

### 4. Mengapa error detail tidak boleh ditampilkan pada aplikasi production?

Error detail dapat memperlihatkan informasi internal aplikasi, seperti struktur file atau konfigurasi server. Informasi tersebut sebaiknya tidak ditampilkan kepada pengguna karena dapat menimbulkan risiko keamanan. Detail kesalahan sebaiknya disimpan dalam log server.

### 5. Indikator apa saja yang dapat digunakan untuk mengukur performa aplikasi web?

Beberapa indikator yang dapat digunakan adalah waktu respons, ukuran halaman, jumlah request, waktu pemuatan resource, dan hasil audit Lighthouse. Indikator tersebut membantu mengetahui kondisi performa aplikasi.

### 6. Temuan usability apa yang paling menghambat pengguna dan bagaimana cara memperbaikinya?

Usability testing dapat membantu menemukan bagian aplikasi yang masih membingungkan pengguna, misalnya navigasi atau penggunaan formulir. Perbaikannya dapat dilakukan dengan memperjelas label menu, memberikan pesan validasi, dan membuat tampilan lebih konsisten.

### 7. Mengapa pengujian ulang perlu dilakukan setelah memperbaiki kode?

Pengujian ulang diperlukan untuk memastikan bahwa perbaikan berhasil menyelesaikan masalah dan tidak menimbulkan kesalahan baru pada fitur lainnya.

## 15. Referensi

1. Modul Praktikum 13 -- Testing, Debugging, Evaluasi Performa dan Usability.
2. PHP Documentation: https://www.php.net/docs.php
3. MDN Web Docs: https://developer.mozilla.org/
4. Chrome DevTools Documentation: https://developer.chrome.com/docs/devtools/
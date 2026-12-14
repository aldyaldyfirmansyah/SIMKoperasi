# ANALISIS PROJECT LARAVEL UNTUK LAPORAN MAGANG

## Catatan Metodologi

Analisis ini disusun berdasarkan penelusuran statis terhadap source code pada project Laravel. Kesimpulan hanya dibuat berdasarkan implementasi yang ditemukan pada route, controller, model, migration, middleware, provider, view, konfigurasi dependency, dan test. Fitur yang hanya memiliki route atau tampilan tetapi belum terbukti melalui pengujian runtime disebut sebagai tersedia secara struktur atau belum terverifikasi. Nilai password, application key, token, dan credential tidak dicantumkan.

# BAB I – PENDAHULUAN

## 1.1 Latar Belakang Project

Project ini merupakan aplikasi berbasis web yang dibangun menggunakan Laravel. Aplikasi digunakan untuk mengelola data barang, kategori, supplier, dapur, pre-order, daftar belanja, serta transaksi barang masuk dan keluar. Aplikasi juga menyediakan dashboard untuk menampilkan ringkasan kondisi persediaan, transaksi, supplier, dan aktivitas pengguna.

Sistem memiliki autentikasi pengguna dan pembagian akses berdasarkan empat role, yaitu `superadmin`, `keuangan`, `supplier`, dan `aslap`. Dengan pembagian ini, pengguna dapat mengakses modul sesuai peran yang diberikan.

## 1.2 Tujuan Pembuatan Sistem

Berdasarkan fitur yang ditemukan, tujuan sistem adalah:

1. Menyediakan proses login dan pengelolaan akun pengguna.
2. Membatasi akses pengguna berdasarkan role.
3. Mengelola data master seperti barang, kategori, supplier, dan dapur.
4. Mengelola proses pre-order dan daftar belanja.
5. Mencatat transaksi barang masuk dan barang keluar.
6. Menampilkan informasi ringkas dan statistik operasional melalui dashboard.
7. Menyediakan beberapa fasilitas ekspor data.

## 1.3 Gambaran Umum Aplikasi

Aplikasi menggunakan pola Laravel dengan route web sebagai pintu masuk permintaan, controller sebagai pengolah proses, model Eloquent sebagai penghubung ke database, dan Blade sebagai penyaji halaman. Pengguna yang belum login diarahkan ke halaman login. Pengguna yang berhasil login dapat membuka dashboard dan modul lain sesuai middleware role pada route.

# BAB II – GAMBARAN UMUM PROJECT

## 2.1 Teknologi yang Digunakan

Teknologi dan dependency yang ditemukan pada `composer.json` adalah:

- PHP versi `^8.2`.
- Laravel Framework versi `^12.0`.
- Laravel Breeze versi `^2.4` untuk kerangka autentikasi.
- Laravel Excel versi `^3.1` untuk ekspor data.
- Doctrine DBAL untuk mendukung perubahan struktur kolom melalui migration tertentu.
- PHPUnit versi `^11.5` untuk pengujian.
- Laravel Pint untuk konsistensi format kode.
- Laravel Sail untuk kebutuhan lingkungan pengembangan.
- Faker untuk pembuatan data pengujian.

Bahasa pemrograman utama adalah PHP. Tampilan menggunakan Blade pada folder `resources/views`, sedangkan asset frontend dikelola melalui package Node/NPM.

## 2.2 Struktur Aplikasi

Struktur penting project adalah sebagai berikut:

- `app/Http/Controllers/`: controller fitur aplikasi dan autentikasi.
- `app/Http/Controllers/Auth/`: controller login, logout, registrasi, password, dan verifikasi email.
- `app/Http/Middleware/`: middleware pembatas akses.
- `app/Models/`: model Eloquent untuk berkomunikasi dengan tabel database.
- `app/Http/Requests/`: request khusus, termasuk validasi login.
- `app/Exports/`: class ekspor data.
- `routes/web.php`: route fitur utama setelah autentikasi.
- `routes/auth.php`: route autentikasi.
- `resources/views/`: halaman Blade.
- `database/migrations/`: definisi dan perubahan tabel database.
- `tests/`: pengujian fitur.

## 2.3 Arsitektur Sistem

Alur umum sistem adalah:

1. Browser mengirim permintaan ke route.
2. Route memeriksa middleware seperti `auth` atau `role`.
3. Controller memproses parameter dan menjalankan query melalui model.
4. Model Eloquent mengambil atau mengubah data pada database.
5. Controller mengirim hasil ke view Blade atau melakukan redirect.
6. View menampilkan data kepada pengguna.

Pendaftaran, login, logout, reset password, dan verifikasi email memakai pola autentikasi Laravel Breeze. Database yang dikonfigurasi adalah MySQL. Session menggunakan driver database.

## 2.4 Gambaran Database

Tabel atau kelompok data yang berkaitan dengan aplikasi meliputi:

- `users`: menyimpan akun pengguna dan role.
- `sessions`: menyimpan session login ketika session driver database digunakan.
- `password_reset_tokens`: menyimpan data token reset password.
- `items`: menyimpan data barang dan stok.
- `categories`: menyimpan kategori barang.
- `suppliers`: menyimpan data supplier.
- `dapurs`: menyimpan data dapur.
- `pre_orders`: menyimpan data utama pre-order.
- `pre_order_items`: menyimpan rincian barang pada pre-order.
- `list_belanja`: menyimpan daftar belanja dan status/realisasinya.
- `transactions`: menyimpan transaksi barang masuk atau keluar.

Migration pembentukan dan perubahan tabel berada di `database/migrations/`. Detail kolom dapat berubah mengikuti migration tambahan yang dijalankan setelah migration awal.

## 2.5 Catatan Konfigurasi

Konfigurasi `.env` menunjukkan environment pengembangan lokal, database MySQL, session database, queue database, cache database, dan mail driver log. Nilai rahasia tidak dicantumkan. Mode debug aktif pada konfigurasi yang diperiksa, sehingga konfigurasi tersebut perlu ditinjau kembali jika digunakan pada production.

# BAB III – PELAKSANAAN KEGIATAN MAGANG

## 3.1 Deskripsi Pekerjaan

Bagian pekerjaan yang dianalisis mencakup dua kelompok utama:

1. Implementasi authentication dan hak akses pengguna.
2. Pengelolaan data dan statistik pada dashboard.

Pekerjaan tersebut berhubungan dengan route, controller, middleware, model, migration, dan view.

## 3.2 Implementasi Authentication

### 3.2.1 Proses Login

Route login berada di `routes/auth.php:20-23`, terdiri atas method GET untuk menampilkan halaman login dan method POST untuk memproses login. Controller yang digunakan adalah `app/Http/Controllers/Auth/AuthenticatedSessionController.php`.

Method `create()` menampilkan view login. Method `store()` memanggil `$request->authenticate()`, meregenerasi session, kemudian mengarahkan pengguna ke route dashboard. Validasi email dan password dilakukan melalui request login Laravel pada `app/Http/Requests/Auth/LoginRequest.php`. Password tidak dibandingkan secara manual di controller; proses autentikasi menggunakan mekanisme autentikasi Laravel.

Halaman login berada di `resources/views/auth/login.blade.php`.

### 3.2.2 Validasi Email dan Password

Pada proses login, request memvalidasi kredensial yang diberikan dan melakukan autentikasi terhadap user provider Laravel. Model `User` menggunakan `Authenticatable`, sehingga dapat dipakai oleh guard web.

Pada `app/Models/User.php:34-37`, atribut `password` dan `remember_token` disembunyikan dari serialisasi. Pada `app/Models/User.php:44-49`, password menggunakan cast `hashed`. Pada proses registrasi, password juga dibuat menggunakan `Hash::make()` di `app/Http/Controllers/Auth/RegisteredUserController.php:39-43`.

Test `tests/Feature/Auth/AuthenticationTest.php` membuktikan secara statis melalui test yang tersedia bahwa halaman login dapat dirender, user dapat login, password salah ditolak, dan user dapat logout. Test tersebut tetap berbeda dari verifikasi seluruh kombinasi role pada runtime.

### 3.2.3 Proses Logout

Route logout berada di `routes/auth.php:57-58`. Controller `AuthenticatedSessionController.php:37-46` melakukan tiga langkah penting:

1. Menjalankan logout pada guard `web`.
2. Meng-invalidate session.
3. Meregenerasi token CSRF.

Setelah itu pengguna diarahkan ke halaman `/`. Mekanisme tersebut mengakhiri sesi login dan mengurangi risiko penggunaan session lama.

### 3.2.4 Session dan Keamanan Autentikasi

Session menggunakan database berdasarkan konfigurasi project. Tabel `sessions` dibuat pada `database/migrations/0001_01_01_000000_create_users_table.php:31-38`. Session diregenerasi setelah login pada controller autentikasi dan di-invalidate ketika logout.

Model User menggunakan `hidden` untuk password dan remember token. Model tersebut juga memakai `SoftDeletes` pada `app/Models/User.php:10-15`. Namun, migration yang diperiksa perlu dipastikan memiliki kolom `deleted_at` yang sesuai agar penggunaan soft delete berjalan konsisten.

## 3.3 Registrasi, Reset Password, dan Pengelolaan Akun

### Registrasi

Route registrasi berada di `routes/auth.php:15-18`. Controller `RegisteredUserController.php:31-49` memvalidasi nama, email unik, dan password terkonfirmasi, membuat user, mengirim event `Registered`, login otomatis, lalu mengarahkan ke dashboard.

Controller registrasi tidak menerima field `role` dari request publik. Karena itu, role tidak ditetapkan dari form registrasi pada kode yang diperiksa. Namun, default role bergantung pada schema database. Migration awal memakai default `admin`, sedangkan migration lanjutan mengubah kolom role menjadi string dengan default `aslap`. Ketidaksesuaian ini perlu diperhatikan.

### Reset password dan verifikasi email

`routes/auth.php:25-35` menyediakan route forgot password, reset password, prompt verifikasi email, verifikasi email, pengiriman ulang notifikasi, konfirmasi password, dan update password. Fitur tersebut tersedia secara struktur melalui controller Breeze.

Belum ditemukan bukti bahwa route dashboard dan modul utama menggunakan middleware `verified`. Route utama pada `routes/web.php:19-21` hanya menggunakan middleware `auth`. Mail dikonfigurasi menggunakan driver log, sehingga pengiriman email ke provider eksternal belum terbukti.

### Pengelolaan akun

Route profile berada di `routes/web.php:69-72` dan menyediakan edit, update, serta penghapusan akun. Manajemen user berada di `routes/web.php:101-107` dan dibatasi untuk `superadmin`. `UserController` menyediakan daftar user, pembuatan user, penghapusan user, dan restore user. Controller juga mencegah user menghapus dirinya sendiri serta mencegah penghapusan user dengan role `superadmin` berdasarkan logika yang ditemukan.

## 3.4 Implementasi Empat Role Pengguna

Role yang digunakan pada aplikasi adalah `superadmin`, `keuangan`, `supplier`, dan `aslap`. Validasi role untuk manajemen user terlihat pada `app/Http/Controllers/UserController.php:24`. Tampilan dashboard juga menampilkan role pengguna pada `resources/views/dashboard.blade.php:23-25`.

### Superadmin

Route yang terbukti dibatasi untuk superadmin meliputi:

- Manajemen supplier, `routes/web.php:23-24`.
- Manajemen user, `routes/web.php:101-107`.
- Dapur dan kategori bersama Aslap, `routes/web.php:29-37`.
- Pre-order, daftar belanja, transaksi, ekspor tertentu, profile, dan dashboard sesuai route terkait.

### Keuangan

Keuangan mendapat akses pada route pre-order di `routes/web.php:42-50`, daftar belanja dan ekspor di `routes/web.php:57-67`, serta transaksi dan ekspor harga di `routes/web.php:82-93`. Dashboard dan profile tersedia bagi semua user yang lolos middleware `auth`.

### Supplier

Supplier mendapat akses pada daftar belanja melalui `routes/web.php:57-62`, serta dashboard, profile, dan route lain yang hanya mensyaratkan `auth`. Supplier tidak termasuk dalam group utama pre-order, transaksi, atau manajemen user.

### Aslap

Aslap mendapat akses pada manajemen dapur dan kategori bersama superadmin melalui `routes/web.php:29-37`. Aslap juga dapat membuka dashboard dan profile. Tidak ditemukan pembatasan route khusus yang secara eksplisit memberikan akses verifikasi delivery kepada Aslap.

## 3.5 Implementasi Hak Akses

Middleware role berada di `app/Http/Middleware/RoleMiddleware.php`. Middleware mengambil user dari request, menolak user tanpa role dengan HTTP 403, menormalisasi role menjadi huruf kecil, memecah daftar role yang dipisahkan koma, lalu menolak role yang tidak cocok. Alias `role` didaftarkan pada `bootstrap/app.php:15-19`.

Selain middleware, `app/Providers/AppServiceProvider.php` mendefinisikan Gate:

- `Gate::before` memberikan akses penuh untuk superadmin.
- `manage-preorder` untuk superadmin dan keuangan.
- `view-list_belanja` untuk superadmin, keuangan, dan supplier.
- `verify-delivery` untuk superadmin dan aslap.

Dari penelusuran route dan controller, penggunaan Gate secara eksplisit belum terlihat konsisten. Pengendalian akses yang benar-benar terlihat pada route terutama menggunakan middleware `auth` dan `role`.

### Pembatasan akses yang ditemukan

- Dashboard hanya memakai `auth` sehingga dapat dibuka seluruh user login.
- Supplier dibatasi dengan `role:superadmin`.
- Dapur dan kategori dibatasi dengan `role:superadmin,aslap`.
- Pre-order utama dibatasi dengan `role:superadmin,keuangan`.
- Daftar belanja dibatasi dengan `role:superadmin,keuangan,supplier`.
- Transaksi dibatasi dengan `role:superadmin,keuangan`.
- Manajemen user dibatasi dengan `role:superadmin`.

### Ketidakkonsistenan hak akses

1. Route `update-supplier`, `update-penerima`, dan alias `/pre_order` pada `routes/web.php:52-55` hanya berada dalam group `auth`, bukan group role. Dengan demikian semua user login secara route-level dapat mencoba action tersebut.
2. Route barang pada `routes/web.php:74-79` hanya menggunakan `auth`, sehingga seluruh user login dapat mengakses tambah, lihat, dan hapus barang.
3. Route ekspor kategori pada `routes/web.php:95-96` hanya menggunakan `auth`.
4. Gate `verify-delivery` memberi indikasi akses untuk Aslap, tetapi route `update-status` daftar belanja pada `routes/web.php:57-62` mencantumkan superadmin, keuangan, dan supplier, bukan Aslap.
5. Terdapat definisi resource transaksi sekaligus route manual transaksi pada `routes/web.php:84-93`, serta route pre-order yang didefinisikan lebih dari satu kali.

Temuan di atas adalah hasil audit source code, bukan kesimpulan bahwa seluruh celah tersebut pasti dapat dieksploitasi pada kondisi runtime.

## 3.6 Pengelolaan Data Dashboard

Dashboard diakses melalui `routes/web.php:19-21` dan diproses oleh `app/Http/Controllers/DashboardController.php:15-125`. Dashboard tidak memiliki filter role atau kepemilikan data; query yang digunakan bersifat agregat global.

### Filter periode

Controller membaca parameter `tahun` dengan default tahun berjalan dan parameter `bulan` dengan default `all` pada `DashboardController.php:17-19`. Jika bulan dipilih, nilainya dibatasi antara 1 dan 12.

### Data dan query dashboard

1. Barang masuk: jumlah `quantity` transaksi bertipe `in`, pada `DashboardController.php:27`.
2. Barang keluar: jumlah `quantity` transaksi bertipe `out`, pada baris 28.
3. Total barang: `Item::count()`, pada baris 29.
4. Total supplier: `Supplier::count()`, pada baris 30.
5. Total transaksi periode: jumlah transaksi setelah filter tahun dan bulan, pada baris 31.
6. Total list belanja: `ListBelanja::count()`, pada baris 32. Perhitungan ini tidak mengikuti filter periode.
7. Stok habis: item dengan stok kurang dari atau sama dengan nol, pada baris 33.
8. Stok menipis: item dengan stok antara satu sampai lima, pada baris 34.
9. Stok aman: item dengan stok lebih dari lima, pada baris 35.
10. Grafik transaksi bulanan: query `MONTH(transaction_date)` dan pengelompokan bulan pada baris 40-52.
11. Grafik transaksi harian: query `DAY(transaction_date)` dan pengelompokan hari pada baris 53-66.
12. Lima barang dengan barang keluar terbanyak: agregasi `SUM(quantity)` berdasarkan `item_id`, eager loading relasi `item`, pada baris 69-76.
13. Lima pengguna dengan transaksi terbanyak: agregasi berdasarkan `user_id`, eager loading relasi `user`, pada baris 78-85.
14. Lima daftar belanja terbaru: eager loading `preOrderItem.item`, `item`, `preOrder.dapur`, dan `orderedBy`, pada baris 87-90.
15. Lima item pre-order paling sering digunakan: `leftJoin` antara `pre_order_items` dan `items`, pengelompokan item, dan pembatasan lima data, pada baris 92-102.

### Pengiriman data ke view

Controller mengirim seluruh hasil ke view `dashboard` melalui array pada `DashboardController.php:104-125`. View utama berada di `resources/views/dashboard.blade.php` dan menampilkan nama pengguna, role, kartu statistik, filter periode, grafik transaksi, informasi stok, aktivitas, dan data pembelian.

### Perbedaan dashboard berdasarkan role

Tidak ditemukan controller dashboard terpisah berdasarkan role. Route dashboard sama untuk semua user login dan query tidak memfilter berdasarkan role. View dapat menampilkan nama serta role pengguna, tetapi sumber statistiknya tetap global. Dengan demikian perbedaan yang terbukti adalah identitas role yang ditampilkan, bukan perbedaan dataset dashboard.

## 3.7 File Source Code yang Berkaitan

### Authentication dan hak akses

| File | Fungsi dan hubungan |
|---|---|
| `routes/auth.php:15-58` | Route registrasi, login, password, verifikasi email, konfirmasi password, dan logout. |
| `routes/web.php:19-107` | Route dashboard, modul aplikasi, group middleware `auth`, group middleware `role`, profile, dan manajemen user. |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php:17-46` | Menampilkan login, memproses autentikasi, meregenerasi session, dan logout. |
| `app/Http/Controllers/Auth/RegisteredUserController.php:21-49` | Menampilkan registrasi, memvalidasi input, membuat user, login otomatis, dan redirect dashboard. |
| `app/Http/Requests/Auth/LoginRequest.php` | Validasi dan proses autentikasi kredensial login. |
| `app/Models/User.php:12-49` | Model akun, fillable role, atribut tersembunyi, cast password, dan soft delete. |
| `app/Http/Middleware/RoleMiddleware.php` | Memeriksa role user dan mengembalikan HTTP 403 bila role tidak sesuai. |
| `bootstrap/app.php:15-19` | Mendaftarkan alias middleware `role`. |
| `app/Providers/AppServiceProvider.php` | Mendefinisikan Gate untuk akses superadmin, pre-order, daftar belanja, dan verifikasi delivery. |
| `database/migrations/0001_01_01_000000_create_users_table.php:14-38` | Membuat users, password reset tokens, dan sessions. |
| `database/migrations/2026_09_02_071729_modify_role_column_in_users_table.php:9-15` | Mengubah role menjadi string dengan default `aslap`. |
| `resources/views/auth/login.blade.php` | Form tampilan login. |
| `resources/views/dashboard.blade.php:23-25` | Menampilkan identitas dan role user di dashboard. |
| `app/Http/Controllers/UserController.php` | Validasi role dan pengelolaan user oleh superadmin. |

### Dashboard dan data domain

| File | Fungsi dan hubungan |
|---|---|
| `app/Http/Controllers/DashboardController.php:15-125` | Mengambil agregat transaksi, stok, supplier, daftar belanja, aktivitas user, dan pre-order; kemudian mengirimkannya ke view. |
| `resources/views/dashboard.blade.php` | Menampilkan statistik, grafik, filter, aktivitas, dan informasi stok. |
| `app/Models/Item.php` | Model barang dan relasi dengan kategori serta transaksi. |
| `app/Models/Category.php` | Model kategori barang. |
| `app/Models/Supplier.php` | Model supplier yang digunakan untuk menghitung dan mengelola supplier. |
| `app/Models/Transaction.php` | Model transaksi dan relasi item, user, pre-order, serta dapur. |
| `app/Models/ListBelanja.php` | Model daftar belanja dan relasi pre-order, item, ordered user, dan verified user. |
| `app/Models/PreOrder.php` | Model pre-order dan relasi dapur, item, user pembuat, detail, daftar belanja, serta transaksi. |
| `app/Models/PreOrderItem.php` | Model detail pre-order dan relasi ke pre-order. |
| `app/Models/Dapur.php` | Model data dapur yang digunakan pada pre-order dan transaksi. |
| `database/migrations/` | Membentuk tabel domain dan perubahan field seperti supplier, harga, merek, penerima, dan keterangan pada detail pre-order. |
| `app/Http/Controllers/TransactionController.php` | Mengolah transaksi dan ekspor harga. |
| `app/Http/Controllers/ListBelanjaController.php` | Mengolah daftar belanja, realisasi, status, dan ekspor. |
| `app/Http/Controllers/PreOrderController.php` | Mengolah pre-order dan action perubahan supplier/penerima. |
| `app/Http/Controllers/BarangController.php` | Mengolah barang, stok, dan akses berdasarkan kategori. |

# BAB IV – HASIL DAN PEMBAHASAN

## 4.1 Hasil Implementasi Authentication

Source code telah menyediakan alur autentikasi standar Laravel Breeze. Pengguna dapat membuka form login, mengirim email dan password, memperoleh session setelah kredensial valid, dan diarahkan ke dashboard. Setelah logout, guard web dihentikan, session di-invalidasi, token CSRF dibuat ulang, dan pengguna diarahkan ke halaman awal.

Password disimpan melalui mekanisme hashing Laravel, tidak ditampilkan dalam serialisasi user, dan password reset tersedia secara struktur. Test autentikasi yang ditemukan mencakup halaman login, login berhasil, password salah, dan logout.

## 4.2 Hasil Implementasi Pembagian Hak Akses

Pembagian akses dilakukan terutama pada route menggunakan middleware `role`. Empat role telah muncul dalam validasi atau route, yaitu superadmin, keuangan, supplier, dan aslap. Superadmin memiliki area administrasi user dan supplier. Keuangan berfokus pada pre-order, daftar belanja, dan transaksi. Supplier memiliki akses daftar belanja. Aslap memiliki akses dapur dan kategori bersama superadmin.

Middleware menolak user tanpa role atau role yang tidak sesuai dengan HTTP 403. Mekanisme Gate juga telah didefinisikan, tetapi penggunaan Gate tidak terlihat merata pada seluruh route dan controller.

## 4.3 Hasil Pengelolaan Data Dashboard

Dashboard berhasil dirancang untuk menampilkan ringkasan data barang, stok, supplier, transaksi, daftar belanja, aktivitas pengguna, dan pre-order. Controller mengambil data dari model Eloquent dan query agregasi, kemudian mengirimkan hasilnya ke Blade.

Dashboard mendukung filter tahun dan bulan untuk data transaksi. Saat filter bulan adalah `all`, grafik ditampilkan per bulan. Saat bulan tertentu dipilih, grafik ditampilkan per hari pada bulan tersebut. Selain statistik angka, dashboard juga menyediakan data teratas dan aktivitas terbaru.

## 4.4 Cara Kerja Fitur dari Database sampai Tampilan

Contoh alur statistik barang keluar adalah sebagai berikut:

1. Pengguna membuka `/dashboard`.
2. Route `dashboard` menerima request setelah middleware `auth` berhasil.
3. `DashboardController::index()` membaca tahun dan bulan.
4. Controller membuat query pada model `Transaction`.
5. Database menghitung jumlah quantity transaksi bertipe `out` pada periode tersebut.
6. Controller juga mengambil relasi `item` untuk lima barang dengan jumlah keluar terbesar.
7. Hasil diletakkan dalam array data view.
8. `resources/views/dashboard.blade.php` menampilkan hasil sebagai kartu statistik dan grafik.

Alur yang sama digunakan untuk total supplier melalui model `Supplier`, total barang dan status stok melalui model `Item`, daftar belanja terbaru melalui model `ListBelanja`, serta statistik pre-order melalui model `PreOrderItem`.

## 4.5 Kendala atau Ketidaksesuaian yang Ditemukan

Temuan berikut dapat dibuktikan dari source code:

1. Migration awal users menggunakan enum `superadmin` dan `admin`, sedangkan aplikasi saat ini memakai empat role dan migration lanjutan mengubahnya menjadi string default `aslap`. Data lama dengan role `admin` belum terbukti telah dimigrasikan.
2. Beberapa route action pre-order hanya memakai `auth`, bukan middleware role.
3. Route barang dan ekspor kategori hanya memakai `auth`.
4. Gate dan route memiliki indikasi ketidaksesuaian pada akses verifikasi delivery Aslap.
5. Dashboard bersifat global dan tidak memiliki dataset berbeda berdasarkan role.
6. `totalListBelanja` tidak mengikuti filter tahun/bulan, berbeda dari beberapa statistik transaksi.
7. Route transaksi memiliki resource route dan route manual yang berulang.
8. Registrasi, reset password, dan verifikasi email tersedia secara struktur, tetapi pengiriman email aktual tidak terbukti karena mail driver menggunakan log.
9. Pengujian authorization untuk kombinasi empat role dan seluruh modul belum ditemukan.
10. Model User menggunakan soft delete, sementara migration awal yang diperiksa belum memperlihatkan kolom `deleted_at`; keberadaan migration tambahan perlu dipastikan.

## 4.6 Solusi yang Dapat Dibuktikan dari Project

Solusi yang memang terlihat di source code adalah penggunaan middleware role untuk sebagian besar modul, penggunaan session regeneration setelah login, invalidasi session ketika logout, hashing password, penyembunyian atribut sensitif, dan eager loading pada beberapa query dashboard untuk mengambil relasi terkait.

Tidak terdapat bukti yang cukup untuk menyatakan bahwa seluruh masalah pada bagian sebelumnya telah diselesaikan. Karena itu, laporan ini tidak menyatakan bahwa seluruh pembatasan role atau seluruh dashboard telah diuji berhasil pada database aktual.

# BAB V – PENUTUP

## 5.1 Kesimpulan

Project Laravel ini telah memiliki fondasi aplikasi yang cukup lengkap. Authentication meliputi login, logout, registrasi, password reset, verifikasi email, konfirmasi password, dan pengelolaan profile. Login menggunakan mekanisme Laravel, password diproses dengan hashing, session diregenerasi setelah login, dan logout mengakhiri session secara eksplisit.

Empat role telah digunakan, yaitu superadmin, keuangan, supplier, dan aslap. Pembatasan akses terutama dilakukan melalui `RoleMiddleware` pada route. Superadmin memiliki akses administrasi paling luas, keuangan menangani pre-order, daftar belanja, dan transaksi, supplier berhubungan dengan daftar belanja, sedangkan aslap memiliki akses dapur dan kategori bersama superadmin.

Dashboard mengambil data melalui model `Item`, `Supplier`, `Transaction`, `ListBelanja`, dan `PreOrderItem`. Controller menghitung statistik stok, transaksi, supplier, daftar belanja, aktivitas user, dan data pre-order, lalu mengirimkannya ke view Blade. Dashboard saat ini bersifat global untuk semua user yang login dan belum menunjukkan dashboard terpisah berdasarkan role.

Audit juga menemukan beberapa bagian yang perlu diverifikasi lebih lanjut, terutama konsistensi role pada migration, perlindungan route tambahan pre-order, pembatasan route barang dan ekspor, kesesuaian Gate dengan route, konsistensi filter statistik, serta pengujian authorization.

## 5.2 Saran Pengembangan Sistem

Saran berikut disusun berdasarkan temuan source code:

1. Menambahkan atau meninjau middleware role pada seluruh action yang berkaitan dengan pre-order, khususnya update supplier dan penerima.
2. Menetapkan aturan akses yang jelas untuk modul barang dan ekspor kategori.
3. Menyelaraskan Gate, middleware route, komentar proses bisnis, dan akses Aslap pada verifikasi delivery.
4. Membuat migration atau proses data yang memastikan role lama `admin` ditangani sesuai empat role yang berlaku.
5. Menambahkan pengujian feature untuk setiap kombinasi role dan route penting.
6. Meninjau keberadaan kolom `deleted_at` agar sesuai dengan penggunaan `SoftDeletes` pada model User.
7. Menyamakan cakupan filter periode pada seluruh kartu statistik dashboard atau memberikan label cakupan data yang jelas.
8. Menghapus atau merapikan definisi route yang duplikatif agar pemeliharaan aplikasi lebih mudah.
9. Menerapkan pembatasan email verification jika verifikasi email memang menjadi syarat akses aplikasi.
10. Memastikan debug nonaktif, credential aman, dan konfigurasi mail/queue siap sebelum deployment production.

## Lampiran A – Ringkasan Matriks Akses Berdasarkan Source Code

| Fitur | Superadmin | Keuangan | Supplier | Aslap |
|---|---:|---:|---:|---:|
| Dashboard | Ya | Ya | Ya | Ya |
| Supplier | Ya | Tidak terbukti | Tidak terbukti | Tidak terbukti |
| Dapur | Ya | Tidak | Tidak | Ya |
| Kategori | Ya | Tidak | Tidak | Ya |
| Pre-order utama | Ya | Ya | Tidak | Tidak |
| Daftar belanja | Ya | Ya | Ya | Tidak |
| Transaksi | Ya | Ya | Tidak | Tidak |
| Manajemen user | Ya | Tidak | Tidak | Tidak |
| Profile | Ya | Ya | Ya | Ya |
| Barang | Ya, melalui `auth` | Ya, melalui `auth` | Ya, melalui `auth` | Ya, melalui `auth` |
| Update action pre-order tambahan | Terbuka melalui `auth` | Terbuka melalui `auth` | Terbuka melalui `auth` | Terbuka melalui `auth` |

Keterangan: “Ya” berarti pembatasan route tersebut ditemukan secara eksplisit. “Tidak terbukti” berarti tidak ditemukan pembatasan role yang memberikan akses khusus. Baris barang dan action pre-order tambahan menunjukkan kondisi route saat ini, bukan rekomendasi desain akses.

## Lampiran B – Fitur yang Belum Terbukti Berfungsi Penuh

- Seluruh kombinasi authorization empat role.
- Pengiriman email melalui provider eksternal.
- Eksekusi seluruh migration dari database kosong.
- Keberadaan kolom `deleted_at` yang cocok dengan model User.
- Verifikasi delivery Aslap sesuai Gate dan proses bisnis.
- Keberhasilan ekspor pada database aktual.
- Keberhasilan seluruh query dashboard dalam kondisi runtime dan SQL strict mode.
- Tidak adanya konflik akibat route duplikatif.

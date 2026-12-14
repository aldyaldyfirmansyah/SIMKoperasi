# DATA PROJECT MAGANG

## Catatan Pengambilan Data

Data berikut diambil dari source code project Laravel melalui penelusuran route, controller, middleware, model, migration, dan Blade. Keterangan “tidak ditemukan” berarti tidak ada implementasi yang dapat dibuktikan dari file yang diperiksa. Nilai password, application key, token, dan credential tidak dicantumkan.

## 1. AUTHENTICATION

### 1.1 Route Authentication

File: `routes/auth.php`

| Fitur | Method dan route | Lokasi |
|---|---|---:|
| Halaman registrasi | `GET /register` | 14-16 |
| Proses registrasi | `POST /register` | 18 |
| Halaman login | `GET /login` | 20-21 |
| Proses login | `POST /login` | 23 |
| Form lupa password | `GET /forgot-password` | 25-26 |
| Permintaan reset password | `POST /forgot-password` | 28-29 |
| Form password baru | `GET /reset-password/{token}` | 31-32 |
| Proses password baru | `POST /reset-password` | 34-35 |
| Pemberitahuan verifikasi email | `GET /verify-email` | 38-40 |
| Verifikasi email | `GET /verify-email/{id}/{hash}` | 42-44 |
| Kirim ulang verifikasi email | `POST /email/verification-notification` | 46-48 |
| Form konfirmasi password | `GET /confirm-password` | 50-51 |
| Proses konfirmasi password | `POST /confirm-password` | 53 |
| Update password | `PUT /password` | 55 |
| Logout | `POST /logout` | 57-58 |

Route `register`, `login`, dan reset password berada dalam middleware `guest` pada `routes/auth.php:14-36`. Route verifikasi email, konfirmasi password, update password, dan logout berada dalam middleware `auth` pada `routes/auth.php:38-59`.

### 1.2 Proses Login

File utama: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`

1. Halaman login dikembalikan oleh method `create()` dengan view `auth.login` pada baris 17-20.
2. Request login menggunakan type `LoginRequest` pada method `store()` di baris 25.
3. Kredensial diautentikasi melalui `$request->authenticate()` pada baris 27.
4. Session diregenerasi setelah login pada baris 29.
5. Pengguna diarahkan ke halaman tujuan atau route `dashboard` pada baris 31.

View login: `resources/views/auth/login.blade.php`.

Request login: `app/Http/Requests/Auth/LoginRequest.php`.

Implementasi yang dapat dibuktikan adalah login memakai mekanisme autentikasi Laravel melalui `LoginRequest`. Detail perbandingan password tidak ditulis langsung di `AuthenticatedSessionController`.

### 1.3 Proses Logout

File: `app/Http/Controllers/Auth/AuthenticatedSessionController.php:37-46`.

Urutan proses logout:

1. Guard `web` melakukan logout pada baris 39.
2. Session di-invalidate pada baris 41.
3. Token CSRF diregenerasi pada baris 43.
4. Pengguna diarahkan ke `/` pada baris 45.

Route logout menggunakan method `POST` pada `routes/auth.php:57-58`.

### 1.4 Model User dan Penyimpanan Password

File: `app/Models/User.php`.

- Model `User` mewarisi `Authenticatable` pada baris 12.
- Trait yang digunakan adalah `HasFactory`, `Notifiable`, dan `SoftDeletes` pada baris 15.
- Field yang dapat diisi massal adalah `name`, `email`, `password`, dan `role` pada baris 22-27.
- Field `password` dan `remember_token` disembunyikan pada baris 34-37.
- `email_verified_at` dicasting sebagai datetime pada baris 44-48.
- `password` menggunakan cast `hashed` pada baris 44-49.

Pada registrasi, password juga diproses menggunakan `Hash::make()` di `app/Http/Controllers/Auth/RegisteredUserController.php:39-43`.

### 1.5 Registrasi

File: `app/Http/Controllers/Auth/RegisteredUserController.php`.

- View registrasi dikembalikan pada baris 21-24.
- Validasi nama, email unik, password, dan konfirmasi password berada pada baris 31-37.
- User dibuat pada baris 39-43.
- Event `Registered` dipanggil pada baris 45.
- User langsung login pada baris 47.
- User diarahkan ke dashboard pada baris 49.

Field `role` tidak diambil dari input registrasi pada `RegisteredUserController.php:39-43`. Nilai role user baru bergantung pada default atau proses lain di database.

### 1.6 Reset Password dan Email Verification

Fitur reset password dan email verification memiliki route serta controller pada `routes/auth.php:25-55`.

Data yang ditemukan:

- Reset password tersedia melalui `PasswordResetLinkController` dan `NewPasswordController`.
- Email verification tersedia melalui `EmailVerificationPromptController`, `VerifyEmailController`, dan `EmailVerificationNotificationController`.
- Verifikasi email menggunakan middleware `signed` dan `throttle:6,1` pada `routes/auth.php:42-44`.
- Pengiriman ulang verifikasi email menggunakan `throttle:6,1` pada `routes/auth.php:46-48`.

Data yang tidak ditemukan:

- Tidak ditemukan penggunaan middleware `verified` pada route utama dashboard di `routes/web.php:19-21`.
- Tidak ditemukan bukti bahwa email benar-benar dikirim ke provider eksternal dari source code yang diperiksa.

### 1.7 Session Authentication

File migration: `database/migrations/0001_01_01_000000_create_users_table.php:31-38`.

Tabel `sessions` memiliki kolom:

- `id` sebagai primary key.
- `user_id` nullable dan memiliki index.
- `ip_address`.
- `user_agent`.
- `payload`.
- `last_activity` dan index.

Session diregenerasi setelah login melalui `AuthenticatedSessionController.php:29` dan di-invalidate ketika logout pada baris 41.

## 2. ROLE PENGGUNA DAN HAK AKSES

### 2.1 Cara Sistem Mengenali Role

Role dibaca dari atribut `$user->role`.

Lokasi terkait:

- `app/Models/User.php:22-27`: field `role` termasuk fillable.
- `app/Http/Middleware/RoleMiddleware.php:14-20`: role user diambil dari request dan dinormalisasi menjadi lowercase serta trim.
- `app/Http/Controllers/UserController.php:24`: ditemukan daftar role yang divalidasi, yaitu `superadmin`, `supplier`, `keuangan`, dan `aslap`.
- `resources/views/dashboard.blade.php:23-25`: role user ditampilkan pada dashboard dengan `strtoupper(auth()->user()->role)`.

### 2.2 Middleware Role

File: `app/Http/Middleware/RoleMiddleware.php`.

Proses middleware:

1. Mengambil user dari request pada baris 14.
2. Menolak request dengan HTTP 403 jika user tidak ada atau atribut role tidak tersedia pada baris 16-18.
3. Mengubah role user menjadi lowercase dan menghapus spasi pada baris 20.
4. Membaca parameter role yang diperbolehkan pada baris 22-31.
5. Membandingkan role user dengan role yang diizinkan pada baris 33.
6. Menghasilkan HTTP 403 jika role tidak cocok pada baris 34.
7. Meneruskan request jika role cocok pada baris 37.

Alias middleware didaftarkan sebagai `role` di `bootstrap/app.php:15-19`.

### 2.3 Gate Authorization

File: `app/Providers/AppServiceProvider.php:22-45`.

Gate yang didefinisikan:

| Gate | Role yang disebut pada source code | Lokasi |
|---|---|---:|
| Gate sebelum ability lain | `superadmin` | 24-29 |
| `manage-preorder` | `superadmin`, `keuangan` | 31-34 |
| `view-list_belanja` | `superadmin`, `keuangan`, `supplier` | 36-39 |
| `verify-delivery` | `superadmin`, `aslap` | 41-44 |

Pemakaian Gate secara eksplisit pada seluruh controller atau view tidak ditemukan dalam penelusuran ini. Pembatasan yang terlihat langsung pada route menggunakan middleware `role`.

### 2.4 Matriks Hak Akses Berdasarkan Route

File utama: `routes/web.php:19-108`.

| Modul atau halaman | Role yang dibatasi pada route | Lokasi |
|---|---|---:|
| Dashboard | Semua user yang lolos `auth` | 19-21 |
| Supplier | `superadmin` | 23-24 |
| Dapur | `superadmin`, `aslap` | 29-32 |
| Kategori | `superadmin`, `aslap` | 29-36 |
| Pre-order utama | `superadmin`, `keuangan` | 42-49 |
| Daftar belanja | `superadmin`, `keuangan`, `supplier` | 57-62 |
| Update status tambahan daftar belanja | `superadmin`, `keuangan` | 64-67 |
| Profile | Semua user yang lolos `auth` | 69-72 |
| Barang | Semua user yang lolos `auth` | 74-79 |
| Transaksi | `superadmin`, `keuangan` | 82-93 |
| Ekspor kategori | Semua user yang lolos `auth` | 95-96 |
| Manajemen user | `superadmin` | 101-107 |

### 2.5 Detail Hak Akses Empat Role

#### Superadmin

Ditemukan akses route untuk:

- Supplier: `routes/web.php:23-24`.
- Dapur dan kategori: `routes/web.php:29-37`.
- Pre-order utama: `routes/web.php:42-50`.
- Daftar belanja: `routes/web.php:57-67`.
- Profile: `routes/web.php:69-72`.
- Barang: `routes/web.php:74-79` karena hanya memakai `auth`.
- Transaksi: `routes/web.php:82-93`.
- Ekspor kategori: `routes/web.php:95-96` karena hanya memakai `auth`.
- Manajemen user: `routes/web.php:101-107`.
- Dashboard: `routes/web.php:19-21`.

Gate `before` juga memberikan hasil `true` untuk role `superadmin` pada `AppServiceProvider.php:24-29`.

#### Keuangan

Ditemukan akses route untuk:

- Pre-order utama: `routes/web.php:42-50`.
- Daftar belanja: `routes/web.php:57-67`.
- Transaksi dan ekspor harga: `routes/web.php:82-93`.
- Dashboard: `routes/web.php:19-21`.
- Profile: `routes/web.php:69-72`.
- Barang dan ekspor kategori karena route hanya menggunakan `auth`: `routes/web.php:74-79` dan `95-96`.

#### Supplier

Ditemukan akses route untuk:

- Daftar belanja: `routes/web.php:57-62`.
- Dashboard: `routes/web.php:19-21`.
- Profile: `routes/web.php:69-72`.
- Barang dan ekspor kategori karena route hanya menggunakan `auth`: `routes/web.php:74-79` dan `95-96`.

Supplier tidak tercantum pada group route pre-order utama, transaksi, atau manajemen user.

#### Aslap

Ditemukan akses route untuk:

- Dapur: `routes/web.php:29-32`.
- Kategori: `routes/web.php:29-36`.
- Dashboard: `routes/web.php:19-21`.
- Profile: `routes/web.php:69-72`.
- Barang dan ekspor kategori karena route hanya menggunakan `auth`: `routes/web.php:74-79` dan `95-96`.

Aslap tercantum dalam Gate `verify-delivery` pada `app/Providers/AppServiceProvider.php:41-44`, tetapi route `update-status` daftar belanja pada `routes/web.php:57-62` mencantumkan `superadmin`, `keuangan`, dan `supplier`, bukan Aslap.

### 2.6 Route yang Tidak Memiliki Pembatasan Role Khusus

Data berikut hanya menggunakan middleware `auth`:

- Dashboard: `routes/web.php:19-21`.
- Action update supplier pre-order: `routes/web.php:52-53`.
- Action update penerima pre-order: `routes/web.php:54`.
- Alias index pre-order: `routes/web.php:55`.
- Barang: `routes/web.php:74-79`.
- Ekspor kategori: `routes/web.php:95-96`.

Dengan demikian, berdasarkan definisi route, pembatasan role khusus tidak ditemukan pada daftar tersebut.

## 3. DATA DASHBOARD

### 3.1 Route dan Controller Dashboard

Route dashboard:

- File: `routes/web.php`.
- Middleware: `auth`.
- Method: `GET /dashboard`.
- Lokasi: baris 19-21.
- Controller: `App\Http\Controllers\DashboardController`.
- Method: `index`.

Controller: `app/Http/Controllers/DashboardController.php:15-125`.

View: `resources/views/dashboard.blade.php`.

### 3.2 Parameter Filter Dashboard

File: `app/Http/Controllers/DashboardController.php:17-25`.

- Parameter `tahun` memiliki default tahun berjalan.
- Parameter `bulan` memiliki default `all`.
- Jika bulan bukan `all`, nilainya dibatasi antara 1 dan 12.
- Query transaksi memakai filter tahun pada baris 21.
- Query transaksi memakai filter bulan jika dipilih pada baris 23-25.

View filter berada di `resources/views/dashboard.blade.php:87-107`:

- Select bulan pada baris 89-96.
- Select tahun pada baris 98-102.
- Form dikirim dengan method GET ke route dashboard pada baris 88.

### 3.3 Data Statistik yang Diambil Controller

File: `app/Http/Controllers/DashboardController.php:27-35`.

| Variabel | Data | Sumber model/tabel | Lokasi |
|---|---|---|---:|
| `$barangMasukCount` | Jumlah `quantity` transaksi bertipe `in` | `Transaction` / `transactions` | 27 |
| `$barangKeluarCount` | Jumlah `quantity` transaksi bertipe `out` | `Transaction` / `transactions` | 28 |
| `$totalBarang` | Jumlah seluruh jenis barang | `Item` / `items` | 29 |
| `$totalSupplier` | Jumlah seluruh supplier | `Supplier` / `suppliers` | 30 |
| `$totalTransaksiPeriode` | Jumlah transaksi sesuai periode | `Transaction` / `transactions` | 31 |
| `$totalListBelanja` | Jumlah seluruh daftar belanja | `ListBelanja` / `list_belanja` | 32 |
| `$stokHabis` | Item dengan `stock <= 0` | `Item` / `items` | 33 |
| `$stokMenipis` | Item dengan stock 1 sampai 5 | `Item` / `items` | 34 |
| `$stokAman` | Item dengan stock lebih dari 5 | `Item` / `items` | 35 |

`$totalListBelanja` dihitung dengan `ListBelanja::count()` tanpa filter tahun atau bulan pada baris 32.

### 3.4 Grafik Transaksi

File: `app/Http/Controllers/DashboardController.php:37-67`.

#### Grafik tahunan

Jika `$bulan === 'all'`:

- Mengambil bulan dari `transaction_date` menggunakan `MONTH()` pada baris 41-45.
- Data dikelompokkan berdasarkan bulan.
- Label bulan dibuat dari Januari sampai Desember pada baris 47-52.
- Data disimpan pada `$monthlyTransactions`.
- Label disimpan pada `$transactionLabels`.

#### Grafik bulanan/harian

Jika bulan tertentu dipilih:

- Mengambil hari dari `transaction_date` menggunakan `DAY()` pada baris 54-59.
- Data dikelompokkan berdasarkan hari.
- Jumlah hari dihitung dengan `cal_days_in_month()` pada baris 61.
- Data harian disusun pada baris 63-66.

View menampilkan judul grafik berdasarkan filter pada `resources/views/dashboard.blade.php:80-84`. Canvas grafik utama berada pada baris 109-110.

### 3.5 Barang Keluar Terbanyak

File: `app/Http/Controllers/DashboardController.php:69-76`.

- Menggunakan query transaksi periode.
- Difilter dengan `type = out`.
- Mengelompokkan berdasarkan `item_id`.
- Menjumlahkan `quantity` dengan `SUM(quantity)`.
- Mengambil relasi `item` dengan eager loading `with('item:id,name')`.
- Diurutkan dari jumlah terbesar.
- Dibatasi lima data.

View terkait berada di `resources/views/dashboard.blade.php:114-122` dengan label “Barang Keluar Terbanyak” dan keterangan top 5 barang.

### 3.6 Aktivitas Input Pengguna

File: `app/Http/Controllers/DashboardController.php:78-85`.

- Menggunakan query transaksi periode.
- Hanya transaksi dengan `user_id` tidak null.
- Dikelompokkan berdasarkan `user_id`.
- Menghitung jumlah transaksi dengan `COUNT(*)`.
- Mengambil relasi user menggunakan `with('user:id,name')`.
- Diurutkan berdasarkan jumlah transaksi terbesar.
- Dibatasi lima data.

View menampilkan bagian ini sebagai “Aktivitas Input Admin” pada `resources/views/dashboard.blade.php:124-130`.

### 3.7 Aktivitas List Belanja Terbaru

File: `app/Http/Controllers/DashboardController.php:87-90`.

Data yang diambil:

- Lima data `ListBelanja` terbaru berdasarkan `updated_at`.
- Relasi yang di-eager-load:
  - `preOrderItem.item`.
  - `item`.
  - `preOrder.dapur`.
  - `orderedBy`.

View menampilkan data pada `resources/views/dashboard.blade.php:141-216` sebagai tabel aktivitas update list belanja dan dapur terbaru.

Kolom yang ditampilkan di Blade:

- Nomor urut: baris 157-158 dan 170.
- Nama barang: baris 158 dan 171-177.
- Satuan: baris 178-183.
- Nama dapur: baris 159 dan 186-188.
- Pengguna pemesan: baris 188.
- Status tracking: baris 160 dan 190-197.
- Harga: baris 161 dan 199-201.

### 3.8 Lima Item Pre-order Terbanyak

File: `app/Http/Controllers/DashboardController.php:92-102`.

- Menggunakan model `PreOrderItem`.
- Menggunakan `leftJoin` ke tabel `items` berdasarkan `pre_order_items.item_id = items.id`.
- Menghitung frekuensi dengan `COUNT(*)`.
- Mengelompokkan berdasarkan `item_id`, `item_name`, dan `items.name`.
- Diurutkan berdasarkan frekuensi terbesar.
- Dibatasi lima data.

Label dan jumlah dikirim ke view melalui `$top5BelanjanLabels` dan `$top5BelanjanData` pada `DashboardController.php:123-124`.

### 3.9 Data Tampilan Dashboard

File: `resources/views/dashboard.blade.php`.

Data yang terbukti ditampilkan:

- Nama perusahaan dan sapaan pengguna pada baris 15-19.
- Nama pengguna pada baris 17.
- Role pengguna pada baris 23-25.
- Total jenis barang pada baris 31-40.
- Total supplier pada baris 42-51.
- Total transaksi periode pada baris 53-62.
- Total list belanja pada baris 64-73.
- Grafik transaksi per bulan atau per hari pada baris 76-112.
- Grafik barang keluar terbanyak pada baris 114-122.
- Grafik aktivitas input pengguna pada baris 124-130.
- Panel “Grafik Dinonaktifkan” pada baris 132-138.
- Tabel aktivitas list belanja dan dapur terbaru pada baris 141-216.

Variabel `$barangMasukCount`, `$barangKeluarCount`, `$stokHabis`, `$stokMenipis`, dan `$stokAman` dikirim dari controller pada `DashboardController.php:107-115`, tetapi penggunaan langsung variabel tersebut tidak ditemukan pada `resources/views/dashboard.blade.php:1-378`.

### 3.10 Pengiriman Data Controller ke View

File: `app/Http/Controllers/DashboardController.php:104-125`.

Controller mengirim data melalui:

```php
return view('dashboard', [ ... ]);
```

Variabel yang dikirim:

- `tahun`.
- `bulan`.
- `barangMasukCount`.
- `barangKeluarCount`.
- `totalBarang`.
- `totalSupplier`.
- `totalTransaksiPeriode`.
- `totalListBelanja`.
- `stokHabis`.
- `stokMenipis`.
- `stokAman`.
- `monthlyTransactions`.
- `transactionLabels`.
- `barangKeluarLabels`.
- `barangKeluarData`.
- `adminLabels`.
- `adminData`.
- `recentListBelanja`.
- `top5BelanjanLabels`.
- `top5BelanjanData`.

View menerima variabel tersebut melalui Blade dan menampilkannya dalam kartu, grafik, tabel, atau elemen halaman sesuai penggunaan pada file view.

## 4. MODEL DAN TABEL SUMBER DATA DASHBOARD

### 4.1 Model `Item`

File: `app/Models/Item.php`.

Digunakan oleh dashboard untuk:

- Menghitung total jenis barang.
- Menghitung stok habis, menipis, dan aman.
- Menjadi relasi barang pada transaksi.

Relasi yang ditemukan sebelumnya mencakup relasi ke kategori dan transaksi. Nama tabel sumber adalah `items` berdasarkan query `leftJoin('items', ...)` pada `DashboardController.php:98`.

### 4.2 Model `Supplier`

File: `app/Models/Supplier.php`.

Digunakan oleh `DashboardController.php:30` untuk menghitung total supplier melalui `Supplier::count()`. Nama tabel sumber adalah `suppliers` berdasarkan konvensi model Laravel dan migration supplier.

### 4.3 Model `Transaction`

File: `app/Models/Transaction.php`.

Field yang berkaitan dengan dashboard pada baris 13-22:

- `item_id`.
- `user_id`.
- `dapur_id`.
- `type`.
- `quantity`.
- `transaction_date`.

Cast pada baris 24-27:

- `transaction_date` menjadi date.
- `quantity` menjadi integer.

Relasi pada baris 29-47:

- `item()` ke `Item` melalui `item_id`.
- `user()` ke `User` melalui `user_id`.
- `preOrder()` ke `PreOrder`.
- `dapur()` ke `Dapur` melalui `dapur_id`.

### 4.4 Model `ListBelanja`

File: `app/Models/ListBelanja.php`.

Digunakan untuk total list belanja dan lima aktivitas terbaru. Relasi yang digunakan oleh DashboardController adalah:

- `preOrderItem.item`.
- `item`.
- `preOrder.dapur`.
- `orderedBy`.

Nama tabel sumber adalah `list_belanja` berdasarkan model dan migration `create_list_belanja_table`.

### 4.5 Model `PreOrderItem`

File: `app/Models/PreOrderItem.php`.

Digunakan untuk mencari lima item pre-order dengan frekuensi tertinggi pada `DashboardController.php:92-102`. Tabel yang digunakan pada query adalah `pre_order_items`.

### 4.6 Model `User`

File: `app/Models/User.php`.

Digunakan melalui relasi `Transaction::user()` untuk mengambil nama pengguna yang memiliki transaksi. Controller dashboard memakai eager loading `with('user:id,name')` pada baris 81.

Tabel sumber adalah `users`, sesuai migration pembentukan users pada `database/migrations/0001_01_01_000000_create_users_table.php:14-23`.

## 5. ALUR DATA DASHBOARD

1. User login dan mengakses `GET /dashboard`.
2. Route `routes/web.php:19-21` menjalankan middleware `auth`.
3. `DashboardController::index()` menerima request pada `DashboardController.php:15`.
4. Controller membaca parameter `tahun` dan `bulan` pada baris 17-19.
5. Controller menyusun query `Transaction`, `Item`, `Supplier`, `ListBelanja`, dan `PreOrderItem`.
6. Model Eloquent menjalankan query ke tabel database terkait.
7. Controller melakukan agregasi, grouping, sorting, eager loading, dan pembatasan jumlah data.
8. Hasil query dimasukkan ke array view pada `DashboardController.php:104-125`.
9. View `resources/views/dashboard.blade.php` menerima variabel tersebut.
10. Blade menampilkan kartu statistik, filter, grafik, dan tabel aktivitas.

## 6. PERBEDAAN DASHBOARD BERDASARKAN ROLE

Data yang ditemukan:

- Semua role menggunakan route dashboard yang sama: `routes/web.php:19-21`.
- Dashboard hanya dilindungi middleware `auth`, bukan middleware `role`.
- Controller yang digunakan sama, yaitu `DashboardController::index()`.
- Query dashboard tidak menggunakan filter berdasarkan `auth()->user()->role`.
- View menampilkan role user pada `resources/views/dashboard.blade.php:23-25`.

Perbedaan dashboard per role:

- Perbedaan dataset atau controller dashboard berdasarkan role tidak ditemukan.
- Perbedaan yang terbukti hanya teks role pengguna yang ditampilkan pada header dashboard.
- Seluruh statistik dashboard diambil secara global dari tabel aplikasi, bukan berdasarkan role atau kepemilikan user.

## 7. FILE UTAMA DAN LOKASI KODE

| File | Fungsi | Bagian terkait |
|---|---|---:|
| `routes/auth.php` | Route login, logout, registrasi, password, dan verifikasi email | 14-59 |
| `routes/web.php` | Route dashboard dan pembatasan modul berdasarkan middleware | 19-108 |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | Login, regenerasi session, logout | 17-46 |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Registrasi user dan login otomatis | 21-49 |
| `app/Http/Requests/Auth/LoginRequest.php` | Request autentikasi login | Seluruh file |
| `app/Models/User.php` | Model akun, role, hidden password, hashed password | 12-49 |
| `app/Http/Middleware/RoleMiddleware.php` | Pemeriksaan role dan HTTP 403 | 9-38 |
| `bootstrap/app.php` | Alias middleware `role` | 15-19 |
| `app/Providers/AppServiceProvider.php` | Definisi Gate role | 22-45 |
| `app/Http/Controllers/DashboardController.php` | Query dan pengolahan seluruh data dashboard | 15-125 |
| `resources/views/dashboard.blade.php` | Tampilan dashboard, kartu, grafik, tabel aktivitas | 1-378 |
| `app/Models/Item.php` | Model barang dan sumber statistik stok | Seluruh file |
| `app/Models/Supplier.php` | Model supplier dan sumber total supplier | Seluruh file |
| `app/Models/Transaction.php` | Model transaksi dan relasi item/user/dapur | 9-48 |
| `app/Models/ListBelanja.php` | Model daftar belanja dan relasi aktivitas terbaru | Seluruh file |
| `app/Models/PreOrderItem.php` | Model detail pre-order dan sumber top item | Seluruh file |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Tabel users, password reset tokens, sessions | 14-38 |
| `database/migrations/2026_09_02_071729_modify_role_column_in_users_table.php` | Perubahan kolom role user | Migration role |

## 8. INFORMASI YANG TIDAK DITEMUKAN ATAU BELUM TERBUKTI

- Dashboard terpisah untuk masing-masing role.
- Query dashboard yang memfilter data berdasarkan role.
- Controller dashboard khusus untuk `superadmin`, `keuangan`, `supplier`, atau `aslap`.
- Pemakaian middleware `verified` pada route dashboard.
- Penggunaan Gate secara eksplisit dan konsisten pada seluruh controller/view.
- Pengujian yang mencakup seluruh kombinasi role dan route.
- Data runtime aktual seperti jumlah barang, jumlah supplier, jumlah transaksi, atau jumlah list belanja di database.
- Bukti bahwa seluruh migration telah dijalankan pada database aktual.

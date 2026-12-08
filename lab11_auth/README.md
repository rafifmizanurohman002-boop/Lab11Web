# lab11_auth — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

**Mata Kuliah:** Pemrograman Web (OBE)
**Modul:** Praktikum 11 — *Integrasi Login, Registrasi, Logout, Session, dan Hak Akses*
**Base project:** Praktikum 10 (`lab10_php_oop`) — diteruskan, bukan aplikasi baru
**Nama:** Rafif Mizanurohman
**NIM:** 312510377
**Kelas:** I252A

---

## 1. Deskripsi Project

Project ini adalah **lanjutan base project Praktikum 10** (PHP OOP & Framework
Modular). Seluruh bagian lama dipertahankan — class `Form`, class `Database`,
front controller `index.php`, routing whitelist, direktori `module/`,
`template/`, `config.php`, `.htaccess`, dan seluruh CRUD artikel/kategori —
lalu fitur autentikasi ditambahkan ke kerangka tersebut.

| No | Bagian modul (PDF) | Hasil |
|----|--------------------|-------|
| 1 | Bagian 4 — Persiapan database | `database/migrasi_praktikum11.sql` (ALTER bertahap + backfill hash + akun admin) & `database/latihan_oop.sql` (skema final `users`) |
| 2 | Bagian 5 — Memperluas class Database | `findUserByEmail()`, `registerUser()` (+ `updateUserRole()` untuk admin) |
| 3 | Bagian 6 — Class Auth | `class/Auth.php` (`check()`, `user()`, `requireLogin()`, `requireRole()`) |
| 4 | Bagian 7 — Front controller & routing | `index.php`: `session_start()` paling awal, muat `Auth.php`, whitelist route auth/dashboard/profil/admin, `protectedRoutes` |
| 5 | Bagian 8 — Modul registrasi | `module/auth/register.php` (validasi server-side + `password_hash()`) |
| 6 | Bagian 9 — Modul login | `module/auth/login.php` (`password_verify()` + `session_regenerate_id(true)`) |
| 7 | Bagian 10 — Dashboard & logout | `module/dashboard/index.php`, `module/auth/logout.php` (hapus session + cookie) |
| 8 | Bagian 11 — Navigasi template | `template/sidebar.php` menyesuaikan status login & role |
| 9 | Tugas 4 — Halaman profil | `module/profil/index.php` (nama, email, role dari session) |
| 10 | Tugas 5 — Route admin | `module/admin/kelola.php` + `Auth::requireRole('admin')` di router |
| 11 | Tugas 7 — Dokumentasi | `README.md` ini (struktur, skema users, daftar route, akun uji) |

**Prinsip keamanan yang diterapkan** (bagian 3 modul):

- Password asli **tidak pernah** disimpan — hanya hasil `password_hash()`.
- Verifikasi login memakai `password_verify()`, bukan perbandingan string.
- Semua query yang menerima input memakai **prepared statement**.
- `session_start()` dipanggil paling awal di `index.php`, sebelum output.
- `session_regenerate_id(true)` dijalankan setelah login berhasil.
- Route terlindungi diperiksa **di sisi server** setiap request.
- Output data pengguna selalu lewat `htmlspecialchars(..., ENT_QUOTES, "UTF-8")`.

---

## 2. Kebutuhan Perangkat

| Komponen | Keterangan |
|---|---|
| Laptop/PC | Windows, browser Chrome/Edge |
| Editor | Visual Studio Code |
| Web server | Apache (XAMPP), modul `mod_rewrite` aktif |
| PHP | PHP 8.x (XAMPP), ekstensi `mysqli` + `mysqlnd` |
| Database | MySQL/MariaDB (XAMPP), database `latihan_oop` |
| Pengelola database | phpMyAdmin (`http://localhost/phpmyadmin/`) |
| Pengelola versi | Git + GitHub |
| Pengujian | Playwright/Chromium headless — **75 pemeriksaan otomatis, semua PASS** |

---

## 3. Instalasi

1. Buka **XAMPP Control Panel**, klik **Start** pada layanan **Apache** dan **MySQL**.
2. Pastikan `mod_rewrite` aktif dan `<Directory "C:/xampp/htdocs">` memakai
   `AllowOverride All` (lihat `C:\xampp\apache\conf\httpd.conf`).
3. Salin folder `lab11_auth` ke docroot web server:
   `C:\xampp\htdocs\lab11_auth`.
4. Siapkan database (langkah 4 di bawah).
5. Buka browser:
   - `http://localhost/lab11_auth/` → beranda (diteruskan oleh `.htaccess`),
   - atau `http://localhost/lab11_auth/index.php/auth/login`.
6. Jangan membuka file PHP dengan klik ganda — selalu akses lewat web server.

> Catatan: `RewriteBase /lab11_auth/` pada `.htaccess` dan seluruh URL
> `BASE_URL` mengikuti nama folder project — ubah keduanya bila nama folder diubah.

---

## 4. Konfigurasi Database

**config.php** (satu-satunya tempat kredensial):

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

### 4.1 Instalasi baru (database belum ada)

```bash
C:\xampp\mysql\bin\mysql.exe -u root < database/latihan_oop.sql
```

### 4.2 Migrasi dari Praktikum 10 (database sudah berisi data)

```bash
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root < database\migrasi_praktikum11.sql"
```

Skrip migrasi melakukan 3 langkah (sesuai bagian 4 modul):

1. `ALTER TABLE users` menambahkan `password_hash` dan `role`.
   `password_hash` diberi `DEFAULT ''` agar **baris lama tetap valid**;
   akun tanpa hash otomatis tidak bisa login (`password_verify` gagal).
2. **Backfill hash** akun lama dengan hasil `password_hash()` PHP —
   tidak pernah dengan password teks biasa.
3. Membuat akun uji **admin**; role admin diatur lewat SQL/phpMyAdmin,
   bukan lewat form registrasi publik.

### 4.3 Skema akhir tabel `users`

```sql
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,   -- indeks UNIQUE
    password_hash VARCHAR(255) NOT NULL,          -- hasil password_hash()
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
);
```

### 4.4 Akun uji

| Email | Password | Role | Keterangan |
|---|---|---|---|
| `admin@example.com` | `rahasia123` | `admin` | dibuat migrasi; membuka `/admin/kelola` |
| `rafif@campus.ac.id` | `rahasia123` | `user` | akun Praktikum 10, hash di-backfill migrasi |
| `uji.<timestamp>@campus.ac.id` | `rahasia123` | `user` | dibuat otomatis saat pengujian, dibersihkan tiap run |

> Password di atas **hanya akun uji laboratorium**. Yang tersimpan di database
> tetap hash bcrypt (`$2y$…`), bukan teks — lihat `db-users-hash.png`.

---

## 5. Struktur Direktori

```
lab11_auth/
|-- .htaccess                     # URL rewrite menuju index.php (RewriteBase /lab11_auth/)
|-- config.php                    # konfigurasi koneksi database
|-- index.php                     # FRONT CONTROLLER: session_start() -> router
|                                #   -> Auth::requireLogin()/requireRole() -> template
|-- assets/
|   `-- css/style.css             # gaya bersama + gaya form auth & lencana role
|-- class/                        # class library (hanya deklarasi class)
|   |-- Auth.php                  # [BARU] check, user, requireLogin, requireRole
|   |-- Database.php              # + findUserByEmail, registerUser, updateUserRole
|   |-- Form.php                  # pembangkit form dinamis (Praktikum 10)
|   |-- Mahasiswa.php / Mobil.php / Produk.php
|-- database/
|   |-- latihan_oop.sql           # skema + data awal (users sudah ada hash & role)
|   `-- migrasi_praktikum11.sql   # [BARU] migrasi users Praktikum 10 -> 11
|-- module/                       # halaman/fitur per modul
|   |-- auth/{register,login,logout}.php   # [BARU]
|   |-- dashboard/index.php               # [BARU] terproteksi
|   |-- profil/index.php                  # [BARU] terproteksi (Tugas 4)
|   |-- admin/kelola.php                  # [BARU] khusus admin (Tugas 5)
|   |-- beranda/index.php                 # + status autentikasi
|   |-- artikel/{index,tambah,ubah,hapus}.php
|   |-- kategori/{index,tambah,ubah,hapus}.php
|   `-- latihan/{mobil,mahasiswa,produk,koneksi,form,form-proses,user}.php
|-- template/
|   |-- header.php                # judul Praktikum 11
|   |-- sidebar.php               # menu sesuai login & role
|   `-- footer.php
|-- screenshots/                  # 24 screenshot pengujian
|-- uji_otomatis.py               # skrip pengujian Playwright (75 check)
|-- hasil_pengujian.txt           # rekapan hasil pengujian
`-- README.md
```

---

## 6. Daftar Route (whitelist router)

Routing dibaca dari path URL oleh `index.php` setelah `.htaccess`
meneruskan request yang bukan file nyata. **Router tidak pernah membentuk
path file dari input URL.**

| Route | File modul | Akses |
|---|---|---|
| `/beranda/index` | `module/beranda/index.php` | publik |
| `/artikel/index` | `module/artikel/index.php` | publik |
| `/artikel/tambah` | `module/artikel/tambah.php` | **login** |
| `/artikel/ubah?id=N` | `module/artikel/ubah.php` | **login** |
| `/artikel/hapus` (POST) | `module/artikel/hapus.php` | **login** |
| `/kategori/index` | `module/kategori/index.php` | publik |
| `/kategori/tambah` | `module/kategori/tambah.php` | **login** |
| `/kategori/ubah?id=N` | `module/kategori/ubah.php` | **login** |
| `/kategori/hapus` (POST) | `module/kategori/hapus.php` | **login** |
| `/latihan/mobil`, `/mahasiswa`, `/produk`, `/form`, `/form-proses`, `/koneksi` | `module/latihan/*` | publik |
| `/latihan/user` | `module/latihan/user.php` | **login** (ubah data user) |
| `/auth/register` | `module/auth/register.php` | publik |
| `/auth/login` | `module/auth/login.php` | publik |
| `/auth/logout` | `module/auth/logout.php` | publik (efektif bila session aktif) |
| `/dashboard/index` | `module/dashboard/index.php` | **login** |
| `/profil/index` | `module/profil/index.php` | **login** |
| `/admin/kelola` | `module/admin/kelola.php` | **admin** — role lain: **403** |

Route terlindungi dideklarasikan pada `$protectedRoutes` di `index.php` dan
diperiksa `Auth::requireLogin()` **sebelum template menghasilkan output**;
route admin diperiksa `Auth::requireRole("admin")`. Route yang tidak ada di
whitelist (mis. `/admin/rahasia`, path traversal) selalu **404**.

---

## 7. Alur Autentikasi dan Session

```
LOGIN
  Browser --POST email+password--> module/auth/login.php
      |  Database::findUserByEmail(email)     [prepared statement]
      |  password_verify(password, hash)      [hash tidak pernah dibalik]
      |  session_regenerate_id(true)          [anti session fixation]
      |  $_SESSION["user"] = {id, nama, email, role}
      v
  redirect /dashboard/index
      |  index.php: Auth::requireLogin() lolos -> modul dashboard
      |  Auth::user() membaca session -> tampilan
      v
  Refresh tetap login (cookie PHPSESSID di browser)

LOGOUT
  module/auth/logout.php: $_SESSION=[] -> hapus cookie session
  -> session_destroy() -> redirect /auth/login

PROTEKSI ROUTE (setiap request, sisi server)
  route termasuk $protectedRoutes?
    -> belum login : header Location: /auth/login, exit
    -> role admin diperlukan & bukan admin : 403, exit
    -> lolos       : modul dijalankan
```

| Istilah | Penerapan di project |
|---|---|
| Autentikasi | `password_verify()` pada login; registrasi menyimpan `password_hash()` |
| Otorisasi | `$protectedRoutes` + `Auth::requireRole('admin')` |
| Session | `$_SESSION["user"]` berisi id, nama, email, role |
| Cookie | `PHPSESSID` (dihapus saat logout) |
| Password hash | `password_hash(PASSWORD_DEFAULT)` → bcrypt `$2y$` |

---

## 8. Langkah Pengujian

### 8.1 Pengujian otomatis (75 pemeriksaan)

Dengan Apache + MySQL menyala dan proyek ter-deploy di `htdocs`:

```bash
cd lab11_auth
python uji_otomatis.py
```

Skrip membuka aplikasi di Chromium headless: mengisi form, menekan tombol,
mengirim POST, login/logout, memeriksa redirect & 403, membaca `password_hash`
langsung dari MySQL, lalu menyimpan screenshot ke `screenshots/` dan menulis
ulang `hasil_pengujian.txt`.

**Hasil: `75 pemeriksaan | 75 PASS | 0 FAIL`** (lihat `hasil_pengujian.txt`).

### 8.2 Pengujian manual — 12 skenario modul (bagian 12)

| No | Skenario | Hasil yang diamati |
|----|----------|--------------------|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Registrasi data kosong/email tidak valid | Validasi server menolak: *"Nama dan email yang valid wajib diisi."* |
| 3 | Password kurang dari 8 karakter | Ditolak: *"Password minimal 8 karakter."* |
| 4 | Email sudah digunakan | *"Email sudah terdaftar."* |
| 5 | Registrasi valid | Tersimpan; `password_hash` berisi `$2y$…`, role `user` |
| 6 | Login password salah | Ditolak dengan pesan umum *"Email atau password tidak sesuai."* |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Session berakhir; dialihkan ke login |
| 11 | Akses route tak terdaftar | Router menampilkan **404** |
| 12 | Role user membuka route admin | Server menolak dengan **403** |

### 8.3 Pengujian tambahan

- **Hash password** (bagian 12.1): `db-users-hash.png` menampilkan kolom
  `password_hash` berisi hash bcrypt, bukan password asli.
- **Pengayaan role** (bagian 12.2): `/admin/kelola` diuji dengan akun admin
  (lolos), akun user (403), serta perubahan role lewat UI halaman admin
  (`admin-role-diubah.png`).
- **Injeksi role saat registrasi**: POST field `role=admin` diabaikan —
  `registerUser()` menentukan role `user` di server.
- **Regresi Praktikum 10**: CRUD artikel & kategori, class OOP, form dinamis,
  XSS escaping, koneksi database, dan 404 tetap berjalan (check 39–60).

---

## 9. Kendala dan Solusi

| No | Kendala | Solusi |
|----|---------|--------|
| 1 | Tabel `users` sudah berisi data sehingga `password_hash NOT NULL` tanpa default membuat baris lama & `insertUser()` Praktikum 10 gagal | Migrasi bertahap: tambah kolom dengan `DEFAULT ''`, **backfill hash** akun lama via `password_hash()`, lalu isi akun admin — sesuai anjuran bagian 4 modul. Akun tanpa hash otomatis tidak bisa login |
| 2 | Role bisa dipilih bebas bila tersedia di form registrasi (privilege escalation) | Form registrasi **tidak memiliki** field role dan `Database::registerUser()` menentukan `$role = "user"` di server; teruji oleh pengujian injeksi `role=admin` yang menghasilkan role `user` |
| 3 | Pengujian: tombol *Hapus* pada halaman Form+Database mengenai akun yang salah karena dua baris memiliki nama sama | Setiap skenario memakai nama/email unik (`uji.<timestamp>@…`) dan akun uji dibersihkan pada awal tiap run |
| 4 | Asersi awal gagal: kutip `"` pada teks HTML tidak muncul sebagai `&quot;` di serialisasi DOM Playwright | Bukti escaping diubah memakai tag pada judul artikel — muncul sebagai `&lt;b&gt;` dan tag asli tidak ada (lebih kuat membuktikan anti-XSS) |
| 5 | PowerShell tidak mendukung operator `<` untuk menjalankan file SQL ke mysql | Jalankan lewat `cmd /c "... mysql -u root < file.sql"` |
| 6 | `session_start()`/`header()` setelah output memicu *headers already sent* | `session_start()` dipindahkan ke baris pertama `index.php` sebelum require & template; redirect login/logout tetap terkirim karena output template masih dalam buffer — diverifikasi respons `302 + Set-Cookie: PHPSESSID=deleted` |

---

## 10. Dokumentasi Pengujian (Screenshot)

| Screenshot | Isi |
|---|---|
| `struktur-direktori.png` | Struktur direktori project |
| `auth-sidebar-tamu.png` | Sidebar tamu: menu Login & Registrasi, menu terproteksi tersembunyi |
| `auth-register-form.png` | Form registrasi — skenario 1 (tanpa pilihan role) |
| `auth-login-form.png` | Form login |
| `auth-dashboard-tanpa-login.png` | Dashboard tanpa login dialihkan ke login — skenario 8 |
| `auth-login-dashboard.png` | Login benar → dashboard menampilkan nama/email/role — skenario 7 & 9 |
| `auth-profil.png` | Halaman profil dari session (Tugas 4) |
| `auth-setelah-logout.png` | Setelah logout, sidebar kembali ke menu tamu — skenario 10 |
| `admin-kelola.png` | Halaman kelola pengguna terbuka untuk role admin |
| `admin-role-diubah.png` | Perubahan role lewat UI halaman admin (Tugas 5) |
| `admin-403-user.png` | Role user membuka route admin → **403** — skenario 12 |
| `db-users-hash.png` | Tabel users: `password_hash` berisi hash bcrypt (bagian 12.1) |
| `routing-404.png` | Route tak terdaftar → 404 — skenario 11 |
| `artikel-list-awal.png` … `artikel-setelah-hapus.png` | Regresi CRUD artikel (terproteksi login) |
| `artikel-tambah-form.png`, `artikel-ubah-form.png` | Form tambah/ubah dari class Form |
| `kategori-setelah-tambah.png`, `kategori-setelah-hapus.png` | Regresi CRUD kategori |
| `oop-regresi.png`, `form-dinamis.png`, `db-koneksi.png` | Regresi OOP, form dinamis, koneksi Database |

---

## 11. Pertanyaan Pemahaman

1. **Autentikasi vs otorisasi** — autentikasi memastikan *identitas* pengguna
   (email + password cocok); otorisasi menentukan *hak akses* setelah identitas
   diketahui (role admin boleh membuka `/admin/kelola`, role user tidak).
2. **Password tidak boleh disimpan teks biasa** — bila database bocor, seluruh
   password terungkap; hash bersifat satu arah (tidak bisa dibalik) sehingga
   data yang bocor sulit dipakai, dan password sering dipakai ulang di situs lain.
3. **`password_hash()` vs `password_verify()`** — `password_hash()` *membuat*
   representasi satu-arah password (dengan salt otomatis); `password_verify()`
   *memeriksa* password mentah terhadap hash dan mengembalikan boolean —
   hash tidak pernah dikembalikan menjadi password.
4. **Fungsi `session_start()` & urutannya** — membuka/melanjutkan session:
   membaca cookie `PHPSESSID`, menyiapkan `$_SESSION`. Harus sebelum output
   karena harus mengirim header `Set-Cookie`; setelah output terkirim, header
   tidak bisa dimodifikasi (*headers already sent*).
5. **`session_regenerate_id(true)` setelah login** — mencegah *session
   fixation*: ID baru diterbitkan dan ID lama dihapus (`true`), sehingga
   session ID yang diketahui penyerang sebelum login tidak lagi berlaku.
6. **Data yang layak di session** — id, nama, email, role (data identitas
   non-sensitif yang dibutuhkan tiap request). **Tidak** layak: password,
   `password_hash`, token pembayaran, atau data yang butuh validasi ulang.
7. **Kenapa route dashboard diperiksa di sisi server** — menyembunyikan menu
   hanya mengubah tampilan; siapa pun bisa mengetik URL langsung. Pemeriksaan
   di `index.php` berlaku untuk **setiap** request, apa pun cara menuju route.
8. **Menyembunyikan menu vs membatasi route** — menyembunyikan menu = kenyamanan
   tampilan (bisa ditembus dengan menebak URL); membatasi route = keamanan nyata
   (`Auth::requireLogin()` mengalihkan/menolak di server). Keduanya dilakukan,
   tetapi hanya yang kedua yang menjamin akses.
9. **Role tidak boleh dipilih saat registrasi publik** — bila form menyediakan
   pilihan role, siapa pun dapat memilih `admin` (*privilege escalation*).
   Role ditentukan server (`registerUser()` selalu `user`); admin diatur lewat
   SQL/phpMyAdmin.
10. **Alur login sampai dashboard** — browser POST email+password →
    `login.php` memanggil `findUserByEmail()` (prepared statement) →
    `password_verify()` cocokkan dengan hash → `session_regenerate_id(true)` →
    `$_SESSION["user"]` diisi → redirect `/dashboard/index` → router memeriksa
    `$protectedRoutes`, `Auth::requireLogin()` lolos → modul dashboard membaca
    `Auth::user()` dan menampilkan sapaan.

---

## 12. Status Tugas Pengembangan (bagian 13)

| No | Tugas | Status |
|----|-------|--------|
| 1 | Integrasikan fitur ke project Praktikum 10 (CRUD, Form, Database, template, routing tetap berjalan) | ✅ check 39–60 lulus |
| 2 | Menu login & registrasi saat pengguna belum login | ✅ `template/sidebar.php` |
| 3 | Batasi halaman tambah, ubah, hapus agar hanya setelah login | ✅ `$protectedRoutes` |
| 4 | Halaman profil (nama, email, role dari session) | ✅ `module/profil/index.php` |
| 5 | Aturan role admin untuk satu route pengelolaan | ✅ `/admin/kelola` + `Auth::requireRole('admin')` |
| 6 | Pengguna tidak dapat memilih role admin pada registrasi publik | ✅ tanpa field role + teruji injeksi |
| 7 | Perbarui README.md (struktur, skema users, daftar route) | ✅ dokumen ini |

---

## 13. Alur Kerja Aplikasi

```
Browser
   |  Request: /artikel/tambah  atau  /auth/login
   v
Apache + .htaccess  (RewriteRule -> index.php/artikel/tambah)
   |
   v
index.php (Front Controller)
   |  +--> session_start()            [paling awal, sebelum output]
   |  +--> require class library (Database, Form, OOP, Auth)
   |  +--> membaca PATH_INFO -> modul + halaman
   |  +--> mencocokkan whitelist route (404 bila tak ada)
   |  +--> $protectedRoutes? Auth::requireLogin()  [redirect ke login]
   |  +--> admin route?      Auth::requireRole()   [403 bila role beda]
   |  +--> template/header.php (+ sidebar sesuai login)
   |  +--> module/...  (Auth::user() untuk data session)
   |  +--> template/footer.php
   v
Response HTML ke Browser
```

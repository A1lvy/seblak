# SEBLAK — Aplikasi Manajemen Produk & Autentikasi Laravel

Aplikasi web berbasis **Laravel 13**, **Laravel UI (Bootstrap 5)**, dan **MySQL Community Server** yang dibuat untuk proyek ujian praktik SMK (kompetensi **Autentikasi** dan **CRUD**).

---

## 1. Ringkasan Proyek (Project Overview)

**Seblak** adalah aplikasi manajemen data produk (`Barang`) sederhana dengan fitur:

- **Autentikasi Pengguna (Laravel UI + Bootstrap):**
  - Registrasi akun baru (`Register`)
  - Masuk ke sistem (`Login`)
  - Keluar dari sistem (`Logout`)
  - Halaman Dashboard & CRUD dilindungi middleware `auth`
- **Manajemen Produk / CRUD (`Barang`):**
  - Menampilkan daftar produk dengan pagination (`Read`)
  - Menambah produk baru (`Create`)
  - Melihat detail produk (`Show`)
  - Mengubah data produk (`Update`)
  - Menghapus data produk (`Delete`)

---

## 2. Kebutuhan Perangkat Lunak (Software Requirements)

Pastikan komponen berikut tersedia di komputer Windows:

- **PHP** `^8.3` (ekstensi aktif: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `bcmath`, `ctype`, `curl`)
- **Composer** `^2.x`
- **Node.js** (disarankan LTS) & **NPM**
- **MySQL Community Server** (versi 8.x, **bukan** MariaDB/SQLite/PostgreSQL)
- **MySQL Command-Line Client (`mysql`)**
- **MySQL Workbench** (opsional, untuk verifikasi GUI)
- **Git**

---

## 3. Instalasi PHP dan Composer (Windows)

Jika PHP dan Composer belum terpasang:

1. **Cara Resmi Laravel (`php.new`) via Windows PowerShell (Run as Administrator jika perlu):**
   ```powershell
   Set-ExecutionPolicy Bypass -Scope Process -Force
   [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
   iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
   ```
   Setelah selesai, tutup dan buka kembali terminal Anda.

2. **Alternatif:** Gunakan paket environment lokal seperti **Laragon** yang sudah menyertakan PHP, Composer, dan MySQL Community Server.

3. **Verifikasi instalasi di PowerShell / CMD:**
   ```powershell
   php -v
   composer -V
   node -v
   npm -v
   git --version
   mysql --version
   ```

---

## 4. Instalasi Dependensi Laravel

Saat menyiapkan proyek dari awal atau setelah menyalin kode sumber:

```powershell
composer install
```

Jika membuat aplikasi key baru (saat setup awal):

```powershell
php artisan key:generate
```

---

## 5. Detail Laravel UI (`laravel/ui`)

Autentikasi pada proyek ini menggunakan paket resmi **`laravel/ui`** dengan preset Bootstrap:

- Paket Composer: `laravel/ui` (`^4.6`)
- Perintah scaffolding yang digunakan:
  ```powershell
  php artisan ui bootstrap --auth
  ```
- Fitur yang disediakan: `LoginController`, `RegisterController`, `HomeController`, layout `resources/views/layouts/app.blade.php`, serta view `auth/*`.

---

## 6. Kebutuhan MySQL Community Server

Proyek ini **hanya** menggunakan **MySQL Community Server** (`mysql` driver).

| Pengaturan | Nilai |
|---|---|
| Database Engine | MySQL Community Server |
| Nama Database | `seblak` |
| Host | `127.0.0.1` |
| Port | `3306` |
| Character Set | `utf8mb4` |
| Collation | `utf8mb4_unicode_ci` |

Pastikan layanan **MySQL Community Server** sudah berjalan sebelum menjalankan migrasi atau server Laravel (jika menggunakan Laragon, klik **Start All** atau jalankan service MySQL).

---

## 7. Membuat Database MySQL Melalui CMD

Buka **Command Prompt (CMD)** atau **PowerShell**, lalu masuk ke MySQL Command-Line Client:

```cmd
mysql -h 127.0.0.1 -P 3306 -u your_mysql_username -p
```

Masukkan password MySQL Anda saat diminta, lalu jalankan perintah SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS seblak
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Verifikasi bahwa database telah dibuat:

```sql
SHOW DATABASES;
USE seblak;
```

Ketik `exit;` untuk keluar dari MySQL CLI.

---

## 8. Verifikasi Database di MySQL Workbench

Anda juga dapat memeriksa database `seblak` melalui **MySQL Workbench**:

1. Buka **MySQL Workbench**.
2. Pilih koneksi lokal (`127.0.0.1:3306` dengan username MySQL Anda) lalu masukkan password.
3. Di panel **Schemas** (kiri), klik ikon **Refresh**.
4. Pastikan database **`seblak`** muncul di daftar schema.
5. Setelah menjalankan `php artisan migrate`, buka `seblak` -> **Tables** untuk memastikan tabel `users`, `barangs`, `migrations`, `sessions`, `cache`, dan `jobs` telah terbentuk.

---

## 9. Konfigurasi File `.env`

Salin `.env.example` menjadi `.env` (jika belum ada):

```powershell
Copy-Item .env.example .env
```

Lalu buka `.env` dan sesuaikan bagian database dengan kredensial MySQL lokal Anda:

```env
APP_NAME=Seblak
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seblak
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

> **Catatan Keamanan:** Jangan pernah mengunggah file `.env` atau menuliskan password database asli ke GitHub. File `.env` sudah dikecualikan di `.gitignore`.

---

## 10. Menjalankan Migrasi Database

Setelah database `seblak` dibuat dan `.env` dikonfigurasi, jalankan migrasi Laravel untuk membuat semua tabel (termasuk `users` dan `barangs`):

```powershell
php artisan migrate
```

Untuk memeriksa struktur tabel `barangs` di MySQL melalui CMD:

```cmd
mysql -h 127.0.0.1 -P 3306 -u your_mysql_username -p -D seblak -e "DESCRIBE barangs;"
```

---

## 11. Instalasi NPM & Kompilasi Aset Frontend

Install dependensi JavaScript/Bootstrap dan compile aset Vite:

```powershell
npm install
npm run build
```

Untuk mode pengembangan dengan hot-reload:

```powershell
npm run dev
```

---

## 12. Menjalankan Server Pengembangan Laravel

Jalankan server lokal Laravel melalui PowerShell atau CMD:

```powershell
php artisan serve
```

Secara default aplikasi dapat diakses di browser pada alamat:

```text
http://127.0.0.1:8000
```

---

## 13. Cara Clone Proyek di Komputer Windows Lain (PC Sekolah)

Database lokal tidak ikut tersimpan di GitHub. Di komputer tujuan, ikuti langkah berikut:

1. **Clone repositori:**
   ```powershell
   git clone <URL_REPOSITORY_GITHUB_ANDA> seblak
   cd seblak
   ```
2. **Install paket PHP & Node.js:**
   ```powershell
   composer install
   npm install
   npm run build
   ```
3. **Buat file `.env` dan generate application key:**
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

---

## 14. Konfigurasi Database di Komputer Tujuan

Pada komputer Windows baru (misalnya PC laboratorium sekolah):

1. Pastikan **MySQL Community Server** sedang berjalan.
2. Buat database `seblak` via CMD:
   ```cmd
   mysql -h 127.0.0.1 -P 3306 -u your_mysql_username -p -e "CREATE DATABASE IF NOT EXISTS seblak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
3. Edit `.env` dan isi `DB_USERNAME` serta `DB_PASSWORD` sesuai akun MySQL di komputer tersebut (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=seblak`).
4. Jalankan migrasi untuk membuat seluruh tabel dari awal:
   ```powershell
   php artisan migrate
   ```
5. Jalankan aplikasi:
   ```powershell
   php artisan serve
   ```

---

## 15. Mengakses Halaman Login, Register, dan Dashboard

Setelah server berjalan di `http://127.0.0.1:8000`:

- **Halaman Utama:** `http://127.0.0.1:8000/`
- **Halaman Registrasi:** `http://127.0.0.1:8000/register`
- **Halaman Login:** `http://127.0.0.1:8000/login`
- **Dashboard (Wajib Login):** `http://127.0.0.1:8000/home`

Pengunjung yang belum login akan otomatis diarahkan ke `/login` ketika mencoba mengakses `/home` atau halaman `/barang`.

---

## 16. Penjelasan Fitur CRUD Produk (`Barang`)

Modul `Barang` dikelola melalui `Route::resource('barang', BarangController::class)->middleware('auth')` dengan model `App\Models\Barang` dan tabel `barangs`:

| Kolom Tabel `barangs` | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `nama_barang` | `VARCHAR(255)` | Nama produk (wajib diisi) |
| `deskripsi` | `TEXT` (Nullable) | Keterangan produk (opsional) |
| `harga` | `DECIMAL(12,2)` | Harga produk (`>= 0`) |
| `stok` | `INTEGER` | Jumlah stok (`>= 0`, bilangan bulat) |
| `created_at` | `TIMESTAMP` | Waktu data dibuat |
| `updated_at` | `TIMESTAMP` | Waktu data terakhir diperbarui |

### Rute & Metode `BarangController`

1. `GET /barang` (`index`) — Menampilkan daftar seluruh produk dalam tabel dengan pagination.
2. `GET /barang/create` (`create`) — Menampilkan form tambah produk.
3. `POST /barang` (`store`) — Memvalidasi input dan menyimpan produk baru ke MySQL.
4. `GET /barang/{barang}` (`show`) — Menampilkan detail lengkap satu produk.
5. `GET /barang/{barang}/edit` (`edit`) — Menampilkan form ubah data produk.
6. `PUT/PATCH /barang/{barang}` (`update`) — Memvalidasi dan memperbarui data produk (menggunakan `@method('PUT')` dan `@csrf`).
7. `DELETE /barang/{barang}` (`destroy`) — Menghapus produk dari database (menggunakan `@method('DELETE')` dan `@csrf`).

---

## Pengujian Otomatis (Testing)

Untuk menjalankan seluruh test autentikasi dan CRUD:

```powershell
php artisan test
```

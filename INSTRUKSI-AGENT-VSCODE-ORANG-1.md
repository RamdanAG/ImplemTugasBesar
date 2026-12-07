# INSTRUKSI AI AGENT (VS CODE): ORANG 1
## Fondasi Database, Autentikasi Admin, Layout, Dashboard, dan Koordinasi Integrasi. Proyek Menora

Dokumen ini untuk satu AI agent yang mengerjakan modul Orang 1. Dokumen ini **menggantikan** versi sebelumnya (yang memakai nama branch `chore/foundation` dan `feature/admin-auth-dashboard`). Pembagian kerja:

- **Agent:** membaca, mengedit kode, menulis dan menjalankan tes, menjalankan `php artisan tinker` dan `curl`, dan membuat commit.
- **Manusia:** menjalankan `git push` sendiri dan membuat Pull Request. Agent tidak pernah push.

Pekerjaan dibagi **enam tahap** dengan titik push di akhir tiap tahap (bagian 6). Branch kerja: **`Orang1Autentikasi`** untuk semua tahap, kecuali Tahap 5 (lihat 11).

---

## 0. Untuk manusia

1. Simpan file ini di luar folder repository, atau jangan di-`git add`.
2. Pakai terminal Git Bash di VS Code. Kalau PowerShell, `curl` ditulis `curl.exe`, `grep` diganti `Select-String`, dan variabel di depan perintah (`DB_DATABASE=... php artisan ...`) ditulis `$env:DB_DATABASE='...'; php artisan ...`.
3. MySQL (XAMPP atau Laragon) harus menyala. Di `.env` lokal: `DB_CONNECTION=mysql`, `DB_DATABASE=menora`, `APP_ENV=local`. (File `.env` tidak ikut GitHub.)
4. Untuk verifikasi migration dari nol di Tahap 1, **buat database kosong** `menora_foundation_check` (agent tidak boleh membuatnya):

```sql
CREATE DATABASE menora_foundation_check CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Perintah ke agent tiap giliran: "Baca file ini dari awal. Kerjakan **Tahap N** saja. Setelah selesai dan tes lulus, berhenti dan tampilkan blok SIAP PUSH." Perintah siap pakai ada di tiap tahap.
6. Repository punya `AGENTS.md` dan `CLAUDE.md` di root. Agent boleh membacanya, tetapi kalau bertentangan dengan aturan di dokumen ini, **aturan dokumen ini yang menang**.
7. Jangan kirim password MySQL ke chat agent. Cukup simpan di `.env`.

---

## 1. Aturan agent

### 1.1 Izin

| Level | Perintah | Aturan |
|---|---|---|
| Bebas | `git status`, `git log`, `git diff`, `git branch`, `git fetch`, `git show`, `git ls-tree`, `git merge-base`, `ls`, `cat`, `grep`, `php artisan route:list`, `php artisan view:clear`, `php artisan config:clear`, `php artisan migrate:status` | Jalankan langsung |
| Bebas, dengan syarat | `php artisan tinker`, `curl`, `php artisan serve`, `php artisan test` | Boleh. Data yang diubah untuk tes harus dikembalikan, nilai aslinya dicatat dulu. `php artisan test` hanya setelah pemeriksaan keamanan di 1.3. Tidak menampilkan `DB_PASSWORD` dan `APP_KEY` di chat atau laporan |
| Tampilkan dulu | `git add`, `git commit`, `git checkout <branch>`, `git checkout origin/main -- <file>`, `git rm`, `git merge origin/main`, membuat, mengedit, atau memindah file | Tampilkan `git status` dan ringkasan perubahan sebelum dan sesudah |
| **Hanya manusia** | `git push` dalam bentuk apa pun, membuat atau menghapus database MySQL | Agent mencetak perintahnya, manusia yang menjalankan |
| Dilarang | `git push --force` atau `-f`, `git reset --hard`, `git clean -fd`, `git branch -D`, `git push origin --delete`, `git rebase` atau `git commit --amend` pada commit yang sudah di-push, `migrate:fresh`, `db:wipe`, `migrate:rollback` pada database utama, `migrate` tanpa `DB_DATABASE` eksplisit | Jangan dijalankan dalam kondisi apa pun |

### 1.2 Aturan umum

1. **Jangan menambah fitur di luar lingkup Orang 1** (bagian 2). Tidak ada role tambahan, manajemen pengguna, lupa password, atau fitur "ingat saya".
2. **Jangan mengedit file milik modul lain** (daftar di bagian 2.2), kecuali **tiga edit koneksi** di bagian 2.3. Di luar itu, tulis kebutuhan perubahan di laporan sebagai permintaan untuk pemiliknya.
3. **Migration yang sudah ada di `origin/main` tidak boleh diedit atau dihapus.** Perubahan struktur memakai migration baru yang aman dijalankan ulang (aturan di Tahap 1).
4. Pakai konstanta `OrderStatus`, `PaymentStatus`, `PaymentMethod`. Jangan menulis nilai status sebagai teks langsung.
5. **Aturan penjualan harus satu**: penjualan = `Payment::penjualan()` (pembayaran `paid` dengan pesanan induk bukan `cancelled`). Dashboard wajib memakai scope ini.
6. Perintah `migrate` hanya boleh dijalankan **dengan `DB_DATABASE` eksplisit di baris yang sama**, setelah database aktif dibuktikan (aturan di Tahap 1). Jangan memakai `--force` tanpa pembuktian itu.
7. Untuk menuju rute modul lain pakai `url('/path')` atau `Route::has(...)`, **bukan** `route('nama')` langsung, karena nama rute mereka belum tentu terdaftar di branch ini.
8. Kalau satu langkah butuh keputusan manusia, **berhenti di langkah itu**, tulis pertanyaannya, lanjutkan langkah lain yang tidak bergantung padanya.
9. Kalau agent tidak punya akses terminal, tampilkan perintahnya satu per satu untuk dijalankan manusia.

### 1.3 Pemeriksaan keamanan sebelum menjalankan tes otomatis

`RefreshDatabase` menghapus dan membuat ulang tabel. Kalau tes otomatis mengarah ke MySQL utama, **semua datamu hilang**. Sebelum `php artisan test` yang pertama kali:

```bash
grep -n "DB_" phpunit.xml
ls .env.testing 2>/dev/null
```

Syarat: `phpunit.xml` memuat `DB_CONNECTION` bernilai `sqlite` dan `DB_DATABASE` bernilai `:memory:`, dan **tidak ada** `.env.testing` yang mengarah ke MySQL. Kalau syarat tidak terpenuhi atau ekstensi `pdo_sqlite` tidak ada, **jangan menjalankan tes otomatis yang memakai database**, tulis di laporan, dan pakai tes manual dengan `curl` dan browser.

---

## 2. Lingkup Orang 1

### 2.1 Tugas

1. Pemilik fondasi database yang dipakai semua orang: migration, model, konstanta status, seeder, dan `.env.example`.
2. Login dan logout administrator, validasi email dan password.
3. Proteksi halaman admin dengan middleware dan pengelolaan session admin.
4. Layout utama admin dan navigasi.
5. Dashboard dengan ringkasan jumlah menu, pesanan, dan transaksi.
6. Koordinator integrasi: memastikan modul terhubung tanpa konflik dan membantu tes.

### 2.2 Kepemilikan file

**Boleh dibuat atau diubah Orang 1:**

- Fondasi: `.env.example`, `config/app.php`, `app/Constants/*`, `app/Models/*`, `database/migrations/*` (aturan di 1.2 poin 3), `database/seeders/DatabaseSeeder.php`
- `app/Http/Controllers/Admin/AuthController.php`, `app/Http/Controllers/Admin/DashboardController.php`
- `app/Http/Middleware/AdminAuthenticate.php`
- `routes/admin.php`, dan **satu baris** `require` di paling bawah `routes/web.php`
- `bootstrap/app.php` dan `config/auth.php` (hanya untuk alias middleware dan guard admin)
- `resources/views/layouts/admin.blade.php`, `resources/views/admin/auth/`, `resources/views/admin/dashboard.blade.php`
- `tests/Feature/Admin/AuthTest.php`, `tests/Feature/Admin/DashboardTest.php`

**Milik orang lain, dilarang diubah:**

| Pemilik | File |
|---|---|
| Orang 2 | `Customer/MenuController`, `routes/customer.php`, `resources/views/customer/menu/*` |
| Orang 3 | `Customer/CartController`, `Customer/OrderController`, `app/Support/Cart.php`, `app/Support/OrderLabel.php`, `routes/orders.php`, view `cart/`, `checkout/`, `order/` |
| Orang 4 | `Admin/MenuController`, `Admin/CategoryController`, `Admin/TableController`, `app/Support/QrImage.php`, `routes/manage.php`, view `admin/menus/`, `admin/categories/`, `admin/tables/`, `admin/manage/`, `layouts/admin-manage-temp` |
| Orang 5 | `Customer/PaymentController`, `Admin/TransactionController`, `Admin/ReportController`, `routes/payments.php`, view `payment/`, `transaction/`, `report/`, `layouts/payment-*`, `app/Support/CsvExport.php`, `database/seeders/PaymentDummySeeder.php` |

### 2.3 Izin edit koneksi (pengecualian sempit, hanya Tahap 5)

Pemilik Orang 5 mengizinkan Orang 1 mengubah file Orang 5 **hanya untuk menyambungkan halaman admin ke login dan layout admin**. Tiga edit, tidak lebih:

| No | File | Perubahan yang diizinkan |
|---|---|---|
| 1 | `routes/payments.php` | Membungkus grup rute `admin` (transactions dan reports beserta export) dengan `->middleware('admin')`. Rute `payment/{orderNumber}` milik pelanggan **tidak** dibungkus |
| 2 | `resources/views/transaction/index.blade.php` | Mengganti `@extends('layouts.payment-temp')` menjadi `@extends('layouts.admin')`, memindahkan CSS halaman yang tidak ada di layout admin ke `@push('styles')`, dan menghapus blok `@if ($errors->any())` milik view karena layout admin sudah menampilkannya |
| 3 | `resources/views/report/index.blade.php` | Sama seperti nomor 2 |

Semua yang lain tetap **dilarang**: logika controller Orang 5, `CsvExport`, model `Payment`, rute pelanggan, dan seluruh file Orang 2, 3, dan 4. Orang 3 dan Orang 2 tidak butuh perubahan apa pun. **Orang 4 menyambungkan file miliknya sendiri** (layout dan middleware), jadi Orang 1 tidak menyentuhnya.

Syarat edit koneksi: hanya dibuat di branch yang sudah memuat kode Orang 1 (alias middleware `admin` dan `layouts/admin.blade.php`), dicommit **terpisah**, dan tidak pernah dibuat di `Orang1Autentikasi`, supaya PR Orang 1 tetap berisi file Orang 1 saja.

---

## 3. Kondisi saat ini

- Repository: https://github.com/RamdanAG/ImplemTugasBesar
- Branch di GitHub: `main`, `Orang1Autentikasi`, `Orang2QrCode`, `Orang3Pesanan`, `Orang4CRUD`, `Orang5Payments`.
- Fondasi database adalah tanggung jawab Orang 1. **Belum diketahui** apakah `origin/main` sudah memuat fondasi yang lengkap. Tahap 1 menentukan itu dan memutuskan tindakannya.
- Pernah ada masalah: tabel `orders` di satu komputer hanya punya kolom `id` dan `timestamps` karena `up()` migration-nya kosong. Karena itu **isi `up()` ke-8 migration harus diverifikasi, bukan diasumsikan**.
- Pernah ada file migration kosong `2026_10_31_192921_add_columns_to_orders_table.php` di branch Orang 5. Migration kosong **tidak boleh** ikut ke `main` kalau belum ada di sana.
- Orang 2 (menu pelanggan), Orang 3 (keranjang, checkout, pesanan), Orang 4 (manajemen menu, kategori, meja, QR), dan Orang 5 (pembayaran, laporan) bekerja di branch masing-masing. Semuanya bergantung pada fondasi dan sebagian pada layout dan middleware admin Orang 1.
- Rute admin yang sudah atau akan ada: Orang 4 `admin.menus.*`, `admin.categories.*`, `admin.tables.*` (rute di `routes/manage.php`); Orang 5 `admin.transactions.*`, `admin.reports.*` (rute di `routes/payments.php`). Rute pelanggan (`/menu/...`, `/cart...`, `/checkout`, `/order...`, `/payment/...`) **harus tetap publik**.
- Model `Admin` tidak punya kolom `remember_token` (tabel `admins` hanya `id`, `name`, `email`, `password`, timestamps). Karena itu **fitur "ingat saya" tidak dibuat**: menyalakannya menyebabkan error SQL.

---

## 4. Kontrak yang harus dipenuhi Orang 1

Nilai berikut adalah usulan dan harus dikonfirmasi tim. Orang 4 dan Orang 5 sudah dirancang mengikutinya.

| Hal | Nilai |
|---|---|
| Guard | `admin` (driver `session`, provider `admins` dengan model `App\Models\Admin`) |
| Alias middleware | `admin` |
| Nama rute | `admin.login` (GET), `admin.login.submit` (POST), `admin.logout` (POST), `admin.dashboard` (GET `/admin`) |
| Layout | `resources/views/layouts/admin.blade.php`, dipakai dengan `@extends('layouts.admin')` |
| Section layout | `@section('title')`, `@section('content')`, dan `@push('styles')` untuk CSS khusus halaman |
| Pesan di layout | `session('success')`, `session('error')`, dan `$errors->first()` |
| Navigasi | Hanya tautan yang rutenya sudah terdaftar (`Route::has`): `admin.dashboard`, `admin.menus.index`, `admin.categories.index`, `admin.tables.index`, `admin.transactions.index`, `admin.reports.index` |
| Akun awal | Dari `DatabaseSeeder`: `admin@menora.test` dengan password `password123`. Hanya untuk pengembangan |
| `.env.example` | `APP_ENV=local`, `APP_URL=http://localhost:8000` (dipakai Orang 4 untuk isi QR Code), `DB_CONNECTION=mysql`, `DB_DATABASE=menora`, `SESSION_DRIVER=file` |

---

## 5. Aturan bisnis

1. Hanya akun di tabel `admins` yang bisa masuk. Pelanggan tidak punya akun.
2. Email wajib dan harus berformat email. Password wajib. Pesan salah login **sama** untuk email tidak ada dan password salah ("Email atau password salah.").
3. Password disimpan sebagai hash (cast `hashed` di model `Admin`). Tidak pernah ditampilkan.
4. Percobaan login dibatasi **5 per menit** per alamat IP.
5. Setelah login berhasil, session diregenerasi. Saat logout, session di-invalidate dan token CSRF dibuat ulang. Logout memakai metode POST.
6. Halaman admin yang diproteksi mengarahkan tamu ke halaman login dan mengingat tujuan semula.
7. Dashboard hanya menampilkan: total menu dan menu tersedia, total pesanan dan pesanan hari ini beserta jumlah per status, jumlah transaksi berhasil dan total penjualan.

---

## 6. Alur bertahap dan titik push

### 6.1 Aturan titik push

Setiap tahap berakhir dengan satu titik push. Urutannya selalu sama:

1. Agent menyelesaikan tahap, semua tes tahap itu lulus, dan working tree bersih (semua perubahan sudah di-commit).
2. Agent **berhenti** dan mencetak blok ini:

```
SIAP PUSH TAHAP <n>
Branch: <Orang1Autentikasi, kecuali Tahap 5>
Base: <origin/main atau hasil merge origin/main>
git status -sb: <output>
Commit tahap ini: <hasil git log --oneline origin/<branch>..HEAD, atau origin/main..HEAD kalau branch belum ada di GitHub>
File yang berubah: <hasil git diff --name-only origin/main...HEAD>
Tes: <ringkasan lulus atau gagal per nomor tes>
Perintah push (jalankan sendiri): git push -u origin <branch>
```

3. **Manusia menjalankan `git push` sendiri**, lalu mengetik: `SUDAH PUSH TAHAP <n>`.
4. Agent **memverifikasi push** sebelum lanjut:

```bash
git fetch origin
git rev-parse HEAD
git rev-parse origin/<branch>
git status -sb
```

Dua hash harus **sama** dan `git status -sb` tidak boleh menampilkan `ahead` atau `behind`. Kalau beda atau push ditolak, **berhenti**, jelaskan penyebabnya, dan tunggu keputusan manusia. Jangan menyarankan `--force`.

5. Baru setelah verifikasi lulus agent boleh mengerjakan tahap berikutnya. Kalau manusia meminta lanjut tanpa push, agent mengingatkan **satu kali**. Kalau manusia tetap meminta lanjut, agent boleh lanjut dan mencatat "Tahap N belum di-push" di laporan.

**Jangan pernah menjalankan `git push` tanpa nama branch.**

### 6.2 Aturan khusus: fondasi harus masuk `main` lebih dulu

Karena semua tahap memakai satu branch, Pull Request fondasi (Tahap 1) bisa ikut membawa kode login kalau branch di-push lagi saat PR itu masih terbuka. Karena itu:

1. Kalau Tahap 1 menghasilkan commit, manusia membuka PR `Orang1Autentikasi` ke `main` dan **meng-merge-nya dengan "Create a merge commit"** (bukan "Squash and merge" dan bukan "Rebase and merge").
2. Agent boleh mengerjakan Tahap 2 secara lokal, tetapi **tidak mencetak SIAP PUSH TAHAP 2** sebelum manusia mengetik `PR TAHAP 1 SUDAH DI-MERGE`.
3. Setelah itu agent memeriksa, lalu menggabungkan `main`:

```bash
git fetch origin
git merge-base --is-ancestor <HASH_COMMIT_TAHAP_1> origin/main && echo "sudah di main" || echo "belum di main"
git merge origin/main
```

Kalau hasilnya "belum di main" (misalnya PR di-squash), **berhenti** dan tanyakan manusia. Jangan memakai `git rebase`.

4. Kalau Tahap 1 **tidak menghasilkan commit** (fondasi di `main` sudah lengkap), tidak ada PR dan tidak ada push untuk tahap itu, dan aturan ini tidak berlaku.

### 6.3 Ringkasan tahap

| Tahap | Isi | Titik push |
|---|---|---|
| 1 | Fondasi database: audit, verifikasi dari nol, perbaikan kalau perlu | Ya, hanya kalau ada perubahan. Lalu PR dan merge |
| 2 | Autentikasi admin dan dashboard sementara | Ya |
| 3 | Layout admin dan navigasi | Ya |
| 4 | Isi dashboard | Ya, lalu PR Orang 1 |
| 5 | Integrasi dengan modul lain (edit koneksi di file Orang 5) | Ya, di branch Orang 5 |
| 6 | Serah terima dan laporan akhir | Tidak |

---

## 7. Tahap 1: fondasi database

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 1 saja."

### 7.1 Audit awal (hanya membaca)

```bash
git remote -v
git status
git branch --show-current
git fetch origin
git log --oneline --graph -10
git log --oneline origin/main..origin/Orang1Autentikasi
git ls-tree --name-only origin/main database/migrations
git ls-tree --name-only origin/main app/Models
git ls-tree --name-only origin/main app/Constants
git ls-tree --name-only origin/main database/seeders
git show origin/main:.env.example | grep -n "^APP_ENV\|^APP_URL\|^DB_CONNECTION\|^DB_DATABASE\|^SESSION_DRIVER"
```

Catat:

1. `origin` menunjuk ke repository yang benar.
2. Apakah branch `Orang1Autentikasi` di GitHub **sudah berisi commit** (hasil baris `origin/main..origin/Orang1Autentikasi`). Kalau ya, **berhenti** dan laporkan isinya. Jangan push dan jangan `--force`.
3. Daftar migration, model, dan konstanta yang ada di `origin/main`, dan nilai `.env.example`.
4. Branch lokal sekarang. Kalau sudah ada commit lokal dari percobaan sebelumnya (misalnya `chore(foundation): ...` yang hanya mengubah satu file migration), tampilkan dengan `git show --name-status <hash>`, **jangan di-amend dan jangan di-reset**.

### 7.2 Branch

```bash
git checkout -b Orang1Autentikasi origin/main
```

Kalau branch lokal `Orang1Autentikasi` sudah ada (misalnya hasil rename), gunakan itu.

### 7.3 Verifikasi migration dari nol (tanpa menyentuh database utama)

**Cara utama (MySQL sementara):** manusia sudah membuat `menora_foundation_check` (bagian 0 nomor 4). Pastikan koneksinya (hanya membaca):

```bash
DB_CONNECTION=mysql DB_DATABASE=menora_foundation_check php artisan migrate:status
```

Hasil yang benar: tulisan `Migration table not found`. Kalau `Access denied` atau `Unknown database`, **berhenti** dan minta manusia membetulkan `.env` atau membuat databasenya. Jangan menebak username atau password.

**Buktikan database aktif sebelum `migrate`**, dengan override yang sama persis:

```bash
APP_ENV=local DB_CONNECTION=mysql DB_DATABASE=menora_foundation_check php artisan tinker --execute='echo DB::connection()->getDatabaseName();'
```

Hasilnya **harus** `menora_foundation_check`. Kalau nama lain, **berhenti** dan laporkan. Kalau benar, jalankan, dalam satu baris dengan ketiga override yang sama:

```bash
APP_ENV=local DB_CONNECTION=mysql DB_DATABASE=menora_foundation_check php artisan migrate --seed --force
```

Lalu cek kolom di database sementara yang sama:

```bash
APP_ENV=local DB_CONNECTION=mysql DB_DATABASE=menora_foundation_check php artisan tinker --execute='collect(["admins","categories","menu_items","restaurant_tables","orders","order_items","payments","status_histories"])->each(function ($t) { echo $t . ": " . implode(", ", Schema::getColumnListing($t)) . PHP_EOL; });'
```

**Cara cadangan (SQLite di memori)**, hanya kalau MySQL sementara benar-benar tidak bisa disiapkan. Tidak menyentuh database apa pun, tetapi tidak menguji perilaku khusus MySQL. Tulis di laporan bahwa verifikasi memakai SQLite:

```bash
APP_ENV=local DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan tinker --execute='Artisan::call("migrate", ["--force" => true]); collect(["admins","categories","menu_items","restaurant_tables","orders","order_items","payments","status_histories"])->each(function ($t) { echo $t . ": " . implode(", ", Schema::getColumnListing($t)) . PHP_EOL; });'
```

Hasil kolom yang benar:

```
admins: id, name, email, password, created_at, updated_at
categories: id, name, description, created_at, updated_at
menu_items: id, category_id, name, description, price, image, is_available, created_at, updated_at
restaurant_tables: id, table_number, qr_token, is_active, created_at, updated_at
orders: id, order_number, restaurant_table_id, status, total_amount, created_at, updated_at
order_items: id, order_id, menu_item_id, menu_name, price, quantity, subtotal, created_at, updated_at
payments: id, order_id, payment_method, amount, status, paid_at, created_at, updated_at
status_histories: id, order_id, old_status, new_status, note, created_at
```

Kalau `migrate` di database sementara gagal (misalnya urutan foreign key), **berhenti** dan laporkan.

### 7.4 Putusan berdasarkan hasil audit

**Kasus A: `origin/main` sudah memuat fondasi dan semua kolom benar.** Tahap 1 selesai tanpa kode dan **tanpa push**. Kalau `.env.example` belum sesuai bagian 4, perbaiki di satu commit `chore(env): align .env.example with team setup` (ini perubahan kecil yang tetap memicu titik push dan PR).

**Kasus B: `origin/main` sudah memuat fondasi, tetapi ada tabel yang kolomnya kurang** (misalnya `up()` migration `orders` kosong). **Jangan edit atau hapus migration yang sudah ada di `main`.** Buat migration **baru** yang aman dijalankan di database mana pun:

```bash
php artisan make:migration add_missing_columns_to_orders_table --table=orders
```

Isi (sesuaikan dengan kolom yang benar-benar kurang, untuk tabel lain polanya sama):

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // melengkapi kolom orders untuk database yang dibuat dari migration awal yang kosong
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->after('id');
            }

            if (!Schema::hasColumn('orders', 'restaurant_table_id')) {
                $table->foreignId('restaurant_table_id')->after('order_number')
                    ->constrained('restaurant_tables')->restrictOnDelete();
            }

            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending')->after('restaurant_table_id')->index();
            }

            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 12, 2)->default(0)->after('status');
            }
        });
    }

    public function down(): void
    {
        // sengaja kosong: kolom ini bagian dari rancangan tabel orders
    }
};
```

Catatan: menambah kolom `NOT NULL` ke tabel yang sudah berisi baris bisa gagal. Migration ini dimaksudkan untuk tabel `orders` yang masih kosong. Kalau tabel di database mana pun sudah berisi baris, **berhenti** dan laporkan. Ulangi verifikasi 7.3 setelah migration baru. Commit: `fix(database): add missing orders columns with guarded migration`.

**Kasus C: `origin/main` belum memuat fondasi.** Fondasi diambil dari branch sumber yang memuatnya (tanyakan manusia nama branch itu, selanjutnya `<SUMBER>`, dan pastikan dengan `git ls-tree --name-only <SUMBER> database/migrations`):

```bash
git checkout <SUMBER> -- .env.example config/app.php app/Constants app/Models database/seeders/DatabaseSeeder.php
git checkout <SUMBER> -- database/migrations
```

Lalu rapikan:

1. Migration kosong (`up()` dan `down()` tanpa isi) seperti `add_columns_to_orders_table` dihapus dengan `git rm -f`, **hanya setelah** dicek dengan `cat` bahwa memang kosong dan **hanya karena** belum ada di `origin/main`.
2. Migration bawaan Laravel `users`, `cache`, dan `jobs` dihapus kalau ada di `origin/main` dan tidak ada di `<SUMBER>`.
3. `database/migrations` hanya berisi **8 file** tabel fondasi, dengan urutan induk sebelum anak (`categories` sebelum `menu_items`, `restaurant_tables` sebelum `orders`, `orders` sebelum `order_items`, `payments`, `status_histories`), dan `up()` masing-masing memuat kolom lengkap.
4. `app/Models/Payment.php` dan `app/Constants/PaymentMethod.php` boleh memuat tambahan Orang 5 (scope `penjualan()` dan method `label()`), selama hanya penambahan.

Ulangi verifikasi 7.3. Commit: `chore(foundation): add database foundation, models, constants, and seeder`.

**Untuk semua kasus yang menghasilkan commit**, periksa `.env.example` sesuai bagian 4 (`APP_ENV=local`, `APP_URL=http://localhost:8000`, `DB_CONNECTION=mysql`, `DB_DATABASE=menora`, `SESSION_DRIVER=file`). Kalau belum, perbaiki di commit terpisah.

### 7.5 Syarat lulus dan push

Syarat lulus: verifikasi dari nol menghasilkan kolom yang benar untuk ke-8 tabel, seeder berhasil (admin awal, kategori, menu, meja), `git diff --name-only origin/main...HEAD` hanya berisi file fondasi (tidak ada file Orang 2 sampai 5, tidak ada gambar, tidak ada `storage/`), dan tidak ada migration kosong yang baru.

Kalau ada commit, berhenti dan tampilkan blok SIAP PUSH TAHAP 1. Perintah push: `git push -u origin Orang1Autentikasi`. Setelah push, manusia membuka PR ke `main` dan meng-merge-nya dengan **"Create a merge commit"** (aturan 6.2).

---

## 8. Tahap 2: autentikasi admin dan dashboard sementara

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 2 saja."

Prasyarat: Tahap 1 selesai. Kalau Tahap 1 menghasilkan commit, ikuti aturan 6.2 sebelum mencetak SIAP PUSH TAHAP 2.

### 8.1 Guard admin di `config/auth.php`

Tambahkan guard `admin` di `guards` dan provider `admins` di `providers`. Jangan mengubah guard `web` dan provider `users` bawaan.

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
],

'providers' => [
    // provider users bawaan dibiarkan
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
],
```

### 8.2 Middleware

```bash
php artisan make:middleware AdminAuthenticate
```

`app/Http/Middleware/AdminAuthenticate.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        // belum login admin: arahkan ke halaman login dan ingat halaman tujuan
        if (!Auth::guard('admin')->check()) {
            return redirect()->guest(route('admin.login'));
        }

        return $next($request);
    }
}
```

Daftarkan alias di `bootstrap/app.php`, di dalam `withMiddleware`. Kalau blok itu sudah ada isinya, tambahkan alias tanpa menghapus yang lain:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminAuthenticate::class,
    ]);
})
```

### 8.3 Controller

```bash
php artisan make:controller Admin/AuthController
```

`app/Http/Controllers/Admin/AuthController.php`:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // kalau sudah login, langsung ke dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // tanpa fitur ingat saya karena tabel admins tidak punya kolom remember_token
        if (!Auth::guard('admin')->attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // ganti id session setelah login supaya aman dari session fixation
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
```

### 8.4 Rute

`routes/admin.php`:

```php
<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// rute login, logout, dan dashboard admin (Orang 1)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');

    // dibatasi 5 percobaan per menit supaya tidak bisa ditebak terus
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });
});
```

Tambahkan satu baris di paling bawah `routes/web.php` (jangan mengubah baris `require` milik orang lain; kalau konflik saat merge, simpan semua baris `require`):

```php
// rute autentikasi dan dashboard admin (Orang 1)
require __DIR__ . '/admin.php';
```

### 8.5 Halaman login

`resources/views/admin/auth/login.blade.php` (halaman mandiri, tidak memakai layout admin karena belum login):

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - Menora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; color: #111; background: #fff; }
        main { max-width: 360px; margin: 80px auto; padding: 0 20px; }
        h1 { font-size: 22px; margin: 0 0 20px; }
        label { display: block; font-size: 14px; margin: 14px 0 4px; }
        input[type=email], input[type=password] { width: 100%; padding: 10px; border: 1px solid #111; font: inherit; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 1px solid #111; background: #111; color: #fff; font: inherit; cursor: pointer; }
        .pesan { border: 1px solid #111; background: #eee; padding: 10px 12px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <h1>Masuk Admin Menora</h1>

        @if ($errors->any())
            <div class="pesan">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
```

### 8.6 Dashboard sementara

`app/Http/Controllers/Admin/DashboardController.php`:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    // sementara: isi dashboard dibuat di Tahap 4
    public function index()
    {
        return view('admin.dashboard');
    }
}
```

`resources/views/admin/dashboard.blade.php` (sementara, berdiri sendiri):

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Menora</title>
</head>
<body style="font-family: system-ui, sans-serif; padding: 24px;">
    <h1>Dashboard (sementara)</h1>
    <p>Login berhasil. Isi dashboard dibuat di Tahap 4.</p>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
```

### 8.7 Tes Tahap 2

Jalankan `php artisan view:clear`, `php artisan config:clear`, `php artisan route:list --path=admin` (harus ada `admin.login`, `admin.login.submit`, `admin.logout`, `admin.dashboard`, tanpa nama rute ganda).

Cek akun admin di `php artisan tinker`:

```php
\App\Models\Admin::count();
\App\Models\Admin::first(['email'])->email;
substr(\App\Models\Admin::first()->password, 0, 4);
```

Hasil: ada minimal 1 admin, email `admin@menora.test`, dan password diawali `$2y$` (hash). Kalau tidak ada admin di database lokal, **jangan menjalankan seeder di database utama**. Laporkan, dan manusia yang memutuskan.

| No | Tes | Hasil yang benar |
|---|---|---|
| 1 | `curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1:8000/admin` | 302 ke `/admin/login` |
| 2 | `curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1:8000/admin/login` | 200 |
| 3 | Browser: email atau password salah | Tetap di halaman login, pesan "Email atau password salah." (sama untuk email yang tidak ada) |
| 4 | Browser: form kosong, atau email tidak berformat email | Pesan validasi, bukan error 500 |
| 5 | Browser: login benar | Masuk ke dashboard sementara |
| 6 | Setelah login, buka `/admin/login` | Langsung ke dashboard |
| 7 | Klik Keluar | Kembali ke login |
| 8 | Setelah keluar, tombol Back lalu muat ulang `/admin` | Diarahkan ke login, bukan dashboard |
| 9 | Buka `/admin` saat belum login, lalu login | Setelah login diarahkan ke halaman tujuan semula |
| 10 | Salah login 6 kali dalam semenit | Percobaan ke-6 mendapat 429 |
| 11 | Rute pelanggan (`/menu/<token>`, `/payment/<order_number>`, `/cart`) kalau modulnya ada di branch ini | Tetap bisa dibuka tanpa login |
| 12 | `POST /admin/logout` tanpa token CSRF (cek manual) | 419 |

Tes otomatis di `tests/Feature/Admin/AuthTest.php` (hanya kalau pemeriksaan 1.3 lolos): tamu ke `/admin` mendapat redirect ke `admin.login`, login benar mengarah ke dashboard, login salah menampilkan error dan tetap tamu, email tidak ada dan password salah menghasilkan pesan yang sama, sesudah login id session berubah, logout membuat pengunjung kembali tamu, dan percobaan ke-6 mendapat 429.

Commit: `feat(admin): add admin authentication with middleware`.

Berhenti dan tampilkan blok SIAP PUSH TAHAP 2 (setelah aturan 6.2 terpenuhi). Perintah push: `git push -u origin Orang1Autentikasi` (atau `git push origin Orang1Autentikasi` kalau branch sudah ada di GitHub).

---

## 9. Tahap 3: layout admin dan navigasi

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 3 saja."

Prasyarat: `SUDAH PUSH TAHAP 2` dan verifikasi push lulus.

### 9.1 Layout

`resources/views/layouts/admin.blade.php`:

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Menora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; color: #111; background: #fff; }
        header { padding: 14px 24px; border-bottom: 1px solid #111; display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }
        header strong { font-size: 18px; }
        header nav { display: flex; gap: 16px; flex-wrap: wrap; flex: 1; }
        header a { color: #111; text-decoration: none; }
        header a:hover, header a.aktif { text-decoration: underline; }
        header form { margin: 0; }
        header button { border: 1px solid #111; background: #fff; padding: 6px 12px; font: inherit; cursor: pointer; }
        main { max-width: 1000px; margin: 0 auto; padding: 24px; }
        h2 { font-size: 16px; margin: 24px 0 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #ddd; vertical-align: middle; }
        th { border-bottom: 1px solid #111; }
        .pesan { border: 1px solid #111; background: #eee; padding: 10px 12px; margin-bottom: 16px; font-size: 14px; }
        .ringkasan { border: 1px solid #111; padding: 10px 12px; margin-bottom: 16px; display: flex; gap: 32px; flex-wrap: wrap; }
        .ringkasan span { display: block; font-size: 13px; color: #666; }
        .ringkasan strong { font-size: 20px; }
    </style>
    @stack('styles')
</head>
<body>
    @php
        // tautan hanya muncul kalau rutenya sudah ada, jadi aman sebelum semua modul merge
        // format: [label, nama rute, pola rute yang dianggap aktif]
        $menuNav = [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['Menu', 'admin.menus.index', 'admin.menus.*'],
            ['Kategori', 'admin.categories.index', 'admin.categories.*'],
            ['Meja', 'admin.tables.index', 'admin.tables.*'],
            ['Transaksi', 'admin.transactions.index', 'admin.transactions.*'],
            ['Laporan', 'admin.reports.index', 'admin.reports.*'],
        ];
    @endphp

    <header>
        <strong>Menora Admin</strong>
        <nav>
            @foreach ($menuNav as [$label, $nama, $pola])
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </header>

    <main>
        @if (session('success'))
            <div class="pesan">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="pesan">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="pesan">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
```

Aturan layout:

1. Hanya menyediakan `@yield('title')`, `@yield('content')`, dan `@stack('styles')`. Halaman modul lain yang butuh CSS khusus memakai `@push('styles')` di view mereka sendiri.
2. Tidak mengubah view modul lain agar memakai layout ini. Itu dikerjakan pemiliknya sesudah merge (Orang 4 sendiri, Orang 5 lewat edit koneksi di Tahap 5).
3. Gaya tetap polos satu warna: hitam, putih, abu-abu. Tanpa gradien dan tanpa dekorasi.

### 9.2 Ubah dashboard sementara agar memakai layout

`resources/views/admin/dashboard.blade.php`:

```blade
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Isi dashboard dibuat di Tahap 4.</p>
@endsection
```

### 9.3 Tes Tahap 3

| No | Tes | Hasil yang benar |
|---|---|---|
| 1 | Login lalu buka dashboard | Tampil dengan header dan tombol Keluar |
| 2 | Navigasi | **Hanya tautan Dashboard** yang tampil di branch ini (modul lain belum ada), dan tautannya bertanda aktif. Itu membuktikan `Route::has` bekerja |
| 3 | Klik Keluar di header | Kembali ke login |
| 4 | Pesan flash dan error | Pesan `success`, `error`, dan error validasi tampil di layout (cek dengan menambahkan pesan sementara lewat tinker atau tes otomatis, lalu hapus) |
| 5 | Tes 5, 7, dan 8 di Tahap 2 | Masih lulus |

Commit: `feat(admin): add admin layout and navigation`.

Berhenti dan tampilkan blok SIAP PUSH TAHAP 3. Perintah push: `git push origin Orang1Autentikasi`.

---

## 10. Tahap 4: isi dashboard

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 4 saja."

Prasyarat: `SUDAH PUSH TAHAP 3` dan verifikasi push lulus.

Sebelum menulis, pastikan scope penjualan ada: `grep -n "scopePenjualan" app/Models/Payment.php`. Kalau **tidak ada** (tambahan Orang 5 belum masuk `main`), **berhenti** dan laporkan. Manusia memutuskan: menunggu Orang 5 di-merge dulu, atau memasukkan scope itu ke fondasi. **Jangan menulis ulang aturan penjualan sendiri di dashboard.**

### 10.1 Controller

`app/Http/Controllers/Admin/DashboardController.php` (ganti seluruh isi):

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $ringkasan = [
            'menu_total' => MenuItem::count(),
            'menu_tersedia' => MenuItem::where('is_available', true)->count(),
            'pesanan_total' => Order::count(),
            'pesanan_hari_ini' => Order::whereDate('created_at', today())->count(),
            // penjualan wajib lewat scope Orang 5 supaya angkanya sama dengan laporan
            'transaksi_berhasil' => Payment::penjualan()->count(),
            'total_penjualan' => Payment::penjualan()->sum('amount'),
        ];

        $pesananPerStatus = Order::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.dashboard', compact('ringkasan', 'pesananPerStatus'));
    }
}
```

### 10.2 View

`resources/views/admin/dashboard.blade.php` (ganti seluruh isi):

```blade
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <h2>Menu</h2>
    <div class="ringkasan">
        <div><span>Total menu</span><strong>{{ $ringkasan['menu_total'] }}</strong></div>
        <div><span>Menu tersedia</span><strong>{{ $ringkasan['menu_tersedia'] }}</strong></div>
    </div>

    <h2>Pesanan</h2>
    <div class="ringkasan">
        <div><span>Total pesanan</span><strong>{{ $ringkasan['pesanan_total'] }}</strong></div>
        <div><span>Pesanan hari ini</span><strong>{{ $ringkasan['pesanan_hari_ini'] }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Status pesanan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach (\App\Constants\OrderStatus::all() as $status)
                <tr>
                    <td>{{ $status }}</td>
                    <td>{{ $pesananPerStatus[$status] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Transaksi</h2>
    <div class="ringkasan">
        <div><span>Transaksi berhasil</span><strong>{{ $ringkasan['transaksi_berhasil'] }}</strong></div>
        <div><span>Total penjualan</span><strong>Rp {{ number_format($ringkasan['total_penjualan'], 0, ',', '.') }}</strong></div>
    </div>

    <p style="font-size: 13px; color: #666;">
        Penjualan dihitung dari pembayaran berstatus paid pada pesanan yang tidak dibatalkan.
    </p>
@endsection
```

Dashboard hanya menampilkan angka di atas. Tidak ada grafik dan tidak ada query tambahan.

### 10.3 Tes Tahap 4

| No | Tes | Hasil yang benar |
|---|---|---|
| 1 | Login, buka dashboard | Semua angka tampil, tanpa error |
| 2 | `total_penjualan` | Sama dengan `\App\Models\Payment::penjualan()->sum('amount')` di tinker |
| 3 | Jumlah per status dijumlahkan | Sama dengan total pesanan |
| 4 | `transaksi_berhasil` | Sama dengan `\App\Models\Payment::penjualan()->count()` |
| 5 | Database tanpa data | Semua angka 0, tidak error |
| 6 | Pesanan `cancelled` yang pembayarannya `paid` | **Tidak** masuk transaksi berhasil dan total penjualan |
| 7 | Satu pesanan punya beberapa pembayaran (gagal lalu berhasil) | Dihitung **sekali** |

Tes otomatis di `tests/Feature/Admin/DashboardTest.php` (hanya kalau pemeriksaan 1.3 lolos) untuk nomor 2, 5, 6, dan 7, plus tamu ke `/admin` mendapat redirect ke login.

Commit: `feat(admin): add dashboard summary`.

Berhenti dan tampilkan blok SIAP PUSH TAHAP 4. Perintah push: `git push origin Orang1Autentikasi`.

Setelah push: manusia membuka Pull Request `Orang1Autentikasi` ke `main`. **PR Orang 1 selesai di titik ini.** Tulis di deskripsi PR bahwa middleware `admin`, `layouts/admin`, dan route nama admin sudah tersedia untuk modul lain.

---

## 11. Tahap 5: integrasi dengan modul lain

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 5 saja."

Prasyarat: PR Tahap 4 **sudah di-merge ke `main`** (alias `admin` dan `layouts/admin.blade.php` ada di `origin/main`). Kalau belum, tahap ini menunggu. Kalau manusia ingin mencoba lebih awal, kerjakan di branch lokal sementara `Orang1-tes-lokal` (tidak di-push), hanya untuk tes, dan ulangi di branch sebenarnya setelah PR di-merge.

### 11.1 Siapkan branch Orang 5

Tanyakan manusia **nama branch Orang 5** yang dipakai (misalnya `Orang5Payments`, atau branch gabungan Orang 2 dan 5). Selanjutnya `<BRANCH_ORANG5>`.

```bash
git fetch origin
git checkout <BRANCH_ORANG5>
git merge origin/main
```

Kalau konflik di `routes/web.php`, simpan semua baris `require`. Konflik di file lain: **berhenti** dan laporkan.

### 11.2 Pemeriksaan lintas modul

```bash
php artisan route:list
grep -rn "<<<<<<<\|>>>>>>>" routes app resources database config
ls routes
```

Pastikan: tidak ada nama rute atau kombinasi URI dan method ganda, tidak ada tanda konflik, dan `routes/web.php` hanya berisi halaman utama dan baris `require` untuk file rute yang ada di branch.

### 11.3 Tiga edit koneksi di file Orang 5 (bagian 2.3)

Dicommit **satu commit terpisah**: `chore(integration): connect payment admin pages to admin auth and layout`.

1. `routes/payments.php`: bungkus grup `admin` dengan middleware. Hanya rute `/admin/...` yang diproteksi:

```php
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    // rute transactions, transactions/export, reports, reports/export
});
```

2. `resources/views/transaction/index.blade.php` dan `resources/views/report/index.blade.php`: ganti `@extends('layouts.payment-temp')` menjadi `@extends('layouts.admin')`. Bandingkan CSS di `layouts/payment-temp.blade.php` dengan `layouts/admin.blade.php`, lalu pindahkan **hanya aturan yang tidak ada di layout admin** (filter, tab, unduh, catatan, navigasi halaman, rata kanan angka) ke `@push('styles')` di view masing-masing. Hapus blok `@if ($errors->any())` di view karena layout admin sudah menampilkan pesan error (kalau tidak dihapus, pesannya muncul dua kali). Jangan menyentuh `layouts/payment-temp.blade.php` dan jangan menghapusnya.

### 11.4 Tes setelah koneksi

Jalankan `php artisan view:clear`, `php artisan serve`, lalu:

| No | Tes | Hasil yang benar |
|---|---|---|
| 1 | `curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1:8000/admin/transactions` (belum login) | 302 ke `/admin/login` |
| 2 | Sama untuk `/admin/reports`, `/admin/transactions/export`, `/admin/reports/export` | 302 ke `/admin/login` |
| 3 | Login, buka `/admin/transactions` dan `/admin/reports` | Tampil dengan header dan navigasi admin, tabel, filter, ringkasan, dan tombol Unduh CSV tertata |
| 4 | Filter transaksi dengan tanggal yang tidak valid | Pesan error tampil **satu kali** |
| 5 | Unduh CSV setelah login | File terunduh, isinya benar |
| 6 | Navigasi admin | Tautan Dashboard, Transaksi, dan Laporan muncul. Tautan lain muncul **hanya kalau modulnya ada di branch** |
| 7 | `/payment/<order_number>`, `/payment/<order_number>/status`, `/menu/<token>` kalau modulnya ada, **tanpa login** | Tetap 200. Rute pelanggan harus tetap publik |
| 8 | Klik Keluar lalu buka lagi `/admin/transactions` | Diarahkan ke login |
| 9 | Kalau modul Orang 4 ada di branch ini dan sudah dihubungkannya sendiri | `/admin/menus`, `/admin/categories`, `/admin/tables` juga 302 ke login untuk tamu dan tampil dengan navigasi untuk admin |

**Kalau tes nomor 7 gagal** (rute pelanggan ikut terkunci), kembalikan perubahan di `routes/payments.php` dan laporkan.

Berhenti dan tampilkan blok SIAP PUSH TAHAP 5 dengan **Branch: `<BRANCH_ORANG5>`** dan perintah push `git push origin <BRANCH_ORANG5>`. Verifikasi push memakai `origin/<BRANCH_ORANG5>`. Setelah push, manusia membuka Pull Request branch itu ke `main` (atau memperbarui PR Orang 5 yang sudah ada).

---

## 12. Tahap 6: serah terima

**Perintah ke agent:** "Baca file ini dari awal. Kerjakan Tahap 6 saja."

Tidak ada perubahan kode dan tidak ada push. Agent menyusun laporan akhir:

1. Status tiap tahap (sudah di-push atau belum) dan hash commit terakhir tiap branch yang disentuh.
2. Hasil tes (tabel Tahap 2, 3, 4, dan 5) dan hasil tes otomatis.
3. **Pemeriksaan konsistensi penjualan:** `total_penjualan` di dashboard harus sama dengan jumlah semua baris "Total penjualan" di laporan bulanan Orang 5 untuk seluruh bulan yang ada datanya. Kalau beda, laporkan, jangan mengubah scope.
4. Daftar permintaan untuk modul lain:
   - **Orang 4:** pakai `@extends('layouts.admin')` dan middleware `admin` di `routes/manage.php` (itu rencananya sendiri di tahap integrasinya), dan nama rute `admin.menus.*`, `admin.categories.*`, `admin.tables.*` agar navigasi muncul.
   - **Orang 3 dan Orang 2:** tidak ada permintaan. Halaman mereka tetap publik.
5. Keputusan tim yang masih terbuka (bagian 14) dan pertanyaan yang belum terjawab.
6. Setelah semua PR di-merge, perintah bagi semua anggota: `git checkout main`, `git pull`, `composer install`, `php artisan migrate`, lalu cek struktur dengan perintah cek kolom di 7.3 (dijalankan manusia di database masing-masing).

---

## 13. Format laporan

Untuk setiap langkah:

```
Langkah <nomor>: <judul>
Status: Selesai / Tidak perlu perbaikan / Butuh keputusan manusia / Gagal
Yang dicek: <perintah atau file>
Hasil: <output singkat>
Yang diubah: <daftar file, atau "tidak ada">
Pertanyaan untuk manusia: <kalau ada>
```

Di akhir tiap tahap tampilkan blok SIAP PUSH (6.1) beserta hasil tes tahap itu.

---

## 14. Keputusan yang perlu dikonfirmasi tim

| No | Keputusan | Usulan |
|---|---|---|
| 1 | Nama guard, alias middleware, dan nama rute admin | Seperti bagian 4 |
| 2 | Nama rute modul admin lain | Orang 4: `admin.menus.*`, `admin.categories.*`, `admin.tables.*`. Orang 5: `admin.transactions.*`, `admin.reports.*` |
| 3 | Fondasi masuk `main` lewat PR yang di-merge **sebelum** kode login | Ya, dengan "Create a merge commit" |
| 4 | Migration kosong atau tabel yang kolomnya kurang | Tidak mengedit migration yang sudah di `main`. Pakai migration baru berpenjaga (Kasus B) |
| 5 | Password akun admin awal | `password123` hanya untuk pengembangan, diganti sebelum dipakai nyata |
| 6 | Pembatasan percobaan login | 5 per menit per alamat IP |
| 7 | Fitur "ingat saya" | Tidak dibuat, karena tabel `admins` tidak punya kolom `remember_token`. Kalau tim menginginkannya, butuh migration baru yang disepakati |
| 8 | Edit koneksi di file Orang 5 dikerjakan Orang 1 | Ya, tiga edit di bagian 2.3, di branch Orang 5 |

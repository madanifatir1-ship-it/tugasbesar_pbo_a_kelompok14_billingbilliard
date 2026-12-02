# BreakShot Billiard Billing API — Tugas Besar Praktikum PBO (Kelas A)

Sistem Backend REST API murni berbasis **Laravel 12 (PHP 8.2 / 8.4)** untuk manajemen meja billiard, pencatatan sesi billing bermain, penambahan item aksesoris/sewa stik, perhitungan tarif dinamis (per jam maupun paket hemat), hingga proses checkout kasir dengan respons murni berformat **JSON**.

## Identitas Anggota Kelompok

| No | Nama Lengkap | NPM | Kelas | Pembagian Tugas Utama |
| :--- | :--- | :--- | :---: | :--- |
| 1 | **Muhammad Faathir Madani** | `4525210100` | A | Domain OOP (Inheritance & Composition), Behavioral Enums, Custom Exceptions, Unit & Feature Testing |
| 2 | **Farid Zhahir Muttaqin** | `4525210105` | A | Billing Calculators (Interface Implementations), Repository Pattern & DI, REST Controllers, Migrations/Seeder, Diagram PlantUML |

---

## Pemetaan 8 Syarat Teknis Minimum OOP

| No | Komponen Wajib | Implementasi di Proyek | Lokasi File |
| :-: | :--- | :--- | :--- |
| 1 | **Minimal 8 Class (Single Responsibility)** | Terdapat **28+ class/enum/interface** dengan tanggung jawab terpisah (Domain, Enum, Contract, Calculator, Repository, Service, Exception, Model, Request, Controller). | `app/*` |
| 2 | **Relasi OOP: Inheritance & Composition** | **Inheritance:** `AbstractTarifMeja` diwarisi oleh `TarifMejaRegular`, `TarifMejaVip`, dan `TarifMejaTournament`.<br>**Composition:** `SesiBillingEntity` mengelola siklus hidup `ItemTambahanBilling`. | `app/Domain/Tarif/*`<br>`app/Domain/Billing/*` |
| 3 | **Interface Kontrak (Min. 2 Implementasi)** | `BillingCalculatorInterface` diimplementasikan oleh `HourlyBillingCalculator` dan `PackageBillingCalculator`. Repository interfaces juga memiliki implementasi `Eloquent*` & `InMemory*`. | `app/Contracts/*`<br>`app/Calculators/*` |
| 4 | **Enum Berperilaku (Behavioral Enum)** | `TipeMejaEnum`, `StatusMejaEnum`, dan `StatusSesiEnum` dilengkapi method perilaku (`tarifPerJam()`, `minimalMenit()`, `hitungTarifDasar()`, `bisaDipakai()`, `isSelesai()`). | `app/Enums/*` |
| 5 | **Minimal 3 Custom Exception** | Tersedia **4 Custom Exception** (`MejaTidakTersediaException`, `SesiBillingSudahSelesaiException`, `PembayaranKurangException`, `DurasiBillingTidakValidException`) yang membawa data error spesifik dalam respons JSON. | `app/Exceptions/*`<br>`bootstrap/app.php` |
| 6 | **Repository Pattern + Constructor DI** | `MejaBilliardRepositoryInterface`, `SesiBillingRepositoryInterface`, dan `BillingCalculatorInterface` di-inject via `__construct` dan di-bind di `AppServiceProvider`. | `app/Repositories/*`<br>`app/Providers/AppServiceProvider.php` |
| 7 | **Minimal 8 Unit Test (All Passed)** | Terdapat **23 test methods** di `tests/Unit/` dan `tests/Feature/` yang menguji seluruh enum, inheritance, composition, interface, custom exception, DI, dan endpoint API. | `tests/Unit/*`<br>`tests/Feature/*` |
| 8 | **Dokumentasi PlantUML** | Dilengkapi Class Diagram (`<|--`, `*--`, `<|..`) dan Sequence Diagram alur transaksi billing dalam format `.puml`. | `docs/class-diagram.puml`<br>`docs/sequence-diagram.puml` |

---

## Panduan Instalasi & Menjalankan Aplikasi

Proyek ini sudah dikonfigurasi menggunakan **SQLite (Zero-Config)** sehingga siap dijalankan langsung tanpa perlu mengatur server MySQL tambahan:

1. **Clone / Extract Proyek & Masuk ke Direktori:**
   ```bash
   cd TUBES-PBO-A-Sistem-Billing-Billiard
   ```
2. **Install Dependensi Composer:**
   ```bash
   composer install
   ```
3. **Salin Environment (Opsional, file `.env` sudah tersedia):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Jalankan Migrasi & Data Dummy Mandiri:**
   ```bash
   php artisan migrate:fresh --seed
   ```
5. **Jalankan Unit & Feature Test (Memastikan 23 Test Passed):**
   ```bash
   php artisan test
   ```
6. **Jalankan Server API Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi siap diakses melalui `http://127.0.0.1:8000/api`.

---

## Daftar Endpoint REST API (Pure JSON)

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api` | Informasi metadata aplikasi & daftar endpoint |
| `GET` | `/api/meja` | Menampilkan semua meja billiard (mendukung query `?status=tersedia`) |
| `GET` | `/api/meja/{kodeMeja}` | Menampilkan detail spesifikasi & fasilitas meja tertentu |
| `POST` | `/api/meja` | Menambahkan meja billiard baru (`regular`, `vip`, atau `tournament`) |
| `PATCH` | `/api/meja/{kodeMeja}/status` | Mengubah status meja (`tersedia`, `digunakan`, `booking`, `maintenance`) |
| `GET` | `/api/sesi` | Menampilkan seluruh daftar sesi billing (mendukung query `?status=aktif`) |
| `GET` | `/api/sesi/{kodeSesi}` | Menampilkan detail tagihan sesi billing beserta item tambahan |
| `POST` | `/api/sesi/mulai` | Memulai sesi billing baru pada meja yang tersedia |
| `POST` | `/api/sesi/{kodeSesi}/item` | Menambahkan item tambahan (sewa stik, kapur, sarung tangan) ke sesi aktif |
| `POST` | `/api/sesi/{kodeSesi}/checkout` | Menghitung tagihan final, memvalidasi pembayaran, & menutup sesi billing |
| `GET` | `/api/laporan/ringkasan` | Menampilkan ringkasan okupansi meja dan total omzet pendapatan |

### Contoh Request & Response JSON

#### 1. Mulai Sesi Billing (`POST /api/sesi/mulai`)
**Request Body:**
```json
{
  "kode_meja": "VIP-01",
  "nama_pelanggan": "Muhammad Faathir Madani",
  "no_hp": "081234567890",
  "is_member": true,
  "mode_tarif": "package",
  "durasi_menit": 120
}
```

#### 2. Tambah Item Tambahan (`POST /api/sesi/{kodeSesi}/item`)
**Request Body:**
```json
{
  "nama_item": "Sewa Stik Carbon Cue Cuppa",
  "kategori": "stik_sewa",
  "harga_satuan": 25000,
  "jumlah": 1
}
```

#### 3. Checkout & Pembayaran (`POST /api/sesi/{kodeSesi}/checkout`)
**Request Body:**
```json
{
  "jumlah_bayar": 250000
}
```

---

## Panduan Pembagian Commit Git (Untuk Kedua Anggota)

Agar riwayat kontribusi kedua anggota terekam di satu repository GitHub (`TUBES-PBO-A-Sistem-Billing-Billiard`):

1. **Anggota 1 (Muhammad Faathir Madani):**
   ```bash
   git init
   git branch -M main
   git remote add origin https://github.com/madanifatir1-ship-it/TUBES-PBO-A-Sistem-Billing-Billiard.git
   git add app/Enums app/Domain app/Exceptions tests composer.json artisan bootstrap config database routes .env.example .gitignore phpunit.xml
   git commit -m "Feat(core): implementasi domain OOP, behavioral enums, custom exceptions, dan unit tests"
   git push -u origin main
   ```
2. **Anggota 2 (Farid Zhahir Muttaqin) — setelah `git clone`:**
   ```bash
   git add app/Contracts app/Calculators app/Repositories app/Services app/Http app/Models app/Providers docs README.md
   git commit -m "Feat(api): implementasi calculator interface, repository DI, REST controllers, dan diagram PlantUML"
   git push origin main
   ```

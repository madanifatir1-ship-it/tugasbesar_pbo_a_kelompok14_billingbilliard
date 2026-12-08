# BreakShot Billiard Billing API

> **BreakShot Billiard Billing API** adalah REST API yang dibangun dengan framework Laravel 12 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola status operasional meja billiard (Regular, VIP, Tournament), pencatatan transaksi sesi bermain *open-bill* beserta item tambahan, serta kalkulasi otomatis tarif sewa, diskon member/paket, pajak hiburan, dan ringkasan pendapatan. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem backend RESTful API untuk manajemen operasional dan penagihan (*billing*) arena billiard (`BreakShot Billiard`) yang mengelola tiga entitas utama: master data meja billiard (`meja_billiards`), transaksi sesi bermain pelanggan (`sesi_billings`), dan rincian item tambahan selama sesi berlangsung (`item_tambahans`).

**Untuk siapa:** Kasir meja billiard, administrator operasional arena billiard, serta aplikasi *frontend* web/mobile yang membutuhkan layanan backend transaksi *billing* terintegrasi.

**Fitur utama:**

- Manajemen daftar meja billiard beserta filter status (`tersedia`, `digunakan`, `booking`, `maintenance`), penambahan meja baru, dan pembaruan status meja secara *real-time*.
- Pembukaan sesi bermain baru (*open-bill*) dengan validasi otomatis ketersediaan meja, minimal durasi bermain per tipe meja, serta pilihan mode perhitungan tarif (`hourly` maupun `package`).
- Penambahan item pesanan tambahan (sewa stik, aksesoris, makanan/minuman) ke dalam sesi aktif dengan penghitungan ulang estimasi total tagihan secara otomatis.
- Proses *checkout* sesi bermain dengan kalkulasi polimorfik biaya sewa meja, biaya fasilitas ruangan/perawatan kain, diskon member, diskon paket durasi, pajak hiburan 10%, serta validasi pembayaran dan kembalian.
- Laporan ringkasan okupansi seluruh meja dan rekapitulasi pendapatan bersih operasional.

**Aturan bisnis yang dijaga:**

1. Meja billiard yang sedang berstatus `digunakan`, `booking`, atau `maintenance` tidak dapat dipakai untuk memulai sesi baru (melempar `MejaTidakTersediaException` dengan HTTP `409`).
2. Durasi bermain yang diminta tidak boleh kurang dari syarat minimal masing-masing tipe meja, yaitu minimal 60 menit untuk meja `regular` dan `vip`, serta minimal 120 menit untuk meja `tournament` (melempar `DurasiBillingTidakValidException` dengan HTTP `422`).
3. Sesi billing yang sudah berstatus `selesai` atau `dibatalkan` tidak dapat ditambahkan item pesanan baru maupun di-*checkout* ulang (melempar `SesiBillingSudahSelesaiException` dengan HTTP `422`).
4. Nominal uang pembayaran saat *checkout* tidak boleh lebih kecil dari `grand_total` tagihan akhir (melempar `PembayaranKurangException` dengan HTTP `422`).

### Pemenuhan Syarat Teknis

| No | Syarat                                       | Wujud di project                                                                                                                                                                                                                                   |
| -- | -------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1  | Minimal 8 class, satu tanggung jawab         | Terdiri dari 30+ class terpisah per layer: `App\Http\Controllers\Api` (`MejaBilliardController`, `SesiBillingController`, `LaporanBillingController`), `App\Services` (`MejaBilliardService`, `BillingService`), `App\Repositories`, `App\Domain`, `App\Calculators`, `App\Http\Requests`, dan `App\Models`. |
| 2  | Inheritance dan composition                  | **Inheritance:** `AbstractTarifMeja` diwarisi oleh `TarifMejaRegular`, `TarifMejaVip`, dan `TarifMejaTournament` di `app/Domain/Tarif/`. **Composition:** `SesiBillingEntity` memiliki dan mengelola siklus hidup objek `ItemTambahanBilling` di `app/Domain/Billing/`. |
| 3  | Interface dengan minimal 2 implementasi      | `App\Contracts\BillingCalculatorInterface` diimplementasikan oleh `HourlyBillingCalculator` dan `PackageBillingCalculator` di `app/Calculators/` (serta kontrak repository dengan implementasi Eloquent dan InMemory). |
| 4  | Enum dengan behavior                         | `TipeMejaEnum` (`tarifPerJam()`, `minimalMenit()`, `fasilitas()`, `hitungTarifDasar()`, `buatStrategiTarif()`), `StatusMejaEnum` (`bisaDipakai()`, `deskripsi()`), dan `StatusSesiEnum` (`isSelesai()`, `bisaDitambahItem()`) di `app/Enums/`. |
| 5  | Minimal 3 custom exception yang membawa data | Base `BilliardDomainException` dengan 4 subclass di `app/Exceptions/`: `MejaTidakTersediaException` (kode meja, status, estimasi tersedia), `DurasiBillingTidakValidException` (durasi diminta, minimal durasi, tipe meja), `SesiBillingSudahSelesaiException` (kode sesi, status, waktu selesai), dan `PembayaranKurangException` (kode sesi, total tagihan, jumlah bayar, kekurangan). |
| 6  | Repository pattern dan DI lewat constructor  | Kontrak `MejaBilliardRepositoryInterface` dan `SesiBillingRepositoryInterface` di-bind ke `EloquentMejaRepository` dan `EloquentSesiBillingRepository` pada `app/Providers/AppServiceProvider.php`, serta di-inject melalui `__construct()` pada `BillingService` dan `MejaBilliardService` (mendukung `InMemoryMejaRepository` dan `InMemorySesiBillingRepository` untuk unit testing). |
| 7  | Minimal 8 unit test lulus                    | Terdapat 15 skenario pengujian otomatis (`php artisan test`) pada `tests/Unit/` (`BehavioralEnumTest`, `BillingCalculatorInterfaceTest`, `BillingServiceRepositoryDITest`, `CustomExceptionTest`, `SesiBillingCompositionTest`, `TarifInheritanceTest`) dan `tests/Feature/` (`BillingApiEndpointTest`). |
| 8  | Class diagram (PlantUML) dan ERD             | `docs/diagram/class-diagram.png` (dan sumber `docs/class-diagram.puml`) serta `docs/diagram/erd.png`.                                                                                                                                           |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya) atau **SQLite**
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone [https://github.com/madanifatir1-ship-it/tugasbesar_pbo_a_kelompok14_billingbilliard.git](https://github.com/madanifatir1-ship-it/tugasbesar_pbo_a_kelompok14_billingbilliard.git)
cd tugasbesar_pbo_a_kelompok14_billingbilliard
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=breakshot_billing_billiard
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy (6 meja billiard, 1 riwayat sesi selesai, dan 1 sesi aktif):

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file `docs/collection/BreakShot_Billiard_Billing_API.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan.

---

## Alur Penggunaan

1. Melihat daftar dan ketersediaan seluruh meja billiard melalui `GET /api/meja` (atau menambah meja baru lewat `POST /api/meja` dan mengubah status meja lewat `PATCH /api/meja/{kodeMeja}/status`).
2. Membuka sesi bermain billiard baru pada meja berstatus `tersedia` melalui `POST /api/sesi/mulai` (status meja otomatis berubah menjadi `digunakan`).
3. Menambahkan pesanan sewa stik, aksesoris, atau makanan/minuman ke sesi yang masih `aktif` melalui `POST /api/sesi/{kodeSesi}/item` (estimasi pajak dan `grand_total` diperbarui otomatis).
4. Memantau detail sesi beserta rincian biaya berjalan melalui `GET /api/sesi/{kodeSesi}`.
5. Menyelesaikan transaksi dan pembayaran pelanggan melalui `POST /api/sesi/{kodeSesi}/checkout` (sistem menghitung final bill, kembalian, menutup sesi menjadi `selesai`, dan mengembalikan status meja menjadi `tersedia`).
6. Melihat rekap okupansi meja dan total pendapatan operasional melalui `GET /api/laporan/ringkasan`.

---

## Endpoint

Semua request memakai header `Accept: application/json`.

| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://localhost:8000/api/meja` | Menampilkan daftar seluruh meja billiard (mendukung filter `?status=tersedia`) | **200** `{"status":true,"message":"Daftar meja billiard berhasil diambil.","total":6,"data":[{"id":1,"kode_meja":"REG-01","nama_meja":"Meja Regular 01 (Lantai 1)","tipe_meja":"regular","tarif_per_jam":45000,"minimal_durasi_menit":60,"fasilitas":["Meja 9-Feet Standar","2 Stik House Cue","1 Set Bola Aramith Standard","Kapur Master Chalk"],"status":"tersedia","bisa_dipakai":true,"deskripsi_status":"Meja kosong dan siap digunakan untuk sesi baru.","catatan":"Dekat area kasir utama"}]}` |
| GET | `http://localhost:8000/api/meja/VIP-01` | Menampilkan detail satu meja billiard berdasarkan `kode_meja` | **200** `{"status":true,"message":"Detail meja billiard 'VIP-01' ditemukan.","data":{"id":5,"kode_meja":"VIP-01","nama_meja":"VIP Private Room 01","tipe_meja":"vip","tarif_per_jam":85000,"minimal_durasi_menit":60,"fasilitas":["Ruangan Privat Ber-AC","Meja 9-Feet Kain Simonis 860","4 Stik Maple Premium","1 Set Bola Aramith Pro-Cup","Free 2 Pitcher Es Teh"],"status":"tersedia","bisa_dipakai":true,"deskripsi_status":"Meja kosong dan siap digunakan untuk sesi baru.","catatan":"Dilengkapi sofa lounge & smart TV"}}` |
| POST | `http://localhost:8000/api/meja` | Menambahkan meja billiard baru. Body: `{"kode_meja":"VIP-02","nama_meja":"VIP Private Room 02","tipe_meja":"vip","catatan":"Meja baru lantai 2"}` | **201** `{"status":true,"message":"Meja billiard baru berhasil ditambahkan.","data":{"id":7,"kode_meja":"VIP-02","nama_meja":"VIP Private Room 02","tipe_meja":"vip","tarif_per_jam":85000,"minimal_durasi_menit":60,"fasilitas":["Ruangan Privat Ber-AC","Meja 9-Feet Kain Simonis 860","4 Stik Maple Premium","1 Set Bola Aramith Pro-Cup","Free 2 Pitcher Es Teh"],"status":"tersedia","bisa_dipakai":true,"deskripsi_status":"Meja kosong dan siap digunakan untuk sesi baru.","catatan":"Meja baru lantai 2"}}` |
| PATCH | `http://localhost:8000/api/meja/REG-04/status` | Memperbarui status operasional meja billiard. Body: `{"status":"tersedia"}` | **200** `{"status":true,"message":"Status meja 'REG-04' berhasil diperbarui.","data":{"id":4,"kode_meja":"REG-04","nama_meja":"Meja Regular 04 (Lantai 1)","tipe_meja":"regular","tarif_per_jam":45000,"minimal_durasi_menit":60,"fasilitas":["Meja 9-Feet Standar","2 Stik House Cue","1 Set Bola Aramith Standard","Kapur Master Chalk"],"status":"tersedia","bisa_dipakai":true,"deskripsi_status":"Meja kosong dan siap digunakan untuk sesi baru.","catatan":"Perbaikan karet cushion sudut kanan"}}` |
| GET | `http://localhost:8000/api/sesi` | Menampilkan daftar seluruh sesi billing (mendukung filter `?status=aktif`) | **200** `{"status":true,"message":"Daftar sesi billing berhasil diambil.","total":2,"data":[{"id":2,"kode_sesi":"SESI-20261202-0002","meja":{"kode_meja":"REG-02","nama_meja":"Meja Regular 02 (Lantai 1)","tipe_meja":"regular","tarif_per_jam":45000},"nama_pelanggan":"Farid Zhahir","no_hp":"085711223344","is_member":true,"mode_tarif":"hourly","durasi_menit":120,"waktu_mulai":"2026-12-08 06:40:00","waktu_selesai":null,"status":"aktif","item_tambahan":[{"nama_item":"Kamui Chalk Blue","kategori":"aksesoris","harga_satuan":15000,"jumlah":1,"subtotal":15000}],"ringkasan_biaya":{"total_sewa_meja":81000,"total_item_tambahan":15000,"diskon_total":9000,"pajak_hiburan":9600,"grand_total":105600,"jumlah_bayar":0,"kembalian":0}}]}` |
| GET | `http://localhost:8000/api/sesi/SESI-20261202-0002` | Menampilkan detail satu sesi billing berdasarkan `kode_sesi` | **200** `{"status":true,"message":"Detail sesi billing 'SESI-20261202-0002' berhasil diambil.","data":{"id":2,"kode_sesi":"SESI-20261202-0002","meja":{"kode_meja":"REG-02","nama_meja":"Meja Regular 02 (Lantai 1)","tipe_meja":"regular","tarif_per_jam":45000},"nama_pelanggan":"Farid Zhahir","no_hp":"085711223344","is_member":true,"mode_tarif":"hourly","durasi_menit":120,"waktu_mulai":"2026-12-08 06:40:00","waktu_selesai":null,"status":"aktif","item_tambahan":[{"nama_item":"Kamui Chalk Blue","kategori":"aksesoris","harga_satuan":15000,"jumlah":1,"subtotal":15000}],"ringkasan_biaya":{"total_sewa_meja":81000,"total_item_tambahan":15000,"diskon_total":9000,"pajak_hiburan":9600,"grand_total":105600,"jumlah_bayar":0,"kembalian":0}}}` |
| POST | `http://localhost:8000/api/sesi/mulai` | Memulai sesi billing baru pada meja tersedia. Body: `{"kode_meja":"VIP-01","nama_pelanggan":"Muhammad Faathir Madani","no_hp":"081234567890","is_member":true,"mode_tarif":"hourly","durasi_menit":60}` | **201** `{"status":true,"message":"Sesi billing billiard berhasil dimulai.","data":{"id":3,"kode_sesi":"SESI-20261208-A1B2","meja":{"kode_meja":"VIP-01","nama_meja":"VIP Private Room 01","tipe_meja":"vip","tarif_per_jam":85000},"nama_pelanggan":"Muhammad Faathir Madani","no_hp":"081234567890","is_member":true,"mode_tarif":"hourly","durasi_menit":60,"waktu_mulai":"2026-12-08 07:15:00","waktu_selesai":null,"status":"aktif","item_tambahan":[],"ringkasan_biaya":{"total_sewa_meja":85000,"total_item_tambahan":0,"diskon_total":15000,"pajak_hiburan":8500,"grand_total":93500,"jumlah_bayar":0,"kembalian":0}}}` |
| POST | `http://localhost:8000/api/sesi/SESI-20261208-A1B2/item` | Menambahkan item pesanan ke sesi aktif. Body: `{"nama_item":"Sewa Stik Carbon Cue","kategori":"stik_sewa","harga_satuan":25000,"jumlah":1}` | **201** `{"status":true,"message":"Item tambahan berhasil ditambahkan ke sesi billing.","data":{"id":3,"kode_sesi":"SESI-20261208-A1B2","meja":{"kode_meja":"VIP-01","nama_meja":"VIP Private Room 01","tipe_meja":"vip","tarif_per_jam":85000},"nama_pelanggan":"Muhammad Faathir Madani","no_hp":"081234567890","is_member":true,"mode_tarif":"hourly","durasi_menit":60,"waktu_mulai":"2026-12-08 07:15:00","waktu_selesai":null,"status":"aktif","item_tambahan":[{"nama_item":"Sewa Stik Carbon Cue","kategori":"stik_sewa","harga_satuan":25000,"jumlah":1,"subtotal":25000}],"ringkasan_biaya":{"total_sewa_meja":85000,"total_item_tambahan":25000,"diskon_total":15000,"pajak_hiburan":11000,"grand_total":121000,"jumlah_bayar":0,"kembalian":0}}}` |
| POST | `http://localhost:8000/api/sesi/SESI-20261208-A1B2/checkout` | Menyelesaikan sesi, menghitung final bill & kembalian, serta mengosongkan meja. Body: `{"jumlah_bayar":150000,"mode_tarif":"hourly"}` | **200** `{"status":true,"message":"Checkout dan pembayaran sesi 'SESI-20261208-A1B2' berhasil diselesaikan.","data":{"sesi":{"id":3,"kode_sesi":"SESI-20261208-A1B2","meja":{"kode_meja":"VIP-01","nama_meja":"VIP Private Room 01","tipe_meja":"vip","tarif_per_jam":85000},"nama_pelanggan":"Muhammad Faathir Madani","no_hp":"081234567890","is_member":true,"mode_tarif":"hourly","durasi_menit":60,"waktu_mulai":"2026-12-08 07:15:00","waktu_selesai":"2026-12-08 07:20:00","status":"selesai","item_tambahan":[{"nama_item":"Sewa Stik Carbon Cue","kategori":"stik_sewa","harga_satuan":25000,"jumlah":1,"subtotal":25000}],"ringkasan_biaya":{"total_sewa_meja":85000,"total_item_tambahan":25000,"diskon_total":15000,"pajak_hiburan":11000,"grand_total":121000,"jumlah_bayar":150000,"kembalian":29000}},"rincian_perhitungan":{"metode_perhitungan":"Hourly Billing Calculator (Per Jam Reguler + Pajak 10%)","paket_tarif":"Tarif Meja VIP Private Room (Diskon Member 15%)","tipe_meja":"vip","durasi_menit":60,"is_member":true,"tarif_dasar":85000,"biaya_tambahan_meja":15000,"diskon_member":15000,"diskon_paket":0,"total_sewa_meja":85000,"total_item_tambahan":25000,"subtotal":110000,"pajak_hiburan":11000,"grand_total":121000},"pembayaran":{"grand_total":121000,"jumlah_bayar":150000,"kembalian":29000}}}` |
| GET | `http://localhost:8000/api/laporan/ringkasan` | Menampilkan ringkasan statistik okupansi meja dan total pendapatan billing | **200** `{"status":true,"message":"Ringkasan laporan operasional & pendapatan billing billiard.","data":{"statistik_meja":{"total_meja":6,"tersedia":4,"digunakan":1,"booking":0,"maintenance":1},"statistik_billing":{"total_sesi_aktif":1,"total_sesi_selesai":1,"total_pendapatan_sewa_meja":153000,"total_pendapatan_item_tambahan":35000,"total_pajak_terkumpul":18800,"total_omzet_bersih":206800}}}` |

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
| ------- | -------------- | ----- |
| Meja sedang digunakan (`MejaTidakTersediaException`) | POST `http://localhost:8000/api/sesi/mulai` | **409** `{"status":false,"error_type":"MEJA_TIDAK_TERSEDIA","message":"Meja billiard 'REG-02' tidak dapat digunakan karena berstatus 'digunakan'.","details":{"kode_meja":"REG-02","status_saat_ini":"digunakan","estimasi_tersedia_berikutnya":"2026-12-08 08:40:00"}}` |
| Durasi bermain kurang dari syarat minimal tipe meja (`DurasiBillingTidakValidException`) | POST `http://localhost:8000/api/sesi/mulai` | **422** `{"status":false,"error_type":"DURASI_BILLING_TIDAK_VALID","message":"Durasi bermain 60 menit tidak memenuhi syarat minimal 120 menit untuk meja tipe 'tournament'.","details":{"durasi_diminta_menit":60,"minimal_durasi_menit":120,"tipe_meja":"tournament"}}` |
| Menambah item atau checkout pada sesi yang sudah ditutup (`SesiBillingSudahSelesaiException`) | POST `http://localhost:8000/api/sesi/SESI-20261201-0001/item` | **422** `{"status":false,"error_type":"SESI_BILLING_SUDAH_SELESAI","message":"Sesi billing 'SESI-20261201-0001' sudah ditutup dengan status 'selesai' dan tidak dapat dimodifikasi.","details":{"kode_sesi":"SESI-20261201-0001","status_sesi":"selesai","waktu_selesai":"2026-12-08 05:15:00"}}` |
| Nominal uang pembayaran kurang dari grand total (`PembayaranKurangException`) | POST `http://localhost:8000/api/sesi/SESI-20261202-0002/checkout` | **422** `{"status":false,"error_type":"PEMBAYARAN_KURANG","message":"Nominal pembayaran untuk sesi 'SESI-20261202-0002' kurang sebesar Rp 55.600.","details":{"kode_sesi":"SESI-20261202-0002","total_tagihan":105600,"jumlah_bayar":50000,"kekurangan":55600}}` |
| Kode meja atau kode sesi tidak ditemukan (`ModelNotFoundException`) | GET `http://localhost:8000/api/meja/VIP-99` | **404** `{"message":"No query results for model [App\\Models\\MejaBilliard] VIP-99"}` |

---

## ERD

![image/ERD PBO .png](<image/ERD PBO .png>)

---

## Class Diagram

![!\[Class Diagram\] (image/class diagram.jpeg)](<image/class diagram.jpeg>)

---

## Tim Pengembang

| Nama | NPM | Kontribusi |
| ---- | --- | ---------- |
| Muhammad Faathir Madani | 4525210100 | Merancang domain entities (`AbstractTarifMeja`, `TarifMejaRegular`, `TarifMejaVip`, `TarifMejaTournament`, serta komposisi `SesiBillingEntity` dan `ItemTambahanBilling`), behavioral enums (`TipeMejaEnum`, `StatusMejaEnum`, `StatusSesiEnum`), custom exceptions (`BilliardDomainException` beserta 4 turunannya), serta unit & feature testing (`php artisan test`). |
| Farid Zhahir Muttaqin | 4525210105 | Mengimplementasikan kontrak interface (`BillingCalculatorInterface`, `HourlyBillingCalculator`, `PackageBillingCalculator`), repository pattern (`Eloquent` & `InMemory`) beserta constructor dependency injection di `AppServiceProvider`, REST API controllers & FormRequest validation, serta database migrations, seeders, ERD, dan Class Diagram. |
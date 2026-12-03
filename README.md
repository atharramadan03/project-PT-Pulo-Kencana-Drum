# Sistem Manajemen Gudang Drum — PT Pulo Kencana Drum Industri

Aplikasi web berbasis **Laravel 12** dan **Livewire 3** untuk pengelolaan penerimaan drum, pencatatan retur, pemantauan empat tahap proses rekondisi drum (*penyortiran, peniupan/denting, pencucian, pengecatan*), serta rekapitulasi dan ekspor laporan operasional pada **PT Pulo Kencana Drum Industri**.

Proyek ini dikembangkan untuk mata kuliah **Manajemen Proyek Perangkat Lunak**, Program Studi Informatika (S1), Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika (2026).

## Tim Pengusul

| NIM | Nama | Peran |
| :--- | :--- | :--- |
| `15240420` | Muhammad Ichsan Fadillah | Project Manager & Business Analyst |
| `15240414` | Muhammad Athar Ramadhan | System Designer & Developer |
| `15240018` | Adhitya Esha Faruq Ramadhan | Quality Assurance & Dokumentasi |

## Fitur Utama

Aplikasi menyediakan pemisahan hak akses berbasis peran untuk dua jenis pengguna:

### 1. Owner
- **Dashboard Pemantauan** — Ringkasan KPI gudang, grafik tren penerimaan & proses 8 hari terakhir, distribusi 4 tahap rekondisi, serta aktivitas terbaru.
- **Manajemen Master Data** — Pengelolaan data jenis drum (beserta kapasitas dan tarif jasa), data pemasok, serta akun pengguna.
- **Monitoring Operasional (Baca Saja)** — Pemantauan transaksi barang masuk, rincian retur, dan progres rekondisi tanpa hak ubah data operasional.
- **Rekap Laporan & Ekspor** — Penyaringan laporan berdasarkan rentang tanggal serta ekspor dokumen **PDF** dan **Excel (`.xlsx`)**.

### 2. Admin Gudang
- **Dashboard Operasional** — Ringkasan harian aktivitas gudang dan pintasan pencatatan transaksi.
- **Transaksi Barang Masuk & Retur** — Pencatatan penerimaan drum multi-item beserta jumlah retur dan perhitungan total otomatis.
- **Proses Rekondisi Drum** — Pencatatan 4 tahap rekondisi (*penyortiran, peniupan, pencucian, pengecatan*), jumlah rusak proses, catatan lapangan, serta pembaruan status pengerjaan.
- **Referensi Master (Baca Saja)** — Akses baca terhadap daftar jenis drum dan pemasok yang ditetapkan Owner.
- **Rekap Laporan & Ekspor** — Penyaringan laporan per periode serta ekspor **PDF** dan **Excel (`.xlsx`)**.

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM
- **Frontend:** Livewire 3, Livewire Volt, Blade Template, Tailwind CSS v4, Vite 6, GSAP 3
- **Basis Data:** MySQL / MariaDB
- **Ekspor Dokumen:** DomPDF (`.pdf`) & generator spreadsheet `.xlsx` multi-sheet
- **Pengujian & Standar Kode:** PHPUnit 11.5 & Laravel Pint

## Cara Menjalankan Proyek (Lokal)

1. **Kloning repositori & pasang dependensi:**
   ```bash
   git clone https://github.com/atharramadan03/project-PT-Pulo-Kencana-Drum.git
   cd project-PT-Pulo-Kencana-Drum
   composer install
   npm install
   ```

2. **Konfigurasi lingkungan (`.env`):**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi koneksi basis data (`DB_*`) pada file `.env` dengan lingkungan lokal Anda.

3. **Migrasi basis data, build aset, dan jalankan server lokal:**
   ```bash
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```
   Atau jalankan `npm run dev` di terminal terpisah selama proses pengembangan.

> **Catatan Keamanan:** Pastikan untuk mengubah seluruh kredensial akun bawaan hasil *seeder* sebelum aplikasi digunakan di lingkungan produksi.

## Pengujian & Validasi

Pengujian otomatis menggunakan basis data terisolasi (`sqlite :memory:` sesuai `phpunit.xml`):

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

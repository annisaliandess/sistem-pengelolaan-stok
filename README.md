# Sistem Informasi Inventori & Operasional — Toko Bangunan Pacific Jaya

Aplikasi web internal untuk pengelolaan stok material bangunan, pengadaan supplier, penerimaan surat jalan gudang, sinkronisasi penjualan kasir, serta koreksi stok di **Toko Bangunan & Alat Listrik Pacific Jaya** (Aceh Utara).

Aplikasi ini dibangun menggunakan **Laravel** dan **MariaDB (InnoDB)** dengan logika integritas persediaan yang ditegakkan langsung di level basis data melalui constraint, trigger, dan view laporan.

---

## Ringkasan Fitur Utama

- **Otentikasi & Kontrol Akses (RBAC):** Login per akun pegawai menggunakan hash **Argon2id**, pemblokiran akun nonaktif (`status_aktif = 0`), dan pembatasan hak akses untuk 4 peran (`owner`, `admin`, `gudang`, `kasir`).
- **Master Material & Supplier:** Pengelolaan katalog dengan `kode_barang` unik sebagai Primary Key, satuan baku (`sak`, `btg`, `dus`, `rol`, `klg`, `pcs`, `lbr`, `kg`, `meter`), batas minimum stok (*reorder point*), serta dukungan multi-nomor telepon per supplier.
- **Manajemen Harga & HPP:** Kalkulasi HPP seragam (`harga_beli_supplier + biaya_angkut`), pembaruan tanggal harga otomatis via trigger, serta penyembunyian data modal/margin di backend untuk peran `gudang` dan `kasir`.
- **Purchase Order (PO) & Persetujuan Owner:** Perhitungan `subtotal` dan `total_po` otomatis di database. PO di atas **Rp20.000.000** otomatis berstatus `Menunggu Persetujuan` dan hanya dapat disetujui atau ditolak oleh **Owner**.
- **Penerimaan Barang & Pengantaran Kurir:** Pencatatan surat jalan wajib merujuk PO valid (`Dipesan` / `Disetujui`), menambah stok otomatis melalui trigger, dan memantau jadwal pengantaran kurir.
- **Kasir, Impor CSV Harian & Batas Cadangan Admin:** Pencatatan nota penjualan (termasuk validasi stok dan alamat kurir), impor/template CSV untuk sinkronisasi harian dari mesin kasir toko, cetak struk multi-item, serta batas nominal cadangan Admin maksimal **Rp20.000.000** (`BR-06`).
- **Koreksi Stok & Jurnal Mutasi:** Penyesuaian selisih fisik rak dengan alasan wajib non-spasi dan sinkronisasi stok langsung melalui trigger database, dilengkapi kalender mutasi, grafik **Chart.js**, pencatatan audit (`storage/logs/pacific_audit.log`), dan notifikasi aktivitas untuk Owner.

---

## Arsitektur Basis Data (`db_pacific_jaya`)

Seluruh aturan inti inventori dijalankan di MariaDB/InnoDB dengan rincian objek berikut:

- **12 Tabel:** `pengguna`, `supplier`, `telepon_supplier`, `barang`, `po`, `detail_po`, `penerimaan`, `detail_penerimaan`, `nota`, `detail_nota`, `koreksi`, `detail_koreksi`.
- **13 CHECK Constraint & 7 Secondary Index:** Menjaga nilai stok/harga/kuantitas tidak negatif, kewajiban `alamat_kirim` untuk pengantaran kurir, keunikan kode/nomor dokumen, serta indeks pencarian cepat (`idx_barang_nama`).
- **8 Trigger:** Menangani pembaruan `tanggal_update_harga`, kalkulasi subtotal & status awal PO, penambahan stok saat penerimaan, validasi & pemotongan stok saat penjualan, serta sinkronisasi stok fisik pada koreksi.
- **5 View Laporan:**
  - `v_peringatan_stok_minimum`
  - `v_po_butuh_persetujuan`
  - `v_daftar_pengantaran_kurir`
  - `v_laporan_mutasi_stok`
  - `v_analisis_fast_slow_moving`

---

## Pembagian Peran Pengguna

| Peran | Akses Utama | Batasan |
|---|---|---|
| **Owner** | Seluruh modul, persetujuan/penolakan PO `> Rp20.000.000`, manajemen akun pegawai, dan panel notifikasi aktivitas | Akun Owner aktif terakhir dilindungi dari penghapusan/penonaktifan |
| **Admin** | Master data, harga & HPP, pembuatan PO, serta input cadangan penerimaan, nota, dan koreksi | Tidak dapat ACC PO besar/kelola akun; input cadangan dibatasi `<= Rp20.000.000` |
| **Gudang** | Katalog stok, jadwal pengantaran kurir, penerimaan surat jalan, dan koreksi stok | Tidak dapat melihat `harga_modal`, margin, maupun modul PO |
| **Kasir** | Katalog harga jual, transaksi nota penjualan, template & impor CSV harian, serta cetak struk | Tidak dapat melihat `harga_modal`, margin, maupun modul PO |

---

## Menjalankan Proyek di Lingkungan Lokal

### Prasyarat
- PHP `>= 8.3` (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `sodium`)
- Composer
- MariaDB / MySQL (mis. melalui XAMPP)

### Langkah Instalasi

1. Salin berkas konfigurasi lingkungan dan sesuaikan koneksi basis data `db_pacific_jaya` di `.env`:
   ```powershell
   copy .env.example .env
   composer install
   php artisan key:generate
   ```

2. Impor skema basis data lengkap beserta trigger dan view dari `backup_db_pacific_jaya.sql` ke MariaDB (`db_pacific_jaya`).

3. Jalankan server pengembangan lokal:
   ```powershell
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000/welcome`.

---

## Deploy ke Railway

Proyek ini sudah dilengkapi `Dockerfile`, `docker/entrypoint.sh`, dan `database/pacific_jaya_railway.sql` (tanpa `DEFINER` maupun `CREATE DATABASE` agar langsung kompatibel dengan basis data terkelola).

1. Buat project baru di Railway lalu tambahkan layanan **MariaDB** (disarankan) atau MySQL, dan hubungkan dengan repositori GitHub proyek ini.
2. Pada service Laravel, atur **Variables** berikut (hubungkan `DB_*` ke variabel service MariaDB Railway):
   ```env
   APP_NAME="Pacific Jaya"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...   # hasil php artisan key:generate --show
   APP_URL=https://<domain-railway-anda>

   DB_CONNECTION=mysql
   DB_HOST=${{MariaDB.MYSQLHOST}}
   DB_PORT=${{MariaDB.MYSQLPORT}}
   DB_DATABASE=${{MariaDB.MYSQLDATABASE}}
   DB_USERNAME=${{MariaDB.MYSQLUSER}}
   DB_PASSWORD=${{MariaDB.MYSQLPASSWORD}}

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
3. Saat kontainer pertama kali menyala dan mendeteksi tabel `barang` belum ada, `docker/entrypoint.sh` akan otomatis mengimpor `database/pacific_jaya_railway.sql` (12 tabel, 13 CHECK constraint, 7 index, 8 trigger, 5 view).

---

## Backup & Uji Restore Basis Data

Proyek ini menyediakan skrip PowerShell di folder [`scripts/`](scripts/) untuk pencadangan harian (`mysqldump --triggers --routines`) dan pengujian pemulihan ke basis data uji terpisah:

- **Backup harian:** `scripts/backup_harian.ps1`
- **Uji restore terisolasi:** `scripts/restore_uji.ps1`
- **Panduan prosedur:** [SOP_BACKUP_RESTORE.md](scripts/SOP_BACKUP_RESTORE.md)

---

## Struktur Direktori Utama

```text
pacific-jaya/
├── app/Http/Controllers/PacificJayaController.php   # Logika aplikasi, validasi, & otorisasi peran
├── public/images/                                   # Logo toko & foto produk
├── resources/views/pacific_jaya.blade.php           # Antarmuka web (landing, login, dashboard)
├── routes/web.php                                   # Definisi rute web aplikasi
├── scripts/                                         # Skrip backup, uji restore, dan SOP
└── storage/logs/                                    # Audit log & status baca notifikasi
```

---

## Tim Pengembang

Proyek Mata Kuliah **Administrasi Basis Data — Kelas A3 (Kelompok 13)**:
- Annisa Liandes
- Gamaliel Toto Sinulingga
- Lidya Wulan Cahya

# SOP Backup Harian & Uji Restore — Pacific Jaya

Dokumen ini mengatur prosedur pencadangan teknis harian basis data `db_pacific_jaya` sesuai standar operasional (`NFR-03`–`NFR-07`).

## 1. Prinsip Dasar
- **Konsistensi Transaksi & Objek:** Seluruh proses backup wajib menyertakan `--single-transaction`, `--triggers`, `--routines`, dan `--events`.
- **Retensi File Teknis:** File `.sql` hasil backup harian disimpan selama **30 hari** di `D:\Projects\pacific_jaya\backups\`. File yang lebih lama dari 30 hari dibersihkan otomatis oleh skrip.
- **Keabadian Data Historis (`NFR-06`):** Data transaksi historis di basis data (`po`, `penerimaan`, `nota`, `koreksi`) tidak pernah dihapus permanen oleh aplikasi.

## 2. Cara Menjalankan Backup Manual
Buka PowerShell di folder proyek, lalu jalankan:
```powershell
powershell -ExecutionPolicy Bypass -File "D:\Projects\pacific_jaya\pacific-jaya\scripts\backup_harian.ps1"
```

## 3. Penjadwalan Otomatis (Windows Task Scheduler)
1. Buka **Task Scheduler** -> **Create Basic Task** (mis. nama: `PacificJaya_Daily_Backup`).
2. Trigger: **Daily** pukul `21:00` WIB (setelah tutup kasir dan sinkronisasi sore).
3. Action: **Start a program**
   - Program/script: `powershell.exe`
   - Arguments: `-NoProfile -ExecutionPolicy Bypass -File "D:\Projects\pacific_jaya\pacific-jaya\scripts\backup_harian.ps1"`

## 4. Prosedur Uji Restore Berkala (Mingguan / Bulanan)
Pastikan hasil backup benar-benar dapat dipulihkan tanpa mengganggu database produksi `db_pacific_jaya`:
```powershell
powershell -ExecutionPolicy Bypass -File "D:\Projects\pacific_jaya\pacific-jaya\scripts\restore_uji.ps1"
```
Skrip akan me-restore backup terbaru ke database uji sementara `db_pacific_jaya_test_restore`, memverifikasi keberadaan **12 tabel, 5 view, dan 8 trigger**, lalu menghapus database uji sementara kembali.

# Panduan Deploy ke EthioDeploy

Konfigurasi yang sudah berhasil tetap dipakai: Root Directory `uk3`, Build Auto (Nixpacks), MySQL, `SESSION_DRIVER=file`, `APP_KEY` di Runtime Environment.
`config/database.php` (dukungan `DATABASE_URL`) tidak diubah.

## 1. Environment variable (Runtime Environment)
| Variabel | Nilai | Catatan |
|---|---|---|
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | jangan `true` di production |
| `APP_KEY` | (yang sudah ada) | jangan diganti |
| `APP_URL` | URL EthioDeploy | |
| `DATABASE_URL` | URL MySQL dari EthioDeploy | dibaca `config/database.php` |
| `DB_CONNECTION` | `mysql` | |
| `SESSION_DRIVER` | `file` | seperti sebelumnya |
| `FILESYSTEM_DISK` | `local` | berkas dokumen disimpan privat |
| `CACHE_STORE` | `database` atau `file` | dipakai pembatas percobaan login; tabel cache sudah dibuat oleh migration bawaan |
| `LOG_LEVEL` | `error` | opsional |
Variabel lain biarkan seperti yang sudah berjalan.

## 2. Unggah ke GitHub
Folder final berisi `.git` dengan remote repo kamu. Dari root folder ini:
```
git status
git add -A
git commit -m "Revisi: role BPH/Staf, Arsip, peminjaman inventory, departemen baru"
git push origin main
```
`vendor/`, `.env`, dan `node_modules/` tidak ikut (sudah di `.gitignore`).
Kalau ingin aman, pakai branch dulu (`git checkout -b revisi-final`, `git push origin revisi-final`) lalu gabungkan lewat Pull Request.

## 3. Setelah deploy
Jalankan lewat console/shell EthioDeploy (atau pastikan start command-nya sudah menjalankannya):
```
php artisan migrate --force
php artisan db:seed --class=DemoAccountSeeder --force
```
- Migration bersifat aman untuk data lama: membuat tabel `loans`, memindah dokumen `review_koor` ke `review_bph`, dan mengosongkan departemen lama menjadi "Tanpa departemen". Tidak ada baris yang dihapus.
- Jangan jalankan `migrate:fresh` atau `db:wipe`.
- `storage:link` tidak lagi diperlukan.
- Seeder demo membuat/memperbarui `bph@uk3.test` dan `staff@uk3.test` (kata sandi `password`). Kalau `bph@uk3.test` sudah ada, kata sandinya diatur ulang.
- Cadangkan database MySQL sebelum menjalankan migration.

## 4. Hal yang perlu dicek
- **Penyimpanan berkas:** berkas unggahan ada di `storage/app/private`. Kalau disk container EthioDeploy sementara, berkas hilang saat redeploy. Cek apakah ada persistent volume/storage.
- Coba login kedua akun demo, kirim dokumen sebagai Staf, setujui sebagai BPH Inti, lalu buka berkasnya.
- Coba sebagai Guest (tanpa login, jendela incognito): kirim dokumen di `/guest/kirim`, simpan kodenya, cek di `/guest/status`, lalu setujui/tolak sebagai BPH Inti dan cek status lagi.
- Pembatas laju (`throttle`) memakai cache. Pastikan `CACHE_STORE` (`database` atau `file`) berfungsi; tabel cache dibuat oleh migration bawaan.
- Tidak ada migration baru pada revisi Guest ini (kode dokumen baru hanya mendapat akhiran acak; kode lama tetap valid).
- Pastikan halaman utama menampilkan Kontak Darurat dan tombol Cek Status Dokumen berfungsi.

# Portal UK3 UNNES (Laravel 13)

Sistem informasi manajemen arsip dokumen, persetujuan, dan peminjaman inventaris untuk UK3 (Unit Kegiatan Kerohanian Katolik) UNNES.
Seluruh kode aplikasi ada di folder `uk3/` (Root Directory EthioDeploy = `uk3`).

## Fitur
- **Role:** BPH Inti dan Staf (akun lama Menengah/Operasional tidak bisa login, datanya tidak dihapus).
- **Dokumen:** Staf mengirim, lalu menunggu BPH Inti (setujui atau tolak dengan alasan wajib). Dokumen BPH Inti langsung Disetujui (catatan "Disetujui").
  Jenis: Surat, Proposal, RAB, LPJ, Notulen, Hasil Sidang, Aturan, Template.
- **Arsip (`/arsip`):** semua dokumen (menunggu, disetujui, ditolak), pencarian dan filter, halaman detail. Hapus hanya BPH Inti.
- **Berkas:** disimpan privat dan hanya bisa dibuka lewat `/arsip/{id}/berkas` setelah login.
- **Departemen:** Kepemimpinan, Senrek, Pensosmas, Diapers, Kominfo, Kerohanian.
- **Inventory + Peminjaman:** pinjam langsung "Sedang Dipinjam" (tanpa persetujuan), stok tersedia berkurang saat pinjam dan bertambah saat selesai, riwayat tersimpan.
  Staf dan BPH Inti boleh melihat, menambah, mengedit barang dan menyelesaikan peminjaman; hanya BPH Inti yang boleh menghapus barang.
- **Guest (tanpa login):**
  - **Kirim Dokumen** (`/guest/kirim`): isi instansi/asal pengirim dan narahubung, unggah PDF/DOC/DOCX (maks. 10 MB). Berhasil: dapat kode dokumen unik (contoh `UK3-2026-081-AB12`). Dokumen berjenis Surat dan langsung menunggu persetujuan BPH Inti.
  - **Cek Status Dokumen** (`/guest/status`): masukkan kode. Hanya dokumen yang dikirim Guest yang bisa dicek; dokumen internal Staf/BPH tidak pernah tampil. Guest tidak bisa membuka berkas, dasbor, arsip, atau menyetujui/menolak/menghapus.
  - Berkas Guest disimpan privat (tidak ada URL publik); pengiriman dibatasi 5 kali per menit per IP.
- **Halaman depan:** kartu BPH UK3, kartu Guest (Kirim Dokumen dan Cek Status Dokumen), dan Kontak Darurat 12345678 (placeholder).
- Menu Tracker/Gantt dihilangkan (`/tracker` dialihkan ke `/arsip`). Tabel `tasks` tetap ada dan tidak disentuh.

## Akun demo (dibuat oleh `DemoAccountSeeder`)
| Role | Email | Kata sandi |
|---|---|---|
| BPH Inti | bph@uk3.test | password |
| Staf | staff@uk3.test | password |

Hanya untuk demonstrasi. Ganti atau hapus sebelum dipakai sungguhan.
Di halaman login, pilih peran yang sesuai dengan akun.

## Menjalankan lokal
```
cd uk3
composer install
cp .env.example .env && php artisan key:generate
# isi DB_* di .env (MySQL), buat databasenya
php artisan migrate
php artisan db:seed --class=DemoAccountSeeder
php artisan serve
```
Jangan jalankan `migrate:fresh` atau `db:wipe` pada database yang berisi data.

## Tes
```
cd uk3
php artisan test
```
Tes memakai SQLite dalam memori (lihat `phpunit.xml`), jadi butuh ekstensi PHP `pdo_sqlite`. Jangan arahkan tes ke database MySQL production
karena `RefreshDatabase` dapat menghapus tabel. Lihat `LAPORAN_PENGUJIAN.md` untuk apa yang sudah dan belum diuji.

Deployment: lihat `PANDUAN_DEPLOY_ETHIODEPLOY.md`.

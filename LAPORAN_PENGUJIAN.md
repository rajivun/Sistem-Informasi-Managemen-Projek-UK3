# Laporan Pengujian (jujur)

## Yang dilaporkan pengguna (tidak diverifikasi oleh saya)
Pada versi sebelum revisi Guest, pengguna melaporkan `php artisan test` di komputernya: **15 tes lulus, 125 assertions, 0 gagal** (13 tes fitur + 2 tes contoh bawaan Laravel).

## Yang saya lakukan pada revisi Guest ini
Lingkunganku tidak punya PHP, Composer, maupun MySQL, jadi **tidak ada tes yang saya jalankan** dan hasil di bawah ini belum terbukti.
- Pemeriksaan statis lewat skrip (keseimbangan kurung PHP, direktif Blade, route ke method controller, view yang dirujuk). Hasilnya dicantumkan di pesan serah-terima.
- Tinjauan kode manual untuk validasi, penyimpanan berkas privat, pembatas laju, dan pembatasan lookup status.

## Tes baru/diubah (BELUM dijalankan) di `uk3/tests/Feature/Uk3RevisiTest.php`
Jumlah tes fitur sekarang 19 (sebelumnya 13); tes Guest lama diganti 8 tes baru:
1. Guest membuka formulir; halaman depan punya Kirim Dokumen dan Cek Status Dokumen.
2. Guest mengirim tanpa login, dokumen berstatus menunggu BPH Inti, kode terbentuk, berkas ada di disk privat dan tidak di disk publik.
3. Halaman sukses menampilkan kode; tanpa pengiriman dialihkan ke formulir.
4. Cek status memakai kode; kode salah dan kode dokumen internal tidak menampilkan dokumen lain.
5. Status Guest mengikuti keputusan BPH Inti (alasan penolakan terlihat); BPH melihat instansi dan narahubung; dokumen tetap di Arsip.
6. Guest tidak bisa membuka dasbor, dokumen, arsip, detail, berkas, inventory, atau menyetujui/menolak/menghapus.
7. Validasi: instansi/narahubung kosong, berkas .exe, berkas > 10 MB, tanpa berkas semuanya ditolak dan tidak ada dokumen terbuat.
8. Pembatas laju: pengiriman keenam dalam semenit mendapat HTTP 429.

Tes lama (login, role, dokumen, arsip, inventory, migration, seeder) tidak diubah, kecuali tes yang bergantung pada Guest yang tidak bisa mengirim.

Cara menjalankan: `cd uk3 && composer install && php artisan test` (butuh ekstensi `pdo_sqlite`; jangan arahkan tes ke MySQL production).

## Belum terverifikasi
Sintaks PHP sebenarnya, hasil 19 tes di atas, perilaku di browser, dan perilaku di EthioDeploy (cache store, penyimpanan berkas persisten).

# Portal UK3 UNNES (Laravel + MySQL)

Folder ini adalah "overlay": hanya berisi file khusus proyek. Pasang di atas Laravel baru.

1. composer create-project laravel/laravel uk3   (PHP 8.2+)
2. Salin isi folder ini ke dalam folder uk3, timpa jika diminta.
3. Edit .env: DB_CONNECTION=mysql, DB_DATABASE=uk3_sim, DB_USERNAME, DB_PASSWORD (buat database uk3_sim dulu).
4. php artisan migrate --seed
5. php artisan storage:link
6. php artisan serve  -> http://127.0.0.1:8000

Akun contoh (kata sandi: password)
- bph@uk3.test (BPH Inti), koor@uk3.test dan sekretaris@uk3.test (Menengah), panitia@uk3.test (Operasional)

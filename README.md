## Langkah-Langkah Pengerjaan

1. Membuat project Laravel 12 dengan nama `tp12`.

2. Membuat database MySQL dengan nama `task_management` melalui phpMyAdmin.

3. Mengatur koneksi database pada file `.env`:
   - DB_CONNECTION=mysql
   - DB_HOST=127.0.0.1
   - DB_PORT=3306
   - DB_DATABASE=task_management
   - DB_USERNAME=root
   - DB_PASSWORD=

4. Membuat Model dan Migration menggunakan perintah:
   ```bash
   php artisan make:model Task -m
   ```

5. Mengatur struktur tabel `tasks` pada file migration dengan kolom id, name, description, status, created_at, dan updated_at.

6. Mengatur `$fillable` pada file `Task.php` untuk kolom name, description, dan status.

7. Menjalankan migration menggunakan perintah:
   ```bash
   php artisan migrate
   ```

8. Membuat controller menggunakan perintah:
   ```bash
   php artisan make:controller TaskController
   ```

9. Mengisi `TaskController.php` dengan fungsi index, store, edit, update, dan delete.

10. Mengatur routing pada file `routes/web.php` untuk proses menampilkan, menambahkan, mengedit, memperbarui, dan menghapus tugas.

11. Membuat file `index.blade.php` pada folder `resources/views` sebagai halaman utama aplikasi.

12. Membuat file `edit.blade.php` pada folder `resources/views` sebagai halaman untuk mengubah data tugas.

13. Menambahkan Bootstrap untuk mengatur tampilan aplikasi.

14. Menjalankan aplikasi menggunakan perintah:
   ```bash
   php artisan serve
   ```

15. Membuka aplikasi melalui browser dengan alamat:
   `http://127.0.0.1:8000`

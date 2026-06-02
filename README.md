# Aplikasi CRUD Data Sekolah
## Screenshot Tampilan Aplikasi
![Halaman Utama](Dashboard.png)
*Keterangan: Tampilan halaman utama tabel data sekolah dilengkapi dengan fitur pencarian dan aksi manajemen data.*

---

## Deskripsi Aplikasi
Aplikasi ini adalah sistem informasi berbasis web bernama **CRUD Data Sekolah**. Aplikasi ini dirancang untuk mendata, mengelompokkan, dan mengelola informasi lembaga pendidikan (seperti SD, SMP, SMA) di suatu wilayah secara terstruktur guna mempermudah pemantauan data sekolah.

## Fitur Aplikasi
Berikut adalah beberapa fitur utama yang tersedia di dalam aplikasi ini:
* **Tambah Data Sekolah**: Fitur tombol untuk menambahkan record sekolah baru ke dalam sistem.
* **Pencarian Sekolah**: Kolom pencarian dinamis yang memungkinkan pengguna mencari instansi berdasarkan nama sekolah, alamat, maupun jenjang pendidikan.
* **Filter & Menampilkan Data**: Tabel interaktif yang menampilkan nomor, nama sekolah, alamat, serta tingkatan jenjang (SD/SMP/SMA).
* **Aksi Manajemen Data (CRUD)**: Tombol aksi cepat untuk mengubah informasi instansi (Edit) dan menghapus data sekolah (Hapus) dari sistem.

## Cara Menjalankan Aplikasi

### Prasyarat (Prerequisites)
Sebelum menjalankan aplikasi, pastikan komputer kamu sudah terinstall:
* XAMPP (Mendukung PHP & MySQL)
* Web Browser (Google Chrome / Brave Browser / Mozilla Firefox)
* Git

### Langkah Instalasi
1. Pastikan folder project bernama `project_crud_sekolah` sudah berada di dalam direktori server lokal kamu (`C:/xampp/htdocs/project_crud_sekolah/`).
2. Buka aplikasi **XAMPP Control Panel** lalu aktifkan modul **Apache** dan **MySQL**.
3. Buka browser, lalu akses halaman database di `http://localhost/phpmyadmin/`.
4. Buat database baru (misalnya dengan nama `db_sekolah` atau sesuaikan dengan konfigurasi file koneksi PHP kamu).
5. Import file database berformat `.sql` yang disediakan di dalam folder project ke database baru tersebut.
6. Buka browser dan akses aplikasi dengan mengetik URL: `http://localhost/project_crud_sekolah/sekolah/index.php`.

## Struktur Database
Aplikasi ini menggunakan database MySQL dengan struktur tabel utama sebagai berikut:

* **Tabel `sekolah`** (atau nama tabel terkait di database kamu):
  * `id / no`: Sebagai primary key (auto increment) untuk penomoran otomatis.
  * `nama_sekolah`: Menyimpan nama instansi sekolah (contoh: smp 2 boyolali).
  * `alamat`: Menyimpan lokasi/alamat sekolah (contoh: boyolali).
  * `jenjang`: Menyimpan tingkatan pendidikan sekolah (SD, SMP, atau SMA).

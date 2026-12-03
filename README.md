# Aplikasi CRUD Produk, Pelanggan & Login — Praktikum Web 1

Aplikasi web berbasis **PHP Native** dan **MySQL/MariaDB** untuk mengelola data produk, kategori, pelanggan, dan jenis pelanggan dengan fitur lengkap **CRUD** (*Create, Read, Update, Delete*) serta sistem **Login** berbasis *session*.

## Identitas
- **Nama:** Alvanza Fadillah
- **NIM:** 25012096
- **Kelas:** 25M11
- **Program Studi:** D3 Manajemen Informatika — Politeknik Ganesha Medan

## Fitur
- **Autentikasi (`login.php`, `logout.php`, `cek_login.php`):** Sistem login menggunakan `password_verify()` (bcrypt) dan proteksi halaman menggunakan PHP Session.
- **CRUD Produk (`index.php`, `tambah.php`, `edit.php`, `hapus.php`):** Menampilkan daftar produk beserta kategorinya (`INNER JOIN`), menambah, mengubah, dan menghapus produk.
- **CRUD Pelanggan (`pelanggan.php`, `tambah_pelanggan.php`, `edit_pelanggan.php`, `hapus_pelanggan.php`):** Mengelola data pelanggan yang berelasi dengan jenis pelanggan (`INNER JOIN`).
- **CRUD Jenis Pelanggan (`jenis_pelanggan.php`, `tambah_jenis.php`, `edit_jenis.php`, `hapus_jenis.php`):** Mengelola kategori/jenis pelanggan (Member, Biasa, dll.).

## Akun Login Default
- **Username:** `admin`
- **Password:** `admin123`

## Struktur File
```text
├── koneksi.php           # Konfigurasi koneksi ke database MySQL
├── cek_login.php         # Validasi session login untuk proteksi halaman
├── login.php             # Halaman login pengguna
├── logout.php            # Proses logout dan hapus session
├── index.php             # Halaman utama (daftar produk)
├── tambah.php            # Form tambah produk
├── edit.php              # Form edit produk
├── hapus.php             # Proses hapus produk
├── pelanggan.php         # Daftar pelanggan
├── tambah_pelanggan.php  # Form tambah pelanggan
├── edit_pelanggan.php    # Form edit pelanggan
├── hapus_pelanggan.php   # Proses hapus pelanggan
├── jenis_pelanggan.php   # Daftar jenis pelanggan
├── tambah_jenis.php      # Form tambah jenis pelanggan
├── edit_jenis.php        # Form edit jenis pelanggan
├── hapus_jenis.php       # Proses hapus jenis pelanggan
├── praktikum.sql         # Struktur 5 tabel dan data awal database
└── README.md             # Dokumentasi proyek
```

## Struktur Database
Database: `web1_pertemuan09`
1. **Tabel `kategori`:** `id_kategori` (PK), `nama_kategori`
2. **Tabel `produk`:** `id_produk` (PK), `id_kategori` (FK), `nama_produk`, `harga`, `stok`
3. **Tabel `jenis_pelanggan`:** `id_jenis` (PK), `jenis`
4. **Tabel `pelanggan`:** `id_pelanggan` (PK), `id_jenis` (FK), `nama_pelanggan`, `alamat`, `no_handphone`
5. **Tabel `login`:** `id_login` (PK), `username`, `password_hash`

## Cara Menjalankan di Lokal (XAMPP)
1. Clone atau download repository ini, lalu letakkan di dalam folder `C:\xampp\htdocs\web1_panja\`.
2. Buka **XAMPP Control Panel**, lalu jalankan (**Start**) modul **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, masuk ke tab **SQL**, lalu jalankan atau **Import** file `praktikum.sql`.
4. Sesuaikan konfigurasi database di file `koneksi.php` jika diperlukan.
5. Buka browser dan akses:
   ```text
   http://localhost/web1_panja/
   ```
6. Masuk menggunakan akun default (`admin` / `admin123`).

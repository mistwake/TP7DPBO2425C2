# TP7

## Tema Website
Website ini bertema **Sistem Peminjaman Alat Laboratorium**, yaitu aplikasi berbasis web yang digunakan untuk mengelola data alat, data peminjam, serta data transaksi peminjaman alat di lingkungan kampus.

Dengan sistem ini, pengguna dapat melakukan pencatatan alat yang tersedia, data mahasiswa peminjam, serta riwayat peminjaman dan pengembalian alat secara terstruktur.  
Tujuannya adalah untuk mempermudah pengelolaan data peminjaman alat agar tidak dilakukan secara manual.

## Desain Program
<img width="537" height="383" alt="image" src="https://github.com/user-attachments/assets/5f11d293-4cf9-4c20-8ad2-fc9a2ce459db" />

## Alur Program
### a. Alur Umum Sistem
1. **User membuka halaman utama (`index.php`)** → menampilkan menu navigasi.  
2. Dari navbar, user bisa menuju:
   - **Data Alat (`view/alat.php`)**
   - **Data Peminjam (`view/peminjam.php`)**
   - **Data Peminjaman (`view/peminjaman.php`)**
3. Masing-masing halaman menampilkan data dalam bentuk tabel dan form CRUD.
4. Aksi (Tambah, Edit, Hapus) dilakukan melalui class OOP yang ada di folder `class/`.
5. Class memanggil koneksi dari `config/Database.php` dan menjalankan query menggunakan PDO.
6. Hasil query dikembalikan ke halaman view untuk ditampilkan kembali.

---

### b. Alur OOP (Object-Oriented)
Struktur OOP dibagi menjadi tiga komponen utama:
1. **Database Connection (config/Database.php)**  
   Membuat koneksi ke database menggunakan PDO dan mengembalikannya sebagai objek.

2. **Class untuk tiap entitas (folder class/)**  
   - `Alat.php` → memiliki fungsi `tambahAlat()`, `tampilAlat()`, `ubahAlat()`, `hapusAlat()`.  
   - `Peminjam.php` → memiliki fungsi CRUD untuk data peminjam.  
   - `Peminjaman.php` → mengelola relasi alat dan peminjam, termasuk update status.  

3. **View (folder view/)**  
   Tiap file view memanggil class terkait, menampilkan data, dan menyediakan form input.  
   Semua tampilan menggunakan `header.php` untuk navbar agar seragam di seluruh halaman.

## Dokumentasi
https://github.com/user-attachments/assets/201ab23d-1bdd-4af6-aa34-b788500cb7ef



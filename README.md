# E-Ticketing Pesawat (PHP Native)

Aplikasi sederhana untuk pemesanan tiket pesawat dengan 2 role: **user** dan **admin**.

## Fitur
- Login / Register (session)
- User: lihat jadwal, pesan tiket, pembayaran (upload bukti), riwayat pembelian
- Admin: kelola jadwal penerbangan, approve/reject pesanan

## Teknologi
- Backend: **PHP (native)** + **PDO**
- Database: **MySQL/MariaDB**
- Frontend: **Tailwind CSS (via CDN)** + **HTML**
- Font: **Inter (Google Fonts)**
- JS: **Vanilla JavaScript** (contoh: kalkulasi total harga, dynamic input penumpang)

## Kebutuhan
- PHP `8.x` (direkomendasikan 8.1+)
- MySQL/MariaDB
- Web server (Laragon/XAMPP/Apache/Nginx)

## Instalasi & Menjalankan
1. Letakkan project di folder web server (contoh Laragon: `C:\laragon\www\E_Ticketing Vylan`).
2. Buat database:
   - Nama database mengikuti konfigurasi saat ini: `ticketing_pesawat2` (lihat `config/database.php`).
3. Import schema tabel (contoh SQL):
   ```sql
   CREATE TABLE users (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nama VARCHAR(100) NOT NULL,
     email VARCHAR(100) UNIQUE NOT NULL,
     password VARCHAR(255) NOT NULL,
     role ENUM('admin', 'user') DEFAULT 'user'
   );

   CREATE TABLE flights (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nama_maskapai VARCHAR(100) NOT NULL,
     tanggal_berangkat DATE NOT NULL,
     tanggal_sampai DATE NOT NULL,
     asal VARCHAR(100) NOT NULL,
     tujuan VARCHAR(100) NOT NULL,
     jumlah_bangku INT NOT NULL,
     harga DECIMAL(10,2) NOT NULL
   );

   CREATE TABLE orders (
     id INT AUTO_INCREMENT PRIMARY KEY,
     user_id INT NOT NULL,
     flight_id INT NOT NULL,
     nama_penumpang VARCHAR(100) NOT NULL,
     passenger_list TEXT NULL,
     jumlah_tiket INT NOT NULL,
     total_harga DECIMAL(10,2) NOT NULL,
     payment_method VARCHAR(50) NULL,
     payment_proof VARCHAR(255) NULL,
     status ENUM('pending','approved','rejected') DEFAULT 'pending',
     tanggal_pemesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     FOREIGN KEY (user_id) REFERENCES users(id),
     FOREIGN KEY (flight_id) REFERENCES flights(id)
   );
   ```
4. Sesuaikan koneksi DB jika perlu di `config/database.php`.
5. Pastikan folder upload ada & writable:
   - `uploads/payment_proofs/` (akan dibuat otomatis saat upload, tapi tetap pastikan permission OK).
6. Akses aplikasi:
   - Buka `index.php` dari URL local server kamu.

## Role Admin
- Register biasa akan membuat user dengan role `user`.
- Untuk membuat admin cepat: ubah kolom `role` di tabel `users` menjadi `admin` (via phpMyAdmin/SQL).

## Catatan Kursi (Sisa Bangku)
- `flights.jumlah_bangku` diperlakukan sebagai **kapasitas**.
- “Sisa bangku” dihitung dari kapasitas dikurangi total tiket **approved**.
  - Order `pending` **belum** mengurangi sisa bangku sampai di-approve.

## UI Styling
- Tailwind dipakai via CDN di `includes/header.php`.
- Karena CDN, versi Tailwind **tidak dipin** (mengikuti versi terbaru CDN saat halaman dibuka).
  - Jika ingin versi fixed/offline, biasanya perlu build Tailwind (Node + config).


# Dreamlink Tix

Platform web untuk layanan **jasa titip (jastip)** dan **war tiket konser**. Pelanggan dapat menelusuri konser yang dibuka, mempelajari layanan, melihat bukti transaksi dan testimoni, serta mendaftar langsung secara daring. Seluruh konser, galeri bukti, dan data pendaftar dikelola melalui panel admin.

![PHP](https://img.shields.io/badge/PHP-PDO-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Environment](https://img.shields.io/badge/XAMPP-Apache%20%2B%20MySQL-FB7A24?logo=xampp&logoColor=white)

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Halaman dan Modul](#halaman-dan-modul)
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Keamanan](#keamanan)

---

## Fitur Utama

**Untuk pelanggan**
- Pendaftaran jastip langsung dari website dengan pilihan pembayaran *Full Payment* atau *Cicilan DP 50%*, lengkap dengan unggah bukti bayar (JPG, PNG, WEBP, atau PDF).
- Katalog konser berstatus *Open* dan *Full*, dilengkapi detail acara, seatplan, dan estimasi pricelist.
- Galeri *ticket proof* dan papan testimoni pelanggan, dengan penambahan dan penghapusan testimoni tanpa muat ulang halaman (AJAX).
- Antarmuka responsif dengan slider kartu konser dan layanan yang dapat digeser, serta animasi *fade* saat menggulir.

**Untuk admin**
- Pengelolaan konser (artis, venue, tanggal konser dan war, fee, poster, status *Open / Closed / Full*).
- Pengelolaan galeri bukti transaksi.
- Pemantauan pendaftar, peninjauan bukti bayar, dan pembaruan status pembayaran.

## Halaman dan Modul

### Halaman publik

| Halaman | File | Deskripsi |
|---|---|---|
| Beranda | `index.php` | Hero, tentang kami, statistik, layanan, dan konser yang sedang dibuka |
| Katalog Konser | `katalog.php` | Daftar konser berstatus Open / Full |
| Detail Konser | `konser.php` | Informasi lengkap, seatplan, dan estimasi pricelist |
| Layanan | `layanan.php` | Jasa War, Titip Tiket, dan Co-Membership |
| Proof | `proof.php` | Galeri ticket proof dan testimoni pelanggan |
| T&C dan FAQ | `tnc-faq.php` | Syarat dan ketentuan, sistem pembayaran, serta tanya jawab |
| Pendaftaran | `daftar.php` | Form pendaftaran jastip per konser |
| Akun | `register.php`, `login.php` | Registrasi dan login terpadu untuk pelanggan dan admin |

### Panel admin (`/admin`)

| Modul | File | Fungsi |
|---|---|---|
| Dashboard | `admin/index.php` | Ringkasan data |
| Kelola Konser | `admin/konser.php` | Tambah, ubah, dan hapus konser, poster, serta gambar detail |
| Kelola Galeri | `admin/galeri.php` | Unggah dan hapus gambar proof |
| Data Pendaftar | `admin/pendaftar.php` | Lihat detail booking, ubah status bayar, dan hapus data |

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP (PDO), tanpa framework |
| Basis data | MySQL / MariaDB |
| Frontend | HTML, CSS, dan JavaScript (vanilla) |
| Lingkungan lokal | XAMPP (Apache + MySQL) |

## Struktur Proyek

```
dreamlinktix/
├── admin/            Halaman panel admin
├── assets/
│   ├── css/          Stylesheet (style, home, pages, konser, admin)
│   ├── img/          Logo, favicon, dan gambar hero
│   └── js/           main.js, home.js
├── config/
│   ├── app.php       Pengaturan umum (nama situs, kontak WA, mode debug, upload)
│   └── database.php  Koneksi database
├── includes/         Header, footer, auth, fungsi, dan komponen bersama
├── uploads/          Hasil unggahan (poster, galeri, konser, bukti bayar)
├── database.sql      Skema database dan akun admin awal
└── *.php             Halaman publik
```

## Instalasi

### Prasyarat
- XAMPP (Apache dan MySQL/MariaDB)

### Langkah-langkah

1. **Jalankan XAMPP.** Buka *XAMPP Control Panel*, lalu *Start* pada **Apache** dan **MySQL**.
2. **Salin proyek.** Ekstrak arsip dan letakkan folder `dreamlinktix` di `C:\xampp\htdocs\`.
3. **Impor basis data.**
   1. Buka `http://localhost/phpmyadmin`.
   2. Pilih tab **Import**, pilih berkas `database.sql`, lalu klik **Import**.
   3. Database `dreamlink_tix` beserta seluruh tabelnya akan dibuat otomatis.
4. **Verifikasi koneksi database** pada `config/database.php`. Nilai bawaan XAMPP sudah sesuai:
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'dreamlink_tix';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```
5. **Akses aplikasi** di `http://localhost/dreamlinktix/`.

> **Catatan:** `BASE_URL` dideteksi otomatis dari lokasi folder. Jika gambar atau CSS tidak termuat, ubah nilai cadangan `'/dreamlink_tix'` di `config/app.php` sesuai nama folder yang digunakan (misalnya `'/dreamlinktix'`).

## Konfigurasi

Pengaturan aplikasi berada di `config/app.php`.

| Konstanta | Fungsi |
|---|---|
| `WA_NUMBER`, `WA_DISPLAY`, `WA_GREETING` | Nomor dan pesan awal tombol WhatsApp |
| `SOCIAL_INSTAGRAM`, `SOCIAL_X` | Tautan media sosial di footer |
| `GFORM_MEMBERSHIP` | Tautan Google Form pendaftaran Co-Membership |
| `UPLOAD_MAX_BYTES`, `BUKTI_MAX_BYTES` | Batas ukuran unggahan (gambar 3 MB, bukti bayar 10 MB) |
| `APP_DEBUG` | `true` untuk pengembangan lokal; ubah ke `false` di lingkungan produksi |

## Panduan Penggunaan

### Pelanggan

1. Buka **Beranda**, lalu pilih **Lihat Daftar Konser** (atau menu **Konser**).
2. Geser kartu untuk melihat konser lain, lalu klik poster atau judul untuk membuka detail.
3. Pada konser berstatus **Open**, klik **Daftar Sekarang**.
4. Lengkapi form: data diri, sistem pembayaran, hari dan section yang diinginkan, serta jumlah tiket. Unggah bukti pembayaran dan setujui syarat dan ketentuan.
5. Setelah pendaftaran terkirim, admin akan menindaklanjuti melalui WhatsApp.
6. Pelanggan yang sudah masuk dapat menulis testimoni di halaman **Proof**.

### Admin

1. Buka `http://localhost/dreamlinktix/login.php`.
2. Masuk menggunakan kredensial awal berikut:

   | Username | Password |
   |---|---|
   | `admin` | `admin123` |

   > **Penting:** kredensial ini hanya untuk instalasi awal. Segera ganti password setelah login pertama.

3. Gunakan menu panel admin:
   - **Kelola Konser:** tambah dan ubah data konser. Konser berstatus **Open** otomatis tampil di beranda.
   - **Kelola Galeri:** unggah gambar ticket proof atau testimoni.
   - **Data Pendaftar:** pantau booking masuk, tinjau bukti bayar, ubah status menjadi **Lunas**, atau hapus data.
4. Klik **Keluar** untuk mengakhiri sesi.

## Keamanan

Langkah pengamanan yang telah diterapkan:

- Hashing password dengan bcrypt.
- Prepared statement pada seluruh query untuk mencegah SQL injection.
- Token CSRF pada setiap form.
- Validasi berkas unggahan (tipe dan ukuran).
- Regenerasi session saat login.
- Penguncian login admin selama 5 menit setelah 5 kali percobaan gagal.

Sebelum dipublikasikan ke server produksi:

- [ ] Ganti password admin bawaan (`admin123`).
- [ ] Set `APP_DEBUG` ke `false`.
- [ ] Buat user database khusus dengan password yang kuat (jangan gunakan `root` tanpa password).
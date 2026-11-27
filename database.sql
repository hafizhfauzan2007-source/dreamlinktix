-- ============================================================
-- dreamlink_tix - Skema Database
-- Import via phpMyAdmin (XAMPP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS dreamlink_tix
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE dreamlink_tix;

-- 1. Akun admin (password disimpan sebagai hash bcrypt, bukan teks biasa)
CREATE TABLE IF NOT EXISTS admin_users (
  id_admin INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50)  NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_admin),
  UNIQUE KEY uq_username (username)
) ENGINE=InnoDB;

-- 2. Katalog konser
CREATE TABLE IF NOT EXISTS daftar_konser (
  id_konser            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_artis           VARCHAR(150) NOT NULL,
  venue                VARCHAR(150) NULL,
  tanggal_konser       DATE NOT NULL,
  tanggal_konser_akhir DATE NULL,                          -- opsional: hari terakhir konser (rentang)
  tanggal_war          DATE NOT NULL,
  tanggal_war_akhir    DATE NULL,                          -- opsional: hari terakhir war (rentang)
  fee                  INT UNSIGNED NOT NULL DEFAULT 0,    -- fee jastip per tiket (Rupiah)
  fee_max              INT UNSIGNED NULL,                  -- opsional: fee tertinggi jika berupa rentang
  poster_path          VARCHAR(255) NOT NULL,
  deskripsi            TEXT NULL,                          -- opsional: deskripsi di halaman detail konser
  status_jastip        ENUM('Open','Closed','Full') NOT NULL DEFAULT 'Open',
  created_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_konser),
  KEY idx_status (status_jastip)
) ENGINE=InnoDB;

-- 2b. Gambar detail konser (seatplan & estimasi pricelist), maks 20 per konser
CREATE TABLE IF NOT EXISTS konser_gambar (
  id_gambar   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_konser   INT UNSIGNED NOT NULL,
  path_gambar VARCHAR(255) NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_gambar),
  KEY idx_konser_gambar (id_konser),
  CONSTRAINT fk_konsergambar_konser
    FOREIGN KEY (id_konser) REFERENCES daftar_konser (id_konser)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Galeri bukti tiket & testimoni
CREATE TABLE IF NOT EXISTS galeri_proof (
  id_gambar   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kategori    ENUM('Ticket Proof','Testimoni') NOT NULL,
  path_gambar VARCHAR(255) NOT NULL,
  keterangan  VARCHAR(150) NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_gambar),
  KEY idx_kategori (kategori)
) ENGINE=InnoDB;

-- 5. Konfigurasi atribut form pendaftaran per konser.
--    day_options / prioritas_options / cadangan_options = daftar pilihan (dipisah baris baru),
--    jumlah_tiket_max = maksimal tiket per booking, nominal_booking = petunjuk isian.
CREATE TABLE IF NOT EXISTS konser_form_config (
  id_konser              INT UNSIGNED NOT NULL,
  day_options            VARCHAR(1000) NOT NULL,
  prioritas_options      VARCHAR(1000) NOT NULL,
  cadangan_options       VARCHAR(1000) NOT NULL,
  jumlah_tiket_max       TINYINT UNSIGNED NOT NULL DEFAULT 2,
  nominal_booking        VARCHAR(150) NULL,
  PRIMARY KEY (id_konser),
  CONSTRAINT fk_formcfg_konser
    FOREIGN KEY (id_konser) REFERENCES daftar_konser (id_konser)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Pendaftar jastip langsung dari website.
CREATE TABLE IF NOT EXISTS pendaftaran_tiket (
  id_booking          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_konser           INT UNSIGNED NOT NULL,
  nama_lengkap        VARCHAR(100) NOT NULL,
  no_wa               VARCHAR(20)  NOT NULL,
  email               VARCHAR(150) NOT NULL,
  sistem_pembayaran   ENUM('FULL PAYMENT','CICILAN DP 50%') NOT NULL,
  day_konser          VARCHAR(100) NOT NULL,
  section_prioritas   VARCHAR(100) NOT NULL,
  section_cadangan    VARCHAR(100) NOT NULL,
  jumlah_tiket        TINYINT UNSIGNED NOT NULL,
  bukti_path          VARCHAR(255) NOT NULL,
  nominal_booking     VARCHAR(150) NOT NULL,
  socmed              VARCHAR(150) NOT NULL,
  setuju_tnc          TINYINT(1) NOT NULL DEFAULT 0,
  note                VARCHAR(500) NULL,
  status_bayar        ENUM('Belum Bayar','Lunas') NOT NULL DEFAULT 'Belum Bayar',
  created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_booking),
  KEY idx_konser (id_konser),
  KEY idx_status_bayar (status_bayar),
  CONSTRAINT fk_booking_konser
    FOREIGN KEY (id_konser) REFERENCES daftar_konser (id_konser)
      ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama         VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL,
  whatsapp     VARCHAR(20) NOT NULL,
  password     VARCHAR(255) NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pelanggan),
  UNIQUE KEY uq_email (email),
  UNIQUE KEY uq_wa (whatsapp)
) ENGINE=InnoDB;

-- 4. Testimoni di halaman Proof
CREATE TABLE IF NOT EXISTS testi_chat (
  id_testi     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pelanggan INT UNSIGNED NOT NULL,
  nama         VARCHAR(100) NOT NULL,
  isi          VARCHAR(500) NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_testi),
  KEY idx_pelanggan (id_pelanggan),
  CONSTRAINT fk_testi_pelanggan
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- Admin default: username "admin", password "admin123" (ganti setelah produksi!)
INSERT IGNORE INTO admin_users (username, password) VALUES
('admin', '$2y$10$V1h9OHPHfjwoCzU.1CcE9.EtHKwpR7jTE9PeN3opWFeAYKZsNcNrC');
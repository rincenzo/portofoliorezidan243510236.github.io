-- =============================================================================
-- db_portofolio.sql
-- Skema database untuk Web Portofolio - Fathir Alfahrezy (243510668 / 4G)
-- Import file ini lewat phpMyAdmin (tab "Import") atau lewat terminal:
--   mysql -u root -p < db_portofolio.sql
-- =============================================================================

CREATE DATABASE IF NOT EXISTS db_portofolio
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_portofolio;

-- -----------------------------------------------------------------------------
-- Tabel todos -> menyimpan data Todo List (Create, Read, Update, Delete)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS todos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    task_text   VARCHAR(255) NOT NULL,
    completed   TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal, biar pas pertama dibuka tabel tidak kosong
INSERT INTO todos (task_text, completed) VALUES
('Tugas Pertemuan 3', 0),
('Tugas Pertemuan 4', 0);

-- -----------------------------------------------------------------------------
-- Tabel kontak -> menyimpan pesan dari form "Hubungi Saya" (Create, Read, Delete)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS kontak (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    pesan       TEXT         NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

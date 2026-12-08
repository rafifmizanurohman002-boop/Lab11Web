-- ============================================================
-- database/migrasi_praktikum11.sql
-- Migrasi tabel users Praktikum 10 -> Praktikum 11 (skrip ini
-- dijalankan SEKALI saja pada database yang sudah ada)
-- ============================================================
--
-- CATATAN: file ini untuk tabel yang SUDAH BERISI DATA.
-- Jika tabel masih KOSONG, cukup jalankan perintah berikut
-- (sesuai modul bagian 4), lalu langkah 3 (akun admin):
--
--     ALTER TABLE users
--         ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--         ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
--
USE latihan_oop;

-- Langkah 1: tambahkan kedua kolom. password_hash diberi DEFAULT ''
-- agar baris lama tetap valid; akun tanpa hash TIDAK bisa login
-- (password_verify terhadap string kosong selalu gagal).
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '' AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- Pastikan email tetap memiliki indeks UNIQUE
-- (sudah dibuat bersama tabel pada Praktikum 10).

-- Langkah 2: isi hash untuk akun lama. Hash dihasilkan oleh PHP
-- password_hash('rahasia123', PASSWORD_DEFAULT); JANGAN PERNAH
-- mengisi kolom ini dengan password teks biasa.
UPDATE users
   SET password_hash = '$2y$10$7MMkeO/8PQ1kwBp/hAHmnu.qRAOjUYH1s0VGLk7TjTRBtI22Plxm.'
 WHERE email = 'rafif@campus.ac.id';

-- Langkah 3: akun uji bertipe admin. Role admin diatur melalui
-- SQL/phpMyAdmin (bukan lewat form registrasi publik).
INSERT IGNORE INTO users (nama, email, password_hash, role) VALUES
    ('Administrator', 'admin@example.com',
     '$2y$10$ci3hCzCtJpZl/rYLojIb3OKjfD18elTvPBJaDFgh5DTfylEdqehoO', 'admin');

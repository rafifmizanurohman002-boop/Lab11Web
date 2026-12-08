-- database/latihan_oop.sql - skema & data awal Praktikum 10 + 11
-- (Praktikum 11 menambahkan password_hash & role pada tabel users)
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL DEFAULT '',
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS kategori (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    judul    VARCHAR(200) NOT NULL,
    kategori VARCHAR(50)  NOT NULL,
    status   ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
    tag      VARCHAR(150) DEFAULT '',
    isi      TEXT NOT NULL
);

-- data awal
INSERT IGNORE INTO kategori (nama) VALUES
    ('Pemrograman'), ('Desain'), ('Basis Data');

-- Akun uji. password_hash dihasilkan PHP password_hash('rahasia123',
-- PASSWORD_DEFAULT) — format $2y$ (bcrypt), BUKAN password teks biasa.
INSERT IGNORE INTO users (nama, email, password_hash, role) VALUES
    ('Rafif Mizanurohman', 'rafif@campus.ac.id',
     '$2y$10$7MMkeO/8PQ1kwBp/hAHmnu.qRAOjUYH1s0VGLk7TjTRBtI22Plxm.', 'user'),
    ('Administrator', 'admin@example.com',
     '$2y$10$ci3hCzCtJpZl/rYLojIb3OKjfD18elTvPBJaDFgh5DTfylEdqehoO', 'admin');

INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES
    ('Belajar PHP OOP', 'Pemrograman', 'terbit', 'php, oop',
     'Class adalah cetak biru object yang berisi property dan method.'),
    ('Dasar Basis Data', 'Basis Data', 'draft', 'sql',
     'Relasi tabel dilakukan dengan kunci primer dan kunci asing.');

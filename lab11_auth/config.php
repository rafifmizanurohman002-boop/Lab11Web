<?php
/**
 * config.php - SATU-SATUNYA tempat konfigurasi koneksi database.
 * Dimuat oleh class/Database.php, sehingga kredensial tidak tersebar
 * ke seluruh file aplikasi.
 */
$config = [
    "host"    => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];

// Dikembalikan agar class Database dapat memakainya:
// $config = require __DIR__ . '/../config.php';
return $config;
?>

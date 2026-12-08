<!-- template/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Praktikum 11 - Autentikasi &amp; Manajemen Sesi PHP</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <h1>Aplikasi Modular PHP (Autentikasi)</h1>
    <p>Praktikum 11 &mdash; Login, Registrasi, Logout, Session, dan Hak Akses</p>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main class="konten">
<?php if (!empty($_SESSION["pesan"])): ?>
    <p class="pesan-sukses"><?= htmlspecialchars($_SESSION["pesan"], ENT_QUOTES, "UTF-8") ?></p>
    <?php unset($_SESSION["pesan"]); ?>
<?php endif; ?>

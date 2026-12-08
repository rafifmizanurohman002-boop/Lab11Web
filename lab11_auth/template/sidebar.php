<!-- template/sidebar.php -->
<?php
// Menu menyesuaikan status login (Praktikum 11).
// CATATAN: menyembunyikan menu BUKAN pengganti pemeriksaan akses —
// route terlindungi tetap diperiksa Auth di index.php (sisi server).
$userLogin = Auth::check();
$roleUser  = $_SESSION["user"]["role"] ?? "";
?>
<nav class="sidebar">
    <h3>Menu</h3>
    <ul>
        <li><a class="<?= $aktif === 'beranda/index' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/beranda/index">Beranda</a></li>
        <li><a class="<?= $aktif === 'artikel/index' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a></li>
        <li><a class="<?= $aktif === 'kategori/index' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/kategori/index">Daftar Kategori</a></li>
    </ul>

    <?php if ($userLogin): ?>
    <h3>CRUD (Modul)</h3>
    <ul>
        <li><a class="<?= $aktif === 'artikel/tambah' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a></li>
        <li><a class="<?= $aktif === 'kategori/tambah' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a></li>
    </ul>
    <?php endif; ?>

    <h3>Akun</h3>
    <ul>
    <?php if ($userLogin): ?>
        <li><a class="<?= $aktif === 'dashboard/index' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/dashboard/index">Dashboard</a></li>
        <li><a class="<?= $aktif === 'profil/index' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/profil/index">Profil</a></li>
        <?php if ($roleUser === "admin"): ?>
        <li><a class="<?= $aktif === 'admin/kelola' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/admin/kelola">Kelola Pengguna</a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout">Logout</a></li>
    <?php else: ?>
        <li><a class="<?= $aktif === 'auth/login' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/auth/login">Login</a></li>
        <li><a class="<?= $aktif === 'auth/register' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/auth/register">Registrasi</a></li>
    <?php endif; ?>
    </ul>

    <h3>Latihan OOP</h3>
    <ul>
        <li><a class="<?= $aktif === 'latihan/mobil' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/mobil">Class Mobil</a></li>
        <li><a class="<?= $aktif === 'latihan/mahasiswa' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/mahasiswa">Class Mahasiswa</a></li>
        <li><a class="<?= $aktif === 'latihan/produk' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/produk">Class Produk</a></li>
        <li><a class="<?= $aktif === 'latihan/form' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/form">Form Dinamis</a></li>
        <li><a class="<?= $aktif === 'latihan/form-proses' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/form-proses">Hasil Form (POST)</a></li>
        <li><a class="<?= $aktif === 'latihan/koneksi' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/koneksi">Koneksi Database</a></li>
        <?php if ($userLogin): ?>
        <li><a class="<?= $aktif === 'latihan/user' ? 'aktif' : '' ?>"
               href="<?= BASE_URL ?>/latihan/user">Form + Database</a></li>
        <?php endif; ?>
    </ul>
</nav>

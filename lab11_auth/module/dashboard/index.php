<?php
// module/dashboard/index.php - Halaman terproteksi (Praktikum 11)
// Route masuk protectedRoutes; pengunjung belum login dialihkan ke login.
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p class="pesan-sukses">Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>

<div class="kartu">
    <h3>Data Pengguna (dari session)</h3>
    <table>
        <tr><th>Nama</th><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Role</th><td><span class="lencana-role <?= $user["role"] === "admin" ? "admin" : "" ?>">
            <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></td></tr>
        <tr><th>ID pengguna</th><td><?= (int) $user["id"] ?></td></tr>
    </table>
</div>

<p>
    <a class="tombol" href="<?= BASE_URL ?>/profil/index">Lihat Profil</a>
    <a class="tombol" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
</p>

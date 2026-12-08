<?php
// module/profil/index.php - Halaman profil (Tugas Pengembangan 4)
// Menampilkan nama, email, dan role yang dibaca dari session.
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<p class="pesan-info">
    Data di bawah dibaca dari <code>$_SESSION["user"]</code> — bukan dari
    input URL maupun form — sehingga tidak dapat diubah oleh pengunjung.
</p>

<div class="kartu">
    <h3>Profil Saya</h3>
    <table>
        <tr><th>ID pengguna</th><td><?= (int) $user["id"] ?></td></tr>
        <tr><th>Nama</th><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Role</th><td><span class="lencana-role <?= $user["role"] === "admin" ? "admin" : "" ?>">
            <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></td></tr>
    </table>
</div>

<p>
    <a class="tombol" href="<?= BASE_URL ?>/dashboard/index">Kembali ke Dashboard</a>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
</p>

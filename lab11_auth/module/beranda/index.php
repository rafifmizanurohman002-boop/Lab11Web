<?php
// module/beranda/index.php - halaman utama aplikasi modular
$pesanKoneksi = "";
$jumlahArtikel = 0;
$jumlahKategori = 0;
try {
    $dbBeranda = new Database();
    $jumlahArtikel = count($dbBeranda->getAllArtikel());
    $jumlahKategori = count($dbBeranda->getAllKategori());
    $dbBeranda->close();
    $pesanKoneksi = "Koneksi database <code>latihan_oop</code> berhasil.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesanKoneksi = "Koneksi database gagal. Periksa config.php dan service MySQL.";
}
?>
<h2>Beranda</h2>
<p class="pesan-info"><?= $pesanKoneksi ?></p>

<div class="kartu">
    <h3>Status Autentikasi</h3>
    <?php if (Auth::check()): ?>
        <p class="pesan-sukses">Anda login sebagai
        <strong><?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></strong>
        (role: <?= htmlspecialchars(Auth::user()["role"], ENT_QUOTES, "UTF-8") ?>).</p>
    <?php else: ?>
        <p class="pesan-info">Anda belum login. Route tambah/ubah/hapus data dan
        dashboard hanya dapat dibuka setelah <a href="<?= BASE_URL ?>/auth/login">login</a>.</p>
    <?php endif; ?>
</div>

<div class="kartu">
    <h3>Ringkasan Data</h3>
    <table>
        <tr><th>Jumlah artikel</th><td><?= (int)$jumlahArtikel ?></td></tr>
        <tr><th>Jumlah kategori</th><td><?= (int)$jumlahKategori ?></td></tr>
    </table>
</div>

<div class="kartu">
    <h3>Alur Login (Praktikum 11)</h3>
    <p>
        Browser mengirim kredensial &rarr; server mencari akun
        (<code>findUserByEmail</code>) &rarr; <code>password_verify()</code>
        memeriksa hash &rarr; <code>session_regenerate_id(true)</code> +
        session dibuat &rarr; route terproteksi dapat diakses.
        Logout menghapus data session dan menghentikan session.
    </p>
</div>

<div class="kartu">
    <h3>Struktur Aplikasi</h3>
    <table>
        <tr><th>index.php</th><td>Gerbang utama, whitelist route, &amp; proteksi route (Auth)</td></tr>
        <tr><th>config.php</th><td>Konfigurasi koneksi database</td></tr>
        <tr><th>class/</th><td>Class library: Auth (baru), Database, Form, Mobil, Mahasiswa, Produk</td></tr>
        <tr><th>module/</th><td>Halaman/fitur: auth, dashboard, profil, admin, beranda, artikel, kategori, latihan</td></tr>
        <tr><th>template/</th><td>header, sidebar (menu sesuai login), footer (bersama)</td></tr>
        <tr><th>.htaccess</th><td>URL rewrite tanpa <code>index.php</code></td></tr>
    </table>
</div>

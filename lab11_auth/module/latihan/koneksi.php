<?php
// module/latihan/koneksi.php - Latihan 3: menguji koneksi class Database
$hasil = "";
$detail = "";
try {
    $db = new Database();
    $hasil = "Koneksi database berhasil.";
    $users = $db->getAllUsers();
    $detail = "Jumlah data pada tabel <code>users</code>: " . count($users) . ".";
    $db->close();
} catch (RuntimeException $e) {
    $hasil = $e->getMessage();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $hasil = "Terjadi kesalahan saat menghubungkan database.";
}
?>
<h2>Latihan 3: Menguji Koneksi Database</h2>
<div class="kartu" id="hasil-koneksi">
    <p><b><?= htmlspecialchars($hasil, ENT_QUOTES, "UTF-8") ?></b></p>
    <?php if ($detail !== ""): ?>
        <p><?= $detail ?></p>
    <?php endif; ?>
</div>
<p class="pesan-info">
    Class <code>Database</code> membaca konfigurasi dari <code>config.php</code>,
    memakai <code>utf8mb4</code>, dan melempar <code>RuntimeException</code>
    bila koneksi gagal.
</p>

<?php
// module/kategori/index.php - daftar kategori (Latihan Pengayaan D)
$daftar = [];
$errorKategori = "";
try {
    $db = new Database();
    $daftar = $db->getAllKategori();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorKategori = "Gagal membaca data kategori.";
}
?>
<h2>Daftar Kategori</h2>

<?php if ($errorKategori !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($errorKategori, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<p>
    <a class="tombol" href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a>
    <a class="tombol" href="<?= BASE_URL ?>/artikel/index"
       style="background:#57606a">Daftar Artikel</a>
</p>

<?php if (empty($daftar)): ?>
    <p class="pesan-info">Belum ada kategori.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>#</th><th>Nama Kategori</th><th>Jumlah Artikel</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= (int)$row["id"] ?></td>
            <td class="nama-kategori"><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td>-</td>
            <td>
                <a class="tombol tombol-kecil"
                   href="<?= BASE_URL ?>/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
                <form class="inline" method="post"
                      action="<?= BASE_URL ?>/kategori/hapus"
                      onsubmit="return confirm('Hapus kategori ini?');">
                    <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                    <button class="hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php
// module/artikel/index.php - daftar artikel (baca data)
$daftar = [];
$errorArtikel = "";
try {
    $db = new Database();
    $daftar = $db->getAllArtikel();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorArtikel = "Gagal membaca data artikel.";
}
?>
<h2>Daftar Artikel</h2>

<?php if ($errorArtikel !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($errorArtikel, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<p>
    <a class="tombol" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <a class="tombol" href="<?= BASE_URL ?>/kategori/index"
       style="background:#57606a">Daftar Kategori</a>
</p>

<?php if (empty($daftar)): ?>
    <p class="pesan-info">Belum ada artikel.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>#</th><th>Judul</th><th>Kategori</th>
            <th>Status</th><th>Tag</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= (int)$row["id"] ?></td>
            <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["tag"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <a class="tombol tombol-kecil"
                   href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
                <form class="inline" method="post"
                      action="<?= BASE_URL ?>/artikel/hapus"
                      onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                    <button class="hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

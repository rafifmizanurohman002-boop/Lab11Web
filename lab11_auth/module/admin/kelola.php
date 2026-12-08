<?php
// module/admin/kelola.php - Route khusus admin (Tugas Pengembangan 5)
// Auth::requireRole('admin') dipanggil index.php SEBELUM file ini dimuat,
// sehingga role user atau tamu tidak pernah mencapai kode di bawah ini.
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id   = (int) ($_POST["id"] ?? 0);
    $role = $_POST["role"] ?? "";

    try {
        $db = new Database();
        $ok = $id > 0 && $db->updateUserRole($id, $role);
        $db->close();
        $pesan = $ok
            ? "Role pengguna #" . $id . " berhasil diubah menjadi '" . $role . "'."
            : "Role gagal diubah.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat mengubah role.";
    }
}

$daftarUser = [];
try {
    $db = new Database();
    $daftarUser = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = $pesan ?: "Gagal membaca data pengguna.";
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<p class="pesan-info">
    Route ini memanggil <code>Auth::requireRole('admin')</code> —
    hanya role <strong>admin</strong> yang boleh membukanya (lainnya: 403).
</p>

<?php if ($pesan !== ""): ?>
    <p class="<?= strpos($pesan, "berhasil") !== false ? "pesan-sukses" : "pesan-error" ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>

<?php if (empty($daftarUser)): ?>
    <p class="pesan-info">Belum ada data pengguna.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Ubah Role</th></tr>
    </thead>
    <tbody>
    <?php foreach ($daftarUser as $row): ?>
        <tr>
            <td><?= (int) $row["id"] ?></td>
            <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td><span class="lencana-role <?= ($row["role"] ?? "") === "admin" ? "admin" : "" ?>">
                <?= htmlspecialchars($row["role"] ?? "-", ENT_QUOTES, "UTF-8") ?></span></td>
            <td>
                <form class="inline" method="post" action="<?= BASE_URL ?>/admin/kelola">
                    <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                    <select name="role">
                        <option value="user" <?= ($row["role"] ?? "") === "user" ? "selected" : "" ?>>user</option>
                        <option value="admin" <?= ($row["role"] ?? "") === "admin" ? "selected" : "" ?>>admin</option>
                    </select>
                    <button class="tombol-kecil" type="submit">Simpan</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

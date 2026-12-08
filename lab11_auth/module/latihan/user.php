<?php
// module/latihan/user.php - Integrasi class Form + class Database (bagian 6 modul)
$pesan  = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $aksi  = $_POST["aksi"] ?? "simpan";

    if ($aksi === "hapus") {
        try {
            $db = new Database();
            $id = (int)($_POST["id"] ?? 0);
            $ok = $id > 0 && $db->deleteUser($id);
            $db->close();
            $pesan = $ok ? "Data user berhasil dihapus." : "User gagal dihapus.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menghapus data.";
        }
    } else {
        if ($nama === "") {
            $errors["nama"] = "Nama wajib diisi.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Email harus valid.";
        }

        if (empty($errors)) {
            try {
                $db = new Database();
                $pesan = $db->insertUser($nama, $email)
                    ? "Data berhasil disimpan." : "Data gagal disimpan.";
                $db->close();
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $pesan = "Terjadi kesalahan saat menyimpan data.";
            }
        } else {
            $pesan = "Data belum valid.";
        }
    }
}

$daftarUser = [];
try {
    $db = new Database();
    $daftarUser = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = $pesan ?: "Gagal membaca data user.";
}

$form = new Form(BASE_URL . "/latihan/user", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->setOld($_POST);
$form->setErrors($errors);
?>
<h2>Form Input User (OOP)</h2>
<p class="pesan-info">
    Pemrosesan POST memakai <code>class/Form.php</code> untuk menampilkan form
    dan <code>class/Database.php</code> untuk menyimpan data (prepared statement).
</p>

<p id="pesan-user"
   class="<?= $pesan === "" ? "pesan-info" : (strpos($pesan, "berhasil") !== false ? "pesan-sukses" : "pesan-error") ?>">
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<?php $form->displayForm(); ?>

<h3>Daftar Users</h3>
<?php if (empty($daftarUser)): ?>
    <p class="pesan-info">Belum ada data user.</p>
<?php else: ?>
<table>
    <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftarUser as $row): ?>
        <tr>
            <td><?= (int)$row["id"] ?></td>
            <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <form class="inline" method="post" action="<?= BASE_URL ?>/latihan/user"
                      onsubmit="return confirm('Hapus user ini?');">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                    <button class="hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

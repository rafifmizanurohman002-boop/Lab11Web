<?php
// module/kategori/ubah.php - ubah kategori berdasarkan ?id=
$id     = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$pesan  = "";
$errors = [];

try {
    $db = new Database();
    $kategori = $id > 0 ? $db->getKategoriById($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $kategori = null;
    $pesan = "Koneksi database gagal.";
}

if ($kategori === null) {
    echo '<p class="pesan-error">Kategori tidak ditemukan.</p>';
    echo '<p><a href="' . BASE_URL . '/kategori/index">Kembali ke daftar kategori</a></p>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    } elseif (mb_strlen($nama) > 50) {
        $errors["nama"] = "Nama kategori maksimal 50 karakter.";
    }

    if (empty($errors)) {
        try {
            $db = new Database();
            if ($db->updateKategori($id, $nama)) {
                $_SESSION["pesan"] = "Kategori berhasil diubah.";
                header("Location: " . BASE_URL . "/kategori/index");
                exit;
            }
            $pesan = "Kategori gagal diubah.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat mengubah kategori.";
        }
    } else {
        $kategori["nama"] = $nama;
    }
}

$form = new Form(BASE_URL . "/kategori/ubah", "Simpan Perubahan");
$form->addField("id", "id", "hidden", [], false, $id);
$form->addField("nama", "Nama Kategori", "text", [], true, $kategori["nama"]);
$form->setErrors($errors);
?>
<h2>Ubah Kategori #<?= (int)$id ?></h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">Kembali ke daftar kategori</a></p>

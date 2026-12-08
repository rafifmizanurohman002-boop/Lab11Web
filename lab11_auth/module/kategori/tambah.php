<?php
// module/kategori/tambah.php - tambah kategori
$pesan  = "";
$errors = [];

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
            if ($db->insertKategori($nama)) {
                $_SESSION["pesan"] = "Kategori \"" . $nama . "\" berhasil disimpan.";
                header("Location: " . BASE_URL . "/kategori/index");
                exit;
            }
            $pesan = "Kategori gagal disimpan (mungkin sudah ada).";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan kategori.";
        }
    }
}

$form = new Form(BASE_URL . "/kategori/tambah", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], true);
$form->setOld($_POST);
$form->setErrors($errors);
?>
<h2>Tambah Kategori</h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">Kembali ke daftar kategori</a></p>

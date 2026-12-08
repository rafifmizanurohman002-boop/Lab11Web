<?php
// module/artikel/ubah.php - ubah artikel berdasarkan ?id=
$id     = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$pesan  = "";
$errors = [];

try {
    $db = new Database();
    $artikel = $id > 0 ? $db->getArtikelById($id) : null;
    $kategoriList = [];
    foreach ($db->getAllKategori() as $k) {
        $kategoriList[$k["nama"]] = $k["nama"];
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = null;
    $kategoriList = [];
    $pesan = "Koneksi database gagal.";
}

if ($artikel === null) {
    echo '<p class="pesan-error">Artikel tidak ditemukan.</p>';
    echo '<p><a href="' . BASE_URL . '/artikel/index">Kembali ke daftar artikel</a></p>';
    return;
}

if (empty($kategoriList)) {
    $kategoriList = ["Umum" => "Umum"];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status   = trim($_POST["status"] ?? "draft");
    $tag      = trim($_POST["tag"] ?? "");
    $isi      = trim($_POST["isi"] ?? "");

    if ($judul === "") {
        $errors["judul"] = "Judul wajib diisi.";
    }
    if ($kategori === "") {
        $errors["kategori"] = "Kategori wajib dipilih.";
    }
    if ($isi === "") {
        $errors["isi"] = "Isi artikel wajib diisi.";
    }
    if (!in_array($status, ["draft", "terbit"], true)) {
        $status = "draft";
    }

    if (empty($errors)) {
        try {
            $db = new Database();
            if ($db->updateArtikel($id, $judul, $kategori, $status, $tag, $isi)) {
                $_SESSION["pesan"] = "Artikel berhasil diubah.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $pesan = "Artikel gagal diubah.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat mengubah artikel.";
        }
    } else {
        // pertahankan data yang sudah diisi pengguna
        $artikel = array_merge($artikel, [
            "judul" => $judul, "kategori" => $kategori,
            "status" => $status, "tag" => $tag, "isi" => $isi
        ]);
    }
}

$form = new Form(BASE_URL . "/artikel/ubah", "Simpan Perubahan");
$form->addField("id", "id", "hidden", [], false, $id);
$form->addField("judul", "Judul", "text", [], true, $artikel["judul"]);
$form->addField("kategori", "Kategori", "select", $kategoriList, true, $artikel["kategori"]);
$form->addField("status", "Status", "radio",
    ["draft" => "Draft", "terbit" => "Terbit"], false, $artikel["status"]);
$form->addField("tag", "Tag (pisahkan dengan koma)", "text", [], false, $artikel["tag"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $artikel["isi"]);
$form->setErrors($errors);
?>
<h2>Ubah Artikel #<?= (int)$id ?></h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">Kembali ke daftar artikel</a></p>

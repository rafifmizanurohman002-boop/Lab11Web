<?php
// module/artikel/tambah.php - tambah artikel (Form + Database + validasi)
$pesan = "";
$errors = [];

try {
    $db = new Database();
    $kategoriList = [];
    foreach ($db->getAllKategori() as $k) {
        $kategoriList[$k["nama"]] = $k["nama"];
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $kategoriList = ["Umum" => "Umum"];
    $pesan = "Koneksi database gagal.";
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
            if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
                $_SESSION["pesan"] = "Artikel \"" . $judul . "\" berhasil disimpan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $pesan = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

$form = new Form(BASE_URL . "/artikel/tambah", "Simpan Artikel");
$form->addField("judul", "Judul", "text", [], true);
$form->addField("kategori", "Kategori", "select", $kategoriList, true);
$form->addField("status", "Status", "radio",
    ["draft" => "Draft", "terbit" => "Terbit"], false, "draft");
$form->addField("tag", "Tag (pisahkan dengan koma)", "text", [], false, "web");
$form->addField("isi", "Isi Artikel", "textarea", [], true);
$form->setOld($_POST);
$form->setErrors($errors);
?>
<h2>Tambah Artikel</h2>
<p class="pesan-info">Form dibangun oleh <code>class/Form.php</code>,
disimpan oleh <code>class/Database.php</code> (prepared statement).</p>
<?php if ($pesan !== ""): ?>
    <p class="pesan-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>

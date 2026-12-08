<?php
// module/latihan/form-proses.php - penerima POST: validasi + tampilkan kembali
// (Latihan 2 poin 4 & 5: escaping HTML, checkbox boleh banyak nilai)
$pesan = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama    = trim($_POST["nama"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $pass    = $_POST["pass"] ?? "";
    $lahir   = $_POST["tanggal_lahir"] ?? "";
    $jk      = $_POST["jenis_kelamin"] ?? "";
    $agama   = $_POST["agama"] ?? "";
    $hobi    = is_array($_POST["hobi"] ?? null) ? $_POST["hobi"] : [];
    $alamat  = trim($_POST["alamat"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email harus valid.";
    }
    if ($pass === "") {
        $errors["pass"] = "Password wajib diisi.";
    }
    if ($lahir === "") {
        $errors["tanggal_lahir"] = "Tanggal lahir wajib diisi.";
    }
    if (!in_array($jk, ["L", "P"], true)) {
        $errors["jenis_kelamin"] = "Jenis kelamin wajib dipilih.";
    }

    if (empty($errors)) {
        $pesan = "Form berhasil diterima. Data ditampilkan di bawah.";
    } else {
        $pesan = "Form belum lengkap, periksa isian yang ditandai merah.";
    }

    // data yang sudah dikirim tetap ditampilkan (tidak hilang)
    $hasil = [
        "Nama"          => $nama,
        "Email"         => $email,
        "Password"      => str_repeat("*", strlen($pass)),
        "Tanggal Lahir" => $lahir,
        "Jenis Kelamin" => $jk === "L" ? "Laki-laki" : ($jk === "P" ? "Perempuan" : "-"),
        "Agama"         => $agama,
        "Hobi"          => implode(", ", $hobi),
        "Alamat"        => $alamat
    ];
}

$form = new Form(BASE_URL . "/latihan/form-proses", "Kirim Form");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio",
    ["L" => "Laki-laki", "P" => "Perempuan"]);
$form->addField("agama", "Agama", "select",
    ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
     "Hindu" => "Hindu", "Budha" => "Budha"]);
$form->addField("hobi", "Hobi", "checkbox",
    ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea");
$form->setOld($_POST);
$form->setErrors($errors);
?>
<h2>Hasil Pengiriman Form (POST)</h2>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <p class="<?= empty($errors) ? "pesan-sukses" : "pesan-error" ?>"
       id="hasil-post"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

    <div class="kartu" id="data-kembali">
        <h3>Data yang dikirim (di-escape HTML)</h3>
        <table>
            <?php foreach ($hasil as $label => $nilai): ?>
            <tr>
                <th><?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?></th>
                <td class="nilai-<?= strtolower(str_replace(" ", "-", $label)) ?>">
                    <?= htmlspecialchars($nilai, ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p class="pesan-info">
            Input berupa teks HTML/script ditampilkan sebagai teks biasa
            (escaping <code>htmlspecialchars</code>), bukan dieksekusi.
        </p>
    </div>
<?php else: ?>
    <p class="pesan-info">Isi form lalu tekan <b>Kirim Form</b> untuk melihat hasil POST.</p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<?php
// module/latihan/form.php - Latihan 2: form dinamis dengan semua tipe input
$form = new Form(BASE_URL . "/latihan/form-proses", "Kirim Form");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio",
    ["L" => "Laki-laki", "P" => "Perempuan"], false, "L");
$form->addField("agama", "Agama", "select",
    ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
     "Hindu" => "Hindu", "Budha" => "Budha"], false, "Islam");
$form->addField("hobi", "Hobi", "checkbox",
    ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"],
    false, ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], false,
    "Jl. Pendidikan No. 1");
?>
<h2>Form Input Mahasiswa</h2>
<p class="pesan-info">
    Semua field dibuat oleh <code>class/Form.php</code>:
    text, email, password, <b>date</b> (Latihan 2 poin 1),
    atribut <b>required</b> (poin 2), dan <b>nilai default</b> untuk
    radio/select/checkbox/textarea (poin 3).
</p>
<?php $form->displayForm(); ?>

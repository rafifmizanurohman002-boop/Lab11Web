<?php
// module/auth/register.php - Registrasi pengguna baru (Praktikum 11)
// Password di-hash dengan password_hash() sebelum disimpan.
// Field role TIDAK ada pada form; role selalu diatur 'user' oleh Database.
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    // Validasi server-side (wajib; atribut HTML hanya bantuan browser)
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<p class="<?= $pesan === "" ? "pesan-info"
    : (strpos($pesan, "berhasil") !== false ? "pesan-sukses" : "pesan-error") ?>">
    <?= $pesan === ""
        ? "Password disimpan sebagai hash (password_hash), bukan teks biasa."
        : htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<form class="form-auth" method="post">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" required
           value="<?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required
           value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>

    <label for="konfirmasi">Konfirmasi Password</label>
    <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>

<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>

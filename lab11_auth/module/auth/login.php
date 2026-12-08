<?php
// module/auth/login.php - Login pengguna (Praktikum 11)
// Mengambil pengguna berdasarkan email, memverifikasi password
// dengan password_verify(), lalu membuat session + regenerasi ID.
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            // Regenerasi session ID setelah login (anti session fixation)
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            // Pesan umum: tidak membocorkan email terdaftar atau tidak
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<p class="<?= $pesan === "" ? "pesan-info" : "pesan-error" ?>">
    <?= $pesan === ""
        ? "Masukkan email dan password akun Anda."
        : htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<form class="form-auth" method="post">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required
           value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>

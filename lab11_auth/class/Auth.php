<?php
/**
 * class/Auth.php - class library autentikasi & hak akses (Praktikum 11).
 * Memusatkan pemeriksaan status login dan role pengguna.
 * Class ini mengasumsikan session sudah dimulai oleh index.php.
 */
class Auth
{
    /** true bila ada pengguna yang sedang login pada session ini. */
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    /** Data pengguna (id, nama, email, role) dari session, atau null. */
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    /**
     * Route terlindungi wajib login; pengunjung belum login
     * dialihkan ke halaman login (pemeriksaan di sisi server).
     */
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    /**
     * Wajib login DAN memiliki role tertentu.
     * Role berbeda -> 403 (ditolak server, bukan sekadar menu disembunyikan).
     */
    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>

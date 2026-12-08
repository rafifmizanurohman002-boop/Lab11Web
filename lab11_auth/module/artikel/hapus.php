<?php
// module/artikel/hapus.php - hapus artikel (hanya menerima POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["pesan"] = "Penghapusan harus melalui tombol hapus (POST).";
    header("Location: " . BASE_URL . "/artikel/index");
    exit;
}

$id = (int)($_POST["id"] ?? 0);

try {
    $db = new Database();
    $ok = $id > 0 && $db->deleteArtikel($id);
    $db->close();
    $_SESSION["pesan"] = $ok
        ? "Artikel #" . $id . " berhasil dihapus."
        : "Artikel gagal dihapus.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["pesan"] = "Terjadi kesalahan saat menghapus artikel.";
}

header("Location: " . BASE_URL . "/artikel/index");
exit;

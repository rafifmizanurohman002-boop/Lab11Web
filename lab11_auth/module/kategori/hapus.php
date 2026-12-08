<?php
// module/kategori/hapus.php - hapus kategori (hanya menerima POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["pesan"] = "Penghapusan harus melalui tombol hapus (POST).";
    header("Location: " . BASE_URL . "/kategori/index");
    exit;
}

$id = (int)($_POST["id"] ?? 0);

try {
    $db = new Database();
    $ok = $id > 0 && $db->deleteKategori($id);
    $db->close();
    $_SESSION["pesan"] = $ok
        ? "Kategori #" . $id . " berhasil dihapus."
        : "Kategori gagal dihapus.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["pesan"] = "Terjadi kesalahan saat menghapus kategori.";
}

header("Location: " . BASE_URL . "/kategori/index");
exit;

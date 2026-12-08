<?php
/**
 * class/Database.php - class library koneksi & operasi data (MySQLi).
 * Konfigurasi diambil dari config.php; semua operasi yang menerima
 * input pengguna memakai prepared statement agar aman dari SQL injection.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        // require biasa (bukan once): nilai $config diambil sebagai kembalian,
        // sehingga aman dipanggil berkali-kali dalam satu request.
        $config = require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Jalankan SQL mentah (hanya untuk query tanpa input pengguna). */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------------------------------------------------------
     * Tabel users
     * ------------------------------------------------------ */
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------------------------------------------------------
     * Tabel artikel
     * ------------------------------------------------------ */
    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT id, judul, kategori, status, tag, isi
             FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?,
             tag = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------------------------------------------------------
     * Tabel kategori (Latihan Pengayaan D)
     * ------------------------------------------------------ */
    public function getAllKategori()
    {
        $result = $this->conn->query(
            "SELECT id, nama FROM kategori ORDER BY nama"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------------------------------------------------------
     * Autentikasi (Praktikum 11)
     * ------------------------------------------------------ */
    /** Cari pengguna berdasarkan email untuk login/registrasi. */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    /**
     * Simpan pengguna baru dari form registrasi.
     * Role selalu 'user' — TIDAK dibaca dari input form,
     * sehingga pengguna publik tidak bisa memilih role admin.
     */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    /** Ubah role pengguna (hanya dipanggil modul admin/kelola). */
    public function updateUserRole($id, $role)
    {
        if (!in_array($role, ["user", "admin"], true)) {
            return false;
        }
        $stmt = $this->conn->prepare(
            "UPDATE users SET role = ? WHERE id = ?"
        );
        $stmt->bind_param("si", $role, $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>

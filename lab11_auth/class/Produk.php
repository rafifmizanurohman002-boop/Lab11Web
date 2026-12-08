<?php
/**
 * class/Produk.php - Latihan Pengayaan A: pengembangan class.
 * Property private + method untuk mengubah harga dan menambah stok.
 */
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function getKode()
    {
        return $this->kode;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function kurangiStok($jumlah)
    {
        if ($jumlah > 0 && $jumlah <= $this->stok) {
            $this->stok -= $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode : " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama : " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok : " . htmlspecialchars((string)$this->stok);
    }
}
?>

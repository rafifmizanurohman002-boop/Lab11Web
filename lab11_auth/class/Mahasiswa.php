<?php
/**
 * class/Mahasiswa.php - Latihan 1: class dan object.
 * Property dibuat private agar perubahan hanya lewat method (visibility).
 */
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function getNim()
    {
        return $this->nim;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getProgramStudi()
    {
        return $this->programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM          : " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama         : " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi);
    }
}
?>
